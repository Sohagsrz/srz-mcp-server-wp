<?php
/**
 * Abilities Manager
 * 
 * Manages the registration and handling of MCP abilities
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage Core
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\Core;

class Abilities_Manager {
    
    private $abilities = [];
    
    /**
     * Register an ability
     */
    public function register_ability($name, $config) {
        $this->abilities[$name] = $config;
    }
    
    /**
     * Get all abilities
     */
    public function get_abilities() {
        return $this->abilities;
    }
    
    /**
     * Get a specific ability
     */
    public function get_ability($name) {
        return $this->abilities[$name] ?? null;
    }
    
    /**
     * Handle ability execution
     */
    public function handle_ability($name, $params) {
        $ability = $this->get_ability($name);
        if (!$ability || !isset($ability['handler'])) {
            return ['success' => false, 'message' => 'Ability not found'];
        }
        
        if (is_callable($ability['handler'])) {
            return call_user_func($ability['handler'], $params);
        }
        
        return ['success' => false, 'message' => 'Invalid handler'];
    }
}
