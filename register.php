<?php
require __DIR__ . '/config_mysqli.php';
require __DIR__ . '/csrf.php';

// หากล็อกอินอยู่แล้ว ส่งไปหน้าหลัก
if (!empty($_SESSION['user_id'])) {
  header('Location: dashboard.php'); exit;
}

// ดึงข้อความ flash (ถ้ามี) แล้วลบออก
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>สมัครสมาชิก</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-sm">
          <div class="card-body p-4 p-md-5">
            <h1 class="h4 text-center mb-3">register</h1>
            <p class="text-center text-muted mb-4">create new account</p>

            <?php if ($flash): ?>
              <div class="alert alert-warning py-2" role="alert">
                <?php echo htmlspecialchars($flash); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="register_process.php" novalidate>
              <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

              <div class="mb-3">
                <label for="email" class="form-label">email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
              </div>

              <div class="mb-3">
                <label for="display_name" class="form-label">username</label>
                <input type="text" class="form-control" id="display_name" name="display_name" placeholder="xxx">
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">password</label>
                <input type="password" class="form-control" id="password" name="password" required minlength="6">
                <div class="form-text">at least 6 characters</div>
              </div>

              <div class="mb-4">
                <label for="confirm_password" class="form-label">re-enter password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">create account</button>
                <a class="btn btn-outline-secondary" href="login.php">login</a>
              </div>
            </form>
          </div>
        </div>
        <p class="text-center text-muted small mt-3 mb-0">already have an account? <a href="login.php">login here</a></p>
      </div>
    </div>
  </div>
</body>
</html>