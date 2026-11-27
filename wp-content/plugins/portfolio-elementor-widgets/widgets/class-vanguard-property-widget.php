<?php
/**
 * Custom Elementor Widget: Vanguard Property CPT Query Grid
 */

defined( 'ABSPATH' ) || exit;

class Portfolio_Vanguard_Property_Widget extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'portfolio_vanguard_properties';
    }

    public function get_title(): string {
        return __( 'Vanguard Property Grid', 'portfolio-elementor-widgets' );
    }

    public function get_icon(): string {
        return 'eicon-posts-grid';
    }

    public function get_categories(): array {
        return [ 'portfolio-widgets' ];
    }

    protected function register_controls(): void {
        $this->start_controls_section( 'query_section', [
            'label' => __( 'Property Query', 'portfolio-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'posts_per_page', [
            'label'   => __( 'Number of Properties', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::NUMBER,
            'min'     => 1,
            'max'     => 12,
            'default' => 3,
        ] );

        $this->add_control( 'listing_status', [
            'label'   => __( 'Listing Status Filter', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'all',
            'options' => [
                'all'             => __( 'All Statuses', 'portfolio-elementor-widgets' ),
                'for_sale'        => __( 'For Sale', 'portfolio-elementor-widgets' ),
                'for_lease'       => __( 'For Lease', 'portfolio-elementor-widgets' ),
                'pre_development' => __( 'Pre-Development', 'portfolio-elementor-widgets' ),
            ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s    = $this->get_settings_for_display();
        $args = [
            'post_type'      => 'property',
            'post_status'    => 'publish',
            'posts_per_page' => (int) ( $s['posts_per_page'] ?: 3 ),
        ];

        if ( ! empty( $s['listing_status'] ) && 'all' !== $s['listing_status'] ) {
            $args['meta_query'] = [
                [
                    'key'   => 'listing_status',
                    'value' => sanitize_text_field( $s['listing_status'] ),
                ],
            ];
        }

        $query = new \WP_Query( $args );

        if ( ! $query->have_posts() ) {
            echo '<p style="padding:16px;border:1px dashed #CBD5E1;border-radius:10px;color:#475569;">'
                . esc_html__( 'No published Property CPT posts found yet. Add properties under Vanguard Properties in wp-admin.', 'portfolio-elementor-widgets' )
                . '</p>';
            return;
        }

        echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;">';
        while ( $query->have_posts() ) {
            $query->the_post();
            $price = get_post_meta( get_the_ID(), 'property_price', true );
            $sqft  = get_post_meta( get_the_ID(), 'property_sqft', true );
            ?>
            <article style="background:#fff;border:1px solid #E2E8F0;border-radius:12px;padding:20px;">
                <h3 style="margin:0 0 8px;font-size:18px;color:#0F172A;"><?php the_title(); ?></h3>
                <?php if ( $price ) : ?>
                    <div style="font-weight:700;color:#1D4ED8;margin-bottom:6px;">$<?php echo esc_html( number_format( (float) $price ) ); ?></div>
                <?php endif; ?>
                <?php if ( $sqft ) : ?>
                    <div style="font-size:13px;color:#64748B;"><?php echo esc_html( number_format( (float) $sqft ) ); ?> sq ft</div>
                <?php endif; ?>
            </article>
            <?php
        }
        echo '</div>';
        wp_reset_postdata();
    }
}
