<?php
/**
 * Template Name: Full Width
 * 
 * A full width page template for Elementor
 *
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-full-width-content" style="padding-top: 80px;">
    <?php
    while (have_posts()) : the_post();
        the_content();
    endwhile;
    ?>
</div>

<?php get_footer(); ?>
