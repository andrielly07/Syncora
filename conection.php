<?php
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

function envValue(string $key, string $default = ''): string
{
    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }
    if (array_key_exists($key, $_SERVER)) {
        return (string) $_SERVER[$key];
    }
    $value = getenv($key);
    return $value !== false ? (string) $value : $default;
}

function conect()
{
    $servename = envValue('DB_HOST', 'localhost');
    $dbname = envValue('DB_NAME');
    $username = envValue('DB_USERNAME');
    $password = envValue('DB_PASSWORD');

    try {
        $dsn = "mysql:host=$servename;port=3306;dbname=$dbname;charset=utf8mb4";
        $conn = new PDO($dsn, $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;
    } catch (PDOException $th) {
        echo json_encode([
            "status" => $th->getCode(),
            "message" => $th->getMessage()
        ]);
    }
}

function responseMessage($status, $message)
{
    return json_encode([
        "status" => $status,
        "message" => $message
    ]);
}
