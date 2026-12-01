// assets/js/main.js — Animasi Tombol & Studio Kustomisasi Vintage Coquette (Tanpa JSON)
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

  // 1b. Navigasi tab langkah di Studio Kustom (Zero-Scroll)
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

  // 2. Studio Kustomisasi (membaca langsung dari atribut HTML data-* tanpa JSON)
  const studioRoot = document.getElementById('lydi-studio-app');
  if (!studioRoot) return;

  const SIZE_OPTIONS = {
    gelang: [
      { value: 'XS (14 cm)', label: 'XS (14 cm) — Maks 14 manik', maxBeads: 14 },
      { value: 'S (15.5 cm)', label: 'S (15.5 cm) — Maks 17 manik', maxBeads: 17 },
      { value: 'M (17 cm)', label: 'M (17 cm) — Maks 20 manik', maxBeads: 20 },
      { value: 'L (18.5 cm)', label: 'L (18.5 cm) — Maks 24 manik', maxBeads: 24 },
    ],
    kalung: [
      { value: 'Choker (38 cm)', label: 'Choker (38 cm) — Maks 24 manik', maxBeads: 24 },
      { value: 'Dainty (42 cm)', label: 'Dainty (42 cm) — Maks 28 manik', maxBeads: 28 },
      { value: 'Layered (50 cm)', label: 'Layered (50 cm) — Maks 34 manik', maxBeads: 34 },
    ],
    gantungan_kunci: [
      { value: 'Petite (8 cm)', label: 'Petite (8 cm) — Maks 8 manik', maxBeads: 8 },
      { value: 'Sweet (11 cm)', label: 'Sweet (11 cm) — Maks 11 manik', maxBeads: 11 },
      { value: 'Ribbon Long (14 cm)', label: 'Ribbon Long (14 cm) — Maks 14 manik', maxBeads: 14 },
    ],
    cincin: [
      { value: 'Size 5 (15.7 mm)', label: 'Size 5 (15.7 mm) — Maks 8 manik', maxBeads: 8 },
      { value: 'Size 6 (16.5 mm)', label: 'Size 6 (16.5 mm) — Maks 9 manik', maxBeads: 9 },
      { value: 'Size 7 (17.3 mm)', label: 'Size 7 (17.3 mm) — Maks 11 manik', maxBeads: 11 },
      { value: 'Size 8 (18.1 mm)', label: 'Size 8 (18.1 mm) — Maks 12 manik', maxBeads: 12 },
    ],
  };

  const state = {
    accessoryId: 'gelang',
    accessoryName: 'Gelang Mutiara & Pita',
    basePrice: 35000,
    size: 'S (15.5 cm)',
    maxBeads: 17,
    materialId: 'rose_gold_chain',
    materialName: 'Rose Gold 18K',
    materialHex: '#C88D84',
    materialDelta: 12000,
    beads: [], // Array objek JS murni: { id, nama, harga, hex }
    engraving: '',
    initials: '',
    charmId: '',
    charmName: '',
    charmPrice: 0,
  };

  // Inisialisasi pilihan awal dari kartu aktif
  const firstAcc = document.querySelector('[data-acc].active') || document.querySelector('[data-acc]');
  if (firstAcc) {
    state.accessoryId = firstAcc.dataset.acc;
    state.accessoryName = firstAcc.dataset.nama || 'Gelang Mutiara & Pita';
    state.basePrice = Number(firstAcc.dataset.harga || 35000);
  }
  const firstMat = document.querySelector('[data-mat].active') || document.querySelector('[data-mat]');
  if (firstMat) {
    state.materialId = firstMat.dataset.mat;
    state.materialName = firstMat.dataset.nama || 'Rose Gold 18K';
    state.materialHex = firstMat.dataset.hex || '#D1A098';
    state.materialDelta = Number(firstMat.dataset.harga || 0);
  }

  const svgCanvas = document.getElementById('live-svg-preview');
  const totalDisplay = document.getElementById('total-harga-display');
  const breakdownList = document.getElementById('rincian-biaya-list');
  const hiddenInputsBox = document.getElementById('hidden-design-inputs');
  const capacityBadge = document.getElementById('bead-capacity-badge');
  const sizeMaxNote = document.getElementById('size-max-note');
  const step3CapacityText = document.getElementById('step3-capacity-text');
  const sizeSelect = document.getElementById('size-select');

  function populateSizeOptions(accId) {
    const opts = SIZE_OPTIONS[accId] || SIZE_OPTIONS.gelang;
    if (sizeSelect) {
      sizeSelect.innerHTML = opts
        .map((o, i) => `<option value="${o.value}" data-max-beads="${o.maxBeads}" ${i === (accId === 'gelang' ? 1 : 0) ? 'selected' : ''}>${o.label}</option>`)
        .join('');
      const selected = sizeSelect.options[sizeSelect.selectedIndex];
      state.size = sizeSelect.value;
      state.maxBeads = Number(selected?.dataset.maxBeads || 17);
    } else {
      state.size = opts[0].value;
      state.maxBeads = opts[0].maxBeads;
    }
    if (state.beads.length > state.maxBeads) {
      state.beads = state.beads.slice(0, state.maxBeads);
    }
  }

  function formatRp(num) {
    return 'Rp ' + Number(num).toLocaleString('id-ID');
  }

  function renderVisualizer(targetSvg) {
    if (!targetSvg) return;
    let html = '<circle cx="160" cy="145" r="118" fill="none" stroke="#C7A98B" stroke-width="0.7" stroke-dasharray="3 4" opacity="0.55" />';
    html += '<g transform="translate(160, 22)" opacity="0.85"><path d="M0,0 C-10,-8 -19,-5 -17,0 C-15,5 -7,5 0,0 C7,5 15,5 17,0 C19,-5 10,-8 0,0 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1"/><circle cx="0" cy="0" r="2.2" fill="#FFFDFB" stroke="#C7A98B" stroke-width="0.8"/></g>';

    if (state.accessoryId === 'gelang') {
      html += `<ellipse cx="160" cy="145" rx="88" ry="80" fill="none" stroke="${state.materialHex}" stroke-width="6" />`;
      state.beads.forEach((b, idx) => {
        const angle = -Math.PI / 2 + 0.3 + ((idx + 0.5) / Math.max(state.beads.length, 1)) * (Math.PI * 2 - 0.6);
        const x = 160 + Math.cos(angle) * 88;
        const y = 145 + Math.sin(angle) * 80;
        html += `<circle cx="${x}" cy="${y}" r="9.5" fill="${b.hex}" stroke="#fff" stroke-width="0.9" data-idx="${idx}" class="live-bead" style="cursor:pointer" />`;
      });
    } else if (state.accessoryId === 'kalung') {
      html += `<path d="M 60,40 Q 160,275 260,40" fill="none" stroke="${state.materialHex}" stroke-width="4.5" />`;
      state.beads.forEach((b, idx) => {
        const t = 0.2 + ((idx + 0.5) / Math.max(state.beads.length, 1)) * 0.6;
        const inv = 1 - t;
        const x = inv * inv * 60 + 2 * inv * t * 160 + t * t * 260;
        const y = inv * inv * 40 + 2 * inv * t * 275 + t * t * 40;
        html += `<circle cx="${x}" cy="${y}" r="8" fill="${b.hex}" stroke="#fff" stroke-width="0.9" data-idx="${idx}" class="live-bead" style="cursor:pointer" />`;
      });
    } else if (state.accessoryId === 'gantungan_kunci') {
      html += `<circle cx="160" cy="48" r="20" fill="none" stroke="${state.materialHex}" stroke-width="5" />`;
      html += `<line x1="160" y1="68" x2="160" y2="230" stroke="${state.materialHex}" stroke-width="4.5" />`;
      state.beads.forEach((b, idx) => {
        const y = 95 + idx * 16;
        html += `<circle cx="160" cy="${y}" r="8.5" fill="${b.hex}" stroke="#fff" stroke-width="0.9" data-idx="${idx}" class="live-bead" style="cursor:pointer" />`;
      });
    } else {
      html += `<ellipse cx="160" cy="145" rx="72" ry="28" fill="none" stroke="${state.materialHex}" stroke-width="14" />`;
      state.beads.forEach((b, idx) => {
        const angle = Math.PI * 1.1 + ((idx + 0.5) / Math.max(state.beads.length, 1)) * Math.PI * 0.8;
        const x = 160 + Math.cos(angle) * 72;
        const y = 145 + Math.sin(angle) * 28;
        html += `<circle cx="${x}" cy="${y}" r="6.5" fill="${b.hex}" stroke="#fff" stroke-width="0.8" data-idx="${idx}" class="live-bead" style="cursor:pointer" />`;
      });
    }

    if (state.engraving.trim()) {
      html += `<rect x="114" y="132" width="92" height="22" rx="4" fill="#A86473" stroke="#DFC4CC" stroke-width="0.8" />`;
      html += `<text x="160" y="147" text-anchor="middle" fill="#fff" font-size="9" font-family="JetBrains Mono">${state.engraving.trim().toUpperCase()}</text>`;
    }

    if (state.initials.trim()) {
      html += `<rect x="138" y="218" width="44" height="20" rx="4" fill="#FFFBF8" stroke="#DFC4CC" />`;
      html += `<text x="160" y="232" text-anchor="middle" fill="#4A3237" font-size="10" font-weight="700">${state.initials.trim().toUpperCase()}</text>`;
    }

    if (state.charmId) {
      html += `<circle cx="160" cy="256" r="11" fill="#C7A98B" stroke="#FFFBF8" stroke-width="1" />`;
      html += `<text x="160" y="259" text-anchor="middle" fill="#4A3237" font-size="7.5" font-weight="700">${state.charmName.slice(0, 3).toUpperCase()}</text>`;
    }

    targetSvg.innerHTML = html;
  }

  function syncFormInputs(total) {
    if (!hiddenInputsBox) return;
    let inputsHtml = `
      <input type="hidden" name="accessory_id" value="${state.accessoryId}">
      <input type="hidden" name="ukuran" value="${state.size}">
      <input type="hidden" name="material_id" value="${state.materialId}">
      <input type="hidden" name="ukiran_nama" value="${state.engraving}">
      <input type="hidden" name="inisial" value="${state.initials}">
      <input type="hidden" name="charm_id" value="${state.charmId}">
      <input type="hidden" name="total_harga" value="${total}">
    `;
    state.beads.forEach((b) => {
      inputsHtml += `<input type="hidden" name="bead_ids[]" value="${b.id}">`;
    });
    hiddenInputsBox.innerHTML = inputsHtml;
  }

  function updateAll() {
    let beadCost = 0;
    const beadCounts = {};
    state.beads.forEach((b) => {
      beadCost += Number(b.harga);
      beadCounts[b.nama] = (beadCounts[b.nama] || 0) + 1;
    });

    const engravingCost = state.engraving.trim().length > 0 ? 15000 : 0;
    const initialsCost = state.initials.trim().length * 5000;
    const total = state.basePrice + state.materialDelta + beadCost + engravingCost + initialsCost + state.charmPrice;

    if (totalDisplay) totalDisplay.textContent = formatRp(total);
    if (breakdownList) {
      let rows = `<div>Dasar ${state.accessoryName}: <strong class="mono">${formatRp(state.basePrice)}</strong></div>`;
      if (state.materialDelta > 0) rows += `<div>Bahan ${state.materialName}: <strong class="mono">+${formatRp(state.materialDelta)}</strong></div>`;
      Object.entries(beadCounts).forEach(([nm, qty]) => {
        rows += `<div>Manik ${nm} (${qty}×): <strong class="mono">terhitung</strong></div>`;
      });
      if (engravingCost > 0) rows += `<div>Ukiran Nama: <strong class="mono">+${formatRp(engravingCost)}</strong></div>`;
      if (initialsCost > 0) rows += `<div>Inisial: <strong class="mono">+${formatRp(initialsCost)}</strong></div>`;
      if (state.charmPrice > 0) rows += `<div>Charm ${state.charmName}: <strong class="mono">+${formatRp(state.charmPrice)}</strong></div>`;
      breakdownList.innerHTML = rows;
    }

    if (capacityBadge) capacityBadge.textContent = `${state.beads.length}/${state.maxBeads} manik (${state.size})`;
    if (sizeMaxNote) sizeMaxNote.textContent = `Maks ${state.maxBeads} manik`;
    if (step3CapacityText) {
      step3CapacityText.textContent = state.beads.length >= state.maxBeads
        ? `${state.beads.length} / ${state.maxBeads} manik (Penuh)`
        : `${state.beads.length} / ${state.maxBeads} manik`;
    }
    document.querySelectorAll('[data-add-bead-id]').forEach((btn) => {
      btn.disabled = state.beads.length >= state.maxBeads;
      btn.style.opacity = state.beads.length >= state.maxBeads ? '0.45' : '1';
    });

    syncFormInputs(total);
    renderVisualizer(svgCanvas);
  }

  populateSizeOptions(state.accessoryId);

  document.querySelectorAll('[data-acc]').forEach((el) => {
    el.addEventListener('click', () => {
      document.querySelectorAll('[data-acc]').forEach((b) => b.classList.remove('active'));
      el.classList.add('active');
      state.accessoryId = el.dataset.acc;
      state.accessoryName = el.dataset.nama || el.dataset.acc;
      state.basePrice = Number(el.dataset.harga || 35000);
      populateSizeOptions(state.accessoryId);
      updateAll();
    });
  });

  document.querySelectorAll('[data-mat]').forEach((el) => {
    el.addEventListener('click', () => {
      document.querySelectorAll('[data-mat]').forEach((b) => b.classList.remove('active'));
      el.classList.add('active');
      state.materialId = el.dataset.mat;
      state.materialName = el.dataset.nama || el.dataset.mat;
      state.materialHex = el.dataset.hex || '#D1A098';
      state.materialDelta = Number(el.dataset.harga || 0);
      updateAll();
    });
  });

  document.querySelectorAll('[data-add-bead-id]').forEach((el) => {
    el.addEventListener('click', () => {
      if (state.beads.length < state.maxBeads) {
        state.beads.push({
          id: el.dataset.addBeadId,
          nama: el.dataset.beadNama,
          harga: Number(el.dataset.beadHarga),
          hex: el.dataset.beadHex,
        });
        updateAll();
      }
    });
  });

  document.querySelectorAll('[data-rem-bead-id]').forEach((el) => {
    el.addEventListener('click', () => {
      const id = el.dataset.remBeadId;
      const idx = state.beads.map((b) => String(b.id)).lastIndexOf(String(id));
      if (idx !== -1) {
        state.beads.splice(idx, 1);
        updateAll();
      }
    });
  });

  if (svgCanvas) {
    svgCanvas.addEventListener('click', (e) => {
      const beadEl = e.target.closest('.live-bead');
      if (!beadEl) return;
      const idx = Number(beadEl.dataset.idx);
      state.beads.splice(idx, 1);
      updateAll();
    });
  }

  if (sizeSelect) {
    sizeSelect.addEventListener('change', () => {
      const opt = sizeSelect.options[sizeSelect.selectedIndex];
      state.size = sizeSelect.value;
      state.maxBeads = Number(opt?.dataset.maxBeads || 17);
      if (state.beads.length > state.maxBeads) {
        state.beads = state.beads.slice(0, state.maxBeads);
      }
      updateAll();
    });
  }

  const engInput = document.getElementById('engraving-input');
  if (engInput) engInput.addEventListener('input', () => { state.engraving = engInput.value; updateAll(); });

  const initInput = document.getElementById('initials-input');
  if (initInput) initInput.addEventListener('input', () => { state.initials = initInput.value; updateAll(); });

  const charmSelect = document.getElementById('charm-select');
  if (charmSelect) {
    charmSelect.addEventListener('change', () => {
      const opt = charmSelect.options[charmSelect.selectedIndex];
      state.charmId = charmSelect.value;
      state.charmName = opt ? (opt.dataset.nama || '') : '';
      state.charmPrice = opt ? Number(opt.dataset.harga || 0) : 0;
      updateAll();
    });
  }

  updateAll();
});
