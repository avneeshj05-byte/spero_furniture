<?php get_header(); ?>

<main class="product-main" id="main-content">
    <a href="<?php echo home_url('/collection-detail/'); ?>" class="back-link">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
      Back to Collection
    </a>

    <div class="product-layout" id="product-container" style="display: none;">
      <div class="product-visual">
        <div class="product-hero-image-wrapper">
          <img src="" alt="" id="prod-img">
        </div>
        <div class="product-gallery" id="product-gallery">
          <div class="gallery-image-wrapper">
            <img src="" alt="Gallery Image 1" id="prod-gallery-1">
          </div>
          <div class="gallery-image-wrapper">
            <img src="" alt="Gallery Image 2" id="prod-gallery-2">
          </div>
        </div>
      </div>
      
      <div class="product-details">
        <h1 class="product-title" id="prod-title"></h1>
        <p class="product-tagline" id="prod-tagline"></p>
        <p class="product-description" id="prod-desc"></p>
        
        <div class="product-meta">
          <div class="meta-item">
            <span class="meta-label">Materials</span>
            <span class="meta-value" id="prod-materials"></span>
          </div>
          <!-- Optional Design Story -->
          <div class="meta-item" id="prod-story-box" style="display: none;">
            <span class="meta-label">Design Inspiration</span>
            <span class="meta-value">A tribute to the interplay between traditional craftsmanship and modern minimalist geometry.</span>
          </div>
        </div>
      </div>
    </div>
    
    <div id="not-found" style="display: none; padding: 4rem 0; text-align: center;">
      <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">Product not found</h2>
      <p style="color: var(--color-text-muted); margin-bottom: 2rem;">The item you are looking for does not exist or has been removed.</p>
    </div>
  </main>

<script>
  window.speroThemeUri = "<?php echo esc_url(get_template_directory_uri()); ?>";
</script>
<script src="<?php echo get_template_directory_uri(); ?>/js/chatbot.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/productsData.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/product.js"></script>

<?php get_footer(); ?>
