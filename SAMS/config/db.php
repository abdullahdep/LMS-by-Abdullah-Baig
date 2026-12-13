<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function loadEnvFile(string $path): void {
    if (!is_file($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, " \t\n\r\0\x0B\"'");
        if (getenv($key) === false) putenv($key . '=' . $value);
    }
}

loadEnvFile(dirname(__DIR__) . '/.env');

$dbHost = getenv('DB_HOST') ?: (getenv('TIDB_HOST') ?: 'gateway01.eu-central-1.prod.aws.tidbcloud.com');
$dbPort = (int) (getenv('DB_PORT') ?: (getenv('TIDB_PORT') ?: 4000));
$dbUser = getenv('DB_USERNAME') ?: (getenv('TIDB_USER') ?: '');
$dbPassword = getenv('DB_PASSWORD') ?: (getenv('TIDB_PASSWORD') ?: '');
$dbName = getenv('DB_DATABASE') ?: (getenv('TIDB_DATABASE') ?: 'phpprojd');

try {
    $conn = mysqli_init();
    $caPath = getenv('TIDB_CA');
    if (is_string($caPath) && $caPath !== '') {
        $caPath = str_replace('$PWD', dirname(__DIR__), $caPath);
        $caPath = str_replace('\\', '/', $caPath);
        if (is_file($caPath)) {
            $conn->ssl_set(null, null, $caPath, null, null);
        }
    }
    $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
    $conn->real_connect($dbHost, $dbUser, $dbPassword, $dbName, $dbPort, null, MYSQLI_CLIENT_SSL);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit('Database connection failed. Check your TiDB credentials and SSL configuration.');
}
