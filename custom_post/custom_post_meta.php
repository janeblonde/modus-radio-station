<?php
add_filter('admin_post_thumbnail_html', 'setRadioStationPostThumbnailHtml');

function setRadioStationPostThumbnailHtml($content) {
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;

    if ($screen_post_type == 'radio-schedule') {
        //$content = str_replace(__('Set featured image'), __('Upload Radio Schedule Image'), $content);
    }
    return $content;
}

add_action('add_meta_boxes', 'setRadioStationPostMetaBoxes');

function setRadioStationPostMetaBoxes() {
    add_meta_box('setRadioStationListenBackList', 'Listen Back', 'setRadioStationListenBackList', 'radio-schedule', 'normal', 'low');
    add_meta_box('setRadioStationScheduleTime', 'Schedule Time', 'setRadioStationScheduleTime', 'radio-schedule', 'side', 'low');
    add_meta_box('setRadioStationScheduleList', 'Schedule', 'setRadioStationScheduleList', 'radio-schedule', 'side', 'low');
    add_meta_box('setRadioStationSponsorList', 'Sponsor', 'setRadioStationSponsorList', 'radio-schedule', 'side', 'low');

    add_meta_box('setRadioStationSongList', 'Song Info', 'setRadioStationSongList', 'radio-schedule-song', 'side', 'low');
    // post-type== post,page,event
    //position type==normal,side
}

function setRadioStationListenBackList() {
    global $wp_query, $post;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $post_id = $post->ID;

    $SECTION_FIELD_PREFIX = '';

    // Noncename needed to verify where the data originated
    echo '<input type="hidden" name="custommeta_noncename" id="custommeta_noncename" value="' . wp_create_nonce(plugin_basename(__FILE__)) . '" />';

    if ($screen_post_type == 'radio-schedule') {
        $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
        $listen_back_label_link_array = unserialize($listen_back_label_link);
        //var_dump($listen_back_label_link_array);exit;
        ?>
        <script type='text/javascript'>
            // For Add Music field 
            function addListenBackList(ul_id) {
                var counter = document.getElementById("counter_" + ul_id).value;
                var li = document.createElement("li");
                var li_id = "listen_back_list_" + ul_id + "_" + counter;
                //li.setAttribute("data-id", li_id);
                li.setAttribute("id", li_id);
                li.setAttribute("class", "col-md-12");
                document.getElementById("listen-back_item_list_" + ul_id).appendChild(li);
                var label_txt = 'Label'; // getPHPTranslateText('FORM_ITEM_PG_PH_LABEL');
                var link_txt = 'Sound File Link'; //getPHPTranslateText('FORM_ITEM_PG_PH_VALUE');

                var listen_back_label = '<span class="col-md-5"><input type="text" class="input-xsmall" id="listen_back_' + ul_id + '_' + counter + '\_label" name=\"listen_back[' + ul_id + '][' + counter + '][label]\"  placeholder="' + label_txt + '"></span>';
                var listen_back_link = '<span class="col-md-5"><input type="text" class="input-xlarge" id="listen_back_' + ul_id + '_' + counter + '\_link" name=\"listen_back[' + ul_id + '][' + counter + '][link]\"  placeholder="' + link_txt + '"></span>';
                var remove_link = '<span class="col-md-1"><a href="javascript:;" class="btn btn-info remove-btn" onclick="removeListenBackList(\'' + li_id + '\')"><i class="fa fa-remove">Remove</i></a></span>';
                element = document.getElementById(li_id);
                element.innerHTML = '<div class="dd-handle row col-md-12">' + listen_back_label + listen_back_link + remove_link + '</div>';
                counter = parseInt(counter) + 1;
                count = document.getElementById("counter_" + ul_id);
                count.value = counter;
            }
            function removeListenBackList(id) {
                jQuery('#' + id).remove();
            }
        </script>
        <?php
        for ($i = 1; $i <= 7; $i++) {
            ?>
            <script>
                jQuery(function () {
                    jQuery("#listen-back_item_list_<?php echo $i; ?>").sortable({
                        revert: true
                    });
                });</script>
            <div class="listen-back-list-<?php echo $i; ?> listen-back">
                <div class="control-group">
                    <label class="control-label"><?php echo date('l', strtotime("Sunday + $i Days")); ?></label>
                    <div class="controls">
                        <p>
                            <a href="javascript:;" class="btn btn-info" onclick="addListenBackList(<?php echo $i; ?>);">
                                <i class="fa fa-plus"><?php echo 'Add New'; ?></i>
                            </a>
                        </p>
                    </div>
                </div>
                <div class="cf nestable-lists">
                    <div class="dd" id="nestable">
                        <ul class="todo-list listen-back-item-list" id="listen-back_item_list_<?php echo $i; ?>">
                            <?php
                            $counter = 1;
                            if (!empty($listen_back_label_link_array[$i])) {
                                foreach ($listen_back_label_link_array[$i] as $listen_back_label_link_value) {
                                    //var_dump($listen_back_label_link_value);
                                    if ($listen_back_label_link_value['label'] != '' && $listen_back_label_link_value['link'] != '') {
                                        ?>
                                        <li id='listen_back_list_<?php echo $i; ?>_<?php echo $counter; ?>' class="col-md-12">
                                            <div class="dd-handle row col-md-12">
                                                <span class="col-md-5"><input type="text" class="input-xsmall" id="listen_back_<?php echo $i; ?>_<?php echo $counter; ?>_label" name="listen_back[<?php echo $i; ?>][<?php echo $counter; ?>][label]" value="<?php echo $listen_back_label_link_value['label']; ?>" ></span>
                                                <span class="col-md-5"><input type="text" class="input-xlarge" id="listen_back_<?php echo $i; ?>_<?php echo $counter; ?>_link" name="listen_back[<?php echo $i; ?>][<?php echo $counter; ?>][link]" value="<?php echo $listen_back_label_link_value['link']; ?>" ></span>
                                                <span class="col-md-1"><a href="javascript:;" class="btn btn-info remove-btn" onclick="removeListenBackList('listen_back_list_<?php echo $i; ?>_<?php echo $counter; ?>')"><i class="fa fa-remove">Remove</i></a></span>
                                            </div>
                                        </li>
                                        <?php
                                        $counter = $counter + 1;
                                    }
                                }
                            }
                            ?>
                            <input type="hidden" id="counter_<?php echo $i; ?>" name="counter_<?php echo $i; ?>" value="<?php echo $counter; ?>">
                        </ul>
                    </div>
                </div>
            </div>
            <?php
        }
    }
}

function setRadioStationScheduleTime() {
    global $wp_query, $post;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $post_id = $post->ID;

    $SECTION_FIELD_PREFIX = '';

    // Noncename needed to verify where the data originated
    echo '<input type="hidden" name="custommeta_noncename" id="custommeta_noncename" value="' . wp_create_nonce(plugin_basename(__FILE__)) . '" />';

    if ($screen_post_type == 'radio-schedule') {
        $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);
        ?>
        <div class = "control-group">
            <label class = "control-label"></label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium" value="<?php echo $schedule_time; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'schedule_time' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'schedule_time' ?>" placeholder="Schedule Time">
            </div>
        </div>
        <?php
    }
}

function setRadioStationScheduleList() {
    global $wp_query, $post;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $post_id = $post->ID;

    $SECTION_FIELD_PREFIX = '';

    // Noncename needed to verify where the data originated
    echo '<input type="hidden" name="custommeta_noncename" id="custommeta_noncename" value="' . wp_create_nonce(plugin_basename(__FILE__)) . '" />';

    if ($screen_post_type == 'radio-schedule') {
        $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
        $schedule_data_array = unserialize($schedule_data);

        $end_time = '';
        $start_time = '';
        //var_dump($schedule_data_array);
        //Schedule Detail here
        ?>
        <script>
            jQuery(function () {
                jQuery("#schedule_item_list").sortable({
                    revert: true
                });
            });</script>
        <script type="text/javascript">
            function scheduleList() {
                jQuery(".empty-error").hide();
                var day = jQuery("#day").val();
                var start_time = jQuery("#start_time").val();
                var end_time = jQuery("#end_time").val();
                if (day == '') {
                    jQuery(".select-error").show();
                }
                if (start_time == '') {
                    jQuery(".start-time-error").show();
                }
                if (end_time == '') {
                    jQuery(".end-time-error").show();
                }
                if (day == '' || start_time == '' || end_time == '') {
                    return false;
                }
                var days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                var counter = document.getElementById("schedule_counter").value;
                var li = document.createElement("li");
                var li_id = "schedule_list_" + counter;
                li.setAttribute("id", li_id);
                li.setAttribute("class", "col-md-12 schedule-list");
                document.getElementById("schedule_item_list").appendChild(li);
                var day_display = "<span class='col-md-5 day-display'><input type='hidden' name='schedule[" + day + "][" + counter + "]' id='schedule_" + day + "_" + counter + "'/>" + days[day - 1] + "</span>";
                var time_display = "<span class='col-md-5 time-display'>" + start_time + ' - ' + end_time + "</span>";
                var remove_link = '<span class="col-md-1 remove-link-display"><a href="javascript:;" class="remove-schedule" onclick="removeScheduleList(\'' + li_id + '\')"><img src="../wp-content/plugins/modus-radio-station/images/icon_cancel.png"></a></span>';
                schedule_element = document.getElementById(li_id);
                schedule_element.innerHTML = '<div class="dd-handle row col-md-12">' + day_display + time_display + remove_link + '</div>';
                var schedule_value = start_time + '-' + end_time;
                jQuery("#schedule_" + day + "_" + counter).prop("value", schedule_value);
                counter = parseInt(counter) + 1;
                count = document.getElementById("schedule_counter");
                count.value = counter;
            }
            function removeScheduleList(id) {
                jQuery('#' + id).remove();
            }
        </script>
        <div class="schedule-block">
            <div class="schedule-status cf nestable-lists">
                <div class="dd" id="nestable">
                    <ul class="todo-list schedule-item-list" id="schedule_item_list">
                        <?php
                        $counter = 1;
                        for ($i = 1; $i <= 7; $i++) {
                            if (!empty($schedule_data_array[$i])) {
                                //var_dump($schedule_data_array[$i]);
                                foreach ($schedule_data_array[$i] as $key => $value) {
                                    ?>
                                    <li id="schedule_list_<?php echo $counter; ?>" class="col-md-12 schedule-list">
                                        <span class="col-md-5 day-display">
                                            <input type="hidden" name="schedule[<?php echo $i; ?>][<?php echo $counter; ?>]" id="schedule_<?php echo $i; ?>_<?php echo $counter; ?>" value="<?php echo $value; ?>"/>
                                            <?php echo date('l', strtotime("Sunday + $i Days")); ?>
                                        </span>
                                        <span class="col-md-5 time-display"><?php echo $value; ?></span>
                                        <span class="col-md-1 remove-link-display">
                                            <a href="javascript:;" class="remove-schedule" onclick="removeScheduleList('schedule_list_<?php echo $counter; ?>')"><img src="../wp-content/plugins/modus-radio-station/images/icon_cancel.png"></a>
                                        </span>
                                    </li>
                                    <?php
                                    $counter = $counter + 1;
                                }
                            }
                        }
                        ?>
                        <input type="hidden" id="schedule_counter" name="schedule_counter" value="<?php echo $counter; ?>">
                    </ul>
                </div>
            </div>
            <div class = "control-group">
                <label class = "control-label"></label>
                <div class = "controls">
                    <select name="day" id="day" class="dropdown-medium" data-rel="chosen">
                        <option value="">Select Day</option>
                        <?php
                        for ($i = 1; $i <= 7; $i++) {
                            ?> 
                            <option value="<?php echo $i; ?>"><?php echo date('l', strtotime("Sunday + $i Days")); ?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <div class="empty-error select-error" style='display:none'>Select Atleast one Day.</div>
                </div>
            </div>
            <div class = "control-group">
                <label class = "control-label"></label>
                <div class = "controls">
                    <input type="text"  maxlength="100" class="input-medium timepicker1" value="<?php echo $start_time; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'start_time' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'start_time' ?>" placeholder="Start Time">
                    <div class="empty-error start-time-error" style='display:none'>Start Time field can not be empty.</div>
                </div>
            </div>
            <div class = "control-group">
                <label class = "control-label"></label>
                <div class = "controls">
                    <input type="text"  maxlength="100" class="input-medium timepicker1" value="<?php echo $end_time; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'end_time' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'end_time' ?>" placeholder="End Time">
                    <div class="empty-error end-time-error" style='display:none'>End Time field can not be empty.</div>
                </div>
            </div>
            <div class="add-new">
                <a href="javascript:;" class="btn btn-info" onclick="scheduleList();">
                    <i class="fa fa-plus"><?php echo 'Add New'; ?></i>
                </a>
            </div>
        </div>

        <?php
    }
}

function setRadioStationSponsorList() {
    global $wp_query, $post;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $post_id = $post->ID;

    $SECTION_FIELD_PREFIX = '';

    // Noncename needed to verify where the data originated
    echo '<input type="hidden" name="custommeta_noncename" id="custommeta_noncename" value="' . wp_create_nonce(plugin_basename(__FILE__)) . '" />';

    if ($screen_post_type == 'radio-schedule') {
        $sponsor_title = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_title', true);
        $sponsor_colour = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_colour', true);
        $sponsor_bg = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_bg', true);
        $sponsor_image = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_image', true);
        //var_dump($sponsor_image);

        /* $sponsor_title_tag = getTextBox($SECTION_FIELD_PREFIX . 'sponsor_title', $SECTION_FIELD_PREFIX . 'sponsor_title', $sponsor_title, 0, 'class="input-medium-small"');
          $manage_array[] = array('label' => 'Title', 'tag' => $sponsor_title_tag, 'require' => 0);

          $sponsor_colour_tag = getTextBox($SECTION_FIELD_PREFIX . 'sponsor_colour', $SECTION_FIELD_PREFIX . 'sponsor_colour', $sponsor_colour, 0, 'class="input-medium-small"');
          $manage_array[] = array('label' => 'Colour', 'tag' => $sponsor_colour_tag, 'require' => 0);

          $sponsor_bg_tag = getTextBox($SECTION_FIELD_PREFIX . 'sponsor_bg', $SECTION_FIELD_PREFIX . 'sponsor_bg', $sponsor_bg, 0, 'class="input-medium-small"');
          $manage_array[] = array('label' => 'B/G', 'tag' => $sponsor_bg_tag, 'require' => 0);

          $sponsor_image_tag = getUploadImage($SECTION_FIELD_PREFIX . 'sponsor_image', $SECTION_FIELD_PREFIX . 'sponsor_image', $sponsor_image, 0, '');
          $manage_array[] = array('label' => 'Upload Image', 'tag' => $sponsor_image_tag, 'require' => 0);

          echo getBackEndFormArray($manage_array); */
        ?>
        <div class = "control-group">
            <label class = "control-label">Title</label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium-small focused" value="<?php echo $sponsor_title; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_title' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_title' ?>">
            </div>
        </div>
        <div class = "control-group">
            <label class = "control-label">Colour</label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium-small focused color_field" value="<?php echo $sponsor_colour; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_colour' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_colour' ?>">
            </div>
        </div>
        <div class = "control-group">
            <label class = "control-label">B/G</label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium-small focused color_field" value="<?php echo $sponsor_bg; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_bg' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_bg' ?>">
            </div>
        </div>
        <div class = "control-group">
            <label class = "control-label">Upload Image</label>
            <div class = "controls">
                <input type="file"  class="upload left"  value="" name="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_image' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'sponsor_image' ?>"  onchange="return isValidRadioScheduleImage(this.id);">
                <?php //displayUploadImage($section_name, $sponsor_image);     ?>
                <?php if (!empty($sponsor_image)) { ?>
                    &nbsp;<img src="<?php echo $sponsor_image['url']; ?>" style='max-width: 100%'/>
                <?php } ?>
            </div>
        </div>
        <?php
    }
}

function setRadioStationSongList() {
    global $wp_query, $post;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;
    $post_id = $post->ID;

    $SECTION_FIELD_PREFIX = '';

    // Noncename needed to verify where the data originated
    echo '<input type="hidden" name="custommeta_noncename" id="custommeta_noncename" value="' . wp_create_nonce(plugin_basename(__FILE__)) . '" />';

    if ($screen_post_type == 'radio-schedule-song') {
        $song_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'song_time', true);
        ?>
        <div class = "control-group">
            <label class = "control-label">Time</label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium-small focused" value="<?php echo $song_time; ?>" name="<?php echo $SECTION_FIELD_PREFIX . 'song_time' ?>" id="<?php echo $SECTION_FIELD_PREFIX . 'song_time' ?>">
            </div>
        </div>
        <?php
    }
}

// Save the Metabox Data
add_action('save_post', 'saveRadioStationPostMeta', 1, 2); // save the custom fields

function saveRadioStationPostMeta($post_id, $post) {
    global $wp_query;
    $screen = get_current_screen();
    $screen_post_type = $screen->post_type;

    $SECTION_FIELD_PREFIX = '';

    // verify this came from the our screen and with proper authorization,
    // because save_post can be triggered at other times
    if (!wp_verify_nonce($_POST['custommeta_noncename'], plugin_basename(__FILE__))) {
        return $post_id;
    }

    // Is the user allowed to edit the post or page?
    if (!current_user_can('edit_post', $post_id))
        return $post_id;

    // OK, we're authenticated: we need to find and save the data
    // We'll put it into an array to make it easier to loop though.
    if ($screen_post_type == 'radio-schedule') {
        $custom_meta[$SECTION_FIELD_PREFIX . 'sponsor_title'] = $_POST[$SECTION_FIELD_PREFIX . 'sponsor_title'];
        $custom_meta[$SECTION_FIELD_PREFIX . 'sponsor_colour'] = $_POST[$SECTION_FIELD_PREFIX . 'sponsor_colour'];
        $custom_meta[$SECTION_FIELD_PREFIX . 'sponsor_bg'] = $_POST[$SECTION_FIELD_PREFIX . 'sponsor_bg'];
        //$custom_meta[$SECTION_FIELD_PREFIX . 'sponsor_image'] = $_POST[$SECTION_FIELD_PREFIX . 'sponsor_image'];
        //var_dump(serialize($_POST[$SECTION_FIELD_PREFIX . 'listen_back']));exit;
        $custom_meta[$SECTION_FIELD_PREFIX . 'listen_back'] = serialize($_POST[$SECTION_FIELD_PREFIX . 'listen_back']);
        $custom_meta[$SECTION_FIELD_PREFIX . 'schedule'] = serialize($_POST[$SECTION_FIELD_PREFIX . 'schedule']);
        $custom_meta[$SECTION_FIELD_PREFIX . 'schedule_time'] = $_POST[$SECTION_FIELD_PREFIX . 'schedule_time'];
    }

    if ($screen_post_type == 'radio-schedule-song') {
        $custom_meta[$SECTION_FIELD_PREFIX . 'song_time'] = $_POST[$SECTION_FIELD_PREFIX . 'song_time'];
    }


    // Add values of $events_meta as custom fields

    foreach ($custom_meta as $key => $value) { // Cycle through the $events_meta array!
        if ($post->post_type == 'revision')
            return; // Don't store custom data twice
        $value = implode(',', (array) $value); // If $value is an array, make it a CSV (unlikely)
        if (get_post_meta($post_id, $key, FALSE)) { // If the custom field already has a value
            update_post_meta($post_id, $key, $value);
        } else { // If the custom field doesn't have a value
            add_post_meta($post_id, $key, $value);
        }
        if (!$value)
            delete_post_meta($post_id, $key); // Delete if blank
    }

    /* --- security verification --- */
    // Make sure the file array isn't empty
    $p_main_image = 'sponsor_image';
    uploadRadioScheduleMetaImage($p_main_image, $post_id);
}
?>