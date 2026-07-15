<?php

if (!defined('ABSPATH')) {
    exit;
}

function malak_core_load_modules() {

    $modules = array(

        'modules/fleet/fleet-loader.php',

        // Future modules
        // 'modules/customers/customer-loader.php',
        // 'modules/bookings/booking-loader.php',
        // 'modules/reports/report-loader.php',

    );

    foreach ($modules as $module) {

        malak_core_require_file($module);

    }

}

add_action('plugins_loaded', 'malak_core_load_modules', 20);