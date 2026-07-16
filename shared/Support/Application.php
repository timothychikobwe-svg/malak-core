<?php

if (!defined('ABSPATH')) {
    exit;
}

final class Malak_Core_Application {

    private static $instance = null;

    private $modules = array();

    private function __construct() {
        $this->register_modules();
        $this->boot_modules();
    }

    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function register_modules() {
        $this->modules = array(
            'fleet' => MALAK_CORE_PATH . 'modules/fleet/FleetModule.php',

            // Enable these after their migrations are ready.
            // 'booking'  => MALAK_CORE_PATH . 'modules/Booking/BookingModule.php',
            // 'customer' => MALAK_CORE_PATH . 'modules/Customer/CustomerModule.php',
            // 'finance'  => MALAK_CORE_PATH . 'modules/Finance/FinanceModule.php',
        );
    }

    private function boot_modules() {
        foreach ($this->modules as $module_file) {
            if (file_exists($module_file)) {
                require_once $module_file;
            }
        }

        if (
            class_exists('Malak_Core_Fleet_Module') &&
            method_exists('Malak_Core_Fleet_Module', 'boot')
        ) {
            Malak_Core_Fleet_Module::boot();
        }
    }
}