<?php
require_once __DIR__ . "/../../app/middleware.php";
require_once __DIR__ . "/../../app/log.php"; // ✅ untuk log aktivitas
$u = require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect("/admin/kendaraan_index.php");

try {
  // Optional: cegah hapus jika masih ada transaksi aktif
  $cek = $pdo->prepare("SELECT 1 FROM tb_transaksi WHERE id_kendaraan = :id AND status='masuk' AND waktu_keluar IS NULL LIMIT 1");
  $cek->execute(['id' => $id]);
  if ($cek->fetchColumn()) {
    // kalau mau, bisa redirect dengan pesan (pakai session flash)
    redirect("/admin/kendaraan_index.php");
  }

  $del = $pdo->prepare("DELETE FROM tb_kendaraan WHERE id_kendaraan = :id");
  $del->execute(['id' => $id]);
} catch (Throwable $e) {
  // optional: abaikan / tampilkan pesan via session
}

redirect("/admin/kendaraan_index.php");
