/* ARTEGA — interaksi UI */
(function () {
  'use strict';

  // Sidebar (mobile)
  const sidebar = document.getElementById('appSidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const toggles = document.querySelectorAll('[data-sidebar-toggle]');

  function closeSidebar() {
    sidebar?.classList.remove('show');
    backdrop?.classList.remove('show');
    document.body.style.overflow = '';
  }

  toggles.forEach((btn) => {
    btn.addEventListener('click', () => {
      sidebar?.classList.toggle('show');
      backdrop?.classList.toggle('show');
      document.body.style.overflow = sidebar?.classList.contains('show') ? 'hidden' : '';
    });
  });

  backdrop?.addEventListener('click', closeSidebar);
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSidebar();
  });

  // Mini menu sidebar (desktop)
  const sidebarCollapseBtns = document.querySelectorAll('[data-sidebar-collapse]');

  function currentSidebarMode() {
    return document.documentElement.getAttribute('data-sidebar') === 'mini' ? 'mini' : 'full';
  }

  function applySidebarMode(mode, persist) {
    const isMini = mode === 'mini';
    document.documentElement.setAttribute('data-sidebar', mode);

    if (persist) {
      try { localStorage.setItem('artega-sidebar', mode); } catch (e) { /* localStorage tidak tersedia */ }
    }

    sidebarCollapseBtns.forEach((btn) => {
      const label = isMini ? 'Tampilkan menu lengkap' : 'Perkecil menu';
      btn.setAttribute('aria-pressed', isMini ? 'true' : 'false');
      btn.setAttribute('aria-label', label);
      btn.setAttribute('title', label);
    });
  }

  sidebarCollapseBtns.forEach((btn) => {
    btn.addEventListener('click', () => applySidebarMode(currentSidebarMode() === 'mini' ? 'full' : 'mini', true));
  });

  applySidebarMode(currentSidebarMode(), false);

  // Konfirmasi tindakan (modal Bootstrap, bukan window.confirm)
  const confirmModalEl = document.getElementById('confirmModal');
  let pendingConfirmEl = null;
  let pendingConfirmCallback = null;

  function submitPending(el) {
    const form = el.form;

    if (form && typeof form.requestSubmit === 'function') {
      form.requestSubmit(el);
    } else if (form) {
      form.submit();
    } else {
      el.click();
    }
  }

  if (confirmModalEl && window.bootstrap) {
    const confirmModal = new window.bootstrap.Modal(confirmModalEl);
    const messageEl = confirmModalEl.querySelector('#confirmModalMessage');
    const actionBtn = confirmModalEl.querySelector('#confirmModalAction');

    // Delegasi ke document agar elemen dengan data-confirm yang dipasang
    // belakangan (mis. tombol hapus massal) tetap mendapat konfirmasi.
    document.addEventListener('click', (e) => {
      const el = e.target instanceof Element ? e.target.closest('[data-confirm]') : null;
      if (!el) return;

      if (el.dataset.confirmBypass === '1') {
        delete el.dataset.confirmBypass;
        return;
      }

      const message = el.getAttribute('data-confirm');
      if (!message) return;

      e.preventDefault();
      e.stopPropagation();
      pendingConfirmEl = el;
      pendingConfirmCallback = null;

      if (messageEl) messageEl.textContent = message;
      confirmModal.show();
    });

    actionBtn?.addEventListener('click', () => {
      const el = pendingConfirmEl;
      const callback = pendingConfirmCallback;
      pendingConfirmEl = null;
      pendingConfirmCallback = null;
      confirmModal.hide();

      if (el) {
        el.dataset.confirmBypass = '1';
        submitPending(el);
      } else if (typeof callback === 'function') {
        callback();
      }
    });

    confirmModalEl.addEventListener('hidden.bs.modal', () => {
      pendingConfirmEl = null;
      pendingConfirmCallback = null;
    });

    // API untuk konfirmasi non-form (mis. peringatan ganti kode barang).
    window.artegaConfirm = function (message, onConfirm) {
      pendingConfirmEl = null;
      pendingConfirmCallback = onConfirm;

      if (messageEl) messageEl.textContent = message || 'Yakin ingin melanjutkan?';

      confirmModal.show();
    };
  } else {
    // Fallback bila JavaScript Bootstrap tidak termuat.
    document.addEventListener('click', (e) => {
      const el = e.target instanceof Element ? e.target.closest('[data-confirm]') : null;
      if (!el) return;

      if (!window.confirm(el.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?')) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  }

  // Mode hapus massal (Data Barang & Sampah). Checkbox hanya tampil saat mode
  // aktif; fungsi ini menyinkronkan pilihan, jumlah, dan teks konfirmasi.
  function initBulkSelection(options) {
    const form = document.getElementById(options.formId);
    if (!form) return;

    const selectAll = document.getElementById(options.selectAllId);
    const button = document.getElementById(options.buttonId);
    const countEl = document.getElementById(options.countId);
    const allInput = document.getElementById(options.allInputId);
    const selectAllFiltered = document.getElementById(options.selectAllFilteredId);
    const itemChecks = Array.from(form.elements).filter((el) => el.name === 'ids[]');
    const total = parseInt(button?.dataset.total || String(itemChecks.length), 10) || itemChecks.length;
    let semuaTerpilih = false;

    const syncBulkSelection = () => {
      if (semuaTerpilih) {
        itemChecks.forEach((box) => { box.checked = true; box.disabled = true; });
      } else {
        itemChecks.forEach((box) => { box.disabled = false; });
      }

      const selected = semuaTerpilih ? total : itemChecks.filter((box) => box.checked).length;

      if (countEl) countEl.textContent = String(selected);

      if (button) {
        button.disabled = selected === 0;

        const template = semuaTerpilih ? button.dataset.confirmAll : button.dataset.confirmSelected;
        if (template) button.setAttribute('data-confirm', template.replace(':jumlah', String(selected)));
      }

      if (allInput) allInput.value = semuaTerpilih ? '1' : '0';

      if (selectAll) {
        selectAll.disabled = semuaTerpilih;
        selectAll.checked = selected > 0 && (semuaTerpilih || selected === itemChecks.length);
        selectAll.indeterminate = !semuaTerpilih && selected > 0 && selected < itemChecks.length;
      }

      if (selectAllFiltered) {
        selectAllFiltered.textContent = semuaTerpilih
          ? (selectAllFiltered.dataset.labelCancel || 'Batalkan pilihan semua')
          : (selectAllFiltered.dataset.labelSelect || 'Pilih semua barang');
      }
    };

    selectAll?.addEventListener('change', () => {
      itemChecks.forEach((box) => { box.checked = selectAll.checked; });
      syncBulkSelection();
    });

    itemChecks.forEach((box) => box.addEventListener('change', syncBulkSelection));

    selectAllFiltered?.addEventListener('click', () => {
      semuaTerpilih = !semuaTerpilih;

      if (!semuaTerpilih) {
        itemChecks.forEach((box) => { box.checked = false; });
      }

      syncBulkSelection();
    });

    syncBulkSelection();
  }

  initBulkSelection({
    formId: 'bulkForm',
    selectAllId: 'selectAllItems',
    buttonId: 'bulkDeleteBtn',
    countId: 'bulkCount',
    allInputId: 'bulkAll',
    selectAllFilteredId: 'bulkSelectAllFiltered',
  });

  initBulkSelection({
    formId: 'bulkTrashForm',
    selectAllId: 'selectAllTrash',
    buttonId: 'bulkTrashActionBtn',
    countId: 'bulkTrashCount',
    allInputId: 'bulkTrashAll',
    selectAllFilteredId: 'bulkTrashSelectAllFiltered',
  });

  // Peringatan sesi hampir berakhir + tombol perpanjang sesi.
  const sessionLifetimeEl = document.querySelector('meta[name="session-lifetime"]');
  const sessionModalEl = document.getElementById('sessionTimeoutModal');

  if (sessionLifetimeEl && sessionModalEl && window.bootstrap) {
    const lifetimeMs = Math.max(1, parseInt(sessionLifetimeEl.content, 10) || 30) * 60000;
    const warningMs = Math.max(
      1,
      parseInt(document.querySelector('meta[name="session-warning"]')?.content || '5', 10)
    ) * 60000;
    const refreshUrl = document.querySelector('meta[name="session-refresh-url"]')?.content;
    const loginUrl = document.querySelector('meta[name="session-login-url"]')?.content;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const countdownEl = document.getElementById('sessionCountdown');
    const extendBtn = document.getElementById('sessionExtendBtn');
    const sessionModal = new window.bootstrap.Modal(sessionModalEl, { backdrop: 'static', keyboard: false });

    let lastActivity = Date.now();
    let warningShown = false;
    let extending = false;

    const formatCountdown = (ms) => {
      const total = Math.max(0, Math.ceil(ms / 1000));
      const minutes = String(Math.floor(total / 60)).padStart(2, '0');
      const seconds = String(total % 60).padStart(2, '0');

      return minutes + ':' + seconds;
    };

    const trackActivity = () => {
      if (!warningShown) lastActivity = Date.now();
    };

    ['click', 'keydown', 'mousemove', 'scroll', 'touchstart'].forEach((eventName) => {
      document.addEventListener(eventName, trackActivity, { passive: true });
    });

    window.addEventListener('pageshow', (event) => {
      if (event.persisted) lastActivity = Date.now();
    });

    const sessionTimer = window.setInterval(() => {
      const remaining = lastActivity + lifetimeMs - Date.now();

      if (remaining <= 0) {
        window.clearInterval(sessionTimer);

        if (loginUrl) window.location.href = loginUrl + '?timeout=1';
        return;
      }

      if (remaining <= warningMs) {
        if (!warningShown) {
          warningShown = true;
          sessionModal.show();
        }

        if (countdownEl) countdownEl.textContent = formatCountdown(remaining);
      }
    }, 1000);

    extendBtn?.addEventListener('click', async () => {
      if (extending || !refreshUrl) return;

      extending = true;
      extendBtn.disabled = true;

      try {
        const response = await fetch(refreshUrl, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken || '',
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'application/json',
          },
          credentials: 'same-origin',
        });

        if (!response.ok) throw new Error('Gagal memperpanjang sesi.');

        lastActivity = Date.now();
        warningShown = false;
        sessionModal.hide();
      } catch (error) {
        if (loginUrl) window.location.href = loginUrl;
      } finally {
        extending = false;
        extendBtn.disabled = false;
      }
    });
  }

  // Konfirmasi keluar (dua langkah)
  const logoutModalEl = document.getElementById('logoutModal');
  const logoutForms = document.querySelectorAll('form[data-logout]');
  let pendingLogoutForm = null;

  if (logoutModalEl && window.bootstrap) {
    const logoutModal = new window.bootstrap.Modal(logoutModalEl);

    logoutForms.forEach((form) => {
      form.addEventListener('submit', (e) => {
        if (form.dataset.logoutConfirmed === '1') return;

        e.preventDefault();
        pendingLogoutForm = form;
        logoutModal.show();
      });
    });

    logoutModalEl.querySelector('[data-logout-confirm]')?.addEventListener('click', () => {
      if (!pendingLogoutForm) return;

      pendingLogoutForm.dataset.logoutConfirmed = '1';
      pendingLogoutForm.submit();
    });

    logoutModalEl.addEventListener('hidden.bs.modal', () => {
      pendingLogoutForm = null;
    });
  }

  // Auto-dismiss alert
  document.querySelectorAll('.flash-alert[data-autohide]').forEach((alert) => {
    setTimeout(() => {
      alert.style.transition = 'opacity .35s ease, transform .35s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-6px)';
      setTimeout(() => alert.remove(), 380);
    }, 6000);
  });

  // Preview upload gambar
  document.querySelectorAll('[data-preview-target]').forEach((input) => {
    input.addEventListener('change', () => {
      const target = document.querySelector(input.getAttribute('data-preview-target'));
      const file = input.files && input.files[0];
      if (!target || !file) return;

      const reader = new FileReader();
      reader.onload = (ev) => {
        target.src = ev.target.result;
        target.classList.remove('d-none');
        const fallbackSelector = input.getAttribute('data-preview-fallback');
        if (fallbackSelector) {
          document.querySelector(fallbackSelector)?.classList.add('d-none');
        }
      };
      reader.readAsDataURL(file);
    });
  });

  // Kompres foto di browser sebelum diunggah. Foto kamera ponsel bisa 5–10 MB;
  // mengecilkannya menghemat kuota dan ruang penyimpanan tanpa mengubah hasil
  // tampilan karena batas unggah server hanya 2 MB.
  const MAX_FOTO_SISI = 1200;
  const KUALITAS_FOTO = 0.82;

  function bacaGambar(file) {
    if (window.createImageBitmap) {
      return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(() => null);
    }

    return new Promise((resolve) => {
      const url = URL.createObjectURL(file);
      const img = new Image();
      img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
      img.onerror = () => { URL.revokeObjectURL(url); resolve(null); };
      img.src = url;
    });
  }

  async function optimalkanFoto(file) {
    if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) return file;
    if (file.size <= 600 * 1024) return file;

    const gambar = await bacaGambar(file);
    if (!gambar) return file;

    const lebar = gambar.width || gambar.naturalWidth;
    const tinggi = gambar.height || gambar.naturalHeight;
    if (!lebar || !tinggi) return file;

    const skala = Math.min(1, MAX_FOTO_SISI / Math.max(lebar, tinggi));
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(lebar * skala));
    canvas.height = Math.max(1, Math.round(tinggi * skala));

    const ctx = canvas.getContext('2d');
    if (!ctx) return file;

    // Latar putih agar PNG transparan tidak menjadi hitam saat diubah ke JPEG.
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(gambar, 0, 0, canvas.width, canvas.height);
    if (typeof gambar.close === 'function') gambar.close();

    const hasil = await new Promise((resolve) => {
      canvas.toBlob((blob) => {
        if (!blob) return resolve(null);
        const nama = (file.name || 'foto').replace(/\.[^.]+$/, '') + '.jpg';
        resolve(new File([blob], nama, { type: 'image/jpeg', lastModified: Date.now() }));
      }, 'image/jpeg', KUALITAS_FOTO);
    });

    return hasil && hasil.size < file.size ? hasil : file;
  }

  document.querySelectorAll('form').forEach((form) => {
    const input = form.querySelector('input[type="file"][accept*="image"]');
    if (!input) return;

    form.addEventListener('submit', async (e) => {
      if (input.dataset.fotoSiap === '1' || !input.files || !input.files[0]) return;

      e.preventDefault();

      try {
        const hasil = await optimalkanFoto(input.files[0]);

        if (hasil !== input.files[0]) {
          const transfer = new DataTransfer();
          transfer.items.add(hasil);
          input.files = transfer.files;
        }
      } catch (err) {
        console.warn('Foto tidak dapat dioptimalkan, unggah apa adanya.', err);
      }

      input.dataset.fotoSiap = '1';

      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit(e.submitter || undefined);
      } else {
        form.submit();
      }
    });
  });

  // Username ARTEGA otomatis mengikuti nama lengkap
  function usernameFromName(name) {
    const base = (name || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '.')
      .replace(/^\.+|\.+$/g, '') || 'pengguna';
    const digits = 1000 + Math.floor(Math.random() * 9000);

    return 'artega.' + base.slice(0, 20) + '.' + digits;
  }

  document.querySelectorAll('[data-username-field]').forEach((field) => {
    const source = document.querySelector(field.getAttribute('data-username-source'));
    if (!source) return;

    let auto = field.value.trim() === '';

    field.addEventListener('input', () => {
      auto = field.value.trim() === '';
    });

    source.addEventListener('input', () => {
      if (!auto) return;
      field.value = source.value.trim() === '' ? '' : usernameFromName(source.value);
    });

    document.querySelectorAll('[data-username-generate]').forEach((btn) => {
      btn.addEventListener('click', () => {
        field.value = usernameFromName(source.value);
        auto = false;
        field.focus();
      });
    });
  });

  // Pilih semua checkbox
  document.querySelectorAll('[data-check-all]').forEach((master) => {
    const group = master.getAttribute('data-check-all');
    const boxes = () => document.querySelectorAll('input[type="checkbox"][data-group="' + group + '"]');

    master.addEventListener('change', () => {
      boxes().forEach((box) => { box.checked = master.checked; });
      updateSelectionLabel(group);
    });

    document.addEventListener('change', (e) => {
      if (e.target.matches('input[data-group="' + group + '"]')) updateSelectionLabel(group);
    });
  });

  function updateSelectionLabel(group) {
    const label = document.querySelector('[data-selected-label="' + group + '"]');
    if (!label) return;
    const count = document.querySelectorAll('input[data-group="' + group + '"]:checked').length;
    label.textContent = count;
  }

  // Salin ke clipboard
  document.querySelectorAll('[data-copy]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(btn.getAttribute('data-copy'));
        const original = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
        setTimeout(() => { btn.innerHTML = original; }, 1800);
      } catch (err) {
        window.prompt('Salin tautan berikut:', btn.getAttribute('data-copy'));
      }
    });
  });

  // Cetak
  document.querySelectorAll('[data-print]').forEach((btn) => {
    btn.addEventListener('click', () => window.print());
  });

  // Mode malam / terang
  const themeToggles = document.querySelectorAll('[data-theme-toggle]');

  function currentTheme() {
    return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function applyTheme(theme, persist) {
    const isDark = theme === 'dark';

    document.documentElement.setAttribute('data-theme', theme);
    document.documentElement.style.colorScheme = theme;

    if (persist) {
      try { localStorage.setItem('artega-theme', theme); } catch (e) { /* localStorage tidak tersedia */ }
    }

    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', isDark ? '#0b1220' : '#0a2342');

    themeToggles.forEach((btn) => {
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      btn.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode malam');

      const icon = btn.querySelector('[data-theme-icon]');
      if (icon) icon.className = 'bi ' + (isDark ? 'bi-brightness-high' : 'bi-moon-stars');

      const label = btn.querySelector('[data-theme-label]');
      if (label) label.textContent = isDark ? 'Mode Terang' : 'Mode Malam';
    });
  }

  themeToggles.forEach((btn) => {
    btn.addEventListener('click', () => applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true));
  });

  applyTheme(currentTheme(), false);

  // Profil ARTEGA: tab aktif, hash URL, dan simpan tab terakhir
  const profilTabs = document.querySelectorAll('[data-profile-tab]');
  const profilForm = document.getElementById('profilForm');
  const profilTabInput = document.getElementById('profilActiveTab');
  const profilSavebar = document.getElementById('profilSavebar');

  function syncProfilTab(tabId) {
    if (!tabId) return;

    if (profilTabInput) profilTabInput.value = tabId;
    if (profilSavebar) profilSavebar.classList.toggle('d-none', tabId === 'pengguna');

    const url = new URL(window.location.href);
    if (url.hash.replace('#', '') !== tabId) {
      url.hash = tabId;
      window.history.replaceState(null, '', url.toString());
    }
  }

  if (profilTabs.length && profilForm && window.bootstrap) {
    const hashTab = (window.location.hash || '').replace('#', '');
    const target = hashTab || (profilTabInput ? profilTabInput.value : '') || 'identitas';
    const trigger = document.querySelector('[data-profile-tab="' + target + '"]');

    if (trigger) new window.bootstrap.Tab(trigger).show();
    syncProfilTab(target);

    profilTabs.forEach((tab) => {
      tab.addEventListener('shown.bs.tab', () => syncProfilTab(tab.getAttribute('data-profile-tab')));
    });
  }

  // Pangkat otomatis mengikuti golongan
  document.querySelectorAll('[data-golongan-select]').forEach((select) => {
    const target = document.querySelector(select.getAttribute('data-pangkat-target'));
    if (!target) return;

    let map = {};
    try {
      map = JSON.parse(select.getAttribute('data-pangkat-map') || '{}');
    } catch (e) {
      map = {};
    }

    const syncPangkat = () => {
      target.value = map[select.value] || '';
    };

    select.addEventListener('change', syncPangkat);
    syncPangkat();
  });

  // Indikator memuat pada tombol simpan agar form tidak terkirim dua kali.
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.dataset.loading === '1') return;
    if (form.hasAttribute('data-logout')) return;

    // Form unggah gambar punya alur kompresi sendiri yang mengirim ulang form.
    if (form.querySelector('input[type="file"][accept*="image"]')) return;

    const btn = e.submitter || form.querySelector('button[type="submit"]');
    if (!btn || btn.disabled || btn.dataset.noLoading !== undefined) return;

    form.dataset.loading = '1';
    btn.dataset.originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memproses...';
  });

  // Tooltip Bootstrap
  if (window.bootstrap) {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
  }
})();
