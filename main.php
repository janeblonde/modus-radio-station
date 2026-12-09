<?php

@ob_start();
/*
  Plugin Name: Modus Radio Station
  Plugin URI: https://www.modus.ie/
  Description: Radio Station, it's a simple custom post type plugin to manage a Radio Stations schedule.
  Version: 2.1.0
  Author: Modus
  Author URI: https://www.modus.ie/
  License: This plugin is licensed under the GNU General Public License.
 */

// ASSIGN VERSION
global $wpdb;

// DEFINE VARIABLES
define('RADIO_STATION_PLUGIN_NAME', 'modus-radio-station');
define('RADIO_STATION_MAIN_TITLE_PLUGIN', 'Radio Station');
define('RADIO_STATION_MAIN_DESCRIPTION_PLUGIN', 'Radio Station Description');

define("RADIO_STATION_ROOT_DIR", ABSPATH . 'wp-content/plugins/modus-radio-station/');
define("RADIO_STATION_ROOT_WWW", get_option('home') . '/wp-content/plugins/modus-radio-station/');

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

define("RADIO_STATION_FRONT_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "pages/");
define("RADIO_STATION_FRONT_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "pages/");

define("RADIO_STATION_INC_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "inc/");
define("RADIO_STATION_INC_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "inc/");

define("RADIO_STATION_SHORTCODE_FILES_DIR", RADIO_STATION_PLUGIN_DIR . "shortcode/");
define("RADIO_STATION_SHORTCODE_FILES_WWW", RADIO_STATION_PLUGIN_WWW . "shortcode/");

####################################################################################################
// INSTALL SOURCE
include_once('install-class.php');
include_once(RADIO_STATION_INC_FILES_DIR . 'functions-wp.php');
include_once(RADIO_STATION_ADMIN_FILES_DIR . 'admin-class.php');
include_once(RADIO_STATION_SHORTCODE_FILES_DIR . 'shortcode-class.php');
include_once(RADIO_STATION_INC_FILES_DIR . 'inc-class.php');

####################################################################################################
// ENQUEUE FRONT-END SCRIPTS
add_action('wp_enqueue_scripts', 'radio_station_enqueue_frontend_scripts');

function radio_station_enqueue_frontend_scripts() {
    // Load WordPress bundled jQuery
    wp_enqueue_script('jquery');

    // Front-end styles and scripts
    wp_enqueue_style('radio-station-style-front', RADIO_STATION_CSS_WWW . 'front.css');
    wp_enqueue_script('radio-station-jquery-function', RADIO_STATION_JS_WWW . 'function.js');
}

####################################################################################################
// ENQUEUE ADMIN SCRIPTS
add_action('admin_enqueue_scripts', 'radio_station_enqueue_admin_scripts');

function radio_station_enqueue_admin_scripts($hook) {
    global $post_type;

    // Load WordPress bundled jQuery
    wp_enqueue_script('jquery');

    // Load admin CSS and JS conditionally
    if (('post.php' == $hook || 'post-new.php' == $hook || 'edit-tags.php' == $hook || 'term.php' == $hook) && ('radio-schedule' == $post_type)) {
        wp_enqueue_style('radio-station-style-forms', RADIO_STATION_CSS_WWW . 'style-forms.css');
        wp_enqueue_script('radio-station-admin-js', RADIO_STATION_JS_WWW . 'admin.js');
    }

    // Enqueue additional admin styles and scripts
    wp_enqueue_style('radio-station-style-admin', RADIO_STATION_CSS_WWW . 'admin.css');
    wp_enqueue_style('radio-station-style-timepicker', RADIO_STATION_JS_WWW . 'timepicker/css/timepicki.css');
    wp_enqueue_script('radio-station-timepicker', RADIO_STATION_JS_WWW . 'timepicker/js/timepicki.js');
}

####################################################################################################
// INIT METHODS
add_action('init', 'radio_station_init_methods');

function radio_station_init_methods() {
    // WordPress-bundled scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-tabs');

    // Load jQuery UI from Google
    wp_enqueue_style('jquery-ui-style', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css');
    wp_enqueue_style('thickbox'); // Thickbox CSS
    wp_enqueue_script('thickbox'); // Thickbox JS
    wp_enqueue_script('jquery-ui-datepicker');
}

####################################################################################################
// ADMIN INIT METHODS
add_action('admin_init', 'radio_station_admin_init_methods');

function radio_station_admin_init_methods() {
    // Enqueue WordPress-bundled jQuery and jQuery UI
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-core');
    wp_enqueue_script('jquery-ui-tabs');

    // Additional admin styles and scripts
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');
    wp_enqueue_script('editor');
    wp_enqueue_script('editor-functions');
    wp_enqueue_script('tiny_mce');

    if (function_exists('wp_tiny_mce')) {
        wp_tiny_mce();
    }

    wp_enqueue_script('quicktags');
}
?>

