const FALLBACK_SB_URL = 'https://dfptfwijireqazqnayie.supabase.co';

function isAllowedHookUrl(raw) {
  if (typeof raw !== 'string') return false;
  const s = raw.trim();
  return s.startsWith('https://api.vercel.com/v1/integrations/deploy/');
}

async function verifyAdminJwt(authHeader) {
  if (!authHeader || !authHeader.startsWith('Bearer ')) {
    return { ok: false, status: 401, message: 'Token autentikasi admin wajib disertakan.' };
  }
  const token = authHeader.slice(7).trim();
  if (!token) {
    return { ok: false, status: 401, message: 'Token kosong.' };
  }

  const sbUrl = (process.env.SUPABASE_URL || FALLBACK_SB_URL).replace(/\/+$/, '');
  const sbKey = process.env.SUPABASE_ANON_KEY || '';
  if (!sbKey) {
    return { ok: false, status: 500, message: 'SUPABASE_ANON_KEY belum terkonfigurasi di environment server.' };
  }

  const userRes = await fetch(`${sbUrl}/auth/v1/user`, {
    headers: { apikey: sbKey, Authorization: `Bearer ${token}` },
  });
  if (!userRes.ok) {
    return { ok: false, status: 401, message: 'Sesi login Supabase tidak valid atau kedaluwarsa.' };
  }
  const user = await userRes.json();
  if (!user || !user.id) {
    return { ok: false, status: 401, message: 'Data pengguna tidak ditemukan.' };
  }

  // Enforce dw_profiles role when a profile record exists (block downgraded 'viewer' users)
  const profRes = await fetch(
    `${sbUrl}/rest/v1/dw_profiles?id=eq.${encodeURIComponent(user.id)}&select=role&limit=1`,
    { headers: { apikey: sbKey, Authorization: `Bearer ${token}` } },
  );
  if (profRes.ok) {
    const profRows = await profRes.json();
    if (Array.isArray(profRows) && profRows.length > 0) {
      const role = profRows[0].role;
      if (role !== 'admin' && role !== 'staff') {
        return { ok: false, status: 403, message: 'Akun ini tidak memiliki izin menerbitkan perubahan.' };
      }
    }
  }

  return { ok: true, user };
}

export default async function handler(req, res) {
  res.setHeader('Cache-Control', 'no-store');
  res.setHeader('X-Frame-Options', 'DENY');
  res.setHeader('X-Content-Type-Options', 'nosniff');
  res.setHeader('Referrer-Policy', 'no-referrer');
  res.setHeader('X-Robots-Tag', 'noindex, nofollow');

  const envHook = (process.env.VERCEL_DEPLOY_HOOK_URL || '').trim();
  const ghToken = (process.env.GITHUB_DEPLOY_TOKEN || '').trim();

  if (req.method === 'GET') {
    return res.status(200).json({
      ok: true,
      configured: Boolean(envHook || ghToken),
      mode: envHook ? 'vercel_deploy_hook' : (ghToken ? 'github_actions' : null),
    });
  }

  if (req.method !== 'POST') {
    return res.status(405).json({ ok: false, message: 'Metode tidak diizinkan.' });
  }

  const authCheck = await verifyAdminJwt(req.headers.authorization || '');
  if (!authCheck.ok) {
    return res.status(authCheck.status).json({ ok: false, message: authCheck.message });
  }

  let bodyHook = '';
  try {
    const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
    if (body && typeof body.hookUrl === 'string') {
      bodyHook = body.hookUrl.trim();
    }
  } catch {
    bodyHook = '';
  }

  const targetHook = envHook || (isAllowedHookUrl(bodyHook) ? bodyHook : '');
  if (targetHook) {
    try {
      const hookRes = await fetch(targetHook, { method: 'POST' });
      const hookText = await hookRes.text();
      if (!hookRes.ok) {
        return res.status(502).json({
          ok: false,
          message: `Vercel Deploy Hook gagal (HTTP ${hookRes.status}).`,
          detail: hookText.slice(0, 200),
        });
      }
      return res.status(200).json({
        ok: true,
        via: envHook ? 'VERCEL_DEPLOY_HOOK_URL' : 'Browser Deploy Hook',
      });
    } catch (err) {
      return res.status(502).json({ ok: false, message: `Gagal menghubungi Deploy Hook: ${err.message}` });
    }
  }

  if (ghToken) {
    try {
      const ghRes = await fetch(
        'https://api.github.com/repos/Seli-Indonesia/dunia-website/actions/workflows/deploy.yml/dispatches',
        {
          method: 'POST',
          headers: {
            Authorization: `Bearer ${ghToken}`,
            Accept: 'application/vnd.github+json',
            'Content-Type': 'application/json',
            'User-Agent': 'dunia-website-admin',
          },
          body: JSON.stringify({ ref: 'main' }),
        },
      );
      if (ghRes.status === 204 || ghRes.ok) {
        return res.status(200).json({ ok: true, via: 'GitHub Actions Build & Deploy' });
      }
      return res.status(502).json({ ok: false, message: `GitHub dispatch gagal (HTTP ${ghRes.status}).` });
    } catch (err) {
      return res.status(502).json({ ok: false, message: `Gagal memicu GitHub Actions: ${err.message}` });
    }
  }

  return res.status(422).json({
    ok: false,
    configured: false,
    code: 'DEPLOY_HOOK_NOT_CONFIGURED',
    message: 'VERCEL_DEPLOY_HOOK_URL belum dipasang. Set env VERCEL_DEPLOY_HOOK_URL di dashboard Vercel atau isi lewat Pengaturan Deploy.',
  });
}
