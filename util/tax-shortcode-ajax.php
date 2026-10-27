<?php

namespace taxonomous\util;

use stdClass;

/*
 * todo
 * 1.) Separate post & taxonomy type functions
 * 2.) Rewrite methods for efficiency (aka clean up your previous slop)
 *
 * get posts is the remaining function which needs to be rewritten, plus some javascript on grid.js
 */

/**
 * @throws \Exception (good)
 */
function wp_ajax_tax_shortcode_post_types(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (!isset($_GET['data']['postTypes'])) {
                throw new \Exception("Invalid Arguments", 422);
            }

            $conditional = (intval($_GET['data']['postTypes']) !== 0) ? ' WHERE id in (' . sanitize_text_field($_GET['data']['postTypes']) . ')' : '';
            $data = $wpdb->get_results($wpdb->prepare("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . $conditional));

            $response->data = $data;
            $response->success = true;
            $response->code = 200;
            $response->message = "Post Types Acquired";
        } else {
            throw new \Exception('Invalid Request', 400);
        }
    } catch (\Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }

    wp_send_json($response);
}

/**
 * @throws \Exception (re-work)
 */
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

/**
 * @throws \Exception (good)
 */
function wp_ajax_tax_shortcode_taxonomy_type(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (!isset($_GET['data']['postTypes']) || !isset($_GET['data']['taxonomyTypes'])) {
                throw new \Exception("Invalid Arguments", 422);
            }

            //if postType, then and postType if not return nothing
            $conditional = ((intval($_GET['data']['postTypes']) !== 0) ? ' AND R.post_type_id IN (' . $_GET['data']['postTypes'] . ')': '') .
                //if taxType, then and taxType, if not return nothing
                ((intval($_GET['data']['taxonomyTypes']) !== 0) ? ' AND R.taxonomy_id IN (' . $_GET['data']['taxonomyTypes'] . ')' : '');

            $data = $wpdb->get_results($wpdb->prepare("SELECT DISTINCT T.id, name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME
                . " AS R LEFT JOIN " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " AS T ON R.taxonomy_id = T.id WHERE R.associated=1 AND T.active=1 " . $conditional));

            $response->success = true;
            $response->message = "Got Taxonomy Types";
            $response->data = $data;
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

/**
 * @throws \Exception (good)
 */
function wp_ajax_tax_shortcode_taxonomy(): void
{
    check_ajax_referer('tax_shortcode', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['data']['taxType'])) {
               throw new \Exception('Invalid Arguments', 422);
            }

            $taxonomies = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "term_taxonomy" . " RIGHT JOIN " . $wpdb->prefix . "terms" .
                " ON " . $wpdb->prefix . "term_taxonomy.term_id=" . $wpdb->prefix . "terms.term_id" . " WHERE " . $wpdb->prefix . "term_taxonomy.taxonomy=\"" . $_GET['data']['taxType'] . "\"");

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
