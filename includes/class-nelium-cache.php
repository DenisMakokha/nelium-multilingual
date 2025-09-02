<?php
/**
 * Caching system for translations
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Cache
 *
 * Handles caching of translations
 */
class Nelium_Cache {
    
    /**
     * Cache group
     */
    const CACHE_GROUP = 'nelium_translations';
    
    /**
     * Default cache TTL (24 hours)
     */
    const DEFAULT_TTL = 86400;
    
    /**
     * Get cached value
     *
     * @param string $key Cache key
     * @return mixed|false
     */
    public function get($key) {
        return wp_cache_get($key, self::CACHE_GROUP);
    }
    
    /**
     * Set cache value
     *
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param int $ttl Time to live in seconds
     * @return bool
     */
    public function set($key, $value, $ttl = null) {
        if ($ttl === null) {
            $options = Nelium_Core::get_options();
            $ttl = isset($options['cache_ttl']) ? $options['cache_ttl'] : self::DEFAULT_TTL;
        }
        
        return wp_cache_set($key, $value, self::CACHE_GROUP, $ttl);
    }
    
    /**
     * Delete cached value
     *
     * @param string $key Cache key
     * @return bool
     */
    public function delete($key) {
        return wp_cache_delete($key, self::CACHE_GROUP);
    }
    
    /**
     * Flush all cached translations
     *
     * @return bool
     */
    public function flush() {
        return wp_cache_flush();
    }
    
    /**
     * Clear cache for specific post
     *
     * @param int $post_id Post ID
     */
    public function clear_post_cache($post_id) {
        $languages = Nelium_Core::get_active_languages();
        
        foreach ($languages as $lang => $data) {
            $this->delete("post_{$post_id}_{$lang}");
        }
    }
    
    /**
     * Warm cache for post
     *
     * @param int $post_id Post ID
     */
    public function warm_post_cache($post_id) {
        $post = get_post($post_id);
        if (!$post) {
            return;
        }
        
        $languages = Nelium_Core::get_active_languages();
        $default_lang = Nelium_Core::get_default_language();
        
        foreach ($languages as $lang => $data) {
            if ($lang !== $default_lang) {
                // Pre-translate and cache content
                Nelium_Translator::translate($post->post_content, $lang);
                Nelium_Translator::translate($post->post_title, $lang);
            }
        }
    }
}
