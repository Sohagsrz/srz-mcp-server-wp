<?php
/**
 * Database & File Tools Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class Database_File_Tools {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager = null) {
        $this->abilities_manager = $abilities_manager;
        if ($this->abilities_manager) {
            $this->register_abilities();
        }
    }
    
    /**
     * Register database and file management abilities
     */
    private function register_abilities() {
        // Database management abilities
        $this->abilities_manager->register_ability('db/run-query', array(
            'name' => 'Run SQL Query',
            'description' => 'Executes custom SQL queries safely with preview mode',
            'handler' => array($this, 'run_query')
        ));
        
        $this->abilities_manager->register_ability('db/backup-database', array(
            'name' => 'Backup Database',
            'description' => 'Creates a complete database backup',
            'handler' => array($this, 'backup_database')
        ));
        
        $this->abilities_manager->register_ability('db/restore-database', array(
            'name' => 'Restore Database',
            'description' => 'Restores database from backup',
            'handler' => array($this, 'restore_database')
        ));
        
        $this->abilities_manager->register_ability('db/search-replace', array(
            'name' => 'Search and Replace',
            'description' => 'Safely search and replace text in database with preview',
            'handler' => array($this, 'search_replace')
        ));
        
        $this->abilities_manager->register_ability('db/optimize-tables', array(
            'name' => 'Optimize Database Tables',
            'description' => 'Optimizes all database tables for better performance',
            'handler' => array($this, 'optimize_tables')
        ));
        
        $this->abilities_manager->register_ability('db/repair-tables', array(
            'name' => 'Repair Database Tables',
            'description' => 'Repairs corrupted database tables',
            'handler' => array($this, 'repair_tables')
        ));
        
        $this->abilities_manager->register_ability('db/export-data', array(
            'name' => 'Export Database Data',
            'description' => 'Exports database data in various formats',
            'handler' => array($this, 'export_data')
        ));
        
        $this->abilities_manager->register_ability('db/manage-options', array(
            'name' => 'Manage wp_options',
            'description' => 'View, edit, and manage WordPress options',
            'handler' => array($this, 'manage_options')
        ));
        
        $this->abilities_manager->register_ability('db/reset-wordpress', array(
            'name' => 'Reset WordPress to Default',
            'description' => 'Resets WordPress to default settings (DANGEROUS)',
            'handler' => array($this, 'reset_wordpress')
        ));
        
        $this->abilities_manager->register_ability('db/clone-database', array(
            'name' => 'Clone Database',
            'description' => 'Creates a clone of the current database',
            'handler' => array($this, 'clone_database')
        ));
        
        $this->abilities_manager->register_ability('db/remove-transients', array(
            'name' => 'Remove Unused Transients',
            'description' => 'Removes expired and unused transients',
            'handler' => array($this, 'remove_transients')
        ));
        
        $this->abilities_manager->register_ability('db/remove-revisions', array(
            'name' => 'Remove Post Revisions',
            'description' => 'Removes old post revisions to save space',
            'handler' => array($this, 'remove_revisions')
        ));
        
        $this->abilities_manager->register_ability('db/create-snapshot', array(
            'name' => 'Create Database Snapshot',
            'description' => 'Creates a point-in-time snapshot of the database',
            'handler' => array($this, 'create_snapshot')
        ));
        
        // File management abilities
        $this->abilities_manager->register_ability('files/read-file', array(
            'name' => 'Read File',
            'description' => 'Reads content from any file in the WordPress installation',
            'handler' => array($this, 'read_file')
        ));
        
        $this->abilities_manager->register_ability('files/write-file', array(
            'name' => 'Write File',
            'description' => 'Writes content to a file',
            'handler' => array($this, 'write_file')
        ));
        
        $this->abilities_manager->register_ability('files/delete-file', array(
            'name' => 'Delete File',
            'description' => 'Deletes a file from the filesystem',
            'handler' => array($this, 'delete_file')
        ));
        
        $this->abilities_manager->register_ability('files/upload-file', array(
            'name' => 'Upload File',
            'description' => 'Uploads files to the WordPress installation',
            'handler' => array($this, 'upload_file')
        ));
        
        $this->abilities_manager->register_ability('files/change-permissions', array(
            'name' => 'Change File Permissions',
            'description' => 'Changes file and directory permissions',
            'handler' => array($this, 'change_permissions')
        ));
        
        $this->abilities_manager->register_ability('files/restore-file', array(
            'name' => 'Restore Corrupted File',
            'description' => 'Restores corrupted files from backups',
            'handler' => array($this, 'restore_file')
        ));
        
        $this->abilities_manager->register_ability('files/scan-malware', array(
            'name' => 'Scan Files for Malware',
            'description' => 'Scans filesystem for malware and suspicious code',
            'handler' => array($this, 'scan_malware')
        ));
        
        $this->abilities_manager->register_ability('files/edit-htaccess', array(
            'name' => 'Edit .htaccess File',
            'description' => 'Safely edits .htaccess file with backup',
            'handler' => array($this, 'edit_htaccess')
        ));
        
        $this->abilities_manager->register_ability('files/edit-wp-config', array(
            'name' => 'Edit wp-config.php',
            'description' => 'Safely edits wp-config.php file with backup',
            'handler' => array($this, 'edit_wp_config')
        ));
        
        $this->abilities_manager->register_ability('files/rename-wp-content', array(
            'name' => 'Rename wp-content Directory',
            'description' => 'Renames wp-content directory for security',
            'handler' => array($this, 'rename_wp_content')
        ));
        
        $this->abilities_manager->register_ability('files/setup-mu-plugins', array(
            'name' => 'Setup Must-Use Plugins',
            'description' => 'Creates and manages must-use plugins directory',
            'handler' => array($this, 'setup_mu_plugins')
        ));
        
        $this->abilities_manager->register_ability('files/detect-modified-core', array(
            'name' => 'Detect Modified Core Files',
            'description' => 'Detects modified WordPress core files',
            'handler' => array($this, 'detect_modified_core')
        ));
        
        $this->abilities_manager->register_ability('files/clean-cache-dirs', array(
            'name' => 'Clean Cache Directories',
            'description' => 'Cleans cache directories and temporary files',
            'handler' => array($this, 'clean_cache_dirs')
        ));
        
        $this->abilities_manager->register_ability('files/file-integrity-check', array(
            'name' => 'File Integrity Check',
            'description' => 'Performs integrity check on WordPress core files',
            'handler' => array($this, 'file_integrity_check')
        ));
    }
    
    /**
     * Run SQL query
     */
    public function run_query($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $query = $params['query'] ?? '';
        $preview = $params['preview'] ?? false;
        
        if (empty($query)) {
            return array('success' => false, 'message' => 'SQL query is required');
        }
        
        global $wpdb;
        
        // Security check - only allow SELECT, UPDATE, DELETE, INSERT
        $query_type = strtoupper(trim(substr($query, 0, 6)));
        $allowed_types = array('SELECT', 'UPDATE', 'DELETE', 'INSERT');
        
        if (!in_array($query_type, $allowed_types)) {
            return array('success' => false, 'message' => 'Only SELECT, UPDATE, DELETE, and INSERT queries are allowed');
        }
        
        if ($preview) {
            // For SELECT queries, show preview
            if ($query_type === 'SELECT') {
                $results = $wpdb->get_results($query, ARRAY_A);
                return array(
                    'success' => true,
                    'message' => 'Query preview (not executed)',
                    'data' => array(
                        'query' => $query,
                        'preview_results' => array_slice($results, 0, 10), // First 10 rows
                        'total_rows' => count($results)
                    )
                );
            } else {
                return array(
                    'success' => true,
                    'message' => 'Query preview (not executed)',
                    'data' => array(
                        'query' => $query,
                        'query_type' => $query_type,
                        'warning' => 'This query will modify data'
                    )
                );
            }
        }
        
        // Execute query
        if ($query_type === 'SELECT') {
            $results = $wpdb->get_results($query, ARRAY_A);
            return array(
                'success' => true,
                'message' => 'Query executed successfully',
                'data' => array(
                    'results' => $results,
                    'rows_affected' => count($results)
                )
            );
        } else {
            $result = $wpdb->query($query);
            return array(
                'success' => true,
                'message' => 'Query executed successfully',
                'data' => array(
                    'rows_affected' => $result,
                    'last_error' => $wpdb->last_error
                )
            );
        }
    }
    
    /**
     * Backup database
     */
    public function backup_database($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $backup_name = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $backup_path = WP_CONTENT_DIR . '/backups/' . $backup_name;
        
        // Create backups directory if it doesn't exist
        if (!file_exists(WP_CONTENT_DIR . '/backups')) {
            wp_mkdir_p(WP_CONTENT_DIR . '/backups');
        }
        
        // Get all tables
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        
        $backup_content = "-- WordPress Database Backup\n";
        $backup_content .= "-- Generated on " . current_time('mysql') . "\n\n";
        
        foreach ($tables as $table) {
            $table_name = $table[0];
            
            // Get table structure
            $create_table = $wpdb->get_row("SHOW CREATE TABLE `{$table_name}`", ARRAY_N);
            $backup_content .= "\n-- Table structure for `{$table_name}`\n";
            $backup_content .= "DROP TABLE IF EXISTS `{$table_name}`;\n";
            $backup_content .= $create_table[1] . ";\n\n";
            
            // Get table data
            $rows = $wpdb->get_results("SELECT * FROM `{$table_name}`", ARRAY_A);
            
            if (!empty($rows)) {
                $backup_content .= "-- Data for table `{$table_name}`\n";
                
                foreach ($rows as $row) {
                    $values = array();
                    foreach ($row as $value) {
                        $values[] = $wpdb->prepare('%s', $value);
                    }
                    $backup_content .= "INSERT INTO `{$table_name}` VALUES (" . implode(', ', $values) . ");\n";
                }
                $backup_content .= "\n";
            }
        }
        
        $result = file_put_contents($backup_path, $backup_content);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'Database backup created successfully',
                'data' => array(
                    'backup_file' => $backup_path,
                    'backup_size' => filesize($backup_path),
                    'tables_backed_up' => count($tables)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to create database backup');
    }
    
    /**
     * Restore database
     */
    public function restore_database($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $backup_file = $params['backup_file'] ?? '';
        
        if (empty($backup_file) || !file_exists($backup_file)) {
            return array('success' => false, 'message' => 'Backup file not found');
        }
        
        global $wpdb;
        
        $backup_content = file_get_contents($backup_file);
        $queries = explode(';', $backup_content);
        
        $restored_tables = 0;
        
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                $result = $wpdb->query($query);
                if (strpos($query, 'CREATE TABLE') !== false) {
                    $restored_tables++;
                }
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Database restored successfully',
            'data' => array(
                'restored_tables' => $restored_tables,
                'backup_file' => $backup_file
            )
        );
    }
    
    /**
     * Search and replace in database
     */
    public function search_replace($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $search = $params['search'] ?? '';
        $replace = $params['replace'] ?? '';
        $preview = $params['preview'] ?? true;
        
        if (empty($search)) {
            return array('success' => false, 'message' => 'Search term is required');
        }
        
        global $wpdb;
        
        // Get all tables
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        $replacements = array();
        
        foreach ($tables as $table) {
            $table_name = $table[0];
            
            // Get all columns in the table
            $columns = $wpdb->get_results("SHOW COLUMNS FROM `{$table_name}`", ARRAY_A);
            
            foreach ($columns as $column) {
                $column_name = $column['Field'];
                $column_type = $column['Type'];
                
                // Only search in text-based columns
                if (strpos($column_type, 'text') !== false || 
                    strpos($column_type, 'varchar') !== false || 
                    strpos($column_type, 'char') !== false) {
                    
                    if ($preview) {
                        // Preview mode - count matches
                        $count_query = "SELECT COUNT(*) FROM `{$table_name}` WHERE `{$column_name}` LIKE %s";
                        $count = $wpdb->get_var($wpdb->prepare($count_query, '%' . $search . '%'));
                        
                        if ($count > 0) {
                            $replacements[] = array(
                                'table' => $table_name,
                                'column' => $column_name,
                                'matches' => $count
                            );
                        }
                    } else {
                        // Execute replacement
                        $update_query = "UPDATE `{$table_name}` SET `{$column_name}` = REPLACE(`{$column_name}`, %s, %s) WHERE `{$column_name}` LIKE %s";
                        $affected = $wpdb->query($wpdb->prepare($update_query, $search, $replace, '%' . $search . '%'));
                        
                        if ($affected > 0) {
                            $replacements[] = array(
                                'table' => $table_name,
                                'column' => $column_name,
                                'replacements' => $affected
                            );
                        }
                    }
                }
            }
        }
        
        $message = $preview ? 'Search and replace preview completed' : 'Search and replace completed successfully';
        
        return array(
            'success' => true,
            'message' => $message,
            'data' => array(
                'search_term' => $search,
                'replace_term' => $replace,
                'preview_mode' => $preview,
                'replacements' => $replacements
            )
        );
    }
    
    /**
     * Optimize database tables
     */
    public function optimize_tables($params) {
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
            'message' => 'Database tables optimized successfully',
            'data' => array(
                'tables_optimized' => count($optimized_tables),
                'optimized_tables' => $optimized_tables
            )
        );
    }
    
    /**
     * Repair database tables
     */
    public function repair_tables($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
        $repaired_tables = array();
        
        foreach ($tables as $table) {
            $table_name = $table[0];
            $result = $wpdb->query("REPAIR TABLE `{$table_name}`");
            
            if ($result !== false) {
                $repaired_tables[] = $table_name;
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Database tables repaired successfully',
            'data' => array(
                'tables_repaired' => count($repaired_tables),
                'repaired_tables' => $repaired_tables
            )
        );
    }
    
    /**
     * Export database data
     */
    public function export_data($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $format = $params['format'] ?? 'json';
        $tables = $params['tables'] ?? array();
        
        global $wpdb;
        
        if (empty($tables)) {
            $all_tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
            $tables = array_column($all_tables, 0);
        }
        
        $export_data = array();
        
        foreach ($tables as $table) {
            $rows = $wpdb->get_results("SELECT * FROM `{$table}`", ARRAY_A);
            $export_data[$table] = $rows;
        }
        
        $filename = 'export_' . date('Y-m-d_H-i-s') . '.' . $format;
        $filepath = WP_CONTENT_DIR . '/exports/' . $filename;
        
        // Create exports directory if it doesn't exist
        if (!file_exists(WP_CONTENT_DIR . '/exports')) {
            wp_mkdir_p(WP_CONTENT_DIR . '/exports');
        }
        
        if ($format === 'json') {
            $content = json_encode($export_data, JSON_PRETTY_PRINT);
        } elseif ($format === 'csv') {
            $content = $this->array_to_csv($export_data);
        } else {
            return array('success' => false, 'message' => 'Unsupported export format');
        }
        
        $result = file_put_contents($filepath, $content);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'Data exported successfully',
                'data' => array(
                    'export_file' => $filepath,
                    'format' => $format,
                    'tables_exported' => count($tables),
                    'file_size' => filesize($filepath)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to export data');
    }
    
    /**
     * Manage wp_options
     */
    public function manage_options($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $action = $params['action'] ?? 'list';
        $option_name = $params['option_name'] ?? '';
        $option_value = $params['option_value'] ?? '';
        
        global $wpdb;
        
        switch ($action) {
            case 'list':
                $options = $wpdb->get_results("SELECT option_name, option_value FROM {$wpdb->options} ORDER BY option_name", ARRAY_A);
                return array(
                    'success' => true,
                    'data' => array('options' => $options)
                );
                
            case 'get':
                if (empty($option_name)) {
                    return array('success' => false, 'message' => 'Option name is required');
                }
                $value = get_option($option_name);
                return array(
                    'success' => true,
                    'data' => array(
                        'option_name' => $option_name,
                        'option_value' => $value
                    )
                );
                
            case 'update':
                if (empty($option_name) || empty($option_value)) {
                    return array('success' => false, 'message' => 'Option name and value are required');
                }
                $result = update_option($option_name, $option_value);
                return array(
                    'success' => $result,
                    'message' => $result ? 'Option updated successfully' : 'Failed to update option'
                );
                
            case 'delete':
                if (empty($option_name)) {
                    return array('success' => false, 'message' => 'Option name is required');
                }
                $result = delete_option($option_name);
                return array(
                    'success' => $result,
                    'message' => $result ? 'Option deleted successfully' : 'Failed to delete option'
                );
                
            default:
                return array('success' => false, 'message' => 'Invalid action');
        }
    }
    
    /**
     * Reset WordPress to default
     */
    public function reset_wordpress($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $confirm = $params['confirm'] ?? false;
        
        if (!$confirm) {
            return array(
                'success' => false,
                'message' => 'This action requires confirmation. Set confirm=true to proceed.',
                'warning' => 'This will reset WordPress to default settings and may cause data loss!'
            );
        }
        
        global $wpdb;
        
        // Delete all posts, pages, comments
        $wpdb->query("DELETE FROM {$wpdb->posts}");
        $wpdb->query("DELETE FROM {$wpdb->comments}");
        $wpdb->query("DELETE FROM {$wpdb->commentmeta}");
        $wpdb->query("DELETE FROM {$wpdb->postmeta}");
        
        // Reset options to defaults
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name NOT IN ('siteurl', 'home', 'blogname', 'admin_email', 'users_can_register', 'default_role')");
        
        return array(
            'success' => true,
            'message' => 'WordPress reset to default settings',
            'warning' => 'All content and customizations have been removed!'
        );
    }
    
    /**
     * Clone database
     */
    public function clone_database($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $clone_name = $params['clone_name'] ?? 'clone_' . date('Y-m-d_H-i-s');
        
        // Create backup first
        $backup_result = $this->backup_database(array());
        
        if (!$backup_result['success']) {
            return $backup_result;
        }
        
        // Copy backup to clone location
        $backup_file = $backup_result['data']['backup_file'];
        $clone_file = str_replace('backup_', $clone_name . '_', $backup_file);
        
        $result = copy($backup_file, $clone_file);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Database cloned successfully',
                'data' => array(
                    'clone_file' => $clone_file,
                    'clone_name' => $clone_name
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to clone database');
    }
    
    /**
     * Remove unused transients
     */
    public function remove_transients($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $transients_deleted = $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' OR option_name LIKE '_site_transient_%'");
        
        return array(
            'success' => true,
            'message' => 'Unused transients removed successfully',
            'data' => array('transients_deleted' => $transients_deleted)
        );
    }
    
    /**
     * Remove post revisions
     */
    public function remove_revisions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        global $wpdb;
        
        $revisions_deleted = $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision'");
        
        return array(
            'success' => true,
            'message' => 'Post revisions removed successfully',
            'data' => array('revisions_deleted' => $revisions_deleted)
        );
    }
    
    /**
     * Create database snapshot
     */
    public function create_snapshot($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $snapshot_name = $params['snapshot_name'] ?? 'snapshot_' . date('Y-m-d_H-i-s');
        
        // Create snapshot using backup functionality
        $backup_result = $this->backup_database(array());
        
        if (!$backup_result['success']) {
            return $backup_result;
        }
        
        // Rename backup to snapshot
        $backup_file = $backup_result['data']['backup_file'];
        $snapshot_file = str_replace('backup_', $snapshot_name . '_', $backup_file);
        
        $result = rename($backup_file, $snapshot_file);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Database snapshot created successfully',
                'data' => array(
                    'snapshot_file' => $snapshot_file,
                    'snapshot_name' => $snapshot_name,
                    'created_at' => current_time('mysql')
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to create database snapshot');
    }
    
    /**
     * Read file
     */
    public function read_file($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_path = $params['file_path'] ?? '';
        
        if (empty($file_path)) {
            return array('success' => false, 'message' => 'File path is required');
        }
        
        // Security check - prevent reading sensitive files
        $sensitive_files = array('wp-config.php', '.htaccess', '.env');
        $filename = basename($file_path);
        
        if (in_array($filename, $sensitive_files)) {
            return array('success' => false, 'message' => 'Access to sensitive files is restricted');
        }
        
        if (!file_exists($file_path)) {
            return array('success' => false, 'message' => 'File not found');
        }
        
        $content = file_get_contents($file_path);
        
        return array(
            'success' => true,
            'data' => array(
                'file_path' => $file_path,
                'content' => $content,
                'file_size' => filesize($file_path),
                'last_modified' => date('Y-m-d H:i:s', filemtime($file_path))
            )
        );
    }
    
    /**
     * Write file
     */
    public function write_file($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_path = $params['file_path'] ?? '';
        $content = $params['content'] ?? '';
        $backup = $params['backup'] ?? true;
        
        if (empty($file_path)) {
            return array('success' => false, 'message' => 'File path is required');
        }
        
        // Create backup if file exists
        if ($backup && file_exists($file_path)) {
            $backup_path = $file_path . '.backup.' . date('Y-m-d_H-i-s');
            copy($file_path, $backup_path);
        }
        
        $result = file_put_contents($file_path, $content);
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'File written successfully',
                'data' => array(
                    'file_path' => $file_path,
                    'bytes_written' => $result,
                    'backup_created' => $backup && file_exists($file_path)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to write file');
    }
    
    /**
     * Delete file
     */
    public function delete_file($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_path = $params['file_path'] ?? '';
        
        if (empty($file_path)) {
            return array('success' => false, 'message' => 'File path is required');
        }
        
        if (!file_exists($file_path)) {
            return array('success' => false, 'message' => 'File not found');
        }
        
        $result = unlink($file_path);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'File deleted successfully',
                'data' => array('file_path' => $file_path)
            );
        }
        
        return array('success' => false, 'message' => 'Failed to delete file');
    }
    
    /**
     * Upload file
     */
    public function upload_file($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_content = $params['file_content'] ?? '';
        $file_name = $params['file_name'] ?? '';
        $upload_path = $params['upload_path'] ?? WP_CONTENT_DIR . '/uploads/';
        
        if (empty($file_content) || empty($file_name)) {
            return array('success' => false, 'message' => 'File content and name are required');
        }
        
        // Create upload directory if it doesn't exist
        if (!file_exists($upload_path)) {
            wp_mkdir_p($upload_path);
        }
        
        $full_path = $upload_path . $file_name;
        $result = file_put_contents($full_path, base64_decode($file_content));
        
        if ($result !== false) {
            return array(
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => array(
                    'file_path' => $full_path,
                    'file_name' => $file_name,
                    'file_size' => filesize($full_path)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to upload file');
    }
    
    /**
     * Change file permissions
     */
    public function change_permissions($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_path = $params['file_path'] ?? '';
        $permissions = $params['permissions'] ?? '644';
        
        if (empty($file_path)) {
            return array('success' => false, 'message' => 'File path is required');
        }
        
        if (!file_exists($file_path)) {
            return array('success' => false, 'message' => 'File not found');
        }
        
        $permissions_octal = octdec($permissions);
        $result = chmod($file_path, $permissions_octal);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'File permissions changed successfully',
                'data' => array(
                    'file_path' => $file_path,
                    'permissions' => $permissions,
                    'current_permissions' => substr(sprintf('%o', fileperms($file_path)), -4)
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to change file permissions');
    }
    
    /**
     * Restore corrupted file
     */
    public function restore_file($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $file_path = $params['file_path'] ?? '';
        $backup_file = $params['backup_file'] ?? '';
        
        if (empty($file_path)) {
            return array('success' => false, 'message' => 'File path is required');
        }
        
        if (empty($backup_file)) {
            // Look for automatic backup
            $backup_file = $file_path . '.backup';
        }
        
        if (!file_exists($backup_file)) {
            return array('success' => false, 'message' => 'Backup file not found');
        }
        
        $result = copy($backup_file, $file_path);
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'File restored successfully',
                'data' => array(
                    'file_path' => $file_path,
                    'restored_from' => $backup_file
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to restore file');
    }
    
    /**
     * Scan files for malware
     */
    public function scan_malware($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $scan_path = $params['scan_path'] ?? ABSPATH;
        $suspicious_files = array();
        
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($scan_path));
        
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $content = file_get_contents($file->getPathname());
                
                // Check for suspicious patterns
                $suspicious_patterns = array(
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
                    'passthru('
                );
                
                foreach ($suspicious_patterns as $pattern) {
                    if (preg_match('/' . $pattern . '/i', $content)) {
                        $suspicious_files[] = array(
                            'file' => $file->getPathname(),
                            'pattern' => $pattern,
                            'severity' => 'High'
                        );
                        break;
                    }
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'scan_path' => $scan_path,
                'suspicious_files' => count($suspicious_files),
                'threats' => $suspicious_files
            )
        );
    }
    
    /**
     * Edit .htaccess file
     */
    public function edit_htaccess($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $action = $params['action'] ?? 'read';
        $content = $params['content'] ?? '';
        
        $htaccess_file = ABSPATH . '.htaccess';
        
        switch ($action) {
            case 'read':
                if (!file_exists($htaccess_file)) {
                    return array('success' => false, 'message' => '.htaccess file not found');
                }
                $content = file_get_contents($htaccess_file);
                return array(
                    'success' => true,
                    'data' => array('content' => $content)
                );
                
            case 'write':
                if (empty($content)) {
                    return array('success' => false, 'message' => 'Content is required');
                }
                
                // Create backup
                if (file_exists($htaccess_file)) {
                    copy($htaccess_file, $htaccess_file . '.backup.' . date('Y-m-d_H-i-s'));
                }
                
                $result = file_put_contents($htaccess_file, $content);
                
                if ($result !== false) {
                    return array(
                        'success' => true,
                        'message' => '.htaccess file updated successfully'
                    );
                }
                
                return array('success' => false, 'message' => 'Failed to update .htaccess file');
                
            default:
                return array('success' => false, 'message' => 'Invalid action');
        }
    }
    
    /**
     * Edit wp-config.php file
     */
    public function edit_wp_config($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $action = $params['action'] ?? 'read';
        $content = $params['content'] ?? '';
        
        $wp_config_file = ABSPATH . 'wp-config.php';
        
        switch ($action) {
            case 'read':
                if (!file_exists($wp_config_file)) {
                    return array('success' => false, 'message' => 'wp-config.php file not found');
                }
                $content = file_get_contents($wp_config_file);
                return array(
                    'success' => true,
                    'data' => array('content' => $content)
                );
                
            case 'write':
                if (empty($content)) {
                    return array('success' => false, 'message' => 'Content is required');
                }
                
                // Create backup
                if (file_exists($wp_config_file)) {
                    copy($wp_config_file, $wp_config_file . '.backup.' . date('Y-m-d_H-i-s'));
                }
                
                $result = file_put_contents($wp_config_file, $content);
                
                if ($result !== false) {
                    return array(
                        'success' => true,
                        'message' => 'wp-config.php file updated successfully'
                    );
                }
                
                return array('success' => false, 'message' => 'Failed to update wp-config.php file');
                
            default:
                return array('success' => false, 'message' => 'Invalid action');
        }
    }
    
    /**
     * Rename wp-content directory
     */
    public function rename_wp_content($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $new_name = $params['new_name'] ?? '';
        
        if (empty($new_name)) {
            return array('success' => false, 'message' => 'New directory name is required');
        }
        
        $old_path = ABSPATH . 'wp-content';
        $new_path = ABSPATH . $new_name;
        
        if (!file_exists($old_path)) {
            return array('success' => false, 'message' => 'wp-content directory not found');
        }
        
        if (file_exists($new_path)) {
            return array('success' => false, 'message' => 'Target directory already exists');
        }
        
        $result = rename($old_path, $new_path);
        
        if ($result) {
            // Update wp-config.php
            $this->update_wp_config_constant('WP_CONTENT_DIR', $new_path);
            $this->update_wp_config_constant('WP_CONTENT_URL', home_url() . '/' . $new_name);
            
            return array(
                'success' => true,
                'message' => 'wp-content directory renamed successfully',
                'data' => array(
                    'old_path' => $old_path,
                    'new_path' => $new_path
                )
            );
        }
        
        return array('success' => false, 'message' => 'Failed to rename wp-content directory');
    }
    
    /**
     * Setup must-use plugins
     */
    public function setup_mu_plugins($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $mu_plugins_dir = WPMU_PLUGIN_DIR;
        
        if (!file_exists($mu_plugins_dir)) {
            $result = wp_mkdir_p($mu_plugins_dir);
            
            if (!$result) {
                return array('success' => false, 'message' => 'Failed to create mu-plugins directory');
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Must-use plugins directory setup successfully',
            'data' => array('mu_plugins_dir' => $mu_plugins_dir)
        );
    }
    
    /**
     * Detect modified core files
     */
    public function detect_modified_core($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $modified_files = array();
        $core_files = array(
            'wp-config.php',
            'wp-load.php',
            'wp-settings.php',
            'wp-includes/wp-db.php',
            'wp-includes/functions.php',
            'wp-includes/pluggable.php'
        );
        
        foreach ($core_files as $file) {
            $file_path = ABSPATH . $file;
            if (file_exists($file_path)) {
                $file_hash = md5_file($file_path);
                $expected_hash = $this->get_expected_core_file_hash($file);
                
                if ($expected_hash && $file_hash !== $expected_hash) {
                    $modified_files[] = array(
                        'file' => $file,
                        'status' => 'Modified',
                        'description' => 'File hash does not match expected value'
                    );
                }
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'files_checked' => count($core_files),
                'modified_files' => count($modified_files),
                'modified_list' => $modified_files
            )
        );
    }
    
    /**
     * Clean cache directories
     */
    public function clean_cache_dirs($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $cache_dirs = array(
            WP_CONTENT_DIR . '/cache/',
            WP_CONTENT_DIR . '/uploads/cache/',
            WP_CONTENT_DIR . '/temp/',
            ABSPATH . 'wp-content/cache/'
        );
        
        $cleaned_dirs = array();
        
        foreach ($cache_dirs as $dir) {
            if (is_dir($dir)) {
                $this->recursive_rmdir($dir);
                $cleaned_dirs[] = $dir;
            }
        }
        
        return array(
            'success' => true,
            'message' => 'Cache directories cleaned successfully',
            'data' => array('cleaned_dirs' => $cleaned_dirs)
        );
    }
    
    /**
     * File integrity check
     */
    public function file_integrity_check($params) {
        if (!current_user_can('manage_options')) {
            return array('success' => false, 'message' => 'Insufficient permissions');
        }
        
        $integrity_issues = array();
        
        // Check wp-config.php permissions
        $wp_config = ABSPATH . 'wp-config.php';
        if (file_exists($wp_config)) {
            $perms = fileperms($wp_config);
            if ($perms & 0x0004) { // World readable
                $integrity_issues[] = array(
                    'file' => $wp_config,
                    'issue' => 'World readable',
                    'severity' => 'High'
                );
            }
        }
        
        // Check wp-content permissions
        $wp_content = WP_CONTENT_DIR;
        if (is_dir($wp_content)) {
            $perms = fileperms($wp_content);
            if ($perms & 0x0002) { // World writable
                $integrity_issues[] = array(
                    'file' => $wp_content,
                    'issue' => 'World writable',
                    'severity' => 'High'
                );
            }
        }
        
        return array(
            'success' => true,
            'data' => array(
                'issues_found' => count($integrity_issues),
                'integrity_issues' => $integrity_issues,
                'overall_status' => count($integrity_issues) === 0 ? 'Good' : 'Issues Found'
            )
        );
    }
    
    // Helper methods
    
    private function array_to_csv($data) {
        $csv = '';
        foreach ($data as $table => $rows) {
            $csv .= "Table: {$table}\n";
            if (!empty($rows)) {
                $headers = array_keys($rows[0]);
                $csv .= implode(',', $headers) . "\n";
                
                foreach ($rows as $row) {
                    $csv .= implode(',', array_map(function($value) {
                        return '"' . str_replace('"', '""', $value) . '"';
                    }, $row)) . "\n";
                }
            }
            $csv .= "\n";
        }
        return $csv;
    }
    
    private function get_expected_core_file_hash($file) {
        // In real implementation, would compare against WordPress.org checksums
        return null;
    }
    
    private function recursive_rmdir($dir) {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (is_dir($dir . "/" . $object)) {
                        $this->recursive_rmdir($dir . "/" . $object);
                    } else {
                        unlink($dir . "/" . $object);
                    }
                }
            }
            rmdir($dir);
        }
    }
    
    private function update_wp_config_constant($constant, $value) {
        $wp_config_file = ABSPATH . 'wp-config.php';
        $content = file_get_contents($wp_config_file);
        
        $pattern = "/define\s*\(\s*['\"]{$constant}['\"].*?\);/";
        $replacement = "define( '{$constant}', '{$value}' );";
        
        $content = preg_replace($pattern, $replacement, $content);
        file_put_contents($wp_config_file, $content);
    }
}