<?php
/**
 * Suggestions admin page.
 *
 * Manages per-language suggestion questions with attached audio answers.
 * Data is stored in the `agwpai_suggestions` option as:
 *   [
 *     'en' => [ 'welcome' => '', 'title' => '', 'placeholder' => '', 'items' => [
 *         [ 'id' => '...', 'question' => '...', 'audio_url' => '...', 'audio_id' => 0 ],
 *         ...
 *     ]],
 *     'ru' => [ ... ],
 *   ]
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/admin
 */

namespace AudioGuide4WP\Admin;

if (!defined('WPINC')) {
    die;
}

class Suggestions_Page {

    private $plugin_name;
    private $version;
    const OPTION           = 'agwpai_suggestions';
    const LANGUAGES_OPTION = 'agwpai_languages';

    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Languages currently configured. Each entry is
     * ['code' => 'en', 'label' => 'English', 'flag' => '🇬🇧'].
     * Falls back to the default EN + RU pair when the option has never
     * been written, so older installs keep working unchanged.
     */
    public static function get_languages() {
        $langs = get_option(self::LANGUAGES_OPTION, null);
        if (!is_array($langs) || empty($langs)) {
            return self::default_languages();
        }
        $clean = array();
        foreach ($langs as $l) {
            if (!is_array($l) || empty($l['code'])) continue;
            $clean[] = array(
                'code'  => preg_replace('/[^a-z0-9_-]/', '', strtolower((string) $l['code'])),
                'label' => isset($l['label']) ? (string) $l['label'] : '',
                'flag'  => isset($l['flag']) ? (string) $l['flag'] : '',
            );
        }
        return $clean ?: self::default_languages();
    }

    public static function default_languages() {
        return array(
            array('code' => 'en', 'label' => 'English', 'flag' => '🇬🇧'),
            array('code' => 'ru', 'label' => 'Русский', 'flag' => '🇷🇺'),
        );
    }

    /** Just the lowercase codes — e.g. ['en','ru']. */
    public static function get_language_codes() {
        $codes = array();
        foreach (self::get_languages() as $l) { $codes[] = $l['code']; }
        return $codes;
    }

    public function display() {
        $data        = self::get_data();
        $languages   = self::get_languages();
        $codes       = self::get_language_codes();
        $first       = isset($codes[0]) ? $codes[0] : 'en';
        $active_lang = isset($_GET['lang']) && in_array($_GET['lang'], $codes, true) ? $_GET['lang'] : $first;
        $nonce       = wp_create_nonce('agwpai_suggestions_nonce');
        include AGWPAI_PLUGIN_DIR . 'admin/views/suggestions-page.php';
    }

    public static function get_data() {
        $data = get_option(self::OPTION, array());
        foreach (self::get_language_codes() as $lang) {
            if (!isset($data[$lang]) || !is_array($data[$lang])) {
                $data[$lang] = array();
            }
            $data[$lang] += array(
                'welcome'           => '',
                'welcome_audio_url' => '',
                'welcome_audio_id'  => 0,
                'title'             => '',
                'placeholder'       => '',
                'items'             => array(),
            );
            if (!is_array($data[$lang]['items'])) {
                $data[$lang]['items'] = array();
            }

            // Backfill new fields on each item so older saved data keeps working
            // (children, answer, image_url, image_id, youtube_url).
            foreach ($data[$lang]['items'] as $idx => $item) {
                $data[$lang]['items'][$idx] = self::backfill_item($item);
                foreach ($data[$lang]['items'][$idx]['children'] as $cidx => $child) {
                    $data[$lang]['items'][$idx]['children'][$cidx] = self::backfill_item($child);
                }
            }
        }
        return $data;
    }

    public function ajax_save_suggestions() {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'agwpai_suggestions_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed.', 'audio-guide-4wp-ai')));
        }
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'audio-guide-4wp-ai')));
        }

        $payload = isset($_POST['data']) ? wp_unslash($_POST['data']) : '';
        $decoded = json_decode($payload, true);
        if (!is_array($decoded)) {
            wp_send_json_error(array('message' => __('Invalid payload.', 'audio-guide-4wp-ai')));
        }

        // Merge into the existing option so a soft-deleted language's data
        // survives — the admin may re-add the language later and want it back.
        $existing  = get_option(self::OPTION, array());
        $sanitized = is_array($existing) ? $existing : array();
        foreach (self::get_language_codes() as $lang) {
            $lang_data = isset($decoded[$lang]) && is_array($decoded[$lang]) ? $decoded[$lang] : array();
            $items_in  = isset($lang_data['items']) && is_array($lang_data['items']) ? $lang_data['items'] : array();

            $items_out = array();
            foreach ($items_in as $item) {
                $sanitized_item = self::sanitize_item($item, true);
                if ($sanitized_item === null) {
                    continue;
                }

                $children_in  = isset($item['children']) && is_array($item['children']) ? $item['children'] : array();
                $children_out = array();
                foreach ($children_in as $child) {
                    $sanitized_child = self::sanitize_item($child, false);
                    if ($sanitized_child !== null) {
                        $children_out[] = $sanitized_child;
                    }
                }
                $sanitized_item['children'] = $children_out;
                $items_out[] = $sanitized_item;
            }

            $welcome_audio_id  = isset($lang_data['welcome_audio_id']) ? (int) $lang_data['welcome_audio_id'] : 0;
            $welcome_audio_url = isset($lang_data['welcome_audio_url']) ? esc_url_raw($lang_data['welcome_audio_url']) : '';
            if ($welcome_audio_id > 0) {
                $resolved = wp_get_attachment_url($welcome_audio_id);
                if ($resolved) {
                    $welcome_audio_url = $resolved;
                }
            }

            $sanitized[$lang] = array(
                'welcome'           => isset($lang_data['welcome']) ? sanitize_textarea_field($lang_data['welcome']) : '',
                'welcome_audio_url' => $welcome_audio_url,
                'welcome_audio_id'  => $welcome_audio_id,
                'title'             => isset($lang_data['title']) ? sanitize_text_field($lang_data['title']) : '',
                'placeholder'       => isset($lang_data['placeholder']) ? sanitize_text_field($lang_data['placeholder']) : '',
                'items'             => $items_out,
            );
        }

        update_option(self::OPTION, $sanitized);
        wp_send_json_success(array('message' => __('Suggestions saved.', 'audio-guide-4wp-ai')));
    }

    /**
     * Save the enabled-languages list. Each language is {code, label, flag}.
     * Removing a language here is a soft delete — the saved suggestion data
     * for that code stays in `agwpai_suggestions` so re-adding the
     * language later restores access.
     */
    public function ajax_save_languages() {
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'agwpai_suggestions_nonce')) {
            wp_send_json_error(array('message' => __('Security check failed.', 'audio-guide-4wp-ai')));
        }
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied.', 'audio-guide-4wp-ai')));
        }

        $payload = isset($_POST['languages']) ? wp_unslash($_POST['languages']) : '';
        $decoded = json_decode($payload, true);
        if (!is_array($decoded) || empty($decoded)) {
            wp_send_json_error(array('message' => __('At least one language is required.', 'audio-guide-4wp-ai')));
        }

        // Sanity cap — well above any realistic need, but stops a malformed or
        // malicious POST from blowing up the option size or admin UI.
        $MAX_LANGS = 10;

        $clean = array();
        $seen  = array();
        foreach ($decoded as $l) {
            if (count($clean) >= $MAX_LANGS) break;
            if (!is_array($l) || empty($l['code'])) continue;
            $code = preg_replace('/[^a-z0-9_-]/', '', strtolower((string) $l['code']));
            if ($code === '' || isset($seen[$code])) continue;
            $seen[$code] = true;
            $clean[] = array(
                'code'  => $code,
                'label' => isset($l['label']) ? sanitize_text_field((string) $l['label']) : '',
                'flag'  => isset($l['flag']) ? sanitize_text_field((string) $l['flag']) : '',
            );
        }

        if (empty($clean)) {
            wp_send_json_error(array('message' => __('No valid languages provided.', 'audio-guide-4wp-ai')));
        }

        update_option(self::LANGUAGES_OPTION, $clean);
        wp_send_json_success(array(
            'message'   => __('Languages saved.', 'audio-guide-4wp-ai'),
            'languages' => $clean,
        ));
    }

    /**
     * Sanitize a single suggestion item (main or child).
     *
     * Returns null when the question is empty so callers can skip the row.
     * Audio + image attachment IDs are resolved to URLs via the Media library;
     * YouTube URLs are whitelisted to youtube.com / youtu.be domains.
     *
     * @param array $item       Raw item from the POSTed JSON payload.
     * @param bool  $with_children Whether the resulting array should include an
     *                          empty `children` placeholder (only true for
     *                          main items — children themselves cannot nest).
     */
    private static function sanitize_item($item, $with_children = true) {
        $question = isset($item['question']) ? sanitize_text_field($item['question']) : '';
        if ($question === '') {
            return null;
        }

        // Audio attachment resolution.
        $audio_id  = isset($item['audio_id']) ? (int) $item['audio_id'] : 0;
        $audio_url = isset($item['audio_url']) ? esc_url_raw($item['audio_url']) : '';
        if ($audio_id > 0) {
            $resolved = wp_get_attachment_url($audio_id);
            if ($resolved) {
                $audio_url = $resolved;
            }
        }

        // Image attachment resolution.
        $image_id  = isset($item['image_id']) ? (int) $item['image_id'] : 0;
        $image_url = isset($item['image_url']) ? esc_url_raw($item['image_url']) : '';
        if ($image_id > 0) {
            $resolved = wp_get_attachment_url($image_id);
            if ($resolved) {
                $image_url = $resolved;
            }
        }

        // YouTube URL — must be a youtube.com or youtu.be link. Anything else is dropped.
        $youtube_url = isset($item['youtube_url']) ? esc_url_raw($item['youtube_url']) : '';
        if ($youtube_url !== '' && !preg_match('~^https?://(www\.)?(youtube\.com|youtu\.be)/~i', $youtube_url)) {
            $youtube_url = '';
        }

        $out = array(
            'id'          => isset($item['id']) ? sanitize_text_field($item['id']) : wp_generate_uuid4(),
            'question'    => $question,
            'answer'      => isset($item['answer']) ? sanitize_textarea_field($item['answer']) : '',
            'audio_url'   => $audio_url,
            'audio_id'    => $audio_id,
            'image_url'   => $image_url,
            'image_id'    => $image_id,
            'youtube_url' => $youtube_url,
        );
        if ($with_children) {
            $out['children'] = array();
        }
        return $out;
    }

    /**
     * Ensure every persistent field exists on an item read back from the option.
     * Lets old saves (pre-image/youtube) load cleanly without notices.
     */
    private static function backfill_item($item) {
        if (!is_array($item)) {
            $item = array();
        }
        $item += array(
            'id'          => '',
            'question'    => '',
            'answer'      => '',
            'audio_url'   => '',
            'audio_id'    => 0,
            'image_url'   => '',
            'image_id'    => 0,
            'youtube_url' => '',
        );
        if (!isset($item['children']) || !is_array($item['children'])) {
            $item['children'] = array();
        }
        return $item;
    }
}
