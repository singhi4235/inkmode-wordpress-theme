<?php
/**
 * INKMODE Elementor Functions
 * Elementor-specific customizations
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Elementor category
 */
add_action('elementor/elements/categories_registered', 'inkmode_add_elementor_widget_categories');
function inkmode_add_elementor_widget_categories($elements_manager) {
    $elements_manager->add_category(
        'inkmode',
        array(
            'title' => esc_html__('INKMODE', 'inkmode'),
            'icon'  => 'eicon-site-logo',
        )
    );
}

/**
 * Add custom controls to Elementor
 */
add_action('elementor/controls/controls_registered', 'inkmode_register_controls');
function inkmode_register_controls($controls_manager) {
    // Custom controls can be registered here
}

/**
 * Enqueue Elementor editor styles
 */
add_action('elementor/editor/before_enqueue_scripts', 'inkmode_elementor_editor_scripts');
function inkmode_elementor_editor_scripts() {
    wp_enqueue_style(
        'inkmode-elementor-editor',
        INKMODE_URI . '/assets/css/elementor-editor.css',
        array(),
        INKMODE_VERSION
    );
}

/**
 * Add custom fonts to Elementor
 */
add_filter('elementor/fonts/groups', 'inkmode_elementor_font_groups');
function inkmode_elementor_font_groups($font_groups) {
    $font_groups['inkmode'] = esc_html__('INKMODE Fonts', 'inkmode');
    return $font_groups;
}

add_filter('elementor/fonts/additional_fonts', 'inkmode_elementor_additional_fonts');
function inkmode_elementor_additional_fonts($additional_fonts) {
    $additional_fonts['Inter'] = 'inkmode';
    return $additional_fonts;
}

/**
 * Add custom color scheme to Elementor
 */
add_action('elementor/editor/after_enqueue_scripts', 'inkmode_elementor_colors');
function inkmode_elementor_colors() {
    wp_add_inline_style('elementor-editor', '
        :root {
            --inkmode-primary: #000000;
            --inkmode-secondary: #F39C12;
            --inkmode-accent: #0B1C2D;
        }
    ');
}

/**
 * Register dynamic tags
 */
add_action('elementor/dynamic_tags/register_tags', 'inkmode_register_dynamic_tags');
function inkmode_register_dynamic_tags($dynamic_tags) {
    // Register custom dynamic tags for WooCommerce data
}

/**
 * Custom Elementor page settings
 */
add_action('elementor/documents/register_controls', 'inkmode_register_document_controls');
function inkmode_register_document_controls($document) {
    $document->start_controls_section(
        'inkmode_page_settings',
        array(
            'label' => esc_html__('INKMODE Settings', 'inkmode'),
            'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
        )
    );
    
    $document->add_control(
        'hide_header',
        array(
            'label'        => esc_html__('Hide Header', 'inkmode'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        )
    );
    
    $document->add_control(
        'hide_footer',
        array(
            'label'        => esc_html__('Hide Footer', 'inkmode'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        )
    );
    
    $document->add_control(
        'hide_mobile_nav',
        array(
            'label'        => esc_html__('Hide Mobile Nav', 'inkmode'),
            'type'         => \Elementor\Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        )
    );
    
    $document->end_controls_section();
}

/**
 * Apply page settings
 */
add_action('elementor/frontend/before_render', 'inkmode_apply_page_settings');
function inkmode_apply_page_settings() {
    if (!class_exists('\Elementor\Plugin')) {
        return;
    }
    
    $document = \Elementor\Plugin::$instance->documents->get(get_the_ID());
    
    if (!$document) {
        return;
    }
    
    $settings = $document->get_settings();
    
    if (!empty($settings['hide_header']) && $settings['hide_header'] === 'yes') {
        add_filter('inkmode_show_header', '__return_false');
    }
    
    if (!empty($settings['hide_footer']) && $settings['hide_footer'] === 'yes') {
        add_filter('inkmode_show_footer', '__return_false');
    }
    
    if (!empty($settings['hide_mobile_nav']) && $settings['hide_mobile_nav'] === 'yes') {
        add_filter('inkmode_show_mobile_nav', '__return_false');
    }
}
