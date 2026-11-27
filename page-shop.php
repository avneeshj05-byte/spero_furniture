<?php
/**
 * Template Name: Shop Us Page
 * Spero Furniture - Retail Partners & Stockists Template
 */

get_header();

$shop_title    = spero_get_theme_mod('spero_shop_title', 'Shop Us');
$shop_subtitle = spero_get_theme_mod('spero_shop_subtitle', 'Discover Spero Furniture pieces through our curated retail partners.');

// Partner 1: Flourish
$p1_name  = spero_get_theme_mod('spero_partner_1_name', 'Flourish');
$p1_desc  = spero_get_theme_mod('spero_partner_1_desc', 'Explore Spero Furniture pieces on Flourish');
$p1_url   = spero_get_theme_mod('spero_partner_1_url', 'https://flourish.shop/collections/spero-furniture');
$p1_img   = spero_get_theme_mod('spero_partner_1_image', '');
if (empty($p1_img)) {
    $p1_img = get_template_directory_uri() . '/assets/flourish-cover.jpg';
}

// Partner 2: Adorno (optional)
$p2_enable = spero_get_theme_mod('spero_partner_2_enable', false);
$p2_name   = spero_get_theme_mod('spero_partner_2_name', 'Adorno');
$p2_desc   = spero_get_theme_mod('spero_partner_2_desc', 'Discover our international collections on Adorno Gallery');
$p2_url    = spero_get_theme_mod('spero_partner_2_url', 'https://adorno.design/');
$p2_img    = spero_get_theme_mod('spero_partner_2_image', '');
if (empty($p2_img)) {
    $p2_img = get_template_directory_uri() . '/assets/adorno-cover.jpg';
}
?>

<div class="page-spacer"></div>

<main class="shop-main">

    <!-- Page Header -->
    <header class="shop-header fade-up">
        <h1><?php echo esc_html($shop_title); ?></h1>
        <p><?php echo esc_html($shop_subtitle); ?></p>
    </header>

    <!-- Shop Cards Grid -->
    <div class="shop-grid">

        <!-- Partner 1 -->
        <a class="shop-card fade-up"
           href="<?php echo esc_url($p1_url); ?>"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="<?php echo esc_attr("Shop Spero Furniture on {$p1_name}"); ?>">
            <img class="shop-card-img" src="<?php echo esc_url($p1_img); ?>" alt="<?php echo esc_attr("{$p1_name} — Spero Furniture"); ?>">
            <div class="shop-card-overlay"></div>
            <div class="shop-card-body">
                <span class="shop-card-label"><?php _e('Available on', 'spero'); ?></span>
                <span class="shop-card-title"><?php echo esc_html($p1_name); ?></span>
                <span class="shop-card-desc"><?php echo esc_html($p1_desc); ?></span>
                <span class="shop-card-cta">
                    <?php _e('Shop Now', 'spero'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </div>
        </a>

        <!-- Partner 2 (If enabled) -->
        <?php if ($p2_enable) : ?>
        <a class="shop-card fade-up"
           href="<?php echo esc_url($p2_url); ?>"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="<?php echo esc_attr("Shop Spero Furniture on {$p2_name}"); ?>">
            <img class="shop-card-img" src="<?php echo esc_url($p2_img); ?>" alt="<?php echo esc_attr("{$p2_name} — Spero Furniture"); ?>">
            <div class="shop-card-overlay"></div>
            <div class="shop-card-body">
                <span class="shop-card-label"><?php _e('Available on', 'spero'); ?></span>
                <span class="shop-card-title"><?php echo esc_html($p2_name); ?></span>
                <span class="shop-card-desc"><?php echo esc_html($p2_desc); ?></span>
                <span class="shop-card-cta">
                    <?php _e('Shop Now', 'spero'); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                    </svg>
                </span>
            </div>
        </a>
        <?php endif; ?>

    </div>

    <?php
    while (have_posts()) : the_post();
        if (trim(get_the_content()) !== '') : ?>
            <div class="shop-editor-content container" style="padding-top: 3rem;">
                <?php the_content(); ?>
            </div>
        <?php endif;
    endwhile;
    ?>

</main>

<?php get_footer(); ?>
