<?php
/**
 * Single Page Template
 *
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-page-content" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="inkmode-container inkmode-container-narrow">
        <?php
        while (have_posts()) : the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header" style="text-align: center; margin-bottom: 3rem;">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>
                
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</div>

<?php get_footer(); ?>
