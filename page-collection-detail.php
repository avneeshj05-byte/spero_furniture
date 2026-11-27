<?php get_header(); ?>

<header class="hero" id="home">
    <div class="hero-media">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/collections.jpg" alt="The Obsidian Series">
      <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
      <h1 class="fade-up visible">Collections</h1>
      <p class="subtitle fade-up visible" style="transition-delay: 0.2s">An insight into our work .</p>
    </div>
    <a href="#story" class="scroll-prompt fade-up visible" style="transition-delay: 0.6s">
      <span class="scroll-text">Explore</span>
      <div class="scroll-line"></div>
    </a>
  </header>

  <main class="detail-main" id="story">
    <div class="collection-toggle-container fade-up visible">
      <button class="collection-toggle active" data-target="collection-alag">ALaG Collection</button>
      <button class="collection-toggle" data-target="collection-reminiscence">Reminiscence Collection</button>
    </div>

    <!-- ALaG Collection -->
    <section class="collection-section container active-collection" id="collection-alag">
      <div class="collection-header fade-up">
        <h2>ALaG Collection</h2>
        <p class="collection-theme">Theme: Harmony between wood grains and metal alloys.</p>
      </div>

      <div class="products-grid">
<a href="<?php echo home_url(\'/product/?id=matka-side-table\'); ?>" class="product-card fade-up" style="transition-delay: 0.1s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/matka-side-table.jpeg" alt="Matka side table">
          </div>
          <div class="product-info">
            <h4 class="product-name">Matka side table</h4>
            <p class="product-desc">These side tables blend traditional craftsmanship with modern design.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=bow-console\'); ?>" class="product-card fade-up" style="transition-delay: 0.2s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/bow-console.jpeg" alt="Bow console">
          </div>
          <div class="product-info">
            <h4 class="product-name">Bow console</h4>
            <p class="product-desc">Bathed in ambient light, the teakwood console showcases elegance and craftsmanship.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=plugin-console\'); ?>" class="product-card fade-up" style="transition-delay: 0.3s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/plugin-console.jpeg" alt="Plug-in console">
          </div>
          <div class="product-info">
            <h4 class="product-name">Plug-in console</h4>
            <p class="product-desc">This playful yet functional design makes the table a true conversation starter.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=research-table\'); ?>" class="product-card fade-up" style="transition-delay: 0.4s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/research-table.jpeg" alt="Research Table">
          </div>
          <div class="product-info">
            <h4 class="product-name">Research Table</h4>
            <p class="product-desc">A stylish blend of functionality and design.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=blue-bench\'); ?>" class="product-card fade-up" style="transition-delay: 0.5s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/blue-bench.jpeg" alt="Blue Bench">
          </div>
          <div class="product-info">
            <h4 class="product-name">Blue Bench</h4>
            <p class="product-desc">A versatile and lightweight bench designed for changing décor layouts.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=bench-silver-lining\'); ?>" class="product-card fade-up" style="transition-delay: 0.6s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/bench-silver-lining.jpeg" alt="Bench with a Silver Lining">
          </div>
          <div class="product-info">
            <h4 class="product-name">Bench with a Silver Lining</h4>
            <p class="product-desc">A bench where the legs pierce through the seat, locking into place like a quiet act of defiance.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=alux-chair\'); ?>" class="product-card fade-up" style="transition-delay: 0.7s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/alag/alux-chair.jpeg" alt="Alux Interlock Chair">
          </div>
          <div class="product-info">
            <h4 class="product-name">Alux Interlock Chair</h4>
            <p class="product-desc">Cast entirely in aluminium, this chair holds itself together through interlocking forms.</p>
          </div>
        </a>
      </div>
    </section>

    <!-- Reminiscence Collection -->
    <section class="collection-section container" id="collection-reminiscence" style="display: none;">
      <div class="collection-header fade-up">
        <h2>Reminiscence Collection</h2>
        <p class="collection-theme">Theme: Midcentury Modern with a nostalgic twist.</p>
      </div>

      <div class="products-grid">
<a href="<?php echo home_url(\'/product/?id=the-ordeal-credenza\'); ?>" class="product-card fade-up" style="transition-delay: 0.1s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-ordeal-credenza.jpeg" alt="The Ordeal Credenza">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Ordeal Credenza</h4>
            <p class="product-desc">A nod to timeless design, bringing the charm of yesterday into contemporary living.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-revolution\'); ?>" class="product-card fade-up" style="transition-delay: 0.2s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-revolution.jpeg" alt="The Revolution">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Revolution</h4>
            <p class="product-desc">An elegant interplay of craftsmanship and contemporary design.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-glory\'); ?>" class="product-card fade-up" style="transition-delay: 0.3s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-glory.jpeg" alt="The Glory">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Glory</h4>
            <p class="product-desc">A celebration of texture and craftsmanship.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-solace\'); ?>" class="product-card fade-up" style="transition-delay: 0.4s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-solace.jpeg" alt="The Solace">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Solace</h4>
            <p class="product-desc">A refined blend of elegance and practicality.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-linear-credenza\'); ?>" class="product-card fade-up" style="transition-delay: 0.5s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-linear-credenza.jpeg" alt="The Linear Credenza">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Linear Credenza</h4>
            <p class="product-desc">Celebrates the quiet beauty of natural material and simple design.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-gleam\'); ?>" class="product-card fade-up" style="transition-delay: 0.6s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-gleam.jpeg" alt="The Gleam">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Gleam</h4>
            <p class="product-desc">A refined balance of form and function.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-logo-chair\'); ?>" class="product-card fade-up" style="transition-delay: 0.7s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-logo-chair.jpeg" alt="The Logo Chair">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Logo Chair</h4>
            <p class="product-desc">A graceful expression of comfort and craftsmanship.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=cane-conifer-cabinet\'); ?>" class="product-card fade-up" style="transition-delay: 0.8s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/cane-conifer-cabinet.jpeg" alt="The Cane & Conifer Cabinet">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Cane & Conifer Cabinet</h4>
            <p class="product-desc">A Dialogue of Texture.</p>
          </div>
        </a>

        <a href="<?php echo home_url(\'/product/?id=the-weavers-crest\'); ?>" class="product-card fade-up" style="transition-delay: 0.9s">
          <div class="product-image-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/pdf_extracted/reminiscence/the-weavers-crest.jpeg" alt="The Weaver’s Crest">
          </div>
          <div class="product-info">
            <h4 class="product-name">The Weaver’s Crest</h4>
            <p class="product-desc">Artistry in the Details.</p>
          </div>
        </a>
      </div>
    </section>
  </main>

  <!-- FLOATING FAQ CHATBOT -->
  <div class="chatbot-container" id="chatbot">
    <button class="chatbot-toggle" id="chatbotToggle" aria-label="Open chat">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
    </button>
    
    <div class="chatbot-window" id="chatbotWindow">
      <div class="chat-header">
        <h4>Spero Furniture</h4>
        <button class="close-chat" id="closeChat" aria-label="Close chat">×</button>
      </div>
      
      <div class="chat-body" id="chatBody">
        <div class="message bot-message">
          Hello. I'm here to answer your questions about our collections.
        </div>
      </div>

      <div class="chat-options" id="chatOptions">
        <button class="faq-btn" data-faq="materials">Materials</button>
        <button class="faq-btn" data-faq="pricing">Pricing Range</button>
        <button class="faq-btn" data-faq="customization">Customization</button>
        <button class="faq-btn" data-faq="delivery">Delivery Time</button>
        <button class="faq-btn" data-faq="maintenance">Maintenance</button>
      </div>
    </div>
  </div>

  
<script src="<?php echo get_template_directory_uri(); ?>/js/chatbot.js"></script>

<?php get_footer(); ?>