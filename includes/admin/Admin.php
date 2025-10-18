<?php

namespace SRZ_MCP_Server_WP\Admin;

/**
 * Admin interface for the plugin
 */
class Admin {
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_srz_mcp_test_connection', array($this, 'test_connection'));
        add_action('wp_ajax_srz_mcp_get_abilities', array($this, 'get_abilities'));
        add_action('wp_ajax_srz_mcp_update_admin_color', array($this, 'update_admin_color'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('SRZ MCP Server', 'srz-mcp-server-wp'),
            __('MCP Server', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server',
            array($this, 'admin_page'),
            'dashicons-admin-tools',
            30
        );
        
        add_submenu_page(
            'srz-mcp-server',
            __('Settings', 'srz-mcp-server-wp'),
            __('Settings', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server',
            array($this, 'admin_page')
        );
        
        add_submenu_page(
            'srz-mcp-server',
            __('Abilities', 'srz-mcp-server-wp'),
            __('Abilities', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server-abilities',
            array($this, 'abilities_page')
        );
        
        add_submenu_page(
            'srz-mcp-server',
            __('Extensions', 'srz-mcp-server-wp'),
            __('Extensions', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server-extensions',
            array($this, 'extensions_page')
        );
        
        add_submenu_page(
            'srz-mcp-server',
            __('Logs', 'srz-mcp-server-wp'),
            __('Logs', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server-logs',
            array($this, 'logs_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('srz_mcp_server_settings', 'srz_mcp_server_options');
        
        add_settings_section(
            'srz_mcp_server_general',
            __('General Settings', 'srz-mcp-server-wp'),
            array($this, 'general_section_callback'),
            'srz_mcp_server_settings'
        );
        
        add_settings_field(
            'enable_logging',
            __('Enable Logging', 'srz-mcp-server-wp'),
            array($this, 'checkbox_field_callback'),
            'srz_mcp_server_settings',
            'srz_mcp_server_general',
            array('field' => 'enable_logging')
        );
        
        add_settings_field(
            'log_level',
            __('Log Level', 'srz-mcp-server-wp'),
            array($this, 'select_field_callback'),
            'srz_mcp_server_settings',
            'srz_mcp_server_general',
            array(
                'field' => 'log_level',
                'options' => array(
                    'debug' => __('Debug', 'srz-mcp-server-wp'),
                    'info' => __('Info', 'srz-mcp-server-wp'),
                    'warning' => __('Warning', 'srz-mcp-server-wp'),
                    'error' => __('Error', 'srz-mcp-server-wp')
                )
            )
        );
        
        add_settings_field(
            'enable_woocommerce',
            __('Enable WooCommerce Integration', 'srz-mcp-server-wp'),
            array($this, 'checkbox_field_callback'),
            'srz_mcp_server_settings',
            'srz_mcp_server_general',
            array('field' => 'enable_woocommerce')
        );
        
        add_settings_field(
            'enable_extensions',
            __('Enable Extensions', 'srz-mcp-server-wp'),
            array($this, 'checkbox_field_callback'),
            'srz_mcp_server_settings',
            'srz_mcp_server_general',
            array('field' => 'enable_extensions')
        );
        
        add_settings_field(
            'api_rate_limit',
            __('API Rate Limit', 'srz-mcp-server-wp'),
            array($this, 'number_field_callback'),
            'srz_mcp_server_settings',
            'srz_mcp_server_general',
            array('field' => 'api_rate_limit', 'min' => 1, 'max' => 1000)
        );
    }
    
    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'srz-mcp-server') === false) {
            return;
        }
        
        wp_enqueue_script(
            'srz-mcp-server-admin',
            SRZ_MCP_SERVER_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            SRZ_MCP_SERVER_VERSION,
            true
        );
        
        wp_enqueue_style(
            'srz-mcp-server-admin',
            SRZ_MCP_SERVER_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            SRZ_MCP_SERVER_VERSION
        );
        
        wp_localize_script('srz-mcp-server-admin', 'srzMcpServer', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('srz_mcp_server_nonce'),
            'strings' => array(
                'testing' => __('Testing connection...', 'srz-mcp-server-wp'),
                'success' => __('Connection successful!', 'srz-mcp-server-wp'),
                'error' => __('Connection failed!', 'srz-mcp-server-wp')
            )
        ));
    }
    
    /**
     * Admin page
     */
    public function admin_page() {
        $options = get_option('srz_mcp_server_options', array());
        ?>
        <div class="wrap">
            <h1><?php _e('SRZ MCP Server Settings', 'srz-mcp-server-wp'); ?></h1>
            
            <!-- Theme Switcher -->
            <div class="srz-mcp-server-theme-switcher">
                <label for="admin-color-scheme"><?php _e('Admin Color Scheme:', 'srz-mcp-server-wp'); ?></label>
                <select id="admin-color-scheme" onchange="changeAdminColorScheme(this.value)">
                    <option value="fresh" <?php selected(get_user_option('admin_color'), 'fresh'); ?>><?php _e('Fresh', 'srz-mcp-server-wp'); ?></option>
                    <option value="light" <?php selected(get_user_option('admin_color'), 'light'); ?>><?php _e('Light', 'srz-mcp-server-wp'); ?></option>
                    <option value="blue" <?php selected(get_user_option('admin_color'), 'blue'); ?>><?php _e('Blue', 'srz-mcp-server-wp'); ?></option>
                    <option value="coffee" <?php selected(get_user_option('admin_color'), 'coffee'); ?>><?php _e('Coffee', 'srz-mcp-server-wp'); ?></option>
                    <option value="ectoplasm" <?php selected(get_user_option('admin_color'), 'ectoplasm'); ?>><?php _e('Ectoplasm', 'srz-mcp-server-wp'); ?></option>
                    <option value="midnight" <?php selected(get_user_option('admin_color'), 'midnight'); ?>><?php _e('Midnight', 'srz-mcp-server-wp'); ?></option>
                    <option value="ocean" <?php selected(get_user_option('admin_color'), 'ocean'); ?>><?php _e('Ocean', 'srz-mcp-server-wp'); ?></option>
                    <option value="sunrise" <?php selected(get_user_option('admin_color'), 'sunrise'); ?>><?php _e('Sunrise', 'srz-mcp-server-wp'); ?></option>
                </select>
            </div>
            
            <div class="srz-mcp-server-dashboard">
                <div class="srz-mcp-server-cards">
                    <div class="srz-mcp-server-card">
                        <h3><?php _e('Server Status', 'srz-mcp-server-wp'); ?></h3>
                        <div class="status-indicator">
                            <span class="status-dot status-active"></span>
                            <span class="status-text"><?php _e('Active', 'srz-mcp-server-wp'); ?></span>
                        </div>
                        <p><?php _e('MCP Server is running and ready to accept connections.', 'srz-mcp-server-wp'); ?></p>
                    </div>
                    
                    <div class="srz-mcp-server-card">
                        <h3><?php _e('API Endpoint', 'srz-mcp-server-wp'); ?></h3>
                        <div class="endpoint-url">
                            <code><?php echo home_url('/wp-json/srz-mcp-server/v1/mcp'); ?></code>
                            <button type="button" class="button button-small copy-url" data-url="<?php echo home_url('/wp-json/srz-mcp-server/v1/mcp'); ?>">
                                <?php _e('Copy', 'srz-mcp-server-wp'); ?>
                            </button>
                        </div>
                        <p><?php _e('Use this URL to connect your AI clients.', 'srz-mcp-server-wp'); ?></p>
                    </div>
                    
                    <div class="srz-mcp-server-card">
                        <h3><?php _e('Test Connection', 'srz-mcp-server-wp'); ?></h3>
                        <button type="button" class="button button-primary test-connection">
                            <?php _e('Test MCP Server', 'srz-mcp-server-wp'); ?>
                        </button>
                        <div class="test-result" style="display: none;"></div>
                    </div>
                </div>
                
                <div class="srz-mcp-server-settings">
                    <form method="post" action="options.php">
                        <?php
                        settings_fields('srz_mcp_server_settings');
                        do_settings_sections('srz_mcp_server_settings');
                        submit_button();
                        ?>
                    </form>
                </div>
                
                <div class="srz-mcp-server-info">
                    <h3><?php _e('Quick Setup Guide', 'srz-mcp-server-wp'); ?></h3>
                    <ol>
                        <li><?php _e('Create an Application Password in your WordPress profile', 'srz-mcp-server-wp'); ?></li>
                        <li><?php _e('Configure your AI client (VS Code, Claude Desktop) with the API endpoint', 'srz-mcp-server-wp'); ?></li>
                        <li><?php _e('Use your WordPress username and application password for authentication', 'srz-mcp-server-wp'); ?></li>
                        <li><?php _e('Start interacting with your WordPress site through AI!', 'srz-mcp-server-wp'); ?></li>
                    </ol>
                    
                    <h4><?php _e('Example VS Code Configuration', 'srz-mcp-server-wp'); ?></h4>
                    <pre><code>{
    "servers": {
        "srz-mcp-server": {
            "command": "npx",
            "args": ["-y", "@automattic/mcp-wordpress-remote"],
            "env": {
                "WP_API_URL": "<?php echo home_url('/wp-json/srz-mcp-server/v1/mcp'); ?>",
                "WP_API_USERNAME": "your_username",
                "WP_API_PASSWORD": "your_app_password"
            }
        }
    }
}</code></pre>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Abilities page
     */
    public function abilities_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('MCP Server Abilities', 'srz-mcp-server-wp'); ?></h1>
            
            <div class="srz-mcp-server-abilities">
                <div class="abilities-filter">
                    <select id="category-filter">
                        <option value=""><?php _e('All Categories', 'srz-mcp-server-wp'); ?></option>
                        <option value="site"><?php _e('Site', 'srz-mcp-server-wp'); ?></option>
                        <option value="content"><?php _e('Content', 'srz-mcp-server-wp'); ?></option>
                        <option value="users"><?php _e('Users', 'srz-mcp-server-wp'); ?></option>
                        <option value="system"><?php _e('System', 'srz-mcp-server-wp'); ?></option>
                        <option value="woocommerce"><?php _e('WooCommerce', 'srz-mcp-server-wp'); ?></option>
                    </select>
                </div>
                
                <div class="abilities-list" id="abilities-list">
                    <div class="loading"><?php _e('Loading abilities...', 'srz-mcp-server-wp'); ?></div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Extensions page
     */
    public function extensions_page() {
        $extensions = apply_filters('srz_mcp_server_extensions', array());
        ?>
        <div class="wrap">
            <h1><?php _e('MCP Server Extensions', 'srz-mcp-server-wp'); ?></h1>
            
            <div class="srz-mcp-server-extensions">
                <div class="extensions-grid">
                    <?php if (empty($extensions)): ?>
                        <div class="no-extensions">
                            <p><?php _e('No extensions found. Extensions allow other plugins to add their own MCP abilities.', 'srz-mcp-server-wp'); ?></p>
                            <h3><?php _e('How to Create an Extension', 'srz-mcp-server-wp'); ?></h3>
                            <p><?php _e('Other plugins can register extensions using the following hook:', 'srz-mcp-server-wp'); ?></p>
                            <pre><code>add_filter('srz_mcp_server_extensions', function($extensions) {
    $extensions['my-plugin'] = array(
        'name' => 'My Plugin Extension',
        'description' => 'Adds custom abilities for My Plugin',
        'version' => '1.0.0',
        'load_abilities' => 'my_plugin_load_abilities'
    );
    return $extensions;
});</code></pre>
                        </div>
                    <?php else: ?>
                        <?php foreach ($extensions as $key => $extension): ?>
                            <div class="extension-card">
                                <h3><?php echo esc_html($extension['name']); ?></h3>
                                <p><?php echo esc_html($extension['description']); ?></p>
                                <div class="extension-meta">
                                    <span class="version"><?php printf(__('Version %s', 'srz-mcp-server-wp'), $extension['version']); ?></span>
                                    <span class="status status-active"><?php _e('Active', 'srz-mcp-server-wp'); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Logs page
     */
    public function logs_page() {
        $log_file = WP_CONTENT_DIR . '/uploads/srz-mcp-server.log';
        $logs = array();
        
        if (file_exists($log_file)) {
            $logs = array_reverse(array_slice(file($log_file), -100)); // Last 100 lines
        }
        ?>
        <div class="wrap">
            <h1><?php _e('MCP Server Logs', 'srz-mcp-server-wp'); ?></h1>
            
            <div class="srz-mcp-server-logs">
                <div class="logs-controls">
                    <button type="button" class="button refresh-logs"><?php _e('Refresh', 'srz-mcp-server-wp'); ?></button>
                    <button type="button" class="button clear-logs"><?php _e('Clear Logs', 'srz-mcp-server-wp'); ?></button>
                </div>
                
                <div class="logs-content">
                    <?php if (empty($logs)): ?>
                        <p><?php _e('No logs found.', 'srz-mcp-server-wp'); ?></p>
                    <?php else: ?>
                        <pre><?php echo esc_html(implode('', $logs)); ?></pre>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * General section callback
     */
    public function general_section_callback() {
        echo '<p>' . __('Configure the MCP Server settings below.', 'srz-mcp-server-wp') . '</p>';
    }
    
    /**
     * Checkbox field callback
     */
    public function checkbox_field_callback($args) {
        $options = get_option('srz_mcp_server_options', array());
        $value = isset($options[$args['field']]) ? $options[$args['field']] : false;
        ?>
        <input type="checkbox" name="srz_mcp_server_options[<?php echo $args['field']; ?>]" value="1" <?php checked($value, 1); ?> />
        <?php
    }
    
    /**
     * Select field callback
     */
    public function select_field_callback($args) {
        $options = get_option('srz_mcp_server_options', array());
        $value = isset($options[$args['field']]) ? $options[$args['field']] : '';
        ?>
        <select name="srz_mcp_server_options[<?php echo $args['field']; ?>]">
            <?php foreach ($args['options'] as $option_value => $option_label): ?>
                <option value="<?php echo $option_value; ?>" <?php selected($value, $option_value); ?>>
                    <?php echo $option_label; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php
    }
    
    /**
     * Number field callback
     */
    public function number_field_callback($args) {
        $options = get_option('srz_mcp_server_options', array());
        $value = isset($options[$args['field']]) ? $options[$args['field']] : '';
        $min = isset($args['min']) ? $args['min'] : '';
        $max = isset($args['max']) ? $args['max'] : '';
        ?>
        <input type="number" name="srz_mcp_server_options[<?php echo $args['field']; ?>]" value="<?php echo $value; ?>" min="<?php echo $min; ?>" max="<?php echo $max; ?>" />
        <?php
    }
    
    /**
     * Test connection AJAX handler
     */
    public function test_connection() {
        check_ajax_referer('srz_mcp_server_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions.', 'srz-mcp-server-wp'));
        }
        
        $request = new \WP_REST_Request('POST', '/srz-mcp-server/v1/mcp');
        $request->set_param('jsonrpc', '2.0');
        $request->set_param('method', 'tools/list');
        $request->set_param('params', array());
        
        $response = rest_do_request($request);
        
        if ($response->is_error()) {
            wp_send_json_error($response->as_error());
        } else {
            wp_send_json_success($response->get_data());
        }
    }
    
    /**
     * Get abilities AJAX handler
     */
    public function get_abilities() {
        check_ajax_referer('srz_mcp_server_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions.', 'srz-mcp-server-wp'));
        }
        
        $abilities = wp_get_abilities();
        $formatted_abilities = array();
        
        foreach ($abilities as $ability_id => $ability) {
            if (strpos($ability_id, 'srz-mcp-server/') === 0) {
                $formatted_abilities[] = array(
                    'id' => $ability_id,
                    'name' => str_replace('srz-mcp-server/', 'srz-mcp-server-', $ability_id),
                    'label' => $ability['label'],
                    'description' => $ability['description'],
                    'category' => $ability['category'],
                    'permissions' => $ability['permissions']
                );
            }
        }
        
        wp_send_json_success($formatted_abilities);
    }
    
    /**
     * Update admin color scheme AJAX handler
     */
    public function update_admin_color() {
        check_ajax_referer('srz_mcp_server_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions.', 'srz-mcp-server-wp'));
        }
        
        $color_scheme = sanitize_text_field($_POST['color_scheme']);
        $valid_schemes = array('fresh', 'light', 'blue', 'coffee', 'ectoplasm', 'midnight', 'ocean', 'sunrise');
        
        if (!in_array($color_scheme, $valid_schemes)) {
            wp_send_json_error('Invalid color scheme');
        }
        
        $updated = update_user_option(get_current_user_id(), 'admin_color', $color_scheme);
        
        if ($updated) {
            wp_send_json_success('Admin color scheme updated');
        } else {
            wp_send_json_error('Failed to update admin color scheme');
        }
    }
}
