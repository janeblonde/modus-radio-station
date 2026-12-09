<?php

###############################################################

###############################################################	
#
// ADD WIDGET
add_action("plugins_loaded", "widget_init");
function widget_init() {
}

function widget_print($args, $title, $content) {
    extract($args);

    echo $before_widget;
    echo $before_title . $title . $after_title;
    echo $content;
    echo $after_widget;
}

?>