<?php

add_filter('manage_edit-radio-schedule_columns', 'radioStationAdminAddNewColumn');
add_filter('manage_edit-radio-schedule-song_columns', 'radioStationAdminAddNewColumn');

function radioStationAdminAddNewColumn($header_columns) {
    global $post_type;
    $currentScreen = get_current_screen();

    if ($currentScreen->id === "edit-radio-schedule") {
        unset($header_columns['date']);

        $header_columns['featured_image'] = __('Image', 'modus-radio-station');
        $header_columns['date'] = __('Date', 'modus-radio-station');
    } else if ($currentScreen->id === "edit-radio-schedule-song") {
        unset($header_columns['date']);

        $header_columns['song_time'] = __('Time', 'modus-radio-station');
        $header_columns['date'] = __('Date', 'modus-radio-station');
    }

    return $header_columns;
}

add_action('manage_radio-schedule_posts_custom_column', 'radioStationAdminShowColumn');
add_action('manage_radio-schedule-song_posts_custom_column', 'radioStationAdminShowColumn');

function radioStationAdminShowColumn($key) {
    global $post;
    $post_id = $post->ID;
    $post_slug = $post->post_name;
    $post_type = $post->post_type;

    switch ($key) {
        case 'featured_image':
        case 'custom_image':
            $single_post_image = wp_get_attachment_image_src(get_post_thumbnail_id($post));

			if (is_array($single_post_image) && isset($single_post_image[0])) {
				$display_value = $single_post_image[0];
			} else {
				$display_value = '';
			}

			if ($display_value != "") {
				echo '<img src="' . $display_value . '" class="column-img">';
			} else {
				echo "N/A";
			}

            break;
        case 'song_time':
        case 'custom':
            $display_value = get_post_meta($post_id, $key, true);
            if ($display_value != "") {
                echo $display_value;
            } else {
                echo "N/A";
            }
            break;
        default:
            $display_value = get_post_meta($post_id, $key, true);
            echo $display_value;
            break;
    }
}

?>