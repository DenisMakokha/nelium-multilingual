<?php
/**
 * Core Nelium Multilingual functionality
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Core
 *
 * Main controller for multilingual functionality
 */
class Nelium_Core {
    
    /**
     * Current language
     *
     * @var string
     */
    private static $current_language = null;
    
    /**
     * Default language
     *
     * @var string
     */
    private static $default_language = 'en';
    
    /**
     * Active languages
     *
     * @var array
     */
    private static $active_languages = array();
    
    /**
     * Plugin options
     *
     * @var array
     */
    private static $options = array();
    
    /**
     * Initialize the plugin
     */
    public static function init() {
        self::load_options();
        
        // Hook into WordPress
        add_action('init', array(__CLASS__, 'setup_rewrite_rules'));
        add_action('wp', array(__CLASS__, 'detect_language'));
        add_filter('the_content', array(__CLASS__, 'translate_content'));
        add_filter('the_title', array(__CLASS__, 'translate_title'));
        add_filter('wp_title', array(__CLASS__, 'translate_wp_title'));
        add_filter('document_title_parts', array(__CLASS__, 'translate_document_title_parts'));
        add_filter('single_post_title', array(__CLASS__, 'translate_title'));
        add_filter('page_title', array(__CLASS__, 'translate_title'));
        add_filter('widget_title', array(__CLASS__, 'translate_title'));
        add_filter('widget_text', array(__CLASS__, 'translate_content'));
        add_filter('the_excerpt', array(__CLASS__, 'translate_content'));
        
        // Meta description and SEO
        add_filter('get_the_excerpt', array(__CLASS__, 'translate_content'));
        add_action('wp_head', array(__CLASS__, 'translate_meta_description'), 1);
        
        // Navigation and menus
        add_filter('wp_nav_menu_items', array(__CLASS__, 'translate_menu_items'), 10, 2);
        add_filter('nav_menu_item_title', array(__CLASS__, 'translate_title'));
        
        // Sidebar and widgets
        add_filter('dynamic_sidebar_params', array(__CLASS__, 'translate_sidebar_content'));
        
        add_action('wp_head', array(__CLASS__, 'add_hreflang_tags'));
        add_action('template_redirect', array(__CLASS__, 'handle_language_redirect'));
        
        // Cache integration
        add_action('save_post', array(__CLASS__, 'clear_post_cache'));
        add_action('wp_trash_post', array(__CLASS__, 'clear_post_cache'));
        
        // Flush rewrite rules on init if needed
        if (get_option('nelium_flush_rewrite_rules')) {
            flush_rewrite_rules();
            delete_option('nelium_flush_rewrite_rules');
        }
    }
    
    /**
     * Load plugin options
     */
    private static function load_options() {
        self::$options = get_option('nelium_options', array(
            'microsoft_key' => '',
            'microsoft_region' => 'eastus',
            'default_language' => 'en',
            'active_languages' => array(
                'en' => array('name' => 'English', 'hreflang' => 'en'),
                'de' => array('name' => 'German', 'hreflang' => 'de'),
                'fr' => array('name' => 'French', 'hreflang' => 'fr'),
                'es' => array('name' => 'Spanish', 'hreflang' => 'es'),
                'fi' => array('name' => 'Finnish', 'hreflang' => 'fi'),
                'ms' => array('name' => 'Malay', 'hreflang' => 'ms'),
                'ko' => array('name' => 'Korean', 'hreflang' => 'ko'),
                'ta' => array('name' => 'Tamil', 'hreflang' => 'ta'),
                'km' => array('name' => 'Khmer', 'hreflang' => 'km')
            ),
            'enable_caching' => true,
            'cache_ttl' => 86400,
            'enable_hreflang' => true,
            'enable_redirect' => true
        ));
        
        self::$default_language = self::$options['default_language'];
        self::$active_languages = self::$options['active_languages'];
    }
    
    /**
     * Detect current language from URL
     */
    public static function detect_language() {
        global $wp;
        
        // Get current request
        $request = $wp->request;
        
        // Check if URL starts with language code
        if (!empty($request)) {
            $parts = explode('/', $request);
            $potential_lang = $parts[0];
            
            if (array_key_exists($potential_lang, self::$active_languages)) {
                self::$current_language = $potential_lang;
                
                // Remove language from request
                array_shift($parts);
                $wp->request = implode('/', $parts);
                
                return;
            }
        }
        
        // Default to default language
        self::$current_language = self::$default_language;
    }
    
    /**
     * Setup rewrite rules for language URLs
     */
    public static function setup_rewrite_rules() {
        // Load options first to ensure we have languages
        if (empty(self::$active_languages)) {
            self::load_options();
        }
        
        $languages = array_keys(self::$active_languages);
        
        foreach ($languages as $lang) {
            if ($lang !== self::$default_language) {
                // Add rewrite rules for language URLs
                add_rewrite_rule(
                    '^' . $lang . '/(.*)/?$',
                    'index.php?nelium_lang=' . $lang . '&nelium_path=$matches[1]',
                    'top'
                );
                
                add_rewrite_rule(
                    '^' . $lang . '/?$',
                    'index.php?nelium_lang=' . $lang,
                    'top'
                );
            }
        }
        
        // Add query vars
        add_rewrite_tag('%nelium_lang%', '([^&]+)');
        add_rewrite_tag('%nelium_path%', '(.+)');
        
        // Register query vars
        add_filter('query_vars', array(__CLASS__, 'add_query_vars'));
    }
    
    /**
     * Add custom query vars
     */
    public static function add_query_vars($vars) {
        $vars[] = 'nelium_lang';
        $vars[] = 'nelium_path';
        return $vars;
    }
    
    /**
     * Handle language redirect
     */
    public static function handle_language_redirect() {
        // Browser language redirect logic
        if (self::$options['enable_redirect'] && !isset($_COOKIE['nelium_lang_detected'])) {
            $browser_lang = self::detect_browser_language();
            
            if ($browser_lang && $browser_lang !== self::$current_language) {
                setcookie('nelium_lang_detected', '1', time() + 86400, '/');
                
                $redirect_url = self::get_translated_url($browser_lang);
                wp_redirect($redirect_url);
                exit;
            }
        }
    }
    
    /**
     * Detect browser language
     *
     * @return string|null
     */
    private static function detect_browser_language() {
        if (!isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            return null;
        }
        
        $browser_languages = explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE']);
        
        foreach ($browser_languages as $lang) {
            $lang = strtolower(substr(trim($lang), 0, 2));
            
            if (array_key_exists($lang, self::$active_languages)) {
                return $lang;
            }
        }
        
        return null;
    }
    
    /**
     * Translate content
     *
     * @param string $content
     * @return string
     */
    public static function translate_content($content) {
        if (self::$current_language === self::$default_language) {
            return $content;
        }
        
        return Nelium_Translator::translate($content, self::$current_language);
    }
    
    /**
     * Translate title
     *
     * @param string $title
     * @return string
     */
    public static function translate_title($title) {
        if (self::$current_language === self::$default_language) {
            return $title;
        }
        
        return Nelium_Translator::translate($title, self::$current_language);
    }
    
    /**
     * Translate wp_title
     *
     * @param string $title
     * @return string
     */
    public static function translate_wp_title($title) {
        if (self::$current_language === self::$default_language) {
            return $title;
        }
        
        return Nelium_Translator::translate($title, self::$current_language);
    }
    
    /**
     * Translate document title parts
     *
     * @param array $title_parts
     * @return array
     */
    public static function translate_document_title_parts($title_parts) {
        if (self::$current_language === self::$default_language) {
            return $title_parts;
        }
        
        foreach ($title_parts as $key => $part) {
            if (!empty($part)) {
                $title_parts[$key] = Nelium_Translator::translate($part, self::$current_language);
            }
        }
        
        return $title_parts;
    }
    
    /**
     * Translate meta description and other SEO meta tags
     */
    public static function translate_meta_description() {
        if (self::$current_language === self::$default_language) {
            return;
        }
        
        // Handle Yoast SEO meta description
        add_filter('wpseo_metadesc', array(__CLASS__, 'translate_content'));
        add_filter('wpseo_title', array(__CLASS__, 'translate_title'));
        add_filter('wpseo_opengraph_title', array(__CLASS__, 'translate_title'));
        add_filter('wpseo_opengraph_desc', array(__CLASS__, 'translate_content'));
        add_filter('wpseo_twitter_title', array(__CLASS__, 'translate_title'));
        add_filter('wpseo_twitter_description', array(__CLASS__, 'translate_content'));
        
        // Handle RankMath SEO
        add_filter('rank_math/frontend/title', array(__CLASS__, 'translate_title'));
        add_filter('rank_math/frontend/description', array(__CLASS__, 'translate_content'));
        
        // Handle All in One SEO
        add_filter('aioseo_title', array(__CLASS__, 'translate_title'));
        add_filter('aioseo_description', array(__CLASS__, 'translate_content'));
        
        // Handle SiteSEO
        add_filter('siteseo_titles_title', array(__CLASS__, 'translate_title'));
        add_filter('siteseo_titles_desc', array(__CLASS__, 'translate_content'));
        
        // Generic meta description fallback
        add_filter('wp_head', array(__CLASS__, 'output_translated_meta_tags'), 5);
    }
    
    /**
     * Output translated meta tags
     */
    public static function output_translated_meta_tags() {
        if (self::$current_language === self::$default_language) {
            return;
        }
        
        global $post;
        if (!$post) {
            return;
        }
        
        // Get and translate meta description
        $meta_desc = get_post_meta($post->ID, '_meta_description', true);
        if (empty($meta_desc)) {
            $meta_desc = wp_trim_words(strip_tags($post->post_content), 25);
        }
        
        if (!empty($meta_desc)) {
            $translated_desc = Nelium_Translator::translate($meta_desc, self::$current_language);
            echo '<meta name="description" content="' . esc_attr($translated_desc) . '" />' . "\n";
        }
        
        // Translate focus keywords if present
        $focus_keywords = get_post_meta($post->ID, '_focus_keywords', true);
        if (!empty($focus_keywords)) {
            $translated_keywords = Nelium_Translator::translate($focus_keywords, self::$current_language);
            echo '<meta name="keywords" content="' . esc_attr($translated_keywords) . '" />' . "\n";
        }
    }
    
    /**
     * Translate menu items
     */
    public static function translate_menu_items($items, $args) {
        if (self::$current_language === self::$default_language) {
            return $items;
        }
        
        foreach ($items as $item) {
            if (isset($item->title)) {
                $item->title = Nelium_Translator::translate($item->title, self::$current_language);
            }
            if (isset($item->attr_title)) {
                $item->attr_title = Nelium_Translator::translate($item->attr_title, self::$current_language);
            }
            if (isset($item->description)) {
                $item->description = Nelium_Translator::translate($item->description, self::$current_language);
            }
        }
        
        return $items;
    }
    
    /**
     * Translate sidebar content
     */
    public static function translate_sidebar_content($params) {
        if (self::$current_language === self::$default_language) {
            return $params;
        }
        
        // Translate widget content
        if (isset($params[0]['widget_name'])) {
            $params[0]['widget_name'] = Nelium_Translator::translate($params[0]['widget_name'], self::$current_language);
        }
        
        return $params;
    }
    
    /**
     * Add hreflang tags
     */
    public static function add_hreflang_tags() {
        if (!self::$options['enable_hreflang']) {
            return;
        }
        
        global $wp;
        $current_url = home_url($wp->request);
        
        foreach (self::$active_languages as $lang => $data) {
            $lang_url = self::get_translated_url($lang);
            echo '<link rel="alternate" hreflang="' . esc_attr($data['hreflang']) . '" href="' . esc_url($lang_url) . '" />' . "\n";
        }
        
        // Add x-default
        $default_url = self::get_translated_url(self::$default_language);
        echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($default_url) . '" />' . "\n";
    }
    
    /**
     * Get translated URL for a language
     *
     * @param string $language_code
     * @return string
     */
    public static function get_translated_url($language_code) {
        global $wp;
        
        $base_url = home_url('/');
        $request = $wp->request;
        
        // Remove existing language from request
        if (self::$current_language !== self::$default_language) {
            $parts = explode('/', $request);
            if (!empty($parts) && array_key_exists($parts[0], self::$active_languages)) {
                array_shift($parts);
                $request = implode('/', $parts);
            }
        }
        
        if ($language_code === self::$default_language) {
            return $base_url . $request;
        }
        
        return $base_url . $language_code . '/' . $request;
    }
    
    /**
     * Get current language
     *
     * @return string
     */
    public static function get_current_language() {
        return self::$current_language ?: self::$default_language;
    }
    
    /**
     * Get default language
     *
     * @return string
     */
    public static function get_default_language() {
        return self::$default_language;
    }
    
    /**
     * Get active languages
     *
     * @return array
     */
    public static function get_active_languages() {
        return self::$active_languages;
    }
    
    /**
     * Get plugin options
     *
     * @return array
     */
    public static function get_options() {
        return self::$options;
    }
}
