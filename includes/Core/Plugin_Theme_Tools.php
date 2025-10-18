<?php
/**
 * Plugin & Theme Tools Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Plugin_Theme_Tools {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register plugin and theme management abilities
     */
    private function register_abilities() {
        // Plugin management abilities
        $this->abilities_manager->register_ability('plugins/list', array(
            'name' => 'List All Plugins',
            'description' => 'Lists all installed plugins with their status, version, and details',
            'handler' => array($this, 'list_plugins')
        ));
        
        $this->abilities_manager->register_ability('plugins/activate', array(
            'name' => 'Activate Plugin',
            'description' => 'Activates a specific plugin',
            'handler' => array($this, 'activate_plugin')
        ));
        
        $this->abilities_manager->register_ability('plugins/deactivate', array(
            'name' => 'Deactivate Plugin',
            'description' => 'Deactivates a specific plugin',
            'handler' => array($this, 'deactivate_plugin')
        ));
        
        $this->abilities_manager->register_ability('plugins/install', array(
            'name' => 'Install Plugin',
            'description' => 'Installs a plugin from WordPress.org repository or ZIP file',
            'handler' => array($this, 'install_plugin')
        ));
        
        $this->abilities_manager->register_ability('plugins/delete', array(
            'name' => 'Delete Plugin',
            'description' => 'Deletes a plugin from the system',
            'handler' => array($this, 'delete_plugin')
        ));
        
        $this->abilities_manager->register_ability('plugins/update', array(
            'name' => 'Update Plugin',
            'description' => 'Updates a plugin to the latest version',
            'handler' => array($this, 'update_plugin')
        ));
        
        $this->abilities_manager->register_ability('plugins/bulk-update', array(
            'name' => 'Bulk Update Plugins',
            'description' => 'Updates multiple plugins at once',
            'handler' => array($this, 'bulk_update_plugins')
        ));
        
        $this->abilities_manager->register_ability('plugins/check-updates', array(
            'name' => 'Check Plugin Updates',
            'description' => 'Checks for available plugin updates',
            'handler' => array($this, 'check_plugin_updates')
        ));
        
        $this->abilities_manager->register_ability('plugins/conflict-test', array(
            'name' => 'Test Plugin Conflicts',
            'description' => 'Tests for conflicts between plugins',
            'handler' => array($this, 'test_plugin_conflicts')
        ));
        
        $this->abilities_manager->register_ability('plugins/cleanup', array(
            'name' => 'Cleanup Unused Plugins',
            'description' => 'Identifies and optionally removes unused plugins',
            'handler' => array($this, 'cleanup_unused_plugins')
        ));
        
        // Theme management abilities
        $this->abilities_manager->register_ability('themes/list', array(
            'name' => 'List All Themes',
            'description' => 'Lists all installed themes with their details',
            'handler' => array($this, 'list_themes')
        ));
        
        $this->abilities_manager->register_ability('themes/activate', array(
            'name' => 'Activate Theme',
            'description' => 'Activates a specific theme',
            'handler' => array($this, 'activate_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/install', array(
            'name' => 'Install Theme',
            'description' => 'Installs a theme from WordPress.org repository or ZIP file',
            'handler' => array($this, 'install_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/delete', array(
            'name' => 'Delete Theme',
            'description' => 'Deletes a theme from the system',
            'handler' => array($this, 'delete_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/update', array(
            'name' => 'Update Theme',
            'description' => 'Updates a theme to the latest version',
            'handler' => array($this, 'update_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/check-updates', array(
            'name' => 'Check Theme Updates',
            'description' => 'Checks for available theme updates',
            'handler' => array($this, 'check_theme_updates')
        ));
        
        $this->abilities_manager->register_ability('themes/preview', array(
            'name' => 'Preview Theme',
            'description' => 'Creates a safe preview of a theme without activating it',
            'handler' => array($this, 'preview_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/customize', array(
            'name' => 'Customize Theme',
            'description' => 'Opens theme customizer for the active theme',
            'handler' => array($this, 'customize_theme')
        ));
        
        $this->abilities_manager->register_ability('themes/export-customizations', array(
            'name' => 'Export Theme Customizations',
            'description' => 'Exports theme customizations and settings',
            'handler' => array($this, 'export_theme_customizations')
        ));
        
        $this->abilities_manager->register_ability('themes/import-customizations', array(
            'name' => 'Import Theme Customizations',
            'description' => 'Imports theme customizations and settings',
            'handler' => array($this, 'import_theme_customizations')
        ));
    }
    
    /**
     * List all plugins
     */
    public function list_plugins($params) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());
        $plugin_updates = get_site_transient('update_plugins');
        
        $formatted_plugins = array();
        
        foreach ($plugins as $plugin_file => $plugin_data) {
            $is_active = in_array($plugin_file, $active_plugins);
            $has_update = false;
            
            if ($plugin_updates && isset($plugin_updates->response[$plugin_file])) {
                $has_update = true;
            }
            
            $formatted_plugins[] = array(
                'file' => $plugin_file,
                'name' => $plugin_data['Name'],
                'description' => $plugin_data['Description'],
                'version' => $plugin_data['Version'],
                'author' => $plugin_data['Author'],
                'author_uri' => $plugin_data['AuthorURI'],
                'plugin_uri' => $plugin_data['PluginURI'],
                'text_domain' => $plugin_data['TextDomain'],
                'domain_path' => $plugin_data['DomainPath'],
                'network' => $plugin_data['Network'],
                'requires_wp' => $plugin_data['RequiresWP'],
                'tested_wp' => $plugin_data['TestedUpTo'],
                'requires_php' => $plugin_data['RequiresPHP'],
                'active' => $is_active,
                'has_update' => $has_update,
                'update_info' => $has_update ? $plugin_updates->response[$plugin_file] : null
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'total' => count($plugins),
                'active' => count($active_plugins),
                'inactive' => count($plugins) - count($active_plugins),
                'plugins' => $formatted_plugins
            )
        );
    }
    
    /**
     * Activate a plugin
     */
    public function activate_plugin($params) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_file = $params['plugin_file'] ?? '';
        
        if (empty($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin file is required');
        }
        
        if (!file_exists(WP_PLUGIN_DIR . '/' . $plugin_file)) {
            return array('success' => false, 'message' => 'Plugin file not found');
        }
        
        $result = activate_plugin($plugin_file);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Plugin activated successfully',
            'data' => array('plugin_file' => $plugin_file)
        );
    }
    
    /**
     * Deactivate a plugin
     */
    public function deactivate_plugin($params) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_file = $params['plugin_file'] ?? '';
        
        if (empty($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin file is required');
        }
        
        if (!is_plugin_active($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin is not active');
        }
        
        deactivate_plugins($plugin_file);
        
        return array(
            'success' => true,
            'message' => 'Plugin deactivated successfully',
            'data' => array('plugin_file' => $plugin_file)
        );
    }
    
    /**
     * Install a plugin
     */
    public function install_plugin($params) {
        if (!current_user_can('install_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_slug = $params['plugin_slug'] ?? '';
        $plugin_url = $params['plugin_url'] ?? '';
        
        if (empty($plugin_slug) && empty($plugin_url)) {
            return array('success' => false, 'message' => 'Plugin slug or URL is required');
        }
        
        require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        
        if (!empty($plugin_url)) {
            // Install from URL
            $upgrader = new \Plugin_Upgrader();
            $result = $upgrader->install($plugin_url);
        } else {
            // Install from WordPress.org
            $api = plugins_api('plugin_information', array('slug' => $plugin_slug));
            
            if (is_wp_error($api)) {
                return array('success' => false, 'message' => $api->get_error_message());
            }
            
            $upgrader = new \Plugin_Upgrader();
            $result = $upgrader->install($api->download_link);
        }
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Plugin installed successfully',
            'data' => array(
                'plugin_slug' => $plugin_slug,
                'plugin_url' => $plugin_url
            )
        );
    }
    
    /**
     * Delete a plugin
     */
    public function delete_plugin($params) {
        if (!current_user_can('delete_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_file = $params['plugin_file'] ?? '';
        
        if (empty($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin file is required');
        }
        
        if (is_plugin_active($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin must be deactivated before deletion');
        }
        
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
        
        $deleted = delete_plugins(array($plugin_file));
        
        if (is_wp_error($deleted)) {
            return array('success' => false, 'message' => $deleted->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Plugin deleted successfully',
            'data' => array('plugin_file' => $plugin_file)
        );
    }
    
    /**
     * Update a plugin
     */
    public function update_plugin($params) {
        if (!current_user_can('update_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_file = $params['plugin_file'] ?? '';
        
        if (empty($plugin_file)) {
            return array('success' => false, 'message' => 'Plugin file is required');
        }
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        
        $upgrader = new \Plugin_Upgrader();
        $result = $upgrader->upgrade($plugin_file);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Plugin updated successfully',
            'data' => array('plugin_file' => $plugin_file)
        );
    }
    
    /**
     * Bulk update plugins
     */
    public function bulk_update_plugins($params) {
        if (!current_user_can('update_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugin_files = $params['plugin_files'] ?? array();
        
        if (empty($plugin_files)) {
            return array('success' => false, 'message' => 'Plugin files array is required');
        }
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        
        $upgrader = new \Plugin_Upgrader();
        $results = array();
        
        foreach ($plugin_files as $plugin_file) {
            $result = $upgrader->upgrade($plugin_file);
            $results[$plugin_file] = is_wp_error($result) ? $result->get_error_message() : 'Updated successfully';
        }
        
        return array(
            'success' => true,
            'message' => 'Bulk update completed',
            'data' => array('results' => $results)
        );
    }
    
    /**
     * Check for plugin updates
     */
    public function check_plugin_updates($params) {
        if (!current_user_can('update_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        wp_update_plugins();
        
        $plugin_updates = get_site_transient('update_plugins');
        $updates_available = array();
        
        if ($plugin_updates && isset($plugin_updates->response)) {
            foreach ($plugin_updates->response as $plugin_file => $update_data) {
                $updates_available[] = array(
                    'plugin_file' => $plugin_file,
                    'new_version' => $update_data->new_version,
                    'package' => $update_data->package,
                    'url' => $update_data->url,
                    'slug' => $update_data->slug
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'updates_available' => count($updates_available),
                'plugins' => $updates_available
            )
        );
    }
    
    /**
     * Test plugin conflicts
     */
    public function test_plugin_conflicts($params) {
        if (!current_user_can('activate_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $active_plugins = get_option('active_plugins', array());
        $conflicts = array();
        
        // Simple conflict detection based on common patterns
        foreach ($active_plugins as $plugin1) {
            foreach ($active_plugins as $plugin2) {
                if ($plugin1 !== $plugin2) {
                    // Check for common conflict patterns
                    $plugin1_data = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin1);
                    $plugin2_data = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin2);
                    
                    // Check for similar functionality
                    if (stripos($plugin1_data['Name'], 'cache') !== false && 
                        stripos($plugin2_data['Name'], 'cache') !== false) {
                        $conflicts[] = array(
                            'plugin1' => $plugin1_data['Name'],
                            'plugin2' => $plugin2_data['Name'],
                            'type' => 'Cache conflict'
                        );
                    }
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'conflicts_found' => count($conflicts),
                'conflicts' => $conflicts
            )
        );
    }
    
    /**
     * Cleanup unused plugins
     */
    public function cleanup_unused_plugins($params) {
        if (!current_user_can('delete_plugins')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $plugins = get_plugins();
        $active_plugins = get_option('active_plugins', array());
        $unused_plugins = array();
        
        foreach ($plugins as $plugin_file => $plugin_data) {
            if (!in_array($plugin_file, $active_plugins)) {
                // Check if plugin was last activated recently
                $last_activated = get_option('srz_mcp_plugin_last_activated_' . md5($plugin_file), 0);
                $days_since_activation = (time() - $last_activated) / DAY_IN_SECONDS;
                
                if ($days_since_activation > 30) { // 30 days threshold
                    $unused_plugins[] = array(
                        'file' => $plugin_file,
                        'name' => $plugin_data['Name'],
                        'days_inactive' => round($days_since_activation)
                    );
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'unused_plugins' => count($unused_plugins),
                'plugins' => $unused_plugins
            )
        );
    }
    
    /**
     * List all themes
     */
    public function list_themes($params) {
        if (!current_user_can('switch_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $themes = wp_get_themes();
        $current_theme = wp_get_theme();
        $theme_updates = get_site_transient('update_themes');
        
        $formatted_themes = array();
        
        foreach ($themes as $theme_slug => $theme) {
            $is_active = ($theme_slug === $current_theme->get_stylesheet());
            $has_update = false;
            
            if ($theme_updates && isset($theme_updates->response[$theme_slug])) {
                $has_update = true;
            }
            
            $formatted_themes[] = array(
                'slug' => $theme_slug,
                'name' => $theme->get('Name'),
                'description' => $theme->get('Description'),
                'version' => $theme->get('Version'),
                'author' => $theme->get('Author'),
                'author_uri' => $theme->get('AuthorURI'),
                'template' => $theme->get_template(),
                'stylesheet' => $theme->get_stylesheet(),
                'screenshot' => $theme->get_screenshot(),
                'active' => $is_active,
                'has_update' => $has_update,
                'update_info' => $has_update ? $theme_updates->response[$theme_slug] : null
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'total' => count($themes),
                'current_theme' => $current_theme->get_stylesheet(),
                'themes' => $formatted_themes
            )
        );
    }
    
    /**
     * Activate a theme
     */
    public function activate_theme($params) {
        if (!current_user_can('switch_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_slug = $params['theme_slug'] ?? '';
        
        if (empty($theme_slug)) {
            return array('success' => false, 'message' => 'Theme slug is required');
        }
        
        $theme = wp_get_theme($theme_slug);
        
        if (!$theme->exists()) {
            return array('success' => false, 'message' => 'Theme not found');
        }
        
        $result = switch_theme($theme_slug);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Theme activated successfully',
            'data' => array(
                'theme_slug' => $theme_slug,
                'theme_name' => $theme->get('Name')
            )
        );
    }
    
    /**
     * Install a theme
     */
    public function install_theme($params) {
        if (!current_user_can('install_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_slug = $params['theme_slug'] ?? '';
        $theme_url = $params['theme_url'] ?? '';
        
        if (empty($theme_slug) && empty($theme_url)) {
            return array('success' => false, 'message' => 'Theme slug or URL is required');
        }
        
        require_once ABSPATH . 'wp-admin/includes/theme-install.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        require_once ABSPATH . 'wp-admin/includes/theme.php';
        
        if (!empty($theme_url)) {
            // Install from URL
            $upgrader = new \Theme_Upgrader();
            $result = $upgrader->install($theme_url);
        } else {
            // Install from WordPress.org
            $api = themes_api('theme_information', array('slug' => $theme_slug));
            
            if (is_wp_error($api)) {
                return array('success' => false, 'message' => $api->get_error_message());
            }
            
            $upgrader = new \Theme_Upgrader();
            $result = $upgrader->install($api->download_link);
        }
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Theme installed successfully',
            'data' => array(
                'theme_slug' => $theme_slug,
                'theme_url' => $theme_url
            )
        );
    }
    
    /**
     * Delete a theme
     */
    public function delete_theme($params) {
        if (!current_user_can('delete_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_slug = $params['theme_slug'] ?? '';
        
        if (empty($theme_slug)) {
            return array('success' => false, 'message' => 'Theme slug is required');
        }
        
        $current_theme = wp_get_theme();
        
        if ($theme_slug === $current_theme->get_stylesheet()) {
            return array('success' => false, 'message' => 'Cannot delete active theme');
        }
        
        require_once ABSPATH . 'wp-admin/includes/theme.php';
        
        $deleted = delete_theme($theme_slug);
        
        if (is_wp_error($deleted)) {
            return array('success' => false, 'message' => $deleted->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Theme deleted successfully',
            'data' => array('theme_slug' => $theme_slug)
        );
    }
    
    /**
     * Update a theme
     */
    public function update_theme($params) {
        if (!current_user_can('update_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_slug = $params['theme_slug'] ?? '';
        
        if (empty($theme_slug)) {
            return array('success' => false, 'message' => 'Theme slug is required');
        }
        
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
        
        $upgrader = new \Theme_Upgrader();
        $result = $upgrader->upgrade($theme_slug);
        
        if (is_wp_error($result)) {
            return array('success' => false, 'message' => $result->get_error_message());
        }
        
        return array(
            'success' => true,
            'message' => 'Theme updated successfully',
            'data' => array('theme_slug' => $theme_slug)
        );
    }
    
    /**
     * Check for theme updates
     */
    public function check_theme_updates($params) {
        if (!current_user_can('update_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        wp_update_themes();
        
        $theme_updates = get_site_transient('update_themes');
        $updates_available = array();
        
        if ($theme_updates && isset($theme_updates->response)) {
            foreach ($theme_updates->response as $theme_slug => $update_data) {
                $updates_available[] = array(
                    'theme_slug' => $theme_slug,
                    'new_version' => $update_data['new_version'],
                    'package' => $update_data['package'],
                    'url' => $update_data['url']
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'updates_available' => count($updates_available),
                'themes' => $updates_available
            )
        );
    }
    
    /**
     * Preview a theme
     */
    public function preview_theme($params) {
        if (!current_user_can('switch_themes')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_slug = $params['theme_slug'] ?? '';
        
        if (empty($theme_slug)) {
            return array('success' => false, 'message' => 'Theme slug is required');
        }
        
        $theme = wp_get_theme($theme_slug);
        
        if (!$theme->exists()) {
            return array('success' => false, 'message' => 'Theme not found');
        }
        
        // Create a preview URL
        $preview_url = add_query_arg(array(
            'preview' => 1,
            'template' => $theme->get_template(),
            'stylesheet' => $theme->get_stylesheet(),
            'preview_iframe' => 1,
            'TB_iframe' => 'true'
        ), home_url());
        
        return array(
            'success' => true,
            'message' => 'Theme preview created',
            'data' => array(
                'theme_slug' => $theme_slug,
                'theme_name' => $theme->get('Name'),
                'preview_url' => $preview_url
            )
        );
    }
    
    /**
     * Customize theme
     */
    public function customize_theme($params) {
        if (!current_user_can('customize')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $customize_url = admin_url('customize.php');
        
        return array(
            'success' => true,
            'message' => 'Theme customizer URL generated',
            'data' => array(
                'customize_url' => $customize_url
            )
        );
    }
    
    /**
     * Export theme customizations
     */
    public function export_theme_customizations($params) {
        if (!current_user_can('customize')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $theme_mods = get_theme_mods();
        $custom_css = wp_get_custom_css();
        
        $export_data = array(
            'theme_mods' => $theme_mods,
            'custom_css' => $custom_css,
            'export_date' => current_time('mysql'),
            'theme' => wp_get_theme()->get_stylesheet()
        );
        
        return array(
            'success' => true,
            'message' => 'Theme customizations exported',
            'data' => $export_data
        );
    }
    
    /**
     * Import theme customizations
     */
    public function import_theme_customizations($params) {
        if (!current_user_can('customize')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $import_data = $params['import_data'] ?? array();
        
        if (empty($import_data)) {
            return array('success' => false, 'message' => 'Import data is required');
        }
        
        $imported = array();
        
        // Import theme mods
        if (isset($import_data['theme_mods'])) {
            foreach ($import_data['theme_mods'] as $key => $value) {
                set_theme_mod($key, $value);
                $imported[] = $key;
            }
        }
        
        // Import custom CSS
        if (isset($import_data['custom_css'])) {
            wp_update_custom_css_post($import_data['custom_css']);
            $imported[] = 'custom_css';
        }
        
        return array(
            'success' => true,
            'message' => 'Theme customizations imported successfully',
            'data' => array(
                'imported_items' => $imported
            )
        );
    }
}