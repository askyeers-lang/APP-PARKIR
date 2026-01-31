<?php
require_once __DIR__ . "/../../app/middleware.php";
$u = require_any_role(['admin','petugas']);

$q = trim($_GET['q'] ?? '');


if ($q !== '') {
  $stmt = $pdo->prepare("
    SELECT id_kendaraan, plat_nomor, jenis_kendaraan, warna, pemilik
    FROM tb_kendaraan
    WHERE plat_nomor LIKE :q OR pemilik LIKE :q
    ORDER BY id_kendaraan DESC
  ");
  $stmt->execute(['q' => "%$q%"]);
} else {
  $stmt = $pdo->query("
    SELECT id_kendaraan, plat_nomor, jenis_kendaraan, warna, pemilik
    FROM tb_kendaraan
    ORDER BY id_kendaraan DESC
  ");
}
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Kendaraan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background:#f6f7fb; }
    .card-soft { border:0; border-radius:16px; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
  </style>
</head>
<body>
<div class="container py-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h4 class="mb-0 fw-bold">Data Kendaraan</h4>
      <div class="text-muted small">Kelola master kendaraan (untuk scan transaksi)</div>
    </div>
    <div class="d-flex gap-2">
      <a href="/admin/dashboard.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Dashboard
      </a>
      <a href="/admin/kendaraan_create.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kendaraan
      </a>
    </div>
  </div>

  <div class="card card-soft mb-3">
    <div class="card-body">
      <form class="row g-2" method="get">
        <div class="col-md-10">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" name="q" value="<?= htmlspecialchars($q) ?>"
                   placeholder="Cari plat atau pemilik...">
          </div>
        </div>
        <div class="col-md-2 d-grid">
          <button class="btn btn-outline-primary" type="submit">Cari</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card card-soft">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th style="width:80px;">No</th>
              <th>Plat Nomor</th>
              <th style="width:140px;">Jenis</th>
              <th style="width:160px;">Warna</th>
              <th>Pemilik</th>
              <th style="width:240px;" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
          <?php endif; ?>

          <?php $no=1; foreach ($rows as $r): ?>
            <tr>
              <td class="text-muted"><?= $no++ ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($r['plat_nomor']) ?></td>
              <td><?= htmlspecialchars($r['jenis_kendaraan']) ?></td>
              <td><?= htmlspecialchars($r['warna'] ?? '-') ?></td>
              <td><?= htmlspecialchars($r['pemilik'] ?? '-') ?></td>

              <td class="text-end">

<!-- QR KENDARAAN (BOLEH SEMUA) -->
<a class="btn btn-sm btn-outline-secondary"
   href="/admin/kendaraan_qr.php?id=<?= (int)$r['id_kendaraan'] ?>">
  <i class="bi bi-qr-code"></i> QR
</a>

<!-- EDIT (BOLEH ADMIN & PETUGAS) -->
<a class="btn btn-sm btn-outline-primary ms-1"
   href="/admin/kendaraan_edit.php?id=<?= (int)$r['id_kendaraan'] ?>">
  <i class="bi bi-pencil"></i> Edit
</a>

<!-- HAPUS -->
<?php if (($u['role'] ?? '') === 'admin'): ?>

  <!-- ADMIN: HAPUS AKTIF -->
  <a class="btn btn-sm btn-outline-danger ms-1"
     href="/admin/kendaraan_delete.php?id=<?= (int)$r['id_kendaraan'] ?>"
     onclick="return confirm('Yakin hapus kendaraan ini?')">
    <i class="bi bi-trash"></i> Hapus
  </a>

<?php else: ?>

  <!-- PETUGAS: HAPUS DITOLAK -->
  <button class="btn btn-sm btn-outline-danger ms-1"
          onclick="alert('Maaf, Anda tidak punya akses untuk menghapus kendaraan')">
    <i class="bi bi-trash"></i> Hapus
  </button>

<?php endif; ?>

</td>

            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
