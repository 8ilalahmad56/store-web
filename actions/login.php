<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /api/login.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    setFlash('danger', 'Invalid security token. Please try again.');
    header('Location: /api/login.php');
    exit;
}

$identifier = trim((string)($_POST['identifier'] ?? ''));
$password   = (string)($_POST['password'] ?? '');

if ($identifier === '' || $password === '') {
    setFlash('warning', 'Please enter both username/email and password.');
    header('Location: /api/login.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, username, email, password
     FROM admins
     WHERE username = :username OR email = :email
     LIMIT 1'
);

$stmt->execute([
    ':username' => $identifier,
    ':email' => $identifier
]);

$admin = $stmt->fetch();

if (!$admin || !password_verify($password, $admin['password'])) {
    setFlash('danger', 'Invalid username/email or password.');
    header('Location: /api/login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['admin_id']       = (int)$admin['id'];
$_SESSION['admin_username'] = $admin['username'];

header('Location: /admin/dashboard.php');
exit;
