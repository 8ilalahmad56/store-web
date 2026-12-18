<?php
declare(strict_types=1);

/*
 * Neon PostgreSQL connection.
 * Preferred Vercel environment variable: DATABASE_URL
 * Also supports DATABASE_URL_UNPOOLED, POSTGRES_URL, POSTGRES_URL_NON_POOLING,
 * POSTGRES_PRISMA_URL, or individual PGHOST/PGPORT/PGDATABASE/PGUSER/PGPASSWORD vars.
 */
function readEnvValue(string $key): string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            $value = (string)$_ENV[$key];
        } elseif (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            $value = (string)$_SERVER[$key];
        } else {
            return '';
        }
    }

    $trimmed = trim((string)$value);
    if (strlen($trimmed) >= 2) {
        $first = $trimmed[0];
        $last = $trimmed[strlen($trimmed) - 1];
        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
            $trimmed = trim(substr($trimmed, 1, -1));
        }
    }

    return $trimmed;
}

$databaseUrl = '';
foreach ([
    'DATABASE_URL',
    'DATABASE_URL_UNPOOLED',
    'POSTGRES_URL',
    'POSTGRES_URL_NON_POOLING',
    'POSTGRES_PRISMA_URL',
] as $urlKey) {
    $candidate = readEnvValue($urlKey);
    if ($candidate !== '') {
        $databaseUrl = $candidate;
        break;
    }
}

$publicError = 'Database connection failed. Please check your Neon environment configuration and Vercel runtime logs.';

try {
    if (!extension_loaded('pdo_pgsql')) {
        $publicError = 'Database connection failed: the PHP pdo_pgsql extension is not available in this runtime.';
        throw new RuntimeException('Missing PHP extension: pdo_pgsql');
    }

    $endpointOption = '';

    if ($databaseUrl !== '') {
        $parts = parse_url($databaseUrl);
        if ($parts === false || empty($parts['host']) || empty($parts['path'])) {
            $publicError = 'Database connection failed: DATABASE_URL is not a valid PostgreSQL connection URL.';
            throw new RuntimeException('DATABASE_URL is not a valid PostgreSQL connection URL.');
        }

        parse_str($parts['query'] ?? '', $urlOptions);
        $host = $parts['host'];
        $port = (string)($parts['port'] ?? 5432);
        $database = ltrim($parts['path'], '/');
        $username = rawurldecode($parts['user'] ?? '');
        $password = rawurldecode($parts['pass'] ?? '');
        $sslMode = $urlOptions['sslmode'] ?? 'require';
        if (!empty($urlOptions['options'])) {
            $endpointOption = (string)$urlOptions['options'];
        }
    } else {
        $host = readEnvValue('PGHOST') ?: readEnvValue('POSTGRES_HOST');
        $port = readEnvValue('PGPORT') ?: '5432';
        $database = readEnvValue('PGDATABASE') ?: readEnvValue('POSTGRES_DATABASE');
        $username = readEnvValue('PGUSER') ?: readEnvValue('POSTGRES_USER');
        $password = readEnvValue('PGPASSWORD') ?: readEnvValue('POSTGRES_PASSWORD');
        $sslMode = readEnvValue('PGSSLMODE') ?: 'require';
    }

    if ($host === '' || $database === '' || $username === '') {
        $publicError = 'Database connection failed: missing Neon PostgreSQL environment variables. Set DATABASE_URL (or PGHOST, PGDATABASE, PGUSER, PGPASSWORD) in Vercel Project Settings and redeploy.';
        throw new RuntimeException('Missing Neon PostgreSQL environment variables.');
    }

    $dsn = "pgsql:host={$host};port={$port};dbname={$database};sslmode={$sslMode}";
    if ($endpointOption !== '') {
        $dsn .= ";options='{$endpointOption}'";
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
    } catch (PDOException $firstError) {
        // Fallback for older libpq versions without SNI routing on Neon endpoints.
        if (
            $endpointOption === ''
            && stripos($firstError->getMessage(), 'endpoint') !== false
            && preg_match('/^(ep-[a-z0-9-]+)(?:-pooler)?\./i', $host, $match)
        ) {
            $endpointDsn = "{$dsn};options='endpoint={$match[1]}'";
            $pdo = new PDO($endpointDsn, $username, $password, $options);
        } else {
            throw $firstError;
        }
    }
} catch (Throwable $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit($publicError);
}
