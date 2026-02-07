<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Header -->
<header class="inkmode-header" id="inkmode-header">
    <div class="inkmode-container">
        <div class="inkmode-header-inner">
            <!-- Logo -->
            <div class="inkmode-header-logo">
                <?php inkmode_logo(); ?>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="inkmode-nav" role="navigation" aria-label="<?php esc_attr_e('Primary Navigation', 'inkmode'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'fallback_cb'    => 'inkmode_fallback_menu',
                ));
                ?>
            </nav>
            
            <!-- Header Icons -->
            <div class="inkmode-header-icons">
                <!-- Search -->
                <a href="#" class="inkmode-header-icon inkmode-search-trigger" aria-label="<?php esc_attr_e('Search', 'inkmode'); ?>">
                    <i class="fas fa-search"></i>
                </a>
                
                <!-- Wishlist -->
                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>?tab=wishlist" class="inkmode-header-icon" aria-label="<?php esc_attr_e('Wishlist', 'inkmode'); ?>">
                    <i class="far fa-heart"></i>
                    <span class="count inkmode-wishlist-count"><?php echo inkmode_get_wishlist_count(); ?></span>
                </a>
                
                <!-- Account -->
                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="inkmode-header-icon hide-mobile" aria-label="<?php esc_attr_e('Account', 'inkmode'); ?>">
                    <i class="far fa-user"></i>
                </a>
                
                <!-- Cart -->
                <?php if (class_exists('WooCommerce')) : ?>
                <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="inkmode-header-icon" aria-label="<?php esc_attr_e('Cart', 'inkmode'); ?>">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                </a>
                <?php endif; ?>
                
                <!-- Mobile Menu Toggle -->
                <div class="inkmode-menu-toggle" id="inkmode-menu-toggle" aria-label="<?php esc_attr_e('Toggle Menu', 'inkmode'); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="inkmode-mobile-menu-overlay" id="inkmode-mobile-menu">
    <div class="inkmode-mobile-menu-inner">
        <nav class="inkmode-mobile-menu-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'mobile',
                'container'      => false,
                'fallback_cb'    => 'inkmode_fallback_menu',
            ));
            ?>
        </nav>
    </div>
</div>

<!-- Main Content Wrapper -->
<main id="main-content" class="inkmode-main">
