<?php
// pages/login.php — Halaman Login Pelanggan & Admin
require_once __DIR__ . '/../includes/header.php';
$error = is_string($_GET['error'] ?? null) ? $_GET['error'] : '';
?>
<section class="auth-wrap">
  <div class="auth-card">
    <div class="auth-intro">
      <span class="auth-eyebrow">Atelier LYDI</span>
      <h1>Selamat datang kembali.</h1>
      <p>Masuk untuk melihat pesanan, melanjutkan rancangan, dan menikmati layanan personal LYDI.</p>
      <a href="<?= baseUrl('index.php') ?>" class="auth-back-link">← Kembali ke beranda</a>
    </div>

    <div class="auth-form-panel">
      <h2>Masuk ke akun</h2>
      <p class="auth-description">Gunakan email dan kata sandi akun Anda.</p>

      <?php if ($error !== ''): ?>
        <div class="auth-error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="<?= baseUrl('process/auth_process.php') ?>" method="POST" class="auth-form">
        <input type="hidden" name="action" value="login">

        <div class="auth-field">
          <label for="login-email">Email</label>
          <input id="login-email" type="email" name="email" required autocomplete="email" placeholder="nama@email.com">
        </div>

        <div class="auth-field">
          <label for="login-password">Kata sandi</label>
          <input id="login-password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
        </div>

        <button type="submit" class="btn btn-primary auth-submit">Masuk Sekarang</button>
      </form>

      <p class="auth-switch">
        Belum punya akun?
        <a href="<?= baseUrl('pages/register.php') ?>">Buat akun baru</a>
      </p>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
