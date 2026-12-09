<?php
add_shortcode('radio-schedule-shows:all', 'setRadioscheduleList');

function setRadioscheduleList()
{
    global $paged;

    $post_args = array(
        'post_type' => 'radio-schedule',
        'post_status' => 'publish',
        'orderby' => 'ID',
        'order' => 'DESC',
        'posts_per_page' => 99,
        'paged' => $paged,
    );
    $post_query = new WP_Query($post_args);
    $posts_results = $post_query->posts;

    $front_html = '';
    $front_html .= '<div class="radio-schedule-list">';
    $front_html .= '<ul>';

    if (!empty($posts_results)) {
        foreach ($posts_results as $fetchdata) {
            $post_id = $fetchdata->ID;
            $post_date = $fetchdata->post_date;
            $post_content = $fetchdata->post_content;
            $post_title = $fetchdata->post_title;
            $post_excerpt = $fetchdata->post_excerpt;
            $post_status = $fetchdata->post_status;
            $post_type = $fetchdata->post_type;

            $listen_back_label_link = get_post_meta($post_id, 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            $sponsor_title = get_post_meta($post_id, 'sponsor_title', true);
            $sponsor_colour = get_post_meta($post_id, 'sponsor_colour', true);
            $sponsor_bg = get_post_meta($post_id, 'sponsor_bg', true);
            $sponsor_image = get_post_meta($post_id, 'sponsor_image', true);

            $featured_image = @wp_get_attachment_url(get_post_thumbnail_id($post->ID));

            $front_html .= '<div class="sharethis-inline-share-buttons" data-url="' . get_permalink($post_id) . '" data-title="' . $post_title . '"></div>';

            $front_html .= '<li class="single-list">';
            $front_html .= '<div class="image-content">';
            $front_html .= '<a href="#">';
            $front_html .= '<div class="thumbnail">';
            $single_post_image = wp_get_attachment_image_src(get_post_thumbnail_id($post_id));
            $single_post_image_url = $single_post_image[0];
            if ($single_post_image_url) {
                $front_html .= get_the_post_thumbnail($post_id, array(240, 240), array('class' => 'featured-image'));
            } else {
                $front_html .= '<img src="' . RADIO_STATION_IMAGES_WWW . 'default_photo.jpg" style="max-width:240px; max-height: 240px;">';
            }
            $front_html .= '</div>';
            $front_html .= '<div class="logo">';
            if (!empty($sponsor_image)) {
                $front_html .= '<img src="' . $sponsor_image['url'] . '" />';
            }
            $front_html .= '</div>';
            $front_html .= '</a>';
            $front_html .= '</div>';
            $front_html .= '<div class="text-content">';
            $front_html .= '<div class="title">';
            $front_html .= '<a href="' . get_permalink($post_id) . '">' . $post_title . '</a>';
            $front_html .= '</div>';
            $front_html .= '<div class="sub-title">';
            $front_html .= $schedule_time;
            $front_html .= '</div>';
            $front_html .= '<div class="content">';
            if ($post_excerpt != '') {
                $front_html .= radioStationCutScheduleCharacter($post_excerpt, 198);
            } else {
                $front_html .= radioStationCutScheduleCharacter($post_content, 198);
            }
            $front_html .= '</div>';
            $front_html .= '</div>';
            $front_html .= '</li>';
            //$front_html .= add_social_button_in_content($post_id);
        }
    }
    $front_html .= '</ul>';
    $front_html .= '</div>';

    $front_html .= '<div class="pagination bottom-pagination">';
    $front_html .= get_previous_posts_link('Previous');
    if ($paged != 0 && $paged != $post_query->max_num_pages) {
        $front_html .= '|';
    }
    $front_html .= get_next_posts_link('Next', $post_query->max_num_pages);
    $front_html .= '</div>';

    return $front_html;
}

add_shortcode('radio-schedule-now-playing', function () {
    ob_start();
    ?>
    <div id="radio-now-playing">
        <div class="progress-bar-container" style="width: 200px; height: 10px; background-color: #005770; border-radius: 5px; overflow: hidden; position: relative;">
            <div id="progress-bar" style="width: 0%; height: 100%; background-color: #afbc22; transition: width 0.1s;"></div>
        </div>
    </div>
    <script type="text/javascript">
        jQuery(document).ready(function ($) {
            // Initialize progress bar animation
            let progress = 0;
            const interval = setInterval(function () {
                if (progress < 90) { // Increment progress bar up to 90%
                    progress += 10;
                    $('#progress-bar').css('width', progress + '%');
                }
            }, 150); // Update progress every 150ms

            // Perform the AJAX request
            $.ajax({
                url: "<?php echo admin_url('admin-ajax.php'); ?>",
                type: "POST",
                data: {
                    action: "radio_now_playing"
                },
                success: function (response) {
                    clearInterval(interval); // Stop progress bar animation
                    $('#progress-bar').css('width', '100%'); // Fill progress bar to 100%
                    setTimeout(function () {
                        $("#radio-now-playing").html(response); // Replace with AJAX content
                    }, 200); // Delay to show 100% progress
                },
                error: function () {
                    clearInterval(interval); // Stop progress bar animation
                    $("#radio-now-playing").html("Failed to load currently playing information.");
                }
            });
        });
    </script>
    <?php
    return ob_get_clean();
});


add_action('wp_ajax_radio_now_playing', 'handle_radio_now_playing');
add_action('wp_ajax_nopriv_radio_now_playing', 'handle_radio_now_playing');

function handle_radio_now_playing() {
    global $wpdb;

    // Reuse the logic from the original function
    $current_timestamp = current_time('timestamp');

    $post_args = array(
        'post_type' => 'radio-schedule',
        'post_status' => 'publish',
        'orderby' => 'ID',
        'order' => 'DESC',
        'posts_per_page' => 99,
    );

    $post_query = new WP_Query($post_args);
    $posts_results = $post_query->posts;

    $front_html = '';

    if (!empty($posts_results)) {
        foreach ($posts_results as $post_data) {
            $post_id = $post_data->ID;
            $post_title = esc_html($post_data->post_title);

            $schedule_data = get_post_meta($post_id, 'schedule', true);
            $schedule_data_array = maybe_unserialize($schedule_data);

            $featured_image = get_the_post_thumbnail_url($post_id, 'thumbnail'); // Fetch the thumbnail image

            $time_flag = 0;
            $day_of_week = date('N', $current_timestamp);
            $current_time = strtotime(date("h:i A", $current_timestamp));

            $start_end_time_array = isset($schedule_data_array[$day_of_week]) ? $schedule_data_array[$day_of_week] : [];

            if (!empty($start_end_time_array)) {
                foreach ($start_end_time_array as $value) {
                    $start_end_time = explode("-", $value);
                    $start_time = strtotime($start_end_time[0]);
                    $end_time = strtotime($start_end_time[1]);

                    if ($current_time >= $start_time && $current_time < $end_time) {
                        $time_flag = 1;
                    }
                }
            }

            if ($time_flag) {
                $front_html .= '<div class="now-playing">';
                if (!empty($featured_image)) {
					$front_html .= '<div class="now-playing-thumb">';
					$front_html .= '<a href="' . get_permalink($post_id) . '" title="' . esc_attr($post_title) . '">';
					$front_html .= '<img src="' . esc_url($featured_image) . '" alt="' . esc_attr($post_title) . '" title="' . esc_attr($post_title) . '">';
					$front_html .= '</a>';
					$front_html .= '</div>';
				}

                $front_html .= '<div class="item-details">';
                $front_html .= '<h3><a href="' . get_permalink($post_id) . '" title="' . esc_attr($post_title) . '">' . $post_title . '</a></h3>';
                $front_html .= '</div>';
                $front_html .= '</div>';
            }
        }
    }

    if (empty($front_html)) {
        $front_html = 'No show scheduled';
    }

    wp_reset_postdata();

    echo $front_html;
    wp_die();
}


add_shortcode('radio-schedule-listen-back', 'setRadioScheduleListenBackList');

function setRadioScheduleListenBackList()
{
    global $paged;

    $post_args = array(
        'post_type' => 'radio-schedule',
        'post_status' => 'publish',
        'orderby' => 'ID',
        'order' => 'DESC',
        'posts_per_page' => -1,
        'paged' => $paged,
    );
    $post_query = new WP_Query($post_args);
    $posts_results = $post_query->posts;

    if (!empty($posts_results)) {
        foreach ($posts_results as $fetchdata) {
            $post_id = $fetchdata->ID;
            $post_date = $fetchdata->post_date;
            $post_content = $fetchdata->post_content;
            $post_title = $fetchdata->post_title;
            $post_excerpt = $fetchdata->post_excerpt;
            $post_status = $fetchdata->post_status;
            $post_type = $fetchdata->post_type;

            $listen_back_label_link = get_post_meta($post_id, 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            if (!empty($listen_back_label_link_array)) {
                foreach ($listen_back_label_link_array as $key => $value) {
                    if (!empty($value)) {
                        unset($listen_back);
                        foreach ($value as $label_link_value) {
                            $label = $label_link_value["label"];
                            $link = $label_link_value["link"];

                            //$start = substr($label, 0, 2) . ':00 ' . substr($label, 2, 4);
                            //$start = date("H", strtotime($start));
                            $start = strtotime($label);

                            if ($label != '' && $link != '') {
                                $listen_back = $label . '||' . $link;
                            }
                            $listen_back_schedule[$key][] = array('id' => $post_id, 'title' => $post_title, 'label_link_value' => $listen_back, 'start_time' => $start);
                        }
                    }
                }
            }
        }
    }
    $active = date("N") - 1;
    $front_html = '';
    $front_html .= '<script type="text/javascript">';
    $front_html .= 'jQuery(function () { ';

    $front_html .= 'jQuery("#listen-back-tabs").tabs({active:' . $active . '});';
    $front_html .= '});';
    $front_html .= '</script>';

    $front_html .= '<div class="radio-schedule-list">';
    $front_html .= '<div id="listen-back-tabs" class="listen-back-schedule-list">';
    $front_html .= '<ul>';
    $list_flag = 1;
    for ($i = 1; $i <= 7; $i++) {
        $front_html .= '<li><a href="#tabs-' . $i . '"><span class="full-week-day">' . date("l", strtotime("Sunday + $i Days")) . '</span><span class="half-week-day"  style="display:none">' . date("D", strtotime("Sunday + $i Days")) . '</span></a></li>';
    }
    $front_html .= '</ul>';

    for ($i = 1; $i <= 7; $i++) {
        $key = $i; // $i % 7;
        $front_html .= '<div id="tabs-' . $i . '">';
        $front_html .= '<h1 class="listen">Listen Again-' . date("l", strtotime("Sunday + $i Days")) . '</h1>';
        if (array_key_exists($key, $listen_back_schedule)) {

            $start_sort = array();
            foreach ($listen_back_schedule[$i] as $key => $row) {
                $start_sort[$key] = $row['start_time'];
            }
            array_multisort($start_sort, SORT_ASC, $listen_back_schedule[$i]);

            $old_post_title = '';
            $k = 0;
            foreach ($listen_back_schedule[$i] as $key => $value) {
                $post_id = $value["id"];
                $post_title = $value["title"];
                $listen_back_label_link_value = $value["label_link_value"];
                $listen_back_label_link_array = explode("||", $listen_back_label_link_value);

                if ($listen_back_label_link_array[0] != '' & $listen_back_label_link_array[1] != '') {
                    if ($old_post_title != $post_title) {
                        $front_html .= '<div class="title">';
                        $front_html .= $post_title;
                        $front_html .= '</div>';
                    }
                    //$front_html .='<script type="text/javascript">';
                    //$front_html .='radioStationPlayerAjax("' . $listen_back_label_link_array[1] . '",' . $i . ',' . $key . ');';
                    //$front_html .='</script>';
                    $front_html .= '<div class="front-listen-back-list">';
                    $front_html .= '<span class="listen-back-time">' . $listen_back_label_link_array[0] . ':</span>';
                    //$front_html .='<span class="music-play radio-player-' . $i . '-' . $key . '"></span>';
                    //$front_html .='<span class="music-play">' . do_shortcode('[audio src="' . $listen_back_label_link_array[1] . '" controls="controls" preload="none" type="audio/mp3"][/audio]') . '</span>';
                    $front_html .= '<a href="' . $listen_back_label_link_array[1] . '" class="dropcap dropcapx" target="_blank"><i class="icon-play"></i> Listen Now </a>';
                    //if ($k == 1) {
                    //$front_html .='<span class="music-play">' . do_shortcode('[audio src="' . $listen_back_label_link_array[1] . '" controls="controls" preload="none" type="audio/mp3"][/audio]') . '</span>';
                    //}
                    // $k = $k + 1;
                    //
                    $front_html .= '</div>';
                }
                $old_post_title = $post_title;
            }
        } else {
            $front_html .= '<h5>No list available.</h5>';
        }
        $front_html .= '</div>';
        $front_html .= '<div style="clear:both;
                    "></div>';
    }
    $front_html .= '</div>';
    $front_html .= '</div>';

    return $front_html;
}

add_shortcode('radio-schedule-by-day', 'setRadioScheduleDayWiseList');

function setRadioScheduleDayWiseList()
{
    global $paged;

    $post_args = array(
        'post_type' => 'radio-schedule',
        'post_status' => 'publish',
        'orderby' => 'ID',
        'order' => 'DESC',
        'posts_per_page' => -1,
        'paged' => $paged,
    );
    $post_query = new WP_Query($post_args);
    $posts_results = $post_query->posts;

    if (!empty($posts_results)) {
        foreach ($posts_results as $fetchdata) {
            $post_id = $fetchdata->ID;
            $post_date = $fetchdata->post_date;
            $post_content = $fetchdata->post_content;
            $post_title = $fetchdata->post_title;
            $post_excerpt = $fetchdata->post_excerpt;
            $post_status = $fetchdata->post_status;
            $post_type = $fetchdata->post_type;

            $listen_back_label_link = get_post_meta($post_id, 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            $sponsor_title = get_post_meta($post_id, 'sponsor_title', true);
            $sponsor_colour = get_post_meta($post_id, 'sponsor_colour', true);
            $sponsor_bg = get_post_meta($post_id, 'sponsor_bg', true);
            $sponsor_image = get_post_meta($post_id, 'sponsor_image', true);

            //$featured_image = wp_get_attachment_url(get_post_thumbnail_id($post->ID));
            $featured_image = get_the_post_thumbnail_url($post_id);

            foreach ($schedule_data_array as $key => $value) {
                if (!empty($value)) {
                    foreach ($value as $time_value) {
                        $date_time = $time_value;
                        $start_end_time = explode("-", $time_value);
                        $start_time = date("H:i", strtotime(trim($start_end_time[0])));
                        $end_time = date("H:i", strtotime(trim($start_end_time[1])));
                        $start = explode(':', $start_time);
                        $end = explode(':', $end_time);

                        $start = $start[0] . '.' . (($start[1] * 5) / 3);
                        $end = $end[0] . '.' . (($end[1] * 5) / 3);
                        //$start = str_replace(':', '.', $start_time);
                        //$end = str_replace(':', '.', $end_time);
                    }
                    $day_schedule[$key][] = array('id' => $post_id, 'title' => $post_title, 'content' => $post_content, 'excerpt' => $post_excerpt, 'start_time' => $start, 'end_time' => $end, 'date_time' => $date_time);
                }
            }
        }
    }

    $active = date("N") - 1;
    $front_html = '';
    $front_html .= '<script type="text/javascript">';
    $front_html .= 'jQuery(function () {';
    $front_html .= 'jQuery("#schedule-day-tabs").tabs({active:' . $active . '});';
    $front_html .= '});';
    $front_html .= '</script>';
    $front_html .= '<div class="radio-schedule-list">';
    $front_html .= '<div id="schedule-day-tabs" class="schedule-day-list">';
    $front_html .= '<ul>';

    $list_flag = 1;
    for ($i = 1; $i <= 7; $i++) {
        $front_html .= '<li><a href="#tabs-' . $i . '"><span class="full-week-day">' . date("l", strtotime("Sunday + $i Days")) . '</span><span class="half-week-day"  style="display:none">' . date("D", strtotime("Sunday + $i Days")) . '</span></a></li>';
    }
    $front_html .= '</ul>';

    for ($i = 1; $i <= 7; $i++) {
        $key = $i; //$i % 7;
        $front_html .= '<div id="tabs-' . $i . '">';
        $front_html .= '<ul>';
        if (array_key_exists($key, $day_schedule)) {

            $start_sort = array();
            foreach ($day_schedule[$i] as $key => $row) {
                $start_sort[$key] = $row['start_time'];
            }
            array_multisort($start_sort, SORT_ASC, $day_schedule[$i]);

            foreach ($day_schedule[$i] as $key => $value) {
                $post_id = $value["id"];
                $post_title = $value["title"];
                $post_excerpt = $value["excerpt"];
                $post_content = $value["content"];
                $date_time = $value["date_time"];

                $front_html .= '<li class="single-list">';
                $front_html .= '<div class="image-content">';
                $front_html .= '<a href="#">';                
				$front_html .= '<div class="thumbnail">';
				$single_post_image = wp_get_attachment_image_src(get_post_thumbnail_id($post_id));

				if (is_array($single_post_image) && isset($single_post_image[0])) {
					$single_post_image_url = $single_post_image[0];
					$front_html .= get_the_post_thumbnail($post_id, array(120, 120), array('class' => 'featured-image'));
				} else {
					$front_html .= '<img src="' . RADIO_STATION_IMAGES_WWW . 'default_photo.jpg" style="max-width:120px; max-height: 120px;">';
				}
				$front_html .= '</div>';                
				$front_html .= '<div class="schedule-by-day-time">';
                $front_html .= $date_time;
                $front_html .= '</div>';
                $front_html .= '</a>';
                $front_html .= '</div>';
                $front_html .= '<div class="text-content">';
                $front_html .= '<div class="title">';
                $front_html .= '<a href="' . get_permalink($post_id) . '">' . $post_title . '</a>';
                $front_html .= '</div>';
                $front_html .= '<div class="content">';
                if ($post_excerpt != '') {
                    $front_html .= radioStationCutScheduleCharacter($post_excerpt, 198);
                } else {
                    $front_html .= radioStationCutScheduleCharacter($post_content, 198);
                }
                $front_html .= '</div>';
                $front_html .= '</div>';
                $front_html .= '</li>';
            }
        } else {
            $front_html .= '<h5>No list available.</h5>';
        }
        $front_html .= '</ul>';
        $front_html .= '</div>';
        $front_html .= '<div style="clear:both;"></div>';
    }
    $front_html .= '</div>';
    $front_html .= '</div>';

    return $front_html;
}

add_shortcode('radio-schedule-recent-played-song', 'setRadioScheduleRecentSongPlaylist');

function setRadioScheduleRecentSongPlaylist()
{
    global $paged;

    $post_args = array(
        'post_type' => 'radio-schedule-song',
        'post_status' => 'publish',
        'orderby' => 'ID',
        'order' => 'DESC',
        'posts_per_page' => -1,
        'paged' => $paged,
        'date_query' => array(
            'column' => 'post_date',
            'after' => '- 6 days',
            'before' => '0 days'
        )
    );
    $post_query = new WP_Query($post_args);
    $posts_results = $post_query->posts;

    if (!empty($posts_results)) {
        foreach ($posts_results as $fetchdata) {
            $post_id = $fetchdata->ID;
            $post_date = $fetchdata->post_date;
            $post_content = $fetchdata->post_content;
            $post_title = $fetchdata->post_title;
            $post_status = $fetchdata->post_status;
            $post_type = $fetchdata->post_type;

            $song_time = get_post_meta($post_id, 'song_time', true);

            $day = date('N', strtotime($post_date));
            $day_song[$day][] = array('id' => $post_id, 'title' => $post_title, 'time' => $song_time);
        }
    }

    /* echo "<pre>";
      var_dump($day_song);
      echo "</pre>";
      exit; */

    $active = date("N") - 1;
    $front_html = '';
    $front_html .= '<script type="text/javascript">';
    $front_html .= 'jQuery(function () {';
    $front_html .= 'jQuery("#schedule-song-tabs").tabs({active:' . $active . '});';
    $front_html .= '});';
    $front_html .= '</script>';
    $front_html .= '<div class="radio-schedule-song-list">';
    $front_html .= '<div id="schedule-song-tabs" class="schedule-song-list">';
    $front_html .= '<ul>';

    $list_flag = 1;
    for ($i = 1; $i <= 7; $i++) {
        $front_html .= '<li><a href="#tabs-' . $i . '"><span class="full-week-day">' . date("l", strtotime("Sunday + $i Days")) . '</span><span class="half-week-day"  style="display:none">' . date("D", strtotime("Sunday + $i Days")) . '</span></a></li>';
    }
    $front_html .= '</ul>';

    for ($i = 1; $i <= 7; $i++) {
        $key = $i; //$i % 7;
        $front_html .= '<div id="tabs-' . $i . '">';
        $front_html .= '<h1 class="listen">Listen Again - ' . date("l", strtotime("Sunday + $i Days")) . '</h1>';
        $front_html .= '<div>';
        if (array_key_exists($key, $day_song)) {
            $start_sort = array();
            foreach ($day_song[$i] as $key => $row) {
                $start_sort[$key] = $row['time'];
            }
            array_multisort($start_sort, SORT_ASC, $day_song[$i]);

            $old_time = "00:00";
            for ($j = 1; $j < 25; $j++) {
                $timestamp = strtotime('00:00') + 60 * 60 * $j;
                $time = date('H:i', $timestamp);

                $start_time = strtotime($old_time);
                $end_time = strtotime($time);
                $skip_flag = 1;
                foreach ($day_song[$i] as $key => $value) {
                    $post_id = $value["id"];
                    $post_title = $value["title"];
                    $song_time = $value["time"];
                    $song_time_compare = strtotime($song_time);

                    if ($song_time_compare >= $start_time && $song_time_compare < $end_time) {
                        if ($skip_flag) {
                            $front_html .= '<div class="time-title">';
                            $front_html .= $old_time . ' To ' . $time;
                            $front_html .= '</div>';
                        }
                        $skip_flag = 0;

                        $front_html .= '<div class="song-details">';
                        $front_html .= '<div class="time">';
                        $front_html .= $song_time;
                        $front_html .= '</div>';
                        $front_html .= '<div class="title">';
                        $front_html .= $post_title;
                        $front_html .= '</div>';
                        $front_html .= '</div>';
                    }
                }
                $old_time = $time;
            }
        } else {
            $front_html .= '<h5>No list available.</h5>';
        }
        $front_html .= '</div>';
        $front_html .= '</div>';
        $front_html .= '<div style="clear:both;"></div>';
    }
    $front_html .= '</div>';
    $front_html .= '</div>';

    return $front_html;
}

add_action('the_content', 'setRadioStationSinglePageContent');

function setRadioStationSinglePageContent($content)
{
    if (is_single() && get_post_type() == 'radio-schedule') {
        if ($content != "") {
            $page_content = json_encode($content);
        } else {
            $page_content = "";
        }
        $content = do_shortcode('[radio-station-single-radio-schedule content=' . $page_content . ']');
    }
    return $content;
}

add_shortcode('radio-station-single-radio-schedule', 'radioStationSingleRadioScheduleShortcode');

function radioStationSingleRadioScheduleShortcode($atts)
{
    global $wpdb;

    if (isset($atts['class'])) {
        $class_name = isset($atts['class']) ? $atts['class'] : null;
    } else {
        $class_name = '';
    }

    $post_id = get_the_id();
    $title = get_the_title($post_id);
    $slug = get_post_field('post_name', $post_id);
    $url = get_permalink($post_id);
    $content = get_the_content(null, false, $post_id); //$atts['content']; //get_the_content(null, false, $post_id);
    $content = str_replace("\r\n", "<br/>", $content);

    $excerpt = "";//get_the_excerpt($post_id);

    $date = get_the_date('F jS, Y', $post_id);

    $author_id = get_post_field('post_author', $post_id);
    $author_name = get_the_author_meta('nickname', $author_id);

    if (has_post_thumbnail($post_id)) {
        $single_post_image = wp_get_attachment_image_src(get_post_thumbnail_id($post_id), array(600, 900));
        $single_post_bg_image = $single_post_image[0];
    } else {
        $single_post_bg_image = ''; //RADIO_STATION_IMAGES_WWW . "default_photo.jpg";
    }

    $listen_back_label_link = get_post_meta($post_id, 'listen_back', true);
    $listen_back_label_link_array = unserialize($listen_back_label_link);

    $schedule_time = get_post_meta($post_id, 'schedule_time', true);

    $schedule_data = get_post_meta($post_id, 'schedule', true);
    $schedule_data_array = unserialize($schedule_data);

    $sponsor_title = get_post_meta($post_id, 'sponsor_title', true);
    $sponsor_colour = get_post_meta($post_id, 'sponsor_colour', true);
    $sponsor_bg = get_post_meta($post_id, 'sponsor_bg', true);
    $sponsor_image = get_post_meta($post_id, 'sponsor_image', true);

    $active = date("N") - 1;

    $str = '';
    if ($class_name != "") {
        $str .= '<div class="' . $class_name . '">';
    }

    $str .= '<div class="uk-container">';

    $str .= '</div>';

    if ($class_name != "") {
        $str .= '</div>';
    }
    ###########################################################################    
    ob_start();
    if ($single_post_bg_image) {
        ?>
        <style>
            .single-featured-image-header img.wp-post-image {
                display: none !important;
            }
        </style>
        <?php
    }
    ?>
    <div class="single-list">
        <div class="left-sidebar">
            <div class="thumbnail">
                <?php
                $single_post_image = wp_get_attachment_image_src(get_post_thumbnail_id($post_id));
                $single_post_image_url = $single_post_image[0];
                if ($single_post_image_url) {
                    echo get_the_post_thumbnail($post_id, array(420, 420), array('class' => 'featured-image'));
                } else {
                    ?>
                    <img src="<?php echo RADIO_STATION_IMAGES_WWW; ?>default_photo.jpg"
                        style="max-width:420px; max-height: 420px;">
                    <?php
                }
                ?>
                <h3 class="sponser-detail"
                    style="background-color:<?php echo $sponsor_bg; ?>;color: <?php echo $sponsor_colour; ?>">
                    <?php
                    if ($sponsor_title != '') {
                        echo 'Sponsored by ' . $sponsor_title;
                    }
                    ?>
                </h3>
            </div>
            <div class="time-list">
                <?php
                /* $counter = 1;
                  for ($i = 1; $i <= 6; $i++) {
                  if (!empty($schedule_data_array[$i])) {
                  foreach ($schedule_data_array[$i] as $key => $value) {
                  ?>
                  <div class="sub-title-list">
                  <span class="day-display"> <?php echo date('l', strtotime("Sunday + $i Days")); ?></span>
                  <span class="time-display"><?php echo $value; ?></span>
                  </div>
                  <?php
                  }
                  }
                  } */
                echo $schedule_time;
                ?>
            </div>
            <div class="sub-content">
                <?php echo $excerpt; ?>
            </div>
            <div class="store">
                <h5>Download Our App!</h5>
                <a href="#"><img src="<?php echo RADIO_STATION_IMAGES_WWW . 'download_google_store.png'; ?>" /></a>
                <a href="#"><img src="<?php echo RADIO_STATION_IMAGES_WWW . 'download_apple_store.png'; ?>" /></a>
            </div>
        </div>
        <div class="right-sidebar">
            <div class="title">
                <?php echo $title; ?>
            </div>
            <div class="sub-title">
                <?php
                /* for ($i = 1; $i <= 6; $i++) {
                  if (!empty($schedule_data_array[$i])) {
                  foreach ($schedule_data_array[$i] as $key => $value) {
                  ?>
                  <div class="sub-title-list">
                  <span class="day-display"> <?php echo date('l', strtotime("Sunday + $i Days")); ?></span>
                  <span class="time-display"><?php echo $value; ?></span>
                  </div>
                  <?php
                  }
                  }
                  } */
                echo $schedule_time;
                ?>
            </div>
            <div class="content-area">
                <div class="sponser-logo">
                    <?php
                    if (!empty($sponsor_image)) {
                        ?>
                        <img src="<?php echo $sponsor_image['url']; ?>" />
                        <?php
                    }
                    ?>
                </div>
                <div class="content">
                    <?php echo $content; ?>
                </div>
            </div>
            <script type="text/javascript">
                jQuery(function () {
                    jQuery("#listen-back-tabs").tabs({ active: <?php echo $active; ?> });
                });
            </script>
            <div id="listen-back-tabs">
                <h1 class="listen-">Listen Back</h1>
                <ul>
                    <?php
                    $list_flag = 1;
                    for ($i = 1; $i <= 7; $i++) {
                        if (!empty($listen_back_label_link_array[$i])) {
                            foreach ($listen_back_label_link_array[$i] as $listen_back_label_link_value) {
                                if ($listen_back_label_link_value['label'] != '' && $listen_back_label_link_value['link'] != '') {
                                    $list_flag = 0;
                                    ?>
                                    <li><a href="#tabs-<?php echo $i; ?>"><span
                                                class="full-week-day"><?php echo date('l', strtotime("Sunday + $i Days")); ?></span><span
                                                class="half-week-day"
                                                style="display:none"><?php echo date('D', strtotime("Sunday + $i Days")); ?></span></a></li>
                                    <?php
                                    break;
                                }
                            }
                        }
                    }
                    if ($list_flag) {
                        ?>
                        <h5>No list available.</h5>
                        <?php
                    }
                    ?>
                </ul>

                <?php
                if (!$list_flag) {
                    for ($i = 1; $i <= 7; $i++) {
                        ?>
                        <div id="tabs-<?php echo $i; ?>">
                            <?php
                            if (!empty($listen_back_label_link_array[$i])) {
                                foreach ($listen_back_label_link_array[$i] as $listen_back_label_link_value) {
                                    if ($listen_back_label_link_value['label'] != '' && $listen_back_label_link_value['link'] != '') {
                                        ?>
                                        <div class="front-listen-back-list">
                                            <span class="listen-back-time"><?php echo $listen_back_label_link_value['label']; ?></span>
                                            <span
                                                class="music-play"><?php echo do_shortcode('[audio mp3="' . $listen_back_label_link_value['link'] . '" type="audio/mp3" preload="none"]'); ?></span>
                                        </div>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <?php
    $str = "";
    $str .= ob_get_clean();

    return $str;
}
?>