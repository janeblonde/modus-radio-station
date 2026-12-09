<?php
################################################  HEAD TAG HOOK (CSS, JS) ####################################################
add_action('wp_head', 'siteRadioStationHeadHook');

function siteRadioStationHeadHook() {
    $minified_flag = 0;

    $head_css_arr[] = CSS_WWW . 'front_style.css';

    if (!empty($head_js_exclude_arr)) {
        foreach ($head_js_exclude_arr as $js_url) {
            ?>
            <script type="text/javascript" src="<?php echo $js_url; ?>"></script>
            <?php
        }
    }
    if ($minified_flag == 1) {
        
    } else {
        if (!empty($head_css_arr)) {
            foreach ($head_css_arr as $css_url) {
                ?>
                <link type='text/css' href="<?php echo $css_url; ?>" rel='stylesheet' media="screen"/>
                <?php
            }
        }
        if (!empty($head_js_arr)) {
            foreach ($head_js_arr as $js_url) {
                ?>
                <script type="text/javascript" src="<?php echo $js_url; ?>"></script>
                <?php
            }
        }
    }
    if (!empty($head_js_onready_arr)) {
        ?>
        <script type="text/javascript">
            jQuery.noConflict();
            jQuery(document).ready(function () {
        <?php
        foreach ($head_js_onready_arr as $js_script_function) {
            echo $js_script_function;
        }
        ?>
            });
        </script>
        <?php
    }
}

add_action('admin_head', 'adminRadioStationHeadHook');

function adminRadioStationHeadHook() {
    $minified_flag = 0;

    $head_css_arr[] = CSS_WWW . 'admin_style.css';
    $head_css_arr[] = JS_FOLDER_WWW . 'timepicker/css/timepicki.css';
    echo '<style type="text/css">#toplevel_page_home .wp-submenu .wp-first-item{ display:none;}</style>';
    echo '<script type="text/javascript"> var image_folder="' . ADM_IMAGES_WWW . '";</script>';
    echo '<script type="text/javascript"> var js_folder="' . JS_FOLDER_WWW . '";</script>';

    //$head_js_exclude_arr[] = JS_FOLDER_WWW . 'jquery-1.9.1.js';
    //$head_js_exclude_arr[] = JS_FOLDER_WWW . 'jquery-1.9.1.min.js';

    $head_js_arr[] = JS_FOLDER_WWW . 'timepicker/js/timepicki.js';
    $head_js_arr[] = JS_FOLDER_WWW . 'function.js';

    if (!empty($head_js_exclude_arr)) {
        foreach ($head_js_exclude_arr as $js_url) {
            ?>
            <script type="text/javascript" src="<?php echo $js_url; ?>"></script>
            <?php
        }
    }
    if ($minified_flag == 1) {
        
    } else {
        foreach ($head_css_arr as $css_url) {
            ?>
            <link type='text/css' href="<?php echo $css_url; ?>" rel='stylesheet' media="screen"/>
            <?php
        }
        foreach ($head_js_arr as $js_url) {
            ?>
            <script type="text/javascript" src="<?php echo $js_url; ?>"></script>
            <?php
        }
    }
    if (!empty($head_js_onready_arr)) {
        ?>
        <script type="text/javascript">
            jQuery.noConflict();
            jQuery(document).ready(function () {
        <?php
        foreach ($head_js_onready_arr as $js_script_function) {
            echo $js_script_function;
        }
        ?>
            });
        </script>
        <?php
    }
    ?>
    <script type="text/javascript" src="//platform-api.sharethis.com/js/sharethis.js#property=58d917ecff66870012de3249&product=inline-share-buttons"></script>
    <script type="text/javascript">
        jQuery.noConflict();
        jQuery(document).ready(function () {
            jQuery('.color_field').each(function () {
                jQuery(this).wpColorPicker();
            });
        });
    </script>
    <script type="text/javascript">
        jQuery.noConflict();
        jQuery(document).ready(function () {
            jQuery('.timepicker1').timepicki({
                step_size_minutes: '15',
            });
        });
    </script>
    <?php /*
      <script type="text/javascript">
      jQuery . noConflict();
      jQuery(document) . ready(function () {
      jQuery('.custom_date').datepicker({
      dateFormat: 'yy-mm-dd'
      });
      });
      </script>
     */ ?>
    <?php
}

##############################################################################################################################
################################################  Another Function ###########################################################
add_action('admin_init', 'getRadioStationAdminMethods');

function getRadioStationAdminMethods() {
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

    wp_register_script('jquery-validation-plugin', 'http://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js', array('google-hosted-jquery'));
    // Enqueueing Scripts to the head section
    wp_enqueue_script('google-hosted-jquery');
    wp_enqueue_script('jquery-validation-plugin');
}

add_action('init', 'getRadioStationWPMethods');

function getRadioStationWPMethods() {
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-tabs');
    wp_enqueue_style('jquery-style', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/themes/smoothness/jquery-ui.css');
    wp_enqueue_style('thickbox'); //include thickbox .css
    wp_enqueue_script('thickbox'); //include Thickbox jQuery plugin
    wp_enqueue_style('jquery-ui-datepicker');
    wp_enqueue_script('jquery-ui-datepicker');
}

// updateEditFrom
add_action('post_edit_form_tag', 'updateRadioStationEditFrom');

function updateRadioStationEditFrom() {
    echo ' enctype="multipart/form-data"';
}

##############################################################################################################################
################################################  Install Function ###########################################################
// INSTALL / UPGRADE
register_activation_hook(__FILE__, 'installRadioStationHook');

function installRadioStationHook() {
    global $wpdb;
    global $wp_custom_version;

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    $table_name = TBL_ARTICLE_NAME;

    if ($wpdb->get_var("show tables like '" . $table_name . "'") != $table_name) {
        // ADD DB STRUCTURE
        include('install_sql.php');

        // ADD FSREP VERSION
        add_option("custom_db_version", $wp_custom_version);
    } else {
        $installed_ver = get_option("fsrep_db_version");
        if ($installed_ver != $wp_custom_version) {
            // UPDATE DB STRUCTURE
            include('install_sql.php');

            // UPDATE FSREP VERSION
            update_option("fsrep_db_version", $wp_custom_version);
        }
    }

    // CREATE DIRECTORIES
    if (!is_dir(ABSPATH . 'wp-content/uploads/')) {
        mkdir(ABSPATH . "wp-content/uploads", 0777);
    }
}

##############################################################################################################################
?>