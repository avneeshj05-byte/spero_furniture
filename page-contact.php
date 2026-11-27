<?php get_header(); ?>

  <div class="page-spacer"></div>

  <main class="contact-main container fade-up">
    <div class="contact-grid">

      <!-- Contact Info & Socials -->
      <div class="contact-info">
        <h1>Let's build<br>something<br>permanent.</h1>
        <p class="subtitle">Reach out for bespoke inquiries, interior collaborations, or material consultations.</p>

        <!-- Connect With Us -->
        <div class="connect-section">
          <p class="connect-label">Connect With Us</p>
          <div class="connect-btns">

            <!-- WhatsApp -->
            <a class="connect-btn"
               href="https://wa.me/918806108941"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Message Spero Furniture on WhatsApp">
              <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
              </svg>
              WhatsApp
            </a>

            <!-- Instagram -->
            <a class="connect-btn"
               href="https://instagram.com/sperofurniture"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Follow Spero Furniture on Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
              </svg>
              Instagram
            </a>

            <!-- Social Hub -->
            <a class="connect-btn"
               href="https://isola.design/sperofurniture"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Explore all Spero Furniture socials on Isola">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
                <circle cx="12" cy="12" r="10"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
              </svg>
              Social Hub
            </a>

          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form-wrapper">
        <form class="contact-form" id="contactForm" novalidate>
          <div class="input-group">
            <input type="text" id="name" placeholder=" " required autocomplete="name">
            <label for="name">Your Name</label>
          </div>
          <div class="input-group">
            <input type="email" id="email" placeholder=" " required autocomplete="email">
            <label for="email">Email Address</label>
          </div>
          <div class="input-group">
            <textarea id="message" rows="5" placeholder=" " required></textarea>
            <label for="message">Message</label>
          </div>
          <button type="submit" class="submit-btn" id="submitBtn">Send Inquiry</button>
          <p class="form-notice" id="formNotice" aria-live="polite"></p>
        </form>
      </div>

    </div>
  </main>

  <script src="<?php echo get_template_directory_uri(); ?>/js/script.js"></script>
<?php get_footer(); ?>
