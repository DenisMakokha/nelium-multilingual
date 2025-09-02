<?php
/**
 * SEO Integration Helper Functions
 *
 * @package Nelium
 * @subpackage SEO_Integration
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get the SEO adapter instance
 *
 * @return Nelium_SEO_Adapter|null
 */
function nelium_seo_adapter() {
    return Nelium_SEO_Integration::get_adapter();
}

/**
 * Get the SEO configuration instance
 *
 * @return Nelium_SEO_Config|null
 */
function nelium_seo_config() {
    return Nelium_SEO_Integration::get_config();
}

/**
 * Check if any supported SEO plugin is active
 *
 * @return bool
 */
function nelium_seo_is_active() {
    return Nelium_SEO_Integration::is_seo_plugin_active();
}

/**
 * Get the active SEO plugin identifier
 *
 * @return string|null
 */
function nelium_seo_get_active_plugin() {
    return Nelium_SEO_Integration::get_active_plugin();
}

/**
 * Check if a specific SEO feature is enabled
 *
 * @param string $feature The feature name
 * @return bool
 */
function nelium_seo_is_feature_enabled($feature) {
    return Nelium_SEO_Integration::is_feature_enabled($feature);
}

/**
 * Get translated URL for a specific language
 *
 * @param string $language_code The language code
 * @return string The translated URL
 */
function nelium_get_translated_url($language_code) {
    if (class_exists('Nelium_Core')) {
        return Nelium_Core::get_translated_url($language_code);
    }
    
    // Fallback
    global $wp;
    $current_url = home_url(add_query_arg(array(), $wp->request));
    return trailingslashit($current_url) . $language_code . '/';
}

/**
 * Get current language
 *
 * @return string The current language code
 */
function nelium_get_current_language() {
    if (class_exists('Nelium_Core')) {
        return Nelium_Core::get_current_language();
    }
    
    return 'en';
}

/**
 * Get default language
 *
 * @return string The default language code
 */
function nelium_get_default_language() {
    if (class_exists('Nelium_Core')) {
        return Nelium_Core::get_default_language();
    }
    
    return 'en';
}

/**
 * Get active languages
 *
 * @return array Array of active languages
 */
function nelium_get_active_languages() {
    if (class_exists('Nelium_Core')) {
        return Nelium_Core::get_active_languages();
    }
    
    // Fallback
    return array(
        'en' => array(
            'name' => 'English',
            'hreflang' => 'en'
        ),
        'de' => array(
            'name' => 'German',
            'hreflang' => 'de'
        ),
        'fr' => array(
            'name' => 'French',
            'hreflang' => 'fr'
        ),
        'es' => array(
            'name' => 'Spanish',
            'hreflang' => 'es'
        )
    );
}