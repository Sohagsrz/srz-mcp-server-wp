<?php
/**
 * WordPress Management Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class WordPress_Management {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register WordPress management abilities
     */
    private function register_abilities() {
        // WordPress core management
        $this->abilities_manager->register_ability('wp/update-core', array(
            'name' => 'Update WordPress Core',
            'description' => 'Updates WordPress core to the latest version',
            'handler' => array($this, 'update_core')
        ));
        
        $this->abilities_manager->register_ability('wp/downgrade-core', array(
            'name' => 'Downgrade WordPress Core',
            'description' => 'Downgrades WordPress core to a specific version',
            'handler' => array($this, 'downgrade_core')
        ));
        
        $this->abilities_manager->register_ability('wp/check-core-updates', array(
            'name' => 'Check WordPress Core Updates',
            'description' => 'Checks for available WordPress core updates',
            'handler' => array($this, 'check_core_updates')
        ));
        
        $this->abilities_manager->register_ability('wp/reinstall-core', array(
            'name' => 'Reinstall WordPress Core',
            'description' => 'Reinstalls WordPress core files without affecting content',
            'handler' => array($this, 'reinstall_core')
        ));
        
        // WordPress configuration management
        $this->abilities_manager->register_ability('wp/edit-wp-config', array(
            'name' => 'Edit wp-config.php',
            'description' => 'Safely edit wp-config.php constants and settings',
            'handler' => array($this, 'edit_wp_config')
        ));
        
        $this->abilities_manager->register_ability('wp/backup-wp-config', array(
            'name' => 'Backup wp-config.php',
            'description' => 'Creates a backup of wp-config.php before making changes',
            'handler' => array($this, 'backup_wp_config')
        ));
        
        $this->abilities_manager->register_ability('wp/restore-wp-config', array(
            'name' => 'Restore wp-config.php',
            'description' => 'Restores wp-config.php from a backup',
            'handler' => array($this, 'restore_wp_config')
        ));
        
        $this->abilities_manager->register_ability('wp/add-constant', array(
            'name' => 'Add wp-config Constant',
            'description' => 'Adds a new constant to wp-config.php',
            'handler' => array($this, 'add_constant')
        ));
        
        $this->abilities_manager->register_ability('wp/update-constant', array(
            'name' => 'Update wp-config Constant',
            'description' => 'Updates an existing constant in wp-config.php',
            'handler' => array($this, 'update_constant')
        ));
        
        $this->abilities_manager->register_ability('wp/remove-constant', array(
            'name' => 'Remove wp-config Constant',
            'description' => 'Removes a constant from wp-config.php',
            'handler' => array($this, 'remove_constant')
        ));
        
        // WordPress settings management
        $this->abilities_manager->register_ability('wp/update-permalinks', array(
            'name' => 'Update Permalink Structure',
            'description' => 'Updates WordPress permalink structure',
            'handler' => array($this, 'update_permalinks')
        ));
        
        $this->abilities_manager->register_ability('wp/flush-rewrite-rules', array(
            'name' => 'Flush Rewrite Rules',
            'description' => 'Flushes WordPress rewrite rules',
            'handler' => array($this, 'flush_rewrite_rules')
        ));
        
        $this->abilities_manager->register_ability('wp/update-site-urls', array(
            'name' => 'Update Site URLs',
            'description' => 'Updates WordPress site URL and home URL',
            'handler' => array($this, 'update_site_urls')
        ));
        
        $this->abilities_manager->register_ability('wp/enable-debug', array(
            'name' => 'Enable Debug Mode',
            'description' => 'Enables WordPress debug mode',
            'handler' => array($this, 'enable_debug')
        ));
        
        $this->abilities_manager->register_ability('wp/disable-debug', array(
            'name' => 'Disable Debug Mode',
            'description' => 'Disables WordPress debug mode',
            'handler' => array($this, 'disable_debug')
        ));
        
        $this->abilities_manager->register_ability('wp/enable-maintenance-mode', array(
            'name' => 'Enable Maintenance Mode',
            'description' => 'Enables WordPress maintenance mode',
            'handler' => array($this, 'enable_maintenance_mode')
        ));
        
        $this->abilities_manager->register_ability('wp/disable-maintenance-mode', array(
            'name' => 'Disable Maintenance Mode',
            'description' => 'Disables WordPress maintenance mode',
            'handler' => array($this, 'disable_maintenance_mode')
        ));
        
        // WordPress cron management
        $this->abilities_manager->register_ability('wp/run-cron', array(
            'name' => 'Run WordPress Cron',
            'description' => 'Manually triggers WordPress cron jobs',
            'handler' => array($this, 'run_cron')
        ));
        
        $this->abilities_manager->register_ability('wp/disable-wp-cron', array(
            'name' => 'Disable WP Cron',
            'description' => 'Disables WordPress internal cron system',
            'handler' => array($this, 'disable_wp_cron')
        ));
        
        $this->abilities_manager->register_ability('wp/enable-wp-cron', array(
            'name' => 'Enable WP Cron',
            'description' => 'Enables WordPress internal cron system',
            'handler' => array($this, 'enable_wp_cron')
        ));
        
        $this->abilities_manager->register_ability('wp/list-cron-jobs', array(
            'name' => 'List Cron Jobs',
            'description' => 'Lists all scheduled WordPress cron jobs',
            'handler' => array($this, 'list_cron_jobs')
        ));
        
        // WordPress user management
        $this->abilities_manager->register_ability('wp/reset-admin-password', array(
            'name' => 'Reset Admin Password',
            'description' => 'Resets administrator password',
            'handler' => array($this, 'reset_admin_password')
        ));
        
        $this->abilities_manager->register_ability('wp/create-emergency-admin', array(
            'name' => 'Create Emergency Admin',
            'description' => 'Creates an emergency administrator account',
            'handler' => array($this, 'create_emergency_admin')
        ));
        
        $this->abilities_manager->register_ability('wp/delete-emergency-admin', array(
            'name' => 'Delete Emergency Admin',
            'description' => 'Deletes emergency administrator account',
            'handler' => array($this, 'delete_emergency_admin')
        ));
        
        // WordPress optimization
        $this->abilities_manager->register_ability('wp/optimize-database', array(
            'name' => 'Optimize Database',
            'description' => 'Optimizes WordPress database tables',
            'handler' => array($this, 'optimize_database')
        ));
        
        $this->abilities_manager->register_ability('wp/cleanup-revisions', array(
            'name' => 'Cleanup Post Revisions',
            'description' => 'Removes old post revisions to save database space',
            'handler' => array($this, 'cleanup_revisions')
        ));
        
        $this->abilities_manager->register_ability('wp/cleanup-transients', array(
            'name' => 'Cleanup Transients',
            'description' => 'Removes expired transients from database',
            'handler' => array($this, 'cleanup_transients')
        ));
        
        $this->abilities_manager->register_ability('wp/cleanup-spam', array(
            'name' => 'Cleanup Spam Comments',
            'description' => 'Removes spam comments from database',
            'handler' => array($this, 'cleanup_spam')
        ));
        
        // WordPress information
        $this->abilities_manager->register_ability('wp/get-system-info', array(
            'name' => 'Get System Information',
            'description' => 'Retrieves comprehensive WordPress system information',
            'handler' => array($this, 'get_system_info')
        ));
        
        $this->abilities_manager->register_ability('wp/get-memory-usage', array(
            'name' => 'Get Memory Usage',
            'description' => 'Shows current memory usage and limits',
            'handler' => array($this, 'get_memory_usage')
        ));
        
        $this->abilities_manager->register_ability('wp/get-error-log', array(
            'name' => 'Get Error Log',
            'description' => 'Retrieves WordPress error log entries',
            'handler' => array($this, 'get_error_log')
        ));
    }
    
    /**
     * Update WordPress core
     */
    public function update_core($params) {
        if (!current_user_can('update_core')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        require_once ABSPATH . 'wp-admin/includes/update.php';
        
        // Check for updates
        wp_version_check();
        $core_updates = get_core_updates();
        
        if (empty($core_updates)) {
            return array('success' => false, 'message' => 'No core updates available');
        }
        
        $upgrader = new \Core_Upgrader();
        $result = $upgrader->upgrade($core_updates[0]);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'WordPress core updated successfully',
            'data' => array(
                'old_version' => get_bloginfo('version'),
                'new_version' => $core_updates[0]->version
            )
        );
    }
    
    /**
     * Downgrade WordPress core
     */
    public function downgrade_core($params) {
        if (!current_user_can('update_core')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $target_version = $params['version'] ?? '';
        
        if (empty($target_version)) {
            return array('success' => false, 'message' => 'Target version is required');
        }
        
        $current_version = get_bloginfo('version');
        
        if (version_compare($current_version, $target_version, '<=')) {
            return array('success' => false, 'message' => 'Target version must be lower than current version');
        }
        
        // Download specific WordPress version
        $download_url = "https://wordpress.org/wordpress-{$target_version}.zip";
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        $upgrader = new \Core_Upgrader();
        
        // This is a simplified implementation - in production, would need more safety checks
        return array(
            'success' => false,
            'message' => 'Core downgrade requires manual intervention for safety',
            'data' => array(
                'current_version' => $current_version,
                'target_version' => $target_version,
                'download_url' => $download_url
            )
        );
    }
    
    /**
     * Check WordPress core updates
     */
    public function check_core_updates($params) {
        if (!current_user_can('update_core')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        wp_version_check();
        $core_updates = get_core_updates();
        
        $updates_available = array();
        
        foreach ($core_updates as $update) {
            $updates_available[] = array(
                'version' => $update->version,
                'current' => $update->current,
                'download' => $update->download,
                'packages' => $update->packages,
                'response' => $update->response
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'current_version' => get_bloginfo('version'),
                'updates_available' => count($updates_available),
                'updates' => $updates_available
            )
        );
    }
    
    /**
     * Reinstall WordPress core
     */
    public function reinstall_core($params) {
        if (!current_user_can('update_core')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        
        $upgrader = new \Core_Upgrader();
        $result = $upgrader->upgrade(array(), array('reinstall' => true));
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'WordPress core reinstalled successfully'
        );
    }
    
    /**
     * Edit wp-config.php
     */
    public function edit_wp_config($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        
        if (!file_exists($wp_config_file)) {
            return array('success' => false, 'message' => 'wp-config.php not found');
        }
        
        $action = $params['action'] ?? 'read';
        $constant = $params['constant'] ?? '';
        $value = $params['value'] ?? '';
        
        switch ($action) {
            case 'read':
                $content = file_get_contents($wp_config_file);
                return array(
                    'success' => true,
                    'data' => array(
                        'content' => $content,
                        'file_size' => filesize($wp_config_file),
                        'last_modified' => date('Y-m-d H:i:s', filemtime($wp_config_file))
                    )
                );
                
            case 'add':
                if (empty($constant) || empty($value)) {
                    return array('success' => false, 'message' => 'Constant name and value are required');
                }
                return $this->add_constant($params);
                
            case 'update':
                if (empty($constant) || empty($value)) {
                    return array('success' => false, 'message' => 'Constant name and value are required');
                }
                return $this->update_constant($params);
                
            case 'remove':
                if (empty($constant)) {
                    return array('success' => false, 'message' => 'Constant name is required');
                }
                return $this->remove_constant($params);
                
            default:
                return array('success' => false, 'message' => 'Invalid action');
        }
    }
    
    /**
     * Backup wp-config.php
     */
    public function backup_wp_config($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        $backup_file = ABSPATH . 'wp-config-backup-' . date('Y-m-d-H-i-s') . '.php';
        
        if (!file_exists($wp_config_file)) {
            return array('success' => false, 'message' => 'wp-config.php not found');
        }
        
        $backup_created = copy($wp_config_file, $backup_file);
        
        if (!$backup_created) {
            return array('success' => false, 'message' => 'Failed to create backup');
        }
        
        return array(
            'success' => true,
            'message' => 'wp-config.php backed up successfully',
            'data' => array(
                'backup_file' => $backup_file,
                'backup_size' => filesize($backup_file),
                'created_at' => date('Y-m-d H:i:s')
            )
        );
    }
    
    /**
     * Restore wp-config.php
     */
    public function restore_wp_config($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $backup_file = $params['backup_file'] ?? '';
        
        if (empty($backup_file)) {
            return array('success' => false, 'message' => 'Backup file path is required');
        }
        
        if (!file_exists($backup_file)) {
            return array('success' => false, 'message' => 'Backup file not found');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        $restored = copy($backup_file, $wp_config_file);
        
        if (!$restored) {
            return array('success' => false, 'message' => 'Failed to restore wp-config.php');
        }
        
        return array(
            'success' => true,
            'message' => 'wp-config.php restored successfully',
            'data' => array(
                'restored_from' => $backup_file,
                'restored_at' => date('Y-m-d H:i:s')
            )
        );
    }
    
    /**
     * Add wp-config constant
     */
    public function add_constant($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $constant = $params['constant'] ?? '';
        $value = $params['value'] ?? '';
        
        if (empty($constant) || empty($value)) {
            return array('success' => false, 'message' => 'Constant name and value are required');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        // Check if constant already exists
        if (strpos($content, "define( '{$constant}'") !== false) {
            return array('success' => false, 'message' => 'Constant already exists');
        }
        
        $new_line = "define( '{$constant}', " . (is_numeric($value) ? $value : "'{$value}'") . " );";
        
        // Add before "That's all, stop editing!"
        $content = str_replace("/* That's all, stop editing!", $new_line . "\n\n/* That's all, stop editing!", $content);
        
        $result = file_put_contents($wp_config_file, $content);
        
        if ($result === false) {
            return array('success' => false, 'message' => 'Failed to add constant');
        }
        
        return array(
            'success' => true,
            'message' => 'Constant added successfully',
            'data' => array(
                'constant' => $constant,
                'value' => $value
            )
        );
    }
    
    /**
     * Update wp-config constant
     */
    public function update_constant($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $constant = $params['constant'] ?? '';
        $value = $params['value'] ?? '';
        
        if (empty($constant) || empty($value)) {
            return array('success' => false, 'message' => 'Constant name and value are required');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $pattern = "/define\s*\(\s*['\"]{$constant}['\"].*?\);/";
        $replacement = "define( '{$constant}', " . (is_numeric($value) ? $value : "'{$value}'") . " );";
        
        $new_content = preg_replace($pattern, $replacement, $content);
        
        if ($new_content === $content) {
            return array('success' => false, 'message' => 'Constant not found');
        }
        
        $result = file_put_contents($wp_config_file, $new_content);
        
        if ($result === false) {
            return array('success' => false, 'message' => 'Failed to update constant');
        }
        
        return array(
            'success' => true,
            'message' => 'Constant updated successfully',
            'data' => array(
                'constant' => $constant,
                'value' => $value
            )
        );
    }
    
    /**
     * Remove wp-config constant
     */
    public function remove_constant($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $constant = $params['constant'] ?? '';
        
        if (empty($constant)) {
            return array('success' => false, 'message' => 'Constant name is required');
        }
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $pattern = "/define\s*\(\s*['\"]{$constant}['\"].*?\);\s*\n?/";
        $new_content = preg_replace($pattern, '', $content);
        
        if ($new_content === $content) {
            return array('success' => false, 'message' => 'Constant not found');
        }
        
        $result = file_put_contents($wp_config_file, $new_content);
        
        if ($result === false) {
            return array('success' => false, 'message' => 'Failed to remove constant');
        }
        
        return array(
            'success' => true,
            'message' => 'Constant removed successfully',
            'data' => array('constant' => $constant)
        );
    }
    
    /**
     * Update permalink structure
     */
    public function update_permalinks($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $structure = $params['structure'] ?? '/%postname%/';
        
        $result = update_option('permalink_structure', $structure);
        
        if (!$result) {
            return array('success' => false, 'message' => 'Failed to update permalink structure');
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        return array(
            'success' => true,
            'message' => 'Permalink structure updated successfully',
            'data' => array('structure' => $structure)
        );
    }
    
    /**
     * Flush rewrite rules
     */
    public function flush_rewrite_rules($params = array()) {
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
     * Enable debug mode
     */
    public function enable_debug($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $this->update_wp_config_constant('WP_DEBUG', true);
        $this->update_wp_config_constant('WP_DEBUG_LOG', true);
        $this->update_wp_config_constant('WP_DEBUG_DISPLAY', false);
        
        return array(
            'success' => true,
            'message' => 'Debug mode enabled successfully'
        );
    }
    
    /**
     * Disable debug mode
     */
    public function disable_debug($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $this->update_wp_config_constant('WP_DEBUG', false);
        $this->update_wp_config_constant('WP_DEBUG_LOG', false);
        $this->update_wp_config_constant('WP_DEBUG_DISPLAY', false);
        
        return array(
            'success' => true,
            'message' => 'Debug mode disabled successfully'
        );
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
     * Run WordPress cron
     */
    public function run_cron($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        spawn_cron();
        
        return array(
            'success' => true,
            'message' => 'WordPress cron triggered successfully'
        );
    }
    
    /**
     * Disable WP cron
     */
    public function disable_wp_cron($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $this->add_wp_config_constant('DISABLE_WP_CRON', true);
        
        return array(
            'success' => true,
            'message' => 'WordPress cron disabled successfully'
        );
    }
    
    /**
     * Enable WP cron
     */
    public function enable_wp_cron($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $this->remove_wp_config_constant('DISABLE_WP_CRON');
        
        return array(
            'success' => true,
            'message' => 'WordPress cron enabled successfully'
        );
    }
    
    /**
     * List cron jobs
     */
    public function list_cron_jobs($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $cron_jobs = _get_cron_array();
        $formatted_jobs = array();
        
        foreach ($cron_jobs as $timestamp => $jobs) {
            foreach ($jobs as $hook => $job) {
                foreach ($job as $key => $job_data) {
                    $formatted_jobs[] = array(
                        'hook' => $hook,
                        'timestamp' => $timestamp,
                        'schedule' => $job_data['schedule'] ?? 'single',
                        'args' => $job_data['args'] ?? array(),
                        'next_run' => date('Y-m-d H:i:s', $timestamp)
                    );
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'total_jobs' => count($formatted_jobs),
                'jobs' => $formatted_jobs
            )
        );
    }
    
    /**
     * Reset admin password
     */
    public function reset_admin_password($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $user_id = $params['user_id'] ?? 1; // Default to admin user
        $new_password = $params['password'] ?? wp_generate_password(12);
        
        wp_set_password($new_password, $user_id);
        
        return array(
            'success' => true,
            'message' => 'Admin password reset successfully',
            'data' => array(
                'user_id' => $user_id,
                'new_password' => $new_password
            )
        );
    }
    
    /**
     * Create emergency admin
     */
    public function create_emergency_admin($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $username = $params['username'] ?? 'emergency_admin';
        $password = $params['password'] ?? wp_generate_password(12);
        $email = $params['email'] ?? get_option('admin_email');
        
        $user_id = wp_create_user($username, $password, $email);
        
        if (is_wp_error($user_id)) {
            return array('success' => false, 'message' => $user_id->get_error_message());
        }
        
        // Make user administrator
        $user = new \WP_User($user_id);
        $user->set_role('administrator');
        
        return array(
            'success' => true,
            'message' => 'Emergency admin created successfully',
            'data' => array(
                'user_id' => $user_id,
                'username' => $username,
                'password' => $password,
                'email' => $email
            )
        );
    }
    
    /**
     * Delete emergency admin
     */
    public function delete_emergency_admin($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $user_id = $params['user_id'] ?? '';
        
        if (empty($user_id)) {
            return array('success' => false, 'message' => 'User ID is required');
        }
        
        $user = get_user_by('id', $user_id);
        
        if (!$user) {
            return array('success' => false, 'message' => 'User not found');
        }
        
        if ($user->user_login === 'emergency_admin') {
            wp_delete_user($user_id);
            return array(
                'success' => true,
                'message' => 'Emergency admin deleted successfully'
            );
        }
        
        return array('success' => false, 'message' => 'User is not an emergency admin');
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
     * Cleanup post revisions
     */
    public function cleanup_revisions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $revisions_deleted = $wpdb->query("
            DELETE FROM {$wpdb->posts} 
            WHERE post_type = 'revision' 
            AND post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        
        return array(
            'success' => true,
            'message' => 'Post revisions cleaned up successfully',
            'data' => array('revisions_deleted' => $revisions_deleted)
        );
    }
    
    /**
     * Cleanup transients
     */
    public function cleanup_transients($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $transients_deleted = $wpdb->query("
            DELETE FROM {$wpdb->options} 
            WHERE option_name LIKE '_transient_%' 
            OR option_name LIKE '_site_transient_%'
        ");
        
        return array(
            'success' => true,
            'message' => 'Transients cleaned up successfully',
            'data' => array('transients_deleted' => $transients_deleted)
        );
    }
    
    /**
     * Cleanup spam comments
     */
    public function cleanup_spam($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $spam_deleted = $wpdb->query("
            DELETE FROM {$wpdb->comments} 
            WHERE comment_approved = 'spam'
        ");
        
        return array(
            'success' => true,
            'message' => 'Spam comments cleaned up successfully',
            'data' => array('spam_deleted' => $spam_deleted)
        );
    }
    
    /**
     * Get system information
     */
    public function get_system_info($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $info = array(
            'wordpress' => array(
                'version' => get_bloginfo('version'),
                'multisite' => is_multisite(),
                'language' => get_locale(),
                'timezone' => get_option('timezone_string'),
                'memory_limit' => ini_get('memory_limit'),
                'max_execution_time' => ini_get('max_execution_time')
            ),
            'server' => array(
                'php_version' => PHP_VERSION,
                'mysql_version' => $wpdb->db_version(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'operating_system' => PHP_OS,
                'server_name' => $_SERVER['SERVER_NAME'] ?? 'Unknown'
            ),
            'database' => array(
                'name' => DB_NAME,
                'host' => DB_HOST,
                'charset' => DB_CHARSET,
                'collate' => DB_COLLATE,
                'table_prefix' => $wpdb->prefix
            ),
            'filesystem' => array(
                'wp_content_dir' => WP_CONTENT_DIR,
                'wp_plugin_dir' => WP_PLUGIN_DIR,
                'wp_upload_dir' => wp_upload_dir(),
                'disk_free_space' => disk_free_space(ABSPATH)
            )
        );
        
        return array(
            'success' => true,
            'data' => $info
        );
    }
    
    /**
     * Get memory usage
     */
    public function get_memory_usage($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $memory_usage = array(
            'current_usage' => memory_get_usage(true),
            'peak_usage' => memory_get_peak_usage(true),
            'limit' => ini_get('memory_limit'),
            'usage_percentage' => round((memory_get_usage(true) / wp_convert_hr_to_bytes(ini_get('memory_limit'))) * 100, 2)
        );
        
        return array(
            'success' => true,
            'data' => $memory_usage
        );
    }
    
    /**
     * Get error log
     */
    public function get_error_log($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $log_file = WP_CONTENT_DIR . '/debug.log';
        $lines = $params['lines'] ?? 50;
        
        if (!file_exists($log_file)) {
            return array(
                'success' => true,
                'data' => array(
                    'log_exists' => false,
                    'message' => 'Debug log file not found'
                )
            );
        }
        
        $log_content = file_get_contents($log_file);
        $log_lines = explode("\n", $log_content);
        $recent_lines = array_slice($log_lines, -$lines);
        
        return array(
            'success' => true,
            'data' => array(
                'log_exists' => true,
                'total_lines' => count($log_lines),
                'recent_lines' => $recent_lines,
                'file_size' => filesize($log_file)
            )
        );
    }
    
    // Helper methods
    
    private function add_wp_config_constant($constant, $value) {
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $new_line = "define( '{$constant}', " . (is_bool($value) ? ($value ? 'true' : 'false') : "'{$value}'") . " );";
        
        // Add before "That's all, stop editing!"
        $content = str_replace("/* That's all, stop editing!", $new_line . "\n\n/* That's all, stop editing!", $content);
        
        file_put_contents($wp_config_file, $content);
    }
    
    private function update_wp_config_constant($constant, $value) {
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $pattern = "/define\s*\(\s*['\"]{$constant}['\"].*?\);/";
        $replacement = "define( '{$constant}', " . (is_bool($value) ? ($value ? 'true' : 'false') : "'{$value}'") . " );";
        
        $content = preg_replace($pattern, $replacement, $content);
        file_put_contents($wp_config_file, $content);
    }
    
    private function remove_wp_config_constant($constant) {
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $pattern = "/define\s*\(\s*['\"]{$constant}['\"].*?\);\s*\n?/";
        $content = preg_replace($pattern, '', $content);
        
        file_put_contents($wp_config_file, $content);
    }
}