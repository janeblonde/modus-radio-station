<?php

add_action('admin_menu', 'radioStationAdminMenu');

function radioStationAdminMenu() {
    global $submenu;

    add_menu_page(RADIO_STATION_MAIN_TITLE_PLUGIN, RADIO_STATION_MAIN_TITLE_PLUGIN, 'manage_options', 'view-schedule', 'radioStationViewSchedule', '', 29);

    add_submenu_page('view-schedule', __('Radio Schedule', 'modus-radio-station'), __('Radio Schedule', 'modus-radio-station'), 'manage_options', 'edit.php?post_type=radio-schedule');
    add_submenu_page('view-schedule', __('Add New', 'modus-radio-station'), __('Add New', 'modus-radio-station'), 'manage_options', 'post-new.php?post_type=radio-schedule');

    add_submenu_page('view-schedule', __('Radio Schedule Song', 'modus-radio-station'), __('Radio Schedule Song', 'modus-radio-station'), 'manage_options', 'edit.php?post_type=radio-schedule-song');
    add_submenu_page('view-schedule', __('Now Playing', 'modus-radio-station'), __('Now Playing', 'modus-radio-station'), 'manage_options', 'setting-radio-station', 'radioStationSetting');

    $submenu['view-schedule'][0][0] = __('View Schedule', 'modus-radio-station');
}

function radioStationViewSchedule() {
    include_once(RADIO_STATION_ADMIN_FILES_DIR . 'view-schedule.php');
}

function radioStationSetting() {
    include_once(RADIO_STATION_ADMIN_FILES_DIR . 'setting.php' );
}

?>
