
<?php

$config = require __DIR__ . "/secrets.php";

$host = $config["host"];
$dbname = $config["database"];
$username = $config["username"];
$password = $config["password"];

$configuredPort = $config["port"] ?? getenv("DB_PORT");
$port = ($configuredPort === null || $configuredPort === false || $configuredPort === "")
    ? 5432
    : filter_var($configuredPort, FILTER_VALIDATE_INT);
if ($port === false || $port < 1 || $port > 65535) {
    error_log("Database connection failed: invalid database port.");
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "success" => false,
        "message" => "Database connection is not configured correctly."
    ]);
    exit;
}

$endpointId = preg_replace("/-pooler$/", "", explode(".", $host, 2)[0]);

try {
    $sslMode = getenv("DB_SSLMODE") ?: "require";
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=$sslMode;options='endpoint=$endpointId'";

    $pdo = new PDO(
        $dsn,
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5
        ]
    );

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    http_response_code(500);
    header("Content-Type: application/json");

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit;
}
