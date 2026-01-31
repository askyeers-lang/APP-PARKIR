<?php
require_once __DIR__ . "/../../app/middleware.php";
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid");

// (opsional) jangan hapus diri sendiri
if (isset($_SESSION['user']) && (int)$_SESSION['user']['id_user'] === $id) {
  die("Tidak boleh menghapus akun sendiri.");
}

$stmt = $pdo->prepare("DELETE FROM tb_user WHERE id_user = :id");
$stmt->execute(['id' => $id]);

redirect("/admin/user_index.php");
