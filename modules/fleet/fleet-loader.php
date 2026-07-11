<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fleet module files.
 */
$files = array(
    'vehicle.php',

    // Enable these only after each migration is completed:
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