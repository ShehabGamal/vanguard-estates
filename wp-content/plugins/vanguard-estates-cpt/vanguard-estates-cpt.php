<?php
/**
 * Plugin Name: Vanguard Estates — CPT, Hierarchical Taxonomies, ACF Schema & REST Filter Engine
 * Description: Registers the `property` Custom Post Type, `property_type` and `property_location` taxonomies, programmatic ACF Pro `group_property_specs` schema, and the `/wp-json/vanguard/v1/filter-properties` REST API controller.
 * Version: 1.0.0
 * Author: Vanguard Architectural Engineering
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) {
    function get_field( string $selector, $post_id = false ) {
        $post_id = $post_id ?: get_the_ID();
        return get_post_meta( (int) $post_id, $selector, true );
    }
}

/* ==========================================================================
   1. Register Custom Post Type: `property` (Slug: `properties`, REST Enabled)
   ========================================================================== */
add_action( 'init', function (): void {
    $labels = [
        'name'               => _x( 'Properties', 'Post Type General Name', 'vanguard' ),
        'singular_name'      => _x( 'Property', 'Post Type Singular Name', 'vanguard' ),
        'menu_name'          => __( 'Vanguard Properties', 'vanguard' ),
        'add_new_item'       => __( 'Add New Property Asset', 'vanguard' ),
        'edit_item'          => __( 'Edit Property Asset', 'vanguard' ),
        'view_item'          => __( 'View Property', 'vanguard' ),
        'search_items'       => __( 'Search Properties', 'vanguard' ),
        'not_found'          => __( 'No properties found in portfolio', 'vanguard' ),
    ];

    register_post_type( 'property', [
        'label'               => __( 'Property', 'vanguard' ),
        'labels'              => $labels,
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
        'hierarchical'        => false,
        'public'              => true,
        'show_ui'             => true,
        'menu_icon'           => 'dashicons-building',
        'has_archive'         => 'properties',
        'rewrite'             => [ 'slug' => 'properties', 'with_front' => false ],
        'show_in_rest'        => true,
        'rest_base'           => 'properties',
        'capability_type'     => 'post',
    ] );

    /* ======================================================================
       2. Register Hierarchical Taxonomies: `property_type` & `property_location`
       ====================================================================== */
    register_taxonomy( 'property_type', [ 'property' ], [
        'label'             => __( 'Property Types', 'vanguard' ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'property-type' ],
    ] );

    register_taxonomy( 'property_location', [ 'property' ], [
        'label'             => __( 'Locations (Region -> City -> Neighborhood)', 'vanguard' ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => [ 'slug' => 'property-location' ],
    ] );
}, 10 );

/* ==========================================================================
   3. Programmatic ACF Pro Field Group Schema (`group_property_specs`)
   ========================================================================== */
add_action( 'acf/init', function (): void {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( [
        'key'      => 'group_property_specs',
        'title'    => 'Property Specifications',
        'fields'   => [
            [
                'key'           => 'field_listing_status',
                'label'         => 'Listing Status',
                'name'          => 'listing_status',
                'type'          => 'radio',
                'choices'       => [
                    'for_sale'        => 'For Sale',
                    'for_lease'       => 'For Lease',
                    'pre_development' => 'Pre-Development',
                    'pending'         => 'Pending',
                ],
                'default_value' => 'for_sale',
                'return_format' => 'value',
            ],
            [
                'key'   => 'field_property_price',
                'label' => 'Price (Numeric USD)',
                'name'  => 'property_price',
                'type'  => 'number',
                'min'   => 0,
                'step'  => 1000,
            ],
            [
                'key'         => 'field_price_period',
                'label'       => 'Price Prefix / Suffix',
                'name'        => 'price_period',
                'type'        => 'text',
                'placeholder' => 'e.g., /month or Est. Mortgage',
            ],
            [
                'key'   => 'field_property_sqft',
                'label' => 'Square Footage',
                'name'  => 'property_sqft',
                'type'  => 'number',
                'min'   => 0,
            ],
            [
                'key'   => 'field_property_bedrooms',
                'label' => 'Bedrooms',
                'name'  => 'property_bedrooms',
                'type'  => 'number',
                'min'   => 0,
                'step'  => 1,
            ],
            [
                'key'   => 'field_property_bathrooms',
                'label' => 'Bathrooms',
                'name'  => 'property_bathrooms',
                'type'  => 'number',
                'min'   => 1,
                'step'  => 0.5,
            ],
            [
                'key'   => 'field_property_year_built',
                'label' => 'Year Built',
                'name'  => 'property_year_built',
                'type'  => 'number',
            ],
            [
                'key'   => 'field_property_tour_url',
                'label' => 'Virtual Tour URL (Matterport / 3D)',
                'name'  => 'property_tour_url',
                'type'  => 'url',
            ],
            [
                'key'           => 'field_property_amenities',
                'label'         => 'Amenities Checklist',
                'name'          => 'property_amenities',
                'type'          => 'checkbox',
                'choices'       => [
                    'rooftop_terrace' => 'Rooftop Terrace',
                    'ev_charging'     => 'EV Charging',
                    'helipad'         => 'Private Helipad',
                    'private_lift'    => 'Direct Private Lift',
                    'smart_home'      => 'Lutron Smart Home',
                    'concierge'       => '24/7 White-Glove Concierge',
                    'leed_certified'  => 'LEED Gold Certified',
                ],
                'return_format' => 'value',
            ],
            [
                'key'           => 'field_property_gallery',
                'label'         => 'Gallery Images',
                'name'          => 'property_gallery',
                'type'          => 'gallery',
                'return_format' => 'array',
            ],
            [
                'key'           => 'field_property_floor_plan',
                'label'         => 'Floor Plan Document (PDF / SVG)',
                'name'          => 'property_floor_plan',
                'type'          => 'file',
                'return_format' => 'array',
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'property',
                ],
            ],
        ],
        'show_in_rest' => true,
    ] );
} );

/* ==========================================================================
   4. Custom REST API Endpoint: `GET /wp-json/vanguard/v1/filter-properties`
      Multi-Parameter `meta_query` + `tax_query` with Sanitization & Nonce Support
   ========================================================================== */
add_action( 'rest_api_init', function (): void {
    register_rest_route( 'vanguard/v1', '/filter-properties', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'vanguard_rest_filter_properties',
        'permission_callback' => '__return_true',
        'args'                => [
            'search'    => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'location'  => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'type'      => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'status'    => [ 'sanitize_callback' => 'sanitize_key' ],
            'min_price' => [ 'sanitize_callback' => 'absint', 'default' => 0 ],
            'max_price' => [ 'sanitize_callback' => 'absint', 'default' => 25000000 ],
            'min_sqft'  => [ 'sanitize_callback' => 'absint', 'default' => 0 ],
            'beds'      => [ 'sanitize_callback' => 'absint', 'default' => 0 ],
            'baths'     => [ 'sanitize_callback' => 'absint', 'default' => 0 ],
            'amenities' => [ 'sanitize_callback' => 'sanitize_text_field' ],
            'sort'      => [ 'sanitize_callback' => 'sanitize_key', 'default' => 'price-desc' ],
            'paged'     => [ 'sanitize_callback' => 'absint', 'default' => 1 ],
        ],
    ] );
} );

function vanguard_rest_filter_properties( WP_REST_Request $request ): WP_REST_Response {
    // Optional X-WP-Nonce validation when passed by authenticated/frontend requests
    $nonce = $request->get_header( 'X-WP-Nonce' );
    if ( ! empty( $nonce ) && ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
        return new WP_REST_Response( [ 'error' => 'Invalid security token.' ], 403 );
    }

    $tax_query  = [ 'relation' => 'AND' ];
    $meta_query = [ 'relation' => 'AND' ];

    // 1. Taxonomy: `property_type` (comma-separated slugs/names)
    $types_raw = (string) $request->get_param( 'type' );
    if ( ! empty( $types_raw ) ) {
        $types = array_filter( array_map( 'sanitize_text_field', explode( ',', $types_raw ) ) );
        $tax_query[] = [
            'taxonomy' => 'property_type',
            'field'    => 'name',
            'terms'    => $types,
            'operator' => 'IN',
        ];
    }

    // 2. Taxonomy: `property_location`
    $location = (string) $request->get_param( 'location' );
    if ( ! empty( $location ) ) {
        $tax_query[] = [
            'taxonomy' => 'property_location',
            'field'    => 'name',
            'terms'    => [ $location ],
        ];
    }

    // 3. Meta: `listing_status`
    $status = (string) $request->get_param( 'status' );
    if ( ! empty( $status ) && 'all' !== $status ) {
        $meta_query[] = [
            'key'     => 'listing_status',
            'value'   => $status,
            'compare' => '=',
        ];
    }

    // 4. Meta: Numeric `property_price` Range
    $min_price = (int) $request->get_param( 'min_price' );
    $max_price = (int) $request->get_param( 'max_price' );
    $meta_query[] = [
        'key'     => 'property_price',
        'value'   => [ $min_price, $max_price ],
        'type'    => 'NUMERIC',
        'compare' => 'BETWEEN',
    ];

    // 5. Meta: Minimum `property_sqft`
    $min_sqft = (int) $request->get_param( 'min_sqft' );
    if ( $min_sqft > 0 ) {
        $meta_query[] = [
            'key'     => 'property_sqft',
            'value'   => $min_sqft,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ];
    }

    // 6. Meta: Minimum `property_bedrooms` & `property_bathrooms`
    $beds = (int) $request->get_param( 'beds' );
    if ( $beds > 0 ) {
        $meta_query[] = [
            'key'     => 'property_bedrooms',
            'value'   => $beds,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ];
    }

    $baths = (int) $request->get_param( 'baths' );
    if ( $baths > 0 ) {
        $meta_query[] = [
            'key'     => 'property_bathrooms',
            'value'   => $baths,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ];
    }

    // 7. Meta: Serialized ACF Checkbox Array `property_amenities`
    $amenities_raw = (string) $request->get_param( 'amenities' );
    if ( ! empty( $amenities_raw ) ) {
        $amenities = array_filter( array_map( 'sanitize_key', explode( ',', $amenities_raw ) ) );
        foreach ( $amenities as $amenity_slug ) {
            $meta_query[] = [
                'key'     => 'property_amenities',
                'value'   => '"' . $amenity_slug . '"',
                'compare' => 'LIKE',
            ];
        }
    }

    // 8. Sorting Clauses
    $sort      = (string) $request->get_param( 'sort' );
    $meta_key  = 'property_price';
    $orderby   = 'meta_value_num';
    $order     = 'DESC';

    if ( 'price-asc' === $sort ) {
        $order = 'ASC';
    } elseif ( 'sqft-desc' === $sort ) {
        $meta_key = 'property_sqft';
    } elseif ( 'newest' === $sort ) {
        $meta_key = 'property_year_built';
    }

    $query_args = [
        'post_type'      => 'property',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => max( 1, (int) $request->get_param( 'paged' ) ),
        's'              => (string) $request->get_param( 'search' ),
        'tax_query'      => $tax_query,
        'meta_query'     => $meta_query,
        'meta_key'       => $meta_key,
        'orderby'        => $orderby,
        'order'          => $order,
    ];

    $query   = new WP_Query( $query_args );
    $results = [];

    foreach ( $query->posts as $post ) {
        $post_id   = $post->ID;
        $results[] = [
            'id'          => 'VGD-' . $post_id,
            'post_id'     => $post_id,
            'title'       => get_the_title( $post_id ),
            'permalink'   => get_permalink( $post_id ),
            'thumbnail'   => get_the_post_thumbnail_url( $post_id, 'large' ),
            'status'      => get_field( 'listing_status', $post_id ) ?: 'for_sale',
            'price'       => (float) get_field( 'property_price', $post_id ),
            'priceSuffix' => (string) get_field( 'price_period', $post_id ),
            'sqft'        => (int) get_field( 'property_sqft', $post_id ),
            'beds'        => (int) get_field( 'property_bedrooms', $post_id ),
            'baths'       => (float) get_field( 'property_bathrooms', $post_id ),
            'yearBuilt'   => (int) get_field( 'property_year_built', $post_id ),
            'tourUrl'     => (string) get_field( 'property_tour_url', $post_id ),
            'amenities'   => (array) ( get_field( 'property_amenities', $post_id ) ?: [] ),
        ];
    }

    return new WP_REST_Response( [
        'found_posts' => (int) $query->found_posts,
        'max_pages'   => (int) $query->max_num_pages,
        'properties'  => $results,
    ], 200 );
}
