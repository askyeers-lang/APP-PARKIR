<?php
require_once __DIR__ . "/../../app/middleware.php";
require_once __DIR__ . "/../../app/log.php"; // ✅ untuk log aktivitas
$u = require_any_role(['admin','petugas']); // admin & petugas bisa akses

$q = trim($_GET['q'] ?? '');


$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect("/admin/kendaraan_index.php");

$stmt = $pdo->prepare("SELECT * FROM tb_kendaraan WHERE id_kendaraan = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$k = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$k) redirect("/admin/kendaraan_index.php");

// isi QR: KDR-<id_kendaraan>
$payload = "KDR-" . (int)$k['id_kendaraan'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>QR Kendaraan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body{background:#f6f7fb}
    .card-soft{border:0;border-radius:16px;box-shadow:0 10px 30px rgba(15,23,42,.06)}
    @media print {
      .no-print { display:none !important; }
      body { background:#fff !important; }
    }
  </style>
</head>
<body>
<div class="container py-4" style="max-width:720px;">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
      <h4 class="mb-0 fw-bold">QR Kendaraan</h4>
      <div class="text-muted small">Scan QR ini untuk transaksi masuk/keluar</div>
    </div>
    <div class="d-flex gap-2">
      <a href="/admin/kendaraan_index.php" class="btn btn-outline-secondary">Kembali</a>
      <button onclick="window.print()" class="btn btn-primary">Print</button>
    </div>
  </div>

  <div class="card card-soft">
    <div class="card-body p-4 text-center">
      <div class="fw-bold fs-5"><?= htmlspecialchars($k['plat_nomor']) ?></div>
      <div class="text-muted mb-3">
        Jenis: <?= htmlspecialchars($k['jenis_kendaraan']) ?> • Pemilik: <?= htmlspecialchars($k['pemilik'] ?? '-') ?>
      </div>

      <!-- QR pakai API (tanpa install library) -->
      <img
        src="https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=<?= urlencode($payload) ?>"
        alt="QR Kendaraan"
        class="bg-white p-3 rounded-3"
      >

      <div class="mt-3 text-muted small">
        Kode: <code><?= htmlspecialchars($payload) ?></code>
      </div>
    </div>
  </div>
</div>
</body>
</html>
