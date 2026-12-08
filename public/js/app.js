/* Web Inventaris Tegal — interaksi UI */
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

  // Konfirmasi hapus
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (e) => {
      const message = el.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
      if (!window.confirm(message)) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  });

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
      };
      reader.readAsDataURL(file);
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

  // Tooltip Bootstrap
  if (window.bootstrap) {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
  }
})();
