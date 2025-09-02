<?php
/**
 * Admin notices for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Notices
 *
 * Handles admin notices and notifications
 */
class Nelium_Notices {
    
    /**
     * Initialize notices
     */
    public static function init() {
        add_action('admin_notices', array(__CLASS__, 'show_activation_notice'));
        add_action('admin_notices', array(__CLASS__, 'show_configuration_notice'));
        add_action('wp_ajax_nelium_dismiss_notice', array(__CLASS__, 'dismiss_notice'));
    }
    
    /**
     * Show activation notice
     */
    public static function show_activation_notice() {
        if (get_transient('nelium_activation_notice')) {
            ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <strong><?php _e('Nelium Multilingual activated!', 'nelium-multilingual'); ?></strong>
                    <?php _e('Please configure your Microsoft Translator API settings to start translating your content.', 'nelium-multilingual'); ?>
                    <a href="<?php echo admin_url('options-general.php?page=nelium-multilingual'); ?>" class="button button-primary" style="margin-left: 10px;">
                        <?php _e('Configure Now', 'nelium-multilingual'); ?>
                    </a>
                </p>
            </div>
            <?php
            delete_transient('nelium_activation_notice');
        }
    }
    
    /**
     * Show configuration notice
     */
    public static function show_configuration_notice() {
        $options = get_option('nelium_options', array());
        
        if (empty($options['microsoft_key']) && !get_option('nelium_config_notice_dismissed')) {
            ?>
            <div class="notice notice-warning is-dismissible" data-notice="config">
                <p>
                    <strong><?php _e('Nelium Multilingual needs configuration', 'nelium-multilingual'); ?></strong>
                    <?php _e('Please add your Microsoft Translator API key to enable automatic translations.', 'nelium-multilingual'); ?>
                    <a href="<?php echo admin_url('options-general.php?page=nelium-multilingual'); ?>" class="button">
                        <?php _e('Configure Settings', 'nelium-multilingual'); ?>
                    </a>
                </p>
            </div>
            <script>
            jQuery(document).ready(function($) {
                $(document).on('click', '.notice[data-notice="config"] .notice-dismiss', function() {
                    $.post(ajaxurl, {
                        action: 'nelium_dismiss_notice',
                        notice: 'config',
                        nonce: '<?php echo wp_create_nonce('nelium_dismiss_notice'); ?>'
                    });
                });
            });
            </script>
            <?php
        }
    }
    
    /**
     * Dismiss notice
     */
    public static function dismiss_notice() {
        if (!wp_verify_nonce($_POST['nonce'], 'nelium_dismiss_notice')) {
            wp_die('Security check failed');
        }
        
        $notice = sanitize_text_field($_POST['notice']);
        
        switch ($notice) {
            case 'config':
                update_option('nelium_config_notice_dismissed', true);
                break;
        }
        
        wp_die();
    }
}

// Initialize notices
if (is_admin()) {
    add_action('init', array('Nelium_Notices', 'init'));
}
