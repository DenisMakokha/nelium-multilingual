<?php
/**
 * Language Switcher Widget for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Language_Widget
 *
 * WordPress widget for language switching
 */
class Nelium_Language_Widget extends WP_Widget {
    
    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'nelium_language_switcher',
            __('Nelium Language Switcher', 'nelium-multilingual'),
            array(
                'description' => __('Display a language switcher for your multilingual site.', 'nelium-multilingual')
            )
        );
    }
    
    /**
     * Widget output
     *
     * @param array $args Widget arguments
     * @param array $instance Widget instance
     */
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $style = !empty($instance['style']) ? $instance['style'] : 'dropdown';
        $show_flags = !empty($instance['show_flags']) ? 'true' : 'false';
        $show_names = !empty($instance['show_names']) ? 'true' : 'false';
        
        echo $args['before_widget'];
        
        if ($title) {
            echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        }
        
        echo Nelium_Frontend::render_language_switcher(array(
            'style' => $style,
            'show_flags' => $show_flags,
            'show_names' => $show_names,
            'class' => 'widget-language-switcher'
        ));
        
        echo $args['after_widget'];
    }
    
    /**
     * Widget form
     *
     * @param array $instance Widget instance
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Languages', 'nelium-multilingual');
        $style = !empty($instance['style']) ? $instance['style'] : 'dropdown';
        $show_flags = !empty($instance['show_flags']) ? $instance['show_flags'] : true;
        $show_names = !empty($instance['show_names']) ? $instance['show_names'] : true;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('Title:', 'nelium-multilingual'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('style')); ?>">
                <?php _e('Style:', 'nelium-multilingual'); ?>
            </label>
            <select class="widefat" 
                    id="<?php echo esc_attr($this->get_field_id('style')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('style')); ?>">
                <option value="dropdown" <?php selected($style, 'dropdown'); ?>><?php _e('Dropdown', 'nelium-multilingual'); ?></option>
                <option value="list" <?php selected($style, 'list'); ?>><?php _e('List', 'nelium-multilingual'); ?></option>
                <option value="flags" <?php selected($style, 'flags'); ?>><?php _e('Flags Only', 'nelium-multilingual'); ?></option>
            </select>
        </p>
        
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_flags); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_flags')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_flags')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_flags')); ?>">
                <?php _e('Show flags', 'nelium-multilingual'); ?>
            </label>
        </p>
        
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_names); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_names')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_names')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_names')); ?>">
                <?php _e('Show language names', 'nelium-multilingual'); ?>
            </label>
        </p>
        <?php
    }
    
    /**
     * Update widget
     *
     * @param array $new_instance New widget instance
     * @param array $old_instance Old widget instance
     * @return array
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['style'] = (!empty($new_instance['style'])) ? sanitize_text_field($new_instance['style']) : 'dropdown';
        $instance['show_flags'] = (!empty($new_instance['show_flags'])) ? 1 : 0;
        $instance['show_names'] = (!empty($new_instance['show_names'])) ? 1 : 0;
        
        return $instance;
    }
}
