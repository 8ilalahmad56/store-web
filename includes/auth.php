<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

final class NeonPdoSessionHandler implements SessionHandlerInterface
{
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        global $pdo;
        $stmt = $pdo->prepare('SELECT session_data FROM php_sessions WHERE session_id = :id');
        $stmt->execute(['id' => $id]);
        $stored = $stmt->fetchColumn();
        if ($stored === false) {
            return '';
        }
        $decoded = base64_decode((string)$stored, true);
        return $decoded === false ? '' : $decoded;
    }

    public function write(string $id, string $data): bool
    {
        global $pdo;
        $stmt = $pdo->prepare(
            'INSERT INTO php_sessions (session_id, session_data, last_activity)
             VALUES (:id, :data, :activity)
             ON CONFLICT (session_id) DO UPDATE
             SET session_data = EXCLUDED.session_data,
                 last_activity = EXCLUDED.last_activity'
        );
        return $stmt->execute([
            'id' => $id,
            'data' => base64_encode($data),
            'activity' => time(),
        ]);
    }

    public function destroy(string $id): bool
    {
        global $pdo;
        $stmt = $pdo->prepare('DELETE FROM php_sessions WHERE session_id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        global $pdo;
        $stmt = $pdo->prepare('DELETE FROM php_sessions WHERE last_activity < :cutoff');
        $stmt->execute(['cutoff' => time() - $max_lifetime]);
        return $stmt->rowCount();
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_set_save_handler(new NeonPdoSessionHandler(), true);
    session_start();
}

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        setFlash('warning', 'Please log in to access the admin dashboard.');
        header('Location: /api/login.php');
        exit;
    }
}

function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function validateUploadedImage(array $file, int $maxBytes = 3145728): array
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Image upload failed. Please try again.'];
    }
    if ($file['size'] > $maxBytes) {
        return ['ok' => false, 'error' => 'Image must be smaller than 3 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    if (!in_array($mime, $allowed, true)) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, and GIF images are allowed.'];
    }

    $data = file_get_contents($file['tmp_name']);
    if ($data === false) {
        return ['ok' => false, 'error' => 'Unable to read uploaded image file.'];
    }

    return ['ok' => true, 'data' => $data, 'type' => $mime];
}
