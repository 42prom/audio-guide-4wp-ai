<?php
/**
 * Settings page for the plugin.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin
 */

namespace AudioGuide4WP\Admin;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Settings page class.
 *
 * Handles display and management of the settings page.
 *
 * @since      1.0.0
 */
class Settings_Page {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param    string    $plugin_name       The name of this plugin.
     * @param    string    $version           The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Display the settings page.
     *
     * @since    1.0.0
     */
    public function display() {
        // Get current tab
        $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'general';
        
        // Load the appropriate view
        require_once AGWPAI_PLUGIN_DIR . 'admin/views/settings-page.php';
    }
}