<?php
get_header();
?>
<div class="td-container">
    <div class="td-crumb-container">
        <main id="main" class="site-main" role="main">
            <div class="sharethis-inline-share-buttons"></div>
            <?php
            $SECTION_FIELD_PREFIX = '';

            /* Start the Loop */
            while (have_posts()) : the_post();

                //get_template_part('template-parts/post/content', get_post_format());
                // If comments are open or we have at least one comment, load up the comment template.
                //if (comments_open() || get_comments_number()) :
                //comments_template();
                //endif;
                ###############################################################################################
                $post_id = get_the_ID();
                $post_date = get_the_date();
                $post_content = nl2br(get_the_content());
                $post_title = get_the_title();
                $post_excerpt = get_the_excerpt();
                $post_status = get_post_status($post_id);
                $post_type = get_post_type($post_id);

                $featured_image = get_the_post_thumbnail_url();

                $listen_back_label_link = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'listen_back', true);
                $listen_back_label_link_array = unserialize($listen_back_label_link);

                $schedule_time = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule_time', true);

                $schedule_data = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'schedule', true);
                $schedule_data_array = unserialize($schedule_data);

                $sponsor_title = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_title', true);
                $sponsor_colour = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_colour', true);
                $sponsor_bg = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_bg', true);
                $sponsor_image = get_post_meta($post_id, $SECTION_FIELD_PREFIX . 'sponsor_image', true);

                $active = date("N") - 1;
                if ($featured_image) {
                    ?>
                    <style>
                        .single-featured-image-header img.wp-post-image{ display: none !important; }
                    </style><?php
                }
                ?>
                <div class="single-list">
                    <div class="left-sidebar">
                        <div class="thumbnail">
                            <?php echo get_the_post_thumbnail($post_id, array(420, 420), array('class' => 'featured-image')); ?>
                            <h3 class="sponser-detail" style="background-color:<?php echo $sponsor_bg; ?>;color: <?php echo $sponsor_colour; ?>">
                                <?php
                                if ($sponsor_title != '') {
                                    echo 'Sponsored by ' . $sponsor_title;
                                }
                                ?>
                            </h3>
                        </div>
                        <div class="time-list">
                            <?php
                            /* $counter = 1;
                              for ($i = 1; $i <= 6; $i++) {
                              if (!empty($schedule_data_array[$i])) {
                              foreach ($schedule_data_array[$i] as $key => $value) {
                              ?>
                              <div class="sub-title-list">
                              <span class="day-display"> <?php echo date('l', strtotime("Sunday + $i Days")); ?></span>
                              <span class="time-display"><?php echo $value; ?></span>
                              </div>
                              <?php
                              }
                              }
                              } */
                            echo $schedule_time;
                            ?>
                        </div>
                        <div class="sub-content">
                            <?php echo $post_excerpt; ?>
                        </div>
                        <div class="store">
                            <h5>Download Our App!</h5>
                            <a href="#"><img src="<?php echo ADM_IMAGES_WWW . 'download_google_store.png'; ?>"/></a>
                            <a href="#"><img src="<?php echo ADM_IMAGES_WWW . 'download_apple_store.png'; ?>"/></a>
                        </div>
                    </div>
                    <div class="right-sidebar">
                        <div class="title">
                            <?php echo $post_title; ?>
                        </div>
                        <div class="sub-title">
                            <?php
                            /* for ($i = 1; $i <= 6; $i++) {
                              if (!empty($schedule_data_array[$i])) {
                              foreach ($schedule_data_array[$i] as $key => $value) {
                              ?>
                              <div class="sub-title-list">
                              <span class="day-display"> <?php echo date('l', strtotime("Sunday + $i Days")); ?></span>
                              <span class="time-display"><?php echo $value; ?></span>
                              </div>
                              <?php
                              }
                              }
                              } */
                            echo $schedule_time;
                            ?>
                        </div>
                        <div class="content-area">
                            <div class="sponser-logo">
                                <?php
                                if (!empty($sponsor_image)) {
                                    ?>
                                    <img src="<?php echo $sponsor_image['url']; ?>" />
                                    <?php
                                }
                                ?>
                            </div>                            
                            <div class="content">
                                <?php echo $post_content; ?>
                            </div>
                        </div>
                        <script type="text/javascript">
                            jQuery(function () {
                                jQuery("#listen-back-tabs").tabs({active:<?php echo $active; ?>});
                            });
                        </script>
                        <div id="listen-back-tabs">
                            <h1 class="listen-">Listen Back</h1>
                            <ul>
                                <?php
                                $list_flag = 1;
                                for ($i = 1; $i <= 7; $i++) {
                                    if (!empty($listen_back_label_link_array[$i])) {
                                        foreach ($listen_back_label_link_array[$i] as $listen_back_label_link_value) {
                                            if ($listen_back_label_link_value['label'] != '' && $listen_back_label_link_value['link'] != '') {
                                                $list_flag = 0;
                                                ?>
                                                <li><a href="#tabs-<?php echo $i; ?>"><span class="full-week-day"><?php echo date('l', strtotime("Sunday + $i Days")); ?></span><span class="half-week-day"  style="display:none"><?php echo date('D', strtotime("Sunday + $i Days")); ?></span></a></li>
                                                <?php
                                                break;
                                            }
                                        }
                                    }
                                }
                                if ($list_flag) {
                                    ?>
                                    <h5>No list available.</h5>
                                    <?php
                                }
                                ?>
                            </ul>

                            <?php
                            if (!$list_flag) {
                                for ($i = 1; $i <= 7; $i++) {
                                    ?>
                                    <div id="tabs-<?php echo $i; ?>">
                                        <?php
                                        if (!empty($listen_back_label_link_array[$i])) {
                                            foreach ($listen_back_label_link_array[$i] as $listen_back_label_link_value) {
                                                if ($listen_back_label_link_value['label'] != '' && $listen_back_label_link_value['link'] != '') {
                                                    ?>
                                                    <div class="front-listen-back-list">
                                                        <span class="listen-back-time"><?php echo $listen_back_label_link_value['label']; ?></span>
                                                        <span class="music-play"><?php echo do_shortcode('[audio mp3="' . $listen_back_label_link_value['link'] . '" type="audio/mp3" preload="none"]'); ?></span>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                        }
                                        ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <?php
                ###############################################################################################
                the_post_navigation(array(
                    'prev_text' => '<span class="screen-reader-text">' . __('Previous Post', '') . '</span><span aria-hidden="true" class="nav-subtitle">' . __('Previous', '') . '</span> <span class="nav-title"><span class="nav-title-icon-wrapper"></span>%title</span>',
                    'next_text' => '<span class="screen-reader-text">' . __('Next Post', '') . '</span><span aria-hidden="true" class="nav-subtitle">' . __('Next', '') . '</span> <span class="nav-title">%title<span class="nav-title-icon-wrapper"></span></span>',
                ));

            endwhile; // End of the loop.
            ?>

        </main><!-- #main -->
    </div><!-- #primary -->
</div><!-- .wrap -->
<?php
get_footer();
