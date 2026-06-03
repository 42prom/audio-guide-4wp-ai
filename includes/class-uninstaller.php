<?php
/**
 * Fired during plugin uninstallation.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

class Uninstaller {

    public static function uninstall() {
        $preserve_data = get_option('agwpai_preserve_data_on_uninstall', true);
        if ($preserve_data) {
            return;
        }

        self::delete_options();
        self::delete_tables();
        delete_transient('agwpai_activation_redirect');
    }

    private static function delete_options() {
        delete_option('agwpai_db_version');
        delete_option('agwpai_general_settings');
        delete_option('agwpai_ai_settings');
        delete_option('agwpai_appearance_settings');
        delete_option('agwpai_suggestions');
    }

    private static function delete_tables() {
        global $wpdb;
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}" . AGWPAI_CONVERSATIONS_TABLE);
    }
}
