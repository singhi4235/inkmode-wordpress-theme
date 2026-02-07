<?php
/**
 * INKMODE Products Widget for Elementor
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

class Inkmode_Products_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'inkmode_products';
    }
    
    public function get_title() {
        return esc_html__('INKMODE Products', 'inkmode');
    }
    
    public function get_icon() {
        return 'eicon-products';
    }
    
    public function get_categories() {
        return array('inkmode');
    }
    
    public function get_keywords() {
        return array('products', 'shop', 'woocommerce', 'inkmode');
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
                'default'     => 'Top Picks',
                'placeholder' => esc_html__('Enter label', 'inkmode'),
            )
        );
        
        $this->add_control(
            'section_title',
            array(
                'label'       => esc_html__('Section Title', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Best Sellers',
                'placeholder' => esc_html__('Enter title', 'inkmode'),
            )
        );
        
        $this->add_control(
            'section_subtitle',
            array(
                'label'       => esc_html__('Section Subtitle', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Our most loved pieces',
                'placeholder' => esc_html__('Enter subtitle', 'inkmode'),
            )
        );
        
        $this->add_control(
            'product_type',
            array(
                'label'   => esc_html__('Product Type', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'bestsellers',
                'options' => array(
                    'bestsellers'  => esc_html__('Best Sellers', 'inkmode'),
                    'new_arrivals' => esc_html__('New Arrivals', 'inkmode'),
                    'featured'     => esc_html__('Featured/Drops', 'inkmode'),
                    'on_sale'      => esc_html__('On Sale', 'inkmode'),
                    'custom'       => esc_html__('Custom Selection', 'inkmode'),
                ),
            )
        );
        
        $this->add_control(
            'products_count',
            array(
                'label'   => esc_html__('Number of Products', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 12,
                'default' => 8,
            )
        );
        
        $this->add_control(
            'columns',
            array(
                'label'   => esc_html__('Columns', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => array(
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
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
                'default'   => 'Shop All Products',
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
                    'url' => '/shop',
                ),
                'condition'   => array(
                    'show_button' => 'yes',
                ),
            )
        );
        
        $this->end_controls_section();
        
        // Style Section
        $this->start_controls_section(
            'style_section',
            array(
                'label' => esc_html__('Style', 'inkmode'),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );
        
        $this->add_control(
            'background_style',
            array(
                'label'   => esc_html__('Background Style', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'light',
                'options' => array(
                    'light'    => esc_html__('Light', 'inkmode'),
                    'dark'     => esc_html__('Dark', 'inkmode'),
                    'off-white' => esc_html__('Off White', 'inkmode'),
                    'navy'     => esc_html__('Navy', 'inkmode'),
                ),
            )
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Get products based on type
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => $settings['products_count'],
            'post_status'    => 'publish',
        );
        
        switch ($settings['product_type']) {
            case 'bestsellers':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;
                
            case 'new_arrivals':
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
                break;
                
            case 'featured':
                $args['meta_query'] = array(
                    array(
                        'key'   => '_featured',
                        'value' => 'yes',
                    ),
                );
                break;
                
            case 'on_sale':
                $args['meta_query'] = array(
                    'relation' => 'OR',
                    array(
                        'key'     => '_sale_price',
                        'value'   => 0,
                        'compare' => '>',
                        'type'    => 'numeric',
                    ),
                    array(
                        'key'     => '_min_variation_sale_price',
                        'value'   => 0,
                        'compare' => '>',
                        'type'    => 'numeric',
                    ),
                );
                break;
        }
        
        $products = new WP_Query($args);
        
        // Background class
        $bg_class = 'inkmode-section-' . $settings['background_style'];
        $text_class = in_array($settings['background_style'], array('dark', 'navy')) ? 'text-light' : 'text-dark';
        ?>
        
        <section class="inkmode-products-section <?php echo esc_attr($bg_class); ?>" style="padding: 6rem 0;">
            <div class="inkmode-container">
                <div class="inkmode-section-header">
                    <?php if ($settings['section_label']) : ?>
                        <p class="inkmode-section-label" style="color: var(--inkmode-orange);">
                            <?php echo esc_html($settings['section_label']); ?>
                        </p>
                    <?php endif; ?>
                    
                    <?php if ($settings['section_title']) : ?>
                        <h2 class="inkmode-section-title <?php echo esc_attr($text_class); ?>">
                            <?php echo esc_html($settings['section_title']); ?>
                        </h2>
                    <?php endif; ?>
                    
                    <?php if ($settings['section_subtitle']) : ?>
                        <p class="inkmode-section-subtitle">
                            <?php echo esc_html($settings['section_subtitle']); ?>
                        </p>
                    <?php endif; ?>
                </div>
                
                <div class="inkmode-products-grid inkmode-stagger" style="grid-template-columns: repeat(<?php echo esc_attr($settings['columns']); ?>, 1fr);">
                    <?php
                    if ($products->have_posts()) :
                        while ($products->have_posts()) : $products->the_post();
                            global $product;
                            inkmode_product_card($product);
                        endwhile;
                        wp_reset_postdata();
                    else :
                        // Placeholder products
                        for ($i = 1; $i <= $settings['products_count']; $i++) :
                            ?>
                            <div class="inkmode-product-card inkmode-fade-in-up">
                                <div class="inkmode-product-image">
                                    <a href="#">
                                        <img src="<?php echo INKMODE_URI; ?>/assets/images/placeholder-product.jpg" alt="Product Placeholder">
                                    </a>
                                </div>
                                <div class="inkmode-product-info">
                                    <h3 class="inkmode-product-title"><a href="#">Sample Product <?php echo $i; ?></a></h3>
                                    <p class="inkmode-product-price">₹1,499</p>
                                </div>
                            </div>
                            <?php
                        endfor;
                    endif;
                    ?>
                </div>
                
                <?php if ($settings['show_button'] === 'yes' && $settings['button_text']) : ?>
                    <div style="text-align: center; margin-top: 3rem;">
                        <a href="<?php echo esc_url($settings['button_link']['url']); ?>" 
                           class="inkmode-btn <?php echo in_array($settings['background_style'], array('dark', 'navy')) ? 'inkmode-btn-outline' : 'inkmode-btn-outline-dark'; ?>">
                            <?php echo esc_html($settings['button_text']); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
        <?php
    }
}
