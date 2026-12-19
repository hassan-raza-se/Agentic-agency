<?php
/**
 * CodeTodo Testimonials Grid — Elementor Widget
 * Full masonry layout with per-card style controls.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CodeTodo_Testimonials_Widget extends Widget_Base {

    public function get_name()        { return 'codetodo_testimonials'; }
    public function get_title()       { return __( 'Testimonials Grid', 'codetodo-journey' ); }
    public function get_icon()        { return 'eicon-testimonial-carousel'; }
    public function get_categories()  { return [ 'general' ]; }
    public function get_keywords()    { return [ 'testimonials', 'reviews', 'clients', 'masonry', 'codetodo' ]; }

    protected function register_controls() {

        /* ═══════════════════════════════════════════════════
           TAB: CONTENT
        ═══════════════════════════════════════════════════ */

        /* ── Section Heading ── */
        $this->start_controls_section( 'section_heading', [
            'label' => __( 'Section Heading', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'show_heading', [
            'label'        => __( 'Show Heading', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'label_on'     => __( 'Yes', 'codetodo-journey' ),
            'label_off'    => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ] );

        $this->add_control( 'badge_text', [
            'label'     => __( 'Badge Text', 'codetodo-journey' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => 'Testimonials',
            'condition' => [ 'show_heading' => 'yes' ],
        ] );

        $this->add_control( 'heading_text', [
            'label'     => __( 'Heading', 'codetodo-journey' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => 'What Founders Say About Us',
            'label_block' => true,
            'condition' => [ 'show_heading' => 'yes' ],
        ] );

        $this->end_controls_section();

        /* ── Testimonials Repeater ── */
        $this->start_controls_section( 'section_testimonials', [
            'label' => __( 'Testimonials', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new Repeater();

        /* Content fields */
        $repeater->add_control( 'quote', [
            'label'       => __( 'Quote', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 4,
            'placeholder' => __( 'Enter testimonial text…', 'codetodo-journey' ),
            'default'     => 'This is an amazing service that completely transformed our business.',
        ] );

        $repeater->add_control( 'star_rating', [
            'label'   => __( 'Star Rating', 'codetodo-journey' ),
            'type'    => Controls_Manager::SELECT,
            'default' => '5',
            'options' => [
                '1' => '1 Star',
                '2' => '2 Stars',
                '3' => '3 Stars',
                '4' => '4 Stars',
                '5' => '5 Stars',
            ],
        ] );

        $repeater->add_control( 'name', [
            'label'   => __( 'Full Name', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'John Doe',
        ] );

        $repeater->add_control( 'role', [
            'label'   => __( 'Role / Title', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'Founder',
        ] );

        $repeater->add_control( 'company', [
            'label'   => __( 'Company', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'Acme Inc.',
        ] );

        $repeater->add_control( 'avatar_initials', [
            'label'       => __( 'Avatar Initials', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => 'JD',
            'description' => __( 'Max 2 characters, e.g. JD', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'avatar_color', [
            'label'   => __( 'Avatar Background Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        /* Per-card style */
        $repeater->add_control( 'style_sep', [
            'label'     => __( 'Card Style', 'codetodo-journey' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $repeater->add_control( 'card_type', [
            'label'   => __( 'Card Type', 'codetodo-journey' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'regular',
            'options' => [
                'regular' => 'Regular (White)',
                'glass'   => 'Glass (Tinted)',
            ],
        ] );

        $repeater->add_control( 'accent_color', [
            'label'       => __( 'Accent Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '',
            'description' => __( 'Used for hover border, glass tint. Leave empty = Avatar Color.', 'codetodo-journey' ),
        ] );

        /* Default testimonials */
        $this->add_control( 'testimonials', [
            'label'       => __( 'Testimonials', 'codetodo-journey' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'quote'           => "I've been working with Code Todo for over 1.5 years now, and the experience has been consistently excellent. They handle ongoing maintenance, fix bugs quickly and reliably, and proactively manage our cybersecurity needs.",
                    'star_rating'     => '5',
                    'name'            => 'Coleton Wright',
                    'role'            => 'Founder',
                    'company'         => 'Ditytruck.com',
                    'avatar_initials' => 'CW',
                    'avatar_color'    => '#1A7FE8',
                    'card_type'       => 'regular',
                    'accent_color'    => '',
                ],
                [
                    'quote'           => "Working with Code Todo has been a great experience. They successfully built our mobile application for both iOS and Android, fully compatible with our IoT device requirements. The team demonstrated strong technical expertise in handling device integration and cross-platform compatibility.",
                    'star_rating'     => '5',
                    'name'            => 'Mitch Jorgensen',
                    'role'            => 'Founder',
                    'company'         => 'Dream Ring Labs',
                    'avatar_initials' => 'MJ',
                    'avatar_color'    => '#0D5DB5',
                    'card_type'       => 'glass',
                    'accent_color'    => '',
                ],
                [
                    'quote'           => "Their AI integration work saved us 40+ hours per week in manual processes. Exceptional team.",
                    'star_rating'     => '5',
                    'name'            => 'Priya Mehta',
                    'role'            => 'CTO',
                    'company'         => 'AutoFlow',
                    'avatar_initials' => 'PM',
                    'avatar_color'    => '#10B981',
                    'card_type'       => 'regular',
                    'accent_color'    => '',
                ],
                [
                    'quote'           => "Best design agency we've worked with. They truly understand startup speed and quality.",
                    'star_rating'     => '5',
                    'name'            => 'James Park',
                    'role'            => 'CEO',
                    'company'         => 'SwiftCart',
                    'avatar_initials' => 'JP',
                    'avatar_color'    => '#F59E0B',
                    'card_type'       => 'regular',
                    'accent_color'    => '',
                ],
                [
                    'quote'           => "Code Todo took our rough idea and turned it into a product our users absolutely love. Design + dev in one team is a complete game changer for any startup.",
                    'star_rating'     => '5',
                    'name'            => 'Alex Rivera',
                    'role'            => 'Founder',
                    'company'         => 'LaunchStack',
                    'avatar_initials' => 'AR',
                    'avatar_color'    => '#8B5CF6',
                    'card_type'       => 'glass',
                    'accent_color'    => '',
                ],
                [
                    'quote'           => "The quality of their work is outstanding. First is the quality and second is the speed — both are exceptional.",
                    'star_rating'     => '5',
                    'name'            => 'Zak Farag',
                    'role'            => 'Founder & CEO',
                    'company'         => 'Psyquility',
                    'avatar_initials' => 'ZF',
                    'avatar_color'    => '#EC4899',
                    'card_type'       => 'regular',
                    'accent_color'    => '',
                ],
            ],
            'title_field' => '{{{ name }}} — {{{ company }}}',
        ] );

        $this->end_controls_section();

        /* ── Layout ── */
        $this->start_controls_section( 'section_layout', [
            'label' => __( 'Layout', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'columns', [
            'label'   => __( 'Columns (Desktop)', 'codetodo-journey' ),
            'type'    => Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1 Column',
                '2' => '2 Columns',
                '3' => '3 Columns',
                '4' => '4 Columns',
            ],
        ] );

        $this->add_control( 'section_padding', [
            'label'      => __( 'Section Top/Bottom Padding', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 80 ],
        ] );

        $this->add_control( 'section_bg_color', [
            'label'   => __( 'Section Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#F8FAFC',
        ] );

        $this->add_control( 'card_gap', [
            'label'      => __( 'Gap Between Cards', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 20 ],
        ] );

        $this->end_controls_section();

        /* ═══════════════════════════════════════════════════
           TAB: STYLE
        ═══════════════════════════════════════════════════ */

        /* ── Card Style ── */
        $this->start_controls_section( 'section_card_style', [
            'label' => __( 'Card Style', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg_color', [
            'label'   => __( 'Regular Card Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'card_border_color', [
            'label'   => __( 'Regular Card Border Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->add_control( 'card_border_radius', [
            'label'      => __( 'Border Radius', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 16 ],
        ] );

        $this->add_control( 'card_padding', [
            'label'      => __( 'Card Inner Padding', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 12, 'max' => 60 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 28 ],
        ] );

        $this->add_control( 'star_color', [
            'label'   => __( 'Star Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#F59E0B',
        ] );

        $this->add_control( 'divider_color', [
            'label'   => __( 'Author Divider Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#F1F5F9',
        ] );

        $this->add_control( 'avatar_size', [
            'label'      => __( 'Avatar Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 28, 'max' => 72 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 40 ],
        ] );

        $this->end_controls_section();

        /* ── Typography ── */
        $this->start_controls_section( 'section_typography', [
            'label' => __( 'Typography', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'quote_font_size', [
            'label'      => __( 'Quote Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 12, 'max' => 24 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 15 ],
        ] );

        $this->add_control( 'quote_color', [
            'label'   => __( 'Quote Text Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#334155',
        ] );

        $this->add_control( 'name_font_size', [
            'label'      => __( 'Name Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 12, 'max' => 22 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 14 ],
        ] );

        $this->add_control( 'name_color', [
            'label'   => __( 'Name Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#0F172A',
        ] );

        $this->add_control( 'role_font_size', [
            'label'      => __( 'Role Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 10, 'max' => 18 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 13 ],
        ] );

        $this->add_control( 'role_color', [
            'label'   => __( 'Role Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#64748B',
        ] );

        $this->end_controls_section();

        /* ── Heading Style ── */
        $this->start_controls_section( 'section_heading_style', [
            'label'     => __( 'Heading Style', 'codetodo-journey' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'show_heading' => 'yes' ],
        ] );

        $this->add_control( 'heading_margin_bottom', [
            'label'      => __( 'Space Below Heading', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 48 ],
        ] );

        $this->add_control( 'badge_bg_color', [
            'label'   => __( 'Badge Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#EFF6FF',
        ] );

        $this->add_control( 'badge_border_color', [
            'label'   => __( 'Badge Border Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#DBEAFE',
        ] );

        $this->add_control( 'badge_text_color', [
            'label'   => __( 'Badge Text Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'heading_color', [
            'label'   => __( 'Heading Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#0F172A',
        ] );

        $this->add_control( 'heading_font_size', [
            'label'      => __( 'Heading Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 20, 'max' => 72 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 40 ],
        ] );

        $this->end_controls_section();
    }

    /* ─────────────────────────────────────────────────────
       RENDER
    ───────────────────────────────────────────────────── */
    protected function render() {
        $s = $this->get_settings_for_display();

        $items = $s['testimonials'] ?? [];
        if ( empty( $items ) ) return;

        /* Layout settings */
        $cols     = intval( $s['columns']                        ?? 3 );
        $pad      = intval( $s['section_padding']['size']        ?? 80 );
        $bg       = $s['section_bg_color']                       ?? '#F8FAFC';
        $gap      = intval( $s['card_gap']['size']               ?? 20 );

        /* Card settings */
        $card_bg  = $s['card_bg_color']                          ?? '#FFFFFF';
        $card_bdr = $s['card_border_color']                      ?? '#E2E8F0';
        $card_rad = intval( $s['card_border_radius']['size']     ?? 16 );
        $card_pad = intval( $s['card_padding']['size']           ?? 28 );
        $star_col = $s['star_color']                             ?? '#F59E0B';
        $div_col  = $s['divider_color']                          ?? '#F1F5F9';
        $av_sz    = intval( $s['avatar_size']['size']            ?? 40 );

        /* Typography */
        $q_fs     = intval( $s['quote_font_size']['size']        ?? 15 );
        $q_col    = $s['quote_color']                            ?? '#334155';
        $n_fs     = intval( $s['name_font_size']['size']         ?? 14 );
        $n_col    = $s['name_color']                             ?? '#0F172A';
        $r_fs     = intval( $s['role_font_size']['size']         ?? 13 );
        $r_col    = $s['role_color']                             ?? '#64748B';

        /* Heading */
        $show_hdg = $s['show_heading']                           ?? 'yes';
        $badge_t  = $s['badge_text']                             ?? 'Testimonials';
        $hdg_txt  = $s['heading_text']                           ?? 'What Founders Say About Us';
        $hdg_mb   = intval( $s['heading_margin_bottom']['size']  ?? 48 );
        $badge_bg = $s['badge_bg_color']                         ?? '#EFF6FF';
        $badge_br = $s['badge_border_color']                     ?? '#DBEAFE';
        $badge_tc = $s['badge_text_color']                       ?? '#1A7FE8';
        $hdg_col  = $s['heading_color']                          ?? '#0F172A';
        $hdg_fs   = intval( $s['heading_font_size']['size']      ?? 40 );

        /* Distribute items round-robin into columns for masonry */
        $cols_data = array_fill( 0, $cols, [] );
        foreach ( $items as $i => $item ) {
            $cols_data[ $i % $cols ][] = $item;
        }
        ?>

        <div class="ctts-wrap"
             style="background:<?php echo esc_attr( $bg ); ?>;padding:<?php echo esc_attr( $pad ); ?>px 0;"
             data-card-bg="<?php echo esc_attr( $card_bg ); ?>"
             data-card-border="<?php echo esc_attr( $card_bdr ); ?>"
             data-card-radius="<?php echo esc_attr( $card_rad ); ?>">

            <div class="ctts-inner">

                <?php if ( 'yes' === $show_hdg ) : ?>
                <!-- ── Section Heading ── -->
                <div class="ctts-heading" style="margin-bottom:<?php echo esc_attr( $hdg_mb ); ?>px;">
                    <div class="ctts-badge"
                         style="background:<?php echo esc_attr( $badge_bg ); ?>;border-color:<?php echo esc_attr( $badge_br ); ?>;">
                        <span class="ctts-badge-dot" style="background:<?php echo esc_attr( $badge_tc ); ?>;"></span>
                        <span style="color:<?php echo esc_attr( $badge_tc ); ?>;"><?php echo esc_html( $badge_t ); ?></span>
                    </div>
                    <h2 class="ctts-h2"
                        style="color:<?php echo esc_attr( $hdg_col ); ?>;font-size:<?php echo esc_attr( $hdg_fs ); ?>px;">
                        <?php echo esc_html( $hdg_txt ); ?>
                    </h2>
                </div>
                <?php endif; ?>

                <!-- ── Masonry Grid ── -->
                <div class="ctts-masonry"
                     style="grid-template-columns:repeat(<?php echo esc_attr( $cols ); ?>,1fr);gap:<?php echo esc_attr( $gap ); ?>px;">

                    <?php foreach ( $cols_data as $col_items ) : ?>
                    <div class="ctts-col" style="gap:<?php echo esc_attr( $gap ); ?>px;">

                        <?php foreach ( $col_items as $item ) :
                            /* Resolve accent — fallback chain: accent_color → avatar_color → brand blue */
                            $accent  = ! empty( $item['accent_color'] )  ? $item['accent_color']  :
                                     ( ! empty( $item['avatar_color'] )  ? $item['avatar_color']  : '#1A7FE8' );
                            $av_col  = ! empty( $item['avatar_color'] )  ? $item['avatar_color']  : '#1A7FE8';
                            $is_glass = ( 'glass' === ( $item['card_type'] ?? 'regular' ) );
                            $rating   = intval( $item['star_rating'] ?? 5 );

                            if ( $is_glass ) {
                                $card_style = sprintf(
                                    'background:linear-gradient(135deg,%s1A,%s0D);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border:1px solid %s33;box-shadow:0 8px 32px %s1E;border-radius:%dpx;padding:%dpx;',
                                    $accent, $accent, $accent, $accent, $card_rad, $card_pad
                                );
                            } else {
                                $card_style = sprintf(
                                    'background:%s;border:1.5px solid %s;box-shadow:0 2px 8px rgba(0,0,0,0.06);border-radius:%dpx;padding:%dpx;',
                                    $card_bg, $card_bdr, $card_rad, $card_pad
                                );
                            }
                        ?>
                        <div class="ctts-card"
                             data-accent="<?php echo esc_attr( $accent ); ?>"
                             data-type="<?php echo esc_attr( $item['card_type'] ?? 'regular' ); ?>"
                             data-default-border="<?php echo esc_attr( $is_glass ? ( $accent . '33' ) : $card_bdr ); ?>"
                             data-default-shadow="<?php echo esc_attr( $is_glass ? ( '0 8px 32px ' . $accent . '1E' ) : '0 2px 8px rgba(0,0,0,0.06)' ); ?>"
                             style="<?php echo esc_attr( $card_style ); ?>">

                            <!-- Stars -->
                            <div class="ctts-stars">
                                <?php for ( $i = 1; $i <= 5; $i++ ) :
                                    $fill = ( $i <= $rating ) ? $star_col : '#E2E8F0';
                                ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="<?php echo esc_attr( $fill ); ?>" aria-hidden="true">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <?php endfor; ?>
                            </div>

                            <!-- Quote -->
                            <p class="ctts-quote"
                               style="font-size:<?php echo esc_attr( $q_fs ); ?>px;color:<?php echo esc_attr( $q_col ); ?>;">
                                &#8220;<?php echo esc_html( $item['quote'] ); ?>&#8221;
                            </p>

                            <!-- Author -->
                            <div class="ctts-author"
                                 style="border-top-color:<?php echo esc_attr( $div_col ); ?>;">
                                <div class="ctts-avatar"
                                     style="background:<?php echo esc_attr( $av_col ); ?>;width:<?php echo esc_attr( $av_sz ); ?>px;height:<?php echo esc_attr( $av_sz ); ?>px;min-width:<?php echo esc_attr( $av_sz ); ?>px;">
                                    <span style="font-size:<?php echo esc_attr( intval( $av_sz * 0.33 ) ); ?>px;font-weight:700;color:#fff;font-family:'Plus Jakarta Sans',sans-serif;">
                                        <?php echo esc_html( strtoupper( substr( $item['avatar_initials'] ?? 'CT', 0, 2 ) ) ); ?>
                                    </span>
                                </div>
                                <div>
                                    <div class="ctts-name"
                                         style="font-size:<?php echo esc_attr( $n_fs ); ?>px;color:<?php echo esc_attr( $n_col ); ?>;">
                                        <?php echo esc_html( $item['name'] ); ?>
                                    </div>
                                    <div class="ctts-role"
                                         style="font-size:<?php echo esc_attr( $r_fs ); ?>px;color:<?php echo esc_attr( $r_col ); ?>;">
                                        <?php echo esc_html( $item['role'] ); ?>, <?php echo esc_html( $item['company'] ); ?>
                                    </div>
                                </div>
                            </div>

                        </div><!-- .ctts-card -->
                        <?php endforeach; ?>

                    </div><!-- .ctts-col -->
                    <?php endforeach; ?>

                </div><!-- .ctts-masonry -->

            </div><!-- .ctts-inner -->
        </div><!-- .ctts-wrap -->
        <?php
    }
}
