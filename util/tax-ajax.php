<?php

/**
 * @return false|string
 *
 */
function wp_ajax_tax_posts():void
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($_POST['data']['item'] != 'delete') {
                if (!isset($_POST['data']['post-name'])) {
                    if ($_POST['data']['item'] == 'name') {
                        $oName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name;

                        $wpdb->update($wpdb->prefix . 'posts', array(
                            'post_type' => sanitize_text_field($_POST['data']['value']),
                        ),
                            array('post_type' => $oName)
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
                $pName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name;

                if (!post_type_exists($pName)) {
                    throw new \Exception('Post Type Not Found');
                }

                unregister_post_type($pName);
                $wpdb->delete($wpdb->prefix . 'posts', array('post_type' => $pName));
                $wpdb->delete(TAX_DB_PREFIX . TAX_POST_TABLE_NAME, array('name' => $pName));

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
        }catch (Exception $e) {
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

/**
 * @return false|string
 * @throws Exception
 */
function wp_ajax_tax_taxonomy()
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_POST['taxonomy_id'])) {
            //new taxonomy
            try {
                if (!isset($_POST['taxonomy_name']) || !isset($_POST['taxonomy_type'])) {
                    throw new Exception('Missing Required Parameters');
                }

                $tName = sanitize_text_field($_POST['taxonomy_name']);
                $tType = sanitize_text_field($_POST['taxonomy_type']);  //type is the post_type its associated with
                register_taxonomy($tName, $tType, array(
                    'labels' => array('name' => $tName . 's', 'singular_name' => $tName, 'menu_name' => $tName . 's', 'add_new' => 'Add New ' . $tName, 'add_new_item' => 'Add New ' . $tName, 'new_item' => 'New ' . $tName, 'edit_item' => 'Edit ' . $tName, 'view_item' => 'View ' . $tName, 'all_items' => 'All ' . $tName . 's'),
                    'hierarchical' => true,
                    'rewrite' => array('slug' => $tName),
                    'show_in_rest' => true,
                ));

                $response->success = true;
                $response->code = 200;
                $response->message = 'Custom Taxonomy Registered!';
            } catch (Exception $e) {
                $response->success = false;
                $response->code = $e->getCode();
                $response->message = $e->getMessage();
            }
        } else {
            //existing taxonomy
            try {
                if (!isset($_POST['name']) || !isset($_POST['value']) || !isset($_POST['type'])) {
                    throw new Exception('Missing Required Parameters');
                }

                if ($_POST['type'] === 'delete') {
                    //delete all terms of this taxonomy type and then unregister the taxonomy
                    //todo create a delete action hook to remove all taxonomy data of specified type

                    //name in delete is name of taxonomy, otherwise is name of value
                    unregister_taxonomy(sanitize_text_field($_POST['name']));
                } else {
                    //update the taxonomy type
                }

            } catch (\Exception $e) {
                $response->success = false;
                $response->code = $e->getCode();
                $response->message = $e->getMessage();
            }
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {


            $response->success = true;
            $response->code = 200;
            $response->message = 'Custom Taxonomy Unregistered!';
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    }

    return wp_json_encode($response);
}

/* non ajax functions */
/**
 * @throws Exception
 */
function get_tax_posts() {
    global $wpdb;

    try {
        return $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME);
    } catch (\Exception $e) {
        throw new Exception($e->getMessage());
    }
}