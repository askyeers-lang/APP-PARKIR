<?php
require_once __DIR__ . "/../../app/middleware.php";

$u = require_any_role(['petugas','admin']);

$areas = $pdo->query("SELECT id_area, nama_area, kapasitas, terisi FROM tb_area_parkir ORDER BY nama_area ASC")
             ->fetchAll(PDO::FETCH_ASSOC);

$id_area = (int)($_GET['id_area'] ?? 0);
if ($id_area <= 0 && $areas) $id_area = (int)$areas[0]['id_area'];

$areaAktif = null;
foreach ($areas as $a) {
  if ((int)$a['id_area'] === $id_area) { $areaAktif = $a; break; }
}

$slotG1 = $slotG2 = [];
$kosong1 = $terisi1 = $kosong2 = $terisi2 = 0;

if ($id_area > 0) {
  $st = $pdo->prepare("
    SELECT nomor_slot, status, gerbang, posisi
    FROM tb_slot_parkir
    WHERE id_area=?
    ORDER BY gerbang ASC, nomor_slot ASC
  ");
  $st->execute([$id_area]);
  $all = $st->fetchAll(PDO::FETCH_ASSOC);

  foreach ($all as $s) {
    $g = (int)($s['gerbang'] ?? 1);
    $isTerisi = (($s['status'] ?? 'kosong') === 'terisi');

    if ($g === 2 || (($s['posisi'] ?? '') === 'kanan')) {
      $slotG2[] = $s;
      if ($isTerisi) $terisi2++; else $kosong2++;
    } else {
      $slotG1[] = $s;
      if ($isTerisi) $terisi1++; else $kosong1++;
    }
  }
}

$kapasitas = (int)($areaAktif['kapasitas'] ?? 0);
$terisi    = (int)($areaAktif['terisi'] ?? 0);
$sisa      = max(0, $kapasitas - $terisi);
$areaTitle = $areaAktif ? $areaAktif['nama_area'] : 'Denah Parkir';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Denah Parkir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root{
      --bg: #0b1020;
      --panel: rgba(255,255,255,.06);
      --stroke: rgba(255,255,255,.12);
      --text: rgba(255,255,255,.92);
      --muted: rgba(255,255,255,.68);
      --good: #22c55e;
      --bad: #ef4444;
      --warn: #f59e0b;
      --shadow: 0 18px 60px rgba(0,0,0,.35);
      --radius: 18px;
    }

    body{
      background:
        radial-gradient(1200px 600px at 20% -10%, rgba(99,102,241,.35), transparent 60%),
        radial-gradient(900px 500px at 90% 20%, rgba(34,197,94,.18), transparent 60%),
        radial-gradient(1000px 600px at 40% 120%, rgba(236,72,153,.20), transparent 55%),
        var(--bg);
      color: var(--text);
    }

    .shell{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.05);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow:hidden;
    }

    .shell-head{
      padding: 18px;
      background: linear-gradient(135deg, rgba(99,102,241,.28), rgba(34,197,94,.14));
      border-bottom: 1px solid var(--stroke);
    }

    .title{
      margin:0;
      font-weight: 900;
      letter-spacing: .2px;
      display:flex;
      gap:10px;
      align-items:center;
    }

    .subtitle{
      margin-top: 6px;
      font-size: 13px;
      color: var(--muted);
    }

    .btn-soft{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.06);
      color: var(--text);
      border-radius: 14px;
      padding: 10px 12px;
      font-weight: 800;
      transition: transform .15s ease, background .15s ease;
    }
    .btn-soft:hover{
      background: rgba(255,255,255,.10);
      transform: translateY(-1px);
      color: var(--text);
    }

    .select-modern{
      border: 1px solid var(--stroke) !important;
      background: rgba(255,255,255,.06) !important;
      color: var(--text) !important;
      border-radius: 14px !important;
      padding: 12px 12px !important;
    }
    .select-modern option{ color:#111827; }

    .stat{
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.06);
      border-radius: 16px;
      padding: 12px 12px;
    }
    .stat .k{ color: var(--muted); font-size: 12px; font-weight:800; }
    .stat .v{ font-weight: 950; font-size: 18px; margin-top:2px; }
    .stat.good .v{ color: var(--good); }
    .stat.bad  .v{ color: var(--bad); }
    .stat.warn .v{ color: var(--warn); }

    .chip{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding: 8px 12px;
      border-radius: 999px;
      border: 1px solid var(--stroke);
      background: rgba(255,255,255,.06);
      color: var(--text);
      font-weight: 800;
      font-size: 12px;
      white-space: nowrap;
    }
    .dot{ width:10px; height:10px; border-radius:999px; }

    .map{
      padding: 16px;
      background: rgba(255,255,255,.03);
    }

    .map-grid{
      display:grid;
      grid-template-columns: 1fr 1.05fr 1fr;
      gap: 16px;
      align-items: stretch;
      min-height: 560px;
    }

    .lane{
      border: 1px solid var(--stroke);
      background: rgba(0,0,0,.12);
      border-radius: 16px;
      padding: 12px;
      height: 100%;
    }

    .lane-head{
      display:flex;
      align-items:flex-start;
      justify-content:space-between;
      gap: 10px;
      margin-bottom: 10px;
    }

    .lane-head h6{
      margin:0;
      font-weight: 950;
      letter-spacing:.2px;
      display:flex;
      align-items:center;
      gap: 10px;
    }

    .lane-meta{
      display:flex;
      gap:8px;
      flex-wrap: wrap;
      justify-content:flex-end;
    }

    .badge-mini{
      font-size: 11px;
      font-weight: 900;
      padding: 6px 9px;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,.16);
      background: rgba(0,0,0,.18);
      color: var(--text);
    }

    .slot-list{
      display:grid;
      grid-template-columns: 1fr;
      gap: 10px;
      max-height: 485px;
      overflow:auto;
      padding-right: 4px;
    }
    .slot-list::-webkit-scrollbar{ width: 8px; }
    .slot-list::-webkit-scrollbar-thumb{
      background: rgba(255,255,255,.14);
      border-radius: 999px;
    }

    .slot-card{
      border: 1px solid rgba(255,255,255,.14);
      background: rgba(255,255,255,.06);
      border-radius: 14px;
      padding: 10px 12px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      transition: transform .15s ease, background .15s ease, border-color .15s ease;
    }
    .slot-card:hover{
      transform: translateY(-1px);
      background: rgba(255,255,255,.10);
      border-color: rgba(255,255,255,.22);
    }

    .slot-no{
      font-weight: 950;
      display:flex;
      align-items:center;
      gap:10px;
      letter-spacing:.2px;
    }

    .is-kosong{ border-color: rgba(34,197,94,.22); }
    .is-terisi{ border-color: rgba(239,68,68,.22); background: rgba(255,255,255,.045); }

    .is-kosong .dot{ background: var(--good); box-shadow: 0 0 0 6px rgba(34,197,94,.15); }
    .is-terisi .dot{ background: var(--bad);  box-shadow: 0 0 0 6px rgba(239,68,68,.15); }

    .center{
      border: 1px solid var(--stroke);
      background:
        radial-gradient(300px 240px at 50% 40%, rgba(99,102,241,.18), transparent 60%),
        rgba(0,0,0,.12);
      border-radius: 16px;
      display:flex;
      align-items:center;
      justify-content:center;
      text-align:center;
      padding: 20px;
      position: relative;
      overflow:hidden;
    }
    .center .big{
      font-weight: 950;
      font-size: 20px;
      letter-spacing: .8px;
      line-height: 1.05;
    }
    .center .small{
      color: var(--muted);
      font-weight: 800;
      font-size: 13px;
      margin-top: 8px;
    }

    @media (max-width: 992px){
      .map-grid{ grid-template-columns: 1fr; min-height: unset; }
      .slot-list{ max-height: 320px; }
    }
  </style>
</head>
<body>

<div class="container py-4" style="max-width: 1180px;">

  <div class="shell mb-3">
    <div class="shell-head">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
          <h4 class="title"><i class="bi bi-map"></i> Denah Parkir — <?= htmlspecialchars($areaTitle) ?></h4>
          <div class="subtitle">Gerbang 1 & Gerbang 2 = blok parkir (bukan pintu). Tanpa panah & tanpa fasilitas.</div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
          <a href="/petugas/dashboard.php" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Dashboard</a>
          <a href="/petugas/parkir_masuk.php" class="btn btn-soft"><i class="bi bi-box-arrow-in-right me-1"></i> Parkir Masuk</a>
          <a href="/petugas/parkir_keluar.php" class="btn btn-soft"><i class="bi bi-box-arrow-left me-1"></i> Parkir Keluar</a>
        </div>
      </div>
    </div>

    <div class="p-3 p-md-4">
      <div class="row g-3 align-items-end">
        <div class="col-lg-5">
          <label class="form-label mb-2" style="color:var(--muted); font-weight:900;">Pilih Area</label>
          <form method="get">
            <select class="form-select select-modern" name="id_area" onchange="this.form.submit()">
              <?php foreach ($areas as $a): ?>
                <option value="<?= (int)$a['id_area'] ?>" <?= ((int)$a['id_area'] === (int)$id_area) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($a['nama_area']) ?> (<?= (int)$a['terisi'] ?>/<?= (int)$a['kapasitas'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>

        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="stat warn">
                <div class="k"><i class="bi bi-grid-3x3-gap me-1"></i> Kapasitas</div>
                <div class="v"><?= (int)$kapasitas ?></div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="stat bad">
                <div class="k"><i class="bi bi-car-front-fill me-1"></i> Terisi</div>
                <div class="v"><?= (int)$terisi ?></div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="stat good">
                <div class="k"><i class="bi bi-check2-circle me-1"></i> Sisa</div>
                <div class="v"><?= (int)$sisa ?></div>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 flex-wrap mt-3">
            <span class="chip"><span class="dot" style="background:var(--good)"></span> KOSONG</span>
            <span class="chip"><span class="dot" style="background:var(--bad)"></span> TERISI</span>
            <span class="chip"><i class="bi bi-layers"></i> G1 & G2 = Blok Parkir</span>
          </div>
        </div>
      </div>
    </div>

    <div class="map">
      <?php if (!$slotG1 && !$slotG2): ?>
        <div class="alert alert-info mb-0">
          <i class="bi bi-info-circle me-1"></i>
          Slot belum dibuat / belum di-seed. Pastikan <b>tb_slot_parkir</b> sudah terisi.
        </div>
      <?php else: ?>

      <div class="map-grid">

        <!-- G1 -->
        <div class="lane">
          <div class="lane-head">
            <h6><i class="bi bi-collection"></i> Gerbang 1</h6>
            <div class="lane-meta">
              <span class="badge-mini">Kosong: <?= (int)$kosong1 ?></span>
              <span class="badge-mini">Terisi: <?= (int)$terisi1 ?></span>
            </div>
          </div>

          <div class="slot-list">
            <?php foreach ($slotG1 as $s):
              $isTerisi = (($s['status'] ?? 'kosong') === 'terisi');
              $cls = $isTerisi ? 'slot-card is-terisi' : 'slot-card is-kosong';
            ?>
              <div class="<?= $cls ?>">
                <div class="slot-no">
                  <span class="dot"></span>
                  No <?= (int)$s['nomor_slot'] ?>
                </div>
                <span class="badge-mini">G1</span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- CENTER -->
        <div class="center">
          <div>
            <div class="big">AREA<br>UTAMA</div>
            <div class="small">Status slot real-time dari database.</div>
            <div class="d-flex gap-2 justify-content-center flex-wrap mt-3">
              <span class="chip"><i class="bi bi-shield-check"></i> Live Status</span>
              <span class="chip"><i class="bi bi-lightning-charge"></i> Modern UI</span>
            </div>
          </div>
        </div>

        <!-- G2 -->
        <div class="lane">
          <div class="lane-head">
            <h6><i class="bi bi-collection-fill"></i> Gerbang 2</h6>
            <div class="lane-meta">
              <span class="badge-mini">Kosong: <?= (int)$kosong2 ?></span>
              <span class="badge-mini">Terisi: <?= (int)$terisi2 ?></span>
            </div>
          </div>

          <div class="slot-list">
            <?php foreach ($slotG2 as $s):
              $isTerisi = (($s['status'] ?? 'kosong') === 'terisi');
              $cls = $isTerisi ? 'slot-card is-terisi' : 'slot-card is-kosong';
            ?>
              <div class="<?= $cls ?>">
                <div class="slot-no">
                  <span class="dot"></span>
                  No <?= (int)$s['nomor_slot'] ?>
                </div>
                <span class="badge-mini">G2</span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

      </div>

      <?php endif; ?>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
