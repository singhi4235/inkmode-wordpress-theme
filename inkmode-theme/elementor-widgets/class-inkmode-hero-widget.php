<?php
/**
 * INKMODE Hero Widget for Elementor
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

class Inkmode_Hero_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'inkmode_hero';
    }
    
    public function get_title() {
        return esc_html__('INKMODE Hero', 'inkmode');
    }
    
    public function get_icon() {
        return 'eicon-banner';
    }
    
    public function get_categories() {
        return array('inkmode');
    }
    
    public function get_keywords() {
        return array('hero', 'banner', 'inkmode', 'header');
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
            'tagline',
            array(
                'label'       => esc_html__('Tagline', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Ink Your Identity',
                'placeholder' => esc_html__('Enter tagline', 'inkmode'),
            )
        );
        
        $this->add_control(
            'title',
            array(
                'label'       => esc_html__('Title', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Designed to Stand Out',
                'placeholder' => esc_html__('Enter title', 'inkmode'),
            )
        );
        
        $this->add_control(
            'subtitle',
            array(
                'label'       => esc_html__('Subtitle', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'Modern Indian Streetwear • Limited Drops Only',
                'placeholder' => esc_html__('Enter subtitle', 'inkmode'),
            )
        );
        
        $this->add_control(
            'button_text_1',
            array(
                'label'   => esc_html__('Button 1 Text', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Shop Now',
            )
        );
        
        $this->add_control(
            'button_link_1',
            array(
                'label'       => esc_html__('Button 1 Link', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'inkmode'),
                'default'     => array(
                    'url' => '/shop',
                ),
            )
        );
        
        $this->add_control(
            'button_text_2',
            array(
                'label'   => esc_html__('Button 2 Text', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Explore Drops',
            )
        );
        
        $this->add_control(
            'button_link_2',
            array(
                'label'       => esc_html__('Button 2 Link', 'inkmode'),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'inkmode'),
                'default'     => array(
                    'url' => '/drops',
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
            'background_color',
            array(
                'label'   => esc_html__('Background Color', 'inkmode'),
                'type'    => \Elementor\Controls_Manager::COLOR,
                'default' => '#000000',
            )
        );
        
        $this->add_control(
            'min_height',
            array(
                'label'      => esc_html__('Minimum Height', 'inkmode'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array('vh', 'px'),
                'range'      => array(
                    'vh' => array(
                        'min' => 50,
                        'max' => 100,
                    ),
                    'px' => array(
                        'min' => 400,
                        'max' => 1000,
                    ),
                ),
                'default'    => array(
                    'unit' => 'vh',
                    'size' => 100,
                ),
            )
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $this->add_render_attribute('wrapper', 'class', 'inkmode-hero inkmode-section-dark');
        $this->add_render_attribute('wrapper', 'style', 'background-color: ' . esc_attr($settings['background_color']) . '; min-height: ' . esc_attr($settings['min_height']['size'] . $settings['min_height']['unit']));
        ?>
        
        <section <?php echo $this->get_render_attribute_string('wrapper'); ?>>
            <div class="inkmode-hero-content">
                <?php if ($settings['tagline']) : ?>
                    <p class="inkmode-hero-tagline"><?php echo esc_html($settings['tagline']); ?></p>
                <?php endif; ?>
                
                <?php if ($settings['title']) : ?>
                    <h1 class="inkmode-hero-title"><?php echo esc_html($settings['title']); ?></h1>
                <?php endif; ?>
                
                <?php if ($settings['subtitle']) : ?>
                    <p class="inkmode-hero-subtitle"><?php echo esc_html($settings['subtitle']); ?></p>
                <?php endif; ?>
                
                <div class="inkmode-hero-buttons">
                    <?php if ($settings['button_text_1']) : ?>
                        <a href="<?php echo esc_url($settings['button_link_1']['url']); ?>" class="inkmode-btn inkmode-btn-primary">
                            <?php echo esc_html($settings['button_text_1']); ?>
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($settings['button_text_2']) : ?>
                        <a href="<?php echo esc_url($settings['button_link_2']['url']); ?>" class="inkmode-btn inkmode-btn-outline">
                            <?php echo esc_html($settings['button_text_2']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <?php
    }
}
