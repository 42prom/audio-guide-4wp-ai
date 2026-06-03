<?php
/**
 * Chat widget functionality.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/public
 */

namespace AudioGuide4WP\Public_Site;

use AudioGuide4WP\Utils\Logger;
use AudioGuide4WP\Core\Conversation_Manager;
use AudioGuide4WP\Core\Router;

if (!defined('WPINC')) {
    die;
}

class Chat_Widget {

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_action('wp_ajax_agwpai_send_message', array($this, 'process_message'));
        add_action('wp_ajax_nopriv_agwpai_send_message', array($this, 'process_message'));
    }

    public function render_chat_widget() {
        $fullscreen_active = !empty($GLOBALS['agwpai_fullscreen_active']);

        // Only render on a page that contains the [agwpai_fullscreen] shortcode.
        if (!$fullscreen_active) {
            return;
        }

        $appearance_settings = get_option('agwpai_appearance_settings', array());
        $is_fullscreen = true;

        include AGWPAI_PLUGIN_DIR . 'public/views/chat-widget-container.php';
    }

    private function enforce_rate_limit($session_id) {
        if (is_user_logged_in() && current_user_can('manage_options')) {
            return;
        }

        $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) : '';
        $sid = is_string($session_id) ? $session_id : '';

        $key = 'agwpai_rl_' . md5($ip . '|' . $ua . '|' . $sid);
        $window_seconds = 60;
        $max_requests   = 25;

        $count = (int) get_transient($key);
        $count++;
        set_transient($key, $count, $window_seconds);

        if ($count > $max_requests) {
            status_header(429);
            wp_send_json_error(array(
                'message' => __('Too many requests. Please wait a moment and try again.', 'audio-guide-4wp-ai'),
                'code'    => 'rate_limited',
            ), 429);
        }
    }

    public function process_message() {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'agwpai_chat_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed.', 'audio-guide-4wp-ai')));
        }

        $message    = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
        $session_id = isset($_POST['session_id']) ? sanitize_text_field(wp_unslash($_POST['session_id'])) : '';
        $language   = isset($_POST['language']) ? sanitize_key(wp_unslash($_POST['language'])) : '';
        if (!in_array($language, array('en', 'ru'), true)) {
            $language = '';
        }

        $this->enforce_rate_limit($session_id);

        if (empty($message)) {
            wp_send_json_error(array('message' => __('No message received.', 'audio-guide-4wp-ai')));
        }

        if (!ini_get('safe_mode')) {
            set_time_limit(60);
        }

        try {
            $conversation = new Conversation_Manager($session_id);

            // Capture history BEFORE appending the new user message,
            // otherwise the AI provider receives the message twice
            // (once in history, once as the current query).
            $history = $conversation->get_conversation_history();

            $conversation->add_message(array(
                'role'    => 'user',
                'content' => $message,
            ));
            $session_id = $conversation->get_session_id();

            $router   = new Router();
            $response = $router->process_query($message, $history, $language);

            $allowed_html = array(
                'a'      => array('href' => true, 'title' => true, 'target' => true, 'rel' => true),
                'br'     => array(),
                'em'     => array(),
                'strong' => array(),
                'code'   => array(),
                'p'      => array(),
                'ul'     => array(),
                'ol'     => array(),
                'li'     => array(),
                'span'   => array('class' => true),
            );
            $sanitized = wp_kses((string) ($response['answer'] ?? ''), $allowed_html);

            $conversation->add_message(array(
                'role'    => 'assistant',
                'content' => $sanitized,
            ));

            wp_send_json_success(array(
                'message'    => $sanitized,
                'session_id' => $session_id,
                'source'     => $response['source'] ?? 'ai',
            ));
        } catch (\Exception $e) {
            try { $logger = new Logger(); $logger->error('Chat widget error', array('message' => $e->getMessage())); } catch (\Throwable $t) {}
            wp_send_json_error(array('message' => __('An error occurred. Please try again.', 'audio-guide-4wp-ai')));
        }
    }
}
