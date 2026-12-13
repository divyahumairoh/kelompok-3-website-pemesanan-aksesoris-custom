<?php
// index.php — Beranda LYDI
require_once __DIR__ . '/includes/header.php';
$accessories = $pdo->query("SELECT * FROM accessories")->fetchAll(PDO::FETCH_ASSOC);
$categoryOrder = array_flip(['gelang', 'kalung', 'cincin', 'gantungan_kunci']);
usort($accessories, function ($left, $right) use ($categoryOrder) {
    return ($categoryOrder[$left['id']] ?? PHP_INT_MAX)
        <=> ($categoryOrder[$right['id']] ?? PHP_INT_MAX);
});
?>

<style>
  .home-announcement {
    padding: 9px 16px;
    background: #4A3237;
    color: #FFFDFB;
    font-size: .68rem;
    font-weight: 600;
    letter-spacing: .12em;
    text-align: center;
    text-transform: uppercase;
  }

  .home-page {
    width: min(100% - 40px, 1280px);
    margin: 0 auto;
  }

  @keyframes home-arrive {
    0% { opacity: 0; transform: translateY(22px) scale(.985); }
    72% { opacity: 1; transform: translateY(-3px) scale(1.004); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
  }

  @keyframes home-fade-up {
    from { opacity: 0; transform: translateY(14px); }
    to { opacity: 1; transform: translateY(0); }
  }

  @keyframes home-card-arrive {
    from { opacity: 0; filter: blur(4px); }
    to { opacity: 1; filter: blur(0); }
  }

  .home-hero {
    display: grid;
    min-height: min(690px, calc(100vh - 130px));
    grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
    align-items: center;
    gap: clamp(30px, 6vw, 84px);
    padding: clamp(34px, 5vw, 66px) 0 clamp(50px, 7vw, 88px);
  }

  .home-copy {
    max-width: 560px;
    padding: 8px 0;
    animation: home-arrive 1.1s cubic-bezier(.2, .8, .2, 1) both;
  }
  .home-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--accent-rose);
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .18em;
    text-transform: uppercase;
  }

  .home-eyebrow::before {
    width: 28px;
    height: 1px;
    background: var(--accent-gold);
    content: "";
  }

  .home-copy h1 {
    margin-top: 19px;
    font-size: clamp(3.35rem, 6.6vw, 6.1rem);
    font-weight: 600;
    letter-spacing: -.045em;
    line-height: .89;
  }

  .home-copy h1 em { color: var(--accent-rose); font-weight: 500; }
  .home-description {
    max-width: 440px;
    margin-top: 20px;
    color: var(--ink-secondary);
    font-size: clamp(.88rem, 1.2vw, 1rem);
    line-height: 1.8;
  }

  .home-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 28px; }
  .home-actions .btn { min-height: 46px; padding: 12px 19px; }
  .home-gate-note {
    margin-top: 13px;
    color: var(--ink-secondary);
    font-size: .72rem;
    line-height: 1.55;
  }
  .home-signature {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 32px;
    color: var(--ink-secondary);
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.03rem;
    font-style: italic;
  }

  .home-signature::before {
    width: 42px;
    height: 1px;
    background: #D9C2BD;
    content: "";
  }

  .home-visual {
    position: relative;
    min-height: clamp(390px, 62vh, 640px);
    overflow: hidden;
    border: 1px solid rgba(206, 173, 181, .62);
    border-radius: 46% 46% 16px 16px;
    background: radial-gradient(circle at 50% 32%, #FFFDFB 0, #F5E0E5 60%, #EAD1D8 100%);
    box-shadow: 0 28px 70px -38px rgba(96, 62, 68, .42);
    animation: home-arrive 1.25s cubic-bezier(.2, .8, .2, 1) .18s both;
  }

  .home-visual img {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }

  .home-visual-caption {
    position: absolute;
    right: 16px;
    bottom: 16px;
    left: 16px;
    padding: 15px 18px;
    border: 1px solid rgba(255,255,255,.72);
    border-radius: 13px;
    background: rgba(255,253,251,.9);
    backdrop-filter: blur(9px);
    animation: home-fade-up .9s cubic-bezier(.16, 1, .3, 1) .48s both;
  }

  .home-visual-caption span {
    color: var(--accent-rose);
    font-size: .62rem;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
  }

  .home-visual-caption strong {
    display: block;
    margin-top: 3px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    font-weight: 600;
  }

  .home-section { padding: clamp(44px, 7vw, 76px) 0; }
  .home-section-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 22px;
    animation: home-fade-up .85s cubic-bezier(.16, 1, .3, 1) both;
  }

  .home-section-heading h2 {
    margin-top: 7px;
    font-size: clamp(2rem, 4vw, 3.15rem);
    font-weight: 600;
    letter-spacing: -.025em;
    line-height: 1;
  }

  .home-section-heading > p {
    max-width: 340px;
    color: var(--ink-secondary);
    font-size: .8rem;
    line-height: 1.7;
  }

  .home-category-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
  }

  .home-category {
    display: flex;
    min-width: 0;
    flex-direction: column;
    overflow: hidden;
    padding: 0;
    color: inherit;
    text-decoration: none;
    transition: transform .48s cubic-bezier(.34, 1.56, .64, 1), box-shadow .24s ease, border-color .2s ease;
    animation: home-card-arrive .85s cubic-bezier(.16, 1, .3, 1) both;
  }

  .home-category:nth-child(1) { animation-delay: .1s; }
  .home-category:nth-child(2) { animation-delay: .2s; }
  .home-category:nth-child(3) { animation-delay: .3s; }
  .home-category:nth-child(4) { animation-delay: .4s; }

  .home-category:hover,
  .home-category:focus-visible {
    transform: translateY(-5px) scale(1.012);
    box-shadow: 0 20px 36px -22px rgba(96, 62, 68, .34), inset 0 1px 0 rgba(255, 255, 255, .9);
  }

  .home-category:focus-visible {
    outline: 2px solid var(--accent-rose);
    outline-offset: 3px;
  }

  .home-category:active { transform: scale(.985); }

  .home-category-image {
    position: relative;
    aspect-ratio: 1 / 1.05;
    overflow: hidden;
    background: #F5E5E8;
  }

  .home-category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .48s cubic-bezier(.2, .8, .2, 1);
  }

  .home-category:hover .home-category-image img { transform: scale(1.045); }

  .home-category-action {
    position: absolute;
    right: 12px;
    bottom: 12px;
    display: grid;
    width: 36px;
    height: 36px;
    place-items: center;
    border-radius: 50%;
    background: rgba(255,253,251,.94);
    color: var(--accent-rose);
    font-size: 1.05rem;
    transition: transform .38s cubic-bezier(.34, 1.56, .64, 1);
  }

  .home-category:hover .home-category-action { transform: translateX(3px); }
  .home-category-body { padding: 15px 15px 16px; }
  .home-category-kicker {
    color: var(--accent-rose);
    font-size: .62rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
  }

  .home-category h3 {
    margin-top: 5px;
    font-size: 1.28rem;
    font-weight: 600;
    line-height: 1.1;
  }

  .home-category-description {
    min-height: 42px;
    margin-top: 7px;
    color: var(--ink-secondary);
    font-size: .7rem;
    line-height: 1.55;
  }

  .home-category-price {
    display: block;
    margin-top: 12px;
    color: var(--accent-rose);
    font-family: 'JetBrains Mono', monospace;
    font-size: .7rem;
    font-weight: 600;
  }

  .home-category-cta {
    display: block;
    margin-top: 9px;
    color: var(--accent-rose);
    font-size: .69rem;
    font-weight: 700;
  }

  .home-steps-section {
    display: grid;
    grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr);
    align-items: center;
    gap: 32px;
    margin: 20px 0 76px;
    padding: clamp(24px, 4vw, 42px);
    border: 1px solid #E5CFD5;
    border-radius: 20px;
    background:
      radial-gradient(circle at 8% 0, rgba(255,255,255,.9), transparent 42%),
      linear-gradient(120deg, #F7E5E9, #FFFDFB 75%);
    animation: home-fade-up .95s cubic-bezier(.16, 1, .3, 1) both;
  }

  .home-steps-copy h2 {
    margin-top: 7px;
    font-size: clamp(1.9rem, 3.6vw, 2.8rem);
    line-height: .98;
  }

  .home-steps-copy p {
    max-width: 340px;
    margin-top: 10px;
    color: var(--ink-secondary);
    font-size: .78rem;
    line-height: 1.7;
  }

  .home-steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
  .home-step {
    min-height: 132px;
    padding: 14px;
    border: 1px solid rgba(206,173,181,.55);
    border-radius: 12px;
    background: rgba(255,253,251,.8);
    animation: home-fade-up .8s cubic-bezier(.16, 1, .3, 1) both;
  }

  .home-step:nth-child(1) { animation-delay: .12s; }
  .home-step:nth-child(2) { animation-delay: .24s; }
  .home-step:nth-child(3) { animation-delay: .36s; }

  .home-step span {
    color: var(--accent-rose);
    font-family: 'JetBrains Mono', monospace;
    font-size: .64rem;
    font-weight: 700;
  }

  .home-step h3 { margin-top: 12px; font-size: 1.12rem; }
  .home-step p { margin-top: 5px; color: var(--ink-secondary); font-size: .68rem; line-height: 1.5; }

  @media (max-width: 900px) {
    .home-hero { grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 28px; }
    .home-category-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .home-steps-section { grid-template-columns: 1fr; gap: 22px; }
  }

  @media (max-width: 760px) {
    .home-page { width: min(100% - 32px, 620px); }
    .home-hero {
      min-height: auto;
      grid-template-columns: 1fr;
      gap: 30px;
      padding: 38px 0 48px;
    }

    .home-copy h1 { font-size: clamp(3.2rem, 14vw, 5rem); }
    .home-description { margin-top: 16px; }
    .home-signature { margin-top: 24px; }
    .home-visual { min-height: min(112vw, 480px); }
    .home-section-heading { align-items: flex-start; flex-direction: column; }
    .home-steps-section { margin-bottom: 42px; }
  }

  @media (max-width: 430px) {
    .home-category-grid { gap: 8px; }
    .home-category-body { padding: 11px; }
    .home-category h3 { font-size: 1.08rem; }
    .home-category-description { min-height: 54px; font-size: .66rem; }
    .home-steps-grid { grid-template-columns: 1fr; }
    .home-step { min-height: auto; }
    .home-step h3 { margin-top: 5px; }
  }

  @media (prefers-reduced-motion: reduce) {
    .home-copy,
    .home-visual,
    .home-visual-caption,
    .home-section-heading,
    .home-category,
    .home-steps-section,
    .home-step {
      animation: none;
    }

    .home-category { transition: none; }
    .home-category:hover,
    .home-category:focus-visible,
    .home-category:active { transform: none; }
    .home-category-image img,
    .home-category-action { transition: none; }
  }
</style>

<div class="home-announcement">Dirancang olehmu · dibuat khusus untuk ceritamu</div>

<div class="home-page">
  <section class="home-hero">
    <div class="home-copy">
      <p class="home-eyebrow">LYDI · Personal jewelry studio</p>
      <h1>Perhiasan kecil,<br><em>cerita yang besar.</em></h1>
      <p class="home-description">
        Bukan sekadar aksesori. Rancang gelang, kalung, cincin, atau bag charm dengan pilihan warna, manik, inisial, dan charm yang paling menggambarkan dirimu.
      </p>
      <div class="home-actions">
        <?php if ($isCustomer): ?>
          <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-primary">Rancang Milikmu <span aria-hidden="true">→</span></a>
          <a href="<?= baseUrl('pages/track_order.php') ?>" class="btn btn-secondary">Lacak Pesanan</a>
        <?php else: ?>
          <a href="<?= baseUrl('pages/register.php') ?>" class="btn btn-primary">Daftar &amp; Mulai Rancang <span aria-hidden="true">→</span></a>
          <a href="<?= baseUrl('pages/login.php') ?>" class="btn btn-secondary">Sudah punya akun? Masuk</a>
          <p class="home-gate-note">Studio Kustom tersedia setelah kamu masuk ke akun.</p>
        <?php endif; ?>
      </div>
      <p class="home-signature">Satu aksesori. Seribu cerita.</p>
    </div>

    <div class="home-visual">
      <img src="<?= baseUrl('assets/img/hero.jpg') ?>"
           alt="Inspirasi koleksi perhiasan LYDI dengan mutiara, pita, dan detail personal"
           fetchpriority="high">
      <div class="home-visual-caption">
        <span>Made personal, made with love</span>
        <strong>Detail manis, pilihanmu sendiri.</strong>
      </div>
    </div>
  </section>

  <section class="home-section" id="koleksi">
    <div class="home-section-heading">
      <div>
        <p class="home-eyebrow">Temukan model favoritmu</p>
        <h2>Apa yang ingin kamu kreasikan?</h2>
      </div>
      <p>Pilih model favoritmu. Masuk atau buat akun untuk mulai merancang di Studio Kustom.</p>
    </div>

    <div class="home-category-grid">
      <?php foreach ($accessories as $accessory): ?>
        <?php
        $categoryUrl = $isCustomer
            ? baseUrl('pages/kustomisasi.php?jenis=' . urlencode($accessory['id']))
            : baseUrl('pages/register.php');
        ?>
        <a class="card home-category"
           href="<?= $categoryUrl ?>">
          <div class="home-category-image">
            <img src="<?= baseUrl('assets/img/' . rawurlencode($accessory['id']) . '.jpg') ?>"
                 alt="<?= htmlspecialchars($accessory['nama']) ?>"
                 loading="lazy">
            <span class="home-category-action" aria-hidden="true">→</span>
          </div>
          <div class="home-category-body">
            <span class="home-category-kicker"><?= $isCustomer ? 'Siap dikustom' : 'Buat akun untuk merancang' ?></span>
            <h3><?= htmlspecialchars($accessory['nama']) ?></h3>
            <p class="home-category-description"><?= htmlspecialchars($accessory['deskripsi'] ?? '') ?></p>
            <span class="home-category-price">Mulai <?= formatRupiah((int)$accessory['harga_dasar']) ?></span>
            <span class="home-category-cta"><?= $isCustomer ? 'Rancang model ini →' : 'Daftar untuk mulai →' ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="home-steps-section">
    <div class="home-steps-copy">
      <p class="home-eyebrow">Gampang, dari awal sampai jadi</p>
      <h2>Jadikan idemu aksesori favorit.</h2>
      <p><?= $isCustomer ? 'Pilih model, susun detail sesuai gayamu, lalu lihat hasil rancangan secara langsung.' : 'Masuk atau daftar terlebih dahulu untuk membuka studio dan mulai merancang.' ?></p>
    </div>
    <div class="home-steps-grid">
      <article class="home-step"><span>01 / PILIH</span><h3>Tentukan model</h3><p>Gelang, kalung, cincin, atau bag charm.</p></article>
      <article class="home-step"><span>02 / RANCANG</span><h3>Tambah detail</h3><p>Pilih bahan, manik, inisial, dan charm.</p></article>
      <article class="home-step"><span>03 / PESAN</span><h3>Lanjutkan pesanan</h3><p>Periksa rancangan dan selesaikan checkout.</p></article>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
