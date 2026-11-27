<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-brand">
            <h3><?php echo esc_html(get_theme_mod('spero_footer_brand_title', 'Spero Furniture')); ?></h3>
            <p>
                <?php echo esc_html(get_theme_mod('spero_footer_desc', 'Handcrafted contemporary furniture that celebrates material, craftsmanship and timeless design.')); ?>
            </p>
        </div>

        <div class="footer-links">
            <h4>Navigation</h4>
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <a href="<?php echo esc_url(home_url('/collections')); ?>">Collections</a>
            <a href="<?php echo esc_url(home_url('/about')); ?>">About</a>
            <a href="<?php echo esc_url(home_url('/shop-us')); ?>">Shop Us</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a>
        </div>

        <div class="footer-contact">
            <h4>Contact</h4>
            <a href="mailto:<?php echo esc_attr(get_theme_mod('spero_contact_email', 'info@speroprojectindia.com')); ?>">
                <?php echo esc_html(get_theme_mod('spero_contact_email', 'info@speroprojectindia.com')); ?>
            </a>
            <a href="<?php echo esc_url(get_theme_mod('spero_instagram_url', 'https://www.instagram.com/')); ?>" target="_blank" rel="noopener noreferrer">
                Instagram
            </a>
            <a href="<?php echo esc_url(get_theme_mod('spero_linkedin_url', 'https://www.linkedin.com/')); ?>" target="_blank" rel="noopener noreferrer">
                LinkedIn
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html(get_theme_mod('spero_footer_copyright', 'Spero Furniture. All Rights Reserved.')); ?></p>
        <p class="footer-tagline-small">Bespoke Furniture for Mindful Living • Handcrafted in India</p>
    </div>

    <!-- SHOWS & EXHIBITIONS BANNER -->
    <div class="footer-shows-banner">
        <div class="shows-banner-heading">
            <span class="shows-icon">✦</span>
            <span>SHOWS &amp; EXHIBITIONS</span>
        </div>
        <div class="shows-marquee">
            <div class="shows-marquee-track">
                <span class="show-entry"><span class="show-dot">•</span><strong>Milan Design Week</strong> (2026)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>India Design ID</strong> – The New Guard (2026)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>DesignXDesign</strong> 20under35 (2025)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>iGen</strong> Top 50under40 (2025)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>Architect &amp; Interiors India</strong> (2025)</span>
                <!-- Loop repeats for smooth continuous ticker -->
                <span class="show-entry"><span class="show-dot">•</span><strong>Milan Design Week</strong> (2026)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>India Design ID</strong> – The New Guard (2026)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>DesignXDesign</strong> 20under35 (2025)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>iGen</strong> Top 50under40 (2025)</span>
                <span class="show-entry"><span class="show-dot">•</span><strong>Architect &amp; Interiors India</strong> (2025)</span>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
