<?php
/**
 * Dashboard page template.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin/views
 */

if (!defined('WPINC')) {
    die;
}

global $wpdb;
$table_conv = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;
$total_conversations = intval($wpdb->get_var("SELECT COUNT(*) FROM $table_conv"));

$ai_settings = get_option('agwpai_ai_settings', array());
$active_provider = isset($ai_settings['default_provider']) ? $ai_settings['default_provider'] : 'openai';
$active_provider_key = $active_provider . '_api_key';
$active_provider_configured = !empty($ai_settings[$active_provider_key]);
?>

<div class="wrap audio-guide-4wp-ai-dashboard">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

    <div class="agwpai-admin-banner" style="background:#fafafa;border:1px solid #e5e5e5;padding:16px 20px;border-radius:8px;margin:16px 0;">
        <h2 style="margin:0 0 6px;"><?php _e('Welcome to Audio Guide 4 WP + AI', 'audio-guide-4wp-ai'); ?></h2>
        <p style="margin:0;color:#555;">
            <?php _e('Configure suggestion questions with audio answers in the Suggestions page, and set up the AI fallback provider in Settings.', 'audio-guide-4wp-ai'); ?>
        </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin:20px 0;">
        <div style="background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:16px;">
            <div style="font-size:28px;font-weight:600;"><?php echo number_format($total_conversations); ?></div>
            <div style="color:#666;"><?php _e('Total Conversations', 'audio-guide-4wp-ai'); ?></div>
        </div>
        <div style="background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:16px;">
            <div style="font-size:18px;font-weight:600;color:<?php echo $active_provider_configured ? '#3a8e3a' : '#c62828'; ?>;">
                <?php echo $active_provider_configured ? __('Configured', 'audio-guide-4wp-ai') : __('Not configured', 'audio-guide-4wp-ai'); ?>
            </div>
            <div style="color:#666;"><?php printf(__('AI Provider: %s', 'audio-guide-4wp-ai'), esc_html($active_provider)); ?></div>
        </div>
    </div>

    <h2><?php _e('Quick Links', 'audio-guide-4wp-ai'); ?></h2>
    <p>
        <a href="<?php echo esc_url(admin_url('admin.php?page=audio-guide-4wp-ai-suggestions')); ?>" class="button button-primary"><?php _e('Manage Suggestions', 'audio-guide-4wp-ai'); ?></a>
        <a href="<?php echo esc_url(admin_url('admin.php?page=audio-guide-4wp-ai-settings')); ?>" class="button"><?php _e('Settings', 'audio-guide-4wp-ai'); ?></a>
    </p>

    <h2><?php _e('Usage', 'audio-guide-4wp-ai'); ?></h2>
    <p>
        <?php _e('To display the chat on a page, paste this shortcode into the page content:', 'audio-guide-4wp-ai'); ?>
    </p>
    <p><code>[agwpai_fullscreen]</code></p>
</div>
