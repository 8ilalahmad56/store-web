<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit('Invalid image ID');
}

$stmt = $pdo->prepare(
    "SELECT encode(image_data, 'base64') AS image_data_base64, image_type FROM products WHERE id = :id LIMIT 1"
);

$stmt->execute(['id' => $id]);
$row = $stmt->fetch();

function servePlaceholderImage(int $statusCode = 404): never
{
    http_response_code($statusCode);
    header('Content-Type: image/svg+xml; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');

    echo '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300">
        <rect width="100%" height="100%" fill="#e9ecef"/>
        <text x="50%" y="50%" fill="#6c757d"
        font-family="sans-serif" font-size="18"
        text-anchor="middle" dy=".3em">
        No Image Available
        </text>
    </svg>';

    exit;
}

if (!$row || empty($row['image_data_base64']) || empty($row['image_type'])) {
    servePlaceholderImage(404);
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$imageType = strtolower(trim((string)$row['image_type']));
if (!in_array($imageType, $allowedTypes, true)) {
    servePlaceholderImage(415);
}

$cleanedBase64 = preg_replace('/\s+/', '', (string)$row['image_data_base64']);
$imageData = ($cleanedBase64 !== null && $cleanedBase64 !== '')
    ? base64_decode($cleanedBase64, true)
    : false;

if ($imageData === false || $imageData === '') {
    http_response_code(500);
    exit('Unable to decode image data.');
}

header('Content-Type: ' . $imageType);
header('Cache-Control: no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . strlen($imageData));

echo $imageData;
exit;
