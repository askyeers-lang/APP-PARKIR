<?php
require_once __DIR__ . "/../../app/middleware.php";
$u = require_role('owner');

$current = 'dashboard';

// ambil ringkasan cepat (hari ini)
$sum = $pdo->query("
  SELECT
    COUNT(*) AS total_transaksi,
    SUM(CASE WHEN status='keluar' THEN 1 ELSE 0 END) AS total_selesai,
    SUM(CASE WHEN status='masuk' THEN 1 ELSE 0 END) AS total_masih_masuk,
    COALESCE(SUM(CASE WHEN status='keluar' THEN biaya_total ELSE 0 END),0) AS pendapatan_hari_ini
  FROM tb_transaksi
  WHERE DATE(waktu_masuk) = CURDATE()
")->fetch(PDO::FETCH_ASSOC);

function rupiah($n){
  return "Rp " . number_format((float)$n, 0, ',', '.');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Owner</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body { background:#f6f7fb; }

    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: linear-gradient(180deg, #0b1220 0%, #0a1830 100%);
      color: #fff;
      position: sticky;
      top: 0;
    }
    .brand { font-weight: 800; letter-spacing: .5px; }

    .side-link{
      color: rgba(255,255,255,.85);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 12px;
      margin-bottom: 6px;
    }
    .side-link:hover { background: rgba(255,255,255,.08); color:#fff; }
    .side-link.active { background: rgba(255,255,255,.14); color:#fff; }

    .content { padding: 22px; }
    .card-soft {
      border: 0;
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(15,23,42,.08);
    }
    .menu-card { text-decoration: none; color: inherit; }
    .menu-card:hover .card-soft{
      transform: translateY(-2px);
      transition: .15s ease;
      box-shadow: 0 16px 38px rgba(15,23,42,.10);
    }

    .stat-icon{
      width: 44px; height: 44px;
      border-radius: 14px;
      display:flex; align-items:center; justify-content:center;
      font-size: 1.3rem;
    }

    .pulse-dot{
      width: 10px; height: 10px; border-radius: 999px;
      background: #20c997;
      box-shadow: 0 0 0 rgba(32,201,151,.4);
      animation: pulse 1.6s infinite;
    }
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(32,201,151,.45); }
      70%{ box-shadow: 0 0 0 10px rgba(32,201,151,0); }
      100%{ box-shadow: 0 0 0 0 rgba(32,201,151,0); }
    }
  </style>
</head>

<body>
<div class="d-flex">

  <!-- SIDEBAR -->
  <aside class="sidebar p-3">
    <div class="d-flex align-items-center gap-2 mb-4">
      <div class="fs-5">📊</div>
      <div class="brand fs-5">OWNER</div>
    </div>

    <div class="text-white-50 small mb-2">Menu</div>

    <a class="side-link <?= $current==='dashboard'?'active':'' ?>" href="/owner/dashboard.php">
      <i class="bi bi-grid"></i> Dashboard
    </a>

    <a class="side-link" href="/owner/rekap_transaksi.php">
      <i class="bi bi-journal-text"></i> Rekap Transaksi
    </a>

    <hr class="border-light opacity-25 my-3">

    <a class="side-link text-danger" href="/logout.php"
       onclick="return confirm('Yakin ingin logout?')">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </aside>

  <!-- CONTENT -->
  <main class="flex-grow-1 content">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
      <div>
        <div class="d-flex align-items-center gap-2">
          <h4 class="mb-0 fw-bold">Dashboard Owner</h4>
          <span class="d-inline-flex align-items-center gap-2 text-success small">
            <span class="pulse-dot"></span> realtime
          </span>
        </div>
        <div class="text-muted">
          Halo, <?= htmlspecialchars($u['nama_lengkap'] ?: $u['username']) ?> — ringkasan transaksi hari ini
        </div>
      </div>

      <a href="/logout.php" class="btn btn-outline-danger"
         onclick="return confirm('Yakin ingin logout?')">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4 mt-1">

      <div class="col-md-4">
        <div class="card card-soft">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">Pendapatan Hari Ini</div>
              <div class="fs-4 fw-bold"><?= rupiah($sum['pendapatan_hari_ini'] ?? 0) ?></div>
              <div class="text-muted small">berdasarkan transaksi keluar</div>
            </div>
            <div class="stat-icon" style="background: rgba(13,110,253,.12); color:#0d6efd;">
              <i class="bi bi-cash-coin"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-soft">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">Transaksi Hari Ini</div>
              <div class="fs-4 fw-bold"><?= (int)($sum['total_transaksi'] ?? 0) ?></div>
              <div class="text-muted small">berdasarkan waktu masuk</div>
            </div>
            <div class="stat-icon" style="background: rgba(25,135,84,.12); color:#198754;">
              <i class="bi bi-arrow-repeat"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-soft">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">Masih Parkir</div>
              <div class="fs-4 fw-bold"><?= (int)($sum['total_masih_masuk'] ?? 0) ?></div>
              <div class="text-muted small">status masuk (belum keluar)</div>
            </div>
            <div class="stat-icon" style="background: rgba(255,193,7,.18); color:#b78100;">
              <i class="bi bi-exclamation-circle"></i>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- MENU CARDS -->
    <div class="row g-4 mt-2">

      <div class="col-md-6 col-lg-4">
        <a class="menu-card" href="/owner/rekap_transaksi.php">
          <div class="card card-soft">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(108,117,125,.12); color:#6c757d;">
                  <i class="bi bi-journal-text"></i>
                </div>
                <div>
                  <div class="fw-semibold">Rekap Transaksi</div>
                  <div class="text-muted small">Filter tanggal, petugas, status</div>
                </div>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-4">
        <a class="menu-card" href="/owner/rekap_transaksi.php?status=keluar">
          <div class="card card-soft">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(25,135,84,.12); color:#198754;">
                  <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                  <div class="fw-semibold">Transaksi Selesai</div>
                  <div class="text-muted small">Lihat data status keluar</div>
                </div>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-lg-4">
        <a class="menu-card" href="/owner/rekap_transaksi.php?status=masuk">
          <div class="card card-soft">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(255,193,7,.18); color:#b78100;">
                  <i class="bi bi-clock"></i>
                </div>
                <div>
                  <div class="fw-semibold">Masih Parkir</div>
                  <div class="text-muted small">Lihat kendaraan yang belum keluar</div>
                </div>
              </div>
              <i class="bi bi-chevron-right text-muted"></i>
            </div>
          </div>
        </a>
      </div>

    </div>

  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
