<?php
require_once __DIR__ . "/../../app/middleware.php";
require_once __DIR__ . "/../../app/log.php"; // ✅ untuk log aktivitas

// admin & petugas bisa akses
$u = require_any_role(['admin','petugas']);

$error = "";
$plat = "";
$jenis = "motor";
$warna = "";
$pemilik = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $plat   = strtoupper(trim($_POST['plat_nomor'] ?? ''));
  $jenis  = $_POST['jenis_kendaraan'] ?? 'motor';
  $warna  = trim($_POST['warna'] ?? '');
  $pemilik= trim($_POST['pemilik'] ?? '');

  $allowed = ['motor','mobil','lainnya'];
  if (!in_array($jenis, $allowed, true)) $jenis = 'motor';

  if ($plat === '') {
    $error = "Plat nomor wajib diisi.";
  } elseif (strlen($plat) > 15) {
    $error = "Plat nomor maksimal 15 karakter.";
  } else {
    try {
      // cek plat unik
      $cek = $pdo->prepare("SELECT 1 FROM tb_kendaraan WHERE plat_nomor = :p LIMIT 1");
      $cek->execute(['p' => $plat]);
      if ($cek->fetchColumn()) {
        throw new RuntimeException("Plat nomor sudah terdaftar.");
      }

      $stmt = $pdo->prepare("
        INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user)
        VALUES (:p, :j, :w, :pm, :idu)
      ");
      $stmt->execute([
        'p'   => $plat,
        'j'   => $jenis,
        'w'   => $warna,
        'pm'  => $pemilik,
        'idu' => (int)$u['id_user'], // pencatat
      ]);

      // ✅ LOG AKTIVITAS
      $pemilikLog = ($pemilik !== '') ? $pemilik : '-';
      add_log_current($pdo, $u, "Menambahkan kendaraan: {$plat} ({$jenis}) - pemilik: {$pemilikLog}");

      // kembali ke index kendaraan
      redirect("/admin/kendaraan_index.php");

    } catch (Throwable $e) {
      $error = "Gagal simpan: " . $e->getMessage();
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Kendaraan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background:#f6f7fb; }
    .card-soft { border:0; border-radius:16px; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
  </style>
</head>
<body>
<div class="container py-4" style="max-width: 760px;">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <h4 class="mb-0 fw-bold">Tambah Kendaraan</h4>
      <div class="text-muted small">Input data kendaraan baru</div>
    </div>

    <a href="/admin/kendaraan_index.php" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>

  <div class="card card-soft">
    <div class="card-body p-4">

      <?php if ($error): ?>
        <div class="alert alert-danger d-flex align-items-center" role="alert">
          <i class="bi bi-exclamation-triangle me-2"></i>
          <div><?= htmlspecialchars($error) ?></div>
        </div>
      <?php endif; ?>

      <form method="post" autocomplete="off">
        <div class="mb-3">
          <label class="form-label">Plat Nomor</label>
          <input class="form-control" name="plat_nomor" value="<?= htmlspecialchars($plat) ?>"
                 placeholder="Contoh: B1234XYZ" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Kendaraan</label>
          <select class="form-select" name="jenis_kendaraan" required>
            <option value="motor"   <?= $jenis==='motor'?'selected':'' ?>>motor</option>
            <option value="mobil"   <?= $jenis==='mobil'?'selected':'' ?>>mobil</option>
            <option value="lainnya" <?= $jenis==='lainnya'?'selected':'' ?>>lainnya</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Warna</label>
          <input class="form-control" name="warna" value="<?= htmlspecialchars($warna) ?>"
                 placeholder="Contoh: Hitam">
        </div>

        <div class="mb-3">
          <label class="form-label">Pemilik</label>
          <input class="form-control" name="pemilik" value="<?= htmlspecialchars($pemilik) ?>"
                 placeholder="Nama pemilik kendaraan">
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-primary" type="submit">
            <i class="bi bi-save"></i> Simpan
          </button>
          <a class="btn btn-light" href="/admin/kendaraan_index.php">Batal</a>
        </div>
      </form>

    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
