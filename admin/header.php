<?php
if (!empty($_REQUEST['pagenum'])) {
    $pagenumber = $_REQUEST['pagenum'];
} else {
    $pagenumber = 1;
}
$mode = $_REQUEST[MODE_NAME];
$task = $_REQUEST[TASK_NAME];
$submit_type = $_REQUEST[SUBMIT_TYPE_NAME];
######################################################################################
?>
<div id="screen-meta-links">
    <?php
    $screen = get_current_screen();
    $text = MAIN_DESCRIPTION_PLUGIN;
    add_contextual_help($screen, $text);
    ?>
</div>
<div class="update-nag"></div>
<div class="wrap">
    <h2><nobr><?php echo $SECTION_NAME; ?> Management</nobr></h2>
    <div id="setImageIcon"></div>  

    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">        
        <?php
        if (showMsg()) {
            ?>
            <tr>
                <td align="left" style="padding-bottom:5px;">
                    <?php
                    echo showMsg();
                    $_SESSION[SITE_PREFIX . 'msg'] = "";
                    ?>
                </td>
            </tr>
            <script type="text/javascript" language="javascript"> setTimeout("tagHide('msgContent')", 5000);</script>
            <?php
        }
        if (showError()) {
            ?>
            <tr id="errorContent">
                <td align="left" style="padding-bottom:5px;"><table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="left"><?php
                                echo showError();
                                $_SESSION[SITE_PREFIX . 'error'] = "";
                                ?></td>
                        </tr>
                    </table></td>
            </tr>
            <script type="text/javascript" language="javascript"> setTimeout("tagHide('errorContent')", 10000);</script>
            <?php
        }
        ?>
        <tr>
            <td>