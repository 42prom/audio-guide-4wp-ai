<?php
/**
 * Suggestions admin page view.
 *
 * @var array  $data
 * @var string $active_lang
 * @var string $nonce
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin/views
 */

if (!defined('WPINC')) {
    die;
}
?>

<div class="wrap agwpai-suggestions">
    <h1><?php _e('Suggestions', 'audio-guide-4wp-ai'); ?></h1>

    <div class="cs-howto">
        <div class="cs-howto-step">
            <div class="cs-howto-step-num">1</div>
            <div class="cs-howto-step-body">
                <strong><?php _e('Main questions', 'audio-guide-4wp-ai'); ?></strong>
                <span><?php _e('Stack vertically as the primary suggestion list shown to the user.', 'audio-guide-4wp-ai'); ?></span>
            </div>
        </div>
        <div class="cs-howto-arrow">→</div>
        <div class="cs-howto-step">
            <div class="cs-howto-step-num">2</div>
            <div class="cs-howto-step-body">
                <strong><?php _e('Main answer plays', 'audio-guide-4wp-ai'); ?></strong>
                <span><?php _e('User taps a main question → audio (or text) answer appears.', 'audio-guide-4wp-ai'); ?></span>
            </div>
        </div>
        <div class="cs-howto-arrow">→</div>
        <div class="cs-howto-step">
            <div class="cs-howto-step-num">3</div>
            <div class="cs-howto-step-body">
                <strong><?php _e('Follow-ups (optional)', 'audio-guide-4wp-ai'); ?></strong>
                <span><?php _e('Sub-questions show as horizontal pills under that answer.', 'audio-guide-4wp-ai'); ?></span>
            </div>
        </div>
    </div>

    <div class="cs-languages-bar">
        <span class="cs-langs-title"><?php _e('Languages:', 'audio-guide-4wp-ai'); ?></span>
        <span class="cs-lang-pills" id="cs-lang-pills">
            <?php foreach ($languages as $L):
                $code = $L['code'];
            ?>
                <span class="cs-lang-pill" data-code="<?php echo esc_attr($code); ?>">
                    <span class="cs-lang-flag" aria-hidden="true"><?php echo esc_html($L['flag']); ?></span>
                    <span class="cs-lang-label"><?php echo esc_html($L['label'] ?: $code); ?></span>
                    <button type="button" class="cs-lang-remove" aria-label="<?php esc_attr_e('Remove language', 'audio-guide-4wp-ai'); ?>" title="<?php esc_attr_e('Remove language', 'audio-guide-4wp-ai'); ?>">✕</button>
                </span>
            <?php endforeach; ?>
        </span>
        <button type="button" class="button button-small" id="cs-add-lang-btn">+ <?php _e('Add language', 'audio-guide-4wp-ai'); ?></button>

        <div class="cs-add-lang-form" id="cs-add-lang-form" hidden>
            <input type="text" id="cs-new-lang-code"  placeholder="<?php esc_attr_e('Code (e.g. ka)', 'audio-guide-4wp-ai'); ?>" maxlength="5">
            <input type="text" id="cs-new-lang-label" placeholder="<?php esc_attr_e('Display name (e.g. ქართული)', 'audio-guide-4wp-ai'); ?>">
            <input type="text" id="cs-new-lang-flag"  placeholder="<?php esc_attr_e('Flag (e.g. 🇬🇪)', 'audio-guide-4wp-ai'); ?>" maxlength="6">
            <button type="button" class="button button-primary button-small" id="cs-save-lang"><?php _e('Save', 'audio-guide-4wp-ai'); ?></button>
            <button type="button" class="button-link" id="cs-cancel-lang"><?php _e('Cancel', 'audio-guide-4wp-ai'); ?></button>
        </div>
    </div>

    <h2 class="nav-tab-wrapper">
        <?php foreach ($languages as $L):
            $code   = $L['code'];
            $label  = ($L['flag'] ? $L['flag'] . ' ' : '') . ($L['label'] ?: $code);
            $active = ($active_lang === $code) ? 'nav-tab-active' : '';
            $count  = isset($data[$code]['items']) ? count($data[$code]['items']) : 0;
        ?>
            <a href="?page=audio-guide-4wp-ai-suggestions&lang=<?php echo esc_attr($code); ?>"
               class="nav-tab <?php echo esc_attr($active); ?>">
                <?php echo esc_html($label); ?>
                <span class="cs-tab-count">(<?php echo (int) $count; ?>)</span>
            </a>
        <?php endforeach; ?>
    </h2>

    <div class="agwpai-suggestions-editor" data-lang="<?php echo esc_attr($active_lang); ?>">
        <input type="hidden" id="agwpai-suggestions-nonce" value="<?php echo esc_attr($nonce); ?>">

        <div class="cs-card">
            <h2 class="cs-card-title"><?php _e('Language Settings', 'audio-guide-4wp-ai'); ?></h2>

            <table class="form-table">
                <tr>
                    <th scope="row"><label for="cs-welcome"><?php _e('Welcome Message', 'audio-guide-4wp-ai'); ?></label></th>
                    <td>
                        <textarea id="cs-welcome" class="large-text" rows="3"><?php echo esc_textarea($data[$active_lang]['welcome']); ?></textarea>
                        <p class="description"><?php _e('Shown automatically after the user picks this language.', 'audio-guide-4wp-ai'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Welcome Audio', 'audio-guide-4wp-ai'); ?></th>
                    <td>
                        <?php $welcome_audio_url = isset($data[$active_lang]['welcome_audio_url']) ? $data[$active_lang]['welcome_audio_url'] : ''; ?>
                        <div class="cs-welcome-audio">
                            <span class="cs-welcome-audio-status">
                                <?php if (!empty($welcome_audio_url)): ?>
                                    <span class="cs-badge cs-badge-ok">✓ <?php _e('Audio attached', 'audio-guide-4wp-ai'); ?></span>
                                <?php else: ?>
                                    <span class="cs-badge cs-badge-warn">⚠ <?php _e('No audio yet', 'audio-guide-4wp-ai'); ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="cs-welcome-audio-preview">
                                <?php if (!empty($welcome_audio_url)): ?>
                                    <audio controls preload="none" src="<?php echo esc_url($welcome_audio_url); ?>"></audio>
                                <?php endif; ?>
                            </span>
                            <span class="cs-welcome-audio-actions">
                                <button type="button" class="button" id="cs-pick-welcome-audio">
                                    <?php echo !empty($welcome_audio_url) ? esc_html__('Replace audio', 'audio-guide-4wp-ai') : esc_html__('Pick audio', 'audio-guide-4wp-ai'); ?>
                                </button>
                                <button type="button" class="button-link cs-remove-welcome-audio" <?php echo !empty($welcome_audio_url) ? '' : 'style="display:none;"'; ?>>
                                    <?php _e('Remove', 'audio-guide-4wp-ai'); ?>
                                </button>
                            </span>
                            <input type="hidden" id="cs-welcome-audio-id"  value="<?php echo (int) ($data[$active_lang]['welcome_audio_id'] ?? 0); ?>">
                            <input type="hidden" id="cs-welcome-audio-url" value="<?php echo esc_url($welcome_audio_url); ?>">
                        </div>
                        <p class="description"><?php _e('Plays every time the chat is opened or refreshed (after the user picks this language). Browsers may block autoplay on reload — the play button is always available.', 'audio-guide-4wp-ai'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cs-title"><?php _e('Chat Title', 'audio-guide-4wp-ai'); ?></label></th>
                    <td>
                        <input type="text" id="cs-title" class="regular-text" value="<?php echo esc_attr($data[$active_lang]['title']); ?>">
                        <p class="description"><?php _e('Appears in the chat header.', 'audio-guide-4wp-ai'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cs-placeholder"><?php _e('Input Placeholder', 'audio-guide-4wp-ai'); ?></label></th>
                    <td>
                        <input type="text" id="cs-placeholder" class="regular-text" value="<?php echo esc_attr($data[$active_lang]['placeholder']); ?>">
                        <p class="description"><?php _e('Hint inside the message input box.', 'audio-guide-4wp-ai'); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="cs-card">
            <h2 class="cs-card-title">
                <?php _e('Main Questions', 'audio-guide-4wp-ai'); ?>
                <span class="cs-card-hint"><?php _e('Drag ⋮⋮ to reorder', 'audio-guide-4wp-ai'); ?></span>
            </h2>

            <div id="cs-items-list" class="cs-items-list">
                <?php foreach ($data[$active_lang]['items'] as $idx => $item):
                    $has_audio = !empty($item['audio_url']);
                    $has_image = !empty($item['image_url']);
                    $has_yt    = !empty($item['youtube_url']);
                    $children  = isset($item['children']) && is_array($item['children']) ? $item['children'] : array();
                ?>
                    <div class="cs-item <?php echo $has_audio ? 'has-audio' : 'no-audio'; ?>" data-id="<?php echo esc_attr($item['id']); ?>">
                        <div class="cs-item-drag" title="<?php esc_attr_e('Drag to reorder', 'audio-guide-4wp-ai'); ?>">⋮⋮</div>
                        <div class="cs-item-index"><?php echo (int) $idx + 1; ?></div>
                        <div class="cs-item-body">
                            <input type="text"
                                   class="cs-item-question"
                                   value="<?php echo esc_attr($item['question']); ?>"
                                   placeholder="<?php esc_attr_e('Question (e.g. What are your opening hours?)', 'audio-guide-4wp-ai'); ?>">

                            <div class="cs-item-audio">
                                <span class="cs-audio-status">
                                    <?php if ($has_audio): ?>
                                        <span class="cs-badge cs-badge-ok">✓ <?php _e('Audio attached', 'audio-guide-4wp-ai'); ?></span>
                                    <?php else: ?>
                                        <span class="cs-badge cs-badge-warn">⚠ <?php _e('No audio yet', 'audio-guide-4wp-ai'); ?></span>
                                    <?php endif; ?>
                                </span>

                                <span class="cs-audio-preview">
                                    <?php if ($has_audio): ?>
                                        <audio controls preload="none" src="<?php echo esc_url($item['audio_url']); ?>"></audio>
                                    <?php endif; ?>
                                </span>

                                <span class="cs-audio-actions">
                                    <button type="button" class="button cs-pick-audio">
                                        <?php echo $has_audio ? esc_html__('Replace audio', 'audio-guide-4wp-ai') : esc_html__('Pick audio', 'audio-guide-4wp-ai'); ?>
                                    </button>
                                    <button type="button" class="button-link cs-remove-audio" <?php echo $has_audio ? '' : 'style="display:none;"'; ?>>
                                        <?php _e('Remove', 'audio-guide-4wp-ai'); ?>
                                    </button>
                                </span>

                                <input type="hidden" class="cs-audio-id" value="<?php echo (int) $item['audio_id']; ?>">
                                <input type="hidden" class="cs-audio-url" value="<?php echo esc_url($item['audio_url']); ?>">
                            </div>

                            <div class="cs-media-extras">
                                <textarea
                                    class="cs-item-answer"
                                    rows="2"
                                    placeholder="<?php esc_attr_e('Optional text answer (shown above any media)', 'audio-guide-4wp-ai'); ?>"><?php echo esc_textarea(isset($item['answer']) ? $item['answer'] : ''); ?></textarea>

                                <div class="cs-image-block">
                                    <span class="cs-image-status">
                                        <?php if ($has_image): ?>
                                            <span class="cs-badge cs-badge-ok">🖼 <?php _e('Image attached', 'audio-guide-4wp-ai'); ?></span>
                                        <?php else: ?>
                                            <span class="cs-badge cs-badge-neutral"><?php _e('No image', 'audio-guide-4wp-ai'); ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="cs-image-preview">
                                        <?php if ($has_image): ?>
                                            <img src="<?php echo esc_url($item['image_url']); ?>" alt="">
                                        <?php endif; ?>
                                    </span>
                                    <span class="cs-image-actions">
                                        <button type="button" class="button cs-pick-image">
                                            <?php echo $has_image ? esc_html__('Replace image', 'audio-guide-4wp-ai') : esc_html__('+ Add image', 'audio-guide-4wp-ai'); ?>
                                        </button>
                                        <button type="button" class="button-link cs-remove-image" <?php echo $has_image ? '' : 'style="display:none;"'; ?>>
                                            <?php _e('Remove', 'audio-guide-4wp-ai'); ?>
                                        </button>
                                    </span>
                                    <input type="hidden" class="cs-image-id"  value="<?php echo (int) (isset($item['image_id']) ? $item['image_id'] : 0); ?>">
                                    <input type="hidden" class="cs-image-url" value="<?php echo esc_url(isset($item['image_url']) ? $item['image_url'] : ''); ?>">
                                </div>

                                <div class="cs-youtube-block">
                                    <label class="cs-youtube-label">▶ <?php _e('YouTube URL (optional)', 'audio-guide-4wp-ai'); ?></label>
                                    <input type="url"
                                           class="cs-youtube-url"
                                           value="<?php echo esc_url(isset($item['youtube_url']) ? $item['youtube_url'] : ''); ?>"
                                           placeholder="https://youtu.be/...">
                                </div>
                            </div>

                            <div class="cs-children" <?php echo empty($children) ? 'hidden' : ''; ?>>
                                <div class="cs-children-header">
                                    <span class="cs-children-icon" aria-hidden="true">↳</span>
                                    <?php _e('Follow-up questions for this main', 'audio-guide-4wp-ai'); ?>
                                    <span class="cs-children-hint">— <?php _e('shown as horizontal pills under this answer', 'audio-guide-4wp-ai'); ?></span>
                                </div>
                                <div class="cs-children-list">
                                    <?php foreach ($children as $child):
                                        $child_has_audio = !empty($child['audio_url']);
                                        $child_has_image = !empty($child['image_url']);
                                    ?>
                                        <div class="cs-child <?php echo $child_has_audio ? 'has-audio' : ''; ?>" data-id="<?php echo esc_attr($child['id']); ?>">
                                            <input type="text"
                                                   class="cs-child-question"
                                                   value="<?php echo esc_attr($child['question']); ?>"
                                                   placeholder="<?php esc_attr_e('Sub-question', 'audio-guide-4wp-ai'); ?>">
                                            <textarea
                                                class="cs-child-answer"
                                                rows="2"
                                                placeholder="<?php esc_attr_e('Optional text answer (used if no audio is attached)', 'audio-guide-4wp-ai'); ?>"><?php echo esc_textarea(isset($child['answer']) ? $child['answer'] : ''); ?></textarea>
                                            <div class="cs-child-audio">
                                                <span class="cs-child-audio-status">
                                                    <?php if ($child_has_audio): ?>
                                                        <span class="cs-badge cs-badge-ok">✓ <?php _e('Audio', 'audio-guide-4wp-ai'); ?></span>
                                                    <?php else: ?>
                                                        <span class="cs-badge cs-badge-neutral"><?php _e('Text only', 'audio-guide-4wp-ai'); ?></span>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="cs-child-audio-preview">
                                                    <?php if ($child_has_audio): ?>
                                                        <audio controls preload="none" src="<?php echo esc_url($child['audio_url']); ?>"></audio>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="cs-child-audio-actions">
                                                    <button type="button" class="button button-small cs-child-pick-audio">
                                                        <?php echo $child_has_audio ? esc_html__('Replace audio', 'audio-guide-4wp-ai') : esc_html__('Add audio', 'audio-guide-4wp-ai'); ?>
                                                    </button>
                                                    <button type="button" class="button-link cs-child-remove-audio" <?php echo $child_has_audio ? '' : 'style="display:none;"'; ?>>
                                                        <?php _e('Remove', 'audio-guide-4wp-ai'); ?>
                                                    </button>
                                                </span>
                                                <input type="hidden" class="cs-child-audio-id" value="<?php echo (int) $child['audio_id']; ?>">
                                                <input type="hidden" class="cs-child-audio-url" value="<?php echo esc_url($child['audio_url']); ?>">
                                            </div>
                                            <div class="cs-child-media-extras">
                                                <div class="cs-child-image-block">
                                                    <span class="cs-child-image-status">
                                                        <?php if ($child_has_image): ?>
                                                            <span class="cs-badge cs-badge-ok">🖼 <?php _e('Image', 'audio-guide-4wp-ai'); ?></span>
                                                        <?php else: ?>
                                                            <span class="cs-badge cs-badge-neutral"><?php _e('No image', 'audio-guide-4wp-ai'); ?></span>
                                                        <?php endif; ?>
                                                    </span>
                                                    <span class="cs-child-image-preview">
                                                        <?php if ($child_has_image): ?>
                                                            <img src="<?php echo esc_url($child['image_url']); ?>" alt="">
                                                        <?php endif; ?>
                                                    </span>
                                                    <span class="cs-child-image-actions">
                                                        <button type="button" class="button button-small cs-child-pick-image">
                                                            <?php echo $child_has_image ? esc_html__('Replace image', 'audio-guide-4wp-ai') : esc_html__('+ Add image', 'audio-guide-4wp-ai'); ?>
                                                        </button>
                                                        <button type="button" class="button-link cs-child-remove-image" <?php echo $child_has_image ? '' : 'style="display:none;"'; ?>>
                                                            <?php _e('Remove', 'audio-guide-4wp-ai'); ?>
                                                        </button>
                                                    </span>
                                                    <input type="hidden" class="cs-child-image-id"  value="<?php echo (int) (isset($child['image_id']) ? $child['image_id'] : 0); ?>">
                                                    <input type="hidden" class="cs-child-image-url" value="<?php echo esc_url(isset($child['image_url']) ? $child['image_url'] : ''); ?>">
                                                </div>
                                                <input type="url"
                                                       class="cs-child-youtube-url"
                                                       value="<?php echo esc_url(isset($child['youtube_url']) ? $child['youtube_url'] : ''); ?>"
                                                       placeholder="▶ YouTube URL (optional)">
                                            </div>
                                            <button type="button" class="cs-child-delete" aria-label="<?php esc_attr_e('Delete sub-question', 'audio-guide-4wp-ai'); ?>">✕</button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <p class="cs-children-add-row">
                                <button type="button" class="button button-small cs-add-child">
                                    + <?php _e('Add follow-up question', 'audio-guide-4wp-ai'); ?>
                                </button>
                            </p>
                        </div>
                        <button type="button" class="cs-delete" title="<?php esc_attr_e('Delete this suggestion', 'audio-guide-4wp-ai'); ?>" aria-label="<?php esc_attr_e('Delete', 'audio-guide-4wp-ai'); ?>">✕</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cs-empty-state" <?php echo !empty($data[$active_lang]['items']) ? 'style="display:none;"' : ''; ?>>
                <p>
                    <?php _e('No suggestions yet for this language. Add your first one — visitors will see it as a clickable question in the chat.', 'audio-guide-4wp-ai'); ?>
                </p>
            </div>

            <p class="cs-add-row">
                <button type="button" class="button button-primary button-large cs-add-main-btn" id="cs-add-item">
                    + <?php _e('Add main question', 'audio-guide-4wp-ai'); ?>
                </button>
                <span class="cs-add-row-hint"><?php _e('Adds a new top-level question to the chat suggestion list.', 'audio-guide-4wp-ai'); ?></span>
            </p>
        </div>

        <div class="cs-save-bar">
            <button type="button" class="button button-primary button-large" id="cs-save">
                💾 <?php _e('Save Changes', 'audio-guide-4wp-ai'); ?>
            </button>
            <span id="cs-save-status" aria-live="polite"></span>
        </div>
    </div>
</div>

<template id="cs-item-template">
    <div class="cs-item no-audio" data-id="">
        <div class="cs-item-drag" title="<?php esc_attr_e('Drag to reorder', 'audio-guide-4wp-ai'); ?>">⋮⋮</div>
        <div class="cs-item-index">•</div>
        <div class="cs-item-body">
            <input type="text" class="cs-item-question" placeholder="<?php esc_attr_e('Question (e.g. What are your opening hours?)', 'audio-guide-4wp-ai'); ?>">
            <div class="cs-item-audio">
                <span class="cs-audio-status">
                    <span class="cs-badge cs-badge-warn">⚠ <?php _e('No audio yet', 'audio-guide-4wp-ai'); ?></span>
                </span>
                <span class="cs-audio-preview"></span>
                <span class="cs-audio-actions">
                    <button type="button" class="button cs-pick-audio"><?php _e('Pick audio', 'audio-guide-4wp-ai'); ?></button>
                    <button type="button" class="button-link cs-remove-audio" style="display:none;"><?php _e('Remove', 'audio-guide-4wp-ai'); ?></button>
                </span>
                <input type="hidden" class="cs-audio-id" value="0">
                <input type="hidden" class="cs-audio-url" value="">
            </div>
            <div class="cs-media-extras">
                <textarea class="cs-item-answer" rows="2" placeholder="<?php esc_attr_e('Optional text answer (shown above any media)', 'audio-guide-4wp-ai'); ?>"></textarea>
                <div class="cs-image-block">
                    <span class="cs-image-status"><span class="cs-badge cs-badge-neutral"><?php _e('No image', 'audio-guide-4wp-ai'); ?></span></span>
                    <span class="cs-image-preview"></span>
                    <span class="cs-image-actions">
                        <button type="button" class="button cs-pick-image"><?php _e('+ Add image', 'audio-guide-4wp-ai'); ?></button>
                        <button type="button" class="button-link cs-remove-image" style="display:none;"><?php _e('Remove', 'audio-guide-4wp-ai'); ?></button>
                    </span>
                    <input type="hidden" class="cs-image-id"  value="0">
                    <input type="hidden" class="cs-image-url" value="">
                </div>
                <div class="cs-youtube-block">
                    <label class="cs-youtube-label">▶ <?php _e('YouTube URL (optional)', 'audio-guide-4wp-ai'); ?></label>
                    <input type="url" class="cs-youtube-url" placeholder="https://youtu.be/...">
                </div>
            </div>
            <div class="cs-children" hidden>
                <div class="cs-children-header">
                    <span class="cs-children-icon" aria-hidden="true">↳</span>
                    <?php _e('Follow-up questions for this main', 'audio-guide-4wp-ai'); ?>
                    <span class="cs-children-hint">— <?php _e('shown as horizontal pills under this answer', 'audio-guide-4wp-ai'); ?></span>
                </div>
                <div class="cs-children-list"></div>
            </div>
            <p class="cs-children-add-row">
                <button type="button" class="button button-small cs-add-child">
                    + <?php _e('Add follow-up question', 'audio-guide-4wp-ai'); ?>
                </button>
            </p>
        </div>
        <button type="button" class="cs-delete" title="<?php esc_attr_e('Delete this suggestion', 'audio-guide-4wp-ai'); ?>" aria-label="<?php esc_attr_e('Delete', 'audio-guide-4wp-ai'); ?>">✕</button>
    </div>
</template>

<template id="cs-child-template">
    <div class="cs-child" data-id="">
        <input type="text" class="cs-child-question" placeholder="<?php esc_attr_e('Sub-question', 'audio-guide-4wp-ai'); ?>">
        <textarea class="cs-child-answer" rows="2" placeholder="<?php esc_attr_e('Optional text answer (used if no audio is attached)', 'audio-guide-4wp-ai'); ?>"></textarea>
        <div class="cs-child-audio">
            <span class="cs-child-audio-status">
                <span class="cs-badge cs-badge-neutral"><?php _e('Text only', 'audio-guide-4wp-ai'); ?></span>
            </span>
            <span class="cs-child-audio-preview"></span>
            <span class="cs-child-audio-actions">
                <button type="button" class="button button-small cs-child-pick-audio"><?php _e('Add audio', 'audio-guide-4wp-ai'); ?></button>
                <button type="button" class="button-link cs-child-remove-audio" style="display:none;"><?php _e('Remove', 'audio-guide-4wp-ai'); ?></button>
            </span>
            <input type="hidden" class="cs-child-audio-id" value="0">
            <input type="hidden" class="cs-child-audio-url" value="">
        </div>
        <div class="cs-child-media-extras">
            <div class="cs-child-image-block">
                <span class="cs-child-image-status"><span class="cs-badge cs-badge-neutral"><?php _e('No image', 'audio-guide-4wp-ai'); ?></span></span>
                <span class="cs-child-image-preview"></span>
                <span class="cs-child-image-actions">
                    <button type="button" class="button button-small cs-child-pick-image"><?php _e('+ Add image', 'audio-guide-4wp-ai'); ?></button>
                    <button type="button" class="button-link cs-child-remove-image" style="display:none;"><?php _e('Remove', 'audio-guide-4wp-ai'); ?></button>
                </span>
                <input type="hidden" class="cs-child-image-id"  value="0">
                <input type="hidden" class="cs-child-image-url" value="">
            </div>
            <input type="url" class="cs-child-youtube-url" placeholder="▶ YouTube URL (optional)">
        </div>
        <button type="button" class="cs-child-delete" aria-label="<?php esc_attr_e('Delete sub-question', 'audio-guide-4wp-ai'); ?>">✕</button>
    </div>
</template>

<style>
.agwpai-suggestions .cs-tab-count { color:#888; font-weight:normal; margin-left:4px; }

/* ─── Language management bar ──────────────────────────────────────────── */
.agwpai-suggestions .cs-languages-bar {
    display:flex; align-items:center; flex-wrap:wrap; gap:8px;
    margin:12px 0 8px;
    padding:10px 14px;
    background:#fff;
    border:1px solid #d8dde5;
    border-radius:8px;
    max-width:980px;
}
.agwpai-suggestions .cs-langs-title {
    font-size:12px; font-weight:600; color:#555;
    text-transform:uppercase; letter-spacing:0.4px;
}
.agwpai-suggestions .cs-lang-pills {
    display:inline-flex; flex-wrap:wrap; gap:6px;
}
.agwpai-suggestions .cs-lang-pill {
    display:inline-flex; align-items:center; gap:6px;
    padding:4px 10px 4px 12px;
    background:#f0f4ff;
    border:1px solid #d4dcf2;
    border-radius:999px;
    font-size:12.5px; color:#333;
}
.agwpai-suggestions .cs-lang-flag { font-size:14px; line-height:1; }
.agwpai-suggestions .cs-lang-remove {
    background:transparent; border:none; cursor:pointer;
    color:#888; font-size:13px; line-height:1;
    padding:0 0 0 4px;
}
.agwpai-suggestions .cs-lang-remove:hover { color:#b32d2e; }
.agwpai-suggestions .cs-add-lang-form {
    display:flex; flex-wrap:wrap; align-items:center; gap:6px;
    flex-basis:100%;
    padding-top:8px; margin-top:4px;
    border-top:1px dashed #e0e4ec;
}
.agwpai-suggestions .cs-add-lang-form input[type="text"] {
    padding:4px 8px;
    font-size:13px;
}
.agwpai-suggestions .cs-add-lang-form #cs-new-lang-code  { width:80px; }
.agwpai-suggestions .cs-add-lang-form #cs-new-lang-label { flex:1 1 200px; min-width:140px; }
.agwpai-suggestions .cs-add-lang-form #cs-new-lang-flag  { width:60px; text-align:center; }

/* ─── How-it-works banner ──────────────────────────────────────────────── */
.agwpai-suggestions .cs-howto {
    display:flex; align-items:stretch; gap:0;
    background:linear-gradient(135deg,#f0f4ff 0%,#e8ecff 100%);
    border:1px solid #d8dff0;
    border-radius:10px;
    padding:14px 18px;
    margin:16px 0 20px;
    max-width:980px;
    flex-wrap:wrap;
}
.agwpai-suggestions .cs-howto-step {
    flex:1 1 220px; display:flex; align-items:flex-start; gap:10px; padding:4px 6px;
}
.agwpai-suggestions .cs-howto-step-num {
    flex:0 0 auto;
    width:26px; height:26px;
    background:#4c66ef; color:#fff;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:13px; font-weight:700;
}
.agwpai-suggestions .cs-howto-step-body {
    display:flex; flex-direction:column; gap:2px;
}
.agwpai-suggestions .cs-howto-step-body strong { font-size:13px; color:#222; }
.agwpai-suggestions .cs-howto-step-body span { font-size:12px; color:#555; line-height:1.4; }
.agwpai-suggestions .cs-howto-arrow {
    display:flex; align-items:center; justify-content:center;
    color:#9ca3b3; font-size:18px; font-weight:300; padding:0 6px;
}
@media (max-width:720px) {
    .agwpai-suggestions .cs-howto-arrow { display:none; }
}

/* Children block — visually attached to parent with left connector. */
.agwpai-suggestions .cs-children {
    margin:10px 0 0 20px;
    padding:10px 12px 12px 18px;
    background:#fafbfd;
    border-left:3px solid #c8d0e7;
    border-radius:0 6px 6px 0;
    position:relative;
}
.agwpai-suggestions .cs-children::before {
    content:'';
    position:absolute;
    left:-3px; top:-10px;
    width:18px; height:14px;
    border-left:3px solid #c8d0e7;
    border-bottom:3px solid #c8d0e7;
    border-radius:0 0 0 6px;
}
.agwpai-suggestions .cs-children-header {
    display:flex; align-items:baseline; gap:6px;
    font-size:12px;
    font-weight:600;
    color:#4c66ef;
    margin-bottom:8px;
    text-transform:none;
    letter-spacing:0;
}
.agwpai-suggestions .cs-children-icon { font-size:16px; color:#4c66ef; }
.agwpai-suggestions .cs-children-hint {
    font-weight:normal; color:#777; font-size:11.5px;
}

.cs-add-main-btn {
    font-size:14px !important;
    padding:6px 18px !important;
    height:auto !important;
}
.cs-add-row-hint {
    margin-left:12px;
    color:#777;
    font-size:12px;
    font-style:italic;
}

.agwpai-suggestions .cs-card {
    background:#fff; border:1px solid #ccd0d4; border-radius:8px;
    padding:20px 24px; margin-top:20px; max-width:980px;
    box-shadow: 0 1px 1px rgba(0,0,0,.04);
}
.agwpai-suggestions .cs-card-title {
    margin:0 0 12px; padding:0; font-size:16px;
    display:flex; align-items:baseline; justify-content:space-between;
    border-bottom:1px solid #eee; padding-bottom:10px;
}
.agwpai-suggestions .cs-card-hint {
    font-size:12px; font-weight:normal; color:#888;
}

.agwpai-suggestions .cs-items-list { display:flex; flex-direction:column; gap:10px; }

.agwpai-suggestions .cs-item {
    display:flex; align-items:stretch; gap:0;
    background:#fff; border:1px solid #d8dde2; border-radius:8px;
    transition: border-color .15s, box-shadow .15s;
    overflow:hidden;
}
.agwpai-suggestions .cs-item:hover { border-color:#9ca3b3; }
.agwpai-suggestions .cs-item.no-audio { border-left:4px solid #f0b429; }
.agwpai-suggestions .cs-item.has-audio { border-left:4px solid #3a8e3a; }

.agwpai-suggestions .cs-item-drag {
    width:28px; flex:0 0 28px;
    display:flex; align-items:center; justify-content:center;
    cursor:grab; font-size:18px; color:#aaa; user-select:none;
    background:#f7f8fa; border-right:1px solid #ececec;
    letter-spacing:-2px;
}
.agwpai-suggestions .cs-item-drag:active { cursor:grabbing; background:#eef0f5; }

.agwpai-suggestions .cs-item-index {
    width:32px; flex:0 0 32px;
    display:flex; align-items:center; justify-content:center;
    font-size:14px; font-weight:600; color:#666;
    background:#f7f8fa; border-right:1px solid #ececec;
}

.agwpai-suggestions .cs-item-body {
    flex:1 1 auto; padding:12px 14px;
    display:flex; flex-direction:column; gap:10px;
}

.agwpai-suggestions .cs-item-question {
    width:100%; padding:8px 12px;
    border:1px solid #d6dbe8; border-radius:4px;
    font-size:14px;
}

.agwpai-suggestions .cs-item-audio {
    display:flex; flex-wrap:wrap; align-items:center; gap:10px;
}

.agwpai-suggestions .cs-audio-preview audio {
    height:32px; max-width:260px; vertical-align:middle;
}

.agwpai-suggestions .cs-badge {
    display:inline-block; padding:3px 10px; border-radius:999px;
    font-size:11px; font-weight:600; letter-spacing:0.2px;
}
.agwpai-suggestions .cs-badge-ok   { background:#e8f5e8; color:#2f7a2f; }
.agwpai-suggestions .cs-badge-warn { background:#fff4dc; color:#9a6a00; }

.agwpai-suggestions .cs-audio-actions {
    display:inline-flex; align-items:center; gap:6px;
    margin-left:auto;
}
.agwpai-suggestions .cs-remove-audio { color:#b32d2e; text-decoration:none; }
.agwpai-suggestions .cs-remove-audio:hover { color:#8a1f20; }

.agwpai-suggestions .cs-delete {
    width:36px; flex:0 0 36px;
    display:flex; align-items:center; justify-content:center;
    background:transparent; border:none; border-left:1px solid #ececec;
    color:#999; cursor:pointer; font-size:14px;
    transition: background .15s, color .15s;
}
.agwpai-suggestions .cs-delete:hover { background:#fce8e8; color:#b32d2e; }

.agwpai-suggestions .cs-item.cs-dragging { opacity:0.5; }
.agwpai-suggestions .cs-item.cs-drop-target { border-color:#2271b1; box-shadow: 0 0 0 2px rgba(34,113,177,.15); }

.agwpai-suggestions .cs-badge-neutral { background:#eef0f5; color:#555; }

/* ─── Main item answer block (text + media attachments) ───────────────── */
.agwpai-suggestions .cs-media-extras {
    display:flex; flex-direction:column; gap:10px;
    padding:12px 14px;
    background:#f9faff;
    border:1px solid #e3e7f3;
    border-radius:8px;
}

.agwpai-suggestions .cs-item-answer {
    width:100%;
    min-height:64px;
    padding:8px 10px;
    border:1px solid #d6dbe8;
    border-radius:6px;
    background:#fff;
    font-family:inherit;
    font-size:13.5px;
    line-height:1.45;
    resize:vertical;
    box-sizing:border-box;
}
.agwpai-suggestions .cs-item-answer:focus {
    outline:none;
    border-color:#7f95f0;
    box-shadow:0 0 0 2px rgba(76,102,239,0.10);
}

/* Grid rows for image / YouTube blocks — same height, consistent spacing.   */
.agwpai-suggestions .cs-image-block,
.agwpai-suggestions .cs-youtube-block {
    display:flex; align-items:center; gap:10px;
    flex-wrap:wrap;
    min-height:34px;
}

.agwpai-suggestions .cs-image-preview img {
    height:40px; width:auto;
    border-radius:4px;
    border:1px solid #e0e4ec;
    display:block;
}
.agwpai-suggestions .cs-image-actions,
.agwpai-suggestions .cs-youtube-block { gap:8px; }
.agwpai-suggestions .cs-image-actions { margin-left:auto; }

.agwpai-suggestions .cs-youtube-label {
    flex:0 0 auto;
    font-size:12px; font-weight:600; color:#555;
    text-transform:none; letter-spacing:0;
}
.agwpai-suggestions .cs-youtube-url {
    flex:1 1 240px;
    min-width:200px;
    padding:6px 10px;
    border:1px solid #d6dbe8;
    border-radius:4px;
    font-size:13px;
    background:#fff;
}
.agwpai-suggestions .cs-youtube-url:focus {
    outline:none;
    border-color:#7f95f0;
    box-shadow:0 0 0 2px rgba(76,102,239,0.10);
}

/* Audio block tidier — preview + actions inline. */
.agwpai-suggestions .cs-item-audio { min-height:34px; }
.agwpai-suggestions .cs-audio-actions { gap:8px; }

/* ─── Sub-question (child) editor ─────────────────────────────────────── */
.agwpai-suggestions .cs-children-list {
    display:flex; flex-direction:column; gap:8px;
}
.agwpai-suggestions .cs-child {
    display:grid;
    grid-template-columns: 1fr 32px;
    gap:8px;
    background:#fff;
    border:1px solid #e2e6f5;
    border-radius:6px;
    padding:10px 12px;
    align-items:start;
}
.agwpai-suggestions .cs-child.has-audio { border-left:3px solid #3a8e3a; }

.agwpai-suggestions .cs-child > * { grid-column:1; }
.agwpai-suggestions .cs-child > .cs-child-delete { grid-column:2; grid-row:1; }

.agwpai-suggestions .cs-child-question,
.agwpai-suggestions .cs-child-answer {
    width:100%;
    padding:6px 10px;
    border:1px solid #d6dbe8;
    border-radius:4px;
    background:#fff;
    font-size:13px;
    font-family:inherit;
    box-sizing:border-box;
}
.agwpai-suggestions .cs-child-question:focus,
.agwpai-suggestions .cs-child-answer:focus,
.agwpai-suggestions .cs-child-youtube-url:focus {
    outline:none;
    border-color:#7f95f0;
    box-shadow:0 0 0 2px rgba(76,102,239,0.10);
}
.agwpai-suggestions .cs-child-answer {
    min-height:46px;
    resize:vertical;
    line-height:1.4;
}

/* Media rows inside a child — same compact alignment as main. */
.agwpai-suggestions .cs-child-audio,
.agwpai-suggestions .cs-child-image-block,
.agwpai-suggestions .cs-child-media-extras {
    display:flex; flex-wrap:wrap; align-items:center; gap:8px;
    min-height:30px;
}
.agwpai-suggestions .cs-child-media-extras { gap:10px; }
.agwpai-suggestions .cs-child-audio-preview audio { height:28px; max-width:200px; }
.agwpai-suggestions .cs-child-audio-actions,
.agwpai-suggestions .cs-child-image-actions { margin-left:auto; gap:6px; }
.agwpai-suggestions .cs-child-image-preview img {
    height:32px; width:auto;
    border-radius:4px;
    border:1px solid #e0e4ec;
    display:block;
}
.agwpai-suggestions .cs-child-remove-audio,
.agwpai-suggestions .cs-child-remove-image {
    color:#b32d2e; text-decoration:none;
}
.agwpai-suggestions .cs-child-youtube-url {
    flex:1 1 220px;
    min-width:180px;
    padding:6px 10px;
    border:1px solid #d6dbe8;
    border-radius:4px;
    font-size:13px;
    background:#fff;
}

.agwpai-suggestions .cs-child-delete {
    width:28px; height:28px;
    background:transparent; border:none;
    color:#999; cursor:pointer; font-size:13px;
    border-radius:4px;
    align-self:center; justify-self:center;
}
.agwpai-suggestions .cs-child-delete:hover { background:#fce8e8; color:#b32d2e; }

.agwpai-suggestions .cs-children-add-row { margin:10px 0 0; }

.agwpai-suggestions .cs-welcome-audio {
    display:flex; flex-wrap:wrap; align-items:center; gap:10px;
}
.agwpai-suggestions .cs-welcome-audio-preview audio {
    height:32px; max-width:260px; vertical-align:middle;
}
.agwpai-suggestions .cs-welcome-audio-actions {
    display:inline-flex; align-items:center; gap:6px;
    margin-left:auto;
}
.agwpai-suggestions .cs-remove-welcome-audio { color:#b32d2e; text-decoration:none; }
.agwpai-suggestions .cs-remove-welcome-audio:hover { color:#8a1f20; }

.agwpai-suggestions .cs-empty-state {
    padding:24px; text-align:center; color:#777;
    background:#fafbfd; border:1px dashed #d8dde2; border-radius:8px;
    margin-top:4px;
}

.agwpai-suggestions .cs-add-row { margin-top:14px; }

.agwpai-suggestions .cs-save-bar {
    position:sticky; bottom:0;
    background:#fff; border-top:1px solid #e2e6f5;
    padding:14px 0; margin-top:24px;
    display:flex; align-items:center; gap:12px;
    max-width:980px;
}
.agwpai-suggestions #cs-save-status { font-style:italic; font-size:13px; }
</style>

<script>
jQuery(function($){
    var $root = $('.agwpai-suggestions-editor');
    if (!$root.length) { return; }

    // ─── Language management ──────────────────────────────────────────────
    var nonce = $('#agwpai-suggestions-nonce').val();

    function currentLanguages() {
        var out = [];
        $('#cs-lang-pills .cs-lang-pill').each(function () {
            var $p = $(this);
            out.push({
                code:  $p.data('code'),
                label: $p.find('.cs-lang-label').text(),
                flag:  $p.find('.cs-lang-flag').text()
            });
        });
        return out;
    }

    function saveLanguages(langs, onDone) {
        $.post(ajaxurl, {
            action:    'agwpai_save_languages',
            nonce:     nonce,
            languages: JSON.stringify(langs)
        }).done(function (res) {
            if (res && res.success) {
                if (typeof onDone === 'function') onDone();
                else window.location.reload();
            } else {
                var msg = (res && res.data && res.data.message) || <?php echo wp_json_encode(__('Error saving languages.', 'audio-guide-4wp-ai')); ?>;
                window.alert(msg);
            }
        }).fail(function (xhr) {
            // 403 usually means the nonce expired — admin needs a fresh page.
            if (xhr && (xhr.status === 403 || xhr.status === 401)) {
                if (window.confirm(<?php echo wp_json_encode(__('Your session has expired. Reload the page and try again?', 'audio-guide-4wp-ai')); ?>)) {
                    window.location.reload();
                }
                return;
            }
            window.alert(<?php echo wp_json_encode(__('Could not save languages. Check your connection and try again.', 'audio-guide-4wp-ai')); ?>);
        });
    }

    $('#cs-add-lang-btn').on('click', function () {
        $('#cs-add-lang-form').removeAttr('hidden');
        $('#cs-new-lang-code').focus();
    });

    $('#cs-cancel-lang').on('click', function () {
        $('#cs-add-lang-form').attr('hidden', '');
        $('#cs-new-lang-code, #cs-new-lang-label, #cs-new-lang-flag').val('');
    });

    $('#cs-save-lang').on('click', function () {
        var code  = ($('#cs-new-lang-code').val() || '').toLowerCase().trim().replace(/[^a-z0-9_-]/g, '');
        var label = ($('#cs-new-lang-label').val() || '').trim();
        var flag  = ($('#cs-new-lang-flag').val() || '').trim();
        if (!code) { window.alert(<?php echo wp_json_encode(__('Language code is required (e.g. ka).', 'audio-guide-4wp-ai')); ?>); return; }
        if (!label) { label = code; }

        var langs = currentLanguages();
        for (var i = 0; i < langs.length; i++) {
            if (langs[i].code === code) {
                window.alert(<?php echo wp_json_encode(__('That language code is already in the list.', 'audio-guide-4wp-ai')); ?>);
                return;
            }
        }
        langs.push({ code: code, label: label, flag: flag });
        saveLanguages(langs);
    });

    $('#cs-lang-pills').on('click', '.cs-lang-remove', function () {
        var $pill = $(this).closest('.cs-lang-pill');
        var code  = $pill.data('code');
        var label = $pill.find('.cs-lang-label').text();
        var langs = currentLanguages();
        if (langs.length <= 1) {
            window.alert(<?php echo wp_json_encode(__('At least one language is required.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        var msg = <?php echo wp_json_encode(__('Remove %s? Saved content for this language is kept and restored if you re-add the language later.', 'audio-guide-4wp-ai')); ?>.replace('%s', label || code);
        if (!window.confirm(msg)) return;
        var filtered = langs.filter(function (l) { return l.code !== code; });
        saveLanguages(filtered);
    });

    var lang        = $root.data('lang');
    var $status     = $('#cs-save-status');
    var pickerFrame = null;
    var dirty       = false;

    function markDirty() { dirty = true; }
    function clearDirty() { dirty = false; }
    window.addEventListener('beforeunload', function (e) {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });

    function refreshAudioUI($item) {
        var url = $item.find('.cs-audio-url').val();
        var $status = $item.find('.cs-audio-status');
        var $preview = $item.find('.cs-audio-preview');
        var $remove = $item.find('.cs-remove-audio');
        var $pick = $item.find('.cs-pick-audio');
        if (url) {
            $item.removeClass('no-audio').addClass('has-audio');
            $status.html('<span class="cs-badge cs-badge-ok">✓ ' + <?php echo wp_json_encode(__('Audio attached', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.html('<audio controls preload="none" src="' + url + '"></audio>');
            $remove.show();
            $pick.text(<?php echo wp_json_encode(__('Replace audio', 'audio-guide-4wp-ai')); ?>);
        } else {
            $item.removeClass('has-audio').addClass('no-audio');
            $status.html('<span class="cs-badge cs-badge-warn">⚠ ' + <?php echo wp_json_encode(__('No audio yet', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.empty();
            $remove.hide();
            $pick.text(<?php echo wp_json_encode(__('Pick audio', 'audio-guide-4wp-ai')); ?>);
        }
    }

    function renumber() {
        $('#cs-items-list .cs-item').each(function (i) {
            $(this).find('.cs-item-index').text(i + 1);
        });
        var hasItems = $('#cs-items-list .cs-item').length > 0;
        $('.cs-empty-state').toggle(!hasItems);
    }

    function pickAudio($item) {
        if (typeof wp === 'undefined' || !wp.media) {
            window.alert(<?php echo wp_json_encode(__('Media library is still loading. Please try again in a moment.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        pickerFrame = wp.media({
            title:    <?php echo wp_json_encode(__('Select audio answer', 'audio-guide-4wp-ai')); ?>,
            library:  { type: 'audio' },
            button:   { text: <?php echo wp_json_encode(__('Use this audio', 'audio-guide-4wp-ai')); ?> },
            multiple: false
        });
        pickerFrame.on('select', function () {
            var att = pickerFrame.state().get('selection').first().toJSON();
            $item.find('> .cs-item-body > .cs-item-audio > .cs-audio-id').val(att.id);
            $item.find('> .cs-item-body > .cs-item-audio > .cs-audio-url').val(att.url);
            refreshAudioUI($item);
            markDirty();
        });
        pickerFrame.open();
    }

    // ─── Image picker (main item) ─────────────────────────────────────────
    function refreshImageUI($item) {
        var url = $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-url').val();
        var $status  = $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-status');
        var $preview = $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-preview');
        var $remove  = $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-actions > .cs-remove-image');
        var $pick    = $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-actions > .cs-pick-image');
        if (url) {
            $status.html('<span class="cs-badge cs-badge-ok">🖼 ' + <?php echo wp_json_encode(__('Image attached', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.html('<img src="' + url + '" alt="">');
            $remove.show();
            $pick.text(<?php echo wp_json_encode(__('Replace image', 'audio-guide-4wp-ai')); ?>);
        } else {
            $status.html('<span class="cs-badge cs-badge-neutral">' + <?php echo wp_json_encode(__('No image', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.empty();
            $remove.hide();
            $pick.text(<?php echo wp_json_encode(__('+ Add image', 'audio-guide-4wp-ai')); ?>);
        }
    }

    var imageFrame = null;
    $root.on('click', '.cs-pick-image', function () {
        var $item = $(this).closest('.cs-item');
        if (typeof wp === 'undefined' || !wp.media) {
            window.alert(<?php echo wp_json_encode(__('Media library is still loading. Please try again in a moment.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        imageFrame = wp.media({
            title:    <?php echo wp_json_encode(__('Select image', 'audio-guide-4wp-ai')); ?>,
            library:  { type: 'image' },
            button:   { text: <?php echo wp_json_encode(__('Use this image', 'audio-guide-4wp-ai')); ?> },
            multiple: false
        });
        imageFrame.on('select', function () {
            var att = imageFrame.state().get('selection').first().toJSON();
            $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-id').val(att.id);
            $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-url').val(att.url);
            refreshImageUI($item);
            markDirty();
        });
        imageFrame.open();
    });

    $root.on('click', '.cs-remove-image', function () {
        var $item = $(this).closest('.cs-item');
        $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-id').val(0);
        $item.find('> .cs-item-body > .cs-media-extras > .cs-image-block > .cs-image-url').val('');
        refreshImageUI($item);
        markDirty();
    });

    $root.on('input', '.cs-item-answer, .cs-youtube-url, .cs-child-youtube-url', markDirty);

    // ─── Image picker (child / sub-question) ──────────────────────────────
    function refreshChildImageUI($child) {
        var url = $child.find('.cs-child-image-url').val();
        var $status  = $child.find('.cs-child-image-status');
        var $preview = $child.find('.cs-child-image-preview');
        var $remove  = $child.find('.cs-child-remove-image');
        var $pick    = $child.find('.cs-child-pick-image');
        if (url) {
            $status.html('<span class="cs-badge cs-badge-ok">🖼 ' + <?php echo wp_json_encode(__('Image', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.html('<img src="' + url + '" alt="">');
            $remove.show();
            $pick.text(<?php echo wp_json_encode(__('Replace image', 'audio-guide-4wp-ai')); ?>);
        } else {
            $status.html('<span class="cs-badge cs-badge-neutral">' + <?php echo wp_json_encode(__('No image', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.empty();
            $remove.hide();
            $pick.text(<?php echo wp_json_encode(__('+ Add image', 'audio-guide-4wp-ai')); ?>);
        }
    }

    var childImageFrame = null;
    $root.on('click', '.cs-child-pick-image', function () {
        var $child = $(this).closest('.cs-child');
        if (typeof wp === 'undefined' || !wp.media) {
            window.alert(<?php echo wp_json_encode(__('Media library is still loading. Please try again in a moment.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        childImageFrame = wp.media({
            title:    <?php echo wp_json_encode(__('Select image for sub-question', 'audio-guide-4wp-ai')); ?>,
            library:  { type: 'image' },
            button:   { text: <?php echo wp_json_encode(__('Use this image', 'audio-guide-4wp-ai')); ?> },
            multiple: false
        });
        childImageFrame.on('select', function () {
            var att = childImageFrame.state().get('selection').first().toJSON();
            $child.find('.cs-child-image-id').val(att.id);
            $child.find('.cs-child-image-url').val(att.url);
            refreshChildImageUI($child);
            markDirty();
        });
        childImageFrame.open();
    });

    $root.on('click', '.cs-child-remove-image', function () {
        var $child = $(this).closest('.cs-child');
        $child.find('.cs-child-image-id').val(0);
        $child.find('.cs-child-image-url').val('');
        refreshChildImageUI($child);
        markDirty();
    });

    // Welcome audio (per-language) — separate from suggestion item audio.
    function refreshWelcomeAudioUI() {
        var url = $('#cs-welcome-audio-url').val();
        var $status  = $('.cs-welcome-audio-status');
        var $preview = $('.cs-welcome-audio-preview');
        var $remove  = $('.cs-remove-welcome-audio');
        var $pick    = $('#cs-pick-welcome-audio');
        if (url) {
            $status.html('<span class="cs-badge cs-badge-ok">✓ ' + <?php echo wp_json_encode(__('Audio attached', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.html('<audio controls preload="none" src="' + url + '"></audio>');
            $remove.show();
            $pick.text(<?php echo wp_json_encode(__('Replace audio', 'audio-guide-4wp-ai')); ?>);
        } else {
            $status.html('<span class="cs-badge cs-badge-warn">⚠ ' + <?php echo wp_json_encode(__('No audio yet', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.empty();
            $remove.hide();
            $pick.text(<?php echo wp_json_encode(__('Pick audio', 'audio-guide-4wp-ai')); ?>);
        }
    }

    var welcomeFrame = null;
    $('#cs-pick-welcome-audio').on('click', function () {
        if (typeof wp === 'undefined' || !wp.media) {
            window.alert(<?php echo wp_json_encode(__('Media library is still loading. Please try again in a moment.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        welcomeFrame = wp.media({
            title:    <?php echo wp_json_encode(__('Select welcome audio', 'audio-guide-4wp-ai')); ?>,
            library:  { type: 'audio' },
            button:   { text: <?php echo wp_json_encode(__('Use this audio', 'audio-guide-4wp-ai')); ?> },
            multiple: false
        });
        welcomeFrame.on('select', function () {
            var att = welcomeFrame.state().get('selection').first().toJSON();
            $('#cs-welcome-audio-id').val(att.id);
            $('#cs-welcome-audio-url').val(att.url);
            refreshWelcomeAudioUI();
            markDirty();
        });
        welcomeFrame.open();
    });

    $('.cs-remove-welcome-audio').on('click', function () {
        $('#cs-welcome-audio-id').val(0);
        $('#cs-welcome-audio-url').val('');
        refreshWelcomeAudioUI();
        markDirty();
    });

    $root.on('click', '.cs-pick-audio', function () { pickAudio($(this).closest('.cs-item')); });

    $root.on('click', '.cs-remove-audio', function () {
        var $item = $(this).closest('.cs-item');
        $item.find('> .cs-item-body > .cs-item-audio .cs-audio-id').val(0);
        $item.find('> .cs-item-body > .cs-item-audio .cs-audio-url').val('');
        refreshAudioUI($item);
        markDirty();
    });

    // ─── Sub-question (child) handlers ────────────────────────────────────
    function refreshChildAudioUI($child) {
        var url = $child.find('.cs-child-audio-url').val();
        var $status = $child.find('.cs-child-audio-status');
        var $preview = $child.find('.cs-child-audio-preview');
        var $remove = $child.find('.cs-child-remove-audio');
        var $pick = $child.find('.cs-child-pick-audio');
        if (url) {
            $child.addClass('has-audio');
            $status.html('<span class="cs-badge cs-badge-ok">✓ ' + <?php echo wp_json_encode(__('Audio', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.html('<audio controls preload="none" src="' + url + '"></audio>');
            $remove.show();
            $pick.text(<?php echo wp_json_encode(__('Replace audio', 'audio-guide-4wp-ai')); ?>);
        } else {
            $child.removeClass('has-audio');
            $status.html('<span class="cs-badge cs-badge-neutral">' + <?php echo wp_json_encode(__('Text only', 'audio-guide-4wp-ai')); ?> + '</span>');
            $preview.empty();
            $remove.hide();
            $pick.text(<?php echo wp_json_encode(__('Add audio', 'audio-guide-4wp-ai')); ?>);
        }
    }

    var childPickerFrame = null;
    $root.on('click', '.cs-child-pick-audio', function () {
        var $child = $(this).closest('.cs-child');
        if (typeof wp === 'undefined' || !wp.media) {
            window.alert(<?php echo wp_json_encode(__('Media library is still loading. Please try again in a moment.', 'audio-guide-4wp-ai')); ?>);
            return;
        }
        childPickerFrame = wp.media({
            title:    <?php echo wp_json_encode(__('Select audio for sub-question', 'audio-guide-4wp-ai')); ?>,
            library:  { type: 'audio' },
            button:   { text: <?php echo wp_json_encode(__('Use this audio', 'audio-guide-4wp-ai')); ?> },
            multiple: false
        });
        childPickerFrame.on('select', function () {
            var att = childPickerFrame.state().get('selection').first().toJSON();
            $child.find('.cs-child-audio-id').val(att.id);
            $child.find('.cs-child-audio-url').val(att.url);
            refreshChildAudioUI($child);
            markDirty();
        });
        childPickerFrame.open();
    });

    $root.on('click', '.cs-child-remove-audio', function () {
        var $child = $(this).closest('.cs-child');
        $child.find('.cs-child-audio-id').val(0);
        $child.find('.cs-child-audio-url').val('');
        refreshChildAudioUI($child);
        markDirty();
    });

    $root.on('click', '.cs-child-delete', function () {
        var $child = $(this).closest('.cs-child');
        if (!window.confirm(<?php echo wp_json_encode(__('Delete this sub-question?', 'audio-guide-4wp-ai')); ?>)) { return; }
        var $children = $child.closest('.cs-children');
        $child.remove();
        if ($children.find('.cs-child').length === 0) {
            $children.attr('hidden', '');
        }
        markDirty();
    });

    $root.on('click', '.cs-add-child', function () {
        var $item = $(this).closest('.cs-item');
        var $children = $item.find('> .cs-item-body > .cs-children');
        var $list = $children.find('.cs-children-list');
        var tpl = document.getElementById('cs-child-template');
        if (tpl && 'content' in document.createElement('template')) {
            $list.append(tpl.content.cloneNode(true));
        } else if (tpl) {
            $list.append(tpl.innerHTML);
        }
        $children.removeAttr('hidden');
        $list.find('.cs-child:last .cs-child-question').focus();
        markDirty();
    });

    $root.on('input', '.cs-child-question, .cs-child-answer', markDirty);

    $root.on('click', '.cs-delete', function () {
        var $item = $(this).closest('.cs-item');
        var q = ($item.find('.cs-item-question').val() || '').trim();
        var label = q ? '"' + q + '"' : <?php echo wp_json_encode(__('this suggestion', 'audio-guide-4wp-ai')); ?>;
        var msg = <?php echo wp_json_encode(__('Delete %s?', 'audio-guide-4wp-ai')); ?>.replace('%s', label);
        if (!window.confirm(msg)) { return; }
        $item.remove();
        renumber();
        markDirty();
    });

    $root.on('input', '.cs-item-question, #cs-welcome, #cs-title, #cs-placeholder', markDirty);

    $('#cs-add-item').on('click', function () {
        var tpl = document.getElementById('cs-item-template');
        if (tpl && 'content' in document.createElement('template')) {
            $('#cs-items-list').append(tpl.content.cloneNode(true));
        } else if (tpl) {
            $('#cs-items-list').append(tpl.innerHTML);
        }
        renumber();
        $('#cs-items-list .cs-item:last .cs-item-question').focus();
        markDirty();
    });

    // Drag-and-drop reordering.
    var dragSrc = null;
    $root.on('mousedown', '.cs-item-drag', function () {
        $(this).closest('.cs-item').attr('draggable', 'true');
    });
    $root.on('dragstart', '.cs-item', function (e) {
        dragSrc = this;
        $(this).addClass('cs-dragging');
        e.originalEvent.dataTransfer.effectAllowed = 'move';
        try { e.originalEvent.dataTransfer.setData('text/plain', ''); } catch (_) {}
    });
    $root.on('dragend', '.cs-item', function () {
        $(this).removeClass('cs-dragging').removeAttr('draggable');
        $('.cs-item').removeClass('cs-drop-target');
        dragSrc = null;
        renumber();
    });
    $root.on('dragover', '.cs-item', function (e) {
        if (!dragSrc || dragSrc === this) return;
        e.preventDefault();
        $('.cs-item').removeClass('cs-drop-target');
        $(this).addClass('cs-drop-target');
    });
    $root.on('drop', '.cs-item', function (e) {
        e.preventDefault();
        if (!dragSrc || dragSrc === this) return;
        var $list = $('#cs-items-list');
        var srcIdx = $list.children().index(dragSrc);
        var dstIdx = $list.children().index(this);
        if (srcIdx < dstIdx) { $(this).after(dragSrc); } else { $(this).before(dragSrc); }
        markDirty();
    });

    function collect() {
        var items = [];
        $('#cs-items-list > .cs-item').each(function () {
            var $i = $(this);
            var $body = $i.children('.cs-item-body');
            var q = $body.children('.cs-item-question').val();
            if (!q || !q.trim()) return;

            var $extras = $body.children('.cs-media-extras');

            var children = [];
            $body.children('.cs-children').find('.cs-child').each(function () {
                var $c = $(this);
                var cq = $c.find('.cs-child-question').val();
                if (!cq || !cq.trim()) return;
                children.push({
                    id:          $c.data('id') || '',
                    question:    cq.trim(),
                    answer:      $c.find('.cs-child-answer').val() || '',
                    audio_id:    parseInt($c.find('.cs-child-audio-id').val(), 10) || 0,
                    audio_url:   $c.find('.cs-child-audio-url').val() || '',
                    image_id:    parseInt($c.find('.cs-child-image-id').val(), 10) || 0,
                    image_url:   $c.find('.cs-child-image-url').val() || '',
                    youtube_url: $c.find('.cs-child-youtube-url').val() || ''
                });
            });

            items.push({
                id:          $i.data('id') || '',
                question:    q.trim(),
                answer:      $extras.children('.cs-item-answer').val() || '',
                audio_id:    parseInt($body.children('.cs-item-audio').children('.cs-audio-id').val(), 10) || 0,
                audio_url:   $body.children('.cs-item-audio').children('.cs-audio-url').val() || '',
                image_id:    parseInt($extras.find('.cs-image-block > .cs-image-id').val(), 10) || 0,
                image_url:   $extras.find('.cs-image-block > .cs-image-url').val() || '',
                youtube_url: $extras.find('.cs-youtube-block > .cs-youtube-url').val() || '',
                children:    children
            });
        });
        return {
            welcome:           $('#cs-welcome').val(),
            welcome_audio_id:  parseInt($('#cs-welcome-audio-id').val(), 10) || 0,
            welcome_audio_url: $('#cs-welcome-audio-url').val() || '',
            title:             $('#cs-title').val(),
            placeholder:       $('#cs-placeholder').val(),
            items:             items
        };
    }

    $('#cs-save').on('click', function () {
        var $btn = $(this);
        var existing = <?php echo wp_json_encode(\AudioGuide4WP\Admin\Suggestions_Page::get_data()); ?>;
        existing[lang] = collect();

        $btn.prop('disabled', true);
        $status.text(<?php echo wp_json_encode(__('Saving…', 'audio-guide-4wp-ai')); ?>).css('color', '#666');

        $.post(ajaxurl, {
            action: 'agwpai_save_suggestions',
            nonce:  $('#agwpai-suggestions-nonce').val(),
            data:   JSON.stringify(existing)
        }).done(function (res) {
            if (res && res.success) {
                $status.text('✓ ' + (res.data && res.data.message ? res.data.message : 'Saved')).css('color', '#3a8e3a');
                clearDirty();
            } else {
                $status.text((res && res.data && res.data.message) || 'Error').css('color', '#b32d2e');
            }
        }).fail(function () {
            $status.text(<?php echo wp_json_encode(__('Save failed.', 'audio-guide-4wp-ai')); ?>).css('color', '#b32d2e');
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    renumber();
});
</script>
