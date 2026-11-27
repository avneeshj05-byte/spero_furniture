<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Spero Furniture</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/styles.css">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/about.css">
  <?php wp_head(); ?>
</head>
<body>
  <nav class="navbar scrolled" id="navbar" style="background: var(--color-bg); box-shadow: 0 1px 10px rgba(0,0,0,0.05);">
    <div class="brand"><a href="<?php echo esc_url(home_url('/')); ?>">Spero Furniture</a></div>
    <ul class="nav-links">
      <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
      <li><a href="<?php echo esc_url(home_url('/collections')); ?>">Collections</a></li>
      <li><a href="<?php echo esc_url(home_url('/about')); ?>" class="active">About</a></li>
      <li><a href="<?php echo esc_url(home_url('/shop-us')); ?>">Shop Us</a></li>
      <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
    </ul>
  </nav>

  <main class="about-split-layout">
    <div class="split-left">
      <video src="<?php echo get_template_directory_uri(); ?>/assets/about.mp4" autoplay muted loop playsinline></video>
    </div>
    <div class="split-right">
      <div class="split-content-wrapper">
        <section class="about-intro fade-up">
          <h1>About Us</h1>
          <p>Our furniture experiments revolve around the concept of reimagining sustainable practices of woodwork that involve age-old traditions of using natural wood, finishes, and polishes. Over six years, we’ve learned the art of designing that transforms spaces into timeless works of art, defined by organic forms that adapt effortlessly to any environment.</p>
          <p>Our goal is to create contemporary art furniture using traditional &amp; endangered crafts using a base such as wood and introducing our heritage to the rest of the world.</p>
        </section>

        <!-- Architect section inside scrollable right -->
        <section class="architect-section fade-up">
          <div class="architect-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/maddy.jpg" alt="Design Architecture">
          </div>
          <div class="architect-content">
            <h2>Madhuri Rao</h2>
            <p>Following her heart into furniture design, architect Madhuri Rao has passionately dedicated herself to crafting tasteful pieces that blend seamlessly into their surroundings. Inspired by nostalgia, culture, and childhood memories, her creations embody sustainability and grace, promising to age beautifully while staying rooted in tradition.</p>

            <!-- Group Shows -->
            <div class="architect-record-group">
              <h3 class="record-heading">Group Shows</h3>
              <ul class="record-list">
                <li class="record-item">
                  <span class="record-title">DesignXDesign 20under35</span>
                  <span class="record-year">2025</span>
                </li>
                <li class="record-item">
                  <span class="record-title">India Design ID – The New Guard</span>
                  <span class="record-year">2026</span>
                </li>
                <li class="record-item">
                  <span class="record-title">Milan Design Week</span>
                  <span class="record-year">2026</span>
                </li>
              </ul>
            </div>

            <!-- Awards & Nominations -->
            <div class="architect-record-group">
              <h3 class="record-heading">Awards &amp; Nominations</h3>
              <ul class="record-list">
                <li class="record-item">
                  <span class="record-title">iGen Top 50under40</span>
                  <span class="record-year">2025</span>
                </li>
              </ul>
            </div>

            <!-- Press & Publications -->
            <div class="architect-record-group">
              <h3 class="record-heading">Press &amp; Publications</h3>
              <ul class="record-list">
                <li class="record-item">
                  <a class="record-title record-link" href="http://www.architectandinteriorsindia.com/emagazine?id=89065" target="_blank" rel="noopener noreferrer">Architect &amp; Interiors, May 2025</a>
                  <span class="record-year">2025</span>
                </li>
                <li class="record-item">
                  <a class="record-title record-link" href="http://www.architectandinteriorsindia.com/products/explore-the-art-of-contrast-and-craftsmanship-in-these-five-table-designs" target="_blank" rel="noopener noreferrer">Architect &amp; Interiors – Products</a>
                  <span class="record-year">2025</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Process section inside scrollable right -->
        <section class="process-section fade-up">
          <div class="section-header" style="text-align: left; margin-bottom: 3rem;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 1rem;">Material Palate &amp; Finishes</h2>
            <p style="color: var(--color-text-muted); line-height: 1.6;">Every project begins with curiosity. New techniques, processes, and careful research guide us before a single piece of furniture is made.</p>
          </div>

          <div class="process-steps">
            <div class="step fade-up">
              <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">Natural Pigments</h3>
              <p style="color: var(--color-text-muted); line-height: 1.7;">We explore ways to introduce colour to wood without harsh paints. We create natural pigments from indigo, coffee powder, beetroot, and laakhdaana.</p>
            </div>
            <div class="step fade-up" style="transition-delay: 0.1s">
              <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">Oiling &amp; Textures</h3>
              <p style="color: var(--color-text-muted); line-height: 1.7;">Once colour has settled, every piece is finished with a careful oiling process. We also experiment with chemical treatments on aluminium for unique textures.</p>
            </div>
            <div class="step fade-up" style="transition-delay: 0.2s">
              <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">Sustainable Crafting</h3>
              <p style="color: var(--color-text-muted); line-height: 1.7;">Our work primarily uses solid wood, thoughtfully paired with metals to create enduring, refined pieces seamlessly integrating stained glass, cane, or brass.</p>
            </div>
          </div>
        </section>

        <!-- Resources section -->
        <section class="resources-section fade-up">
          <div class="resources-header">
            <h2 class="resources-heading">Resources</h2>
            <p class="resources-subtext">Download or view our latest catalogues and proposals.</p>
          </div>

          <ul class="doc-list">

            <li class="doc-card">
              <div class="doc-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                  <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
              </div>
              <div class="doc-card-body">
                <span class="doc-title">Spero Furniture Brochure 2026</span>
                <span class="doc-desc">Our complete collection catalogue — ALaG &amp; Reminiscence.</span>
              </div>
              <a class="doc-btn" href="<?php echo get_template_directory_uri(); ?>/assets/docs/Spero Furniture Hosp 2026.pdf" target="_blank" rel="noopener noreferrer">
                View PDF
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
            </li>

            <li class="doc-card">
              <div class="doc-card-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                  <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                </svg>
              </div>
              <div class="doc-card-body">
                <span class="doc-title">Hospitality Proposal</span>
                <span class="doc-desc">Tailored furniture solutions for hospitality spaces &amp; commercial interiors.</span>
              </div>
              <a class="doc-btn" href="<?php echo get_template_directory_uri(); ?>/assets/docs/Spero- Hospitality Proposal_1.pdf" target="_blank" rel="noopener noreferrer">
                View PDF
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              </a>
            </li>

          </ul>
        </section>

      </div>
    </div>
  </main>

  <script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>
  <?php wp_footer(); ?>
</body>
</html>
