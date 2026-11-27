<?php
/**
 * Spero Furniture - Custom Post Types & Taxonomies
 *
 * Registers:
 * - 'spero_product' Custom Post Type for Furniture Items
 * - 'spero_collection' Custom Taxonomy for Collections (ALaG, Reminiscence, etc.)
 * - Meta boxes for Tagline, Materials, Specifications, and Additional Gallery Images
 */

if (!defined('ABSPATH')) {
    exit;
}

function spero_register_post_types() {

    // 1. Taxonomy: Collections
    $tax_labels = array(
        'name'              => _x('Collections', 'taxonomy general name', 'spero'),
        'singular_name'     => _x('Collection', 'taxonomy singular name', 'spero'),
        'search_items'      => __('Search Collections', 'spero'),
        'all_items'         => __('All Collections', 'spero'),
        'parent_item'       => __('Parent Collection', 'spero'),
        'parent_item_colon' => __('Parent Collection:', 'spero'),
        'edit_item'         => __('Edit Collection', 'spero'),
        'update_item'       => __('Update Collection', 'spero'),
        'add_new_item'      => __('Add New Collection', 'spero'),
        'new_item_name'     => __('New Collection Name', 'spero'),
        'menu_name'         => __('Collections', 'spero'),
    );

    $tax_args = array(
        'hierarchical'      => true,
        'labels'            => $tax_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'collection-category'),
        'show_in_rest'      => true,
    );

    register_taxonomy('spero_collection', array('spero_product'), $tax_args);

    // 2. Post Type: Furniture Products
    $labels = array(
        'name'               => _x('Furniture Products', 'post type general name', 'spero'),
        'singular_name'      => _x('Product', 'post type singular name', 'spero'),
        'menu_name'          => _x('Furniture Pieces', 'admin menu', 'spero'),
        'name_admin_bar'     => _x('Product', 'add new on admin bar', 'spero'),
        'add_new'            => _x('Add New Piece', 'product', 'spero'),
        'add_new_item'       => __('Add New Furniture Piece', 'spero'),
        'new_item'           => __('New Furniture Piece', 'spero'),
        'edit_item'          => __('Edit Furniture Piece', 'spero'),
        'view_item'          => __('View Furniture Piece', 'spero'),
        'all_items'          => __('All Furniture Pieces', 'spero'),
        'search_items'       => __('Search Pieces', 'spero'),
        'parent_item_colon'  => __('Parent Pieces:', 'spero'),
        'not_found'          => __('No furniture pieces found.', 'spero'),
        'not_found_in_trash' => __('No furniture pieces found in Trash.', 'spero')
    );

    $args = array(
        'labels'             => $labels,
        'description'        => __('Spero Furniture individual pieces and creations.', 'spero'),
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
        'show_in_rest'       => true,
    );

    register_post_type('spero_product', $args);
}
add_action('init', 'spero_register_post_types');


/**
 * Meta Box for Furniture Details
 */
function spero_add_product_meta_box() {
    add_meta_box(
        'spero_product_details',
        __('Furniture Specifications & Details', 'spero'),
        'spero_render_product_meta_box',
        'spero_product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'spero_add_product_meta_box');

function spero_render_product_meta_box($post) {
    wp_nonce_field('spero_save_product_meta', 'spero_product_meta_nonce');

    $tagline       = get_post_meta($post->ID, '_spero_tagline', true);
    $materials     = get_post_meta($post->ID, '_spero_materials', true);
    $inspiration   = get_post_meta($post->ID, '_spero_inspiration', true);
    $gallery_1     = get_post_meta($post->ID, '_spero_gallery_1', true);
    $gallery_2     = get_post_meta($post->ID, '_spero_gallery_2', true);
    $inquiry_text  = get_post_meta($post->ID, '_spero_inquiry_text', true);
    ?>
    <table class="form-table" style="width: 100%;">
        <tr>
            <th scope="row"><label for="spero_tagline"><?php _e('Tagline / Short Subtitle', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_tagline" name="spero_tagline" value="<?php echo esc_attr($tagline); ?>" class="large-text" placeholder="e.g. These side tables blend traditional craftsmanship with modern design.">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="spero_materials"><?php _e('Materials & Finishes', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_materials" name="spero_materials" value="<?php echo esc_attr($materials); ?>" class="large-text" placeholder="e.g. Solid Wood and Textured Aluminium">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="spero_inspiration"><?php _e('Design Story / Inspiration', 'spero'); ?></label></th>
            <td>
                <textarea id="spero_inspiration" name="spero_inspiration" rows="3" class="large-text" placeholder="e.g. A tribute to the interplay between traditional craftsmanship and modern minimalist geometry."><?php echo esc_textarea($inspiration); ?></textarea>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="spero_gallery_1"><?php _e('Gallery Image 1 URL', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_gallery_1" name="spero_gallery_1" value="<?php echo esc_attr($gallery_1); ?>" class="regular-text" placeholder="URL or relative path to secondary photo">
                <p class="description"><?php _e('Main image is set via "Featured image" on the right sidebar.', 'spero'); ?></p>
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="spero_gallery_2"><?php _e('Gallery Image 2 URL', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_gallery_2" name="spero_gallery_2" value="<?php echo esc_attr($gallery_2); ?>" class="regular-text" placeholder="URL or relative path to detail angle photo">
            </td>
        </tr>
        <tr>
            <th scope="row"><label for="spero_inquiry_text"><?php _e('Custom WhatsApp Inquiry Message', 'spero'); ?></label></th>
            <td>
                <input type="text" id="spero_inquiry_text" name="spero_inquiry_text" value="<?php echo esc_attr($inquiry_text); ?>" class="large-text" placeholder="e.g. Hello Spero Furniture, I would like to inquire about the Matka Side Table.">
            </td>
        </tr>
    </table>
    <?php
}

function spero_save_product_meta($post_id) {
    if (!isset($_POST['spero_product_meta_nonce']) || !wp_verify_nonce($_POST['spero_product_meta_nonce'], 'spero_save_product_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array(
        'spero_tagline'      => 'sanitize_text_field',
        'spero_materials'    => 'sanitize_text_field',
        'spero_inspiration'  => 'sanitize_textarea_field',
        'spero_gallery_1'    => 'esc_url_raw',
        'spero_gallery_2'    => 'esc_url_raw',
        'spero_inquiry_text' => 'sanitize_text_field',
    );

    foreach ($fields as $key => $sanitize) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, '_' . $key, call_user_func($sanitize, $_POST[$key]));
        }
    }
}
add_action('save_post_spero_product', 'spero_save_product_meta');
