<?php
/**
 * The main template file
 *
 * @package INKMODE
 */

get_header();
?>

<?php if (is_front_page()) : ?>
    
    <!-- Hero Section -->
    <section class="inkmode-hero inkmode-section-dark">
        <div class="inkmode-hero-content">
            <p class="inkmode-hero-tagline"><?php echo esc_html(inkmode_get_option('hero_tagline', 'Ink Your Identity')); ?></p>
            <h1 class="inkmode-hero-title"><?php echo esc_html(inkmode_get_option('hero_title', 'Designed to Stand Out')); ?></h1>
            <p class="inkmode-hero-subtitle">Modern Indian Streetwear • Limited Drops Only</p>
            <div class="inkmode-hero-buttons">
                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="inkmode-btn inkmode-btn-primary">
                    Shop Now
                </a>
                <a href="<?php echo esc_url(home_url('/drops')); ?>" class="inkmode-btn inkmode-btn-outline">
                    Explore Drops
                </a>
            </div>
        </div>
    </section>
    
    <!-- Limited Drops Section -->
    <section class="inkmode-drops inkmode-section-dark">
        <div class="inkmode-container">
            <div class="inkmode-section-header">
                <p class="inkmode-section-label">Exclusive Collection</p>
                <h2 class="inkmode-section-title">Limited Drops</h2>
                <p class="inkmode-section-subtitle">LIMITED DROPS – NO MASS RESTOCKS</p>
            </div>
            
            <div class="inkmode-products-grid inkmode-stagger">
                <?php
                // Get featured/drop products
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => 4,
                    'meta_query'     => array(
                        array(
                            'key'   => '_featured',
                            'value' => 'yes',
                        ),
                    ),
                );
                
                $drops_query = new WP_Query($args);
                
                if ($drops_query->have_posts()) :
                    while ($drops_query->have_posts()) : $drops_query->the_post();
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
                                        <span class="inkmode-badge inkmode-badge-sold-out">Sold Out</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="inkmode-product-actions">
                                    <button class="inkmode-product-action-btn inkmode-wishlist-btn <?php echo inkmode_is_in_wishlist($product->get_id()) ? 'active' : ''; ?>" 
                                            data-product-id="<?php echo $product->get_id(); ?>"
                                            aria-label="Add to wishlist">
                                        <i class="<?php echo inkmode_is_in_wishlist($product->get_id()) ? 'fas' : 'far'; ?> fa-heart"></i>
                                    </button>
                                    <button class="inkmode-product-action-btn" aria-label="Quick view">
                                        <i class="far fa-eye"></i>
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
                    // Placeholder products if no drops exist
                    for ($i = 1; $i <= 4; $i++) :
                        ?>
                        <div class="inkmode-product-card inkmode-fade-in-up">
                            <div class="inkmode-product-image">
                                <a href="#">
                                    <img src="<?php echo INKMODE_URI; ?>/assets/images/placeholder-product.jpg" alt="Product Placeholder">
                                </a>
                                <div class="inkmode-product-badges">
                                    <span class="inkmode-badge inkmode-badge-drop">Drop</span>
                                </div>
                                <div class="inkmode-product-actions">
                                    <button class="inkmode-product-action-btn" aria-label="Add to wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="inkmode-product-info">
                                <h3 class="inkmode-product-title"><a href="#">Sample Drop Tee <?php echo $i; ?></a></h3>
                                <p class="inkmode-product-price">₹1,999</p>
                            </div>
                        </div>
                        <?php
                    endfor;
                endif;
                ?>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo esc_url(home_url('/drops')); ?>" class="inkmode-btn inkmode-btn-outline">
                    View All Drops
                </a>
            </div>
        </div>
    </section>
    
    <!-- Best Sellers Section -->
    <section class="inkmode-bestsellers inkmode-section-light">
        <div class="inkmode-container">
            <div class="inkmode-section-header">
                <p class="inkmode-section-label" style="color: var(--inkmode-orange);">Top Picks</p>
                <h2 class="inkmode-section-title">Best Sellers</h2>
                <p class="inkmode-section-subtitle">Our most loved pieces that define the INKMODE style</p>
            </div>
            
            <div class="inkmode-products-grid inkmode-stagger">
                <?php
                // Get best selling products
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => 8,
                    'meta_key'       => 'total_sales',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'DESC',
                );
                
                $bestsellers_query = new WP_Query($args);
                
                if ($bestsellers_query->have_posts()) :
                    while ($bestsellers_query->have_posts()) : $bestsellers_query->the_post();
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
                                    <?php if ($product->is_on_sale()) : ?>
                                        <span class="inkmode-badge inkmode-badge-new">Sale</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="inkmode-product-actions">
                                    <button class="inkmode-product-action-btn inkmode-wishlist-btn <?php echo inkmode_is_in_wishlist($product->get_id()) ? 'active' : ''; ?>" 
                                            data-product-id="<?php echo $product->get_id(); ?>"
                                            aria-label="Add to wishlist">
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
                    // Placeholder products
                    for ($i = 1; $i <= 8; $i++) :
                        ?>
                        <div class="inkmode-product-card inkmode-fade-in-up">
                            <div class="inkmode-product-image">
                                <a href="#">
                                    <img src="<?php echo INKMODE_URI; ?>/assets/images/placeholder-product.jpg" alt="Product Placeholder">
                                </a>
                                <div class="inkmode-product-actions">
                                    <button class="inkmode-product-action-btn" aria-label="Add to wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="inkmode-product-info">
                                <h3 class="inkmode-product-title"><a href="#">Streetwear Tee <?php echo $i; ?></a></h3>
                                <p class="inkmode-product-price">₹1,499</p>
                            </div>
                        </div>
                        <?php
                    endfor;
                endif;
                ?>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="inkmode-btn inkmode-btn-outline-dark">
                    Shop All Products
                </a>
            </div>
        </div>
    </section>
    
    <!-- Brand Philosophy Section -->
    <section class="inkmode-philosophy inkmode-section-off-white">
        <div class="inkmode-container">
            <div class="inkmode-philosophy-content">
                <div class="inkmode-philosophy-text">
                    <p class="inkmode-section-label" style="color: var(--inkmode-orange); text-align: left;">Our Philosophy</p>
                    <h2>Wear Who You Are</h2>
                    <p>
                        INKMODE is more than just clothing – it's a movement. Born from the streets of India, 
                        we create pieces that let you express your true self. Every design tells a story, 
                        every piece is a statement.
                    </p>
                    <p>
                        We don't follow mass fashion. We don't do restocks. Each drop is <strong>limited edition</strong>, 
                        designed for those who dare to stand out. Once it's gone, it's gone forever.
                    </p>
                    <p>
                        <strong>Ink Your Identity.</strong>
                    </p>
                </div>
                <div class="inkmode-philosophy-image">
                    <img src="<?php echo INKMODE_URI; ?>/assets/images/philosophy-image.jpg" alt="INKMODE Philosophy" style="width: 100%; max-width: 500px;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Newsletter Section -->
    <section class="inkmode-newsletter inkmode-section-dark">
        <div class="inkmode-container inkmode-container-narrow">
            <h2 class="inkmode-newsletter-title">Join The Movement</h2>
            <p class="inkmode-newsletter-subtitle">
                Subscribe to get exclusive access to new drops, early releases, and special offers.
            </p>
            <form class="inkmode-newsletter-form" id="inkmode-newsletter-form">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit" class="inkmode-btn inkmode-btn-primary">
                    Subscribe
                </button>
            </form>
        </div>
    </section>

<?php else : ?>
    
    <!-- Default Page Content -->
    <div class="inkmode-container" style="padding: 150px 0 80px;">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>

<?php endif; ?>

<?php get_footer(); ?>
