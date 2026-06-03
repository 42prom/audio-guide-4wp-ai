<?php
/**
 * Audio Guide 4 WP + AI
 *
 * @package           AudioGuide4WP
 * @author            Mikheili Nakeuri
 * @copyright         2025 Mikheili Nakeuri
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Audio Guide 4 WP + AI
 * Plugin URI:        https://github.com/42prom
 * Description:       Multilingual chat with predefined suggestion questions backed by audio answers, with AI fallback for free-text messages.
 * Version: 2.3.3
 * Author:            Mikheili Nakeuri
 * Author URI:        https://github.com/42prom
 * Text Domain:       audio-guide-4wp-ai
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Test mode setting (enable for development, disable for production)
if (!defined('AGWPAI_TEST_MODE')) {
    define('AGWPAI_TEST_MODE', WP_DEBUG);
}

// Debug settings
if (!defined('AGWPAI_DEBUG_LEVEL')) {
    // Set this to 'error', 'warning', 'info', or 'debug'
    define('AGWPAI_DEBUG_LEVEL', 'error'); // Default to error-only in production
}

// Define plugin constants
// Keep this in sync with the plugin header Version for support/debug screens.
define('AGWPAI_VERSION', '2.3.3');
define('AGWPAI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AGWPAI_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AGWPAI_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Include constants file
require_once AGWPAI_PLUGIN_DIR . 'includes/constants.php';
require_once AGWPAI_PLUGIN_DIR . 'admin/admin-ajax.php';

// Register activation and deactivation hooks
register_activation_hook(__FILE__, 'agwpai_activate');
register_deactivation_hook(__FILE__, 'agwpai_deactivate');

// Define activation and deactivation functions
function agwpai_activate() {
    require_once AGWPAI_PLUGIN_DIR . 'includes/activation.php';
    AudioGuide4WP\Activation::activate();
}

function agwpai_deactivate() {
    require_once AGWPAI_PLUGIN_DIR . 'includes/deactivation.php';
    AudioGuide4WP\Deactivation::deactivate();
}

// Main plugin initialization 
function agwpai_init() {
    // Only initialize once - use a static variable within this function
    static $initialized = false;
    
    if ($initialized) {
        return;
    }
    
    // Include the core plugin class and initialization
    require_once AGWPAI_PLUGIN_DIR . 'includes/class-loader.php';
    require_once AGWPAI_PLUGIN_DIR . 'includes/class-plugin.php';
    require_once AGWPAI_PLUGIN_DIR . 'includes/init.php';
    
    // Initialize the plugin
    $agwpai = new AudioGuide4WP\Plugin();
    $agwpai->initialize();
    
    // Store the instance globally so it's accessible and remains the same
    $GLOBALS['agwpai_instance'] = $agwpai;
    
    $initialized = true;
}

// Hook into WordPress init to properly initialize the plugin
add_action('init', 'agwpai_init', 0);