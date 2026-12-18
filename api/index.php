<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/db.php';
$pageTitle = 'Shafi Plywood & Hardware | Quality Hardware Products';

// Fetch all categories
$categories = $pdo->query('SELECT id, category_name FROM categories ORDER BY id ASC')->fetchAll();

// Fetch initial live products from Neon PostgreSQL
$products = $pdo->query(
    'SELECT p.id, p.product_name, p.price, p.description, p.category_id,
            p.image_type, c.category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC'
)->fetchAll();

$whatsappNumber = '923024315152'; // Store WhatsApp number (no + or spaces)
require_once dirname(__DIR__) . '/includes/header.php';
?>

<!-- Hero Section -->
<section id="home" class="bg-dark text-white py-5 border-bottom border-warning border-4">
  <div class="container py-5">
    <div class="row align-items-center g-4">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark text-uppercase fw-semibold mb-3 px-3 py-2">
          Trusted Hardware Store
        </span>
        <h1 class="display-4 fw-bold mb-3">Quality Hardware Products for Every Home</h1>
        <p class="lead text-secondary mb-4">
          Explore our curated range of durable door handles, locks, cabinet fittings,
          screwdrivers, and plywood hardware—built for strength, style, and everyday reliability.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="#products" class="btn btn-warning btn-lg text-dark fw-semibold px-4">
            <i class="bi bi-bag-check me-2"></i>Shop Products
          </a>
          <a href="#contact" class="btn btn-outline-light btn-lg px-4">
            <i class="bi bi-whatsapp me-2"></i>Contact Store
          </a>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <div class="bg-secondary bg-opacity-25 rounded-4 p-4 border border-secondary">
          <i class="bi bi-hammer display-1 text-warning mb-3 d-block"></i>
          <h4 class="fw-bold mb-1">Shafi Plywood &amp; Hardware</h4>
          <p class="text-secondary small mb-0">Serving homeowners, carpenters &amp; contractors</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-5 bg-white border-bottom">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold text-dark">Product Categories</h2>
      <p class="text-muted mb-0">Browse our hardware range by category</p>
    </div>
    <div class="row g-3 justify-content-center">
      <div class="col-6 col-md-4 col-lg-3">
        <button type="button" class="btn btn-dark w-100 h-100 py-3 fw-semibold category-btn active" data-category="">
          <i class="bi bi-grid-fill me-2 text-warning"></i>All Products
        </button>
      </div>
      <?php foreach ($categories as $cat): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <button type="button" class="btn btn-outline-dark w-100 h-100 py-3 fw-semibold category-btn"
                  data-category="<?= (int)$cat['id'] ?>">
            <i class="bi bi-tag me-2 text-warning"></i><?= htmlspecialchars($cat['category_name']) ?>
          </button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Products Section -->
<section id="products" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-end g-3 mb-4">
      <div class="col-md-5">
        <h2 class="fw-bold mb-1">Our Products</h2>
        <p class="text-muted mb-0">Live catalog synced directly with our store inventory</p>
      </div>
      <div class="col-md-4">
        <label for="searchInput" class="form-label small fw-semibold text-muted">Search Products</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
          <input type="text" id="searchInput" class="form-control" placeholder="Search by name or description...">
        </div>
      </div>
      <div class="col-md-3">
        <label for="categoryFilter" class="form-label small fw-semibold text-muted">Filter Category</label>
        <select id="categoryFilter" class="form-select">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Live Product Grid -->
    <div id="productsGrid" class="row g-4" data-whatsapp="<?= htmlspecialchars($whatsappNumber) ?>">
      <?php if (empty($products)): ?>
        <div class="col-12">
          <div class="alert alert-secondary text-center py-5 mb-0">
            <i class="bi bi-box-seam display-5 d-block mb-2 text-muted"></i>
            <h5 class="fw-bold">No products available right now</h5>
            <p class="text-muted mb-0">Check back soon or contact our store directly for stock inquiries.</p>
          </div>
        </div>
      <?php else: ?>
        <?php foreach ($products as $p):
          $waText = rawurlencode("Hello Shafi Plywood & Hardware, I am interested in: {$p['product_name']} (Rs. " . number_format((float)$p['price'], 2) . ").");
        ?>
          <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
              <div class="ratio ratio-4x3 bg-secondary bg-opacity-10 border-bottom">
                <img src="/api/image.php?id=<?= (int)$p['id'] ?>"
                     class="card-img-top object-fit-cover"
                     alt="<?= htmlspecialchars($p['product_name']) ?>"
                     loading="lazy">
              </div>
              <div class="card-body d-flex flex-column">
                <div class="mb-2">
                  <span class="badge bg-warning text-dark"><?= htmlspecialchars($p['category_name']) ?></span>
                </div>
                <h5 class="card-title fw-bold mb-1"><?= htmlspecialchars($p['product_name']) ?></h5>
                <p class="fw-bold text-dark fs-5 mb-2">Rs. <?= number_format((float)$p['price'], 2) ?></p>
                <p class="card-text text-muted small flex-grow-1">
                  <?= htmlspecialchars($p['description']) ?>
                </p>
                <a href="https://wa.me/<?= htmlspecialchars($whatsappNumber) ?>?text=<?= $waText ?>"
                   target="_blank" rel="noopener noreferrer"
                   class="btn btn-success btn-sm w-100 fw-semibold mt-2">
                  <i class="bi bi-whatsapp me-1"></i>Contact for Price / WhatsApp
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- About Us Section -->
<section id="about" class="py-5 bg-white border-top border-bottom">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h2 class="fw-bold mb-3">About Shafi Plywood &amp; Hardware</h2>
        <p class="text-muted">
          At <strong>Shafi Plywood &amp; Hardware</strong>, we believe great craftsmanship starts with reliable materials.
          For years, we have supplied homeowners, interior designers, and carpenters with sturdy hardware
          engineered for daily durability and clean aesthetics.
        </p>
        <p class="text-muted mb-0">
          From solid door handles and high-security locks to cabinet fittings and precision screwdrivers,
          every item in our inventory is selected to deliver lasting value.
        </p>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6">
            <div class="p-4 bg-light rounded-3 border text-center h-100">
              <i class="bi bi-patch-check-fill text-warning fs-2 mb-2 d-block"></i>
              <h6 class="fw-bold mb-1">Quality Assured</h6>
              <p class="small text-muted mb-0">Handpicked durable hardware</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 bg-light rounded-3 border text-center h-100">
              <i class="bi bi-tags-fill text-warning fs-2 mb-2 d-block"></i>
              <h6 class="fw-bold mb-1">Honest Pricing</h6>
              <p class="small text-muted mb-0">Fair retail &amp; bulk rates</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 bg-light rounded-3 border text-center h-100">
              <i class="bi bi-layers-fill text-warning fs-2 mb-2 d-block"></i>
              <h6 class="fw-bold mb-1">Wide Variety</h6>
              <p class="small text-muted mb-0">7 core hardware categories</p>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 bg-light rounded-3 border text-center h-100">
              <i class="bi bi-headset text-warning fs-2 mb-2 d-block"></i>
              <h6 class="fw-bold mb-1">Expert Guidance</h6>
              <p class="small text-muted mb-0">Friendly in-store support</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">Contact Us</h2>
      <p class="text-muted mb-0">Visit our store or reach out on WhatsApp for orders and availability</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
              <div class="col-md-7">
                <h4 class="fw-bold mb-3">Shafi Plywood &amp; Hardware</h4>
                <p class="mb-2">
                  <i class="bi bi-telephone-fill text-warning me-2"></i>
                  <strong>Phone:</strong> <a href="tel:03024315152" class="text-decoration-none text-dark">03024315152</a>
                </p>
                <p class="mb-2">
                  <i class="bi bi-geo-alt-fill text-warning me-2"></i>
                  <strong>Address:</strong> Khawaja Market, Awan Town, Lahore
                </p>
                <p class="mb-0">
                  <i class="bi bi-clock-fill text-warning me-2"></i>
                  <strong>Hours:</strong> Monday – Saturday, 9:00 AM – 8:00 PM
                </p>
              </div>
              <div class="col-md-5 text-md-end">
                <a href="https://wa.me/<?= htmlspecialchars($whatsappNumber) ?>" target="_blank" rel="noopener noreferrer"
                   class="btn btn-success btn-lg w-100 fw-semibold">
                  <i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
require_once dirname(__DIR__) . '/includes/footer.php';
?>
