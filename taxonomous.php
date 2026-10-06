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

//define namespaces for plugin
const root = 'taxonomous\\';
const util = 'taxonomous\\util\\';

//load classes and configs (namespace not required since we're calling via their literal directory
require_once(dirname(__FILE__) . DIRECTORY_SEPARATOR . 'taxonomousConfig.php');
require_once(TAX_UTIL_DIR_PATH . DIRECTORY_SEPARATOR . 'tax-db.php');
require_once(TAX_UTIL_DIR_PATH . DIRECTORY_SEPARATOR . 'tax-ajax.php');

//hooks
register_activation_hook(__FILE__, 'tax_activate');
register_deactivation_hook(__FILE__, 'tax_deactivate');
register_uninstall_hook(__FILE__, 'tax_uninstall');

//actions
add_action('init', root . 'tax_init');
add_action('admin_menu', root . 'tax_admin_menu');
add_action('admin_enqueue_scripts', root . 'tax_enqueue_scripts');     //for front end
add_action('wp_enqueue_scripts', root . 'tax_enqueue_scripts');        //for back end

//ajax actions
add_action('wp_ajax_tax_posts', util . 'wp_ajax_tax_posts');
add_action('wp_ajax_tax_taxonomy', util . 'wp_ajax_tax_taxonomy');
add_action('wp_ajax_tax_relationships', util . 'wp_ajax_tax_relationships');

/**
 * @throws Exception
 */
function tax_activate(): void
{
    if (!tax_activate_db()) {
        throw new Exception('DB failed to initialize');
    }
}

function tax_deactivate() : void
{
    //todo implement backup request
}

function tax_init() : void
{
    //todo hide logic in tax-ajax
    foreach (\taxonomous\util\get_tax_posts() as $post) {
        register_post_type($post->name, array(
                'labels' => array('name' => $post->name . 's', 'singular_name' => $post->name, 'menu_name' => $post->name . 's', 'add_new' => 'Add New ' . $post->name, 'add_new_item' => 'Add New ' . $post->name, 'new_item' => 'New ' . $post->name, 'edit_item' => 'Edit ' . $post->name, 'view_item' => 'View ' . $post->name, 'all_items' => 'All ' . $post->name . 's'),
                'public' => true,
                'has_archive' => true,
                'show_in_rest' => true,
                'supports' => [((intval($post->title == 1) ? 'title' : '')), ((intval($post->editor == 1) ? 'editor' : '')), ((intval($post->author == 1) ? 'author' : '')),
                        ((intval($post->thumbnail == 1) ? 'thumbnail' : '')), ((intval($post->excerpt == 1) ? 'excerpt' : '')), ((intval($post->pageAttributes == 1) ? 'page-attributes' : ''))]
        ));
    }

    foreach (\taxonomous\util\get_tax_taxonomies() as $tax) {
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
    //todo implement clean up
}

function tax_enqueue_scripts() : void
{
    /* bootstrap */
    wp_enqueue_style('bootstrap-css', TAX_ASSETS_URL . '/style/bootstrap/css/taxonomous-bootstrap.css');
    wp_enqueue_script('bootstrap-js', TAX_ASSETS_URL . '/style/bootstrap/js/bootstrap.js');

    /* toastr */
    wp_enqueue_style('toastr-css', TAX_ASSETS_URL . '/toastr/build/toastr.css');
    wp_enqueue_script('toastr-js', TAX_ASSETS_URL . '/toastr/build/toastr.min.js');

    /* multi-select */
    wp_enqueue_script('multiselect-js', TAX_ASSETS_URL . '/multi-select-dropdown/select-checklist.js');
}

function tax_admin_menu() : void
{
    add_menu_page(
            'Taxonomous',
            'Taxonomous',
            'manage_options',
            'taxonomous',
            root . 'tax_admin_page'
    );
}

function tax_admin_page() : void
{
    ?>
    <div class="wrap">
        <div class="taxonomy-wrapper">
            <?php include(TAX_ADMIN_DIR_PATH . DIRECTORY_SEPARATOR . 'admin.php'); ?>
            <?php wp_enqueue_script('admin-js', TAX_ADMIN_URL . '/admin.js', array('jquery')); ?>
        </div>
    </div>
    <?php
}

/* Shortcode */
add_shortcode('taxonomous', root . 'tax_shortcode');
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
        //unset($atts[0]);    //this is done for js purposes and my sanity, because otherwise my arrays have to start at 1
        ?>
        <div class="wrap">
            <div class="taxonomy-wrapper">
                <?php include(TAX_SHORTCODE_DIR_PATH . DIRECTORY_SEPARATOR . 'shortcode.php'); ?>
                <?php wp_enqueue_script('shortcode-js', TAX_SHORTCODE_URL . '/shortcode.js', array('jquery')); ?>
            </div>
        </div>
        <?php
    }
}