<?php
/**
 * Spero Furniture - Default Single Page Template
 */

// If slug is shop or shop-us, load page-shop template directly
global $post;
if ($post && in_array($post->post_name, array('shop', 'shop-us', 'shop_us'), true)) {
    get_template_part('page-shop');
    return;
}

get_header();
?>

<div class="page-spacer"></div>

<main class="container default-page-content" style="padding: 4rem 2rem 6rem; max-width: 900px; margin: 0 auto;">
    <?php
    while (have_posts()) : the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: 2.5rem; text-align: center;">
                <h1 class="entry-title" style="font-family: 'Playfair Display', serif; font-size: 2.75rem; font-weight: 400;"><?php the_title(); ?></h1>
            </header>

            <div class="entry-content" style="line-height: 1.8; color: var(--color-text, #333);">
                <?php
                the_content();
                wp_link_pages();
                ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</main>

<?php
get_footer();
