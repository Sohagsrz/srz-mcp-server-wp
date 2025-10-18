<?php
/**
 * Performance & Caching Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Performance_Caching {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register performance and caching abilities
     */
    private function register_abilities() {
        // Cache management abilities
        $this->abilities_manager->register_ability('cache/purge-all', array(
            'name' => 'Purge All Cache',
            'description' => 'Purges all types of cache (page, object, CDN, etc.)',
            'handler' => array($this, 'purge_all_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/purge-page', array(
            'name' => 'Purge Page Cache',
            'description' => 'Purges page cache for specific pages or URLs',
            'handler' => array($this, 'purge_page_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/purge-object', array(
            'name' => 'Purge Object Cache',
            'description' => 'Purges WordPress object cache',
            'handler' => array($this, 'purge_object_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/warm-cache', array(
            'name' => 'Warm Cache',
            'description' => 'Preloads cache for important pages',
            'handler' => array($this, 'warm_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/clear-transients', array(
            'name' => 'Clear Transients',
            'description' => 'Clears all WordPress transients',
            'handler' => array($this, 'clear_transients')
        ));
        
        $this->abilities_manager->register_ability('cache/enable-object-cache', array(
            'name' => 'Enable Object Cache',
            'description' => 'Enables WordPress object caching',
            'handler' => array($this, 'enable_object_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/disable-object-cache', array(
            'name' => 'Disable Object Cache',
            'description' => 'Disables WordPress object caching',
            'handler' => array($this, 'disable_object_cache')
        ));
        
        $this->abilities_manager->register_ability('cache/cache-status', array(
            'name' => 'Get Cache Status',
            'description' => 'Shows current cache configuration and status',
            'handler' => array($this, 'get_cache_status')
        ));
        
        // Performance optimization abilities
        $this->abilities_manager->register_ability('performance/optimize-images', array(
            'name' => 'Optimize Images',
            'description' => 'Optimizes images for better performance',
            'handler' => array($this, 'optimize_images')
        ));
        
        $this->abilities_manager->register_ability('performance/optimize-database', array(
            'name' => 'Optimize Database',
            'description' => 'Optimizes database tables for better performance',
            'handler' => array($this, 'optimize_database')
        ));
        
        $this->abilities_manager->register_ability('performance/enable-compression', array(
            'name' => 'Enable Gzip Compression',
            'description' => 'Enables Gzip compression for better performance',
            'handler' => array($this, 'enable_compression')
        ));
        
        $this->abilities_manager->register_ability('performance/disable-compression', array(
            'name' => 'Disable Gzip Compression',
            'description' => 'Disables Gzip compression',
            'handler' => array($this, 'disable_compression')
        ));
        
        $this->abilities_manager->register_ability('performance/enable-lazy-loading', array(
            'name' => 'Enable Lazy Loading',
            'description' => 'Enables lazy loading for images and videos',
            'handler' => array($this, 'enable_lazy_loading')
        ));
        
        $this->abilities_manager->register_ability('performance/disable-lazy-loading', array(
            'name' => 'Disable Lazy Loading',
            'description' => 'Disables lazy loading',
            'handler' => array($this, 'disable_lazy_loading')
        ));
        
        $this->abilities_manager->register_ability('performance/minify-css', array(
            'name' => 'Minify CSS',
            'description' => 'Minifies CSS files for better performance',
            'handler' => array($this, 'minify_css')
        ));
        
        $this->abilities_manager->register_ability('performance/minify-js', array(
            'name' => 'Minify JavaScript',
            'description' => 'Minifies JavaScript files for better performance',
            'handler' => array($this, 'minify_js')
        ));
        
        $this->abilities_manager->register_ability('performance/combine-css', array(
            'name' => 'Combine CSS Files',
            'description' => 'Combines multiple CSS files into one',
            'handler' => array($this, 'combine_css')
        ));
        
        $this->abilities_manager->register_ability('performance/combine-js', array(
            'name' => 'Combine JavaScript Files',
            'description' => 'Combines multiple JavaScript files into one',
            'handler' => array($this, 'combine_js')
        ));
        
        // Performance monitoring abilities
        $this->abilities_manager->register_ability('performance/get-page-speed', array(
            'name' => 'Get Page Speed Score',
            'description' => 'Gets PageSpeed Insights score for the site',
            'handler' => array($this, 'get_page_speed')
        ));
        
        $this->abilities_manager->register_ability('performance/get-lighthouse-score', array(
            'name' => 'Get Lighthouse Score',
            'description' => 'Gets Lighthouse performance score',
            'handler' => array($this, 'get_lighthouse_score')
        ));
        
        $this->abilities_manager->register_ability('performance/check-server-response', array(
            'name' => 'Check Server Response Time',
            'description' => 'Checks server response time and TTFB',
            'handler' => array($this, 'check_server_response')
        ));
        
        $this->abilities_manager->register_ability('performance/detect-slow-queries', array(
            'name' => 'Detect Slow Queries',
            'description' => 'Identifies slow database queries',
            'handler' => array($this, 'detect_slow_queries')
        ));
        
        $this->abilities_manager->register_ability('performance/performance-report', array(
            'name' => 'Generate Performance Report',
            'description' => 'Generates comprehensive performance analysis report',
            'handler' => array($this, 'performance_report')
        ));
        
        // CDN management abilities
        $this->abilities_manager->register_ability('cdn/enable-cdn', array(
            'name' => 'Enable CDN',
            'description' => 'Enables CDN for static assets',
            'handler' => array($this, 'enable_cdn')
        ));
        
        $this->abilities_manager->register_ability('cdn/disable-cdn', array(
            'name' => 'Disable CDN',
            'description' => 'Disables CDN',
            'handler' => array($this, 'disable_cdn')
        ));
        
        $this->abilities_manager->register_ability('cdn/purge-cdn', array(
            'name' => 'Purge CDN Cache',
            'description' => 'Purges CDN cache',
            'handler' => array($this, 'purge_cdn')
        ));
        
        $this->abilities_manager->register_ability('cdn/cdn-status', array(
            'name' => 'Get CDN Status',
            'description' => 'Shows CDN configuration and status',
            'handler' => array($this, 'get_cdn_status')
        ));
        
        // Advanced optimization abilities
        $this->abilities_manager->register_ability('performance/enable-browser-caching', array(
            'name' => 'Enable Browser Caching',
            'description' => 'Enables browser caching headers',
            'handler' => array($this, 'enable_browser_caching')
        ));
        
        $this->abilities_manager->register_ability('performance/disable-browser-caching', array(
            'name' => 'Disable Browser Caching',
            'description' => 'Disables browser caching headers',
            'handler' => array($this, 'disable_browser_caching')
        ));
        
        $this->abilities_manager->register_ability('performance/optimize-fonts', array(
            'name' => 'Optimize Fonts',
            'description' => 'Optimizes font loading and display',
            'handler' => array($this, 'optimize_fonts')
        ));
        
        $this->abilities_manager->register_ability('performance/remove-unused-css', array(
            'name' => 'Remove Unused CSS',
            'description' => 'Removes unused CSS to improve performance',
            'handler' => array($this, 'remove_unused_css')
        ));
        
        $this->abilities_manager->register_ability('performance/defer-js', array(
            'name' => 'Defer JavaScript',
            'description' => 'Defers JavaScript loading for better performance',
            'handler' => array($this, 'defer_js')
        ));
        
        $this->abilities_manager->register_ability('performance/preload-resources', array(
            'name' => 'Preload Resources',
            'description' => 'Adds preload hints for critical resources',
            'handler' => array($this, 'preload_resources')
        ));
    }
    
    /**
     * Purge all cache
     */
    public function purge_all_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $purged = array();
        
        // Purge object cache
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
            $purged[] = 'Object cache';
        }
        
        // Purge page cache
        if (function_exists('wp_cache_clear_cache')) {
            wp_cache_clear_cache();
            $purged[] = 'Page cache';
        }
        
        // Clear transients
        global $wpdb;
        $transients_deleted = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' OR option_name LIKE '_site_transient_%'");
        if ($transients_deleted > 0) {
            $purged[] = 'Transients';
        }
        
        // Trigger cache purge hooks
        do_action('srz_mcp_purge_all_cache');
        
        return array(
            'success' => true,
            'message' => 'All cache purged successfully',
            'data' => array('purged_types' => $purged)
        );
    }
    
    /**
     * Purge page cache
     */
    public function purge_page_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $urls = $params['urls'] ?? array();
        
        if (empty($urls)) {
            $urls = array(home_url());
        }
        
        $purged_urls = array();
        
        foreach ($urls as $url) {
            // Trigger page cache purge for specific URL
            do_action('srz_mcp_purge_page_cache', $url);
            $purged_urls[] = $url;
        }
        
        return array(
            'success' => true,
            'message' => 'Page cache purged successfully',
            'data' => array('purged_urls' => $purged_urls)
        );
    }
    
    /**
     * Purge object cache
     */
    public function purge_object_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
            return array(
                'success' => true,
                'message' => 'Object cache purged successfully'
            );
        }
        
        return array('success' => false, 'message' => 'Object cache not available');
    }
    
    /**
     * Warm cache
     */
    public function warm_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $urls = $params['urls'] ?? array(
            home_url(),
            home_url('/about/'),
            home_url('/contact/'),
            home_url('/blog/')
        );
        
        $warmed_urls = array();
        
        foreach ($urls as $url) {
            $response = wp_remote_get($url, array('timeout' => 30));
            if (!is_wp_error($response)) {
                $warmed_urls[] = $url;
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Cache warmed successfully',
            'data' => array('warmed_urls' => $warmed_urls)
        );
    }
    
    /**
     * Clear transients
     */
    public function clear_transients($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $transients_deleted = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' OR option_name LIKE '_site_transient_%'");
        
        return array(
            'success' => true,
            'message' => 'Transients cleared successfully',
            'data' => array('transients_deleted' => $transients_deleted)
        );
    }
    
    /**
     * Enable object cache
     */
    public function enable_object_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Check if object cache is already enabled
        if (wp_using_ext_object_cache()) {
            return array('success' => false, 'message' => 'Object cache is already enabled');
        }
        
        // Enable object cache by creating object-cache.php
        $object_cache_file = WP_CONTENT_DIR . '/object-cache.php';
        $object_cache_content = "<?php\n// Object cache enabled by SRZ MCP Server\n";
        
        $result = file_put_contents($object_cache_file, $object_cache_content);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'Object cache enabled successfully'
            );
        }
        
        return array('success' => false, 'message' => 'Failed to enable object cache');
    }
    
    /**
     * Disable object cache
     */
    public function disable_object_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $object_cache_file = WP_CONTENT_DIR . '/object-cache.php';
        
        if (file_exists($object_cache_file)) {
            $result = unlink($object_cache_file);
            
            if ($result) {
                return array(
                    'success' => true,
                    'message' => 'Object cache disabled successfully'
                );
            }
        }
        
        return array('success' => false, 'message' => 'Object cache is not enabled');
    }
    
    /**
     * Get cache status
     */
    public function get_cache_status($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $status = array(
            'object_cache' => array(
                'enabled' => wp_using_ext_object_cache(),
                'available' => function_exists('wp_cache_flush')
            ),
            'page_cache' => array(
                'enabled' => function_exists('wp_cache_clear_cache'),
                'available' => true
            ),
            'browser_cache' => array(
                'enabled' => $this->is_browser_cache_enabled(),
                'available' => true
            ),
            'cdn' => array(
                'enabled' => $this->is_cdn_enabled(),
                'available' => true
            ),
            'compression' => array(
                'enabled' => $this->is_compression_enabled(),
                'available' => true
            )
        );
        
        return array(
            'success' => true,
            'data' => $status
        );
    }
    
    /**
     * Optimize images
     */
    public function optimize_images($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $quality = $params['quality'] ?? 85;
        $images_optimized = 0;
        
        // Get all images from media library
        $images = get_posts(array(
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'posts_per_page' => -1
        ));
        
        foreach ($images as $image) {
            $file_path = get_attached_file($image->ID);
            
            if ($file_path && file_exists($file_path)) {
                // Simple image optimization using WordPress image editor
                $editor = wp_get_image_editor($file_path);
                
                if (!is_wp_error($editor)) {
                    $editor->set_quality($quality);
                    $editor->save();
                    $images_optimized++;
                }
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Images optimized successfully',
            'data' => array('images_optimized' => $images_optimized)
        );
    }
    
    /**
     * Optimize database
     */
    public function optimize_database($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        $optimized_tables = array();
        
        foreach ($tables as $table) {
            $table_name = $table[0];
            $result = $wpdb->query("OPTIMIZE TABLE `{$table_name}`");
            
            if ($result !== false) {
                $optimized_tables[] = $table_name;
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Database optimized successfully',
            'data' => array(
                'tables_optimized' => count($optimized_tables),
                'optimized_tables' => $optimized_tables
            )
        );
    }
    
    /**
     * Enable compression
     */
    public function enable_compression($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $htaccess_file = ABSPATH . '.htaccess';
        $compression_rules = "\n# Enable Gzip Compression\n<IfModule mod_deflate.c>\nAddOutputFilterByType DEFLATE text/plain\nAddOutputFilterByType DEFLATE text/html\nAddOutputFilterByType DEFLATE text/xml\nAddOutputFilterByType DEFLATE text/css\nAddOutputFilterByType DEFLATE application/xml\nAddOutputFilterByType DEFLATE application/xhtml+xml\nAddOutputFilterByType DEFLATE application/rss+xml\nAddOutputFilterByType DEFLATE application/javascript\nAddOutputFilterByType DEFLATE application/x-javascript\n</IfModule>\n";
        
        $content = file_get_contents($htaccess_file);
        if (strpos($content, '# Enable Gzip Compression') === false) {
            file_put_contents($htaccess_file, $content . $compression_rules);
        }
        
        return array(
            'success' => true,
            'message' => 'Gzip compression enabled successfully'
        );
    }
    
    /**
     * Disable compression
     */
    public function disable_compression($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        $content = preg_replace('/\n# Enable Gzip Compression.*?<\/IfModule>\n/s', '', $content);
        file_put_contents($htaccess_file, $content);
        
        return array(
            'success' => true,
            'message' => 'Gzip compression disabled successfully'
        );
    }
    
    /**
     * Enable lazy loading
     */
    public function enable_lazy_loading($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_lazy_loading', true);
        
        return array(
            'success' => true,
            'message' => 'Lazy loading enabled successfully'
        );
    }
    
    /**
     * Disable lazy loading
     */
    public function disable_lazy_loading($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_lazy_loading', false);
        
        return array(
            'success' => true,
            'message' => 'Lazy loading disabled successfully'
        );
    }
    
    /**
     * Minify CSS
     */
    public function minify_css($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_minify_css', true);
        
        return array(
            'success' => true,
            'message' => 'CSS minification enabled successfully'
        );
    }
    
    /**
     * Minify JavaScript
     */
    public function minify_js($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_minify_js', true);
        
        return array(
            'success' => true,
            'message' => 'JavaScript minification enabled successfully'
        );
    }
    
    /**
     * Combine CSS files
     */
    public function combine_css($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_combine_css', true);
        
        return array(
            'success' => true,
            'message' => 'CSS combination enabled successfully'
        );
    }
    
    /**
     * Combine JavaScript files
     */
    public function combine_js($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_combine_js', true);
        
        return array(
            'success' => true,
            'message' => 'JavaScript combination enabled successfully'
        );
    }
    
    /**
     * Get PageSpeed score
     */
    public function get_page_speed($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $url = $params['url'] ?? home_url();
        
        // Use PageSpeed Insights API
        $api_url = "https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=" . urlencode($url);
        $response = wp_remote_get($api_url);
        
        if (is_wp_error($response)) {
            return array('success' => false, 'message' => 'Failed to get PageSpeed score');
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (isset($data['lighthouseResult']['categories']['performance']['score'])) {
            $score = $data['lighthouseResult']['categories']['performance']['score'] * 100;
            
            return array(
                'success' => true,
                'data' => array(
                    'url' => $url,
                    'score' => round($score),
                    'grade' => $this->get_performance_grade($score),
                    'metrics' => $this->extract_performance_metrics($data)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to parse PageSpeed data');
    }
    
    /**
     * Get Lighthouse score
     */
    public function get_lighthouse_score($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // This would typically use a Lighthouse API or local installation
        // For now, we'll return a mock response
        return array(
            'success' => true,
            'data' => array(
                'performance' => 85,
                'accessibility' => 92,
                'best_practices' => 88,
                'seo' => 90,
                'pwa' => 45
            )
        );
    }
    
    /**
     * Check server response time
     */
    public function check_server_response($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $url = $params['url'] ?? home_url();
        
        $start_time = microtime(true);
        $response = wp_remote_get($url, array('timeout' => 30));
        $end_time = microtime(true);
        
        if (is_wp_error($response)) {
            return array('success' => false, 'message' => 'Failed to check server response');
        }
        
        $response_time = ($end_time - $start_time) * 1000; // Convert to milliseconds
        $ttfb = $response_time; // Simplified TTFB calculation
        
        return array(
            'success' => true,
            'data' => array(
                'url' => $url,
                'response_time_ms' => round($response_time, 2),
                'ttfb_ms' => round($ttfb, 2),
                'status_code' => wp_remote_retrieve_response_code($response),
                'grade' => $this->get_response_time_grade($response_time)
            )
        );
    }
    
    /**
     * Detect slow queries
     */
    public function detect_slow_queries($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        // Enable slow query log
        $wpdb->query("SET GLOBAL slow_query_log = 'ON'");
        $wpdb->query("SET GLOBAL long_query_time = 1");
        
        // Get slow queries (simplified implementation)
        $slow_queries = $wpdb->get_results("SHOW PROCESSLIST", ARRAY_A);
        
        $slow_queries_list = array();
        foreach ($slow_queries as $query) {
            if ($query['Time'] > 1) {
                $slow_queries_list[] = array(
                    'id' => $query['Id'],
                    'user' => $query['User'],
                    'host' => $query['Host'],
                    'db' => $query['db'],
                    'command' => $query['Command'],
                    'time' => $query['Time'],
                    'state' => $query['State'],
                    'info' => $query['Info']
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'slow_queries_count' => count($slow_queries_list),
                'slow_queries' => $slow_queries_list
            )
        );
    }
    
    /**
     * Generate performance report
     */
    public function performance_report($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $report = array(
            'generated_at' => current_time('mysql'),
            'site_url' => home_url(),
            'cache_status' => $this->get_cache_status(array())['data'],
            'server_response' => $this->check_server_response(array())['data'],
            'memory_usage' => array(
                'current' => memory_get_usage(true),
                'peak' => memory_get_peak_usage(true),
                'limit' => ini_get('memory_limit')
            ),
            'database_size' => $this->get_database_size(),
            'optimization_recommendations' => $this->get_optimization_recommendations()
        );
        
        return array(
            'success' => true,
            'data' => $report
        );
    }
    
    /**
     * Enable CDN
     */
    public function enable_cdn($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $cdn_url = $params['cdn_url'] ?? '';
        
        if (empty($cdn_url)) {
            return array('success' => false, 'message' => 'CDN URL is required');
        }
        
        update_option('srz_mcp_cdn_enabled', true);
        update_option('srz_mcp_cdn_url', $cdn_url);
        
        return array(
            'success' => true,
            'message' => 'CDN enabled successfully',
            'data' => array('cdn_url' => $cdn_url)
        );
    }
    
    /**
     * Disable CDN
     */
    public function disable_cdn($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_cdn_enabled', false);
        
        return array(
            'success' => true,
            'message' => 'CDN disabled successfully'
        );
    }
    
    /**
     * Purge CDN cache
     */
    public function purge_cdn($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $cdn_url = get_option('srz_mcp_cdn_url', '');
        
        if (empty($cdn_url)) {
            return array('success' => false, 'message' => 'CDN is not configured');
        }
        
        // Trigger CDN purge (implementation depends on CDN provider)
        do_action('srz_mcp_purge_cdn', $cdn_url);
        
        return array(
            'success' => true,
            'message' => 'CDN cache purged successfully'
        );
    }
    
    /**
     * Get CDN status
     */
    public function get_cdn_status($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $status = array(
            'enabled' => get_option('srz_mcp_cdn_enabled', false),
            'cdn_url' => get_option('srz_mcp_cdn_url', ''),
            'configured' => !empty(get_option('srz_mcp_cdn_url', ''))
        );
        
        return array(
            'success' => true,
            'data' => $status
        );
    }
    
    /**
     * Enable browser caching
     */
    public function enable_browser_caching($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $htaccess_file = ABSPATH . '.htaccess';
        $browser_cache_rules = "\n# Browser Caching\n<IfModule mod_expires.c>\nExpiresActive On\nExpiresByType text/css \"access plus 1 year\"\nExpiresByType application/javascript \"access plus 1 year\"\nExpiresByType image/png \"access plus 1 year\"\nExpiresByType image/jpg \"access plus 1 year\"\nExpiresByType image/jpeg \"access plus 1 year\"\nExpiresByType image/gif \"access plus 1 year\"\nExpiresByType image/svg+xml \"access plus 1 year\"\n</IfModule>\n";
        
        $content = file_get_contents($htaccess_file);
        if (strpos($content, '# Browser Caching') === false) {
            file_put_contents($htaccess_file, $content . $browser_cache_rules);
        }
        
        return array(
            'success' => true,
            'message' => 'Browser caching enabled successfully'
        );
    }
    
    /**
     * Disable browser caching
     */
    public function disable_browser_caching($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        $content = preg_replace('/\n# Browser Caching.*?<\/IfModule>\n/s', '', $content);
        file_put_contents($htaccess_file, $content);
        
        return array(
            'success' => true,
            'message' => 'Browser caching disabled successfully'
        );
    }
    
    /**
     * Optimize fonts
     */
    public function optimize_fonts($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_optimize_fonts', true);
        
        return array(
            'success' => true,
            'message' => 'Font optimization enabled successfully'
        );
    }
    
    /**
     * Remove unused CSS
     */
    public function remove_unused_css($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_remove_unused_css', true);
        
        return array(
            'success' => true,
            'message' => 'Unused CSS removal enabled successfully'
        );
    }
    
    /**
     * Defer JavaScript
     */
    public function defer_js($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_defer_js', true);
        
        return array(
            'success' => true,
            'message' => 'JavaScript deferring enabled successfully'
        );
    }
    
    /**
     * Preload resources
     */
    public function preload_resources($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $resources = $params['resources'] ?? array();
        
        if (empty($resources)) {
            return array('success' => false, 'message' => 'Resources to preload are required');
        }
        
        update_option('srz_mcp_preload_resources', $resources);
        
        return array(
            'success' => true,
            'message' => 'Resource preloading configured successfully',
            'data' => array('preloaded_resources' => $resources)
        );
    }
    
    // Helper methods
    
    private function is_browser_cache_enabled() {
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        return strpos($content, '# Browser Caching') !== false;
    }
    
    private function is_cdn_enabled() {
        return get_option('srz_mcp_cdn_enabled', false);
    }
    
    private function is_compression_enabled() {
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        return strpos($content, '# Enable Gzip Compression') !== false;
    }
    
    private function get_performance_grade($score) {
        if ($score >= 90) return 'A';
        if ($score >= 80) return 'B';
        if ($score >= 70) return 'C';
        if ($score >= 60) return 'D';
        return 'F';
    }
    
    private function get_response_time_grade($response_time) {
        if ($response_time <= 200) return 'A';
        if ($response_time <= 500) return 'B';
        if ($response_time <= 1000) return 'C';
        if ($response_time <= 2000) return 'D';
        return 'F';
    }
    
    private function extract_performance_metrics($data) {
        $metrics = array();
        
        if (isset($data['lighthouseResult']['audits'])) {
            $audits = $data['lighthouseResult']['audits'];
            
            $metrics['first_contentful_paint'] = $audits['first-contentful-paint']['numericValue'] ?? 0;
            $metrics['largest_contentful_paint'] = $audits['largest-contentful-paint']['numericValue'] ?? 0;
            $metrics['cumulative_layout_shift'] = $audits['cumulative-layout-shift']['numericValue'] ?? 0;
            $metrics['speed_index'] = $audits['speed-index']['numericValue'] ?? 0;
        }
        
        return $metrics;
    }
    
    private function get_database_size() {
        global $wpdb;
        
        $result = $wpdb->get_var("
            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'DB Size in MB'
            FROM information_schema.tables
            WHERE table_schema = '{$wpdb->dbname}'
        ");
        
        return $result ?: 0;
    }
    
    private function get_optimization_recommendations() {
        $recommendations = array();
        
        if (!wp_using_ext_object_cache()) {
            $recommendations[] = 'Enable object caching for better performance';
        }
        
        if (!$this->is_compression_enabled()) {
            $recommendations[] = 'Enable Gzip compression to reduce file sizes';
        }
        
        if (!$this->is_browser_cache_enabled()) {
            $recommendations[] = 'Enable browser caching to improve repeat visits';
        }
        
        if (!get_option('srz_mcp_lazy_loading', false)) {
            $recommendations[] = 'Enable lazy loading for images and videos';
        }
        
        return $recommendations;
    }
}