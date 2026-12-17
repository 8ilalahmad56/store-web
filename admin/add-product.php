
<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$categories = $pdo->query('SELECT id, category_name FROM categories ORDER BY id ASC')->fetchAll();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product | Shafi Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand fw-bold text-warning" href="http://localhost:8000/admin/dashboard.php">Shafi Admin</a>
      <a href="http://localhost:8000/admin/dashboard.php" class="btn btn-outline-light btn-sm">Back to Dashboard</a>
    </div>
  </nav>

  <div class="container pb-5">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <?php if ($flash): ?>
          <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Add New Product</h5>
          </div>
          <div class="card-body p-4">
            <form action="http://localhost:8000/actions/save-product.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken()) ?>">

              <div class="mb-3">
                <label class="form-label fw-semibold">Product Name</label>
                <input type="text" name="product_name" class="form-control" maxlength="180" required>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Product Category</label>
                  <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold">Price (Rs.)</label>
                  <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Product Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
              </div>

              <div class="mb-4">
                <label class="form-label fw-semibold">Product Image (JPG, PNG, WebP, GIF — max 3 MB)</label>
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" required>
              </div>

              <button type="submit" class="btn btn-dark w-100 fw-semibold py-2">Save Product</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
