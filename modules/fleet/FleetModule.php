<?php

if (!defined('ABSPATH')) {
    exit;
}

final class Malak_Core_Fleet_Module {

    /**
     * Start the Fleet module.
     */
    public static function boot() {
        self::load_files();

        if (class_exists('Malak_Core_Fleet_Dashboard')) {
            Malak_Core_Fleet_Dashboard::boot();
        }
    }

    /**
     * Load existing Fleet functionality and the Enterprise Dashboard.
     */
    private static function load_files() {
        $files = array(
            __DIR__ . '/vehicle.php',
            __DIR__ . '/vehicle-fields.php',
            __DIR__ . '/vehicle-columns.php',
            __DIR__ . '/fuel.php',
            __DIR__ . '/mileage.php',
            __DIR__ . '/maintenance.php',
            __DIR__ . '/insurance.php',
            __DIR__ . '/licence.php',
            __DIR__ . '/dashboard.php',
            __DIR__ . '/Admin/FleetDashboard.php',
        );

        foreach ($files as $file) {
            if (file_exists($file)) {
                require_once $file;
            }
        }
    }
}