<?php get_header(); ?>

<!-- INTRO SCREEN -->
<div id="intro-screen" class="intro-screen">
    <div class="intro-logo">Spero Furniture</div>
</div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">

<div class="brand">
<a href="<?php echo home_url(); ?>">
Spero Furniture
</a>
</div>

<ul class="nav-links">

<li><a href="<?php echo home_url(); ?>">Home</a></li>

<li><a href="<?php echo home_url('/collections'); ?>">Collections</a></li>

<li><a href="<?php echo home_url('/about'); ?>">About</a></li>

<li><a href="<?php echo home_url('/shop'); ?>">Shop Us</a></li>

<li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>

</ul>

</nav>

<header class="hero" id="home">

<div class="hero-media">

<video class="hero-video" autoplay muted loop playsinline>

<source src="<?php echo get_template_directory_uri(); ?>/assets/hero.mp4" type="video/mp4">

</video>

<div class="hero-overlay"></div>

</div>

<div class="hero-content">

<h1 class="fade-up intro-anim">
Spero Furniture
</h1>

<p class="subtitle fade-up intro-anim" style="transition-delay:0.2s">
bespoke furniture for mindful living.
</p>

</div>

<a href="#main-content"
class="scroll-prompt fade-up intro-anim"
style="transition-delay:0.6s">

<span class="scroll-text">
Discover
</span>

<div class="scroll-line"></div>

</a>

</header>

<main id="main-content" class="main-content">

<section class="intro-section container">

<div class="intro-text fade-up">

<h2>

Functional art where Indian craft rises in a bold contemporary voice, and materials reveal themselves in their most raw, unapologetic form.

</h2>

<a href="<?php echo home_url('/about'); ?>" class="btn-link">

Our Philosophy

</a>

</div>

</section>

</main>

<?php get_footer(); ?>