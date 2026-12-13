
<?php
// includes/header.php
require_once __DIR__ . '/../config/koneksi.php';

$currentUser = $_SESSION['user'] ?? null;
$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$isCustomer = ($currentUser['role'] ?? '') === 'customer';
$isGuest = !$isAdmin && !$isCustomer;
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LYDI — Studio Aksesoris Custom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500;1,600&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS utama -->
    <link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>

<body>

<header class="lydi-header<?= $isAdmin ? ' admin-header' : ($isGuest ? ' guest-header' : '') ?>">
    <div class="container header-inner">

        <?php if ($isAdmin): ?>
            <a href="<?= baseUrl('pages/admin.php') ?>" class="brand-logo admin-brand">
                LYDI <span>ADMIN</span>
            </a>

            <nav class="nav-links admin-nav-links" aria-label="Navigasi admin">
                <?php
                $adminTab = $currentPage === 'admin.php' ? ($_GET['tab'] ?? 'dashboard') : '';
                $adminLinks = [
                    'dashboard' => 'Dashboard',
                    'produk' => 'Produk',
                    'pesanan' => 'Pesanan',
                    'pelanggan' => 'Pelanggan',
                    'laporan' => 'Laporan'
                ];
                ?>
                <?php foreach ($adminLinks as $tab => $label): ?>
                    <a href="<?= baseUrl('pages/admin.php?tab=' . $tab) ?>" class="<?= $adminTab === $tab ? 'active' : '' ?>" <?= $adminTab === $tab ? 'aria-current="page"' : '' ?>>
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
                <a href="<?= baseUrl('process/auth_process.php?action=logout') ?>" class="admin-logout">
                    Keluar (<?= htmlspecialchars($currentUser['nama']) ?>)
                </a>
            </nav>
        <?php else: ?>
            <a href="<?= baseUrl('index.php') ?>" class="brand-logo">
                LYDI
            </a>

            <nav class="nav-links">
                <a href="<?= baseUrl('index.php') ?>" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Beranda</a>
                <?php if ($isCustomer): ?>
                    <a href="<?= baseUrl('pages/kustomisasi.php') ?>" class="<?= $currentPage === 'kustomisasi.php' ? 'active' : '' ?>" <?= $currentPage === 'kustomisasi.php' ? 'aria-current="page"' : '' ?>>Studio Kustom</a>
                    <a href="<?= baseUrl('pages/track_order.php') ?>" class="<?= $currentPage === 'track_order.php' ? 'active' : '' ?>" <?= $currentPage === 'track_order.php' ? 'aria-current="page"' : '' ?>>Lacak Pesanan</a>
                    <a href="<?= baseUrl('process/auth_process.php?action=logout') ?>">
                        Keluar (<?= htmlspecialchars($currentUser['nama']) ?>)
                    </a>
                <?php else: ?>
                    <a href="<?= baseUrl('pages/login.php') ?>" class="<?= in_array($currentPage, ['login.php', 'register.php'], true) ? 'active' : '' ?>" <?= in_array($currentPage, ['login.php', 'register.php'], true) ? 'aria-current="page"' : '' ?>>Masuk</a>
                <?php endif; ?>
            </nav>

            <?php if ($isCustomer): ?>
                <a href="<?= baseUrl('pages/checkout.php') ?>" class="btn btn-primary<?= $currentPage === 'checkout.php' ? ' header-cta-active' : '' ?>" <?= $currentPage === 'checkout.php' ? 'aria-current="page"' : '' ?>>
                    Checkout
                </a>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</header>

<main class="main-content">
