<?php
/**
 * Template Name: Drops Page
 * 
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-drops-page">
    <!-- Drops Hero -->
    <section class="inkmode-drops-hero inkmode-section-dark" style="padding: 150px 0 80px; text-align: center;">
        <div class="inkmode-container">
            <p class="inkmode-section-label">Exclusive Collection</p>
            <h1 style="color: var(--inkmode-text-light); margin-bottom: 1rem;">Limited Drops</h1>
            <p style="color: rgba(255,255,255,0.6); max-width: 600px; margin: 0 auto;">
                Every drop is unique. Once it's gone, it's gone forever. No mass restocks. No reruns. 
                This is streetwear for those who dare to be different.
            </p>
        </div>
    </section>
    
    <!-- Drops Grid -->
    <section class="inkmode-drops-grid-section inkmode-section-light" style="padding: 80px 0;">
        <div class="inkmode-container">
            <div class="inkmode-products-grid">
                <?php
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => -1,
                    'meta_query'     => array(
                        array(
                            'key'   => '_featured',
                            'value' => 'yes',
                        ),
                    ),
                );
                
                $drops = new WP_Query($args);
                
                if ($drops->have_posts()) :
                    while ($drops->have_posts()) : $drops->the_post();
                        global $product;
                        ?>
                        <div class="inkmode-product-card inkmode-fade-in-up">
                            <div class="inkmode-product-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('woocommerce_thumbnail'); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <img src="<?php echo INKMODE_URI; ?>/assets/images/placeholder-product.jpg" alt="<?php the_title(); ?>">
                                    </a>
                                <?php endif; ?>
                                
                                <div class="inkmode-product-badges">
                                    <span class="inkmode-badge inkmode-badge-drop">Drop</span>
                                    <?php if (!$product->is_in_stock()) : ?>
                                        <span class="inkmode-badge inkmode-badge-sold-out">Sold Out – No Restock</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="inkmode-product-actions">
                                    <button class="inkmode-product-action-btn inkmode-wishlist-btn <?php echo inkmode_is_in_wishlist($product->get_id()) ? 'active' : ''; ?>" 
                                            data-product-id="<?php echo $product->get_id(); ?>">
                                        <i class="<?php echo inkmode_is_in_wishlist($product->get_id()) ? 'fas' : 'far'; ?> fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="inkmode-product-info">
                                <h3 class="inkmode-product-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="inkmode-product-price"><?php echo $product->get_price_html(); ?></p>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div style="text-align: center; padding: 60px 20px; grid-column: 1 / -1;">
                        <i class="fas fa-fire" style="font-size: 3rem; color: var(--inkmode-orange); margin-bottom: 1rem;"></i>
                        <h3>New Drops Coming Soon</h3>
                        <p style="color: var(--inkmode-text-muted);">Subscribe to get notified when new drops arrive.</p>
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </section>
    
    <!-- Newsletter CTA -->
    <section class="inkmode-newsletter inkmode-section-dark" style="padding: 80px 0;">
        <div class="inkmode-container inkmode-container-narrow" style="text-align: center;">
            <h2 class="inkmode-newsletter-title">Don't Miss a Drop</h2>
            <p class="inkmode-newsletter-subtitle">Be the first to know when new limited editions drop.</p>
            <form class="inkmode-newsletter-form" style="max-width: 400px; margin: 0 auto;">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="inkmode-btn inkmode-btn-primary">Notify Me</button>
            </form>
        </div>
    </section>
</div>

<?php get_footer(); ?>
