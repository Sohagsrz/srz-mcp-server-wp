<?php
/*
 * Example Extension for SRZ MCP Server WP
 * 
 * This file demonstrates how to create an extension for the SRZ MCP Server plugin.
 * Copy this file and modify it to create your own extension.
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Example Extension Class
 */
class SRZ_MCP_Example_Extension {
    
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
        // Register the extension
        add_filter('srz_mcp_server_extensions', array($this, 'register_extension'));
        
        // Register abilities when abilities API is initialized
        add_action('abilities_api_init', array($this, 'register_abilities'));
        
        // Add admin menu item
        add_action('srz_mcp_server_admin_menu', array($this, 'add_admin_menu'));
    }
    
    /**
     * Register the extension
     */
    public function register_extension($extensions) {
        $extensions['example-extension'] = array(
            'name' => 'Example Extension',
            'description' => 'Demonstrates how to create an extension for SRZ MCP Server',
            'version' => '1.0.0',
            'author' => 'Your Name',
            'load_abilities' => array($this, 'load_abilities'),
            'settings' => array(
                'enable_feature' => true,
                'custom_setting' => 'default_value'
            )
        );
        
        return $extensions;
    }
    
    /**
     * Register abilities
     */
    public function register_abilities() {
        if (!function_exists('wp_register_ability')) {
            return;
        }
        
        // Example ability: Get custom data
        wp_register_ability(
            'srz-mcp-server/example/get-custom-data',
            array(
                'label' => __('Get Custom Data', 'srz-mcp-server-wp'),
                'description' => __('Retrieves custom data from the example extension', 'srz-mcp-server-wp'),
                'category' => 'example',
                'permissions' => array('read'),
                'inputs' => array(
                    'data_type' => array(
                        'type' => 'string',
                        'description' => __('Type of data to retrieve', 'srz-mcp-server-wp'),
                        'required' => true,
                        'enum' => array('posts', 'users', 'settings')
                    ),
                    'limit' => array(
                        'type' => 'integer',
                        'description' => __('Number of items to retrieve', 'srz-mcp-server-wp'),
                        'default' => 10,
                        'minimum' => 1,
                        'maximum' => 100
                    )
                ),
                'outputs' => array(
                    'data' => array(
                        'type' => 'array',
                        'description' => __('The requested data', 'srz-mcp-server-wp')
                    ),
                    'count' => array(
                        'type' => 'integer',
                        'description' => __('Number of items returned', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_custom_data')
        );
        
        // Example ability: Update custom settings
        wp_register_ability(
            'srz-mcp-server/example/update-settings',
            array(
                'label' => __('Update Custom Settings', 'srz-mcp-server-wp'),
                'description' => __('Updates custom settings for the example extension', 'srz-mcp-server-wp'),
                'category' => 'example',
                'permissions' => array('manage_options'),
                'inputs' => array(
                    'settings' => array(
                        'type' => 'object',
                        'description' => __('Settings to update', 'srz-mcp-server-wp'),
                        'required' => true,
                        'properties' => array(
                            'enable_feature' => array(
                                'type' => 'boolean',
                                'description' => __('Enable custom feature', 'srz-mcp-server-wp')
                            ),
                            'custom_setting' => array(
                                'type' => 'string',
                                'description' => __('Custom setting value', 'srz-mcp-server-wp')
                            )
                        )
                    )
                ),
                'outputs' => array(
                    'success' => array(
                        'type' => 'boolean',
                        'description' => __('Whether the update was successful', 'srz-mcp-server-wp')
                    ),
                    'updated_settings' => array(
                        'type' => 'object',
                        'description' => __('The updated settings', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'update_settings')
        );
    }
    
    /**
     * Load abilities (called by the extension system)
     */
    public function load_abilities($abilities_manager) {
        // This method is called when the extension is loaded
        // You can use it to register abilities dynamically or perform setup tasks
        
        // Example: Log that the extension is loaded
        error_log('Example Extension loaded successfully');
    }
    
    /**
     * Get custom data
     */
    public function get_custom_data($args = array()) {
        $data_type = isset($args['data_type']) ? $args['data_type'] : 'posts';
        $limit = isset($args['limit']) ? intval($args['limit']) : 10;
        
        $data = array();
        
        switch ($data_type) {
            case 'posts':
                $posts = get_posts(array(
                    'posts_per_page' => $limit,
                    'post_status' => 'publish'
                ));
                
                foreach ($posts as $post) {
                    $data[] = array(
                        'id' => $post->ID,
                        'title' => $post->post_title,
                        'date' => $post->post_date,
                        'url' => get_permalink($post->ID)
                    );
                }
                break;
                
            case 'users':
                $users = get_users(array(
                    'number' => $limit
                ));
                
                foreach ($users as $user) {
                    $data[] = array(
                        'id' => $user->ID,
                        'username' => $user->user_login,
                        'display_name' => $user->display_name,
                        'email' => $user->user_email
                    );
                }
                break;
                
            case 'settings':
                $settings = get_option('example_extension_settings', array());
                $data = $settings;
                break;
                
            default:
                return new \WP_Error('invalid_data_type', __('Invalid data type specified.', 'srz-mcp-server-wp'));
        }
        
        return array(
            'data' => $data,
            'count' => count($data)
        );
    }
    
    /**
     * Update settings
     */
    public function update_settings($args = array()) {
        if (!isset($args['settings'])) {
            return new \WP_Error('missing_settings', __('Settings are required.', 'srz-mcp-server-wp'));
        }
        
        $settings = $args['settings'];
        $current_settings = get_option('example_extension_settings', array());
        
        // Merge with current settings
        $updated_settings = array_merge($current_settings, $settings);
        
        // Update the option
        $result = update_option('example_extension_settings', $updated_settings);
        
        return array(
            'success' => $result,
            'updated_settings' => $updated_settings
        );
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu($admin_instance) {
        add_submenu_page(
            'srz-mcp-server',
            __('Example Extension', 'srz-mcp-server-wp'),
            __('Example Extension', 'srz-mcp-server-wp'),
            'manage_options',
            'srz-mcp-server-example',
            array($this, 'admin_page')
        );
    }
    
    /**
     * Admin page
     */
    public function admin_page() {
        $settings = get_option('example_extension_settings', array());
        ?>
        <div class="wrap">
            <h1><?php _e('Example Extension Settings', 'srz-mcp-server-wp'); ?></h1>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('example_extension_settings');
                do_settings_sections('example_extension_settings');
                ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable Feature', 'srz-mcp-server-wp'); ?></th>
                        <td>
                            <input type="checkbox" name="example_extension_settings[enable_feature]" value="1" <?php checked(isset($settings['enable_feature']) ? $settings['enable_feature'] : false, 1); ?> />
                            <p class="description"><?php _e('Enable the custom feature.', 'srz-mcp-server-wp'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Custom Setting', 'srz-mcp-server-wp'); ?></th>
                        <td>
                            <input type="text" name="example_extension_settings[custom_setting]" value="<?php echo esc_attr(isset($settings['custom_setting']) ? $settings['custom_setting'] : ''); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter a custom setting value.', 'srz-mcp-server-wp'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
            
            <div class="example-extension-info">
                <h3><?php _e('Available Abilities', 'srz-mcp-server-wp'); ?></h3>
                <ul>
                    <li><strong>srz-mcp-server-example-get-custom-data</strong> - <?php _e('Retrieves custom data from the extension', 'srz-mcp-server-wp'); ?></li>
                    <li><strong>srz-mcp-server-example-update-settings</strong> - <?php _e('Updates extension settings', 'srz-mcp-server-wp'); ?></li>
                </ul>
                
                <h3><?php _e('Usage Examples', 'srz-mcp-server-wp'); ?></h3>
                <p><?php _e('You can use these abilities in your AI clients:', 'srz-mcp-server-wp'); ?></p>
                <ul>
                    <li><?php _e('"Get custom data for posts with a limit of 5"', 'srz-mcp-server-wp'); ?></li>
                    <li><?php _e('"Update the custom setting to \'new value\'"', 'srz-mcp-server-wp'); ?></li>
                </ul>
            </div>
        </div>
        <?php
    }
}

// Initialize the extension
new SRZ_MCP_Example_Extension();
