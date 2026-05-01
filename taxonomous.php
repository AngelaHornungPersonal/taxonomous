<?php
/*
 * Plugin Name: Taxonomous
 * Description: A post type and taxonomy manager for Wordpress
 * Requires at least: 5.2
 * Requires PHP: 8.0.0
 * Author: Angela Hornung
 * Prefix: tax
 */

//load classes and configs
require_once(dirname(__FILE__) . DIRECTORY_SEPARATOR . 'taxonomousConfig.php');

register_activation_hook(__FILE__, 'tax_activate');
register_deactivation_hook(__FILE__, 'tax_deactivate');
register_uninstall_hook(__FILE__, 'tax_uninstall');

add_action('admin_menu', 'tax_admin_menu');

function tax_activate()
{
    //todo implement initialization
}

function tax_deactivate()
{
    //todo implement back up request
}

function tax_uninstall()
{
    //todo implement clean up
}

function tax_admin_menu()
{
    add_menu_page(
        'Taxonomous',
        'Taxonomous',
        'manage_options',
        'taxonomous',
        'tax_admin_page',
    );
}

function tax_admin_page()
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

function tax_shortcode($atts)
{

}
