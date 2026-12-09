<?php

@ob_start();
/*
  Plugin Name: Modus Radio Station
  Plugin URI: https://www.modus.ie/
  Description: Radio Station, it's a simple custom post type plugin to manage a Radio Stations schedule.
  Version: 2.3.1
  Author: Modus
  Author URI: https://www.modus.ie/
  License: This plugin is licensed under the GNU General Public License.
 */

if (!defined('ABSPATH')) {
    exit;
}

// DEFINE VARIABLES
define('RADIO_STATION_PLUGIN_FILE', __FILE__);
define('RADIO_STATION_VERSION', '2.3.1');
define('RADIO_STATION_PLUGIN_NAME', 'modus-radio-station');
define('RADIO_STATION_MAIN_TITLE_PLUGIN', 'Radio Station');
define('RADIO_STATION_MAIN_DESCRIPTION_PLUGIN', 'Radio Station Description');

define("RADIO_STATION_ROOT_DIR", plugin_dir_path(__FILE__));
define("RADIO_STATION_ROOT_WWW", plugin_dir_url(__FILE__));

define("RADIO_STATION_PLUGIN_DIR", RADIO_STATION_ROOT_DIR);
define("RADIO_STATION_PLUGIN_WWW", RADIO_STATION_ROOT_WWW);

define("RADIO_STATION_IMAGES_DIR", RADIO_STATION_PLUGIN_DIR . "images/");
define("RADIO_STATION_IMAGES_WWW", RADIO_STATION_PLUGIN_WWW . "images/");

define("RADIO_STATION_CSS_DIR", RADIO_STATION_PLUGIN_DIR . "css/");
define("RADIO_STATION_CSS_WWW", RADIO_STATION_PLUGIN_WWW . "css/");

define("RADIO_STATION_JS_DIR", RADIO_STATION_PLUGIN_DIR . "js/");
define("RADIO_STATION_JS_WWW", RADIO_STATION_PLUGIN_WWW . "js/");

define("RADIO_STATION_ADMIN_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "admin/");
define("RADIO_STATION_ADMIN_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "admin/");

define("RADIO_STATION_INC_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "inc/");
define("RADIO_STATION_INC_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "inc/");

define("RADIO_STATION_SHORTCODE_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "shortcode/");
define("RADIO_STATION_SHORTCODE_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "shortcode/");

####################################################################################################
// AUTOMATIC UPDATES FROM GITHUB
include_once(RADIO_STATION_INC_FILES_DIR . 'update-checker.php');

####################################################################################################
// INSTALL SOURCE
// Script and style loading lives in install-class.php. This file used to register
// a second, near-identical set of hooks, so everything was queued twice.
include_once(RADIO_STATION_PLUGIN_DIR . 'install-class.php');
include_once(RADIO_STATION_INC_FILES_DIR . 'functions-wp.php');
include_once(RADIO_STATION_ADMIN_FILES_DIR . 'admin-class.php');
include_once(RADIO_STATION_SHORTCODE_FILES_DIR . 'shortcode-class.php');
include_once(RADIO_STATION_INC_FILES_DIR . 'inc-class.php');

####################################################################################################
// ACTIVATION
// Forget the stored rewrite version so the post type URLs are rebuilt on the next page load.
register_activation_hook(__FILE__, 'radioStationActivate');

function radioStationActivate() {
    delete_option('radio_station_rewrite_version');
}
