<?php

namespace taxonomous;

/* Global General Config */
define('TAX_PLUGIN_NAME', 'Taxonomous');
define('TAX_PLUGIN_SLUG', 'taxonomous');
define('TAX_PLUGIN_VERSION', '0.0.1');
define('TAX_PLUGIN_SCRIPTS', ['tax-form-js', 'tax-post-js', 'tax-taxonomy-js', 'tax-carousel-js', 'tax-grid-js', 'tax-row-js',
    'tax-bootstrap-css', 'tax-bootstrap-js', 'tax-toastr-css', 'tax-toastr-js']);

/* Global File Paths */
define('TAX_ROOT_DIR_NAME', 'taxonomous');
define('TAX_ROOT_DIR_PATH', plugin_dir_path( __FILE__ ));
define('TAX_ADMIN_DIR_PATH', TAX_ROOT_DIR_PATH . 'admin');
define('TAX_ASSETS_DIR_PATH', TAX_ROOT_DIR_PATH . 'assets');
define('TAX_EMAIL_DIR_PATH', TAX_ROOT_DIR_PATH . 'email');
define('TAX_SHORTCODE_DIR_PATH', TAX_ROOT_DIR_PATH . 'shortcode');
define('TAX_UTIL_DIR_PATH', TAX_ROOT_DIR_PATH . 'util');

/* Global Namespaces */
define('TAX_ROOT_NAMESPACE', TAX_ROOT_DIR_NAME . '\\');
define('TAX_UTIL_NAMESPACE', TAX_ROOT_NAMESPACE . 'util' . '\\');

/* Global Directory URLS */
define('TAX_ROOT_DIR_URL', plugin_dir_url( __FILE__ ));
define('TAX_ADMIN_URL', plugin_dir_url( __FILE__ ) . 'admin');
define('TAX_ASSETS_URL', plugin_dir_url( __FILE__ ) . 'assets');
define('TAX_EMAIL_URL', plugin_dir_url( __FILE__ ) . 'email');
define('TAX_SHORTCODE_URL', plugin_dir_url( __FILE__ ) . 'shortcode');
define('TAX_UTIL_URL', plugin_dir_url(__FILE__) . 'util');

/* Global Database Details */
global $wpdb;
define('TAX_PLUGIN_PREFIX', 'tax');
define('TAX_DB_PREFIX', 'tax_');
define('TAX_POST_TABLE_NAME', 'custom_posts');
define('TAX_TAXONOMY_TABLE_NAME', 'custom_taxonomies');
define('TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME', 'custom_taxonomies_relationships');
