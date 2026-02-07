<?php
/**
 * INKMODE Theme Functions
 * 
 * @package INKMODE
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('INKMODE_VERSION', '1.0.0');
define('INKMODE_DIR', get_template_directory());
define('INKMODE_URI', get_template_directory_uri());

/**
 * ============================================================================
 * THEME SETUP
 * ============================================================================
 */
function inkmode_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    
    // WooCommerce Support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary'   => __('Primary Menu', 'inkmode'),
        'mobile'    => __('Mobile Menu', 'inkmode'),
        'footer'    => __('Footer Menu', 'inkmode'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1400;
    }
}
add_action('after_setup_theme', 'inkmode_setup');

/**
 * ============================================================================
 * ENQUEUE SCRIPTS AND STYLES
 * ============================================================================
 */
function inkmode_scripts() {
    // Google Fonts - Inter
    wp_enqueue_style(
        'inkmode-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );
    
    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );
    
    // Theme stylesheet
    wp_enqueue_style(
        'inkmode-style',
        get_stylesheet_uri(),
        array(),
        INKMODE_VERSION
    );
    
    // Custom CSS
    wp_enqueue_style(
        'inkmode-custom',
        INKMODE_URI . '/assets/css/custom.css',
        array('inkmode-style'),
        INKMODE_VERSION
    );
    
    // Main JavaScript
    wp_enqueue_script(
        'inkmode-main',
        INKMODE_URI . '/assets/js/main.js',
        array('jquery'),
        INKMODE_VERSION,
        true
    );
    
    // Discount Wheel Script
    wp_enqueue_script(
        'inkmode-wheel',
        INKMODE_URI . '/assets/js/discount-wheel.js',
        array('jquery'),
        INKMODE_VERSION,
        true
    );
    
    // Localize script for AJAX
    wp_localize_script('inkmode-wheel', 'inkmode_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('inkmode_wheel_nonce'),
    ));
    
    // WooCommerce specific scripts
    if (class_exists('WooCommerce')) {
        wp_enqueue_script(
            'inkmode-woocommerce',
            INKMODE_URI . '/assets/js/woocommerce.js',
            array('jquery'),
            INKMODE_VERSION,
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'inkmode_scripts');

/**
 * ============================================================================
 * WIDGET AREAS
 * ============================================================================
 */
function inkmode_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Column 1', 'inkmode'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here for footer column 1.', 'inkmode'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="inkmode-footer-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Column 2', 'inkmode'),
        'id'            => 'footer-2',
        'description'   => __('Add widgets here for footer column 2.', 'inkmode'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="inkmode-footer-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer Column 3', 'inkmode'),
        'id'            => 'footer-3',
        'description'   => __('Add widgets here for footer column 3.', 'inkmode'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="inkmode-footer-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => __('Shop Sidebar', 'inkmode'),
        'id'            => 'shop-sidebar',
        'description'   => __('Sidebar for shop pages.', 'inkmode'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'inkmode_widgets_init');

/**
 * ============================================================================
 * WOOCOMMERCE CUSTOMIZATIONS
 * ============================================================================
 */

// Change currency symbol position
add_filter('woocommerce_price_format', 'inkmode_price_format', 10, 2);
function inkmode_price_format($format, $currency_pos) {
    return '%1$s%2$s'; // Symbol before price
}

// Add "Inclusive of tax" text after price
add_filter('woocommerce_get_price_html', 'inkmode_price_inclusive_tax', 10, 2);
function inkmode_price_inclusive_tax($price, $product) {
    if (is_product()) {
        $price .= '<span class="inkmode-tax-text"> (Inclusive of all taxes)</span>';
    }
    return $price;
}

// Free shipping threshold
add_filter('woocommerce_package_rates', 'inkmode_free_shipping_threshold', 10, 2);
function inkmode_free_shipping_threshold($rates, $package) {
    $threshold = 999; // Free shipping above ₹999
    $cart_total = WC()->cart->get_subtotal();
    
    if ($cart_total >= $threshold) {
        foreach ($rates as $rate_id => $rate) {
            if ('free_shipping' !== $rate->method_id) {
                unset($rates[$rate_id]);
            }
        }
    }
    return $rates;
}

// Hide COD for orders above ₹1999
add_filter('woocommerce_available_payment_gateways', 'inkmode_cod_availability');
function inkmode_cod_availability($available_gateways) {
    if (!is_checkout()) return $available_gateways;
    
    $cod_limit = 1999;
    $cart_total = WC()->cart->get_total('edit');
    
    if ($cart_total > $cod_limit && isset($available_gateways['cod'])) {
        unset($available_gateways['cod']);
    }
    
    return $available_gateways;
}

// Add trust badges after add to cart button
add_action('woocommerce_after_add_to_cart_button', 'inkmode_trust_badges');
function inkmode_trust_badges() {
    ?>
    <div class="inkmode-trust-badges">
        <div class="inkmode-trust-badge">
            <i class="fas fa-undo"></i>
            <span>7-Day Return & Replacement</span>
        </div>
        <div class="inkmode-trust-badge">
            <i class="fas fa-shipping-fast"></i>
            <span>Free Shipping Above ₹999</span>
        </div>
        <div class="inkmode-trust-badge">
            <i class="fas fa-fire"></i>
            <span>Limited Drops – No Restock</span>
        </div>
    </div>
    <?php
}

// Add size chart link
add_action('woocommerce_before_add_to_cart_form', 'inkmode_size_chart_link');
function inkmode_size_chart_link() {
    ?>
    <a href="#" class="inkmode-size-chart-trigger" data-toggle="size-chart">
        <i class="fas fa-ruler"></i> Size Chart
    </a>
    <?php
}

// Custom order statuses
add_action('init', 'inkmode_register_order_statuses');
function inkmode_register_order_statuses() {
    register_post_status('wc-processing-order', array(
        'label'                     => 'Processing Order',
        'public'                    => true,
        'show_in_admin_status_list' => true,
        'show_in_admin_all_list'    => true,
        'exclude_from_search'       => false,
        'label_count'               => _n_noop('Processing Order <span class="count">(%s)</span>', 'Processing Order <span class="count">(%s)</span>')
    ));
}

add_filter('wc_order_statuses', 'inkmode_add_order_statuses');
function inkmode_add_order_statuses($order_statuses) {
    $new_statuses = array();
    
    foreach ($order_statuses as $key => $status) {
        $new_statuses[$key] = $status;
        
        if ('wc-processing' === $key) {
            $new_statuses['wc-processing-order'] = 'Processing Order';
        }
    }
    
    return $new_statuses;
}

// Enable guest checkout with account creation option
add_filter('woocommerce_create_account_default_checked', '__return_true');

/**
 * ============================================================================
 * DISCOUNT WHEEL FUNCTIONALITY
 * ============================================================================
 */

// AJAX handler for discount wheel
add_action('wp_ajax_inkmode_spin_wheel', 'inkmode_spin_wheel_handler');
add_action('wp_ajax_nopriv_inkmode_spin_wheel', 'inkmode_spin_wheel_handler');

function inkmode_spin_wheel_handler() {
    check_ajax_referer('inkmode_wheel_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Please enter a valid email address.'));
    }
    
    // Define wheel segments with probabilities
    $segments = array(
        array('discount' => '5%', 'type' => 'percent', 'value' => 5, 'probability' => 35),
        array('discount' => '10%', 'type' => 'percent', 'value' => 10, 'probability' => 25),
        array('discount' => 'Free Shipping', 'type' => 'shipping', 'value' => 0, 'probability' => 20),
        array('discount' => 'Better Luck', 'type' => 'none', 'value' => 0, 'probability' => 20),
    );
    
    // Calculate winning segment based on probability
    $rand = mt_rand(1, 100);
    $cumulative = 0;
    $winner = null;
    
    foreach ($segments as $index => $segment) {
        $cumulative += $segment['probability'];
        if ($rand <= $cumulative) {
            $winner = $segment;
            $winner['index'] = $index;
            break;
        }
    }
    
    // Generate coupon if discount won
    $coupon_code = '';
    if ($winner['type'] !== 'none') {
        $coupon_code = inkmode_generate_coupon($winner, $email);
    }
    
    // Store email for newsletter (mock - integrate with real service later)
    inkmode_store_subscriber($email);
    
    wp_send_json_success(array(
        'segment' => $winner['index'],
        'discount' => $winner['discount'],
        'coupon_code' => $coupon_code,
        'type' => $winner['type'],
    ));
}

// Generate WooCommerce coupon
function inkmode_generate_coupon($winner, $email) {
    if (!class_exists('WooCommerce')) {
        return '';
    }
    
    $coupon_code = 'INKMODE' . strtoupper(substr(md5($email . time()), 0, 6));
    
    $coupon = array(
        'post_title'   => $coupon_code,
        'post_content' => '',
        'post_status'  => 'publish',
        'post_author'  => 1,
        'post_type'    => 'shop_coupon'
    );
    
    $coupon_id = wp_insert_post($coupon);
    
    if ($coupon_id) {
        // Set coupon meta
        if ($winner['type'] === 'percent') {
            update_post_meta($coupon_id, 'discount_type', 'percent');
            update_post_meta($coupon_id, 'coupon_amount', $winner['value']);
        } elseif ($winner['type'] === 'shipping') {
            update_post_meta($coupon_id, 'discount_type', 'percent');
            update_post_meta($coupon_id, 'coupon_amount', 0);
            update_post_meta($coupon_id, 'free_shipping', 'yes');
        }
        
        // Coupon restrictions
        update_post_meta($coupon_id, 'individual_use', 'yes');
        update_post_meta($coupon_id, 'usage_limit', 1);
        update_post_meta($coupon_id, 'usage_limit_per_user', 1);
        update_post_meta($coupon_id, 'customer_email', array($email));
        
        // Set expiry (30 days)
        $expiry_date = date('Y-m-d', strtotime('+30 days'));
        update_post_meta($coupon_id, 'date_expires', strtotime($expiry_date));
    }
    
    return $coupon_code;
}

// Store subscriber email (mock function - replace with real integration)
function inkmode_store_subscriber($email) {
    $subscribers = get_option('inkmode_subscribers', array());
    
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('inkmode_subscribers', $subscribers);
    }
    
    // Hook for future email service integration
    do_action('inkmode_new_subscriber', $email);
}

/**
 * ============================================================================
 * ELEMENTOR COMPATIBILITY
 * ============================================================================
 */

// Add Elementor support
add_action('after_setup_theme', 'inkmode_elementor_support');
function inkmode_elementor_support() {
    add_theme_support('elementor');
    add_theme_support('elementor-pro');
}

// Register Elementor locations
add_action('elementor/theme/register_locations', 'inkmode_register_elementor_locations');
function inkmode_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_all_core_location();
}

// Add custom Elementor widgets
add_action('elementor/widgets/register', 'inkmode_register_elementor_widgets');
function inkmode_register_elementor_widgets($widgets_manager) {
    // Register custom widgets here
    require_once INKMODE_DIR . '/elementor-widgets/class-inkmode-hero-widget.php';
    require_once INKMODE_DIR . '/elementor-widgets/class-inkmode-products-widget.php';
    require_once INKMODE_DIR . '/elementor-widgets/class-inkmode-drops-widget.php';
    
    $widgets_manager->register(new \Inkmode_Hero_Widget());
    $widgets_manager->register(new \Inkmode_Products_Widget());
    $widgets_manager->register(new \Inkmode_Drops_Widget());
}

// Add custom Elementor category
add_action('elementor/elements/categories_registered', 'inkmode_elementor_category');
function inkmode_elementor_category($elements_manager) {
    $elements_manager->add_category(
        'inkmode',
        array(
            'title' => __('INKMODE', 'inkmode'),
            'icon'  => 'fa fa-plug',
        )
    );
}

/**
 * ============================================================================
 * WISHLIST FUNCTIONALITY
 * ============================================================================
 */

// Initialize wishlist session
add_action('init', 'inkmode_init_wishlist');
function inkmode_init_wishlist() {
    if (!session_id() && !headers_sent()) {
        session_start();
    }
    
    if (!isset($_SESSION['inkmode_wishlist'])) {
        $_SESSION['inkmode_wishlist'] = array();
    }
}

// AJAX handlers for wishlist
add_action('wp_ajax_inkmode_toggle_wishlist', 'inkmode_toggle_wishlist');
add_action('wp_ajax_nopriv_inkmode_toggle_wishlist', 'inkmode_toggle_wishlist');

function inkmode_toggle_wishlist() {
    $product_id = intval($_POST['product_id']);
    
    if (!$product_id) {
        wp_send_json_error(array('message' => 'Invalid product.'));
    }
    
    $wishlist = isset($_SESSION['inkmode_wishlist']) ? $_SESSION['inkmode_wishlist'] : array();
    
    if (in_array($product_id, $wishlist)) {
        $wishlist = array_diff($wishlist, array($product_id));
        $action = 'removed';
    } else {
        $wishlist[] = $product_id;
        $action = 'added';
    }
    
    $_SESSION['inkmode_wishlist'] = $wishlist;
    
    wp_send_json_success(array(
        'action' => $action,
        'count'  => count($wishlist),
    ));
}

// Get wishlist count
function inkmode_get_wishlist_count() {
    return isset($_SESSION['inkmode_wishlist']) ? count($_SESSION['inkmode_wishlist']) : 0;
}

// Check if product is in wishlist
function inkmode_is_in_wishlist($product_id) {
    return isset($_SESSION['inkmode_wishlist']) && in_array($product_id, $_SESSION['inkmode_wishlist']);
}

/**
 * ============================================================================
 * EMAIL CUSTOMIZATION (Mock System)
 * ============================================================================
 */

// Custom email header
add_action('woocommerce_email_header', 'inkmode_email_header', 10, 2);
function inkmode_email_header($email_heading, $email) {
    ?>
    <div style="background-color: #000000; padding: 30px; text-align: center;">
        <h1 style="color: #F39C12; font-family: 'Inter', Arial, sans-serif; font-size: 24px; letter-spacing: 0.2em; margin: 0;">
            INK<span style="color: #FFFFFF;">MODE</span>
        </h1>
        <p style="color: #FFFFFF; font-size: 10px; letter-spacing: 0.15em; margin-top: 10px;">
            INK YOUR IDENTITY
        </p>
    </div>
    <?php
}

// Custom email footer
add_action('woocommerce_email_footer', 'inkmode_email_footer');
function inkmode_email_footer($email) {
    ?>
    <div style="background-color: #0B1C2D; padding: 30px; text-align: center; margin-top: 30px;">
        <p style="color: rgba(255,255,255,0.6); font-size: 12px; margin: 0;">
            &copy; <?php echo date('Y'); ?> INKMODE. All rights reserved.
        </p>
        <p style="color: rgba(255,255,255,0.6); font-size: 12px; margin-top: 10px;">
            [Your Business Address Placeholder]
        </p>
        <div style="margin-top: 20px;">
            <a href="#" style="color: #F39C12; margin: 0 10px;">Instagram</a>
            <a href="#" style="color: #F39C12; margin: 0 10px;">Twitter</a>
            <a href="#" style="color: #F39C12; margin: 0 10px;">Facebook</a>
        </div>
    </div>
    <?php
}

// Style WooCommerce emails
add_filter('woocommerce_email_styles', 'inkmode_email_styles');
function inkmode_email_styles($css) {
    $css .= '
        body {
            font-family: "Inter", Arial, sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: "Inter", Arial, sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        .button {
            background-color: #F39C12 !important;
            color: #000000 !important;
            border-radius: 0 !important;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 600;
        }
        
        a {
            color: #F39C12;
        }
    ';
    
    return $css;
}

/**
 * ============================================================================
 * THEME CUSTOMIZER
 * ============================================================================
 */

add_action('customize_register', 'inkmode_customize_register');
function inkmode_customize_register($wp_customize) {
    // INKMODE Settings Section
    $wp_customize->add_section('inkmode_settings', array(
        'title'    => __('INKMODE Settings', 'inkmode'),
        'priority' => 30,
    ));
    
    // Hero Section
    $wp_customize->add_setting('inkmode_hero_tagline', array(
        'default'           => 'Ink Your Identity',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('inkmode_hero_tagline', array(
        'label'   => __('Hero Tagline', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('inkmode_hero_title', array(
        'default'           => 'Designed to Stand Out',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('inkmode_hero_title', array(
        'label'   => __('Hero Title', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'text',
    ));
    
    // Discount Wheel
    $wp_customize->add_setting('inkmode_wheel_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('inkmode_wheel_enabled', array(
        'label'   => __('Enable Discount Wheel', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'checkbox',
    ));
    
    $wp_customize->add_setting('inkmode_wheel_delay', array(
        'default'           => 5,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('inkmode_wheel_delay', array(
        'label'       => __('Wheel Popup Delay (seconds)', 'inkmode'),
        'section'     => 'inkmode_settings',
        'type'        => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 30,
        ),
    ));
    
    // Free Shipping Threshold
    $wp_customize->add_setting('inkmode_free_shipping_threshold', array(
        'default'           => 999,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('inkmode_free_shipping_threshold', array(
        'label'   => __('Free Shipping Threshold (₹)', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'number',
    ));
    
    // COD Limit
    $wp_customize->add_setting('inkmode_cod_limit', array(
        'default'           => 1999,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('inkmode_cod_limit', array(
        'label'   => __('COD Maximum Amount (₹)', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'number',
    ));
    
    // Contact Information
    $wp_customize->add_setting('inkmode_email', array(
        'default'           => 'support@inkmode.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('inkmode_email', array(
        'label'   => __('Support Email', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'email',
    ));
    
    $wp_customize->add_setting('inkmode_address', array(
        'default'           => '[Your Business Address]',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('inkmode_address', array(
        'label'   => __('Business Address', 'inkmode'),
        'section' => 'inkmode_settings',
        'type'    => 'textarea',
    ));
    
    // Social Media
    $socials = array('instagram', 'twitter', 'facebook', 'youtube');
    
    foreach ($socials as $social) {
        $wp_customize->add_setting('inkmode_' . $social, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control('inkmode_' . $social, array(
            'label'   => sprintf(__('%s URL', 'inkmode'), ucfirst($social)),
            'section' => 'inkmode_settings',
            'type'    => 'url',
        ));
    }
}

/**
 * ============================================================================
 * RAZORPAY PLACEHOLDER (FOR FUTURE USE)
 * ============================================================================
 */

// Razorpay payment gateway placeholder
add_action('plugins_loaded', 'inkmode_razorpay_placeholder_init');
function inkmode_razorpay_placeholder_init() {
    // This is a placeholder for future Razorpay integration
    // When ready, install the official Razorpay WooCommerce plugin
    // and configure with API keys
    
    // Hook for future implementation
    do_action('inkmode_razorpay_init');
}

/**
 * ============================================================================
 * HELPER FUNCTIONS
 * ============================================================================
 */

// Get customizer value with fallback
function inkmode_get_option($key, $default = '') {
    return get_theme_mod('inkmode_' . $key, $default);
}

// Display logo or text
function inkmode_logo() {
    if (has_custom_logo()) {
        the_custom_logo();
    } else {
        echo '<a href="' . esc_url(home_url('/')) . '" class="inkmode-logo">INK<span>MODE</span></a>';
    }
}

// Get social links
function inkmode_social_links() {
    $socials = array(
        'instagram' => 'fab fa-instagram',
        'twitter'   => 'fab fa-twitter',
        'facebook'  => 'fab fa-facebook-f',
        'youtube'   => 'fab fa-youtube',
    );
    
    $output = '<div class="inkmode-social">';
    
    foreach ($socials as $social => $icon) {
        $url = inkmode_get_option($social);
        if ($url) {
            $output .= '<a href="' . esc_url($url) . '" target="_blank" rel="noopener"><i class="' . esc_attr($icon) . '"></i></a>';
        }
    }
    
    $output .= '</div>';
    
    return $output;
}

/**
 * ============================================================================
 * INCLUDE ADDITIONAL FILES
 * ============================================================================
 */

// Include custom template tags
require_once INKMODE_DIR . '/inc/template-tags.php';

// Include WooCommerce customizations
if (class_exists('WooCommerce')) {
    require_once INKMODE_DIR . '/inc/woocommerce.php';
}

// Include Elementor customizations
if (did_action('elementor/loaded')) {
    require_once INKMODE_DIR . '/inc/elementor.php';
}
