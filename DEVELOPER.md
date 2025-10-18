# SRZ MCP Server WP - Developer Documentation

## Overview

SRZ MCP Server WP is a WordPress plugin that creates an MCP (Model Context Protocol) server, allowing AI clients to interact with WordPress sites through a structured, secure API. The plugin is built with extensibility in mind, enabling other plugins to add their own abilities and functionality.

## Architecture

### Core Components

1. **Core** (`SRZ_MCP_Server\Core\Core`) - Main functionality and REST API handling
2. **Abilities Manager** (`SRZ_MCP_Server\Core\Abilities_Manager`) - Manages ability registration and execution
3. **Hooks Manager** (`SRZ_MCP_Server\Core\Hooks_Manager`) - Provides extensibility hooks and filters
4. **Admin Interface** (`SRZ_MCP_Server\Admin\Admin`) - WordPress admin interface
5. **WooCommerce Integration** (`SRZ_MCP_Server\WooCommerce\WooCommerce_Integration`) - E-commerce abilities

### File Structure

```
srz-mcp-server-wp/
├── srz-mcp-server-wp.php          # Main plugin file
├── includes/
│   ├── Core/
│   │   ├── Core.php               # Core functionality
│   │   ├── Abilities_Manager.php  # Ability management
│   │   └── Hooks_Manager.php      # Extensibility system
│   ├── Admin/
│   │   └── Admin.php              # Admin interface
│   └── WooCommerce/
│       └── WooCommerce_Integration.php # WooCommerce abilities
├── assets/
│   ├── css/
│   │   └── admin.css              # Admin styles
│   └── js/
│       └── admin.js               # Admin JavaScript
├── examples/
│   ├── example-extension.php      # Example extension
│   ├── vscode-mcp-config.json     # VS Code configuration
│   ├── claude-desktop-config.json # Claude Desktop configuration
│   └── postman-collection.json    # Postman testing collection
├── languages/                     # Translation files
├── templates/                     # Template files
└── README.md                      # User documentation
```

## Creating Extensions

### Basic Extension Structure

```php
<?php
class My_Plugin_MCP_Extension {
    
    public function __construct() {
        add_filter('srz_mcp_server_extensions', array($this, 'register_extension'));
        add_action('abilities_api_init', array($this, 'register_abilities'));
    }
    
    public function register_extension($extensions) {
        $extensions['my-plugin'] = array(
            'name' => 'My Plugin Extension',
            'description' => 'Adds MCP abilities for My Plugin',
            'version' => '1.0.0',
            'author' => 'Your Name',
            'load_abilities' => array($this, 'load_abilities')
        );
        return $extensions;
    }
    
    public function register_abilities() {
        wp_register_ability(
            'srz-mcp-server/my-plugin/my-ability',
            array(
                'label' => 'My Ability',
                'description' => 'Does something useful',
                'category' => 'my-plugin',
                'permissions' => array('read'),
                'inputs' => array(
                    'param1' => array(
                        'type' => 'string',
                        'description' => 'Parameter description',
                        'required' => true
                    )
                ),
                'outputs' => array(
                    'result' => array(
                        'type' => 'string',
                        'description' => 'Result description'
                    )
                )
            ),
            array($this, 'my_ability_callback')
        );
    }
    
    public function my_ability_callback($args) {
        // Your ability logic here
        return array('result' => 'success');
    }
}

new My_Plugin_MCP_Extension();
```

### Extension Registration

Extensions are registered using the `srz_mcp_server_extensions` filter:

```php
add_filter('srz_mcp_server_extensions', function($extensions) {
    $extensions['my-extension'] = array(
        'name' => 'Extension Name',
        'description' => 'Extension description',
        'version' => '1.0.0',
        'author' => 'Author Name',
        'load_abilities' => 'callback_function',
        'settings' => array(
            'setting1' => 'default_value'
        )
    );
    return $extensions;
});
```

## Ability Development

### Ability Structure

Each ability must have the following structure:

```php
wp_register_ability(
    'srz-mcp-server/namespace/ability-name',
    array(
        'label' => 'Human-readable name',
        'description' => 'Detailed description',
        'category' => 'category-name',
        'permissions' => array('capability1', 'capability2'),
        'inputs' => array(
            'param_name' => array(
                'type' => 'string|integer|boolean|array|object',
                'description' => 'Parameter description',
                'required' => true|false,
                'default' => 'default_value',
                'enum' => array('option1', 'option2'), // For string types
                'minimum' => 0, // For integer types
                'maximum' => 100, // For integer types
                'properties' => array() // For object types
            )
        ),
        'outputs' => array(
            'output_name' => array(
                'type' => 'string|integer|boolean|array|object',
                'description' => 'Output description'
            )
        )
    ),
    'callback_function'
);
```

### Input Types

- **string**: Text input
- **integer**: Numeric input
- **boolean**: True/false input
- **array**: List of items
- **object**: Key-value pairs

### Categories

Use descriptive categories for your abilities:
- `site` - Site information
- `content` - Content management
- `users` - User management
- `system` - System information
- `woocommerce` - E-commerce functionality
- `custom` - Custom plugin functionality

### Permissions

Always specify appropriate WordPress capabilities:
- `read` - Basic read access
- `edit_posts` - Content editing
- `manage_options` - Settings management
- `list_users` - User management
- `activate_plugins` - Plugin management

## Hooks and Filters

### Available Hooks

#### Extension Hooks
- `srz_mcp_server_extensions` - Register extensions
- `srz_mcp_server_extension_data` - Modify extension data
- `srz_mcp_server_validate_extension` - Validate extensions
- `srz_mcp_server_extension_activated` - Extension activated
- `srz_mcp_server_extension_deactivated` - Extension deactivated

#### Ability Hooks
- `srz_mcp_server_ability_data` - Modify ability data
- `srz_mcp_server_ability_permissions` - Modify permissions
- `srz_mcp_server_ability_inputs` - Modify inputs
- `srz_mcp_server_ability_outputs` - Modify outputs
- `srz_mcp_server_before_ability_execution` - Before execution
- `srz_mcp_server_after_ability_execution` - After execution
- `srz_mcp_server_ability_result` - Modify results

#### Admin Hooks
- `srz_mcp_server_admin_menu` - Add admin menu items
- `srz_mcp_server_admin_pages` - Add admin pages
- `srz_mcp_server_admin_settings` - Modify settings
- `srz_mcp_server_admin_notices` - Add admin notices

#### REST API Hooks
- `srz_mcp_server_request_data` - Modify requests
- `srz_mcp_server_response_data` - Modify responses
- `srz_mcp_server_rest_endpoints` - Add endpoints
- `srz_mcp_server_auth_check` - Modify authentication

### Example Hook Usage

```php
// Modify ability permissions
add_filter('srz_mcp_server_ability_permissions', function($permissions, $ability_id) {
    if ($ability_id === 'srz-mcp-server/my-plugin/my-ability') {
        $permissions[] = 'custom_capability';
    }
    return $permissions;
}, 10, 2);

// Log ability execution
add_action('srz_mcp_server_after_ability_execution', function($ability_id, $arguments, $result, $user_id) {
    error_log("Ability {$ability_id} executed by user {$user_id}");
}, 10, 4);

// Modify ability results
add_filter('srz_mcp_server_ability_result', function($result, $ability_id, $arguments) {
    if ($ability_id === 'srz-mcp-server/my-plugin/my-ability') {
        $result['execution_time'] = microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
    }
    return $result;
}, 10, 3);
```

## Security Considerations

### Permission Checks

Always validate user permissions:

```php
public function my_ability_callback($args) {
    // Check permissions
    if (!current_user_can('required_capability')) {
        return new WP_Error('insufficient_permissions', 'Insufficient permissions');
    }
    
    // Validate input
    if (!isset($args['required_param'])) {
        return new WP_Error('missing_parameter', 'Required parameter missing');
    }
    
    // Sanitize input
    $param = sanitize_text_field($args['required_param']);
    
    // Your logic here
    
    return array('result' => 'success');
}
```

### Input Validation

Always validate and sanitize inputs:

```php
// Validate required parameters
if (!isset($args['required_param'])) {
    return new WP_Error('missing_parameter', 'Required parameter missing');
}

// Sanitize text inputs
$text_param = sanitize_text_field($args['text_param']);

// Validate integer inputs
$int_param = intval($args['int_param']);
if ($int_param < 0 || $int_param > 100) {
    return new WP_Error('invalid_parameter', 'Parameter out of range');
}

// Validate array inputs
if (!is_array($args['array_param'])) {
    return new WP_Error('invalid_parameter', 'Parameter must be an array');
}
```

### Output Sanitization

Sanitize outputs before returning:

```php
return array(
    'text_output' => sanitize_text_field($text_output),
    'html_output' => wp_kses_post($html_output),
    'url_output' => esc_url($url_output)
);
```

## Testing

### Unit Testing

Create unit tests for your abilities:

```php
class Test_My_Ability extends WP_UnitTestCase {
    
    public function test_my_ability_success() {
        $extension = new My_Plugin_MCP_Extension();
        $result = $extension->my_ability_callback(array('param1' => 'test'));
        
        $this->assertNotInstanceOf('WP_Error', $result);
        $this->assertEquals('success', $result['result']);
    }
    
    public function test_my_ability_missing_parameter() {
        $extension = new My_Plugin_MCP_Extension();
        $result = $extension->my_ability_callback(array());
        
        $this->assertInstanceOf('WP_Error', $result);
        $this->assertEquals('missing_parameter', $result->get_error_code());
    }
}
```

### Integration Testing

Test with Postman or similar tools:

```json
{
    "jsonrpc": "2.0",
    "method": "tools/call",
    "params": {
        "name": "srz-mcp-server-my-plugin-my-ability",
        "arguments": {
            "param1": "test_value"
        }
    }
}
```

## Best Practices

### Code Organization

1. **Namespace your abilities**: Use `srz-mcp-server/your-plugin/ability-name`
2. **Group related abilities**: Use consistent categories
3. **Document everything**: Provide clear descriptions and examples
4. **Handle errors gracefully**: Always return appropriate error messages

### Performance

1. **Cache expensive operations**: Use WordPress transients for heavy operations
2. **Limit result sets**: Always provide pagination options
3. **Optimize database queries**: Use proper indexing and query optimization
4. **Monitor execution time**: Log slow operations

### User Experience

1. **Provide clear error messages**: Help users understand what went wrong
2. **Include examples**: Show users how to use your abilities
3. **Validate inputs**: Prevent invalid data from causing issues
4. **Return consistent formats**: Maintain predictable output structures

## Debugging

### Enable Logging

```php
// Add to your extension
add_action('srz_mcp_server_after_ability_execution', function($ability_id, $arguments, $result, $user_id) {
    if (strpos($ability_id, 'srz-mcp-server/my-plugin/') === 0) {
        error_log("My Plugin Ability: {$ability_id} executed with result: " . print_r($result, true));
    }
}, 10, 4);
```

### Debug Mode

Enable debug mode in WordPress:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### Common Issues

1. **Ability not found**: Check ability ID format and registration
2. **Permission denied**: Verify user capabilities
3. **Invalid input**: Check input validation logic
4. **Memory issues**: Monitor memory usage in large operations

## Contributing

### Code Standards

Follow WordPress coding standards:
- Use WordPress functions and APIs
- Follow naming conventions
- Include proper documentation
- Write unit tests

### Pull Requests

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

### Reporting Issues

Include:
- WordPress version
- Plugin version
- Error messages
- Steps to reproduce
- Expected behavior

## Resources

- [WordPress Plugin API](https://developer.wordpress.org/plugins/)
- [WordPress REST API](https://developer.wordpress.org/rest-api/)
- [Model Context Protocol](https://modelcontextprotocol.io/)
- [WooCommerce API](https://woocommerce.github.io/woocommerce-rest-api-docs/)

## Support

For support and questions:
- Check the troubleshooting section in README.md
- Review the WordPress Abilities API documentation
- Check the MCP Adapter documentation
- Open an issue on GitHub
