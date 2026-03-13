# Glocal Opportunities Website

![Glocal Opportunities Logo](./images/glocalopportunities-logo.png)

## Project Overview
This repository contains the source code for the **Glocal Opportunities** website, an immigration and overseas education consultancy. The website is built primarily using **PHP** and **HTML**, with **Bootstrap** for styling. It includes a main informational site, a blog section, and a WordPress-integrated news section.

## File Structure

The project is organized into several key directories:

### Core Directories
- **`/` (Root)**: Contains main entry points (e.g., `index.php`) and primary content pages (`about-us.php`, `contact-us.php`, `services` pages).
- **`include/`**: Contains reusable UI components.
  - `header.php`: The main website header and navigation array.
  - `footer.php`: The main website footer.
- **`assets/` & `images/`**: Stores static assets like CSS, JavaScript, and images.
  - *Note: There are multiple image directories, including `images/` in the root and `assets/images`.*
- **`css/` & `js/`**: Core stylesheets and JavaScript files, including Bootstrap libraries.

### Sections & Sub-sites
- **`blogs/`**: Contains the blog section of the website.
- **`news/`**: A WordPress installation powering the "Global News" section of the site.
  - Theme files located in `news/wp-content/themes/`.
- **`coaching/`**: specific pages for coaching services (e.g., `ielts-coaching.php`).
- **Landing Pages**: Several directories serve as standalone landing pages for specific marketing campaigns:
  - `australia-pr-delhi/`
  - `immigrate-canada/`
  - `usa-eb-5-consultants/`
  - `dreaming-of-studying-in-japan/`
  - *And others...*

### Configuration
- **`database.php`**: Likely contains database connection details.

## Key Components

### Header & Footer
The header and footer are centralized in the `include/` directory.
- To update the **Logo**, **Navigation Menu**, or **Top Bar Contact Info**, edit `include/header.php`.
- To update the **Social Media Links**, **Copyright**, or **Footer Links**, edit `include/footer.php`.

*Note: Changes made here need to be verified across the main site. Some landing pages may use their own standalone header/footer structures.*

## Common Development Tasks

### 1. Updating Content
Most content is hardcoded in PHP/HTML files. Locate the specific file corresponding to the page URL (e.g., `about-us.php` for `example.com/about-us.php`) to make text or image changes.

### 2. Updating Images
- Replace existing images in `images/` or `assets/images/` with files of the same name to update them globally.
- Ensure new images use root-relative paths (e.g., `./images/logo.png`) or absolute paths to avoid broken links on sub-pages.

### 3. Creating New Landing Pages
- Duplicate an existing landing page folder (e.g., `australia-pr-delhi`).
- Rename the directory.
- Update `index.php` within the new directory with specific content for the new campaign.

## Technical Stack
- **Languages**: PHP, HTML5, CSS3, JavaScript
- **Frameworks**: Bootstrap (CSS/JS)
- **CMS**: WordPress (for `/news` section)

## Work Log - 2026-01-16 (Technical Update)

**Objective**: Complete Localization and SEO Enhancement of `australian-pr-visa` Directory.

1.  **Project Initialization**: Defined scope for localized Australia PR landing page and initialized documentation in `README.md`.
2.  **Structural Analysis**: Audited `immigrate-canada` and original `australia-pr-visa.php` to determine asset dependencies and layout strategy.
3.  **Template Migration**: Deprecated legacy page; cloned `immigrate-canada/index.php` to `australian-pr-visa/index.php` as the new architectural base.
4.  **Asset Localization**: Extracted and localized Critical CSS (`mystyle.css`) and JS (`jquery.min.js`, `owl.carousel.js`) to reduce cross-directory dependencies.
5.  **Global String Replacement**: executed regex-based bulk replacement of "Canada/Canadian" tokens with "Australia/Australian" across the DOM.
6.  **Contextual Mapping**: Remapped immigration-specific terminology (Express Entry → SkillSelect, PNP → State Nomination, CRS → Points Test, NOC → ANZSCO).
7.  **Data Layer Update**: Rebuilt the Salary Data Table with Australia-specific occupation data (Surgeon: $406k AUD, etc.) and added an INR conversion column.
8.  **Backend Route Configuration**: Updated `<form>` `action` attributes to point to the local `submit.php` handler.
9.  **Form Logic Refactoring**: Refactored `submit.php` to validate `state` (vs. `city`) and made `experience` nullable for generic index-page inquiries.
10. **Modal System Implementation**: Ported `submit-popup.php` logic for AJAX-based modal form submissions with JSON response handling.
11. **Route Handling**: Fixed navigation paths in `thank-you.html` to prevent 404s and circular redirects.
12. **Meta Tag Injection**: Injected SEO-optimized `meta description` and `meta keywords` targeting "Australia PR Visa" high-volume search terms.
13. **Open Graph Protocol**: Implemented `og:title`, `og:description`, and `og:image` tags for optimized social media (Facebook/LinkedIn) previews.
14. **Twitter Card Integration**: Added `twitter:card` meta tags for enhanced rich media display on Twitter.
15. **CSS Animation Layer**: Engineered `@keyframes softPulse` and `.fade-in-section` classes for CSS3 hardware-accelerated scroll animations.
16. **Interaction Design**: Added `.card-hover` CSS transform transitions (translateY) for micro-interaction feedback on UI cards.
17. **DOM Observers**: Implemented `IntersectionObserver` API in Vanilla JS to trigger `.is-visible` classes on scroll for performance-friendly animations.
18. **Call-to-Action Optimization**: Refined CTA typography using `.blink-text` animation and updated copy from "Immigration" to "PR Visa" for higher CTR.
19. **Media path Correction**: Corrected relative paths for video testimonials and static image assets to resolve broken media links.
20. **Final Verification**: Performed code review of `index.php` post-merge to ensure DOM integrity and SEO tag placement.
