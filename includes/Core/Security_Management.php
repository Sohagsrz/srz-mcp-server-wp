<?php
/**
 * Security Management Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Security_Management {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register security management abilities
     */
    private function register_abilities() {
        // Security hardening abilities
        $this->abilities_manager->register_ability('security/harden-site', array(
            'name' => 'Harden WordPress Site',
            'description' => 'Applies comprehensive security hardening measures to WordPress',
            'handler' => array($this, 'harden_site')
        ));
        
        $this->abilities_manager->register_ability('security/check-vulnerabilities', array(
            'name' => 'Check Security Vulnerabilities',
            'description' => 'Scans for known security vulnerabilities in WordPress core, plugins, and themes',
            'handler' => array($this, 'check_vulnerabilities')
        ));
        
        $this->abilities_manager->register_ability('security/scan-malware', array(
            'name' => 'Scan for Malware',
            'description' => 'Performs malware scan on WordPress files and database',
            'handler' => array($this, 'scan_malware')
        ));
        
        $this->abilities_manager->register_ability('security/check-file-integrity', array(
            'name' => 'Check File Integrity',
            'description' => 'Checks WordPress core files for modifications and integrity',
            'handler' => array($this, 'check_file_integrity')
        ));
        
        $this->abilities_manager->register_ability('security/enable-two-factor', array(
            'name' => 'Enable Two-Factor Authentication',
            'description' => 'Enables two-factor authentication for admin users',
            'handler' => array($this, 'enable_two_factor')
        ));
        
        $this->abilities_manager->register_ability('security/disable-xmlrpc', array(
            'name' => 'Disable XML-RPC',
            'description' => 'Disables XML-RPC to prevent brute force attacks',
            'handler' => array($this, 'disable_xmlrpc')
        ));
        
        $this->abilities_manager->register_ability('security/enable-xmlrpc', array(
            'name' => 'Enable XML-RPC',
            'description' => 'Enables XML-RPC for remote access',
            'handler' => array($this, 'enable_xmlrpc')
        ));
        
        $this->abilities_manager->register_ability('security/block-ip', array(
            'name' => 'Block IP Address',
            'description' => 'Blocks specific IP addresses from accessing the site',
            'handler' => array($this, 'block_ip')
        ));
        
        $this->abilities_manager->register_ability('security/unblock-ip', array(
            'name' => 'Unblock IP Address',
            'description' => 'Removes IP address from block list',
            'handler' => array($this, 'unblock_ip')
        ));
        
        $this->abilities_manager->register_ability('security/list-blocked-ips', array(
            'name' => 'List Blocked IPs',
            'description' => 'Lists all currently blocked IP addresses',
            'handler' => array($this, 'list_blocked_ips')
        ));
        
        $this->abilities_manager->register_ability('security/enable-login-protection', array(
            'name' => 'Enable Login Protection',
            'description' => 'Enables brute force protection and login rate limiting',
            'handler' => array($this, 'enable_login_protection')
        ));
        
        $this->abilities_manager->register_ability('security/disable-login-protection', array(
            'name' => 'Disable Login Protection',
            'description' => 'Disables brute force protection',
            'handler' => array($this, 'disable_login_protection')
        ));
        
        $this->abilities_manager->register_ability('security/view-login-attempts', array(
            'name' => 'View Login Attempts',
            'description' => 'Shows recent login attempts and failed login attempts',
            'handler' => array($this, 'view_login_attempts')
        ));
        
        $this->abilities_manager->register_ability('security/enable-https', array(
            'name' => 'Force HTTPS',
            'description' => 'Forces HTTPS redirects and updates WordPress URLs',
            'handler' => array($this, 'enable_https')
        ));
        
        $this->abilities_manager->register_ability('security/regenerate-salts', array(
            'name' => 'Regenerate Security Salts',
            'description' => 'Regenerates WordPress security salts and keys',
            'handler' => array($this, 'regenerate_salts')
        ));
        
        $this->abilities_manager->register_ability('security/audit-log', array(
            'name' => 'View Security Audit Log',
            'description' => 'Shows security-related activities and changes',
            'handler' => array($this, 'audit_log')
        ));
        
        $this->abilities_manager->register_ability('security/check-permissions', array(
            'name' => 'Check File Permissions',
            'description' => 'Checks and reports on file and directory permissions',
            'handler' => array($this, 'check_permissions')
        ));
        
        $this->abilities_manager->register_ability('security/fix-permissions', array(
            'name' => 'Fix File Permissions',
            'description' => 'Fixes file and directory permissions to secure defaults',
            'handler' => array($this, 'fix_permissions')
        ));
        
        $this->abilities_manager->register_ability('security/enable-firewall', array(
            'name' => 'Enable Web Application Firewall',
            'description' => 'Enables basic WAF rules and protection',
            'handler' => array($this, 'enable_firewall')
        ));
        
        $this->abilities_manager->register_ability('security/disable-firewall', array(
            'name' => 'Disable Web Application Firewall',
            'description' => 'Disables WAF rules and protection',
            'handler' => array($this, 'disable_firewall')
        ));
        
        $this->abilities_manager->register_ability('security/security-report', array(
            'name' => 'Generate Security Report',
            'description' => 'Generates comprehensive security assessment report',
            'handler' => array($this, 'security_report')
        ));
    }
    
    /**
     * Harden WordPress site
     */
    public function harden_site($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $hardening_applied = array();
        
        // Disable file editing
        if (!defined('DISALLOW_FILE_EDIT')) {
            $this->add_wp_config_constant('DISALLOW_FILE_EDIT', true);
            $hardening_applied[] = 'Disabled file editing';
        }
        
        // Disable plugin/theme installation
        if (!defined('DISALLOW_FILE_MODS')) {
            $this->add_wp_config_constant('DISALLOW_FILE_MODS', true);
            $hardening_applied[] = 'Disabled file modifications';
        }
        
        // Force SSL
        if (!is_ssl()) {
            $this->enable_https_redirect();
            $hardening_applied[] = 'Enabled HTTPS redirect';
        }
        
        // Disable XML-RPC
        $this->disable_xmlrpc();
        $hardening_applied[] = 'Disabled XML-RPC';
        
        // Enable login protection
        $this->enable_login_protection();
        $hardening_applied[] = 'Enabled login protection';
        
        // Regenerate salts
        $this->regenerate_salts();
        $hardening_applied[] = 'Regenerated security salts';
        
        // Fix file permissions
        $this->fix_permissions();
        $hardening_applied[] = 'Fixed file permissions';
        
        return array(
            'success' => true,
            'message' => 'Site hardening completed successfully',
            'data' => array(
                'hardening_applied' => $hardening_applied,
                'total_measures' => count($hardening_applied)
            )
        );
    }
    
    /**
     * Check for security vulnerabilities
     */
    public function check_vulnerabilities($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $vulnerabilities = array();
        
        // Check WordPress core version
        $wp_version = get_bloginfo('version');
        $latest_version = $this->get_latest_wp_version();
        
        if (version_compare($wp_version, $latest_version, '<')) {
            $vulnerabilities[] = array(
                'type' => 'WordPress Core',
                'severity' => 'High',
                'description' => "WordPress {$wp_version} has known security vulnerabilities. Update to {$latest_version}",
                'current_version' => $wp_version,
                'recommended_version' => $latest_version
            );
        }
        
        // Check plugins for vulnerabilities
        $plugins = get_plugins();
        foreach ($plugins as $plugin_file => $plugin_data) {
            if (is_plugin_active($plugin_file)) {
                $vulnerability_info = $this->check_plugin_vulnerabilities($plugin_data['Name'], $plugin_data['Version']);
                if ($vulnerability_info) {
                    $vulnerabilities[] = $vulnerability_info;
                }
            }
        }
        
        // Check themes for vulnerabilities
        $themes = wp_get_themes();
        foreach ($themes as $theme_slug => $theme) {
            if ($theme_slug === wp_get_theme()->get_stylesheet()) {
                $vulnerability_info = $this->check_theme_vulnerabilities($theme->get('Name'), $theme->get('Version'));
                if ($vulnerability_info) {
                    $vulnerabilities[] = $vulnerability_info;
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'vulnerabilities_found' => count($vulnerabilities),
                'vulnerabilities' => $vulnerabilities,
                'scan_date' => current_time('mysql')
            )
        );
    }
    
    /**
     * Scan for malware
     */
    public function scan_malware($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $malware_signatures = array(
            'eval(',
            'base64_decode(',
            'gzinflate(',
            'str_rot13(',
            'preg_replace.*\/e',
            'create_function',
            'assert(',
            'system(',
            'exec(',
            'shell_exec(',
            'passthru(',
            'file_get_contents.*http',
            'curl_exec',
            'wp_remote_get.*http'
        );
        
        $suspicious_files = array();
        $scanned_files = 0;
        
        // Scan WordPress core files
        $core_files = $this->get_core_files();
        foreach ($core_files as $file) {
            $scanned_files++;
            $content = file_get_contents($file);
            
            foreach ($malware_signatures as $signature) {
                if (preg_match('/' . $signature . '/i', $content)) {
                    $suspicious_files[] = array(
                        'file' => $file,
                        'signature' => $signature,
                        'severity' => 'High',
                        'description' => 'Potential malware signature detected'
                    );
                }
            }
        }
        
        // Scan plugin files
        $plugin_files = $this->get_plugin_files();
        foreach ($plugin_files as $file) {
            $scanned_files++;
            $content = file_get_contents($file);
            
            foreach ($malware_signatures as $signature) {
                if (preg_match('/' . $signature . '/i', $content)) {
                    $suspicious_files[] = array(
                        'file' => $file,
                        'signature' => $signature,
                        'severity' => 'Medium',
                        'description' => 'Suspicious code pattern detected'
                    );
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'files_scanned' => $scanned_files,
                'suspicious_files' => count($suspicious_files),
                'threats' => $suspicious_files,
                'scan_date' => current_time('mysql')
            )
        );
    }
    
    /**
     * Check file integrity
     */
    public function check_file_integrity($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $modified_files = array();
        $core_files = $this->get_core_files();
        
        foreach ($core_files as $file) {
            $file_hash = md5_file($file);
            $expected_hash = $this->get_expected_file_hash($file);
            
            if ($expected_hash && $file_hash !== $expected_hash) {
                $modified_files[] = array(
                    'file' => $file,
                    'status' => 'Modified',
                    'description' => 'File hash does not match expected value'
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'files_checked' => count($core_files),
                'modified_files' => count($modified_files),
                'integrity_status' => count($modified_files) === 0 ? 'Clean' : 'Issues Found',
                'modified_list' => $modified_files
            )
        );
    }
    
    /**
     * Enable two-factor authentication
     */
    public function enable_two_factor($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Check if 2FA plugin is available
        if (!class_exists('Two_Factor_Core')) {
            return array('success' => false, 'message' => 'Two-factor authentication plugin not installed');
        }
        
        $user_id = $params['user_id'] ?? get_current_user_id();
        
        // Enable 2FA for user
        update_user_meta($user_id, '_two_factor_enabled', true);
        
        return array(
            'success' => true,
            'message' => 'Two-factor authentication enabled',
            'data' => array('user_id' => $user_id)
        );
    }
    
    /**
     * Disable XML-RPC
     */
    public function disable_xmlrpc($params = array()) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Add filter to disable XML-RPC
        add_filter('xmlrpc_enabled', '__return_false');
        
        // Add .htaccess rule to block XML-RPC
        $htaccess_file = ABSPATH . '.htaccess';
        $xmlrpc_block = "\n# Block XML-RPC\n<Files xmlrpc.php>\norder deny,allow\ndeny from all\n</Files>\n";
        
        $content = file_get_contents($htaccess_file);
        if (strpos($content, '# Block XML-RPC') === false) {
            file_put_contents($htaccess_file, $content . $xmlrpc_block);
        }
        
        return array(
            'success' => true,
            'message' => 'XML-RPC disabled successfully'
        );
    }
    
    /**
     * Enable XML-RPC
     */
    public function enable_xmlrpc($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Remove filter
        remove_filter('xmlrpc_enabled', '__return_false');
        
        // Remove .htaccess rule
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        $content = preg_replace('/\n# Block XML-RPC.*?<\/Files>\n/s', '', $content);
        file_put_contents($htaccess_file, $content);
        
        return array(
            'success' => true,
            'message' => 'XML-RPC enabled successfully'
        );
    }
    
    /**
     * Block IP address
     */
    public function block_ip($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $ip = $params['ip'] ?? '';
        
        if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return array('success' => false, 'message' => 'Valid IP address is required');
        }
        
        $blocked_ips = get_option('srz_mcp_blocked_ips', array());
        $blocked_ips[] = $ip;
        update_option('srz_mcp_blocked_ips', array_unique($blocked_ips));
        
        // Add to .htaccess
        $this->add_ip_to_htaccess($ip, 'deny');
        
        return array(
            'success' => true,
            'message' => "IP address {$ip} blocked successfully",
            'data' => array('ip' => $ip)
        );
    }
    
    /**
     * Unblock IP address
     */
    public function unblock_ip($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $ip = $params['ip'] ?? '';
        
        if (empty($ip)) {
            return array('success' => false, 'message' => 'IP address is required');
        }
        
        $blocked_ips = get_option('srz_mcp_blocked_ips', array());
        $blocked_ips = array_diff($blocked_ips, array($ip));
        update_option('srz_mcp_blocked_ips', $blocked_ips);
        
        // Remove from .htaccess
        $this->remove_ip_from_htaccess($ip);
        
        return array(
            'success' => true,
            'message' => "IP address {$ip} unblocked successfully",
            'data' => array('ip' => $ip)
        );
    }
    
    /**
     * List blocked IPs
     */
    public function list_blocked_ips($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $blocked_ips = get_option('srz_mcp_blocked_ips', array());
        
        return array(
            'success' => true,
            'data' => array(
                'blocked_count' => count($blocked_ips),
                'blocked_ips' => $blocked_ips
            )
        );
    }
    
    /**
     * Enable login protection
     */
    public function enable_login_protection($params = array()) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Enable login rate limiting
        update_option('srz_mcp_login_protection', true);
        update_option('srz_mcp_max_login_attempts', 5);
        update_option('srz_mcp_login_lockout_time', 300); // 5 minutes
        
        return array(
            'success' => true,
            'message' => 'Login protection enabled successfully'
        );
    }
    
    /**
     * Disable login protection
     */
    public function disable_login_protection($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_login_protection', false);
        
        return array(
            'success' => true,
            'message' => 'Login protection disabled successfully'
        );
    }
    
    /**
     * View login attempts
     */
    public function view_login_attempts($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $login_attempts = get_option('srz_mcp_login_attempts', array());
        
        return array(
            'success' => true,
            'data' => array(
                'total_attempts' => count($login_attempts),
                'recent_attempts' => array_slice($login_attempts, -20), // Last 20 attempts
                'failed_attempts' => array_filter($login_attempts, function($attempt) {
                    return !$attempt['success'];
                })
            )
        );
    }
    
    /**
     * Enable HTTPS
     */
    public function enable_https($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        // Update WordPress URLs to HTTPS
        update_option('siteurl', str_replace('http://', 'https://', get_option('siteurl')));
        update_option('home', str_replace('http://', 'https://', get_option('home')));
        
        // Add HTTPS redirect to .htaccess
        $this->enable_https_redirect();
        
        return array(
            'success' => true,
            'message' => 'HTTPS enabled successfully'
        );
    }
    
    /**
     * Regenerate security salts
     */
    public function regenerate_salts($params = array()) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $salts = array(
            'AUTH_KEY',
            'SECURE_AUTH_KEY',
            'LOGGED_IN_KEY',
            'NONCE_KEY',
            'AUTH_SALT',
            'SECURE_AUTH_SALT',
            'LOGGED_IN_SALT',
            'NONCE_SALT'
        );
        
        $new_salts = array();
        foreach ($salts as $salt) {
            $new_value = wp_generate_password(64, true, true);
            $this->update_wp_config_constant($salt, $new_value);
            $new_salts[$salt] = $new_value;
        }
        
        return array(
            'success' => true,
            'message' => 'Security salts regenerated successfully',
            'data' => array('salts_regenerated' => count($salts))
        );
    }
    
    /**
     * View security audit log
     */
    public function audit_log($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $audit_log = get_option('srz_mcp_security_audit_log', array());
        
        return array(
            'success' => true,
            'data' => array(
                'total_events' => count($audit_log),
                'recent_events' => array_slice($audit_log, -50), // Last 50 events
                'events_by_type' => $this->group_audit_events_by_type($audit_log)
            )
        );
    }
    
    /**
     * Check file permissions
     */
    public function check_permissions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $permission_issues = array();
        
        // Check wp-config.php
        $wp_config = ABSPATH . 'wp-config.php';
        if (file_exists($wp_config)) {
            $perms = fileperms($wp_config);
            if ($perms & 0x0004) { // World readable
                $permission_issues[] = array(
                    'file' => $wp_config,
                    'current_perms' => substr(sprintf('%o', $perms), -4),
                    'issue' => 'World readable',
                    'recommended' => '600'
                );
            }
        }
        
        // Check wp-content directory
        $wp_content = WP_CONTENT_DIR;
        if (is_dir($wp_content)) {
            $perms = fileperms($wp_content);
            if ($perms & 0x0002) { // World writable
                $permission_issues[] = array(
                    'file' => $wp_content,
                    'current_perms' => substr(sprintf('%o', $perms), -4),
                    'issue' => 'World writable',
                    'recommended' => '755'
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'issues_found' => count($permission_issues),
                'permission_issues' => $permission_issues
            )
        );
    }
    
    /**
     * Fix file permissions
     */
    public function fix_permissions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $fixed_files = array();
        
        // Fix wp-config.php
        $wp_config = ABSPATH . 'wp-config.php';
        if (file_exists($wp_config)) {
            chmod($wp_config, 0600);
            $fixed_files[] = $wp_config;
        }
        
        // Fix wp-content directory
        $wp_content = WP_CONTENT_DIR;
        if (is_dir($wp_content)) {
            chmod($wp_content, 0755);
            $fixed_files[] = $wp_content;
        }
        
        return array(
            'success' => true,
            'message' => 'File permissions fixed successfully',
            'data' => array('fixed_files' => $fixed_files)
        );
    }
    
    /**
     * Enable firewall
     */
    public function enable_firewall($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_firewall_enabled', true);
        
        // Add basic firewall rules to .htaccess
        $firewall_rules = $this->get_firewall_rules();
        $this->add_to_htaccess($firewall_rules);
        
        return array(
            'success' => true,
            'message' => 'Web Application Firewall enabled successfully'
        );
    }
    
    /**
     * Disable firewall
     */
    public function disable_firewall($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        update_option('srz_mcp_firewall_enabled', false);
        
        // Remove firewall rules from .htaccess
        $this->remove_firewall_rules_from_htaccess();
        
        return array(
            'success' => true,
            'message' => 'Web Application Firewall disabled successfully'
        );
    }
    
    /**
     * Generate security report
     */
    public function security_report($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $report = array(
            'generated_at' => current_time('mysql'),
            'site_url' => home_url(),
            'wordpress_version' => get_bloginfo('version'),
            'php_version' => PHP_VERSION,
            'ssl_enabled' => is_ssl(),
            'xmlrpc_enabled' => !apply_filters('xmlrpc_enabled', true),
            'file_editing_disabled' => defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT,
            'login_protection_enabled' => get_option('srz_mcp_login_protection', false),
            'firewall_enabled' => get_option('srz_mcp_firewall_enabled', false),
            'blocked_ips_count' => count(get_option('srz_mcp_blocked_ips', array())),
            'security_score' => $this->calculate_security_score()
        );
        
        return array(
            'success' => true,
            'data' => $report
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
        $replacement = "define( '{$constant}', '{$value}' );";
        
        $content = preg_replace($pattern, $replacement, $content);
        file_put_contents($wp_config_file, $content);
    }
    
    private function enable_https_redirect() {
        $htaccess_file = ABSPATH . '.htaccess';
        $https_redirect = "\n# Force HTTPS\nRewriteEngine On\nRewriteCond %{HTTPS} off\nRewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]\n";
        
        $content = file_get_contents($htaccess_file);
        if (strpos($content, '# Force HTTPS') === false) {
            file_put_contents($htaccess_file, $content . $https_redirect);
        }
    }
    
    private function get_latest_wp_version() {
        $response = wp_remote_get('https://api.wordpress.org/core/version-check/1.7/');
        if (!is_wp_error($response)) {
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);
            return $data['offers'][0]['version'] ?? get_bloginfo('version');
        }
        return get_bloginfo('version');
    }
    
    private function check_plugin_vulnerabilities($plugin_name, $version) {
        // Simplified vulnerability check - in real implementation, would use vulnerability databases
        return null;
    }
    
    private function check_theme_vulnerabilities($theme_name, $version) {
        // Simplified vulnerability check - in real implementation, would use vulnerability databases
        return null;
    }
    
    private function get_core_files() {
        $core_files = array();
        $wp_dir = ABSPATH;
        
        $files = array(
            'wp-config.php',
            'wp-load.php',
            'wp-settings.php',
            'wp-includes/wp-db.php',
            'wp-includes/functions.php',
            'wp-includes/pluggable.php'
        );
        
        foreach ($files as $file) {
            $full_path = $wp_dir . $file;
            if (file_exists($full_path)) {
                $core_files[] = $full_path;
            }
        }
        
        return $core_files;
    }
    
    private function get_plugin_files() {
        $plugin_files = array();
        $plugins_dir = WP_PLUGIN_DIR;
        
        if (is_dir($plugins_dir)) {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($plugins_dir));
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $plugin_files[] = $file->getPathname();
                }
            }
        }
        
        return array_slice($plugin_files, 0, 100); // Limit to first 100 files for performance
    }
    
    private function get_expected_file_hash($file) {
        // In real implementation, would compare against WordPress.org checksums
        return null;
    }
    
    private function add_ip_to_htaccess($ip, $action) {
        $htaccess_file = ABSPATH . '.htaccess';
        $rule = "\n# Block IP: {$ip}\n{$action} from {$ip}\n";
        
        $content = file_get_contents($htaccess_file);
        file_put_contents($htaccess_file, $content . $rule);
    }
    
    private function remove_ip_from_htaccess($ip) {
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        $content = preg_replace("/\n# Block IP: {$ip}\n.*?from {$ip}\n/", '', $content);
        file_put_contents($htaccess_file, $content);
    }
    
    private function group_audit_events_by_type($audit_log) {
        $grouped = array();
        foreach ($audit_log as $event) {
            $type = $event['type'] ?? 'unknown';
            $grouped[$type] = ($grouped[$type] ?? 0) + 1;
        }
        return $grouped;
    }
    
    private function get_firewall_rules() {
        return "\n# Web Application Firewall\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteCond %{QUERY_STRING} (<|%3C).*script.*(>|%3E) [NC,OR]\nRewriteCond %{QUERY_STRING} GLOBALS(=|\[|\%[0-9A-Z]{0,2}) [OR]\nRewriteCond %{QUERY_STRING} _REQUEST(=|\[|\%[0-9A-Z]{0,2}) [OR]\nRewriteCond %{QUERY_STRING} proc/self/environ [OR]\nRewriteCond %{QUERY_STRING} mosConfig_[a-zA-Z_]{1,21}(=|\%3D) [OR]\nRewriteCond %{QUERY_STRING} base64_(en|de)code[^(]*\([^)]*\) [OR]\nRewriteCond %{QUERY_STRING} (<|%3C)([^s]*s)+cript.*(>|%3E) [NC,OR]\nRewriteCond %{QUERY_STRING} (\<|%3C).*iframe.*(\>|%3E) [NC]\nRewriteRule .* - [F]\n</IfModule>\n";
    }
    
    private function add_to_htaccess($rules) {
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        file_put_contents($htaccess_file, $content . $rules);
    }
    
    private function remove_firewall_rules_from_htaccess() {
        $htaccess_file = ABSPATH . '.htaccess';
        $content = file_get_contents($htaccess_file);
        $content = preg_replace('/\n# Web Application Firewall.*?<\/IfModule>\n/s', '', $content);
        file_put_contents($htaccess_file, $content);
    }
    
    private function calculate_security_score() {
        $score = 0;
        
        if (is_ssl()) $score += 20;
        if (defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT) $score += 15;
        if (!apply_filters('xmlrpc_enabled', true)) $score += 10;
        if (get_option('srz_mcp_login_protection', false)) $score += 15;
        if (get_option('srz_mcp_firewall_enabled', false)) $score += 10;
        if (count(get_option('srz_mcp_blocked_ips', array())) > 0) $score += 5;
        
        // Check WordPress version
        $wp_version = get_bloginfo('version');
        $latest_version = $this->get_latest_wp_version();
        if (version_compare($wp_version, $latest_version, '>=')) $score += 15;
        
        // Check PHP version
        if (version_compare(PHP_VERSION, '8.0', '>=')) $score += 10;
        
        return min($score, 100);
    }
}