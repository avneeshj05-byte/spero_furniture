<?php
/**
 * Spero Furniture - Theme Functions & Definitions
 *
 * Fully modular and customizable WordPress theme for Spero Furniture.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Include Customizer, Post Types, and Sample Data
require_once get_template_directory() . '/includes/customizer.php';
require_once get_template_directory() . '/includes/post-types.php';
require_once get_template_directory() . '/includes/sample-data.php';

/**
 * Theme Setup
 */
function spero_theme_setup() {
    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable Featured Images
    add_theme_support('post-thumbnails');

    // Add Custom Logo Support
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));

    // HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    // Selective Refresh for Customizer
    add_theme_support('customize-selective-refresh-widgets');

    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'spero'),
        'footer'  => __('Footer Navigation', 'spero'),
    ));
}
add_action('after_setup_theme', 'spero_theme_setup');


/**
 * Helper: Build dynamic Products Data array from WordPress Database
 */
function spero_get_products_data() {
    $products = array();

    $query = new WP_Query(array(
        'post_type'      => 'spero_product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ));

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $slug = get_post_field('post_name', get_the_ID());

            // Featured Image
            $feat_img = '';
            if (has_post_thumbnail()) {
                $feat_img = get_the_post_thumbnail_url(get_the_ID(), 'full');
            }

            // Meta
            $tagline     = get_post_meta(get_the_ID(), '_spero_tagline', true);
            $materials   = get_post_meta(get_the_ID(), '_spero_materials', true);
            $inspiration = get_post_meta(get_the_ID(), '_spero_inspiration', true);
            $gal1        = get_post_meta(get_the_ID(), '_spero_gallery_1', true);
            $gal2        = get_post_meta(get_the_ID(), '_spero_gallery_2', true);

            // Normalize relative paths to full theme uri
            $theme_uri = get_template_directory_uri();
            $images = array();
            if (!empty($feat_img)) {
                $images[] = $feat_img;
            } elseif (file_exists(get_template_directory() . "/assets/alag/{$slug}-1.jpg")) {
                $images[] = "{$theme_uri}/assets/alag/{$slug}-1.jpg";
            } elseif (file_exists(get_template_directory() . "/assets/pdf_extracted/alag/{$slug}.jpeg")) {
                $images[] = "{$theme_uri}/assets/pdf_extracted/alag/{$slug}.jpeg";
            } elseif (file_exists(get_template_directory() . "/assets/pdf_extracted/reminiscence/{$slug}.jpeg")) {
                $images[] = "{$theme_uri}/assets/pdf_extracted/reminiscence/{$slug}.jpeg";
            }

            if (!empty($gal1)) {
                $images[] = strpos($gal1, 'http') === 0 ? $gal1 : "{$theme_uri}/{$gal1}";
            }
            if (!empty($gal2)) {
                $images[] = strpos($gal2, 'http') === 0 ? $gal2 : "{$theme_uri}/{$gal2}";
            }

            $terms = get_the_terms(get_the_ID(), 'spero_collection');
            $collection_slug = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->slug : 'alag';

            $products[$slug] = array(
                'id'          => get_the_ID(),
                'name'        => get_the_title(),
                'slug'        => $slug,
                'tagline'     => !empty($tagline) ? $tagline : get_the_excerpt(),
                'description' => get_the_content(),
                'materials'   => $materials,
                'inspiration' => $inspiration,
                'collection'  => $collection_slug,
                'images'      => $images,
                'url'         => home_url("/product/?id={$slug}"),
            );
        }
        wp_reset_postdata();
    }

    return $products;
}


/**
 * Enqueue Theme Assets
 */
function spero_enqueue_assets() {
    $theme_version = '2.0.0';

    // Google Fonts
    wp_enqueue_style(
        'spero-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap',
        array(),
        null
    );

    // Core Global Stylesheet
    wp_enqueue_style(
        'spero-style',
        get_template_directory_uri() . '/css/styles.css',
        array('spero-google-fonts'),
        $theme_version
    );

    // Page-Specific Stylesheets
    if (is_front_page()) {
        wp_enqueue_style('spero-home', get_template_directory_uri() . '/css/home.css', array('spero-style'), $theme_version);
    }

    if (is_page('about') || is_page_template('page-about.php')) {
        wp_enqueue_style('spero-about', get_template_directory_uri() . '/css/about.css', array('spero-style'), $theme_version);
    }

    if (is_page('collections') || is_page_template('page-collections.php')) {
        wp_enqueue_style('spero-collections', get_template_directory_uri() . '/css/collections.css', array('spero-style'), $theme_version);
    }

    if (is_page('collection-detail') || is_page_template('page-collection-detail.php')) {
        wp_enqueue_style('spero-detail', get_template_directory_uri() . '/css/detail.css', array('spero-style'), $theme_version);
        wp_enqueue_style('spero-chatbot', get_template_directory_uri() . '/css/chatbot.css', array('spero-style'), $theme_version);
    }

    if (is_page('product') || is_page('products') || is_page_template('page-product.php') || is_singular('spero_product')) {
        wp_enqueue_style('spero-product', get_template_directory_uri() . '/css/product.css', array('spero-style'), $theme_version);
        wp_enqueue_style('spero-chatbot', get_template_directory_uri() . '/css/chatbot.css', array('spero-style'), $theme_version);
    }

    if (is_page('shop') || is_page('shop-us') || is_page_template('page-shop.php')) {
        wp_enqueue_style('spero-shop', get_template_directory_uri() . '/css/shop.css', array('spero-style'), $theme_version);
    }

    if (is_page('contact') || is_page_template('page-contact.php')) {
        wp_enqueue_style('spero-contact', get_template_directory_uri() . '/css/contact.css', array('spero-style'), $theme_version);
    }

    // Main Interactive JS
    wp_enqueue_script(
        'spero-script',
        get_template_directory_uri() . '/js/script.js',
        array(),
        $theme_version,
        true
    );

    // Pass Customizer options to frontend JS
    wp_localize_script('spero-script', 'speroSettings', array(
        'enableIntro' => (bool) get_theme_mod('spero_enable_intro', true),
        'homeUrl'     => esc_url(home_url('/')),
    ));

    // Dynamic Products Data & Scripts
    if (is_page('product') || is_page('products') || is_page_template('page-product.php') || is_page('collection-detail') || is_page_template('page-collection-detail.php') || is_singular('spero_product')) {
        // Enqueue static productsData first as base fallback
        wp_enqueue_script('spero-products-data', get_template_directory_uri() . '/js/productsData.js', array(), $theme_version, true);

        // Inject dynamic DB products
        $db_products = spero_get_products_data();
        if (!empty($db_products)) {
            wp_add_inline_script('spero-products-data', 'if (typeof productsData === "undefined") { var productsData = {}; } Object.assign(productsData, ' . json_encode($db_products) . ');', 'after');
        }

        wp_enqueue_script('spero-chatbot', get_template_directory_uri() . '/js/chatbot.js', array(), $theme_version, true);
        wp_enqueue_script('spero-product-js', get_template_directory_uri() . '/js/product.js', array('spero-products-data'), $theme_version, true);
    }
}
add_action('wp_enqueue_scripts', 'spero_enqueue_assets');


/**
 * Fallback Navigation Menu
 */
function spero_default_menu() {
    echo '<ul class="nav-links">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Home', 'spero') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/collections')) . '">' . __('Collections', 'spero') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about')) . '">' . __('About', 'spero') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/shop')) . '">' . __('Shop Us', 'spero') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact')) . '">' . __('Contact', 'spero') . '</a></li>';
    echo '</ul>';
}
