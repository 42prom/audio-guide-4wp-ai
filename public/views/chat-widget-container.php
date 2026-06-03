<?php
/**
 * Chat widget container — renders on pages with [agwpai_fullscreen] shortcode.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/public/views
 */

if (!defined('WPINC')) {
    die;
}

$appearance = isset($appearance_settings) && is_array($appearance_settings) ? $appearance_settings : array();
$primary    = isset($appearance['primary_color']) ? $appearance['primary_color'] : '#4c66ef';
$bot_bg     = isset($appearance['bot_message_bg']) ? $appearance['bot_message_bg'] : '#f0f4ff';
$user_bg    = isset($appearance['user_message_bg']) ? $appearance['user_message_bg'] : '#e1ebff';
$text_color = isset($appearance['text_color']) ? $appearance['text_color'] : '#333';
$title_col  = isset($appearance['title_color']) ? $appearance['title_color'] : '#ffffff';
$radius     = isset($appearance['border_radius']) ? $appearance['border_radius'] : '8px';
?>
<style>
.agwpai-root {
    --c-primary: <?php echo esc_html($primary); ?>;
    --c-bot-bg: <?php echo esc_html($bot_bg); ?>;
    --c-user-bg: <?php echo esc_html($user_bg); ?>;
    --c-text: <?php echo esc_html($text_color); ?>;
    --c-title: <?php echo esc_html($title_col); ?>;
    --c-radius: <?php echo esc_html($radius); ?>;
}
</style>

<div class="agwpai-root" id="agwpai-root" aria-live="polite">

    <header class="agwpai-header">
        <h1 class="agwpai-title" id="agwpai-title">Chat</h1>
        <button type="button"
                class="agwpai-restart"
                id="agwpai-restart"
                aria-label="Restart chat"
                title="Restart chat"
                hidden>
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 3-6.7"></path>
                <polyline points="3 4 3 10 9 10"></polyline>
            </svg>
        </button>
    </header>

    <section class="agwpai-lang-picker" id="agwpai-lang-picker" hidden>
        <p class="agwpai-lang-prompt" id="agwpai-lang-prompt"></p>
        <div class="agwpai-lang-buttons" id="agwpai-lang-buttons"></div>
    </section>

    <section class="agwpai-chat" id="agwpai-chat" hidden>
        <div class="agwpai-messages" id="agwpai-messages" role="log" aria-relevant="additions"></div>

        <div class="agwpai-suggestions-wrap" id="agwpai-suggestions-wrap" hidden>
            <div class="agwpai-suggestions-label" id="agwpai-suggestions-label"></div>
            <div class="agwpai-suggestions" id="agwpai-suggestions" aria-label="Suggested questions"></div>
        </div>

        <form class="agwpai-input-bar" id="agwpai-input-bar" autocomplete="off">
            <input type="text" class="agwpai-input" id="agwpai-input" autocomplete="off" />
            <button type="submit" class="agwpai-send" id="agwpai-send" aria-label="Send">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
            </button>
        </form>
    </section>
</div>
