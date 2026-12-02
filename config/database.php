<?php

// Read .env
$config = parse_ini_file(
    dirname(__DIR__) . '/.env',
    false,
    INI_SCANNER_RAW
);

// validations
if ($config === false) {
    throw new RuntimeException('Could not read the .env file.');
}
foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $key) {
    if (!array_key_exists($key, $config)) {
        throw new RuntimeException("Missing setting: $key");
    }
}

// Create the MySQL connection.
$connectionString = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $config['DB_HOST'],
    $config['DB_PORT'],
    $config['DB_NAME']
);

return new PDO(
    $connectionString,
    $config['DB_USER'],
    $config['DB_PASSWORD'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);