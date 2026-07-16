<?php
/**
 * Plugin Name:       Malak Core
 * Description:       Core booking, customer, fleet and rental management functionality for Malak Car Rentals Namibia.
 * Version:           2.1.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Malak Car Rentals Namibia
 * Text Domain:       malak-core
 */

if (!defined('ABSPATH')) {
    exit;
}

define('MALAK_CORE_VERSION', '2.1.0');
define('MALAK_CORE_FILE', __FILE__);
define('MALAK_CORE_PATH', plugin_dir_path(__FILE__));
define('MALAK_CORE_URL', plugin_dir_url(__FILE__));


/**
 * Load a plugin file only when it exists.
 */
function malak_core_require_file($relative_path) {
    $file = MALAK_CORE_PATH . ltrim($relative_path, '/');

    if (file_exists($file)) {
        require_once $file;
    }
}


/**
 * Load the Malak Core foundation.
 */
function malak_core_load_plugin() {
    malak_core_require_file('includes/helpers.php');
    malak_core_require_file('shared/Support/Application.php');
    malak_core_require_file('admin/admin-menu.php');

    if (class_exists('Malak_Core_Application')) {
        Malak_Core_Application::instance();
    }
}

add_action('plugins_loaded', 'malak_core_load_plugin');


/**
 * Plugin activation.
 */
function malak_core_activate() {
    update_option('malak_core_version', MALAK_CORE_VERSION);
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'malak_core_activate');


/**
 * Plugin deactivation.
 */
function malak_core_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'malak_core_deactivate');