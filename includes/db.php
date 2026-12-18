<?php
declare(strict_types=1);

/*
 * Neon PostgreSQL connection.
 * Preferred Vercel environment variable: DATABASE_URL
 * Alternatively use PGHOST, PGPORT, PGDATABASE, PGUSER, PGPASSWORD.
 */
$databaseUrl = getenv('DATABASE_URL');

try {
    if ($databaseUrl) {
        $parts = parse_url($databaseUrl);
        if ($parts === false || empty($parts['host']) || empty($parts['path'])) {
            throw new RuntimeException('DATABASE_URL is not a valid PostgreSQL connection URL.');
        }

        parse_str($parts['query'] ?? '', $urlOptions);
        $host = $parts['host'];
        $port = (string)($parts['port'] ?? 5432);
        $database = ltrim($parts['path'], '/');
        $username = rawurldecode($parts['user'] ?? '');
        $password = rawurldecode($parts['pass'] ?? '');
        $sslMode = $urlOptions['sslmode'] ?? 'require';
    } else {
        $host = getenv('PGHOST') ?: '';
        $port = getenv('PGPORT') ?: '5432';
        $database = getenv('PGDATABASE') ?: '';
        $username = getenv('PGUSER') ?: '';
        $password = getenv('PGPASSWORD') ?: '';
        $sslMode = getenv('PGSSLMODE') ?: 'require';
    }

    if ($host === '' || $database === '' || $username === '') {
        throw new RuntimeException('Missing Neon PostgreSQL environment variables.');
    }

    $dsn = "pgsql:host={$host};port={$port};dbname={$database};sslmode={$sslMode}";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $username, $password, $options);
} catch (Throwable $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please check your Neon environment configuration.');
}
