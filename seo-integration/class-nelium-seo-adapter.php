<?php
/**
 * Generic SEO Plugin Adapter System
 * Supports multiple SEO plugins with a unified interface
 *
 * @package Nelium
 * @subpackage SEO_Integration
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_SEO_Adapter
 *
 * Main controller for SEO plugin integration
 */
class Nelium_SEO_Adapter {
    
    /**
     * Active SEO plugin identifier
     *
     * @var string|null
     */
    private $active_plugin = null;
    
    /**
     * Array of plugin adapters
     *
     * @var array
     */
    private $adapters = array();
    
    /**
     * Configuration instance
     *
     * @var Nelium_SEO_Config|null
     */
    private $config = null;
    
    /**
     * Conflict resolver instance
     *
     * @var Nelium_Conflict_Resolver|null
     */
    private $conflict_resolver = null;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->init();
    }
    
    /**
     * Initialize the SEO adapter system
     */
    private function init() {
        // Load configuration
        $this->config = new Nelium_SEO_Config();
        
        // Detect active plugin
        $this->detect_active_plugin();
        
        // Initialize adapters
        $this->init_adapters();
        
        // Initialize hooks
        $this->init_hooks();
        
        // Initialize conflict resolver
        $this->conflict_resolver = new Nelium_Conflict_Resolver($this->config);
    }
    
    /**
     * Detect which SEO plugin is active
     */
    private function detect_active_plugin() {
        // Check for SiteSEO.io
        if (defined('SEOPRESS_VERSION')) {
            $this->active_plugin = 'siteseo';
            return;
        }
        
        // Check for Yoast SEO
        if (defined('WPSEO_VERSION')) {
            $this->active_plugin = 'yoast';
            return;
        }
        
        // Check for RankMath
        if (defined('RANK_MATH_VERSION')) {
            $this->active_plugin = 'rankmath';
            return;
        }
        
        // Check for All in One SEO
        if (defined('AIOSEO_VERSION')) {
            $this->active_plugin = 'aioseo';
            return;
        }
        
        // No supported plugin found
        $this->active_plugin = null;
    }
    
    /**
     * Initialize adapters for each SEO plugin
     */
    private function init_adapters() {
        // Include adapter files
        $adapter_dir = dirname(__FILE__) . '/adapters/';
        
        if (file_exists($adapter_dir . 'class-nelium-siteseo-adapter.php')) {
            require_once $adapter_dir . 'class-nelium-siteseo-adapter.php';
            $this->adapters['siteseo'] = new Nelium_SiteSEO_Adapter();
        }
        
        if (file_exists($adapter_dir . 'class-nelium-yoast-adapter.php')) {
            require_once $adapter_dir . 'class-nelium-yoast-adapter.php';
            $this->adapters['yoast'] = new Nelium_Yoast_Adapter();
        }
        
        if (file_exists($adapter_dir . 'class-nelium-rankmath-adapter.php')) {
            require_once $adapter_dir . 'class-nelium-rankmath-adapter.php';
            $this->adapters['rankmath'] = new Nelium_RankMath_Adapter();
        }
        
        if (file_exists($adapter_dir . 'class-nelium-aioseo-adapter.php')) {
            require_once $adapter_dir . 'class-nelium-aioseo-adapter.php';
            $this->adapters['aioseo'] = new Nelium_AIOSEO_Adapter();
        }
    }
    
    /**
     * Initialize integration hooks based on active plugin
     */
    private function init_hooks() {
        // Only initialize hooks if a supported plugin is active
        if ($this->active_plugin && isset($this->adapters[$this->active_plugin])) {
            add_action('init', array($this, 'setup_plugin_integration'));
        }
        
        // Add general hooks for all cases
        add_action('plugins_loaded', array($this, 'check_plugin_activation'));
    }
    
    /**
     * Setup integration with the active plugin
     */
    public function setup_plugin_integration() {
        if ($this->active_plugin && isset($this->adapters[$this->active_plugin])) {
            $adapter = $this->adapters[$this->active_plugin];
            $adapter->init_hooks();
            
            // Resolve any conflicts
            $this->conflict_resolver->resolve_conflicts($this->active_plugin);
        }
    }
    
    /**
     * Check for plugin activation/deactivation
     */
    public function check_plugin_activation() {
        // This would be called when plugins are loaded
        // to detect changes in active plugins
    }
    
    /**
     * Get the active adapter
     *
     * @return object|null
     */
    public function get_active_adapter() {
        return $this->active_plugin ? $this->adapters[$this->active_plugin] : null;
    }
    
    /**
     * Get the active plugin identifier
     *
     * @return string|null
     */
    public function get_active_plugin() {
        return $this->active_plugin;
    }
    
    /**
     * Check if any supported SEO plugin is active
     *
     * @return bool
     */
    public function is_seo_plugin_active() {
        return !is_null($this->active_plugin);
    }
    
    /**
     * Get configuration instance
     *
     * @return Nelium_SEO_Config|null
     */
    public function get_config() {
        return $this->config;
    }
}