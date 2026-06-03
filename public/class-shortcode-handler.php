<?php
/**
 * Shortcode handler for the fullscreen chat page.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/public
 */

namespace AudioGuide4WP\Public_Site;

if (!defined('WPINC')) {
    die;
}

class Shortcode_Handler {

    const SHORTCODE_TAG = 'agwpai_fullscreen';

    public function register() {
        add_shortcode(self::SHORTCODE_TAG, array($this, 'render_shortcode'));
        add_filter('template_include', array($this, 'maybe_use_fullscreen_template'), 99);
        add_filter('body_class', array($this, 'maybe_add_body_class'));
    }

    public function render_shortcode($atts) {
        // Mark fullscreen mode active so other parts of the plugin can respond
        // (e.g. widget container adds data-fullscreen="1", enqueue logic stays on).
        $GLOBALS['agwpai_fullscreen_active'] = true;

        // The actual chat is rendered via wp_footer by Chat_Widget::render_chat_widget().
        // Output only a placeholder so the page has something inside <main> if the
        // theme template renders any wrapper before being replaced.
        return '<div id="agwpai-fullscreen-root" data-agwpai-fullscreen="1"></div>';
    }

    public function maybe_use_fullscreen_template($template) {
        if (!is_singular()) {
            return $template;
        }

        $post = get_post();
        if (!$post || !has_shortcode($post->post_content, self::SHORTCODE_TAG)) {
            return $template;
        }

        $GLOBALS['agwpai_fullscreen_active'] = true;

        $custom = AGWPAI_PLUGIN_DIR . 'public/views/fullscreen-template.php';
        if (file_exists($custom)) {
            return $custom;
        }

        return $template;
    }

    public function maybe_add_body_class($classes) {
        if (is_singular()) {
            $post = get_post();
            if ($post && has_shortcode($post->post_content, self::SHORTCODE_TAG)) {
                $classes[] = 'agwpai-fullscreen-active';
            }
        }
        return $classes;
    }
}
