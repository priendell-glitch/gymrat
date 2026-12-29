<?php
declare(strict_types=1);

$defaults = [
    // Run `php -S localhost:8000` from this folder, or change this URL when
    // serving the app from an Apache subfolder such as /gymrat.
    'app_url' => rtrim(getenv('GYMRAT_APP_URL') ?: 'http://localhost:8000', '/'),
    'database' => [
        'host' => getenv('GYMRAT_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('GYMRAT_DB_PORT') ?: '3306',
        'name' => getenv('GYMRAT_DB_NAME') ?: 'gymrat_db',
        'user' => getenv('GYMRAT_DB_USER') ?: 'root',
        'password' => getenv('GYMRAT_DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
    'facebook' => [
        'app_id' => getenv('GYMRAT_FACEBOOK_APP_ID') ?: '',
        'app_secret' => getenv('GYMRAT_FACEBOOK_APP_SECRET') ?: '',
        'graph_version' => getenv('GYMRAT_FACEBOOK_GRAPH_VERSION') ?: 'v27.0',
    ],
];

$localConfigPath = __DIR__ . '/config.local.php';
if (is_file($localConfigPath)) {
    $localConfig = require $localConfigPath;
    if (is_array($localConfig)) {
        $defaults = array_replace_recursive($defaults, $localConfig);
    }
}

return $defaults;
