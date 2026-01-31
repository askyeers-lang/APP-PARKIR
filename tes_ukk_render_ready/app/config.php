<?php
// app/config.php
declare(strict_types=1);

session_start();

// =========================
// Konfigurasi Database (Lokal & Hosting)
// =========================
// Untuk hosting (Render/Cloud), set ENV berikut:
//   DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT
// Default di bawah tetap jalan untuk lokal.

$DB_HOST = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'tes_ukk';
$DB_USER = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root';
$DB_PASS = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '';
$DB_PORT = (int)($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306);

try {
  $pdo = new PDO(
    "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (Throwable $e) {
  // Jangan tampilkan detail sensitif di production
  http_response_code(500);
  die('Koneksi DB gagal.');
}

function redirect(string $path): never {
  header("Location: {$path}");
  exit;
}
