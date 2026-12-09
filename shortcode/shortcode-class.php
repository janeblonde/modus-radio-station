<?php

// init process for registering our button
add_action('init', 'setRadioStationShortcodeButtons');

function setRadioStationShortcodeButtons() {
    //Abort early if the user will never see TinyMCE
    if (!current_user_can('edit_posts') && !current_user_can('edit_pages') && get_user_option('rich_editing') == 'true')
        return;

    //Add a callback to regiser our tinymce plugin   
    add_filter("mce_external_plugins", "setRadioStationShortcodeButtonJs");

    // Add a callback to add our button to the TinyMCE toolbar
    add_filter('mce_buttons', 'addRadioStationShortcodeTinymceButtons');
}

//This callback registers our plug-in
function setRadioStationShortcodeButtonJs($plugin_array) {
    $plugin_array['radio_station_button'] = RADIO_STATION_SHORTCODE_FILES_WWW . 'shortcode.js';
    return $plugin_array;
}

//This callback adds our button to the toolbar
function addRadioStationShortcodeTinymceButtons($buttons) {
    //Add the button ID to the $button array
    //$buttons[] = "custom_button";
    array_push($buttons, "|", "radio_schedule_button");
    array_push($buttons, "|", "now_playing_button");
    array_push($buttons, "|", "listen_back_button");
    array_push($buttons, "|", "scedule_by_day_button");
    array_push($buttons, "|", "recent_played_song_button");
    return $buttons;
}

?>