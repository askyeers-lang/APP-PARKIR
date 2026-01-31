<?php
require_once __DIR__ . "/../../app/middleware.php";
$u = require_role('admin');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root { --sidebar-w: 260px; }
    body { background:#f6f7fb; }
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      position: sticky; top: 0;
      background: #0f172a;
    }
    .sidebar .brand { font-weight:700; letter-spacing:.4px; }
    .sidebar a.nav-link {
      color: rgba(255,255,255,.82);
      border-radius: 10px;
      padding: .6rem .8rem;
    }
    .sidebar a.nav-link:hover { background: rgba(255,255,255,.08); color:#fff; }
    .sidebar a.nav-link.active { background: rgba(255,255,255,.14); color:#fff; }
    .card-soft { border:0; border-radius:16px; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
    .menu-card { transition: transform .08s ease; }
    .menu-card:hover { transform: translateY(-2px); }
    .icon-pill {
      width: 44px; height: 44px; border-radius: 14px;
      display:flex; align-items:center; justify-content:center;
      background: rgba(13,110,253,.12);
    }
  </style>
</head>

<body>
<div class="d-flex">

  <!-- SIDEBAR (desktop) -->
  <aside class="sidebar p-3 d-none d-lg-block">
    <div class="d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-grid-fill text-white fs-5"></i>
      <span class="brand text-white fs-5">ADMIN</span>
    </div>

    <div class="text-white-50 small mb-2">Menu</div>
    <nav class="nav flex-column gap-1">
      <a class="nav-link active" href="/admin/dashboard.php">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
      </a>
      <a class="nav-link" href="/admin/user_index.php">
        <i class="bi bi-people me-2"></i> User
      </a>
      <a class="nav-link" href="/admin/tarif_index.php">
        <i class="bi bi-cash-coin me-2"></i> Tarif Parkir
      </a>
      <a class="nav-link" href="/admin/area_index.php">
        <i class="bi bi-geo-alt me-2"></i> Area Parkir
      </a>
      <a class="nav-link" href="/admin/kendaraan_index.php">
        <i class="bi bi-car-front-fill me-2"></i> Kendaraan
      </a>
      <a class="nav-link" href="/admin/log_aktivitas.php">
        <i class="bi bi-journal-text me-2"></i> Log Aktivitas
      </a>

      <hr class="border-white border-opacity-25 my-3">

      <a class="nav-link" href="/logout.php">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
      </a>
    </nav>
  </aside>

  <!-- TOPBAR (mobile) -->
  <div class="d-lg-none w-100 bg-dark text-white p-2 d-flex align-items-center justify-content-between">
    <button class="btn btn-outline-light btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar">
      <i class="bi bi-list"></i>
    </button>
    <div class="fw-semibold">Dashboard</div>
    <a class="btn btn-outline-light btn-sm" href="/logout.php">
      <i class="bi bi-box-arrow-right"></i>
    </a>
  </div>

  <!-- OFFCANVAS SIDEBAR (mobile) -->
  <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasSidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">PARKING ADMIN</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <nav class="nav flex-column gap-1">
        <a class="nav-link text-white" href="/admin/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a class="nav-link text-white" href="/admin/user_index.php"><i class="bi bi-people me-2"></i>User</a>
        <a class="nav-link text-white" href="/admin/tarif_index.php"><i class="bi bi-cash-coin me-2"></i>Tarif Parkir</a>
        <a class="nav-link text-white" href="/admin/area_index.php"><i class="bi bi-geo-alt me-2"></i>Area Parkir</a>
        <a class="nav-link text-white" href="/admin/kendaraan_index.php"><i class="bi bi-car-front-fill me-2"></i>Kendaraan</a>
        <a class="nav-link text-white" href="/admin/log_aktivitas.php"><i class="bi bi-journal-text me-2"></i>Log Aktivitas</a>
        <hr class="border-white border-opacity-25">
        <a class="nav-link text-white" href="/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
      </nav>
    </div>
  </div>

  <!-- CONTENT -->
  <main class="flex-grow-1 p-3 p-lg-4">

    <!-- Header -->
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
      <div>
        <h4 class="mb-0 fw-bold">Dashboard Admin</h4>
        <div class="text-muted small">Halo, <?= htmlspecialchars($u['nama_lengkap']) ?></div>
      </div>
      <a href="/logout.php" class="btn btn-outline-dark d-none d-lg-inline-flex">
        <i class="bi bi-box-arrow-right me-2"></i>Logout
      </a>
    </div>

    <!-- Menu Cards -->
    <div class="row g-3">

      <div class="col-md-6 col-xl-4">
        <a href="/admin/user_index.php" class="text-decoration-none text-dark">
          <div class="card card-soft menu-card">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="icon-pill"><i class="bi bi-people fs-5 text-primary"></i></div>
              <div>
                <div class="fw-semibold">User</div>
                <div class="text-muted small">Kelola akun pengguna</div>
              </div>
              <div class="ms-auto text-muted"><i class="bi bi-chevron-right"></i></div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-xl-4">
        <a href="/admin/tarif_index.php" class="text-decoration-none text-dark">
          <div class="card card-soft menu-card">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="icon-pill" style="background: rgba(255,193,7,.16);">
                <i class="bi bi-cash-coin fs-5 text-warning"></i>
              </div>
              <div>
                <div class="fw-semibold">Tarif Parkir</div>
                <div class="text-muted small">Atur tarif kendaraan</div>
              </div>
              <div class="ms-auto text-muted"><i class="bi bi-chevron-right"></i></div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-xl-4">
        <a href="/admin/area_index.php" class="text-decoration-none text-dark">
          <div class="card card-soft menu-card">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="icon-pill" style="background: rgba(25,135,84,.14);">
                <i class="bi bi-geo-alt fs-5 text-success"></i>
              </div>
              <div>
                <div class="fw-semibold">Area Parkir</div>
                <div class="text-muted small">Kelola area & kapasitas</div>
              </div>
              <div class="ms-auto text-muted"><i class="bi bi-chevron-right"></i></div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-xl-4">
        <a href="/admin/kendaraan_index.php" class="text-decoration-none text-dark">
          <div class="card card-soft menu-card">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="icon-pill" style="background: rgba(13,202,240,.14);">
                <i class="bi bi-car-front-fill fs-5 text-info"></i>
              </div>
              <div>
                <div class="fw-semibold">Kendaraan</div>
                <div class="text-muted small">Data kendaraan parkir</div>
              </div>
              <div class="ms-auto text-muted"><i class="bi bi-chevron-right"></i></div>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-6 col-xl-4">
        <a href="/admin/log_aktivitas.php" class="text-decoration-none text-dark">
          <div class="card card-soft menu-card">
            <div class="card-body d-flex gap-3 align-items-center">
              <div class="icon-pill" style="background: rgba(108,117,125,.14);">
                <i class="bi bi-journal-text fs-5 text-secondary"></i>
              </div>
              <div>
                <div class="fw-semibold">Log Aktivitas</div>
                <div class="text-muted small">Riwayat aktivitas sistem</div>
              </div>
              <div class="ms-auto text-muted"><i class="bi bi-chevron-right"></i></div>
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
