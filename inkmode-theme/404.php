<?php
/**
 * The template for displaying 404 pages
 *
 * @package INKMODE
 */

get_header();
?>

<section class="inkmode-404" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 80px 20px;">
    <div class="inkmode-container">
        <h1 style="font-size: clamp(4rem, 15vw, 10rem); font-weight: 700; letter-spacing: 0.1em; margin-bottom: 1rem; color: var(--inkmode-orange);">404</h1>
        <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Page Not Found</h2>
        <p style="color: var(--inkmode-text-muted); margin-bottom: 2rem; max-width: 400px; margin-left: auto; margin-right: auto;">
            The page you're looking for doesn't exist or has been moved. Let's get you back on track.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="inkmode-btn inkmode-btn-primary">
                Back to Home
            </a>
            <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="inkmode-btn inkmode-btn-outline-dark">
                Shop Now
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
