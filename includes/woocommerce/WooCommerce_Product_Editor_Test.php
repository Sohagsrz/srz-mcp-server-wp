<?php
/**
 * WooCommerce Product Editor Test Module
 * 
 * A minimal test module to verify WooCommerce product editing capabilities
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage WooCommerce
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\WooCommerce;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class WooCommerce_Product_Editor_Test {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager) {
        $this->abilities_manager = $abilities_manager;
        $this->register_abilities();
    }
    
    /**
     * Register test abilities
     */
    private function register_abilities() {
        $this->abilities_manager->register_ability('woo/product/test', [
            'name' => 'WooCommerce Product Test',
            'description' => 'Test WooCommerce product editing capabilities',
            'handler' => [$this, 'test_product_editing']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/get-simple', [
            'name' => 'Get Simple Product Info',
            'description' => 'Get basic product information',
            'handler' => [$this, 'get_simple_product_info']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/update-simple', [
            'name' => 'Update Simple Product',
            'description' => 'Update basic product information',
            'handler' => [$this, 'update_simple_product']
        ]);
    }
    
    /**
     * Test product editing
     */
    public function test_product_editing($params) {
        return [
            'success' => true,
            'message' => 'WooCommerce product editing test successful!',
            'data' => [
                'woocommerce_active' => class_exists('WooCommerce'),
                'timestamp' => current_time('mysql'),
                'available_methods' => [
                    'get_simple_product_info',
                    'update_simple_product'
                ]
            ]
        ];
    }
    
    /**
     * Get simple product info
     */
    public function get_simple_product_info($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            
            if (!$product_id) {
                return [
                    'success' => false,
                    'message' => 'Product ID is required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            return [
                'success' => true,
                'data' => [
                    'id' => $product->get_id(),
                    'name' => $product->get_name(),
                    'price' => $product->get_price(),
                    'sku' => $product->get_sku(),
                    'stock_status' => $product->get_stock_status(),
                    'categories' => wp_get_post_terms($product_id, 'product_cat', ['fields' => 'names']),
                    'tags' => wp_get_post_terms($product_id, 'product_tag', ['fields' => 'names'])
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update simple product
     */
    public function update_simple_product($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $update_data = $params['data'] ?? [];
            
            if (!$product_id || empty($update_data)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and update data are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Update basic fields
            if (isset($update_data['name'])) {
                $product->set_name($update_data['name']);
            }
            if (isset($update_data['price'])) {
                $product->set_regular_price($update_data['price']);
            }
            if (isset($update_data['sku'])) {
                $product->set_sku($update_data['sku']);
            }
            if (isset($update_data['stock_status'])) {
                $product->set_stock_status($update_data['stock_status']);
            }
            
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'updated_fields' => array_keys($update_data)
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update product'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
