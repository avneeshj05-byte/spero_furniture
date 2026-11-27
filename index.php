<?php
/**
 * Spero Furniture - Default Index / Fallback Template
 */

get_header();
?>

<div class="page-spacer"></div>

<main class="container default-page-content" style="padding: 4rem 2rem; max-width: 900px; margin: 0 auto;">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <?php if (!is_front_page()) : ?>
                    <header class="entry-header" style="margin-bottom: 2rem;">
                        <h1 class="entry-title" style="font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 400;"><?php the_title(); ?></h1>
                    </header>
                <?php endif; ?>

                <div class="entry-content" style="line-height: 1.8; color: var(--color-text, #333);">
                    <?php
                    the_content();
                    wp_link_pages();
                    ?>
                </div>
            </article>
            <?php
        endwhile;
    else :
        ?>
        <p><?php _e('No content found.', 'spero'); ?></p>
        <?php
    endif;
    ?>
</main>

<?php
get_footer();
