<?php
/**
 * Spero Furniture - Footer Template
 */
?>
<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-brand">
            <h3><?php echo esc_html(spero_get_theme_mod('spero_footer_brand_title', 'Spero Furniture')); ?></h3>
            <p>
                <?php echo esc_html(spero_get_theme_mod('spero_footer_desc', 'Handcrafted contemporary furniture that celebrates material, craftsmanship and timeless design.')); ?>
            </p>
        </div>

        <div class="footer-links">
            <h4><?php _e('Navigation', 'spero'); ?></h4>
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'footer-nav-list',
                    'depth'          => 1,
                ));
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'spero'); ?></a>
                <a href="<?php echo esc_url(home_url('/collections')); ?>"><?php _e('Collections', 'spero'); ?></a>
                <a href="<?php echo esc_url(home_url('/about')); ?>"><?php _e('About', 'spero'); ?></a>
                <a href="<?php echo esc_url(home_url('/shop')); ?>"><?php _e('Shop Us', 'spero'); ?></a>
                <a href="<?php echo esc_url(home_url('/contact')); ?>"><?php _e('Contact', 'spero'); ?></a>
                <?php
            }
            ?>
        </div>

        <div class="footer-contact">
            <h4><?php _e('Contact', 'spero'); ?></h4>

            <?php
            $email = spero_get_theme_mod('spero_contact_email', 'info@speroprojectindia.com');
            if (!empty($email)) : ?>
                <a href="mailto:<?php echo esc_attr($email); ?>">
                    <?php echo esc_html($email); ?>
                </a>
            <?php endif; ?>

            <?php
            $instagram = spero_get_theme_mod('spero_instagram_url', 'https://www.instagram.com/');
            if (!empty($instagram)) : ?>
                <a href="<?php echo esc_url($instagram); ?>" target="_blank" rel="noopener noreferrer">
                    <?php _e('Instagram', 'spero'); ?>
                </a>
            <?php endif; ?>

            <?php
            $linkedin = spero_get_theme_mod('spero_linkedin_url', 'https://www.linkedin.com/');
            if (!empty($linkedin)) : ?>
                <a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer">
                    <?php _e('LinkedIn', 'spero'); ?>
                </a>
            <?php endif; ?>
        </div>

    </div>

    <div class="footer-bottom">
        &copy; <?php echo date('Y'); ?> <?php echo esc_html(spero_get_theme_mod('spero_footer_copyright', 'Spero Furniture. All Rights Reserved.')); ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
