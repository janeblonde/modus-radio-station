<?php

################################################  Declare Admin File ########################################################
define('ADM_HOME_FILE', 'home.php');
#############################################################################################################################	
#
################################################  ADMIN MENU HOOK  ###########################################################
add_action('admin_menu', 'adminRadioStationMenu');

function adminRadioStationMenu() {
    global $submenu;
    $pluginimg = '';

    add_menu_page(MAIN_TITLE_PLUGIN, MAIN_TITLE_PLUGIN, 8, 'view-schedule', 'dashboardRadioStation', $pluginimg, 7);

    add_submenu_page('view-schedule', 'Radio Schedule', 'Radio Schedule', 8, 'edit.php?post_type=radio-schedule');
    add_submenu_page('view-schedule', 'Add New', 'Add New', 8, 'post-new.php?post_type=radio-schedule');

    add_submenu_page('view-schedule', 'Radio Schedule Song', 'Radio Schedule Song', 8, 'edit.php?post_type=radio-schedule-song');
    
    add_submenu_page('view-schedule', 'Now Playing', 'Now Playing', 8, 'setting-radio-station', 'manage_radio_station_setting');

    $submenu['view-schedule'][0][0] = 'View Schedule';
}

################################################  Include Admin File ########################################################

function dashboardRadioStation() {
    include_once(ADMIN_FILES_DIR . ADM_HOME_FILE);
}

function manage_radio_station_setting() {
    include_once(ADMIN_FILES_DIR . 'setting.php' );
}

?>
