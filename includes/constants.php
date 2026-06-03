<?php
/**
 * Plugin-wide constants
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes
 */

if (!defined('WPINC')) {
    die;
}

if (!defined('AGWPAI_NAME')) {
    define('AGWPAI_NAME', 'Audio Guide 4 WP + AI');
}

if (!defined('AGWPAI_DB_VERSION')) {
    define('AGWPAI_DB_VERSION', '2.0.0');
}
if (!defined('AGWPAI_CONVERSATIONS_TABLE')) {
    define('AGWPAI_CONVERSATIONS_TABLE', 'agwpai_conversations');
}

if (!defined('AGWPAI_DEFAULT_AI_PROVIDER')) {
    define('AGWPAI_DEFAULT_AI_PROVIDER', 'openai');
}
if (!defined('AGWPAI_DEFAULT_MODEL')) {
    define('AGWPAI_DEFAULT_MODEL', 'gpt-3.5-turbo');
}
if (!defined('AGWPAI_DEFAULT_TEMPERATURE')) {
    define('AGWPAI_DEFAULT_TEMPERATURE', 0.7);
}
if (!defined('AGWPAI_DEFAULT_MAX_TOKENS')) {
    define('AGWPAI_DEFAULT_MAX_TOKENS', 1024);
}

if (!defined('AGWPAI_CACHE_DURATION')) {
    define('AGWPAI_CACHE_DURATION', 86400);
}
