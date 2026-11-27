<?php
/**
 * Spero Furniture Theme Functions & Customizer
 */

function spero_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('woocommerce');
    
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'spero'),
    ));
}
add_action('after_setup_theme', 'spero_theme_setup');

/**
 * Enqueue scripts and styles
 */
function spero_enqueue_assets() {
    $theme_version = '1.2';
    $theme_uri     = get_template_directory_uri();

    // Fonts: Playfair Display & Inter
    wp_enqueue_style(
        'spero-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap',
        array(),
        null
    );

    // Global Core CSS (includes navigation, typography, animations, footer, shows banner, and shop styles)
    wp_enqueue_style('spero-style', $theme_uri . '/css/styles.css', array('spero-fonts'), $theme_version);

    // Page-specific CSS
    if (is_front_page()) {
        wp_enqueue_style('spero-home', $theme_uri . '/css/home.css', array('spero-style'), $theme_version);
    } elseif (is_page('collections') || is_page_template('page-collections.php')) {
        wp_enqueue_style('spero-collections', $theme_uri . '/css/collections.css', array('spero-style'), $theme_version);
    } elseif (is_page('collection-detail') || is_page_template('page-collection-detail.php')) {
        wp_enqueue_style('spero-detail', $theme_uri . '/css/detail.css', array('spero-style'), $theme_version);
        wp_enqueue_style('spero-chatbot', $theme_uri . '/css/chatbot.css', array('spero-style'), $theme_version);
    } elseif (is_page('shop') || is_page('shop-us') || is_page_template('page-shop.php') || is_page_template('page-shop-us.php')) {
        wp_enqueue_style('spero-shop', $theme_uri . '/css/shop.css', array('spero-style'), $theme_version);
    } elseif (is_page('contact') || is_page_template('page-contact.php')) {
        wp_enqueue_style('spero-contact', $theme_uri . '/css/contact.css', array('spero-style'), $theme_version);
    } elseif (is_page('about') || is_page_template('page-about.php')) {
        wp_enqueue_style('spero-about', $theme_uri . '/css/about.css', array('spero-style'), $theme_version);
    } elseif (is_page('product') || is_page('products') || is_page_template('page-product.php') || is_singular('spero_product')) {
        wp_enqueue_style('spero-product', $theme_uri . '/css/product.css', array('spero-style'), $theme_version);
        wp_enqueue_style('spero-chatbot', $theme_uri . '/css/chatbot.css', array('spero-style'), $theme_version);
    }

    // Core Theme JS
    wp_enqueue_script('spero-script', $theme_uri . '/js/script.js', array(), $theme_version, true);
}
add_action('wp_enqueue_scripts', 'spero_enqueue_assets');

/**
 * Register Custom Post Type: Furniture Pieces (Products)
 * This allows the client to add new products from WP-Admin easily!
 */
function spero_register_custom_post_types() {
    $labels = array(
        'name'               => __('Furniture Pieces', 'spero'),
        'singular_name'      => __('Furniture Piece', 'spero'),
        'menu_name'          => __('Furniture / Products', 'spero'),
        'name_admin_bar'     => __('Furniture Piece', 'spero'),
        'add_new'            => __('Add New Piece', 'spero'),
        'add_new_item'       => __('Add New Furniture Piece', 'spero'),
        'new_item'           => __('New Furniture Piece', 'spero'),
        'edit_item'          => __('Edit Furniture Piece', 'spero'),
        'view_item'          => __('View Furniture Piece', 'spero'),
        'all_items'          => __('All Furniture Pieces', 'spero'),
        'search_items'       => __('Search Furniture', 'spero'),
        'not_found'          => __('No furniture pieces found.', 'spero'),
        'not_found_in_trash' => __('No furniture pieces found in Trash.', 'spero')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'furniture'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-art',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true
    );

    register_post_type('spero_product', $args);

    // Register Collection Taxonomy (ALaG, Reminiscence, etc.)
    $tax_labels = array(
        'name'              => __('Collections', 'spero'),
        'singular_name'     => __('Collection', 'spero'),
        'search_items'      => __('Search Collections', 'spero'),
        'all_items'         => __('All Collections', 'spero'),
        'edit_item'         => __('Edit Collection', 'spero'),
        'update_item'       => __('Update Collection', 'spero'),
        'add_new_item'      => __('Add New Collection', 'spero'),
        'new_item_name'     => __('New Collection Name', 'spero'),
        'menu_name'         => __('Collections', 'spero'),
    );

    register_taxonomy('spero_collection', array('spero_product'), array(
        'hierarchical'      => true,
        'labels'            => $tax_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'furniture-collection'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'spero_register_custom_post_types');

/**
 * Custom Meta Boxes for Furniture Pieces
 */
function spero_add_product_metaboxes() {
    add_meta_box(
        'spero_product_details',
        __('Furniture Specifications & Gallery', 'spero'),
        'spero_product_details_callback',
        'spero_product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'spero_add_product_metaboxes');

function spero_product_details_callback($post) {
    wp_nonce_field('spero_save_product_details', 'spero_product_nonce');
    $tagline     = get_post_meta($post->ID, '_spero_tagline', true);
    $materials   = get_post_meta($post->ID, '_spero_materials', true);
    $inspiration = get_post_meta($post->ID, '_spero_inspiration', true);
    $gallery_1   = get_post_meta($post->ID, '_spero_gallery_1', true);
    $gallery_2   = get_post_meta($post->ID, '_spero_gallery_2', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="spero_tagline"><?php _e('Short Tagline', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_tagline" name="spero_tagline" value="<?php echo esc_attr($tagline); ?>" class="large-text" placeholder="e.g. These side tables blend traditional craftsmanship with modern design.">
            </td>
        </tr>
        <tr>
            <th><label for="spero_materials"><?php _e('Materials & Finishes', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_materials" name="spero_materials" value="<?php echo esc_attr($materials); ?>" class="large-text" placeholder="e.g. Solid Wood and Textured Aluminium">
            </td>
        </tr>
        <tr>
            <th><label for="spero_inspiration"><?php _e('Design Inspiration (Optional)', 'spero'); ?></label></th>
            <td>
                <textarea id="spero_inspiration" name="spero_inspiration" rows="3" class="large-text" placeholder="A tribute to the interplay between traditional craftsmanship and modern minimalist geometry."><?php echo esc_textarea($inspiration); ?></textarea>
            </td>
        </tr>
        <tr>
            <th><label for="spero_gallery_1"><?php _e('Gallery Image 1 URL / Path', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_gallery_1" name="spero_gallery_1" value="<?php echo esc_attr($gallery_1); ?>" class="large-text" placeholder="Full image URL from Media Library or relative path">
            </td>
        </tr>
        <tr>
            <th><label for="spero_gallery_2"><?php _e('Gallery Image 2 URL / Path', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_gallery_2" name="spero_gallery_2" value="<?php echo esc_attr($gallery_2); ?>" class="large-text" placeholder="Full image URL from Media Library or relative path">
            </td>
        </tr>
    </table>
    <?php
}

function spero_save_product_details($post_id) {
    if (!isset($_POST['spero_product_nonce']) || !wp_verify_nonce($_POST['spero_product_nonce'], 'spero_save_product_details')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array('spero_tagline', 'spero_materials', 'spero_inspiration', 'spero_gallery_1', 'spero_gallery_2');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post_spero_product', 'spero_save_product_details');

/**
 * WordPress Customizer Settings
 * Allows the client to customize all site copy, contact links, and footer from Appearance > Customize
 */
function spero_customize_register($wp_customize) {
    // Panel: Spero Theme Settings
    $wp_customize->add_panel('spero_theme_panel', array(
        'title'       => __('Spero Customizer', 'spero'),
        'description' => __('Customize Spero Furniture homepage, contact details, footer, and brand settings.', 'spero'),
        'priority'    => 20,
    ));

    // Section 1: Hero & Intro
    $wp_customize->add_section('spero_hero_section', array(
        'title'    => __('Homepage Hero & Intro', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 10,
    ));

    $wp_customize->add_setting('spero_intro_text', array('default' => 'Spero Furniture', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_intro_text', array('label' => __('Intro Screen Logo / Text', 'spero'), 'section' => 'spero_hero_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_hero_title', array('default' => 'Spero Furniture', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_hero_title', array('label' => __('Hero Title', 'spero'), 'section' => 'spero_hero_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_hero_subtitle', array('default' => 'bespoke furniture for mindful living.', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_hero_subtitle', array('label' => __('Hero Subtitle', 'spero'), 'section' => 'spero_hero_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_hero_cta_text', array('default' => 'Discover', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_hero_cta_text', array('label' => __('Hero Scroll Prompt Text', 'spero'), 'section' => 'spero_hero_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_philosophy_text', array(
        'default'           => 'Functional art where Indian craft rises in a bold contemporary voice, and materials reveal themselves in their most raw, unapologetic form..',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_philosophy_text', array('label' => __('Homepage Philosophy Statement', 'spero'), 'section' => 'spero_hero_section', 'type' => 'textarea'));

    // Section 2: Contact & Socials
    $wp_customize->add_section('spero_contact_section', array(
        'title'    => __('Contact & Social Links', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 20,
    ));

    $wp_customize->add_setting('spero_whatsapp_number', array('default' => '918806108941', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_whatsapp_number', array('label' => __('WhatsApp Number (with country code, no +)', 'spero'), 'section' => 'spero_contact_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_contact_email', array('default' => 'info@speroprojectindia.com', 'sanitize_callback' => 'sanitize_email'));
    $wp_customize->add_control('spero_contact_email', array('label' => __('Contact Email', 'spero'), 'section' => 'spero_contact_section', 'type' => 'email'));

    $wp_customize->add_setting('spero_instagram_url', array('default' => 'https://instagram.com/sperofurniture', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('spero_instagram_url', array('label' => __('Instagram Profile URL', 'spero'), 'section' => 'spero_contact_section', 'type' => 'url'));

    $wp_customize->add_setting('spero_linkedin_url', array('default' => 'https://www.linkedin.com/', 'sanitize_callback' => 'esc_url_raw'));
    $wp_customize->add_control('spero_linkedin_url', array('label' => __('LinkedIn Profile URL', 'spero'), 'section' => 'spero_contact_section', 'type' => 'url'));

    // Section 3: Footer & Shows Banner
    $wp_customize->add_section('spero_footer_section', array(
        'title'    => __('Footer & Shows Banner', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 30,
    ));

    $wp_customize->add_setting('spero_footer_brand_title', array('default' => 'Spero Furniture', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_footer_brand_title', array('label' => __('Footer Brand Name', 'spero'), 'section' => 'spero_footer_section', 'type' => 'text'));

    $wp_customize->add_setting('spero_footer_desc', array(
        'default'           => 'Handcrafted contemporary furniture that celebrates material, craftsmanship and timeless design.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_footer_desc', array('label' => __('Footer Description', 'spero'), 'section' => 'spero_footer_section', 'type' => 'textarea'));

    $wp_customize->add_setting('spero_footer_copyright', array('default' => 'Spero Furniture. All Rights Reserved.', 'sanitize_callback' => 'sanitize_text_field'));
    $wp_customize->add_control('spero_footer_copyright', array('label' => __('Footer Copyright Line', 'spero'), 'section' => 'spero_footer_section', 'type' => 'text'));
}
add_action('customize_register', 'spero_customize_register');

function spero_get_theme_mod($name, $default = '') {
    return get_theme_mod($name, $default);
}
