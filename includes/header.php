<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Shafi Plywood & Hardware';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-warning" href="/api/index.php#home">
        <i class="bi bi-tools me-2"></i>Shafi Plywood &amp; Hardware
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link" href="/api/index.php#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/api/index.php#categories">Categories</a></li>
          <li class="nav-item"><a class="nav-link" href="/api/index.php#products">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="/api/index.php#about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="/api/index.php#contact">Contact Us</a></li>
          <li class="nav-item ms-lg-2">
           <a class="btn btn-warning btn-sm fw-semibold text-dark px-3" href="/api/login.php">
              <i class="bi bi-shield-lock me-1"></i>Admin Login
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
