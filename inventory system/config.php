<?php
declare(strict_types=1);

// XAMPP defaults are: host=127.0.0.1, user=root, pass=(empty), port=3306
// You can override any value via environment variables (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, APP_BASE_PATH).
return [
    'db' => [
        'host' => getenv('DB_HOST') !== false ? (string)getenv('DB_HOST') : '127.0.0.1',
        'port' => getenv('DB_PORT') !== false ? (int)getenv('DB_PORT') : 3306,
        'name' => getenv('DB_NAME') !== false ? (string)getenv('DB_NAME') : 'lab_inventory',
        'user' => getenv('DB_USER') !== false ? (string)getenv('DB_USER') : 'root',
        'pass' => getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        // For folder name "inventory system", the URL path is typically "/inventory%20system".
        // If you rename the folder (recommended), update this or leave empty to auto-detect.
        'base_path' => getenv('APP_BASE_PATH') !== false ? (string)getenv('APP_BASE_PATH') : '/inventory%20system',
        'session_name' => 'lab_inventory_session',
    ],
];

