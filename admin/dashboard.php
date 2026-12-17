<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$totalProducts   = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$products = $pdo->query(
    'SELECT p.id, p.product_name, p.price, p.description, p.created_at, c.category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC'
)->fetchAll();

$recentProducts = array_slice($products, 0, 5);
$flash = getFlash();
$csrf  = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Shafi Plywood &amp; Hardware</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container-fluid px-lg-4">
      <a class="navbar-brand fw-bold text-warning" href="/admin/dashboard.php">
        <i class="bi bi-speedometer2 me-2"></i>Shafi Admin
      </a>
      <div class="d-flex align-items-center gap-2">
        
        <a href="http://localhost:8000/api/index.php" target="_blank" class="btn btn-outline-light btn-sm">
  <i class="bi bi-box-arrow-up-right me-1"></i>View Store
</a>
        <a href="/admin/add-product.php" class="btn btn-warning btn-sm text-dark fw-semibold">
          <i class="bi bi-plus-lg me-1"></i>Add Product
        </a>
        <a href="/actions/logout.php" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
      </div>
    </div>
  </nav>

  <main class="container-fluid px-lg-4 py-4">
    <?php if ($flash): ?>
      <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small text-uppercase fw-semibold mb-1">Total Products</p>
              <h2 class="fw-bold mb-0"><?= $totalProducts ?></h2>
            </div>
            <i class="bi bi-box-seam display-6 text-warning"></i>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small text-uppercase fw-semibold mb-1">Total Categories</p>
              <h2 class="fw-bold mb-0"><?= $totalCategories ?></h2>
            </div>
            <i class="bi bi-tags display-6 text-dark"></i>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small text-uppercase fw-semibold mb-1">Recently Added</p>
              <h2 class="fw-bold mb-0"><?= count($recentProducts) ?></h2>
            </div>
            <i class="bi bi-clock-history display-6 text-success"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Manage Products Table -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Manage Products</h5>
        <a href="/admin/add-product.php" class="btn btn-dark btn-sm">
          <i class="bi bi-plus-circle me-1"></i>Add New Product
        </a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Image</th>
              <th>Product Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Description</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($products)): ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                  No products yet. Click <strong>Add New Product</strong> to populate your store.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td>
                    <img src="/image.php?id=<?= (int)$p['id'] ?>"
                         alt="<?= htmlspecialchars($p['product_name']) ?>"
                         class="rounded border object-fit-cover"
                         width="64" height="48">
                  </td>
                  <td class="fw-semibold"><?= htmlspecialchars($p['product_name']) ?></td>
                  <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($p['category_name']) ?></span></td>
                  <td class="fw-semibold">Rs. <?= number_format((float)$p['price'], 2) ?></td>
                  <td class="small text-muted">
                    <?= htmlspecialchars(mb_strimwidth($p['description'], 0, 70, '...')) ?>
                  </td>
                  <td class="text-end text-nowrap">
                    <a href="/admin/edit-product.php?id=<?= (int)$p['id'] ?>" class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="/actions/delete-product.php" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this product and its image permanently?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash"></i> Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
