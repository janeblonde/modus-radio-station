<?php

require('../../../../wp-load.php');
$src = $_REQUEST['src'];
echo do_shortcode('[audio src="' . $src . '"][/audio]');
exit;
?>
