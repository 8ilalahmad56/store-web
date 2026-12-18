<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/auth.php';

if (isAdminLoggedIn()) {
    header('Location: /admin/dashboard.php');
    exit;
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Shafi Plywood &amp; Hardware</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-7 col-lg-5">
        <div class="text-center mb-4">
          <a href="/api/index.php" class="text-decoration-none text-dark">
            <h4 class="fw-bold mb-1"><i class="bi bi-tools text-warning me-2"></i>Shafi Plywood &amp; Hardware</h4>
          </a>
          <p class="text-muted small mb-0">Administrator Sign In</p>
        </div>
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4 p-md-5">
            <?php if ($flash): ?>
              <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php endif; ?>
            <form action="/actions/login.php" method="POST">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">
              <div class="mb-3">
                <label for="identifier" class="form-label fw-semibold">Username or Email</label>
                <input type="text" id="identifier" name="identifier" class="form-control" required autofocus>
              </div>
              <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-dark w-100 fw-semibold py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login
              </button>
            </form>
          </div>
          <div class="card-footer bg-white text-center py-3">
            <a href="/api/index.php" class="small text-decoration-none text-muted">
              <i class="bi bi-arrow-left me-1"></i>Back to Storefront
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
