<?php
/**
 * Simple WooCommerce Test Module
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage WooCommerce
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\WooCommerce;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class WooCommerce_Test {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager) {
        $this->abilities_manager = $abilities_manager;
        $this->register_abilities();
    }
    
    /**
     * Register test abilities
     */
    private function register_abilities() {
        $this->abilities_manager->register_ability('woo/test', array(
            'name' => 'WooCommerce Test',
            'description' => 'Test WooCommerce integration',
            'handler' => array($this, 'test_woocommerce')
        ));
        
        $this->abilities_manager->register_ability('woo/get-products', array(
            'name' => 'Get WooCommerce Products',
            'description' => 'Get list of WooCommerce products',
            'handler' => array($this, 'get_products')
        ));
        
        $this->abilities_manager->register_ability('woo/get-orders', array(
            'name' => 'Get WooCommerce Orders',
            'description' => 'Get list of WooCommerce orders',
            'handler' => array($this, 'get_orders')
        ));
        
        // Product editing capabilities
        $this->abilities_manager->register_ability('woo/product/get', array(
            'name' => 'Get WooCommerce Product Details',
            'description' => 'Get detailed information about a specific WooCommerce product',
            'handler' => array($this, 'get_product')
        ));
        
        $this->abilities_manager->register_ability('woo/product/update', array(
            'name' => 'Update WooCommerce Product',
            'description' => 'Update a WooCommerce product with new data',
            'handler' => array($this, 'update_product')
        ));
        
        $this->abilities_manager->register_ability('woo/product/categories/add', array(
            'name' => 'Add Product Categories',
            'description' => 'Add categories to a WooCommerce product',
            'handler' => array($this, 'add_product_categories')
        ));
        
        $this->abilities_manager->register_ability('woo/product/tags/add', array(
            'name' => 'Add Product Tags',
            'description' => 'Add tags to a WooCommerce product',
            'handler' => array($this, 'add_product_tags')
        ));
        
        $this->abilities_manager->register_ability('woo/categories/list', array(
            'name' => 'List Product Categories',
            'description' => 'List all available product categories',
            'handler' => array($this, 'list_categories')
        ));
        
        $this->abilities_manager->register_ability('woo/tags/list', array(
            'name' => 'List Product Tags',
            'description' => 'List all available product tags',
            'handler' => array($this, 'list_tags')
        ));
    }
    
    /**
     * Test WooCommerce integration
     */
    public function test_woocommerce($params) {
        return array(
            'success' => true,
            'message' => 'WooCommerce test successful!',
            'data' => array(
                'woocommerce_active' => class_exists('WooCommerce'),
                'timestamp' => current_time('mysql')
            )
        );
    }
    
    /**
     * Get WooCommerce products
     */
    public function get_products($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $limit = $params['limit'] ?? 10;
        
        $products = wc_get_products(array(
            'limit' => $limit,
            'status' => 'publish'
        ));
        
        $product_data = array();
        foreach ($products as $product) {
            $product_data[] = array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'price' => $product->get_price(),
                'stock_status' => $product->get_stock_status(),
                'sku' => $product->get_sku()
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'products' => $product_data,
                'total' => count($product_data)
            )
        );
    }
    
    /**
     * Get WooCommerce orders
     */
    public function get_orders($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $limit = $params['limit'] ?? 10;
        
        $orders = wc_get_orders(array(
            'limit' => $limit,
            'status' => 'any'
        ));
        
        $order_data = array();
        foreach ($orders as $order) {
            $order_data[] = array(
                'id' => $order->get_id(),
                'status' => $order->get_status(),
                'total' => $order->get_total(),
                'date' => $order->get_date_created()->format('Y-m-d H:i:s'),
                'customer' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name()
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'orders' => $order_data,
                'total' => count($order_data)
            )
        );
    }
    
    /**
     * Get detailed product information
     */
    public function get_product($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $product_id = $params['product_id'] ?? 0;
        
        if (!$product_id) {
            return array('success' => false, 'message' => 'Product ID is required');
        }
        
        $product = wc_get_product($product_id);
        if (!$product) {
            return array('success' => false, 'message' => 'Product not found');
        }
        
        // Get categories and tags
        $categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names'));
        $tags = wp_get_post_terms($product_id, 'product_tag', array('fields' => 'names'));
        
        return array(
            'success' => true,
            'data' => array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'description' => $product->get_description(),
                'short_description' => $product->get_short_description(),
                'sku' => $product->get_sku(),
                'price' => $product->get_price(),
                'regular_price' => $product->get_regular_price(),
                'sale_price' => $product->get_sale_price(),
                'stock_quantity' => $product->get_stock_quantity(),
                'stock_status' => $product->get_stock_status(),
                'categories' => $categories,
                'tags' => $tags,
                'status' => $product->get_status(),
                'date_created' => $product->get_date_created()->format('Y-m-d H:i:s'),
                'date_modified' => $product->get_date_modified()->format('Y-m-d H:i:s')
            )
        );
    }
    
    /**
     * Update product
     */
    public function update_product($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $product_id = $params['product_id'] ?? 0;
        $update_data = $params['data'] ?? array();
        
        if (!$product_id || empty($update_data)) {
            return array('success' => false, 'message' => 'Product ID and update data are required');
        }
        
        $product = wc_get_product($product_id);
        if (!$product) {
            return array('success' => false, 'message' => 'Product not found');
        }
        
        // Update basic fields
        if (isset($update_data['name'])) {
            $product->set_name($update_data['name']);
        }
        if (isset($update_data['description'])) {
            $product->set_description($update_data['description']);
        }
        if (isset($update_data['short_description'])) {
            $product->set_short_description($update_data['short_description']);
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
            return array(
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => array(
                    'product_id' => $product_id,
                    'updated_fields' => array_keys($update_data)
                )
            );
        } else {
            return array('success' => false, 'message' => 'Failed to update product');
        }
    }
    
    /**
     * Add categories to a product
     */
    public function add_product_categories($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $product_id = $params['product_id'] ?? 0;
        $categories = $params['categories'] ?? array();
        
        if (!$product_id || empty($categories)) {
            return array('success' => false, 'message' => 'Product ID and categories are required');
        }
        
        $product = wc_get_product($product_id);
        if (!$product) {
            return array('success' => false, 'message' => 'Product not found');
        }
        
        // Get existing categories
        $existing_categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
        
        // Add new categories
        $new_categories = array_merge($existing_categories, $categories);
        $result = wp_set_post_terms($product_id, $new_categories, 'product_cat');
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Categories added successfully',
                'data' => array(
                    'product_id' => $product_id,
                    'categories_added' => $categories
                )
            );
        } else {
            return array('success' => false, 'message' => 'Failed to add categories');
        }
    }
    
    /**
     * Add tags to a product
     */
    public function add_product_tags($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $product_id = $params['product_id'] ?? 0;
        $tags = $params['tags'] ?? array();
        
        if (!$product_id || empty($tags)) {
            return array('success' => false, 'message' => 'Product ID and tags are required');
        }
        
        $product = wc_get_product($product_id);
        if (!$product) {
            return array('success' => false, 'message' => 'Product not found');
        }
        
        // Get existing tags
        $existing_tags = wp_get_post_terms($product_id, 'product_tag', array('fields' => 'names'));
        
        // Add new tags
        $new_tags = array_merge($existing_tags, $tags);
        $result = wp_set_post_terms($product_id, $new_tags, 'product_tag');
        
        if ($result) {
            return array(
                'success' => true,
                'message' => 'Tags added successfully',
                'data' => array(
                    'product_id' => $product_id,
                    'tags_added' => $tags
                )
            );
        } else {
            return array('success' => false, 'message' => 'Failed to add tags');
        }
    }
    
    /**
     * List all product categories
     */
    public function list_categories($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
            'fields' => 'all'
        ));
        
        $category_data = array();
        foreach ($categories as $category) {
            $category_data[] = array(
                'id' => $category->term_id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'parent' => $category->parent,
                'count' => $category->count
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'categories' => $category_data,
                'total' => count($category_data)
            )
        );
    }
    
    /**
     * List all product tags
     */
    public function list_tags($params) {
        if (!class_exists('WooCommerce')) {
            return array('success' => false, 'message' => 'WooCommerce not active');
        }
        
        $tags = get_terms(array(
            'taxonomy' => 'product_tag',
            'hide_empty' => false,
            'fields' => 'all'
        ));
        
        $tag_data = array();
        foreach ($tags as $tag) {
            $tag_data[] = array(
                'id' => $tag->term_id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'description' => $tag->description,
                'count' => $tag->count
            );
        }
        
        return array(
            'success' => true,
            'data' => array(
                'tags' => $tag_data,
                'total' => count($tag_data)
            )
        );
    }
}
