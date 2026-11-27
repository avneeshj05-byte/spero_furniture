<?php
/**
 * Template Name: About Us Page
 * Spero Furniture - About Us Template
 */

get_header();

$about_video  = spero_get_theme_mod('spero_about_video', '');
if (empty($about_video)) {
    $about_video = get_template_directory_uri() . '/assets/about.mp4';
}

$about_heading = spero_get_theme_mod('spero_about_headline', 'About Us');
$about_p1      = spero_get_theme_mod('spero_about_p1', 'Our furniture experiments revolve around the concept of reimagining sustainable practices of woodwork that involve age-old traditions of using natural wood, finishes, and polishes. Over six years, we’ve learned the art of designing that transforms spaces into timeless works of art, defined by organic forms that adapt effortlessly to any environment.');
$about_p2      = spero_get_theme_mod('spero_about_p2', 'Our goal is to create contemporary art furniture using traditional & endangered crafts using a base such as wood and introducing our heritage to the rest of the world.');

$arch_photo    = spero_get_theme_mod('spero_architect_photo', '');
if (empty($arch_photo)) {
    $arch_photo = get_template_directory_uri() . '/assets/maddy.jpg';
}
$arch_name     = spero_get_theme_mod('spero_architect_name', 'Madhuri Rao');
$arch_bio      = spero_get_theme_mod('spero_architect_bio', 'Following her heart into furniture design, architect Madhuri Rao has passionately dedicated herself to crafting tasteful pieces that blend seamlessly into their surroundings. Inspired by nostalgia, culture, and childhood memories, her creations embody sustainability and grace, promising to age beautifully while staying rooted in tradition.');

$doc1_title    = spero_get_theme_mod('spero_doc_1_title', 'Spero Furniture Brochure 2026');
$doc1_desc     = spero_get_theme_mod('spero_doc_1_desc', 'Our complete collection catalogue — ALaG & Reminiscence.');
$doc1_file     = spero_get_theme_mod('spero_doc_1_file', '');
if (empty($doc1_file)) {
    $doc1_file = get_template_directory_uri() . '/assets/docs/Spero Furniture Hosp 2026.pdf';
}

$doc2_title    = spero_get_theme_mod('spero_doc_2_title', 'Hospitality Proposal');
$doc2_desc     = spero_get_theme_mod('spero_doc_2_desc', 'Tailored furniture solutions for hospitality spaces & commercial interiors.');
$doc2_file     = spero_get_theme_mod('spero_doc_2_file', '');
if (empty($doc2_file)) {
    $doc2_file = get_template_directory_uri() . '/assets/docs/Spero- Hospitality Proposal_1.pdf';
}
?>

<div class="page-spacer"></div>

<main class="about-split-layout">
    <div class="split-left">
        <video src="<?php echo esc_url($about_video); ?>" autoplay muted loop playsinline></video>
    </div>

    <div class="split-right">
        <div class="split-content-wrapper">
            <section class="about-intro fade-up">
                <h1><?php echo esc_html($about_heading); ?></h1>
                <p><?php echo nl2br(esc_html($about_p1)); ?></p>
                <?php if (!empty($about_p2)) : ?>
                    <p><?php echo nl2br(esc_html($about_p2)); ?></p>
                <?php endif; ?>

                <?php
                while (have_posts()) : the_post();
                    if (trim(get_the_content()) !== '') : ?>
                        <div class="about-custom-content">
                            <?php the_content(); ?>
                        </div>
                    <?php endif;
                endwhile;
                ?>
            </section>

            <!-- Architect section inside scrollable right -->
            <section class="architect-section fade-up">
                <div class="architect-image-wrapper">
                    <img src="<?php echo esc_url($arch_photo); ?>" alt="<?php echo esc_attr($arch_name); ?>">
                </div>
                <div class="architect-content">
                    <h2><?php echo esc_html($arch_name); ?></h2>
                    <p><?php echo nl2br(esc_html($arch_bio)); ?></p>

                    <!-- Group Shows -->
                    <div class="architect-record-group">
                        <h3 class="record-heading"><?php _e('Group Shows', 'spero'); ?></h3>
                        <ul class="record-list">
                            <li class="record-item">
                                <span class="record-title">DesignXDesign 20under35</span>
                                <span class="record-year">2025</span>
                            </li>
                            <li class="record-item">
                                <span class="record-title">India Design ID — The New Guard</span>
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
                        <h3 class="record-heading"><?php _e('Awards &amp; Nominations', 'spero'); ?></h3>
                        <ul class="record-list">
                            <li class="record-item">
                                <span class="record-title">iGen Top 50under40</span>
                                <span class="record-year">2025</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Press & Publications -->
                    <div class="architect-record-group">
                        <h3 class="record-heading"><?php _e('Press &amp; Publications', 'spero'); ?></h3>
                        <ul class="record-list">
                            <li class="record-item">
                                <a class="record-title record-link" href="http://www.architectandinteriorsindia.com/emagazine?id=89065" target="_blank" rel="noopener noreferrer">
                                    Architect &amp; Interiors, May 2025
                                </a>
                                <span class="record-year">2025</span>
                            </li>
                            <li class="record-item">
                                <a class="record-title record-link" href="http://www.architectandinteriorsindia.com/products/explore-the-art-of-contrast-and-craftsmanship-in-these-five-table-designs" target="_blank" rel="noopener noreferrer">
                                    Architect &amp; Interiors — Products
                                </a>
                                <span class="record-year">2025</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Process section inside scrollable right -->
            <section class="process-section fade-up">
                <div class="section-header" style="text-align: left; margin-bottom: 3rem;">
                    <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 1rem;">
                        <?php _e('Material Palate &amp; Finishes', 'spero'); ?>
                    </h2>
                    <p style="color: var(--color-text-muted); line-height: 1.6;">
                        <?php _e('Every project begins with curiosity. New techniques, processes, and careful research guide us before a single piece of furniture is made.', 'spero'); ?>
                    </p>
                </div>

                <div class="process-steps">
                    <div class="step fade-up">
                        <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">
                            <?php _e('Natural Pigments', 'spero'); ?>
                        </h3>
                        <p style="color: var(--color-text-muted); line-height: 1.7;">
                            <?php _e('We explore ways to introduce colour to wood without harsh paints. We create natural pigments from indigo, coffee powder, beetroot, and laakhdaana.', 'spero'); ?>
                        </p>
                    </div>
                    <div class="step fade-up" style="transition-delay: 0.1s">
                        <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">
                            <?php _e('Oiling &amp; Textures', 'spero'); ?>
                        </h3>
                        <p style="color: var(--color-text-muted); line-height: 1.7;">
                            <?php _e('Once colour has settled, every piece is finished with a careful oiling process. We also experiment with chemical treatments on aluminium for unique textures.', 'spero'); ?>
                        </p>
                    </div>
                    <div class="step fade-up" style="transition-delay: 0.2s">
                        <h3 style="font-size: 1.25rem; font-family: 'Playfair Display', serif; margin-bottom: 0.5rem;">
                            <?php _e('Sustainable Crafting', 'spero'); ?>
                        </h3>
                        <p style="color: var(--color-text-muted); line-height: 1.7;">
                            <?php _e('Our work primarily uses solid wood, thoughtfully paired with metals to create enduring, refined pieces seamlessly integrating stained glass, cane, or brass.', 'spero'); ?>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Resources section -->
            <section class="resources-section fade-up">
                <div class="resources-header">
                    <h2 class="resources-heading"><?php _e('Resources', 'spero'); ?></h2>
                    <p class="resources-subtext"><?php _e('Download or view our latest catalogues and proposals.', 'spero'); ?></p>
                </div>

                <ul class="doc-list">
                    <?php if (!empty($doc1_file)) : ?>
                    <li class="doc-card">
                        <div class="doc-card-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                            </svg>
                        </div>
                        <div class="doc-card-body">
                            <span class="doc-title"><?php echo esc_html($doc1_title); ?></span>
                            <span class="doc-desc"><?php echo esc_html($doc1_desc); ?></span>
                        </div>
                        <a class="doc-btn" href="<?php echo esc_url($doc1_file); ?>" target="_blank" rel="noopener noreferrer">
                            <?php _e('View PDF', 'spero'); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if (!empty($doc2_file)) : ?>
                    <li class="doc-card">
                        <div class="doc-card-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                            </svg>
                        </div>
                        <div class="doc-card-body">
                            <span class="doc-title"><?php echo esc_html($doc2_title); ?></span>
                            <span class="doc-desc"><?php echo esc_html($doc2_desc); ?></span>
                        </div>
                        <a class="doc-btn" href="<?php echo esc_url($doc2_file); ?>" target="_blank" rel="noopener noreferrer">
                            <?php _e('View PDF', 'spero'); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </section>
        </div>
    </div>
</main>

<?php get_footer(); ?>
