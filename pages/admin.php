
<?php
// pages/admin.php — Panel Admin Lengkap LYDI
require_once __DIR__ . '/../includes/header.php';

if (!$currentUser || $currentUser['role'] !== 'admin') {
    ?>
    <section class="container" style="max-width:520px; padding:56px 20px;">
      <div class="card" style="text-align:center; border-radius:48px 48px 16px 16px; padding:32px;">
        <svg viewBox="0 0 80 56" width="44" height="30" fill="none" style="margin:0 auto 10px;" aria-hidden="true">
          <path d="M38 24 C23 9, 6 12, 8 24 C10 35, 25 34, 38 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
          <path d="M42 24 C57 9, 74 12, 72 24 C70 35, 55 34, 42 25 Z" fill="#F4D2DC" stroke="#A86473" stroke-width="1.4" />
          <ellipse cx="40" cy="24.5" rx="5.5" ry="4.5" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.3" />
        </svg>
        <h2>Halaman Khusus Admin LYDI</h2>
        <p style="margin:10px 0 18px; font-size:0.86rem; color:var(--ink-secondary);">
          Silakan masuk menggunakan akun Admin untuk mengakses Dashboard, Kelola Produk, Kelola Pesanan, Kelola Pelanggan, dan Laporan.
        </p>
        <a href="<?= baseUrl('pages/login.php') ?>" class="btn btn-primary">Masuk sebagai Admin</a>
      </div>
    </section>
    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$tab = $_GET['tab'] ?? 'dashboard';
$orderGalat = $_SESSION['order_galat'] ?? '';
$beadGalat = $_SESSION['bead_galat'] ?? '';
unset($_SESSION['order_galat'], $_SESSION['bead_galat']);

// ===== KELOLA CHARM =====
$charmPesan = $_SESSION['charm_pesan'] ?? '';
$charmGalat = $_SESSION['charm_galat'] ?? '';
unset($_SESSION['charm_pesan'], $_SESSION['charm_galat']);

$dirCharm = __DIR__ . '/../assets/img/charms/';
if (!is_dir($dirCharm)) {
    @mkdir($dirCharm, 0755, true);
}

if (session_status() === PHP_SESSION_ACTIVE && empty($_SESSION['csrf_charm'])) {
    $_SESSION['csrf_charm'] = bin2hex(random_bytes(16));
}
$csrfCharm = $_SESSION['csrf_charm'] ?? '';

function charmSimpanGambar(array $f, string $dir, string &$galat): ?string {
    if ($f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $galat = 'Upload gambar gagal.';
        return null;
    }
    if ($f['size'] > 1024 * 1024) {
        $galat = 'Ukuran gambar maksimal 1 MB.';
        return null;
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp'
    ][$mime] ?? null;

    if (!$ext || !getimagesize($f['tmp_name'])) {
        $galat = 'Format gambar harus PNG, JPG, atau WEBP.';
        return null;
    }

    $nama = bin2hex(random_bytes(8)) . '.' . $ext;

    if (!move_uploaded_file($f['tmp_name'], $dir . $nama)) {
        $galat = 'Gagal menyimpan gambar.';
        return null;
    }

    return $nama;
}

function charmHapusFile(?string $nama, string $dir): void {
    if ($nama && preg_match('/^[a-f0-9]{16}\.(png|jpg|webp)$/', $nama) && is_file($dir . $nama)) {
        unlink($dir . $nama);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['charm_action'])) {
    $pesanBaru = '';
    $galatBaru = '';

    if ($csrfCharm === '' || !hash_equals($csrfCharm, $_POST['csrf'] ?? '')) {
        $galatBaru = 'Sesi tidak valid, muat ulang halaman lalu coba lagi.';
    } else {
        $cAksi = $_POST['charm_action'];
        $cId = (int)($_POST['charm_id'] ?? 0);
        $cNama = trim($_POST['nama'] ?? '');
        $cBahan = trim($_POST['bahan'] ?? '');
        $cHarga = (int)($_POST['harga'] ?? 0);

        // Stok lama dipertahankan, bukan ditampilkan atau diedit.
        $cStok = (int)($_POST['stok'] ?? 80);

        if ($cAksi === 'hapus' && $cId) {
            $cQ = $pdo->prepare("SELECT gambar FROM charms WHERE id = ?");
            $cQ->execute([$cId]);
            $cLama = $cQ->fetchColumn();

            try {
                $cOk = $pdo->prepare("DELETE FROM charms WHERE id = ?")->execute([$cId]);
            } catch (PDOException $e) {
                $cOk = false;
            }

            if ($cOk) {
                charmHapusFile($cLama ?: null, $dirCharm);
                $pesanBaru = 'Charm dihapus.';
            } else {
                $galatBaru = 'Charm tidak bisa dihapus karena sudah dipakai pada pesanan.';
            }

        } elseif (in_array($cAksi, ['tambah', 'ubah'], true)) {

            if ($cNama === '' || mb_strlen($cNama) > 60) {
                $galatBaru = 'Nama charm wajib diisi (maks 60 karakter).';
            } elseif (mb_strlen($cBahan) > 60) {
                $galatBaru = 'Bahan maksimal 60 karakter.';
            } elseif ($cHarga < 1000) {
                $galatBaru = 'Harga minimal Rp 1.000.';
            } else {
                $cGambar = charmSimpanGambar(
                    $_FILES['gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE],
                    $dirCharm,
                    $galatBaru
                );

                if ($galatBaru === '') {
                    if ($cAksi === 'tambah') {
                        $pdo->prepare("
                            INSERT INTO charms (nama, bahan, harga, stok, gambar)
                            VALUES (?, ?, ?, ?, ?)
                        ")->execute([$cNama, $cBahan, $cHarga, $cStok, $cGambar]);

                        $pesanBaru = 'Charm ditambahkan.';

                    } elseif ($cId) {
                        if ($cGambar) {
                            $cQ = $pdo->prepare("SELECT gambar FROM charms WHERE id = ?");
                            $cQ->execute([$cId]);
                            charmHapusFile($cQ->fetchColumn() ?: null, $dirCharm);

                            $pdo->prepare("
                                UPDATE charms
                                SET nama = ?, bahan = ?, harga = ?, gambar = ?
                                WHERE id = ?
                            ")->execute([$cNama, $cBahan, $cHarga, $cGambar, $cId]);

                        } else {
                            $pdo->prepare("
                                UPDATE charms
                                SET nama = ?, bahan = ?, harga = ?
                                WHERE id = ?
                            ")->execute([$cNama, $cBahan, $cHarga, $cId]);
                        }

                        $pesanBaru = 'Charm diperbarui.';
                    }
                }
            }
        }
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        if ($pesanBaru !== '') $_SESSION['charm_pesan'] = $pesanBaru;
        if ($galatBaru !== '') $_SESSION['charm_galat'] = $galatBaru;

        $redirectUrl = baseUrl('pages/admin.php?tab=produk');

        if (($cAksi ?? '') === 'ubah' && $galatBaru !== '' && ($cId ?? 0) > 0) {
            $redirectUrl .= '&edit_charm=' . $cId;
        }

        $redirectUrl .= '#koleksi-charm';
        header('Location: ' . $redirectUrl);
        exit;
    }

    $charmPesan = $pesanBaru;
    $charmGalat = $galatBaru;
}

// ===== KELOLA BAHAN DAN WARNA =====
$materialPesan = $_SESSION['material_pesan'] ?? '';
$materialGalat = $_SESSION['material_galat'] ?? '';
unset($_SESSION['material_pesan'], $_SESSION['material_galat']);

$matPriceCol = 'harga_tambahan';
$matColorCol = 'warna_hex';

try {
    $colsStmt = $pdo->query("SHOW COLUMNS FROM materials");
    $colNames = array_column($colsStmt->fetchAll(PDO::FETCH_ASSOC), 'Field');

    if (!in_array('harga_tambahan', $colNames, true) && in_array('harga', $colNames, true)) {
        $matPriceCol = 'harga';
    }

    if (!in_array('warna_hex', $colNames, true)) {
        foreach (['kode_warna', 'warna', 'color'] as $altColor) {
            if (in_array($altColor, $colNames, true)) {
                $matColorCol = $altColor;
                break;
            }
        }
    }
} catch (PDOException $e) {
    $matPriceCol = 'harga_tambahan';
    $matColorCol = 'warna_hex';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['material_action'])) {
    $mPesanBaru = '';
    $mGalatBaru = '';

    if ($csrfCharm === '' || !hash_equals($csrfCharm, $_POST['csrf'] ?? '')) {
        $mGalatBaru = 'Sesi tidak valid, muat ulang halaman lalu coba lagi.';
    } else {
        $mAksi = $_POST['material_action'];
        $mId = trim($_POST['material_id'] ?? '');
        $mNama = trim($_POST['nama'] ?? '');
        $mWarna = trim($_POST['warna_hex'] ?? '#EBBAC5');
        $mHarga = (int)($_POST['harga_tambahan'] ?? 0);

        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $mWarna)) {
            $mWarna = '#EBBAC5';
        }

        if ($mNama === '' || mb_strlen($mNama) > 80) {
            $mGalatBaru = 'Nama bahan wajib diisi (maks 80 karakter).';
        } elseif ($mHarga < 0) {
            $mGalatBaru = 'Harga tambahan tidak boleh negatif.';
        } else {
            if ($mAksi === 'tambah') {
                $baseSlug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $mNama), '_'));

                if ($baseSlug === '') {
                    $baseSlug = 'bahan_' . time();
                }

                $newId = $baseSlug;
                $cekId = $pdo->prepare("SELECT COUNT(*) FROM materials WHERE id = ?");
                $cekId->execute([$newId]);

                if ((int)$cekId->fetchColumn() > 0) {
                    $newId .= '_' . substr(bin2hex(random_bytes(2)), 0, 4);
                }

                $stmt = $pdo->prepare("
                    INSERT INTO materials (id, nama, {$matColorCol}, {$matPriceCol})
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$newId, $mNama, $mWarna, $mHarga]);

                $mPesanBaru = 'Bahan dan warna dasar ditambahkan.';

            } elseif ($mAksi === 'ubah' && $mId !== '') {
                $stmt = $pdo->prepare("
                    UPDATE materials
                    SET nama = ?, {$matColorCol} = ?, {$matPriceCol} = ?
                    WHERE id = ?
                ");
                $stmt->execute([$mNama, $mWarna, $mHarga, $mId]);

                $mPesanBaru = 'Bahan dan warna dasar diperbarui.';
            }
        }
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        if ($mPesanBaru !== '') $_SESSION['material_pesan'] = $mPesanBaru;
        if ($mGalatBaru !== '') $_SESSION['material_galat'] = $mGalatBaru;

        $redirectMat = baseUrl('pages/admin.php?tab=produk');

        if (($mAksi ?? '') === 'ubah' && $mGalatBaru !== '' && ($mId ?? '') !== '') {
            $redirectMat .= '&edit_material=' . urlencode($mId);
        }

        $redirectMat .= '#kelola-bahan-warna';
        header('Location: ' . $redirectMat);
        exit;
    }

    $materialPesan = $mPesanBaru;
    $materialGalat = $mGalatBaru;
}
// ===== KELOLA DATA PELANGGAN =====
$customerPesan = $_SESSION['customer_pesan'] ?? '';
$customerGalat = $_SESSION['customer_galat'] ?? '';

unset($_SESSION['customer_pesan'], $_SESSION['customer_galat']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['customer_action'])) {

    $pesanBaru = '';
    $galatBaru = '';

    $customerId = (int)($_POST['customer_id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $noHp = trim($_POST['no_hp'] ?? '');

    if ($csrfCharm === '' || !hash_equals($csrfCharm, $_POST['csrf'] ?? '')) {

        $galatBaru = 'Sesi tidak valid. Silakan muat ulang halaman.';

    } elseif ($_POST['customer_action'] === 'update') {

        if ($customerId <= 0) {
            $galatBaru = 'Data pelanggan tidak valid.';

        } elseif ($nama === '' || mb_strlen($nama) > 100) {
            $galatBaru = 'Nama wajib diisi dan maksimal 100 karakter.';

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $galatBaru = 'Format email tidak valid.';

        } elseif (mb_strlen($email) > 150) {
            $galatBaru = 'Email terlalu panjang.';

        } else {

            $cekCustomer = $pdo->prepare("
                SELECT COUNT(*)
                FROM users
                WHERE id = ?
            ");
            $cekCustomer->execute([$customerId]);

            if ((int)$cekCustomer->fetchColumn() === 0) {

                $galatBaru = 'Akun pelanggan tidak ditemukan.';

            } else {

                $cekEmail = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM users
                    WHERE LOWER(email) = LOWER(?)
                    AND id <> ?
                ");
                $cekEmail->execute([$email, $customerId]);

                if ((int)$cekEmail->fetchColumn() > 0) {

                    $galatBaru = 'Email sudah digunakan oleh akun lain.';

                } else {

                    try {

                        $updateCustomer = $pdo->prepare("
                            UPDATE users
                            SET nama = ?, email = ?, no_hp = ?
                            WHERE id = ?
                        ");

                        $berhasilUpdate = $updateCustomer->execute([
                            $nama,
                            $email,
                            $noHp,
                            $customerId
                        ]);

                        if ($berhasilUpdate) {
                            $pesanBaru = 'Data pelanggan berhasil diperbarui.';
                        } else {
                            $galatBaru = 'Data pelanggan gagal diperbarui.';
                        }

                    } catch (PDOException $e) {

                        $galatBaru = 'Terjadi kesalahan saat memperbarui data pelanggan.';

                    }
                }
            }
        }
    }

    if ($pesanBaru !== '') {
        $_SESSION['customer_pesan'] = $pesanBaru;
    }

    if ($galatBaru !== '') {
        $_SESSION['customer_galat'] = $galatBaru;
    }

    $redirectUrl = baseUrl('pages/admin.php?tab=pelanggan');

    if ($galatBaru !== '' && $customerId > 0) {
        $redirectUrl .= '&edit_customer=' . $customerId;
    }

    $redirectUrl .= '#kelola-pelanggan';

    header('Location: ' . $redirectUrl);
    exit;
}

// ===== DATA ADMIN =====
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

$orderItems = [];

$itemRows = $pdo->query("
    SELECT oi.*,
           a.nama AS nama_produk,
           m.nama AS nama_bahan
    FROM order_items oi
    LEFT JOIN accessories a ON a.id = oi.accessory_id
    LEFT JOIN materials m ON m.id = oi.material_id
    ORDER BY oi.id ASC
")->fetchAll();

foreach ($itemRows as $r) {
    $orderItems[$r['order_id']][] = $r;
}

$accessories = $pdo->query("SELECT * FROM accessories ORDER BY harga_dasar ASC")->fetchAll();
$materials = $pdo->query("SELECT * FROM materials ORDER BY nama ASC")->fetchAll();
$beads = $pdo->query("SELECT * FROM beads ORDER BY id ASC")->fetchAll();
$charms = $pdo->query("SELECT * FROM charms ORDER BY id ASC")->fetchAll();

$customers = $pdo->query("
    SELECT u.id, u.nama, u.email, u.no_hp, u.role, u.created_at,
           COUNT(o.id) AS total_pesanan,
           COALESCE(SUM(CASE WHEN o.status_pesanan <> 'Dibatalkan' THEN o.total_bayar ELSE 0 END), 0) AS total_belanja
    FROM users u
    LEFT JOIN orders o ON o.user_id = u.id OR LOWER(o.email_penerima) = LOWER(u.email)
    GROUP BY u.id
    ORDER BY u.role DESC, u.created_at DESC
")->fetchAll();

$totalPendapatan = 0;
$antreanAktif = 0;
$selesaiCount = 0;

foreach ($orders as $ord) {
    if ($ord['status_pembayaran'] === 'Dibayar' || $ord['status_pesanan'] === 'Selesai') {
        $totalPendapatan += (int)$ord['total_bayar'];
    }

    if ($ord['status_pesanan'] === 'Pending' || $ord['status_pesanan'] === 'Diproses') {
        $antreanAktif++;
    }

    if ($ord['status_pesanan'] === 'Selesai') {
        $selesaiCount++;
    }
}

$pelangganCount = count(array_filter($customers, fn($c) => $c['role'] === 'customer'));

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$reportOrders = array_filter($orders, function ($ord) use ($dari, $sampai) {
    $tgl = substr($ord['created_at'], 0, 10);
    if ($dari && $tgl < $dari) return false;
    if ($sampai && $tgl > $sampai) return false;
    return true;
});
?>

<style>
.data-table {
    width:100%;
    min-width:860px;
    border-collapse:separate;
    border-spacing:0;
    font-size:0.84rem;
}
.data-table th {
    text-align:left;
    padding:10px 14px;
    white-space:nowrap;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:0.7rem;
    font-weight:700;
    letter-spacing:0.06em;
    text-transform:uppercase;
    color:var(--ink-secondary);
    background:#F6E9EC;
    border-bottom:1px solid #E5CFD5;
}
.data-table th:first-child { border-radius:10px 0 0 10px; }
.data-table th:last-child { border-radius:0 10px 10px 0; }
.data-table td {
    padding:14px;
    vertical-align:top;
    border-bottom:1px solid #F0E1E5;
}
.data-table tbody tr:hover td { background:#FDF7F8; }
.data-table tbody tr:last-child td { border-bottom:none; }
.data-table .nowrap { white-space:nowrap; }
.data-table .item-line {
    padding:0 0 9px;
    margin:0 0 9px;
    border-bottom:1px dashed #EBD6DB;
    min-width:230px;
}
.data-table .item-line:last-child {
    padding-bottom:0;
    margin-bottom:0;
    border-bottom:none;
}
.data-table .item-name {
    font-weight:600;
    color:var(--ink-primary);
    line-height:1.35;
}
.data-table .item-qty {
    font-family:'JetBrains Mono',monospace;
    font-size:0.74rem;
    color:var(--accent-rose);
    font-weight:600;
    margin-left:4px;
}
.data-table .item-meta {
    font-size:0.74rem;
    color:var(--ink-secondary);
    margin-top:2px;
    line-height:1.35;
}
.data-table .sub {
    font-size:0.74rem;
    color:var(--ink-secondary);
    margin-top:2px;
}
.data-table .badge {
    display:inline-block;
    padding:3px 10px;
    border-radius:999px;
    font-size:0.74rem;
    font-weight:600;
    background:#F6E9EC;
    color:#7C6167;
    border:1px solid #E5CFD5;
    white-space:nowrap;
}
.data-table .badge.ok {
    background:#EAF2EA;
    color:#465C49;
    border-color:#C9DCCB;
}
.data-table .badge.warn {
    background:#FBF1E2;
    color:#8A6532;
    border-color:#EBD7B5;
}
.data-table .badge.bad {
    background:#FBE9EA;
    color:#9E3F46;
    border-color:#EBC3C6;
}
.data-table .stack {
    display:flex;
    flex-direction:column;
    align-items:flex-start;
    gap:4px;
}
.data-table .stack small {
    font-size:0.68rem;
    letter-spacing:0.05em;
    text-transform:uppercase;
    color:var(--ink-secondary);
}
.data-table .status-form {
    display:flex;
    gap:6px;
    align-items:center;
    flex-wrap:nowrap;
}
.data-table .status-form select {
    width:auto;
    min-width:104px;
}
</style>

<div style="flex:1; overflow-y:auto; padding:24px 0;">
<section class="container" style="display:flex; flex-direction:column; gap:20px;">

    <!-- HEADER ADMIN -->
    <div class="card" style="display:flex; flex-direction:column; gap:14px;">
        <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:14px;">
            <div>
                <p style="font-family:'Cormorant Garamond',serif; font-style:italic; font-weight:600; color:var(--accent-rose); font-size:0.92rem;">
                    Pusat Administrasi Atelier LYDI · Vintage Coquette
                </p>
                <h2 style="font-size:1.75rem; line-height:1.1;">
                    Dashboard, Produk, Pesanan, Pelanggan &amp; Laporan
                </h2>
            </div>

            <svg viewBox="0 0 120 62" width="66" height="34" fill="none" style="opacity:0.8;" aria-hidden="true">
                <path d="M12 49 C35 38, 85 38, 108 49" stroke="#C19E7B" stroke-width="2" stroke-linecap="round" />
                <path d="M16 46 C26 24, 42 24, 46 39 C51 14, 69 14, 74 39 C78 24, 94 24, 104 46" stroke="#C19E7B" stroke-width="1.5" stroke-linejoin="round" />
                <ellipse cx="60" cy="27" rx="5.5" ry="7.5" fill="#F4D2DC" stroke="#A86473" stroke-width="1.2" />
                <circle cx="60" cy="14" r="3.4" fill="#FFFDFB" stroke="#C19E7B" stroke-width="1.1" />
            </svg>
        </div>

    </div>

    <?php if ($tab === 'dashboard'): ?>

    <!-- DASHBOARD -->
    <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:14px;">

        <div class="card" style="padding:16px;">
            <div style="font-size:0.78rem; color:var(--ink-secondary);">Pendapatan Terverifikasi</div>
            <div class="mono" style="font-size:1.45rem; font-weight:700; color:#465C49; margin-top:4px;">
                <?= formatRupiah($totalPendapatan) ?>
            </div>
            <div style="font-size:0.74rem; color:var(--ink-secondary); margin-top:2px;">
                <?= $selesaiCount ?> pesanan selesai
            </div>
        </div>

        <div class="card" style="padding:16px;">
            <div style="font-size:0.78rem; color:var(--ink-secondary);">Antrean Produksi</div>
            <div class="mono" style="font-size:1.45rem; font-weight:700; color:var(--accent-rose); margin-top:4px;">
                <?= $antreanAktif ?>
            </div>
            <div style="font-size:0.74rem; color:var(--ink-secondary); margin-top:2px;">
                Dari <?= count($orders) ?> total pesanan
            </div>
        </div>

        <div class="card" style="padding:16px;">
            <div style="font-size:0.78rem; color:var(--ink-secondary);">Pelanggan Terdaftar</div>
            <div class="mono" style="font-size:1.45rem; font-weight:700; margin-top:4px;">
                <?= $pelangganCount ?>
            </div>
            <div style="font-size:0.74rem; color:var(--ink-secondary); margin-top:2px;">
                Total <?= count($customers) ?> akun aktif
            </div>
        </div>

    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div class="card">
            <h3 style="font-size:1.25rem; margin-bottom:10px;">Pesanan Terbaru</h3>

            <?php foreach (array_slice($orders, 0, 5) as $ord): ?>
                <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid #E5CFD5; font-size:0.84rem;">
                    <div>
                        <strong class="mono"><?= htmlspecialchars($ord['kode_invoice']) ?></strong>
                        · <?= htmlspecialchars($ord['nama_penerima']) ?>
                    </div>
                    <div class="mono">
                        <strong><?= formatRupiah($ord['total_bayar']) ?></strong>
                        (<?= htmlspecialchars($ord['status_pesanan']) ?>)
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h3 style="font-size:1.25rem; margin-bottom:10px;">Akses Cepat Pengelolaan</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                <a href="<?= baseUrl('pages/admin.php?tab=produk') ?>" class="btn btn-secondary">Kelola Produk</a>
                <a href="<?= baseUrl('pages/admin.php?tab=pesanan') ?>" class="btn btn-secondary">Kelola Pesanan</a>
                <a href="<?= baseUrl('pages/admin.php?tab=pelanggan') ?>" class="btn btn-secondary">Kelola Pelanggan</a>
                <a href="<?= baseUrl('pages/admin.php?tab=laporan') ?>" class="btn btn-primary">Buka Laporan Admin</a>
            </div>
        </div>
    </div>

    <?php elseif ($tab === 'produk'): ?>

    <!-- KELOLA PRODUK -->
    <?php if ($beadGalat !== ''): ?>
        <div class="admin-alert admin-alert-error" role="alert"><?= htmlspecialchars($beadGalat) ?></div>
    <?php endif; ?>
    <?php
    $editAccessory = null;
    if (isset($_GET['edit_accessory']) && ctype_digit((string)$_GET['edit_accessory'])) {
        foreach ($accessories as $item) {
            if ((int)$item['id'] === (int)$_GET['edit_accessory']) {
                $editAccessory = $item;
                break;
            }
        }
    }

    $editBead = null;
    if (isset($_GET['edit_bead']) && ctype_digit((string)$_GET['edit_bead'])) {
        foreach ($beads as $item) {
            if ((int)$item['id'] === (int)$_GET['edit_bead']) {
                $editBead = $item;
                break;
            }
        }
    }

    $editCharm = null;
    if (isset($_GET['edit_charm']) && ctype_digit((string)$_GET['edit_charm'])) {
        foreach ($charms as $item) {
            if ((int)$item['id'] === (int)$_GET['edit_charm']) {
                $editCharm = $item;
                break;
            }
        }
    }

    $editMaterial = null;
    if (!empty($_GET['edit_material'])) {
        $targetMatId = (string)$_GET['edit_material'];
        foreach ($materials as $mItem) {
            if ((string)$mItem['id'] === $targetMatId) {
                $editMaterial = $mItem;
                break;
            }
        }
    }

    $matHargaVal = function (array $row) use ($matPriceCol): int {
        if (isset($row[$matPriceCol]) && is_numeric($row[$matPriceCol])) {
            return (int)$row[$matPriceCol];
        }
        return (int)($row['harga_tambahan'] ?? $row['harga'] ?? 0);
    };

    $matWarnaVal = function (array $row) use ($matColorCol): string {
        $val = (string)($row[$matColorCol] ?? ($row['warna_hex'] ?? ($row['kode_warna'] ?? ($row['warna'] ?? '#EBBAC5'))));
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $val) ? $val : '#EBBAC5';
    };

    $urlProduk = baseUrl('pages/admin.php?tab=produk');
    ?>

    <?php if ($editAccessory): ?>
    <div class="card" id="form-edit-produk-utama">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
                <h3 style="font-size:1.3rem; margin:0 0 4px;">Edit Produk Utama</h3>
                <span style="font-size:0.82rem; color:var(--ink-secondary);">Ubah nama, harga dasar, atau batas maksimal manik.</span>
            </div>
            <a href="<?= $urlProduk ?>" class="btn btn-secondary" style="text-decoration:none;">← Kembali ke Daftar</a>
        </div>

        <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST" style="display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:10px; align-items:end;">
            <input type="hidden" name="action" value="update_accessory">
            <input type="hidden" name="accessory_id" value="<?= (int)$editAccessory['id'] ?>">

            <div>
                <label style="font-size:0.75rem;">Nama Produk</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($editAccessory['nama']) ?>" required>
            </div>

            <div>
                <label style="font-size:0.75rem;">Harga Dasar (Rp)</label>
                <input type="number" name="harga_dasar" value="<?= (int)$editAccessory['harga_dasar'] ?>" min="5000" step="1000" required>
            </div>

            <div>
                <label style="font-size:0.75rem;">Maksimal Manik</label>
                <input type="number" name="maks_manik" value="<?= (int)$editAccessory['maks_manik'] ?>" min="4" max="40" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <?php elseif ($editBead): ?>

    <!-- EDIT MANIK -->
    <div class="card" id="form-edit-manik">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
                <h3 style="font-size:1.3rem; margin:0 0 4px;">Edit Manik</h3>
            </div>
            <a href="<?= $urlProduk ?>" class="btn btn-secondary" style="text-decoration:none;">← Kembali ke Daftar</a>
        </div>

        <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST" style="display:grid; grid-template-columns:1fr 1fr auto; gap:10px; align-items:end;">
            <input type="hidden" name="action" value="update_bead">
            <input type="hidden" name="bead_id" value="<?= (int)$editBead['id'] ?>">
            <input type="hidden" name="stok" value="<?= (int)$editBead['stok'] ?>">

            <div>
                <label style="font-size:0.75rem;">Nama Manik</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($editBead['nama']) ?>" maxlength="100" required>
            </div>

            <div>
                <label style="font-size:0.75rem;">Harga per Butir (Rp)</label>
                <input type="number" name="harga_per_butir" value="<?= (int)$editBead['harga_per_butir'] ?>" min="500" step="500" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- PRODUK UTAMA -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
            <h3 style="font-size:1.3rem; margin:0;">Kelola Produk Utama</h3>
            <span style="font-size:0.8rem; color:var(--ink-secondary);"><?= count($accessories) ?> produk</span>
        </div>

        <div style="display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:10px;">
            <?php foreach ($accessories as $acc): ?>
                <div style="padding:13px; border:1px solid #E5CFD5; border-radius:12px; background:#FFFDFB; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
                    <div style="min-width:160px; flex:1;">
                        <strong><?= htmlspecialchars($acc['nama']) ?></strong>
                        <div class="mono" style="font-size:0.8rem; color:var(--ink-secondary); margin-top:4px;">
                            <?= formatRupiah($acc['harga_dasar']) ?> · Maks. <?= (int)$acc['maks_manik'] ?> manik
                        </div>
                    </div>
                    <a href="<?= $urlProduk ?>&edit_accessory=<?= (int)$acc['id'] ?>#form-edit-produk-utama" class="btn btn-secondary" style="text-decoration:none;">Edit</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- BAHAN DAN WARNA DASAR -->
    <div class="card" id="kelola-bahan-warna">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:6px;">
            <div>
                <h3 style="font-size:1.3rem; margin:0;">Kelola Bahan &amp; Warna Dasar</h3>
                <p style="font-size:0.8rem; color:var(--ink-secondary); margin:4px 0 0;">
                    Tambah atau ubah bahan dasar aksesoris, warna swatch, serta harga tambahannya.
                </p>
            </div>
            <span style="font-size:0.8rem; color:var(--ink-secondary);"><?= count($materials) ?> bahan</span>
        </div>

        <?php if ($materialPesan): ?>
            <p style="color:#3b7a4a; font-size:0.85rem; margin:6px 0;"><?= htmlspecialchars($materialPesan) ?></p>
        <?php endif; ?>

        <?php if ($materialGalat): ?>
            <p style="color:#b3363f; font-size:0.85rem; margin:6px 0;"><?= htmlspecialchars($materialGalat) ?></p>
        <?php endif; ?>

        <?php if ($editMaterial): ?>
        <div style="padding:14px; border:1px solid #E5CFD5; border-radius:12px; background:#FAF0F2; margin:12px 0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <strong>Edit Bahan: <?= htmlspecialchars($editMaterial['nama'] ?? '') ?></strong>
                <a href="<?= $urlProduk ?>#kelola-bahan-warna" class="btn btn-secondary" style="text-decoration:none;">← Batal</a>
            </div>

            <form action="<?= $urlProduk ?>&edit_material=<?= urlencode((string)$editMaterial['id']) ?>" method="POST" style="display:grid; grid-template-columns:2fr auto 1fr auto; gap:8px; align-items:end;">
                <input type="hidden" name="material_action" value="ubah">
                <input type="hidden" name="material_id" value="<?= htmlspecialchars((string)$editMaterial['id']) ?>">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfCharm) ?>">

                <div>
                    <label style="font-size:0.75rem;">Nama Bahan</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($editMaterial['nama'] ?? '') ?>" maxlength="80" required>
                </div>

                <div>
                    <label style="font-size:0.75rem;">Warna</label>
                    <input type="color" name="warna_hex" value="<?= htmlspecialchars($matWarnaVal($editMaterial)) ?>" style="height:38px; width:56px;">
                </div>

                <div>
                    <label style="font-size:0.75rem;">Harga Tambahan (Rp)</label>
                    <input type="number" name="harga_tambahan" value="<?= $matHargaVal($editMaterial) ?>" min="0" step="500" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
        <?php endif; ?>

        <form action="<?= $urlProduk ?>" method="POST" style="display:grid; grid-template-columns:2fr auto 1fr auto; gap:8px; margin:12px 0 16px; align-items:end;">
            <input type="hidden" name="material_action" value="tambah">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfCharm) ?>">

            <input type="text" name="nama" required maxlength="80" placeholder="Nama bahan baru (mis. Pita Satin Blush)">
            <input type="color" name="warna_hex" value="#EBBAC5" title="Pilih warna dasar" style="height:38px; width:56px;">
            <input type="number" name="harga_tambahan" required min="0" step="500" value="0" placeholder="Harga tambahan">
            <button type="submit" class="btn btn-primary">Tambah Bahan</button>
        </form>

        <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:10px;">
            <?php foreach ($materials as $mt): ?>
                <?php
                $mtId = (string)$mt['id'];
                $mtNama = (string)($mt['nama'] ?? $mtId);
                $mtWarna = $matWarnaVal($mt);
                $mtHarga = $matHargaVal($mt);
                ?>

                <div style="padding:12px; border:1px solid #E5CFD5; border-radius:12px; background:#FFFDFB; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                    <div style="display:flex; align-items:center; gap:8px; min-width:0;">
                        <span style="width:15px; height:15px; border-radius:50%; background:<?= htmlspecialchars($mtWarna) ?>; border:1px solid #C19E7B; flex-shrink:0;"></span>

                        <div style="min-width:0;">
                            <strong style="display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars($mtNama) ?>
                            </strong>
                            <div class="mono" style="font-size:0.76rem; color:var(--ink-secondary);">
                                <?= $mtHarga > 0 ? '+' . formatRupiah($mtHarga) : 'Rp 0' ?> · <?= htmlspecialchars($mtWarna) ?>
                            </div>
                        </div>
                    </div>

                    <a href="<?= $urlProduk ?>&edit_material=<?= urlencode($mtId) ?>#kelola-bahan-warna" class="btn btn-secondary" style="text-decoration:none; padding:5px 10px;">Edit</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- KELOLA MANIK TANPA STOK -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
            <div>
                <h3 style="font-size:1.3rem; margin:0;">Kelola Manik Per Butir</h3>
                <p style="font-size:0.8rem; color:var(--ink-secondary); margin:4px 0 0;">
                    Formulir edit hanya muncul setelah tombol Edit dipilih.
                </p>
            </div>
            <span style="font-size:0.8rem; color:var(--ink-secondary);"><?= count($beads) ?> jenis manik</span>
        </div>

        <!-- TAMBAH MANIK -->
        <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST" style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr auto; gap:8px; margin:12px 0 16px;">
            <input type="hidden" name="action" value="add_bead">

            <!-- Nilai stok tetap dikirim untuk kompatibilitas proses lama -->
            <input type="hidden" name="stok" value="50">

            <input type="text" name="nama" required placeholder="Nama manik baru">

            <select name="kategori">
                <option value="Batu Alam">Batu Alam</option>
                <option value="Logam">Logam</option>
                <option value="Mutiara & Kaca">Mutiara &amp; Kaca</option>
            </select>

            <input type="color" name="warna_hex" value="#EBBAC5" style="height:38px;">
            <input type="number" name="harga_per_butir" required min="500" step="500" value="1500" placeholder="Harga">

            <button type="submit" class="btn btn-primary">Tambah</button>
        </form>

        <!-- DAFTAR MANIK -->
        <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:10px;">
            <?php foreach ($beads as $bd): ?>
                <div style="padding:12px; border:1px solid #E5CFD5; border-radius:12px; background:#FFFDFB; display:flex; justify-content:space-between; align-items:center; gap:10px;">
                    <div style="display:flex; align-items:center; gap:8px; min-width:0;">
                        <span style="width:14px; height:14px; border-radius:50%; background:<?= htmlspecialchars($bd['warna_hex'] ?? '#EBBAC5') ?>; border:1px solid #C19E7B; flex-shrink:0;"></span>

                        <div style="min-width:0;">
                            <strong style="display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                <?= htmlspecialchars($bd['nama']) ?>
                            </strong>

                            <div class="mono" style="font-size:0.78rem; color:var(--ink-secondary);">
                                <?= formatRupiah($bd['harga_per_butir']) ?>
                            </div>
                        </div>
                    </div>

                    <a href="<?= $urlProduk ?>&edit_bead=<?= (int)$bd['id'] ?>#form-edit-manik" class="btn btn-secondary" style="text-decoration:none; padding:5px 10px;">
                        Edit
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- KELOLA CHARM -->
    <div class="card" id="koleksi-charm">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:6px;">
            <h3 style="font-size:1.3rem; margin:0;">Koleksi Charm Personal</h3>
            <span style="font-size:0.8rem; color:var(--ink-secondary);"><?= count($charms) ?> charm</span>
        </div>

        <?php if ($charmPesan): ?>
            <p style="color:#3b7a4a; font-size:0.85rem; margin:6px 0;">
                <?= htmlspecialchars($charmPesan) ?>
            </p>
        <?php endif; ?>

        <?php if ($charmGalat): ?>
            <p style="color:#b3363f; font-size:0.85rem; margin:6px 0;">
                <?= htmlspecialchars($charmGalat) ?>
            </p>
        <?php endif; ?>

        <!-- EDIT CHARM TANPA STOK -->
        <?php if ($editCharm): ?>
        <div style="padding:14px; border:1px solid #E5CFD5; border-radius:12px; background:#FAF0F2; margin:12px 0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <strong>Edit Charm: <?= htmlspecialchars($editCharm['nama']) ?></strong>
                <a href="<?= $urlProduk ?>#koleksi-charm" class="btn btn-secondary" style="text-decoration:none;">← Batal</a>
            </div>

            <form action="<?= $urlProduk ?>&edit_charm=<?= (int)$editCharm['id'] ?>" method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns:2fr 1.5fr 1fr auto; gap:8px; align-items:end;">
                <input type="hidden" name="charm_action" value="ubah">
                <input type="hidden" name="charm_id" value="<?= (int)$editCharm['id'] ?>">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfCharm) ?>">
                <input type="hidden" name="stok" value="<?= (int)$editCharm['stok'] ?>">

                <div>
                    <label style="font-size:0.75rem;">Nama</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($editCharm['nama']) ?>" maxlength="60" required>
                </div>

                <div>
                    <label style="font-size:0.75rem;">Bahan</label>
                    <input type="text" name="bahan" value="<?= htmlspecialchars($editCharm['bahan'] ?? '') ?>" maxlength="60">
                </div>

                <div>
                    <label style="font-size:0.75rem;">Harga (Rp)</label>
                    <input type="number" name="harga" value="<?= (int)$editCharm['harga'] ?>" min="1000" step="500" required>
                </div>

                <div style="grid-column:span 3;">
                    <label style="font-size:0.75rem;">Ganti gambar (kosongkan jika tidak diganti)</label>
                    <input type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- TAMBAH CHARM TANPA STOK -->
        <form action="<?= $urlProduk ?>" method="POST" enctype="multipart/form-data" style="display:grid; grid-template-columns:2fr 1.5fr 1fr auto; gap:8px; margin:12px 0 4px; align-items:end;">
            <input type="hidden" name="charm_action" value="tambah">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfCharm) ?>">

            <!-- Nilai stok default tetap dikirim untuk kompatibilitas database -->
            <input type="hidden" name="stok" value="80">

            <input type="text" name="nama" required maxlength="60" placeholder="Nama charm baru">
            <input type="text" name="bahan" value="Rose Gold 18K Plated" maxlength="60">
            <input type="number" name="harga" required min="1000" step="500" value="17000">

            <div style="grid-column:span 3;">
                <input type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
            </div>

            <button type="submit" class="btn btn-primary">Tambah Charm</button>
        </form>

        <p style="font-size:0.76rem; color:var(--ink-secondary); margin:0 0 14px;">
            Gambar opsional: PNG/JPG/WEBP, maks 1 MB, paling bagus PNG latar transparan persegi (±200×200 px).
            Tanpa gambar, charm tampil sebagai liontin bawaan.
        </p>

        <!-- DAFTAR CHARM TANPA STOK -->
        <div style="display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:10px;">
            <?php foreach ($charms as $ch): ?>
                <div style="padding:12px; border:1px solid #E5CFD5; border-radius:12px; background:#FFFDFB; display:flex; gap:10px; align-items:flex-start;">

                    <div style="width:46px; height:46px; flex-shrink:0; border:1px solid #E5CFD5; border-radius:8px; background:#FAF0F2; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <?php if (!empty($ch['gambar'])): ?>
                            <img src="<?= htmlspecialchars(baseUrl('assets/img/charms/' . $ch['gambar'])) ?>" alt="" style="max-width:100%; max-height:100%;">
                        <?php else: ?>
                            <span style="font-size:0.58rem; color:var(--ink-secondary);">bawaan</span>
                        <?php endif; ?>
                    </div>

                    <div style="flex:1; min-width:0;">
                        <strong><?= htmlspecialchars($ch['nama']) ?></strong>

                        <div style="font-size:0.74rem; color:var(--ink-secondary);">
                            <?= htmlspecialchars($ch['bahan'] ?? '') ?>
                        </div>

                        <div class="mono" style="font-size:0.8rem; color:var(--accent-rose); margin-top:5px;">
                            <?= formatRupiah($ch['harga']) ?>
                        </div>

                        <div style="display:flex; gap:6px; margin-top:8px;">
                            <a href="<?= $urlProduk ?>&edit_charm=<?= (int)$ch['id'] ?>#koleksi-charm" class="btn btn-secondary" style="text-decoration:none; padding:5px 10px;">
                                Edit
                            </a>

                            <form action="<?= $urlProduk ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus charm ini?');">
                                <input type="hidden" name="charm_action" value="hapus">
                                <input type="hidden" name="charm_id" value="<?= (int)$ch['id'] ?>">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfCharm) ?>">

                                <button type="submit" class="btn btn-secondary" style="padding:5px 10px; color:#9E3F46;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php elseif ($tab === 'pesanan'): ?>

    <!-- KELOLA PESANAN -->
    <?php if ($orderGalat !== ''): ?>
        <div class="admin-alert admin-alert-error" role="alert"><?= htmlspecialchars($orderGalat) ?></div>
    <?php endif; ?>

<!-- FORM TAMBAH PESANAN MANUAL OLEH ADMIN -->
<details class="card" style="padding:20px; margin-bottom:16px;">
    <summary style="cursor:pointer; font-weight:700; font-size:1.05rem; color:var(--accent-rose);">
        + Tambah Pesanan Baru
    </summary>

    <p style="font-size:0.82rem; color:var(--ink-secondary); margin:10px 0 18px;">
        Admin dapat memasukkan pesanan pelanggan secara manual melalui formulir berikut.
    </p>

    <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST">

        <input type="hidden" name="action" value="add_order">

        <h4 style="margin-bottom:12px;">Data Pelanggan</h4>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div>
                <label>Nama Penerima</label>
                <input type="text" name="nama_penerima" required placeholder="Nama pelanggan">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email_penerima" required placeholder="email@gmail.com">
            </div>

            <div>
                <label>Nomor HP</label>
                <input type="text" name="no_hp" required placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label>Alamat Lengkap</label>
                <input type="text" name="alamat_lengkap" required placeholder="Alamat pengiriman">
            </div>
        </div>

        <hr style="margin:20px 0; border:0; border-top:1px solid #E5CFD5;">

        <h4 style="margin-bottom:12px;">Detail Produk Custom</h4>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

            <div>
                <label>Jenis Produk</label>
                <select name="accessory_id" required>
                    <?php foreach ($accessories as $acc): ?>
                        <option value="<?= htmlspecialchars($acc['id']) ?>">
                            <?= htmlspecialchars($acc['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Ukuran</label>
                <input type="text" name="ukuran" value="S (15.5 cm)" required>
            </div>

            <div>
                <label>Bahan dan Warna</label>
                <select name="material_id" required>
                    <?php foreach ($materials as $mt): ?>
                        <option value="<?= htmlspecialchars($mt['id']) ?>">
                            <?= htmlspecialchars($mt['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Jenis Manik</label>
                <select name="bead_id">
                    <option value="">Tanpa Manik</option>
                    <?php foreach ($beads as $bd): ?>
                        <option value="<?= (int)$bd['id'] ?>">
                            <?= htmlspecialchars($bd['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Jumlah Manik</label>
                <input type="number" name="jumlah_manik" min="0" value="8">
            </div>

            <div>
                <label>Charm Personal</label>
                <select name="charm_id">
                    <option value="">Tanpa Charm</option>
                    <?php foreach ($charms as $ch): ?>
                        <option value="<?= (int)$ch['id'] ?>">
                            <?= htmlspecialchars($ch['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Ukiran Nama</label>
                <input type="text" name="ukiran_nama" placeholder="Kosongkan jika tidak ada">
            </div>

            <div>
                <label>Inisial</label>
                <input type="text" name="inisial" maxlength="10" placeholder="Contoh: DY">
            </div>

            <div>
                <label>Jumlah Pesanan</label>
                <input type="number" name="qty" min="1" value="1" required>
            </div>

            <div>
                <label>Ongkos Kirim (Rp)</label>
                <input type="number" name="ongkir" min="0" value="12000" required>
            </div>

        </div>

        <hr style="margin:20px 0; border:0; border-top:1px solid #E5CFD5;">

        <h4 style="margin-bottom:12px;">Pembayaran</h4>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">

            <div>
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran">
                    <option value="qris">QRIS</option>
                    <option value="bca_va">BCA Virtual Account</option>
                    <option value="mandiri_va">Mandiri Virtual Account</option>
                    <option value="gopay">GoPay / OVO / DANA</option>
                    <option value="cod">COD</option>
                </select>
            </div>

            <div>
                <label>Status Pembayaran</label>
                <select name="status_pembayaran">
                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                    <option value="Dibayar">Dibayar</option>
                    <option value="COD Terkonfirmasi">COD Terkonfirmasi</option>
                </select>
            </div>

            <div>
                <label>Status Pesanan</label>
                <select name="status_pesanan">
                    <option value="Pending">Pending</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Dikirim">Dikirim</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>

        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="reset" class="btn btn-secondary">Reset</button>
            <button type="submit" class="btn btn-primary">
                Simpan Pesanan
            </button>
        </div>

    </form>
</details>
<!-- AKHIR FORM TAMBAH PESANAN -->

    <div class="card">
        <h3 style="font-size:1.35rem; margin-bottom:12px;">Kelola Pesanan &amp; Produksi Custom</h3>

        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Penerima</th>
                        <th>Produk &amp; Ukuran</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $ord): ?>
                    <tr id="order-<?= (int)$ord['id'] ?>">
                        <td class="mono nowrap">
                            <strong><?= htmlspecialchars($ord['kode_invoice']) ?></strong>
                        </td>

                        <td class="nowrap">
                            <div><strong><?= htmlspecialchars($ord['nama_penerima']) ?></strong></div>
                            <div class="sub"><?= htmlspecialchars($ord['no_hp']) ?></div>
                        </td>

                        <td>
                            <?php foreach ($orderItems[$ord['id']] ?? [] as $it): ?>
                                <div class="item-line">
                                    <div class="item-name">
                                        <?= htmlspecialchars($it['nama_produk'] ?? 'Aksesoris Kustom') ?>
                                        <span class="item-qty">× <?= (int)$it['qty'] ?></span>
                                    </div>

                                    <div class="item-meta">
                                        <?= htmlspecialchars($it['ukuran'] ?? '-') ?> ·
                                        <?= htmlspecialchars($it['nama_bahan'] ?? '-') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </td>

                        <td class="mono nowrap">
                            <strong><?= formatRupiah($ord['total_bayar']) ?></strong>
                        </td>

                        <td>
                            <?php
                            $bMetode = trim((string)($ord['metode_pembayaran'] ?? ''));
                            $bStatus = (string)$ord['status_pembayaran'];
                            $bKelas = in_array($bStatus, ['Dibayar', 'COD Terkonfirmasi'], true)
                                ? 'ok'
                                : (stripos($bStatus, 'batal') !== false ? 'bad' : 'warn');
                            ?>

                            <div class="stack">
                                <?php if ($bMetode !== '' && stripos($bStatus, $bMetode) === false): ?>
                                    <small><?= htmlspecialchars($bMetode) ?></small>
                                <?php endif; ?>

                                <span class="badge <?= $bKelas ?>">
                                    <?= htmlspecialchars($bStatus) ?>
                                </span>
                            </div>
                        </td>

                        <td>
                            <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST" class="status-form">
                                <input type="hidden" name="action" value="update_order_status">
                                <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">

                                <select name="status_pesanan" style="padding:5px 8px; font-size:0.78rem;">
                                    <?php foreach (['Pending', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $ord['status_pesanan'] === $st ? 'selected' : '' ?>>
                                            <?= $st ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit" class="btn btn-secondary" style="padding:5px 10px;">
                                    Simpan
                                </button>
                            </form>
                        </td>

                        <td class="nowrap">
                            <a href="<?= baseUrl('pages/invoice.php?inv=' . urlencode($ord['kode_invoice'])) ?>" class="btn btn-secondary" style="padding:5px 10px; text-decoration:none;">
                                Invoice
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

  <?php elseif ($tab === 'pelanggan'): ?>

<?php
// Mengambil data pelanggan yang akan diedit
$editCustomer = null;

if (isset($_GET['edit_customer']) && ctype_digit((string)$_GET['edit_customer'])) {

    $customerEditId = (int)$_GET['edit_customer'];

    $stmtEditCustomer = $pdo->prepare("
        SELECT id, nama, email, no_hp, role
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $stmtEditCustomer->execute([$customerEditId]);
    $editCustomer = $stmtEditCustomer->fetch(PDO::FETCH_ASSOC);
}
?>

<style>
.customer-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:18px;
}

.customer-header h3 {
    font-size:1.35rem;
    margin:0 0 4px;
}

.customer-header p {
    font-size:0.82rem;
    color:var(--ink-secondary);
    margin:0;
}

.customer-alert {
    padding:12px 15px;
    border-radius:10px;
    margin-bottom:14px;
    font-size:0.84rem;
}

.customer-alert.success {
    background:#EAF2EA;
    color:#465C49;
    border:1px solid #C9DCCB;
}

.customer-alert.error {
    background:#FBE9EA;
    color:#9E3F46;
    border:1px solid #EBC3C6;
}

.customer-edit-card {
    background:#FFFDFB;
    border:1px solid #E5CFD5;
    border-radius:15px;
    padding:20px;
    margin-bottom:18px;
}

.customer-edit-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}

.customer-edit-grid label {
    display:block;
    font-size:0.78rem;
    font-weight:600;
    margin-bottom:6px;
}

.customer-edit-grid input,
.customer-edit-grid select {
    width:100%;
}

.customer-edit-actions {
    display:flex;
    justify-content:flex-end;
    gap:9px;
    margin-top:18px;
    flex-wrap:wrap;
}

.customer-action {
    display:inline-block;
    padding:6px 12px;
    border-radius:8px;
    font-size:0.78rem;
    text-decoration:none;
    border:1px solid #E5CFD5;
    background:#F6E9EC;
    color:#7C6167;
    font-weight:600;
}

.customer-action:hover {
    background:#EED9DF;
}

@media(max-width:600px) {
    .customer-edit-grid {
        grid-template-columns:1fr;
    }
}
</style>

<!-- HEADER KELOLA PELANGGAN -->
<div class="add-account-toggle" id="kelola-pelanggan">

    <div>
        <h3>Kelola Pelanggan</h3>
        <p>Kelola akun pelanggan dan administrator LYDI.</p>
    </div>

    <button type="button" id="toggleAccountForm" class="btn-add-account">
        + Tambah Akun
    </button>

</div>

<!-- PESAN NOTIFIKASI -->
<?php if ($customerPesan): ?>
    <div class="customer-alert success">
        <?= htmlspecialchars($customerPesan) ?>
    </div>
<?php endif; ?>

<?php if ($customerGalat): ?>
    <div class="customer-alert error">
        <?= htmlspecialchars($customerGalat) ?>
    </div>
<?php endif; ?>


<!-- FORM EDIT PELANGGAN -->
<?php if ($editCustomer): ?>

<div class="customer-edit-card" id="form-edit-pelanggan">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">

        <div>
            <h3 style="font-size:1.2rem; margin:0 0 4px;">
                Edit Data Akun
            </h3>

            <p style="font-size:0.8rem; color:var(--ink-secondary); margin:0;">
                Perbarui informasi akun pelanggan LYDI.
            </p>
        </div>

        <a href="<?= baseUrl('pages/admin.php?tab=pelanggan#kelola-pelanggan') ?>"
           class="btn btn-secondary"
           style="text-decoration:none;">
            Batal Edit
        </a>

    </div>

    <form action="<?= baseUrl('pages/admin.php?tab=pelanggan') ?>" method="POST">

        <input type="hidden" name="customer_action" value="update">

        <input type="hidden" name="customer_id"
               value="<?= (int)$editCustomer['id'] ?>">

        <input type="hidden" name="csrf"
               value="<?= htmlspecialchars($csrfCharm) ?>">

        <div class="customer-edit-grid">

            <div>
                <label>Nama Lengkap</label>

                <input type="text"
                       name="nama"
                       value="<?= htmlspecialchars($editCustomer['nama']) ?>"
                       maxlength="100"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div>
                <label>Email</label>

                <input type="email"
                       name="email"
                       value="<?= htmlspecialchars($editCustomer['email']) ?>"
                       maxlength="150"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div>
                <label>Nomor HP</label>

                <input type="text"
                       name="no_hp"
                       value="<?= htmlspecialchars($editCustomer['no_hp'] ?? '') ?>"
                       placeholder="Masukkan nomor HP">
            </div>

            <div>
                <label>Role Akun</label>

                <input type="text"
                       value="<?= htmlspecialchars(ucfirst($editCustomer['role'])) ?>"
                       disabled>

                <small style="font-size:0.7rem; color:var(--ink-secondary);">
                    Role akun tidak dapat diubah melalui formulir ini.
                </small>
            </div>

        </div>

        <div class="customer-edit-actions">

            <a href="<?= baseUrl('pages/admin.php?tab=pelanggan#kelola-pelanggan') ?>"
               class="btn btn-secondary"
               style="text-decoration:none;">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

<?php endif; ?>


<!-- FORM TAMBAH AKUN -->
<div class="card add-account-card" id="accountFormContainer" style="display:none;">

    <div class="add-account-header">

        <div>
            <h3>Tambah Akun Baru</h3>
            <p>Lengkapi informasi untuk membuat akun baru.</p>
        </div>

        <button type="button" id="closeAccountForm" class="btn-close-account">
            ✕
        </button>

    </div>

    <form action="<?= baseUrl('process/admin_process.php') ?>" method="POST">

        <input type="hidden" name="action" value="add_customer">

        <div class="account-form-grid">

            <div class="form-group">
                <label>Nama Lengkap</label>

                <input type="text"
                       name="nama"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>

                <input type="email"
                       name="email"
                       placeholder="Masukkan email"
                       required>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>

                <input type="text"
                       name="no_hp"
                       placeholder="Masukkan nomor HP">
            </div>

            <div class="form-group">
                <label>Password</label>

                <input type="password"
                       name="password"
                       placeholder="Minimal 6 karakter"
                       minlength="6"
                       required>
            </div>

            <div class="form-group">
                <label>Role Akun</label>

                <select name="role" required>
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

        </div>

        <div class="account-form-footer">

            <button type="button"
                    id="cancelAccountForm"
                    class="btn-cancel-account">
                Batal
            </button>

            <button type="submit" class="btn-add-account">
                Simpan Akun
            </button>

        </div>

    </form>

</div>


<!-- JAVASCRIPT FORM TAMBAH AKUN -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggleButton = document.getElementById('toggleAccountForm');
    const closeButton = document.getElementById('closeAccountForm');
    const cancelButton = document.getElementById('cancelAccountForm');
    const formContainer = document.getElementById('accountFormContainer');

    if (!toggleButton || !formContainer) return;

    function showAccountForm() {
        formContainer.style.display = 'block';
        toggleButton.style.display = 'none';
    }

    function hideAccountForm() {
        formContainer.style.display = 'none';
        toggleButton.style.display = 'inline-block';
    }

    toggleButton.addEventListener('click', showAccountForm);

    closeButton.addEventListener('click', hideAccountForm);

    cancelButton.addEventListener('click', hideAccountForm);

});
</script>


<!-- TABEL DATA PELANGGAN -->
<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">

        <div>
            <h3 style="font-size:1.35rem; margin:0;">
                Daftar Akun Terdaftar
            </h3>

            <p style="font-size:0.8rem; color:var(--ink-secondary); margin:4px 0 0;">
                Informasi akun pelanggan dan administrator.
            </p>
        </div>

        <span style="font-size:0.8rem; color:var(--ink-secondary);">
            <?= count($customers) ?> akun terdaftar
        </span>

    </div>

    <div style="overflow-x:auto;">

        <table class="data-table">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Role</th>
                    <th>Pesanan</th>
                    <th>Total Belanja</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($customers)): ?>

                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px; color:var(--ink-secondary);">
                            Belum ada akun terdaftar.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($customers as $cst): ?>

                    <tr>

                        <td>
                            <strong>
                                <?= htmlspecialchars($cst['nama']) ?>
                            </strong>
                        </td>

                        <td>
                            <div>
                                <?= htmlspecialchars($cst['email']) ?>
                            </div>

                            <div class="mono" style="font-size:0.74rem; color:var(--ink-secondary);">
                                <?= htmlspecialchars($cst['no_hp'] ?? '-') ?>
                            </div>
                        </td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars(ucfirst($cst['role'])) ?>
                            </span>
                        </td>

                        <td class="mono">
                            <?= (int)$cst['total_pesanan'] ?>
                        </td>

                        <td class="mono">
                            <strong>
                                <?= formatRupiah($cst['total_belanja']) ?>
                            </strong>
                        </td>

                        <td class="nowrap">

                            <a href="<?= baseUrl('pages/admin.php?tab=pelanggan&edit_customer=' . (int)$cst['id'] . '#form-edit-pelanggan') ?>"
                               class="customer-action">
                                Edit
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php elseif ($tab === 'laporan'): ?>
    <!-- LAPORAN ADMIN -->
    <?php
    $lapTotal = 0;

    foreach ($reportOrders as $ro) {
        if ($ro['status_pembayaran'] === 'Dibayar' || $ro['status_pesanan'] === 'Selesai') {
            $lapTotal += (int)$ro['total_bayar'];
        }
    }
    ?>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
            <div>
                <h3 style="font-size:1.35rem; margin:0;">Laporan Penjualan &amp; Pesanan</h3>
                <p style="font-size:0.8rem; color:var(--ink-secondary); margin:4px 0 0;">
                    Filter rentang tanggal pesanan untuk rekap penjualan.
                </p>
            </div>

            <div class="mono" style="font-size:0.95rem; font-weight:700; color:#465C49;">
                Pendapatan Terverifikasi: <?= formatRupiah($lapTotal) ?>
            </div>
        </div>

        <form method="GET" style="display:flex; gap:10px; align-items:end; flex-wrap:wrap; margin-bottom:14px;">
            <input type="hidden" name="tab" value="laporan">

            <div>
                <label style="font-size:0.75rem;">Dari Tanggal</label>
                <input type="date" name="dari" value="<?= htmlspecialchars($dari) ?>">
            </div>

            <div>
                <label style="font-size:0.75rem;">Sampai Tanggal</label>
                <input type="date" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Filter Laporan</button>

            <a href="<?= baseUrl('pages/admin.php?tab=laporan') ?>" class="btn btn-secondary" style="text-decoration:none;">
                Reset
            </a>

            <button type="button" class="btn btn-secondary" onclick="window.print()">
                Cetak Laporan
            </button>
        </form>

        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Item</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th style="text-align:right;">Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($reportOrders)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--ink-secondary); padding:18px;">
                            Tidak ada data pesanan pada rentang tanggal ini.
                        </td>
                    </tr>

                    <?php else: ?>

                    <?php foreach ($reportOrders as $ro): ?>
                    <tr>
                        <td class="mono nowrap">
                            <?= htmlspecialchars(substr($ro['created_at'], 0, 10)) ?>
                        </td>

                        <td class="mono nowrap">
                            <strong><?= htmlspecialchars($ro['kode_invoice']) ?></strong>
                        </td>

                        <td class="nowrap">
                            <?= htmlspecialchars($ro['nama_penerima']) ?>
                        </td>

                        <td>
                            <?php foreach ($orderItems[$ro['id']] ?? [] as $it): ?>
                                <div class="item-line">
                                    <div class="item-name">
                                        <?= htmlspecialchars($it['nama_produk'] ?? '-') ?>
                                        <span class="item-qty">× <?= (int)$it['qty'] ?></span>
                                    </div>

                                    <div class="item-meta">
                                        <?= htmlspecialchars($it['ukuran'] ?? '-') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </td>

                        <td>
                            <?php
                            $lMetode = trim((string)($ro['metode_pembayaran'] ?? ''));
                            $lStatus = (string)$ro['status_pembayaran'];
                            $lKelas = in_array($lStatus, ['Dibayar', 'COD Terkonfirmasi'], true)
                                ? 'ok'
                                : (stripos($lStatus, 'batal') !== false ? 'bad' : 'warn');
                            ?>

                            <div class="stack">
                                <?php if ($lMetode !== '' && stripos($lStatus, $lMetode) === false): ?>
                                    <small><?= htmlspecialchars($lMetode) ?></small>
                                <?php endif; ?>

                                <span class="badge <?= $lKelas ?>">
                                    <?= htmlspecialchars($lStatus) ?>
                                </span>
                            </div>
                        </td>

                        <td>
                            <span class="badge">
                                <?= htmlspecialchars($ro['status_pesanan']) ?>
                            </span>
                        </td>

                        <td class="mono nowrap" style="text-align:right;">
                            <strong><?= formatRupiah($ro['total_bayar']) ?></strong>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php endif; ?>

</section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
