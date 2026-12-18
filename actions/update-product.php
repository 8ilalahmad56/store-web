<?php


require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Admin authentication
requireAdmin();

// Only POST requests allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/dashboard.php');
    exit;
}

// CSRF validation
$csrfToken = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['csrf_token'] ?? '';

if (
    !is_string($csrfToken) ||
    !is_string($sessionToken) ||
    $sessionToken === '' ||
    !hash_equals($sessionToken, $csrfToken)
) {
    exit('Invalid security token. Please go back and try again.');
}

try {
    // Get form data
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $productName = trim($_POST['product_name'] ?? '');
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate required fields
    if (!$id || $id <= 0) {
        throw new Exception('Invalid product ID.');
    }

    if ($productName === '' || strlen($productName) > 180) {
        throw new Exception('Product name is required and must be under 180 characters.');
    }

    if (!$categoryId || $categoryId <= 0) {
        throw new Exception('Please select a valid category.');
    }

    if ($price === '' || !is_numeric($price) || (float)$price < 0) {
        throw new Exception('Please enter a valid price.');
    }

    if ($description === '') {
        throw new Exception('Description is required.');
    }

    // Check whether product exists
    $checkProduct = $pdo->prepare(
        'SELECT id FROM products WHERE id = :id'
    );
    $checkProduct->execute(['id' => $id]);

    if (!$checkProduct->fetch()) {
        throw new Exception('Product not found.');
    }

    // Check whether category exists
    $checkCategory = $pdo->prepare(
        'SELECT id FROM categories WHERE id = :category_id'
    );
    $checkCategory->execute(['category_id' => $categoryId]);

    if (!$checkCategory->fetch()) {
        throw new Exception('Selected category does not exist.');
    }

    // Check optional uploaded image
    $imageUploaded = isset($_FILES['product_image']) &&
        $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($imageUploaded) {
        if ($_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Image upload failed.');
        }

        // Maximum image size: 3 MB
        if ($_FILES['product_image']['size'] > 3 * 1024 * 1024) {
            throw new Exception('Image must be smaller than 3 MB.');
        }

        // Validate actual image MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $imageType = $finfo->file($_FILES['product_image']['tmp_name']);

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif'
        ];

        if (!in_array($imageType, $allowedTypes, true)) {
            throw new Exception('Only JPG, PNG, WEBP and GIF images are allowed.');
        }

        $imageData = file_get_contents($_FILES['product_image']['tmp_name']);

        if ($imageData === false) {
            throw new Exception('Unable to read uploaded image.');
        }

        // Update product WITH new image
        $sql = "UPDATE products SET
                    product_name = :product_name,
                    category_id = :category_id,
                    price = :price,
                    description = :description,
                    image_data = decode(:image_data, 'base64'),
                    image_type = :image_type
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':product_name', $productName);
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':price', $price);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':image_data', base64_encode($imageData));
        $stmt->bindValue(':image_type', $imageType);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    } else {
        // Update product WITHOUT changing existing image
        $sql = 'UPDATE products SET
                    product_name = :product_name,
                    category_id = :category_id,
                    price = :price,
                    description = :description
                WHERE id = :id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'product_name' => $productName,
            'category_id' => $categoryId,
            'price' => $price,
            'description' => $description,
            'id' => $id
        ]);
    }

    if ($imageUploaded) {
        $stmt->execute();
    }

    setFlash('success', 'Product updated successfully.');
    header('Location: /admin/dashboard.php');
    exit;

} catch (Throwable $e) {
    error_log('Product update error: ' . $e->getMessage());

    http_response_code(400);
    echo 'Error updating product: ' .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
