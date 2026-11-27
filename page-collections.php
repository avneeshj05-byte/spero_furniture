<?php
/**
 * Template Name: Collections Page
 * Spero Furniture - Collections Directory Template
 */

get_header();

$terms = get_terms(array(
    'taxonomy'   => 'spero_collection',
    'hide_empty' => false,
));
?>

<div class="page-spacer"></div>

<main class="collections-main container">
    <header class="section-header fade-up">
        <h1><?php the_title(); ?></h1>
        <p><?php _e('Curated to elevate modern living spaces.', 'spero'); ?></p>
    </header>

    <div class="collections-grid">
        <?php
        if (!empty($terms) && !is_wp_error($terms)) :
            $delay = 0.1;
            foreach ($terms as $term) :
                $slug = $term->slug;
                $name = $term->name;
                $desc = !empty($term->description) ? $term->description : __('Contemporary architectural collection', 'spero');

                $img_url = get_template_directory_uri() . '/assets/alaghm.jpg';
                if ($slug === 'reminiscence') {
                    $img_url = get_template_directory_uri() . '/assets/rshoome.JPG';
                }
                ?>
                <a href="<?php echo esc_url(home_url('/collection-detail/?collection=' . $slug)); ?>" class="collection-card fade-up" style="transition-delay: <?php echo esc_attr($delay); ?>s">
                    <div class="card-image">
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($name); ?>">
                        <div class="card-overlay">
                            <span class="view-text"><?php _e('View Collection', 'spero'); ?></span>
                        </div>
                    </div>
                    <div class="card-content">
                        <h3><?php echo esc_html($name); ?></h3>
                        <p><?php echo esc_html($desc); ?></p>
                    </div>
                </a>
                <?php
                $delay += 0.1;
            endforeach;
        else :
            // Fallback default cards
            ?>
            <a href="<?php echo esc_url(home_url('/collection-detail/?collection=alag')); ?>" class="collection-card fade-up" style="transition-delay: 0.1s">
                <div class="card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/alaghm.jpg" alt="ALaG">
                    <div class="card-overlay">
                        <span class="view-text"><?php _e('View Collection', 'spero'); ?></span>
                    </div>
                </div>
                <div class="card-content">
                    <h3>ALaG</h3>
                    <p>Of ALloys and Grains</p>
                </div>
            </a>

            <a href="<?php echo esc_url(home_url('/collection-detail/?collection=reminiscence')); ?>" class="collection-card fade-up" style="transition-delay: 0.2s">
                <div class="card-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/rshoome.JPG" alt="Reminiscence">
                    <div class="card-overlay">
                        <span class="view-text"><?php _e('View Collection', 'spero'); ?></span>
                    </div>
                </div>
                <div class="card-content">
                    <h3>Reminiscence</h3>
                    <p>Celebrating memory, heritage craft and organic curves</p>
                </div>
            </a>
            <?php
        endif;
        ?>
    </div>

    <?php
    while (have_posts()) : the_post();
        if (trim(get_the_content()) !== '') : ?>
            <div class="collections-editor-content" style="padding-top: 3rem;">
                <?php the_content(); ?>
            </div>
        <?php endif;
    endwhile;
    ?>
</main>

<?php get_footer(); ?>
