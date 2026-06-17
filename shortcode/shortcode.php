<?php

?>
<script>
    TAX_AJAX_URL = '<?php echo esc_url(admin_url( 'admin-ajax.php' )); ?>';
    ATTS = '<?php echo implode(',', $atts); ?>';
</script>
<div class="row">
    <?php
    switch ($style) {
        case "grid":
            include 'listicals/grid/grid.php';
            wp_enqueue_script('grid-js', TAX_SHORTCODE_URL . '/listicals/grid/grid.js', array('jquery'));
            break;
        case 'row':
            include 'listicals/row/row.php';
            wp_enqueue_script('row-js', '/listicals/row/row.js', array('jquery'));
            break;
        case 'column':
            include 'listicals/column/column.php';
            wp_enqueue_script('column-js', '/listicals/column/column.js', array('jquery'));
            break;
        default:
            ?><div class="alert-danger">Style Choice Doesn't Exist</div><?php
            break;
    }
    ?>
</div>
