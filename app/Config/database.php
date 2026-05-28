<?php
function loadEnv(string $path): array
{
    $data = [];
    if (!file_exists($path)) {
        return $data;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2) + ['', '']);
        if ($key !== '') {
            $data[$key] = $value;
        }
    }
    return $data;
}

function envValue(string $key, ?string $default = null): ?string
{
    static $env = null;

    if ($env === null) {
        $env = loadEnv(__DIR__ . '/../../.env');
    }

    return $env[$key] ?? $default;
}

function appName(): string
{
    return envValue('APP_NAME', 'Portal Base') ?: 'Portal Base';
}

function appBasePath(): string
{
    return rtrim(envValue('APP_BASE_PATH', '') ?: '', '/');
}

function assetUrl(string $path): string
{
    return appBasePath() . '/' . ltrim($path, '/');
}

function getPDO(): PDO
{
    return makeMysqlPDO(
        envValue('DB_HOST', '127.0.0.1') ?: '127.0.0.1',
        envValue('DB_PORT', '3306') ?: '3306',
        envValue('DB_DATABASE', 'platform_base') ?: 'platform_base',
        envValue('DB_USERNAME', 'root') ?: 'root',
        envValue('DB_PASSWORD', '') ?: ''
    );
}

function makeMysqlPDO(string $host, string $port, string $dbname, string $user, string $pass): PDO
{
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
