<?php
/**
 * Template Name: Collection Detail Page
 * Spero Furniture - Dynamic Collection Showcase Template
 */

get_header();

$current_coll = isset($_GET['collection']) ? sanitize_title($_GET['collection']) : 'alag';

// Retrieve all collection taxonomy terms
$terms = get_terms(array(
    'taxonomy'   => 'spero_collection',
    'hide_empty' => false,
));
if (empty($terms) || is_wp_error($terms)) {
    $terms = array(
        (object) array('slug' => 'alag', 'name' => 'ALaG Collection', 'description' => 'Theme: Harmony between wood grains and metal alloys.'),
        (object) array('slug' => 'reminiscence', 'name' => 'Reminiscence Collection', 'description' => 'Theme: Nostalgia, heritage craft and organic architectural forms.'),
    );
}
?>

<header class="hero" id="home">
    <div class="hero-media">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/collections.JPG" alt="Spero Collections">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
        <h1 class="fade-up visible"><?php _e('Collections', 'spero'); ?></h1>
        <p class="subtitle fade-up visible" style="transition-delay: 0.2s"><?php _e('An insight into our work.', 'spero'); ?></p>
    </div>
    <a href="#story" class="scroll-prompt fade-up visible" style="transition-delay: 0.6s">
        <span class="scroll-text"><?php _e('Explore', 'spero'); ?></span>
        <div class="scroll-line"></div>
    </a>
</header>

<main class="detail-main" id="story">
    <!-- Dynamic Collection Toggle Buttons -->
    <div class="collection-toggle-container fade-up visible">
        <?php foreach ($terms as $t) : ?>
            <button class="collection-toggle <?php echo ($current_coll === $t->slug || (empty($current_coll) && $t->slug === 'alag')) ? 'active' : ''; ?>" data-target="collection-<?php echo esc_attr($t->slug); ?>">
                <?php echo esc_html($t->name); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <?php foreach ($terms as $t) :
        $is_active = ($current_coll === $t->slug || (empty($current_coll) && $t->slug === 'alag'));

        // Query Products for this collection term
        $prod_query = new WP_Query(array(
            'post_type'      => 'spero_product',
            'posts_per_page' => -1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'spero_collection',
                    'field'    => 'slug',
                    'terms'    => $t->slug,
                ),
            ),
        ));
        ?>
        <section class="collection-section container <?php echo $is_active ? 'active-collection' : ''; ?>" id="collection-<?php echo esc_attr($t->slug); ?>" style="<?php echo $is_active ? '' : 'display: none;'; ?>">
            <div class="collection-header fade-up">
                <h2><?php echo esc_html($t->name); ?></h2>
                <p class="collection-theme"><?php echo esc_html($t->description ? $t->description : __('Bespoke contemporary woodwork and craft.', 'spero')); ?></p>
            </div>

            <div class="products-grid">
                <?php
                if ($prod_query->have_posts()) :
                    $delay = 0.1;
                    while ($prod_query->have_posts()) : $prod_query->the_post();
                        $slug = get_post_field('post_name', get_the_ID());
                        $tagline = get_post_meta(get_the_ID(), '_spero_tagline', true);
                        if (empty($tagline)) {
                            $tagline = get_the_excerpt();
                        }

                        $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
                        if (empty($thumb)) {
                            $theme_uri = get_template_directory_uri();
                            if ($t->slug === 'alag') {
                                $thumb = "{$theme_uri}/assets/pdf_extracted/alag/{$slug}.jpeg";
                            } else {
                                $thumb = "{$theme_uri}/assets/pdf_extracted/reminiscence/{$slug}.jpeg";
                            }
                        }
                        ?>
                        <a href="<?php echo esc_url(home_url('/product/?id=' . $slug)); ?>" class="product-card fade-up" style="transition-delay: <?php echo esc_attr($delay); ?>s">
                            <div class="product-image-wrapper">
                                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>">
                            </div>
                            <div class="product-info">
                                <h4 class="product-name"><?php the_title(); ?></h4>
                                <p class="product-desc"><?php echo esc_html($tagline); ?></p>
                            </div>
                        </a>
                        <?php
                        $delay = min(0.9, $delay + 0.1);
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Static fallback rendering for this section
                    ?>
                    <p style="grid-column: 1 / -1; text-align: center; color: var(--color-text-muted); padding: 2rem 0;">
                        <?php _e('No items currently published in this collection. Add new items via WP-Admin > Furniture Pieces.', 'spero'); ?>
                    </p>
                    <?php
                endif;
                ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>

<!-- FLOATING FAQ CHATBOT -->
<div class="chatbot-container" id="chatbot">
    <button class="chatbot-toggle" id="chatbotToggle" aria-label="<?php esc_attr_e('Open chat', 'spero'); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
    </button>

    <div class="chatbot-window" id="chatbotWindow">
        <div class="chat-header">
            <h4><?php echo esc_html(spero_get_theme_mod('spero_brand_name', 'Spero Furniture')); ?></h4>
            <button class="close-chat" id="closeChat" aria-label="<?php esc_attr_e('Close chat', 'spero'); ?>">&times;</button>
        </div>

        <div class="chat-body" id="chatBody">
            <div class="message bot-message">
                <?php _e('Hello. I am here to answer your questions about our collections.', 'spero'); ?>
            </div>
        </div>

        <div class="chat-options" id="chatOptions">
            <button class="faq-btn" data-faq="materials"><?php _e('Materials', 'spero'); ?></button>
            <button class="faq-btn" data-faq="pricing"><?php _e('Pricing Range', 'spero'); ?></button>
            <button class="faq-btn" data-faq="customization"><?php _e('Customization', 'spero'); ?></button>
            <button class="faq-btn" data-faq="delivery"><?php _e('Delivery Time', 'spero'); ?></button>
            <button class="faq-btn" data-faq="maintenance"><?php _e('Maintenance', 'spero'); ?></button>
        </div>
    </div>
</div>

<script>
// Collection Switcher Tab Script
document.addEventListener('DOMContentLoaded', function() {
    const toggles = document.querySelectorAll('.collection-toggle');
    const sections = document.querySelectorAll('.collection-section');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            toggles.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const targetId = this.getAttribute('data-target');
            sections.forEach(sec => {
                if (sec.id === targetId) {
                    sec.style.display = 'block';
                    sec.classList.add('active-collection');
                } else {
                    sec.style.display = 'none';
                    sec.classList.remove('active-collection');
                }
            });
        });
    });
});
</script>

<?php get_footer(); ?>
