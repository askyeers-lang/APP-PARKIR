<?php
require_once __DIR__ . "/../app/auth.php";
require_once __DIR__ . "/../app/middleware.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  $u = attempt_login($pdo, $username, $password);

  if ($u) {
    redirect_by_role($u['role']);
  } else {
    $error = "Login gagal. Cek username/password atau akun nonaktif.";
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background: radial-gradient(1000px 600px at 10% 10%, rgba(13,110,253,.25), transparent),
                  radial-gradient(900px 500px at 90% 30%, rgba(25,135,84,.18), transparent),
                  #0b1220;
    }
    .card-glass {
      border: 1px solid rgba(255,255,255,.12);
      background: rgba(255,255,255,.06);
      backdrop-filter: blur(10px);
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,.35);
    }
    .text-soft { color: rgba(255,255,255,.72); }
    .form-control, .input-group-text {
      border: 1px solid rgba(255,255,255,.12) !important;
      background: rgba(255,255,255,.06) !important;
      color: #fff !important;
    }
    .form-control::placeholder { color: rgba(255,255,255,.45); }
    .form-control:focus { box-shadow: 0 0 0 .2rem rgba(13,110,253,.25); }
    .brand-badge {
      width: 52px; height: 52px;
      border-radius: 16px;
      display:flex; align-items:center; justify-content:center;
      background: rgba(13,110,253,.18);
      border: 1px solid rgba(255,255,255,.12);
    }

    /* Loading button */
    .btn-loading .btn-text { display:none; }
    .btn-loading .btn-spinner { display:inline-flex !important; }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">

        <div class="card card-glass text-white p-4">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div class="brand-badge">
              <i class="bi bi-shield-lock-fill fs-4 text-primary"></i>
            </div>
            <div>
              <h4 class="mb-0 fw-bold">Login</h4>
              <div class="text-soft small">Silakan masuk untuk melanjutkan</div>
            </div>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger py-2 small mb-3" role="alert">
              <i class="bi bi-exclamation-triangle me-1"></i>
              <?= htmlspecialchars($error) ?>
            </div>
          <?php endif; ?>

          <form method="post" autocomplete="off" id="loginForm">
            <div class="mb-3">
              <label class="form-label text-soft">Username</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input
                  type="text"
                  name="username"
                  class="form-control"
                  placeholder="Masukkan username"
                  required
                  autofocus
                >
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label text-soft">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-key"></i></span>
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control"
                  placeholder="Masukkan password"
                  required
                >
                <button class="btn btn-outline-light" type="button" id="togglePass" title="Lihat/Sembunyikan">
                  <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
              </div>
            </div>

            <button class="btn btn-primary w-100 fw-semibold py-2" type="submit" id="btnLogin">
              <span class="btn-text">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
              </span>

              <!-- Spinner (hidden default) -->
              <span class="btn-spinner d-none align-items-center justify-content-center gap-2">
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span>Memproses...</span>
              </span>
            </button>

            <div class="text-center text-soft small mt-3">
              © <?= date('Y') ?> Sistem Parkir
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // show/hide password
    const toggle = document.getElementById('togglePass');
    const pass = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    toggle.addEventListener('click', () => {
      const isPwd = pass.getAttribute('type') === 'password';
      pass.setAttribute('type', isPwd ? 'text' : 'password');
      icon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    // loading saat submit: cukup disable tombol submit (JANGAN disable input)
    const form = document.getElementById('loginForm');
    const btn = document.getElementById('btnLogin');

    form.addEventListener('submit', () => {
      btn.classList.add('btn-loading');
      btn.disabled = true;
    });
  </script>
</body>
</html>
