<?php
/**
 * HBH Pricing Table Widget for Elementor.
 *
 * @package HBH_Pricing_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Repeater;
use Elementor\Core\Schemes\Typography;

/**
 * Class HBH_Pricing_Table_Widget
 */
class HBH_Pricing_Table_Widget extends Widget_Base {

	public function get_name() {
		return 'hbh_pricing_table';
	}

	public function get_title() {
		return esc_html__( 'HBH Pricing Table', 'hbh-pricing-widgets' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_keywords() {
		return [ 'pricing', 'table', 'plan', 'hbh', 'price' ];
	}

	public function get_style_depends() {
		return [ 'hbh-pricing-widgets' ];
	}

	public function get_script_depends() {
		return [ 'hbh-pricing-widgets' ];
	}

	// ─── Default Data ─────────────────────────────────────────────────────────

	private function get_default_periods() {
		return [
			[
				'period_label'      => 'Monthly',
				'period_save_badge' => '',
			],
			[
				'period_label'      => 'Annual',
				'period_save_badge' => 'Save 20%',
			],
		];
	}

	private function get_default_plans() {
		// Period 1 = Monthly plans
		$monthly = [
			[
				'plan_period_index' => '1',
				'plan_name'         => 'Starter',
				'plan_subtitle'     => 'For early-stage startups',
				'plan_price'        => '$1,500',
				'plan_period'       => '/mo',
				'plan_featured'     => '',
				'plan_badge_text'   => 'Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Up to 2 active design requests', 'included' => 'yes' ],
					[ 'text' => 'Basic design services',           'included' => 'yes' ],
					[ 'text' => '5 business day delivery',         'included' => 'yes' ],
					[ 'text' => 'Email support',                   'included' => 'yes' ],
					[ 'text' => '1 brand',                         'included' => 'yes' ],
					[ 'text' => 'Development',                     'included' => 'no'  ],
					[ 'text' => 'AI integration',                  'included' => 'no'  ],
					[ 'text' => 'Dedicated PM',                    'included' => 'no'  ],
				] ),
			],
			[
				'plan_period_index' => '1',
				'plan_name'         => 'Growth',
				'plan_subtitle'     => 'For growing startups',
				'plan_price'        => '$3,500',
				'plan_period'       => '/mo',
				'plan_featured'     => 'yes',
				'plan_badge_text'   => '✦ Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Unlimited design requests',      'included' => 'yes' ],
					[ 'text' => 'Design + Development included',  'included' => 'yes' ],
					[ 'text' => 'Priority 3-day delivery',        'included' => 'yes' ],
					[ 'text' => 'Slack + email support',          'included' => 'yes' ],
					[ 'text' => 'Up to 3 brands',                 'included' => 'yes' ],
					[ 'text' => 'AI integration included',        'included' => 'yes' ],
					[ 'text' => 'Dedicated project manager',      'included' => 'yes' ],
				] ),
			],
			[
				'plan_period_index' => '1',
				'plan_name'         => 'Scale',
				'plan_subtitle'     => 'For scaling companies',
				'plan_price'        => '$8,000',
				'plan_period'       => '/mo',
				'plan_featured'     => '',
				'plan_badge_text'   => 'Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Dedicated full team',   'included' => 'yes' ],
					[ 'text' => 'All services included', 'included' => 'yes' ],
					[ 'text' => 'Same-day response',     'included' => 'yes' ],
					[ 'text' => '24/7 priority support', 'included' => 'yes' ],
					[ 'text' => 'Unlimited brands',      'included' => 'yes' ],
					[ 'text' => 'Custom integrations',   'included' => 'yes' ],
					[ 'text' => 'White-label option',    'included' => 'yes' ],
				] ),
			],
		];

		// Period 2 = Annual plans (same cards, discounted prices)
		$annual = [
			[
				'plan_period_index' => '2',
				'plan_name'         => 'Starter',
				'plan_subtitle'     => 'For early-stage startups',
				'plan_price'        => '$1,200',
				'plan_period'       => '/mo',
				'plan_featured'     => '',
				'plan_badge_text'   => 'Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Up to 2 active design requests', 'included' => 'yes' ],
					[ 'text' => 'Basic design services',           'included' => 'yes' ],
					[ 'text' => '5 business day delivery',         'included' => 'yes' ],
					[ 'text' => 'Email support',                   'included' => 'yes' ],
					[ 'text' => '1 brand',                         'included' => 'yes' ],
					[ 'text' => 'Development',                     'included' => 'no'  ],
					[ 'text' => 'AI integration',                  'included' => 'no'  ],
					[ 'text' => 'Dedicated PM',                    'included' => 'no'  ],
				] ),
			],
			[
				'plan_period_index' => '2',
				'plan_name'         => 'Growth',
				'plan_subtitle'     => 'For growing startups',
				'plan_price'        => '$2,800',
				'plan_period'       => '/mo',
				'plan_featured'     => 'yes',
				'plan_badge_text'   => '✦ Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Unlimited design requests',      'included' => 'yes' ],
					[ 'text' => 'Design + Development included',  'included' => 'yes' ],
					[ 'text' => 'Priority 3-day delivery',        'included' => 'yes' ],
					[ 'text' => 'Slack + email support',          'included' => 'yes' ],
					[ 'text' => 'Up to 3 brands',                 'included' => 'yes' ],
					[ 'text' => 'AI integration included',        'included' => 'yes' ],
					[ 'text' => 'Dedicated project manager',      'included' => 'yes' ],
				] ),
			],
			[
				'plan_period_index' => '2',
				'plan_name'         => 'Scale',
				'plan_subtitle'     => 'For scaling companies',
				'plan_price'        => '$6,400',
				'plan_period'       => '/mo',
				'plan_featured'     => '',
				'plan_badge_text'   => 'Most Popular',
				'show_button'       => 'yes',
				'plan_btn_text'     => 'Get Started',
				'plan_btn_url'      => '#contact',
				'plan_features'     => wp_json_encode( [
					[ 'text' => 'Dedicated full team',   'included' => 'yes' ],
					[ 'text' => 'All services included', 'included' => 'yes' ],
					[ 'text' => 'Same-day response',     'included' => 'yes' ],
					[ 'text' => '24/7 priority support', 'included' => 'yes' ],
					[ 'text' => 'Unlimited brands',      'included' => 'yes' ],
					[ 'text' => 'Custom integrations',   'included' => 'yes' ],
					[ 'text' => 'White-label option',    'included' => 'yes' ],
				] ),
			],
		];

		return array_merge( $monthly, $annual );
	}

	// ─── Controls ─────────────────────────────────────────────────────────────

	protected function register_controls() {

		// ── CONTENT TAB ──────────────────────────────────────────────────────

		// Section: Layout Options
		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( 'Layout', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'columns',
			[
				'label'   => esc_html__( 'Columns', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				],
			]
		);

		$this->add_control(
			'footer_note',
			[
				'label'   => esc_html__( 'Footer Note', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'All plans include a 3-day free trial. No credit card required to start. Cancel anytime.',
			]
		);

		$this->end_controls_section();

		// ─────────────────────────────────────────────────────────────────────
		// Section: Billing Periods
		// Each item = one toggle button. Add as many as you want.
		// If only 1 period is added, the toggle is hidden automatically.
		// ─────────────────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_billing_periods',
			[
				'label' => esc_html__( 'Billing Periods (Toggle)', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'billing_periods_info',
			[
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => wp_kses_post(
					'<div style="background:#f0f7ff;border-left:3px solid #1A7FE8;padding:10px 12px;border-radius:4px;font-size:12px;line-height:1.6;">'
					. '<strong>How it works:</strong><br>'
					. '• Add one item per billing period (e.g. Monthly, Annual, Quarterly).<br>'
					. '• Each period gets a toggle button automatically.<br>'
					. '• If only 1 period exists, the toggle is hidden.<br>'
					. '• In the <strong>Plans</strong> section below, assign each card a <strong>Period Number</strong> (1, 2, 3…) matching its position here.'
					. '</div>'
				),
				'content_classes' => 'elementor-panel-alert',
			]
		);

		$period_repeater = new Repeater();

		$period_repeater->add_control(
			'period_label',
			[
				'label'       => esc_html__( 'Period Label', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Monthly',
				'placeholder' => esc_html__( 'e.g. Monthly, Annual, Quarterly', 'hbh-pricing-widgets' ),
			]
		);

		$period_repeater->add_control(
			'period_save_badge',
			[
				'label'       => esc_html__( 'Save Badge Text (optional)', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'e.g. Save 20%', 'hbh-pricing-widgets' ),
				'description' => esc_html__( 'Leave empty to hide the badge on this toggle button.', 'hbh-pricing-widgets' ),
			]
		);

		$this->add_control(
			'billing_periods',
			[
				'label'       => esc_html__( 'Periods', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $period_repeater->get_controls(),
				'default'     => $this->get_default_periods(),
				'title_field' => '{{{ period_label }}}',
			]
		);

		$this->end_controls_section();

		// ─────────────────────────────────────────────────────────────────────
		// Section: Plans
		// One flat list. Each card has a "Period Number" field that links it
		// to a period above (1 = first period, 2 = second, etc.)
		// ─────────────────────────────────────────────────────────────────────
		$this->start_controls_section(
			'section_plans',
			[
				'label' => esc_html__( 'Plans (All Periods)', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'plans_info',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => wp_kses_post(
					'<div style="background:#f0f7ff;border-left:3px solid #1A7FE8;padding:10px 12px;border-radius:4px;font-size:12px;line-height:1.6;">'
					. '<strong>Period Number field:</strong><br>'
					. '• Set <strong>1</strong> for plans shown under the 1st period (e.g. Monthly).<br>'
					. '• Set <strong>2</strong> for plans shown under the 2nd period (e.g. Annual).<br>'
					. '• Set <strong>3</strong> for the 3rd period, and so on.'
					. '</div>'
				),
			]
		);

		$plans_repeater = new Repeater();
		$this->add_plan_controls_to_repeater( $plans_repeater );

		$this->add_control(
			'plans',
			[
				'label'       => esc_html__( 'Plans', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $plans_repeater->get_controls(),
				'default'     => $this->get_default_plans(),
				'title_field' => '[Period {{{ plan_period_index }}}] {{{ plan_name }}} — {{{ plan_price }}}',
			]
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────

		// Section: Wrapper Style
		$this->start_controls_section(
			'style_wrapper',
			[
				'label' => esc_html__( 'Wrapper', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'cards_gap',
			[
				'label'     => esc_html__( 'Gap Between Cards', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'   => [ 'unit' => 'px', 'size' => 20 ],
				'selectors' => [ '{{WRAPPER}} .hbh-pricing-grid' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'wrapper_padding',
			[
				'label'      => esc_html__( 'Wrapper Padding', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-pricing-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Toggle Style
		$this->start_controls_section(
			'style_toggle',
			[
				'label' => esc_html__( 'Billing Toggle', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'toggle_bg_color',
			[
				'label'     => esc_html__( 'Toggle Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#E2E8F0',
				'selectors' => [ '{{WRAPPER}} .hbh-toggle-wrap' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_active_bg',
			[
				'label'     => esc_html__( 'Active Tab Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-toggle-btn.active' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_active_color',
			[
				'label'     => esc_html__( 'Active Tab Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0F172A',
				'selectors' => [ '{{WRAPPER}} .hbh-toggle-btn.active' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_inactive_color',
			[
				'label'     => esc_html__( 'Inactive Tab Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#64748B',
				'selectors' => [ '{{WRAPPER}} .hbh-toggle-btn:not(.active)' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_save_badge_bg',
			[
				'label'     => esc_html__( 'Save Badge Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#DCFCE7',
				'selectors' => [ '{{WRAPPER}} .hbh-save-badge' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'toggle_save_badge_color',
			[
				'label'     => esc_html__( 'Save Badge Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#16A34A',
				'selectors' => [ '{{WRAPPER}} .hbh-save-badge' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'toggle_margin',
			[
				'label'      => esc_html__( 'Toggle Margin', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [
					'top' => 0, 'right' => 0, 'bottom' => 32, 'left' => 0, 'unit' => 'px',
				],
				'selectors'  => [ '{{WRAPPER}} .hbh-toggle-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'toggle_typography',
				'label'    => esc_html__( 'Toggle Typography', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-toggle-btn',
			]
		);

		$this->end_controls_section();

		// Section: Card Style
		$this->start_controls_section(
			'style_card',
			[
				'label' => esc_html__( 'Card', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'card_tabs' );

		$this->start_controls_tab( 'tab_card_normal', [ 'label' => esc_html__( 'Normal', 'hbh-pricing-widgets' ) ] );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'card_bg',
				'label'    => esc_html__( 'Background', 'hbh-pricing-widgets' ),
				'types'    => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .hbh-plan-card:not(.featured)',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .hbh-plan-card:not(.featured)',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .hbh-plan-card:not(.featured)',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_card_featured', [ 'label' => esc_html__( 'Featured', 'hbh-pricing-widgets' ) ] );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'           => 'featured_card_bg',
				'label'          => esc_html__( 'Background', 'hbh-pricing-widgets' ),
				'types'          => [ 'classic', 'gradient' ],
				'selector'       => '{{WRAPPER}} .hbh-plan-card.featured',
				'fields_options' => [
					'background'     => [ 'default' => 'gradient' ],
					'color'          => [ 'default' => '#1A7FE8' ],
					'color_b'        => [ 'default' => '#0D5DB5' ],
					'gradient_angle' => [ 'default' => [ 'unit' => 'deg', 'size' => 135 ] ],
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'featured_card_shadow',
				'selector' => '{{WRAPPER}} .hbh-plan-card.featured',
			]
		);

		$this->add_responsive_control(
			'featured_card_offset',
			[
				'label'     => esc_html__( 'Vertical Offset (px)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => -60, 'max' => 0 ] ],
				'default'   => [ 'unit' => 'px', 'size' => -8 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured' => 'transform: translateY({{SIZE}}{{UNIT}});' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'card_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [ 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-plan-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
				'separator'  => 'before',
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label'      => esc_html__( 'Card Padding', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 40, 'right' => 36, 'bottom' => 40, 'left' => 36, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-plan-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_control(
			'card_transition',
			[
				'label'     => esc_html__( 'Transition Duration (s)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 2, 'step' => 0.1 ] ],
				'default'   => [ 'size' => 0.3 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card' => 'transition: box-shadow {{SIZE}}s ease, transform {{SIZE}}s ease;' ],
			]
		);

		$this->add_control(
			'card_hover_shadow',
			[
				'label'     => esc_html__( 'Hover Shadow', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '0 8px 32px rgba(26,127,232,0.18)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:hover' => 'box-shadow: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'card_hover_offset',
			[
				'label'     => esc_html__( 'Hover Lift (px)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => -20, 'max' => 0 ] ],
				'default'   => [ 'size' => -4 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured):hover' => 'transform: translateY({{SIZE}}{{UNIT}});' ],
			]
		);

		$this->end_controls_section();

		// Section: Badge Style
		$this->start_controls_section(
			'style_badge',
			[
				'label' => esc_html__( 'Featured Badge', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'badge_bg_color',
			[
				'label'     => esc_html__( 'Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.2)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-badge' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'badge_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-badge' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'badge_typography',
				'selector' => '{{WRAPPER}} .hbh-plan-badge',
			]
		);

		$this->add_responsive_control(
			'badge_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [ 'top' => 999, 'right' => 999, 'bottom' => 999, 'left' => 999, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-plan-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Plan Name & Price Typography
		$this->start_controls_section(
			'style_typography',
			[
				'label' => esc_html__( 'Plan Name & Price', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'plan_name_typography',
				'label'    => esc_html__( 'Plan Name', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-plan-name',
			]
		);

		$this->add_control(
			'plan_name_color',
			[
				'label'     => esc_html__( 'Name Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#64748B',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-name' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'plan_name_color_featured',
			[
				'label'     => esc_html__( 'Name Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.7)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-name' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'plan_price_typography',
				'label'    => esc_html__( 'Price', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-plan-price',
			]
		);

		$this->add_control(
			'plan_price_color',
			[
				'label'     => esc_html__( 'Price Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0F172A',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-price' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'plan_price_color_featured',
			[
				'label'     => esc_html__( 'Price Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-price' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'plan_period_typography',
				'label'    => esc_html__( 'Period (/mo)', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-plan-period',
			]
		);

		$this->add_control(
			'plan_period_color',
			[
				'label'     => esc_html__( 'Period Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#94A3B8',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-period' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'plan_period_color_featured',
			[
				'label'     => esc_html__( 'Period Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.6)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-period' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'plan_subtitle_typography',
				'label'    => esc_html__( 'Subtitle', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-plan-subtitle',
			]
		);

		$this->add_control(
			'plan_subtitle_color',
			[
				'label'     => esc_html__( 'Subtitle Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#64748B',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-subtitle' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'plan_subtitle_color_featured',
			[
				'label'     => esc_html__( 'Subtitle Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.6)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-subtitle' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Divider Style
		$this->start_controls_section(
			'style_divider',
			[
				'label' => esc_html__( 'Divider', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'divider_color',
			[
				'label'     => esc_html__( 'Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F1F5F9',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-divider' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'divider_color_featured',
			[
				'label'     => esc_html__( 'Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.2)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-divider' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'divider_height',
			[
				'label'     => esc_html__( 'Height (px)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
				'default'   => [ 'size' => 1 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-divider' => 'height: {{SIZE}}px;' ],
			]
		);

		$this->end_controls_section();

		// Section: Feature List Style
		$this->start_controls_section(
			'style_features',
			[
				'label' => esc_html__( 'Feature List', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'feature_icon_size',
			[
				'label'     => esc_html__( 'Icon Circle Size', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 14, 'max' => 40 ] ],
				'default'   => [ 'size' => 20 ],
				'selectors' => [ '{{WRAPPER}} .hbh-feature-icon' => 'width: {{SIZE}}px; height: {{SIZE}}px;' ],
			]
		);

		$this->add_control(
			'feature_icon_bg',
			[
				'label'     => esc_html__( 'Check Icon BG (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#EFF6FF',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-feature-icon.check' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'feature_check_color',
			[
				'label'     => esc_html__( 'Check Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-feature-icon.check svg' => 'stroke: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'feature_cross_bg',
			[
				'label'     => esc_html__( 'Cross Icon BG', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FEF2F2',
				'selectors' => [ '{{WRAPPER}} .hbh-feature-icon.cross' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'feature_cross_color',
			[
				'label'     => esc_html__( 'Cross Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F87171',
				'selectors' => [ '{{WRAPPER}} .hbh-feature-icon.cross svg' => 'stroke: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'feature_excluded_opacity',
			[
				'label'     => esc_html__( 'Excluded Item Opacity', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 1, 'step' => 0.05 ] ],
				'default'   => [ 'size' => 0.4 ],
				'selectors' => [ '{{WRAPPER}} .hbh-feature-item.excluded' => 'opacity: {{SIZE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'feature_text_typography',
				'label'    => esc_html__( 'Feature Text', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-feature-text',
			]
		);

		$this->add_control(
			'feature_text_color',
			[
				'label'     => esc_html__( 'Text Color (Normal)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#334155',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-feature-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'feature_text_color_featured',
			[
				'label'     => esc_html__( 'Text Color (Featured)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.9)',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-feature-text' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'feature_item_gap',
			[
				'label'     => esc_html__( 'Gap Between Items', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
				'default'   => [ 'size' => 11 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-features' => 'gap: {{SIZE}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Button Style
		$this->start_controls_section(
			'style_button',
			[
				'label' => esc_html__( 'Button', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->start_controls_tabs( 'btn_tabs' );

		$this->start_controls_tab( 'tab_btn_normal', [ 'label' => esc_html__( 'Normal', 'hbh-pricing-widgets' ) ] );

		$this->add_control(
			'btn_bg_color',
			[
				'label'     => esc_html__( 'Background (Normal Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'transparent',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_text_color',
			[
				'label'     => esc_html__( 'Text Color (Normal Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_border_color',
			[
				'label'     => esc_html__( 'Border Color (Normal Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_featured_bg',
			[
				'label'     => esc_html__( 'Background (Featured Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-btn' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_featured_text_color',
			[
				'label'     => esc_html__( 'Text Color (Featured Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-btn' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'tab_btn_hover', [ 'label' => esc_html__( 'Hover', 'hbh-pricing-widgets' ) ] );

		$this->add_control(
			'btn_hover_bg',
			[
				'label'     => esc_html__( 'Background (Normal Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_hover_text_color',
			[
				'label'     => esc_html__( 'Text Color (Normal Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'btn_hover_featured_bg',
			[
				'label'     => esc_html__( 'Background (Featured Card)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .hbh-plan-card.featured .hbh-plan-btn:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'btn_height',
			[
				'label'     => esc_html__( 'Height', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 32, 'max' => 80 ] ],
				'default'   => [ 'size' => 48 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-btn' => 'height: {{SIZE}}px;' ],
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'btn_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [ 'top' => 999, 'right' => 999, 'bottom' => 999, 'left' => 999, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-plan-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->add_responsive_control(
			'btn_border_width',
			[
				'label'      => esc_html__( 'Border Width', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px' ],
				'default'    => [ 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-plan-card:not(.featured) .hbh-plan-btn' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; border-style: solid;' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .hbh-plan-btn',
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'btn_shadow',
				'selector' => '{{WRAPPER}} .hbh-plan-btn',
			]
		);

		$this->add_control(
			'btn_hover_lift',
			[
				'label'     => esc_html__( 'Hover Lift (px)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => -10, 'max' => 0 ] ],
				'default'   => [ 'size' => -2 ],
				'selectors' => [ '{{WRAPPER}} .hbh-plan-btn:hover' => 'transform: translateY({{SIZE}}px);' ],
			]
		);

		$this->end_controls_section();

		// Section: Footer Note Style
		$this->start_controls_section(
			'style_footer_note',
			[
				'label' => esc_html__( 'Footer Note', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'footer_note_color',
			[
				'label'     => esc_html__( 'Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#94A3B8',
				'selectors' => [ '{{WRAPPER}} .hbh-pricing-footer-note' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'footer_note_typography',
				'selector' => '{{WRAPPER}} .hbh-pricing-footer-note',
			]
		);

		$this->add_responsive_control(
			'footer_note_margin',
			[
				'label'      => esc_html__( 'Margin', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 28, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-pricing-footer-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();
	}

	// ─── Helper: Add plan controls to a repeater ──────────────────────────────

	private function add_plan_controls_to_repeater( Repeater &$repeater ) {

		// ── Period assignment ──────────────────────────────────────────────
		$repeater->add_control(
			'plan_period_index',
			[
				'label'       => esc_html__( 'Period Number', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 20,
				'step'        => 1,
				'default'     => 1,
				'description' => esc_html__( 'Which period does this card belong to? (1 = first period, 2 = second, etc.)', 'hbh-pricing-widgets' ),
			]
		);

		$repeater->add_control(
			'plan_name',
			[
				'label'     => esc_html__( 'Plan Name', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Plan',
				'separator' => 'before',
			]
		);

		$repeater->add_control(
			'plan_subtitle',
			[
				'label'   => esc_html__( 'Subtitle', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'For startups',
			]
		);

		$repeater->add_control(
			'plan_price',
			[
				'label'   => esc_html__( 'Price', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '$99',
			]
		);

		$repeater->add_control(
			'plan_period',
			[
				'label'   => esc_html__( 'Period', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '/mo',
			]
		);

		$repeater->add_control(
			'plan_featured',
			[
				'label'        => esc_html__( 'Featured (Highlighted)', 'hbh-pricing-widgets' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'hbh-pricing-widgets' ),
				'label_off'    => esc_html__( 'No', 'hbh-pricing-widgets' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$repeater->add_control(
			'plan_badge_text',
			[
				'label'     => esc_html__( 'Badge Text', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '✦ Most Popular',
				'condition' => [ 'plan_featured' => 'yes' ],
			]
		);

		$repeater->add_control(
			'plan_features',
			[
				'label'       => esc_html__( 'Features (JSON)', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::TEXTAREA,
				'description' => esc_html__( 'JSON array: [{"text":"Feature","included":"yes"},{"text":"Feature2","included":"no"}]', 'hbh-pricing-widgets' ),
				'default'     => '[{"text":"Feature One","included":"yes"},{"text":"Feature Two","included":"yes"},{"text":"Not Included","included":"no"}]',
			]
		);

		// ── Button controls ────────────────────────────────────────────────
		$repeater->add_control(
			'show_button',
			[
				'label'        => esc_html__( 'Show Button', 'hbh-pricing-widgets' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'hbh-pricing-widgets' ),
				'label_off'    => esc_html__( 'Hide', 'hbh-pricing-widgets' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			]
		);

		$repeater->add_control(
			'plan_btn_text',
			[
				'label'     => esc_html__( 'Button Text', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Get Started',
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$repeater->add_control(
			'plan_btn_url',
			[
				'label'     => esc_html__( 'Button URL', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '#contact',
				'condition' => [ 'show_button' => 'yes' ],
			]
		);
	}

	// ─── Render ───────────────────────────────────────────────────────────────

	protected function render() {
		$s         = $this->get_settings_for_display();
		$periods   = $s['billing_periods'] ?? [];
		$all_plans = $s['plans'] ?? [];
		$columns   = intval( $s['columns'] ?? 3 );
		$widget_id = $this->get_id();

		// Show toggle only when there are 2 or more periods.
		$show_toggle = count( $periods ) > 1;

		$col_map = [
			1 => '1fr',
			2 => '1fr 1fr',
			3 => '1fr 1.08fr 1fr',
			4 => '1fr 1fr 1fr 1fr',
		];
		$grid_cols = $col_map[ $columns ] ?? '1fr 1.08fr 1fr';
		?>
		<div class="hbh-pricing-wrap" id="hbh-pricing-<?php echo esc_attr( $widget_id ); ?>">

			<?php if ( $show_toggle ) : ?>
			<div class="hbh-toggle-container">
				<div class="hbh-toggle-wrap">
					<?php foreach ( $periods as $p_index => $period ) :
						$is_first  = ( 0 === $p_index );
						$btn_class = 'hbh-toggle-btn' . ( $is_first ? ' active' : '' );
					?>
					<button
						class="<?php echo esc_attr( $btn_class ); ?>"
						data-period-index="<?php echo esc_attr( $p_index ); ?>"
						data-target="<?php echo esc_attr( $widget_id ); ?>"
					>
						<?php echo esc_html( $period['period_label'] ?: 'Period ' . ( $p_index + 1 ) ); ?>
						<?php if ( ! empty( $period['period_save_badge'] ) ) : ?>
						<span class="hbh-save-badge"><?php echo esc_html( $period['period_save_badge'] ); ?></span>
						<?php endif; ?>
					</button>
					<?php endforeach; ?>
				</div>
			</div>
			<?php endif; ?>

			<?php foreach ( $periods as $p_index => $period ) :
				// Filter plans that belong to this period (1-based index from user).
				$period_number = $p_index + 1;
				$period_plans  = array_filter( $all_plans, function( $plan ) use ( $period_number ) {
					return intval( $plan['plan_period_index'] ?? 1 ) === $period_number;
				} );

				// First period is visible; rest are hidden until toggled.
				$display = ( 0 === $p_index ) ? 'grid' : 'none';
			?>
			<div
				class="hbh-pricing-grid hbh-period-group hbh-period-<?php echo esc_attr( $p_index ); ?>"
				style="grid-template-columns: <?php echo esc_attr( $grid_cols ); ?>; display: <?php echo esc_attr( $display ); ?>;"
			>
				<?php foreach ( $period_plans as $plan ) : ?>
					<?php $this->render_plan_card( $plan ); ?>
				<?php endforeach; ?>
			</div>
			<?php endforeach; ?>

			<?php if ( ! empty( $s['footer_note'] ) ) : ?>
			<p class="hbh-pricing-footer-note"><?php echo esc_html( $s['footer_note'] ); ?></p>
			<?php endif; ?>

		</div>
		<?php
	}

	private function render_plan_card( $plan ) {
		$is_featured = 'yes' === ( $plan['plan_featured'] ?? '' );
		$show_button = 'no'  !== ( $plan['show_button']   ?? 'yes' );
		$features    = [];

		if ( ! empty( $plan['plan_features'] ) ) {
			$decoded = json_decode( $plan['plan_features'], true );
			if ( is_array( $decoded ) ) {
				$features = $decoded;
			}
		}

		$card_class = 'hbh-plan-card' . ( $is_featured ? ' featured' : '' );
		?>
		<div class="<?php echo esc_attr( $card_class ); ?>">

			<?php if ( $is_featured && ! empty( $plan['plan_badge_text'] ) ) : ?>
			<div class="hbh-plan-badge"><?php echo esc_html( $plan['plan_badge_text'] ); ?></div>
			<?php endif; ?>

			<p class="hbh-plan-name"><?php echo esc_html( $plan['plan_name'] ?? '' ); ?></p>

			<div class="hbh-plan-price-row">
				<span class="hbh-plan-price"><?php echo esc_html( $plan['plan_price'] ?? '' ); ?></span>
				<span class="hbh-plan-period"><?php echo esc_html( $plan['plan_period'] ?? '' ); ?></span>
			</div>

			<p class="hbh-plan-subtitle"><?php echo esc_html( $plan['plan_subtitle'] ?? '' ); ?></p>

			<div class="hbh-plan-divider"></div>

			<div class="hbh-plan-features">
				<?php foreach ( $features as $feat ) :
					$included   = 'yes' === ( $feat['included'] ?? 'yes' );
					$item_class = 'hbh-feature-item' . ( $included ? '' : ' excluded' );
					$icon_class = 'hbh-feature-icon ' . ( $included ? 'check' : 'cross' );
				?>
				<div class="<?php echo esc_attr( $item_class ); ?>">
					<div class="<?php echo esc_attr( $icon_class ); ?>">
						<?php if ( $included ) : ?>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
						<?php else : ?>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
						<?php endif; ?>
					</div>
					<span class="hbh-feature-text"><?php echo esc_html( $feat['text'] ?? '' ); ?></span>
				</div>
				<?php endforeach; ?>
			</div>

			<?php if ( $show_button ) : ?>
			<a href="<?php echo esc_url( $plan['plan_btn_url'] ?? '#' ); ?>" class="hbh-plan-btn">
				<?php echo esc_html( $plan['plan_btn_text'] ?? 'Get Started' ); ?>
				<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
			</a>
			<?php endif; ?>

		</div>
		<?php
	}

	protected function content_template() {}
}
