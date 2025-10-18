<?php
/**
 * Core functionality
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

class Core {
    
    private $abilities_manager;
    
    public function __construct($abilities_manager = null) {
        // Use provided abilities manager or create a new one
        $this->abilities_manager = $abilities_manager ?: new Abilities_Manager();
        $this->init_hooks();
        $this->register_default_abilities();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('rest_api_init', array($this, 'register_rest_routes'));
        add_action('init', array($this, 'init'));
    }
    
    /**
     * Initialize core functionality
     */
    public function init() {
        // Initialize core functionality
        do_action('srz_mcp_server_init');
    }
    
    /**
     * Register REST API routes
     */
    public function register_rest_routes() {
        register_rest_route('srz-mcp-server/v1', '/mcp', array(
            'methods' => 'POST',
            'callback' => array($this, 'handle_mcp_request'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'jsonrpc' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'method' => array(
                    'required' => true,
                    'type' => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'params' => array(
                    'required' => false,
                    'type' => 'object',
                ),
                'id' => array(
                    'required' => false,
                    'type' => 'string',
                ),
            ),
        ));
    }
    
    /**
     * Handle MCP requests
     */
    public function handle_mcp_request($request) {
        $jsonrpc = $request->get_param('jsonrpc');
        $method = $request->get_param('method');
        $params = $request->get_param('params') ?: array();
        $id = $request->get_param('id');
        
        // Validate JSON-RPC version
        if ($jsonrpc !== '2.0') {
            return new \WP_Error('invalid_jsonrpc', 'Invalid JSON-RPC version', array('status' => 400));
        }
        
        // Handle different MCP methods
        switch ($method) {
            case 'tools/list':
                return $this->list_tools($id);
            case 'tools/call':
                return $this->call_tool($params, $id);
            case 'ping':
                return $this->ping($id);
            default:
                return new \WP_Error('method_not_found', 'Method not found', array('status' => 404));
        }
    }
    
    /**
     * List available tools/abilities
     */
    private function list_tools($id) {
        $abilities = $this->abilities_manager->get_abilities();
        $tools = array();
        
        foreach ($abilities as $name => $ability) {
            $tools[] = array(
                'name' => $name,
                'description' => $ability['description'] ?? '',
                'inputSchema' => array(
                    'type' => 'object',
                    'properties' => array(),
                    'required' => array()
                )
            );
        }
        
        return array(
            'jsonrpc' => '2.0',
            'result' => array(
                'tools' => $tools
            ),
            'id' => $id
        );
    }
    
    /**
     * Call a tool/ability
     */
    private function call_tool($params, $id) {
        $tool_name = $params['name'] ?? '';
        $arguments = $params['arguments'] ?? array();
        
        if (empty($tool_name)) {
            return new \WP_Error('missing_tool_name', 'Tool name is required', array('status' => 400));
        }
        
        // Execute the ability
        $result = $this->abilities_manager->handle_ability($tool_name, $arguments);
        
        return array(
            'jsonrpc' => '2.0',
            'result' => array(
                'content' => array(
                    array(
                        'type' => 'text',
                        'text' => json_encode($result, JSON_PRETTY_PRINT)
                    )
                )
            ),
            'id' => $id
        );
    }
    
    /**
     * Ping method
     */
    private function ping($id) {
        return array(
            'jsonrpc' => '2.0',
            'result' => array(
                'message' => 'pong',
                'timestamp' => current_time('mysql')
            ),
            'id' => $id
        );
    }
    
    /**
     * Check permissions
     */
    public function check_permissions($request) {
        // For development/testing, allow requests without authentication
        if (defined('WP_ENVIRONMENT_TYPE') && WP_ENVIRONMENT_TYPE === 'local') {
            // Create a temporary admin user for testing
            if (!is_user_logged_in()) {
                // Set current user to admin for testing
                wp_set_current_user(1); // Assuming admin user ID is 1
            }
        }
        
        // Check if user is authenticated
        if (!is_user_logged_in()) {
            return new \WP_Error('not_authenticated', 'Authentication required', array('status' => 401));
        }
        
        // Check if user has basic read capability
        if (!current_user_can('read')) {
            return new \WP_Error('insufficient_permissions', 'Insufficient permissions', array('status' => 403));
        }
        
        return true;
    }
    
    /**
     * Register default abilities
     */
    private function register_default_abilities() {
        // Site information ability
        $this->abilities_manager->register_ability('srz-mcp-server/get-site-info', array(
            'name' => 'Get Site Info',
            'description' => 'Retrieves basic information about the WordPress site',
            'handler' => array($this, 'get_site_info')
        ));
        
        // List posts ability
        $this->abilities_manager->register_ability('srz-mcp-server/list-posts', array(
            'name' => 'List Posts',
            'description' => 'Lists posts with optional filtering',
            'handler' => array($this, 'list_posts')
        ));
        
        // Create post ability
        $this->abilities_manager->register_ability('srz-mcp-server/create-post', array(
            'name' => 'Create Post',
            'description' => 'Creates a new post',
            'handler' => array($this, 'create_post')
        ));
        
        // Get post ability
        $this->abilities_manager->register_ability('srz-mcp-server/get-post', array(
            'name' => 'Get Post',
            'description' => 'Retrieves a specific post',
            'handler' => array($this, 'get_post')
        ));
        
        // Update post ability
        $this->abilities_manager->register_ability('srz-mcp-server/update-post', array(
            'name' => 'Update Post',
            'description' => 'Updates an existing post',
            'handler' => array($this, 'update_post')
        ));
        
        // List users ability
        $this->abilities_manager->register_ability('srz-mcp-server/list-users', array(
            'name' => 'List Users',
            'description' => 'Lists users with optional filtering',
            'handler' => array($this, 'list_users')
        ));
        
        // Get plugins ability
        $this->abilities_manager->register_ability('srz-mcp-server/get-plugins', array(
            'name' => 'Get Plugins',
            'description' => 'Lists installed plugins',
            'handler' => array($this, 'get_plugins')
        ));
    }
    
    /**
     * Get site information
     */
    public function get_site_info($params) {
        if (!current_user_can('read')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        return array(
            'success' => true,
            'data' => array(
                'title' => get_bloginfo('name'),
                'description' => get_bloginfo('description'),
                'url' => home_url(),
                'admin_email' => get_option('admin_email'),
                'timezone' => get_option('timezone_string'),
                'language' => get_locale(),
                'version' => get_bloginfo('version'),
                'multisite' => is_multisite()
            )
        );
    }
    
    /**
     * List posts
     */
    public function list_posts($params) {
        if (!current_user_can('read')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $args = array(
            'post_type' => $params['post_type'] ?? 'post',
            'posts_per_page' => $params['posts_per_page'] ?? 10,
            'post_status' => $params['status'] ?? 'publish'
        );
        
        $posts = get_posts($args);
        $formatted_posts = array();
        
        foreach ($posts as $post) {
            $formatted_posts[] = array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'content' => $post->post_content,
                'excerpt' => $post->post_excerpt,
                'status' => $post->post_status,
                'date' => $post->post_date,
                'author' => $post->post_author,
                'type' => $post->post_type
            );
        }
        
        return array(
            'success' => true,
            'data' => $formatted_posts
        );
    }
    
    /**
     * Create post
     */
    public function create_post($params) {
        if (!current_user_can('edit_posts')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $title = $params['title'] ?? '';
        $content = $params['content'] ?? '';
        
        if (empty($title) || empty($content)) {
            return array('success' => false, 'message' => 'Title and content are required');
        }
        
        $post_data = array(
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => $params['status'] ?? 'draft',
            'post_type' => $params['post_type'] ?? 'post',
            'post_excerpt' => $params['excerpt'] ?? ''
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            return array('success' => false, 'message' => $post_id->get_error_message());
        }
        
        return array(
            'success' => true,
            'data' => array(
                'id' => $post_id,
                'message' => 'Post created successfully'
            )
        );
    }
    
    /**
     * Get post
     */
    public function get_post($params) {
        if (!current_user_can('read')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $post_id = $params['post_id'] ?? 0;
        
        if (empty($post_id)) {
            return array('success' => false, 'message' => 'Post ID is required');
        }
        
        $post = get_post($post_id);
        
        if (!$post) {
            return array('success' => false, 'message' => 'Post not found');
        }
        
        return array(
            'success' => true,
            'data' => array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'content' => $post->post_content,
                'excerpt' => $post->post_excerpt,
                'status' => $post->post_status,
                'date' => $post->post_date,
                'author' => $post->post_author,
                'type' => $post->post_type
            )
        );
    }
    
    /**
     * Update post
     */
    public function update_post($params) {
        if (!current_user_can('edit_posts')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $post_id = $params['post_id'] ?? 0;
        
        if (empty($post_id)) {
            return array('success' => false, 'message' => 'Post ID is required');
        }
        
        $post_data = array('ID' => $post_id);
        
        if (isset($params['title'])) {
            $post_data['post_title'] = $params['title'];
        }
        
        if (isset($params['content'])) {
            $post_data['post_content'] = $params['content'];
        }
        
        if (isset($params['status'])) {
            $post_data['post_status'] = $params['status'];
        }
        
        if (isset($params['excerpt'])) {
            $post_data['post_excerpt'] = $params['excerpt'];
        }
        
        $result = wp_update_post($post_data);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'data' => array(
                'id' => $post_id,
                'message' => 'Post updated successfully'
            )
        );
    }
    
    /**
     * List users
     */
    public function list_users($params) {
        if (!current_user_can('list_users')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $args = array(
            'role' => $params['role'] ?? '',
            'number' => $params['number'] ?? 10
        );
        
        $users = get_users($args);
        $formatted_users = array();
        
        foreach ($users as $user) {
            $formatted_users[] = array(
                'id' => $user->ID,
                'username' => $user->user_login,
                'email' => $user->user_email,
                'display_name' => $user->display_name,
                'roles' => $user->roles,
                'registered' => $user->user_registered
            );
        }
        
        return array(
            'success' => true,
            'data' => $formatted_users
        );
    }
    
    /**
     * Get plugins
     */
    public function get_plugins($params) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugins = get_plugins();
        $formatted_plugins = array();
        
        foreach ($plugins as $plugin_file => $plugin_data) {
            $formatted_plugins[] = array(
                'file' => $plugin_file,
                'name' => $plugin_data['Name'],
                'description' => $plugin_data['Description'],
                'version' => $plugin_data['Version'],
                'author' => $plugin_data['Author'],
                'active' => is_plugin_active($plugin_file)
            );
        }
        
        return array(
            'success' => true,
            'data' => $formatted_plugins
        );
    }
    
    /**
     * Get abilities manager
     */
    public function get_abilities_manager() {
        return $this->abilities_manager;
    }
}
