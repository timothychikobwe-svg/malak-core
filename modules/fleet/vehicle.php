<?php

if (!defined('ABSPATH')) {
    exit;
}

function malak_core_register_vehicle_post_type() {
    register_post_type('vehicle', array(
        'labels' => array(
            'name'               => 'Vehicles',
            'singular_name'      => 'Vehicle',
            'menu_name'          => 'Vehicles',
            'add_new'            => 'Add Vehicle',
            'add_new_item'       => 'Add New Vehicle',
            'edit_item'          => 'Edit Vehicle',
            'new_item'           => 'New Vehicle',
            'view_item'          => 'View Vehicle',
            'search_items'       => 'Search Vehicles',
            'not_found'          => 'No vehicles found',
            'not_found_in_trash' => 'No vehicles found in Trash'
        ),
        'public'       => true,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-car',
        'supports'     => array('title', 'editor', 'thumbnail'),
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'fleet'),
        'show_in_rest' => true
    ));
}
add_action('init', 'malak_core_register_vehicle_post_type');