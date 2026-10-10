<?php
namespace taxonomous\util;

use stdClass;

function wp_ajax_tax_posts(): void
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($_POST['data']['item'] != 'delete') {
                if (!isset($_POST['data']['post-name'])) {
                    if ($_POST['data']['item'] == 'name') {
                        $wpdb->update($wpdb->prefix . 'posts', array(
                            'post_type' => sanitize_text_field($_POST['data']['value']),
                        ),
                            array('post_type' => $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name)
                        );
                    }

                    $wpdb->update(TAX_DB_PREFIX . TAX_POST_TABLE_NAME, array(
                        sanitize_text_field($_POST['data']['item']) => ($_POST['data']['value'] === true ? 1 : sanitize_text_field($_POST['data']['value'])),
                        'update_date' => date('Y-m-d H:i:s'),
                    ), array(
                        'id' => intval($_POST['data']['post']),
                    ));

                    $response->message = 'Custom Post Type Updated!';
                } else {
                    if (!isset($_POST['data']['_wpnonce']) || !wp_verify_nonce($_POST['data']['_wpnonce'], 'tax_posts')) {
                        die('Nonce verification failed!');
                    } else {
                        die('Nonce verification succeeded!');
                    }

                    if (empty($_POST['data']['post-name']) || in_array($_POST['data']['post-name'], get_post_types())) {
                        throw new Exception('Bad Name');
                    }
                    $wpdb->insert(TAX_DB_PREFIX . TAX_POST_TABLE_NAME, array(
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

                    //update relationship table
                    updateRelationships();

                    $response->message = 'Custom Post Type Registered!';
                }
            } else {
                //set post to inactive
                $wpdb->update(TAX_DB_PREFIX . TAX_POST_TABLE_NAME, array(
                    'active' => 0,
                ), array(
                    'id' => intval($_POST['data']['post']),
                ));

                $pName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name;

                if (post_type_exists($pName)) {
                    unregister_post_type($pName);
                }

                $response->message = 'Custom Post Type & Posts Deleted!';
            }

            $response->success = true;
            $response->code = 200;
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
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
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } else {
        $response->success = false;
        $response->code = 400;
        $response->message = 'Invalid Request';
    }

    wp_send_json($response);
}

//taxonomy types
function wp_ajax_tax_taxonomy(): void
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (!isset($_POST['data']['item'])) {
                //unset data->item means a new taxonomy form submission
                if (empty($_POST['data']['taxonomy-name']) || in_array($_POST['data']['taxonomy-name'], get_taxonomies())) {
                    throw new Exception('Bad Name');
                }

                $wpdb->insert(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                    'name' => sanitize_text_field($_POST['data']['taxonomy-name']),
                    'hierarchical' => 1,
                    'slug' => sanitize_title($_POST['data']['taxonomy-name']),
                    'active' => 1,
                    'create_date' => date('Y-m-d H:i:s'),
                    'update_date' => date('Y-m-d H:i:s')
                ));

                //update relationships table
                updateRelationships();

                $response->message = 'Custom Taxonomy Registered!';
            } else {
                if ($_POST['data']['item'] === 'name') {
                    //update taxonomy types to maintain data parody when updating names
                    $wpdb->update($wpdb->prefix . 'term_taxonomy', array(
                        'taxonomy' => sanitize_text_field($_POST['data']['value'])
                    ), array(
                        'taxonomy' => $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE id=" . intval($_POST['data']['taxonomy']))[0]->name
                    ));

                    $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                        'name' => sanitize_text_field($_POST['data']['value']),
                        'slug' => sanitize_title($_POST['data']['value']),
                        'update_date' => date('Y-m-d H:i:s')
                    ), array(
                        'id' => intval($_POST['data']['taxonomy']),
                    ));
                } else {
                    if ($_POST['data']['item'] == 'delete') {
                        //delete taxonomy
                        $tName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE id=" . intval($_POST['data']['taxonomy']))[0]->name;

                        if (!taxonomy_exists($tName)) {
                            throw new \Exception('Taxonomy Not Found');
                        }

                        unregister_taxonomy($tName);
                    } else {
                        //update non-name taxonomy attribute
                        $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                            $_POST['data']['item'] => $_POST['data']['value']
                        ), array(
                            'id' => intval($_POST['data']['taxonomy']),
                        ));
                    }
                }

                $response->message = 'Custom Taxonomy Updated!';
            }

            $response->success = true;
            $response->code = 200;
        } catch (\Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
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
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    }

    wp_send_json($response);
}

function wp_ajax_tax_relationships(): void
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (!isset($_POST['data']['relationships'])) {
                throw new Exception('Missing Required Parameters');
            }

            foreach ($_POST['data']['relationships'] as $relationship) {
                if (!empty($wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" .
                    intval($relationship[0]) . " AND post_type_id=" . intval($relationship[1])))) {
                    //relationship exists, update it
                    $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME, array(
                        'associated' => intval($relationship[2]),
                        'update_date' => date('Y-m-d H:i:s')
                    ), array(
                        'taxonomy_id' => intval($relationship[0]),
                        'post_type_id' => intval($relationship[1])
                    ));
                } else {
                    //create new relationship
                    $wpdb->insert(TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME, array(
                        'taxonomy_id' => intval($relationship[0]),
                        'post_type_id' => intval($relationship[1]),
                        'associated' => intval($relationship[2]),
                        'create_date' => date('Y-m-d H:i:s'),
                        'update_date' => date('Y-m-d H:i:s')
                    ));
                }
            }

            $response->success = true;
            $response->message = 'Relationships Updated';
            $response->code = 200;
        } catch (\Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
            if (!isset($_GET['data']['taxonomy_id']) && !isset($_GET['data']['post_type_id'])) {
                $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME);
            } else {
                if (isset($_GET['data']['taxonomy_id'])) {
                    if (isset($_GET['data']['post_type_id'])) {
                        //both tax & post id
                        $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" . intval($_GET['data']['taxonomy_id']) . " AND post_type_id=" . $_GET['data']['post_type_id']);
                    } else {
                        //only tax id
                        $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " LEFT JOIN " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME .
                            " ON " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . ".post_type_id=" . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . ".id WHERE taxonomy_id=" . intval($_GET['data']['taxonomy_id']));
                    }
                } else {
                    //only post id
                    $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE post_type_id=" . intval($_GET['data']['post_type_id']));
                }
            }

            $response->data = $data;
        } catch (\Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }

        $response->success = true;
        $response->code = 200;
    } else {
        $response->success = false;
        $response->code = 400;
        $response->message = 'Invalid Request';
    }

    wp_send_json($response);
}

/* non ajax functions */
/**
 * @throws Exception
 */
function updateRelationShips () {
    global $wpdb;

    try {
        $posts = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME);
        $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME);

        foreach ($posts as $post) {
            foreach ($taxonomies as $taxonomy) {
                //$data = sizeOf($wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" . $taxonomy->id . " AND post_id=" . $post->id));
                if ($wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" . $taxonomy->id . " AND post_type_id=" . $post->id) == null) {
                    $taxonomyId = intval($taxonomy->id);
                    $postId = intval($post->id);

                    $wpdb->insert(TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME, array(
                        'taxonomy_id' => intval($taxonomy->id),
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
/**
 * @throws Exception
 */
function get_tax_posts()
{
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE active=1");
    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}

function get_tax_taxonomies()
{
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE active=1");
    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}

function get_tax_taxonomy_post_types(int $id)
{
    global $wpdb;

    try {
        $data = [];

        foreach($wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . " RIGHT JOIN " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " on " .
        TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . ".post_type_id = " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . ".ID WHERE " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . ".taxonomy_id = " . $id . " AND associated=1") as $post) {
            array_push($data, mb_strtolower($post->name));
        }

        return $data;
    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}

