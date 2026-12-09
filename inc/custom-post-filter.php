<?php

add_action('admin_head', 'removeRadioStationPostFilter');

function removeRadioStationPostFilter() {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    if ($screen_post_type == 'radio-schedule') {
        add_filter('months_dropdown_results', '__return_empty_array');
    }
}

add_filter('parse_query', 'setRadioStationPostFilter');

function setRadioStationPostFilter($query) {
    global $pagenow;
    if (is_admin() && $pagenow == 'edit.php' && isset($_GET['filter_name']) && $_GET['filter_name'] != '') {
        $query->query_vars['meta_key'] = sanitize_text_field(wp_unslash($_GET['filter_name']));
        if (isset($_GET['filter_value']) && $_GET['filter_value'] != '')
            $query->query_vars['meta_value'] = sanitize_text_field(wp_unslash($_GET['filter_value']));
    }
}

add_action('restrict_manage_posts', 'setRadioStationPostFilterOptions');

function setRadioStationPostFilterOptions() {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    if ($screen_post_type == 'radio-schedule') {

        global $wpdb;
    }
}

?>