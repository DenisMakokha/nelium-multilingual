<?php
/**
 * Microsoft Translator API integration
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Translator
 *
 * Handles translation using Microsoft Translator Text API
 */
class Nelium_Translator {
    
    /**
     * Microsoft Translator API endpoint
     */
    const API_ENDPOINT = 'https://api.cognitive.microsofttranslator.com';
    
    /**
     * API version
     */
    const API_VERSION = '3.0';
    
    /**
     * Cache instance
     *
     * @var Nelium_Cache
     */
    private static $cache = null;
    
    /**
     * Initialize translator
     */
    public static function init() {
        self::$cache = new Nelium_Cache();
    }
    
    /**
     * Translate text
     *
     * @param string $text Text to translate
     * @param string $target_language Target language code
     * @param string $source_language Source language code
     * @return string Translated text
     */
    public static function translate($text, $target_language, $source_language = null) {
        if (empty($text)) {
            return $text;
        }
        
        // Get options
        $options = Nelium_Core::get_options();
        $source_language = $source_language ?: $options['default_language'];
        
        // Don't translate if same language
        if ($source_language === $target_language) {
            return $text;
        }
        
        // Check cache first
        $cache_key = self::get_cache_key($text, $source_language, $target_language);
        $cached = self::$cache->get($cache_key);
        
        if ($cached !== false) {
            return $cached;
        }
        
        // Prepare text for translation
        $chunks = self::prepare_text_for_translation($text);
        $translated_chunks = array();
        
        foreach ($chunks as $chunk) {
            if ($chunk['translate']) {
                $translated = self::call_api($chunk['text'], $target_language, $source_language);
                $translated_chunks[] = $translated;
            } else {
                $translated_chunks[] = $chunk['text'];
            }
        }
        
        $translated_text = implode('', $translated_chunks);
        
        // Cache the result
        self::$cache->set($cache_key, $translated_text);
        
        return $translated_text;
    }
    
    /**
     * Prepare text for translation by splitting into chunks
     *
     * @param string $text
     * @return array
     */
    private static function prepare_text_for_translation($text) {
        $chunks = array();
        
        // Split by HTML tags and preserve them
        $parts = preg_split('/(<[^>]*>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        
        foreach ($parts as $part) {
            if (preg_match('/^<[^>]*>$/', $part)) {
                // HTML tag - don't translate
                $chunks[] = array('text' => $part, 'translate' => false);
            } else {
                // Text content - translate
                $chunks[] = array('text' => $part, 'translate' => true);
            }
        }
        
        return $chunks;
    }
    
    /**
     * Call Microsoft Translator API
     *
     * @param string $text
     * @param string $target_language
     * @param string $source_language
     * @return string
     */
    private static function call_api($text, $target_language, $source_language) {
        $options = Nelium_Core::get_options();
        
        if (empty($options['microsoft_key'])) {
            return $text; // Return original if no API key
        }
        
        $url = self::API_ENDPOINT . '/translate?api-version=' . self::API_VERSION . '&to=' . $target_language;
        
        if ($source_language) {
            $url .= '&from=' . $source_language;
        }
        
        $body = json_encode(array(
            array('Text' => $text)
        ));
        
        $headers = array(
            'Content-Type' => 'application/json',
            'Ocp-Apim-Subscription-Key' => $options['microsoft_key'],
            'X-ClientTraceId' => wp_generate_uuid4()
        );
        
        // Only add region header if provided
        if (!empty($options['microsoft_region']) && trim($options['microsoft_region']) !== '') {
            $headers['Ocp-Apim-Subscription-Region'] = $options['microsoft_region'];
        }
        
        $response = wp_remote_post($url, array(
            'headers' => $headers,
            'body' => $body,
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            error_log('Nelium Translation Error: ' . $response->get_error_message());
            return $text;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        $response_code = wp_remote_retrieve_response_code($response);
        
        if ($response_code !== 200) {
            error_log('Nelium Translation Error: HTTP ' . $response_code . ' - ' . $body);
            return $text;
        }
        
        if (empty($data) || !isset($data[0]['translations'][0]['text'])) {
            error_log('Nelium Translation Error: Invalid API response - ' . $body);
            return $text;
        }
        
        return $data[0]['translations'][0]['text'];
    }
    
    /**
     * Get cache key for translation
     *
     * @param string $text
     * @param string $source_language
     * @param string $target_language
     * @return string
     */
    private static function get_cache_key($text, $source_language, $target_language) {
        return 'nelium_translation_' . md5($text . $source_language . $target_language);
    }
    
    /**
     * Get supported languages
     *
     * @return array
     */
    public static function get_supported_languages() {
        return array(
            'en' => 'English',
            'de' => 'German',
            'fr' => 'French',
            'es' => 'Spanish',
            'it' => 'Italian',
            'pt' => 'Portuguese',
            'ru' => 'Russian',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'zh' => 'Chinese (Simplified)',
            'ar' => 'Arabic',
            'hi' => 'Hindi',
            'fi' => 'Finnish',
            'sv' => 'Swedish',
            'no' => 'Norwegian',
            'da' => 'Danish',
            'nl' => 'Dutch',
            'pl' => 'Polish',
            'cs' => 'Czech',
            'hu' => 'Hungarian',
            'ro' => 'Romanian',
            'bg' => 'Bulgarian',
            'hr' => 'Croatian',
            'sk' => 'Slovak',
            'sl' => 'Slovenian',
            'et' => 'Estonian',
            'lv' => 'Latvian',
            'lt' => 'Lithuanian',
            'el' => 'Greek',
            'tr' => 'Turkish',
            'he' => 'Hebrew',
            'th' => 'Thai',
            'vi' => 'Vietnamese',
            'id' => 'Indonesian',
            'ms' => 'Malay',
            'ta' => 'Tamil',
            'te' => 'Telugu',
            'kn' => 'Kannada',
            'ml' => 'Malayalam',
            'gu' => 'Gujarati',
            'pa' => 'Punjabi',
            'bn' => 'Bengali',
            'ur' => 'Urdu',
            'km' => 'Khmer',
            'lo' => 'Lao',
            'my' => 'Myanmar'
        );
    }
}

// Initialize translator
add_action('init', array('Nelium_Translator', 'init'));
