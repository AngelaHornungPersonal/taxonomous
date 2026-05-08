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
            if (!isset($_POST['data']['post-name'])) {
                if ($_POST['data']['item'] == 'name') {
                    $oName = $wpdb->get_results("SELECT name FROM " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . " WHERE id=" . intval($_POST['data']['post']))[0]->name;
                    //todo fix update and then posts will follow their post types as they change names
                    var_dump($wpdb->update($wpdb->prefix . 'posts', array(
                        'post_type' => sanitize_text_field($_POST['data']['value']),
                    ), array(
                        'post_type' == $oName,
                    )));

                    die();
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

            $response->success = true;
            $response->code = 200;
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
            //todo add with and without identifier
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
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        try {
            //unregister_post_type(sanitize_text_field($_DELETE['post_name']));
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
        if (!isset($_POST['taxonomy_name']) || !isset($_POST['taxonomy_type'])) {
            throw new Exception('Missing Required Parameters');
        }

        try {
            $tName = sanitize_text_field($_POST['taxonomy_name']);
            $tType = sanitize_text_field($_POST['taxonomy_type']);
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
    } elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        try {
            unregister_taxonomy(sanitize_text_field($_POST['taxonomy_name']));
            //todo create method to clean up unregistered taxonomy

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