<?php
/**
 * Frontend functionality for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Frontend
 *
 * Handles frontend UI components and language switching
 */
class Nelium_Frontend {
    
    /**
     * Initialize frontend functionality
     */
    public static function init() {
        // Register shortcode
        add_shortcode('nelium_language_switcher', array(__CLASS__, 'language_switcher_shortcode'));
        
        // Add language switcher to menu
        add_filter('wp_nav_menu_items', array(__CLASS__, 'add_language_switcher_to_menu'), 10, 2);
        
        // Enqueue frontend assets
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_scripts'));
        
        // Register widget
        add_action('widgets_init', array(__CLASS__, 'register_widgets'));
    }
    
    /**
     * Register widgets
     */
    public static function register_widgets() {
        register_widget('Nelium_Language_Widget');
    }
    
    /**
     * Enqueue frontend scripts and styles
     */
    public static function enqueue_scripts() {
        wp_enqueue_style('nelium-frontend', NELIUM_PLUGIN_URL . 'assets/frontend.css', array(), NELIUM_VERSION);
        wp_enqueue_script('nelium-frontend', NELIUM_PLUGIN_URL . 'assets/frontend.js', array('jquery'), NELIUM_VERSION, true);
        
        wp_localize_script('nelium-frontend', 'nelium_frontend', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'current_language' => Nelium_Core::get_current_language(),
            'default_language' => Nelium_Core::get_default_language()
        ));
    }
    
    /**
     * Language switcher shortcode
     *
     * @param array $atts Shortcode attributes
     * @return string
     */
    public static function language_switcher_shortcode($atts) {
        $atts = shortcode_atts(array(
            'style' => 'dropdown',
            'show_flags' => 'true',
            'show_names' => 'true',
            'class' => ''
        ), $atts);
        
        return self::render_language_switcher($atts);
    }
    
    /**
     * Add language switcher to navigation menu
     *
     * @param string $items Menu items
     * @param object $args Menu arguments
     * @return string
     */
    public static function add_language_switcher_to_menu($items, $args) {
        $options = Nelium_Core::get_options();
        
        if (isset($options['add_to_menu']) && $options['add_to_menu'] && $args->theme_location === 'primary') {
            $switcher = self::render_language_switcher(array(
                'style' => 'menu',
                'show_flags' => 'true',
                'show_names' => 'false',
                'class' => 'menu-item-language-switcher'
            ));
            $items .= '<li class="menu-item menu-item-language-switcher">' . $switcher . '</li>';
        }
        
        return $items;
    }
    
    /**
     * Render language switcher
     *
     * @param array $args Switcher arguments
     * @return string
     */
    public static function render_language_switcher($args = array()) {
        $defaults = array(
            'style' => 'dropdown',
            'show_flags' => 'true',
            'show_names' => 'true',
            'class' => ''
        );
        
        $args = wp_parse_args($args, $defaults);
        $languages = Nelium_Core::get_active_languages();
        $current_language = Nelium_Core::get_current_language();
        
        if (empty($languages) || count($languages) < 2) {
            return '';
        }
        
        ob_start();
        
        switch ($args['style']) {
            case 'dropdown':
                echo self::render_dropdown_switcher($languages, $current_language, $args);
                break;
            case 'list':
                echo self::render_list_switcher($languages, $current_language, $args);
                break;
            case 'flags':
                echo self::render_flags_switcher($languages, $current_language, $args);
                break;
            case 'menu':
                echo self::render_menu_switcher($languages, $current_language, $args);
                break;
        }
        
        return ob_get_clean();
    }
    
    /**
     * Render dropdown language switcher
     */
    private static function render_dropdown_switcher($languages, $current_language, $args) {
        $class = 'nelium-language-switcher nelium-dropdown ' . esc_attr($args['class']);
        ?>
        <div class="<?php echo $class; ?>">
            <select class="nelium-language-select" onchange="neliumSwitchLanguage(this.value)">
                <?php foreach ($languages as $code => $data): ?>
                    <option value="<?php echo esc_attr($code); ?>" <?php selected($current_language, $code); ?>>
                        <?php if ($args['show_flags'] === 'true'): ?>
                            <span class="nelium-flag nelium-flag-<?php echo esc_attr($code); ?>"></span>
                        <?php endif; ?>
                        <?php if ($args['show_names'] === 'true'): ?>
                            <?php echo esc_html($data['name']); ?>
                        <?php else: ?>
                            <?php echo esc_html(strtoupper($code)); ?>
                        <?php endif; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }
    
    /**
     * Render list language switcher
     */
    private static function render_list_switcher($languages, $current_language, $args) {
        $class = 'nelium-language-switcher nelium-list ' . esc_attr($args['class']);
        ?>
        <ul class="<?php echo $class; ?>">
            <?php foreach ($languages as $code => $data): ?>
                <li class="nelium-language-item <?php echo $current_language === $code ? 'current' : ''; ?>">
                    <a href="<?php echo esc_url(Nelium_Core::get_translated_url($code)); ?>" 
                       class="nelium-language-link" 
                       data-language="<?php echo esc_attr($code); ?>">
                        <?php if ($args['show_flags'] === 'true'): ?>
                            <span class="nelium-flag nelium-flag-<?php echo esc_attr($code); ?>"></span>
                        <?php endif; ?>
                        <?php if ($args['show_names'] === 'true'): ?>
                            <span class="nelium-language-name"><?php echo esc_html($data['name']); ?></span>
                        <?php else: ?>
                            <span class="nelium-language-code"><?php echo esc_html(strtoupper($code)); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    }
    
    /**
     * Render flags language switcher
     */
    private static function render_flags_switcher($languages, $current_language, $args) {
        $class = 'nelium-language-switcher nelium-flags ' . esc_attr($args['class']);
        ?>
        <div class="<?php echo $class; ?>">
            <?php foreach ($languages as $code => $data): ?>
                <a href="<?php echo esc_url(Nelium_Core::get_translated_url($code)); ?>" 
                   class="nelium-flag-link <?php echo $current_language === $code ? 'current' : ''; ?>" 
                   data-language="<?php echo esc_attr($code); ?>"
                   title="<?php echo esc_attr($data['name']); ?>">
                    <span class="nelium-flag nelium-flag-<?php echo esc_attr($code); ?>"></span>
                    <?php if ($args['show_names'] === 'true'): ?>
                        <span class="nelium-language-name"><?php echo esc_html($data['name']); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
        <?php
    }
    
    /**
     * Render menu language switcher
     */
    private static function render_menu_switcher($languages, $current_language, $args) {
        $current_lang_data = $languages[$current_language];
        ?>
        <div class="nelium-language-switcher nelium-menu <?php echo esc_attr($args['class']); ?>">
            <span class="nelium-current-language">
                <?php if ($args['show_flags'] === 'true'): ?>
                    <span class="nelium-flag nelium-flag-<?php echo esc_attr($current_language); ?>"></span>
                <?php endif; ?>
                <?php if ($args['show_names'] === 'true'): ?>
                    <?php echo esc_html($current_lang_data['name']); ?>
                <?php else: ?>
                    <?php echo esc_html(strtoupper($current_language)); ?>
                <?php endif; ?>
            </span>
            <ul class="nelium-language-dropdown">
                <?php foreach ($languages as $code => $data): ?>
                    <?php if ($code !== $current_language): ?>
                        <li>
                            <a href="<?php echo esc_url(Nelium_Core::get_translated_url($code)); ?>" 
                               data-language="<?php echo esc_attr($code); ?>">
                                <?php if ($args['show_flags'] === 'true'): ?>
                                    <span class="nelium-flag nelium-flag-<?php echo esc_attr($code); ?>"></span>
                                <?php endif; ?>
                                <?php if ($args['show_names'] === 'true'): ?>
                                    <?php echo esc_html($data['name']); ?>
                                <?php else: ?>
                                    <?php echo esc_html(strtoupper($code)); ?>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
    }
    
    /**
     * Add inline styles for language switcher
     */
    public static function add_language_switcher_styles() {
        ?>
        <style>
        .nelium-flag {
            display: inline-block;
            width: 20px;
            height: 15px;
            margin-right: 5px;
            background-size: cover;
            background-position: center;
            vertical-align: middle;
        }
        
        /* Flag sprites - you would need to add actual flag images */
        .nelium-flag-en { background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAyMCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjIwIiBoZWlnaHQ9IjE1IiBmaWxsPSIjMDA1MkI0Ii8+CjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIxNSIgZmlsbD0iI0ZGRkZGRiIvPgo8L3N2Zz4K'); }
        .nelium-flag-de { background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAyMCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjIwIiBoZWlnaHQ9IjUiIGZpbGw9IiMwMDAwMDAiLz4KPHJlY3QgeT0iNSIgd2lkdGg9IjIwIiBoZWlnaHQ9IjUiIGZpbGw9IiNGRjAwMDAiLz4KPHJlY3QgeT0iMTAiIHdpZHRoPSIyMCIgaGVpZ2h0PSI1IiBmaWxsPSIjRkZEQjAwIi8+Cjwvc3ZnPgo='); }
        .nelium-flag-fr { background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAyMCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjciIGhlaWdodD0iMTUiIGZpbGw9IiMwMDIzOTUiLz4KPHJlY3QgeD0iNyIgd2lkdGg9IjYiIGhlaWdodD0iMTUiIGZpbGw9IiNGRkZGRkYiLz4KPHJlY3QgeD0iMTMiIHdpZHRoPSI3IiBoZWlnaHQ9IjE1IiBmaWxsPSIjRUQyOTM5Ii8+Cjwvc3ZnPgo='); }
        .nelium-flag-es { background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMTUiIHZpZXdCb3g9IjAgMCAyMCAxNSIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjIwIiBoZWlnaHQ9IjE1IiBmaWxsPSIjRkZEQjAwIi8+CjxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIzIiBmaWxsPSIjREEwMjBFIi8+CjxyZWN0IHk9IjEyIiB3aWR0aD0iMjAiIGhlaWdodD0iMyIgZmlsbD0iI0RBMDIwRSIvPgo8L3N2Zz4K'); }
        </style>
        <?php
    }
}

