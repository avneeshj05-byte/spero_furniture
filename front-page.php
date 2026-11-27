<?php get_header(); ?>

<!-- INTRO SCREEN -->
<div id="intro-screen" class="intro-screen">
    <div class="intro-logo"><?php echo esc_html(get_theme_mod('spero_intro_text', 'Spero Furniture')); ?></div>
</div>

<header class="hero" id="home">

<div class="hero-media">

<video class="hero-video" autoplay muted loop playsinline>

<source src="<?php echo esc_url(get_theme_mod('spero_hero_video', get_template_directory_uri() . '/assets/hero.mp4')); ?>" type="video/mp4">

</video>

<div class="hero-overlay"></div>

</div>

<div class="hero-content">

<h1 class="fade-up intro-anim">
<?php echo esc_html(get_theme_mod('spero_hero_title', 'Spero Furniture')); ?>
</h1>

<p class="subtitle fade-up intro-anim" style="transition-delay:0.2s">
<?php echo esc_html(get_theme_mod('spero_hero_subtitle', 'bespoke furniture for mindful living.')); ?>
</p>

</div>

<a href="#main-content"
class="scroll-prompt fade-up intro-anim"
style="transition-delay:0.6s">

<span class="scroll-text">
<?php echo esc_html(get_theme_mod('spero_hero_cta_text', 'Discover')); ?>
</span>

<div class="scroll-line"></div>

</a>

</header>

<main id="main-content" class="main-content">

<section class="intro-section container">

<div class="intro-text fade-up">

<h2>

<?php echo nl2br(esc_html(get_theme_mod('spero_philosophy_text', 'Functional art where Indian craft rises in a bold contemporary voice, and materials reveal themselves in their most raw, unapologetic form.'))); ?>

</h2>

<a href="<?php echo esc_url(home_url(get_theme_mod('spero_philosophy_btn_url', '/about'))); ?>" class="btn-link">

<?php echo esc_html(get_theme_mod('spero_philosophy_btn_text', 'Our Philosophy')); ?>

</a>

</div>

</section>

</main>

<?php get_footer(); ?>
