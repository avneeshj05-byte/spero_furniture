<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="navbar" id="navbar">
    <div class="brand">
        <?php if (has_custom_logo()) : ?>
            <?php the_custom_logo(); ?>
        <?php else : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php echo esc_html(spero_get_theme_mod('spero_brand_name', get_bloginfo('name') ? get_bloginfo('name') : 'Spero Furniture')); ?>
            </a>
        <?php endif; ?>
    </div>

    <button class="nav-toggle" id="navToggle" aria-label="<?php esc_attr_e('Toggle navigation', 'spero'); ?>">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <?php
    wp_nav_menu(array(
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-links',
        'fallback_cb'    => 'spero_default_menu',
    ));
    ?>
</nav>
