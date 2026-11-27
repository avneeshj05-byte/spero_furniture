// js/script.js
document.addEventListener('DOMContentLoaded', () => {

  // INTRO EXPERIENCE
  const introScreen = document.getElementById('intro-screen');
  const heroElements = document.querySelectorAll('.intro-anim');
  const heroMedia = document.querySelector('.hero-media');

  if (introScreen) {
    // Disabled sessionStorage so you can see it on reload during development
    // const hasSeenIntro = sessionStorage.getItem('hasSeenIntro');
    const hasSeenIntro = false;

    if (!hasSeenIntro) {
      document.body.classList.add('intro-active');
      
      // Initial state for hero media (slight upward motion to be animated)
      if (heroMedia) {
        heroMedia.style.opacity = '0';
        heroMedia.style.transform = 'scale(1.05) translateY(10px)';
        heroMedia.style.transition = 'opacity 1.5s ease-in-out, transform 1.5s ease-out';
      }

      setTimeout(() => {
        introScreen.classList.add('hidden');
        
        setTimeout(() => {
          document.body.classList.remove('intro-active');
          introScreen.style.display = 'none';
          
          if (heroMedia) {
            heroMedia.style.opacity = '1';
            heroMedia.style.transform = 'scale(1.05) translateY(0)';
          }

          heroElements.forEach(el => {
            el.classList.add('visible');
          });
          
          sessionStorage.setItem('hasSeenIntro', 'true');
        }, 800); // Wait for CSS opacity transition
      }, 1900); // intro delay
    } else {
      introScreen.style.display = 'none';
      if (heroMedia) {
        heroMedia.style.opacity = '1';
        heroMedia.style.transform = 'scale(1.05) translateY(0)';
      }
      heroElements.forEach(el => el.classList.add('visible'));
    }
  }

  // NAVBAR SCROLL EFFECT
  const navbar = document.getElementById('navbar');
  const isHomepage = document.querySelector('.hero') !== null;
  
  // If not homepage, navbar should be solid immediately or not transparent
  if (!isHomepage && navbar) {
    navbar.classList.add('scrolled');
    // Ensure navbar is always dark on other pages to readable text over light backgrounds
    // The CSS actually handles the visual state of 'scrolled' 
  }

  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      if(navbar) navbar.classList.add('scrolled');
    } else {
      // Only remove scrolled if it's the homepage (transparent top)
      if (navbar && isHomepage) {
        navbar.classList.remove('scrolled');
      }
    }
  });

  // INTERSECTION OBSERVER FOR ANIMATIONS
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.15
  };

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        // Stop observing once visible to run animation only once
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.fade-up:not(.visible):not(.intro-anim), .fade-in:not(.visible):not(.intro-anim)').forEach(el => {
    observer.observe(el);
  });

  // COLLECTION TOGGLE LOGIC
  const collectionToggles = document.querySelectorAll('.collection-toggle');
  const collectionSections = document.querySelectorAll('.collection-section');

  if (collectionToggles.length > 0 && collectionSections.length > 0) {
    const switchCollection = (targetId) => {
      collectionToggles.forEach(btn => {
        if (btn.dataset.target === targetId) {
          btn.classList.add('active');
        } else {
          btn.classList.remove('active');
        }
      });

      collectionSections.forEach(section => {
        if (section.id === targetId) {
          section.style.display = 'block';
          setTimeout(() => {
            section.classList.add('active-collection');
          }, 10);
        } else {
          section.style.display = 'none';
          section.classList.remove('active-collection');
        }
      });
    };

    const urlParams = new URLSearchParams(window.location.search);
    const initialCollection = urlParams.get('collection');
    
    if (initialCollection) {
      const targetId = `collection-${initialCollection}`;
      if (document.getElementById(targetId)) {
        switchCollection(targetId);
      }
    }

    collectionToggles.forEach(toggle => {
      toggle.addEventListener('click', () => {
        // Update URL slightly without reloading to allow sharing the link
        const newUrl = new URL(window.location);
        newUrl.searchParams.set('collection', toggle.dataset.target.replace('collection-', ''));
        window.history.replaceState({}, '', newUrl);

        switchCollection(toggle.dataset.target);
      });
    });
  }
  // PAGE TRANSITION LOGIC
  document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
      // Internal links without target=_blank and not hash anchors
      if (this.hostname === window.location.hostname && this.target !== '_blank' && !this.getAttribute('href').startsWith('#') && !this.getAttribute('href').includes('javascript:')) {
        // Allow command/ctrl clicks to open in a new tab normally
        if (!e.ctrlKey && !e.metaKey && !e.shiftKey) {
          e.preventDefault();
          const href = this.href;
          document.body.classList.add('fade-out');
          setTimeout(() => {
            window.location.href = href;
          }, 400); // Wait for CSS transition (0.4s)
        }
      }
    });
  });

  // ─────────────────────────────────────────────
  // CONTACT FORM — mailto handler
  // ─────────────────────────────────────────────
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const name    = document.getElementById('name').value.trim();
      const email   = document.getElementById('email').value.trim();
      const message = document.getElementById('message').value.trim();

      if (!name || !email || !message) return;

      const subject = encodeURIComponent('New Inquiry from Website');
      const body    = encodeURIComponent(
        `Name: ${name}\nEmail: ${email}\n\nMessage:\n${message}`
      );

      // Open the user's default email client
      window.location.href =
        `mailto:sperofurniture@gmail.com?subject=${subject}&body=${body}`;

      // Clear all fields
      contactForm.reset();

      // Show brief success notice
      const notice = document.getElementById('formNotice');
      if (notice) {
        notice.textContent = 'Opening your email client…';
        notice.classList.add('visible');
        setTimeout(() => {
          notice.classList.remove('visible');
          setTimeout(() => { notice.textContent = ''; }, 400);
        }, 3500);
      }
    });
  }

});

// Resolve Safari/Firefox bfcache issue
window.addEventListener("pageshow", function (event) {
  if (event.persisted) {
    document.body.classList.remove('fade-out');
  }
});
