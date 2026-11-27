<?php
/**
 * Front Page Template for Vanguard Luxury Estates
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<!-- =====================================================================
       GLOBAL HEADER: Logo | Properties | Developments | Insights | Contact | "List Your Property" CTA
       ===================================================================== -->
  <header class="site-header">
    <div class="container navbar">
      <a href="#" class="brand-logo">
        <span class="logo-mark">V</span>
        <span class="logo-text-wrap">
          <span class="logo-title">VANGUARD ESTATES</span>
          <span class="logo-sub">COMMERCIAL &amp; LUXURY DIRECTORY</span>
        </span>
      </a>

      <nav aria-label="Primary Directory Navigation">
        <ul class="nav-links">
          <li><a href="#directory-explorer" class="active">Properties</a></li>
          <li><a href="#directory-explorer" data-quick-status="pre_development">New Developments</a></li>
          <li><a href="#directory-explorer" data-quick-type="Office">Commercial Advisory</a></li>
          <li><a href="#directory-explorer">Market Insights</a></li>
          <li><a href="#directory-explorer">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <button type="button" class="btn-saved-toggle" id="saved-favorites-toggle" aria-pressed="false">
          <span>♥ Saved</span>
          <span id="saved-count-badge">(0)</span>
        </button>
        <button type="button" class="btn-list-property" id="list-property-cta">
          List Your Property →
        </button>
      </div>
    </div>
  </header>

  <main>
    <!-- ===================================================================
         1. INTERACTIVE DIRECTORY HEADER (Hero Search Banner)
         =================================================================== -->
    <section class="hero-directory-banner">
      <div class="container">
        <div class="hero-live-counter-pill">
          <span class="live-dot"></span>
          <span id="hero-live-counter">DISPLAYING 12 AVAILABLE COMMERCIAL &amp; RESIDENTIAL PROPERTIES (42 PORTFOLIO TOTAL)</span>
        </div>

        <h1 class="hero-headline">Architectural Residences &amp; Trophy Commercial Assets</h1>

        <!-- Live Auto-Complete Global Search Input -->
        <div class="global-search-wrapper">
          <div class="global-search-bar">
            <span aria-hidden="true" style="color:#6B7280;font-size:16px;">🔍</span>
            <input
              type="search"
              id="global-search-input"
              class="global-search-input"
              placeholder="Search by keyword, city, neighborhood, or Reference ID (e.g., Glasshouse, SoHo, VGD-101)..."
              autocomplete="off"
              aria-label="Search Properties"
            />
            <button type="button" class="btn-search-submit" id="hero-search-btn">
              Search Portfolio
            </button>
          </div>
          <div class="autocomplete-dropdown" id="autocomplete-dropdown" role="listbox"></div>
        </div>

        <!-- Location Quick-Pills -->
        <div class="location-pills-row" id="location-pills">
          <span class="location-pills-label">Key Markets:</span>
          <button type="button" class="location-quick-pill active" data-location="">All Markets</button>
          <button type="button" class="location-quick-pill" data-location="Manhattan, NY">Manhattan, NY</button>
          <button type="button" class="location-quick-pill" data-location="Austin, TX">Austin, TX</button>
          <button type="button" class="location-quick-pill" data-location="London, UK">London, UK</button>
          <button type="button" class="location-quick-pill" data-location="Dubai Marina">Dubai Marina</button>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         2. DIRECTORY EXPLORER MATRIX (28% Sticky Sidebar / 72% Card Grid)
         =================================================================== -->
    <section class="directory-explorer-section" id="directory-explorer">
      <div class="container">
        <div class="directory-matrix">

          <!-- LEFT (28%): STICKY FACET FILTER SIDEBAR -->
          <aside class="facet-sidebar" id="facet-sidebar" aria-label="Property Filters">
            <!-- Active Filters Chip Container + Clear All -->
            <div class="facet-group">
              <div class="facet-header">
                <span class="facet-title">Active Filters (<span id="active-filter-count">0</span>)</span>
                <button type="button" class="clear-all-btn" id="clear-all-filters">Clear All</button>
              </div>
              <div class="active-chips-wrap" id="active-chips-container">
                <span style="font-size:12px;color:var(--color-text-subtle);">Showing all portfolio criteria</span>
              </div>
            </div>

            <hr class="facet-divider" />

            <!-- Property Type (Multi-Select Checkboxes: Penthouse, Office, Retail, Industrial) -->
            <div class="facet-group">
              <span class="facet-title">Property Type (property_type)</span>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="property_type" value="Penthouse" />
                  <span>Penthouse &amp; Sky Villas</span>
                </span>
                <span class="facet-count-pill">4</span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="property_type" value="Office" />
                  <span>Creative &amp; Class-A Office</span>
                </span>
                <span class="facet-count-pill">3</span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="property_type" value="Retail" />
                  <span>Flagship High-Street Retail</span>
                </span>
                <span class="facet-count-pill">3</span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="property_type" value="Industrial" />
                  <span>Industrial &amp; Logistics</span>
                </span>
                <span class="facet-count-pill">2</span>
              </label>
            </div>

            <hr class="facet-divider" />

            <!-- Listing Status (Radio: All, For Sale, For Lease, Pre-Development) -->
            <div class="facet-group">
              <span class="facet-title">Listing Status (listing_status)</span>
              <label class="radio-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="listing_status" value="all" checked />
                  <span>All Statuses</span>
                </span>
              </label>
              <label class="radio-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="listing_status" value="for_sale" />
                  <span>For Sale (Ownership)</span>
                </span>
              </label>
              <label class="radio-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="listing_status" value="for_lease" />
                  <span>For Lease (Commercial)</span>
                </span>
              </label>
              <label class="radio-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="listing_status" value="pre_development" />
                  <span>Pre-Development</span>
                </span>
              </label>
            </div>

            <hr class="facet-divider" />

            <!-- Dual Price Range Slider ($500k – $25M+ with manual numeric inputs) -->
            <div class="facet-group range-slider-group">
              <div class="facet-header">
                <span class="facet-title">Price Range</span>
                <span style="font-family:var(--font-mono);font-size:11px;color:var(--color-brand-accent);" id="price-range-label">$0 – $25M+</span>
              </div>
              <input type="range" class="facet-range-input" id="min-price-slider" min="0" max="20000000" step="250000" value="0" aria-label="Minimum Price" />
              <input type="range" class="facet-range-input" id="max-price-slider" min="500000" max="25000000" step="250000" value="25000000" aria-label="Maximum Price" />
              <div class="numeric-inputs-grid">
                <div class="numeric-box">
                  <label for="min-price-input">Min ($ USD)</label>
                  <input type="number" id="min-price-input" value="0" min="0" max="25000000" step="100000" />
                </div>
                <div class="numeric-box">
                  <label for="max-price-input">Max ($ USD)</label>
                  <input type="number" id="max-price-input" value="25000000" min="500000" max="25000000" step="100000" />
                </div>
              </div>
            </div>

            <hr class="facet-divider" />

            <!-- Minimum Area Slider (Sq Ft / Sq M) -->
            <div class="facet-group">
              <div class="facet-header">
                <span class="facet-title">Minimum Area</span>
                <span style="font-family:var(--font-mono);font-size:11px;" id="sqft-range-label">Any Area</span>
              </div>
              <input type="range" class="facet-range-input" id="min-sqft-slider" min="0" max="20000" step="500" value="0" aria-label="Minimum Square Footage" />
            </div>

            <hr class="facet-divider" />

            <!-- Bedrooms & Bathrooms (Segmented Button Pickers: Any, 1+, 2+, 3+, 4+, 5+) -->
            <div class="facet-group">
              <span class="facet-title">Minimum Bedrooms</span>
              <div class="segmented-picker" id="beds-picker" role="radiogroup" aria-label="Minimum Bedrooms">
                <button type="button" class="seg-btn active" data-beds="0">Any</button>
                <button type="button" class="seg-btn" data-beds="1">1+</button>
                <button type="button" class="seg-btn" data-beds="2">2+</button>
                <button type="button" class="seg-btn" data-beds="3">3+</button>
                <button type="button" class="seg-btn" data-beds="4">4+</button>
                <button type="button" class="seg-btn" data-beds="5">5+</button>
              </div>
            </div>

            <div class="facet-group">
              <span class="facet-title">Minimum Bathrooms</span>
              <div class="segmented-picker" id="baths-picker" role="radiogroup" aria-label="Minimum Bathrooms">
                <button type="button" class="seg-btn active" data-baths="0">Any</button>
                <button type="button" class="seg-btn" data-baths="1">1+</button>
                <button type="button" class="seg-btn" data-baths="2">2+</button>
                <button type="button" class="seg-btn" data-baths="3">3+</button>
                <button type="button" class="seg-btn" data-baths="4">4+</button>
                <button type="button" class="seg-btn" data-baths="5">5+</button>
              </div>
            </div>

            <hr class="facet-divider" />

            <!-- Amenities & Features (Expandable Checkbox Group) -->
            <div class="facet-group">
              <span class="facet-title">Amenities &amp; Certifications</span>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="amenity" value="rooftop_terrace" />
                  <span>Rooftop Terrace</span>
                </span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="amenity" value="ev_charging" />
                  <span>EV Supercharging</span>
                </span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="amenity" value="helipad" />
                  <span>Private Helipad</span>
                </span>
              </label>
              <label class="checkbox-row">
                <span style="display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" name="amenity" value="leed_certified" />
                  <span>LEED Gold Certified</span>
                </span>
              </label>
            </div>
          </aside>

          <!-- RIGHT (72%): DYNAMIC RESULTS CANVAS -->
          <div class="results-canvas">
            <!-- Top Sort & Layout Utility Bar -->
            <div class="utility-sort-bar">
              <div>
                <strong style="font-size:15px;" id="results-counter-text">Showing 12 of 12 properties</strong>
                <span class="url-state-preview" id="url-sync-indicator">/properties/?status=all</span>
              </div>

              <div class="utility-controls">
                <select class="sort-select" id="sort-select" aria-label="Sort Properties">
                  <option value="price-desc">Sort: Price (High to Low)</option>
                  <option value="price-asc">Sort: Price (Low to High)</option>
                  <option value="newest">Sort: Newest Built</option>
                  <option value="sqft-desc">Sort: Square Footage</option>
                </select>

                <div class="view-toggles" role="group" aria-label="Layout View Switcher">
                  <button type="button" class="view-toggle-btn active" data-view="grid">⊞ Grid (3-Col)</button>
                  <button type="button" class="view-toggle-btn" data-view="list">☰ Compact List</button>
                  <button type="button" class="view-toggle-btn" data-view="map">🗺 Split Map</button>
                </div>
              </div>
            </div>

            <!-- Interactive Split Map Panel (Toggled when Split Map is active) -->
            <div class="split-map-panel" id="split-map-panel">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span style="font-family:var(--font-mono);font-size:11px;color:#38BDF8;">
                  🗺 INTERACTIVE GEOSPATIAL PORTFOLIO MAP • CLICK ANY PIN TO INSPECT ASSET
                </span>
                <span style="font-size:11px;color:#94A3B8;">Synced with active facet query</span>
              </div>
              <div class="map-canvas-svg">
                <div class="map-pins-overlay" id="map-pins-container"></div>
              </div>
            </div>

            <!-- 6 Pre-Rendered Skeleton Card Loaders (Prevents CLS during 250ms debounced fetch) -->
            <div class="skeleton-grid" id="skeleton-grid" aria-hidden="true">
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
              <div class="skeleton-card"><div class="skeleton-box" style="height:160px;"></div><div class="skeleton-box" style="height:22px;width:60%;"></div><div class="skeleton-box" style="height:16px;width:85%;"></div><div class="skeleton-box" style="height:36px;"></div></div>
            </div>

            <!-- Asynchronous Property Card Grid -->
            <div class="property-grid" id="property-grid" aria-live="polite"></div>

            <!-- Empty State UI ("No properties match these criteria — Reset Filters") -->
            <div class="empty-state-box" id="empty-state-box">
              <h3 style="font-family:var(--font-display);font-size:20px;margin-bottom:8px;">
                No properties match these criteria
              </h3>
              <p style="font-size:13.5px;color:var(--color-text-subtle);margin-bottom:16px;">
                Try broadening your price ceiling, clearing location filters, or resetting your active facets.
              </p>
              <button type="button" class="btn-search-submit" id="empty-reset-btn">
                ↺ Reset All Filters
              </button>
            </div>

            <!-- AJAX Pagination / "Load More Properties" Engine -->
            <div class="pagination-box" id="pagination-box">
              <span style="font-size:13px;color:var(--color-text-subtle);" id="pagination-status-text">
                Displaying 6 of 12 matching properties
              </span>
              <button type="button" class="btn-list-property" id="load-more-btn">
                Load More Properties ↓
              </button>
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       3. MOBILE FLOATING FILTER DRAWER TRIGGER ("Filter & Sort — X Active")
       ===================================================================== -->
  <button type="button" class="mobile-filter-trigger" id="mobile-filter-trigger">
    <span>⚙ Filter &amp; Sort</span>
    <span style="background:var(--color-brand-accent);padding:2px 8px;border-radius:99px;font-size:11px;" id="mobile-active-badge">0 Active</span>
  </button>

  <!-- =====================================================================
       QUICK-VIEW PROPERTY DETAILS & PRIVATE INQUIRY MODAL
       ===================================================================== -->
  <div class="modal-backdrop" id="quickview-modal" role="dialog" aria-modal="true" aria-label="Property Quick View">
    <div class="quickview-dialog">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;">
        <div>
          <span class="status-pill" id="qv-status-badge">FOR SALE</span>
          <h2 style="font-family:var(--font-display);font-size:24px;margin-top:6px;" id="qv-title">Property Title</h2>
          <p style="font-size:13px;color:var(--color-text-subtle);" id="qv-location">Location</p>
        </div>
        <button type="button" class="btn-saved-toggle" id="close-quickview-btn">✕ Close</button>
      </div>

      <div class="quickview-grid">
        <div>
          <div style="background:var(--color-brand-primary);color:#fff;padding:24px;border-radius:12px;text-align:center;">
            <span style="font-family:var(--font-mono);font-size:11px;color:#38BDF8;display:block;margin-bottom:6px;" id="qv-ref-id">REF: VGD-101</span>
            <strong style="font-family:var(--font-display);font-size:28px;display:block;" id="qv-price">$4,850,000</strong>
            <span style="font-size:12px;color:#94A3B8;display:block;margin-top:6px;">
              🎥 Matterport 3D Virtual Tour Available • Floorplan PDF Verified
            </span>
          </div>

          <h4 style="font-size:11px;text-transform:uppercase;letter-spacing:0.06em;color:var(--color-text-subtle);margin-top:16px;">
            ACF Pro Field Group Schema (group_property_specs)
          </h4>
          <table class="acf-spec-table" id="qv-spec-table"></table>
        </div>

        <form id="qv-inquiry-form" style="background:var(--color-bg-canvas);padding:20px;border-radius:12px;border:1px solid var(--border-card);">
          <h3 style="font-size:16px;margin-bottom:6px;">Private Advisory Inquiry</h3>
          <p style="font-size:12px;color:var(--color-text-subtle);margin-bottom:14px;">
            Request the full Offering Memorandum, CAD floor plans, or a private inspection.
          </p>
          <input type="text" class="form-field" placeholder="Full Name" value="Victoria Sterling" required />
          <input type="email" class="form-field" placeholder="Corporate or Private Email" value="v.sterling@capital.io" required />
          <input type="tel" class="form-field" placeholder="Direct Phone" value="+1 (212) 555-0194" required />
          <textarea class="form-field" rows="3" placeholder="Message">Please send the Offering Memorandum and schedule a private viewing.</textarea>
          <button type="submit" class="btn-list-property" style="width:100%;">
            Request Offering Memorandum →
          </button>
        </form>
      </div>
    </div>
  </div>

  <footer class="site-footer">
    <div class="container">
      <p>© 2026 Vanguard Commercial &amp; Luxury Estates • Custom Post Type <code>property</code> • ACF Pro <code>group_property_specs</code> • REST API <code>/wp-json/vanguard/v1/filter-properties</code></p>
    </div>
  </footer>
<?php
get_footer();
