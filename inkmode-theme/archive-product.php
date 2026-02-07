<?php
/**
 * The template for displaying the shop page
 *
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-shop-page" style="padding-top: 100px;">
    <div class="inkmode-container">
        
        <!-- Page Header -->
        <div class="inkmode-shop-header" style="text-align: center; padding: 2rem 0 3rem;">
            <h1 class="inkmode-page-title">Shop</h1>
            <p style="color: var(--inkmode-text-muted);">Explore our complete collection of streetwear essentials</p>
        </div>
        
        <!-- Filters -->
        <div class="inkmode-shop-filters">
            <button class="inkmode-filter-btn active" data-filter="all">All</button>
            <button class="inkmode-filter-btn" data-filter="new">New Arrivals</button>
            <button class="inkmode-filter-btn" data-filter="bestseller">Best Sellers</button>
            <button class="inkmode-filter-btn" data-filter="drops">Drops</button>
        </div>
        
        <!-- WooCommerce Shop Content -->
        <?php woocommerce_content(); ?>
        
    </div>
</div>

<?php get_footer(); ?>
