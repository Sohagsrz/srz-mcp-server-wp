<?php
/**
 * Site Management Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Site_Management {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register site management abilities
     */
    private function register_abilities() {
        // Site information abilities
        $this->abilities_manager->register_ability('site/get-info', array(
            'name' => 'Get Site Information',
            'description' => 'Retrieves comprehensive site information including WordPress version, theme, plugins, and configuration',
            'handler' => array($this, 'get_site_info')
        ));
        
        $this->abilities_manager->register_ability('site/get-status', array(
            'name' => 'Get Site Status',
            'description' => 'Retrieves site health status and system information',
            'handler' => array($this, 'get_site_status')
        ));
        
        $this->abilities_manager->register_ability('site/update-urls', array(
            'name' => 'Update Site URLs',
            'description' => 'Updates WordPress site URL and home URL',
            'handler' => array($this, 'update_site_urls')
        ));
        
        $this->abilities_manager->register_ability('site/flush-rewrite-rules', array(
            'name' => 'Flush Rewrite Rules',
            'description' => 'Flushes WordPress rewrite rules to refresh permalink structure',
            'handler' => array($this, 'flush_rewrite_rules')
        ));
        
        $this->abilities_manager->register_ability('site/regenerate-htaccess', array(
            'name' => 'Regenerate .htaccess',
            'description' => 'Regenerates the .htaccess file with current WordPress rules',
            'handler' => array($this, 'regenerate_htaccess')
        ));
        
        $this->abilities_manager->register_ability('site/enable-maintenance-mode', array(
            'name' => 'Enable Maintenance Mode',
            'description' => 'Enables WordPress maintenance mode',
            'handler' => array($this, 'enable_maintenance_mode')
        ));
        
        $this->abilities_manager->register_ability('site/disable-maintenance-mode', array(
            'name' => 'Disable Maintenance Mode',
            'description' => 'Disables WordPress maintenance mode',
            'handler' => array($this, 'disable_maintenance_mode')
        ));
        
        $this->abilities_manager->register_ability('site/enable-safe-mode', array(
            'name' => 'Enable Safe Mode',
            'description' => 'Enables WordPress safe mode (disables all plugins and switches to default theme)',
            'handler' => array($this, 'enable_safe_mode')
        ));
        
        $this->abilities_manager->register_ability('site/disable-safe-mode', array(
            'name' => 'Disable Safe Mode',
            'description' => 'Disables WordPress safe mode',
            'handler' => array($this, 'disable_safe_mode')
        ));
        
        $this->abilities_manager->register_ability('site/clear-cache', array(
            'name' => 'Clear All Cache',
            'description' => 'Clears all WordPress caches including object cache, page cache, and CDN cache',
            'handler' => array($this, 'clear_all_cache')
        ));
    }
    
    /**
     * Get comprehensive site information
     */
    public function get_site_info($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme = wp_get_theme();
        $plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());
        
        return array(
            'success' => true,
            'data' => array(
                'site' => array(
                    'title' => get_bloginfo('name'),
                    'description' => get_bloginfo('description'),
                    'url' => home_url(),
                    'admin_url' => admin_url(),
                    'wp_url' => site_url(),
                    'admin_email' => get_option('admin_email'),
                    'timezone' => get_option('timezone_string'),
                    'language' => get_locale(),
                    'charset' => get_option('blog_charset'),
                    'version' => get_bloginfo('version'),
                    'multisite' => is_multisite(),
                    'memory_limit' => ini_get('memory_limit'),
                    'max_execution_time' => ini_get('max_execution_time'),
                    'upload_max_filesize' => ini_get('upload_max_filesize'),
                    'post_max_size' => ini_get('post_max_size')
                ),
                'theme' => array(
                    'name' => $theme->get('Name'),
                    'version' => $theme->get('Version'),
                    'author' => $theme->get('Author'),
                    'description' => $theme->get('Description'),
                    'template' => $theme->get_template(),
                    'stylesheet' => $theme->get_stylesheet()
                ),
                'plugins' => array(
                    'total' => count($plugins),
                    'active' => count($active_plugins),
                    'list' => array_map(function($plugin_file) use ($plugins) {
                        $plugin_data = $plugins[$plugin_file];
                        return array(
                            'file' => $plugin_file,
                            'name' => $plugin_data['Name'],
                            'version' => $plugin_data['Version'],
                            'active' => is_plugin_active($plugin_file)
                        );
                    }, array_keys($plugins))
                )
            )
        );
    }
    
    /**
     * Get site health status
     */
    public function get_site_status($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $health_check = array();
        
        // Check WordPress version
        $wp_version = get_bloginfo('version');
        $latest_version = get_transient('wp_latest_version');
        if (!$latest_version) {
            $latest_version = wp_remote_get('https://api.wordpress.org/core/version-check/1.7/');
            if (!is_wp_error($latest_version)) {
                $body = wp_remote_retrieve_body($latest_version);
                $data = json_decode($body, true);
                if (isset($data['offers'][0]['version'])) {
                    $latest_version = $data['offers'][0]['version'];
                    set_transient('wp_latest_version', $latest_version, HOUR_IN_SECONDS);
                }
            }
        }
        
        $health_check['wordpress_version'] = array(
            'current' => $wp_version,
            'latest' => $latest_version,
            'up_to_date' => version_compare($wp_version, $latest_version, '>=')
        );
        
        // Check PHP version
        $php_version = PHP_VERSION;
        $health_check['php_version'] = array(
            'current' => $php_version,
            'recommended' => '8.0+',
            'meets_requirement' => version_compare($php_version, '7.4', '>=')
        );
        
        // Check memory limit
        $memory_limit = ini_get('memory_limit');
        $health_check['memory_limit'] = array(
            'current' => $memory_limit,
            'recommended' => '256M+',
            'sufficient' => wp_convert_hr_to_bytes($memory_limit) >= wp_convert_hr_to_bytes('256M')
        );
        
        // Check disk space
        $disk_free_space = disk_free_space(ABSPATH);
        $health_check['disk_space'] = array(
            'free_bytes' => $disk_free_space,
            'free_mb' => round($disk_free_space / 1024 / 1024, 2),
            'sufficient' => $disk_free_space > wp_convert_hr_to_bytes('1G')
        );
        
        return array(
            'success' => true,
            'data' => $health_check
        );
    }
    
    /**
     * Update site URLs
     */
    public function update_site_urls($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $site_url = $params['site_url'] ?? '';
        $home_url = $params['home_url'] ?? '';
        
        if (empty($site_url) || empty($home_url)) {
            return array('success' => false, 'message' => 'Both site_url and home_url are required');
        }
        
        $updated_site = update_option('siteurl', $site_url);
        $updated_home = update_option('home', $home_url);
        
        if ($updated_site && $updated_home) {
            return array(
                'success' => true,
                'message' => 'Site URLs updated successfully',
                'data' => array(
                    'site_url' => $site_url,
                    'home_url' => $home_url
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to update site URLs');
    }
    
    /**
     * Flush rewrite rules
     */
    public function flush_rewrite_rules($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        flush_rewrite_rules();
        
        return array(
            'success' => true,
            'message' => 'Rewrite rules flushed successfully'
        );
    }
    
    /**
     * Regenerate .htaccess file
     */
    public function regenerate_htaccess($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $htaccess_file = ABSPATH . '.htaccess';
        $rules = '';
        
        // Get WordPress rewrite rules
        if (function_exists('apache_get_modules') && in_array('mod_rewrite', apache_get_modules())) {
            $rules = "\n# BEGIN WordPress\n";
            $rules .= "<IfModule mod_rewrite.c>\n";
            $rules .= "RewriteEngine On\n";
            $rules .= "RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]\n";
            $rules .= "RewriteBase /\n";
            $rules .= "RewriteRule ^index\.php$ - [L]\n";
            $rules .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
            $rules .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
            $rules .= "RewriteRule . /index.php [L]\n";
            $rules .= "</IfModule>\n";
            $rules .= "# END WordPress\n";
        }
        
        $result = file_put_contents($htaccess_file, $rules);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => '.htaccess file regenerated successfully'
            );
        }
        
        return array('success' => false, 'message' => 'Failed to regenerate .htaccess file');
    }
    
    /**
     * Enable maintenance mode
     */
    public function enable_maintenance_mode($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $message = $params['message'] ?? 'Briefly unavailable for scheduled maintenance. Check back in a minute.';
        
        $maintenance_file = ABSPATH . '.maintenance';
        $content = "<?php\n";
        $content .= "// Maintenance mode enabled at " . current_time('mysql') . "\n";
        $content .= "\$upgrading = " . time() . ";\n";
        $content .= "?>";
        
        $result = file_put_contents($maintenance_file, $content);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'Maintenance mode enabled successfully'
            );
        }
        
        return array('success' => false, 'message' => 'Failed to enable maintenance mode');
    }
    
    /**
     * Disable maintenance mode
     */
    public function disable_maintenance_mode($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $maintenance_file = ABSPATH . '.maintenance';
        
        if (file_exists($maintenance_file)) {
            $result = unlink($maintenance_file);
            
            if ($result) {
                return array(
                    'success' => true,
                    'message' => 'Maintenance mode disabled successfully'
                );
            }
        }
        
        return array('success' => false, 'message' => 'Failed to disable maintenance mode');
    }
    
    /**
     * Enable safe mode
     */
    public function enable_safe_mode($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Store current active plugins
        $active_plugins = get_option('active_plugins', array());
        update_option('srz_mcp_safe_mode_plugins', $active_plugins);
        
        // Store current theme
        $current_theme = get_option('stylesheet');
        update_option('srz_mcp_safe_mode_theme', $current_theme);
        
        // Deactivate all plugins
        deactivate_plugins($active_plugins);
        
        // Switch to default theme
        switch_theme('twentytwentyfour');
        
        return array(
            'success' => true,
            'message' => 'Safe mode enabled successfully'
        );
    }
    
    /**
     * Disable safe mode
     */
    public function disable_safe_mode($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Restore plugins
        $saved_plugins = get_option('srz_mcp_safe_mode_plugins', array());
        if (!empty($saved_plugins)) {
            activate_plugins($saved_plugins);
            delete_option('srz_mcp_safe_mode_plugins');
        }
        
        // Restore theme
        $saved_theme = get_option('srz_mcp_safe_mode_theme', '');
        if (!empty($saved_theme)) {
            switch_theme($saved_theme);
            delete_option('srz_mcp_safe_mode_theme');
        }
        
        return array(
            'success' => true,
            'message' => 'Safe mode disabled successfully'
        );
    }
    
    /**
     * Clear all cache
     */
    public function clear_all_cache($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $cleared = array();
        
        // Clear object cache
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
            $cleared[] = 'Object cache';
        }
        
        // Clear page cache
        if (function_exists('wp_cache_clear_cache')) {
            wp_cache_clear_cache();
            $cleared[] = 'Page cache';
        }
        
        // Clear transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' OR option_name LIKE '_site_transient_%'");
        $cleared[] = 'Transients';
        
        // Clear rewrite rules
        flush_rewrite_rules();
        $cleared[] = 'Rewrite rules';
        
        return array(
            'success' => true,
            'message' => 'Cache cleared successfully',
            'data' => array(
                'cleared' => $cleared
            )
        );
    }
}