<?php
/**
 * WooCommerce Product Editor Module
 * 
 * Provides comprehensive product editing capabilities including:
 * - Product CRUD operations (Create, Read, Update, Delete)
 * - Category management (add, remove, update categories)
 * - Tag management (add, remove, update tags)
 * - Product content editing (title, description, short description)
 * - Product attributes management
 * - Product images and galleries
 * - Pricing and inventory management
 * - Product variations (for variable products)
 * - Bulk operations
 * 
 * @package SRZ_MCP_Server_WP
 * @subpackage WooCommerce
 * @since 1.0.0
 */

namespace SRZ_MCP_Server_WP\WooCommerce;

use SRZ_MCP_Server_WP\Core\Abilities_Manager;

class WooCommerce_Product_Editor {
    
    private $abilities_manager;
    
    public function __construct(Abilities_Manager $abilities_manager) {
        $this->abilities_manager = $abilities_manager;
        $this->register_abilities();
    }
    
    /**
     * Register product editing abilities
     */
    private function register_abilities() {
        // Product CRUD Operations
        $this->abilities_manager->register_ability('woo/product/create', [
            'name' => 'Create WooCommerce Product',
            'description' => 'Creates a new WooCommerce product with all attributes',
            'handler' => [$this, 'create_product']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/update', [
            'name' => 'Update WooCommerce Product',
            'description' => 'Updates an existing WooCommerce product with new data',
            'handler' => [$this, 'update_product']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/delete', [
            'name' => 'Delete WooCommerce Product',
            'description' => 'Deletes a WooCommerce product permanently',
            'handler' => [$this, 'delete_product']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/get', [
            'name' => 'Get WooCommerce Product Details',
            'description' => 'Retrieves detailed information about a specific product',
            'handler' => [$this, 'get_product']
        ]);
        
        // Category Management
        $this->abilities_manager->register_ability('woo/product/categories/add', [
            'name' => 'Add Product Categories',
            'description' => 'Adds categories to a WooCommerce product',
            'handler' => [$this, 'add_product_categories']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/categories/remove', [
            'name' => 'Remove Product Categories',
            'description' => 'Removes categories from a WooCommerce product',
            'handler' => [$this, 'remove_product_categories']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/categories/update', [
            'name' => 'Update Product Categories',
            'description' => 'Updates/replaces all categories for a WooCommerce product',
            'handler' => [$this, 'update_product_categories']
        ]);
        
        // Tag Management
        $this->abilities_manager->register_ability('woo/product/tags/add', [
            'name' => 'Add Product Tags',
            'description' => 'Adds tags to a WooCommerce product',
            'handler' => [$this, 'add_product_tags']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/tags/remove', [
            'name' => 'Remove Product Tags',
            'description' => 'Removes tags from a WooCommerce product',
            'handler' => [$this, 'remove_product_tags']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/tags/update', [
            'name' => 'Update Product Tags',
            'description' => 'Updates/replaces all tags for a WooCommerce product',
            'handler' => [$this, 'update_product_tags']
        ]);
        
        // Content Management
        $this->abilities_manager->register_ability('woo/product/content/update', [
            'name' => 'Update Product Content',
            'description' => 'Updates product title, description, and short description',
            'handler' => [$this, 'update_product_content']
        ]);
        
        // Attributes Management
        $this->abilities_manager->register_ability('woo/product/attributes/add', [
            'name' => 'Add Product Attributes',
            'description' => 'Adds custom attributes to a WooCommerce product',
            'handler' => [$this, 'add_product_attributes']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/attributes/update', [
            'name' => 'Update Product Attributes',
            'description' => 'Updates existing attributes for a WooCommerce product',
            'handler' => [$this, 'update_product_attributes']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/attributes/remove', [
            'name' => 'Remove Product Attributes',
            'description' => 'Removes attributes from a WooCommerce product',
            'handler' => [$this, 'remove_product_attributes']
        ]);
        
        // Pricing and Inventory
        $this->abilities_manager->register_ability('woo/product/pricing/update', [
            'name' => 'Update Product Pricing',
            'description' => 'Updates product pricing including regular price, sale price, and sale dates',
            'handler' => [$this, 'update_product_pricing']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/inventory/update', [
            'name' => 'Update Product Inventory',
            'description' => 'Updates product stock quantity, stock status, and inventory settings',
            'handler' => [$this, 'update_product_inventory']
        ]);
        
        // Images and Gallery
        $this->abilities_manager->register_ability('woo/product/images/set', [
            'name' => 'Set Product Images',
            'description' => 'Sets featured image and product gallery images',
            'handler' => [$this, 'set_product_images']
        ]);
        
        // Variations (for variable products)
        $this->abilities_manager->register_ability('woo/product/variations/create', [
            'name' => 'Create Product Variations',
            'description' => 'Creates variations for a variable product',
            'handler' => [$this, 'create_product_variations']
        ]);
        
        $this->abilities_manager->register_ability('woo/product/variations/update', [
            'name' => 'Update Product Variations',
            'description' => 'Updates existing product variations',
            'handler' => [$this, 'update_product_variations']
        ]);
        
        // Bulk Operations
        $this->abilities_manager->register_ability('woo/products/bulk-update', [
            'name' => 'Bulk Update Products',
            'description' => 'Updates multiple products at once with the same data',
            'handler' => [$this, 'bulk_update_products']
        ]);
        
        $this->abilities_manager->register_ability('woo/products/bulk-categories', [
            'name' => 'Bulk Update Product Categories',
            'description' => 'Updates categories for multiple products at once',
            'handler' => [$this, 'bulk_update_product_categories']
        ]);
        
        $this->abilities_manager->register_ability('woo/products/bulk-pricing', [
            'name' => 'Bulk Update Product Pricing',
            'description' => 'Updates pricing for multiple products at once',
            'handler' => [$this, 'bulk_update_product_pricing']
        ]);
        
        // Utility Functions
        $this->abilities_manager->register_ability('woo/categories/list', [
            'name' => 'List Product Categories',
            'description' => 'Lists all available product categories',
            'handler' => [$this, 'list_product_categories']
        ]);
        
        $this->abilities_manager->register_ability('woo/tags/list', [
            'name' => 'List Product Tags',
            'description' => 'Lists all available product tags',
            'handler' => [$this, 'list_product_tags']
        ]);
        
        $this->abilities_manager->register_ability('woo/attributes/list', [
            'name' => 'List Product Attributes',
            'description' => 'Lists all available product attributes',
            'handler' => [$this, 'list_product_attributes']
        ]);
    }
    
    /**
     * Create a new WooCommerce product
     */
    public function create_product($params) {
        try {
            $product_data = $params['product_data'] ?? [];
            
            if (empty($product_data['name'])) {
                return [
                    'success' => false,
                    'message' => 'Product name is required'
                ];
            }
            
            $product = new \WC_Product_Simple();
            $product->set_name($product_data['name']);
            
            // Set basic product data
            if (isset($product_data['description'])) {
                $product->set_description($product_data['description']);
            }
            if (isset($product_data['short_description'])) {
                $product->set_short_description($product_data['short_description']);
            }
            if (isset($product_data['regular_price'])) {
                $product->set_regular_price($product_data['regular_price']);
            }
            if (isset($product_data['sale_price'])) {
                $product->set_sale_price($product_data['sale_price']);
            }
            if (isset($product_data['sku'])) {
                $product->set_sku($product_data['sku']);
            }
            if (isset($product_data['stock_quantity'])) {
                $product->set_stock_quantity($product_data['stock_quantity']);
            }
            if (isset($product_data['stock_status'])) {
                $product->set_stock_status($product_data['stock_status']);
            }
            
            $product_id = $product->save();
            
            if ($product_id) {
                // Set categories if provided
                if (isset($product_data['categories']) && is_array($product_data['categories'])) {
                    $this->set_product_categories($product_id, $product_data['categories']);
                }
                
                // Set tags if provided
                if (isset($product_data['tags']) && is_array($product_data['tags'])) {
                    $this->set_product_tags($product_id, $product_data['tags']);
                }
                
                return [
                    'success' => true,
                    'message' => 'Product created successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'product_name' => $product_data['name']
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to create product'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error creating product: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update an existing WooCommerce product
     */
    public function update_product($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $product_data = $params['product_data'] ?? [];
            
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
            
            // Update basic product data
            if (isset($product_data['name'])) {
                $product->set_name($product_data['name']);
            }
            if (isset($product_data['description'])) {
                $product->set_description($product_data['description']);
            }
            if (isset($product_data['short_description'])) {
                $product->set_short_description($product_data['short_description']);
            }
            if (isset($product_data['regular_price'])) {
                $product->set_regular_price($product_data['regular_price']);
            }
            if (isset($product_data['sale_price'])) {
                $product->set_sale_price($product_data['sale_price']);
            }
            if (isset($product_data['sku'])) {
                $product->set_sku($product_data['sku']);
            }
            if (isset($product_data['stock_quantity'])) {
                $product->set_stock_quantity($product_data['stock_quantity']);
            }
            if (isset($product_data['stock_status'])) {
                $product->set_stock_status($product_data['stock_status']);
            }
            
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'product_name' => $product->get_name()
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
                'message' => 'Error updating product: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Delete a WooCommerce product
     */
    public function delete_product($params) {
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
            
            $product_name = $product->get_name();
            $result = wp_delete_post($product_id, true);
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product deleted successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'product_name' => $product_name
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to delete product'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error deleting product: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get detailed product information
     */
    public function get_product($params) {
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
            
            // Get categories
            $categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'names']);
            
            // Get tags
            $tags = wp_get_post_terms($product_id, 'product_tag', ['fields' => 'names']);
            
            // Get attributes
            $attributes = $product->get_attributes();
            $attribute_data = [];
            foreach ($attributes as $attribute) {
                $attribute_data[] = [
                    'name' => $attribute->get_name(),
                    'value' => $attribute->get_options(),
                    'visible' => $attribute->get_visible(),
                    'variation' => $attribute->get_variation()
                ];
            }
            
            return [
                'success' => true,
                'data' => [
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
                    'attributes' => $attribute_data,
                    'featured_image' => wp_get_attachment_url($product->get_image_id()),
                    'gallery_images' => $product->get_gallery_image_ids(),
                    'status' => $product->get_status(),
                    'date_created' => $product->get_date_created(),
                    'date_modified' => $product->get_date_modified()
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving product: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Add categories to a product
     */
    public function add_product_categories($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $categories = $params['categories'] ?? [];
            
            if (!$product_id || empty($categories)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and categories are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Get existing categories
            $existing_categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'ids']);
            
            // Add new categories
            $new_categories = array_merge($existing_categories, $categories);
            $result = wp_set_post_terms($product_id, $new_categories, 'product_cat');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Categories added successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'categories_added' => $categories
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to add categories'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error adding categories: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Remove categories from a product
     */
    public function remove_product_categories($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $categories = $params['categories'] ?? [];
            
            if (!$product_id || empty($categories)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and categories are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Get existing categories
            $existing_categories = wp_get_post_terms($product_id, 'product_cat', ['fields' => 'ids']);
            
            // Remove specified categories
            $remaining_categories = array_diff($existing_categories, $categories);
            $result = wp_set_post_terms($product_id, $remaining_categories, 'product_cat');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Categories removed successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'categories_removed' => $categories
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to remove categories'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error removing categories: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update/replace all categories for a product
     */
    public function update_product_categories($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $categories = $params['categories'] ?? [];
            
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
            
            $result = wp_set_post_terms($product_id, $categories, 'product_cat');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Categories updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'categories' => $categories
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update categories'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating categories: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Add tags to a product
     */
    public function add_product_tags($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $tags = $params['tags'] ?? [];
            
            if (!$product_id || empty($tags)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and tags are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Get existing tags
            $existing_tags = wp_get_post_terms($product_id, 'product_tag', ['fields' => 'names']);
            
            // Add new tags
            $new_tags = array_merge($existing_tags, $tags);
            $result = wp_set_post_terms($product_id, $new_tags, 'product_tag');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Tags added successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'tags_added' => $tags
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to add tags'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error adding tags: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Remove tags from a product
     */
    public function remove_product_tags($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $tags = $params['tags'] ?? [];
            
            if (!$product_id || empty($tags)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and tags are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Get existing tags
            $existing_tags = wp_get_post_terms($product_id, 'product_tag', ['fields' => 'names']);
            
            // Remove specified tags
            $remaining_tags = array_diff($existing_tags, $tags);
            $result = wp_set_post_terms($product_id, $remaining_tags, 'product_tag');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Tags removed successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'tags_removed' => $tags
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to remove tags'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error removing tags: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update/replace all tags for a product
     */
    public function update_product_tags($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $tags = $params['tags'] ?? [];
            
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
            
            $result = wp_set_post_terms($product_id, $tags, 'product_tag');
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Tags updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'tags' => $tags
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update tags'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating tags: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update product content (title, description, short description)
     */
    public function update_product_content($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $content_data = $params['content'] ?? [];
            
            if (!$product_id || empty($content_data)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and content data are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Update content fields
            if (isset($content_data['title'])) {
                $product->set_name($content_data['title']);
            }
            if (isset($content_data['description'])) {
                $product->set_description($content_data['description']);
            }
            if (isset($content_data['short_description'])) {
                $product->set_short_description($content_data['short_description']);
            }
            
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product content updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'updated_fields' => array_keys($content_data)
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update product content'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating product content: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Add attributes to a product
     */
    public function add_product_attributes($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $attributes = $params['attributes'] ?? [];
            
            if (!$product_id || empty($attributes)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and attributes are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            $product_attributes = $product->get_attributes();
            
            foreach ($attributes as $attribute) {
                $attribute_name = $attribute['name'] ?? '';
                $attribute_values = $attribute['values'] ?? [];
                $visible = $attribute['visible'] ?? true;
                $variation = $attribute['variation'] ?? false;
                
                if ($attribute_name && !empty($attribute_values)) {
                    $attribute_object = new \WC_Product_Attribute();
                    $attribute_object->set_name($attribute_name);
                    $attribute_object->set_options($attribute_values);
                    $attribute_object->set_visible($visible);
                    $attribute_object->set_variation($variation);
                    
                    $product_attributes[] = $attribute_object;
                }
            }
            
            $product->set_attributes($product_attributes);
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Attributes added successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'attributes_added' => count($attributes)
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to add attributes'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error adding attributes: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update product pricing
     */
    public function update_product_pricing($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $pricing_data = $params['pricing'] ?? [];
            
            if (!$product_id || empty($pricing_data)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and pricing data are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Update pricing fields
            if (isset($pricing_data['regular_price'])) {
                $product->set_regular_price($pricing_data['regular_price']);
            }
            if (isset($pricing_data['sale_price'])) {
                $product->set_sale_price($pricing_data['sale_price']);
            }
            if (isset($pricing_data['date_on_sale_from'])) {
                $product->set_date_on_sale_from($pricing_data['date_on_sale_from']);
            }
            if (isset($pricing_data['date_on_sale_to'])) {
                $product->set_date_on_sale_to($pricing_data['date_on_sale_to']);
            }
            
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product pricing updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'updated_fields' => array_keys($pricing_data)
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update product pricing'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating product pricing: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update product inventory
     */
    public function update_product_inventory($params) {
        try {
            $product_id = $params['product_id'] ?? 0;
            $inventory_data = $params['inventory'] ?? [];
            
            if (!$product_id || empty($inventory_data)) {
                return [
                    'success' => false,
                    'message' => 'Product ID and inventory data are required'
                ];
            }
            
            $product = wc_get_product($product_id);
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
            
            // Update inventory fields
            if (isset($inventory_data['stock_quantity'])) {
                $product->set_stock_quantity($inventory_data['stock_quantity']);
            }
            if (isset($inventory_data['stock_status'])) {
                $product->set_stock_status($inventory_data['stock_status']);
            }
            if (isset($inventory_data['manage_stock'])) {
                $product->set_manage_stock($inventory_data['manage_stock']);
            }
            if (isset($inventory_data['backorders'])) {
                $product->set_backorders($inventory_data['backorders']);
            }
            
            $result = $product->save();
            
            if ($result) {
                return [
                    'success' => true,
                    'message' => 'Product inventory updated successfully',
                    'data' => [
                        'product_id' => $product_id,
                        'updated_fields' => array_keys($inventory_data)
                    ]
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to update product inventory'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating product inventory: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * List all product categories
     */
    public function list_product_categories($params) {
        try {
            $categories = get_terms([
                'taxonomy' => 'product_cat',
                'hide_empty' => false,
                'fields' => 'all'
            ]);
            
            $category_data = [];
            foreach ($categories as $category) {
                $category_data[] = [
                    'id' => $category->term_id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'parent' => $category->parent,
                    'count' => $category->count
                ];
            }
            
            return [
                'success' => true,
                'data' => [
                    'categories' => $category_data,
                    'total' => count($category_data)
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error listing categories: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * List all product tags
     */
    public function list_product_tags($params) {
        try {
            $tags = get_terms([
                'taxonomy' => 'product_tag',
                'hide_empty' => false,
                'fields' => 'all'
            ]);
            
            $tag_data = [];
            foreach ($tags as $tag) {
                $tag_data[] = [
                    'id' => $tag->term_id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                    'description' => $tag->description,
                    'count' => $tag->count
                ];
            }
            
            return [
                'success' => true,
                'data' => [
                    'tags' => $tag_data,
                    'total' => count($tag_data)
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error listing tags: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * List all product attributes
     */
    public function list_product_attributes($params) {
        try {
            $attributes = wc_get_attribute_taxonomies();
            
            $attribute_data = [];
            foreach ($attributes as $attribute) {
                $attribute_data[] = [
                    'id' => $attribute->attribute_id,
                    'name' => $attribute->attribute_name,
                    'label' => $attribute->attribute_label,
                    'type' => $attribute->attribute_type,
                    'orderby' => $attribute->attribute_orderby,
                    'public' => $attribute->attribute_public
                ];
            }
            
            return [
                'success' => true,
                'data' => [
                    'attributes' => $attribute_data,
                    'total' => count($attribute_data)
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Error listing attributes: ' . $e->getMessage()
            ];
        }
    }
    
    // Additional methods for remaining abilities would go here...
    // (bulk operations, variations, images, etc.)
    
    /**
     * Helper method to set product categories
     */
    private function set_product_categories($product_id, $categories) {
        return wp_set_post_terms($product_id, $categories, 'product_cat');
    }
    
    /**
     * Helper method to set product tags
     */
    private function set_product_tags($product_id, $tags) {
        return wp_set_post_terms($product_id, $tags, 'product_tag');
    }
}
