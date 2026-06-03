<?php
/**
 * Logger utility class.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes/utils
 */

namespace AudioGuide4WP\Utils;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Logger utility class.
 *
 * Handles logging for the plugin.
 *
 * @since      1.0.0
 */
class Logger {

    /**
     * Log file path.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $log_file    The path to the log file.
     */
    private $log_file;

    /**
     * Whether logging is enabled.
     *
     * @since    1.0.0
     * @access   private
     * @var      bool    $enabled    Whether logging is enabled.
     */
    private $enabled = false;

    /**
     * Log levels.
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $levels    Available log levels.
     */
    private $levels = array(
        'error' => 0,
        'warning' => 1,
        'info' => 2,
        'debug' => 3,
    );

    /**
     * Current log level.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $current_level    Current log level.
     */
    private $current_level = 'error';

    /**
     * Request identifier to distinguish between requests.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $request_id    Unique identifier for the request.
     */
    private $request_id;

    /**
     * Initialize the logger.
     *
     * @since    1.0.0
     */
    public function __construct() {
        $upload_dir = wp_upload_dir();
        $this->log_file = $upload_dir['basedir'] . '/audio-guide-4wp-ai-logs/audio-guide-4wp-ai-' . date('Y-m-d') . '.log';
        
        // Create logs directory if it doesn't exist
        $logs_dir = dirname($this->log_file);
        if (!file_exists($logs_dir)) {
            wp_mkdir_p($logs_dir);
            
            // Create .htaccess file to protect logs
            $htaccess_file = $logs_dir . '/.htaccess';
            if (!file_exists($htaccess_file)) {
                $htaccess_content = "# Deny access to all files in this directory\n";
                $htaccess_content .= "<Files \"*\">\n";
                $htaccess_content .= "    Require all denied\n";
                $htaccess_content .= "</Files>";
                file_put_contents($htaccess_file, $htaccess_content);
            }
        }
        
        // Check if logging is enabled in settings
        $general_settings = get_option('agwpai_general_settings', array());
        $this->enabled = isset($general_settings['enable_logging']) ? (bool) $general_settings['enable_logging'] : false;
        
        // Set log level from settings or use global constant if defined
        if (defined('AGWPAI_DEBUG_LEVEL')) {
            $this->current_level = AGWPAI_DEBUG_LEVEL;
        } else {
            $this->current_level = isset($general_settings['log_level']) ? $general_settings['log_level'] : 'error';
        }
        
        // Add request identifier to distinguish between requests
        $this->request_id = uniqid('req_');
    }


    /**
     * Redact sensitive values from context before logging.
     *
     * @since 1.7.14
     * @param mixed $value
     * @param int   $depth
     * @return mixed
     */
    private function redact_context($value, $depth = 0) {
        if ($depth > 6) {
            return '[redacted_depth]';
        }

        $sensitive_keys = array(
            'authorization', 'api_key', 'apikey', 'key', 'secret', 'password', 'pass',
            'token', 'access_token', 'refresh_token', 'webhook_secret', 'signature',
            'nonce', 'email', 'phone', 'address', 'address_1', 'address_2'
        );

        if (is_array($value)) {
            $out = array();
            foreach ($value as $k => $v) {
                $lk = is_string($k) ? strtolower($k) : '';
                if ($lk && in_array($lk, $sensitive_keys, true)) {
                    $out[$k] = '[redacted]';
                    continue;
                }
                $out[$k] = $this->redact_context($v, $depth + 1);
            }
            return $out;
        }

        if (is_object($value)) {
            // Avoid dumping objects in logs (can contain secrets).
            return '[object]';
        }

        if (is_string($value)) {
            $v = $value;
            // Redact bearer tokens / api keys in freeform strings.
            $v = preg_replace('/Bearer\s+[A-Za-z0-9\-\._~\+\/=]+/i', 'Bearer [redacted]', $v);
            $v = preg_replace('/(sk-[A-Za-z0-9]{10,})/', 'sk-[redacted]', $v);
            $v = preg_replace('/(xox[baprs]-[A-Za-z0-9\-]{10,})/', '[redacted]', $v);
            // Truncate overly long strings.
            if (strlen($v) > 600) {
                $v = substr($v, 0, 600) . '…[truncated]';
            }
            return $v;
        }

        return $value;
    }

    /**
     * Encode context safely for logs.
     *
     * @since 1.7.14
     * @param array $context
     * @return string
     */
    private function encode_context(array $context) {
        $redacted = $this->redact_context($context);
        return wp_json_encode($redacted);
    }

    /**
     * Format a log entry with additional context.
     *
     * @since    1.0.0
     * @param    string    $level       The log level.
     * @param    string    $message     The log message.
     * @param    array     $context     The context data.
     * @return   string    The formatted log entry.
     */
    private function format_log_entry($level, $message, $context = array()) {
        // Format timestamp
        $timestamp = date('Y-m-d H:i:s');
        
        // Add request ID to distinguish between requests
        $req_context = array('request_id' => $this->request_id);
        if (is_admin()) {
            $req_context['is_admin'] = true;
        }
        if (wp_doing_ajax()) {
            $req_context['is_ajax'] = true;
        }
        if (defined('REST_REQUEST') && REST_REQUEST) {
            $req_context['is_rest'] = true;
        }
        
        // Merge request context with provided context
        $context = array_merge($req_context, $context);
        
        // Format context data
        $context_string = !empty($context) ? ' ' . $this->encode_context($context) : '';
        
        // Format log entry
        return "[{$timestamp}] [{$level}] {$message}{$context_string}\n";
    }

    /**
     * Log an error message.
     *
     * @since    1.0.0
     * @param    string    $message    The message to log.
     * @param    array     $context    Optional. Context data to include.
     */
    public function error($message, $context = array()) {
        $this->log('error', $message, $context);
    }

    /**
     * Log a warning message.
     *
     * @since    1.0.0
     * @param    string    $message    The message to log.
     * @param    array     $context    Optional. Context data to include.
     */
    public function warning($message, $context = array()) {
        $this->log('warning', $message, $context);
    }

    /**
     * Log an info message.
     *
     * @since    1.0.0
     * @param    string    $message    The message to log.
     * @param    array     $context    Optional. Context data to include.
     */
    public function info($message, $context = array()) {
        $this->log('info', $message, $context);
    }

    /**
     * Log a debug message.
     *
     * @since    1.0.0
     * @param    string    $message    The message to log.
     * @param    array     $context    Optional. Context data to include.
     */
    public function debug($message, $context = array()) {
        $this->log('debug', $message, $context);
    }

    /**
     * Log a message.
     *
     * @since    1.0.0
     * @param    string    $level      The log level.
     * @param    string    $message    The message to log.
     * @param    array     $context    Optional. Context data to include.
     */
    private function log($level, $message, $context = array()) {
        // Check if logging is enabled
        if (!$this->enabled) {
            return;
        }
        
        // Check if level is enabled
        if (!isset($this->levels[$level]) || $this->levels[$level] > $this->levels[$this->current_level]) {
            return;
        }
        
        // Format and write log entry
        $log_entry = $this->format_log_entry($level, $message, $context);
        error_log($log_entry, 3, $this->log_file);
    }

    /**
     * Enable or disable logging.
     *
     * @since    1.0.0
     * @param    bool    $enabled    Whether to enable logging.
     */
    public function set_enabled($enabled) {
        $this->enabled = (bool) $enabled;
    }

    /**
     * Set the log level.
     *
     * @since    1.0.0
     * @param    string    $level    The log level to set.
     */
    public function set_level($level) {
        if (isset($this->levels[$level])) {
            $this->current_level = $level;
        }
    }
}