<?php

add_action('init', 'radioStationCustomPostType');

function radioStationCustomPostType() {
    $custom_grid_name = __('Radio Schedule', 'modus-radio-station');
    $custom_form_name = __('Radio Schedule', 'modus-radio-station');
    $custom_type_name = 'radio-schedule';
    $custom_menu_icon = '';

    $labels = array(
        'name' => __($custom_grid_name, 'modus-radio-station'),
        'singular_name' => __($custom_form_name, 'modus-radio-station'),
        'menu_name' => __($custom_grid_name, 'modus-radio-station'),
        'add_new' => __('Add New', 'modus-radio-station'),
        'add_new_item' => __('Add New', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'edit' => __('Edit', 'modus-radio-station'),
        'edit_item' => __('Edit', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'new_item' => __('New', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'view' => __('View', 'modus-radio-station'),
        'view_item' => __('View', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'search_items' => __('Search', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'not_found' => __('No', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('found', 'modus-radio-station'),
        'not_found_in_trash' => __('No', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('found in Trash', 'modus-radio-station'),
        'parent' => __('Parent', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'featured_image' => __($custom_form_name, 'modus-radio-station') . ' ' . __('Image', 'modus-radio-station'),
        'set_featured_image' => __('Set', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('image', 'modus-radio-station'),
        'remove_featured_image' => __('Remove', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('image', 'modus-radio-station'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => array('slug' => $custom_type_name, 'with_front' => true),
        'hierarchical' => false,
        'has_archive' => false,
        '_builtin' => false,
        'can_export' => true,
        'exclude_from_search' => true,
        'show_ui' => true,
        'show_in_nav_menus' => false,
        'show_in_menu' => false, //false
        'show_in_rest' => TRUE,
        //'rest_base' => $custom_type_name,
        //'rest_controller_class' => 'WP_REST_Posts_Controller',
        'menu_position' => 29,
        'menu_icon' => $custom_menu_icon,
        '_edit_link' => 'post.php?post=%d',
        'capability_type' => 'post',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'), //,'author', 'page-attributes'
        'taxonomies' => array(),
    );
    register_post_type($custom_type_name, $args);
    
    ############### Radio Schedule Song ###############
    $custom_grid_name = __('Radio Schedule Song', 'modus-radio-station');
    $custom_form_name = __('Radio Schedule Song', 'modus-radio-station');
    $custom_type_name = 'radio-schedule-song';
    $custom_menu_icon = '';

    $labels = array(
        'name' => __($custom_grid_name, 'modus-radio-station'),
        'singular_name' => __($custom_form_name, 'modus-radio-station'),
        'menu_name' => __($custom_grid_name, 'modus-radio-station'),
        'add_new' => __('Add New', 'modus-radio-station'),
        'add_new_item' => __('Add New', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'edit' => __('Edit', 'modus-radio-station'),
        'edit_item' => __('Edit', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'new_item' => __('New', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'view' => __('View', 'modus-radio-station'),
        'view_item' => __('View', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'search_items' => __('Search', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'not_found' => __('No', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('found', 'modus-radio-station'),
        'not_found_in_trash' => __('No', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('found in Trash', 'modus-radio-station'),
        'parent' => __('Parent', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station'),
        'featured_image' => __($custom_form_name, 'modus-radio-station') . ' ' . __('Image', 'modus-radio-station'),
        'set_featured_image' => __('Set', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('image', 'modus-radio-station'),
        'remove_featured_image' => __('Remove', 'modus-radio-station') . ' ' . __($custom_form_name, 'modus-radio-station') . ' ' . __('image', 'modus-radio-station'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => array('slug' => $custom_type_name, 'with_front' => true),
        'hierarchical' => false,
        'has_archive' => false,
        '_builtin' => false,
        'can_export' => true,
        'exclude_from_search' => true,
        'show_ui' => true,
        'show_in_nav_menus' => false,
        'show_in_menu' => false, //false
        'show_in_rest' => TRUE,
        //'rest_base' => $custom_type_name,
        //'rest_controller_class' => 'WP_REST_Posts_Controller',
        'menu_position' => 29,
        'menu_icon' => $custom_menu_icon,
        '_edit_link' => 'post.php?post=%d',
        'capability_type' => 'post',
        'supports' => array('title'), //, 'editor', 'thumbnail', 'excerpt','author', 'page-attributes'
        'taxonomies' => array(),
    );
    register_post_type($custom_type_name, $args);
    
    ############################################################################################################
    // Rewrite rules only need rebuilding when the plugin is installed or updated.
    // This used to run on every page load, which rewrote a database option each time.
    if (get_option('radio_station_rewrite_version') !== RADIO_STATION_VERSION) {
        flush_rewrite_rules();
        update_option('radio_station_rewrite_version', RADIO_STATION_VERSION);
    }
}

add_filter('post_row_actions', 'radioStationRemovePostTypeAction', 10, 1);

function radioStationRemovePostTypeAction($actions) {
    if (get_post_type() === 'radio-schedule-song') {
        unset($actions['edit']);
        unset($actions['view']);
        //unset($actions['trash']);
        unset($actions['inline hide-if-no-js']);
    }
    return $actions;
}

?>
