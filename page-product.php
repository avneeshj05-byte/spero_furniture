<?php
/**
 * Template Name: Product Detail Page
 * Spero Furniture - Dynamic Furniture Piece Detail View
 */

get_header();

$product_slug = isset($_GET['id']) ? sanitize_title($_GET['id']) : '';
$product_post = null;

if (!empty($product_slug)) {
    $product_post = get_page_by_path($product_slug, OBJECT, 'spero_product');
}

$title       = '';
$tagline     = '';
$description = '';
$materials   = '';
$inspiration = 'A tribute to the interplay between traditional craftsmanship and modern minimalist geometry.';
$main_image  = '';
$gallery_1   = '';
$gallery_2   = '';

if ($product_post) {
    $title       = get_the_title($product_post->ID);
    $tagline     = get_post_meta($product_post->ID, '_spero_tagline', true);
    $description = apply_filters('the_content', $product_post->post_content);
    $materials   = get_post_meta($product_post->ID, '_spero_materials', true);
    $custom_insp = get_post_meta($product_post->ID, '_spero_inspiration', true);
    if (!empty($custom_insp)) {
        $inspiration = $custom_insp;
    }

    if (has_post_thumbnail($product_post->ID)) {
        $main_image = get_the_post_thumbnail_url($product_post->ID, 'large');
    }

    $g1 = get_post_meta($product_post->ID, '_spero_gallery_1', true);
    $g2 = get_post_meta($product_post->ID, '_spero_gallery_2', true);

    $theme_uri = get_template_directory_uri();
    if (!empty($g1)) {
        $gallery_1 = (strpos($g1, 'http') === 0) ? $g1 : "{$theme_uri}/{$g1}";
    }
    if (!empty($g2)) {
        $gallery_2 = (strpos($g2, 'http') === 0) ? $g2 : "{$theme_uri}/{$g2}";
    }
}

$wa_number = spero_get_theme_mod('spero_whatsapp_number', '918806108941');
$inquire_msg = rawurlencode("Hello Spero Furniture, I would like to inquire about " . ($title ? $title : "this furniture piece") . ".");
$wa_url = "https://wa.me/{$wa_number}?text={$inquire_msg}";
?>

<div class="page-spacer"></div>

<main class="product-main" id="main-content">
    <a href="<?php echo esc_url(home_url('/collection-detail/')); ?>" class="back-link">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
        <?php _e('Back to Collection', 'spero'); ?>
    </a>

    <div class="product-layout" id="product-container" style="<?php echo $product_post ? 'display: grid;' : 'display: none;'; ?>">
        <div class="product-visual">
            <div class="product-hero-image-wrapper">
                <img src="<?php echo esc_url($main_image); ?>" alt="<?php echo esc_attr($title); ?>" id="prod-img">
            </div>
            <div class="product-gallery" id="product-gallery">
                <div class="gallery-image-wrapper">
                    <img src="<?php echo esc_url($gallery_1); ?>" alt="Gallery Image 1" id="prod-gallery-1">
                </div>
                <div class="gallery-image-wrapper">
                    <img src="<?php echo esc_url($gallery_2); ?>" alt="Gallery Image 2" id="prod-gallery-2">
                </div>
            </div>
        </div>

        <div class="product-details">
            <h1 class="product-title" id="prod-title"><?php echo esc_html($title); ?></h1>
            <p class="product-tagline" id="prod-tagline"><?php echo esc_html($tagline); ?></p>
            <div class="product-description" id="prod-desc"><?php echo wp_kses_post($description); ?></div>

            <div class="product-meta">
                <div class="meta-item">
                    <span class="meta-label"><?php _e('Materials &amp; Finishes', 'spero'); ?></span>
                    <span class="meta-value" id="prod-materials"><?php echo esc_html($materials); ?></span>
                </div>

                <div class="meta-item" id="prod-story-box">
                    <span class="meta-label"><?php _e('Design Inspiration', 'spero'); ?></span>
                    <span class="meta-value"><?php echo esc_html($inspiration); ?></span>
                </div>
            </div>

            <div class="product-actions" style="margin-top: 2.5rem;">
                <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener noreferrer" class="btn-link" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.9rem 2rem; background: var(--color-text, #111); color: #fff; text-decoration: none; font-size: 0.9rem; letter-spacing: 0.05em; text-transform: uppercase;">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                    </svg>
                    <?php _e('Inquire on WhatsApp', 'spero'); ?>
                </a>
            </div>
        </div>
    </div>

    <div id="not-found" style="<?php echo $product_post ? 'display: none;' : 'display: block;'; ?> padding: 4rem 0; text-align: center;">
        <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;"><?php _e('Select a Furniture Piece', 'spero'); ?></h2>
        <p style="color: var(--color-text-muted); margin-bottom: 2rem;"><?php _e('Please select a piece from our collections or verify the item link.', 'spero'); ?></p>
        <a href="<?php echo esc_url(home_url('/collections')); ?>" class="btn-link"><?php _e('Browse Collections', 'spero'); ?></a>
    </div>
</main>

<?php get_footer(); ?>
