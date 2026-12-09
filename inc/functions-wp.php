<?php

if (!function_exists('radioStationUploadMetaImage')) {

    function radioStationUploadMetaImage($image_name, $post_id) {
        if (!empty($_FILES[$image_name]['name'])) {
            // Setup the array of supported file types. In this case, it's just PDF.
            //$supported_types = array('application/pdf');
            $supported_types = "all";

            // Get the file type of the upload
            $arr_file_type = wp_check_filetype(basename($_FILES[$image_name]['name']));
            $uploaded_type = $arr_file_type['type'];
            // Check if the type is supported. If not, throw an error.
            if ($supported_types == "all" || (is_array($supported_types) && in_array($uploaded_type, $supported_types))) {
                // Use the WordPress API to upload the file
                $upload = wp_upload_bits($_FILES[$image_name]['name'], null, file_get_contents($_FILES[$image_name]['tmp_name']));
                if (isset($upload['error']) && $upload['error'] != 0) {
                    wp_die('There was an error uploading your file. The error is: ' . $upload['error']);
                } else {
                    add_post_meta($post_id, $image_name, $upload);
                    update_post_meta($post_id, $image_name, $upload);
                } // end if/else
            } else {
                wp_die("The file type that you've uploaded is not a PDF.");
            } // end if/else
        } // end if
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
