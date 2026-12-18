<?php

require_once __DIR__ . '/bootstrap.php';

return new \Framework\Database\MySqlDatabaseCredentials(
    getenv('DB_HOST'),
    getenv('DB_NAME'),
    'utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASSWORD')
);