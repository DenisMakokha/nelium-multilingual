<?php
/**
 * Plugin Name: Nelium Multilingual
 * Plugin URI: https://example.com/nelium-multilingual
 * Description: A standalone WordPress multilingual plugin that automatically translates your site using Microsoft Translator Text API (v3) and serves real, indexable HTML on SEO-friendly language URLs.
 * Version: 1.0.0
 * Author: Nelium Team
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: nelium-multilingual
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
if (!defined('NELIUM_VERSION')) {
    define('NELIUM_VERSION', '1.0.0');
}

if (!defined('NELIUM_PLUGIN_DIR')) {
    define('NELIUM_PLUGIN_DIR', plugin_dir_path(__FILE__));
}

if (!defined('NELIUM_PLUGIN_URL')) {
    define('NELIUM_PLUGIN_URL', plugin_dir_url(__FILE__));
}

/**
 * Initialize Nelium Multilingual
 */
function nelium_init() {
    // Include core classes
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-core.php';
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-translator.php';
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-cache.php';
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-sitemap.php';
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-frontend.php';
    require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-widget.php';
    
    // Include admin interface
    if (is_admin()) {
        require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-admin.php';
        require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-ajax.php';
        require_once NELIUM_PLUGIN_DIR . 'includes/class-nelium-notices.php';
    }
    
    // Include SEO integration
    require_once NELIUM_PLUGIN_DIR . 'seo-integration/init.php';
    
    // Initialize core functionality
    Nelium_Core::init();
    
    // Initialize frontend
    Nelium_Frontend::init();
}

/**
 * Load text domain after init
 */
function nelium_load_textdomain() {
    load_plugin_textdomain('nelium-multilingual', false, dirname(plugin_basename(__FILE__)) . '/languages/');
}

// Hook into WordPress initialization
add_action('plugins_loaded', 'nelium_init');
add_action('init', 'nelium_load_textdomain');

/**
 * Activation hook
 */
function nelium_activate() {
    // Set default options
    $default_options = array(
        'microsoft_key' => '',
        'microsoft_region' => 'eastus',
        'default_language' => 'en',
        'active_languages' => array('en' => array('name' => 'English', 'hreflang' => 'en')),
        'enable_caching' => 1,
        'cache_ttl' => 3600,
        'enable_hreflang' => 1,
        'enable_sitemap' => 1,
        'enable_redirect' => 1,
        'widget_style' => 'dropdown',
        'show_flags' => 1,
        'show_language_names' => 1
    );
    
    add_option('nelium_options', $default_options);
    
    // Set flag to flush rewrite rules on next init
    update_option('nelium_flush_rewrite_rules', true);
    
    // Set activation flag for admin notice
    set_transient('nelium_activation_notice', true, 30);
}

register_activation_hook(__FILE__, 'nelium_activate');

/**
 * Deactivation hook
 */
function nelium_deactivate() {
    // Flush rewrite rules
    flush_rewrite_rules();
    
    // Clear any scheduled events
    wp_clear_scheduled_hook('nelium_cache_cleanup');
}

register_deactivation_hook(__FILE__, 'nelium_deactivate');

/**
 * Uninstall hook
 */
function nelium_uninstall() {
    // Remove options
    delete_option('nelium_options');
    
    // Clear all cached translations
    wp_cache_flush();
    
    // Remove any scheduled events
    wp_clear_scheduled_hook('nelium_cache_cleanup');
}

register_uninstall_hook(__FILE__, 'nelium_uninstall');