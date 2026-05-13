<?php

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
                    ), array(
                        'id' => intval($_POST['data']['post']),
                    ));

                    $response->message = 'Custom Post Type Updated!';
                } else {
                    if (empty($_POST['data']['post-name'])) {
                        throw new Exception('Missing Required Parameters');
                    }
                    $wpdb->insert(TAX_DB_PREFIX . TAX_POST_TABLE_NAME, array(
                        'name' => sanitize_text_field($_POST['data']['post-name']),
                        'title' => 1,
                        'editor' => 1,
                        'author' => 1,
                        'thumbnail' => 1,
                        'excerpt' => 1,
                        'pageAttributes' => 1,
                        'create_date' => date('Y-m-d H:i:s'),
                        'update_date' => date('Y-m-d H:i:s')
                    ));

                    $response->message = 'Custom Post Type Registered!';
                }
            } else {
                //todo determine if to delete for clean db or keep for easier experience on user
                $pName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name;

                if (!post_type_exists($pName)) {
                    throw new \Exception('Post Type Not Found');
                }

                unregister_post_type($pName);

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
            $posts = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME);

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

function wp_ajax_tax_taxonomy()
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($_POST['data']['item'] != 'delete') {
                if (!isset($_POST['data']['taxonomy-name'])) {
                    if ($_POST['data']['item'] == 'name') {
                        //update taxonomy types to maintain data parody when updating names
                        $wpdb->update($wpdb->prefix . 'term_taxonomy', array(
                            'taxonomy' => sanitize_text_field($_POST['data']['value'])
                        ), array(
                            'taxonomy' => $wpdb->get_results(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE id=" . intval($_POST['data']['taxonomy']))[0]->name
                        ));

                        $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                            'name' => sanitize_text_field($_POST['data']['value']),
                            'slug' => sanitize_title($_POST['data']['value'])
                        ), array(
                            'id' => intval($_POST['data']['taxonomy']),
                        ));
                    } else {
                        $wpdb->update(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                            $_POST['data']['item'] => $_POST['data']['value']
                        ), array(
                            'id' => intval($_POST['data']['taxonomy']),
                        ));

                        //todo put in taxonomy relationship update method
                    }

                    $response->message = 'Custom Taxonomy Updated!';
                } else {
                    if ($_POST['data']['taxonomy-nane'] === null || $_POST['data']['taxonomy-name'] == '') {
                        throw new Exception('Missing Required Parameters');
                    }

                    $wpdb->insert(TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME, array(
                        'name' => sanitize_text_field($_POST['data']['taxonomy-name']),
                        'hierarchical' => ($_POST['data']['hierarchical'] === true ? 1 : 0),
                        'slug' => sanitize_title($_POST['data']['taxonomy-name']),
                        'created' => date('Y-m-d H:i:s'),
                        'update_date' => date('Y-m-d H:i:s')
                    ));

                    $response->message = 'Custom Taxonomy Registered!';
                }

                $response->success = true;
                $response->code = 200;
            } else {
                //delete taxonomy
                $tName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . " WHERE id=" . intval($_POST['data']['taxonomy']))[0]->name;

                if (!post_type_exists($tName)) {
                    throw new \Exception('Post Type Not Found');
                }

                unregister_post_type($tName);
            }
        } catch (\Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
            $taxonomies = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME);

            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomies Acquired!';
            $response->data = $taxonomies;
        } catch (Exception $e) {
            die('error');

            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    }

    return wp_send_json($response);
}

/* non ajax functions */
/**
 * @throws Exception
 */
function get_tax_posts()
{
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME);
    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}