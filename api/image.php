
<?php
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

if (!$row || empty($row['image_data_base64']) || empty($row['image_type'])) {
    http_response_code(404);
    header('Content-Type: image/svg+xml');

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

header('Content-Type: ' . $row['image_type']);
header('Cache-Control: no-cache, must-revalidate');
$imageData = base64_decode($row['image_data_base64'], true);
if ($imageData === false) {
    http_response_code(500);
    exit('Unable to decode image data.');
}
header('Content-Length: ' . strlen($imageData));

echo $imageData;
exit;
