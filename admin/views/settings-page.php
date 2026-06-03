<?php
/**
 * Settings page template.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin/views
 */

if (!defined('WPINC')) {
    die;
}

$general_settings    = get_option('agwpai_general_settings', array());
$ai_settings         = get_option('agwpai_ai_settings', array());
$appearance_settings = get_option('agwpai_appearance_settings', array());
?>

<div class="wrap audio-guide-4wp-ai-settings">
    <h1 class="agwpai-page-header"><?php echo esc_html(get_admin_page_title()); ?></h1>

    <h2 class="nav-tab-wrapper">
        <a href="?page=audio-guide-4wp-ai-settings&tab=general"
           class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">
           <?php _e('General', 'audio-guide-4wp-ai'); ?>
        </a>

        <a href="?page=audio-guide-4wp-ai-settings&tab=ai"
           class="nav-tab <?php echo $active_tab == 'ai' ? 'nav-tab-active' : ''; ?>">
           <?php _e('AI Provider', 'audio-guide-4wp-ai'); ?>
        </a>

        <a href="?page=audio-guide-4wp-ai-settings&tab=appearance"
           class="nav-tab <?php echo $active_tab == 'appearance' ? 'nav-tab-active' : ''; ?>">
           <?php _e('Appearance', 'audio-guide-4wp-ai'); ?>
        </a>
    </h2>

    <div class="audio-guide-4wp-ai-settings-content">
        <?php if ($active_tab == 'general'): ?>
            <?php require_once AGWPAI_PLUGIN_DIR . 'admin/views/settings-general.php'; ?>
        <?php elseif ($active_tab == 'ai'): ?>
            <?php require_once AGWPAI_PLUGIN_DIR . 'admin/views/settings-ai.php'; ?>
        <?php elseif ($active_tab == 'appearance'): ?>
            <?php require_once AGWPAI_PLUGIN_DIR . 'admin/views/settings-appearance.php'; ?>
        <?php endif; ?>
    </div>

    <div class="audio-guide-4wp-ai-settings-footer">
        <div id="setting-error-settings_updated" class="notice notice-success settings-error is-dismissible" style="display:none;">
            <p><?php _e('Settings saved successfully.', 'audio-guide-4wp-ai'); ?></p>
        </div>
        <div id="setting-error-settings_error" class="notice notice-error settings-error is-dismissible" style="display:none;">
            <p><?php _e('Error saving settings. Please try again.', 'audio-guide-4wp-ai'); ?></p>
        </div>
    </div>
</div>
