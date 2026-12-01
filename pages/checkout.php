<?php
// pages/checkout.php — LYDI Checkout & Pembayaran
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$invoice = $_GET['invoice'] ?? '';
$authError = $_GET['error'] ?? '';
$authRequired = !empty($_GET['auth_required']);

if (empty($cart) && !$invoice) {
    header('Location: ' . baseUrl('pages/keranjang.php'));
    exit;
}

$charmsMap = [];
foreach ($pdo->query("SELECT id, nama FROM charms")->fetchAll(PDO::FETCH_ASSOC) as $c) {
    $charmsMap[(string)$c['id']] = $c['nama'];
}

$totalProduct = 0;
$totalItems = 0;

foreach ($cart as $item) {
    $totalProduct += (int)$item['total_harga'] * (int)$item['quantity'];
    $totalItems += (int)$item['quantity'];
}

$totalPayment = $totalProduct;
?>

<style>
.checkout-page {
    max-width: 1150px;
    margin: auto;
    padding: 35px 20px 55px;
}
.checkout-heading {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    margin-bottom: 6px;
}
.checkout-subtitle {
    color: var(--ink-secondary);
    margin-bottom: 25px;
    font-size: .9rem;
}
.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0,1.6fr) minmax(270px,.9fr);
    gap: 22px;
    align-items: start;
}
.checkout-card {
    background: #FFFCFA;
    border: 1px solid #E8D5DA;
    border-radius: 17px;
    padding: 20px;
}
.checkout-item {
    display: grid;
    grid-template-columns: 88px 1fr;
    gap: 14px;
    align-items: center;
}
.checkout-image {
    width: 88px;
    height: 98px;
    object-fit: cover;
    border-radius: 12px;
}
.checkout-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.2rem;
    margin-bottom: 4px;
}
.checkout-detail {
    font-size: .8rem;
    line-height: 1.7;
    color: var(--ink-secondary);
}
.summary-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: .88rem;
    margin: 13px 0;
}
.summary-total {
    border-top: 1px dashed #DCC3CA;
    padding-top: 15px;
    font-weight: 700;
}
.checkout-empty {
    text-align: center;
    padding: 50px 20px;
}
.checkout-account-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 16px;
}
.checkout-account-grid form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #FFFCFA;
    border: 1px solid #E8D5DA;
    border-radius: 15px;
    padding: 18px;
}
@media(max-width:800px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}
@media(max-width:600px) {
    .checkout-account-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="checkout-page">

<?php if ($invoice): ?>

    <div class="checkout-card checkout-empty">
        <h2 class="checkout-heading">Pesanan Berhasil ♡</h2>
        <p>Nomor Invoice:</p>
        <strong><?= htmlspecialchars($invoice) ?></strong>
        <p style="margin:15px 0;">Terima kasih telah berbelanja di LYDI.</p>
        <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-primary">
            Belanja Lagi
        </a>
    </div>

<?php else: ?>

    <div style="display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;">
        <div>
            <h1 class="checkout-heading">Checkout Pesanan ♡</h1>
            <p class="checkout-subtitle">
                Lengkapi data pengiriman dan metode pembayaran untuk menyelesaikan pesanan.
            </p>
        </div>
        <a href="<?= baseUrl('pages/keranjang.php') ?>" class="btn btn-secondary" style="padding:8px 14px;font-size:.82rem;">
            ← Kembali ke Keranjang
        </a>
    </div>

    <div class="checkout-layout">

        <!-- ALAMAT & PEMBAYARAN -->
        <div>
            <div class="checkout-card">
                <h2 style="font-family:'Cormorant Garamond',serif;margin-bottom:10px;">
                    Alamat &amp; Pembayaran
                </h2>

                <?php if (!$currentUser): ?>

                    <p style="color:var(--ink-secondary);font-size:.88rem;">
                        Masuk atau daftar terlebih dahulu sebelum membuat pesanan.
                    </p>

                    <?php if ($authRequired || $authError): ?>
                        <div style="padding:12px;margin-top:10px;background:#FEF2F2;color:#991B1B;border-radius:8px;">
                            <?= htmlspecialchars($authError ?: 'Silakan login terlebih dahulu.') ?>
                        </div>
                    <?php endif; ?>

                <?php else: ?>

                    <p style="font-size:.85rem;margin-bottom:14px;">
                        Akun: <strong><?= htmlspecialchars($currentUser['nama']) ?></strong>
                        (<?= htmlspecialchars($currentUser['email']) ?>)
                    </p>

                    <form action="<?= baseUrl('process/order_process.php') ?>"
                          method="POST"
                          style="display:flex;flex-direction:column;gap:13px;">

                        <input type="text" name="nama_penerima" required
                               placeholder="Nama Penerima"
                               value="<?= htmlspecialchars($currentUser['nama'] ?? '') ?>">

                        <input type="email" name="email_penerima" required
                               placeholder="Email"
                               value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>">

                        <input type="text" name="no_hp" required
                               placeholder="Nomor WhatsApp"
                               value="<?= htmlspecialchars($currentUser['no_hp'] ?? '') ?>">

                        <textarea name="alamat_lengkap" rows="3" required
                                  placeholder="Alamat lengkap, kecamatan, kota, kode pos"></textarea>

                        <label style="font-size:.85rem;font-weight:600;">
                            Metode Pembayaran
                        </label>

                        <select name="metode_pembayaran">
                            <option value="qris">QRIS</option>
                            <option value="bca_va">BCA Virtual Account</option>
                            <option value="mandiri_va">Mandiri Virtual Account</option>
                            <option value="gopay">GoPay / OVO / DANA</option>
                            <option value="cod">Bayar di Tempat (COD)</option>
                        </select>

                        <button type="submit" class="btn btn-primary" style="width:100%;">
                            Buat Pesanan · <?= formatRupiah($totalPayment) ?>
                        </button>
                    </form>

                <?php endif; ?>
            </div>

            <?php if (!$currentUser): ?>
                <div class="checkout-account-grid">

                    <!-- DAFTAR -->
                    <form action="<?= baseUrl('process/auth_process.php') ?>" method="POST">
                        <input type="hidden" name="action" value="register">
                        <input type="hidden" name="redirect" value="checkout">

                        <h3>Daftar Akun Baru</h3>
                        <input type="text" name="nama" required placeholder="Nama Lengkap">
                        <input type="text" name="no_hp" required placeholder="Nomor WhatsApp">
                        <input type="email" name="email" required placeholder="Email">
                        <input type="password" name="password" required minlength="6" placeholder="Password">

                        <button class="btn btn-primary" type="submit">
                            Daftar &amp; Lanjut
                        </button>
                    </form>

                    <!-- LOGIN -->
                    <form action="<?= baseUrl('process/auth_process.php') ?>" method="POST">
                        <input type="hidden" name="action" value="login">
                        <input type="hidden" name="redirect" value="checkout">

                        <h3>Sudah Punya Akun?</h3>
                        <input type="email" name="email" required placeholder="Email">
                        <input type="password" name="password" required placeholder="Password">

                        <button class="btn btn-secondary" type="submit">
                            Masuk &amp; Lanjut
                        </button>
                    </form>

                </div>
            <?php endif; ?>
        </div>

        <!-- RINGKASAN ITEM & PEMBAYARAN -->
        <aside class="checkout-card">

            <h2 style="font-family:'Cormorant Garamond',serif;margin-bottom:16px;">
                Ringkasan Pesanan
            </h2>

            <?php foreach ($cart as $cartId => $item): ?>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM accessories WHERE id = ?");
                $stmt->execute([$item['accessory_id']]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);

                $name = $product['nama'] ?? strtoupper($item['accessory_id']);
                $image = baseUrl('assets/img/' . $item['accessory_id'] . '.jpg');
                $charmKeyVal = (string)($item['charm_id'] ?? '');
                $charmLabel = $charmKeyVal !== '' ? ($charmsMap[$charmKeyVal] ?? $charmKeyVal) : '-';
                $beadCount = is_array($item['bead_ids'] ?? null) ? count($item['bead_ids']) : 0;
                ?>

                <div class="checkout-item" style="margin-bottom:14px;">
                    <img src="<?= htmlspecialchars($image) ?>"
                         class="checkout-image"
                         alt="<?= htmlspecialchars($name) ?>">

                    <div>
                        <div class="checkout-name"><?= htmlspecialchars($name) ?></div>
                        <div class="checkout-detail">
                            Ukuran: <?= htmlspecialchars($item['ukuran']) ?><br>
                            Manik: <?= $beadCount ?> butir · Jumlah: <?= (int)$item['quantity'] ?><br>
                            Inisial: <?= htmlspecialchars($item['inisial'] ?: '-') ?><br>
                            Charm: <?= htmlspecialchars($charmLabel) ?>
                        </div>
                        <div style="color:#A86473;font-weight:700;font-size:.85rem;margin-top:4px;">
                            <?= formatRupiah((int)$item['total_harga'] * (int)$item['quantity']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="summary-row">
                <span>Total Item</span>
                <strong><?= $totalItems ?> item</strong>
            </div>

            <div class="summary-row">
                <span>Total Harga Produk</span>
                <strong><?= formatRupiah($totalProduct) ?></strong>
            </div>

            <div class="summary-row summary-total">
                <span>Total Pembayaran</span>
                <strong style="color:#A86473;">
                    <?= formatRupiah($totalPayment) ?>
                </strong>
            </div>

        </aside>

    </div>

<?php endif; ?>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
