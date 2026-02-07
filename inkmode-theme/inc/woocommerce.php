<?php
/**
 * INKMODE WooCommerce Functions
 * WooCommerce-specific customizations
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Disable WooCommerce default styles
 */
add_filter('woocommerce_enqueue_styles', 'inkmode_dequeue_wc_styles');
function inkmode_dequeue_wc_styles($enqueue_styles) {
    // Keep general styles but allow theme to override
    return $enqueue_styles;
}

/**
 * Change number of products per page
 */
add_filter('loop_shop_per_page', 'inkmode_products_per_page');
function inkmode_products_per_page($cols) {
    return 12;
}

/**
 * Change number of product columns
 */
add_filter('loop_shop_columns', 'inkmode_loop_columns');
function inkmode_loop_columns() {
    return 4;
}

/**
 * Change related products columns and count
 */
add_filter('woocommerce_output_related_products_args', 'inkmode_related_products_args');
function inkmode_related_products_args($args) {
    $args['posts_per_page'] = 4;
    $args['columns'] = 4;
    return $args;
}

/**
 * Add wrapper around product images
 */
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
add_action('woocommerce_before_shop_loop_item_title', 'inkmode_product_thumbnail_wrapper', 10);
function inkmode_product_thumbnail_wrapper() {
    global $product;
    
    echo '<div class="inkmode-product-image">';
    echo woocommerce_get_product_thumbnail();
    
    // Add badges
    echo '<div class="inkmode-product-badges">';
    echo inkmode_get_product_badge($product);
    echo '</div>';
    
    // Add wishlist button
    echo '<div class="inkmode-product-actions">';
    echo '<button class="inkmode-product-action-btn inkmode-wishlist-btn ' . (inkmode_is_in_wishlist($product->get_id()) ? 'active' : '') . '" 
            data-product-id="' . esc_attr($product->get_id()) . '"
            aria-label="' . esc_attr__('Add to wishlist', 'inkmode') . '">
            <i class="' . (inkmode_is_in_wishlist($product->get_id()) ? 'fas' : 'far') . ' fa-heart"></i>
          </button>';
    echo '</div>';
    
    echo '</div>';
}

/**
 * Remove default WooCommerce breadcrumb
 */
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

/**
 * Custom breadcrumb
 */
add_action('woocommerce_before_main_content', 'inkmode_custom_breadcrumb', 20);
function inkmode_custom_breadcrumb() {
    if (is_shop() || is_product_category() || is_product()) {
        woocommerce_breadcrumb(array(
            'delimiter'   => ' <span class="delimiter">/</span> ',
            'wrap_before' => '<nav class="woocommerce-breadcrumb" itemprop="breadcrumb">',
            'wrap_after'  => '</nav>',
        ));
    }
}

/**
 * Add free shipping progress bar before cart
 */
add_action('woocommerce_before_cart', 'inkmode_free_shipping_progress', 5);
add_action('woocommerce_before_checkout_form', 'inkmode_free_shipping_progress', 5);

/**
 * Add COD notice in checkout
 */
add_action('woocommerce_review_order_before_payment', 'inkmode_cod_notice', 5);

/**
 * Custom single product layout
 */
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

/**
 * Add product details accordion
 */
add_action('woocommerce_single_product_summary', 'inkmode_product_details_accordion', 35);
function inkmode_product_details_accordion() {
    global $product;
    
    // Get product attributes
    $attributes = $product->get_attributes();
    
    if (empty($attributes)) {
        return;
    }
    
    ?>
    <div class="inkmode-product-details">
        <h4 class="inkmode-details-title">Product Details</h4>
        <ul class="inkmode-details-list">
            <?php foreach ($attributes as $attribute) :
                $name = wc_attribute_label($attribute->get_name());
                $values = $attribute->is_taxonomy() 
                    ? wc_get_product_terms($product->get_id(), $attribute->get_name(), array('fields' => 'names'))
                    : $attribute->get_options();
                ?>
                <li>
                    <strong><?php echo esc_html($name); ?>:</strong>
                    <?php echo esc_html(implode(', ', $values)); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

/**
 * Modify checkout fields
 */
add_filter('woocommerce_checkout_fields', 'inkmode_checkout_fields');
function inkmode_checkout_fields($fields) {
    // Make phone required
    $fields['billing']['billing_phone']['required'] = true;
    
    // Reorder fields
    $fields['billing']['billing_first_name']['priority'] = 10;
    $fields['billing']['billing_last_name']['priority'] = 20;
    $fields['billing']['billing_phone']['priority'] = 30;
    $fields['billing']['billing_email']['priority'] = 40;
    
    // Add placeholders
    $fields['billing']['billing_first_name']['placeholder'] = __('First Name', 'inkmode');
    $fields['billing']['billing_last_name']['placeholder'] = __('Last Name', 'inkmode');
    $fields['billing']['billing_phone']['placeholder'] = __('Phone Number', 'inkmode');
    $fields['billing']['billing_email']['placeholder'] = __('Email Address', 'inkmode');
    
    return $fields;
}

/**
 * Add GST field to checkout (optional)
 */
add_filter('woocommerce_checkout_fields', 'inkmode_add_gst_field');
function inkmode_add_gst_field($fields) {
    $fields['billing']['billing_gstin'] = array(
        'label'       => __('GSTIN (Optional)', 'inkmode'),
        'placeholder' => __('Enter GSTIN for tax invoice', 'inkmode'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 120,
    );
    
    return $fields;
}

/**
 * Save GST field
 */
add_action('woocommerce_checkout_update_order_meta', 'inkmode_save_gst_field');
function inkmode_save_gst_field($order_id) {
    if (!empty($_POST['billing_gstin'])) {
        update_post_meta($order_id, '_billing_gstin', sanitize_text_field($_POST['billing_gstin']));
    }
}

/**
 * Display GST in order admin
 */
add_action('woocommerce_admin_order_data_after_billing_address', 'inkmode_display_gst_admin');
function inkmode_display_gst_admin($order) {
    $gstin = get_post_meta($order->get_id(), '_billing_gstin', true);
    if ($gstin) {
        echo '<p><strong>' . __('GSTIN', 'inkmode') . ':</strong> ' . esc_html($gstin) . '</p>';
    }
}

/**
 * Customize "Add to Cart" text
 */
add_filter('woocommerce_product_single_add_to_cart_text', 'inkmode_add_to_cart_text');
add_filter('woocommerce_product_add_to_cart_text', 'inkmode_add_to_cart_text');
function inkmode_add_to_cart_text() {
    return __('ADD TO BAG', 'inkmode');
}

/**
 * Custom out of stock text for drops
 */
add_filter('woocommerce_get_availability_text', 'inkmode_availability_text', 10, 2);
function inkmode_availability_text($availability, $product) {
    if (!$product->is_in_stock()) {
        if ($product->is_featured()) {
            return __('SOLD OUT – NO RESTOCK', 'inkmode');
        }
        return __('OUT OF STOCK', 'inkmode');
    }
    return $availability;
}

/**
 * Add delivery estimate
 */
add_action('woocommerce_single_product_summary', 'inkmode_delivery_estimate', 25);
function inkmode_delivery_estimate() {
    $delivery_days = 5; // Configurable
    $delivery_date = date('j M', strtotime('+' . $delivery_days . ' weekdays'));
    
    ?>
    <div class="inkmode-delivery-estimate">
        <i class="fas fa-truck"></i>
        <span><?php printf(__('Estimated delivery by <strong>%s</strong>', 'inkmode'), $delivery_date); ?></span>
    </div>
    <?php
}

/**
 * Add pincode checker (placeholder)
 */
add_action('woocommerce_single_product_summary', 'inkmode_pincode_checker', 26);
function inkmode_pincode_checker() {
    ?>
    <div class="inkmode-pincode-checker">
        <label for="inkmode-pincode"><?php esc_html_e('Check Delivery', 'inkmode'); ?></label>
        <div class="inkmode-pincode-input">
            <input type="text" id="inkmode-pincode" placeholder="<?php esc_attr_e('Enter Pincode', 'inkmode'); ?>" maxlength="6" pattern="[0-9]{6}">
            <button type="button" class="inkmode-check-pincode"><?php esc_html_e('Check', 'inkmode'); ?></button>
        </div>
        <div class="inkmode-pincode-result"></div>
    </div>
    <?php
}

/**
 * Order status email customization
 */
add_filter('woocommerce_email_subject_customer_processing_order', 'inkmode_email_subject_processing', 10, 2);
function inkmode_email_subject_processing($subject, $order) {
    return sprintf(__('Your INKMODE order #%s is being prepared!', 'inkmode'), $order->get_order_number());
}

add_filter('woocommerce_email_subject_customer_completed_order', 'inkmode_email_subject_completed', 10, 2);
function inkmode_email_subject_completed($subject, $order) {
    return sprintf(__('Your INKMODE order #%s has been delivered!', 'inkmode'), $order->get_order_number());
}

add_filter('woocommerce_email_subject_customer_on_hold_order', 'inkmode_email_subject_on_hold', 10, 2);
function inkmode_email_subject_on_hold($subject, $order) {
    return sprintf(__('Your INKMODE order #%s is confirmed!', 'inkmode'), $order->get_order_number());
}

/**
 * Add custom order statuses
 */
add_action('init', 'inkmode_register_shipped_status');
function inkmode_register_shipped_status() {
    register_post_status('wc-shipped', array(
        'label'                     => _x('Shipped', 'Order status', 'inkmode'),
        'public'                    => true,
        'show_in_admin_status_list' => true,
        'show_in_admin_all_list'    => true,
        'exclude_from_search'       => false,
        'label_count'               => _n_noop('Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'inkmode')
    ));
}

add_filter('wc_order_statuses', 'inkmode_add_shipped_status');
function inkmode_add_shipped_status($order_statuses) {
    $new_statuses = array();
    
    foreach ($order_statuses as $key => $status) {
        $new_statuses[$key] = $status;
        
        if ('wc-processing' === $key) {
            $new_statuses['wc-shipped'] = _x('Shipped', 'Order status', 'inkmode');
        }
    }
    
    return $new_statuses;
}

/**
 * Send shipped email
 */
add_action('woocommerce_order_status_shipped', 'inkmode_shipped_email', 10, 2);
function inkmode_shipped_email($order_id, $order) {
    // Trigger WooCommerce email
    WC()->mailer()->get_emails()['WC_Email_Customer_Completed_Order']->trigger($order_id);
}
