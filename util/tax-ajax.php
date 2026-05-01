<?php

/**
 * @return false|string
 *
 */
function wp_ajax_tax_postType () {
    global $wpdb;

    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (!isset($_POST['post_type_name']) || empty($_POST['post_type_name'])) {
                throw new Exception( 'Missing Required Parameters' );
            }

            $pName = sanitize_text_field( $_POST['post_type_name'] );
            register_post_type($pName, array(
                'labels' => array('name' => $pName . 's', 'singular_name' => $pName, 'menu_name' => $pName . 's', 'add_new' => 'Add New ' . $pName, 'add_new_item' => 'Add New ' . $pName, 'new_item' => 'New ' . $pName, 'edit_item' => 'Edit ' . $pName, 'view_item' => 'View ' . $pName, 'all_items' => 'All ' . $pName . 's'),
                'public' => true,
                'has_archive' => true,
                'show_in_rest' => true,
                'supports' => array('title', 'editor', 'author', 'thumbnail', 'excerpt', 'page-attributes')
            ));

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Post Type Registered!';
        } catch ( Exception $e ) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        try {
            unregister_post_type( sanitize_text_field( $_POST['post_type_name'] ) );
            //todo call a method to clean up all remaining posts of that type

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Post Type Unregistered!';
        } catch ( Exception $e ) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }

    } else {
        $response->success = false;
        $response->code = 400;
        $response->message = 'Incorrect Request Type';
    }

    return wp_json_encode( $response );
}

/**
 * @return false|string
 * @throws Exception
 */
function wp_ajax_tax_taxonomy () {
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['taxonomy_name']) || !isset($_POST['taxonomy_type'])) {
            throw new Exception( 'Missing Required Parameters' );
        }

        try {
            $tName = sanitize_text_field( $_POST['taxonomy_name'] );
            $tType = sanitize_text_field( $_POST['taxonomy_type'] );
            register_taxonomy($tName, $tType, array(
                'labels' => array('name' => $tName . 's', 'singular_name' => $tName, 'menu_name' => $tName . 's', 'add_new' => 'Add New ' . $tName, 'add_new_item' => 'Add New ' . $tName, 'new_item' => 'New ' . $tName, 'edit_item' => 'Edit ' . $tName, 'view_item' => 'View ' . $tName, 'all_items' => 'All ' . $tName . 's'),
                'hierarchical' => true,
                'rewrite' => array('slug' => $tName),
                'show_in_rest' => true,
            ));

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomy Registered!';
        } catch ( Exception $e ) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        try {
            unregister_taxonomy( sanitize_text_field( $_POST['taxonomy_name'] ) );
            //todo create method to clean up unregistered taxonomy

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomy Unregistered!';
        } catch ( Exception $e ) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    }

    return wp_json_encode( $response );
}