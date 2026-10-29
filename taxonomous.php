<?php
/*
 * Plugin Name: Taxonomous
 * Description: A post type and taxonomy manager for Wordpress
 * Requires at least: 7.0
 * Requires PHP: 8.0.0
 * Author: Angela Hornung
 * Prefix: tax
 */

namespace taxonomous;

//load classes and configs (namespace not required since we're calling via their literal directory
/*use function taxonomous\util\tax_activate_db;
use function taxonomous\util\wp_ajax_tax_post_types;
use function taxonomous\util\wp_ajax_tax_relationships;
use function taxonomous\util\wp_ajax_tax_shortcode_posts;
use function taxonomous\util\wp_ajax_tax_shortcode_taxonomy;
use function taxonomous\util\wp_ajax_tax_shortcode_taxonomy_type;
use function taxonomous\util\wp_ajax_tax_taxonomy_types;*/

require_once(dirname(__FILE__) . DIRECTORY_SEPARATOR . 'taxonomousConfig.php');
require_once(TAX_UTIL_DIR_PATH . DIRECTORY_SEPARATOR . 'tax-db.php');
require_once(TAX_UTIL_DIR_PATH . DIRECTORY_SEPARATOR . 'tax-ajax.php');
require_once(TAX_UTIL_DIR_PATH . DIRECTORY_SEPARATOR . 'tax-shortcode-ajax.php');

//hooks
register_activation_hook(__FILE__, TAX_ROOT_NAMESPACE . 'tax_activate');
register_deactivation_hook(__FILE__, TAX_ROOT_NAMESPACE . 'tax_deactivate');
register_uninstall_hook(__FILE__, TAX_ROOT_NAMESPACE . 'tax_uninstall');

//wordpress actions
add_action('init', TAX_ROOT_NAMESPACE . 'tax_init');
add_action('admin_menu', TAX_ROOT_NAMESPACE . 'tax_admin_menu');
add_action('admin_enqueue_scripts', TAX_ROOT_NAMESPACE . 'tax_enqueue_scripts');     //for front end
add_action('wp_enqueue_scripts', TAX_ROOT_NAMESPACE . 'tax_enqueue_scripts');        //for back end

//administrative ajax actions
add_action('wp_ajax_tax_post_types', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_post_types');
add_action('wp_ajax_tax_taxonomy_types', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_taxonomy_types');
add_action('wp_ajax_tax_relationships', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_relationships');

//shortcode ajax actions
add_action('wp_ajax_tax_shortcode_posts', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_posts');
add_action('wp_ajax_nopriv_tax_shortcode_posts', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_posts');
add_action('wp_ajax_tax_shortcode_post_types', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_post_types');
add_action('wp_ajax_nopriv_tax_shortcode_post_types', TAX_UTIL_NAMESPACE .'wp_ajax_tax_shortcode_post_types');
add_action('wp_ajax_tax_shortcode_taxonomy', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_taxonomy');
add_action('wp_ajax_nopriv_tax_shortcode_taxonomy', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_taxonomy');
add_action('wp_ajax_tax_shortcode_taxonomy_type', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_taxonomy_type');
add_action('wp_ajax_nopriv_tax_shortcode_taxonomy_type', TAX_UTIL_NAMESPACE . 'wp_ajax_tax_shortcode_taxonomy_type');

//shortcode actions

/**
 * @throws Exception
 */
function tax_activate(): void
{
    if (!\taxonomous\util\tax_activate_db()) {
        throw new Exception('DB failed to initialize');
    }
}

function tax_deactivate() : void
{
    //deregister & dequeue plugin scripts
    foreach (TAX_PLUGIN_SCRIPTS as $script) {
        wp_deregister_script($script);
        wp_dequeue_script($script);
    }
}

/**
 * @throws \Exception
 */
function tax_init() : void
{
    foreach (\taxonomous\util\get_tax_post_types() as $post) {
        register_post_type($post->name, array(
                'labels' => array('name' => $post->name . 's', 'singular_name' => $post->name, 'menu_name' => $post->name . 's', 'add_new' => 'Add New ' . $post->name, 'add_new_item' => 'Add New ' . $post->name, 'new_item' => 'New ' . $post->name, 'edit_item' => 'Edit ' . $post->name, 'view_item' => 'View ' . $post->name, 'all_items' => 'All ' . $post->name . 's'),
                'public' => true,
                'has_archive' => true,
                'show_in_rest' => true,
                'supports' => [((intval($post->title == 1) ? 'title' : '')), ((intval($post->editor == 1) ? 'editor' : '')), ((intval($post->author == 1) ? 'author' : '')),
                        ((intval($post->thumbnail == 1) ? 'thumbnail' : '')), ((intval($post->excerpt == 1) ? 'excerpt' : '')), ((intval($post->pageAttributes == 1) ? 'page-attributes' : ''))]
        ));
    }

    foreach (\taxonomous\util\get_tax_taxonomy_types() as $tax) {
        register_taxonomy($tax->name, \taxonomous\util\get_tax_taxonomy_post_types($tax->id), array(
                'labels' => array('name' => $tax->name, 'singular_name' => $tax->name, 'menu_name' => $tax->name, 'add_new' => 'Add New ' . $tax->name, 'add_new_item' => 'Add New ' . $tax->name, 'new_item' => 'New ' . $tax->name, 'edit_item' => 'Edit ' . $tax->name, 'view_item' => 'View ' . $tax->name, 'all_items' => 'All ' . $tax->name),
                'hierarchical' => true,
                'rewrite' => array('slug' => $tax->name),
                'show_in_rest' => true,
        ));
    }
}

function tax_uninstall() : void
{
    //request user to backup their data
}

function tax_enqueue_scripts() : void
{
    /* bootstrap */
    wp_enqueue_style('tax-bootstrap-css', TAX_ASSETS_URL . '/style/bootstrap/css/taxonomous-bootstrap.css');
    wp_enqueue_script('tax-bootstrap-js', TAX_ASSETS_URL . '/style/bootstrap/js/bootstrap.js');

    /* toastr */
    wp_enqueue_style('tax-toastr-css', TAX_ASSETS_URL . '/toastr/build/toastr.css');
    wp_enqueue_script('tax-toastr-js', TAX_ASSETS_URL . '/toastr/build/toastr.min.js');

    /* loader */
    wp_register_style('tax-loader-css', TAX_ASSETS_URL . '/loader/loader.css');

    /* admin js */
    //wp_register_script('tax-admin-js', TAX_ADMIN_URL . '/admin.js');
    wp_register_script('tax-form-js', TAX_ADMIN_URL . '/partial/forms/forms.js');
    wp_register_script('tax-post-js', TAX_ADMIN_URL . '/partial/posts/posts.js');
    wp_register_script('tax-taxonomy-js', TAX_ADMIN_URL . '/partial/taxonomy/taxonomy.js');

    /* shortcode js */
    //wp_register_script('tax-shortcode-js', TAX_SHORTCODE_URL . '/shortcode.js');
    wp_register_script('tax-carousel-js', TAX_SHORTCODE_URL . '/listicals/carousel/carousel.js');
    wp_register_script('tax-grid-js', TAX_SHORTCODE_URL . '/listicals/grid/grid.js');
    wp_register_script('tax-row-js', TAX_SHORTCODE_URL . '/listicals/row/row.js');
}

function tax_admin_menu() : void
{
    add_menu_page(
            'Taxonomous',
            'Taxonomous',
            'manage_options',
            'taxonomous',
            TAX_ROOT_NAMESPACE . 'tax_admin_page'
    );
}

function tax_admin_page() : void
{
    ?>
    <div class="wrap">
        <div class="taxonomy-wrapper">
            <?php include(TAX_ADMIN_DIR_PATH . DIRECTORY_SEPARATOR . 'admin.php'); ?>
        </div>
    </div>
    <?php
}

/* Shortcode */
add_shortcode('taxonomous', TAX_ROOT_NAMESPACE . 'tax_shortcode');
function tax_shortcode($atts) : void
{
    /**
     * $atts array breakdown
     * [0]: style indicator (grid: grid, list: list, carousel: carousel)
     * [1]: present the taxonomy select filters (1: yes, 0: no)
     * [2]: dark mode (1: yes, 0: no) - not currently implemented
     * [3]: post type id (0: all)
     * [4-beyond]: taxonomy ids (0: all)
     */
    if (sizeOf($atts) < 3) {
        ?>
        <div class="wrap">
            <div class="taxonomy-wrapper">
                <?php include(TAX_SHORTCODE_DIR_PATH . DIRECTORY_SEPARATOR . 'errors/attributes/attributes.php'); ?>
            </div>
        </div>
        <?php
    } else {
        $style = $atts[0];
        ?>
        <div class="wrap">
            <div class="taxonomy-wrapper">
                <?php include(TAX_SHORTCODE_DIR_PATH . DIRECTORY_SEPARATOR . 'shortcode.php'); ?>
            </div>
        </div>
        <?php
    }
}