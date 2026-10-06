<?php
namespace taxonomous\util;

function tax_activate_db(): bool
{
    global $wpdb;

    try {
        $charset_collate = $wpdb->get_charset_collate();

        $itemTables = "CREATE TABLE " . TAX_DB_PREFIX . TAX_POST_TABLE_NAME . "(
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

        $itemTables .= "CREATE TABLE " . TAX_DB_PREFIX . TAX_TAXONOMY_TABLE_NAME . "(
        id int(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) DEFAULT '' NOT NULL,
        hierarchical tinyint(1) NOT NULL DEFAULT '0',
        slug varchar(255) DEFAULT '' NOT NULL,
        active tinyint(1) NOT NULL DEFAULT '0',
        create_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        update_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        PRIMARY KEY (id)) $charset_collate;";

        $itemTables .= "CREATE TABLE " . TAX_DB_PREFIX . TAX_TAXONOMY_RELATIONSHIP_TABLE_NAME . "(
        id int(9) NOT NULL AUTO_INCREMENT,
        taxonomy_id int(9) NOT NULL,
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
