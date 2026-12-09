<?php

//add_filter('manage_edit-post_columns', 'setRadioStationPostColumns');
//add_filter('manage_edit-radio-schedule-song_columns', 'setRadioStationPostColumns');
add_filter('manage_posts_columns', 'setRadioStationPostColumns');

function setRadioStationPostColumns($columns) {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    if ($screen_post_type == 'radio-schedule') {
        
    }
    if ($screen_post_type == 'radio-schedule-song') {
        $columns = array(
            'cb' => '<input type="checkbox" />',
            'title' => __('Title'),
            'song_time' => __('Time'),
            'date' => __('Date')
        );
    }
    return $columns;
}

add_action('manage_posts_custom_column', 'setRadioStationPostColumnsValues', 10, 2);

function setRadioStationPostColumnsValues($column, $post_id) {
    $column_val = get_post_meta($post_id, $column, true);
    switch ($column) {
        default :
            echo $column_val;
            break;
    }
}

add_filter('manage_edit-post_sortable_columns', 'sortRadioStationPostColumns');

function sortRadioStationPostColumns($columns) {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    if ($screen_post_type == 'radio-schedule') {
        
    }
    return $columns;
}

add_filter('request', 'setRadioStationPostColumnOrderBy');

function setRadioStationPostColumnOrderBy($vars) {
    if (isset($vars['orderby'])) {
        global $wp_query;
        $screen = get_current_screen();
        $screen_post_type = $screen->post_type;
        if ($screen_post_type == 'radio-schedule') {
            /* $vars = array_merge(
              $vars, array(
              'meta_key' => $vars['orderby'],
              'orderby' => 'meta_value'
              )
              ); */
        }
    }

    return $vars;
}

add_action('pre_get_posts', 'setRadioStationPostSliceOrderBy');

function setRadioStationPostSliceOrderBy($query) {
    if (!is_admin())
        return;

    $orderby = $query->get('orderby');

    global $wp_query;
    /* $screen = get_current_screen();
      $screen_post_type = $screen->post_type;
      if ($screen_post_type == 'radio-schedule') {

      } */
}
