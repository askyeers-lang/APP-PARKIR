<?php
require_once __DIR__ . "/../../app/middleware.php";
require_once __DIR__ . "/../../app/log.php"; // ✅ untuk log aktivitas
$u = require_any_role(['admin','petugas']); // admin & petugas bisa akses

$q = trim($_GET['q'] ?? '');


$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect("/admin/kendaraan_index.php");

$stmt = $pdo->prepare("SELECT * FROM tb_kendaraan WHERE id_kendaraan = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) redirect("/admin/kendaraan_index.php");

$error = "";
$plat = (string)$data['plat_nomor'];
$jenis = (string)$data['jenis_kendaraan'];
$warna = (string)($data['warna'] ?? '');
$pemilik = (string)($data['pemilik'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $plat = strtoupper(trim($_POST['plat_nomor'] ?? ''));
  $jenis = $_POST['jenis_kendaraan'] ?? 'motor';
  $warna = trim($_POST['warna'] ?? '');
  $pemilik = trim($_POST['pemilik'] ?? '');

  $allowed = ['motor','mobil','lainnya'];
  if (!in_array($jenis, $allowed, true)) $jenis = 'motor';

  if ($plat === '') {
    $error = "Plat nomor wajib diisi.";
  } elseif (strlen($plat) > 15) {
    $error = "Plat nomor maksimal 15 karakter.";
  } else {
    try {
      // Cek plat unik selain dirinya
      $cek = $pdo->prepare("SELECT 1 FROM tb_kendaraan WHERE plat_nomor = :p AND id_kendaraan <> :id LIMIT 1");
      $cek->execute(['p' => $plat, 'id' => $id]);
      if ($cek->fetchColumn()) {
        throw new RuntimeException("Plat nomor sudah dipakai kendaraan lain.");
      }

      $up = $pdo->prepare("
        UPDATE tb_kendaraan
        SET plat_nomor = :p, jenis_kendaraan = :j, warna = :w, pemilik = :pm
        WHERE id_kendaraan = :id
      ");
      $up->execute([
        'p' => $plat,
        'j' => $jenis,
        'w' => $warna,
        'pm' => $pemilik,
        'id' => $id,
      ]);

      redirect("/admin/kendaraan_index.php");
    } catch (Throwable $e) {
      $error = "Gagal update: " . $e->getMessage();
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Kendaraan</title>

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
      <h4 class="mb-0 fw-bold">Edit Kendaraan</h4>
      <div class="text-muted small">ID: <?= (int)$id ?></div>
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
          <input class="form-control" name="plat_nomor" value="<?= htmlspecialchars($plat) ?>" required>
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
          <input class="form-control" name="warna" value="<?= htmlspecialchars($warna) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Pemilik</label>
          <input class="form-control" name="pemilik" value="<?= htmlspecialchars($pemilik) ?>">
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-primary" type="submit">
            <i class="bi bi-save"></i> Update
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
