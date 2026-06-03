<?php
/**
 * General settings tab.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin/views
 */

if (!defined('WPINC')) {
    die;
}
?>

<form method="post" action="options.php" id="agwpai-general-settings-form" class="agwpai-settings-form">
    <?php settings_fields('agwpai_general_settings'); ?>

    <p class="description" style="margin-bottom:16px;">
        <?php _e('Welcome messages and suggestion questions are managed per language in the Suggestions page.', 'audio-guide-4wp-ai'); ?>
    </p>

    <table class="form-table">
        <tr>
            <th scope="row">
                <label for="chat_title"><?php _e('Chat Title', 'audio-guide-4wp-ai'); ?></label>
            </th>
            <td>
                <input type="text" name="agwpai_general_settings[chat_title]" id="chat_title" class="regular-text" value="<?php echo esc_attr(isset($general_settings['chat_title']) ? $general_settings['chat_title'] : ''); ?>" placeholder="<?php _e('Chat', 'audio-guide-4wp-ai'); ?>">
                <p class="description"><?php _e('The title shown at the top of the chat.', 'audio-guide-4wp-ai'); ?></p>
            </td>
        </tr>

        <tr>
            <th scope="row">
                <label for="placeholder_text"><?php _e('Input Placeholder', 'audio-guide-4wp-ai'); ?></label>
            </th>
            <td>
                <input type="text" name="agwpai_general_settings[placeholder_text]" id="placeholder_text" class="regular-text" value="<?php echo esc_attr(isset($general_settings['placeholder_text']) ? $general_settings['placeholder_text'] : ''); ?>" placeholder="<?php _e('Type your message...', 'audio-guide-4wp-ai'); ?>">
                <p class="description"><?php _e('Placeholder text shown in the message input.', 'audio-guide-4wp-ai'); ?></p>
            </td>
        </tr>
    </table>

    <div class="agwpai-settings-actions">
        <button type="submit" class="button button-primary agwpai-save-button" data-settings-group="general">
            <?php _e('Save Settings', 'audio-guide-4wp-ai'); ?>
        </button>
        <span class="agwpai-save-status"></span>
    </div>
</form>

<style>
.agwpai-settings-actions { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
.agwpai-save-status { display: inline-block; margin-left: 10px; font-style: italic; }
</style>
