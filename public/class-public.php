<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/public
 */

namespace AudioGuide4WP\Public_Site;

if (!defined('WPINC')) {
    die;
}

class PublicSite {

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    private function should_load_assets() {
        if (is_singular()) {
            $post = get_post();
            if ($post && has_shortcode($post->post_content, Shortcode_Handler::SHORTCODE_TAG)) {
                $GLOBALS['agwpai_fullscreen_active'] = true;
                return true;
            }
        }
        return !empty($GLOBALS['agwpai_fullscreen_active']);
    }

    public function enqueue_styles() {
        if (!$this->should_load_assets()) {
            return;
        }
        wp_enqueue_style($this->plugin_name, AGWPAI_PLUGIN_URL . 'public/assets/css/widget.css', array(), $this->version, 'all');
    }

    public function enqueue_scripts() {
        if (!$this->should_load_assets()) {
            return;
        }

        wp_enqueue_script($this->plugin_name, AGWPAI_PLUGIN_URL . 'public/assets/js/widget.js', array('jquery'), $this->version, true);

        $suggestions = get_option('agwpai_suggestions', array());
        $languages   = \AudioGuide4WP\Admin\Suggestions_Page::get_languages();

        // Build per-language i18n payload dynamically so admin-added languages
        // (ka, fr, …) automatically reach the frontend.
        $i18n = array();
        foreach ($languages as $L) {
            $code = $L['code'];
            $data = isset($suggestions[$code]) && is_array($suggestions[$code]) ? $suggestions[$code] : array();

            // Enrich each suggestion with a `large` image variant URL so
            // mobile clients don't download a 4000px full-size attachment.
            $items = isset($data['items']) && is_array($data['items']) ? array_values($data['items']) : array();
            foreach ($items as $i => $item) {
                $items[$i] = $this->enrich_item_for_js($item);
                if (isset($item['children']) && is_array($item['children'])) {
                    $children = array_values($item['children']);
                    foreach ($children as $ci => $child) {
                        $children[$ci] = $this->enrich_item_for_js($child);
                    }
                    $items[$i]['children'] = $children;
                }
            }

            $i18n[$code] = array(
                // Welcome was sanitized via sanitize_textarea_field which encodes
                // stray `<` as `&lt;`. We render via textContent in JS, so decode
                // entities here to display them as the user typed them.
                'welcome'       => isset($data['welcome']) ? html_entity_decode((string) $data['welcome'], ENT_QUOTES, 'UTF-8') : '',
                'welcome_audio' => isset($data['welcome_audio_url']) ? esc_url($data['welcome_audio_url']) : '',
                'placeholder'   => isset($data['placeholder']) && $data['placeholder'] !== '' ? $data['placeholder'] : __('Type your message...', 'audio-guide-4wp-ai'),
                'title'         => isset($data['title']) && $data['title'] !== '' ? $data['title'] : __('Chat', 'audio-guide-4wp-ai'),
                'suggestions'   => $items,
            );
        }

        wp_localize_script($this->plugin_name, 'agwpai', array(
            'ajax_url'           => admin_url('admin-ajax.php'),
            'nonce'              => wp_create_nonce('agwpai_chat_nonce'),
            'sending_text'       => __('Sending...', 'audio-guide-4wp-ai'),
            'rate_limited_text'  => __('Too many requests. Please wait a moment and try again.', 'audio-guide-4wp-ai'),
            'languages'          => array_values($languages),
            'i18n'               => $i18n,
            'lang_picker'        => array(
                'prompt' => __('Please select your language', 'audio-guide-4wp-ai'),
            ),
            'suggestions_label'  => __('Try one of these', 'audio-guide-4wp-ai'),
            'restart_label'      => __('Restart chat', 'audio-guide-4wp-ai'),
            'restart_confirm'    => __('Start a new conversation? Your current chat will be cleared.', 'audio-guide-4wp-ai'),
            'voice_answer_label' => __('Voice answer', 'audio-guide-4wp-ai'),
            'audio_error_label'  => __('Audio could not be loaded.', 'audio-guide-4wp-ai'),
            'image_label'        => __('Image', 'audio-guide-4wp-ai'),
            'video_label'        => __('Video', 'audio-guide-4wp-ai'),
        ));
    }

    /**
     * Add a `image_url_large` field next to `image_url` so the frontend can
     * prefer the smaller WP-generated 'large' variant on mobile.
     * Audio + YouTube stay as-is.
     */
    private function enrich_item_for_js($item) {
        if (!is_array($item)) return $item;
        $item['image_url_large'] = '';
        if (!empty($item['image_id'])) {
            $src = wp_get_attachment_image_src((int) $item['image_id'], 'large');
            if (is_array($src) && !empty($src[0])) {
                $item['image_url_large'] = esc_url($src[0]);
            }
        }
        return $item;
    }
}
