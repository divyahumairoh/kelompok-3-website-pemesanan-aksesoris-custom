<?php
// process/order_process.php
// LYDI — Multi-item Order Processing
// 1 invoice dapat memiliki banyak desain / produk

require_once __DIR__ . '/../config/koneksi.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($cart)) {
    header('Location: ' . baseUrl('pages/keranjang.php'));
    exit;
}

// ==========================================
// VALIDASI LOGIN
// ==========================================
$userId = $_SESSION['user']['id'] ?? null;

if (!$userId) {
    header('Location: ' . baseUrl('pages/checkout.php?auth_required=1'));
    exit;
}

// ==========================================
// DATA PENERIMA
// ==========================================
$nama   = trim($_POST['nama_penerima'] ?? '');
$email  = trim($_POST['email_penerima'] ?? '');
$hp     = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat_lengkap'] ?? '');
$metode = $_POST['metode_pembayaran'] ?? 'qris';

if ($nama === '' || $email === '' || $hp === '' || $alamat === '') {
    die('Data penerima belum lengkap. Silakan kembali ke checkout.');
}

$userId = (int)$userId;

// ==========================================
// HITUNG TOTAL SELURUH ITEM (TANPA ONGKIR)
// ==========================================
$subtotal = 0;

foreach ($cart as $item) {
    $harga = max(0, (int)($item['total_harga'] ?? 0));
    $qty   = max(1, min(99, (int)($item['quantity'] ?? 1)));

    $subtotal += $harga * $qty;
}

$ongkir = 0;
$total  = $subtotal;

// ==========================================
// INVOICE
// ==========================================
$invoice = 'LYDI-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));

$payStat = $metode === 'cod'
    ? 'COD Terkonfirmasi'
    : 'Dibayar';

$ordStat = 'Diproses';

// ==========================================
// TRANSAKSI DATABASE
// ==========================================
$pdo->beginTransaction();

try {

    // ------------------------------------------
    // 1. SIMPAN HEADER ORDER
    // ------------------------------------------
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            kode_invoice,
            user_id,
            nama_penerima,
            email_penerima,
            no_hp,
            alamat_lengkap,
            metode_pembayaran,
            status_pembayaran,
            status_pesanan,
            subtotal,
            ongkir,
            total_bayar
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $invoice,
        $userId,
        $nama,
        $email,
        $hp,
        $alamat,
        $metode,
        $payStat,
        $ordStat,
        $subtotal,
        $ongkir,
        $total
    ]);

    $orderId = (int)$pdo->lastInsertId();

    // ------------------------------------------
    // 2. SIAPKAN QUERY ORDER ITEM
    // ------------------------------------------
    $itemStmt = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            accessory_id,
            ukuran,
            material_id,
            jumlah_manik,
            ukiran_nama,
            inisial,
            charm_id,
            harga_satuan,
            qty
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // ------------------------------------------
    // 3. SIAPKAN QUERY MANIK
    // ------------------------------------------
    $beadStmt = $pdo->prepare("
        INSERT INTO order_item_beads (
            order_item_id,
            bead_id,
            urutan
        )
        VALUES (?, ?, ?)
    ");

    // ------------------------------------------
    // 4. LOOP SEMUA PRODUK DALAM KERANJANG
    // ------------------------------------------
    foreach ($cart as $item) {

        $accessoryId = trim($item['accessory_id'] ?? 'gelang');
        $ukuran      = trim($item['ukuran'] ?? 'S (15.5 cm)');
        $rawMat      = trim($item['material_id'] ?? '');
        $materialId  = $rawMat !== '' ? $rawMat : null;

        $beadIds = is_array($item['bead_ids'] ?? null)
            ? $item['bead_ids']
            : [];

        $ukiran  = '';
        $inisial = trim($item['inisial'] ?? '');
        $charmId = !empty($item['charm_id'])
            ? (int)$item['charm_id']
            : null;

        $hargaSatuan = max(0, (int)($item['total_harga'] ?? 0));
        $qty         = max(1, min(99, (int)($item['quantity'] ?? 1)));

        // --------------------------------------
        // SIMPAN PRODUK
        // --------------------------------------
        $itemStmt->execute([
            $orderId,
            $accessoryId,
            $ukuran,
            $materialId,
            count($beadIds),
            $ukiran,
            $inisial,
            $charmId,
            $hargaSatuan,
            $qty
        ]);

        $orderItemId = (int)$pdo->lastInsertId();

        // --------------------------------------
        // SIMPAN MANIK SECARA RELASIONAL
        // --------------------------------------
        foreach ($beadIds as $urutan => $beadId) {

            $beadId = (int)$beadId;

            if ($beadId > 0) {
                $beadStmt->execute([
                    $orderItemId,
                    $beadId,
                    $urutan + 1
                ]);
            }
        }
    }

    // ------------------------------------------
    // 5. SELESAIKAN TRANSAKSI
    // ------------------------------------------
    $pdo->commit();

    // Kosongkan keranjang setelah berhasil tersimpan
    unset($_SESSION['cart']);
    unset($_SESSION['pending_design']);

    // ------------------------------------------
    // 6. REDIRECT SUKSES
    // ------------------------------------------
    header('Location: ' . baseUrl(
        'pages/checkout.php?invoice=' . urlencode($invoice)
    ));
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    die('Gagal memproses pesanan: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
?>
