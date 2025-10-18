<?php

namespace SRZ_MCP_Server_WP\WooCommerce;

/**
 * WooCommerce Integration - Comprehensive e-commerce abilities
 */
class WooCommerce_Integration {
    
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
        add_action('abilities_api_init', array($this, 'register_woocommerce_abilities'));
    }
    
    /**
     * Register WooCommerce abilities
     */
    public function register_woocommerce_abilities() {
        if (!function_exists('wp_register_ability') || !class_exists('WooCommerce')) {
            return;
        }
        
        // Product management abilities
        $this->register_product_abilities();
        
        // Order management abilities
        $this->register_order_abilities();
        
        // Customer management abilities
        $this->register_customer_abilities();
        
        // Coupon management abilities
        $this->register_coupon_abilities();
        
        // Analytics abilities
        $this->register_analytics_abilities();
        
        // Settings abilities
        $this->register_settings_abilities();
    }
    
    /**
     * Register product management abilities
     */
    private function register_product_abilities() {
        // List products
        wp_register_ability(
            'srz-mcp-server/list-products',
            array(
                'label' => __('List Products', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a list of WooCommerce products', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_products'),
                'inputs' => array(
                    'status' => array(
                        'type' => 'string',
                        'description' => __('Product status (publish, draft, private)', 'srz-mcp-server-wp'),
                        'default' => 'publish'
                    ),
                    'per_page' => array(
                        'type' => 'integer',
                        'description' => __('Number of products per page (default: 10)', 'srz-mcp-server-wp'),
                        'default' => 10
                    ),
                    'search' => array(
                        'type' => 'string',
                        'description' => __('Search term', 'srz-mcp-server-wp')
                    ),
                    'category' => array(
                        'type' => 'string',
                        'description' => __('Product category slug', 'srz-mcp-server-wp')
                    ),
                    'stock_status' => array(
                        'type' => 'string',
                        'description' => __('Stock status (instock, outofstock)', 'srz-mcp-server-wp')
                    ),
                    'featured' => array(
                        'type' => 'boolean',
                        'description' => __('Show only featured products', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'products' => array(
                        'type' => 'array',
                        'description' => __('Array of product objects', 'srz-mcp-server-wp')
                    ),
                    'total' => array(
                        'type' => 'integer',
                        'description' => __('Total number of products', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'list_products')
        );
        
        // Get product
        wp_register_ability(
            'srz-mcp-server/get-product',
            array(
                'label' => __('Get Product', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a specific product by ID', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_products'),
                'inputs' => array(
                    'product_id' => array(
                        'type' => 'integer',
                        'description' => __('The product ID', 'srz-mcp-server-wp'),
                        'required' => true
                    )
                ),
                'outputs' => array(
                    'product' => array(
                        'type' => 'object',
                        'description' => __('The product object', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_product')
        );
        
        // Create product
        wp_register_ability(
            'srz-mcp-server/create-product',
            array(
                'label' => __('Create Product', 'srz-mcp-server-wp'),
                'description' => __('Creates a new WooCommerce product', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_products'),
                'inputs' => array(
                    'name' => array(
                        'type' => 'string',
                        'description' => __('Product name', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'description' => array(
                        'type' => 'string',
                        'description' => __('Product description', 'srz-mcp-server-wp')
                    ),
                    'short_description' => array(
                        'type' => 'string',
                        'description' => __('Product short description', 'srz-mcp-server-wp')
                    ),
                    'regular_price' => array(
                        'type' => 'string',
                        'description' => __('Regular price', 'srz-mcp-server-wp')
                    ),
                    'sale_price' => array(
                        'type' => 'string',
                        'description' => __('Sale price', 'srz-mcp-server-wp')
                    ),
                    'sku' => array(
                        'type' => 'string',
                        'description' => __('Product SKU', 'srz-mcp-server-wp')
                    ),
                    'stock_quantity' => array(
                        'type' => 'integer',
                        'description' => __('Stock quantity', 'srz-mcp-server-wp')
                    ),
                    'manage_stock' => array(
                        'type' => 'boolean',
                        'description' => __('Manage stock', 'srz-mcp-server-wp'),
                        'default' => true
                    ),
                    'stock_status' => array(
                        'type' => 'string',
                        'description' => __('Stock status (instock, outofstock)', 'srz-mcp-server-wp'),
                        'default' => 'instock'
                    ),
                    'categories' => array(
                        'type' => 'array',
                        'description' => __('Array of category IDs', 'srz-mcp-server-wp')
                    ),
                    'tags' => array(
                        'type' => 'array',
                        'description' => __('Array of tag IDs', 'srz-mcp-server-wp')
                    ),
                    'images' => array(
                        'type' => 'array',
                        'description' => __('Array of image URLs', 'srz-mcp-server-wp')
                    ),
                    'status' => array(
                        'type' => 'string',
                        'description' => __('Product status (publish, draft)', 'srz-mcp-server-wp'),
                        'default' => 'draft'
                    )
                ),
                'outputs' => array(
                    'product_id' => array(
                        'type' => 'integer',
                        'description' => __('The ID of the created product', 'srz-mcp-server-wp')
                    ),
                    'product_url' => array(
                        'type' => 'string',
                        'description' => __('The URL of the created product', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'create_product')
        );
        
        // Update product
        wp_register_ability(
            'srz-mcp-server/update-product',
            array(
                'label' => __('Update Product', 'srz-mcp-server-wp'),
                'description' => __('Updates an existing WooCommerce product', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_products'),
                'inputs' => array(
                    'product_id' => array(
                        'type' => 'integer',
                        'description' => __('The product ID to update', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'name' => array(
                        'type' => 'string',
                        'description' => __('New product name', 'srz-mcp-server-wp')
                    ),
                    'description' => array(
                        'type' => 'string',
                        'description' => __('New product description', 'srz-mcp-server-wp')
                    ),
                    'regular_price' => array(
                        'type' => 'string',
                        'description' => __('New regular price', 'srz-mcp-server-wp')
                    ),
                    'sale_price' => array(
                        'type' => 'string',
                        'description' => __('New sale price', 'srz-mcp-server-wp')
                    ),
                    'stock_quantity' => array(
                        'type' => 'integer',
                        'description' => __('New stock quantity', 'srz-mcp-server-wp')
                    ),
                    'stock_status' => array(
                        'type' => 'string',
                        'description' => __('New stock status', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'success' => array(
                        'type' => 'boolean',
                        'description' => __('Whether the update was successful', 'srz-mcp-server-wp')
                    ),
                    'product_id' => array(
                        'type' => 'integer',
                        'description' => __('The ID of the updated product', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'update_product')
        );
    }
    
    /**
     * Register order management abilities
     */
    private function register_order_abilities() {
        // List orders
        wp_register_ability(
            'srz-mcp-server/list-orders',
            array(
                'label' => __('List Orders', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a list of WooCommerce orders', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_orders'),
                'inputs' => array(
                    'status' => array(
                        'type' => 'string',
                        'description' => __('Order status (pending, processing, completed, etc.)', 'srz-mcp-server-wp')
                    ),
                    'per_page' => array(
                        'type' => 'integer',
                        'description' => __('Number of orders per page (default: 10)', 'srz-mcp-server-wp'),
                        'default' => 10
                    ),
                    'customer_id' => array(
                        'type' => 'integer',
                        'description' => __('Filter by customer ID', 'srz-mcp-server-wp')
                    ),
                    'date_from' => array(
                        'type' => 'string',
                        'description' => __('Orders from date (YYYY-MM-DD)', 'srz-mcp-server-wp')
                    ),
                    'date_to' => array(
                        'type' => 'string',
                        'description' => __('Orders to date (YYYY-MM-DD)', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'orders' => array(
                        'type' => 'array',
                        'description' => __('Array of order objects', 'srz-mcp-server-wp')
                    ),
                    'total' => array(
                        'type' => 'integer',
                        'description' => __('Total number of orders', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'list_orders')
        );
        
        // Get order
        wp_register_ability(
            'srz-mcp-server/get-order',
            array(
                'label' => __('Get Order', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a specific order by ID', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_orders'),
                'inputs' => array(
                    'order_id' => array(
                        'type' => 'integer',
                        'description' => __('The order ID', 'srz-mcp-server-wp'),
                        'required' => true
                    )
                ),
                'outputs' => array(
                    'order' => array(
                        'type' => 'object',
                        'description' => __('The order object', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_order')
        );
        
        // Update order status
        wp_register_ability(
            'srz-mcp-server/update-order-status',
            array(
                'label' => __('Update Order Status', 'srz-mcp-server-wp'),
                'description' => __('Updates the status of a WooCommerce order', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_orders'),
                'inputs' => array(
                    'order_id' => array(
                        'type' => 'integer',
                        'description' => __('The order ID', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'status' => array(
                        'type' => 'string',
                        'description' => __('New order status', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'note' => array(
                        'type' => 'string',
                        'description' => __('Order note', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'success' => array(
                        'type' => 'boolean',
                        'description' => __('Whether the update was successful', 'srz-mcp-server-wp')
                    ),
                    'order_id' => array(
                        'type' => 'integer',
                        'description' => __('The ID of the updated order', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'update_order_status')
        );
    }
    
    /**
     * Register customer management abilities
     */
    private function register_customer_abilities() {
        // List customers
        wp_register_ability(
            'srz-mcp-server/list-customers',
            array(
                'label' => __('List Customers', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a list of WooCommerce customers', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_orders'),
                'inputs' => array(
                    'per_page' => array(
                        'type' => 'integer',
                        'description' => __('Number of customers per page (default: 10)', 'srz-mcp-server-wp'),
                        'default' => 10
                    ),
                    'search' => array(
                        'type' => 'string',
                        'description' => __('Search term', 'srz-mcp-server-wp')
                    ),
                    'role' => array(
                        'type' => 'string',
                        'description' => __('Customer role', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'customers' => array(
                        'type' => 'array',
                        'description' => __('Array of customer objects', 'srz-mcp-server-wp')
                    ),
                    'total' => array(
                        'type' => 'integer',
                        'description' => __('Total number of customers', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'list_customers')
        );
        
        // Get customer
        wp_register_ability(
            'srz-mcp-server/get-customer',
            array(
                'label' => __('Get Customer', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a specific customer by ID', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_orders'),
                'inputs' => array(
                    'customer_id' => array(
                        'type' => 'integer',
                        'description' => __('The customer ID', 'srz-mcp-server-wp'),
                        'required' => true
                    )
                ),
                'outputs' => array(
                    'customer' => array(
                        'type' => 'object',
                        'description' => __('The customer object', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_customer')
        );
    }
    
    /**
     * Register coupon management abilities
     */
    private function register_coupon_abilities() {
        // List coupons
        wp_register_ability(
            'srz-mcp-server/list-coupons',
            array(
                'label' => __('List Coupons', 'srz-mcp-server-wp'),
                'description' => __('Retrieves a list of WooCommerce coupons', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_coupons'),
                'inputs' => array(
                    'status' => array(
                        'type' => 'string',
                        'description' => __('Coupon status (publish, draft)', 'srz-mcp-server-wp'),
                        'default' => 'publish'
                    ),
                    'per_page' => array(
                        'type' => 'integer',
                        'description' => __('Number of coupons per page (default: 10)', 'srz-mcp-server-wp'),
                        'default' => 10
                    )
                ),
                'outputs' => array(
                    'coupons' => array(
                        'type' => 'array',
                        'description' => __('Array of coupon objects', 'srz-mcp-server-wp')
                    ),
                    'total' => array(
                        'type' => 'integer',
                        'description' => __('Total number of coupons', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'list_coupons')
        );
        
        // Create coupon
        wp_register_ability(
            'srz-mcp-server/create-coupon',
            array(
                'label' => __('Create Coupon', 'srz-mcp-server-wp'),
                'description' => __('Creates a new WooCommerce coupon', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('edit_shop_coupons'),
                'inputs' => array(
                    'code' => array(
                        'type' => 'string',
                        'description' => __('Coupon code', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'discount_type' => array(
                        'type' => 'string',
                        'description' => __('Discount type (percent, fixed_cart, fixed_product)', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'amount' => array(
                        'type' => 'string',
                        'description' => __('Discount amount', 'srz-mcp-server-wp'),
                        'required' => true
                    ),
                    'description' => array(
                        'type' => 'string',
                        'description' => __('Coupon description', 'srz-mcp-server-wp')
                    ),
                    'usage_limit' => array(
                        'type' => 'integer',
                        'description' => __('Usage limit', 'srz-mcp-server-wp')
                    ),
                    'expiry_date' => array(
                        'type' => 'string',
                        'description' => __('Expiry date (YYYY-MM-DD)', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'coupon_id' => array(
                        'type' => 'integer',
                        'description' => __('The ID of the created coupon', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'create_coupon')
        );
    }
    
    /**
     * Register analytics abilities
     */
    private function register_analytics_abilities() {
        // Get sales report
        wp_register_ability(
            'srz-mcp-server/get-sales-report',
            array(
                'label' => __('Get Sales Report', 'srz-mcp-server-wp'),
                'description' => __('Retrieves WooCommerce sales analytics', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('view_woocommerce_reports'),
                'inputs' => array(
                    'period' => array(
                        'type' => 'string',
                        'description' => __('Report period (today, yesterday, last_7_days, last_30_days, this_month, last_month)', 'srz-mcp-server-wp'),
                        'default' => 'last_30_days'
                    ),
                    'date_from' => array(
                        'type' => 'string',
                        'description' => __('Start date (YYYY-MM-DD)', 'srz-mcp-server-wp')
                    ),
                    'date_to' => array(
                        'type' => 'string',
                        'description' => __('End date (YYYY-MM-DD)', 'srz-mcp-server-wp')
                    )
                ),
                'outputs' => array(
                    'total_sales' => array(
                        'type' => 'string',
                        'description' => __('Total sales amount', 'srz-mcp-server-wp')
                    ),
                    'total_orders' => array(
                        'type' => 'integer',
                        'description' => __('Total number of orders', 'srz-mcp-server-wp')
                    ),
                    'average_order_value' => array(
                        'type' => 'string',
                        'description' => __('Average order value', 'srz-mcp-server-wp')
                    ),
                    'top_products' => array(
                        'type' => 'array',
                        'description' => __('Top selling products', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_sales_report')
        );
    }
    
    /**
     * Register settings abilities
     */
    private function register_settings_abilities() {
        // Get WooCommerce settings
        wp_register_ability(
            'srz-mcp-server/get-wc-settings',
            array(
                'label' => __('Get WooCommerce Settings', 'srz-mcp-server-wp'),
                'description' => __('Retrieves WooCommerce configuration settings', 'srz-mcp-server-wp'),
                'category' => 'woocommerce',
                'permissions' => array('manage_woocommerce'),
                'inputs' => array(),
                'outputs' => array(
                    'currency' => array(
                        'type' => 'string',
                        'description' => __('Store currency', 'srz-mcp-server-wp')
                    ),
                    'currency_symbol' => array(
                        'type' => 'string',
                        'description' => __('Currency symbol', 'srz-mcp-server-wp')
                    ),
                    'currency_position' => array(
                        'type' => 'string',
                        'description' => __('Currency position', 'srz-mcp-server-wp')
                    ),
                    'shop_page_id' => array(
                        'type' => 'integer',
                        'description' => __('Shop page ID', 'srz-mcp-server-wp')
                    ),
                    'cart_page_id' => array(
                        'type' => 'integer',
                        'description' => __('Cart page ID', 'srz-mcp-server-wp')
                    ),
                    'checkout_page_id' => array(
                        'type' => 'integer',
                        'description' => __('Checkout page ID', 'srz-mcp-server-wp')
                    )
                )
            ),
            array($this, 'get_wc_settings')
        );
    }
    
    /**
     * List products
     */
    public function list_products($args = array()) {
        $status = isset($args['status']) ? $args['status'] : 'publish';
        $per_page = isset($args['per_page']) ? intval($args['per_page']) : 10;
        $search = isset($args['search']) ? $args['search'] : '';
        $category = isset($args['category']) ? $args['category'] : '';
        $stock_status = isset($args['stock_status']) ? $args['stock_status'] : '';
        $featured = isset($args['featured']) ? $args['featured'] : false;
        
        $query_args = array(
            'post_type' => 'product',
            'post_status' => $status,
            'posts_per_page' => $per_page,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        if ($search) {
            $query_args['s'] = $search;
        }
        
        if ($category) {
            $query_args['product_cat'] = $category;
        }
        
        if ($featured) {
            $query_args['meta_query'] = array(
                array(
                    'key' => '_featured',
                    'value' => 'yes'
                )
            );
        }
        
        $products = get_posts($query_args);
        
        $formatted_products = array();
        foreach ($products as $product_post) {
            $product = wc_get_product($product_post->ID);
            
            if (!$product) continue;
            
            // Filter by stock status if specified
            if ($stock_status && $product->get_stock_status() !== $stock_status) {
                continue;
            }
            
            $formatted_products[] = array(
                'id' => $product->get_id(),
                'name' => $product->get_name(),
                'sku' => $product->get_sku(),
                'price' => $product->get_price(),
                'regular_price' => $product->get_regular_price(),
                'sale_price' => $product->get_sale_price(),
                'stock_quantity' => $product->get_stock_quantity(),
                'stock_status' => $product->get_stock_status(),
                'status' => $product->get_status(),
                'featured' => $product->is_featured(),
                'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
                'images' => $this->get_product_images($product),
                'url' => get_permalink($product->get_id())
            );
        }
        
        $total = wp_count_posts('product');
        
        return array(
            'products' => $formatted_products,
            'total' => $total->$status
        );
    }
    
    /**
     * Get a specific product
     */
    public function get_product($args = array()) {
        if (!isset($args['product_id'])) {
            return new \WP_Error('missing_product_id', __('Product ID is required.', 'srz-mcp-server-wp'));
        }
        
        $product = wc_get_product($args['product_id']);
        
        if (!$product) {
            return new \WP_Error('product_not_found', __('Product not found.', 'srz-mcp-server-wp'));
        }
        
        return array(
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
            'manage_stock' => $product->get_manage_stock(),
            'status' => $product->get_status(),
            'featured' => $product->is_featured(),
            'categories' => wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names')),
            'tags' => wp_get_post_terms($product->get_id(), 'product_tag', array('fields' => 'names')),
            'images' => $this->get_product_images($product),
            'attributes' => $this->get_product_attributes($product),
            'variations' => $this->get_product_variations($product),
            'url' => get_permalink($product->get_id())
        );
    }
    
    /**
     * Create a new product
     */
    public function create_product($args = array()) {
        if (!isset($args['name'])) {
            return new \WP_Error('missing_product_name', __('Product name is required.', 'srz-mcp-server-wp'));
        }
        
        $product = new \WC_Product_Simple();
        $product->set_name($args['name']);
        
        if (isset($args['description'])) {
            $product->set_description($args['description']);
        }
        
        if (isset($args['short_description'])) {
            $product->set_short_description($args['short_description']);
        }
        
        if (isset($args['regular_price'])) {
            $product->set_regular_price($args['regular_price']);
        }
        
        if (isset($args['sale_price'])) {
            $product->set_sale_price($args['sale_price']);
        }
        
        if (isset($args['sku'])) {
            $product->set_sku($args['sku']);
        }
        
        if (isset($args['stock_quantity'])) {
            $product->set_stock_quantity($args['stock_quantity']);
        }
        
        if (isset($args['manage_stock'])) {
            $product->set_manage_stock($args['manage_stock']);
        }
        
        if (isset($args['stock_status'])) {
            $product->set_stock_status($args['stock_status']);
        }
        
        $status = isset($args['status']) ? $args['status'] : 'draft';
        $product->set_status($status);
        
        $product_id = $product->save();
        
        if (!$product_id) {
            return new \WP_Error('product_creation_failed', __('Failed to create product.', 'srz-mcp-server-wp'));
        }
        
        // Set categories
        if (isset($args['categories']) && is_array($args['categories'])) {
            wp_set_post_terms($product_id, $args['categories'], 'product_cat');
        }
        
        // Set tags
        if (isset($args['tags']) && is_array($args['tags'])) {
            wp_set_post_terms($product_id, $args['tags'], 'product_tag');
        }
        
        // Set images
        if (isset($args['images']) && is_array($args['images'])) {
            $this->set_product_images($product_id, $args['images']);
        }
        
        return array(
            'product_id' => $product_id,
            'product_url' => get_permalink($product_id)
        );
    }
    
    /**
     * Update an existing product
     */
    public function update_product($args = array()) {
        if (!isset($args['product_id'])) {
            return new \WP_Error('missing_product_id', __('Product ID is required.', 'srz-mcp-server-wp'));
        }
        
        $product = wc_get_product($args['product_id']);
        
        if (!$product) {
            return new \WP_Error('product_not_found', __('Product not found.', 'srz-mcp-server-wp'));
        }
        
        if (isset($args['name'])) {
            $product->set_name($args['name']);
        }
        
        if (isset($args['description'])) {
            $product->set_description($args['description']);
        }
        
        if (isset($args['regular_price'])) {
            $product->set_regular_price($args['regular_price']);
        }
        
        if (isset($args['sale_price'])) {
            $product->set_sale_price($args['sale_price']);
        }
        
        if (isset($args['stock_quantity'])) {
            $product->set_stock_quantity($args['stock_quantity']);
        }
        
        if (isset($args['stock_status'])) {
            $product->set_stock_status($args['stock_status']);
        }
        
        $result = $product->save();
        
        if (!$result) {
            return new \WP_Error('product_update_failed', __('Failed to update product.', 'srz-mcp-server-wp'));
        }
        
        return array(
            'success' => true,
            'product_id' => $args['product_id']
        );
    }
    
    /**
     * List orders
     */
    public function list_orders($args = array()) {
        $status = isset($args['status']) ? $args['status'] : '';
        $per_page = isset($args['per_page']) ? intval($args['per_page']) : 10;
        $customer_id = isset($args['customer_id']) ? intval($args['customer_id']) : 0;
        $date_from = isset($args['date_from']) ? $args['date_from'] : '';
        $date_to = isset($args['date_to']) ? $args['date_to'] : '';
        
        $query_args = array(
            'post_type' => 'shop_order',
            'posts_per_page' => $per_page,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        if ($status) {
            $query_args['post_status'] = 'wc-' . $status;
        }
        
        if ($customer_id) {
            $query_args['meta_query'] = array(
                array(
                    'key' => '_customer_user',
                    'value' => $customer_id
                )
            );
        }
        
        if ($date_from || $date_to) {
            $date_query = array();
            if ($date_from) {
                $date_query['after'] = $date_from;
            }
            if ($date_to) {
                $date_query['before'] = $date_to;
            }
            $query_args['date_query'] = $date_query;
        }
        
        $orders = get_posts($query_args);
        
        $formatted_orders = array();
        foreach ($orders as $order_post) {
            $order = wc_get_order($order_post->ID);
            
            if (!$order) continue;
            
            $formatted_orders[] = array(
                'id' => $order->get_id(),
                'status' => $order->get_status(),
                'total' => $order->get_total(),
                'currency' => $order->get_currency(),
                'customer_id' => $order->get_customer_id(),
                'customer_email' => $order->get_billing_email(),
                'customer_name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
                'date_created' => $order->get_date_created()->format('Y-m-d H:i:s'),
                'payment_method' => $order->get_payment_method_title(),
                'shipping_method' => $order->get_shipping_method(),
                'item_count' => $order->get_item_count(),
                'url' => admin_url('post.php?post=' . $order->get_id() . '&action=edit')
            );
        }
        
        $total = wp_count_posts('shop_order');
        
        return array(
            'orders' => $formatted_orders,
            'total' => array_sum((array) $total)
        );
    }
    
    /**
     * Get a specific order
     */
    public function get_order($args = array()) {
        if (!isset($args['order_id'])) {
            return new \WP_Error('missing_order_id', __('Order ID is required.', 'srz-mcp-server-wp'));
        }
        
        $order = wc_get_order($args['order_id']);
        
        if (!$order) {
            return new \WP_Error('order_not_found', __('Order not found.', 'srz-mcp-server-wp'));
        }
        
        $items = array();
        foreach ($order->get_items() as $item) {
            $items[] = array(
                'name' => $item->get_name(),
                'quantity' => $item->get_quantity(),
                'total' => $item->get_total(),
                'product_id' => $item->get_product_id()
            );
        }
        
        return array(
            'id' => $order->get_id(),
            'status' => $order->get_status(),
            'total' => $order->get_total(),
            'currency' => $order->get_currency(),
            'customer_id' => $order->get_customer_id(),
            'billing' => array(
                'first_name' => $order->get_billing_first_name(),
                'last_name' => $order->get_billing_last_name(),
                'email' => $order->get_billing_email(),
                'phone' => $order->get_billing_phone(),
                'address' => $order->get_billing_address_1(),
                'city' => $order->get_billing_city(),
                'state' => $order->get_billing_state(),
                'postcode' => $order->get_billing_postcode(),
                'country' => $order->get_billing_country()
            ),
            'shipping' => array(
                'first_name' => $order->get_shipping_first_name(),
                'last_name' => $order->get_shipping_last_name(),
                'address' => $order->get_shipping_address_1(),
                'city' => $order->get_shipping_city(),
                'state' => $order->get_shipping_state(),
                'postcode' => $order->get_shipping_postcode(),
                'country' => $order->get_shipping_country()
            ),
            'payment_method' => $order->get_payment_method_title(),
            'shipping_method' => $order->get_shipping_method(),
            'date_created' => $order->get_date_created()->format('Y-m-d H:i:s'),
            'items' => $items,
            'notes' => $this->get_order_notes($order),
            'url' => admin_url('post.php?post=' . $order->get_id() . '&action=edit')
        );
    }
    
    /**
     * Update order status
     */
    public function update_order_status($args = array()) {
        if (!isset($args['order_id']) || !isset($args['status'])) {
            return new \WP_Error('missing_required_fields', __('Order ID and status are required.', 'srz-mcp-server-wp'));
        }
        
        $order = wc_get_order($args['order_id']);
        
        if (!$order) {
            return new \WP_Error('order_not_found', __('Order not found.', 'srz-mcp-server-wp'));
        }
        
        $order->update_status($args['status']);
        
        if (isset($args['note']) && !empty($args['note'])) {
            $order->add_order_note($args['note']);
        }
        
        return array(
            'success' => true,
            'order_id' => $args['order_id']
        );
    }
    
    /**
     * List customers
     */
    public function list_customers($args = array()) {
        $per_page = isset($args['per_page']) ? intval($args['per_page']) : 10;
        $search = isset($args['search']) ? $args['search'] : '';
        $role = isset($args['role']) ? $args['role'] : 'customer';
        
        $query_args = array(
            'role' => $role,
            'number' => $per_page,
            'orderby' => 'registered',
            'order' => 'DESC'
        );
        
        if ($search) {
            $query_args['search'] = '*' . $search . '*';
        }
        
        $users = get_users($query_args);
        
        $formatted_customers = array();
        foreach ($users as $user) {
            $customer = new \WC_Customer($user->ID);
            
            $formatted_customers[] = array(
                'id' => $user->ID,
                'email' => $user->user_email,
                'first_name' => $customer->get_first_name(),
                'last_name' => $customer->get_last_name(),
                'display_name' => $user->display_name,
                'registered' => $user->user_registered,
                'orders_count' => $customer->get_order_count(),
                'total_spent' => $customer->get_total_spent(),
                'avatar' => get_avatar_url($user->ID)
            );
        }
        
        $total = count_users();
        
        return array(
            'customers' => $formatted_customers,
            'total' => $total['avail_roles'][$role] ?? 0
        );
    }
    
    /**
     * Get a specific customer
     */
    public function get_customer($args = array()) {
        if (!isset($args['customer_id'])) {
            return new \WP_Error('missing_customer_id', __('Customer ID is required.', 'srz-mcp-server-wp'));
        }
        
        $customer = new \WC_Customer($args['customer_id']);
        
        if (!$customer->get_id()) {
            return new \WP_Error('customer_not_found', __('Customer not found.', 'srz-mcp-server-wp'));
        }
        
        return array(
            'id' => $customer->get_id(),
            'email' => $customer->get_email(),
            'first_name' => $customer->get_first_name(),
            'last_name' => $customer->get_last_name(),
            'display_name' => $customer->get_display_name(),
            'registered' => $customer->get_date_created()->format('Y-m-d H:i:s'),
            'orders_count' => $customer->get_order_count(),
            'total_spent' => $customer->get_total_spent(),
            'billing' => array(
                'first_name' => $customer->get_billing_first_name(),
                'last_name' => $customer->get_billing_last_name(),
                'email' => $customer->get_billing_email(),
                'phone' => $customer->get_billing_phone(),
                'address' => $customer->get_billing_address_1(),
                'city' => $customer->get_billing_city(),
                'state' => $customer->get_billing_state(),
                'postcode' => $customer->get_billing_postcode(),
                'country' => $customer->get_billing_country()
            ),
            'shipping' => array(
                'first_name' => $customer->get_shipping_first_name(),
                'last_name' => $customer->get_shipping_last_name(),
                'address' => $customer->get_shipping_address_1(),
                'city' => $customer->get_shipping_city(),
                'state' => $customer->get_shipping_state(),
                'postcode' => $customer->get_shipping_postcode(),
                'country' => $customer->get_shipping_country()
            ),
            'avatar' => get_avatar_url($customer->get_id())
        );
    }
    
    /**
     * List coupons
     */
    public function list_coupons($args = array()) {
        $status = isset($args['status']) ? $args['status'] : 'publish';
        $per_page = isset($args['per_page']) ? intval($args['per_page']) : 10;
        
        $query_args = array(
            'post_type' => 'shop_coupon',
            'post_status' => $status,
            'posts_per_page' => $per_page,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        $coupons = get_posts($query_args);
        
        $formatted_coupons = array();
        foreach ($coupons as $coupon_post) {
            $coupon = new \WC_Coupon($coupon_post->ID);
            
            $formatted_coupons[] = array(
                'id' => $coupon->get_id(),
                'code' => $coupon->get_code(),
                'discount_type' => $coupon->get_discount_type(),
                'amount' => $coupon->get_amount(),
                'description' => $coupon->get_description(),
                'usage_limit' => $coupon->get_usage_limit(),
                'usage_count' => $coupon->get_usage_count(),
                'expiry_date' => $coupon->get_date_expires() ? $coupon->get_date_expires()->format('Y-m-d') : null,
                'status' => $coupon->get_status()
            );
        }
        
        $total = wp_count_posts('shop_coupon');
        
        return array(
            'coupons' => $formatted_coupons,
            'total' => $total->$status
        );
    }
    
    /**
     * Create a new coupon
     */
    public function create_coupon($args = array()) {
        if (!isset($args['code']) || !isset($args['discount_type']) || !isset($args['amount'])) {
            return new \WP_Error('missing_required_fields', __('Code, discount type, and amount are required.', 'srz-mcp-server-wp'));
        }
        
        $coupon = new \WC_Coupon();
        $coupon->set_code($args['code']);
        $coupon->set_discount_type($args['discount_type']);
        $coupon->set_amount($args['amount']);
        
        if (isset($args['description'])) {
            $coupon->set_description($args['description']);
        }
        
        if (isset($args['usage_limit'])) {
            $coupon->set_usage_limit($args['usage_limit']);
        }
        
        if (isset($args['expiry_date'])) {
            $coupon->set_date_expires($args['expiry_date']);
        }
        
        $coupon_id = $coupon->save();
        
        if (!$coupon_id) {
            return new \WP_Error('coupon_creation_failed', __('Failed to create coupon.', 'srz-mcp-server-wp'));
        }
        
        return array(
            'coupon_id' => $coupon_id
        );
    }
    
    /**
     * Get sales report
     */
    public function get_sales_report($args = array()) {
        $period = isset($args['period']) ? $args['period'] : 'last_30_days';
        $date_from = isset($args['date_from']) ? $args['date_from'] : '';
        $date_to = isset($args['date_to']) ? $args['date_to'] : '';
        
        // Set date range based on period
        if (!$date_from || !$date_to) {
            switch ($period) {
                case 'today':
                    $date_from = $date_to = current_time('Y-m-d');
                    break;
                case 'yesterday':
                    $date_from = $date_to = date('Y-m-d', strtotime('-1 day'));
                    break;
                case 'last_7_days':
                    $date_from = date('Y-m-d', strtotime('-7 days'));
                    $date_to = current_time('Y-m-d');
                    break;
                case 'last_30_days':
                    $date_from = date('Y-m-d', strtotime('-30 days'));
                    $date_to = current_time('Y-m-d');
                    break;
                case 'this_month':
                    $date_from = date('Y-m-01');
                    $date_to = current_time('Y-m-d');
                    break;
                case 'last_month':
                    $date_from = date('Y-m-01', strtotime('first day of last month'));
                    $date_to = date('Y-m-t', strtotime('last day of last month'));
                    break;
            }
        }
        
        // Get orders in date range
        $orders = wc_get_orders(array(
            'status' => array('wc-completed', 'wc-processing'),
            'date_created' => $date_from . '...' . $date_to,
            'limit' => -1
        ));
        
        $total_sales = 0;
        $total_orders = count($orders);
        $product_sales = array();
        
        foreach ($orders as $order) {
            $total_sales += $order->get_total();
            
            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                if (!isset($product_sales[$product_id])) {
                    $product_sales[$product_id] = array(
                        'name' => $item->get_name(),
                        'quantity' => 0,
                        'revenue' => 0
                    );
                }
                $product_sales[$product_id]['quantity'] += $item->get_quantity();
                $product_sales[$product_id]['revenue'] += $item->get_total();
            }
        }
        
        // Sort products by revenue
        uasort($product_sales, function($a, $b) {
            return $b['revenue'] - $a['revenue'];
        });
        
        $top_products = array_slice($product_sales, 0, 5, true);
        
        return array(
            'total_sales' => wc_price($total_sales),
            'total_orders' => $total_orders,
            'average_order_value' => $total_orders > 0 ? wc_price($total_sales / $total_orders) : wc_price(0),
            'top_products' => $top_products,
            'period' => $period,
            'date_from' => $date_from,
            'date_to' => $date_to
        );
    }
    
    /**
     * Get WooCommerce settings
     */
    public function get_wc_settings($args = array()) {
        return array(
            'currency' => get_woocommerce_currency(),
            'currency_symbol' => get_woocommerce_currency_symbol(),
            'currency_position' => get_option('woocommerce_currency_pos'),
            'shop_page_id' => wc_get_page_id('shop'),
            'cart_page_id' => wc_get_page_id('cart'),
            'checkout_page_id' => wc_get_page_id('checkout'),
            'myaccount_page_id' => wc_get_page_id('myaccount'),
            'weight_unit' => get_option('woocommerce_weight_unit'),
            'dimension_unit' => get_option('woocommerce_dimension_unit'),
            'enable_taxes' => get_option('woocommerce_calc_taxes'),
            'enable_coupons' => get_option('woocommerce_enable_coupons'),
            'enable_guest_checkout' => get_option('woocommerce_enable_guest_checkout')
        );
    }
    
    /**
     * Get product images
     */
    private function get_product_images($product) {
        $images = array();
        
        if ($product->get_image_id()) {
            $images[] = wp_get_attachment_image_url($product->get_image_id(), 'full');
        }
        
        $gallery_ids = $product->get_gallery_image_ids();
        foreach ($gallery_ids as $gallery_id) {
            $images[] = wp_get_attachment_image_url($gallery_id, 'full');
        }
        
        return $images;
    }
    
    /**
     * Get product attributes
     */
    private function get_product_attributes($product) {
        $attributes = array();
        
        foreach ($product->get_attributes() as $attribute) {
            $attributes[] = array(
                'name' => $attribute->get_name(),
                'options' => $attribute->get_options(),
                'visible' => $attribute->get_visible()
            );
        }
        
        return $attributes;
    }
    
    /**
     * Get product variations
     */
    private function get_product_variations($product) {
        if (!$product->is_type('variable')) {
            return array();
        }
        
        $variations = array();
        $variation_ids = $product->get_children();
        
        foreach ($variation_ids as $variation_id) {
            $variation = wc_get_product($variation_id);
            if ($variation) {
                $variations[] = array(
                    'id' => $variation->get_id(),
                    'sku' => $variation->get_sku(),
                    'price' => $variation->get_price(),
                    'stock_quantity' => $variation->get_stock_quantity(),
                    'attributes' => $variation->get_variation_attributes()
                );
            }
        }
        
        return $variations;
    }
    
    /**
     * Set product images from URLs
     */
    private function set_product_images($product_id, $image_urls) {
        $upload_dir = wp_upload_dir();
        $image_ids = array();
        
        foreach ($image_urls as $index => $image_url) {
            $image_data = file_get_contents($image_url);
            $filename = basename($image_url);
            
            if (wp_mkdir_p($upload_dir['path'])) {
                $file = $upload_dir['path'] . '/' . $filename;
            } else {
                $file = $upload_dir['basedir'] . '/' . $filename;
            }
            
            file_put_contents($file, $image_data);
            
            $wp_filetype = wp_check_filetype($filename, null);
            $attachment = array(
                'post_mime_type' => $wp_filetype['type'],
                'post_title' => sanitize_file_name($filename),
                'post_content' => '',
                'post_status' => 'inherit'
            );
            
            $attach_id = wp_insert_attachment($attachment, $file, $product_id);
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $file);
            wp_update_attachment_metadata($attach_id, $attach_data);
            
            $image_ids[] = $attach_id;
            
            // Set first image as featured image
            if ($index === 0) {
                set_post_thumbnail($product_id, $attach_id);
            }
        }
        
        // Set gallery images
        if (count($image_ids) > 1) {
            update_post_meta($product_id, '_product_image_gallery', implode(',', array_slice($image_ids, 1)));
        }
    }
    
    /**
     * Get order notes
     */
    private function get_order_notes($order) {
        $notes = array();
        
        foreach ($order->get_customer_order_notes() as $note) {
            $notes[] = array(
                'content' => $note->comment_content,
                'date' => $note->comment_date,
                'author' => $note->comment_author
            );
        }
        
        return $notes;
    }
}
