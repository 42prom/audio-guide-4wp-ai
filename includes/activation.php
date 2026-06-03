<?php
/**
 * Fired during plugin activation.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

namespace AudioGuide4WP;

if (!defined('WPINC')) {
    die;
}

class Activation {

    public static function activate() {
        self::create_database_tables();
        self::set_default_options();
        set_transient('agwpai_activation_redirect', true, 30);
    }

    private static function create_database_tables() {
        require_once AGWPAI_PLUGIN_DIR . 'includes/db/class-schema.php';
        \AudioGuide4WP\DB\Schema::create_tables();
    }

    private static function set_default_options() {
        $default_general = array(
            'chat_title'       => __('Chat', 'audio-guide-4wp-ai'),
            'placeholder_text' => __('Type your message...', 'audio-guide-4wp-ai'),
        );

        $default_ai = array(
            'default_provider' => AGWPAI_DEFAULT_AI_PROVIDER,
            'default_model'    => AGWPAI_DEFAULT_MODEL,
            'openai_api_key'   => '',
            'temperature'      => AGWPAI_DEFAULT_TEMPERATURE,
            'max_tokens'       => AGWPAI_DEFAULT_MAX_TOKENS,
        );

        $default_appearance = array(
            'primary_color'       => '#4c66ef',
            'title_color'         => '#ffffff',
            'text_color'          => '#333333',
            'bot_message_bg'      => '#f0f4ff',
            'user_message_bg'     => '#e1ebff',
            'font_family'         => 'inherit',
            'border_radius'       => '8px',
            'response_link_color' => '#4c66ef',
        );

        $default_suggestions = array(
            'en' => array(
                'welcome'           => __('Hello! How can I help you today?', 'audio-guide-4wp-ai'),
                'welcome_audio_url' => '',
                'welcome_audio_id'  => 0,
                'title'             => __('Chat', 'audio-guide-4wp-ai'),
                'placeholder'       => __('Type your message...', 'audio-guide-4wp-ai'),
                'items'             => array(),
            ),
            'ru' => array(
                'welcome'           => 'Здравствуйте! Чем могу помочь?',
                'welcome_audio_url' => '',
                'welcome_audio_id'  => 0,
                'title'             => 'Чат',
                'placeholder'       => 'Введите ваше сообщение...',
                'items'             => array(),
            ),
        );

        add_option('agwpai_general_settings', $default_general);
        add_option('agwpai_ai_settings', $default_ai);
        add_option('agwpai_appearance_settings', $default_appearance);
        add_option('agwpai_suggestions', $default_suggestions);
    }
}
