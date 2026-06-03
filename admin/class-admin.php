<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin
 */

namespace AudioGuide4WP\Admin;

if (!defined('WPINC')) {
    die;
}

class Admin {

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_action('admin_init', array($this, 'activation_redirect'));
    }

    public function activation_redirect() {
        if (get_transient('agwpai_activation_redirect')) {
            delete_transient('agwpai_activation_redirect');
            if (!isset($_GET['activate-multi'])) {
                wp_safe_redirect(admin_url('admin.php?page=audio-guide-4wp-ai-settings'));
                exit;
            }
        }
    }

    public function enqueue_styles() {
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        if (!is_string($page) || strpos($page, 'audio-guide-4wp-ai') !== 0) {
            return;
        }
        wp_enqueue_style($this->plugin_name, AGWPAI_PLUGIN_URL . 'admin/assets/css/admin.css', array(), $this->version, 'all');
    }

    public function enqueue_scripts() {
        $page = isset($_GET['page']) ? sanitize_text_field($_GET['page']) : '';
        if (!is_string($page) || strpos($page, 'audio-guide-4wp-ai') !== 0) {
            return;
        }

        // WP Media picker — used by Suggestions audio uploader.
        wp_enqueue_media();

        wp_enqueue_script($this->plugin_name, AGWPAI_PLUGIN_URL . 'admin/assets/js/admin.js', array('jquery'), $this->version, false);
        wp_enqueue_script($this->plugin_name . '-save-handler', AGWPAI_PLUGIN_URL . 'admin/assets/js/admin-save-handler.js', array('jquery'), $this->version, false);

        wp_localize_script($this->plugin_name . '-save-handler', 'agwpai_ajax', array(
            'ajax_url'    => admin_url('admin-ajax.php'),
            'nonce'       => wp_create_nonce('agwpai_settings_nonce'),
            'saving_text' => __('Saving...', 'audio-guide-4wp-ai'),
            'saved_text'  => __('Settings Saved', 'audio-guide-4wp-ai'),
            'error_text'  => __('Error Saving Settings', 'audio-guide-4wp-ai'),
        ));
    }

    public function add_admin_menu() {
        add_menu_page(
            __('Audio Guide 4 WP + AI', 'audio-guide-4wp-ai'),
            __('Audio Guide 4 WP + AI', 'audio-guide-4wp-ai'),
            'manage_options',
            'audio-guide-4wp-ai',
            array($this, 'display_dashboard_page'),
            'dashicons-format-chat',
            30
        );

        add_submenu_page(
            'audio-guide-4wp-ai',
            __('Dashboard', 'audio-guide-4wp-ai'),
            __('Dashboard', 'audio-guide-4wp-ai'),
            'manage_options',
            'audio-guide-4wp-ai',
            array($this, 'display_dashboard_page')
        );

        add_submenu_page(
            'audio-guide-4wp-ai',
            __('Suggestions', 'audio-guide-4wp-ai'),
            __('Suggestions', 'audio-guide-4wp-ai'),
            'manage_options',
            'audio-guide-4wp-ai-suggestions',
            array($this, 'display_suggestions_page')
        );

        add_submenu_page(
            'audio-guide-4wp-ai',
            __('Settings', 'audio-guide-4wp-ai'),
            __('Settings', 'audio-guide-4wp-ai'),
            'manage_options',
            'audio-guide-4wp-ai-settings',
            array($this, 'display_settings_page')
        );
    }

    public function display_dashboard_page() {
        require_once AGWPAI_PLUGIN_DIR . 'admin/views/dashboard-page.php';
    }

    public function display_settings_page() {
        $settings_page = new Settings_Page($this->plugin_name, $this->version);
        $settings_page->display();
    }

    public function display_suggestions_page() {
        $suggestions_page = new Suggestions_Page($this->plugin_name, $this->version);
        $suggestions_page->display();
    }
}
