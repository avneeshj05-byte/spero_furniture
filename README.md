# Spero Furniture — Official WordPress Theme

> **Bespoke Contemporary Furniture for Mindful Living**  
> Custom WordPress Theme engineered for high editorial elegance, visual sophistication, and full non-technical client customizability.

---

## 🌟 Key Customization Features for the Client

This theme is designed so that non-technical clients and website owners can edit every single aspect of the website directly inside the WordPress admin dashboard without touching any code.

### 1. WordPress Live Customizer (`Appearance -> Customize`)
Open **Appearance > Customize > Spero Furniture Settings** to edit live:
- **Header & Intro Screen**:
  - Upload Custom Brand Logo or change the brand text
  - Enable or disable the intro splash animation screen
  - Edit the splash screen text
- **Front Page - Hero Section**:
  - Upload a custom MP4 background video (or use default)
  - Upload a poster/fallback image
  - Edit the hero heading and subtitle
  - Edit the scroll prompt text
- **Front Page - Philosophy Section**:
  - Edit the central brand philosophy headline
  - Change the button text and destination URL
- **About Us Page**:
  - Upload custom left split video / media
  - Edit intro headline, paragraph 1, and paragraph 2
  - Edit Architect/Founder name (Madhuri Rao), photo, and biography
  - Update Group Shows, Awards & Nominations, and Press publications
  - Upload and link downloadable catalog PDFs (Brochure, Hospitality Proposal)
- **Shop Us / Retail Partners**:
  - Edit page heading and subtitle
  - Customize partner store cards (Flourish, Adorno, etc.), logos/images, and direct shop links
- **Contact Info & Socials**:
  - Edit the bold contact headline and subtitle
  - Update the direct WhatsApp inquiry number (with country code)
  - Update email address, Instagram URL, and LinkedIn URL
  - Update studio/workshop physical address
- **Footer**:
  - Edit footer brand title and description
  - Customize copyright statement

---

### 2. Furniture Pieces & Collections Manager (`WP-Admin -> Furniture Pieces`)
Instead of hardcoding products in static JavaScript arrays, products are now managed as first-class WordPress Custom Post Types:
- **Add New Piece**: Click `Furniture Pieces > Add New Piece`
- **Featured Image**: Upload high-resolution main product photo
- **Details & Specifications**:
  - Tagline / Subtitle
  - Materials & Finishes (e.g., Solid Wood & Textured Aluminium)
  - Design Story & Inspiration
  - Additional Gallery Angle Photos (Gallery 1 & 2)
  - Custom WhatsApp inquiry message
- **Collections**:
  - Assign to **ALaG** or **Reminiscence** (or create new custom collections!)
  - The collections directory and collection detail pages dynamically display the pieces in real time.

---

## 🚀 Installation & Update in WordPress

1. Go to your live WordPress dashboard: `https://sperofurniture.com/wp-admin/themes.php`
2. Click **Add New Theme** > **Upload Theme**.
3. Choose the generated `spero-theme.zip` package and click **Install Now**.
4. Click **Activate**.
5. All 16 existing pieces and collections are automatically synchronized and ready to customize under **Appearance > Customize** and **Furniture Pieces**!

---

## 🛠 File Structure

```
spero-theme/
├── 404.php                     # 404 Error page
├── footer.php                  # Global dynamic footer with customizer controls
├── front-page.php              # Hero video, intro screen, philosophy section
├── functions.php               # Core setup, asset enqueuing, localization
├── header.php                  # Global header, custom logo support, responsive nav
├── index.php                   # Fallback blog/editorial template
├── page.php                    # Standard single page template
├── page-about.php              # Dynamic About Us layout with architect profile & docs
├── page-collection-detail.php  # Collection switcher & dynamic piece cards
├── page-collections.php        # Collections directory layout
├── page-contact.php            # Inquiries, WhatsApp direct link, contact info
├── page-product.php            # Dynamic product showcase with WhatsApp CTA
├── page-shop.php               # Curated retail stockists (Flourish, etc.)
├── single-spero_product.php    # Native single furniture piece view
├── style.css                   # Theme metadata & base styles
├── screenshot.png              # Theme preview screenshot for WP-Admin
├── includes/
│   ├── customizer.php          # Full Theme Customizer panels and controls
│   ├── post-types.php          # 'spero_product' CPT and 'spero_collection' taxonomy
│   └── sample-data.php         # Automated database seeder for existing catalog
├── assets/                     # Media, videos, icons, and PDF catalogs
├── css/                        # Modular page stylesheets
└── js/                         # Interactive scripts, chatbot, and product viewer
```

---
© Spero Furniture. All Rights Reserved.
