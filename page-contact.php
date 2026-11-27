<?php
/**
 * Template Name: Contact Page
 * Spero Furniture - Contact & Inquiries Template
 */

get_header();

$heading    = spero_get_theme_mod('spero_contact_heading', "Let's build\nsomething\npermanent.");
$subtitle   = spero_get_theme_mod('spero_contact_subtitle', 'Reach out for bespoke inquiries, interior collaborations, or material consultations.');
$wa_number  = spero_get_theme_mod('spero_whatsapp_number', '918806108941');
$email      = spero_get_theme_mod('spero_contact_email', 'info@speroprojectindia.com');
$instagram  = spero_get_theme_mod('spero_instagram_url', 'https://www.instagram.com/');
$linkedin   = spero_get_theme_mod('spero_linkedin_url', 'https://www.linkedin.com/');
$address    = spero_get_theme_mod('spero_studio_address', 'India');

$wa_url = "https://wa.me/" . preg_replace('/[^0-9]/', '', $wa_number);
?>

<div class="page-spacer"></div>

<main class="contact-main container fade-up">
    <div class="contact-grid">

        <!-- Contact Info & Socials -->
        <div class="contact-info">
            <h1><?php echo nl2br(esc_html($heading)); ?></h1>
            <p class="subtitle"><?php echo nl2br(esc_html($subtitle)); ?></p>

            <!-- Connect With Us -->
            <div class="connect-section">
                <p class="connect-label"><?php _e('Connect With Us', 'spero'); ?></p>
                <div class="connect-btns">

                    <?php if (!empty($wa_number)) : ?>
                    <!-- WhatsApp -->
                    <a class="connect-btn"
                       href="<?php echo esc_url($wa_url); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="<?php esc_attr_e('Message Spero Furniture on WhatsApp', 'spero'); ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                        </svg>
                        <?php _e('WhatsApp', 'spero'); ?>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($email)) : ?>
                    <!-- Email -->
                    <a class="connect-btn"
                       href="mailto:<?php echo esc_attr($email); ?>"
                       aria-label="<?php esc_attr_e('Email Spero Furniture', 'spero'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
                            <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <?php _e('Email Us', 'spero'); ?>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($instagram)) : ?>
                    <!-- Instagram -->
                    <a class="connect-btn"
                       href="<?php echo esc_url($instagram); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="<?php esc_attr_e('Follow Spero Furniture on Instagram', 'spero'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" width="18" height="18">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                        </svg>
                        <?php _e('Instagram', 'spero'); ?>
                    </a>
                    <?php endif; ?>

                    <?php if (!empty($linkedin)) : ?>
                    <!-- LinkedIn -->
                    <a class="connect-btn"
                       href="<?php echo esc_url($linkedin); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="<?php esc_attr_e('Connect with Spero Furniture on LinkedIn', 'spero'); ?>">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18">
                            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 8.76a1.67 1.67 0 1 0-.02-3.34 1.67 1.67 0 0 0 .02 3.34m1.39 9.74v-8.37H5.07v8.37h2.78z"/>
                        </svg>
                        <?php _e('LinkedIn', 'spero'); ?>
                    </a>
                    <?php endif; ?>

                </div>
            </div>

            <?php if (!empty($address)) : ?>
            <div class="studio-address" style="margin-top: 2.5rem; color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.6;">
                <p style="text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem; margin-bottom: 0.5rem; color: var(--color-text); font-weight: 500;">
                    <?php _e('Studio / Workshop', 'spero'); ?>
                </p>
                <p><?php echo nl2br(esc_html($address)); ?></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Contact Form / Page Content -->
        <div class="contact-form-column">
            <?php
            while (have_posts()) : the_post();
                if (trim(get_the_content()) !== '') : ?>
                    <div class="contact-form-wrapper">
                        <?php the_content(); ?>
                    </div>
                <?php else : ?>
                    <div class="contact-direct-card" style="padding: 2.5rem; border: 1px solid rgba(0,0,0,0.08); background: rgba(0,0,0,0.01);">
                        <h3 style="font-family: 'Playfair Display', serif; font-size: 1.75rem; margin-bottom: 1rem;">
                            <?php _e('Inquire Directly', 'spero'); ?>
                        </h3>
                        <p style="color: var(--color-text-muted); line-height: 1.6; margin-bottom: 1.5rem;">
                            <?php _e('We welcome bespoke commissions, interior trade inquiries, and collaborative design explorations.', 'spero'); ?>
                        </p>
                        <a href="mailto:<?php echo esc_attr($email); ?>" class="btn-link" style="display: inline-block; padding: 0.8rem 1.8rem; background: var(--color-text, #111); color: #fff; text-decoration: none;">
                            <?php echo esc_html($email); ?>
                        </a>
                    </div>
                <?php endif;
            endwhile;
            ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>
