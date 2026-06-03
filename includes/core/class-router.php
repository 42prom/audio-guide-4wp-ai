<?php
/**
 * Router — AI fallback for free-text user messages.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes/core
 */

namespace AudioGuide4WP\Core;

use AudioGuide4WP\Utils\Logger;

if (!defined('WPINC')) {
    die;
}

class Router {

    public function process_query($query, $conversation_history = array(), $language = '') {
        $ai_settings   = get_option('agwpai_ai_settings', array());
        $provider_name = isset($ai_settings['default_provider']) ? $ai_settings['default_provider'] : AGWPAI_DEFAULT_AI_PROVIDER;

        try {
            $factory  = new \AudioGuide4WP\Integrations\AI\AI_Factory();
            $provider = $factory->get_provider($provider_name, true);

            if (!$provider) {
                throw new \Exception("AI provider '$provider_name' not available");
            }

            // Inject a system message with the language directive at the head of
            // history. The OpenAI provider's prepare_messages() skips its default
            // system prompt when a system message is already present.
            $history = is_array($conversation_history) ? $conversation_history : array();
            $system  = 'You are a helpful assistant for a website. Be concise and friendly.';
            if ($language === 'ru') {
                $system .= ' Always respond in Russian (Русский).';
            } elseif ($language === 'en') {
                $system .= ' Always respond in English.';
            }
            array_unshift($history, array('role' => 'system', 'content' => $system));

            $response = $provider->process_query($query, $history);

            return array(
                'source' => 'ai',
                'answer' => isset($response['message']) ? (string) $response['message'] : '',
                'model'  => isset($response['model']) ? (string) $response['model'] : '',
            );
        } catch (\Exception $e) {
            try { $logger = new Logger(); $logger->error('Router AI error', array('message' => $e->getMessage())); } catch (\Throwable $t) {}
            return array(
                'source' => 'fallback',
                'answer' => __('Sorry, I could not answer right now. Please try again later.', 'audio-guide-4wp-ai'),
            );
        }
    }
}
