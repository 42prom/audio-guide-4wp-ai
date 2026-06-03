<?php
/**
 * Database schema definitions.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes/db
 */

namespace AudioGuide4WP\DB;

if (!defined('WPINC')) {
    die;
}

class Schema {

    public static function get_conversations_schema() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        $table_name = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;

        return "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            session_id varchar(255) NOT NULL,
            user_id bigint(20) DEFAULT NULL,
            channel varchar(50) NOT NULL DEFAULT 'webchat',
            messages longtext NOT NULL,
            metadata longtext,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            KEY session_id (session_id),
            KEY user_id (user_id)
        ) $charset_collate;";
    }

    public static function create_tables() {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta(self::get_conversations_schema());
        update_option('agwpai_db_version', AGWPAI_DB_VERSION);
    }

    public static function drop_tables() {
        global $wpdb;
        $table = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;
        $wpdb->query("DROP TABLE IF EXISTS $table");
    }
}
