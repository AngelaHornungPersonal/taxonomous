<?php

namespace taxonomous\util;

use stdClass;

function wp_ajax_tax_shortcode_posts(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $posts = [];
            if (!isset($_GET['data']['isPost'])) {
                //grab post types
                $conditional = ((isset($_GET['data']['active']) ? " WHERE active=" . intval($_GET['data']['active']) .
                    ((isset($_GET['data']['postId']) && intval($_GET['data']['postId']) !== 0) ? " AND id=" . intval($_GET['data']['postId']) : "") :
                    ((isset($_GET['data']['postId']) && intval($_GET['data']['postId']) !== 0) ? " WHERE id=" . intval($_GET['data']['postId']) : "")));
                $posts = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . $conditional);
            } else {
                //grab post ids
                if (!isset($_GET['data']['taxonomyId'])) {
                    $selection = 'ID';
                    $conditional = (isset($_GET['data']['postType']) && $_GET['data']['postType'] !== '0') ? "posts WHERE post_type = \"" . $_GET['data']['postType'] . "\"" : "posts";
                } else {
                    $selection = 'object_id';
                    $conditional = "term_relationships WHERE term_taxonomy_id IN (" . implode(',', $_GET['data']['taxonomyId']) . ")" . " GROUP BY object_id HAVING COUNT(object_id) >= " . sizeOf($_GET['data']['taxonomyId']);
                }

                $ids = $wpdb->get_results("SELECT " . $selection . " FROM " . $wpdb->prefix . $conditional);

                foreach ($ids as $id) {
                    //todo implement ordering logic
                    $value = ((!isset($_GET['data']['taxonomyId'])) ? intval($id->ID) : intval($id->object_id));
                    $post = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "posts" .
                        (($_GET['data']['postType'] !== '0' && $_GET['data']['postType'] !== null ? " WHERE ID = " . $value . " AND post_type = \"" . $_GET['data']['postType'] . "\""
                            : " WHERE ID = " . $value)));
                    $thumbnail = $wpdb->get_results("SELECT p.guid FROM " . $wpdb->prefix . "posts p INNER JOIN " . $wpdb->prefix .
                        "postmeta pm ON p.ID = pm.meta_value WHERE pm.post_id = " . $value . " AND pm.meta_key='_thumbnail_id'");

                    if ($wpdb->get_results("SELECT active FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE name=\"" . $post[0]->post_type . "\"")[0]->active == 1) {
                        array_push($posts, array($post, $thumbnail));
                    }
                }
            }
            $response->success = true;
            $response->code = 200;
            $response->data = $posts;
            $response->message = 'Post Types Acquired';
        } else {
            throw new \Exception("Invalid Request", 400);
        }
    } catch (\Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }
    wp_send_json($response);
}

function wp_ajax_tax_shortcode_taxonomy(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['data']['isTax'])) {
                //grab taxonomy types postId, taxId
                if (!isset($_GET['data']['postId']) || intval($_GET['data']['postId']) === 0) {
                    //we're grabbing everything for the admin panel
                    $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME .
                        ((isset($_GET['data']['taxId']) && intval($_GET['data']['taxId']) !== 0) ? " WHERE id=" . intval($_GET['data']['taxId']) : ''));
                } else {
                    //we're grabbing by postId
                    $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME .
                        " r INNER JOIN " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " t ON r.taxonomy_id=t.id WHERE post_type_id=" . intval($_GET['data']['postId']) . " AND r.associated=1 AND t.active=1" .
                        ((isset($_GET['data']['taxId']) && intval($_GET['data']['taxId']) !== 0) ? " AND taxonomy_id=" . intval($_GET['data']['taxId']) : ''));
                }
            } else {
                //grab taxonomies
                if (!isset($_GET['data']['taxId'])) {
                    if (!isset($_GET['data']['taxType'])) {
                        $taxonomies = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "terms");
                    } else {
                        $taxonomies = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "term_taxonomy" . " RIGHT JOIN " . $wpdb->prefix . "terms" .
                            " ON " . $wpdb->prefix . "term_taxonomy.term_id=" . $wpdb->prefix . "terms.term_id" . " WHERE " . $wpdb->prefix . "term_taxonomy.taxonomy=\"" . $_GET['data']['taxType'] . "\"");
                    }
                } else {
                    $taxonomies = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "terms" . " WHERE id=" . intval($_GET['data']['taxId']));
                }
            }

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomies Acquired!';
            $response->data = $taxonomies;
        } else {
            throw new \Exception("Invalid Request", 400);
        }
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }
    wp_send_json($response);
}
