<?php

global $wpdb;
show_admin_bar(false);

add_action('init', 'addRadioStationPagesList');

function addRadioStationPagesList() {
//For front end
    add_shortcode('radio-schedule-shows:all', 'setRadioscheduleList');
    add_shortcode('radio-schedule-now-playing', 'setRadioScheduleNowPlayingList');
    add_shortcode('radio-schedule-listen-back', 'setRadioScheduleListenBackList');
    add_shortcode('radio-schedule-by-day', 'setRadioScheduleDayWiseList');
    add_shortcode('radio-schedule-recent-played-song', 'setRadioScheduleRecentSongPlaylist');
}

function setRadioscheduleList() {
    global $paged;
    $SECTION_FIELD_PREFIX = '';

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

            $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            $sponsor_title = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_title', true);
            $sponsor_colour = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_colour', true);
            $sponsor_bg = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_bg', true);
            $sponsor_image = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_image', true);

            $featured_image = @wp_get_attachment_url(get_post_thumbnail_id($post->ID));

            $front_html .= '<div class="sharethis-inline-share-buttons" data-url="' . get_permalink($post_id) . '" data-title="' . $post_title . '"></div>';

            $front_html .= '<li class="single-list">';
            $front_html .= '<div class="image-content">';
            $front_html .= '<a href="#">';
            $front_html .= '<div class="thumbnail">';
            $front_html .= get_the_post_thumbnail($post_id, array(240, 240), array('class' => 'featured-image'));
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
                $front_html .= cutRadioScheduleCharacter($post_excerpt, 198);
            } else {
                $front_html .= cutRadioScheduleCharacter($post_content, 198);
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

add_filter('single_template', 'setRadioStationSingleTemplate');

function setRadioStationSingleTemplate($single) {
    global $wp_query, $post;

    /* Checks for single template by post type */
    if ($post->post_type == "radio-schedule") {
        if (file_exists(FRONT_FILES_DIR . 'single-radio-schedule.php'))
            return FRONT_FILES_DIR . 'single-radio-schedule.php';
    }
    return $single;
}

function setRadioScheduleNowPlayingList() {
    global $paged;
    $SECTION_FIELD_PREFIX = '';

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

    if (!empty($posts_results)) {
        foreach ($posts_results as $fetchdata) {
            $post_id = $fetchdata->ID;
            $post_date = $fetchdata->post_date;
            $post_content = $fetchdata->post_content;
            $post_title = $fetchdata->post_title;
            $post_excerpt = $fetchdata->post_excerpt;
            $post_status = $fetchdata->post_status;
            $post_type = $fetchdata->post_type;

            $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            $sponsor_title = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_title', true);
            $sponsor_colour = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_colour', true);
            $sponsor_bg = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_bg', true);
            $sponsor_image = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_image', true);

            //$featured_image = wp_get_attachment_url(get_post_thumbnail_id($post->ID));
            $featured_image = get_the_post_thumbnail_url($post_id);

            $radio_station_now_txt_link = get_option('radio_station_now_txt_link');
            $radio_station_next_txt_link = get_option('radio_station_next_txt_link');

            $now_response = wp_remote_get($radio_station_now_txt_link);
            if (is_array($now_response)) {
                $now_txt = $now_response['body']; // use the content
            }
            $next_response = wp_remote_get($radio_station_next_txt_link);
            if (is_array($next_response)) {
                $next_txt = $next_response['body']; // use the content
            }
            $time_flag = 0;
            $day_of_week = date('N', strtotime(current_time('l')));
            $current_time = strtotime(current_time("h:i A"));
            $start_end_time_array = @$schedule_data_array[$day_of_week];
            //echo current_time("h:i A");
            //echo '<pre>';
            //var_dump($start_end_time_array);
            //echo '</pre>';

            if (!empty($start_end_time_array)) {
                foreach ($start_end_time_array as $value) {
                    $start_end_time = explode("-", $value);
                    $start_time = strtotime($start_end_time[0]);
                    $end_time = strtotime($start_end_time[1]);

                    if (array_key_exists($day_of_week, $schedule_data_array) && ($current_time >= $start_time && $current_time < $end_time)) {
                        $time_flag = 1;
                    }
                }
            }
            if ($time_flag) {
                $front_html .= '<div class="now-playing">';
                $front_html .= '<div class="now-playing-thumb">';
                if ($featured_image != '') {
                    $front_html .= '<a href="' . get_permalink($post_id) . '" title="' . $post_title . '">';
                    $front_html .= '<img src="' . $featured_image . '" alt="Pat" title="' . $post_title . '">';
                    $front_html .= '</a>';
                }
                $front_html .= '</div>';
                $front_html .= '<div class="item-details">';
                $front_html .= '<h3><a href="' . get_permalink($post_id) . '" title="' . $post_title . '">' . $post_title . '</a></h3>';
                $front_html .= '<div class="now-playing-info">';
                $front_html .= '<div><span class="now">NOW</span>' . $now_txt . '</div>';
                $front_html .= '<div><span class="next">NEXT</span>' . $next_txt . '</div>';
                $front_html .= '</div>';
                $front_html .= '</div>';
                $front_html .= '</div>';
            }
        }
    }
    if ($front_html == '') {
        $front_html .= 'No show scheduled';
    }
    return $front_html;
}

function setRadioScheduleListenBackList() {
    global $paged;

    $SECTION_FIELD_PREFIX = '';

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

            $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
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
    /*
      ?>
      <script type='text/javascript'>
      function radioStationPlayerAjax(src, id, key) {
      var src = src;
      //alert(url);
      ajax_file = "<?php echo FRONT_FILES_WWW . 'ajax_radio_player.php'; ?>";
      var dataparam = '';
      dataparam += "&src=" + src;
      //alert(flag);
      jQuery.ajax({
      type: "POST",
      url: ajax_file,
      data: dataparam,
      cache: false,
      success: function (html)
      {
      //alert(html);
      jQuery('.radio-player-' + id + '-' + key).html(html);
      if (html == '1') {
      }
      }
      });
      return false;
      }
      </script>

      <?php
     */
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

function setRadioScheduleDayWiseList() {
    global $paged;

    $SECTION_FIELD_PREFIX = '';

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

            $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
            $listen_back_label_link_array = unserialize($listen_back_label_link);

            $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);

            $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
            $schedule_data_array = unserialize($schedule_data);

            $sponsor_title = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_title', true);
            $sponsor_colour = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_colour', true);
            $sponsor_bg = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_bg', true);
            $sponsor_image = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_image', true);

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
                $front_html .= get_the_post_thumbnail($post_id, array(120, 120), array('class' => 'featured-image'));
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
                    $front_html .= cutRadioScheduleCharacter($post_excerpt, 198);
                } else {
                    $front_html .= cutRadioScheduleCharacter($post_content, 198);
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

function setRadioScheduleRecentSongPlaylist() {
    global $paged;

    $SECTION_FIELD_PREFIX = '';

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

            $song_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'song_time', true);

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

?>