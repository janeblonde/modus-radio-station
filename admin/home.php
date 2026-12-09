<?php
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
                    $start_end_time = explode("-", $time_value);
                    $start_time = date("H:i", strtotime(trim($start_end_time[0])));
                    $end_time = date("H:i", strtotime(trim($start_end_time[1])));
                    $start = explode(':', $start_time);
                    $end = explode(':', $end_time);

                    $start = $start[0] . '.' . (($start[1] * 5) / 3);
                    $end = $end[0] . '.' . (($end[1] * 5) / 3);
                    //$start = str_replace(':', '.', $start_time);
                    //$end = str_replace(':', '.', $end_time);
                    $day_schedule[$key][] = array('id' => $post_id, 'title' => $post_title, 'start_time' => $start, 'end_time' => $end);
                }
            }
        }
    }
}
//echo '<pre>';
//var_dump($schedule_data_array);
//var_dump($day_schedule);
//echo '</pre>';
?>
<div class="wrap">
    <h1 class="wp-heading-inline">View Schedule</h1>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" class="wp-list-table widefat fixed striped posts post-view-schedule">
        <thead>
            <tr>
                <th class="column-time sortable blank-col"></th>
                <th class="column-time sortable show-time-title">
        <div class="parent-show">
            <?php
            for ($i = 0; $i <= 23; $i++) {
                $timestamp = strtotime('00:00') + 60 * 60 * $i;
                $time = date('H:i', $timestamp);
                ?>
                <div class="hours-title"><span><?php echo $time; ?></span></div>
                <?php
            }
            ?>
            <div class="hours-title"><span>24:00</span></div>
        </div>
        </th>
        </tr>
        </thead>
        <tbody id="the-list">
            <?php
            for ($i = 1; $i <= 7; $i++) {
                ?>
                <tr>
                    <td style="white-space: nowrap;">
                        <?php echo date('D', strtotime("Sunday + $i Days")); ?>
                    </td>
                    <td class="show-list-content">
                        <?php
                        if (array_key_exists($i, $day_schedule)) {
                            ?>
                            <?php
                            $start_sort = array();
                            foreach ($day_schedule[$i] as $key => $row) {
                                $start_sort[$key] = $row['start_time'];
                            }
                            array_multisort($start_sort, SORT_ASC, $day_schedule[$i]);

                            $old_start_time = 00;
                            $old_end_time = 00;
                            foreach ($day_schedule[$i] as $key => $value) {
                                $start_time_value = $value["start_time"];
                                $end_time_value = $value["end_time"];

                                if ($end_time_value == 00) {
                                    $end_time_value = 24;
                                }
                                $start_end_value = $end_time_value - $start_time_value;
                                if ($start_end_value < 0) {
                                    $end_time_value = 24;
                                }
                                if ($start_time_value >= $old_start_time && $start_time_value < $old_end_time) {
                                    ?>
                                    <?php /* <div class="show time-<?php echo $start_time_value; ?>  hr-<?php echo abs($old_end_time - $start_time_value); ?>"> */ ?>
                                    <div class="show"style="left:<?php echo ($start_time_value * 4); ?>%;border:1px solid #e88989;width:<?php echo abs($old_end_time - $start_time_value) * 4; ?>%;background-color:#ff0000 !important;">
                                    </div>
                                    <?php
                                }

                                $old_start_time = $start_time_value;
                                $old_end_time = $end_time_value;

                                $diff_time_value = $end_time_value - $start_time_value;
                                $time_percentage = ($start_time_value * 4);
                                $hour_percentage = (abs($diff_time_value) * 4);
                                if ($time_percentage >= 0 && $time_percentage <= 4) {
                                    $border_color = "border:1px solid #e88989;background: #e8898966;";
                                } elseif ($time_percentage > 4 && $time_percentage <= 8) {
                                    $border_color = "border:1px solid #e8a889;background: #e8a88966;";
                                } elseif ($time_percentage > 8 && $time_percentage <= 16) {
                                    $border_color = "border:1px solid #e8dc89;background: #e8dc8966;";
                                } elseif ($time_percentage > 16 && $time_percentage <= 24) {
                                    $border_color = "border:1px solid #b6e889;background: #b6e88966;";
                                } elseif ($time_percentage > 24 && $time_percentage <= 32) {
                                    $border_color = "border:1px solid #89e8db;background: #89e8db66;";
                                } elseif ($time_percentage > 32 && $time_percentage <= 40) {
                                    $border_color = "border:1px solid #89afe8;background: #89afe866;";
                                } elseif ($time_percentage > 40 && $time_percentage <= 52) {
                                    $border_color = "border:1px solid #89afe8;background: #89afe866;";
                                } elseif ($time_percentage > 52 && $time_percentage <= 60) {
                                    $border_color = "border:1px solid #9389e8;background: #9389e866;";
                                } elseif ($time_percentage > 60 && $time_percentage <= 72) {
                                    $border_color = "border:1px solid #de89e8;background: #de89e866;";
                                } elseif ($time_percentage > 72 && $time_percentage <= 80) {
                                    $border_color = "border:1px solid #e889b9;background: #e889b966;";
                                } elseif ($time_percentage > 80 && $time_percentage <= 92) {
                                    $border_color = "border:1px solid #ce2b60;background: #ce2b6066;";
                                }
                                $show_style = 'style="left:' . $time_percentage . '%;' . $border_color . 'width:' . $hour_percentage . '%;"';
                                ?>
                                <?php /* <div class="show time-<?php echo $start_time_value; ?>  hr-<?php echo abs($diff_time_value); ?>"> */ ?>
                                <div class="show" <?php echo $show_style; ?>>
                                    <a href="post.php?post=<?php echo $value["id"]; ?>&action=edit" target="_blank"><?php echo $value["title"]; ?></a>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>
<?php
/* $pre_time = strtotime('00:00');
  $display_flag = 0;
  for ($j = 0; $j <= 24; $j++) {
  $timestamp = strtotime('00:00') + 60 * 60 * $j;
  $time = date('H:i', $timestamp);
  $str_time = strtotime($time);

  if ($start_time >= $pre_time && $start_time <= $str_time && $display_flag == 0) {
  ?>
  <td>
  <?php
  echo $post_title;
  $display_flag = 1;
  }
  if ($end_time < $str_time) {
  ?>
  </td>
  <?php
  }
  $pre_time = $str_time;
  } */
?>