<?php
session_start();
$lastUser = $_COOKIE['last_username'] ?? '';
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-3 text-center">Login</h4>

            <?php if($msg): ?>
              <div class="alert alert-danger py-2"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>

            <form method="post" action="authenticate.php" autocomplete="off">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required value="<?= htmlspecialchars($lastUser) ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
              </div>
              <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember_username" id="remember_username" checked>
                <label class="form-check-label" for="remember_username">
                  Ingat username di cookie
                </label>
              </div>
              <button class="btn btn-primary w-100">Masuk</button>
            </form>
          </div>
        </div>
        <p class="text-center mt-3 text-muted small">Form akan selalu muncul saat datang kembali.</p>
      </div>
    </div>
  </div>
</body>
</html>
