<?php
/**
 * INKMODE Template Tags
 * Helper functions for the theme
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Fallback menu
 */
function inkmode_fallback_menu() {
    ?>
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">Shop</a>
    <a href="<?php echo esc_url(home_url('/drops')); ?>">Drops</a>
    <a href="<?php echo esc_url(home_url('/about')); ?>">About</a>
    <a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a>
    <?php
}

/**
 * Get product badge
 */
function inkmode_get_product_badge($product) {
    $badges = array();
    
    if ($product->is_featured()) {
        $badges[] = '<span class="inkmode-badge inkmode-badge-drop">Drop</span>';
    }
    
    if (!$product->is_in_stock()) {
        $badges[] = '<span class="inkmode-badge inkmode-badge-sold-out">Sold Out</span>';
    }
    
    if ($product->is_on_sale()) {
        $badges[] = '<span class="inkmode-badge inkmode-badge-new">Sale</span>';
    }
    
    // Check if new (within last 30 days)
    $post_date = get_the_date('U', $product->get_id());
    $thirty_days_ago = strtotime('-30 days');
    if ($post_date > $thirty_days_ago && $product->is_in_stock()) {
        $badges[] = '<span class="inkmode-badge inkmode-badge-new">New</span>';
    }
    
    return implode('', $badges);
}

/**
 * Display product card
 */
function inkmode_product_card($product, $show_badges = true, $show_wishlist = true) {
    ?>
    <div class="inkmode-product-card">
        <div class="inkmode-product-image">
            <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>">
                <?php echo $product->get_image('woocommerce_thumbnail'); ?>
            </a>
            
            <?php if ($show_badges) : ?>
            <div class="inkmode-product-badges">
                <?php echo inkmode_get_product_badge($product); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($show_wishlist) : ?>
            <div class="inkmode-product-actions">
                <button class="inkmode-product-action-btn inkmode-wishlist-btn <?php echo inkmode_is_in_wishlist($product->get_id()) ? 'active' : ''; ?>" 
                        data-product-id="<?php echo esc_attr($product->get_id()); ?>"
                        aria-label="<?php esc_attr_e('Add to wishlist', 'inkmode'); ?>">
                    <i class="<?php echo inkmode_is_in_wishlist($product->get_id()) ? 'fas' : 'far'; ?> fa-heart"></i>
                </button>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="inkmode-product-info">
            <h3 class="inkmode-product-title">
                <a href="<?php echo esc_url(get_permalink($product->get_id())); ?>">
                    <?php echo esc_html($product->get_name()); ?>
                </a>
            </h3>
            <p class="inkmode-product-price"><?php echo $product->get_price_html(); ?></p>
        </div>
    </div>
    <?php
}

/**
 * Display free shipping progress bar
 */
function inkmode_free_shipping_progress() {
    if (!class_exists('WooCommerce') || is_admin()) {
        return;
    }
    
    $threshold = inkmode_get_option('free_shipping_threshold', 999);
    $current = WC()->cart->get_subtotal();
    $remaining = $threshold - $current;
    $percentage = min(100, ($current / $threshold) * 100);
    
    ?>
    <div class="inkmode-shipping-progress">
        <?php if ($remaining > 0) : ?>
            <p class="inkmode-shipping-progress-text">
                <?php printf(
                    __('Add <strong>₹%s</strong> more to get <strong>FREE SHIPPING</strong>', 'inkmode'),
                    number_format($remaining)
                ); ?>
            </p>
        <?php else : ?>
            <p class="inkmode-shipping-progress-text">
                <strong><?php esc_html_e('🎉 Congratulations! You qualify for FREE SHIPPING!', 'inkmode'); ?></strong>
            </p>
        <?php endif; ?>
        
        <div class="inkmode-shipping-progress-bar">
            <div class="inkmode-shipping-progress-fill" style="width: <?php echo esc_attr($percentage); ?>%;"></div>
        </div>
    </div>
    <?php
}

/**
 * Display COD availability notice
 */
function inkmode_cod_notice() {
    if (!class_exists('WooCommerce') || is_admin()) {
        return;
    }
    
    $cod_limit = inkmode_get_option('cod_limit', 1999);
    $current = WC()->cart->get_total('edit');
    
    if ($current > $cod_limit) {
        ?>
        <div class="inkmode-cod-notice">
            <i class="fas fa-info-circle"></i>
            <?php printf(
                __('Cash on Delivery is not available for orders above ₹%s. Please use prepaid payment.', 'inkmode'),
                number_format($cod_limit)
            ); ?>
        </div>
        <?php
    }
}

/**
 * Get drops products
 */
function inkmode_get_drops_products($limit = 4) {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'meta_query'     => array(
            array(
                'key'   => '_featured',
                'value' => 'yes',
            ),
        ),
    );
    
    return new WP_Query($args);
}

/**
 * Get best sellers
 */
function inkmode_get_bestsellers($limit = 8) {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'meta_key'       => 'total_sales',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Get new arrivals
 */
function inkmode_get_new_arrivals($limit = 8) {
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );
    
    return new WP_Query($args);
}

/**
 * Format price for display
 */
function inkmode_format_price($price) {
    return '₹' . number_format($price);
}

/**
 * Check if product is a drop
 */
function inkmode_is_drop_product($product_id) {
    $product = wc_get_product($product_id);
    return $product && $product->is_featured();
}

/**
 * Get related products
 */
function inkmode_get_related_products($product_id, $limit = 4) {
    $related_ids = wc_get_related_products($product_id, $limit);
    
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'post__in'       => $related_ids,
        'orderby'        => 'post__in',
    );
    
    return new WP_Query($args);
}

/**
 * Display order status timeline
 */
function inkmode_order_status_timeline($order) {
    $statuses = array(
        'pending'    => array('label' => 'Order Placed', 'icon' => 'fa-check-circle'),
        'processing' => array('label' => 'Processing', 'icon' => 'fa-cog'),
        'shipped'    => array('label' => 'Shipped', 'icon' => 'fa-shipping-fast'),
        'completed'  => array('label' => 'Delivered', 'icon' => 'fa-box-open'),
    );
    
    $current_status = $order->get_status();
    $status_order = array_keys($statuses);
    $current_index = array_search($current_status, $status_order);
    
    ?>
    <div class="inkmode-order-timeline">
        <?php foreach ($statuses as $status => $data) :
            $index = array_search($status, $status_order);
            $is_completed = $index <= $current_index;
            $is_current = $status === $current_status;
            ?>
            <div class="inkmode-timeline-step <?php echo $is_completed ? 'completed' : ''; ?> <?php echo $is_current ? 'current' : ''; ?>">
                <div class="inkmode-timeline-icon">
                    <i class="fas <?php echo esc_attr($data['icon']); ?>"></i>
                </div>
                <span class="inkmode-timeline-label"><?php echo esc_html($data['label']); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}
