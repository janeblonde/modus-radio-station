<?php
add_action('admin_init', 'radioStationSettingAdminInit');

function radioStationSettingAdminInit()
{
    //register our settings
    register_setting('radio_station_setting', 'radio_station_now_txt_link');
    register_setting('radio_station_setting', 'radio_station_next_txt_link');
}

if (!current_user_can('manage_options')) {
    wp_die(__('You do not have permission to change these settings.', 'modus-radio-station'));
}

if (!empty($_POST)) {
    ######################################################################################################
    check_admin_referer('radio_station_settings', 'radio_station_settings_nonce');

    $radio_station_now_txt_link = isset($_POST['radio_station_now_txt_link']) ? esc_url_raw(wp_unslash($_POST['radio_station_now_txt_link'])) : '';
    $radio_station_next_txt_link = isset($_POST['radio_station_next_txt_link']) ? esc_url_raw(wp_unslash($_POST['radio_station_next_txt_link'])) : '';
    if (isset($_POST['radio_station_next_show_flag'])) {
        $radio_station_next_show_flag = '1';
    } else {
        $radio_station_next_show_flag = "";
    }

    update_option('radio_station_now_txt_link', $radio_station_now_txt_link);
    update_option('radio_station_next_txt_link', $radio_station_next_txt_link);
    update_option('radio_station_next_show_flag', $radio_station_next_show_flag);
}

$radio_station_now_txt_link = get_option('radio_station_now_txt_link');
$radio_station_next_txt_link = get_option('radio_station_next_txt_link');
$radio_station_next_show_flag = get_option('radio_station_next_show_flag');
?>
<div class="wrap">
    <h1><?php echo __('Radio Station Settings', 'modus-radio-station'); ?></h1>
    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><?php echo __('Settings saved.', 'modus-radio-station'); ?>.</p>
        </div>
    <?php endif; ?>
    <form action="admin.php?page=setting-radio-station&settings-updated=true" method="post">
        <?php wp_nonce_field('radio_station_settings', 'radio_station_settings_nonce'); ?>
        <table class="form-table">
            <tr>
                <th scope="row"><label><?php echo __('Now Text Link', 'modus-radio-station'); ?></label></th>
                <td>
                    <input type="url" name="radio_station_now_txt_link" id="radio_station_now_txt_link"
                        value="<?php echo esc_attr($radio_station_now_txt_link); ?>" class="regular-text" />
                </td>
            </tr>
            <tr>
                <th scope="row"><label><?php echo __('Next Text Link', 'modus-radio-station'); ?></label></th>
                <td>
                    <input type="url" name="radio_station_next_txt_link" id="radio_station_next_txt_link"
                        value="<?php echo esc_attr($radio_station_next_txt_link); ?>" class="regular-text" />
                </td>
            </tr>
            <tr>
                <th scope="row"><label><?php echo __('Display Next Show?', 'modus-radio-station'); ?></label></th>
                <td>
                    <input type="checkbox" name="radio_station_next_show_flag" id="radio_station_next_show_flag"
                        value="1" <?php if ($radio_station_next_show_flag) {
                            echo "checked";
                        } ?> />
                </td>
            </tr>
        </table>
        <?php
        submit_button();
        ?>
    </form>
</div>