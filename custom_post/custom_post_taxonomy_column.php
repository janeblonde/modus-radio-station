<?php

add_filter('manage_edit-category_columns', 'setRadioStationTaxonomyColumns');
add_filter('manage_edit-post_tag_columns', 'setRadioStationTaxonomyColumns');

function setRadioStationTaxonomyColumns($columns) {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    if ($screen_post_type == 'radio-schedule') {
    }

    return $columns;
}

add_action('manage_category_custom_column', 'setRadioStationTaxonomyColumnsValues', 10, 2);
add_action('manage_post_tag_custom_column', 'setRadioStationTaxonomyColumnsValues', 10, 2);

function setRadioStationTaxonomyColumnsValues($column,$term_id) {
    $SECTION_FIELD_PREFIX="term_".$term_id."_";
    
    $column_val = get_option($SECTION_FIELD_PREFIX.$column);
    switch ($column) {
        default:
            break;
    }
}