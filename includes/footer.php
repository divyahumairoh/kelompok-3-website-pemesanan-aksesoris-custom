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
        <?php if (($_SESSION['user']['role'] ?? '') === 'customer'): ?>
          <div class="footer-links">
            <a href="<?= baseUrl('pages/kustomisasi.php') ?>">Studio Kustom</a>
            <a href="<?= baseUrl('pages/track_order.php') ?>">Lacak Pesanan</a>
          </div>
        <?php endif; ?>
      </div>
    </footer>
  <?php endif; ?>
  <script src="<?= baseUrl('assets/js/main.js') ?>"></script>
</body>
</html>
