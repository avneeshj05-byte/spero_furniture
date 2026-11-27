<?php
/**
 * Spero Furniture - Front Page Template
 */

get_header();

$enable_intro = spero_get_theme_mod('spero_enable_intro', true);
$intro_text   = spero_get_theme_mod('spero_intro_text', 'Spero Furniture');

$hero_video   = spero_get_theme_mod('spero_hero_video', '');
if (empty($hero_video)) {
    $hero_video = get_template_directory_uri() . '/assets/hero.mp4';
}

$hero_image   = spero_get_theme_mod('spero_hero_image', '');
$hero_title   = spero_get_theme_mod('spero_hero_title', 'Spero Furniture');
$hero_sub     = spero_get_theme_mod('spero_hero_subtitle', 'bespoke furniture for mindful living.');
$hero_cta     = spero_get_theme_mod('spero_hero_cta_text', 'Discover');

$philo_text   = spero_get_theme_mod('spero_philosophy_text', 'Functional art where Indian craft rises in a bold contemporary voice, and materials reveal themselves in their most raw, unapologetic form.');
$philo_btn    = spero_get_theme_mod('spero_philosophy_btn_text', 'Our Philosophy');
$philo_url    = spero_get_theme_mod('spero_philosophy_btn_url', '/about');
?>

<?php if ($enable_intro) : ?>
<!-- INTRO SCREEN -->
<div id="intro-screen" class="intro-screen">
    <div class="intro-logo"><?php echo esc_html($intro_text); ?></div>
</div>
<?php endif; ?>

<header class="hero" id="home">

    <div class="hero-media" <?php echo !empty($hero_image) ? 'style="background-image: url(' . esc_url($hero_image) . '); background-size: cover; background-position: center;"' : ''; ?>>
        <video class="hero-video" autoplay muted loop playsinline <?php echo !empty($hero_image) ? 'poster="' . esc_url($hero_image) . '"' : ''; ?>>
            <source src="<?php echo esc_url($hero_video); ?>" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
    </div>

    <div class="hero-content">
        <h1 class="fade-up intro-anim">
            <?php echo esc_html($hero_title); ?>
        </h1>

        <p class="subtitle fade-up intro-anim" style="transition-delay:0.2s">
            <?php echo esc_html($hero_sub); ?>
        </p>
    </div>

    <a href="#main-content" class="scroll-prompt fade-up intro-anim" style="transition-delay:0.6s">
        <span class="scroll-text"><?php echo esc_html($hero_cta); ?></span>
        <div class="scroll-line"></div>
    </a>

</header>

<main id="main-content" class="main-content">

    <section class="intro-section container">
        <div class="intro-text fade-up">
            <h2>
                <?php echo nl2br(esc_html($philo_text)); ?>
            </h2>

            <?php if (!empty($philo_btn)) : ?>
            <a href="<?php echo esc_url(home_url($philo_url)); ?>" class="btn-link">
                <?php echo esc_html($philo_btn); ?>
            </a>
            <?php endif; ?>
        </div>
    </section>

    <?php
    // If client added blocks/content in the WordPress front-page editor, render them seamlessly
    while (have_posts()) : the_post();
        if (trim(get_the_content()) !== '') : ?>
            <section class="editor-content container" style="padding: 2rem 0;">
                <?php the_content(); ?>
            </section>
        <?php endif;
    endwhile;
    ?>

</main>

<?php get_footer(); ?>
