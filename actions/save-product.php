<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('danger', 'Invalid request.');
    header('Location: /admin/add-product.php');
    exit;
}

$name       = trim((string)($_POST['product_name'] ?? ''));
$categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$price      = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
$desc       = trim((string)($_POST['description'] ?? ''));

if ($name === '' || !$categoryId || $price === false || $price < 0 || $desc === '') {
    setFlash('warning', 'Please fill in all required product fields correctly.');
    header('Location: /admin/add-product.php');
    exit;
}

if (empty($_FILES['image'])) {
    setFlash('warning', 'Please upload a product image.');
    header('Location: /admin/add-product.php');
    exit;
}

$img = validateUploadedImage($_FILES['image']);
if (!$img['ok']) {
    setFlash('danger', $img['error']);
    header('Location: /admin/add-product.php');
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO products (product_name, category_id, price, description, image_data, image_type)
     VALUES (:name, :cat, :price, :desc, decode(:img, 'base64'), :type)"
);
$stmt->bindValue(':name', $name);
$stmt->bindValue(':cat', $categoryId, PDO::PARAM_INT);
$stmt->bindValue(':price', number_format($price, 2, '.', ''));
$stmt->bindValue(':desc', $desc);
$stmt->bindValue(':img', base64_encode($img['data']));
$stmt->bindValue(':type', $img['type']);
$stmt->execute();

setFlash('success', 'Product added successfully.');
header('Location: /admin/dashboard.php');
exit;
