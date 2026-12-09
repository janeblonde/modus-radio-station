<?php
add_action('current_screen', 'radioStationThisScreen'); //Change thisScreen name

function radioStationThisScreen() {
    $currentScreen = get_current_screen();

    $post_type = "";
    if ($currentScreen) {
        $post_type = $currentScreen->post_type;
    }

    if ($currentScreen->id === "radio-schedule") {
        add_meta_box('radio-station-listen-back-div', __('Listen Back', 'modus-radio-station'), 'radioStationListenBackBox', $post_type, 'normal', 'high');
        add_meta_box('radio-station-schedule-time-div', __('Schedule Time', 'modus-radio-station'), 'radioStationScheduleTimeBox', $post_type, 'side', 'default');
        add_meta_box('radio-station-schedule-div', __('Schedule', 'modus-radio-station'), 'radioStationScheduleBox', $post_type, 'side', 'default');
        add_meta_box('radio-station-sponsor-div', __('Sponsor', 'modus-radio-station'), 'radioStationSponsorBox', $post_type, 'side', 'default');
    } else if ($currentScreen->id === "radio-schedule-song") {
        add_meta_box('radio-station-song-div', __('Song Info', 'modus-radio-station'), 'radioStationSongInfoBox', $post_type, 'side', 'default');
    }

    add_action('save_post', 'radioStationSaveCustomPostMeta', 100, 2); // save the custom fields
}

// The sponsor image is a file upload, so the edit form has to be multipart.
add_action('post_edit_form_tag', 'radioStationEditFormTag');

function radioStationEditFormTag($post = null) {
    if ($post && isset($post->post_type) && $post->post_type === 'radio-schedule') {
        echo ' enctype="multipart/form-data"';
    }
}

function radioStationListenBackBox($post) {
    $post_id = $post->ID;

    $listen_back_label_link = get_post_meta($post_id, 'listen_back', true);
    $listen_back_label_link_array = unserialize($listen_back_label_link);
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

function radioStationScheduleBox($post) {
    $post_id = $post->ID;

    $schedule_data = get_post_meta($post_id, 'schedule', true);
    $schedule_data_array = unserialize($schedule_data);

    $end_time = '';
    $start_time = '';
    ?>   
    <script>
        jQuery(function () {
            jQuery("#schedule_item_list").sortable({
                revert: true
            });
        });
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
                <input type="text"  maxlength="100" class="input-medium timepicker1" value="<?php echo $start_time; ?>" name="<?php echo 'start_time' ?>" id="<?php echo 'start_time' ?>" placeholder="Start Time">
                <div class="empty-error start-time-error" style='display:none'>Start Time field can not be empty.</div>
            </div>
        </div>
        <div class = "control-group">
            <label class = "control-label"></label>
            <div class = "controls">
                <input type="text"  maxlength="100" class="input-medium timepicker1" value="<?php echo $end_time; ?>" name="<?php echo 'end_time' ?>" id="<?php echo 'end_time' ?>" placeholder="End Time">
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

function radioStationScheduleTimeBox($post) {
    $post_id = $post->ID;

    $schedule_time = get_post_meta($post_id, 'schedule_time', TRUE);
    wp_nonce_field('radio_station_save_meta', 'radio_station_meta_nonce');
    ?>   
    <div class="control-group">
        <label class="control-label"></label>
        <div class="controls">
            <input type="text" name="schedule_time" id="schedule_time" value="<?php echo esc_attr($schedule_time); ?>" class="input-medium focused" required/>
        </div>
    </div>
    <?php
}

function radioStationSponsorBox($post) {
    $post_id = $post->ID;

    $sponsor_title = get_post_meta($post_id, 'sponsor_title', TRUE);
    $sponsor_colour = get_post_meta($post_id, 'sponsor_colour', TRUE);
    $sponsor_bg = get_post_meta($post_id, 'sponsor_bg', TRUE);
    $sponsor_image = get_post_meta($post_id, 'sponsor_image', TRUE);
    ?>   
    <div class="control-group">
        <label class="control-label"><?php echo __('Title', 'modus-radio-station'); ?></label>
        <div class="controls">
            <input type="text" name="sponsor_title" id="sponsor_title" value="<?php echo esc_attr($sponsor_title); ?>" class="input-medium focused"/>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label"><?php echo __('Colour', 'modus-radio-station'); ?></label>
        <div class="controls">
            <input type="text" name="sponsor_colour" id="sponsor_colour" value="<?php echo esc_attr($sponsor_colour); ?>" class="input-medium focused color_field"/>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label"><?php echo __('B/G', 'modus-radio-station'); ?></label>
        <div class="controls">
            <input type="text" name="sponsor_bg" id="sponsor_bg" value="<?php echo esc_attr($sponsor_bg); ?>" class="input-medium focused color_field"/>
        </div>
    </div>
    <div class="control-group">
        <label class="control-label"><?php echo __('Upload Image', 'modus-radio-station'); ?></label>
        <div class="controls">
            <input type="file" name="sponsor_image" id="sponsor_image" value="" class="upload left" onchange="return radioStationIsValidScheduleImage(this.id);">            
            <?php
            if (!empty($sponsor_image) && is_array($sponsor_image) && !empty($sponsor_image['url'])) {
                ?>
                &nbsp;<img src="<?php echo esc_url($sponsor_image['url']); ?>" style='max-width: 100%'/>
                <?php
            }
            ?>
        </div>
    </div>
    <?php
}

function radioStationSongInfoBox($post) {
    $post_id = $post->ID;

    $song_time = get_post_meta($post_id, 'song_time', TRUE);
    wp_nonce_field('radio_station_save_meta', 'radio_station_meta_nonce');
    ?>   
    <div class="control-group">
        <label class="control-label"><?php echo __('Time', 'modus-radio-station'); ?><span class="required">*</span></label>
        <div class="controls">
            <input type="text" name="song_time" id="song_time" value="<?php echo esc_attr($song_time); ?>" class="input-medium focused" required/>
        </div>
    </div>
    <?php
}

//------------------------------------------------- Save the Metabox Data -----------------------------------------------------------
function radioStationSaveCustomPostMeta($post_id, $post) {
    global $wp_query;
    $currentScreen = get_current_screen();

    // Only act on a real submission of our edit form. save_post also fires for
    // autosaves, new auto-drafts, quick edit and bin/restore, none of which carry
    // the meta box fields.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }
    if (!isset($_POST['radio_station_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['radio_station_meta_nonce'])), 'radio_station_save_meta')) {
        return $post_id;
    }
    if (!$currentScreen) {
        return $post_id;
    }

    // Is the user allowed to edit the post or page?
    if (!current_user_can('edit_post', $post_id))
        return $post_id;

    unset($store_array);
    unset($store_image_array);

    // OK, we're authenticated: we need to find and save the data
    // We'll put it into an array to make it easier to loop though.   
    if ($currentScreen->id === "radio-schedule") {
        $store_array['sponsor_title'] = isset($_POST['sponsor_title']) ? $_POST['sponsor_title'] : null;
        $store_array['sponsor_colour'] = isset($_POST['sponsor_colour']) ? $_POST['sponsor_colour'] : null;
        $store_array['sponsor_bg'] = isset($_POST['sponsor_bg']) ? $_POST['sponsor_bg'] : null;
        //$store_array['sponsor_image'] = @$_POST['sponsor_image'];
        $store_array['listen_back'] = serialize(isset($_POST['listen_back']) ? $_POST['listen_back'] : null);
        $store_array['schedule'] = serialize(isset($_POST['schedule']) ? $_POST['schedule'] : null);
        $store_array['schedule_time'] = isset($_POST['schedule_time']) ? $_POST['schedule_time'] : null;
    } else if ($currentScreen->id === "radio-schedule-song") {
        $store_array['song_time'] = isset($_POST['song_time']) ? $_POST['song_time'] : null;
    }


    // Add values of meta as custom fields
    if (!empty($store_array)) {
        foreach ($store_array as $key => $value) { // Cycle through the meta array!
            if ($post->post_type == 'revision')
                return; // Don't store custom data twice
            $value = implode(',', (array) $value); // If $value is an array, make it a CSV (unlikely)
            if (get_post_meta($post_id, $key, FALSE)) { // If the custom field already has a value
                update_post_meta($post_id, $key, $value);
            } else { // If the custom field doesn't have a value
                add_post_meta($post_id, $key, $value);
            }
            if (!$value) {
                delete_post_meta($post_id, $key); // Delete if blank
            }
        }
    }

    if (!empty($store_image_array)) {
        foreach ($store_image_array as $key => $value) { // Cycle through the meta array!
            if ($post->post_type == 'revision')
                return; // Don't store custom data twice

            if (!empty($value['name'])) {

                // Setup the array of supported file types. In this case, it's just PDF.
                //$supported_types = array('application/jpg','application/gif','application/text');
                // Get the file type of the upload
                $arr_file_type = wp_check_filetype(basename($value['name']));
                $uploaded_type = $arr_file_type['type'];

                // Check if the type is supported. If not, throw an error.
                if ($uploaded_type) {
                    // Use the WordPress API to upload the file
                    $upload = wp_upload_bits($value['name'], null, file_get_contents($value['tmp_name']));

                    if (isset($upload['error']) && $upload['error'] != 0) {
                        wp_die(__('There was an error uploading your file. The error is: ', 'modus-radio-station') . $upload['error']);
                    } else {
                        if (get_post_meta($post_id, $key, FALSE)) { // If the custom field already has a value
                            update_post_meta($post_id, $key, $upload);
                        } else { // If the custom field doesn't have a value
                            add_post_meta($post_id, $key, $upload);
                        }
                    } // end if/else
                } else {
                    wp_die(__('The type of file you have uploaded is not valid.', 'modus-radio-station'));
                } // end if/else
            }

            if (!$value) {
                delete_post_meta($post_id, $key); // Delete if blank
            }
        }
    }

    /* --- security verification --- */
    // Make sure the file array isn't empty
    $p_main_image = 'sponsor_image';
    radioStationUploadMetaImage($p_main_image, $post_id);
}
?>