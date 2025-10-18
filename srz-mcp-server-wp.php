<?php
/*
 * Plugin Name: SRZ MCP Server WP
 * Description: A WordPress plugin that creates an MCP (Model Context Protocol) server using the Abilities API and MCP Adapter for AI integration. Extensible architecture for other plugins.
 * Version: 2.0.0
 * Author: SRZ
 * Requires at least: 6.0
 * Tested up to: 6.6
 * Requires PHP: 8.0
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: srz-mcp-server-wp
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SRZ_MCP_SERVER_VERSION', '2.0.0');
define('SRZ_MCP_SERVER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SRZ_MCP_SERVER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SRZ_MCP_SERVER_PLUGIN_FILE', __FILE__);
define('SRZ_MCP_SERVER_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'SRZ_MCP_Server_WP\\';
    $base_dir = SRZ_MCP_SERVER_PLUGIN_DIR . 'includes/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

/**
 * Main plugin class
 */
class SRZ_MCP_Server_WP {
    
    /**
     * Single instance of the plugin
     */
    private static $instance = null;
    
    /**
     * Plugin components
     */
    private $core;
    private $admin;
    private $abilities_manager;
    private $woocommerce_integration;
    private $woocommerce_advanced;
    private $woocommerce_test;
    private $woocommerce_product_editor;
    private $hooks_manager;
    private $site_management;
    private $backup_restore;
    private $debugging_diagnostics;
    private $security_management;
    private $plugin_theme_tools;
    private $wordpress_management;
    private $performance_caching;
    private $database_file_tools;
    private $email_notifications;
    private $custom_fields_code;
    private $cron_jobs;
    private $logs_monitoring;
    private $developer_tools;
    private $content_media;
    private $seo_analytics;
    
    /**
     * Get single instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
        $this->load_components();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Load plugin components
     */
    private function load_components() {
        // Load abilities manager
        $this->abilities_manager = new SRZ_MCP_Server_WP\Core\Abilities_Manager();
        
        // Load core functionality
        $this->core = new SRZ_MCP_Server_WP\Core\Core($this->abilities_manager);
        
        // Load hooks manager
        $this->hooks_manager = new SRZ_MCP_Server_WP\Core\Hooks_Manager();
        
        // Load site management
        $this->site_management = new SRZ_MCP_Server_WP\Core\Site_Management($this->abilities_manager);
        
        // Load backup and restore system
        $this->backup_restore = new SRZ_MCP_Server_WP\Core\Backup_Restore();
        
        // Load debugging and diagnostics
        $this->debugging_diagnostics = new SRZ_MCP_Server_WP\Core\Debugging_Diagnostics();
        
        // Load security management
        $this->security_management = new SRZ_MCP_Server_WP\Core\Security_Management($this->abilities_manager);
        
        // Load plugin and theme tools
        $this->plugin_theme_tools = new SRZ_MCP_Server_WP\Core\Plugin_Theme_Tools($this->abilities_manager);
        
        // Load WordPress management
        $this->wordpress_management = new SRZ_MCP_Server_WP\Core\WordPress_Management($this->abilities_manager);
        
        // Load performance and caching
        $this->performance_caching = new SRZ_MCP_Server_WP\Core\Performance_Caching($this->abilities_manager);
        
        // Load database and file tools
        $this->database_file_tools = new SRZ_MCP_Server_WP\Core\Database_File_Tools($this->abilities_manager);
        
        // Load email and notifications
        $this->email_notifications = new SRZ_MCP_Server_WP\Core\Email_Notifications($this->abilities_manager);
        
        // Load custom fields and code management
        $this->custom_fields_code = new SRZ_MCP_Server_WP\Core\Custom_Fields_Code_Management($this->abilities_manager);
        
        // Load cron and jobs management
        $this->cron_jobs = new SRZ_MCP_Server_WP\Core\Cron_Jobs_Management($this->abilities_manager);
        
        // Load logs and monitoring management
        $this->logs_monitoring = new SRZ_MCP_Server_WP\Core\Logs_Monitoring_Management($this->abilities_manager);
        
        // Load developer tools management
        $this->developer_tools = new SRZ_MCP_Server_WP\Core\Developer_Tools_Management($this->abilities_manager);
        
        // Load content and media management
        $this->content_media = new SRZ_MCP_Server_WP\Core\Content_Media_Management($this->abilities_manager);
        
        // Load SEO and analytics management
        $this->seo_analytics = new SRZ_MCP_Server_WP\Core\SEO_Analytics_Management($this->abilities_manager);
        
        // Load admin interface
        if (is_admin()) {
            $this->admin = new SRZ_MCP_Server_WP\Admin\Admin();
        }
        
        // Load WooCommerce integration if WooCommerce is active
        // Force load WooCommerce modules for testing
        try {
            $this->woocommerce_test = new SRZ_MCP_Server_WP\WooCommerce\WooCommerce_Test($this->abilities_manager);
        } catch (Exception $e) {
            error_log('WooCommerce Test module error: ' . $e->getMessage());
        }
        
        if (class_exists('WooCommerce') || function_exists('wc_get_products')) {
            try {
                $this->woocommerce_integration = new SRZ_MCP_Server_WP\WooCommerce\WooCommerce_Integration();
                $this->woocommerce_advanced = new SRZ_MCP_Server_WP\WooCommerce\WooCommerce_Advanced_Management($this->abilities_manager);
                error_log('Loading WooCommerce Product Editor...');
                $this->woocommerce_product_editor = new SRZ_MCP_Server_WP\WooCommerce\WooCommerce_Product_Editor_Test($this->abilities_manager);
                error_log('WooCommerce Product Editor loaded successfully');
            } catch (Exception $e) {
                error_log('WooCommerce module loading error: ' . $e->getMessage());
            }
        }
    }
    
    /**
     * Initialize the plugin
     */
    public function init() {
        // Allow other plugins to hook into our system
        do_action('srz_mcp_server_init', $this);
    }
    
    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'srz-mcp-server-wp',
            false,
            dirname(plugin_basename(__FILE__)) . '/languages'
        );
    }
    
    /**
     * Plugin activation
     */
    public function activate() {
        // Create database tables if needed
        $this->create_tables();
        
        // Set default options
        $this->set_default_options();
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Trigger activation hook for other components
        do_action('srz_mcp_server_activate');
    }
    
    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Trigger deactivation hook for other components
        do_action('srz_mcp_server_deactivate');
    }
    
    /**
     * Create database tables
     */
    private function create_tables() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'srz_mcp_abilities';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            ability_id varchar(255) NOT NULL,
            plugin_name varchar(255) NOT NULL,
            ability_data longtext NOT NULL,
            is_active tinyint(1) DEFAULT 1,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY ability_id (ability_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    /**
     * Set default options
     */
    private function set_default_options() {
        $default_options = array(
            'enable_logging' => true,
            'log_level' => 'info',
            'enable_woocommerce' => true,
            'enable_extensions' => true,
            'api_rate_limit' => 100,
            'api_rate_window' => 3600, // 1 hour
        );
        
        add_option('srz_mcp_server_options', $default_options);
    }
    
    /**
     * Get plugin options
     */
    public function get_options() {
        return get_option('srz_mcp_server_options', array());
    }
    
    /**
     * Update plugin options
     */
    public function update_options($options) {
        return update_option('srz_mcp_server_options', $options);
    }
    
    /**
     * Get abilities manager
     */
    public function get_abilities_manager() {
        return $this->abilities_manager;
    }
    
    /**
     * Get core component
     */
    public function get_core() {
        return $this->core;
    }
    
    /**
     * Get admin component
     */
    public function get_admin() {
        return $this->admin;
    }
    
    /**
     * Get WooCommerce integration
     */
    public function get_woocommerce_integration() {
        return $this->woocommerce_integration;
    }
    
    /**
     * Get WooCommerce advanced management
     */
    public function get_woocommerce_advanced() {
        return $this->woocommerce_advanced;
    }
    
    /**
     * Get hooks manager
     */
    public function get_hooks_manager() {
        return $this->hooks_manager;
    }
    
    /**
     * Get site management
     */
    public function get_site_management() {
        return $this->site_management;
    }
    
    /**
     * Get backup restore
     */
    public function get_backup_restore() {
        return $this->backup_restore;
    }
    
    /**
     * Get debugging diagnostics
     */
    public function get_debugging_diagnostics() {
        return $this->debugging_diagnostics;
    }
    
    /**
     * Get security management
     */
    public function get_security_management() {
        return $this->security_management;
    }
    
    /**
     * Get plugin and theme tools
     */
    public function get_plugin_theme_tools() {
        return $this->plugin_theme_tools;
    }
    
    /**
     * Get WordPress management
     */
    public function get_wordpress_management() {
        return $this->wordpress_management;
    }
    
    /**
     * Get performance and caching
     */
    public function get_performance_caching() {
        return $this->performance_caching;
    }
    
    /**
     * Get database and file tools
     */
    public function get_database_file_tools() {
        return $this->database_file_tools;
    }
    
    /**
     * Get email and notifications
     */
    public function get_email_notifications() {
        return $this->email_notifications;
    }
    
    /**
     * Get custom fields and code management
     */
    public function get_custom_fields_code() {
        return $this->custom_fields_code;
    }
    
    /**
     * Get cron and jobs management
     */
    public function get_cron_jobs() {
        return $this->cron_jobs;
    }
    
    /**
     * Get logs and monitoring management
     */
    public function get_logs_monitoring() {
        return $this->logs_monitoring;
    }
    
    /**
     * Get developer tools management
     */
    public function get_developer_tools() {
        return $this->developer_tools;
    }
    
    /**
     * Get content and media management
     */
    public function get_content_media() {
        return $this->content_media;
    }
    
    /**
     * Get SEO and analytics management
     */
    public function get_seo_analytics() {
        return $this->seo_analytics;
    }
}

// Initialize the plugin
function srz_mcp_server_wp() {
    return SRZ_MCP_Server_WP::get_instance();
}

// Start the plugin
srz_mcp_server_wp();