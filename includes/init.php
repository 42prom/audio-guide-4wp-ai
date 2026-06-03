<?php
/**
 * Initialize the plugin.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

if (!defined('WPINC')) {
    die;
}

if (defined('AGWPAI_INITIALIZED')) {
    return;
}
define('AGWPAI_INITIALIZED', true);

function initialize_plugin() {
    $plugin = new Plugin();
    $plugin->initialize();
    $plugin->run();
    return $plugin;
}

if (!isset($GLOBALS['agwpai'])) {
    $GLOBALS['agwpai'] = initialize_plugin();
}
