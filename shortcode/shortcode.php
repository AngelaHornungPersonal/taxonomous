<?php
//todo, determine if we can consolidate the taxonomy & post logic into shorcode.php & shortcode.js

/**
 * $atts array breakdown
 * [0]: style indicator (grid: grid, list: list, carousel: carousel)
 * [1]: present the taxonomy select filters (1: yes, 0: no)
 * [2]: dark mode (1: yes, 0: no) - not currently implemented
 * [3]: post type id (0: all)
 * [4-beyond]: taxonomy ids (0: all)
 */

$presentation = intval($atts[1]);
?>
<script>
  TAX_AJAX_URL = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';
  PRESENTATION = '<?php echo intval($atts[1]); ?>';
  DARKMODE = '<?php echo intval($atts[2]); ?>';
  POSTTYPE = '<?php echo intval($atts[3]); ?>';

  TAXONOMIES = '<?php echo implode(',', array_slice($atts, 4, sizeof($atts))); ?>';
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
