<?php
// pages/keranjang.php — LYDI Tas Belanja / Keranjang
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* ==========================================
1. TAMBAH DESAIN DARI STUDIO KE KERANJANG
========================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accessory_id'])) {

    $design = [
        'accessory_id' => $_POST['accessory_id'],
        'ukuran'       => $_POST['ukuran'] ?? 'S (15.5 cm)',
        'material_id'  => $_POST['material_id'] ?? '',
        'bead_ids'     => $_POST['bead_ids'] ?? [],
        'ukiran_nama'  => '',
        'inisial'      => trim($_POST['inisial'] ?? ''),
        'charm_id'     => $_POST['charm_id'] ?? '',
        'total_harga'  => (int)($_POST['total_harga'] ?? 0),
        'quantity'     => 1
    ];

    $cartId = uniqid('lydi_', true);
    $_SESSION['cart'][$cartId] = $design;

    header('Location: ' . baseUrl('pages/keranjang.php?added=1'));
    exit;
}

/* ==========================================
2. HAPUS ITEM
========================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {

    $cartId = $_POST['remove_item'];

    if (isset($_SESSION['cart'][$cartId])) {
        unset($_SESSION['cart'][$cartId]);
    }

    header('Location: ' . baseUrl('pages/keranjang.php'));
    exit;
}

/* ==========================================
3. UBAH JUMLAH ITEM
========================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_qty'])) {

    $cartId = $_POST['update_qty'];
    $qty = (int)($_POST['quantity'] ?? 1);

    if (isset($_SESSION['cart'][$cartId])) {
        $_SESSION['cart'][$cartId]['quantity'] = max(1, min(99, $qty));
    }

    header('Location: ' . baseUrl('pages/keranjang.php'));
    exit;
}

/* ==========================================
4. DATA KERANJANG & LOOKUP MASTER
========================================== */
$cart = $_SESSION['cart'];

$materialsMap = [];
foreach ($pdo->query("SELECT id, nama FROM materials")->fetchAll(PDO::FETCH_ASSOC) as $m) {
    $materialsMap[$m['id']] = $m['nama'];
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
.cart-page {
    max-width: 1150px;
    margin: auto;
    padding: 35px 20px 55px;
}
.cart-heading {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2rem;
    margin-bottom: 6px;
}
.cart-subtitle {
    color: var(--ink-secondary);
    margin-bottom: 25px;
    font-size: .9rem;
}
.cart-layout {
    display: grid;
    grid-template-columns: minmax(0,1.7fr) minmax(270px,.85fr);
    gap: 22px;
    align-items: start;
}
.cart-card {
    background: #FFFCFA;
    border: 1px solid #E8D5DA;
    border-radius: 17px;
    padding: 20px;
}
.cart-item {
    display: grid;
    grid-template-columns: 115px 1fr;
    gap: 15px;
}
.cart-image {
    width: 115px;
    height: 125px;
    object-fit: cover;
    border-radius: 12px;
}
.cart-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.3rem;
    margin-bottom: 5px;
}
.cart-detail {
    font-size: .82rem;
    line-height: 1.8;
    color: var(--ink-secondary);
}
.cart-price {
    color: #A86473;
    font-weight: bold;
    margin-top: 8px;
}
.cart-summary {
    position: sticky;
    top: 20px;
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
.cart-delete {
    color: #A86473;
    background: none;
    border: none;
    text-decoration: underline;
    padding: 0;
    cursor: pointer;
    font-size: .8rem;
}
.qty-input {
    width: 65px;
    padding: 6px;
    text-align: center;
}
.cart-empty {
    text-align: center;
    padding: 50px 20px;
}
@media(max-width:800px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
    .cart-summary {
        position: static;
    }
}
@media(max-width:550px) {
    .cart-item {
        grid-template-columns: 90px 1fr;
        gap: 10px;
    }
    .cart-image {
        width: 90px;
        height: 105px;
    }
}
</style>

<section class="cart-page">

<?php if (empty($cart)): ?>

    <div class="cart-card cart-empty">
        <div style="font-size:3rem;">♡</div>
        <h1 class="cart-heading">Keranjang Kamu Kosong</h1>
        <p class="cart-subtitle">
            Yuk, buat aksesori custom yang kamu inginkan!
        </p>
        <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-primary">
            Mulai Rancang Aksesori
        </a>
    </div>

<?php else: ?>

    <h1 class="cart-heading">Tas Belanja ♡</h1>
    <p class="cart-subtitle">
        <?= $totalItems ?> item · Periksa desain sebelum melanjutkan ke checkout.
    </p>

    <?php if (isset($_GET['added'])): ?>
        <div style="padding:12px;margin-bottom:18px;border-radius:10px;background:#EDF2EC;color:#526B50;">
            ♡ Desain berhasil ditambahkan ke keranjang!
        </div>
    <?php endif; ?>

    <div class="cart-layout">

        <!-- DAFTAR ITEM KERANJANG -->
        <div style="display:flex;flex-direction:column;gap:16px;">

            <div class="cart-card">

                <div style="color:#A86473;font-weight:600;font-size:.85rem;margin-bottom:18px;">
                    ♡ LYDI Custom Jewelry Studio
                </div>

                <?php foreach ($cart as $cartId => $item): ?>

                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM accessories WHERE id = ?");
                    $stmt->execute([$item['accessory_id']]);
                    $product = $stmt->fetch(PDO::FETCH_ASSOC);

                    $name = $product['nama'] ?? strtoupper($item['accessory_id']);
                    $image = baseUrl('assets/img/' . $item['accessory_id'] . '.jpg');

                    $matLabel = $materialsMap[$item['material_id']] ?? ($item['material_id'] ?: '-');
                    $charmKeyVal = (string)($item['charm_id'] ?? '');
                    $charmLabel = $charmKeyVal !== '' ? ($charmsMap[$charmKeyVal] ?? $charmKeyVal) : '-';
                    $beadCount = is_array($item['bead_ids'] ?? null) ? count($item['bead_ids']) : 0;
                    ?>

                    <div class="cart-item" style="margin-bottom:20px;">

                        <img src="<?= htmlspecialchars($image) ?>"
                             class="cart-image"
                             alt="<?= htmlspecialchars($name) ?>">

                        <div>
                            <h3 class="cart-name"><?= htmlspecialchars($name) ?></h3>

                            <div class="cart-detail">
                                Ukuran: <?= htmlspecialchars($item['ukuran']) ?><br>
                                Material: <?= htmlspecialchars($matLabel) ?><br>
                                Manik: <?= $beadCount ?> butir<br>
                                Inisial: <?= htmlspecialchars($item['inisial'] ?: '-') ?><br>
                                Charm: <?= htmlspecialchars($charmLabel) ?>
                            </div>

                            <div class="cart-price">
                                <?= formatRupiah((int)$item['total_harga']) ?> / item
                            </div>

                            <!-- JUMLAH -->
                            <form method="POST" style="display:flex;align-items:center;gap:8px;margin-top:10px;">
                                <input type="hidden" name="update_qty" value="<?= htmlspecialchars($cartId) ?>">
                                <label style="font-size:.8rem;">Jumlah:</label>
                                <input type="number"
                                       name="quantity"
                                       class="qty-input"
                                       min="1"
                                       max="99"
                                       value="<?= (int)$item['quantity'] ?>">
                                <button class="btn btn-secondary" type="submit" style="padding:6px 10px;">
                                    Update
                                </button>
                            </form>

                            <!-- HAPUS -->
                            <form method="POST" style="margin-top:10px;"
                                  onsubmit="return confirm('Hapus desain ini dari keranjang?')">
                                <input type="hidden" name="remove_item" value="<?= htmlspecialchars($cartId) ?>">
                                <button class="cart-delete" type="submit">
                                    Hapus item
                                </button>
                            </form>

                        </div>
                    </div>

                    <?php if ($cartId !== array_key_last($cart)): ?>
                        <hr style="border:0;border-top:1px solid #F0DFE3;margin:18px 0;">
                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <!-- TAMBAH DESAIN LAGI -->
            <div class="cart-card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                <div>
                    <strong style="font-family:'Cormorant Garamond',serif;">
                        Mau menambah desain lainnya?
                    </strong>
                    <p style="font-size:.82rem;color:var(--ink-secondary);margin-top:4px;">
                        Buat desain baru dan masukkan lagi ke keranjang.
                    </p>
                </div>
                <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="btn btn-secondary">
                    + Tambah Produk
                </a>
            </div>

        </div>

        <!-- RINGKASAN -->
        <aside class="cart-card cart-summary">

            <h2 style="font-family:'Cormorant Garamond',serif;margin-bottom:18px;">
                Ringkasan Belanja
            </h2>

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

            <a href="<?= baseUrl('pages/checkout.php') ?>"
               class="btn btn-primary"
               style="width:100%;display:block;text-align:center;margin-top:18px;">
                Lanjut Checkout
            </a>

        </aside>

    </div>

<?php endif; ?>

</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
