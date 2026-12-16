/* Admin Panel Blog Dunia Website - Supabase Auth, CRUD, Storage WebP Upload & Deploy Hook */
(function () {
  'use strict';

  var STORE_KEY = 'dw_admin_sb_session';
  var DRAFT_KEY = 'dw_admin_draft_autosave';
  var HOOK_KEY = 'dw_admin_deploy_hook_url';
  var ROLLING_REFRESH_MS = 45 * 60 * 1000;
  var SESSION_CHECK_MS = 5 * 60 * 1000;
  var REFRESH_MARGIN_SEC = 600;
  var uMeta = document.querySelector('meta[name="dw-sb-url"]');
  var kMeta = document.querySelector('meta[name="dw-sb-key"]');
  var SB_URL = uMeta ? (uMeta.getAttribute('content') || '').replace(/\/+$/, '') : '';
  var SB_KEY = kMeta ? (kMeta.getAttribute('content') || '') : '';

  var viewBoot = document.getElementById('adm-view-boot');
  var viewLogin = document.getElementById('adm-view-login');
  var appShell = document.getElementById('adm-app');
  var viewList = document.getElementById('adm-view-list');
  var viewForm = document.getElementById('adm-view-form');

  var userChip = document.getElementById('adm-user-email');
  var btnLogout = document.getElementById('adm-btn-logout');
  var btnHookOpen = document.getElementById('adm-btn-hook-open');
  var hookHintStrip = document.getElementById('adm-hook-hint');
  var hookStripBtn = document.getElementById('adm-hook-strip-btn');
  var banner = document.getElementById('adm-banner');
  var bannerText = document.getElementById('adm-banner-text');
  var bannerClose = document.getElementById('adm-banner-close');

  var loginForm = document.getElementById('adm-login-form');
  var loginEmail = document.getElementById('adm-login-email');
  var loginPass = document.getElementById('adm-login-pass');
  var passToggle = document.getElementById('adm-pass-toggle');
  var loginErr = document.getElementById('adm-login-error');
  var loginBtn = document.getElementById('adm-login-submit');

  var statTotal = document.getElementById('adm-stat-total');
  var statPub = document.getElementById('adm-stat-pub');
  var statDraft = document.getElementById('adm-stat-draft');
  var catFilters = document.getElementById('adm-cat-filters');
  var searchInput = document.getElementById('adm-search');
  var searchClear = document.getElementById('adm-search-clear');
  var statusFilter = document.getElementById('adm-status-filter');
  var listMeta = document.getElementById('adm-list-meta');
  var listCount = document.getElementById('adm-list-count');

  var listLoading = document.getElementById('adm-list-loading');
  var listError = document.getElementById('adm-list-error');
  var listErrorMsg = document.getElementById('adm-list-error-msg');
  var listEmpty = document.getElementById('adm-list-empty');
  var tableWrap = document.getElementById('adm-table-wrap');
  var tbody = document.getElementById('adm-tbody');

  var btnNew = document.getElementById('adm-btn-new');
  var btnDeploy = document.getElementById('adm-btn-deploy');
  var btnRetry = document.getElementById('adm-btn-retry');
  var btnResetFilter = document.getElementById('adm-btn-reset-filter');

  var formEl = document.getElementById('adm-post-form');
  var formTitleHeading = document.getElementById('adm-form-title');
  var formStatusBadge = document.getElementById('adm-form-status-badge');
  var formPreviewLink = document.getElementById('adm-form-preview-link');
  var draftRecoverBar = document.getElementById('adm-draft-recover');
  var draftRecoverMsg = document.getElementById('adm-draft-recover-msg');
  var draftRestoreBtn = document.getElementById('adm-draft-restore');
  var draftDismissBtn = document.getElementById('adm-draft-dismiss');
  var formErr = document.getElementById('adm-form-error');
  var btnBack = document.getElementById('adm-btn-back');
  var fTitle = document.getElementById('f-title');
  var fSlug = document.getElementById('f-slug');
  var fSlugSeo = document.getElementById('f-slug-seo');
  var btnRegenSlug = document.getElementById('adm-btn-regen-slug');
  var fExcerpt = document.getElementById('f-excerpt');
  var fExcerptCount = document.getElementById('f-excerpt-count');
  var takeawaysWrap = document.getElementById('adm-takeaways-list');
  var btnAddTakeaway = document.getElementById('adm-add-takeaway');
  var rteEl = document.getElementById('adm-rte');
  var fHtml = document.getElementById('f-html');
  var tabVisual = document.getElementById('tab-visual');
  var tabHtml = document.getElementById('tab-html');
  var rteBar = document.getElementById('adm-rte-bar');
  var wordStats = document.getElementById('adm-word-stats');
  var faqsWrap = document.getElementById('adm-faqs-list');
  var btnAddFaq = document.getElementById('adm-add-faq');
  var fCategory = document.getElementById('f-category');
  var fDate = document.getElementById('f-date');
  var fReadTime = document.getElementById('f-readtime');
  var fAuthor = document.getElementById('f-author');
  var btnSaveDraft = document.getElementById('adm-btn-save-draft');
  var btnSavePublish = document.getElementById('adm-btn-save-publish');

  var covImg = document.getElementById('adm-cov-img');
  var covEmpty = document.getElementById('adm-cov-empty');
  var dropzone = document.getElementById('adm-dropzone');
  var fCoverFile = document.getElementById('f-cover-file');
  var uploadStatus = document.getElementById('adm-upload-status');
  var fCoverUrl = document.getElementById('f-cover-url');
  var fCoverAlt = document.getElementById('f-cover-alt');
  var fPhotoCredit = document.getElementById('f-photo-credit');

  var delModal = document.getElementById('adm-modal-del');
  var delName = document.getElementById('adm-del-name');
  var delCancel = document.getElementById('adm-del-cancel');
  var delConfirm = document.getElementById('adm-del-confirm');

  var unsavedModal = document.getElementById('adm-modal-unsaved');
  var unsavedStay = document.getElementById('adm-unsaved-stay');
  var unsavedDiscard = document.getElementById('adm-unsaved-discard');

  var linkModal = document.getElementById('adm-modal-link');
  var linkForm = document.getElementById('adm-link-form');
  var linkUrl = document.getElementById('adm-link-url');
  var linkLabel = document.getElementById('adm-link-label');
  var linkCancel = document.getElementById('adm-link-cancel');

  var hookModal = document.getElementById('adm-modal-hook');
  var hookServerState = document.getElementById('adm-hook-server-state');
  var hookForm = document.getElementById('adm-hook-form');
  var hookLocalInput = document.getElementById('adm-hook-local-input');
  var hookCancel = document.getElementById('adm-hook-cancel');

  var state = {
    session: null,
    posts: [],
    filterCat: 'all',
    filterStatus: 'all',
    search: '',
    editingId: null,
    editingPost: null,
    slugLocked: false,
    readTimeManual: false,
    editorMode: 'visual',
    savedRange: null,
    delTarget: null,
    serverHookConfigured: false,
    serverDeployMode: null,
    hasLocalHook: false,
    lastTriggerEl: null,
    isDirty: false,
    initialSnapshot: '',
    refreshPromise: null,
    rollingTimerId: null,
    checkTimerId: null,
    draftTimerId: null,
    pendingDraft: null,
  };

  function slugify(str) {
    return String(str || '')
      .toLowerCase()
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
      .slice(0, 140);
  }

  function stripEmDash(str) {
    return String(str || '').replace(/\u2014/g, ', ').replace(/\u2013/g, '-');
  }

  function formatDateId(ymd) {
    var m = String(ymd || '').match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (!m) return ymd || '-';
    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var mon = months[Math.max(0, parseInt(m[2], 10) - 1)] || m[2];
    return m[3] + ' ' + mon + ' ' + m[1];
  }

  function resolveCoverSrc(url) {
    var s = String(url || '').trim();
    if (!s || /^\s*(javascript|data|vbscript):/i.test(s)) return '';
    if (/^https?:\/\//i.test(s) || s.charAt(0) === '/') return s;
    if (/^[a-z0-9][a-z0-9\-_./]+$/i.test(s)) return '/' + s;
    return '';
  }

  function setBanner(kind, msg) {
    if (!msg) {
      banner.hidden = true;
      return;
    }
    banner.className = 'adm-alert ' + (kind === 'err' ? 'adm-alert-err' : (kind === 'ok' ? 'adm-alert-ok' : 'adm-alert-info'));
    bannerText.textContent = msg;
    banner.hidden = false;
  }

  function sanitizeStoredSession(rawObj) {
    if (!rawObj || !rawObj.access_token) return null;
    var u = rawObj.user && typeof rawObj.user === 'object'
      ? { id: rawObj.user.id || '', email: rawObj.user.email || '' }
      : null;
    return {
      access_token: String(rawObj.access_token),
      refresh_token: rawObj.refresh_token ? String(rawObj.refresh_token) : '',
      expires_at: Number(rawObj.expires_at) || 0,
      user: u,
    };
  }

  function loadSession() {
    try {
      var raw = localStorage.getItem(STORE_KEY);
      if (!raw) return null;
      return sanitizeStoredSession(JSON.parse(raw));
    } catch (e) {
      return null;
    }
  }

  function saveSession(sess) {
    var clean = sanitizeStoredSession(sess);
    state.session = clean;
    try {
      if (clean) localStorage.setItem(STORE_KEY, JSON.stringify(clean));
      else localStorage.removeItem(STORE_KEY);
    } catch (e) {}
  }

  function stopSessionKeepalive() {
    if (state.rollingTimerId) {
      clearInterval(state.rollingTimerId);
      state.rollingTimerId = null;
    }
    if (state.checkTimerId) {
      clearInterval(state.checkTimerId);
      state.checkTimerId = null;
    }
  }

  function startSessionKeepalive() {
    stopSessionKeepalive();
    state.rollingTimerId = setInterval(function () {
      if (state.session) ensureValidSession(true);
    }, ROLLING_REFRESH_MS);
    state.checkTimerId = setInterval(function () {
      if (state.session) ensureValidSession(false);
    }, SESSION_CHECK_MS);
  }

  async function ensureValidSession(forceRefresh) {
    var stored = loadSession();
    if (stored) {
      state.session = stored;
    }
    if (!state.session) return null;

    var nowSec = Math.floor(Date.now() / 1000);
    var remaining = (state.session.expires_at || 0) - nowSec;
    if (!forceRefresh && state.session.expires_at && remaining > REFRESH_MARGIN_SEC) {
      return state.session;
    }
    if (!state.session.refresh_token) {
      if (forceRefresh || remaining <= 0) {
        saveSession(null);
        return null;
      }
      return state.session;
    }

    if (state.refreshPromise) {
      return state.refreshPromise;
    }

    state.refreshPromise = (async function () {
      try {
        var res = await fetch(SB_URL + '/auth/v1/token?grant_type=refresh_token', {
          method: 'POST',
          headers: { 'apikey': SB_KEY, 'Content-Type': 'application/json' },
          body: JSON.stringify({ refresh_token: state.session.refresh_token }),
        });
        if (!res.ok) {
          if (res.status === 400 || res.status === 401 || res.status === 403) {
            saveSession(null);
            return null;
          }
          return remaining > 30 ? state.session : null;
        }
        var data = await res.json();
        var nextSess = sanitizeStoredSession({
          access_token: data.access_token,
          refresh_token: data.refresh_token,
          expires_at: Math.floor(Date.now() / 1000) + (data.expires_in || 3600),
          user: data.user || state.session.user,
        });
        saveSession(nextSess);
        return nextSess;
      } catch (e) {
        return remaining > 0 ? state.session : null;
      } finally {
        state.refreshPromise = null;
      }
    })();

    return state.refreshPromise;
  }

  async function fetchWithAutoRefresh(makeRequest) {
    var sess = await ensureValidSession(false);
    if (!sess) {
      saveSession(null);
      stopSessionKeepalive();
      showLogin('Sesi login habis. Silakan masuk kembali.');
      throw new Error('Sesi login habis. Silakan masuk kembali.');
    }
    var res = await makeRequest(sess);
    if (res.status === 401) {
      var refreshed = await ensureValidSession(true);
      if (refreshed && refreshed.access_token) {
        res = await makeRequest(refreshed);
      }
    }
    return res;
  }

  async function sbFetch(path, opts) {
    var options = opts || {};
    var res = await fetchWithAutoRefresh(function (sess) {
      var headers = Object.assign({
        'apikey': SB_KEY,
        'Authorization': 'Bearer ' + sess.access_token,
      }, options.headers || {});
      return fetch(SB_URL + path, Object.assign({}, options, { headers: headers }));
    });
    if (res.status === 401) {
      saveSession(null);
      stopSessionKeepalive();
      showLogin('Sesi login kedaluwarsa, silakan masuk ulang.');
      throw new Error('Sesi login tidak valid.');
    }
    if (!res.ok) {
      var errTxt = await res.text();
      try {
        var ej = JSON.parse(errTxt);
        errTxt = ej.message || ej.msg || ej.error_description || errTxt;
      } catch (e) {}
      throw new Error(errTxt || ('HTTP ' + res.status));
    }
    if (res.status === 204) return null;
    var ct = res.headers.get('content-type') || '';
    return ct.indexOf('json') >= 0 ? res.json() : res.text();
  }

  function showBoot() {
    viewBoot.hidden = false;
    viewLogin.hidden = true;
    appShell.hidden = true;
    userChip.hidden = true;
    btnLogout.hidden = true;
    btnHookOpen.hidden = true;
  }

  function showLogin(errMsg) {
    viewBoot.hidden = true;
    appShell.hidden = true;
    viewForm.hidden = true;
    state.isDirty = false;
    viewLogin.hidden = false;
    userChip.hidden = true;
    btnLogout.hidden = true;
    btnHookOpen.hidden = true;
    if (errMsg) {
      loginErr.textContent = errMsg;
      loginErr.hidden = false;
    } else {
      loginErr.hidden = true;
    }
  }

  function updateHookStripVisibility() {
    var onListView = !viewList.hidden && viewForm.hidden;
    hookHintStrip.hidden = !onListView || state.serverHookConfigured || state.hasLocalHook;
  }

  function showDashboard() {
    viewBoot.hidden = true;
    viewLogin.hidden = true;
    appShell.hidden = false;
    viewList.hidden = false;
    viewForm.hidden = true;
    state.isDirty = false;
    var email = state.session && state.session.user ? state.session.user.email : 'Admin';
    userChip.textContent = email;
    userChip.hidden = false;
    btnLogout.hidden = false;
    btnHookOpen.hidden = false;
    updateHookStripVisibility();
  }

  function showFormView() {
    viewList.hidden = true;
    viewForm.hidden = false;
    updateHookStripVisibility();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  async function checkDeployConfig() {
    try {
      var r = await fetch('/api/trigger-deploy');
      if (!r.ok) throw new Error('no endpoint');
      var j = await r.json();
      state.serverHookConfigured = Boolean(j && j.configured);
      state.serverDeployMode = (j && j.mode) || null;
    } catch (e) {
      state.serverHookConfigured = false;
      state.serverDeployMode = null;
    }
    var localHook = '';
    try { localHook = localStorage.getItem(HOOK_KEY) || ''; } catch (e) {}
    state.hasLocalHook = Boolean(localHook);
    updateHookStripVisibility();
  }

  async function loadPosts() {
    listMeta.hidden = true;
    listLoading.hidden = false;
    listError.hidden = true;
    listEmpty.hidden = true;
    tableWrap.hidden = true;
    try {
      var rows = await sbFetch('/rest/v1/dw_blog_posts?select=id,slug,title,category,excerpt,cover_url,cover_alt,reading_time,key_takeaways,content_html,faqs,status,published_at,updated_at,author,photo_credit,cta&order=published_at.desc,updated_at.desc');
      state.posts = Array.isArray(rows) ? rows : [];
      listLoading.hidden = true;
      renderMetrics();
      renderPostList();
    } catch (err) {
      listLoading.hidden = true;
      listMeta.hidden = true;
      listErrorMsg.textContent = 'Gagal memuat artikel: ' + (err.message || err);
      listError.hidden = false;
    }
  }

  function renderMetrics() {
    var tot = state.posts.length;
    var pub = state.posts.filter(function (p) { return p.status === 'published'; }).length;
    var drf = tot - pub;
    statTotal.textContent = String(tot);
    statPub.textContent = String(pub);
    statDraft.textContent = String(drf);
  }

  function renderPostList() {
    var q = state.search.trim().toLowerCase();
    var filtered = state.posts.filter(function (p) {
      if (state.filterCat !== 'all' && p.category !== state.filterCat) return false;
      if (state.filterStatus !== 'all' && p.status !== state.filterStatus) return false;
      if (q) {
        var hay = (p.title + ' ' + p.slug + ' ' + p.category).toLowerCase();
        if (hay.indexOf(q) === -1) return false;
      }
      return true;
    });

    listMeta.hidden = false;
    listCount.textContent = 'Menampilkan ' + filtered.length + ' dari ' + state.posts.length + ' artikel';

    tbody.innerHTML = '';
    if (!filtered.length) {
      tableWrap.hidden = true;
      listEmpty.hidden = false;
      return;
    }
    listEmpty.hidden = true;
    tableWrap.hidden = false;

    filtered.forEach(function (post, idx) {
      var tr = document.createElement('tr');

      var tdArt = document.createElement('td');
      var cell = document.createElement('div');
      cell.className = 'adm-post-cell';
      var thWrap = document.createElement('div');
      thWrap.className = 'adm-thumb';
      if (post.cover_url) {
        var im = document.createElement('img');
        im.src = resolveCoverSrc(post.cover_url);
        im.alt = post.cover_alt || post.title;
        im.width = 76;
        im.height = 48;
        im.loading = idx < 6 ? 'eager' : 'lazy';
        thWrap.appendChild(im);
      }
      var info = document.createElement('div');
      info.className = 'adm-post-info';
      var tt = document.createElement('div');
      tt.className = 'adm-post-title';
      tt.textContent = post.title;
      var sl = document.createElement('div');
      sl.className = 'adm-post-slug';
      sl.title = '/blog/' + post.slug;
      sl.textContent = '/blog/' + post.slug + ' (' + (post.reading_time || '5 menit baca') + ')';
      info.appendChild(tt);
      info.appendChild(sl);
      cell.appendChild(thWrap);
      cell.appendChild(info);
      tdArt.appendChild(cell);
      tr.appendChild(tdArt);

      var tdCat = document.createElement('td');
      var catBadge = document.createElement('span');
      catBadge.className = 'adm-badge adm-badge-cat';
      catBadge.textContent = post.category;
      tdCat.appendChild(catBadge);
      tr.appendChild(tdCat);

      var tdSt = document.createElement('td');
      var stBadge = document.createElement('span');
      stBadge.className = 'adm-badge ' + (post.status === 'published' ? 'adm-badge-pub' : 'adm-badge-draft');
      stBadge.textContent = post.status === 'published' ? 'Published' : 'Draft';
      tdSt.appendChild(stBadge);
      tr.appendChild(tdSt);

      var tdDate = document.createElement('td');
      tdDate.className = 'adm-td-date';
      tdDate.textContent = formatDateId(post.published_at);
      tr.appendChild(tdDate);

      var tdAct = document.createElement('td');
      var actWrap = document.createElement('div');
      actWrap.className = 'adm-row-act';

      var editBtn = document.createElement('button');
      editBtn.type = 'button';
      editBtn.className = 'adm-act-btn';
      editBtn.textContent = 'Edit';
      editBtn.addEventListener('click', function () { openEditor(post); });
      actWrap.appendChild(editBtn);

      if (post.status === 'published') {
        var viewA = document.createElement('a');
        viewA.className = 'adm-act-btn';
        viewA.href = '/blog/' + encodeURIComponent(post.slug);
        viewA.target = '_blank';
        viewA.rel = 'noopener';
        viewA.textContent = 'Lihat Live';
        actWrap.appendChild(viewA);
      }

      var delBtn = document.createElement('button');
      delBtn.type = 'button';
      delBtn.className = 'adm-act-btn adm-act-del';
      delBtn.textContent = 'Hapus';
      delBtn.addEventListener('click', function () { openDeleteModal(post, delBtn); });
      actWrap.appendChild(delBtn);

      tdAct.appendChild(actWrap);
      tr.appendChild(tdAct);
      tbody.appendChild(tr);
    });
  }

  function addTakeawayRow(val) {
    var row = document.createElement('div');
    row.className = 'adm-dyn-item';
    var fields = document.createElement('div');
    fields.className = 'adm-dyn-fields';
    var inp = document.createElement('input');
    inp.type = 'text';
    inp.className = 'adm-takeaway-input';
    inp.placeholder = 'Poin ringkas inti artikel...';
    inp.value = val || '';
    inp.addEventListener('input', updateWordStats);
    fields.appendChild(inp);

    var del = document.createElement('button');
    del.type = 'button';
    del.className = 'adm-dyn-del';
    del.setAttribute('aria-label', 'Hapus poin ringkasan');
    del.textContent = '×';
    del.addEventListener('click', function () {
      row.remove();
      updateWordStats();
      syncDirtyState();
    });
    row.appendChild(fields);
    row.appendChild(del);
    takeawaysWrap.appendChild(row);
  }

  function addFaqRow(item) {
    var faq = item || { q: '', a: '' };
    var row = document.createElement('div');
    row.className = 'adm-dyn-item';
    var fields = document.createElement('div');
    fields.className = 'adm-dyn-fields';

    var qInp = document.createElement('input');
    qInp.type = 'text';
    qInp.className = 'adm-faq-q';
    qInp.placeholder = 'Pertanyaan FAQ...';
    qInp.value = faq.q || '';

    var aInp = document.createElement('textarea');
    aInp.rows = 2;
    aInp.className = 'adm-faq-a';
    aInp.placeholder = 'Jawaban langsung 2-3 kalimat...';
    aInp.value = faq.a || '';

    qInp.addEventListener('input', updateWordStats);
    aInp.addEventListener('input', updateWordStats);
    fields.appendChild(qInp);
    fields.appendChild(aInp);

    var del = document.createElement('button');
    del.type = 'button';
    del.className = 'adm-dyn-del';
    del.setAttribute('aria-label', 'Hapus pasangan FAQ');
    del.textContent = '×';
    del.addEventListener('click', function () {
      row.remove();
      updateWordStats();
      syncDirtyState();
    });
    row.appendChild(fields);
    row.appendChild(del);
    faqsWrap.appendChild(row);
  }

  function setCoverPreview(url) {
    var src = resolveCoverSrc(url);
    if (src) {
      covImg.src = src;
      covImg.hidden = false;
      covEmpty.hidden = true;
    } else {
      covImg.hidden = true;
      covEmpty.hidden = false;
    }
  }

  function unwrapHeadingLists(root) {
    root.querySelectorAll('h1,h2,h3,h4,h5,h6,p').forEach(function (hd) {
      var nested = hd.querySelector('ul,ol');
      if (!nested || !hd.parentNode) return;
      hd.querySelectorAll('ul,ol').forEach(function (listEl) {
        if (listEl.parentNode === hd || hd.contains(listEl)) {
          hd.parentNode.insertBefore(listEl, hd.nextSibling);
        }
      });
      if (!hd.textContent.replace(/[\u200B\s]+/g, '')) {
        hd.remove();
      }
    });
  }

  function stripWhitespaceNodesBetweenBlocks(root) {
    [].slice.call(root.childNodes).forEach(function (n) {
      if (n.nodeType === 3 && !n.nodeValue.trim()) {
        n.remove();
      } else if (n.nodeType === 1 && /^(UL|OL)$/i.test(n.tagName)) {
        [].slice.call(n.childNodes).forEach(function (c) {
          if (c.nodeType === 3 && !c.nodeValue.trim()) c.remove();
        });
      }
    });
  }

  function sanitizeEditorHtml(rawHtml) {
    var tmp = document.createElement('div');
    tmp.innerHTML = stripEmDash(rawHtml || '');
    tmp.querySelectorAll('script,style,iframe,object,embed,svg,math,form,input,textarea,button,meta,link,base,noscript,template').forEach(function (el) { el.remove(); });
    tmp.querySelectorAll('*').forEach(function (el) {
      [].slice.call(el.attributes).forEach(function (attr) {
        var n = attr.name.toLowerCase();
        var v = String(attr.value || '').trim();
        if (n.indexOf('on') === 0 || n === 'style' || n === 'srcdoc' || n === 'formaction') {
          el.removeAttribute(attr.name);
        } else if (n === 'href' || n === 'src' || n === 'xlink:href' || n === 'action') {
          if (/^\s*(javascript|data|vbscript):/i.test(v)) el.removeAttribute(attr.name);
        }
      });
    });
    unwrapHeadingLists(tmp);
    stripWhitespaceNodesBetweenBlocks(tmp);
    var plainCheck = (tmp.textContent || '').replace(/[\u200B\s]+/g, '');
    if (!plainCheck && !tmp.querySelector('img,table,ul,ol')) {
      return '';
    }
    return tmp.innerHTML.trim();
  }

  function serializeAttrList(el) {
    var out = '';
    for (var i = 0; i < el.attributes.length; i++) {
      var a = el.attributes[i];
      out += ' ' + a.name + '="' + String(a.value).replace(/"/g, '&quot;') + '"';
    }
    return out;
  }

  function formatListBlock(listEl, indent) {
    var tag = listEl.tagName.toLowerCase();
    var lines = [indent + '<' + tag + serializeAttrList(listEl) + '>'];
    [].slice.call(listEl.children).forEach(function (child) {
      if (child.tagName && child.tagName.toLowerCase() === 'li') {
        var clone = child.cloneNode(true);
        var subLists = [];
        [].slice.call(clone.children).forEach(function (sub) {
          if (/^(UL|OL)$/i.test(sub.tagName)) {
            subLists.push(sub.cloneNode(true));
            sub.remove();
          }
        });
        var inner = clone.innerHTML.replace(/\s*\n\s*/g, ' ').trim();
        if (subLists.length) {
          lines.push(indent + '  <li>' + inner);
          subLists.forEach(function (sl) { lines.push(formatListBlock(sl, indent + '    ')); });
          lines.push(indent + '  </li>');
        } else {
          lines.push(indent + '  <li>' + inner + '</li>');
        }
      }
    });
    lines.push(indent + '</' + tag + '>');
    return lines.join('\n');
  }

  function formatHtmlPretty(rawHtml) {
    var clean = sanitizeEditorHtml(rawHtml);
    if (!clean) return '';
    var tmp = document.createElement('div');
    tmp.innerHTML = clean;
    stripWhitespaceNodesBetweenBlocks(tmp);
    var blocks = [];
    [].slice.call(tmp.childNodes).forEach(function (node) {
      if (node.nodeType === 3) {
        var txt = (node.nodeValue || '').trim();
        if (txt) blocks.push('<p>' + txt.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</p>');
        return;
      }
      if (node.nodeType !== 1) return;
      var tag = node.tagName.toLowerCase();
      if (tag === 'ul' || tag === 'ol') {
        blocks.push(formatListBlock(node, ''));
        return;
      }
      var inner = node.innerHTML.replace(/\s*\n\s*/g, ' ').trim();
      blocks.push('<' + tag + serializeAttrList(node) + '>' + inner + '</' + tag + '>');
    });
    return blocks.join('\n\n');
  }

  function syncEditorEmptyState() {
    var plain = (rteEl.textContent || '').replace(/[\u200B\s]+/g, '');
    var hasBlockMedia = Boolean(rteEl.querySelector('img,table,ul,ol'));
    rteEl.classList.toggle('is-empty', !plain && !hasBlockMedia);
  }

  function syncHtmlFromEditor() {
    if (state.editorMode === 'visual') {
      fHtml.value = sanitizeEditorHtml(rteEl.innerHTML);
    }
  }

  function getFormSnapshot() {
    var htmlVal = sanitizeEditorHtml(state.editorMode === 'visual' ? rteEl.innerHTML : fHtml.value);
    var tks = [];
    takeawaysWrap.querySelectorAll('.adm-takeaway-input').forEach(function (i) { tks.push(i.value || ''); });
    var fqs = [];
    faqsWrap.querySelectorAll('.adm-dyn-item').forEach(function (r) {
      var q = (r.querySelector('.adm-faq-q') || {}).value || '';
      var a = (r.querySelector('.adm-faq-a') || {}).value || '';
      fqs.push(q + '\u0000' + a);
    });
    return JSON.stringify([
      fTitle.value || '',
      fSlug.value || '',
      fCategory.value || '',
      fDate.value || '',
      fReadTime.value || '',
      fAuthor.value || '',
      fExcerpt.value || '',
      fCoverUrl.value || '',
      fCoverAlt.value || '',
      fPhotoCredit.value || '',
      tks,
      fqs,
      htmlVal,
    ]);
  }

  function collectEditorDraftState() {
    var htmlVal = sanitizeEditorHtml(state.editorMode === 'visual' ? rteEl.innerHTML : fHtml.value);
    var tks = [];
    takeawaysWrap.querySelectorAll('.adm-takeaway-input').forEach(function (i) { tks.push(i.value || ''); });
    var fqs = [];
    faqsWrap.querySelectorAll('.adm-dyn-item').forEach(function (r) {
      var q = (r.querySelector('.adm-faq-q') || {}).value || '';
      var a = (r.querySelector('.adm-faq-a') || {}).value || '';
      fqs.push({ q: q, a: a });
    });
    return {
      editingId: state.editingId || null,
      updatedAt: Date.now(),
      title: fTitle.value || '',
      slug: fSlug.value || '',
      category: fCategory.value || 'Website UMKM',
      published_at: fDate.value || '',
      reading_time: fReadTime.value || '',
      author: fAuthor.value || '',
      excerpt: fExcerpt.value || '',
      cover_url: fCoverUrl.value || '',
      cover_alt: fCoverAlt.value || '',
      photo_credit: fPhotoCredit.value || '',
      key_takeaways: tks,
      faqs: fqs,
      content_html: htmlVal,
    };
  }

  function saveLocalDraftAutosave() {
    if (viewForm.hidden || !state.isDirty) return;
    try {
      localStorage.setItem(DRAFT_KEY, JSON.stringify(collectEditorDraftState()));
    } catch (e) {}
  }

  function loadLocalDraftAutosave() {
    try {
      var raw = localStorage.getItem(DRAFT_KEY);
      if (!raw) return null;
      var obj = JSON.parse(raw);
      return obj && typeof obj === 'object' ? obj : null;
    } catch (e) {
      return null;
    }
  }

  function clearLocalDraftAutosave() {
    if (state.draftTimerId) {
      clearTimeout(state.draftTimerId);
      state.draftTimerId = null;
    }
    state.pendingDraft = null;
    if (draftRecoverBar) draftRecoverBar.hidden = true;
    try {
      localStorage.removeItem(DRAFT_KEY);
    } catch (e) {}
  }

  function scheduleDraftAutosave() {
    if (state.draftTimerId) {
      clearTimeout(state.draftTimerId);
      state.draftTimerId = null;
    }
    if (viewForm.hidden || !state.isDirty) return;
    state.draftTimerId = setTimeout(function () {
      state.draftTimerId = null;
      saveLocalDraftAutosave();
    }, 450);
  }

  function applyDraftToForm(draft) {
    if (!draft) return;
    fTitle.value = draft.title || '';
    fSlug.value = draft.slug || '';
    state.slugLocked = Boolean(draft.slug);
    if (draft.category) fCategory.value = draft.category;
    if (draft.published_at) fDate.value = draft.published_at;
    if (draft.reading_time) {
      fReadTime.value = draft.reading_time;
      state.readTimeManual = true;
    }
    if (draft.author) fAuthor.value = draft.author;
    fExcerpt.value = draft.excerpt || '';
    fCoverUrl.value = draft.cover_url || '';
    fCoverAlt.value = draft.cover_alt || '';
    fPhotoCredit.value = draft.photo_credit || '';
    setCoverPreview(draft.cover_url || '');

    var cleanHtml = sanitizeEditorHtml(draft.content_html || '');
    rteEl.innerHTML = cleanHtml;
    fHtml.value = formatHtmlPretty(cleanHtml);

    takeawaysWrap.innerHTML = '';
    var tks = Array.isArray(draft.key_takeaways) && draft.key_takeaways.length ? draft.key_takeaways : ['', '', ''];
    tks.forEach(function (t) { addTakeawayRow(t); });

    faqsWrap.innerHTML = '';
    var fqs = Array.isArray(draft.faqs) && draft.faqs.length ? draft.faqs : [{ q: '', a: '' }];
    fqs.forEach(function (fq) { addFaqRow(fq); });

    updateSlugSeoIndicator();
    updateWordStats();
  }

  function syncDirtyState() {
    if (viewForm.hidden) {
      state.isDirty = false;
      return;
    }
    state.isDirty = getFormSnapshot() !== state.initialSnapshot;
    if (state.isDirty) scheduleDraftAutosave();
  }

  function updateSlugSeoIndicator() {
    if (!fSlugSeo) return;
    var val = (fSlug.value || '').trim();
    var len = val.length;
    var tooLong = len > 75;
    fSlugSeo.classList.toggle('warn', tooLong);
    fSlugSeo.textContent = tooLong
      ? len + '/75 karakter (disarankan <= 75 untuk SEO)'
      : len + '/75 karakter (ideal SEO)';
  }

  function updateWordStats() {
    syncEditorEmptyState();
    var htmlStr = state.editorMode === 'visual' ? rteEl.innerHTML : fHtml.value;
    var tmp = document.createElement('div');
    tmp.innerHTML = htmlStr || '';
    var text = [fTitle.value || '', tmp.textContent || ''].join(' ');
    takeawaysWrap.querySelectorAll('.adm-takeaway-input').forEach(function (i) { text += ' ' + i.value; });
    faqsWrap.querySelectorAll('.adm-faq-q, .adm-faq-a').forEach(function (i) { text += ' ' + i.value; });
    var cleaned = text.replace(/\s+/g, ' ').trim();
    var wc = cleaned ? cleaned.split(' ').length : 0;
    var mins = Math.max(1, Math.ceil(wc / 180));
    wordStats.textContent = wc + ' kata (estimasi ' + mins + ' menit baca)';
    if (!state.readTimeManual) {
      fReadTime.value = mins + ' menit baca';
    }
    var exLen = (fExcerpt.value || '').trim().length;
    fExcerptCount.textContent = exLen + ' karakter';
    syncDirtyState();
  }

  function switchEditorMode(mode) {
    if (mode === state.editorMode) return;
    if (mode === 'html') {
      fHtml.value = formatHtmlPretty(rteEl.innerHTML);
      rteEl.hidden = true;
      rteBar.hidden = true;
      fHtml.hidden = false;
      tabVisual.classList.remove('on'); tabVisual.setAttribute('aria-selected', 'false');
      tabHtml.classList.add('on'); tabHtml.setAttribute('aria-selected', 'true');
    } else {
      rteEl.innerHTML = sanitizeEditorHtml(fHtml.value);
      fHtml.hidden = true;
      rteEl.hidden = false;
      rteBar.hidden = false;
      tabHtml.classList.remove('on'); tabHtml.setAttribute('aria-selected', 'false');
      tabVisual.classList.add('on'); tabVisual.setAttribute('aria-selected', 'true');
      syncEditorEmptyState();
    }
    state.editorMode = mode;
    updateWordStats();
  }

  function setFormStatusBadge(post) {
    if (!formStatusBadge) return;
    if (!post) {
      formStatusBadge.className = 'adm-badge adm-badge-draft';
      formStatusBadge.textContent = 'Status: Draft Baru';
    } else if (post.status === 'published') {
      formStatusBadge.className = 'adm-badge adm-badge-pub';
      formStatusBadge.textContent = 'Status: Published';
    } else {
      formStatusBadge.className = 'adm-badge adm-badge-draft';
      formStatusBadge.textContent = 'Status: Draft';
    }
  }

  function openEditor(post) {
    formErr.hidden = true;
    uploadStatus.textContent = '';
    state.editingId = post ? post.id : null;
    state.editingPost = post || null;
    state.slugLocked = Boolean(post);
    state.readTimeManual = Boolean(post && post.reading_time);

    switchEditorMode('visual');
    setFormStatusBadge(post);

    if (post) {
      formTitleHeading.textContent = 'Edit Artikel';
      fTitle.value = post.title || '';
      fSlug.value = post.slug || '';
      fCategory.value = post.category || 'Website UMKM';
      fDate.value = (post.published_at || '').slice(0, 10) || new Date().toISOString().slice(0, 10);
      fReadTime.value = post.reading_time || '5 menit baca';
      fAuthor.value = post.author || 'Tim Dunia Website';
      fExcerpt.value = post.excerpt || '';
      fCoverUrl.value = post.cover_url || '';
      fCoverAlt.value = post.cover_alt || '';
      fPhotoCredit.value = post.photo_credit || '';
      setCoverPreview(post.cover_url || '');
      rteEl.innerHTML = sanitizeEditorHtml(post.content_html || '');
      fHtml.value = formatHtmlPretty(rteEl.innerHTML);

      formPreviewLink.href = '/blog/' + encodeURIComponent(post.slug);
      formPreviewLink.hidden = post.status !== 'published';
    } else {
      formTitleHeading.textContent = 'Tulis Artikel Baru';
      fTitle.value = '';
      fSlug.value = '';
      fCategory.selectedIndex = 0;
      fDate.value = new Date().toISOString().slice(0, 10);
      fReadTime.value = '1 menit baca';
      fAuthor.value = 'Tim Dunia Website';
      fExcerpt.value = '';
      fCoverUrl.value = '';
      fCoverAlt.value = '';
      fPhotoCredit.value = '';
      setCoverPreview('');
      rteEl.innerHTML = '';
      fHtml.value = '';
      formPreviewLink.hidden = true;
    }

    takeawaysWrap.innerHTML = '';
    var tks = post && Array.isArray(post.key_takeaways) && post.key_takeaways.length ? post.key_takeaways : ['', '', ''];
    tks.forEach(function (t) { addTakeawayRow(t); });

    faqsWrap.innerHTML = '';
    var fqs = post && Array.isArray(post.faqs) && post.faqs.length ? post.faqs : [{ q: '', a: '' }];
    fqs.forEach(function (fq) { addFaqRow(fq); });

    updateSlugSeoIndicator();
    syncEditorEmptyState();
    showFormView();
    state.initialSnapshot = getFormSnapshot();
    updateWordStats();
    state.initialSnapshot = getFormSnapshot();
    state.isDirty = false;

    state.pendingDraft = null;
    if (draftRecoverBar) draftRecoverBar.hidden = true;
    var savedDraft = loadLocalDraftAutosave();
    var targetId = post ? post.id : null;
    if (savedDraft && (savedDraft.editingId || null) === targetId) {
      var hasContent = Boolean((savedDraft.title || '').trim() || (savedDraft.excerpt || '').trim() || (savedDraft.content_html || '').replace(/<[^>]+>/g, '').trim());
      if (hasContent && draftRecoverBar) {
        state.pendingDraft = savedDraft;
        var dt = savedDraft.updatedAt ? new Date(savedDraft.updatedAt).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '';
        if (draftRecoverMsg) {
          draftRecoverMsg.textContent = 'Draf sementara ditemukan' + (dt ? ' (' + dt + ' WIB)' : '') + '. Pulihkan tulisan yang belum tersimpan?';
        }
        draftRecoverBar.hidden = false;
      }
    }
    fTitle.focus();
  }

  /* Client-side 16:10 WebP Resize & Supabase Storage Upload */
  function compressImageToWebP(file) {
    return new Promise(function (resolve, reject) {
      var img = new Image();
      var objUrl = URL.createObjectURL(file);
      img.onload = function () {
        URL.revokeObjectURL(objUrl);
        var targetW = Math.min(1200, Math.max(680, img.naturalWidth || 1200));
        var targetH = Math.round(targetW * 10 / 16);
        var canvas = document.createElement('canvas');
        canvas.width = targetW;
        canvas.height = targetH;
        var ctx = canvas.getContext('2d');
        // Object-fit: cover top-center crop for clean 16:10 proportion
        var srcRatio = img.naturalWidth / Math.max(1, img.naturalHeight);
        var dstRatio = targetW / targetH;
        var sx = 0, sy = 0, sw = img.naturalWidth, sh = img.naturalHeight;
        if (srcRatio > dstRatio) {
          sw = Math.round(sh * dstRatio);
          sx = Math.round((img.naturalWidth - sw) / 2);
        } else if (srcRatio < dstRatio) {
          sh = Math.round(sw / dstRatio);
          sy = Math.round((img.naturalHeight - sh) * 0.25);
        }
        ctx.drawImage(img, sx, sy, sw, sh, 0, 0, targetW, targetH);

        canvas.toBlob(function (blob) {
          if (!blob) return reject(new Error('Browser gagal mengonversi gambar ke WebP.'));
          resolve({ blob: blob, width: targetW, height: targetH });
        }, 'image/webp', 0.84);
      };
      img.onerror = function () {
        URL.revokeObjectURL(objUrl);
        reject(new Error('File gambar rusak atau format tidak didukung.'));
      };
      img.src = objUrl;
    });
  }

  async function handleCoverUpload(file) {
    if (!file) return;
    if (!/^image\/(jpeg|png|webp)$/i.test(file.type)) {
      uploadStatus.style.color = '#9F1239';
      uploadStatus.textContent = 'Format harus JPG, PNG, atau WebP.';
      return;
    }
    uploadStatus.style.color = '#1E3A8A';
    uploadStatus.textContent = 'Mengompres foto ke WebP 16:10...';
    try {
      var compressed = await compressImageToWebP(file);
      var kb = Math.round(compressed.blob.size / 1024);
      uploadStatus.textContent = 'Mengunggah (' + compressed.width + 'x' + compressed.height + ' px, ' + kb + ' KB) ke Supabase Storage...';
      var baseName = slugify(fSlug.value || fTitle.value || file.name.replace(/\.[^.]+$/, '')) || 'cover';
      var objectName = baseName + '-' + Date.now() + '.webp';
      var upRes = await fetchWithAutoRefresh(function (sess) {
        return fetch(SB_URL + '/storage/v1/object/blog-covers/' + encodeURIComponent(objectName), {
          method: 'POST',
          headers: {
            'apikey': SB_KEY,
            'Authorization': 'Bearer ' + sess.access_token,
            'Content-Type': 'image/webp',
            'x-upsert': 'true',
          },
          body: compressed.blob,
        });
      });
      if (!upRes.ok) {
        var ut = await upRes.text();
        throw new Error(ut || ('Upload gagal HTTP ' + upRes.status));
      }
      var publicUrl = SB_URL + '/storage/v1/object/public/blog-covers/' + encodeURIComponent(objectName);
      fCoverUrl.value = publicUrl;
      setCoverPreview(publicUrl);
      if (!fCoverAlt.value.trim() && fTitle.value.trim()) {
        fCoverAlt.value = 'Ilustrasi foto artikel ' + fTitle.value.trim();
      }
      uploadStatus.style.color = '#065F46';
      uploadStatus.textContent = 'Berhasil diunggah (' + compressed.width + 'x' + compressed.height + ' WebP, ' + kb + ' KB).';
      syncDirtyState();
    } catch (err) {
      uploadStatus.style.color = '#9F1239';
      uploadStatus.textContent = 'Gagal unggah cover: ' + (err.message || err);
    }
  }

  /* Trigger Live Static Deploy */
  async function triggerLiveDeploy(silentIfUnconfigured) {
    var localHook = '';
    try { localHook = localStorage.getItem(HOOK_KEY) || ''; } catch (e) {}

    btnDeploy.disabled = true;
    var origLbl = btnDeploy.textContent;
    btnDeploy.textContent = 'Memicu Deploy...';
    try {
      var res = await fetchWithAutoRefresh(function (sess) {
        return fetch('/api/trigger-deploy', {
          method: 'POST',
          headers: {
            'Authorization': 'Bearer ' + sess.access_token,
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({ hookUrl: localHook || undefined }),
        });
      });
      var data = await res.json().catch(function () { return {}; });
      if (res.ok && data.ok) {
        setBanner('ok', 'Deploy live dipicu (' + (data.via || 'Vercel Deploy Hook') + '). Halaman /blog akan terbarui sekitar 30-60 detik.');
      } else if (data.code === 'DEPLOY_HOOK_NOT_CONFIGURED' && silentIfUnconfigured) {
        setBanner('ok', 'Artikel tersimpan Published di Supabase. Pasang VERCEL_DEPLOY_HOOK_URL di Vercel agar tombol Publish otomatis me-rebuild situs live.');
      } else {
        setBanner('err', data.message || 'Gagal memicu Deploy Hook. Pastikan VERCEL_DEPLOY_HOOK_URL valid di Pengaturan Deploy.');
      }
    } catch (e) {
      if (!silentIfUnconfigured) {
        setBanner('err', 'Endpoint /api/trigger-deploy tidak merespons. Gunakan Pengaturan Deploy atau jalankan workflow GitHub Actions.');
      }
    } finally {
      btnDeploy.disabled = false;
      btnDeploy.textContent = origLbl;
    }
  }

  /* Save Post (Draft or Published) */
  async function savePost(targetStatus) {
    formErr.hidden = true;
    syncHtmlFromEditor();

    var title = stripEmDash(fTitle.value).trim();
    var slug = slugify(fSlug.value || title);
    var cat = fCategory.value;
    var excerpt = stripEmDash(fExcerpt.value).trim();
    var coverUrl = fCoverUrl.value.trim();
    var coverAlt = stripEmDash(fCoverAlt.value).trim();
    var html = sanitizeEditorHtml(fHtml.value);
    var plainText = html.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();

    if (!title) return showFormErr('Judul artikel wajib diisi.');
    if (!slug) return showFormErr('Slug URL wajib diisi.');
    if (!excerpt) return showFormErr('Ringkasan singkat (excerpt) wajib diisi.');
    if (!coverAlt) return showFormErr('Teks Alt Gambar (SEO) wajib diisi.');
    if (plainText.length < 20) return showFormErr('Isi artikel terlalu singkat, silakan lengkapi konten terlebih dahulu.');

    fSlug.value = slug;
    updateSlugSeoIndicator();

    var takeaways = [];
    takeawaysWrap.querySelectorAll('.adm-takeaway-input').forEach(function (inp) {
      var v = stripEmDash(inp.value).trim();
      if (v) takeaways.push(v);
    });

    var faqs = [];
    faqsWrap.querySelectorAll('.adm-dyn-item').forEach(function (row) {
      var q = stripEmDash((row.querySelector('.adm-faq-q') || {}).value || '').trim();
      var a = stripEmDash((row.querySelector('.adm-faq-a') || {}).value || '').trim();
      if (q && a) faqs.push({ q: q, a: a });
    });

    var payload = {
      title: title,
      slug: slug,
      category: cat,
      excerpt: excerpt,
      cover_url: coverUrl,
      cover_alt: coverAlt,
      reading_time: stripEmDash(fReadTime.value).trim() || '5 menit baca',
      key_takeaways: takeaways,
      content_html: html,
      faqs: faqs,
      status: targetStatus,
      published_at: fDate.value || new Date().toISOString().slice(0, 10),
      author: stripEmDash(fAuthor.value).trim() || 'Tim Dunia Website',
      photo_credit: stripEmDash(fPhotoCredit.value).trim(),
      updated_at: new Date().toISOString(),
    };
    if (state.editingPost && state.editingPost.cta) {
      payload.cta = state.editingPost.cta;
    }

    btnSaveDraft.disabled = true;
    btnSavePublish.disabled = true;
    try {
      if (state.editingId) {
        await sbFetch('/rest/v1/dw_blog_posts?id=eq.' + encodeURIComponent(state.editingId), {
          method: 'PATCH',
          headers: { 'Content-Type': 'application/json', 'Prefer': 'return=representation' },
          body: JSON.stringify(payload),
        });
      } else {
        await sbFetch('/rest/v1/dw_blog_posts', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Prefer': 'return=representation' },
          body: JSON.stringify(payload),
        });
      }

      state.isDirty = false;
      clearLocalDraftAutosave();
      await loadPosts();
      showDashboard();
      if (targetStatus === 'published') {
        setBanner('ok', 'Artikel "' + title + '" berhasil disimpan sebagai Published.');
        await triggerLiveDeploy(true);
      } else {
        setBanner('ok', 'Artikel "' + title + '" berhasil disimpan ke Draft (belum tayang ke publik).');
      }
    } catch (err) {
      showFormErr('Gagal menyimpan artikel: ' + (err.message || err));
    } finally {
      btnSaveDraft.disabled = false;
      btnSavePublish.disabled = false;
    }
  }

  function showFormErr(msg) {
    formErr.textContent = msg;
    formErr.hidden = false;
    formErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  /* Modal Helpers (Keyboard Escape & Focus Restore) */
  function openModal(modal, focusEl, trigger) {
    state.lastTriggerEl = trigger || document.activeElement;
    modal.hidden = false;
    if (focusEl) focusEl.focus();
  }

  function closeModal(modal, skipFocusRestore) {
    modal.hidden = true;
    if (!skipFocusRestore && state.lastTriggerEl && typeof state.lastTriggerEl.focus === 'function') {
      state.lastTriggerEl.focus();
    }
    state.lastTriggerEl = null;
  }

  function openDeleteModal(post, trigger) {
    state.delTarget = post;
    delName.textContent = '"' + post.title + '"';
    openModal(delModal, delCancel, trigger);
  }

  /* Editor Toolbar Actions */
  function saveSelection() {
    var sel = window.getSelection();
    if (sel && sel.rangeCount > 0 && rteEl.contains(sel.anchorNode)) {
      state.savedRange = sel.getRangeAt(0).cloneRange();
    }
  }

  function restoreSelection() {
    if (!state.savedRange) return;
    var sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(state.savedRange);
  }

  function isSelectionInsideHeading() {
    var sel = window.getSelection();
    if (!sel || !sel.rangeCount) return false;
    var node = sel.anchorNode;
    var cur = node && node.nodeType === 3 ? node.parentElement : node;
    while (cur && cur !== rteEl) {
      if (/^H[1-6]$/i.test(cur.tagName)) return true;
      cur = cur.parentElement;
    }
    return false;
  }

  function ensureTrailingSpaceAfterLink(anchor) {
    if (!anchor || !anchor.parentNode) return;
    var sib = anchor.nextSibling;
    while (sib && sib.nodeType === 3 && sib.nodeValue === '') {
      sib = sib.nextSibling;
    }
    var sel = window.getSelection();
    var r = document.createRange();
    if (sib && sib.nodeType === 3 && sib.nodeValue) {
      var ch = sib.nodeValue.charAt(0);
      if (!/[\s.,!?;:)\]\u00A0]/.test(ch)) {
        sib.nodeValue = ' ' + sib.nodeValue;
        r.setStart(sib, 1);
      } else if (/[\s\u00A0]/.test(ch)) {
        r.setStart(sib, 1);
      } else {
        r.setStartAfter(anchor);
      }
    } else {
      var sp = document.createTextNode(' ');
      anchor.parentNode.insertBefore(sp, anchor.nextSibling);
      r.setStart(sp, 1);
    }
    r.collapse(true);
    if (sel) {
      sel.removeAllRanges();
      sel.addRange(r);
    }
  }

  function execFormat(cmd) {
    rteEl.focus();
    if (cmd === 'h2' || cmd === 'h3' || cmd === 'p') {
      document.execCommand('formatBlock', false, cmd === 'p' ? 'P' : cmd.toUpperCase());
    } else if (cmd === 'bold') {
      document.execCommand('bold', false, null);
    } else if (cmd === 'italic') {
      document.execCommand('italic', false, null);
    } else if (cmd === 'ul' || cmd === 'ol') {
      if (isSelectionInsideHeading()) {
        document.execCommand('formatBlock', false, 'P');
      }
      document.execCommand(cmd === 'ul' ? 'insertUnorderedList' : 'insertOrderedList', false, null);
      unwrapHeadingLists(rteEl);
    } else if (cmd === 'link') {
      saveSelection();
      var selText = window.getSelection() ? window.getSelection().toString().trim() : '';
      linkUrl.value = '';
      linkLabel.value = selText;
      openModal(linkModal, linkUrl);
      return;
    }
    updateWordStats();
  }

  /* Wire Event Listeners */
  passToggle.addEventListener('click', function () {
    var show = loginPass.type === 'password';
    loginPass.type = show ? 'text' : 'password';
    passToggle.textContent = show ? 'Tutup' : 'Lihat';
    passToggle.setAttribute('aria-pressed', show ? 'true' : 'false');
  });

  loginForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    loginErr.hidden = true;
    var email = loginEmail.value.trim();
    var pw = loginPass.value;
    if (!email || !pw) {
      loginErr.textContent = 'Email dan kata sandi wajib diisi.';
      loginErr.hidden = false;
      return;
    }
    if (!SB_URL || !SB_KEY) {
      loginErr.textContent = 'Konfigurasi SUPABASE_URL atau SUPABASE_ANON_KEY belum terbaca di build ini.';
      loginErr.hidden = false;
      return;
    }
    loginBtn.disabled = true;
    loginBtn.textContent = 'Memproses login...';
    try {
      var res = await fetch(SB_URL + '/auth/v1/token?grant_type=password', {
        method: 'POST',
        headers: { 'apikey': SB_KEY, 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email, password: pw }),
      });
      var data = await res.json();
      if (!res.ok) {
        throw new Error(data.error_description || data.msg || 'Email atau kata sandi salah.');
      }
      saveSession({
        access_token: data.access_token,
        refresh_token: data.refresh_token,
        expires_at: Math.floor(Date.now() / 1000) + (data.expires_in || 3600),
        user: data.user,
      });
      loginPass.value = '';
      startSessionKeepalive();
      showDashboard();
      await Promise.all([checkDeployConfig(), loadPosts()]);
    } catch (err) {
      loginErr.textContent = 'Login gagal: ' + (err.message || 'Periksa email dan kata sandi.');
      loginErr.hidden = false;
    } finally {
      loginBtn.disabled = false;
      loginBtn.textContent = 'Masuk ke Dashboard';
    }
  });

  btnLogout.addEventListener('click', async function () {
    stopSessionKeepalive();
    clearLocalDraftAutosave();
    var sess = state.session || loadSession();
    if (sess && SB_URL && SB_KEY) {
      try {
        var validSess = await ensureValidSession(false);
        var tok = (validSess && validSess.access_token) || sess.access_token;
        if (tok) {
          await fetch(SB_URL + '/auth/v1/logout', {
            method: 'POST',
            headers: { 'apikey': SB_KEY, 'Authorization': 'Bearer ' + tok },
          });
        }
      } catch (e) {}
    }
    state.editingId = null;
    state.editingPost = null;
    state.isDirty = false;
    saveSession(null);
    setBanner('', '');
    showLogin('');
  });

  bannerClose.addEventListener('click', function () { banner.hidden = true; });
  btnRetry.addEventListener('click', loadPosts);
  btnResetFilter.addEventListener('click', function () {
    state.filterCat = 'all';
    state.filterStatus = 'all';
    state.search = '';
    searchInput.value = '';
    searchClear.hidden = true;
    statusFilter.value = 'all';
    catFilters.querySelectorAll('button').forEach(function (b) {
      var on = b.dataset.cat === 'all';
      b.classList.toggle('on', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    renderPostList();
  });

  catFilters.addEventListener('click', function (e) {
    var btn = e.target.closest('button[data-cat]');
    if (!btn) return;
    state.filterCat = btn.dataset.cat || 'all';
    catFilters.querySelectorAll('button').forEach(function (b) {
      var on = b === btn;
      b.classList.toggle('on', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    renderPostList();
  });

  searchInput.addEventListener('input', function () {
    state.search = searchInput.value;
    searchClear.hidden = searchInput.value.length === 0;
    renderPostList();
  });
  searchClear.addEventListener('click', function () {
    searchInput.value = '';
    state.search = '';
    searchClear.hidden = true;
    renderPostList();
    searchInput.focus();
  });
  statusFilter.addEventListener('change', function () {
    state.filterStatus = statusFilter.value;
    renderPostList();
  });

  btnNew.addEventListener('click', function () { openEditor(null); });
  btnBack.addEventListener('click', function () {
    syncDirtyState();
    if (state.isDirty) {
      openModal(unsavedModal, unsavedStay, btnBack);
      return;
    }
    showDashboard();
  });
  btnDeploy.addEventListener('click', function () { triggerLiveDeploy(false); });

  fTitle.addEventListener('input', function () {
    if (!state.slugLocked) {
      fSlug.value = slugify(fTitle.value);
      updateSlugSeoIndicator();
    }
    updateWordStats();
  });
  fSlug.addEventListener('input', function () {
    state.slugLocked = true;
    updateSlugSeoIndicator();
    syncDirtyState();
  });
  btnRegenSlug.addEventListener('click', function () {
    state.slugLocked = false;
    fSlug.value = slugify(fTitle.value);
    updateSlugSeoIndicator();
    syncDirtyState();
  });
  fExcerpt.addEventListener('input', updateWordStats);
  fCategory.addEventListener('change', syncDirtyState);
  fDate.addEventListener('change', syncDirtyState);
  fDate.addEventListener('input', syncDirtyState);
  fReadTime.addEventListener('input', function () {
    state.readTimeManual = fReadTime.value.trim() !== '';
    syncDirtyState();
  });
  fAuthor.addEventListener('input', syncDirtyState);
  fCoverUrl.addEventListener('input', function () {
    setCoverPreview(fCoverUrl.value);
    syncDirtyState();
  });
  fCoverAlt.addEventListener('input', syncDirtyState);
  fPhotoCredit.addEventListener('input', syncDirtyState);

  btnAddTakeaway.addEventListener('click', function () {
    addTakeawayRow('');
    syncDirtyState();
  });
  btnAddFaq.addEventListener('click', function () {
    addFaqRow({ q: '', a: '' });
    syncDirtyState();
  });

  tabVisual.addEventListener('click', function () { switchEditorMode('visual'); });
  tabHtml.addEventListener('click', function () { switchEditorMode('html'); });
  rteEl.addEventListener('input', updateWordStats);
  rteEl.addEventListener('keyup', saveSelection);
  rteEl.addEventListener('mouseup', saveSelection);
  fHtml.addEventListener('input', updateWordStats);

  rteBar.addEventListener('click', function (e) {
    var b = e.target.closest('button[data-cmd]');
    if (b) execFormat(b.dataset.cmd);
  });

  linkForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var u = linkUrl.value.trim();
    if (!u || /^\s*(javascript|data|vbscript):/i.test(u)) return;
    closeModal(linkModal, true);
    rteEl.focus();
    restoreSelection();
    var sel = window.getSelection();
    var insertedAnchor = null;
    if (sel && sel.rangeCount > 0) {
      var range = sel.getRangeAt(0);
      if (!rteEl.contains(range.commonAncestorContainer)) {
        range = document.createRange();
        range.selectNodeContents(rteEl);
        range.collapse(false);
        sel.removeAllRanges();
        sel.addRange(range);
      }
      if (!sel.isCollapsed && sel.toString().trim()) {
        document.execCommand('createLink', false, u);
        var cur = sel.focusNode && sel.focusNode.nodeType === 3 ? sel.focusNode.parentElement : sel.focusNode;
        insertedAnchor = cur ? cur.closest('a') : null;
      } else {
        var lbl = linkLabel.value.trim() || u;
        insertedAnchor = document.createElement('a');
        insertedAnchor.href = u;
        insertedAnchor.textContent = lbl;
        range.deleteContents();
        range.insertNode(insertedAnchor);
      }
      if (insertedAnchor) {
        ensureTrailingSpaceAfterLink(insertedAnchor);
      }
    }
    updateWordStats();
  });
  linkCancel.addEventListener('click', function () { closeModal(linkModal); });

  unsavedStay.addEventListener('click', function () { closeModal(unsavedModal); });
  unsavedDiscard.addEventListener('click', function () {
    state.isDirty = false;
    clearLocalDraftAutosave();
    closeModal(unsavedModal, true);
    showDashboard();
  });

  if (draftRestoreBtn) {
    draftRestoreBtn.addEventListener('click', function () {
      var d = state.pendingDraft;
      if (draftRecoverBar) draftRecoverBar.hidden = true;
      state.pendingDraft = null;
      applyDraftToForm(d);
    });
  }
  if (draftDismissBtn) {
    draftDismissBtn.addEventListener('click', function () {
      clearLocalDraftAutosave();
    });
  }

  dropzone.addEventListener('click', function () { fCoverFile.click(); });
  dropzone.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      fCoverFile.click();
    }
  });
  dropzone.addEventListener('dragover', function (e) { e.preventDefault(); dropzone.classList.add('drag'); });
  dropzone.addEventListener('dragleave', function () { dropzone.classList.remove('drag'); });
  dropzone.addEventListener('drop', function (e) {
    e.preventDefault();
    dropzone.classList.remove('drag');
    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
      handleCoverUpload(e.dataTransfer.files[0]);
    }
  });
  fCoverFile.addEventListener('change', function () {
    if (fCoverFile.files && fCoverFile.files[0]) {
      handleCoverUpload(fCoverFile.files[0]);
      fCoverFile.value = '';
    }
  });

  btnSaveDraft.addEventListener('click', function () { savePost('draft'); });
  formEl.addEventListener('submit', function (e) {
    e.preventDefault();
    savePost('published');
  });

  delCancel.addEventListener('click', function () { closeModal(delModal); });
  delConfirm.addEventListener('click', async function () {
    if (!state.delTarget) return;
    var target = state.delTarget;
    delConfirm.disabled = true;
    try {
      await sbFetch('/rest/v1/dw_blog_posts?id=eq.' + encodeURIComponent(target.id), { method: 'DELETE' });
      closeModal(delModal);
      await loadPosts();
      setBanner('ok', 'Artikel "' + target.title + '" telah dihapus dari database.');
    } catch (err) {
      closeModal(delModal);
      setBanner('err', 'Gagal menghapus artikel: ' + (err.message || err));
    } finally {
      delConfirm.disabled = false;
      state.delTarget = null;
    }
  });

  function openHookModal(trigger) {
    var localHook = '';
    try { localHook = localStorage.getItem(HOOK_KEY) || ''; } catch (e) {}
    hookLocalInput.value = localHook;
    hookServerState.textContent = state.serverHookConfigured
      ? (state.serverDeployMode === 'github_actions'
        ? 'Status server: Auto-publish aktif lewat GitHub Actions Build & Deploy (GITHUB_DEPLOY_TOKEN).'
        : 'Status server: VERCEL_DEPLOY_HOOK_URL sudah aktif di environment Vercel.')
      : 'Status server: Auto-deploy server belum terpasang di environment Vercel.';
    openModal(hookModal, hookLocalInput, trigger);
  }
  btnHookOpen.addEventListener('click', function () { openHookModal(btnHookOpen); });
  hookStripBtn.addEventListener('click', function () { openHookModal(hookStripBtn); });
  hookCancel.addEventListener('click', function () { closeModal(hookModal); });
  hookForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    var val = hookLocalInput.value.trim();
    try {
      if (val) localStorage.setItem(HOOK_KEY, val);
      else localStorage.removeItem(HOOK_KEY);
    } catch (err) {}
    closeModal(hookModal);
    await checkDeployConfig();
    if (val) await triggerLiveDeploy(false);
    else setBanner('info', 'Pengaturan browser lokal dibersihkan.');
  });

  document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var m = document.getElementById(btn.getAttribute('data-close-modal'));
      if (m) closeModal(m);
    });
  });

  [delModal, unsavedModal, linkModal, hookModal].forEach(function (m) {
    m.addEventListener('click', function (e) {
      if (e.target === m) closeModal(m);
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      [delModal, unsavedModal, linkModal, hookModal].forEach(function (m) {
        if (!m.hidden) closeModal(m);
      });
    }
  });
  window.addEventListener('beforeunload', function (e) {
    if (!viewForm.hidden && state.isDirty) {
      saveLocalDraftAutosave();
      e.preventDefault();
      e.returnValue = '';
    }
  });
  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'visible') {
      if (state.session) ensureValidSession(false);
    } else if (!viewForm.hidden && state.isDirty) {
      saveLocalDraftAutosave();
    }
  });
  window.addEventListener('online', function () {
    if (state.session) ensureValidSession(false);
  });

  /* Boot */
  (async function boot() {
    showBoot();
    var existing = loadSession();
    if (!existing) {
      showLogin('');
      return;
    }
    state.session = existing;
    var fresh = await ensureValidSession(false);
    if (!fresh) {
      showLogin('');
      return;
    }
    try {
      await sbFetch('/rest/v1/dw_blog_posts?select=id&limit=1');
      startSessionKeepalive();
      showDashboard();
      await Promise.all([checkDeployConfig(), loadPosts()]);
    } catch (e) {
      stopSessionKeepalive();
      showLogin('');
    }
  })();
})();
