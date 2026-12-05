<?php
// includes/footer.php
?>
  </main>
  <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
    <footer class="lydi-footer admin-footer">
      <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> LYDI · Panel Administrasi</p>
      </div>
    </footer>
  <?php else: ?>
    <footer class="lydi-footer">
      <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> LYDI · Vintage Coquette Jewelry Studio</p>
        <div class="footer-links">
          <a href="<?= baseUrl('pages/kustomisasi.php') ?>">Studio Kustom</a>
          <a href="<?= baseUrl('pages/login.php') ?>">Login / Daftar</a>
          <a href="<?= baseUrl('pages/admin.php') ?>">Panel Admin</a>
        </div>
      </div>
    </footer>
  <?php endif; ?>
  <script src="<?= baseUrl('assets/js/main.js') ?>"></script>
</body>
</html>
