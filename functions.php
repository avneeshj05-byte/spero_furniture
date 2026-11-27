<?php

function spero_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'spero_theme_setup');

function spero_enqueue_assets() {
    // Core CSS
    wp_enqueue_style('spero-style', get_template_directory_uri() . '/css/styles.css', array(), '1.0');

    if (is_front_page()) {
        wp_enqueue_style('spero-home', get_template_directory_uri() . '/css/home.css', array('spero-style'), '1.0');
    } elseif (is_page('collections') || is_page_template('page-collections.php')) {
        wp_enqueue_style('spero-collections', get_template_directory_uri() . '/css/collections.css', array('spero-style'), '1.0');
    } elseif (is_page('collection-detail') || is_page_template('page-collection-detail.php')) {
        wp_enqueue_style('spero-detail', get_template_directory_uri() . '/css/detail.css', array('spero-style'), '1.0');
        wp_enqueue_style('spero-chatbot', get_template_directory_uri() . '/css/chatbot.css', array('spero-style'), '1.0');
    } elseif (is_page('shop') || is_page('shop-us') || is_page_template('page-shop.php')) {
        wp_enqueue_style('spero-shop', get_template_directory_uri() . '/css/shop.css', array('spero-style'), '1.0');
    } elseif (is_page('contact') || is_page_template('page-contact.php')) {
        wp_enqueue_style('spero-contact', get_template_directory_uri() . '/css/contact.css', array('spero-style'), '1.0');
    } elseif (is_page('product') || is_page('products') || is_page_template('page-product.php')) {
        wp_enqueue_style('spero-product', get_template_directory_uri() . '/css/product.css', array('spero-style'), '1.0');
        wp_enqueue_style('spero-chatbot', get_template_directory_uri() . '/css/chatbot.css', array('spero-style'), '1.0');
    }

    // Core JS
    wp_enqueue_script('spero-script', get_template_directory_uri() . '/js/script.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'spero_enqueue_assets');

register_nav_menus(array(
    'primary' => 'Primary Navigation',
));
