<?php
//todo, determine if we can consolidate the taxonomy & post logic into shorcode.php & shortcode.js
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
        case 'carousel':
            include 'listicals/carousel/carousel.php';
            wp_enqueue_script('carousel-js', '/listicals/carousel/carousel.js', array('jquery'));
            break;
        default:
            include(TAX_SHORTCODE_DIR_PATH . DIRECTORY_SEPARATOR . 'errors/styles/styles.php');
            break;
    }
    ?>
</div>
