<?php

add_action('category_add_form_fields', 'setRadioStationTaxonomyMetaFieldList');
add_action('category_edit_form_fields', 'setRadioStationTaxonomyMetaFieldList');

add_action('post_tag_add_form_fields', 'setRadioStationTaxonomyMetaFieldList');
add_action('post_tag_edit_form_fields', 'setRadioStationTaxonomyMetaFieldList');

add_action('articles_type_add_form_fields', 'setRadioStationTaxonomyMetaFieldList');
add_action('articles_type_edit_form_fields', 'setRadioStationTaxonomyMetaFieldList');

function setRadioStationTaxonomyMetaFieldList($taxonomy) {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $term_id = $taxonomy->term_id;
    if ($screen_post_type == 'radio-schedule') {
    }
}

// Save the Metabox Data
add_action('created_category', 'saveRadioStationTaxonomyMeta', 10, 2);
add_action('edited_category', 'saveRadioStationTaxonomyMeta', 10, 2); // save the custom fields

function saveRadioStationTaxonomyMeta($term_id) {    
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
}

?>