<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('danger', 'Invalid security token.');
    header('Location: /admin/dashboard.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'Invalid product ID.');
    header('Location: /admin/dashboard.php');
    exit;
}

// Deletes the row and its associated LONGBLOB image_data automatically
$stmt = $pdo->prepare('DELETE FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);

setFlash('success', 'Product and its image were deleted.');
header('Location: /admin/dashboard.php');
exit;
