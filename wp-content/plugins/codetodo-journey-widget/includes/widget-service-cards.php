<?php
/**
 * CodeTodo Service Cards — Elementor Widget
 * Mirrors the React ServicesSection component 100%:
 * 3D tilt cards, View All / Show Less toggle, aurora bg,
 * CTA pill with avatars, full per-card style controls.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CodeTodo_Service_Cards_Widget extends Widget_Base {

    public function get_name()       { return 'codetodo_service_cards'; }
    public function get_title()      { return __( 'Service Cards', 'codetodo-journey' ); }
    public function get_icon()       { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords()   { return [ 'services', 'cards', 'grid', 'codetodo' ]; }

    protected function register_controls() {

        /* ═══════════════════════════════════════════════════
           TAB: CONTENT
        ═══════════════════════════════════════════════════ */

        /* ── Section Header ── */
        $this->start_controls_section( 'section_header', [
            'label' => __( 'Section Header', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_header', [
            'label'        => __( 'Show Header', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'label_on'     => __( 'Yes', 'codetodo-journey' ),
            'label_off'    => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'label_text', [
            'label'     => __( 'Badge / Label Text', 'codetodo-journey' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => 'WHAT DO YOU NEED HELP WITH?',
            'condition' => [ 'show_header' => 'yes' ],
        ] );

        $this->add_control( 'heading_text', [
            'label'       => __( 'Heading', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 3,
            'default'     => 'Our strength lies in putting humans at the center of everything we design and build.',
            'label_block' => true,
            'condition'   => [ 'show_header' => 'yes' ],
        ] );

        $this->add_control( 'heading_highlight_word', [
            'label'       => __( 'Highlighted Word in Heading', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => 'humans',
            'description' => __( 'This word gets gradient highlight. Must match exactly.', 'codetodo-journey' ),
            'condition'   => [ 'show_header' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Service Cards Repeater ── */
        $this->start_controls_section( 'section_cards', [
            'label' => __( 'Service Cards', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $cards_repeater = new Repeater();

        $cards_repeater->add_control( 'card_title', [
            'label'   => __( 'Card Title', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'Design',
        ] );

        $cards_repeater->add_control( 'card_description', [
            'label'   => __( 'Card Description', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXTAREA,
            'rows'    => 3,
            'default' => 'Our core UX process ensures that your users smile while using your product.',
        ] );

        $cards_repeater->add_control( 'card_accent_color', [
            'label'   => __( 'Accent Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $cards_repeater->add_control( 'services_visible_count', [
            'label'       => __( 'Services Visible by Default', 'codetodo-journey' ),
            'type'        => Controls_Manager::SLIDER,
            'size_units'  => [ 'px' ],
            'range'       => [ 'px' => [ 'min' => 1, 'max' => 20 ] ],
            'default'     => [ 'unit' => 'px', 'size' => 5 ],
            'description' => __( 'How many services show before "View All" button.', 'codetodo-journey' ),
        ] );

        /* ── Per-Card Services Repeater (nested) ── */
        $services_repeater = new Repeater();

        $services_repeater->add_control( 'service_name', [
            'label'   => __( 'Service Name', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'UX RESEARCH',
        ] );

        $services_repeater->add_control( 'service_icon_svg', [
            'label'       => __( 'Icon SVG Code', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 3,
            'placeholder' => '<svg width="16" height="16" viewBox="0 0 24 24" ...></svg>',
            'description' => __( 'Paste SVG from lucide.dev. Use width="16" height="16".', 'codetodo-journey' ),
            'default'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
        ] );

        $cards_repeater->add_control( 'services', [
            'label'       => __( 'Services List', 'codetodo-journey' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $services_repeater->get_controls(),
            'default'     => [
                [
                    'service_name'     => 'UX RESEARCH',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
                ],
                [
                    'service_name'     => 'AI APP DESIGN',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 4.44-1.04z"/></svg>',
                ],
                [
                    'service_name'     => 'SAAS DESIGN',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',
                ],
                [
                    'service_name'     => 'MOBILE APP DESIGN',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>',
                ],
                [
                    'service_name'     => 'WEB DESIGN',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
                ],
                [
                    'service_name'     => 'LOGO & BRAND IDENTITY',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
                ],
                [
                    'service_name'     => 'AR & VR DESIGN',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>',
                ],
                [
                    'service_name'     => 'DESIGN SYSTEMS',
                    'service_icon_svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
                ],
            ],
            'title_field' => '{{{ service_name }}}',
        ] );

        $this->add_control( 'cards', [
            'label'   => __( 'Cards', 'codetodo-journey' ),
            'type'    => Controls_Manager::REPEATER,
            'fields'  => $cards_repeater->get_controls(),
            'default' => [
                [
                    'card_title'            => 'Design',
                    'card_description'      => 'Our core UX process ensures that your users smile while using your product, encouraging them to return and recommend it to others.',
                    'card_accent_color'     => '#1A7FE8',
                    'services_visible_count'=> [ 'unit' => 'px', 'size' => 5 ],
                ],
                [
                    'card_title'            => 'Development',
                    'card_description'      => 'We not only design great products but also help develop them to ensure they are as appealing and functional as intended.',
                    'card_accent_color'     => '#7C3AED',
                    'services_visible_count'=> [ 'unit' => 'px', 'size' => 5 ],
                ],
            ],
            'title_field' => '{{{ card_title }}}',
        ] );

        $this->end_controls_section();

        /* ── CTA Pill ── */
        $this->start_controls_section( 'section_cta', [
            'label' => __( 'CTA Button', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_cta', [
            'label'        => __( 'Show CTA Pill', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'cta_text', [
            'label'     => __( 'CTA Button Text', 'codetodo-journey' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => 'START YOUR PROJECT TODAY',
            'condition' => [ 'show_cta' => 'yes' ],
        ] );

        $this->add_control( 'cta_url', [
            'label'         => __( 'CTA URL', 'codetodo-journey' ),
            'type'          => Controls_Manager::URL,
            'placeholder'   => 'https://yoursite.com/contact',
            'default'       => [ 'url' => '#' ],
            'condition'     => [ 'show_cta' => 'yes' ],
        ] );

        $this->add_control( 'cta_sub_label', [
            'label'     => __( 'Sub Label (below button)', 'codetodo-journey' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => '9/15 Slots remaining for Q1 2025',
            'condition' => [ 'show_cta' => 'yes' ],
        ] );

        $this->add_control( 'show_avatars', [
            'label'        => __( 'Show Avatars on CTA', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
            'condition'    => [ 'show_cta' => 'yes' ],
        ] );

        /* Avatar URLs repeater */
        $av_repeater = new Repeater();
        $av_repeater->add_control( 'avatar_url', [
            'label'       => __( 'Avatar Image URL', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'placeholder' => 'https://…',
            'default'     => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face',
        ] );

        $this->add_control( 'avatars', [
            'label'     => __( 'Avatars', 'codetodo-journey' ),
            'type'      => Controls_Manager::REPEATER,
            'fields'    => $av_repeater->get_controls(),
            'default'   => [
                [ 'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face' ],
                [ 'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop&crop=face' ],
                [ 'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop&crop=face' ],
            ],
            'condition' => [ 'show_cta' => 'yes', 'show_avatars' => 'yes' ],
            'title_field' => 'Avatar',
        ] );

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════════
           TAB: STYLE
        ═══════════════════════════════════════════════════ */

        /* ── Section Style ── */
        $this->start_controls_section( 'section_style_section', [
            'label' => __( 'Section', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'section_bg_color', [
            'label'   => __( 'Section Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#0A1628',
        ] );

        $this->add_control( 'section_padding', [
            'label'      => __( 'Section Top/Bottom Padding', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 80 ],
        ] );

        $this->add_control( 'show_aurora', [
            'label'        => __( 'Show Aurora Background Effects', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'cards_gap', [
            'label'      => __( 'Gap Between Cards', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 20 ],
        ] );

        $this->end_controls_section();

        /* ── Header Style ── */
        $this->start_controls_section( 'section_style_header', [
            'label'     => __( 'Section Header', 'codetodo-journey' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_header' => 'yes' ],
        ] );

        $this->add_control( 'label_color', [
            'label'   => __( 'Badge Label Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#94A3B8',
        ] );

        $this->add_control( 'label_dot_color', [
            'label'   => __( 'Badge Dot Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'heading_color', [
            'label'   => __( 'Heading Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'heading_font_size', [
            'label'      => __( 'Heading Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 16, 'max' => 72 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 36 ],
        ] );

        $this->add_control( 'highlight_color_start', [
            'label'   => __( 'Highlight Gradient Start', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#60A5FA',
        ] );

        $this->add_control( 'highlight_color_end', [
            'label'   => __( 'Highlight Gradient End', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#7C3AED',
        ] );

        $this->add_control( 'header_margin_bottom', [
            'label'      => __( 'Header Bottom Spacing', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 56 ],
        ] );

        $this->end_controls_section();

        /* ── Card Style ── */
        $this->start_controls_section( 'section_style_card', [
            'label' => __( 'Service Card', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg_color', [
            'label'   => __( 'Card Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'card_border_color', [
            'label'   => __( 'Card Border Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->add_control( 'card_border_radius', [
            'label'      => __( 'Card Border Radius', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 20 ],
        ] );

        $this->add_control( 'card_padding', [
            'label'      => __( 'Card Inner Padding', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 16, 'max' => 80 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 40 ],
        ] );

        $this->add_control( 'card_title_color', [
            'label'   => __( 'Card Title Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#0F172A',
        ] );

        $this->add_control( 'card_title_font_size', [
            'label'      => __( 'Card Title Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 16, 'max' => 56 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 28 ],
        ] );

        $this->add_control( 'card_desc_color', [
            'label'   => __( 'Card Description Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#64748B',
        ] );

        $this->add_control( 'card_desc_font_size', [
            'label'      => __( 'Description Font Size', 'codetodo-journey' ),
            'size_units' => [ 'px' ],
            'type'       => Controls_Manager::SLIDER,
            'range'      => [ 'px' => [ 'min' => 11, 'max' => 20 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 14 ],
        ] );

        $this->end_controls_section();

        /* ── Service Row Style ── */
        $this->start_controls_section( 'section_style_row', [
            'label' => __( 'Service Rows', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'row_name_color', [
            'label'   => __( 'Service Name Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1E293B',
        ] );

        $this->add_control( 'row_name_hover_color', [
            'label'   => __( 'Service Name Hover Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'row_name_font_size', [
            'label'      => __( 'Service Name Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 10, 'max' => 20 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 13 ],
        ] );

        $this->add_control( 'row_icon_bg', [
            'label'   => __( 'Icon Bg (default)', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#F1F5F9',
        ] );

        $this->add_control( 'row_icon_hover_bg', [
            'label'   => __( 'Icon Bg (hover)', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#DBEAFE',
        ] );

        $this->add_control( 'row_icon_color', [
            'label'   => __( 'Icon Color (default)', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#94A3B8',
        ] );

        $this->add_control( 'row_icon_hover_color', [
            'label'   => __( 'Icon Color (hover)', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'row_divider_color', [
            'label'   => __( 'Row Divider Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#F1F5F9',
        ] );

        $this->end_controls_section();

        /* ── CTA Style ── */
        $this->start_controls_section( 'section_style_cta', [
            'label'     => __( 'CTA Button', 'codetodo-journey' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_cta' => 'yes' ],
        ] );

        $this->add_control( 'cta_bg_start', [
            'label'   => __( 'Button Gradient Start', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'cta_bg_end', [
            'label'   => __( 'Button Gradient End', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#0D5DB5',
        ] );

        $this->add_control( 'cta_text_color', [
            'label'   => __( 'Button Text Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'cta_font_size', [
            'label'      => __( 'Button Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 10, 'max' => 22 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 15 ],
        ] );

        $this->add_control( 'cta_sub_color', [
            'label'   => __( 'Sub Label Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#64748B',
        ] );

        $this->add_control( 'cta_margin_top', [
            'label'      => __( 'Top Spacing', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 56 ],
        ] );

        $this->end_controls_section();
    }

    /* ─────────────────────────────────────────────────────
       RENDER
    ───────────────────────────────────────────────────── */
    protected function render() {
        $s = $this->get_settings_for_display();

        /* ── Section settings ── */
        $sec_bg      = $s['section_bg_color']           ?? '#0A1628';
        $sec_pad     = intval( $s['section_padding']['size'] ?? 80 );
        $show_aurora = ( 'yes' === ( $s['show_aurora'] ?? 'yes' ) );
        $cards_gap   = intval( $s['cards_gap']['size'] ?? 20 );

        /* ── Header settings ── */
        $show_header  = ( 'yes' === ( $s['show_header'] ?? 'yes' ) );
        $label_text   = $s['label_text']    ?? 'WHAT DO YOU NEED HELP WITH?';
        $heading_text = $s['heading_text']  ?? '';
        $highlight_w  = $s['heading_highlight_word'] ?? 'humans';
        $label_color  = $s['label_color']   ?? '#94A3B8';
        $label_dot    = $s['label_dot_color'] ?? '#1A7FE8';
        $hdg_color    = $s['heading_color'] ?? '#FFFFFF';
        $hdg_fs       = intval( $s['heading_font_size']['size'] ?? 36 );
        $hl_start     = $s['highlight_color_start'] ?? '#60A5FA';
        $hl_end       = $s['highlight_color_end']   ?? '#7C3AED';
        $header_mb    = intval( $s['header_margin_bottom']['size'] ?? 56 );

        /* ── Card settings ── */
        $card_bg      = $s['card_bg_color']              ?? '#FFFFFF';
        $card_bdr     = $s['card_border_color']          ?? '#E2E8F0';
        $card_rad     = intval( $s['card_border_radius']['size'] ?? 20 );
        $card_pad     = intval( $s['card_padding']['size'] ?? 40 );
        $card_tc      = $s['card_title_color']           ?? '#0F172A';
        $card_tfs     = intval( $s['card_title_font_size']['size'] ?? 28 );
        $card_dc      = $s['card_desc_color']            ?? '#64748B';
        $card_dfs     = intval( $s['card_desc_font_size']['size'] ?? 14 );

        /* ── Row settings ── */
        $row_nc       = $s['row_name_color']       ?? '#1E293B';
        $row_nhc      = $s['row_name_hover_color'] ?? '#1A7FE8';
        $row_nfs      = intval( $s['row_name_font_size']['size'] ?? 13 );
        $row_ibg      = $s['row_icon_bg']          ?? '#F1F5F9';
        $row_ihbg     = $s['row_icon_hover_bg']    ?? '#DBEAFE';
        $row_ic       = $s['row_icon_color']       ?? '#94A3B8';
        $row_ihc      = $s['row_icon_hover_color'] ?? '#1A7FE8';
        $row_div      = $s['row_divider_color']    ?? '#F1F5F9';

        /* ── CTA settings ── */
        $show_cta     = ( 'yes' === ( $s['show_cta'] ?? 'yes' ) );
        $cta_text     = $s['cta_text']     ?? 'START YOUR PROJECT TODAY';
        $cta_url_data = $s['cta_url']      ?? [];
        $cta_url      = ! empty( $cta_url_data['url'] ) ? $cta_url_data['url'] : '#';
        $cta_target   = ! empty( $cta_url_data['is_external'] ) ? '_blank' : '_self';
        $cta_sub      = $s['cta_sub_label'] ?? '';
        $show_avs     = ( 'yes' === ( $s['show_avatars'] ?? 'yes' ) );
        $cta_bg_s     = $s['cta_bg_start']   ?? '#1A7FE8';
        $cta_bg_e     = $s['cta_bg_end']     ?? '#0D5DB5';
        $cta_tc       = $s['cta_text_color'] ?? '#FFFFFF';
        $cta_fs       = intval( $s['cta_font_size']['size'] ?? 15 );
        $cta_sc       = $s['cta_sub_color']  ?? '#64748B';
        $cta_mt       = intval( $s['cta_margin_top']['size'] ?? 56 );

        $cards   = $s['cards']   ?? [];
        $avatars = $s['avatars'] ?? [];

        /* SVG allowlist */
        $allowed_svg = [
            'svg'      => [ 'width'=>[],'height'=>[],'viewbox'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[],'stroke-linecap'=>[],'stroke-linejoin'=>[],'xmlns'=>[] ],
            'path'     => [ 'd'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'circle'   => [ 'cx'=>[],'cy'=>[],'r'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'line'     => [ 'x1'=>[],'y1'=>[],'x2'=>[],'y2'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'polyline' => [ 'points'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'rect'     => [ 'x'=>[],'y'=>[],'width'=>[],'height'=>[],'rx'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'ellipse'  => [ 'cx'=>[],'cy'=>[],'rx'=>[],'ry'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
            'polygon'  => [ 'points'=>[],'fill'=>[],'stroke'=>[],'stroke-width'=>[] ],
        ];

        /* Build highlight heading */
        $heading_html = '';
        if ( $heading_text && $highlight_w ) {
            $hl_style    = 'background-image:linear-gradient(135deg,' . esc_attr($hl_start) . ',' . esc_attr($hl_end) . ');-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;';
            $escaped_hdg = esc_html( $heading_text );
            $escaped_hw  = esc_html( $highlight_w );
            $heading_html = str_replace(
                $escaped_hw,
                '<span style="' . $hl_style . '">' . $escaped_hw . '</span>',
                $escaped_hdg
            );
        } else {
            $heading_html = esc_html( $heading_text );
        }

        /* Unique widget ID for scoped JS config */
        $uid = 'ctsc-' . $this->get_id();
        ?>

        <div class="ctsc-wrap"
             id="<?php echo esc_attr( $uid ); ?>"
             style="background:<?php echo esc_attr($sec_bg);?>;padding:<?php echo esc_attr($sec_pad);?>px 0;position:relative;overflow:hidden;"
             data-card-bg="<?php echo esc_attr($card_bg);?>"
             data-card-border="<?php echo esc_attr($card_bdr);?>"
             data-card-radius="<?php echo esc_attr($card_rad);?>"
             data-row-name-color="<?php echo esc_attr($row_nc);?>"
             data-row-name-hover="<?php echo esc_attr($row_nhc);?>"
             data-row-icon-bg="<?php echo esc_attr($row_ibg);?>"
             data-row-icon-hover-bg="<?php echo esc_attr($row_ihbg);?>"
             data-row-icon-color="<?php echo esc_attr($row_ic);?>"
             data-row-icon-hover-color="<?php echo esc_attr($row_ihc);?>"
             data-row-divider="<?php echo esc_attr($row_div);?>">

            <?php if ( $show_aurora ) : ?>
            <!-- Aurora orbs -->
            <div class="ctsc-aurora ctsc-aurora-1" aria-hidden="true"></div>
            <div class="ctsc-aurora ctsc-aurora-2" aria-hidden="true"></div>
            <div class="ctsc-aurora ctsc-aurora-3" aria-hidden="true"></div>
            <!-- Radial top glow -->
            <div class="ctsc-top-glow" aria-hidden="true"></div>
            <!-- Shimmer beam -->
            <div class="ctsc-beam-wrap" aria-hidden="true"><div class="ctsc-beam"></div></div>
            <?php endif; ?>

            <div class="ctsc-inner">

                <?php if ( $show_header ) : ?>
                <!-- ── Section Header ── -->
                <div class="ctsc-header" style="margin-bottom:<?php echo esc_attr($header_mb);?>px;">
                    <div class="ctsc-header-label">
                        <span class="ctsc-label-dot" style="background:<?php echo esc_attr($label_dot);?>;"></span>
                        <span style="color:<?php echo esc_attr($label_color);?>;"><?php echo esc_html($label_text);?></span>
                    </div>
                    <h2 class="ctsc-heading"
                        style="color:<?php echo esc_attr($hdg_color);?>;font-size:<?php echo esc_attr($hdg_fs);?>px;">
                        <?php echo $heading_html; // already escaped above ?>
                    </h2>
                </div>
                <?php endif; ?>

                <!-- ── Service Cards ── -->
                <div class="ctsc-cards-list" style="gap:<?php echo esc_attr($cards_gap);?>px;">

                    <?php foreach ( $cards as $card_idx => $card ) :
                        $accent    = ! empty( $card['card_accent_color'] ) ? $card['card_accent_color'] : '#1A7FE8';
                        $services  = $card['services'] ?? [];
                        $vis_count = intval( $card['services_visible_count']['size'] ?? 5 );
                        $total     = count( $services );
                    ?>
                    <div class="ctsc-card"
                         data-accent="<?php echo esc_attr($accent);?>"
                         style="background:<?php echo esc_attr($card_bg);?>;border-radius:<?php echo esc_attr($card_rad);?>px;padding:<?php echo esc_attr($card_pad);?>px;border:1px solid <?php echo esc_attr($card_bdr);?>;">

                        <!-- Shine overlay (3D tilt effect) -->
                        <div class="ctsc-shine" aria-hidden="true"></div>

                        <!-- Top gradient accent bar -->
                        <div class="ctsc-card-top-bar"
                             style="background:linear-gradient(90deg,<?php echo esc_attr($accent);?>,#7C3AED,#06B6D4);border-radius:<?php echo esc_attr($card_rad);?>px <?php echo esc_attr($card_rad);?>px 0 0;"
                             aria-hidden="true"></div>

                        <!-- Two-column layout: left panel + right service list -->
                        <div class="ctsc-card-body">

                            <!-- Left: Title + Dot + Description -->
                            <div class="ctsc-card-left">
                                <div class="ctsc-card-title-row">
                                    <span class="ctsc-card-dot" style="background:<?php echo esc_attr($accent);?>;"></span>
                                    <h3 class="ctsc-card-title"
                                        style="color:<?php echo esc_attr($card_tc);?>;font-size:<?php echo esc_attr($card_tfs);?>px;">
                                        <?php echo esc_html( $card['card_title'] ?? '' ); ?>
                                    </h3>
                                </div>
                                <p class="ctsc-card-desc"
                                   style="color:<?php echo esc_attr($card_dc);?>;font-size:<?php echo esc_attr($card_dfs);?>px;">
                                    <?php echo esc_html( $card['card_description'] ?? '' ); ?>
                                </p>
                            </div>

                            <!-- Right: Service rows -->
                            <div class="ctsc-service-list"
                                 data-vis="<?php echo esc_attr($vis_count);?>"
                                 data-total="<?php echo esc_attr($total);?>"
                                 data-accent="<?php echo esc_attr($accent);?>">

                                <?php foreach ( $services as $svc_idx => $svc ) :
                                    $is_hidden = ( $svc_idx >= $vis_count );
                                ?>
                                <div class="ctsc-service-row<?php echo $is_hidden ? ' ctsc-row-hidden' : ''; ?>"
                                     style="border-bottom-color:<?php echo esc_attr($row_div);?>;">
                                    <!-- Icon box -->
                                    <div class="ctsc-svc-icon-wrap" style="background:<?php echo esc_attr($row_ibg);?>;color:<?php echo esc_attr($row_ic);?>;">
                                        <?php echo wp_kses( $svc['service_icon_svg'] ?? '', $allowed_svg ); ?>
                                    </div>
                                    <!-- Name -->
                                    <span class="ctsc-svc-name"
                                          style="color:<?php echo esc_attr($row_nc);?>;font-size:<?php echo esc_attr($row_nfs);?>px;">
                                        <?php echo esc_html( $svc['service_name'] ?? '' ); ?>
                                    </span>
                                    <!-- Chevron -->
                                    <svg class="ctsc-svc-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                         stroke="<?php echo esc_attr($row_ic);?>" stroke-width="2.5"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 18l6-6-6-6"/>
                                    </svg>
                                </div>
                                <?php endforeach; ?>

                                <!-- Footer: View All toggle + count badge -->
                                <?php if ( $total > $vis_count ) : ?>
                                <div class="ctsc-list-footer">
                                    <button class="ctsc-view-all-btn"
                                            data-label-more="VIEW ALL <?php echo esc_attr($total);?>"
                                            data-label-less="SHOW LESS"
                                            aria-expanded="false">
                                        <span class="ctsc-view-all-text">VIEW ALL <?php echo esc_html($total);?></span>
                                        <svg class="ctsc-view-all-chevron" width="12" height="12" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2.5"
                                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="6 9 12 15 18 9"/>
                                        </svg>
                                    </button>
                                    <div class="ctsc-count-badge" style="border-color:#DBEAFE;">
                                        <span class="ctsc-count-dot" style="background:<?php echo esc_attr($accent);?>;"></span>
                                        <span style="color:<?php echo esc_attr($accent);?>;"><?php echo esc_html($total);?> services</span>
                                    </div>
                                </div>
                                <?php else : ?>
                                <div class="ctsc-list-footer">
                                    <div style="flex:1;"></div>
                                    <div class="ctsc-count-badge" style="border-color:#DBEAFE;">
                                        <span class="ctsc-count-dot" style="background:<?php echo esc_attr($accent);?>;"></span>
                                        <span style="color:<?php echo esc_attr($accent);?>;"><?php echo esc_html($total);?> services</span>
                                    </div>
                                </div>
                                <?php endif; ?>

                            </div><!-- .ctsc-service-list -->
                        </div><!-- .ctsc-card-body -->
                    </div><!-- .ctsc-card -->
                    <?php endforeach; ?>

                </div><!-- .ctsc-cards-list -->

                <?php if ( $show_cta ) : ?>
                <!-- ── CTA Pill ── -->
                <div class="ctsc-cta-wrap" style="margin-top:<?php echo esc_attr($cta_mt);?>px;">
                    <a href="<?php echo esc_url($cta_url);?>"
                       target="<?php echo esc_attr($cta_target);?>"
                       class="ctsc-cta-pill"
                       style="background:linear-gradient(135deg,<?php echo esc_attr($cta_bg_s);?> 0%,<?php echo esc_attr($cta_bg_e);?> 100%);">

                        <?php if ( $show_avs && ! empty( $avatars ) ) : ?>
                        <div class="ctsc-cta-avatars">
                            <?php foreach ( $avatars as $av_i => $av ) :
                                if ( empty( $av['avatar_url'] ) ) continue;
                            ?>
                            <img src="<?php echo esc_url( $av['avatar_url'] );?>"
                                 alt="Team member"
                                 class="ctsc-cta-avatar"
                                 style="z-index:<?php echo esc_attr( count($avatars) - $av_i );?>;margin-left:<?php echo $av_i === 0 ? '0' : '-10px';?>;"
                                 loading="lazy" />
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <div class="ctsc-cta-text-wrap">
                            <span class="ctsc-cta-label"
                                  style="color:<?php echo esc_attr($cta_tc);?>;font-size:<?php echo esc_attr($cta_fs);?>px;">
                                <?php echo esc_html($cta_text);?>
                            </span>
                            <div class="ctsc-cta-arrow" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                     stroke="white" stroke-width="2.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7"/>
                                    <polyline points="7 7 17 7 17 17"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                    <?php if ( $cta_sub ) : ?>
                    <p class="ctsc-cta-sublabel" style="color:<?php echo esc_attr($cta_sc);?>;">
                        <?php echo esc_html($cta_sub);?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div><!-- .ctsc-inner -->
        </div><!-- .ctsc-wrap -->
        <?php
    }
}
