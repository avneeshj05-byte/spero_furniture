<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-brand">
            <h3>Spero Furniture</h3>
            <p>
                Handcrafted contemporary furniture that celebrates material,
                craftsmanship and timeless design.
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

            <a href="mailto:info@speroprojectindia.com">
                info@speroprojectindia.com
            </a>

            <a href="https://www.instagram.com/" target="_blank">
                Instagram
            </a>

            <a href="https://www.linkedin.com/" target="_blank">
                LinkedIn
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        © <?php echo date('Y'); ?> Spero Furniture. All Rights Reserved.
    </div>
</footer>

<?php wp_footer(); ?>
