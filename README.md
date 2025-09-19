# Greeny – Landing Page WordPress Theme

Greeny is a **child theme for the Astra theme**, designed for high-impact marketing and lead-generation pages.
It integrates **Advanced Custom Fields (ACF)** to let non-technical editors manage content easily.

---

## Dependencies
- **Parent Theme**: [Astra](https://wpastra.com/) (latest version recommended).
- **Plugins**:
  - [Advanced Custom Fields](https://www.advancedcustomfields.com/) (required for dynamic content).
  - TGMPA (TGM Plugin Activation library) is bundled to prompt installation of ACF automatically.

Assumption: The theme is installed on a WordPress site running **WordPress 5.8+**.

---

## Installation (Step-by-Step)
1. **Install Parent Theme**  
   Make sure Astra is installed and activated.

2. **Install and Activate Child Theme**  
   - Download the `greeny` folder.
   - Upload it to `wp-content/themes/`.
   - Go to **Appearance → Themes** and activate **Greeny – Landing Page**.

3. **Install Required Plugin**  
   After activation, you’ll be prompted (via TGMPA) to install **Advanced Custom Fields**.  
   Click **Begin installing plugin** and activate it.

4. **Create a Landing Page**  
   - Add a new page.
   - From the **Template** dropdown, choose **Greeny Landing Page**.

---

## Configuration
- **Dynamic Parts (ACF controlled):**
  - **Hero Section**: Headings, content blocks, CTA button.
  - **Second Section**: Banner/feature card, sub-text, list items.
  - **Third Section**: Comparison table columns/rows, bottom description, CTA button.

  All these fields are available under the page’s custom ACF field group.

- **Hard-Coded Parts:**
  - Basic layout containers and class names.
  - Default images (e.g., `assets/images/lock-image.png`) which you can replace.

- **Caching**:  
  ACF fields are cached using WordPress transients and automatically cleared on `acf/save_post`.

- **SVG Support**:  
  SVG uploads are enabled. Only trusted users should upload SVG files.

---

## Customization

### Styling
- Edit `style.css` for quick changes or add new CSS files and enqueue them in `inc/enqueue-assets.php`.
- Fonts: Uses [Google Fonts – Roboto](https://fonts.google.com/specimen/Roboto); update the `@import` line in `style.css` if you want a different font.

### Templates & Sections
- To add or remove sections, duplicate the rendering pattern found in `inc/custom-functions.php` and add a new `do_action` call in `page-landing.php`.
- Replace images by uploading new ones to `assets/images/` and updating references in the relevant section render functions.

---
