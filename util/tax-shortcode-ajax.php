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
            if (!isset($_GET['data']['taxonomies']) || !isset($_GET['data']['tTypes']) || !isset($_GET['data']['posts'])) {
                throw new \Exception(422, "Invalid Arguments");
            }

            /* No selected posts will load in all custom post types
             * No selected taxonomies will rely on post types to filter content
             * -> post types filter incoming taxonomy types
             * todo set up function which removes terms from posts if a taxonomy type relationship is broken
            */

            $content = [];

            //post conditional
            $postTypes = $wpdb->get_results($wpdb->prepare("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME .
                ((intval($_GET['data']['posts']) > 0) ? " WHERE id IN (" . $_GET['data']['posts'] . ")" : "")));
            $pConditional = (sizeof($postTypes) > 0) ? " p.post_type IN ('" . strtolower(implode("', '",
                    array_column($postTypes, 'name'))) . "')" : '';

            //taxonomy conditional
            $termTaxonomyIds = $wpdb->get_results($wpdb->prepare("SELECT term_taxonomy_id FROM " .
                $wpdb->prefix . "term_taxonomy WHERE term_id IN (" . $_GET['data']['taxonomies'] . ")"));
            $tConditional = ((sizeOf($termTaxonomyIds) > 0 && $_GET['data']['tTypes'] !== 'true') ? ((strlen($pConditional) > 0) ? " AND " : " WHERE ") . "r.term_taxonomy_id IN (" . implode("', '",
                    array_column($termTaxonomyIds, 'term_taxonomy_id')) . ")" : "");

            //grab posts
            $posts = $wpdb->get_results($wpdb->prepare("SELECT * FROM " . $wpdb->prefix . 'term_relationships AS r LEFT JOIN '
                . $wpdb->prefix . 'posts AS p ON r.object_id=p.ID ' . $pConditional . $tConditional));

            foreach ($posts as $post) {
                //ensure if types not passed proper term association quantity
                //grab meta-data (guid, thumbnail, etc)
            }

            $response->success = true;
            $response->code = 200;
            $response->data = $content;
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
