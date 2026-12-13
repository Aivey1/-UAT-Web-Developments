<?php
// Shared hosting can use the ignored PHP file instead of environment variables.
function connectDatabase(): PDO {
    $file = __DIR__ . '/db.local.php';
    $config = is_file($file) ? require $file : [];
    $host = $config['host'] ?? getenv('DB_HOST');
    $name = $config['name'] ?? getenv('DB_NAME');
    $user = $config['user'] ?? getenv('DB_USER');
    $password = $config['password'] ?? getenv('DB_PASSWORD');
    if (!$host || !$name || !$user) {
        throw new PDOException('Missing database settings');
    }
    return new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, (string)$password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]);
}
