<?php

if (!defined('ABSPATH')) {
    exit;
}

$files = array(
    'vehicle.php',

    // Future migrations:
    // 'maintenance.php',
    // 'insurance.php',
    // 'licence.php',
    // 'fuel.php',
    // 'mileage.php',
    // 'dashboard.php',
);

foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;

    if (file_exists($path)) {
        require_once $path;
    }
}