# Vanguard Luxury Estates — PropTech Custom Post Type, Taxonomies, ACF Schema, REST API & Elementor Directory

[![Launch Live WordPress Demo](https://img.shields.io/badge/Live_Demo-WordPress_Playground-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/vanguard-estates/main/blueprint.json)
![WordPress](https://img.shields.io/badge/WordPress-6.7+-21759B?style=flat-square&logo=wordpress)
![REST API](https://img.shields.io/badge/WP_REST_API-Custom_Endpoint-009688?style=flat-square)
![ACF Pro](https://img.shields.io/badge/ACF_Pro-Programmatic_Schema-00E5FF?style=flat-square)
![Elementor](https://img.shields.io/badge/Elementor-Custom_CPT_Widget-92003B?style=flat-square&logo=elementor)

> **Live Interactive WordPress Demo ($0 Zero-Install via WordPress Playground):**  
> [**Launch Vanguard Luxury Estates in WordPress Playground →**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/vanguard-estates/main/blueprint.json)

---

## Executive Overview

**Vanguard Luxury Estates** is an enterprise PropTech & Commercial Real Estate Directory built on a modular **WordPress Custom Post Type (`property`) Plugin**, **Hierarchical Taxonomies**, **Programmatic ACF Pro Schema**, a **Custom WordPress REST API Filter Controller (`/wp-json/vanguard/v1/filter-properties`)**, and a **Custom Elementor Property Grid Widget**.

It showcases full-stack WordPress data modeling—separating data architecture (in the `vanguard-estates-cpt` plugin) from presentation (in the `vanguard-estates` theme and `portfolio-elementor-widgets` plugin).

---

## Key WordPress Full-Stack Engineering Highlights

- **Custom Post Type & Hierarchical Taxonomies (`vanguard-estates-cpt.php`):**
  - Registers the REST-enabled `property` CPT (`has_archive: 'properties'`, `show_in_rest: true`) alongside hierarchical `property_type` (Penthouse, Trophy Office, Industrial Logistics, Luxury Retail, Residential Villa) and `property_location` (Region → City → Neighborhood) taxonomies.
- **Programmatic ACF Pro Field Group Registration (`acf/init`):**
  - Registers `group_property_specs` in code via `acf_add_local_field_group()` for version-controlled schema deployment (`listing_status`, `property_price`, `price_period`, `property_sqft`, `property_bedrooms`, `property_bathrooms`, `property_year_built`, `property_tour_url`, `property_amenities`, `property_gallery`, and `property_floor_plan`), complete with a native `get_post_meta()` polyfill when ACF is absent.
- **Custom WordPress REST API Faceted Search Endpoint (`GET /wp-json/vanguard/v1/filter-properties`):**
  - Combines multi-taxonomy `tax_query` (`property_type`, `property_location`) with multi-clause numeric & serialized `meta_query` (`listing_status`, `BETWEEN` price range, minimum square footage, beds/baths, and `LIKE` serialized amenity matching), strict parameter sanitization (`sanitize_text_field`, `sanitize_key`, `absint`), optional `X-WP-Nonce` verification, and dynamic sorting.
- **Faceted Directory Archive UI & Quick-View Modal (`archive-property.php` & `app-directory-filter.js`):**
  - Two-column directory matrix (28% sticky facet sidebar / 72% card grid) with live debounced auto-complete search, removable active filter chips, URL query-string state sync (`history.replaceState`), saved favorites persistence (`localStorage`), skeleton loading states, and an ACF specification quick-view modal.
- **Custom Elementor Property Grid Widget (`class-vanguard-property-widget.php`):**
  - Custom `\Elementor\Widget_Base` component allowing editors to embed filtered `property` CPT grids (`posts_per_page`, `listing_status` meta filter) inside any Elementor layout.

---

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **CMS & Data Modeling** | WordPress 6.7+, Custom Post Types (`register_post_type`), Hierarchical Taxonomies (`register_taxonomy`) |
| **Custom Fields & API** | Programmatic ACF Pro (`acf_add_local_field_group`), Custom WP REST API (`register_rest_route`, `WP_Query`) |
| **Page Builder Engineering** | Elementor Page Builder + Custom `\Elementor\Widget_Base` Property Query Grid Widget |
| **Frontend Architecture** | Semantic HTML5, CSS3 Grid/Flexbox Design System, Vanilla ES6+ Faceted Filter & History Sync Engine |
| **Cloud / Demo Runtime** | WordPress Playground Blueprint (`git:directory` sparse checkout) |

---

## Repository Structure

```text
vanguard-estates/
├── blueprint.json                                     # WordPress Playground automated provisioning blueprint
├── README.md                                          # Project documentation
├── wp-content/
│   ├── plugins/
│   │   ├── vanguard-estates-cpt/
│   │   │   └── vanguard-estates-cpt.php               # Property CPT, taxonomies, ACF schema & REST API controller
│   │   └── portfolio-elementor-widgets/
│   │       ├── portfolio-elementor-widgets.php        # Custom Elementor widget category & loader
│   │       └── widgets/
│   │           ├── class-vanguard-property-widget.php # Custom Vanguard Property CPT Grid Elementor widget
│   │           └── class-pulseops-metric-widget.php   # Custom Telemetry Card Elementor widget
│   └── themes/
│       └── vanguard-estates/
│           ├── style.css                              # WordPress theme header & metadata
│           ├── functions.php                          # Theme setup, asset enqueue & wp_localize_script REST config
│           ├── header.php                             # Global header
│           ├── footer.php                             # Global footer
│           ├── front-page.php                         # Interactive PropTech directory showcase template
│           ├── archive-property.php                   # Native WordPress CPT archive template (`archive-property.php`)
│           ├── page.php                               # Standard WordPress page template
│           ├── template-elementor.php                 # Elementor Full Width page template
│           ├── index.php                              # Fallback template
│           └── assets/
│               ├── styles.css                         # Architectural luxury real estate design system
│               └── app-directory-filter.js            # Faceted search engine, URL state sync, favorites & quick-view modal
└── zips/
    ├── vanguard-estates-theme.zip                     # Installable WordPress theme package
    ├── vanguard-estates-cpt-plugin.zip                # Installable CPT, ACF & REST API plugin package
    └── portfolio-elementor-widgets-plugin.zip         # Installable custom Elementor widgets plugin package
```

---

## Installation & Deployment

### 1. Instant Browser Demo (WordPress Playground)
Click the live blueprint link to boot WordPress 6.7 + PHP 8.2 + Elementor + `vanguard-estates-cpt` + `portfolio-elementor-widgets` + the `vanguard-estates` theme in your browser:
- [**Launch Live Demo**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ShehabGamal/vanguard-estates/main/blueprint.json)

### 2. Standard WordPress / LocalWP / Production Host
1. Upload and activate `zips/vanguard-estates-cpt-plugin.zip` via **Plugins → Add New → Upload Plugin**.
2. *(Optional)* Install **Elementor** and upload/activate `zips/portfolio-elementor-widgets-plugin.zip`.
3. Upload and activate `zips/vanguard-estates-theme.zip` via **Appearance → Themes → Add New → Upload Theme**.
4. Visit **Settings → Permalinks → Save Changes** to flush rewrite rules for `/properties/` and `/wp-json/vanguard/v1/filter-properties`.
