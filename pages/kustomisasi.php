<?php
// pages/kustomisasi.php — Studio Kustomisasi LYDI
require_once __DIR__ . '/../includes/header.php';

$accessories = $pdo->query("SELECT * FROM accessories")->fetchAll();
$materials   = $pdo->query("SELECT * FROM materials")->fetchAll();
$beads       = $pdo->query("SELECT * FROM beads")->fetchAll();
$charms      = $pdo->query("SELECT * FROM charms")->fetchAll();

// Validasi parameter ?jenis= agar selalu cocok dengan salah satu aksesori
$accessoryIds  = array_column($accessories, 'id');
$selectedJenis = $_GET['jenis'] ?? '';
if (!in_array($selectedJenis, $accessoryIds, true)) {
    $selectedJenis = $accessoryIds[0] ?? 'gelang';
}
?>

<div class="container studio-page-toolbar">
  <a href="<?= baseUrl('index.php') ?>" class="btn btn-secondary" style="text-decoration:none;">
    ← Kembali ke Beranda
  </a>
</div>

<section class="container studio-grid" id="lydi-studio-app">

  <!-- PANEL PREVIEW -->
  <div style="display:flex;flex-direction:column;gap:14px;min-height:0;">

    <div class="card" style="flex:1;display:flex;flex-direction:column;min-height:0;">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
        <h3 style="font-size:1.25rem;">Visualisasi Live</h3>

        <div style="display:flex;align-items:center;gap:8px;">
          <span id="bead-capacity-badge" class="mono"
                style="font-size:.75rem;color:var(--accent-rose);font-weight:600;">
            0/17 manik
          </span>

          <button type="button" id="btn-reset-isian" class="btn btn-secondary"
                  style="padding:4px 10px;font-size:.72rem;">
            Reset
          </button>
        </div>
      </div>

      <div class="preview-box">
        <svg id="live-svg-preview" viewBox="0 0 320 290" width="100%" height="100%"
             role="img" aria-label="Visualisasi 3D aksesori kustom"></svg>
        <span class="preview-hint" aria-hidden="true">Gerakkan kursor untuk melihat dari berbagai sudut</span>
      </div>
    </div>

    <!-- HARGA -->
    <div class="card" style="flex-shrink:0;">
      <div id="rincian-biaya-list"
           style="font-size:.78rem;color:var(--ink-secondary);display:flex;flex-direction:column;gap:4px;margin-bottom:10px;">
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:10px;border-top:1px dashed #E5CFD5;padding-top:10px;">
        <span style="font-size:.85rem;font-weight:600;">Total</span>

        <strong id="total-harga-display" class="mono" style="font-size:1.3rem;">
          Rp 35.000
        </strong>
      </div>

      <form action="<?= baseUrl('pages/keranjang.php') ?>" method="POST" id="add-to-cart-form">
        <div id="hidden-design-inputs"></div>

        <button type="submit" class="btn btn-primary" style="width:100%;">
          ♡ Tambah ke Keranjang
        </button>

        <p style="font-size:.75rem;color:var(--ink-secondary);text-align:center;margin-top:8px;">
          Simpan desain ini ke keranjang. Kamu masih bisa kembali dan membuat aksesori lainnya.
        </p>
      </form>
    </div>
  </div>

  <!-- PANEL KUSTOMISASI -->
  <div class="card" style="display:flex;flex-direction:column;min-height:0;">

    <!-- TAB -->
    <div class="step-tabs">
      <button type="button" class="step-tab-btn active" data-step-tab="1">
        01. Produk &amp; Ukuran
      </button>

      <button type="button" class="step-tab-btn" data-step-tab="2">
        02. Bahan &amp; Warna
      </button>

      <button type="button" class="step-tab-btn" data-step-tab="3">
        03. Susun Manik
      </button>

      <button type="button" class="step-tab-btn" data-step-tab="4">
        04. Inisial &amp; Charm
      </button>
    </div>

    <!-- STEP 1: PRODUK -->
    <div class="step-pane active" data-step-pane="1">
      <h3>Pilih Jenis Aksesoris</h3>

      <div class="option-grid">
        <?php foreach ($accessories as $acc): ?>
          <button type="button"
                  class="option-card <?= $acc['id'] === $selectedJenis ? 'active' : '' ?>"
                  data-acc="<?= htmlspecialchars($acc['id']) ?>"
                  data-nama="<?= htmlspecialchars($acc['nama']) ?>"
                  data-harga="<?= (int)$acc['harga_dasar'] ?>"
                  style="display:flex;align-items:center;gap:10px;">

            <img src="<?= baseUrl('assets/img/' . $acc['id'] . '.jpg') ?>"
                 alt="<?= htmlspecialchars($acc['nama']) ?>"
                 style="width:46px;height:46px;border-radius:8px;object-fit:cover;flex-shrink:0;border:1px solid #E5CFD5;">

            <div>
              <div style="font-weight:600;">
                <?= htmlspecialchars($acc['nama']) ?>
              </div>

              <div class="mono" style="font-size:.78rem;color:var(--ink-secondary);">
                <?= formatRupiah($acc['harga_dasar']) ?>
              </div>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

      <div style="margin-top:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <label style="font-size:.82rem;font-weight:600;">Pilih Ukuran</label>

          <span id="size-max-note" class="mono"
                style="font-size:.74rem;color:var(--accent-rose);font-weight:600;">
            Maks 17 manik
          </span>
        </div>

        <select id="size-select" style="margin-top:6px;">
          <option value="XS (14 cm)" data-max-beads="14">
            XS (14 cm) — Maks 14 manik
          </option>

          <option value="S (15.5 cm)" data-max-beads="17" selected>
            S (15.5 cm) — Maks 17 manik
          </option>

          <option value="M (17 cm)" data-max-beads="20">
            M (17 cm) — Maks 20 manik
          </option>

          <option value="L (18.5 cm)" data-max-beads="24">
            L (18.5 cm) — Maks 24 manik
          </option>
        </select>
      </div>
    </div>

    <!-- STEP 2: MATERIAL -->
    <div class="step-pane" data-step-pane="2">
      <h3>Pilih Warna &amp; Bahan Dasar</h3>

      <div class="option-grid">
        <?php foreach ($materials as $idx => $mat): ?>
          <button type="button"
                  class="option-card <?= $idx === 0 ? 'active' : '' ?>"
                  data-mat="<?= htmlspecialchars($mat['id']) ?>"
                  data-nama="<?= htmlspecialchars($mat['nama']) ?>"
                  data-hex="<?= htmlspecialchars($mat['warna_hex']) ?>"
                  data-harga="<?= (int)$mat['harga_tambahan'] ?>">

            <span class="bead-dot"
                  style="width:16px;height:16px;background:<?= htmlspecialchars($mat['warna_hex']) ?>;">
            </span>

            <div style="font-weight:600;font-size:.85rem;margin-top:4px;">
              <?= htmlspecialchars($mat['nama']) ?>
            </div>

            <div class="mono" style="font-size:.75rem;color:var(--ink-secondary);">
              +<?= formatRupiah($mat['harga_tambahan']) ?>
            </div>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- STEP 3: MANIK -->
    <div class="step-pane" data-step-pane="3">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
        <h3>Susun Manik-Manik (Harga Per Butir)</h3>

        <span id="step3-capacity-text" class="mono"
              style="font-size:.78rem;color:var(--accent-rose);font-weight:700;">
          0 / 17 manik
        </span>
      </div>

      <div style="display:flex;flex-direction:column;gap:8px;margin-top:10px;">
        <?php foreach ($beads as $bead): ?>
          <div class="bead-row">
            <div style="display:flex;align-items:center;gap:10px;">
              <span class="bead-dot"
                    style="background:<?= htmlspecialchars($bead['warna_hex']) ?>;">
              </span>

              <div>
                <div style="font-weight:600;font-size:.86rem;">
                  <?= htmlspecialchars($bead['nama']) ?>
                </div>

                <div class="mono" style="font-size:.76rem;color:var(--ink-secondary);">
                  <?= formatRupiah($bead['harga_per_butir']) ?> / butir
                </div>
              </div>
            </div>

            <div style="display:flex;gap:6px;">
              <button type="button" class="btn btn-secondary"
                      data-rem-bead-id="<?= (int)$bead['id'] ?>">
                -
              </button>

              <button type="button" class="btn btn-primary"
                      data-add-bead-id="<?= (int)$bead['id'] ?>"
                      data-bead-nama="<?= htmlspecialchars($bead['nama']) ?>"
                      data-bead-harga="<?= (int)$bead['harga_per_butir'] ?>"
                      data-bead-hex="<?= htmlspecialchars($bead['warna_hex']) ?>">
                +
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- STEP 4: INISIAL & CHARM -->
    <div class="step-pane" data-step-pane="4">

      <div>
        <label style="font-size:.8rem;font-weight:600;">Inisial (+Rp 5.000/huruf, maks 3 huruf)</label>
        <input type="text" id="initials-input"
               maxlength="3" placeholder="Contoh: CP" autocomplete="off" style="margin-top:6px;">
      </div>

      <div style="margin-top:14px;">
        <label style="font-size:.8rem;font-weight:600;">Charm Vintage Coquette</label>

        <div class="charm-picker-grid" role="group" aria-label="Pilih charm">
          <button type="button" class="charm-choice active" data-charm-choice=""
                  data-nama="" data-harga="0" data-gambar=""
                  aria-label="Tanpa charm" aria-pressed="true">
            <span class="charm-choice-art charm-choice-none" aria-hidden="true">—</span>
            <span class="charm-choice-name">Tanpa charm</span>
            <span class="charm-choice-price">Gratis</span>
          </button>
          <?php foreach ($charms as $ch): ?>
            <button type="button" class="charm-choice"
                    data-charm-choice="<?= (int)$ch['id'] ?>"
                    data-nama="<?= htmlspecialchars($ch['nama']) ?>"
                    data-harga="<?= (int)$ch['harga'] ?>"
                    data-gambar="<?= !empty($ch['gambar']) ? htmlspecialchars(baseUrl('assets/img/charms/' . $ch['gambar'])) : '' ?>"
                    aria-pressed="false">
              <?php if (!empty($ch['gambar'])): ?>
                <img src="<?= htmlspecialchars(baseUrl('assets/img/charms/' . $ch['gambar'])) ?>"
                     alt="<?= htmlspecialchars($ch['nama']) ?>" loading="lazy">
              <?php else: ?>
                <span class="charm-choice-art" data-charm-name="<?= htmlspecialchars($ch['nama']) ?>" aria-hidden="true"></span>
              <?php endif; ?>
              <span class="charm-choice-name"><?= htmlspecialchars($ch['nama']) ?></span>
              <span class="charm-choice-price"><?= formatRupiah($ch['harga']) ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="charm-selected-preview" aria-live="polite">
          <div id="charm-thumb" class="charm-selected-art"></div>
          <div>
            <strong id="charm-selected-name">Tanpa charm</strong>
            <p id="charm-selected-price">Tidak ada tambahan biaya.</p>
          </div>
        </div>
      </div>

      <div style="margin-top:18px;padding:14px;border-radius:12px;border:1px solid #E5CFD5;background:#FAF0F2;display:flex;align-items:center;gap:12px;">
        <svg viewBox="0 0 80 56" width="38" height="26" fill="none" aria-hidden="true" style="flex-shrink:0;">
          <path d="M38 24 C23 9, 6 12, 8 24 C10 35, 25 34, 38 25 Z"
                fill="#F4D2DC" stroke="#A86473" stroke-width="1.4"/>

          <path d="M42 24 C57 9, 74 12, 72 24 C70 35, 55 34, 42 25 Z"
                fill="#F4D2DC" stroke="#A86473" stroke-width="1.4"/>

          <ellipse cx="40" cy="24.5" rx="5.5" ry="4.5"
                   fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.3"/>
        </svg>

        <p style="font-size:.8rem;color:var(--ink-secondary);">
          Inisial huruf dan charm akan memperbarui visualisasi di panel kiri secara real-time sebelum ditambahkan ke keranjang.
        </p>
      </div>
    </div>

  </div>
</section>


<!-- FILE PREVIEW -->
<script src="<?= baseUrl('assets/js/lydi-preview.js') ?>"></script>

<script>
(function () {
  'use strict';

  /* ==============================
     ELEMENT
  ============================== */
  var svg       = document.getElementById('live-svg-preview');
  var previewBox = svg ? svg.closest('.preview-box') : null;
  var sizeSel   = document.getElementById('size-select');
  var thumb     = document.getElementById('charm-thumb');
  var charmChoices = document.querySelectorAll('[data-charm-choice]');
  var inis      = document.getElementById('initials-input');
  var resetBtn  = document.getElementById('btn-reset-isian');
  var form      = document.getElementById('add-to-cart-form');
  var hiddenBox = document.getElementById('hidden-design-inputs');

  var beads = [];

  if (previewBox && svg
      && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
      && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    previewBox.addEventListener('pointermove', function (event) {
      if (event.pointerType === 'touch') return;

      var bounds = previewBox.getBoundingClientRect();
      var horizontal = (event.clientX - bounds.left) / bounds.width;
      var vertical = (event.clientY - bounds.top) / bounds.height;

      svg.style.setProperty('--preview-tilt-x', ((0.5 - vertical) * 12).toFixed(1) + 'deg');
      svg.style.setProperty('--preview-tilt-y', ((horizontal - 0.5) * 16).toFixed(1) + 'deg');
    });

    previewBox.addEventListener('pointerleave', function () {
      svg.style.removeProperty('--preview-tilt-x');
      svg.style.removeProperty('--preview-tilt-y');
    });
  }

  var SIZE_OPTIONS = {
    gelang: [
      { value: 'XS (14 cm)', label: 'XS (14 cm) — Maks 14 manik', maxBeads: 14 },
      { value: 'S (15.5 cm)', label: 'S (15.5 cm) — Maks 17 manik', maxBeads: 17 },
      { value: 'M (17 cm)', label: 'M (17 cm) — Maks 20 manik', maxBeads: 20 },
      { value: 'L (18.5 cm)', label: 'L (18.5 cm) — Maks 24 manik', maxBeads: 24 }
    ],
    kalung: [
      { value: 'Choker (38 cm)', label: 'Choker (38 cm) — Maks 24 manik', maxBeads: 24 },
      { value: 'Dainty (42 cm)', label: 'Dainty (42 cm) — Maks 28 manik', maxBeads: 28 },
      { value: 'Layered (50 cm)', label: 'Layered (50 cm) — Maks 34 manik', maxBeads: 34 }
    ],
    gantungan_kunci: [
      { value: 'Petite (8 cm)', label: 'Petite (8 cm) — Maks 8 manik', maxBeads: 8 },
      { value: 'Sweet (11 cm)', label: 'Sweet (11 cm) — Maks 11 manik', maxBeads: 11 },
      { value: 'Ribbon Long (14 cm)', label: 'Ribbon Long (14 cm) — Maks 14 manik', maxBeads: 14 }
    ],
    cincin: [
      { value: 'Size 5 (15.7 mm)', label: 'Size 5 (15.7 mm) — Maks 8 manik', maxBeads: 8 },
      { value: 'Size 6 (16.5 mm)', label: 'Size 6 (16.5 mm) — Maks 9 manik', maxBeads: 9 },
      { value: 'Size 7 (17.3 mm)', label: 'Size 7 (17.3 mm) — Maks 11 manik', maxBeads: 11 },
      { value: 'Size 8 (18.1 mm)', label: 'Size 8 (18.1 mm) — Maks 12 manik', maxBeads: 12 }
    ]
  };

  function populateSizeOptions(accId) {
    var opts = SIZE_OPTIONS[accId] || SIZE_OPTIONS.gelang;
    if (!sizeSel) return;

    var selectedIdx = accId === 'gelang' ? 1 : 0;
    sizeSel.innerHTML = opts.map(function (o, i) {
      return '<option value="' + o.value + '" data-max-beads="' + o.maxBeads + '"' +
        (i === selectedIdx ? ' selected' : '') + '>' + o.label + '</option>';
    }).join('');
  }

  /* ==============================
     MAX MANIK
  ============================== */
  function maxBeads() {
    var option = sizeSel.selectedOptions[0];

    return parseInt(option && option.dataset.maxBeads, 10) || 17;
  }

  /* ==============================
     MATERIAL
  ============================== */
  function activeMaterial() {
    return document.querySelector('[data-mat].active')
      || document.querySelector('[data-mat]');
  }

  function matHex() {
    var material = activeMaterial();

    return material ? material.dataset.hex : '#B8CDB5';
  }

  /* ==============================
     ACCESSORY
  ============================== */
  function activeAccessory() {
    return document.querySelector('[data-acc].active')
      || document.querySelector('[data-acc]');
  }

  function jenisAktif() {
    var acc = activeAccessory();

    return acc
      ? acc.dataset.acc + ' ' + acc.dataset.nama
      : <?= json_encode($selectedJenis) ?>;
  }

  /* ==============================
     CHARM
  ============================== */
  function selectedCharm() {
    return document.querySelector('[data-charm-choice].active')
      || charmChoices[0]
      || null;
  }

  function charmNama() {
    var option = selectedCharm();

    return option ? (option.dataset.nama || '') : '';
  }

  function charmImg() {
    var option = selectedCharm();

    return option ? (option.dataset.gambar || '') : '';
  }

  /* ==============================
     RUPIAH
  ============================== */
  function rupiah(n) {
    return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
  }

  /* ==============================
     HITUNG HARGA
     RUMUS ASLI DIPERTAHANKAN
  ============================== */
  function calculateTotal() {
    var acc   = activeAccessory();
    var mat   = activeMaterial();
    var charm = selectedCharm();

    var total = Number(acc && acc.dataset.harga || 0)
              + Number(mat && mat.dataset.harga || 0);

    beads.forEach(function (b) {
      total += Number(b.harga || 0);
    });

    total += inis.value.trim().length * 5000;

    total += Number(charm && charm.dataset.harga || 0);

    return total;
  }

  /* ==============================
     RINCIAN HARGA
  ============================== */
  function breakdownRows() {
    var rows  = [];
    var acc   = activeAccessory();
    var mat   = activeMaterial();
    var charm = selectedCharm();

    if (acc) {
      rows.push(['Dasar ' + acc.dataset.nama, Number(acc.dataset.harga || 0)]);
    }

    if (mat) {
      rows.push(['Bahan ' + mat.dataset.nama, Number(mat.dataset.harga || 0)]);
    }

    /* Manik dikelompokkan per jenis */
    var groups = {};
    var order  = [];

    beads.forEach(function (b) {
      if (!groups[b.id]) {
        groups[b.id] = { nama: b.nama, count: 0, sum: 0 };
        order.push(b.id);
      }

      groups[b.id].count++;
      groups[b.id].sum += Number(b.harga || 0);
    });

    order.forEach(function (id) {
      var g = groups[id];
      rows.push([g.nama + ' (' + g.count + 'x)', g.sum]);
    });

    var ini = inis.value.trim();
    if (ini) {
      rows.push(['Inisial: ' + ini + ' (' + ini.length + ' huruf)', ini.length * 5000]);
    }

    if (charm && Number(charm.dataset.harga || 0) > 0) {
      rows.push(['Charm ' + charm.dataset.nama, Number(charm.dataset.harga)]);
    }

    return rows;
  }

  function renderBreakdown() {
    var box = document.getElementById('rincian-biaya-list');

    if (!box) return;

    box.innerHTML = '';

    breakdownRows().forEach(function (r) {
      var row   = document.createElement('div');
      var label = document.createElement('span');
      var price = document.createElement('span');

      row.style.cssText = 'display:flex;justify-content:space-between;gap:10px;';
      price.className   = 'mono';

      label.textContent = r[0];
      price.textContent = rupiah(r[1]);

      row.appendChild(label);
      row.appendChild(price);
      box.appendChild(row);
    });
  }

  /* ==============================
     HIDDEN INPUT
  ============================== */
  function addHidden(name, value) {
    var input = document.createElement('input');

    input.type = 'hidden';
    input.name = name;
    input.value = value == null ? '' : value;

    hiddenBox.appendChild(input);
  }

  function syncHiddenInputs() {
    hiddenBox.innerHTML = '';

    var acc = activeAccessory();
    var mat = activeMaterial();

    addHidden('accessory_id', acc ? acc.dataset.acc : 'gelang');
    addHidden('ukuran', sizeSel.value);
    addHidden('material_id', mat ? mat.dataset.mat : '');

    beads.forEach(function (b) {
      addHidden('bead_ids[]', b.id);
    });

    addHidden('ukiran_nama', '');
    addHidden('inisial', inis.value.trim());
    var charm = selectedCharm();
    addHidden('charm_id', charm ? charm.dataset.charmChoice : '');
    addHidden('total_harga', calculateTotal());
  }

  /* ==============================
     KAPASITAS MANIK
  ============================== */
  function updateCapacityDisplay() {
    var max = maxBeads();
    var count = beads.length;

    var badge = document.getElementById('bead-capacity-badge');
    var step3 = document.getElementById('step3-capacity-text');
    var maxNote = document.getElementById('size-max-note');

    if (badge) {
      badge.textContent = count + '/' + max + ' manik';
    }

    if (step3) {
      step3.textContent = count + ' / ' + max + ' manik';
    }

    if (maxNote) {
      maxNote.textContent = 'Maks ' + max + ' manik';
    }
  }

  /* ==============================
     RENDER PREVIEW
  ============================== */
  function draw() {
    if (beads.length > maxBeads()) {
      beads = beads.slice(0, maxBeads());
    }

    if (typeof LydiPreview === 'undefined') {
      console.error('LydiPreview tidak ditemukan. Periksa file lydi-preview.js');
      return;
    }

    LydiPreview.render(svg, {
      jenis: jenisAktif(),

      beads: beads.map(function (b) {
        return b.hex;
      }),

      matHex: matHex(),
      initials: inis.value,
      charmNama: charmNama(),
      charmImg: charmImg()
    });

    /* Preview charm */
    var charm = selectedCharm();
    var selectedCharmName = document.getElementById('charm-selected-name');
    var selectedCharmPrice = document.getElementById('charm-selected-price');
    var charmImage = charmImg();

    thumb.innerHTML = '';
    if (charmImage) {
      var selectedImage = document.createElement('img');
      selectedImage.src = charmImage;
      selectedImage.alt = charmNama();
      thumb.appendChild(selectedImage);
    } else if (charmNama()) {
      thumb.innerHTML = LydiPreview.charmSVG(charmNama())
        || '<span class="charm-empty-label">Charm</span>';
      if (thumb.firstElementChild) {
        thumb.firstElementChild.setAttribute('width', '112');
        thumb.firstElementChild.setAttribute('height', '112');
      }
    } else {
      thumb.innerHTML = '<span class="charm-empty-label">Tanpa charm</span>';
    }

    if (selectedCharmName) {
      selectedCharmName.textContent = charmNama() || 'Tanpa charm';
    }
    if (selectedCharmPrice) {
      selectedCharmPrice.textContent = charm && charm.dataset.charmChoice
        ? rupiah(charm.dataset.harga)
        : 'Tidak ada tambahan biaya.';
    }
    charmChoices.forEach(function (choice) {
      var isSelected = choice === charm;
      choice.classList.toggle('active', isSelected);
      choice.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });

    updateCapacityDisplay();

    /* Harga asli */
    var total = calculateTotal();
    var priceDisplay = document.getElementById('total-harga-display');

    if (priceDisplay) {
      priceDisplay.textContent = rupiah(total);
    }

    renderBreakdown();

    syncHiddenInputs();
  }

  /* ==============================
     RESET
  ============================== */
  function resetIsian() {
    beads = [];

    inis.value = '';
    charmChoices.forEach(function (choice) {
      choice.classList.remove('active');
      choice.setAttribute('aria-pressed', 'false');
    });
    if (charmChoices.length) {
      charmChoices[0].classList.add('active');
      charmChoices[0].setAttribute('aria-pressed', 'true');
    }

    draw();
  }

  /* ==============================
     CLICK EVENT
  ============================== */
  document.addEventListener('click', function (e) {

    /* Pilih produk */
    var acc = e.target.closest('[data-acc]');

    if (acc) {
      document.querySelectorAll('[data-acc]').forEach(function (item) {
        item.classList.remove('active');
      });

      acc.classList.add('active');
      populateSizeOptions(acc.dataset.acc);
      draw();
      return;
    }

    /* Pilih material */
    var mat = e.target.closest('[data-mat]');

    if (mat) {
      document.querySelectorAll('[data-mat]').forEach(function (item) {
        item.classList.remove('active');
      });

      mat.classList.add('active');
      draw();
      return;
    }

    /* Tambah manik */
    var add = e.target.closest('[data-add-bead-id]');

    if (add) {
      if (beads.length < maxBeads()) {
        beads.push({
          id: add.dataset.addBeadId,
          nama: add.dataset.beadNama,
          hex: add.dataset.beadHex,
          harga: Number(add.dataset.beadHarga || 0)
        });
      }

      draw();
      return;
    }

    /* Kurangi manik */
    var rem = e.target.closest('[data-rem-bead-id]');

    if (rem) {
      for (var i = beads.length - 1; i >= 0; i--) {
        if (beads[i].id === rem.dataset.remBeadId) {
          beads.splice(i, 1);
          break;
        }
      }

      draw();
    }
  });

  /* ==============================
     EVENT RESET
  ============================== */
  if (resetBtn) {
    resetBtn.addEventListener('click', resetIsian);
  }

  /* ==============================
     EVENT CHANGE
  ============================== */
  sizeSel.addEventListener('change', draw);
  charmChoices.forEach(function (choice) {
    choice.addEventListener('click', function () {
      charmChoices.forEach(function (item) {
        item.classList.remove('active');
        item.setAttribute('aria-pressed', 'false');
      });
      choice.classList.add('active');
      choice.setAttribute('aria-pressed', 'true');
      draw();
    });
  });

  document.querySelectorAll('.charm-choice-art').forEach(function (art) {
    art.innerHTML = LydiPreview.charmSVG(art.dataset.charmName);
  });

  /* ==============================
     EVENT INPUT
  ============================== */
  inis.addEventListener('input', draw);

  /* ==============================
     CHECKOUT
  ============================== */
  if (form) {
    form.addEventListener('submit', function () {
      syncHiddenInputs();
    });
  }

  /* ==============================
     RENDER PERTAMA
  ============================== */
  function initStudio() {
    var initialAcc = activeAccessory();
    if (initialAcc && initialAcc.dataset.acc) {
      populateSizeOptions(initialAcc.dataset.acc);
    }
    draw();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initStudio);
  } else {
    initStudio();
  }

})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
