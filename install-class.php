<?php
add_action('wp_enqueue_scripts', 'radioStationEnqueueHook');

function radioStationEnqueueHook() {
    wp_enqueue_script("jquery");

    wp_enqueue_style('radio-station-style-front', RADIO_STATION_CSS_WWW . 'front.css');

    wp_enqueue_script('radio-station-jquery-function', RADIO_STATION_JS_WWW . 'function.js');
}

add_action('wp_head', 'radioStationHeadHook');

function radioStationHeadHook() {
    $lang_array = array(); //radioStationJsLanguageArray();
    ?>
    <script type="text/javascript">
        var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
    </script>
    <?php
    //wp_enqueue_script('radio-station-jquery-front', RADIO_STATION_JS_WWW . 'front.js');
    //wp_enqueue_script('radio-station-jquery-validation', RADIO_STATION_JS_WWW . 'validation.js');
}

add_action('wp_footer', 'radioStationFooterHook');

function radioStationFooterHook() {
    
}

add_action('admin_enqueue_scripts', 'radioStationAdminEnqueueScripts');

function radioStationAdminEnqueueScripts($hook) {
    global $post_type;

    wp_enqueue_script("jquery");

    if (('post.php' == $hook || 'post-new.php' == $hook || 'edit-tags.php' == $hook || 'term.php' == $hook) && ('radio-schedule' == $post_type)) {
        wp_enqueue_style('radio-station-style-forms', RADIO_STATION_CSS_WWW . 'style-forms.css');
        wp_enqueue_script('radio-station-jquery-function', RADIO_STATION_JS_WWW . 'admin.js');
    }
    wp_enqueue_style('radio-station-style-admin', RADIO_STATION_CSS_WWW . 'admin.css');
    
    wp_enqueue_style('radio-station-style-timepicker', RADIO_STATION_JS_WWW . 'timepicker/css/timepicki.css');
    wp_enqueue_script('radio-station-jquery-timepicker', RADIO_STATION_JS_WWW . 'timepicker/js/timepicki.js');

    wp_enqueue_script('radio-station-jquery-function', RADIO_STATION_JS_WWW . 'function.js');
}

add_action('admin_head', 'radioStationAdminHeadHook');

function radioStationAdminHeadHook($hook) {
    $lang_array = array(); //radioStationJsLanguageArray();
    ?>
    <script type="text/javascript">
        var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
        var lang_array = <?php echo json_encode($lang_array); ?>;
    </script>
    <?php
    //if (( 'post.php' == $hook || 'post-new.php' == $hook || 'edit-tags.php' == $hook || 'term.php' == $hook) && ( 'map-marker' == $post_type )) {
    //wp_enqueue_style('radio-station-style-ui', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
    //wp_enqueue_script('radio-station-jquery-ui', 'https://code.jquery.com/ui/1.12.1/jquery-ui.js');
    //}
    //wp_enqueue_script('radio-station-jquery-admin', RADIO_STATION_JS_WWW . 'admin.js');
}

add_action('admin_foot', 'radioStationAdminFooterHook');

function radioStationAdminFooterHook() {
    
}

add_action('init', 'radioStationInitMethods');

function radioStationInitMethods() {
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-tabs');
    wp_enqueue_style('jquery-style', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css');
    wp_enqueue_style('thickbox'); //include thickbox .css
    wp_enqueue_script('thickbox'); //include Thickbox jQuery plugin
    wp_enqueue_style('jquery-ui-datepicker');
    wp_enqueue_script('jquery-ui-datepicker');
}

add_action('admin_init', 'radioStationAdminInitMethods');

function radioStationAdminInitMethods() {
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-core');
    wp_enqueue_script('jquery-ui-tabs');

    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');

    //wp_enqueue_style('jquery-ui-datepicker');
    //wp_enqueue_script('jquery-ui-datepicker');
    //wp_enqueue_style('jquery-style', 'http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.2/themes/smoothness/jquery-ui.css');
    //wp_enqueue_style('jquery-ui-css', 'http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.2/themes/smoothness/jquery-ui.css');
    //wp_enqueue_style('sticky_post-admin-ui-css','http://ajax.googleapis.com/ajax/libs/jqueryui/1.9.0/themes/base/jquery-ui.css',false,"1.9.0",false);

    wp_enqueue_script('editor');
    wp_enqueue_script('editor-functions');
    wp_enqueue_script('tiny_mce');
    if (function_exists('wp_tiny_mce'))
        wp_tiny_mce();
    wp_enqueue_script('quicktags');

    //add_action('admin_print_footer_scripts', 'wp_tiny_mce', 25);

    // Enqueueing Scripts to the head section
    wp_enqueue_script('google-hosted-jquery');
    wp_enqueue_script('jquery-validation-plugin');
}
?>