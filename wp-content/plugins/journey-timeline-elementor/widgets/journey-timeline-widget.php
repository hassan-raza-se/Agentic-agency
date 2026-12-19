<?php
/**
 * Journey Timeline Widget
 *
 * @package JTW
 */

namespace JTW;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Journey_Timeline_Widget
 */
class Journey_Timeline_Widget extends \Elementor\Widget_Base {

	/* ── Identity ──────────────────────────────────────────────────────── */

	public function get_name()       { return 'journey_timeline'; }
	public function get_title()      { return esc_html__( 'Journey Timeline', 'journey-timeline' ); }
	public function get_icon()       { return 'eicon-time-line'; }
	public function get_categories() { return [ 'general' ]; }
	public function get_keywords()   { return [ 'timeline', 'journey', 'history', 'milestones', 'steps' ]; }

	/* ── Controls ──────────────────────────────────────────────────────── */

	protected function register_controls() {

		/* ════════════════════════════════════════════════════════════════
		   CONTENT TAB
		════════════════════════════════════════════════════════════════ */

		/* ── Section Header ── */
		$this->start_controls_section( 'section_header', [
			'label' => esc_html__( 'Section Header', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$this->add_control( 'show_label', [
			'label'        => esc_html__( 'Show Label Pill', 'journey-timeline' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'label_on'     => esc_html__( 'Yes', 'journey-timeline' ),
			'label_off'    => esc_html__( 'No', 'journey-timeline' ),
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'label_text', [
			'label'     => esc_html__( 'Label Text', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::TEXT,
			'default'   => esc_html__( 'Our Journey', 'journey-timeline' ),
			'condition' => [ 'show_label' => 'yes' ],
		] );

		$this->add_control( 'show_heading', [
			'label'        => esc_html__( 'Show Heading', 'journey-timeline' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'heading_text', [
			'label'     => esc_html__( 'Heading', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::TEXT,
			'default'   => esc_html__( 'How we got here', 'journey-timeline' ),
			'condition' => [ 'show_heading' => 'yes' ],
		] );

		$this->add_control( 'heading_tag', [
			'label'   => esc_html__( 'Heading HTML Tag', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'DIV' ],
			'default' => 'h2',
			'condition' => [ 'show_heading' => 'yes' ],
		] );

		$this->end_controls_section();

		/* ── Timeline Items (Repeater) ── */
		$this->start_controls_section( 'section_items', [
			'label' => esc_html__( 'Timeline Items', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
		] );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control( 'item_year', [
			'label'   => esc_html__( 'Year / Date', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => '2021',
		] );

		$repeater->add_control( 'item_title', [
			'label'   => esc_html__( 'Title', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => esc_html__( 'Milestone Title', 'journey-timeline' ),
		] );

		$repeater->add_control( 'item_desc', [
			'label'   => esc_html__( 'Description', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::TEXTAREA,
			'rows'    => 3,
			'default' => esc_html__( 'Describe this milestone in a few meaningful words.', 'journey-timeline' ),
		] );

		$repeater->add_control( 'item_accent_color', [
			'label'   => esc_html__( 'Accent Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#1A7FE8',
		] );

		/* Divider */
		$repeater->add_control( 'icon_divider', [
			'type' => \Elementor\Controls_Manager::DIVIDER,
		] );

		$repeater->add_control( 'item_icon_type', [
			'label'   => esc_html__( 'Icon Type', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'options' => [
				'icon_library' => esc_html__( 'Icon Library (Font Awesome)', 'journey-timeline' ),
				'svg'          => esc_html__( 'SVG File Upload', 'journey-timeline' ),
				'none'         => esc_html__( 'No Icon', 'journey-timeline' ),
			],
			'default' => 'icon_library',
		] );

		$repeater->add_control( 'item_icon', [
			'label'     => esc_html__( 'Icon', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::ICONS,
			'default'   => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ],
			'condition' => [ 'item_icon_type' => 'icon_library' ],
		] );

		$repeater->add_control( 'item_svg', [
			'label'      => esc_html__( 'SVG / Image File', 'journey-timeline' ),
			'type'       => \Elementor\Controls_Manager::MEDIA,
			'media_type' => 'image',
			'condition'  => [ 'item_icon_type' => 'svg' ],
		] );

		$this->add_control( 'timeline_items', [
			'label'       => esc_html__( 'Items', 'journey-timeline' ),
			'type'        => \Elementor\Controls_Manager::REPEATER,
			'fields'      => $repeater->get_controls(),
			'default'     => [
				[
					'item_year'         => '2021',
					'item_title'        => 'Founded in Lahore',
					'item_desc'         => 'Started as a 2-person design studio with a clear mission: make great design accessible to every startup.',
					'item_accent_color' => '#1A7FE8',
					'item_icon_type'    => 'icon_library',
					'item_icon'         => [ 'value' => 'fas fa-rocket', 'library' => 'fa-solid' ],
				],
				[
					'item_year'         => '2022',
					'item_title'        => 'First 10 Clients',
					'item_desc'         => 'Delivered our first 10 successful projects and expanded to development services.',
					'item_accent_color' => '#7C3AED',
					'item_icon_type'    => 'icon_library',
					'item_icon'         => [ 'value' => 'fas fa-bullseye', 'library' => 'fa-solid' ],
				],
				[
					'item_year'         => '2023',
					'item_title'        => 'Going Global',
					'item_desc'         => 'Reached clients in 10+ countries. Built dedicated teams for SaaS, mobile, and AI products.',
					'item_accent_color' => '#0891B2',
					'item_icon_type'    => 'icon_library',
					'item_icon'         => [ 'value' => 'fas fa-globe', 'library' => 'fa-solid' ],
				],
				[
					'item_year'         => '2024',
					'item_title'        => 'AI Integration',
					'item_desc'         => 'Launched our AI-powered product division. Helped 20+ startups ship AI features in record time.',
					'item_accent_color' => '#059669',
					'item_icon_type'    => 'icon_library',
					'item_icon'         => [ 'value' => 'fas fa-microchip', 'library' => 'fa-solid' ],
				],
				[
					'item_year'         => '2025',
					'item_title'        => '50+ Happy Founders',
					'item_desc'         => '100+ projects delivered. 15+ countries. 4.9★ rating. Growing faster than ever.',
					'item_accent_color' => '#F59E0B',
					'item_icon_type'    => 'icon_library',
					'item_icon'         => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
				],
			],
			'title_field' => '{{{ item_year }}} — {{{ item_title }}}',
		] );

		$this->end_controls_section();

		/* ════════════════════════════════════════════════════════════════
		   STYLE TAB
		════════════════════════════════════════════════════════════════ */

		/* ── Section / Wrapper ── */
		$this->start_controls_section( 'style_section', [
			'label' => esc_html__( 'Section', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'section_bg', [
			'label'     => esc_html__( 'Background Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#F8FAFC',
			'selectors' => [ '{{WRAPPER}} .jtw-section' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_responsive_control( 'section_padding', [
			'label'      => esc_html__( 'Section Padding', 'journey-timeline' ),
			'type'       => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px', 'em', '%' ],
			'default'    => [
				'top'    => '96', 'right'  => '80',
				'bottom' => '96', 'left'   => '80', 'unit' => 'px',
			],
			'tablet_default' => [
				'top'    => '64', 'right'  => '40',
				'bottom' => '64', 'left'   => '40', 'unit' => 'px',
			],
			'mobile_default' => [
				'top'    => '52', 'right'  => '16',
				'bottom' => '52', 'left'   => '16', 'unit' => 'px',
			],
			'selectors'  => [ '{{WRAPPER}} .jtw-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'content_max_width', [
			'label'      => esc_html__( 'Content Max Width', 'journey-timeline' ),
			'type'       => \Elementor\Controls_Manager::SLIDER,
			'size_units' => [ 'px', '%' ],
			'range'      => [ 'px' => [ 'min' => 600, 'max' => 1800 ] ],
			'default'    => [ 'size' => 1200, 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .jtw-inner' => 'max-width: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* ── Label Pill ── */
		$this->start_controls_section( 'style_label', [
			'label'     => esc_html__( 'Label Pill', 'journey-timeline' ),
			'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
			'condition' => [ 'show_label' => 'yes' ],
		] );

		$this->add_control( 'label_bg', [
			'label'     => esc_html__( 'Background', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#EFF6FF',
			'selectors' => [ '{{WRAPPER}} .jtw-pill' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'label_border_col', [
			'label'     => esc_html__( 'Border Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#DBEAFE',
			'selectors' => [ '{{WRAPPER}} .jtw-pill' => 'border-color: {{VALUE}};' ],
		] );

		$this->add_control( 'label_dot_col', [
			'label'     => esc_html__( 'Dot Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#1A7FE8',
			'selectors' => [ '{{WRAPPER}} .jtw-pill-dot' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'label_text_col', [
			'label'     => esc_html__( 'Text Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#1A7FE8',
			'selectors' => [ '{{WRAPPER}} .jtw-pill span' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
			'name'     => 'label_typo',
			'selector' => '{{WRAPPER}} .jtw-pill span',
		] );

		$this->add_responsive_control( 'label_margin_bottom', [
			'label'     => esc_html__( 'Margin Bottom', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
			'default'   => [ 'size' => 20, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-pill' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* ── Heading ── */
		$this->start_controls_section( 'style_heading', [
			'label'     => esc_html__( 'Heading', 'journey-timeline' ),
			'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
			'condition' => [ 'show_heading' => 'yes' ],
		] );

		$this->add_control( 'heading_color', [
			'label'     => esc_html__( 'Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#0F172A',
			'selectors' => [ '{{WRAPPER}} .jtw-heading' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
			'name'     => 'heading_typo',
			'selector' => '{{WRAPPER}} .jtw-heading',
		] );

		$this->add_responsive_control( 'header_bottom_margin', [
			'label'     => esc_html__( 'Header Margin Bottom', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
			'default'   => [ 'size' => 64, 'unit' => 'px' ],
			'tablet_default' => [ 'size' => 48, 'unit' => 'px' ],
			'mobile_default' => [ 'size' => 36, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-header' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* ── Timeline Line ── */
		$this->start_controls_section( 'style_line', [
			'label' => esc_html__( 'Timeline Line', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'line_width', [
			'label'     => esc_html__( 'Line Width', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 1, 'max' => 10 ] ],
			'default'   => [ 'size' => 2, 'unit' => 'px' ],
		] );

		$this->add_control( 'line_grad_start', [
			'label'   => esc_html__( 'Gradient — Top Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => 'rgba(26,127,232,0.30)',
		] );

		$this->add_control( 'line_grad_mid', [
			'label'   => esc_html__( 'Gradient — Mid Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => 'rgba(124,58,237,0.30)',
		] );

		$this->add_control( 'line_grad_end', [
			'label'   => esc_html__( 'Gradient — Bottom Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => 'rgba(26,127,232,0.30)',
		] );

		$this->end_controls_section();

		/* ── Items Layout ── */
		$this->start_controls_section( 'style_layout', [
			'label' => esc_html__( 'Items Layout', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_responsive_control( 'items_gap', [
			'label'     => esc_html__( 'Gap Between Items', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 12, 'max' => 120 ] ],
			'default'   => [ 'size' => 48, 'unit' => 'px' ],
			'tablet_default' => [ 'size' => 36, 'unit' => 'px' ],
			'mobile_default' => [ 'size' => 20, 'unit' => 'px' ],
		] );

		$this->add_control( 'mobile_breakpoint', [
			'label'   => esc_html__( 'Mobile Layout Breakpoint (px)', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::NUMBER,
			'default' => 767,
			'min'     => 320,
			'max'     => 1200,
		] );

		$this->end_controls_section();

		/* ── Card ── */
		$this->start_controls_section( 'style_card', [
			'label' => esc_html__( 'Card', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_bg', [
			'label'     => esc_html__( 'Background', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#FFFFFF',
			'selectors' => [ '{{WRAPPER}} .jtw-card' => 'background-color: {{VALUE}};' ],
		] );

		$this->add_control( 'card_border_color', [
			'label'     => esc_html__( 'Border Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#E2E8F0',
			'selectors' => [ '{{WRAPPER}} .jtw-card' => 'border-color: {{VALUE}};' ],
		] );

		$this->add_control( 'card_border_width', [
			'label'     => esc_html__( 'Border Width', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 8 ] ],
			'default'   => [ 'size' => 1, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-card' => 'border-width: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_control( 'card_border_radius', [
			'label'     => esc_html__( 'Border Radius', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
			'default'   => [ 'size' => 20, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-card' => 'border-radius: {{SIZE}}{{UNIT}};' ],
		] );

		$this->add_responsive_control( 'card_padding', [
			'label'      => esc_html__( 'Card Padding', 'journey-timeline' ),
			'type'       => \Elementor\Controls_Manager::DIMENSIONS,
			'size_units' => [ 'px' ],
			'default'    => [ 'top' => '28', 'right' => '32', 'bottom' => '28', 'left' => '32', 'unit' => 'px' ],
			'mobile_default' => [ 'top' => '16', 'right' => '18', 'bottom' => '16', 'left' => '18', 'unit' => 'px' ],
			'selectors'  => [ '{{WRAPPER}} .jtw-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Box_Shadow::get_type(), [
			'name'     => 'card_shadow',
			'selector' => '{{WRAPPER}} .jtw-card',
			'fields_options' => [
				'box_shadow_type' => [ 'default' => 'yes' ],
				'box_shadow'      => [
					'default' => [
						'horizontal' => 0, 'vertical' => 2,
						'blur' => 16, 'spread' => 0,
						'color' => 'rgba(0,0,0,0.05)',
					],
				],
			],
		] );

		$this->add_control( 'card_hover_lift', [
			'label'        => esc_html__( 'Hover Lift Effect', 'journey-timeline' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->end_controls_section();

		/* ── Year Label ── */
		$this->start_controls_section( 'style_year', [
			'label' => esc_html__( 'Year / Date Label', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'year_use_accent', [
			'label'        => esc_html__( 'Auto-colour from Item Accent', 'journey-timeline' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'year_color_override', [
			'label'     => esc_html__( 'Color Override', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'condition' => [ 'year_use_accent!' => 'yes' ],
			'selectors' => [ '{{WRAPPER}} .jtw-year' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
			'name'     => 'year_typo',
			'selector' => '{{WRAPPER}} .jtw-year',
		] );

		$this->add_responsive_control( 'year_margin_bottom', [
			'label'     => esc_html__( 'Margin Bottom', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
			'default'   => [ 'size' => 6, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-year' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* ── Card Title ── */
		$this->start_controls_section( 'style_card_title', [
			'label' => esc_html__( 'Card Title', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_title_color', [
			'label'     => esc_html__( 'Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#0F172A',
			'selectors' => [ '{{WRAPPER}} .jtw-card-title' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
			'name'     => 'card_title_typo',
			'selector' => '{{WRAPPER}} .jtw-card-title',
		] );

		$this->add_responsive_control( 'card_title_margin_bottom', [
			'label'     => esc_html__( 'Margin Bottom', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
			'default'   => [ 'size' => 8, 'unit' => 'px' ],
			'selectors' => [ '{{WRAPPER}} .jtw-card-title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
		] );

		$this->end_controls_section();

		/* ── Card Description ── */
		$this->start_controls_section( 'style_card_desc', [
			'label' => esc_html__( 'Card Description', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'card_desc_color', [
			'label'     => esc_html__( 'Color', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#64748B',
			'selectors' => [ '{{WRAPPER}} .jtw-card-desc' => 'color: {{VALUE}};' ],
		] );

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
			'name'     => 'card_desc_typo',
			'selector' => '{{WRAPPER}} .jtw-card-desc',
		] );

		$this->add_control( 'card_desc_line_height', [
			'label'     => esc_html__( 'Line Height', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'range'     => [ 'px' => [ 'min' => 1, 'max' => 3, 'step' => 0.05 ] ],
			'default'   => [ 'size' => 1.7 ],
			'selectors' => [ '{{WRAPPER}} .jtw-card-desc' => 'line-height: {{SIZE}};' ],
		] );

		$this->end_controls_section();

		/* ── Icon Node ── */
		$this->start_controls_section( 'style_node', [
			'label' => esc_html__( 'Icon Node', 'journey-timeline' ),
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		] );

		$this->add_control( 'node_size_desktop', [
			'label'     => esc_html__( 'Node Size — Desktop', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 32, 'max' => 100 ] ],
			'default'   => [ 'size' => 48, 'unit' => 'px' ],
		] );

		$this->add_control( 'node_size_mobile', [
			'label'     => esc_html__( 'Node Size — Mobile', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 28, 'max' => 72 ] ],
			'default'   => [ 'size' => 42, 'unit' => 'px' ],
		] );

		$this->add_control( 'node_icon_size', [
			'label'     => esc_html__( 'Icon / SVG Size', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 10, 'max' => 50 ] ],
			'default'   => [ 'size' => 20, 'unit' => 'px' ],
		] );

		$this->add_control( 'node_icon_color', [
			'label'   => esc_html__( 'Icon Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#FFFFFF',
		] );

		$this->add_control( 'node_border_width', [
			'label'     => esc_html__( 'Border Width', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::SLIDER,
			'size_units'=> [ 'px' ],
			'range'     => [ 'px' => [ 'min' => 0, 'max' => 10 ] ],
			'default'   => [ 'size' => 3, 'unit' => 'px' ],
		] );

		$this->add_control( 'node_border_color', [
			'label'   => esc_html__( 'Border Color', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#F8FAFC',
		] );

		$this->add_control( 'node_use_accent_bg', [
			'label'        => esc_html__( 'Use Item Accent as Background', 'journey-timeline' ),
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		] );

		$this->add_control( 'node_bg_override', [
			'label'     => esc_html__( 'Background Override', 'journey-timeline' ),
			'type'      => \Elementor\Controls_Manager::COLOR,
			'default'   => '#1A7FE8',
			'condition' => [ 'node_use_accent_bg!' => 'yes' ],
		] );

		$this->add_control( 'node_shadow_opacity', [
			'label'   => esc_html__( 'Shadow Opacity (0–100)', 'journey-timeline' ),
			'type'    => \Elementor\Controls_Manager::SLIDER,
			'range'   => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
			'default' => [ 'size' => 31 ],
		] );

		$this->end_controls_section();
	}

	/* ── Render ─────────────────────────────────────────────────────── */

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		/* ── Pull scalar settings with sane fallbacks ── */
		$node_d          = (int) ( $s['node_size_desktop']['size']   ?? 48 );
		$node_m          = (int) ( $s['node_size_mobile']['size']    ?? 42 );
		$icon_sz         = (int) ( $s['node_icon_size']['size']      ?? 20 );
		$node_bw         = (int) ( $s['node_border_width']['size']   ?? 3  );
		$node_bc         = ! empty( $s['node_border_color'] )  ? $s['node_border_color']  : '#F8FAFC';
		$node_icon_col   = ! empty( $s['node_icon_color'] )    ? $s['node_icon_color']    : '#FFFFFF';
		$node_bg_ovr     = ! empty( $s['node_bg_override'] )   ? $s['node_bg_override']   : '#1A7FE8';
		$use_accent_bg   = ( $s['node_use_accent_bg'] ?? 'yes' ) === 'yes';
		$use_accent_year = ( $s['year_use_accent']    ?? 'yes' ) === 'yes';
		$shadow_op       = (float) ( $s['node_shadow_opacity']['size'] ?? 31 ) / 100;
		$card_hover_lift = ( $s['card_hover_lift']    ?? 'yes' ) === 'yes';

		$gap_d = (int) ( $s['items_gap']['size']          ?? 48 );
		$gap_t = (int) ( $s['items_gap_tablet']['size']   ?? 36 );
		$gap_m = (int) ( $s['items_gap_mobile']['size']   ?? 20 );

		$lw    = (int) ( $s['line_width']['size']         ?? 2  );
		$lg_s  = ! empty( $s['line_grad_start'] ) ? $s['line_grad_start'] : 'rgba(26,127,232,0.30)';
		$lg_m  = ! empty( $s['line_grad_mid'] )   ? $s['line_grad_mid']   : 'rgba(124,58,237,0.30)';
		$lg_e  = ! empty( $s['line_grad_end'] )   ? $s['line_grad_end']   : 'rgba(26,127,232,0.30)';

		$bp    = (int) ( $s['mobile_breakpoint'] ?? 767 );

		/* card width on desktop = 50% minus half-node minus gap spacing */
		$half_node = $node_d / 2;
		$card_gap  = 28; /* fixed breathing room between card edge and centre line */

		?>
		<style>
		/* ── Base ───────────────────────────────────── */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-section   { width: 100%; box-sizing: border-box; }
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-inner     { margin: 0 auto; box-sizing: border-box; }
		#jtw-<?php echo esc_attr( $id ); ?> *               { box-sizing: border-box; }

		/* ── Header ─────────────────────────────────── */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-header    { text-align: center; }
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-pill      {
			display: inline-flex; align-items: center; gap: 7px;
			padding: 5px 16px; border-radius: 9999px; border: 1px solid #DBEAFE;
			background-color: #EFF6FF; margin-bottom: 20px;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-pill-dot  {
			width: 6px; height: 6px; border-radius: 50%;
			background-color: #1A7FE8; flex-shrink: 0;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-pill span {
			font-size: 11px; font-weight: 700; color: #1A7FE8;
			letter-spacing: 0.1em; text-transform: uppercase; line-height: 1;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-heading   {
			font-size: clamp(26px, 4vw, 40px); font-weight: 700;
			color: #0F172A; margin: 0; letter-spacing: -0.01em;
		}

		/* ── Timeline wrap ──────────────────────────── */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-wrap      { position: relative; }

		/* Central line */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-line      {
			position: absolute; top: 0; bottom: 0;
			left: 50%; transform: translateX(-50%);
			width: <?php echo $lw; ?>px;
			background: linear-gradient(to bottom, <?php echo esc_attr( $lg_s ); ?>, <?php echo esc_attr( $lg_m ); ?>, <?php echo esc_attr( $lg_e ); ?>);
			border-radius: 9999px; pointer-events: none;
		}

		/* Items list */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-items     {
			display: flex; flex-direction: column; gap: <?php echo $gap_d; ?>px;
		}

		/* Row */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-row       { display: flex; align-items: center; position: relative; }
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-row.left  { justify-content: flex-start; }
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-row.right { justify-content: flex-end; }

		/* Card */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-card      {
			width: calc(50% - <?php echo ( $half_node + $card_gap ); ?>px);
			background-color: #fff; border: 1px solid #E2E8F0; border-style: solid;
			border-radius: 20px; padding: 28px 32px;
			box-shadow: 0 2px 16px rgba(0,0,0,.05);
			transition: box-shadow .25s ease, transform .25s ease;
			position: relative;
		}
		<?php if ( $card_hover_lift ) : ?>
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-card:hover {
			transform: translateY(-2px);
		}
		<?php endif; ?>

		/* Year */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-year      {
			display: block; font-size: 11px; font-weight: 700;
			letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 6px;
		}
		/* Card Title */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-card-title {
			font-size: 18px; font-weight: 700; color: #0F172A; margin: 0 0 8px;
		}
		/* Card Desc */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-card-desc {
			font-size: 14px; color: #64748B; margin: 0; line-height: 1.7;
		}

		/* Node */
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-node      {
			position: absolute; left: 50%; transform: translateX(-50%);
			width: <?php echo $node_d; ?>px; height: <?php echo $node_d; ?>px;
			border-radius: 50%; display: flex; align-items: center; justify-content: center;
			border: <?php echo $node_bw; ?>px solid <?php echo esc_attr( $node_bc ); ?>;
			z-index: 2; flex-shrink: 0; overflow: hidden;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-node i   {
			font-size: <?php echo $icon_sz; ?>px !important;
			color: <?php echo esc_attr( $node_icon_col ); ?> !important;
			line-height: 1;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-node svg  {
			width: <?php echo $icon_sz; ?>px; height: <?php echo $icon_sz; ?>px;
			color: <?php echo esc_attr( $node_icon_col ); ?>;
		}
		#jtw-<?php echo esc_attr( $id ); ?> .jtw-node img  {
			width: <?php echo $icon_sz; ?>px; height: <?php echo $icon_sz; ?>px;
			object-fit: contain;
		}

		/* ── Mobile ─────────────────────────────────── */
		@media (max-width: <?php echo $bp; ?>px) {
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-items   { gap: <?php echo $gap_m; ?>px; }
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-line    {
				left: <?php echo (int)( $node_m / 2 ); ?>px;
				transform: none;
			}
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-row,
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-row.left,
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-row.right {
				justify-content: flex-start; align-items: flex-start; gap: 14px;
			}
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-node   {
				position: relative; left: auto; transform: none;
				flex-shrink: 0; margin-top: 4px;
				width: <?php echo $node_m; ?>px; height: <?php echo $node_m; ?>px;
			}
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-card   {
				width: auto; flex: 1;
			}
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-card-title { font-size: 16px; }
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-card-desc  { font-size: 13px; }
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-year        { font-size: 10px; }
		}

		/* ── Tablet ─────────────────────────────────── */
		@media (min-width: <?php echo ( $bp + 1 ); ?>px) and (max-width: 1024px) {
			#jtw-<?php echo esc_attr( $id ); ?> .jtw-items { gap: <?php echo $gap_t; ?>px; }
		}
		</style>

		<div id="jtw-<?php echo esc_attr( $id ); ?>">
			<div class="jtw-section">
				<div class="jtw-inner">

					<?php if ( 'yes' === $s['show_label'] || 'yes' === $s['show_heading'] ) : ?>
					<div class="jtw-header">
						<?php if ( 'yes' === $s['show_label'] && ! empty( $s['label_text'] ) ) : ?>
						<div class="jtw-pill">
							<div class="jtw-pill-dot"></div>
							<span><?php echo esc_html( $s['label_text'] ); ?></span>
						</div>
						<?php endif; ?>

						<?php if ( 'yes' === $s['show_heading'] && ! empty( $s['heading_text'] ) ) : ?>
						<<?php echo esc_html( $s['heading_tag'] ?? 'h2' ); ?> class="jtw-heading">
							<?php echo esc_html( $s['heading_text'] ); ?>
						</<?php echo esc_html( $s['heading_tag'] ?? 'h2' ); ?>>
						<?php endif; ?>
					</div>
					<?php endif; ?>

					<div class="jtw-wrap">
						<div class="jtw-line"></div>
						<div class="jtw-items">
							<?php foreach ( $s['timeline_items'] as $i => $item ) :
								$accent   = ! empty( $item['item_accent_color'] ) ? $item['item_accent_color'] : '#1A7FE8';
								$node_bg  = $use_accent_bg ? $accent : $node_bg_ovr;
								$rgb      = $this->hex_to_rgb( $accent );
								$shadow   = sprintf( '0 4px 18px rgba(%s,%.2f)', $rgb, $shadow_op );
								$row_dir  = ( $i % 2 === 0 ) ? 'left' : 'right';
								$year_col = $use_accent_year ? 'color:' . esc_attr( $accent ) . ';' : '';
								$hover_sh = sprintf( 'rgba(%s,0.12) 0px 8px 32px', $rgb );
							?>
							<div class="jtw-row <?php echo esc_attr( $row_dir ); ?>"
							     data-hover-shadow="<?php echo esc_attr( $hover_sh ); ?>"
							     data-hover-lift="<?php echo $card_hover_lift ? '1' : '0'; ?>">

								<!-- Card -->
								<div class="jtw-card">
									<span class="jtw-year" style="<?php echo $year_col; ?>">
										<?php echo esc_html( $item['item_year'] ); ?>
									</span>
									<div class="jtw-card-title">
										<?php echo esc_html( $item['item_title'] ); ?>
									</div>
									<p class="jtw-card-desc">
										<?php echo esc_html( $item['item_desc'] ); ?>
									</p>
								</div>

								<!-- Node -->
								<div class="jtw-node"
								     style="background-color:<?php echo esc_attr( $node_bg ); ?>;box-shadow:<?php echo esc_attr( $shadow ); ?>;">
									<?php
									$type = $item['item_icon_type'] ?? 'icon_library';
									if ( 'svg' === $type && ! empty( $item['item_svg']['url'] ) ) {
										/* SVG/image file */
										$ext = strtolower( pathinfo( $item['item_svg']['url'], PATHINFO_EXTENSION ) );
										if ( 'svg' === $ext ) {
											/* Inline the SVG so CSS colour applies */
											$svg_path = get_attached_file( $item['item_svg']['id'] ?? 0 );
											if ( $svg_path && file_exists( $svg_path ) ) {
												$svg_raw = file_get_contents( $svg_path );
												/* Force stroke/fill to currentColor */
												$svg_raw = preg_replace( '/\s(stroke|fill)="(?!none)[^"]*"/', '', $svg_raw );
												$svg_raw = str_replace( '<svg ', '<svg style="color:' . esc_attr( $node_icon_col ) . ';width:' . $icon_sz . 'px;height:' . $icon_sz . 'px;" ', $svg_raw );
												echo $svg_raw; // phpcs:ignore WordPress.Security.EscapeOutput
											} else {
												echo '<img src="' . esc_url( $item['item_svg']['url'] ) . '" alt="" style="width:' . $icon_sz . 'px;height:' . $icon_sz . 'px;object-fit:contain;" />';
											}
										} else {
											echo '<img src="' . esc_url( $item['item_svg']['url'] ) . '" alt="" style="width:' . $icon_sz . 'px;height:' . $icon_sz . 'px;object-fit:contain;" />';
										}
									} elseif ( 'icon_library' === $type && ! empty( $item['item_icon']['value'] ) ) {
										\Elementor\Icons_Manager::render_icon(
											$item['item_icon'],
											[ 'aria-hidden' => 'true', 'style' => 'color:' . esc_attr( $node_icon_col ) . ';font-size:' . $icon_sz . 'px;' ]
										);
									}
									?>
								</div>
							</div>
							<?php endforeach; ?>
						</div>
					</div>

				</div><!-- .jtw-inner -->
			</div><!-- .jtw-section -->
		</div><!-- #jtw-ID -->

		<script>
		(function () {
			var wrap = document.getElementById('jtw-<?php echo esc_js( $id ); ?>');
			if (!wrap) return;
			wrap.querySelectorAll('.jtw-row').forEach(function (row) {
				var card    = row.querySelector('.jtw-card');
				if (!card) return;
				var hShadow = row.getAttribute('data-hover-shadow') || '';
				var hLift   = row.getAttribute('data-hover-lift') === '1';
				card.addEventListener('mouseenter', function () {
					if (hShadow) this.style.boxShadow = hShadow;
					if (hLift)   this.style.transform = 'translateY(-2px)';
				});
				card.addEventListener('mouseleave', function () {
					this.style.boxShadow = '';
					this.style.transform = '';
				});
			});
		}());
		</script>
		<?php
	}

	/* ── Helpers ────────────────────────────────────────────────────── */

	/**
	 * Convert a hex colour to an "R,G,B" string for rgba() usage.
	 */
	private function hex_to_rgb( string $hex ): string {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		return implode( ',', [
			hexdec( substr( $hex, 0, 2 ) ),
			hexdec( substr( $hex, 2, 2 ) ),
			hexdec( substr( $hex, 4, 2 ) ),
		] );
	}
}
