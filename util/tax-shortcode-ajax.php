<?php

namespace taxonomous\util;

use Exception;
use stdClass;

/**
 * @throws Exception (good)
 */
function wp_ajax_tax_shortcode_post_types(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (!isset($_GET['data']['postTypes'])) {
                throw new Exception("Invalid Arguments", 422);
            }

            $conditional = (intval($_GET['data']['postTypes']) !== 0) ? ' WHERE id in (' . sanitize_text_field($_GET['data']['postTypes']) . ')' : '';
            $data = $wpdb->get_results($wpdb->prepare("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . $conditional));

            $response->data = $data;
            $response->success = true;
            $response->code = 200;
            $response->message = "Post Types Acquired";
        } else {
            throw new Exception('Invalid Request', 400);
        }
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }

    wp_send_json($response);
}

/**
 * @throws Exception (re-work)
 */
function wp_ajax_tax_shortcode_posts(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['data']['postType']) || !isset($_GET['data']['taxonomies'])) {
                throw new \Exception('Invalid Arguments', 422);
            }

            //sanitize & conditionals
            /* If a post type is provided, we go with that, if none is provided, then we limit ourselves
             * only to the tax_custom_post_types table
             *
             * todo Throwing fatal error
             */
            $postType = (mb_strlen(sanitize_text_field($_GET['data']['postType'][0])) > 0) ?
                ' AND p.post_type=' . sanitize_text_field($_GET['data']['postType'][0]) . ' ':
                ' AND p.post_type IN (' . implode(',',
                    $wpdb->get_results($wpdb->prepare("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME)) . ')');

            /* We first sanitize the array values using map_deep to assign intval to each value
             * Using array filter, we remove 0s (no callback defaults by removing bool false values)
             * Then if the array still has values, we may set up a conditional, sanitizing and removing 0s again
             */
            $taxonomies = (sizeof(array_filter($_GET['data']['taxonomies'])) > 0) ?
                ' AND r.term_taxonomy_id in (' .
                implode(',',array_filter(map_deep($_GET['data']['taxonomies'], 'intval')))
                . ') ' :'';

            /* Taxonomy IDs are from term_taxonomy, meaning we can use term_relationships whose object_id is the post
             * If Taxonomies are 0, then grab all of post type, if post type is also 0 then grab everything from our custom post type table
             */
            $posts = $wpdb->get_results($wpdb->prepare("SELECT * FROM " . $wpdb->prefix . 'term_relationships AS r LEFT JOIN '
                . $wpdb->prefix . 'posts AS p WHERE object_id=ID ' . $postType . $taxonomies));

            //grab meta data and ensure if multiple taxonomies then multiple associations
            /*foreach ($posts as $post) {

            }*/

            $response->success = true;
            $response->code = 200;
            $response->data = $posts;
            $response->message = 'Post Types Acquired';
        } else {
            throw new Exception("Invalid Request", 400);
        }
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }
    wp_send_json($response);
}

/**
 * @throws Exception (good)
 */
function wp_ajax_tax_shortcode_taxonomy_type(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (!isset($_GET['data']['postTypes']) || !isset($_GET['data']['taxonomyTypes'])) {
                throw new Exception("Invalid Arguments", 422);
            }

            //if postType, then and postType if not return nothing
            $conditional = ((intval($_GET['data']['postTypes']) !== 0) ? ' AND R.post_type_id IN (' . $_GET['data']['postTypes'] . ')' : '') .
                //if taxType, then and taxType, if not return nothing
                ((intval($_GET['data']['taxonomyTypes']) !== 0) ? ' AND R.taxonomy_type_id IN (' . $_GET['data']['taxonomyTypes'] . ')' : '');

            $data = $wpdb->get_results($wpdb->prepare("SELECT DISTINCT T.id, T.name FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME
                . " AS R LEFT JOIN " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME . " AS T ON R.taxonomy_type_id = T.id WHERE R.associated=1 AND T.active=1 " . $conditional));

            $response->success = true;
            $response->message = "Got Taxonomy Types";
            $response->data = $data;
        } else {
            throw new Exception("Invalid Request", 400);
        }
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }

    wp_send_json($response);
}

/**
 * @throws Exception (good)
 */
function wp_ajax_tax_shortcode_taxonomy(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['data']['taxType'])) {
                throw new Exception('Invalid Arguments', 422);
            }

            $taxonomies = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "term_taxonomy" . " RIGHT JOIN " . $wpdb->prefix . "terms" .
                " ON " . $wpdb->prefix . "term_taxonomy.term_id=" . $wpdb->prefix . "terms.term_id" . " WHERE " . $wpdb->prefix . "term_taxonomy.taxonomy=\"" . $_GET['data']['taxType'] . "\"");

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomies Acquired!';
            $response->data = $taxonomies;
        } else {
            throw new Exception("Invalid Request", 400);
        }
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }
    wp_send_json($response);
}
