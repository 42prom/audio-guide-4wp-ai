<?php
/**
 * Manages conversation state and context.
 *
 * @package    AudioGuide4WP
 * @subpackage AudioGuide4WP/includes/core
 */

namespace AudioGuide4WP\Core;

use AudioGuide4WP\Utils\Logger;

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Conversation Manager class.
 *
 * Handles creation, retrieval, and management of conversation state and context.
 *
 * @since      1.0.0
 */
class Conversation_Manager {

    /**
     * The ID of the current conversation session.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $session_id    The current conversation session ID.
     */
    private $session_id;

    /**
     * The conversation history.
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $conversation    The conversation messages.
     */
    private $conversation = array();

    /**
     * Metadata for the conversation.
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $metadata    Conversation metadata.
     */
    private $metadata = array();

    /**
     * The communication channel for this conversation.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $channel    The channel (e.g., 'webchat', 'whatsapp', etc.).
     */
    private $channel = 'webchat';

    /**
     * Maximum conversation history to maintain.
     *
     * @since    1.0.0
     * @access   private
     * @var      int    $max_history    Maximum number of messages to keep.
     */
    private $max_history = 10;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param    string    $session_id    Optional. The session ID to load.
     * @param    string    $channel       Optional. The communication channel.
     */
    public function __construct($session_id = null, $channel = 'webchat') {
        $this->channel = $channel;
        // Allow max history override via filter for advanced configurations.
        // This is non-destructive: if no filter is hooked, the default value is used.
        $this->max_history = (int) \apply_filters(
            'agwpai_conversation_max_history',
            $this->max_history,
            $this->channel
        );
        
        
        if ($session_id) {
            $this->session_id = $session_id;
            $this->load_conversation();
        } else {
            $this->session_id = $this->generate_session_id();
            $this->init_new_conversation();
        }
    }

    /**
     * Generate a unique session ID.
     *
     * @since    1.0.0
     * @return   string    The generated session ID.
     */
    private function generate_session_id() {
        return uniqid('convo_', true);
    }

    /**
     * Initialize a new conversation.
     *
     * @since    1.0.0
     */
    private function init_new_conversation() {
        $this->conversation = array();

        // Prepare and sanitize basic metadata for the conversation.
        $page_url   = '';
        $user_agent = '';
        $ip_address = '';

        if (isset($_SERVER['HTTP_REFERER'])) {
            $page_url = \esc_url_raw( \wp_unslash( $_SERVER['HTTP_REFERER'] ) );
        }

        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $user_agent = \sanitize_text_field( \wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) );
        }

        $ip_address = \sanitize_text_field( $this->get_client_ip() );

        $this->metadata = array(
            'started_at' => current_time('mysql'),
            'user_id'    => get_current_user_id(),
            'page_url'   => $page_url,
            'user_agent' => $user_agent,
            'ip_address' => $ip_address,
            // Conversation flags and labels (1.1.7)
            'tags'       => array(),
            'pinned'     => false,
            'reviewed'   => false,
        );
        
        
        $this->save_conversation();
    }

    /**
     * Get the client IP address.
     *
     * @since    1.0.0
     * @return   string    The client IP address.
     */
    private function get_client_ip() {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
        }
        
        return $ip;
    }

    /**
     * Load a conversation from the database.
     *
     * @since    1.0.0
     * @return   bool    Whether the conversation was loaded successfully.
     */
    private function load_conversation() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;
        $row = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE session_id = %s",
                $this->session_id
            ),
            ARRAY_A
        );
        
        if ($row) {
            $this->conversation = maybe_unserialize($row['messages']);
            $this->metadata = json_decode($row['metadata'], true) ?: []; // Decode JSON
            return true;
        }
        
        // If conversation not found, initialize a new one
        $this->init_new_conversation();
        // Log failure to find conversation
        try { $logger = new Logger(); $logger->debug('Conversation manager log', array('details' => 'Audio Guide 4 WP + AI: Could not load conversation with session_id: ' . $this->session_id)); } catch (Throwable $t) {}
return false;
    }

    /**
     * Save the conversation to the database.
     *
     * @since    1.0.0
     * @return   bool    Whether the conversation was saved successfully.
     */
    public function save_conversation() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . AGWPAI_CONVERSATIONS_TABLE;
        $user_id = isset($this->metadata['user_id']) ? $this->metadata['user_id'] : get_current_user_id();
        
        $data = array(
            'session_id' => $this->session_id,
            'user_id' => $user_id,
            'channel' => $this->channel,
            'messages' => maybe_serialize($this->conversation),
            'metadata' => wp_json_encode($this->metadata),
        );
        
        $format = array(
            '%s', // session_id
            '%d', // user_id
            '%s', // channel
            '%s', // messages
            '%s', // metadata
        );
        
        // Check if the conversation already exists
        $exists = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM $table_name WHERE session_id = %s",
                $this->session_id
            )
        );
        
        if ($exists) {
            // Update existing conversation
            $result = $wpdb->update(
                $table_name,
                $data,
                array('session_id' => $this->session_id),
                $format,
                array('%s')
            );
        } else {
            // Insert new conversation
            $result = $wpdb->insert($table_name, $data, $format);
        }
        
        return $result !== false;
    }

    /**
     * Add a message to the conversation.
     *
     * @since    1.0.0
     * @param    array    $message    The message to add.
     * @return   bool     Whether the message was added successfully.
     */
    public function add_message($message) {
        // Validate message
        if (!isset($message['role']) || !isset($message['content'])) {
            return false;
        }
        
        // Add timestamp if not provided
        if (!isset($message['timestamp'])) {
            $message['timestamp'] = current_time('mysql');
        }
        
        // Add message to the conversation
        $this->conversation[] = $message;
        
        // Trim conversation if it exceeds max history
        if (count($this->conversation) > $this->max_history) {
            // Keep the first message (usually the welcome message) and remove oldest message after that
            $welcome = array_shift($this->conversation);
            array_shift($this->conversation); // Remove oldest message
            array_unshift($this->conversation, $welcome); // Add welcome back
        }
        
        // Save the updated conversation
        return $this->save_conversation();
    }

    /**
     * Get the conversation history in a format suitable for AI context.
     *
     * @since    1.0.0
     * @param    int      $limit    Optional. Maximum number of messages to return.
     * @return   array    The conversation history.
     */
    public function get_conversation_history($limit = null) {
        if ($limit === null) {
            return $this->conversation;
        }
        
        // If limit provided, return only the most recent messages
        return array_slice($this->conversation, -$limit);
    }

    /**
     * Get the session ID for this conversation.
     *
     * @since    1.0.0
     * @return   string    The session ID.
     */
    public function get_session_id() {
        return $this->session_id;
    }

    /**
     * Update metadata for the conversation.
     *
     * @since    1.0.0
     * @param    array    $metadata    Metadata to update.
     * @return   bool     Whether the metadata was updated successfully.
     */
    public function update_metadata($metadata) {
        $this->metadata = array_merge($this->metadata, $metadata);
        return $this->save_conversation();
    }

    
/**
 * Get the conversation tags.
 *
 * @since 1.1.7
 * @return array
 */
public function get_tags() {
    if (isset($this->metadata['tags']) && is_array($this->metadata['tags'])) {
        return $this->metadata['tags'];
    }
    return array();
}

/**
 * Set conversation tags.
 *
 * @since 1.1.7
 * @param array $tags Array of tag strings.
 * @return bool
 */
public function set_tags($tags) {
    if (!is_array($tags)) {
        $tags = array();
    }
    $clean = array();
    foreach ($tags as $tag) {
        $tag = sanitize_text_field($tag);
        if ($tag !== '') {
            $clean[$tag] = true;
        }
    }
    $this->metadata['tags'] = array_keys($clean);
    return $this->save_conversation();
}

/**
 * Add a single tag to the conversation.
 *
 * @since 1.1.7
 * @param string $tag Tag to add.
 * @return bool
 */
public function add_tag($tag) {
    $tag = sanitize_text_field($tag);
    if ($tag === '') {
        return false;
    }
    $tags = $this->get_tags();
    if (!in_array($tag, $tags, true)) {
        $tags[] = $tag;
    }
    $this->metadata['tags'] = $tags;
    return $this->save_conversation();
}

/**
 * Remove a tag from the conversation.
 *
 * @since 1.1.7
 * @param string $tag Tag to remove.
 * @return bool
 */
public function remove_tag($tag) {
    $tag  = sanitize_text_field($tag);
    $tags = $this->get_tags();
    $tags = array_values(array_filter($tags, function($existing) use ($tag) {
        return $existing !== $tag;
    }));
    $this->metadata['tags'] = $tags;
    return $this->save_conversation();
}

/**
 * Check if conversation is pinned.
 *
 * @since 1.1.7
 * @return bool
 */
public function is_pinned() {
    return !empty($this->metadata['pinned']);
}

/**
 * Set pinned state.
 *
 * @since 1.1.7
 * @param bool $pinned Pinned state.
 * @return bool
 */
public function set_pinned($pinned) {
    $this->metadata['pinned'] = (bool) $pinned;
    return $this->save_conversation();
}

/**
 * Check if conversation is reviewed.
 *
 * @since 1.1.7
 * @return bool
 */
public function is_reviewed() {
    return !empty($this->metadata['reviewed']);
}

/**
 * Mark conversation as reviewed/unreviewed.
 *
 * @since 1.1.7
 * @param bool $reviewed Reviewed state.
 * @return bool
 */
public function set_reviewed($reviewed) {
    $this->metadata['reviewed'] = (bool) $reviewed;
    return $this->save_conversation();
}

/**
     * Get the conversation metadata.
     *
     * @since    1.0.0
     * @return   array    The conversation metadata.
     */
    public function get_metadata() {
        return $this->metadata;
    }

    /**
     * Get conversation metadata for a given session id.
     *
     * Backward-compatible helper used by modules (e.g., commerce session)
     * that need to read metadata for an arbitrary session id.
     *
     * @since 1.7.16
     * @param string $session_id Conversation session id.
     * @return array Conversation metadata array.
     */
    public function get_conversation_meta( $session_id ) {
        $session_id = sanitize_text_field( (string) $session_id );

        if ( empty( $session_id ) ) {
            return array();
        }

        $this->session_id = $session_id;
        $this->load_conversation();

        return is_array( $this->metadata ) ? $this->metadata : array();
    }

    /**
     * Replace conversation metadata for a given session id.
     *
     * @since 1.7.16
     * @param string $session_id Conversation session id.
     * @param array  $meta       New metadata.
     * @return bool Whether saved successfully.
     */
    public function update_conversation_meta( $session_id, $meta ) {
        $session_id = sanitize_text_field( (string) $session_id );

        if ( empty( $session_id ) ) {
            return false;
        }

        $this->session_id = $session_id;
        $this->load_conversation();

        $this->metadata = is_array( $meta ) ? $meta : array();

        return (bool) $this->save_conversation();
    }

}