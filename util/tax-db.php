<?php
namespace taxonomous\util;

function tax_activate_db(): bool
{
    global $wpdb;

    try {
        $charset_collate = $wpdb->get_charset_collate();

        $itemTables = "CREATE TABLE " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . "(
        id int(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) DEFAULT '' NOT NULL,
        title tinyint(1) NOT NULL DEFAULT '0',
        editor tinyint(1) NOT NULL DEFAULT '0',
        author tinyint(1) NOT NULL DEFAULT '0',
        thumbnail tinyint(1) NOT NULL DEFAULT '0',
        excerpt tinyint(1) NOT NULL DEFAULT '0',
        pageAttributes tinyint(1) NOT NULL DEFAULT '0',
        active tinyint(1) NOT NULL DEFAULT '0',
        create_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        update_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        PRIMARY KEY (id)) $charset_collate;";

        $itemTables .= "CREATE TABLE " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME . "(
        id int(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) DEFAULT '' NOT NULL,
        hierarchical tinyint(1) NOT NULL DEFAULT '0',
        slug varchar(255) DEFAULT '' NOT NULL,
        active tinyint(1) NOT NULL DEFAULT '0',
        create_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        update_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        PRIMARY KEY (id)) $charset_collate;";

        $itemTables .= "CREATE TABLE " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . "(
        id int(9) NOT NULL AUTO_INCREMENT,
        taxonomy_type_id int(9) NOT NULL,
        post_type_id int(9) NOT NULL,
        associated tinyint(1) NOT NULL DEFAULT '0',
        create_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        update_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        PRIMARY KEY (id)) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        if (!dbDelta($itemTables)){
            return false;
        }
    } catch (exception $e) {
        return false;
    }

    return true;
}

function tax_delete_db()
{

}

function tax_import_db()
{

}

function tax_export_db()
{

}

function wp_temp_ajax_tax_relationships(): void
{
    global $wpdb;
    $response = new stdClass();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if (!isset($_POST['data']['relationships'])) {
                throw new Exception('Missing Required Parameters');
            }

            foreach ($_POST['data']['relationships'] as $relationship) {
                if (!empty($wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" .
                    intval($relationship[0]) . " AND post_type_id=" . intval($relationship[1])))) {
                    //relationship exists, update it
                    $wpdb->update(TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME, array(
                        'associated' => intval($relationship[2]),
                        'update_date' => date('Y-m-d H:i:s')
                    ), array(
                        'taxonomy_id' => intval($relationship[0]),
                        'post_type_id' => intval($relationship[1])
                    ));
                } else {
                    //create new relationship
                    $wpdb->insert(TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME, array(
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
        } catch (Exception $e) {
            $response->success = false;
            $response->code = $e->getCode();
            $response->message = $e->getMessage();
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        try {
            if (!isset($_GET['data']['taxonomy_id']) && !isset($_GET['data']['post_type_id'])) {
                $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME);
            } else {
                if (isset($_GET['data']['taxonomy_id'])) {
                    if (isset($_GET['data']['post_type_id'])) {
                        //both tax & post id
                        $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " WHERE taxonomy_id=" . intval($_GET['data']['taxonomy_id']) . " AND post_type_id=" . $_GET['data']['post_type_id']);
                    } else {
                        //only tax id
                        $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . " LEFT JOIN " . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME .
                            " ON " . TAX_DB_PREFIX . TAX_RELATIONSHIP_TABLE_NAME . ".post_type_id=" . TAX_DB_PREFIX . TAX_POST_TYPE_TABLE_NAME . ".id WHERE taxonomy_id=" . intval($_GET['data']['taxonomy_id']));
                    }
                } else {
                    //only post id
                    $data = $wpdb->get_results("SELECT * FROM " . TAX_DB_PREFIX . TAX_TAXONOMY_TYPE_TABLE_NAME . " WHERE post_type_id=" . intval($_GET['data']['post_type_id']));
                }
            }

            $response->data = $data;
        } catch (Exception $e) {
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
