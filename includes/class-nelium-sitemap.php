<?php
/**
 * Sitemap functionality for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Sitemap
 *
 * Handles multilingual sitemap generation
 */
class Nelium_Sitemap {
    
    /**
     * Initialize sitemap functionality
     */
    public static function init() {
        add_action('init', array(__CLASS__, 'add_sitemap_rewrite_rules'));
        add_action('template_redirect', array(__CLASS__, 'handle_sitemap_request'));
        
        // Hook into existing sitemap filters
        add_filter('wp_sitemaps_posts_entry', array(__CLASS__, 'add_language_variants_to_sitemap'), 10, 3);
        add_filter('wp_sitemaps_taxonomies_entry', array(__CLASS__, 'add_language_variants_to_sitemap'), 10, 3);
    }
    
    /**
     * Add sitemap rewrite rules
     */
    public static function add_sitemap_rewrite_rules() {
        add_rewrite_rule(
            '^sitemap-([a-z]{2})-?([a-zA-Z0-9_-]+)?\.xml$',
            'index.php?nelium_sitemap_lang=$matches[1]&nelium_sitemap_type=$matches[2]',
            'top'
        );
        
        add_filter('query_vars', function($vars) {
            $vars[] = 'nelium_sitemap_lang';
            $vars[] = 'nelium_sitemap_type';
            return $vars;
        });
    }
    
    /**
     * Handle sitemap requests
     */
    public static function handle_sitemap_request() {
        $lang = get_query_var('nelium_sitemap_lang');
        $type = get_query_var('nelium_sitemap_type');
        
        if ($lang && array_key_exists($lang, Nelium_Core::get_active_languages())) {
            self::generate_language_sitemap($lang, $type);
            exit;
        }
    }
    
    /**
     * Generate sitemap for specific language
     *
     * @param string $language Language code
     * @param string $type Sitemap type
     */
    private static function generate_language_sitemap($language, $type = '') {
        header('Content-Type: application/xml; charset=utf-8');
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
        
        if (empty($type) || $type === 'posts') {
            self::add_posts_to_sitemap($language);
        }
        
        if (empty($type) || $type === 'pages') {
            self::add_pages_to_sitemap($language);
        }
        
        if (empty($type) || $type === 'categories') {
            self::add_categories_to_sitemap($language);
        }
        
        echo '</urlset>';
    }
    
    /**
     * Add posts to sitemap
     *
     * @param string $language Language code
     */
    private static function add_posts_to_sitemap($language) {
        $posts = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        foreach ($posts as $post) {
            $url = self::get_language_url($post->ID, $language, 'post');
            $lastmod = get_post_modified_time('c', false, $post);
            
            echo '<url>' . "\n";
            echo '<loc>' . esc_url($url) . '</loc>' . "\n";
            echo '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            echo '<changefreq>weekly</changefreq>' . "\n";
            echo '<priority>0.8</priority>' . "\n";
            
            // Add alternate language links
            self::add_alternate_links($post->ID, 'post');
            
            echo '</url>' . "\n";
        }
    }
    
    /**
     * Add pages to sitemap
     *
     * @param string $language Language code
     */
    private static function add_pages_to_sitemap($language) {
        $pages = get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby' => 'modified',
            'order' => 'DESC'
        ));
        
        foreach ($pages as $page) {
            $url = self::get_language_url($page->ID, $language, 'page');
            $lastmod = get_post_modified_time('c', false, $page);
            
            echo '<url>' . "\n";
            echo '<loc>' . esc_url($url) . '</loc>' . "\n";
            echo '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            echo '<changefreq>monthly</changefreq>' . "\n";
            echo '<priority>0.6</priority>' . "\n";
            
            // Add alternate language links
            self::add_alternate_links($page->ID, 'page');
            
            echo '</url>' . "\n";
        }
    }
    
    /**
     * Add categories to sitemap
     *
     * @param string $language Language code
     */
    private static function add_categories_to_sitemap($language) {
        $categories = get_categories(array(
            'hide_empty' => true
        ));
        
        foreach ($categories as $category) {
            $url = self::get_language_url($category->term_id, $language, 'category');
            
            echo '<url>' . "\n";
            echo '<loc>' . esc_url($url) . '</loc>' . "\n";
            echo '<changefreq>weekly</changefreq>' . "\n";
            echo '<priority>0.5</priority>' . "\n";
            
            // Add alternate language links
            self::add_alternate_links($category->term_id, 'category');
            
            echo '</url>' . "\n";
        }
    }
    
    /**
     * Get language-specific URL
     *
     * @param int $object_id Object ID
     * @param string $language Language code
     * @param string $type Object type
     * @return string
     */
    private static function get_language_url($object_id, $language, $type) {
        switch ($type) {
            case 'post':
            case 'page':
                $url = get_permalink($object_id);
                break;
            case 'category':
                $url = get_category_link($object_id);
                break;
            default:
                $url = home_url('/');
        }
        
        // Convert to language-specific URL
        if ($language !== Nelium_Core::get_default_language()) {
            $url = str_replace(home_url('/'), home_url('/' . $language . '/'), $url);
        }
        
        return $url;
    }
    
    /**
     * Add alternate language links
     *
     * @param int $object_id Object ID
     * @param string $type Object type
     */
    private static function add_alternate_links($object_id, $type) {
        $languages = Nelium_Core::get_active_languages();
        
        foreach ($languages as $lang => $data) {
            $url = self::get_language_url($object_id, $lang, $type);
            echo '<xhtml:link rel="alternate" hreflang="' . esc_attr($data['hreflang']) . '" href="' . esc_url($url) . '" />' . "\n";
        }
    }
    
    /**
     * Add language variants to existing sitemap entries
     *
     * @param array $entry Sitemap entry
     * @param object $object Post or term object
     * @param string $name Sitemap name
     * @return array
     */
    public static function add_language_variants_to_sitemap($entry, $object, $name) {
        $languages = Nelium_Core::get_active_languages();
        $object_id = isset($object->ID) ? $object->ID : $object->term_id;
        $type = isset($object->post_type) ? $object->post_type : 'category';
        
        foreach ($languages as $lang => $data) {
            if ($lang !== Nelium_Core::get_default_language()) {
                $lang_url = self::get_language_url($object_id, $lang, $type);
                $entry['alternates'][] = array(
                    'hreflang' => $data['hreflang'],
                    'href' => $lang_url
                );
            }
        }
        
        return $entry;
    }
    
    /**
     * Generate sitemap index
     */
    public static function generate_sitemap_index() {
        $languages = Nelium_Core::get_active_languages();
        
        header('Content-Type: application/xml; charset=utf-8');
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($languages as $lang => $data) {
            $sitemap_url = home_url("/sitemap-{$lang}.xml");
            echo '<sitemap>' . "\n";
            echo '<loc>' . esc_url($sitemap_url) . '</loc>' . "\n";
            echo '<lastmod>' . date('c') . '</lastmod>' . "\n";
            echo '</sitemap>' . "\n";
        }
        
        echo '</sitemapindex>';
    }
}

// Initialize sitemap
add_action('init', array('Nelium_Sitemap', 'init'));
