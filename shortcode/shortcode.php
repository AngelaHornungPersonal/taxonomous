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

//[taxonomous grid 1 0 1 1 2 3 4 5 6]
?>
<script>
  STYLE = '<?php echo $atts['style']; ?>';
  FILTERS = '<?php echo ($atts['filters'] == 'true') ? 1 : 0;?>';
  DARKMODE = '<?php echo ($atts['dark'] == true) ? 1 : 0; ?>';
  POSTTYPES = '<?php echo $atts['posttypes']; ?>';
  TAXONOMYTYPES = '<?php echo $atts['taxonomytypes']; ?>';
</script>
<div class="row">
    <?php
    wp_enqueue_style('tax-loader-css');
    switch ($atts['style']) {
        case "grid":
            include 'listicals/grid/grid.php';
            wp_enqueue_script('tax-grid-js');
            break;
        case 'row':
            include 'listicals/row/row.php';
            wp_enqueue_script('tax-row-js');
            break;
        case 'carousel':
            include 'listicals/carousel/carousel.php';
            wp_enqueue_script('tax-carousel-js');
            break;
        default:
            include(TAX_SHORTCODE_DIR_PATH . DIRECTORY_SEPARATOR . 'errors/styles/styles.php');
            break;
    }
    ?>
</div>
