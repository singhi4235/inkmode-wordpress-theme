<?php
/**
 * Wishlist Page Template
 * 
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-wishlist-page" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="inkmode-container">
        <h1 style="text-align: center; margin-bottom: 3rem;">My Wishlist</h1>
        
        <?php
        $wishlist = isset($_SESSION['inkmode_wishlist']) ? $_SESSION['inkmode_wishlist'] : array();
        
        if (!empty($wishlist)) :
            ?>
            <div class="inkmode-products-grid">
                <?php
                foreach ($wishlist as $product_id) :
                    $product = wc_get_product($product_id);
                    if (!$product) continue;
                    ?>
                    <div class="inkmode-product-card" data-product-id="<?php echo esc_attr($product_id); ?>">
                        <div class="inkmode-product-image">
                            <a href="<?php echo get_permalink($product_id); ?>">
                                <?php echo $product->get_image('woocommerce_thumbnail'); ?>
                            </a>
                            
                            <div class="inkmode-product-badges">
                                <?php echo inkmode_get_product_badge($product); ?>
                            </div>
                            
                            <div class="inkmode-product-actions" style="opacity: 1; transform: none;">
                                <button class="inkmode-product-action-btn inkmode-wishlist-btn active" 
                                        data-product-id="<?php echo esc_attr($product_id); ?>"
                                        title="Remove from wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="inkmode-product-info">
                            <h3 class="inkmode-product-title">
                                <a href="<?php echo get_permalink($product_id); ?>">
                                    <?php echo esc_html($product->get_name()); ?>
                                </a>
                            </h3>
                            <p class="inkmode-product-price"><?php echo $product->get_price_html(); ?></p>
                            
                            <?php if ($product->is_in_stock()) : ?>
                                <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" 
                                   class="inkmode-btn inkmode-btn-primary" 
                                   style="width: 100%; padding: 0.75rem; font-size: 0.75rem; margin-top: 1rem;">
                                    Add to Bag
                                </a>
                            <?php else : ?>
                                <button class="inkmode-btn" style="width: 100%; padding: 0.75rem; font-size: 0.75rem; margin-top: 1rem; opacity: 0.5;" disabled>
                                    Sold Out
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                endforeach;
                ?>
            </div>
            <?php
        else :
            ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="far fa-heart" style="font-size: 4rem; color: var(--inkmode-light-gray); margin-bottom: 1.5rem;"></i>
                <h3>Your wishlist is empty</h3>
                <p style="color: var(--inkmode-text-muted); margin-bottom: 2rem;">
                    Save items you love by clicking the heart icon on any product.
                </p>
                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="inkmode-btn inkmode-btn-primary">
                    Start Shopping
                </a>
            </div>
            <?php
        endif;
        ?>
    </div>
</div>

<?php get_footer(); ?>
