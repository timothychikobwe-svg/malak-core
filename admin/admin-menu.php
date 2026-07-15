<?php

if (!defined('ABSPATH')) {
    exit;
}


function malak_core_admin_menu() {
    add_menu_page(
        'Malak Core',
        'Malak Core',
        'manage_options',
        'malak-core',
        'malak_core_admin_page',
        'dashicons-admin-generic',
        58
    );
}
add_action('admin_menu', 'malak_core_admin_menu');


function malak_core_admin_page() {
    if (!malak_core_user_can_manage()) {
        wp_die(esc_html__('You do not have permission to access this page.', 'malak-core'));
    }
    ?>

    <div class="wrap">
        <h1>Malak Core</h1>

        <div style="background:#fff;padding:24px;max-width:760px;border-left:5px solid #D4AF37;box-shadow:0 8px 24px rgba(0,0,0,.08);">
            <h2>Core Foundation Active</h2>

            <p>
                Malak Core version
                <strong><?php echo esc_html(MALAK_CORE_VERSION); ?></strong>
                is installed successfully.
            </p>

            <p>
                Existing booking, customer and fleet modules are still running
                from the Malak theme while they are migrated safely.
            </p>
        </div>
    </div>

    <?php
}