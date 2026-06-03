<?php
/**
 * Handles saving of plugin settings.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin
 */

namespace AudioGuide4WP\Admin;

if (!defined('WPINC')) {
    die;
}

class Settings_Handler {

    private $plugin_name;

    public function __construct($plugin_name) {
        $this->plugin_name = $plugin_name;
        add_action('wp_ajax_agwpai_save_settings', array($this, 'ajax_save_settings'));
    }

    public function register_settings() {
        register_setting(
            'agwpai_general_settings',
            'agwpai_general_settings',
            array($this, 'sanitize_general_settings')
        );
        register_setting(
            'agwpai_ai_settings',
            'agwpai_ai_settings',
            array($this, 'sanitize_ai_settings')
        );
        register_setting(
            'agwpai_appearance_settings',
            'agwpai_appearance_settings',
            array($this, 'sanitize_appearance_settings')
        );
    }

    public function sanitize_general_settings($input) {
        $sanitized = array();
        $sanitized['chat_title']      = isset($input['chat_title']) ? sanitize_text_field($input['chat_title']) : '';
        $sanitized['placeholder_text'] = isset($input['placeholder_text']) ? sanitize_text_field($input['placeholder_text']) : '';
        return $sanitized;
    }

    public function sanitize_ai_settings($input) {
        $sanitized = array();
        $sanitized['default_provider'] = isset($input['default_provider']) ? sanitize_text_field($input['default_provider']) : AGWPAI_DEFAULT_AI_PROVIDER;
        $sanitized['default_model']    = isset($input['default_model']) ? sanitize_text_field($input['default_model']) : AGWPAI_DEFAULT_MODEL;
        $sanitized['temperature']      = isset($input['temperature']) ? (float) $input['temperature'] : AGWPAI_DEFAULT_TEMPERATURE;
        $sanitized['max_tokens']       = isset($input['max_tokens']) ? (int) $input['max_tokens'] : AGWPAI_DEFAULT_MAX_TOKENS;

        $sanitized['openai_api_key']     = $this->sanitize_api_key($input, 'openai_api_key', function($v){ return preg_match('/^sk-[A-Za-z0-9_\-]{20,}$/', $v); });
        $sanitized['deepseek_api_key']   = $this->sanitize_api_key($input, 'deepseek_api_key', function($v){ return strlen($v) > 8; });
        $sanitized['deepseek_model']     = isset($input['deepseek_model']) ? sanitize_text_field($input['deepseek_model']) : 'deepseek-chat';
        $sanitized['openrouter_api_key'] = $this->sanitize_api_key($input, 'openrouter_api_key', function($v){ return strlen($v) > 8; });
        $sanitized['openrouter_model']   = isset($input['openrouter_model']) ? sanitize_text_field($input['openrouter_model']) : 'openai/gpt-3.5-turbo';

        return $sanitized;
    }

    private function sanitize_api_key($input, $key, callable $validator) {
        if (!isset($input[$key])) {
            $existing = get_option('agwpai_ai_settings', array());
            return isset($existing[$key]) ? $existing[$key] : '';
        }
        $value = trim((string) $input[$key]);
        if ($this->is_masked_value($value)) {
            $existing = get_option('agwpai_ai_settings', array());
            return isset($existing[$key]) ? $existing[$key] : '';
        }
        if ($value === '' || $validator($value)) {
            return sanitize_text_field($value);
        }
        return '';
    }

    private function is_masked_value($value) {
        return is_string($value) && strpos($value, '••') !== false;
    }

    public function sanitize_appearance_settings($input) {
        $sanitized = array();
        $sanitized['primary_color']     = isset($input['primary_color']) ? sanitize_hex_color($input['primary_color']) : '#4c66ef';
        $sanitized['title_color']       = isset($input['title_color']) ? sanitize_hex_color($input['title_color']) : '#ffffff';
        $sanitized['text_color']        = isset($input['text_color']) ? sanitize_hex_color($input['text_color']) : '#333333';
        $sanitized['bot_message_bg']    = isset($input['bot_message_bg']) ? sanitize_hex_color($input['bot_message_bg']) : '#f0f4ff';
        $sanitized['user_message_bg']   = isset($input['user_message_bg']) ? sanitize_hex_color($input['user_message_bg']) : '#e1ebff';
        $sanitized['font_family']       = isset($input['font_family']) ? sanitize_text_field($input['font_family']) : 'inherit';
        $sanitized['border_radius']     = isset($input['border_radius']) ? sanitize_text_field($input['border_radius']) : '8px';
        $sanitized['response_link_color'] = isset($input['response_link_color']) ? sanitize_hex_color($input['response_link_color']) : '#4c66ef';
        return $sanitized;
    }

    public function ajax_save_settings() {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'agwpai_settings_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed.', 'audio-guide-4wp-ai')));
        }
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('You do not have permission to save settings.', 'audio-guide-4wp-ai')));
        }

        $settings_group = isset($_POST['settings_group']) ? sanitize_text_field(wp_unslash($_POST['settings_group'])) : '';
        $settings_data  = isset($_POST['settings_data']) ? (array) wp_unslash($_POST['settings_data']) : array();

        if (empty($settings_group) || empty($settings_data)) {
            wp_send_json_error(array('message' => __('Invalid settings data.', 'audio-guide-4wp-ai')));
        }

        // JS sends short group names; map to WordPress option names.
        $group_map = array(
            'general'    => 'agwpai_general_settings',
            'ai'         => 'agwpai_ai_settings',
            'appearance' => 'agwpai_appearance_settings',
        );

        if (!isset($group_map[$settings_group])) {
            wp_send_json_error(array('message' => __('Unknown settings group.', 'audio-guide-4wp-ai')));
        }

        switch ($settings_group) {
            case 'general':
                $sanitized = $this->sanitize_general_settings($settings_data);
                break;
            case 'ai':
                $sanitized = $this->sanitize_ai_settings($settings_data);
                break;
            case 'appearance':
                $sanitized = $this->sanitize_appearance_settings($settings_data);
                break;
        }

        update_option($group_map[$settings_group], $sanitized);
        wp_send_json_success(array('message' => __('Settings saved successfully.', 'audio-guide-4wp-ai')));
    }
}
