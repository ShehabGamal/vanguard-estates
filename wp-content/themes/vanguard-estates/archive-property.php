<?php
/**
 * Template Name: Vanguard Property Directory Archive (`archive-property.php`)
 * Description: Two-column Enterprise PropTech Directory (28% Sticky Facet Sidebar / 72% Card Grid)
 * with Live Auto-Complete Search, Active Filter Chips, Skeleton Loaders, and Quick-View Modal.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="vanguard-directory-archive">
    <!-- 1. Interactive Directory Header (Hero Search Banner) -->
    <section class="hero-directory-banner">
        <div class="container">
            <div class="hero-live-counter-pill">
                <span class="live-dot"></span>
                <span id="hero-live-counter">
                    <?php
                    $total_props = wp_count_posts( 'property' )->publish ?? 42;
                    printf(
                        esc_html__( 'DISPLAYING %d AVAILABLE COMMERCIAL & RESIDENTIAL PROPERTIES', 'vanguard' ),
                        (int) $total_props
                    );
                    ?>
                </span>
            </div>

            <h1 class="hero-headline"><?php esc_html_e( 'Architectural Residences & Trophy Commercial Assets', 'vanguard' ); ?></h1>

            <div class="global-search-wrapper">
                <div class="global-search-bar">
                    <span aria-hidden="true">🔍</span>
                    <input
                        type="search"
                        id="global-search-input"
                        class="global-search-input"
                        placeholder="<?php esc_attr_e( 'Search by keyword, city, neighborhood, or Reference ID...', 'vanguard' ); ?>"
                        autocomplete="off"
                    />
                    <button type="button" class="btn-search-submit" id="hero-search-btn">
                        <?php esc_html_e( 'Search Portfolio', 'vanguard' ); ?>
                    </button>
                </div>
                <div class="autocomplete-dropdown" id="autocomplete-dropdown" role="listbox"></div>
            </div>

            <div class="location-pills-row" id="location-pills">
                <span class="location-pills-label"><?php esc_html_e( 'Key Markets:', 'vanguard' ); ?></span>
                <button type="button" class="location-quick-pill active" data-location=""><?php esc_html_e( 'All Markets', 'vanguard' ); ?></button>
                <button type="button" class="location-quick-pill" data-location="Manhattan, NY">Manhattan, NY</button>
                <button type="button" class="location-quick-pill" data-location="Austin, TX">Austin, TX</button>
                <button type="button" class="location-quick-pill" data-location="London, UK">London, UK</button>
                <button type="button" class="location-quick-pill" data-location="Dubai Marina">Dubai Marina</button>
            </div>
        </div>
    </section>

    <!-- 2. Directory Explorer Matrix (28% Sticky Facet Sidebar / 72% Results Canvas) -->
    <section class="directory-explorer-section" id="directory-explorer">
        <div class="container">
            <div class="directory-matrix">
                <!-- Left Sticky Facet Filter Sidebar -->
                <aside class="facet-sidebar" id="facet-sidebar" aria-label="<?php esc_attr_e( 'Property Facet Filters', 'vanguard' ); ?>">
                    <div class="facet-group">
                        <div class="facet-header">
                            <span class="facet-title"><?php esc_html_e( 'Active Filters', 'vanguard' ); ?> (<span id="active-filter-count">0</span>)</span>
                            <button type="button" class="clear-all-btn" id="clear-all-filters"><?php esc_html_e( 'Clear All', 'vanguard' ); ?></button>
                        </div>
                        <div class="active-chips-wrap" id="active-chips-container"></div>
                    </div>

                    <hr class="facet-divider" />

                    <!-- Dynamic Property Type Checkboxes -->
                    <div class="facet-group">
                        <span class="facet-title"><?php esc_html_e( 'Property Type', 'vanguard' ); ?></span>
                        <?php
                        $property_types = get_terms( [
                            'taxonomy'   => 'property_type',
                            'hide_empty' => false,
                        ] );
                        if ( ! is_wp_error( $property_types ) && ! empty( $property_types ) ) :
                            foreach ( $property_types as $term ) :
                                ?>
                                <label class="checkbox-row">
                                    <span>
                                        <input type="checkbox" name="property_type" value="<?php echo esc_attr( $term->name ); ?>" />
                                        <span><?php echo esc_html( $term->name ); ?></span>
                                    </span>
                                    <span class="facet-count-pill"><?php echo (int) $term->count; ?></span>
                                </label>
                                <?php
                            endforeach;
                        endif;
                        ?>
                    </div>
                </aside>

                <!-- Right Dynamic Results Canvas -->
                <div class="results-canvas">
                    <div class="utility-sort-bar">
                        <div>
                            <strong id="results-counter-text"><?php esc_html_e( 'Loading Portfolio...', 'vanguard' ); ?></strong>
                            <span class="url-state-preview" id="url-sync-indicator">/properties/</span>
                        </div>
                        <div class="utility-controls">
                            <select class="sort-select" id="sort-select">
                                <option value="price-desc"><?php esc_html_e( 'Sort: Price (High to Low)', 'vanguard' ); ?></option>
                                <option value="price-asc"><?php esc_html_e( 'Sort: Price (Low to High)', 'vanguard' ); ?></option>
                                <option value="newest"><?php esc_html_e( 'Sort: Newest Built', 'vanguard' ); ?></option>
                                <option value="sqft-desc"><?php esc_html_e( 'Sort: Square Footage', 'vanguard' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="skeleton-grid" id="skeleton-grid" aria-hidden="true"></div>
                    <div class="property-grid" id="property-grid" aria-live="polite"></div>

                    <div class="empty-state-box" id="empty-state-box">
                        <h3><?php esc_html_e( 'No properties match these criteria', 'vanguard' ); ?></h3>
                        <button type="button" class="btn-search-submit" id="empty-reset-btn">
                            <?php esc_html_e( '↺ Reset Filters', 'vanguard' ); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
