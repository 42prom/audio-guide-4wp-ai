<?php
/**
 * Internationalization class for Audio Guide 4 WP + AI.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Loads the plugin text domain for translation.
 */
class I18n {

    /**
     * Load the plugin text domain.
     *
     * @return void
     */
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'audio-guide-4wp-ai',
            false,
            dirname(AGWPAI_PLUGIN_BASENAME) . '/languages/'
        );
    }
}
