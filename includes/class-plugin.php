<?php
/**
 * The core plugin class.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

if (!defined('WPINC')) {
    die;
}

class Plugin {

    /** @var \AudioGuide4WP\Loader */
    protected $loader;

    /** @var string */
    protected $plugin_name;

    /** @var string */
    protected $version;

    public function __construct() {
        require_once AGWPAI_PLUGIN_DIR . 'includes/class-loader.php';
        $this->loader = new \AudioGuide4WP\Loader();

        $this->version     = defined('AGWPAI_VERSION') ? AGWPAI_VERSION : '1.0.0';
        $this->plugin_name = 'audio-guide-4wp-ai';

        add_action('admin_init', array($this, 'check_database_tables'));
    }

    public function initialize() {
        $this->version     = defined('AGWPAI_VERSION') ? AGWPAI_VERSION : '1.0.0';
        $this->plugin_name = 'audio-guide-4wp-ai';

        $this->load_dependencies();

        $plugin_i18n = new \AudioGuide4WP\I18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');

        // Appearance — link color (used by Visual Customizer)
        add_action('admin_init', function () {
            register_setting('agwpai_appearance_settings', 'agwpai_response_link_color', array(
                'type'              => 'string',
                'default'           => '#4c66ef',
                'sanitize_callback' => 'sanitize_hex_color',
            ));
        });

        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    private function load_dependencies() {
        require_once AGWPAI_PLUGIN_DIR . 'includes/class-i18n.php';

        // Admin
        require_once AGWPAI_PLUGIN_DIR . 'admin/class-admin.php';
        require_once AGWPAI_PLUGIN_DIR . 'admin/class-settings-page.php';
        require_once AGWPAI_PLUGIN_DIR . 'admin/class-settings-handler.php';
        require_once AGWPAI_PLUGIN_DIR . 'admin/class-suggestions-page.php';

        // Public
        require_once AGWPAI_PLUGIN_DIR . 'public/class-public.php';
        require_once AGWPAI_PLUGIN_DIR . 'public/class-chat-widget.php';
        require_once AGWPAI_PLUGIN_DIR . 'public/class-shortcode-handler.php';

        // Core
        require_once AGWPAI_PLUGIN_DIR . 'includes/core/class-conversation-manager.php';
        require_once AGWPAI_PLUGIN_DIR . 'includes/core/class-router.php';

        // Database
        require_once AGWPAI_PLUGIN_DIR . 'includes/db/class-schema.php';
        require_once AGWPAI_PLUGIN_DIR . 'includes/constants.php';

        // AI Integrations
        require_once AGWPAI_PLUGIN_DIR . 'includes/integrations/ai/interface-ai-provider.php';
        require_once AGWPAI_PLUGIN_DIR . 'includes/integrations/ai/class-ai-factory.php';
        require_once AGWPAI_PLUGIN_DIR . 'includes/integrations/ai/class-openai-provider.php';

        // Utilities
        require_once AGWPAI_PLUGIN_DIR . 'includes/utils/class-api-request.php';
        require_once AGWPAI_PLUGIN_DIR . 'includes/utils/class-logger.php';
    }

    private function define_admin_hooks() {
        $plugin_admin     = new \AudioGuide4WP\Admin\Admin($this->get_plugin_name(), $this->get_version());
        $settings_handler = new \AudioGuide4WP\Admin\Settings_Handler($this->get_plugin_name());
        $suggestions_page = new \AudioGuide4WP\Admin\Suggestions_Page($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_admin_menu');

        $this->loader->add_action('admin_init', $settings_handler, 'register_settings');
        $this->loader->add_action('wp_ajax_agwpai_save_settings', $settings_handler, 'ajax_save_settings');

        // Suggestions AJAX
        $this->loader->add_action('wp_ajax_agwpai_save_suggestions', $suggestions_page, 'ajax_save_suggestions');
        $this->loader->add_action('wp_ajax_agwpai_save_languages',   $suggestions_page, 'ajax_save_languages');
    }

    private function define_public_hooks() {
        $plugin_public     = new \AudioGuide4WP\Public_Site\PublicSite($this->get_plugin_name(), $this->get_version());
        $chat_widget       = new \AudioGuide4WP\Public_Site\Chat_Widget($this->get_plugin_name(), $this->get_version());
        $shortcode_handler = new \AudioGuide4WP\Public_Site\Shortcode_Handler();

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        $this->loader->add_action('wp_footer', $chat_widget, 'render_chat_widget');

        $this->loader->add_action('wp_ajax_agwpai_send_message', $chat_widget, 'process_message');
        $this->loader->add_action('wp_ajax_nopriv_agwpai_send_message', $chat_widget, 'process_message');

        $shortcode_handler->register();
    }

    public function run() {
        $this->loader->run();
    }

    public function get_plugin_name() {
        return $this->plugin_name;
    }

    public function get_loader() {
        return $this->loader;
    }

    public function get_version() {
        return $this->version;
    }

    public function check_database_tables() {
        global $wpdb;
        require_once AGWPAI_PLUGIN_DIR . 'includes/db/class-schema.php';

        $table = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;
        if ($wpdb->get_var("SHOW TABLES LIKE '$table'") !== $table) {
            \AudioGuide4WP\DB\Schema::create_tables();
        }
    }
}
