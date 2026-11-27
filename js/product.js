document.addEventListener('DOMContentLoaded', () => {
  const urlParams = new URLSearchParams(window.location.search);
  const productId = urlParams.get('id');

  const container = document.getElementById('product-container');
  const notFound = document.getElementById('not-found');

  if (!productId || typeof productsData === 'undefined' || !productsData[productId]) {
    notFound.style.display = 'block';
    return;
  }

  const product = productsData[productId];

  function resolveAsset(url) {
    if (!url) return '';
    if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('//') || url.startsWith('data:')) {
      return url;
    }
    const base = window.speroThemeUri || '';
    return base ? `${base.replace(/\/$/, '')}/${url.replace(/^\//, '')}` : url;
  }

  // Use dynamic images array; fallback to empty string if missing
  const rawImages = (product.images || []).map(resolveAsset);
  const mainImage = rawImages.length > 0 ? rawImages[0] : '';
  const galImage1 = rawImages.length > 1 ? rawImages[1] : '';
  const galImage2 = rawImages.length > 2 ? rawImages[2] : '';

  document.getElementById('prod-img').src = mainImage;
  document.getElementById('prod-img').alt = product.name;

  const gallery1 = document.getElementById('prod-gallery-1');
  const gallery2 = document.getElementById('prod-gallery-2');

  // Remove hardcoded fallbacks
  gallery1.onerror = null;
  gallery2.onerror = null;

  gallery1.src = galImage1;
  gallery2.src = galImage2;

  document.getElementById('prod-title').textContent = product.name;
  document.getElementById('prod-tagline').textContent = product.tagline;
  document.getElementById('prod-desc').textContent = product.description;
  document.getElementById('prod-materials').textContent = product.materials;

  // Show optional design story for all products for better design balance
  document.getElementById('prod-story-box').style.display = 'flex';

  container.style.display = 'grid';
  document.title = `${product.name} | Spero Furniture`;

  // ─────────────────────────────────────────────────
  //  LIGHTBOX
  // ─────────────────────────────────────────────────
  const images = rawImages;

  const overlay   = document.getElementById('lightboxOverlay');
  const lbImg     = document.getElementById('lightboxImg');
  const lbCounter = document.getElementById('lightboxCounter');
  const lbClose   = document.getElementById('lightboxClose');
  const lbPrev    = document.getElementById('lightboxPrev');
  const lbNext    = document.getElementById('lightboxNext');

  let currentIndex = 0;

  /** Build dot indicators */
  function buildDots() {
    lbCounter.innerHTML = '';
    if (images.length <= 1) return; // no dots for single image
    images.forEach((_, i) => {
      const dot = document.createElement('span');
      dot.className = 'lightbox-dot' + (i === currentIndex ? ' active' : '');
      dot.addEventListener('click', (e) => { e.stopPropagation(); goTo(i); });
      lbCounter.appendChild(dot);
    });
  }

  /** Update active dot */
  function updateDots() {
    const dots = lbCounter.querySelectorAll('.lightbox-dot');
    dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
  }

  /** Navigate to a specific index */
  function goTo(index) {
    currentIndex = (index + images.length) % images.length;
    // Fade out → swap → fade in
    lbImg.style.opacity = '0';
    setTimeout(() => {
      lbImg.src = images[currentIndex];
      lbImg.style.opacity = '1';
    }, 180);
    updateDots();
  }

  /** Open lightbox at a given image index */
  function openLightbox(index) {
    currentIndex = index;
    lbImg.src = images[currentIndex];
    lbImg.alt = product.name;
    buildDots();

    // Show / hide nav arrows
    const hasMultiple = images.length > 1;
    lbPrev.classList.toggle('hidden', !hasMultiple);
    lbNext.classList.toggle('hidden', !hasMultiple);

    overlay.classList.add('is-open');
    document.body.style.overflow = 'hidden'; // prevent background scroll
  }

  /** Close lightbox */
  function closeLightbox() {
    overlay.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  // ── Attach click handlers to all product images ──

  // Hero image
  const heroImg = document.getElementById('prod-img');
  heroImg.parentElement.addEventListener('click', () => openLightbox(0));

  // Gallery images
  const galleryWrappers = document.querySelectorAll('.gallery-image-wrapper');
  galleryWrappers.forEach((wrapper, i) => {
    wrapper.addEventListener('click', () => openLightbox(i + 1)); // +1 because index 0 = hero
  });

  // ── Lightbox controls ──

  lbClose.addEventListener('click', closeLightbox);

  lbPrev.addEventListener('click', (e) => { e.stopPropagation(); goTo(currentIndex - 1); });
  lbNext.addEventListener('click', (e) => { e.stopPropagation(); goTo(currentIndex + 1); });

  // Click on overlay background (outside stage) → close
  overlay.addEventListener('click', (e) => {
    if (e.target === overlay) closeLightbox();
  });

  // Keyboard: ESC to close, arrow keys to navigate
  document.addEventListener('keydown', (e) => {
    if (!overlay.classList.contains('is-open')) return;
    if (e.key === 'Escape')      closeLightbox();
    if (e.key === 'ArrowLeft')   goTo(currentIndex - 1);
    if (e.key === 'ArrowRight')  goTo(currentIndex + 1);
  });

  // Touch / swipe support
  let touchStartX = 0;
  overlay.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].clientX;
  }, { passive: true });

  overlay.addEventListener('touchend', (e) => {
    const delta = e.changedTouches[0].clientX - touchStartX;
    if (Math.abs(delta) > 50) { // minimum swipe distance
      delta < 0 ? goTo(currentIndex + 1) : goTo(currentIndex - 1);
    }
  }, { passive: true });
});
