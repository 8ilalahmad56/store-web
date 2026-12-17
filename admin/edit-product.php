
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    setFlash('danger', 'Invalid product ID.');
    header('Location: http://localhost:8000/admin/dashboard.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, product_name, category_id, price, description
     FROM products
     WHERE id = :id
     LIMIT 1'
);
$stmt->execute([':id' => $id]);

$product = $stmt->fetch();

if (!$product) {
    setFlash('danger', 'Product not found.');
    header('Location: http://localhost:8000/admin/dashboard.php');
    exit;
}

$categories = $pdo->query(
    'SELECT id, category_name FROM categories ORDER BY id ASC'
)->fetchAll();

$flash = getFlash();
$csrf = getCsrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product | Shafi Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold text-warning"
       href="http://localhost:8000/admin/dashboard.php">
      Shafi Admin
    </a>

    <a href="http://localhost:8000/admin/dashboard.php"
       class="btn btn-outline-light btn-sm">
      Back to Dashboard
    </a>
  </div>
</nav>

<div class="container pb-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
          <?= htmlspecialchars($flash['message']) ?>
        </div>
      <?php endif; ?>

      <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
          <h5 class="fw-bold mb-0">Edit Product</h5>
        </div>

        <div class="card-body p-4">

          <form action="http://localhost:8000/actions/update-product.php"
                method="POST"
                enctype="multipart/form-data">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($csrf) ?>">

            <input type="hidden"
                   name="id"
                   value="<?= (int)$product['id'] ?>">

            <div class="mb-3">
              <label class="form-label fw-semibold">Product Name</label>
              <input type="text"
                     name="product_name"
                     class="form-control"
                     maxlength="180"
                     value="<?= htmlspecialchars($product['product_name']) ?>"
                     required>
            </div>

            <div class="row g-3 mb-3">

              <div class="col-md-6">
                <label class="form-label fw-semibold">Product Category</label>

                <select name="category_id" class="form-select" required>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>"
                      <?= ((int)$cat['id'] === (int)$product['category_id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($cat['category_name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Price (Rs.)</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       step="0.01"
                       min="0"
                       value="<?= htmlspecialchars((string)$product['price']) ?>"
                       required>
              </div>

            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Product Description</label>
              <textarea name="description"
                        class="form-control"
                        rows="4"
                        required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold d-block">Current Image</label>

              <img
                src="http://localhost:8000/api/image.php?id=<?= (int)$product['id'] ?>"
                alt="<?= htmlspecialchars($product['product_name']) ?>"
                class="rounded border object-fit-cover"
                width="150"
                height="110">
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Replace Image (Optional, Max 3 MB)</label>

             <input type="file"
       name="product_image"
       class="form-control"
       accept="image/jpeg,image/png,image/webp,image/gif">
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-semibold py-2">
              <i class="bi bi-check-circle me-2"></i>
              Update Product
            </button>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
