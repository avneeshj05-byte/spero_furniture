<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-brand">
            <h3><?php echo esc_html(get_theme_mod('spero_footer_brand_title', 'Spero Furniture')); ?></h3>
            <p>
                <?php echo esc_html(get_theme_mod('spero_footer_desc', 'Handcrafted contemporary furniture that celebrates material,
                craftsmanship and timeless design.')); ?>
            </p>
        </div>

        <div class="footer-links">
            <h4>Navigation</h4>

            <a href="<?php echo home_url('/'); ?>">Home</a>
            <a href="<?php echo home_url('/collections'); ?>">Collections</a>
            <a href="<?php echo home_url('/about'); ?>">About</a>
            <a href="<?php echo home_url('/shop-us'); ?>">Shop Us</a>
            <a href="<?php echo home_url('/contact'); ?>">Contact</a>
        </div>

        <div class="footer-contact">
            <h4>Contact</h4>

            <a href="mailto:<?php echo esc_attr(get_theme_mod('spero_contact_email', 'info@speroprojectindia.com')); ?>">
                <?php echo esc_html(get_theme_mod('spero_contact_email', 'info@speroprojectindia.com')); ?>
            </a>

            <a href="<?php echo esc_url(get_theme_mod('spero_instagram_url', 'https://www.instagram.com/')); ?>" target="_blank">
                Instagram
            </a>

            <a href="<?php echo esc_url(get_theme_mod('spero_linkedin_url', 'https://www.linkedin.com/')); ?>" target="_blank">
                LinkedIn
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        &copy; <?php echo date('Y'); ?> <?php echo esc_html(get_theme_mod('spero_footer_copyright', 'Spero Furniture. All Rights Reserved.')); ?>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
