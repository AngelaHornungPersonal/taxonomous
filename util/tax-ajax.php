<?php

namespace taxonomous\util;

use Exception;
use stdClass;

/**
 * @return void
 * @throws Exception
 */
function wp_ajax_tax_post_types(): void
{
    check_ajax_referer('tax_posts', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //new post or update
            if (isset($_POST['data']['post'])) {
                //update posts table if name being updated so we don't lose posts
                if ($_POST['data']['item'] == 'name') {
                    $wpdb->update($wpdb->prefix . 'posts', array(
                        'post_type' => sanitize_text_field($_POST['data']['value']),
                    ),
                        array('post_type' => $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name)
                    );
                }

                $wpdb->update(TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME, array(
                    sanitize_text_field($_POST['data']['item']) => ($_POST['data']['value'] === true ? 1 : sanitize_text_field($_POST['data']['value'])),
                    'update_date' => date('Y-m-d H:i:s'),
                ), array(
                    'id' => intval($_POST['data']['post']),
                ));

                $response->message = 'Custom Post Type Updated!';
            } else {
                if (empty($_POST['data']['post-name']) || in_array($_POST['data']['post-name'], get_post_types())) {
                    throw new Exception('Bad Name', 422);
                }
                $wpdb->insert(TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME, array(
                    'name' => str_replace(' ', '', sanitize_text_field($_POST['data']['post-name'])),
                    'title' => 1,
                    'editor' => 1,
                    'author' => 1,
                    'thumbnail' => 1,
                    'excerpt' => 1,
                    'pageAttributes' => 1,
                    'active' => 1,
                    'create_date' => date('Y-m-d H:i:s'),
                    'update_date' => date('Y-m-d H:i:s')
                ));

                updateRelationships();
                $response->message = 'Custom Post Type Registered!';
            }
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
            //grab post types
            $posts = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME);

            $response->data = $posts;
            $response->message = 'Post Types Acquired';
        } else {
            throw new Exception("Invalid Request", 400);
        }

        $response->success = true;
        $response->code = 200;
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }
    wp_send_json($response);
}

/**
 * @return void
 * @throws Exception
 */
function wp_ajax_tax_taxonomy_types(): void
{
    check_ajax_referer('tax_taxonomy', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //new or update
            if (isset($_POST['data']['taxonomy'])) {
                //update taxonomy table so name changes don't lose content
                if ($_POST['data']['item'] == 'name') {
                    $wpdb->update($wpdb->prefix . 'term_taxonomy', array(
                        'taxonomy' => sanitize_text_field($_POST['data']['value'])
                    ), array(
                        'taxonomy' => $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME . " WHERE id=" . intval($_POST['data']['taxonomy']))[0]->name
                    ));
                }

                $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME, array(
                    sanitize_text_field($_POST['data']['item']) => ($_POST['data']['value'] === true ? 1 : sanitize_text_field($_POST['data']['value'])),
                    'update_date' => date('Y-m-d H:i:s'),
                ), array(
                    'id' => intval($_POST['data']['taxonomy']),
                ));

                $response->message = 'Custom Taxonomy Type Updated!';
            } else {
                if (empty($_POST['data']['taxonomy-name']) || in_array($_POST['data']['taxonomy-name'], get_taxonomies())) {
                    throw new Exception('Bad Name');
                }

                $wpdb->insert(TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME, array(
                    'name' => sanitize_text_field($_POST['data']['taxonomy-name']),
                    'hierarchical' => 1,
                    'slug' => sanitize_title($_POST['data']['taxonomy-name']),
                    'active' => 1,
                    'create_date' => date('Y-m-d H:i:s'),
                    'update_date' => date('Y-m-d H:i:s')
                ));

                updateRelationships();
                $response->message = 'Custom Taxonomy Registered!';
            }
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $taxTypes = $wpdb->get_results('SELECT * FROM ' . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME);

            $response->data = $taxTypes;
            $response->message = 'Taxonomies Acquired';
        } else {
            throw new Exception("Invalid Request", 400);
        }

        $response->success = true;
        $response->code = 200;
    } catch (Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }

    wp_send_json($response);
}

function wp_ajax_tax_relationships(): void
{
    check_ajax_referer('tax_taxonomy', '_wpnonce');

    global $wpdb;
    $response = new stdClass();

    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['data']['relationships'])) {
                throw new \Exception('Invalid Arguments', 422);
            }

            foreach ($_POST['data']['relationships'] as $relationship) {
                $wpdb->update(TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME, array(
                    'associated' => intval($relationship[1])
                ), array(
                    'id' => intval($relationship[0])
                ));
            }

        } else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            if (!isset($_GET['data']['taxonomy_id'])) {
                throw new \Exception('Invalid Arguments', 422);
            }

            $relationships = $wpdb->get_results("SELECT r.id, associated, name FROM "
                . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " AS r LEFT JOIN " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME
                . " AS p ON r.post_type_id=p.id WHERE r.taxonomy_type_id=" . intval($_GET['data']['taxonomy_id']));

            $response->data = $relationships;
            $response->message = 'Relationships Acquired';
        } else {
            throw new \Exception('Invalid Request', 400);
        }

        $response->success = true;
        $response->code = 200;
    } catch (\Exception $e) {
        $response->success = false;
        $response->code = $e->getCode();
        $response->message = $e->getMessage();
    }

    wp_send_json($response);
}

/* internal functions */
/**
 * @throws Exception
 */
function updateRelationShips(): void
{
    global $wpdb;

    try {
        $posts = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME);
        $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME);

        foreach ($posts as $post) {
            foreach ($taxonomies as $taxonomy) {
                if ($wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_type_id=" . $taxonomy->id . " AND post_type_id=" . $post->id) == null) {
                    $wpdb->insert(TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME, array(
                        'taxonomy_type_id' => intval($taxonomy->id),
                        'post_type_id' => intval($post->id),
                        'associated' => 0,
                        'create_date' => date('Y-m-d H:i:s'),
                        'update_date' => date('Y-m-d H:i:s')
                    ));
                }
            }
        }
    } catch (Exception $e) {
        throw new Exception($e);
    }
}

/* taxonomous.php registration functions */

/**
 * @throws Exception
 */
function get_tax_post_types(): ?array
{
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . " WHERE active=1");
    } catch (Exception $e) {
        throw new Exception($e->getMessage());
    }
}

/**
 * @throws Exception
 */
function get_tax_taxonomy_types(): ?array
{
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME . " WHERE active=1");
    } catch (Exception $e) {
        throw new Exception($e->getMessage());
    }
}

function get_tax_taxonomy_post_types(int $id)
{
    global $wpdb;

    try {
        $data = [];

        foreach ($wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " RIGHT JOIN " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . " on " .
            TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . ".post_type_id = " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . ".ID WHERE " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . ".taxonomy_id = " . $id . " AND associated=1") as $post) {
            array_push($data, mb_strtolower($post->name));
        }

        return $data;
    } catch (Exception $e) {
        throw new Exception($e->getMessage());
    }
}

