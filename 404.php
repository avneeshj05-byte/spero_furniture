<?php
/**
 * Spero Furniture - 404 Not Found Template
 */

get_header();
?>

<div class="page-spacer"></div>

<main class="container not-found-page" style="padding: 6rem 2rem; text-align: center; max-width: 700px; margin: 0 auto;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 3.5rem; margin-bottom: 1rem;"><?php _e('Page Not Found', 'spero'); ?></h1>
    <p style="color: var(--color-text-muted); font-size: 1.1rem; line-height: 1.6; margin-bottom: 2.5rem;">
        <?php _e('The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'spero'); ?>
    </p>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-link" style="display: inline-block; padding: 0.9rem 2.2rem; background: var(--color-text, #111); color: #fff; text-decoration: none; font-size: 0.9rem; letter-spacing: 0.05em; text-transform: uppercase;">
        <?php _e('Return to Home', 'spero'); ?>
    </a>
</main>

<?php
get_footer();
