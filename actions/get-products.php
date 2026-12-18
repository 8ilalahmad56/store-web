<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$search     = trim((string)($_GET['search'] ?? ''));
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);

$sql = 'SELECT p.id, p.product_name, p.price, p.description, p.category_id, c.category_name
        FROM products p
        INNER JOIN categories c ON c.id = p.category_id
        WHERE 1=1';
$params = [];

if ($categoryId) {
    $sql .= ' AND p.category_id = :category_id';
    $params[':category_id'] = $categoryId;
}

if ($search !== '') {
    $sql .= ' AND (p.product_name ILIKE :search OR p.description ILIKE :search OR c.category_name ILIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

$sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

echo json_encode(['products' => $stmt->fetchAll()]);
