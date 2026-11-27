<?php
/**
 * Spero Furniture - Automated Product & Collection Migration / Seeder
 *
 * Ensures that all 16 existing Spero pieces and collections are automatically
 * seeded into the WordPress database as editable 'spero_product' posts with
 * materials, descriptions, and galleries, so the client never starts from a blank slate.
 */

if (!defined('ABSPATH')) {
    exit;
}

function spero_seed_initial_data() {
    // Only run if admin and not already seeded
    if (get_option('spero_products_seeded_v1')) {
        return;
    }

    // 1. Ensure Collections Exist
    $collections = array(
        'alag' => array(
            'name'        => 'ALaG',
            'description' => 'Of ALloys and Grains — Harmony between wood grains and metal alloys.',
            'slug'        => 'alag',
        ),
        'reminiscence' => array(
            'name'        => 'Reminiscence',
            'description' => 'Reminiscence Collection — Celebrating memory, heritage craft and organic curves.',
            'slug'        => 'reminiscence',
        ),
    );

    $term_ids = array();
    foreach ($collections as $key => $cdata) {
        $term = term_exists($cdata['slug'], 'spero_collection');
        if (!$term) {
            $inserted = wp_insert_term($cdata['name'], 'spero_collection', array(
                'description' => $cdata['description'],
                'slug'        => $cdata['slug'],
            ));
            if (!is_wp_error($inserted)) {
                $term_ids[$key] = $inserted['term_id'];
            }
        } else {
            $term_ids[$key] = is_array($term) ? $term['term_id'] : $term;
        }
    }

    // 2. Initial Products Data Catalog
    $seed_products = array(
        // ALaG
        array(
            'slug'        => 'matka-side-table',
            'title'       => 'Matka side table',
            'collection'  => 'alag',
            'tagline'     => 'These side tables blend traditional craftsmanship with modern design.',
            'description' => "These side tables blend traditional craftsmanship with modern design. The base, sculpted from a single block of wood using lathe techniques, features an onion-like shape inspired by domed finials in Islamic, Buddhist, and Indian architecture, symbolizing harmony and grandeur. The natural circular wood grains enhance the flowing design, showcasing the material's raw beauty.\n\nA textured aluminium plate with a creased fabric pattern forms the top, adding a soft, contemporary touch that contrasts the organic warmth of the wood. This combination of elements strikes a balance between tradition and modernity, creating functional yet artistic furniture pieces.",
            'materials'   => 'Solid Wood and Textured Aluminium',
            'gallery_1'   => 'assets/alag/matka-side-table-2.jpg',
            'gallery_2'   => 'assets/alag/matka-side-table-3.jpg',
        ),
        array(
            'slug'        => 'bow-console',
            'title'       => 'Bow console',
            'collection'  => 'alag',
            'tagline'     => 'Bathed in ambient light, the teakwood console showcases elegance and craftsmanship.',
            'description' => "Bathed in ambient light, the teakwood console showcases elegance and craftsmanship. Its sleek design is enhanced by a delicate aluminium inlay on the shaded teakwood top, adding texture and visual appeal. Supported by ribbon-like teakwood legs, it exudes modern sophistication with a touch of charm.",
            'materials'   => 'Teakwood and Aluminium',
            'gallery_1'   => 'assets/alag/bow-console-2.JPG',
            'gallery_2'   => 'assets/alag/bow-console-3.JPG',
        ),
        array(
            'slug'        => 'plugin-console',
            'title'       => 'Plug-in console',
            'collection'  => 'alag',
            'tagline'     => 'This playful yet functional design makes the table a true conversation starter.',
            'description' => "Crafted with precision, the Plug-in Console Table combines sleek designer aluminium casting with tapered solid wood, creating a striking visual contrast while ensuring durability and stability. The design takes inspiration from the simple yet ingenious practice of folding paper to stabilize wobbling tables, transforming a practical solution into a bold and artistic concept.\n\nThis playful yet functional design makes the table a true conversation starter, seamlessly blending practicality with aesthetics. With its unique construction and modern silhouette, the Plug-In Console Table redefines contemporary furniture, making it a stylish and versatile addition to any living space.",
            'materials'   => 'Designer Aluminium Casting and Solid Wood',
            'gallery_1'   => 'assets/alag/plugin-console-2.JPG',
            'gallery_2'   => 'assets/alag/plugin-console-3.jpg',
        ),
        array(
            'slug'        => 'research-table',
            'title'       => 'Research Table',
            'collection'  => 'alag',
            'tagline'     => 'A stylish blend of functionality and design.',
            'description' => "The Curved Aluminium and indigo-polished teak wood study table is a stylish blend of functionality and design. Inspired by childhood study experiences, its slanted top offers ergonomic ease for referencing books, while a lower shelf ensures a tidy workspace.\n\nCrafted with precision, the table features a curved aluminium sheet for an industrial touch, topped with a luxurious Indigo Polished Teak Wood surface. A functional gap between the two materials provides storage for essentials. Minimalist round wooden legs with aluminium accents complete this elegant, contemporary piece.",
            'materials'   => 'Curved Aluminium and Indigo Polished Teak Wood',
            'gallery_1'   => 'assets/alag/research-table-2.JPG',
            'gallery_2'   => 'assets/alag/research-table-3.jpg',
        ),
        array(
            'slug'        => 'blue-bench',
            'title'       => 'Blue Bench',
            'collection'  => 'alag',
            'tagline'     => 'A versatile and lightweight bench designed for changing décor layouts.',
            'description' => "Crafted with clean lines and a contemporary silhouette, the Blue Bench is designed with removable legs for easy relocation. Built from lightweight, sturdy teakwood and hand-finished with natural indigo stain that deepens with age.",
            'materials'   => 'Natural Indigo Stained Teakwood & Cast Aluminium Brackets',
            'gallery_1'   => 'assets/alag/blue-bench-2.JPG',
            'gallery_2'   => 'assets/alag/blue-bench-3.jpg',
        ),
        array(
            'slug'        => 'bench-silver-lining',
            'title'       => 'Bench with a Silver Lining',
            'collection'  => 'alag',
            'tagline'     => 'A bench where the legs pierce through the seat, locking into place like a quiet act of defiance.',
            'description' => "A sculptural statement bench where cast aluminum legs pierce seamlessly through solid plantation teakwood, showcasing joinery as the centerpiece of art.",
            'materials'   => 'Plantation Teakwood & Polished Cast Aluminium',
            'gallery_1'   => 'assets/alag/bench-silver-lining-2.jpg',
            'gallery_2'   => 'assets/alag/bench-silver-lining-3.jpg',
        ),
        array(
            'slug'        => 'alux-chair',
            'title'       => 'Alux Chair',
            'collection'  => 'alag',
            'tagline'     => 'Ergonomic comfort paired with sculptural metal curvature.',
            'description' => "The Alux Chair explores organic curvature formed from aerospace-grade hand-beaten aluminum and solid steam-bent ash wood.",
            'materials'   => 'Steam-Bent Ash Wood & Hand-Beaten Aluminum',
            'gallery_1'   => 'assets/alag/alux-chair-2.jpg',
            'gallery_2'   => 'assets/alag/alux-chair-3.jpg',
        ),

        // Reminiscence
        array(
            'slug'        => 'the-ordeal-credenza',
            'title'       => 'The Ordeal Credenza',
            'collection'  => 'reminiscence',
            'tagline'     => 'A monumental storage piece embodying timeless architectural proportion.',
            'description' => "Handcrafted credenza celebrating heritage carving, fluted wood profiles, and brass accents.",
            'materials'   => 'Solid Indian Teak, Brass Hardware, Natural Wax Polish',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-revolution',
            'title'       => 'The Revolution',
            'collection'  => 'reminiscence',
            'tagline'     => 'Sculptural seating defined by sweeping circular geometries.',
            'description' => "A revolving statement armchair inspired by traditional craft spinning wheels and kinetic sculptures.",
            'materials'   => 'Hand-Turned Sheesham Wood & Bouclé Fabric',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-glory',
            'title'       => 'The Glory',
            'collection'  => 'reminiscence',
            'tagline'     => 'A celebration of grain, presence, and artisanal authenticity.',
            'description' => "An imposing dining or boardroom centerpiece sculpted from solid river-reclaimed timber.",
            'materials'   => 'Live Edge River Timber & Patinated Steel',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-solace',
            'title'       => 'The Solace',
            'collection'  => 'reminiscence',
            'tagline'     => 'A refined blend of elegance and practicality.',
            'description' => "A quiet lounge sanctuary engineered with ergonomic curves that gently support mindful contemplation.",
            'materials'   => 'Natural Cane Weave & Smoked Oak',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-linear-credenza',
            'title'       => 'The Linear Credenza',
            'collection'  => 'reminiscence',
            'tagline'     => 'Celebrates the quiet beauty of natural material and simple design.',
            'description' => "Clean horizontal fluting and hidden push-to-open mechanics bring serene minimalism to modern interiors.",
            'materials'   => 'Fluted Rosewood & Matte Brass Feet',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-gleam',
            'title'       => 'The Gleam',
            'collection'  => 'reminiscence',
            'tagline'     => 'A refined balance of form and function.',
            'description' => "Occasional coffee table combining hand-hammered brass tray top with dark walnut legs.",
            'materials'   => 'Hand-Hammered Brass & Dark Walnut',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-logo-chair',
            'title'       => 'The Logo Chair',
            'collection'  => 'reminiscence',
            'tagline'     => 'A graceful expression of comfort and craftsmanship.',
            'description' => "The signature silhouette of Spero Furniture, immortalized in balanced curves and bespoke upholstery.",
            'materials'   => 'Steam-Bent Teak & Custom Loom Linen',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'cane-conifer-cabinet',
            'title'       => 'The Cane & Conifer Cabinet',
            'collection'  => 'reminiscence',
            'tagline'     => 'A Dialogue of Texture.',
            'description' => "An intricate cabinet marrying indigenous cane mesh weaving with alpine pine structural framing.",
            'materials'   => 'Fine Cane Weave, Pine & Brushed Brass Handles',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
        array(
            'slug'        => 'the-weavers-crest',
            'title'       => 'The Weaver’s Crest',
            'collection'  => 'reminiscence',
            'tagline'     => 'Artistry in the Details.',
            'description' => "Tribute to India’s master handloom weavers, interpreting tactile textile patterns into solid architectural wood carvings.",
            'materials'   => 'Hand-Carved Mahogany & Natural Matte Lacquer',
            'gallery_1'   => '',
            'gallery_2'   => '',
        ),
    );

    foreach ($seed_products as $p) {
        $existing = get_page_by_path($p['slug'], OBJECT, 'spero_product');
        if (!$existing) {
            $post_id = wp_insert_post(array(
                'post_title'   => $p['title'],
                'post_name'    => $p['slug'],
                'post_content' => $p['description'],
                'post_excerpt' => $p['tagline'],
                'post_status'  => 'publish',
                'post_type'    => 'spero_product',
            ));

            if ($post_id && !is_wp_error($post_id)) {
                update_post_meta($post_id, '_spero_tagline', $p['tagline']);
                update_post_meta($post_id, '_spero_materials', $p['materials']);
                update_post_meta($post_id, '_spero_gallery_1', $p['gallery_1']);
                update_post_meta($post_id, '_spero_gallery_2', $p['gallery_2']);

                if (isset($term_ids[$p['collection']])) {
                    wp_set_object_terms($post_id, (int)$term_ids[$p['collection']], 'spero_collection');
                }
            }
        }
    }

    update_option('spero_products_seeded_v1', 1);
}
add_action('admin_init', 'spero_seed_initial_data');

/**
 * Add Admin Notice informing the client that products are ready to edit!
 */
function spero_admin_seed_notice() {
    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'spero_product') {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong><?php _e('Spero Furniture Catalog Ready!', 'spero'); ?></strong> <?php _e('You can edit, add, or delete any piece below. All changes will instantly update on your live collections and product detail pages.', 'spero'); ?></p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'spero_admin_seed_notice');
