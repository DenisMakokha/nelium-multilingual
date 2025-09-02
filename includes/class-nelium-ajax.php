<?php
/**
 * AJAX handlers for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Ajax
 *
 * Handles AJAX requests for admin interface
 */
class Nelium_Ajax {
    
    /**
     * Initialize AJAX handlers
     */
    public static function init() {
        add_action('wp_ajax_nelium_flush_cache', array(__CLASS__, 'flush_cache'));
        add_action('wp_ajax_nelium_test_api', array(__CLASS__, 'test_api_connection'));
    }
    
    /**
     * Flush translation cache
     */
    public static function flush_cache() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'nelium_admin_nonce')) {
            wp_die('Security check failed');
        }
        
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        // Flush cache
        $cache = new Nelium_Cache();
        $result = $cache->flush();
        
        if ($result) {
            wp_send_json_success('Cache flushed successfully');
        } else {
            wp_send_json_error('Failed to flush cache');
        }
    }
    
    /**
     * Test Microsoft Translator API connection
     */
    public static function test_api_connection() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'nelium_admin_nonce')) {
            wp_die('Security check failed');
        }
        
        // Check user capabilities
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        $api_key = sanitize_text_field($_POST['api_key']);
        $region = isset($_POST['region']) ? sanitize_text_field($_POST['region']) : '';
        
        if (empty($api_key)) {
            wp_send_json_error('API key is required');
        }
        
        // Test API connection with a simple request
        $url = 'https://api.cognitive.microsofttranslator.com/translate?api-version=3.0&to=es';
        
        $headers = array(
            'Content-Type' => 'application/json',
            'Ocp-Apim-Subscription-Key' => $api_key,
            'X-ClientTraceId' => wp_generate_uuid4()
        );
        
        // Region is REQUIRED for regional and multi-service resources
        if (!empty($region) && trim($region) !== '') {
            $headers['Ocp-Apim-Subscription-Region'] = $region;
        } else {
            // Log warning about missing region
            error_log('Nelium API Test - Warning: No region specified. This may cause 401 errors for regional/multi-service resources.');
        }
        
        $body = json_encode(array(array('Text' => 'Hello World')));
        
        $response = wp_remote_post($url, array(
            'headers' => $headers,
            'body' => $body,
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error('Connection failed: ' . $response->get_error_message());
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        
        // Debug logging
        error_log('Nelium API Test - Response Code: ' . $response_code);
        error_log('Nelium API Test - Response Body: ' . $response_body);
        error_log('Nelium API Test - Headers sent: ' . print_r($headers, true));
        
        if ($response_code === 200) {
            $data = json_decode($response_body, true);
            if (isset($data[0]['translations'][0]['text'])) {
                wp_send_json_success('API connection successful. Test translation: "' . $data[0]['translations'][0]['text'] . '"');
            } else {
                wp_send_json_error('Invalid API response format. Full response: ' . $response_body);
            }
        } else {
            $error_data = json_decode($response_body, true);
            $error_message = 'HTTP ' . $response_code;
            
            if ($error_data && isset($error_data['error'])) {
                if (isset($error_data['error']['message'])) {
                    $error_message = $error_data['error']['message'];
                } elseif (isset($error_data['error']['code'])) {
                    $error_message = 'Error code: ' . $error_data['error']['code'];
                }
            }
            
            // Add more detailed error information
            if ($response_code === 401) {
                $error_message = 'Authentication failed. Check API key format and validity.';
            } elseif ($response_code === 403) {
                $error_message = 'Access forbidden. Verify subscription is active and region is correct.';
            } elseif ($response_code === 429) {
                $error_message = 'Rate limit exceeded. Please try again later.';
            } elseif ($response_code >= 500) {
                $error_message = 'Microsoft Translator service error. Please try again later.';
            } elseif ($response_code === 400) {
                $error_message = 'Bad request. Check API parameters and format.';
            }
            
            wp_send_json_error($error_message . ' | Full response: ' . $response_body);
        }
    }
}

// Initialize AJAX handlers
if (is_admin()) {
    add_action('init', array('Nelium_Ajax', 'init'));
}
