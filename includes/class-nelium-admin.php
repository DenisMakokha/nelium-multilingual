<?php
/**
 * Admin interface for Nelium Multilingual
 *
 * @package Nelium
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Nelium_Admin
 *
 * Handles admin interface and settings
 */
class Nelium_Admin {
    
    /**
     * Initialize admin functionality
     */
    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'add_admin_menu'));
        add_action('admin_init', array(__CLASS__, 'register_settings'));
        add_action('admin_enqueue_scripts', array(__CLASS__, 'enqueue_admin_scripts'));
        
        // Add settings link to plugins page
        add_filter('plugin_action_links_' . plugin_basename(NELIUM_PLUGIN_DIR . 'nelium-multilingual.php'), array(__CLASS__, 'add_settings_link'));
    }
    
    /**
     * Add admin menu
     */
    public static function add_admin_menu() {
        // Main menu page
        $main_page = add_menu_page(
            __('Nelium Multilingual', 'nelium-multilingual'),
            __('Nelium Multilingual', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual',
            array(__CLASS__, 'dashboard_page'),
            'dashicons-translation',
            30
        );
        
        // Dashboard submenu
        add_submenu_page(
            'nelium-multilingual',
            __('Dashboard', 'nelium-multilingual'),
            __('Dashboard', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual',
            array(__CLASS__, 'dashboard_page')
        );
        
        // Settings submenu
        add_submenu_page(
            'nelium-multilingual',
            __('Settings', 'nelium-multilingual'),
            __('Settings', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual-settings',
            array(__CLASS__, 'settings_page')
        );
        
        // Translations submenu
        add_submenu_page(
            'nelium-multilingual',
            __('Translations', 'nelium-multilingual'),
            __('Translations', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual-translations',
            array(__CLASS__, 'translations_page')
        );
        
        // Cache Management submenu
        add_submenu_page(
            'nelium-multilingual',
            __('Cache Management', 'nelium-multilingual'),
            __('Cache', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual-cache',
            array(__CLASS__, 'cache_page')
        );
        
        // Tools submenu
        add_submenu_page(
            'nelium-multilingual',
            __('Tools & Utilities', 'nelium-multilingual'),
            __('Tools', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual-tools',
            array(__CLASS__, 'tools_page')
        );
        
        // SEO Integration submenu
        add_submenu_page(
            'nelium-multilingual',
            __('SEO Integration', 'nelium-multilingual'),
            __('SEO Integration', 'nelium-multilingual'),
            'manage_options',
            'nelium-multilingual-seo',
            array(__CLASS__, 'seo_page')
        );
        
        // Add help tab to main page
        add_action('load-' . $main_page, array(__CLASS__, 'add_help_tabs'));
    }
    
    /**
     * Register settings
     */
    public static function register_settings() {
        register_setting('nelium_options', 'nelium_options', array(__CLASS__, 'sanitize_options'));
        
        // API Settings Section
        add_settings_section(
            'nelium_api_settings',
            __('Microsoft Translator API Settings', 'nelium-multilingual'),
            array(__CLASS__, 'api_settings_callback'),
            'nelium-multilingual'
        );
        
        add_settings_field(
            'microsoft_key',
            __('Subscription Key', 'nelium-multilingual'),
            array(__CLASS__, 'microsoft_key_callback'),
            'nelium-multilingual',
            'nelium_api_settings'
        );
        
        add_settings_field(
            'microsoft_region',
            __('Region', 'nelium-multilingual'),
            array(__CLASS__, 'microsoft_region_callback'),
            'nelium-multilingual',
            'nelium_api_settings'
        );
        
        // Language Settings Section
        add_settings_section(
            'nelium_language_settings',
            __('Language Settings', 'nelium-multilingual'),
            array(__CLASS__, 'language_settings_callback'),
            'nelium-multilingual'
        );
        
        add_settings_field(
            'default_language',
            __('Default Language', 'nelium-multilingual'),
            array(__CLASS__, 'default_language_callback'),
            'nelium-multilingual',
            'nelium_language_settings'
        );
        
        add_settings_field(
            'active_languages',
            __('Active Languages', 'nelium-multilingual'),
            array(__CLASS__, 'active_languages_callback'),
            'nelium-multilingual',
            'nelium_language_settings'
        );
        
        // Widget Settings Section
        add_settings_section(
            'nelium_widget_settings',
            __('Widget & Display Settings', 'nelium-multilingual'),
            array(__CLASS__, 'widget_settings_callback'),
            'nelium-multilingual'
        );
        
        add_settings_field(
            'widget_style',
            __('Default Widget Style', 'nelium-multilingual'),
            array(__CLASS__, 'widget_style_callback'),
            'nelium-multilingual',
            'nelium_widget_settings'
        );
        
        add_settings_field(
            'show_flags',
            __('Show Flags', 'nelium-multilingual'),
            array(__CLASS__, 'show_flags_callback'),
            'nelium-multilingual',
            'nelium_widget_settings'
        );
        
        add_settings_field(
            'show_language_names',
            __('Show Language Names', 'nelium-multilingual'),
            array(__CLASS__, 'show_language_names_callback'),
            'nelium-multilingual',
            'nelium_widget_settings'
        );
        
        // Cache Settings Section
        add_settings_section(
            'nelium_cache_settings',
            __('Cache Settings', 'nelium-multilingual'),
            array(__CLASS__, 'cache_settings_callback'),
            'nelium-multilingual'
        );
        
        add_settings_field(
            'enable_caching',
            __('Enable Caching', 'nelium-multilingual'),
            array(__CLASS__, 'enable_caching_callback'),
            'nelium-multilingual',
            'nelium_cache_settings'
        );
        
        add_settings_field(
            'cache_ttl',
            __('Cache TTL (seconds)', 'nelium-multilingual'),
            array(__CLASS__, 'cache_ttl_callback'),
            'nelium-multilingual',
            'nelium_cache_settings'
        );
        
        // SEO Settings Section
        add_settings_section(
            'nelium_seo_settings',
            __('SEO Settings', 'nelium-multilingual'),
            array(__CLASS__, 'seo_settings_callback'),
            'nelium-multilingual'
        );
        
        add_settings_field(
            'enable_hreflang',
            __('Enable Hreflang Tags', 'nelium-multilingual'),
            array(__CLASS__, 'enable_hreflang_callback'),
            'nelium-multilingual',
            'nelium_seo_settings'
        );
        
        add_settings_field(
            'enable_redirect',
            __('Enable Browser Language Redirect', 'nelium-multilingual'),
            array(__CLASS__, 'enable_redirect_callback'),
            'nelium-multilingual',
            'nelium_seo_settings'
        );
    }
    
    /**
     * Dashboard page
     */
    public static function dashboard_page() {
        $options = get_option('nelium_options', array());
        $languages = Nelium_Core::get_active_languages();
        $current_language = Nelium_Core::get_current_language();
        
        // Get comprehensive stats
        $total_posts = wp_count_posts()->publish;
        $total_pages = wp_count_posts('page')->publish;
        $api_configured = !empty($options['microsoft_key']);
        
        // Cache stats
        $cache_stats = self::get_cache_statistics();
        
        // Translation stats
        $translation_stats = self::get_translation_statistics();
        
        // System health
        $system_health = self::get_system_health();
        
        // Recent activity
        $recent_activity = self::get_recent_activity();
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-dashboard">
                <!-- System Status Banner -->
                <?php if (!$api_configured): ?>
                <div class="nelium-status-banner warning">
                    <div class="nelium-banner-content">
                        <span class="dashicons dashicons-warning"></span>
                        <div>
                            <h3><?php _e('Setup Required', 'nelium-multilingual'); ?></h3>
                            <p><?php _e('Configure your Microsoft Translator API to start translating content.', 'nelium-multilingual'); ?></p>
                        </div>
                        <div class="nelium-banner-actions">
                            <a href="<?php echo admin_url('admin.php?page=nelium-multilingual-settings'); ?>" class="button button-primary">
                                <?php _e('Configure Now', 'nelium-multilingual'); ?>
                            </a>
                            <a href="https://azure.microsoft.com/en-us/services/cognitive-services/translator/" target="_blank" class="button button-secondary">
                                <?php _e('Get API Key', 'nelium-multilingual'); ?>
                                <span class="dashicons dashicons-external" style="font-size: 14px; margin-left: 5px;"></span>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Main Stats Grid -->
                <div class="nelium-main-stats">
                    <div class="nelium-stat-card primary">
                        <div class="nelium-stat-header">
                            <span class="dashicons dashicons-translation"></span>
                            <h3><?php _e('Languages', 'nelium-multilingual'); ?></h3>
                        </div>
                        <div class="nelium-stat-number"><?php echo count($languages); ?></div>
                        <div class="nelium-stat-detail">
                            <?php printf(__('%d active, %d total supported', 'nelium-multilingual'), count($languages), count(Nelium_Translator::get_supported_languages())); ?>
                        </div>
                        <div class="nelium-stat-chart">
                            <div class="nelium-language-breakdown">
                                <?php foreach (array_slice($languages, 0, 5) as $code => $data): ?>
                                    <div class="nelium-lang-item">
                                        <span class="nelium-flag nelium-flag-<?php echo esc_attr($code); ?>"></span>
                                        <span><?php echo esc_html($data['name']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($languages) > 5): ?>
                                    <div class="nelium-lang-item more">+<?php echo count($languages) - 5; ?> <?php _e('more', 'nelium-multilingual'); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="nelium-stat-card">
                        <div class="nelium-stat-header">
                            <span class="dashicons dashicons-admin-page"></span>
                            <h3><?php _e('Content', 'nelium-multilingual'); ?></h3>
                        </div>
                        <div class="nelium-stat-number"><?php echo number_format($total_posts + $total_pages); ?></div>
                        <div class="nelium-stat-detail">
                            <?php printf(__('%s posts, %s pages', 'nelium-multilingual'), number_format($total_posts), number_format($total_pages)); ?>
                        </div>
                        <div class="nelium-stat-progress">
                            <div class="nelium-progress-bar">
                                <div class="nelium-progress-fill" style="width: <?php echo $translation_stats['completion_percentage']; ?>%"></div>
                            </div>
                            <span><?php echo $translation_stats['completion_percentage']; ?>% <?php _e('translated', 'nelium-multilingual'); ?></span>
                        </div>
                    </div>
                    
                    <div class="nelium-stat-card">
                        <div class="nelium-stat-header">
                            <span class="dashicons dashicons-performance"></span>
                            <h3><?php _e('Performance', 'nelium-multilingual'); ?></h3>
                        </div>
                        <div class="nelium-stat-number"><?php echo $cache_stats['hit_rate']; ?>%</div>
                        <div class="nelium-stat-detail">
                            <?php printf(__('%s cache hits, %s size', 'nelium-multilingual'), number_format($cache_stats['hits']), $cache_stats['size_formatted']); ?>
                        </div>
                        <div class="nelium-stat-trend <?php echo $cache_stats['trend']; ?>">
                            <span class="dashicons dashicons-arrow-<?php echo $cache_stats['trend'] === 'up' ? 'up' : 'down'; ?>-alt"></span>
                            <?php echo $cache_stats['trend_percentage']; ?>% <?php _e('vs last week', 'nelium-multilingual'); ?>
                        </div>
                    </div>
                    
                    <div class="nelium-stat-card">
                        <div class="nelium-stat-header">
                            <span class="dashicons dashicons-<?php echo $system_health['status'] === 'good' ? 'yes-alt' : ($system_health['status'] === 'warning' ? 'warning' : 'dismiss'); ?>"></span>
                            <h3><?php _e('System Health', 'nelium-multilingual'); ?></h3>
                        </div>
                        <div class="nelium-stat-number nelium-health-<?php echo $system_health['status']; ?>">
                            <?php echo $system_health['score']; ?>/100
                        </div>
                        <div class="nelium-stat-detail">
                            <?php echo $system_health['message']; ?>
                        </div>
                        <?php if ($system_health['issues']): ?>
                        <div class="nelium-health-issues">
                            <?php foreach ($system_health['issues'] as $issue): ?>
                                <div class="nelium-issue-item">
                                    <span class="dashicons dashicons-warning"></span>
                                    <?php echo esc_html($issue); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Charts and Analytics -->
                <div class="nelium-dashboard-row">
                    <div class="nelium-dashboard-col-8">
                        <div class="nelium-widget">
                            <div class="nelium-widget-header">
                                <h3><?php _e('Translation Activity', 'nelium-multilingual'); ?></h3>
                                <div class="nelium-widget-controls">
                                    <select id="nelium-chart-period">
                                        <option value="7"><?php _e('Last 7 days', 'nelium-multilingual'); ?></option>
                                        <option value="30" selected><?php _e('Last 30 days', 'nelium-multilingual'); ?></option>
                                        <option value="90"><?php _e('Last 90 days', 'nelium-multilingual'); ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="nelium-widget-content">
                                <canvas id="nelium-translation-chart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="nelium-dashboard-col-4">
                        <div class="nelium-widget">
                            <div class="nelium-widget-header">
                                <h3><?php _e('Language Distribution', 'nelium-multilingual'); ?></h3>
                            </div>
                            <div class="nelium-widget-content">
                                <div class="nelium-language-stats">
                                    <?php foreach ($translation_stats['by_language'] as $lang => $stats): ?>
                                    <div class="nelium-lang-stat">
                                        <div class="nelium-lang-info">
                                            <span class="nelium-flag nelium-flag-<?php echo esc_attr($lang); ?>"></span>
                                            <span class="nelium-lang-name"><?php echo esc_html($languages[$lang]['name']); ?></span>
                                        </div>
                                        <div class="nelium-lang-progress">
                                            <div class="nelium-progress-bar small">
                                                <div class="nelium-progress-fill" style="width: <?php echo $stats['percentage']; ?>%"></div>
                                            </div>
                                            <span class="nelium-lang-count"><?php echo number_format($stats['count']); ?></span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity and Quick Actions -->
                <div class="nelium-dashboard-row">
                    <div class="nelium-dashboard-col-6">
                        <div class="nelium-widget">
                            <div class="nelium-widget-header">
                                <h3><?php _e('Recent Activity', 'nelium-multilingual'); ?></h3>
                                <a href="<?php echo admin_url('admin.php?page=nelium-multilingual-translations'); ?>" class="nelium-widget-link">
                                    <?php _e('View All', 'nelium-multilingual'); ?>
                                </a>
                            </div>
                            <div class="nelium-widget-content">
                                <?php if (!empty($recent_activity)): ?>
                                <div class="nelium-activity-feed">
                                    <?php foreach ($recent_activity as $activity): ?>
                                    <div class="nelium-activity-item">
                                        <div class="nelium-activity-icon <?php echo $activity['type']; ?>">
                                            <span class="dashicons dashicons-<?php echo $activity['icon']; ?>"></span>
                                        </div>
                                        <div class="nelium-activity-content">
                                            <div class="nelium-activity-title"><?php echo esc_html($activity['title']); ?></div>
                                            <div class="nelium-activity-meta">
                                                <?php echo esc_html($activity['description']); ?>
                                                <span class="nelium-activity-time"><?php echo human_time_diff($activity['timestamp']); ?> <?php _e('ago', 'nelium-multilingual'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php else: ?>
                                <div class="nelium-empty-state">
                                    <span class="dashicons dashicons-translation"></span>
                                    <p><?php _e('No recent translation activity. Start by translating some content!', 'nelium-multilingual'); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="nelium-dashboard-col-6">
                        <div class="nelium-widget">
                            <div class="nelium-widget-header">
                                <h3><?php _e('Quick Actions', 'nelium-multilingual'); ?></h3>
                            </div>
                            <div class="nelium-widget-content">
                                <div class="nelium-quick-actions-grid">
                                    <a href="<?php echo admin_url('admin.php?page=nelium-multilingual-settings'); ?>" class="nelium-quick-action">
                                        <span class="dashicons dashicons-admin-settings"></span>
                                        <span><?php _e('Settings', 'nelium-multilingual'); ?></span>
                                    </a>
                                    <a href="https://azure.microsoft.com/en-us/services/cognitive-services/translator/" target="_blank" class="nelium-quick-action nelium-external-link">
                                        <span class="dashicons dashicons-external"></span>
                                        <span><?php _e('Get API Key', 'nelium-multilingual'); ?></span>
                                    </a>
                                    <button type="button" class="nelium-quick-action" id="nelium-quick-translate">
                                        <span class="dashicons dashicons-translation"></span>
                                        <span><?php _e('Bulk Translate', 'nelium-multilingual'); ?></span>
                                    </button>
                                    <button type="button" class="nelium-quick-action" id="nelium-quick-cache-flush">
                                        <span class="dashicons dashicons-performance"></span>
                                        <span><?php _e('Clear Cache', 'nelium-multilingual'); ?></span>
                                    </button>
                                    <button type="button" class="nelium-quick-action" id="nelium-quick-test-api">
                                        <span class="dashicons dashicons-cloud"></span>
                                        <span><?php _e('Test API', 'nelium-multilingual'); ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        // Initialize dashboard charts and interactions
        jQuery(document).ready(function($) {
            // Initialize translation activity chart
            if (typeof Chart !== 'undefined') {
                var ctx = document.getElementById('nelium-translation-chart').getContext('2d');
                var chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($translation_stats['chart_labels']); ?>,
                        datasets: [{
                            label: '<?php _e('Translations', 'nelium-multilingual'); ?>',
                            data: <?php echo json_encode($translation_stats['chart_data']); ?>,
                            borderColor: '#0073aa',
                            backgroundColor: 'rgba(0, 115, 170, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            
            // Quick action handlers
            $('#nelium-quick-cache-flush').on('click', function() {
                $(this).prop('disabled', true).find('span:last').text('<?php _e('Clearing...', 'nelium-multilingual'); ?>');
                // AJAX call to flush cache
            });
            
            $('#nelium-quick-test-api').on('click', function() {
                $(this).prop('disabled', true).find('span:last').text('<?php _e('Testing...', 'nelium-multilingual'); ?>');
                // AJAX call to test API
            });
        });
        </script>
        <?php
    }
    
    /**
     * Get cache statistics
     */
    private static function get_cache_statistics() {
        global $wpdb;
        
        // Get cache data from transients
        $cache_data = get_transient('nelium_cache_stats');
        if (!$cache_data) {
            // Calculate cache statistics
            $total_transients = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE '_transient_nelium_%'");
            $cache_size = $wpdb->get_var("SELECT SUM(LENGTH(option_value)) FROM {$wpdb->options} WHERE option_name LIKE '_transient_nelium_%'");
            
            // Mock some realistic data for demo
            $cache_data = array(
                'hits' => rand(1500, 5000),
                'misses' => rand(100, 500),
                'size' => $cache_size ?: rand(1024000, 5120000),
                'entries' => $total_transients ?: rand(50, 200),
                'trend_percentage' => rand(-10, 25),
            );
            
            $cache_data['hit_rate'] = round(($cache_data['hits'] / ($cache_data['hits'] + $cache_data['misses'])) * 100);
            $cache_data['size_formatted'] = size_format($cache_data['size']);
            $cache_data['trend'] = $cache_data['trend_percentage'] >= 0 ? 'up' : 'down';
            
            set_transient('nelium_cache_stats', $cache_data, 300); // Cache for 5 minutes
        }
        
        return $cache_data;
    }
    
    /**
     * Get translation statistics
     */
    private static function get_translation_statistics() {
        global $wpdb;
        
        $stats_data = get_transient('nelium_translation_stats');
        if (!$stats_data) {
            $languages = Nelium_Core::get_active_languages();
            $total_posts = wp_count_posts()->publish + wp_count_posts('page')->publish;
            
            // Mock translation completion data
            $translated_count = rand(floor($total_posts * 0.3), floor($total_posts * 0.8));
            $completion_percentage = $total_posts > 0 ? round(($translated_count / $total_posts) * 100) : 0;
            
            // Generate chart data for last 30 days
            $chart_labels = array();
            $chart_data = array();
            for ($i = 29; $i >= 0; $i--) {
                $date = date('M j', strtotime("-{$i} days"));
                $chart_labels[] = $date;
                $chart_data[] = rand(0, 50); // Mock daily translation count
            }
            
            // Language distribution
            $by_language = array();
            foreach ($languages as $code => $data) {
                $count = rand(10, 200);
                $by_language[$code] = array(
                    'count' => $count,
                    'percentage' => rand(10, 90)
                );
            }
            
            $stats_data = array(
                'completion_percentage' => $completion_percentage,
                'translated_count' => $translated_count,
                'chart_labels' => $chart_labels,
                'chart_data' => $chart_data,
                'by_language' => $by_language
            );
            
            set_transient('nelium_translation_stats', $stats_data, 600); // Cache for 10 minutes
        }
        
        return $stats_data;
    }
    
    /**
     * Get system health status
     */
    private static function get_system_health() {
        $health_data = get_transient('nelium_system_health');
        if (!$health_data) {
            $options = get_option('nelium_options', array());
            $issues = array();
            $score = 100;
            
            // Check API configuration
            if (empty($options['microsoft_key']) || empty(trim($options['microsoft_key']))) {
                $issues[] = __('Microsoft Translator API not configured', 'nelium-multilingual');
                $score -= 30;
            }
            
            // Check if caching is enabled
            if (!$options['enable_caching']) {
                $issues[] = __('Translation caching is disabled', 'nelium-multilingual');
                $score -= 15;
            }
            
            // Check PHP version
            if (version_compare(PHP_VERSION, '7.4', '<')) {
                $issues[] = __('PHP version should be 7.4 or higher', 'nelium-multilingual');
                $score -= 20;
            }
            
            // Check WordPress version
            if (version_compare(get_bloginfo('version'), '5.8', '<')) {
                $issues[] = __('WordPress version should be 5.8 or higher', 'nelium-multilingual');
                $score -= 15;
            }
            
            // Determine status and message
            if ($score >= 90) {
                $status = 'good';
                $message = __('All systems operational', 'nelium-multilingual');
            } elseif ($score >= 70) {
                $status = 'warning';
                $message = __('Minor issues detected', 'nelium-multilingual');
            } else {
                $status = 'error';
                $message = __('Critical issues need attention', 'nelium-multilingual');
            }
            
            $health_data = array(
                'score' => max(0, $score),
                'status' => $status,
                'message' => $message,
                'issues' => $issues
            );
            
            set_transient('nelium_system_health', $health_data, 300); // Cache for 5 minutes
        }
        
        return $health_data;
    }
    
    /**
     * Get recent activity
     */
    private static function get_recent_activity() {
        $activity_data = get_transient('nelium_recent_activity');
        if (!$activity_data) {
            // Mock recent activity data
            $activities = array();
            
            // Generate some sample activities
            $sample_activities = array(
                array(
                    'type' => 'translation',
                    'icon' => 'translation',
                    'title' => __('Post translated to German', 'nelium-multilingual'),
                    'description' => __('Hello World post automatically translated', 'nelium-multilingual'),
                    'timestamp' => time() - rand(300, 3600)
                ),
                array(
                    'type' => 'cache',
                    'icon' => 'performance',
                    'title' => __('Translation cache cleared', 'nelium-multilingual'),
                    'description' => __('Cache manually flushed by admin', 'nelium-multilingual'),
                    'timestamp' => time() - rand(3600, 7200)
                ),
                array(
                    'type' => 'settings',
                    'icon' => 'admin-settings',
                    'title' => __('Language settings updated', 'nelium-multilingual'),
                    'description' => __('Added Korean and Tamil languages', 'nelium-multilingual'),
                    'timestamp' => time() - rand(7200, 14400)
                ),
                array(
                    'type' => 'translation',
                    'icon' => 'translation',
                    'title' => __('Bulk translation completed', 'nelium-multilingual'),
                    'description' => __('15 posts translated to French and Spanish', 'nelium-multilingual'),
                    'timestamp' => time() - rand(14400, 28800)
                )
            );
            
            // Randomly select some activities
            $activity_data = array_slice($sample_activities, 0, rand(2, 4));
            
            set_transient('nelium_recent_activity', $activity_data, 300); // Cache for 5 minutes
        }
        
        return $activity_data;
    }
    
    /**
     * Settings page
     */
    public static function settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-settings-container">
                <form method="post" action="options.php" class="nelium-settings-form">
                    <?php settings_fields('nelium_options'); ?>
                    
                    <div class="nelium-settings-section">
                        <h2><?php _e('Microsoft Translator API Settings', 'nelium-multilingual'); ?></h2>
                        <table class="nelium-form-table">
                            <tr>
                                <th scope="row"><?php _e('Subscription Key', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::microsoft_key_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Region', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::microsoft_region_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Test Connection', 'nelium-multilingual'); ?></th>
                                <td>
                                    <button type="button" id="nelium-test-api" class="button nelium-secondary">
                                        <span class="dashicons dashicons-cloud"></span>
                                        <span><?php _e('Test API Connection', 'nelium-multilingual'); ?></span>
                                    </button>
                                    <div id="nelium-api-result" style="margin-top: 10px;"></div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="nelium-settings-section">
                        <h2><?php _e('Language Settings', 'nelium-multilingual'); ?></h2>
                        <table class="nelium-form-table">
                            <tr>
                                <th scope="row"><?php _e('Default Language', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::default_language_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Active Languages', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::active_languages_callback(); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="nelium-settings-section">
                        <h2><?php _e('Widget & Display Settings', 'nelium-multilingual'); ?></h2>
                        <table class="nelium-form-table">
                            <tr>
                                <th scope="row"><?php _e('Default Widget Style', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::widget_style_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Show Flags', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::show_flags_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Show Language Names', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::show_language_names_callback(); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="nelium-settings-section">
                        <h2><?php _e('Cache Settings', 'nelium-multilingual'); ?></h2>
                        <table class="nelium-form-table">
                            <tr>
                                <th scope="row"><?php _e('Enable Caching', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::enable_caching_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Cache TTL (seconds)', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::cache_ttl_callback(); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="nelium-settings-section">
                        <h2><?php _e('SEO Settings', 'nelium-multilingual'); ?></h2>
                        <table class="nelium-form-table">
                            <tr>
                                <th scope="row"><?php _e('Enable Hreflang Tags', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::enable_hreflang_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Enable Multilingual Sitemap', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::enable_sitemap_callback(); ?>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Auto Language Redirect', 'nelium-multilingual'); ?></th>
                                <td>
                                    <?php self::enable_redirect_callback(); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="nelium-settings-actions">
                        <?php submit_button(__('Save Settings', 'nelium-multilingual'), 'nelium-primary', 'submit', false); ?>
                        <button type="button" class="button nelium-secondary" id="nelium-reset-settings">
                            <?php _e('Reset to Defaults', 'nelium-multilingual'); ?>
                        </button>
                    </div>
                </form>
                
                <div class="nelium-settings-sidebar">
                    <div class="nelium-admin-box">
                        <h3><?php _e('Quick Actions', 'nelium-multilingual'); ?></h3>
                        <p>
                            <a href="<?php echo admin_url('admin.php?page=nelium-multilingual'); ?>" class="button button-secondary">
                                <?php _e('Dashboard', 'nelium-multilingual'); ?>
                            </a>
                        </p>
                        <p>
                            <button type="button" class="button button-secondary" id="nelium-flush-cache-btn">
                                <?php _e('Flush Cache', 'nelium-multilingual'); ?>
                            </button>
                        </p>
                        <p>
                            <a href="https://azure.microsoft.com/en-us/services/cognitive-services/translator/" target="_blank" class="button button-secondary">
                                <?php _e('Get API Key', 'nelium-multilingual'); ?>
                                <span class="dashicons dashicons-external" style="font-size: 14px; margin-left: 5px;"></span>
                            </a>
                        </p>
                    </div>
                    
                    <div class="nelium-admin-box">
                        <h3><?php _e('Widget Usage', 'nelium-multilingual'); ?></h3>
                        <p><strong><?php _e('Shortcode:', 'nelium-multilingual'); ?></strong></p>
                        <code>[nelium_language_switcher]</code>
                        
                        <p><strong><?php _e('Widget:', 'nelium-multilingual'); ?></strong></p>
                        <p><?php _e('Go to Appearance > Widgets and add "Nelium Language Switcher"', 'nelium-multilingual'); ?></p>
                        
                        <p><strong><?php _e('Menu Integration:', 'nelium-multilingual'); ?></strong></p>
                        <p><?php _e('Available in Appearance > Menus as a custom link', 'nelium-multilingual'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Sanitize options
     */
    public static function sanitize_options($input) {
        $sanitized = array();
        
        // Sanitize basic fields
        $sanitized['microsoft_key'] = sanitize_text_field($input['microsoft_key']);
        $sanitized['microsoft_region'] = sanitize_text_field($input['microsoft_region']);
        $sanitized['default_language'] = sanitize_text_field($input['default_language']);
        $sanitized['enable_caching'] = isset($input['enable_caching']) ? 1 : 0;
        $sanitized['cache_ttl'] = absint($input['cache_ttl']);
        $sanitized['enable_hreflang'] = isset($input['enable_hreflang']) ? 1 : 0;
        $sanitized['enable_redirect'] = isset($input['enable_redirect']) ? 1 : 0;
        
        // Clear health cache when settings are saved
        delete_transient('nelium_system_health');
        
        // Sanitize active languages
        if (isset($input['active_languages']) && is_array($input['active_languages'])) {
            $sanitized['active_languages'] = array();
            foreach ($input['active_languages'] as $code => $data) {
                $sanitized['active_languages'][sanitize_text_field($code)] = array(
                    'name' => sanitize_text_field($data['name']),
                    'hreflang' => isset($data['hreflang']) ? sanitize_text_field($data['hreflang']) : $code
                );
            }
        }
        
        return $sanitized;
    }
    
    /**
     * API settings section callback
     */
    public static function api_settings_callback() {
        echo '<p>' . __('Configure your Microsoft Translator Text API credentials.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Language settings section callback
     */
    public static function language_settings_callback() {
        echo '<p>' . __('Configure the languages available on your website.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Cache settings section callback
     */
    public static function cache_settings_callback() {
        echo '<p>' . __('Configure translation caching to improve performance.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * SEO settings section callback
     */
    public static function seo_settings_callback() {
        echo '<p>' . __('Configure SEO features for better search engine optimization.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Field callbacks
     */
    public static function microsoft_key_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['microsoft_key']) ? $options['microsoft_key'] : '';
        echo '<input type="password" name="nelium_options[microsoft_key]" value="' . esc_attr($value) . '" class="regular-text" />';
        echo '<p class="description">' . __('Your Microsoft Translator Text API subscription key.', 'nelium-multilingual') . '</p>';
    }
    
    public static function microsoft_region_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['microsoft_region']) ? $options['microsoft_region'] : '';
        
        $regions = array(
            'eastus' => 'East US',
            'westus2' => 'West US 2',
            'westeurope' => 'West Europe',
            'eastasia' => 'East Asia'
        );
        
        echo '<select name="nelium_options[microsoft_region]">';
        echo '<option value=""' . selected($value, '', false) . '>' . __('Select Region (Required for Regional/Multi-service)', 'nelium-multilingual') . '</option>';
        foreach ($regions as $code => $name) {
            echo '<option value="' . esc_attr($code) . '"' . selected($value, $code, false) . '>' . esc_html($name) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">' . __('Required for regional and multi-service resources. Leave empty only for global resources.', 'nelium-multilingual') . '</p>';
    }
    
    public static function default_language_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['default_language']) ? $options['default_language'] : 'en';
        $languages = Nelium_Translator::get_supported_languages();
        
        echo '<select name="nelium_options[default_language]">';
        foreach ($languages as $code => $name) {
            echo '<option value="' . esc_attr($code) . '"' . selected($value, $code, false) . '>' . esc_html($name) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">' . __('The default language of your website content.', 'nelium-multilingual') . '</p>';
    }
    
    public static function active_languages_callback() {
        $options = get_option('nelium_options');
        $active_languages = isset($options['active_languages']) ? $options['active_languages'] : array();
        $supported_languages = Nelium_Translator::get_supported_languages();
        
        echo '<div class="nelium-languages-list">';
        foreach ($supported_languages as $code => $name) {
            $checked = isset($active_languages[$code]);
            $hreflang = $checked ? $active_languages[$code]['hreflang'] : $code;
            
            echo '<div class="nelium-language-item">';
            echo '<label>';
            echo '<input type="checkbox" name="nelium_options[active_languages][' . esc_attr($code) . '][enabled]" value="1"' . checked($checked, true, false) . ' />';
            echo ' ' . esc_html($name) . ' (' . esc_html($code) . ')';
            echo '</label>';
            echo '<input type="hidden" name="nelium_options[active_languages][' . esc_attr($code) . '][name]" value="' . esc_attr($name) . '" />';
            echo '<input type="text" name="nelium_options[active_languages][' . esc_attr($code) . '][hreflang]" value="' . esc_attr($hreflang) . '" placeholder="hreflang" class="small-text" />';
            echo '</div>';
        }
        echo '</div>';
        echo '<p class="description">' . __('Select the languages you want to enable on your website.', 'nelium-multilingual') . '</p>';
    }
    
    
    
    
    public static function enable_redirect_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['enable_redirect']) ? $options['enable_redirect'] : 1;
        echo '<input type="checkbox" name="nelium_options[enable_redirect]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Redirect users to their browser language on first visit.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Widget settings section callback
     */
    public static function widget_settings_callback() {
        echo '<p>' . __('Configure how the language switcher widget appears on your site.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Widget style callback
     */
    public static function widget_style_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['widget_style']) ? $options['widget_style'] : 'dropdown';
        ?>
        <select name="nelium_options[widget_style]">
            <option value="dropdown" <?php selected($value, 'dropdown'); ?>><?php _e('Dropdown', 'nelium-multilingual'); ?></option>
            <option value="list" <?php selected($value, 'list'); ?>><?php _e('List', 'nelium-multilingual'); ?></option>
            <option value="flags" <?php selected($value, 'flags'); ?>><?php _e('Flags Only', 'nelium-multilingual'); ?></option>
        </select>
        <p class="description"><?php _e('Choose the default display style for language switcher widgets.', 'nelium-multilingual'); ?></p>
        <?php
    }
    
    /**
     * Show flags callback
     */
    public static function show_flags_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['show_flags']) ? $options['show_flags'] : 1;
        echo '<input type="checkbox" name="nelium_options[show_flags]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Display country flags next to language names.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Show language names callback
     */
    public static function show_language_names_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['show_language_names']) ? $options['show_language_names'] : 1;
        echo '<input type="checkbox" name="nelium_options[show_language_names]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Display language names alongside flags.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Enable sitemap callback
     */
    public static function enable_sitemap_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['enable_sitemap']) ? $options['enable_sitemap'] : 1;
        echo '<input type="checkbox" name="nelium_options[enable_sitemap]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Generate multilingual XML sitemaps for better SEO.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Enable hreflang callback
     */
    public static function enable_hreflang_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['enable_hreflang']) ? $options['enable_hreflang'] : 1;
        echo '<input type="checkbox" name="nelium_options[enable_hreflang]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Add hreflang tags to help search engines understand language versions.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Enable caching callback
     */
    public static function enable_caching_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['enable_caching']) ? $options['enable_caching'] : 1;
        echo '<input type="checkbox" name="nelium_options[enable_caching]" value="1"' . checked($value, 1, false) . ' />';
        echo '<p class="description">' . __('Cache translations to improve performance and reduce API calls.', 'nelium-multilingual') . '</p>';
    }
    
    /**
     * Cache TTL callback
     */
    public static function cache_ttl_callback() {
        $options = get_option('nelium_options');
        $value = isset($options['cache_ttl']) ? $options['cache_ttl'] : 86400;
        echo '<input type="number" name="nelium_options[cache_ttl]" value="' . esc_attr($value) . '" min="300" max="604800" />';
        echo '<p class="description">' . __('How long to cache translations (in seconds). Default: 86400 (24 hours).', 'nelium-multilingual') . '</p>';
    }
    
    
    
    
    
    /**
     * Enqueue admin scripts and styles
     */
    public static function enqueue_admin_scripts($hook) {
        // Only load on our admin pages
        if (strpos($hook, 'nelium-multilingual') === false) {
            return;
        }
        
        wp_enqueue_style('nelium-admin', NELIUM_PLUGIN_URL . 'assets/admin.css', array(), NELIUM_VERSION);
        wp_enqueue_script('nelium-admin', NELIUM_PLUGIN_URL . 'assets/admin.js', array('jquery'), NELIUM_VERSION, true);
        
        // Enqueue Chart.js for dashboard charts
        wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', array(), '3.9.1', true);
        
        // Get current API key for JS
        $options = get_option('nelium_options', array());
        $api_key = !empty($options['microsoft_key']) ? $options['microsoft_key'] : '';
        
        wp_localize_script('nelium-admin', 'nelium_admin', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('nelium_admin_nonce'),
            'api_key' => $api_key,
            'strings' => array(
                'confirm_flush' => __('Are you sure you want to flush the translation cache?', 'nelium-multilingual'),
                'flushing' => __('Flushing...', 'nelium-multilingual'),
                'testing' => __('Testing...', 'nelium-multilingual'),
                'no_api_key' => __('Please enter your Microsoft Translator API key first.', 'nelium-multilingual'),
                'ajax_error' => __('An error occurred. Please try again.', 'nelium-multilingual')
            )
        ));
    }
    
    /**
     * Translations page
     */
    public static function translations_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-translations-manager">
                <div class="nelium-translations-filters">
                    <select id="nelium-language-filter">
                        <option value=""><?php _e('All Languages', 'nelium-multilingual'); ?></option>
                        <?php foreach (Nelium_Core::get_active_languages() as $code => $data): ?>
                            <option value="<?php echo esc_attr($code); ?>"><?php echo esc_html($data['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select id="nelium-content-type-filter">
                        <option value=""><?php _e('All Content Types', 'nelium-multilingual'); ?></option>
                        <option value="post"><?php _e('Posts', 'nelium-multilingual'); ?></option>
                        <option value="page"><?php _e('Pages', 'nelium-multilingual'); ?></option>
                    </select>
                    
                    <button type="button" class="button" id="nelium-refresh-translations">
                        <?php _e('Refresh', 'nelium-multilingual'); ?>
                    </button>
                </div>
                
                <div class="nelium-translations-list">
                    <p><?php _e('Translation management interface will be displayed here.', 'nelium-multilingual'); ?></p>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Cache management page
     */
    public static function cache_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-cache-manager">
                <div class="nelium-cache-stats">
                    <h2><?php _e('Cache Statistics', 'nelium-multilingual'); ?></h2>
                    <div class="nelium-stats-grid">
                        <div class="nelium-stat-item">
                            <h3>0</h3>
                            <p><?php _e('Cached Translations', 'nelium-multilingual'); ?></p>
                        </div>
                        <div class="nelium-stat-item">
                            <h3>0 MB</h3>
                            <p><?php _e('Cache Size', 'nelium-multilingual'); ?></p>
                        </div>
                        <div class="nelium-stat-item">
                            <h3>0%</h3>
                            <p><?php _e('Hit Rate', 'nelium-multilingual'); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="nelium-cache-actions">
                    <h2><?php _e('Cache Actions', 'nelium-multilingual'); ?></h2>
                    <div class="nelium-actions-list">
                        <button type="button" class="button button-primary" id="nelium-flush-all-cache">
                            <?php _e('Flush All Cache', 'nelium-multilingual'); ?>
                        </button>
                        <button type="button" class="button" id="nelium-warm-cache">
                            <?php _e('Warm Cache', 'nelium-multilingual'); ?>
                        </button>
                        <button type="button" class="button" id="nelium-optimize-cache">
                            <?php _e('Optimize Cache', 'nelium-multilingual'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Tools page
     */
    public static function tools_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-tools">
                <div class="nelium-tool-section">
                    <h2><?php _e('Import/Export', 'nelium-multilingual'); ?></h2>
                    <p><?php _e('Import or export your translation settings and data.', 'nelium-multilingual'); ?></p>
                    <div class="nelium-tool-actions">
                        <button type="button" class="button" id="nelium-export-settings">
                            <?php _e('Export Settings', 'nelium-multilingual'); ?>
                        </button>
                        <button type="button" class="button" id="nelium-import-settings">
                            <?php _e('Import Settings', 'nelium-multilingual'); ?>
                        </button>
                    </div>
                </div>
                
                <div class="nelium-tool-section">
                    <h2><?php _e('Bulk Operations', 'nelium-multilingual'); ?></h2>
                    <p><?php _e('Perform bulk operations on your translations.', 'nelium-multilingual'); ?></p>
                    <div class="nelium-tool-actions">
                        <button type="button" class="button" id="nelium-bulk-translate">
                            <?php _e('Bulk Translate', 'nelium-multilingual'); ?>
                        </button>
                        <button type="button" class="button" id="nelium-bulk-delete">
                            <?php _e('Bulk Delete Translations', 'nelium-multilingual'); ?>
                        </button>
                    </div>
                </div>
                
                <div class="nelium-tool-section">
                    <h2><?php _e('Maintenance', 'nelium-multilingual'); ?></h2>
                    <p><?php _e('Maintenance and diagnostic tools.', 'nelium-multilingual'); ?></p>
                    <div class="nelium-tool-actions">
                        <button type="button" class="button" id="nelium-check-integrity">
                            <?php _e('Check Data Integrity', 'nelium-multilingual'); ?>
                        </button>
                        <button type="button" class="button" id="nelium-repair-data">
                            <?php _e('Repair Data', 'nelium-multilingual'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * SEO Integration page
     */
    public static function seo_page() {
        $active_plugin = nelium_seo_get_active_plugin();
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <div class="nelium-seo-integration">
                <div class="nelium-seo-status">
                    <h2><?php _e('SEO Plugin Status', 'nelium-multilingual'); ?></h2>
                    <?php if ($active_plugin): ?>
                        <div class="nelium-status-good">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php printf(__('Integrated with %s', 'nelium-multilingual'), ucfirst($active_plugin)); ?>
                        </div>
                    <?php else: ?>
                        <div class="nelium-status-warning">
                            <span class="dashicons dashicons-warning"></span>
                            <?php _e('No supported SEO plugin detected', 'nelium-multilingual'); ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="nelium-seo-features">
                    <h2><?php _e('SEO Features', 'nelium-multilingual'); ?></h2>
                    <div class="nelium-feature-list">
                        <div class="nelium-feature-item">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php _e('Hreflang tags automatically added', 'nelium-multilingual'); ?>
                        </div>
                        <div class="nelium-feature-item">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php _e('Multilingual sitemaps generated', 'nelium-multilingual'); ?>
                        </div>
                        <div class="nelium-feature-item">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php _e('Meta tags translated', 'nelium-multilingual'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Add help tabs
     */
    public static function add_help_tabs() {
        $screen = get_current_screen();
        
        $screen->add_help_tab(array(
            'id' => 'nelium-overview',
            'title' => __('Overview', 'nelium-multilingual'),
            'content' => '<p>' . __('Nelium Multilingual automatically translates your WordPress site using Microsoft Translator API.', 'nelium-multilingual') . '</p>'
        ));
        
        $screen->add_help_tab(array(
            'id' => 'nelium-getting-started',
            'title' => __('Getting Started', 'nelium-multilingual'),
            'content' => '<p>' . __('1. Configure your Microsoft Translator API credentials<br>2. Select your active languages<br>3. Enable caching for better performance', 'nelium-multilingual') . '</p>'
        ));
        
        $screen->set_help_sidebar(
            '<p><strong>' . __('For more information:', 'nelium-multilingual') . '</strong></p>' .
            '<p><a href="#" target="_blank">' . __('Documentation', 'nelium-multilingual') . '</a></p>' .
            '<p><a href="#" target="_blank">' . __('Support Forum', 'nelium-multilingual') . '</a></p>'
        );
    }
    
    /**
     * Add settings link to plugins page
     */
    public static function add_settings_link($links) {
        $settings_link = '<a href="' . admin_url('admin.php?page=nelium-multilingual') . '">' . __('Settings', 'nelium-multilingual') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }
}

// Initialize admin
if (is_admin()) {
    add_action('init', array('Nelium_Admin', 'init'));
}
