<?php
require_once __DIR__ . "/../../app/middleware.php";
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid");

$stmt = $pdo->prepare("SELECT * FROM tb_user WHERE id_user = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();
if (!$user) die("User tidak ditemukan");

$error = "";
$allowed_roles = ['admin','petugas','owner'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama_lengkap'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $role = $_POST['role'] ?? $user['role'];
  $status = (int)($_POST['status_aktif'] ?? $user['status_aktif']);
  $newpass = $_POST['new_password'] ?? '';

  if (!in_array($role, $allowed_roles, true)) $role = $user['role'];

  if ($nama === '' || $username === '') {
    $error = "Nama & username wajib diisi.";
  } else {
    try {
      if ($newpass !== '') {
        $hash = password_hash($newpass, PASSWORD_BCRYPT);
        $sql = "UPDATE tb_user SET nama_lengkap=:n, username=:u, role=:r, status_aktif=:s, password=:p WHERE id_user=:id";
        $params = ['n'=>$nama,'u'=>$username,'r'=>$role,'s'=>$status,'p'=>$hash,'id'=>$id];
      } else {
        $sql = "UPDATE tb_user SET nama_lengkap=:n, username=:u, role=:r, status_aktif=:s WHERE id_user=:id";
        $params = ['n'=>$nama,'u'=>$username,'r'=>$role,'s'=>$status,'id'=>$id];
      }

      $up = $pdo->prepare($sql);
      $up->execute($params);

      redirect("/admin/user_index.php");
    } catch (Throwable $e) {
      $error = "Gagal update: " . $e->getMessage();
    }
  }
}
?>
<h2>Edit User</h2>
<p><a href="/public/admin/users_index.php">Kembali</a></p>

<?php if ($error): ?>
  <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
  <label>Nama Lengkap</label><br>
  <input name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required><br><br>

  <label>Username</label><br>
  <input name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

  <label>Role</label><br>
  <select name="role" required>
    <?php foreach (['admin','petugas','owner'] as $r): ?>
      <option value="<?= $r ?>" <?= ($user['role']===$r?'selected':'') ?>><?= $r ?></option>
    <?php endforeach; ?>
  </select><br><br>

  <label>Status</label><br>
  <select name="status_aktif">
    <option value="1" <?= ((int)$user['status_aktif']===1?'selected':'') ?>>Aktif</option>
    <option value="0" <?= ((int)$user['status_aktif']===0?'selected':'') ?>>Nonaktif</option>
  </select><br><br>

  <label>Password Baru (kosongkan jika tidak diganti)</label><br>
  <input type="password" name="new_password"><br><br>

  <button type="submit">Update</button>
</form>
