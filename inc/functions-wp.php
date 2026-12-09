<?php

if (!function_exists('radioStationUploadMetaImage')) {

    function radioStationUploadMetaImage($image_name, $post_id) {
        if (empty($_FILES[$image_name]['name'])) {
            return;
        }

        // Images only, matching the check the edit screen already does in the browser.
        $allowed_types = array(
            'jpg|jpeg|jpe' => 'image/jpeg',
            'gif' => 'image/gif',
            'png' => 'image/png',
            'bmp' => 'image/bmp',
            'tif|tiff' => 'image/tiff',
            'webp' => 'image/webp',
        );
        $file_name = sanitize_file_name(basename($_FILES[$image_name]['name']));
        $file_type = wp_check_filetype($file_name, $allowed_types);

        if (empty($file_type['type']) || empty($_FILES[$image_name]['tmp_name']) || !is_uploaded_file($_FILES[$image_name]['tmp_name'])) {
            wp_die(__('Please upload an image file (JPG, PNG, GIF, BMP, TIFF or WebP).', 'modus-radio-station'));
        }

        // Use the WordPress API to upload the file
        $upload = wp_upload_bits($file_name, null, file_get_contents($_FILES[$image_name]['tmp_name']));
        if (!empty($upload['error'])) {
            wp_die(__('There was an error uploading your file. The error is: ', 'modus-radio-station') . esc_html($upload['error']));
        }

        update_post_meta($post_id, $image_name, $upload);
    }

}

if (!function_exists('radioStationCutScheduleCharacter')) {

    function radioStationCutScheduleCharacter($mytext, $limit, $msg = "...") {
        $mytext = strip_tags($mytext);
        if (strlen($mytext) > $limit) {
            $text = chunk_split($mytext, $limit, " ");
        } else {
            $text = $mytext;
        }

        if (strlen($text) > $limit) {
            $txt1 = wordwrap($text, $limit, '[cut]');
            $txt2 = explode('[cut]', $txt1);
            $ourTxt = $txt2[0];
            $finalTxt = $ourTxt . $msg;
        } else {
            $finalTxt = $text;
        }
        return $finalTxt;
    }

}
?>
