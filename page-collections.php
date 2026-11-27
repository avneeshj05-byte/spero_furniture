<?php get_header(); ?>

<div class="page-spacer"></div>

<main class="collections-main container">
    <header class="section-header fade-up">
      <h1>Our Collections</h1>
      <p>Curated to elevate modern living spaces.</p>
    </header>

    <div class="collections-grid">
      <a href="<?php echo home_url('/collection-detail/?collection=alag'); ?>" class="collection-card fade-up" style="transition-delay: 0.1s">
        <div class="card-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/alaghm.jpg" alt="ALaG">
          <div class="card-overlay">
            <span class="view-text">View Collection</span>
          </div>
        </div>
        <div class="card-content">
          <h3>ALaG</h3>
          <p>Of ALloys and Grains</p>
        </div>
      </a>

      <a href="<?php echo home_url('/collection-detail/?collection=reminiscence'); ?>" class="collection-card fade-up" style="transition-delay: 0.2s">
        <div class="card-image">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/rshoome.JPG" alt="Reminiscence">
          <div class="card-overlay">
            <span class="view-text">View Collection</span>
          </div>
        </div>
        <div class="card-content">
          <h3>Reminiscence</h3>
          <p>A travel back in time to an era that screams nostalgia.</p>
        </div>
      </a>
    </div>
  </main>

<?php get_footer(); ?>
