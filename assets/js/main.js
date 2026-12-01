// assets/js/main.js — Animasi Tombol & Navigasi Tab Studio Kustomisasi
document.addEventListener('DOMContentLoaded', () => {
  // 1. Efek riak taktil saat penekanan tombol
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn, .option-card');
    if (!btn) return;

    const rect = btn.getBoundingClientRect();
    const wave = document.createElement('span');
    const size = Math.max(rect.width, rect.height);

    wave.className = 'ripple-wave';
    wave.style.width = wave.style.height = `${size}px`;
    wave.style.left = `${e.clientX - rect.left - size / 2}px`;
    wave.style.top = `${e.clientY - rect.top - size / 2}px`;

    btn.appendChild(wave);
    setTimeout(() => wave.remove(), 520);
  });

  // 2. Navigasi tab langkah di Studio Kustom
  document.querySelectorAll('[data-step-tab]').forEach((tabBtn) => {
    tabBtn.addEventListener('click', () => {
      const targetStep = tabBtn.dataset.stepTab;

      document.querySelectorAll('[data-step-tab]').forEach((b) => b.classList.remove('active'));
      document.querySelectorAll('[data-step-pane]').forEach((p) => p.classList.remove('active'));

      tabBtn.classList.add('active');
      const pane = document.querySelector(`[data-step-pane="${targetStep}"]`);
      if (pane) pane.classList.add('active');
    });
  });
});
