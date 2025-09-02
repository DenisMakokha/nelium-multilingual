<?php
/**
 * SEO Integration Initialization
 *
 * @package Nelium
 * @subpackage SEO_Integration
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define the SEO integration directory path
if (!defined('NELIUM_SEO_INTEGRATION_DIR')) {
    define('NELIUM_SEO_INTEGRATION_DIR', plugin_dir_path(__FILE__));
}

// Define the SEO integration URL path
if (!defined('NELIUM_SEO_INTEGRATION_URL')) {
    define('NELIUM_SEO_INTEGRATION_URL', plugin_dir_url(__FILE__));
}

// Include the main integration controller
if (!class_exists('Nelium_SEO_Integration')) {
    require_once NELIUM_SEO_INTEGRATION_DIR . 'class-nelium-seo-integration.php';
}

// Include helper functions
if (!function_exists('nelium_seo_adapter')) {
    require_once NELIUM_SEO_INTEGRATION_DIR . 'seo-functions.php';
}

/**
 * Initialize SEO integration
 */
function nelium_init_seo_integration() {
    // The integration is already initialized in the class constructor
    // This function can be used as a hook point for other plugins
}

// Hook into WordPress initialization
add_action('plugins_loaded', 'nelium_init_seo_integration');