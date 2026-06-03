<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package AudioGuide4WP
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$preserve_data = get_option('agwpai_preserve_data_on_uninstall', true);
if ($preserve_data) {
    return;
}

define('AGWPAI_CONVERSATIONS_TABLE', 'agwpai_conversations');

function agwpai_uninstall() {
    global $wpdb;

    $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}" . AGWPAI_CONVERSATIONS_TABLE);

    delete_option('agwpai_db_version');
    delete_option('agwpai_general_settings');
    delete_option('agwpai_ai_settings');
    delete_option('agwpai_appearance_settings');
    delete_option('agwpai_suggestions');
    delete_option('agwpai_preserve_data_on_uninstall');

    delete_transient('agwpai_activation_redirect');
}

agwpai_uninstall();
