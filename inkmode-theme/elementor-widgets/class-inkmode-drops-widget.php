<?php
/**
 * INKMODE Drops Widget for Elementor
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

class Inkmode_Drops_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'inkmode_drops';
    }
    
    public function get_title() {
        return esc_html__('INKMODE Drops', 'inkmode');
    }
    
    public function get_icon() {
        return 'eicon-fire';
    }
    
    public function get_categories() {
        return array('inkmode');
    }
    
    public function get_keywords() {
        return array('drops', 'limited', 'exclusive', 'inkmode');
    }
    
    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'content_section',
            array(
                'label' => esc_html__('Content', 'inkmode'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );
        
        $this->add_control(
            'section_label',
            array(
                'label'       => esc_html__('Section Label', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Exclusive Collection',
                'placeholder' => esc_html__('Enter label', 'inkmode'),
            )
        );
        
        $this->add_control(
            'section_title',
            array(
                'label'       => esc_html__('Section Title', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Limited Drops',
                'placeholder' => esc_html__('Enter title', 'inkmode'),
            )
        );
        
        $this->add_control(
            'section_subtitle',
            array(
                'label'       => esc_html__('Section Subtitle', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'LIMITED DROPS – NO MASS RESTOCKS',
                'placeholder' => esc_html__('Enter subtitle', 'inkmode'),
            )
        );
        
        $this->add_control(
            'products_count',
            array(
                'label'   => esc_html__('Number of Products', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 8,
                'default' => 4,
            )
        );
        
        $this->add_control(
            'show_countdown',
            array(
                'label'        => esc_html__('Show Countdown Timer', 'inkmode'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => '',
            )
        );
        
        $this->add_control(
            'countdown_date',
            array(
                'label'     => esc_html__('Countdown End Date', 'inkmode'),
                'type'      => \Elementor\Controls_Manager::DATE_TIME,
                'condition' => array(
                    'show_countdown' => 'yes',
                ),
            )
        );
        
        $this->add_control(
            'show_button',
            array(
                'label'        => esc_html__('Show View All Button', 'inkmode'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );
        
        $this->add_control(
            'button_text',
            array(
                'label'     => esc_html__('Button Text', 'inkmode'),
                'type'      => \Elementor\Controls_Manager::TEXT,
                'default'   => 'View All Drops',
                'condition' => array(
                    'show_button' => 'yes',
                ),
            )
        );
        
        $this->add_control(
            'button_link',
            array(
                'label'       => esc_html__('Button Link', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'inkmode'),
                'default'     => array(
                    'url' => '/drops',
                ),
                'condition'   => array(
                    'show_button' => 'yes',
                ),
            )
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get featured/drop products
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => $settings['products_count'],
            'post_status'    => 'publish',
            'meta_query'     => array(
                array(
                    'key'   => '_featured',
                    'value' => 'yes',
                ),
            ),
        );
        
        $products = new WP_Query($args);
        ?>
        
        <section class="inkmode-drops inkmode-section-dark" style="padding: 6rem 0;">
            <div class="inkmode-container">
                <div class="inkmode-section-header">
                    <?php if ($settings['section_label']) : ?>
                        <p class="inkmode-section-label"><?php echo esc_html($settings['section_label']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($settings['section_title']) : ?>
                        <h2 class="inkmode-section-title"><?php echo esc_html($settings['section_title']); ?></h2>
                    <?php endif; ?>
                    
                    <?php if ($settings['section_subtitle']) : ?>
                        <p class="inkmode-section-subtitle"><?php echo esc_html($settings['section_subtitle']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($settings['show_countdown'] === 'yes' && $settings['countdown_date']) : ?>
                        <div class="inkmode-countdown" data-date="<?php echo esc_attr($settings['countdown_date']); ?>">
                            <div class="inkmode-countdown-item">
                                <span class="inkmode-countdown-value" data-days>00</span>
                                <span class="inkmode-countdown-label">Days</span>
                            </div>
                            <div class="inkmode-countdown-item">
                                <span class="inkmode-countdown-value" data-hours>00</span>
                                <span class="inkmode-countdown-label">Hours</span>
                            </div>
                            <div class="inkmode-countdown-item">
                                <span class="inkmode-countdown-value" data-minutes>00</span>
                                <span class="inkmode-countdown-label">Mins</span>
                            </div>
                            <div class="inkmode-countdown-item">
                                <span class="inkmode-countdown-value" data-seconds>00</span>
                                <span class="inkmode-countdown-label">Secs</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="inkmode-products-grid inkmode-stagger">
                    <?php
                    if ($products->have_posts()) :
                        while ($products->have_posts()) : $products->the_post();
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
                        // Placeholder products
                        for ($i = 1; $i <= $settings['products_count']; $i++) :
                            ?>
                            <div class="inkmode-product-card inkmode-fade-in-up">
                                <div class="inkmode-product-image">
                                    <a href="#">
                                        <img src="<?php echo INKMODE_URI; ?>/assets/images/placeholder-product.jpg" alt="Drop Product">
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
                                    <h3 class="inkmode-product-title"><a href="#">Limited Drop Tee <?php echo $i; ?></a></h3>
                                    <p class="inkmode-product-price">₹2,499</p>
                                </div>
                            </div>
                            <?php
                        endfor;
                    endif;
                    ?>
                </div>
                
                <?php if ($settings['show_button'] === 'yes' && $settings['button_text']) : ?>
                    <div style="text-align: center; margin-top: 3rem;">
                        <a href="<?php echo esc_url($settings['button_link']['url']); ?>" class="inkmode-btn inkmode-btn-outline">
                            <?php echo esc_html($settings['button_text']); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
        <?php
    }
}
