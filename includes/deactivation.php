<?php
/**
 * Fired during plugin deactivation.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

use AudioGuide4WP\Utils\Logger;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 */
class Deactivation {

    /**
     * Deactivate the plugin.
     *
     * Perform necessary cleanup when the plugin is deactivated.
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // Clear any scheduled events
        wp_clear_scheduled_hook('agwpai_daily_maintenance');
        
        // Clear any transients
        delete_transient('agwpai_activation_redirect');
        
        // Log deactivation
            try { $logger = new Logger(); $logger->warning('Debug log', array('details' => 'Audio Guide 4 WP + AI deactivated')); } catch (Throwable $t) {}
}
}