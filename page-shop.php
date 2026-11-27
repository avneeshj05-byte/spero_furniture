<?php
/**
 * Template Name: Shop Us
 */

get_header();
?>

  <main class="shop-main">

    <!-- Page Header -->
    <header class="shop-header fade-up">
      <h1>Shop Us</h1>
      <p>Discover Spero Furniture pieces through our curated retail partners.</p>
    </header>

    <!-- Shop Cards -->
    <div class="shop-grid">

      <!-- Flourish -->
      <a class="shop-card fade-up"
         href="https://flourish.shop/collections/spero-furniture"
         target="_blank"
         rel="noopener noreferrer"
         aria-label="Shop Spero Furniture on Flourish">
        <img class="shop-card-img" src="<?php echo get_template_directory_uri(); ?>/assets/flourish-cover.jpg" alt="Flourish — Shop Spero Furniture">
        <div class="shop-card-overlay"></div>
        <div class="shop-card-body">
          <span class="shop-card-label">Available on</span>
          <span class="shop-card-title">Flourish</span>
          <span class="shop-card-desc">Explore Spero Furniture pieces on Flourish</span>
          <span class="shop-card-cta">
            Shop Now
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </span>
        </div>
      </a>

      <!-- Adorno -->
      <a class="shop-card fade-up"
         href="https://adorno.design/members/ar.madhurirao/pieces/"
         target="_blank"
         rel="noopener noreferrer"
         style="transition-delay: 0.12s;"
         aria-label="Discover pieces by Ar. Madhuri Rao on Adorno">
        <img class="shop-card-img" src="<?php echo get_template_directory_uri(); ?>/assets/adorno-cover.jpg" alt="Adorno — Curated pieces by Ar. Madhuri Rao">
        <div class="shop-card-overlay"></div>
        <div class="shop-card-body">
          <span class="shop-card-label">Available on</span>
          <span class="shop-card-title">Adorno</span>
          <span class="shop-card-desc">Discover curated pieces by Ar. Madhuri Rao</span>
          <span class="shop-card-cta">
            Explore
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
          </span>
        </div>
      </a>

    </div>
  </main>

  <script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>
<?php get_footer(); ?>
