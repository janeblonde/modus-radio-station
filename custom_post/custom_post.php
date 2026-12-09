<?php

add_action('init', 'setRadioStationPostType');

function setRadioStationPostType() {
    $custom_grid_name = "Radio Schedule";
    $custom_form_name = "Radio Schedule";
    $custom_type_name = "radio-schedule";

    $labels = array(
        'name' => __($custom_grid_name),
        'singular_name' => __($custom_form_name),
        'menu_name' => __($custom_form_name),
        'add_new' => __('Add New'),
        'add_new_item' => __('Add New ' . $custom_form_name),
        'edit' => __('Edit'),
        'edit_item' => __('Edit ' . $custom_form_name),
        'new_item' => __('New ' . $custom_form_name),
        'view' => __('View'),
        'view_item' => __('View ' . $custom_form_name),
        'search_items' => __('Search ' . $custom_form_name),
        'not_found' => __('No ' . $custom_grid_name . ' found'),
        'not_found_in_trash' => __('No ' . $custom_grid_name . ' found in Trash'),
        'parent' => __('Parent ' . $custom_grid_name)
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => true,
        'hierarchical' => false,
        'has_archive' => false,
        '_builtin' => false,
        'can_export' => true,
        'exclude_from_search' => true,
        'show_ui' => true,
        'show_in_nav_menus' => false,
        'show_in_menu' => false,
        'menu_position' => 5,
        //'menu_icon' => get_stylesheet_directory_uri() . '/article16.png',
        //'menu_icon' => plugins_url('images/image.png', __FILE__),
        '_edit_link' => 'post.php?post=%d',
        'capability_type' => 'post',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'taxonomies' => array(),
    );
    register_post_type($custom_type_name, $args);

    ############### Radio Schedule Song ###############

    $custom_grid_name = "Radio Schedule Song";
    $custom_form_name = "Radio Schedule Song";
    $custom_type_name = "radio-schedule-song";

    $labels = array(
        'name' => __($custom_grid_name),
        'singular_name' => __($custom_form_name),
        'menu_name' => __($custom_form_name),
        'add_new' => __('Add New'),
        'add_new_item' => __('Add New ' . $custom_form_name),
        'edit' => __('Edit'),
        'edit_item' => __('Edit ' . $custom_form_name),
        'new_item' => __('New ' . $custom_form_name),
        'view' => __('View'),
        'view_item' => __('View ' . $custom_form_name),
        'search_items' => __('Search ' . $custom_form_name),
        'not_found' => __('No ' . $custom_grid_name . ' found'),
        'not_found_in_trash' => __('No ' . $custom_grid_name . ' found in Trash'),
        'parent' => __('Parent ' . $custom_grid_name)
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'query_var' => true,
        'rewrite' => true,
        'hierarchical' => false,
        'has_archive' => false,
        '_builtin' => false,
        'can_export' => true,
        'exclude_from_search' => true,
        'show_ui' => true,
        'show_in_nav_menus' => false,
        'show_in_menu' => false,
        'menu_position' => 5,
        //'menu_icon' => get_stylesheet_directory_uri() . '/article16.png',
        //'menu_icon' => plugins_url('images/image.png', __FILE__),
        '_edit_link' => 'post.php?post=%d',
        'capability_type' => 'post',
        'capabilities' => array(
            'create_posts' => false,
        ),
        'map_meta_cap' => true,
        'supports' => array('title'),
        'taxonomies' => array(),
    );
    register_post_type($custom_type_name, $args);

    ############################################################################################################
    flush_rewrite_rules();
}

add_filter('post_row_actions', 'removeRadioStationPostTypeAction', 10, 1);

function removeRadioStationPostTypeAction($actions) {
    if (get_post_type() === 'radio-schedule-song') {
        unset($actions['edit']);
        unset($actions['view']);
        //unset($actions['trash']);
        unset($actions['inline hide-if-no-js']);
    }
    return $actions;
}

?>
