<?php
/**
 * Plugin Name: Portfolio Elementor Widgets
 * Description: Custom Elementor widgets for the WordPress Developer Portfolio (PulseOps SaaS Metric Card & Vanguard Property Grid).
 * Version: 1.0.0
 * Author: Portfolio Developer
 */

defined( 'ABSPATH' ) || exit;

add_action( 'plugins_loaded', function (): void {
    if ( ! did_action( 'elementor/loaded' ) ) {
        return;
    }

    add_action( 'elementor/elements/categories_registered', function ( $elements_manager ): void {
        $elements_manager->add_category( 'portfolio-widgets', [
            'title' => __( 'Portfolio Custom Widgets', 'portfolio-elementor-widgets' ),
            'icon'  => 'fa fa-code',
        ] );
    } );

    add_action( 'elementor/widgets/register', function ( $widgets_manager ): void {
        require_once __DIR__ . '/widgets/class-pulseops-metric-widget.php';
        require_once __DIR__ . '/widgets/class-vanguard-property-widget.php';

        $widgets_manager->register( new \Portfolio_PulseOps_Metric_Widget() );
        $widgets_manager->register( new \Portfolio_Vanguard_Property_Widget() );
    } );
} );
