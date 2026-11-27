<?php
/**
 * Custom Elementor Widget: PulseOps SaaS Telemetry Metric Card
 */

defined( 'ABSPATH' ) || exit;

class Portfolio_PulseOps_Metric_Widget extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'portfolio_pulseops_metric';
    }

    public function get_title(): string {
        return __( 'PulseOps Telemetry Card', 'portfolio-elementor-widgets' );
    }

    public function get_icon(): string {
        return 'eicon-counter';
    }

    public function get_categories(): array {
        return [ 'portfolio-widgets' ];
    }

    protected function register_controls(): void {
        $this->start_controls_section( 'content_section', [
            'label' => __( 'Telemetry Content', 'portfolio-elementor-widgets' ),
            'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'badge_text', [
            'label'   => __( 'Status Badge', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'eBPF LIVE TELEMETRY',
        ] );

        $this->add_control( 'metric_value', [
            'label'   => __( 'Metric Value', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => '41.8%',
        ] );

        $this->add_control( 'metric_title', [
            'label'   => __( 'Title', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Average Kubernetes Cloud Cost Reduction',
        ] );

        $this->add_control( 'cta_label', [
            'label'   => __( 'Button Text', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::TEXT,
            'default' => 'Start Free Trial',
        ] );

        $this->add_control( 'cta_url', [
            'label'   => __( 'Button Link', 'portfolio-elementor-widgets' ),
            'type'    => \Elementor\Controls_Manager::URL,
            'default' => [ 'url' => '#estimator' ],
        ] );

        $this->end_controls_section();
    }

    protected function render(): void {
        $s   = $this->get_settings_for_display();
        $url = ! empty( $s['cta_url']['url'] ) ? $s['cta_url']['url'] : '#';
        ?>
        <div class="portfolio-el-metric-card" style="background:#0F172A;color:#F8FAFC;border:1px solid rgba(56,189,248,0.28);border-radius:16px;padding:28px;font-family:Inter,sans-serif;">
            <span style="display:inline-block;font-size:11px;font-weight:700;letter-spacing:0.08em;color:#38BDF8;margin-bottom:10px;">
                <?php echo esc_html( $s['badge_text'] ); ?>
            </span>
            <div style="font-size:40px;font-weight:800;line-height:1.1;margin-bottom:8px;">
                <?php echo esc_html( $s['metric_value'] ); ?>
            </div>
            <p style="color:#94A3B8;font-size:15px;margin:0 0 18px;">
                <?php echo esc_html( $s['metric_title'] ); ?>
            </p>
            <a href="<?php echo esc_url( $url ); ?>" style="display:inline-block;background:#2563EB;color:#fff;padding:10px 18px;border-radius:8px;font-weight:600;text-decoration:none;font-size:14px;">
                <?php echo esc_html( $s['cta_label'] ); ?>
            </a>
        </div>
        <?php
    }
}
