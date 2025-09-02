<?php
/**
 * Main SEO Integration Controller
 *
 * @package Nelium
 * @subpackage SEO_Integration
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_SEO_Integration
 *
 * Main controller for SEO plugin integration
 */
class Nelium_SEO_Integration {
    
    /**
     * SEO Adapter instance
     *
     * @var Nelium_SEO_Adapter|null
     */
    private static $adapter = null;
    
    /**
     * Configuration instance
     *
     * @var Nelium_SEO_Config|null
     */
    private static $config = null;
    
    /**
     * Initialize the SEO integration
     */
    public static function init() {
        // Load required files
        self::load_files();
        
        // Initialize adapter
        self::$adapter = new Nelium_SEO_Adapter();
        
        // Initialize configuration
        self::$config = self::$adapter->get_config();
        
        // Add general hooks
        add_action('init', array(__CLASS__, 'setup_integration'));
    }
    
    /**
     * Load required files
     */
    private static function load_files() {
        $integration_dir = dirname(__FILE__);
        
        // Load configuration class
        if (!class_exists('Nelium_SEO_Config')) {
            require_once $integration_dir . '/class-nelium-seo-config.php';
        }
        
        // Load conflict resolver class
        if (!class_exists('Nelium_Conflict_Resolver')) {
            require_once $integration_dir . '/class-nelium-conflict-resolver.php';
        }
        
        // Load main adapter class
        if (!class_exists('Nelium_SEO_Adapter')) {
            require_once $integration_dir . '/class-nelium-seo-adapter.php';
        }
        
        // Load adapter classes
        $adapters_dir = $integration_dir . '/adapters';
        if (is_dir($adapters_dir)) {
            $adapter_files = glob($adapters_dir . '/class-nelium-*-adapter.php');
            foreach ($adapter_files as $file) {
                if (file_exists($file)) {
                    require_once $file;
                }
            }
        }
    }
    
    /**
     * Setup the integration
     */
    public static function setup_integration() {
        // The adapter is already initialized in the constructor
        // This method is called on WordPress init action
    }
    
    /**
     * Get the SEO adapter instance
     *
     * @return Nelium_SEO_Adapter|null
     */
    public static function get_adapter() {
        return self::$adapter;
    }
    
    /**
     * Get the configuration instance
     *
     * @return Nelium_SEO_Config|null
     */
    public static function get_config() {
        return self::$config;
    }
    
    /**
     * Check if any supported SEO plugin is active
     *
     * @return bool
     */
    public static function is_seo_plugin_active() {
        if (self::$adapter) {
            return self::$adapter->is_seo_plugin_active();
        }
        return false;
    }
    
    /**
     * Get the active plugin identifier
     *
     * @return string|null
     */
    public static function get_active_plugin() {
        if (self::$adapter) {
            return self::$adapter->get_active_plugin();
        }
        return null;
    }
    
    /**
     * Check if a feature is enabled
     *
     * @param string $feature The feature name
     * @return bool
     */
    public static function is_feature_enabled($feature) {
        if (self::$config) {
            return self::$config->is_feature_enabled($feature);
        }
        // Default to true if config is not available
        return true;
    }
}

// Initialize the SEO integration
Nelium_SEO_Integration::init();