<?php
// index.php — Halaman Utama LYDI (Triptych Vintage Coquette 1 Layar Penuh)
require_once __DIR__ . '/includes/header.php';
$accessories = $pdo->query("SELECT * FROM accessories")->fetchAll();
?>

<style>
  .lydi-footer {
    display: none !important;
  }

  @media (min-width: 961px) {
    html, body {
      height: 100dvh;
      overflow: hidden;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    .main-content {
      flex: 1;
      min-height: 0;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }
    .lydi-home-fit.container.triptych-grid {
      flex: 1;
      min-height: 0;
      height: 100%;
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: minmax(280px, 1.04fr) minmax(300px, 1.12fr) minmax(300px, 1.16fr);
      gap: 14px;
      padding: 12px 20px 14px;
      box-sizing: border-box;
    }
    .lydi-home-fit > * {
      min-height: 0;
      height: 100%;
    }
  }

  .lydi-col-left {
    position: relative;
    border-radius: 56px 56px 16px 16px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 10px;
    padding: 16px 18px 14px;
    min-height: 0;
  }
  .lydi-hero-media {
    position: relative;
    flex: 1;
    min-height: 85px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #E5CFD5;
  }
  .lydi-hero-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .lydi-arch-center {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    text-align: center;
    padding: 14px 18px;
    gap: 6px;
    min-height: 0;
  }
  .lydi-bracelet-stage {
    flex: 1;
    min-height: 0;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .lydi-bracelet-stage svg {
    width: 100%;
    height: 100%;
    max-width: 300px;
    max-height: 275px;
    filter: drop-shadow(0 10px 18px rgba(168, 100, 115, 0.16));
  }
  .lydi-products-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 10px;
    min-height: 0;
  }
  .lydi-prod-card {
    padding: 0;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    min-height: 0;
  }
  .lydi-prod-img-wrap {
    position: relative;
    flex: 1;
    min-height: 64px;
    overflow: hidden;
    background: #F7E7EB;
  }
  .lydi-prod-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .lydi-prod-meta {
    padding: 7px 10px;
    border-top: 1px solid #E5CFD5;
    background: #FFFDFC;
    flex-shrink: 0;
  }
</style>

<section class="container triptych-grid lydi-home-fit">
  <!-- Kolom 1: Editorial + Foto Studio Utama Vintage Coquette -->
  <div class="card lydi-col-left">
    <!-- Ornamen Mawar Pastel Pojok -->
    <svg viewBox="0 0 72 72" width="36" height="36" style="position:absolute; top:10px; right:16px; pointer-events:none; opacity:0.8;" aria-hidden="true">
      <path d="M36 38 C35 49, 34 58, 34 65" stroke="#8FA893" stroke-width="1.6" stroke-linecap="round" fill="none" />
      <path d="M35 49 C25 46, 19 49, 17 54 C24 55, 30 53, 35 50 Z" fill="#BDD0BF" stroke="#6F8773" stroke-width="1" />
      <path d="M35 46 C44 42, 51 44, 54 49 C47 51, 40 49, 35 47 Z" fill="#BDD0BF" stroke="#6F8773" stroke-width="1" />
      <circle cx="36" cy="26" r="12" fill="#F5D6DF" stroke="#A86473" stroke-width="1.2" />
      <path d="M29 25 C31 19, 41 19, 42 26 C42 32, 31 32, 31 26" stroke="#A86473" stroke-width="1.1" fill="none" />
    </svg>

    <div>
      <div style="display:flex; align-items:center; gap:7px; margin-bottom:3px;">
        <svg viewBox="0 0 80 56" width="24" height="16" fill="none" aria-hidden="true">
          <path d="M38 24 C23 9, 6 12, 8 24 C10 35, 25 34, 38 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
          <path d="M42 24 C57 9, 74 12, 72 24 C70 35, 55 34, 42 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
          <ellipse cx="40" cy="24.5" rx="5.5" ry="4.5" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.3" />
        </svg>
        <p style="font-size:0.84rem; color:var(--accent-rose); font-family:'Cormorant Garamond',serif; font-style:italic; font-weight:600; margin:0;">
          Kustomisasi Aksesoris by LYDI
        </p>
      </div>
      <h1 style="font-size:clamp(1.75rem, 2.3vw, 2.2rem); line-height:1.05; margin:0 0 6px;">
        Kelembutan Pita &amp; Mutiara Klasik.
      </h1>
      <p style="font-size:0.8rem; color:var(--ink-secondary); line-height:1.45; margin:0;">
        Rancang gelang mutiara, kalung choker pita, bag charm, atau cincin dainty bernuansa pink &amp; pastel lembut dengan harga per manik real-time, ukiran nama, dan charm personal.
      </p>
    </div>

    <div class="lydi-hero-media">
      <img src="<?= baseUrl('assets/img/hero.jpg') ?>" alt="Koleksi LYDI Wanita Vintage Coquette">
      <svg viewBox="0 0 80 56" width="30" height="20" class="vintage-corner-ornament" fill="none" aria-hidden="true">
        <path d="M38 24 C23 9, 6 12, 8 24 C10 35, 25 34, 38 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
        <path d="M42 24 C57 9, 74 12, 72 24 C70 35, 55 34, 42 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
        <path d="M36 25 L16 49 M44 25 L64 49" stroke="#A86473" stroke-width="1.3" stroke-linecap="round" />
        <ellipse cx="40" cy="24.5" rx="5.5" ry="4.5" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.3" />
      </svg>
    </div>

    <div style="display:flex; flex-direction:column; gap:7px; flex-shrink:0;">
      <div style="display:flex; gap:8px;">
        <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-primary" style="flex:1; padding:8px 12px; font-size:0.84rem;">Buka Studio Kustom</a>
        <a href="<?= baseUrl('pages/keranjang.php') ?>" class="btn btn-champagne" style="padding:8px 12px; font-size:0.84rem;">Tas Belanja</a>
      </div>
      <svg viewBox="0 0 240 12" class="vintage-lace-divider" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M0 2 Q10 10 20 2 Q30 10 40 2 Q50 10 60 2 Q70 10 80 2 Q90 10 100 2 Q110 10 120 2 Q130 10 140 2 Q150 10 160 2 Q170 10 180 2 Q190 10 200 2 Q210 10 220 2 Q230 10 240 2" stroke="#DFC4CC" stroke-width="1.2" />
      </svg>
    </div>
  </div>

  <!-- Kolom 2: Portal Blush, Tiara Mutiara & Gelang Detail Tengah -->
  <div class="arch-card lydi-arch-center">
    <div style="flex-shrink:0;">
      <svg viewBox="0 0 120 56" width="54" height="25" style="opacity:0.88; margin:0 auto -4px; display:block;" fill="none" aria-hidden="true">
        <path d="M12 45 C35 34, 85 34, 108 45" stroke="#C19E7B" stroke-width="2" stroke-linecap="round" />
        <path d="M16 42 C26 20, 42 20, 46 35 C51 10, 69 10, 74 35 C78 20, 94 20, 104 42" stroke="#C19E7B" stroke-width="1.5" stroke-linejoin="round" />
        <ellipse cx="60" cy="23" rx="5.5" ry="7" fill="#F4D2DC" stroke="#A86473" stroke-width="1.2" />
        <circle cx="60" cy="11" r="3.2" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.1" />
        <circle cx="38" cy="22" r="2.6" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1" />
        <circle cx="82" cy="22" r="2.6" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1" />
      </svg>
      <span style="font-size:0.8rem; color:var(--accent-rose); font-family:'Cormorant Garamond',serif; font-style:italic; font-weight:600;">Pratinjau Studio Langsung</span>
      <h2 style="font-size:1.48rem; margin:0;">Gelang Mutiara &amp; Pita</h2>
    </div>

    <div class="lydi-bracelet-stage">
      <svg viewBox="0 0 300 280" aria-label="Gelang Mutiara dan Pita Vintage Coquette LYDI">
        <defs>
          <radialGradient id="lydiPearlMain" cx="32%" cy="28%" r="68%">
            <stop offset="0%" stop-color="#FFFFFF" />
            <stop offset="45%" stop-color="#FFF8FA" />
            <stop offset="82%" stop-color="#EED6DD" />
            <stop offset="100%" stop-color="#D5B2BC" />
          </radialGradient>

          <radialGradient id="lydiPinkBead" cx="32%" cy="28%" r="68%">
            <stop offset="0%" stop-color="#FFE9F0" />
            <stop offset="52%" stop-color="#F1B3C2" />
            <stop offset="100%" stop-color="#C87B8E" />
          </radialGradient>

          <radialGradient id="lydiSageBead" cx="32%" cy="28%" r="68%">
            <stop offset="0%" stop-color="#F2F9F3" />
            <stop offset="58%" stop-color="#C4D8C6" />
            <stop offset="100%" stop-color="#8FA893" />
          </radialGradient>

          <radialGradient id="lydiLilacBead" cx="32%" cy="28%" r="68%">
            <stop offset="0%" stop-color="#FAF4FF" />
            <stop offset="58%" stop-color="#DECBE9" />
            <stop offset="100%" stop-color="#A88EB8" />
          </radialGradient>

          <linearGradient id="lydiSilkBow" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#FFE3EC" />
            <stop offset="55%" stop-color="#F3BAC9" />
            <stop offset="100%" stop-color="#D994A6" />
          </linearGradient>

          <linearGradient id="lydiChampagneGold" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#F5E1C8" />
            <stop offset="55%" stop-color="#D8B38A" />
            <stop offset="100%" stop-color="#B38A5E" />
          </linearGradient>
        </defs>

        <circle cx="150" cy="128" r="102" fill="none" stroke="#C7A98B" stroke-width="0.9" stroke-dasharray="2.5 5" opacity="0.5" />
        <circle cx="150" cy="128" r="94" fill="none" stroke="#E5CFD5" stroke-width="0.8" opacity="0.55" />

        <ellipse cx="150" cy="128" rx="76" ry="70" fill="none" stroke="#DDA3B1" stroke-width="4.2" />
        <ellipse cx="150" cy="128" rx="79.5" ry="73.5" fill="none" stroke="url(#lydiChampagneGold)" stroke-width="1.2" stroke-dasharray="3.5 2.5" />
        <ellipse cx="150" cy="128" rx="72.5" ry="66.5" fill="none" stroke="#F8E7EC" stroke-width="1.2" opacity="0.9" />

        <?php
        $cx = 150;
        $cy = 128;
        $rx = 76;
        $ry = 70;
        $totalBeads = 16;
        $fills = [
            'url(#lydiPearlMain)',
            'url(#lydiPinkBead)',
            'url(#lydiPearlMain)',
            'url(#lydiSageBead)',
            'url(#lydiPearlMain)',
            'url(#lydiLilacBead)',
            'url(#lydiPearlMain)',
            'url(#lydiPinkBead)',
        ];
        for ($i = 0; $i < $totalBeads; $i++):
            $deg = -90 + ($i * (360 / $totalBeads));
            $rad = deg2rad($deg);
            $bx = round($cx + $rx * cos($rad), 2);
            $by = round($cy + $ry * sin($rad), 2);
            $fill = $fills[$i % count($fills)];
            $isPearl = ($i % 2 === 0);
            $radius = $isPearl ? 8.2 : 7.3;
            $strokeColor = $isPearl ? '#C7A98B' : '#9E5869';
        ?>
          <g>
            <circle cx="<?= $bx ?>" cy="<?= round($by + 1.4, 2) ?>" r="<?= $radius ?>" fill="#A86473" opacity="0.12" />
            <circle cx="<?= $bx ?>" cy="<?= $by ?>" r="<?= $radius ?>" fill="<?= $fill ?>" stroke="<?= $strokeColor ?>" stroke-width="1.15" />
            <ellipse cx="<?= round($bx - 2.3, 2) ?>" cy="<?= round($by - 2.5, 2) ?>" rx="2.3" ry="1.5" transform="rotate(-28 <?= round($bx - 2.3, 2) ?> <?= round($by - 2.5, 2) ?>)" fill="#FFFFFF" opacity="0.9" />
          </g>
        <?php endfor; ?>

        <g transform="translate(212, 62) rotate(24)">
          <path d="M-3 3 C-7 13, -15 21, -21 26 L-15 28 C-10 22, -3 14, 0 5 Z" fill="url(#lydiSilkBow)" stroke="#9E5869" stroke-width="1.1" stroke-linejoin="round" />
          <path d="M3 3 C8 13, 15 21, 21 26 L15 28 C10 22, 3 14, 0 5 Z" fill="url(#lydiSilkBow)" stroke="#9E5869" stroke-width="1.1" stroke-linejoin="round" />

          <path d="M-2 0 C-15 -16, -32 -12, -29 2 C-27 12, -12 10, -2 2 Z" fill="url(#lydiSilkBow)" stroke="#9E5869" stroke-width="1.2" />
          <path d="M2 0 C15 -16, 32 -12, 29 2 C27 12, 12 10, 2 2 Z" fill="url(#lydiSilkBow)" stroke="#9E5869" stroke-width="1.2" />

          <path d="M-6 0 C-14 -7, -22 -5, -23 1" fill="none" stroke="#FFFDFC" stroke-width="1.1" stroke-linecap="round" opacity="0.75" />
          <path d="M6 0 C14 -7, 22 -5, 23 1" fill="none" stroke="#FFFDFC" stroke-width="1.1" stroke-linecap="round" opacity="0.75" />

          <rect x="-4.5" y="-4.5" width="9" height="9" rx="3.2" fill="#FFFDFB" stroke="url(#lydiChampagneGold)" stroke-width="1.3" />
        </g>

        <line x1="224" y1="84" x2="229" y2="96" stroke="#C7A98B" stroke-width="1.1" />
        <circle cx="229" cy="99" r="3.6" fill="url(#lydiPearlMain)" stroke="#C7A98B" stroke-width="1" />

        <circle cx="150" cy="199" r="3.2" fill="none" stroke="url(#lydiChampagneGold)" stroke-width="1.4" />
        <line x1="150" y1="202.2" x2="150" y2="207" stroke="url(#lydiChampagneGold)" stroke-width="1.4" />

        <circle cx="150" cy="224" r="17.5" fill="url(#lydiChampagneGold)" stroke="#9E5869" stroke-width="1.2" />
        <circle cx="150" cy="224" r="14.8" fill="#FFFDFB" stroke="#D8B38A" stroke-width="1" />
        <circle cx="150" cy="224" r="12.3" fill="#FAF0F2" stroke="#E5CFD5" stroke-width="0.9" stroke-dasharray="2 2" />

        <text x="150" y="227.5" text-anchor="middle" fill="#8C4A5A" font-size="8.6" font-weight="700" letter-spacing="1.2" font-family="JetBrains Mono, monospace">LYDI</text>
      </svg>
    </div>

    <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-primary" style="width:100%; padding:8px 14px; font-size:0.84rem; flex-shrink:0;">Rancang Desain Anda</a>
  </div>

  <!-- Kolom 3: 4 Kartu Produk Wanita Bergambar Contoh + Ornamen Pojok -->
  <div class="lydi-products-grid">
    <?php foreach ($accessories as $acc): ?>
      <?php $imgFile = $acc['id'] . '.jpg'; ?>
      <a href="<?= baseUrl('pages/kustomisasi.php?jenis=' . urlencode($acc['id'])) ?>" class="card lydi-prod-card">
        <div class="lydi-prod-img-wrap">
          <img src="<?= baseUrl('assets/img/' . $imgFile) ?>" alt="<?= htmlspecialchars($acc['nama']) ?>">
          <svg viewBox="0 0 80 56" width="24" height="16" class="vintage-corner-ornament" fill="none" aria-hidden="true">
            <path d="M38 24 C23 9, 6 12, 8 24 C10 35, 25 34, 38 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
            <path d="M42 24 C57 9, 74 12, 72 24 C70 35, 55 34, 42 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
            <ellipse cx="40" cy="24.5" rx="5.5" ry="4.5" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.3" />
          </svg>
        </div>
        <div class="lydi-prod-meta">
          <div class="mono" style="font-size:0.7rem; font-weight:600; color:var(--accent-rose); line-height:1.2;"><?= formatRupiah($acc['harga_dasar']) ?></div>
          <strong style="font-size:0.92rem; font-family:'Cormorant Garamond',serif; display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($acc['nama']) ?></strong>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
