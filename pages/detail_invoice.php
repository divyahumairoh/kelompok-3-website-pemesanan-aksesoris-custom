<?php
// pages/detail_invoice.php — Rincian Lengkap Pesanan & Invoice LYDI
require_once __DIR__ . '/../includes/header.php';

$inv = trim($_GET['inv'] ?? '');
$invoiceBackUrl = $isAdmin
    ? baseUrl('pages/admin.php?tab=pesanan')
    : baseUrl('pages/track_order.php' . ($inv !== '' ? '?inv=' . urlencode($inv) : ''));
$order = null;
$items = [];
$beadsByItem = [];
$errorMsg = '';

function diAmbil(array $row, array $keys, string $default = ''): string {
    foreach ($keys as $k) {
        if (array_key_exists($k, $row) && $row[$k] !== null && (string)$row[$k] !== '') {
            return (string)$row[$k];
        }
    }
    return $default;
}

function diAngka(array $row, array $keys, int $default = 0): int {
    foreach ($keys as $k) {
        if (array_key_exists($k, $row) && $row[$k] !== null && $row[$k] !== '' && is_numeric($row[$k])) {
            return (int)$row[$k];
        }
    }
    return $default;
}

function formatMetodeBayar(string $metode): string {
    $map = [
        'qris'       => 'QRIS',
        'bca_va'     => 'BCA Virtual Account',
        'mandiri_va' => 'Mandiri Virtual Account',
        'gopay'      => 'GoPay / OVO / DANA',
        'cod'        => 'Bayar di Tempat (COD)',
    ];
    $key = strtolower(trim($metode));
    return $map[$key] ?? ($metode !== '' ? strtoupper($metode) : '-');
}

if ($inv === '') {
    $errorMsg = 'Kode invoice belum disertakan.';
} else {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE kode_invoice = ? LIMIT 1");
    $stmt->execute([$inv]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

    if (!$order) {
        $errorMsg = 'Data invoice dengan kode "' . $inv . '" tidak ditemukan.';
    } else {
        if ($isAdmin) {
            $invoiceBackUrl = baseUrl('pages/admin.php?tab=pesanan#order-' . (int)$order['id']);
        }

        $itemStmt = $pdo->prepare("
            SELECT
                oi.*,
                a.nama AS accessory_nama,
                m.nama AS material_nama,
                c.nama AS charm_nama
            FROM order_items oi
            LEFT JOIN accessories a ON oi.accessory_id = a.id
            LEFT JOIN materials m ON oi.material_id = m.id
            LEFT JOIN charms c ON oi.charm_id = c.id
            WHERE oi.order_id = ?
            ORDER BY oi.id ASC
        ");
        $itemStmt->execute([(int)$order['id']]);
        $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($items)) {
            $itemIds = array_map(function ($r) {
                return (int)$r['id'];
            }, $items);
            $placeholders = implode(',', array_fill(0, count($itemIds), '?'));

            $beadStmt = $pdo->prepare("
                SELECT
                    oib.order_item_id,
                    oib.urutan,
                    b.nama AS bead_nama
                FROM order_item_beads oib
                LEFT JOIN beads b ON oib.bead_id = b.id
                WHERE oib.order_item_id IN ($placeholders)
                ORDER BY oib.order_item_id ASC, oib.urutan ASC
            ");
            $beadStmt->execute($itemIds);

            foreach ($beadStmt->fetchAll(PDO::FETCH_ASSOC) as $bRow) {
                $oid = (int)$bRow['order_item_id'];
                $namaBead = trim((string)($bRow['bead_nama'] ?? 'Manik'));
                $beadsByItem[$oid][] = $namaBead !== '' ? $namaBead : 'Manik';
            }
        }
    }
}
?>

<style>
@media print {
  .no-print { display: none !important; }
  body { background: #fff !important; }
  .card { box-shadow: none !important; border: 1px solid #ddd !important; }
}

.di-sheet {
  padding: 30px;
}
.di-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 18px;
  flex-wrap: wrap;
  padding-bottom: 20px;
  border-bottom: 1px solid #EAD6DC;
}
.di-meta-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 16px;
  margin: 20px 0 24px;
}
.di-info-box {
  padding: 16px 18px;
  border: 1px solid #EAD6DC;
  border-radius: 14px;
  background: #FFFDFC;
}
.di-info-title {
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--accent-rose);
  margin-bottom: 10px;
}
.di-items-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}
.di-item-card {
  padding: 16px 18px;
  border: 1px solid #EAD6DC;
  border-radius: 14px;
  background: #FFFDFC;
}
.di-item-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 14px;
  flex-wrap: wrap;
}
.di-item-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.32rem;
  font-weight: 700;
  color: var(--ink-primary, #2F2427);
  margin: 0;
}
.di-item-specs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 10px;
}
.di-spec-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 0.76rem;
  background: #FAF0F2;
  border: 1px solid #E8CFD6;
  color: var(--ink-secondary);
}
.di-spec-pill strong {
  color: var(--ink-primary, #2F2427);
  font-weight: 600;
}
.di-beads-wrap {
  margin-top: 12px;
  padding-top: 10px;
  border-top: 1px dashed #EBD8DE;
}
.di-beads-label {
  font-size: 0.74rem;
  font-weight: 600;
  color: var(--ink-secondary);
  margin-bottom: 6px;
}
.di-bead-chip {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 999px;
  background: #FFF8FA;
  border: 1px solid #DFC2CA;
  color: #6F3D4B;
  font-size: 0.75rem;
  font-weight: 500;
  margin: 2px 6px 2px 0;
}
.di-summary-box {
  margin-top: 22px;
  padding-top: 16px;
  border-top: 1px solid #EAD6DC;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
  font-size: 0.88rem;
}
.di-summary-row {
  display: flex;
  justify-content: space-between;
  width: 100%;
  max-width: 320px;
  gap: 12px;
}
@media (max-width: 600px) {
  .di-sheet {
    padding: 20px 16px;
  }
}
</style>

<div style="flex:1; overflow-y:auto; padding:28px 0;">
  <section class="container" style="max-width:860px; display:flex; flex-direction:column; gap:18px;">

    <!-- Tombol Navigasi & Cetak -->
    <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="<?= htmlspecialchars($invoiceBackUrl) ?>" class="btn btn-secondary" style="text-decoration:none;">
          <?= $isAdmin ? '← Kembali ke Kelola Pesanan' : '← Kembali ke Lacak Pesanan' ?>
        </a>
        <?php if ($order): ?>
          <a href="<?= baseUrl('pages/invoice.php?inv=' . urlencode($order['kode_invoice'])) ?>" class="btn btn-secondary" style="text-decoration:none;">
            Format Ringkas Invoice
          </a>
        <?php endif; ?>
      </div>
      <?php if ($order): ?>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Detail Invoice</button>
      <?php endif; ?>
    </div>

    <?php if ($errorMsg !== ''): ?>
      <div class="card" style="text-align:center; padding:32px;">
        <h2 style="font-size:1.4rem; margin:0 0 8px;">Detail Invoice Tidak Tersedia</h2>
        <p style="color:#b3363f; font-size:0.88rem; margin:0 0 18px;"><?= htmlspecialchars($errorMsg) ?></p>
        <a href="<?= htmlspecialchars($invoiceBackUrl) ?>" class="btn btn-primary" style="text-decoration:none;">
          <?= $isAdmin ? 'Kembali ke Kelola Pesanan' : 'Cari Invoice' ?>
        </a>
      </div>
    <?php else: ?>
      <?php
      $kodeInv        = diAmbil($order, ['kode_invoice'], $inv);
      $tglDibuat      = diAmbil($order, ['created_at', 'tanggal_pesan'], '-');
      $statusPesanan  = diAmbil($order, ['status_pesanan'], 'Pending');
      $statusBayar    = diAmbil($order, ['status_pembayaran'], '-');
      $metodeBayarRaw = diAmbil($order, ['metode_pembayaran'], '-');
      $metodeBayar    = formatMetodeBayar($metodeBayarRaw);
      $namaPenerima   = diAmbil($order, ['nama_penerima', 'nama_pemesan'], '-');
      $emailPenerima  = diAmbil($order, ['email_penerima', 'email'], '-');
      $noHp           = diAmbil($order, ['no_hp', 'telepon', 'no_telp'], '-');
      $alamatKirim    = diAmbil($order, ['alamat_lengkap', 'alamat_pengiriman', 'alamat', 'alamat_penerima'], '-');
      $catatanOrder   = diAmbil($order, ['catatan', 'catatan_custom'], '');

      $hargaDasar     = diAngka($order, ['subtotal', 'harga_dasar', 'total_item'], 0);
      $diskon         = diAngka($order, ['diskon', 'potongan'], 0);
      $totalBayar     = diAngka($order, ['total_bayar', 'total_harga', 'grand_total'], 0);

      if ($hargaDasar === 0 && !empty($items)) {
          foreach ($items as $it) {
              $hargaDasar += (int)($it['harga_satuan'] ?? 0) * max(1, (int)($it['qty'] ?? 1));
          }
      }
      if ($hargaDasar === 0 && $totalBayar > 0) {
          $hargaDasar = max(0, $totalBayar + $diskon);
      }
      ?>

      <div class="card di-sheet">
        <!-- Kop Invoice -->
        <div class="di-header">
          <div>
            <p style="font-family:'Cormorant Garamond',serif; font-style:italic; font-weight:600; color:var(--accent-rose); font-size:1.02rem; margin:0 0 2px;">
              Atelier LYDI · Rincian Pesanan Resmi
            </p>
            <h2 style="font-size:1.8rem; margin:0;">Detail Invoice</h2>
            <div style="font-size:0.8rem; color:var(--ink-secondary); margin-top:4px;">
              Tanggal Pesanan: <span class="mono"><?= htmlspecialchars($tglDibuat) ?></span>
            </div>
          </div>

          <div style="text-align:right;">
            <div style="font-size:0.75rem; color:var(--ink-secondary);">Kode Invoice</div>
            <div class="mono" style="font-size:1.25rem; font-weight:700; color:var(--accent-rose);"><?= htmlspecialchars($kodeInv) ?></div>
            <div style="margin-top:7px; display:flex; gap:6px; justify-content:flex-end; flex-wrap:wrap;">
              <span style="padding:3px 11px; border-radius:999px; font-size:0.74rem; font-weight:600; background:#FAF0F2; color:var(--accent-rose); border:1px solid #E5CFD5;">
                <?= htmlspecialchars($statusPesanan) ?>
              </span>
              <span style="padding:3px 11px; border-radius:999px; font-size:0.74rem; font-weight:600; background:#FFFDFB; color:var(--ink-secondary); border:1px solid #E5CFD5;">
                Bayar: <?= htmlspecialchars($statusBayar) ?>
              </span>
            </div>
          </div>
        </div>

        <!-- Informasi Penerima & Pembayaran -->
        <div class="di-meta-grid">
          <div class="di-info-box">
            <div class="di-info-title">Data Penerima &amp; Pengiriman</div>
            <div style="font-size:0.9rem;"><strong><?= htmlspecialchars($namaPenerima) ?></strong></div>
            <div style="font-size:0.8rem; color:var(--ink-secondary); margin-top:3px;"><?= htmlspecialchars($emailPenerima) ?></div>
            <div class="mono" style="font-size:0.8rem; color:var(--ink-secondary); margin-top:2px;"><?= htmlspecialchars($noHp) ?></div>
            <div style="font-size:0.8rem; color:var(--ink-secondary); margin-top:8px; line-height:1.5;">
              <?= nl2br(htmlspecialchars($alamatKirim)) ?>
            </div>
          </div>

          <div class="di-info-box">
            <div class="di-info-title">Status &amp; Metode Pembayaran</div>
            <div style="font-size:0.84rem; margin-bottom:6px;">Metode: <strong><?= htmlspecialchars($metodeBayar) ?></strong></div>
            <div style="font-size:0.84rem; margin-bottom:6px;">Status Bayar: <strong><?= htmlspecialchars($statusBayar) ?></strong></div>
            <div style="font-size:0.84rem;">Status Produksi: <strong><?= htmlspecialchars($statusPesanan) ?></strong></div>
          </div>
        </div>

        <!-- Rincian Item -->
        <div class="di-info-title" style="margin-bottom:10px;">Rincian Item &amp; Kustomisasi</div>

        <div class="di-items-list">
          <?php if (!empty($items)): ?>
            <?php foreach ($items as $it): ?>
              <?php
              $itemId     = (int)$it['id'];
              $namaProduk = diAmbil($it, ['accessory_nama', 'accessory_id'], 'Aksesoris Kustom');
              $ukuranItem = diAmbil($it, ['ukuran', 'ukuran_cm', 'size'], '-');
              $bahanItem  = diAmbil($it, ['material_nama', 'material_id'], '-');
              $inisialStr = trim((string)($it['inisial'] ?? ''));
              $charmStr   = trim((string)($it['charm_nama'] ?? ''));
              $jmlManik   = (int)($it['jumlah_manik'] ?? 0);
              $qtyItem    = max(1, (int)($it['qty'] ?? 1));
              $hargaSat   = (int)($it['harga_satuan'] ?? 0);
              $subItem    = $hargaSat * $qtyItem;

              $itemBeads = $beadsByItem[$itemId] ?? [];
              $beadCounts = [];
              foreach ($itemBeads as $bn) {
                  $beadCounts[$bn] = ($beadCounts[$bn] ?? 0) + 1;
              }
              ?>
              <div class="di-item-card">
                <div class="di-item-top">
                  <div>
                    <h3 class="di-item-title"><?= htmlspecialchars($namaProduk) ?></h3>
                    <div style="font-size:0.78rem; color:var(--ink-secondary); margin-top:2px;">
                      Harga Satuan: <span class="mono"><?= formatRupiah($hargaSat) ?></span> · Jumlah: <span class="mono"><?= $qtyItem ?></span>
                    </div>
                  </div>
                  <div class="mono" style="font-weight:700; color:var(--accent-rose); font-size:1rem;">
                    <?= formatRupiah($subItem) ?>
                  </div>
                </div>

                <div class="di-item-specs">
                  <span class="di-spec-pill">Ukuran: <strong class="mono"><?= htmlspecialchars($ukuranItem) ?></strong></span>
                  <span class="di-spec-pill">Bahan: <strong><?= htmlspecialchars($bahanItem) ?></strong></span>
                  <span class="di-spec-pill">Inisial: <strong class="mono"><?= htmlspecialchars($inisialStr !== '' ? $inisialStr : '-') ?></strong></span>
                  <span class="di-spec-pill">Charm: <strong><?= htmlspecialchars($charmStr !== '' ? $charmStr : 'Tanpa Charm') ?></strong></span>
                  <span class="di-spec-pill">Manik: <strong class="mono"><?= $jmlManik ?> butir</strong></span>
                </div>

                <?php if (!empty($beadCounts)): ?>
                  <div class="di-beads-wrap">
                    <div class="di-beads-label">Komposisi Manik:</div>
                    <?php foreach ($beadCounts as $bn => $cnt): ?>
                      <span class="di-bead-chip"><?= htmlspecialchars($bn) ?> (<?= $cnt ?>×)</span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <?php
            $namaProduk = diAmbil($order, ['nama_produk', 'produk_nama', 'jenis_produk', 'aksesoris_nama'], 'Aksesoris Kustom');
            $ukuran     = diAmbil($order, ['ukuran_cm', 'ukuran', 'size'], '-');
            $namaBahan  = diAmbil($order, ['nama_bahan', 'bahan_nama', 'bahan', 'material_nama'], '-');
            ?>
            <div class="di-item-card">
              <div class="di-item-top">
                <h3 class="di-item-title"><?= htmlspecialchars($namaProduk) ?></h3>
                <div class="mono" style="font-weight:700; color:var(--accent-rose); font-size:1rem;">
                  <?= formatRupiah($hargaDasar) ?>
                </div>
              </div>
              <div class="di-item-specs">
                <span class="di-spec-pill">Ukuran: <strong class="mono"><?= htmlspecialchars($ukuran) ?></strong></span>
                <span class="di-spec-pill">Bahan: <strong><?= htmlspecialchars($namaBahan) ?></strong></span>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($catatanOrder !== ''): ?>
          <div style="margin-top:16px; padding:12px 16px; border-radius:12px; background:#FAF0F2; border:1px solid #E5CFD5; font-size:0.82rem;">
            <strong>Catatan Pesanan:</strong> <?= htmlspecialchars($catatanOrder) ?>
          </div>
        <?php endif; ?>

        <!-- Ringkasan Pembayaran -->
        <div class="di-summary-box">
          <div class="di-summary-row">
            <span style="color:var(--ink-secondary);">Subtotal Item</span>
            <span class="mono"><?= formatRupiah($hargaDasar) ?></span>
          </div>
          <?php if ($diskon > 0): ?>
            <div class="di-summary-row">
              <span style="color:var(--ink-secondary);">Diskon</span>
              <span class="mono">-<?= formatRupiah($diskon) ?></span>
            </div>
          <?php endif; ?>
          <div class="di-summary-row" style="padding-top:8px; margin-top:4px; border-top:1px dashed #E5CFD5; font-size:1.08rem;">
            <strong>Total Bayar</strong>
            <strong class="mono" style="color:var(--accent-rose);"><?= formatRupiah($totalBayar) ?></strong>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
