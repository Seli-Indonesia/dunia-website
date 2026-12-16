<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel Admin Blog - Dunia Website</title>
<meta name="description" content="Panel internal pengelolaan artikel blog Dunia Website berbasis Supabase.">
<meta name="robots" content="noindex, nofollow">
@if(config('dunia.supabase.url') && config('dunia.supabase.anon_key'))
<meta name="dw-sb-url" content="{{ config('dunia.supabase.url') }}">
<meta name="dw-sb-key" content="{{ config('dunia.supabase.anon_key') }}">
@endif
<link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
<meta name="theme-color" content="#0B1B5E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ file_exists(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : time() }}">
</head>
<body class="adm-body">
<header class="adm-top">
  <div class="adm-wrap adm-top-in">
    <div class="adm-brand-row">
      <a class="adm-logo" href="{{ route('home') }}" title="Kembali ke beranda Dunia Website">
        <img src="{{ asset('images/logo-icon.webp') }}" alt="Logo Dunia Website" width="32" height="36">
        <span class="adm-logo-txt"><b>Dunia</b><b class="w">Website</b></span>
      </a>
      <span class="adm-role-chip">Admin Blog</span>
    </div>
    <nav class="adm-top-actions" aria-label="Navigasi admin">
      <span id="adm-user-email" class="adm-user-chip" hidden></span>
      <button type="button" id="adm-btn-hook-open" class="adm-btn adm-btn-line adm-btn-sm" hidden>Pengaturan Deploy</button>
      <a class="adm-btn adm-btn-line adm-btn-sm" href="{{ route('blog') }}" target="_blank" rel="noopener">Lihat Blog Live</a>
      <button type="button" id="adm-btn-logout" class="adm-btn adm-btn-navy adm-btn-sm" hidden>Keluar</button>
    </nav>
  </div>
</header>

<main id="adm-main" class="adm-main">
  <div class="adm-wrap">
    <!-- Loading bootstrap -->
    <section id="adm-view-boot" class="adm-state-box" aria-live="polite">
      <div class="adm-spinner" aria-hidden="true"></div>
      <p>Memeriksa sesi login admin...</p>
    </section>

    <!-- Login View -->
    <section id="adm-view-login" class="adm-login-shell" aria-labelledby="adm-login-title" hidden>
      <div class="adm-login-intro">
        <span class="adm-eyebrow">Akses Tim Internal</span>
        <h1 id="adm-login-title">Kelola Artikel Blog &amp; SEO Dunia Website</h1>
        <p>Masuk dengan akun staf Dunia Website untuk menulis artikel baru, mengunggah foto cover WebP otomatis, mengatur Draft atau Published, dan memicu publish ke halaman statis.</p>
        <ul class="adm-login-points">
          <li>Auto-kompresi cover ke WebP rasio 16:10 (maks. 1200 px)</li>
          <li>Editor visual lengkap toolbar H2, H3, Bold, List &amp; Link</li>
          <li>Terintegrasi JSON-LD BlogPosting, TOC, &amp; Mini FAQPage</li>
        </ul>
      </div>
      <div class="adm-login-card">
        <h2>Masuk ke Panel Blog</h2>
        <p class="adm-muted">Gunakan email dan password yang terdaftar di Supabase Auth.</p>
        <div id="adm-login-error" class="adm-alert adm-alert-err" role="alert" hidden></div>
        <form id="adm-login-form" class="adm-form" novalidate>
          <div class="adm-field">
            <label for="adm-login-email">Email Admin</label>
            <input id="adm-login-email" name="email" type="email" autocomplete="username" required placeholder="admin@xar.biz.id">
          </div>
          <div class="adm-field">
            <label for="adm-login-pass">Kata Sandi</label>
            <div class="adm-pass-wrap">
              <input id="adm-login-pass" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">
              <button type="button" id="adm-pass-toggle" class="adm-pass-btn" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
            </div>
          </div>
          <button type="submit" id="adm-login-submit" class="adm-btn adm-btn-primary adm-btn-block">Masuk ke Dashboard</button>
        </form>
      </div>
    </section>

    <!-- Dashboard & Editor Shell -->
    <div id="adm-app" hidden>
      <!-- Notice Banner (Deploy Hook or Feedback) -->
      <div id="adm-banner" class="adm-alert adm-alert-info" role="status" hidden>
        <span id="adm-banner-text"></span>
        <button type="button" id="adm-banner-close" class="adm-alert-close" aria-label="Tutup pemberitahuan">&times;</button>
      </div>

      <!-- List Dashboard View -->
      <section id="adm-view-list" aria-labelledby="adm-dash-title">
        <div id="adm-hook-hint" class="adm-hook-strip" hidden>
          <p><strong>Info Deploy Hook:</strong> Untuk auto-publish ke live, tempel env <code>VERCEL_DEPLOY_HOOK_URL</code> di Vercel Dashboard (Settings &gt; Git &gt; Deploy Hooks) atau isi lewat tombol Pengaturan Deploy.</p>
          <button type="button" id="adm-hook-strip-btn" class="adm-btn adm-btn-line adm-btn-sm">Atur Sekarang</button>
        </div>

        <div class="adm-dash-head">
          <div>
            <span class="adm-eyebrow">Dashboard Konten</span>
            <h1 id="adm-dash-title">Daftar Artikel Blog</h1>
          </div>
          <div class="adm-dash-cta">
            <button type="button" id="adm-btn-deploy" class="adm-btn adm-btn-navy">Terbitkan Perubahan ke Live</button>
            <button type="button" id="adm-btn-new" class="adm-btn adm-btn-primary">+ Tulis Artikel Baru</button>
          </div>
        </div>

        <!-- 3 Metrics -->
        <div class="adm-metrics" aria-label="Ringkasan jumlah artikel">
          <div class="adm-metric">
            <small>Total Artikel</small>
            <b id="adm-stat-total">0</b>
          </div>
          <div class="adm-metric adm-metric-pub">
            <small>Published (Tayang)</small>
            <b id="adm-stat-pub">0</b>
          </div>
          <div class="adm-metric adm-metric-draft">
            <small>Draft (Konsep)</small>
            <b id="adm-stat-draft">0</b>
          </div>
        </div>

        <!-- Filter & Search -->
        <div class="adm-toolbar">
          <div class="adm-cats" id="adm-cat-filters" role="group" aria-label="Filter kategori artikel">
            <button type="button" class="on" data-cat="all" aria-pressed="true">Semua</button>
            @foreach(config('dunia.blog_categories') as $cat)
            <button type="button" data-cat="{{ $cat }}" aria-pressed="false">{{ $cat }}</button>
            @endforeach
          </div>
          <div class="adm-tools-right">
            <div class="adm-search-box">
              <label for="adm-search" class="sr-only">Cari judul artikel</label>
              <input id="adm-search" type="search" placeholder="Cari judul atau slug..." autocomplete="off">
              <button type="button" id="adm-search-clear" class="adm-search-clear" aria-label="Hapus pencarian" hidden>&times;</button>
            </div>
            <div class="adm-status-box">
              <label for="adm-status-filter" class="sr-only">Filter status artikel</label>
              <select id="adm-status-filter">
                <option value="all">Semua Status</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Loading / Error / Empty / Data -->
        <div id="adm-list-loading" class="adm-state-box" hidden>
          <div class="adm-spinner" aria-hidden="true"></div>
          <p>Memuat artikel dari Supabase...</p>
        </div>

        <div id="adm-list-error" class="adm-state-box adm-state-err" role="alert" hidden>
          <p id="adm-list-error-msg">Gagal memuat daftar artikel.</p>
          <button type="button" id="adm-btn-retry" class="adm-btn adm-btn-line">Coba Muat Ulang</button>
        </div>

        <div id="adm-list-empty" class="adm-state-box" hidden>
          <p>Belum ada artikel yang cocok dengan filter atau pencarian saat ini.</p>
          <button type="button" id="adm-btn-reset-filter" class="adm-btn adm-btn-line">Tampilkan Semua Artikel</button>
        </div>

        <div id="adm-list-meta" class="adm-list-meta" hidden>
          <span id="adm-list-count">Menampilkan 0 dari 0 artikel</span>
        </div>

        <div id="adm-table-wrap" class="adm-table-wrap" hidden>
          <table class="adm-table">
            <colgroup>
              <col class="adm-col-art">
              <col class="adm-col-cat">
              <col class="adm-col-st">
              <col class="adm-col-date">
              <col class="adm-col-act">
            </colgroup>
            <thead>
              <tr>
                <th scope="col">Artikel</th>
                <th scope="col">Kategori</th>
                <th scope="col">Status</th>
                <th scope="col">Tanggal</th>
                <th scope="col" class="adm-th-act">Aksi</th>
              </tr>
            </thead>
            <tbody id="adm-tbody"></tbody>
          </table>
        </div>
      </section>

      <!-- Form Create / Edit View -->
      <section id="adm-view-form" aria-labelledby="adm-form-title" hidden>
        <div class="adm-form-head">
          <div class="adm-form-title-wrap">
            <button type="button" id="adm-btn-back" class="adm-btn adm-btn-line adm-btn-sm">&larr; Kembali ke Daftar</button>
            <h1 id="adm-form-title">Tulis Artikel Baru</h1>
            <span id="adm-form-status-badge" class="adm-badge adm-badge-draft">Status: Draft Baru</span>
          </div>
          <div class="adm-form-head-act">
            <a id="adm-form-preview-link" class="adm-btn adm-btn-line adm-btn-sm" href="{{ route('blog') }}" target="_blank" rel="noopener" hidden>Lihat Live</a>
          </div>
        </div>

        <div id="adm-draft-recover" class="adm-alert adm-alert-info adm-draft-bar" role="status" hidden>
          <span id="adm-draft-recover-msg">Ditemukan draf sementara yang belum disimpan di perangkat ini.</span>
          <div class="adm-draft-act">
            <button type="button" id="adm-draft-restore" class="adm-btn adm-btn-primary adm-btn-sm">Pulihkan Draf</button>
            <button type="button" id="adm-draft-dismiss" class="adm-btn adm-btn-line adm-btn-sm">Abaikan</button>
          </div>
        </div>

        <div id="adm-form-error" class="adm-alert adm-alert-err" role="alert" hidden></div>

        <form id="adm-post-form" class="adm-editor-grid" novalidate>
          <!-- Main Content Column -->
          <div class="adm-editor-main">
            <div class="adm-card">
              <div class="adm-field">
                <label for="f-title">Judul Artikel <span class="req">*</span></label>
                <input id="f-title" name="title" type="text" required maxlength="180" placeholder="Contoh: Panduan Lengkap Website Katalog untuk Toko Batik">
              </div>

              <div class="adm-field">
                <div class="adm-label-row">
                  <label for="f-slug">Slug URL <span class="req">*</span></label>
                  <button type="button" id="adm-btn-regen-slug" class="adm-link-btn">Buat ulang dari judul</button>
                </div>
                <div class="adm-slug-wrap">
                  <span class="adm-slug-prefix">/blog/</span>
                  <input id="f-slug" name="slug" type="text" required maxlength="180" placeholder="panduan-website-katalog">
                </div>
                <div class="adm-slug-meta">
                  <small class="adm-hint">Hanya huruf kecil, angka, dan tanda hubung (-). Hindari ubah slug artikel yang sudah terindeks Google.</small>
                  <span id="f-slug-seo" class="adm-slug-seo" aria-live="polite">0/75 karakter (ideal SEO)</span>
                </div>
              </div>

              <div class="adm-field">
                <div class="adm-label-row">
                  <label for="f-excerpt">Ringkasan Singkat (Excerpt) <span class="req">*</span></label>
                  <span id="f-excerpt-count" class="adm-micro">0 karakter</span>
                </div>
                <textarea id="f-excerpt" name="excerpt" rows="3" required maxlength="320" placeholder="Ringkasan 1 sampai 2 kalimat yang tampil di kartu blog dan meta description Google (disarankan 120-160 karakter)."></textarea>
              </div>
            </div>

            <div class="adm-card">
              <div class="adm-card-head">
                <div>
                  <h2>Ringkasan Inti (Key Takeaways)</h2>
                  <p class="adm-muted">Tampil di kotak sorotan paling atas artikel untuk pembaca &amp; AI Search (disarankan 3-4 poin).</p>
                </div>
                <button type="button" id="adm-add-takeaway" class="adm-btn adm-btn-line adm-btn-sm">+ Tambah Poin</button>
              </div>
              <div id="adm-takeaways-list" class="adm-dyn-list"></div>
            </div>

            <div class="adm-card">
              <div class="adm-card-head">
                <div>
                  <h2>Isi Artikel <span class="req">*</span></h2>
                  <p id="adm-word-stats" class="adm-muted">0 kata (estimasi 1 menit baca)</p>
                </div>
                <div class="adm-mode-tabs" role="tablist" aria-label="Mode editor konten">
                  <button type="button" id="tab-visual" class="on" role="tab" aria-selected="true">Editor Visual</button>
                  <button type="button" id="tab-html" role="tab" aria-selected="false">Mode HTML</button>
                </div>
              </div>

              <div id="adm-rte-bar" class="adm-rte-bar" role="toolbar" aria-label="Toolbar format artikel">
                <button type="button" data-cmd="h2" title="Heading Bab (H2)">H2 Bab</button>
                <button type="button" data-cmd="h3" title="Subjudul (H3)">H3 Subjudul</button>
                <button type="button" data-cmd="p" title="Paragraf Biasa">Paragraf</button>
                <span class="adm-rte-sep" aria-hidden="true"></span>
                <button type="button" data-cmd="bold" title="Cetak Tebal"><b>B</b></button>
                <button type="button" data-cmd="italic" title="Cetak Miring"><i>I</i></button>
                <button type="button" data-cmd="ul" title="Daftar Poin">Daftar Poin</button>
                <button type="button" data-cmd="ol" title="Daftar Angka">Daftar Angka</button>
                <button type="button" data-cmd="link" title="Sisipkan Tautan">Tautan</button>
              </div>

              <div id="adm-rte" class="adm-rte is-empty" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Isi artikel dalam editor visual" data-placeholder="Tulis isi artikel Anda di sini..."></div>
              <textarea id="f-html" class="adm-html-src" rows="16" aria-label="Isi artikel dalam format HTML" hidden></textarea>
              <small class="adm-hint">Tip: Tanda hubung panjang (em dash) otomatis dinormalisasi menjadi koma/tanda hubung biasa saat disimpan agar lolos QA SEO.</small>
            </div>

            <div class="adm-card">
              <div class="adm-card-head">
                <div>
                  <h2>Mini FAQ (Opsional)</h2>
                  <p class="adm-muted">Pertanyaan &amp; jawaban di akhir artikel otomatis menghasilkan schema JSON-LD FAQPage.</p>
                </div>
                <button type="button" id="adm-add-faq" class="adm-btn adm-btn-line adm-btn-sm">+ Tambah FAQ</button>
              </div>
              <div id="adm-faqs-list" class="adm-dyn-list"></div>
            </div>
          </div>

          <!-- Sidebar Meta & Cover Column -->
          <aside class="adm-editor-side">
            <div class="adm-card">
              <h2>Pengaturan Publikasi</h2>
              <div class="adm-field">
                <label for="f-category">Kategori Artikel <span class="req">*</span></label>
                <select id="f-category" name="category" required>
                  @foreach(config('dunia.blog_categories') as $cat)
                  <option value="{{ $cat }}">{{ $cat }}</option>
                  @endforeach
                </select>
              </div>

              <div class="adm-field">
                <label for="f-date">Tanggal Terbit</label>
                <input id="f-date" name="published_at" type="date" required>
              </div>

              <div class="adm-field">
                <label for="f-readtime">Estimasi Baca</label>
                <input id="f-readtime" name="reading_time" type="text" placeholder="6 menit baca">
              </div>

              <div class="adm-field">
                <label for="f-author">Penulis</label>
                <input id="f-author" name="author" type="text" placeholder="Tim Dunia Website">
              </div>

              <div class="adm-side-actions">
                <button type="button" id="adm-btn-save-draft" class="adm-btn adm-btn-line adm-btn-block">Simpan sebagai Draft</button>
                <button type="submit" id="adm-btn-save-publish" class="adm-btn adm-btn-primary adm-btn-block">Simpan &amp; Publish</button>
              </div>
            </div>

            <div class="adm-card">
              <h2>Foto Cover (Rasio 16:10)</h2>
              <div class="adm-cov-preview" id="adm-cov-box">
                <img id="adm-cov-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Pratinjau foto cover artikel" hidden>
                <div id="adm-cov-empty" class="adm-cov-empty">Belum ada foto cover dipilih.</div>
              </div>

              <div id="adm-dropzone" class="adm-dropzone" tabindex="0" role="button" aria-label="Pilih atau tarik file gambar cover JPG, PNG, atau WebP">
                <input id="f-cover-file" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                <strong>Pilih atau Tarik Foto di Sini</strong>
                <span>JPG / PNG / WebP otomatis dikompres ke WebP 1200x750 &amp; diunggah ke Supabase Storage.</span>
              </div>
              <p id="adm-upload-status" class="adm-upload-note" aria-live="polite"></p>

              <div class="adm-field">
                <label for="f-cover-url">URL / Path Cover</label>
                <input id="f-cover-url" name="cover_url" type="text" placeholder="images/blog/...webp atau https://...">
              </div>

              <div class="adm-field">
                <label for="f-cover-alt">Teks Alt Gambar (SEO) <span class="req">*</span></label>
                <input id="f-cover-alt" name="cover_alt" type="text" required placeholder="Deskripsikan isi foto cover dalam bahasa Indonesia">
              </div>

              <div class="adm-field">
                <label for="f-photo-credit">Kredit Foto (Opsional)</label>
                <input id="f-photo-credit" name="photo_credit" type="text" placeholder="Contoh: Foto dokumentasi stok Unsplash">
              </div>
            </div>
          </aside>
        </form>
      </section>
    </div>
  </div>
</main>

<!-- Modal: Konfirmasi Hapus -->
<div id="adm-modal-del" class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="adm-del-title" hidden>
  <div class="adm-modal-box">
    <div class="adm-modal-head">
      <h2 id="adm-del-title">Hapus Artikel?</h2>
      <button type="button" class="adm-modal-x" data-close-modal="adm-modal-del" aria-label="Tutup modal">&times;</button>
    </div>
    <p>Artikel <strong id="adm-del-name"></strong> akan dihapus permanen dari database Supabase. Tindakan ini tidak bisa dibatalkan.</p>
    <div class="adm-modal-act">
      <button type="button" id="adm-del-cancel" class="adm-btn adm-btn-line">Batal</button>
      <button type="button" id="adm-del-confirm" class="adm-btn adm-btn-danger">Ya, Hapus Permanen</button>
    </div>
  </div>
</div>

<!-- Modal: Peringatan Perubahan Belum Disimpan -->
<div id="adm-modal-unsaved" class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="adm-unsaved-title" hidden>
  <div class="adm-modal-box">
    <div class="adm-modal-head">
      <h2 id="adm-unsaved-title">Perubahan Belum Disimpan</h2>
      <button type="button" class="adm-modal-x" data-close-modal="adm-modal-unsaved" aria-label="Tutup modal">&times;</button>
    </div>
    <p>Perubahan belum disimpan. Yakin keluar dan membuang perubahan?</p>
    <div class="adm-modal-act">
      <button type="button" id="adm-unsaved-stay" class="adm-btn adm-btn-line">Lanjut Mengedit</button>
      <button type="button" id="adm-unsaved-discard" class="adm-btn adm-btn-danger">Buang Perubahan</button>
    </div>
  </div>
</div>

<!-- Modal: Sisipkan Tautan Editor -->
<div id="adm-modal-link" class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="adm-link-title" hidden>
  <div class="adm-modal-box">
    <div class="adm-modal-head">
      <h2 id="adm-link-title">Sisipkan Tautan</h2>
      <button type="button" class="adm-modal-x" data-close-modal="adm-modal-link" aria-label="Tutup modal">&times;</button>
    </div>
    <form id="adm-link-form" class="adm-form">
      <div class="adm-field">
        <label for="adm-link-url">Alamat URL Tautan</label>
        <input id="adm-link-url" type="text" inputmode="url" required placeholder="https://xar.biz.id/layanan-paket atau /portofolio">
      </div>
      <div class="adm-field">
        <label for="adm-link-label">Teks Tautan (jika belum memblok teks)</label>
        <input id="adm-link-label" type="text" placeholder="Contoh: Lihat Layanan &amp; Paket">
      </div>
      <div class="adm-modal-act">
        <button type="button" id="adm-link-cancel" class="adm-btn adm-btn-line">Batal</button>
        <button type="submit" class="adm-btn adm-btn-primary">Terapkan Tautan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Pengaturan Vercel Deploy Hook -->
<div id="adm-modal-hook" class="adm-modal" role="dialog" aria-modal="true" aria-labelledby="adm-hook-title" hidden>
  <div class="adm-modal-box">
    <div class="adm-modal-head">
      <h2 id="adm-hook-title">Pengaturan Auto-Deploy Live</h2>
      <button type="button" class="adm-modal-x" data-close-modal="adm-modal-hook" aria-label="Tutup modal">&times;</button>
    </div>
    <p class="adm-muted" id="adm-hook-server-state">Memeriksa status environment server...</p>
    <p class="adm-hook-guide">Cara aktifkan permanen: buka Vercel Dashboard &gt; <strong>Settings &gt; Git &gt; Deploy Hooks</strong>, buat hook cabang <code>main</code>, lalu tempel nilainya sebagai env <code>VERCEL_DEPLOY_HOOK_URL</code> di Project Settings.</p>
    <form id="adm-hook-form" class="adm-form">
      <div class="adm-field">
        <label for="adm-hook-local-input">Opsional: Simpan Deploy Hook URL di Browser Ini (Fallback Lokal)</label>
        <input id="adm-hook-local-input" type="url" placeholder="https://api.vercel.com/v1/integrations/deploy/...">
      </div>
      <div class="adm-modal-act">
        <button type="button" id="adm-hook-cancel" class="adm-btn adm-btn-line">Tutup</button>
        <button type="submit" class="adm-btn adm-btn-primary">Simpan &amp; Uji</button>
      </div>
    </form>
  </div>
</div>

<script src="{{ asset('js/admin.js') }}?v={{ file_exists(public_path('js/admin.js')) ? filemtime(public_path('js/admin.js')) : time() }}" defer></script>
</body>
</html>
