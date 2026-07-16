<?php

if (!defined('ABSPATH')) {
    exit;
}

final class Malak_Core_Fleet_Module {

    public static function boot() {
        self::load_files();

        if (class_exists('Malak_Core_Fleet_Dashboard')) {
            Malak_Core_Fleet_Dashboard::boot();
        }
    }

    private static function load_files() {
        $files = array(
            __DIR__ . '/Admin/FleetDashboard.php',
        );

        foreach ($files as $file) {
            if (file_exists($file)) {
                require_once $file;
            }
        }
    }
}