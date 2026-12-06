<?php

if (getenv('VERCEL')) {
    $tmpDir = '/tmp/laravel';

    foreach ([
        $tmpDir,
        $tmpDir . '/framework/views',
        $tmpDir . '/framework/cache/data',
        $tmpDir . '/framework/sessions',
        $tmpDir . '/logs',
        $tmpDir . '/bootstrap/cache',
    ] as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    $_ENV['VIEW_COMPILED_PATH'] = $tmpDir . '/framework/views';
    $_SERVER['VIEW_COMPILED_PATH'] = $tmpDir . '/framework/views';
    putenv('VIEW_COMPILED_PATH=' . $tmpDir . '/framework/views');

    $_ENV['APP_CONFIG_CACHE'] = $tmpDir . '/bootstrap/cache/config.php';
    $_ENV['APP_EVENTS_CACHE'] = $tmpDir . '/bootstrap/cache/events.php';
    $_ENV['APP_PACKAGES_CACHE'] = $tmpDir . '/bootstrap/cache/packages.php';
    $_ENV['APP_ROUTES_CACHE'] = $tmpDir . '/bootstrap/cache/routes.php';
    $_ENV['APP_SERVICES_CACHE'] = $tmpDir . '/bootstrap/cache/services.php';
}

require __DIR__ . '/../public/index.php';