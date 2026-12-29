<?php
declare(strict_types=1);

// Copy this file to config.local.php and fill in your local values.
return [
    'app_url' => 'http://localhost:8000',
    'database' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'gymrat_db',
        'user' => 'root',
        'password' => '',
    ],
    'facebook' => [
        'app_id' => '',
        'app_secret' => '',
        'graph_version' => 'v27.0',
    ],
];
