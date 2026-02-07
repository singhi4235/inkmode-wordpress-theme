<?php
/**
 * Template Name: Elementor Canvas
 * 
 * A blank canvas template for Elementor with only essential elements
 *
 * @package INKMODE
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('elementor-canvas'); ?>>
<?php wp_body_open(); ?>

<?php
while (have_posts()) : the_post();
    the_content();
endwhile;
?>

<?php wp_footer(); ?>
</body>
</html>
