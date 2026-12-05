<?php
// pages/register.php — Halaman Pendaftaran Pelanggan Baru
require_once __DIR__ . '/../includes/header.php';
$error = is_string($_GET['error'] ?? null) ? $_GET['error'] : '';
?>
<section class="auth-wrap">
  <div class="auth-card">
    <div class="auth-intro">
      <span class="auth-eyebrow">Atelier LYDI</span>
      <h1>Mulai cerita personal Anda.</h1>
      <p>Buat akun untuk menyimpan riwayat desain dan memantau setiap pesanan aksesoris custom.</p>
      <a href="<?= baseUrl('index.php') ?>" class="auth-back-link">← Kembali ke beranda</a>
    </div>

    <div class="auth-form-panel">
      <h2>Buat akun pelanggan</h2>
      <p class="auth-description">Isi data berikut untuk bergabung dengan LYDI.</p>

      <?php if ($error !== ''): ?>
        <div class="auth-error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="<?= baseUrl('process/auth_process.php') ?>" method="POST" class="auth-form">
        <input type="hidden" name="action" value="register">

        <div class="auth-fields">
          <div class="auth-field auth-field-full">
            <label for="register-name">Nama lengkap</label>
            <input id="register-name" type="text" name="nama" required maxlength="120" autocomplete="name" placeholder="Nama Anda">
          </div>

          <div class="auth-field auth-field-full">
            <label for="register-email">Email</label>
            <input id="register-email" type="email" name="email" required maxlength="150" autocomplete="email" placeholder="nama@email.com">
          </div>

          <div class="auth-field auth-field-full">
            <label for="register-phone">Nomor WhatsApp <span>(opsional)</span></label>
            <input id="register-phone" type="tel" name="no_hp" maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx">
          </div>

          <div class="auth-field auth-field-full">
            <label for="register-password">Kata sandi</label>
            <div class="auth-password-wrap">
              <input id="register-password" type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter">
              <button type="button" class="auth-password-toggle" aria-controls="register-password" aria-label="Lihat kata sandi" aria-pressed="false">
                Lihat
              </button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary auth-submit">Buat Akun</button>
      </form>

      <p class="auth-switch">
        Sudah punya akun?
        <a href="<?= baseUrl('pages/login.php') ?>">Masuk di sini</a>
      </p>
    </div>
  </div>
</section>
<script>
(function () {
  const passwordToggle = document.querySelector('.auth-password-toggle');
  if (!passwordToggle) return;

  passwordToggle.addEventListener('click', function () {
    const passwordInput = document.getElementById(this.getAttribute('aria-controls'));
    const isVisible = passwordInput.type === 'text';
    passwordInput.type = isVisible ? 'password' : 'text';
    this.textContent = isVisible ? 'Lihat' : 'Sembunyikan';
    this.setAttribute('aria-label', isVisible ? 'Lihat kata sandi' : 'Sembunyikan kata sandi');
    this.setAttribute('aria-pressed', String(!isVisible));
  });
})();
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
