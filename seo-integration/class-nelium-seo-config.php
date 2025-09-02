<?php
/**
 * SEO Configuration System
 *
 * @package Nelium
 * @subpackage SEO_Integration
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_SEO_Config
 *
 * Configuration system for SEO plugin integration
 */
class Nelium_SEO_Config {
    
    /**
     * Configuration settings
     *
     * @var array
     */
    private $settings = array();
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->load_settings();
    }
    
    /**
     * Load settings from WordPress options
     */
    private function load_settings() {
        $this->settings = get_option('nelium_seo_integration', array(
            'active_plugin' => 'auto',
            'features' => array(
                'hreflang' => true,
                'sitemap' => true,
                'meta_tags' => true
            ),
            'conflict_resolution' => 'auto',
            'priority' => 'nelium'
        ));
    }
    
    /**
     * Get setting value
     *
     * @param string $key The setting key
     * @param mixed $default The default value
     * @return mixed
     */
    public function get($key, $default = null) {
        return isset($this->settings[$key]) ? $this->settings[$key] : $default;
    }
    
    /**
     * Update setting value
     *
     * @param string $key The setting key
     * @param mixed $value The setting value
     * @return bool
     */
    public function set($key, $value) {
        $this->settings[$key] = $value;
        return update_option('nelium_seo_integration', $this->settings);
    }
    
    /**
     * Get active plugin setting
     *
     * @return string
     */
    public function get_active_plugin() {
        $plugin = $this->get('active_plugin', 'auto');
        if ($plugin === 'auto') {
            // Auto-detect active plugin
            return nelium_seo_adapter()->get_active_plugin();
        }
        return $plugin;
    }
    
    /**
     * Check if feature is enabled
     *
     * @param string $feature The feature name
     * @return bool
     */
    public function is_feature_enabled($feature) {
        $features = $this->get('features', array());
        return isset($features[$feature]) ? $features[$feature] : true;
    }
    
    /**
     * Enable a feature
     *
     * @param string $feature The feature name
     * @return bool
     */
    public function enable_feature($feature) {
        $features = $this->get('features', array());
        $features[$feature] = true;
        return $this->set('features', $features);
    }
    
    /**
     * Disable a feature
     *
     * @param string $feature The feature name
     * @return bool
     */
    public function disable_feature($feature) {
        $features = $this->get('features', array());
        $features[$feature] = false;
        return $this->set('features', $features);
    }
}