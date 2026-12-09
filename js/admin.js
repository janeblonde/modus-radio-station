jQuery.noConflict();
jQuery(document).ready(function () {
    jQuery('.color_field').each(function () {
        jQuery(this).wpColorPicker();
    });
    jQuery('.timepicker1').timepicki({
        step_size_minutes: '15',
    });
});