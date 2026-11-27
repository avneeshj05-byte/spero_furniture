<?php
/**
 * Spero Furniture - Theme Customizer
 *
 * Provides extensive live-editable settings for the client in WP-Admin -> Appearance -> Customize.
 */

if (!defined('ABSPATH')) {
    exit;
}

function spero_customize_register($wp_customize) {

    // Main Panel: Spero Theme Settings
    $wp_customize->add_panel('spero_theme_panel', array(
        'title'       => __('Spero Furniture Settings', 'spero'),
        'description' => __('Customize branding, hero video, texts, about page, retail partners, contact details, and footer.', 'spero'),
        'priority'    => 20,
    ));

    // =========================================================================
    // SECTION 1: Header & Intro Screen
    // =========================================================================
    $wp_customize->add_section('spero_header_section', array(
        'title'    => __('Header & Intro Screen', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 10,
    ));

    // Brand Name Fallback
    $wp_customize->add_setting('spero_brand_name', array(
        'default'           => 'Spero Furniture',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_brand_name', array(
        'label'    => __('Brand Text / Logo Fallback', 'spero'),
        'section'  => 'spero_header_section',
        'type'     => 'text',
    ));

    // Intro Screen Enable/Disable
    $wp_customize->add_setting('spero_enable_intro', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('spero_enable_intro', array(
        'label'    => __('Enable Intro Splash Animation', 'spero'),
        'section'  => 'spero_header_section',
        'type'     => 'checkbox',
    ));

    // Intro Screen Text
    $wp_customize->add_setting('spero_intro_text', array(
        'default'           => 'Spero Furniture',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_intro_text', array(
        'label'    => __('Intro Screen Text', 'spero'),
        'section'  => 'spero_header_section',
        'type'     => 'text',
    ));


    // =========================================================================
    // SECTION 2: Front Page Hero
    // =========================================================================
    $wp_customize->add_section('spero_hero_section', array(
        'title'    => __('Front Page - Hero Section', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 20,
    ));

    // Hero Video (MP4)
    $wp_customize->add_setting('spero_hero_video', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Upload_Control($wp_customize, 'spero_hero_video', array(
        'label'       => __('Hero Background Video (MP4)', 'spero'),
        'description' => __('Upload an MP4 video or leave blank to use the default theme hero video.', 'spero'),
        'section'     => 'spero_hero_section',
    )));

    // Hero Fallback Image
    $wp_customize->add_setting('spero_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'spero_hero_image', array(
        'label'       => __('Hero Poster / Fallback Image', 'spero'),
        'description' => __('Displayed while video is loading or on mobile devices if video playback is restricted.', 'spero'),
        'section'     => 'spero_hero_section',
    )));

    // Hero Title
    $wp_customize->add_setting('spero_hero_title', array(
        'default'           => 'Spero Furniture',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_hero_title', array(
        'label'    => __('Hero Heading', 'spero'),
        'section'  => 'spero_hero_section',
        'type'     => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('spero_hero_subtitle', array(
        'default'           => 'bespoke furniture for mindful living.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_hero_subtitle', array(
        'label'    => __('Hero Subtitle', 'spero'),
        'section'  => 'spero_hero_section',
        'type'     => 'text',
    ));

    // Hero CTA Prompt Text
    $wp_customize->add_setting('spero_hero_cta_text', array(
        'default'           => 'Discover',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_hero_cta_text', array(
        'label'    => __('Hero Scroll Prompt Text', 'spero'),
        'section'  => 'spero_hero_section',
        'type'     => 'text',
    ));


    // =========================================================================
    // SECTION 3: Front Page Philosophy / Intro
    // =========================================================================
    $wp_customize->add_section('spero_intro_section', array(
        'title'    => __('Front Page - Philosophy Section', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 30,
    ));

    // Philosophy Headline
    $wp_customize->add_setting('spero_philosophy_text', array(
        'default'           => 'Functional art where Indian craft rises in a bold contemporary voice, and materials reveal themselves in their most raw, unapologetic form.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_philosophy_text', array(
        'label'    => __('Philosophy Statement / Headline', 'spero'),
        'section'  => 'spero_intro_section',
        'type'     => 'textarea',
    ));

    // Philosophy Button Text
    $wp_customize->add_setting('spero_philosophy_btn_text', array(
        'default'           => 'Our Philosophy',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_philosophy_btn_text', array(
        'label'    => __('Button Text', 'spero'),
        'section'  => 'spero_intro_section',
        'type'     => 'text',
    ));

    // Philosophy Button URL
    $wp_customize->add_setting('spero_philosophy_btn_url', array(
        'default'           => '/about',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spero_philosophy_btn_url', array(
        'label'    => __('Button URL / Link', 'spero'),
        'section'  => 'spero_intro_section',
        'type'     => 'text',
    ));


    // =========================================================================
    // SECTION 4: About Us Page Settings
    // =========================================================================
    $wp_customize->add_section('spero_about_section', array(
        'title'    => __('About Us Page Settings', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 40,
    ));

    // About Left Video / Media
    $wp_customize->add_setting('spero_about_video', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Upload_Control($wp_customize, 'spero_about_video', array(
        'label'       => __('About Left Split Video (MP4)', 'spero'),
        'description' => __('Upload an MP4 video or leave blank for default theme video.', 'spero'),
        'section'     => 'spero_about_section',
    )));

    // About Headline
    $wp_customize->add_setting('spero_about_headline', array(
        'default'           => 'About Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_about_headline', array(
        'label'    => __('About Headline', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    // About Paragraph 1
    $wp_customize->add_setting('spero_about_p1', array(
        'default'           => 'Our furniture experiments revolve around the concept of reimagining sustainable practices of woodwork that involve age-old traditions of using natural wood, finishes, and polishes. Over six years, we’ve learned the art of designing that transforms spaces into timeless works of art, defined by organic forms that adapt effortlessly to any environment.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_about_p1', array(
        'label'    => __('About Paragraph 1', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'textarea',
    ));

    // About Paragraph 2
    $wp_customize->add_setting('spero_about_p2', array(
        'default'           => 'Our goal is to create contemporary art furniture using traditional & endangered crafts using a base such as wood and introducing our heritage to the rest of the world.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_about_p2', array(
        'label'    => __('About Paragraph 2', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'textarea',
    ));

    // Architect Photo
    $wp_customize->add_setting('spero_architect_photo', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'spero_architect_photo', array(
        'label'    => __('Architect / Founder Photo', 'spero'),
        'section'  => 'spero_about_section',
    )));

    // Architect Name
    $wp_customize->add_setting('spero_architect_name', array(
        'default'           => 'Madhuri Rao',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_architect_name', array(
        'label'    => __('Architect / Founder Name', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    // Architect Bio
    $wp_customize->add_setting('spero_architect_bio', array(
        'default'           => 'Following her heart into furniture design, architect Madhuri Rao has passionately dedicated herself to crafting tasteful pieces that blend seamlessly into their surroundings. Inspired by nostalgia, culture, and childhood memories, her creations embody sustainability and grace, promising to age beautifully while staying rooted in tradition.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_architect_bio', array(
        'label'    => __('Architect Biography', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'textarea',
    ));

    // Resource 1 PDF
    $wp_customize->add_setting('spero_doc_1_title', array(
        'default'           => 'Spero Furniture Brochure 2026',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_doc_1_title', array(
        'label'    => __('Resource 1 Title', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_doc_1_desc', array(
        'default'           => 'Our complete collection catalogue — ALaG & Reminiscence.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_doc_1_desc', array(
        'label'    => __('Resource 1 Description', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_doc_1_file', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Upload_Control($wp_customize, 'spero_doc_1_file', array(
        'label'    => __('Resource 1 PDF File', 'spero'),
        'section'  => 'spero_about_section',
    )));

    // Resource 2 PDF
    $wp_customize->add_setting('spero_doc_2_title', array(
        'default'           => 'Hospitality Proposal',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_doc_2_title', array(
        'label'    => __('Resource 2 Title', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_doc_2_desc', array(
        'default'           => 'Tailored furniture solutions for hospitality spaces & commercial interiors.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_doc_2_desc', array(
        'label'    => __('Resource 2 Description', 'spero'),
        'section'  => 'spero_about_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_doc_2_file', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Upload_Control($wp_customize, 'spero_doc_2_file', array(
        'label'    => __('Resource 2 PDF File', 'spero'),
        'section'  => 'spero_about_section',
    )));


    // =========================================================================
    // SECTION 5: Shop Us / Retail Partners
    // =========================================================================
    $wp_customize->add_section('spero_shop_section', array(
        'title'    => __('Shop Us / Retail Partners', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 50,
    ));

    // Shop Header Title & Subtitle
    $wp_customize->add_setting('spero_shop_title', array(
        'default'           => 'Shop Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_shop_title', array(
        'label'    => __('Shop Page Title', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_shop_subtitle', array(
        'default'           => 'Discover Spero Furniture pieces through our curated retail partners.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_shop_subtitle', array(
        'label'    => __('Shop Page Subtitle', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    // Partner 1: Flourish
    $wp_customize->add_setting('spero_partner_1_name', array(
        'default'           => 'Flourish',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_partner_1_name', array(
        'label'    => __('Partner 1 Name', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_1_desc', array(
        'default'           => 'Explore Spero Furniture pieces on Flourish',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_partner_1_desc', array(
        'label'    => __('Partner 1 Description', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_1_url', array(
        'default'           => 'https://flourish.shop/collections/spero-furniture',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spero_partner_1_url', array(
        'label'    => __('Partner 1 Store URL', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_1_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'spero_partner_1_image', array(
        'label'    => __('Partner 1 Cover Image', 'spero'),
        'section'  => 'spero_shop_section',
    )));

    // Partner 2: Adorno (optional second partner)
    $wp_customize->add_setting('spero_partner_2_enable', array(
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('spero_partner_2_enable', array(
        'label'    => __('Enable Partner 2 Card', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'checkbox',
    ));

    $wp_customize->add_setting('spero_partner_2_name', array(
        'default'           => 'Adorno',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_partner_2_name', array(
        'label'    => __('Partner 2 Name', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_2_desc', array(
        'default'           => 'Discover our international collections on Adorno Gallery',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_partner_2_desc', array(
        'label'    => __('Partner 2 Description', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_2_url', array(
        'default'           => 'https://adorno.design/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spero_partner_2_url', array(
        'label'    => __('Partner 2 Store URL', 'spero'),
        'section'  => 'spero_shop_section',
        'type'     => 'text',
    ));

    $wp_customize->add_setting('spero_partner_2_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'spero_partner_2_image', array(
        'label'    => __('Partner 2 Cover Image', 'spero'),
        'section'  => 'spero_shop_section',
    )));


    // =========================================================================
    // SECTION 6: Contact Information & Socials
    // =========================================================================
    $wp_customize->add_section('spero_contact_section', array(
        'title'    => __('Contact Info & Social Links', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 60,
    ));

    // Contact Page Heading
    $wp_customize->add_setting('spero_contact_heading', array(
        'default'           => "Let's build\nsomething\npermanent.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_contact_heading', array(
        'label'       => __('Contact Page Heading', 'spero'),
        'description' => __('Use line breaks if desired.', 'spero'),
        'section'     => 'spero_contact_section',
        'type'        => 'textarea',
    ));

    // Contact Subtitle
    $wp_customize->add_setting('spero_contact_subtitle', array(
        'default'           => 'Reach out for bespoke inquiries, interior collaborations, or material consultations.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_contact_subtitle', array(
        'label'    => __('Contact Subtitle', 'spero'),
        'section'  => 'spero_contact_section',
        'type'     => 'textarea',
    ));

    // WhatsApp Number (e.g. 918806108941)
    $wp_customize->add_setting('spero_whatsapp_number', array(
        'default'           => '918806108941',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_whatsapp_number', array(
        'label'       => __('WhatsApp Phone Number (with country code, no + or spaces)', 'spero'),
        'description' => __('Example: 918806108941', 'spero'),
        'section'     => 'spero_contact_section',
        'type'        => 'text',
    ));

    // Email
    $wp_customize->add_setting('spero_contact_email', array(
        'default'           => 'info@speroprojectindia.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('spero_contact_email', array(
        'label'    => __('Email Address', 'spero'),
        'section'  => 'spero_contact_section',
        'type'     => 'email',
    ));

    // Instagram URL
    $wp_customize->add_setting('spero_instagram_url', array(
        'default'           => 'https://www.instagram.com/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spero_instagram_url', array(
        'label'    => __('Instagram Profile URL', 'spero'),
        'section'  => 'spero_contact_section',
        'type'     => 'text',
    ));

    // LinkedIn URL
    $wp_customize->add_setting('spero_linkedin_url', array(
        'default'           => 'https://www.linkedin.com/',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('spero_linkedin_url', array(
        'label'    => __('LinkedIn Profile URL', 'spero'),
        'section'  => 'spero_contact_section',
        'type'     => 'text',
    ));

    // Studio / Office Address
    $wp_customize->add_setting('spero_studio_address', array(
        'default'           => 'India',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_studio_address', array(
        'label'    => __('Studio / Workshop Address', 'spero'),
        'section'  => 'spero_contact_section',
        'type'     => 'textarea',
    ));


    // =========================================================================
    // SECTION 7: Footer
    // =========================================================================
    $wp_customize->add_section('spero_footer_section', array(
        'title'    => __('Footer Settings', 'spero'),
        'panel'    => 'spero_theme_panel',
        'priority' => 70,
    ));

    // Footer Brand Title
    $wp_customize->add_setting('spero_footer_brand_title', array(
        'default'           => 'Spero Furniture',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_footer_brand_title', array(
        'label'    => __('Footer Brand Title', 'spero'),
        'section'  => 'spero_footer_section',
        'type'     => 'text',
    ));

    // Footer Brand Description
    $wp_customize->add_setting('spero_footer_desc', array(
        'default'           => 'Handcrafted contemporary furniture that celebrates material, craftsmanship and timeless design.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('spero_footer_desc', array(
        'label'    => __('Footer Brand Description', 'spero'),
        'section'  => 'spero_footer_section',
        'type'     => 'textarea',
    ));

    // Footer Copyright Text
    $wp_customize->add_setting('spero_footer_copyright', array(
        'default'           => 'Spero Furniture. All Rights Reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('spero_footer_copyright', array(
        'label'       => __('Copyright Text (year is added automatically)', 'spero'),
        'section'     => 'spero_footer_section',
        'type'        => 'text',
    ));
}
add_action('customize_register', 'spero_customize_register');

/**
 * Helper function to retrieve theme customizer options with fallbacks.
 */
function spero_get_theme_mod($name, $default = '') {
    $value = get_theme_mod($name, $default);
    if ($value === '' || $value === null) {
        return $default;
    }
    return $value;
}
