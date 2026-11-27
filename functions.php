<?php

function spero_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
}

add_action('after_setup_theme', 'spero_theme_setup');


function spero_enqueue_assets() {

    // CSS
    wp_enqueue_style(
        'spero-style',
        get_template_directory_uri() . '/css/styles.css',
        array(),
        '1.0'
    );

    wp_enqueue_style(
        'spero-home',
        get_template_directory_uri() . '/css/home.css',
        array('spero-style'),
        '1.0'
    );

    // JS
    wp_enqueue_script(
        'spero-script',
        get_template_directory_uri() . '/js/script.js',
        array(),
        '1.0',
        true
    );

}

add_action('wp_enqueue_scripts', 'spero_enqueue_assets');

register_nav_menus(array(
    'primary' => 'Primary Navigation',
));