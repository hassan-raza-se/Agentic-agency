<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CodeTodo_Journey_Timeline_Widget extends Widget_Base {

    public function get_name()  { return 'codetodo_journey_timeline'; }
    public function get_title() { return __( 'Journey Timeline', 'codetodo-journey' ); }
    public function get_icon()  { return 'eicon-time-line'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords()   { return [ 'journey', 'timeline', 'milestone', 'codetodo' ]; }

    protected function register_controls() {

        /* ═══ SLIDES (CONTENT) ═══════════════════════════════ */
        $this->start_controls_section( 'section_slides', [
            'label' => __( 'Slides / Milestones', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new Repeater();

        $repeater->add_control( 'slide_icon_svg', [
            'label'       => __( 'Icon (SVG Code)', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 4,
            'placeholder' => '<svg width="22" height="22" viewBox="0 0 24 24" ...></svg>',
            'description' => __( 'Paste SVG from lucide.dev or heroicons.com', 'codetodo-journey' ),
            'default'     => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
        ] );

        $repeater->add_control( 'slide_year', [
            'label'   => __( 'Year / Label', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => '2024',
        ] );

        $repeater->add_control( 'slide_title', [
            'label'   => __( 'Title', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'MILESTONE TITLE',
        ] );

        $repeater->add_control( 'slide_desc', [
            'label'   => __( 'Description', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXTAREA,
            'rows'    => 3,
            'default' => 'Short description about this milestone goes here.',
        ] );

        /* — Per-Slide Style Options — */
        $repeater->add_control( 'style_heading', [
            'label'     => __( 'Slide Style Options', 'codetodo-journey' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $repeater->add_control( 'icon_color', [
            'label'   => __( 'Icon Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $repeater->add_control( 'icon_bg_color', [
            'label'       => __( 'Icon Background Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '',
            'description' => __( 'Leave empty — auto 10% of Icon Color', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'year_color', [
            'label'       => __( 'Year / Label Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '',
            'description' => __( 'Leave empty to use Icon Color', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'dot_color', [
            'label'       => __( 'Timeline Dot Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '',
            'description' => __( 'Leave empty to use Icon Color', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'accent_color', [
            'label'       => __( 'Card Accent Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '',
            'description' => __( 'Top bar, hover border, bottom bar. Leave empty = Icon Color', 'codetodo-journey' ),
        ] );

        $this->add_control( 'slides', [
            'label'   => __( 'Milestones', 'codetodo-journey' ),
            'type'    => Controls_Manager::REPEATER,
            'fields'  => $repeater->get_controls(),
            'default' => [
                [ 'slide_year'=>'2020','slide_title'=>'FOUNDED','slide_desc'=>'Code Todo launched in Lahore with a mission to make exceptional design accessible to startups.','icon_color'=>'#1A7FE8','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>' ],
                [ 'slide_year'=>'2021','slide_title'=>'FIRST MAJOR CLIENT','slide_desc'=>'Secured first international client partnership, expanding beyond Pakistan.','icon_color'=>'#8B5CF6','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>' ],
                [ 'slide_year'=>'2022','slide_title'=>'50 CLIENTS','slide_desc'=>'Reached 50+ happy clients across healthcare, fintech, and eCommerce.','icon_color'=>'#F59E0B','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/><path d="M4 22h16"/></svg>' ],
                [ 'slide_year'=>'2023','slide_title'=>'GLOBAL EXPANSION','slide_desc'=>'Expanded services worldwide, serving clients across 15+ countries.','icon_color'=>'#10B981','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>' ],
                [ 'slide_year'=>'2024','slide_title'=>'AI INTEGRATION LEADER','slide_desc'=>'Became specialists in AI-powered design and development solutions.','icon_color'=>'#EC4899','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 4.44-1.04z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44z"/></svg>' ],
                [ 'slide_year'=>'2025','slide_title'=>'100+ PROJECTS','slide_desc'=>'Delivered 100+ successful projects with 98% client retention rate.','icon_color'=>'#EF4444','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>' ],
                [ 'slide_year'=>'2026','slide_title'=>'FUTURE FORWARD','slide_desc'=>'Leading 2026 design trends: voice UI, spatial design, accessibility-first.','icon_color'=>'#1A7FE8','slide_icon_svg'=>'<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>' ],
            ],
            'title_field' => '{{{ slide_year }}} — {{{ slide_title }}}',
        ] );

        $this->end_controls_section();

        /* ═══ LAYOUT ═════════════════════════════════════════ */
        $this->start_controls_section( 'section_layout', [
            'label' => __( 'Layout', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'section_padding', [
            'label'      => __( 'Section Top/Bottom Padding', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 60 ],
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
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 8 ],
        ] );

        $this->end_controls_section();

        /* ═══ CARD STYLE ══════════════════════════════════════ */
        $this->start_controls_section( 'section_card_style', [
            'label' => __( 'Card Style', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg_color', [
            'label'   => __( 'Card Background', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'card_border_color', [
            'label'   => __( 'Card Default Border Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->add_control( 'card_border_radius', [
            'label'      => __( 'Card Border Radius', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 32 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 12 ],
        ] );

        $this->add_control( 'year_font_size', [
            'label'      => __( 'Year Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 14, 'max' => 48 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 26 ],
        ] );

        $this->add_control( 'title_font_size', [
            'label'      => __( 'Title Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 8, 'max' => 24 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 10 ],
        ] );

        $this->add_control( 'desc_font_size', [
            'label'      => __( 'Description Font Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 9, 'max' => 18 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 11 ],
        ] );

        $this->add_control( 'icon_badge_size', [
            'label'      => __( 'Icon Badge Size', 'codetodo-journey' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 32, 'max' => 80 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 52 ],
        ] );

        $this->add_control( 'timeline_line_color', [
            'label'   => __( 'Timeline Line Color', 'codetodo-journey' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $slides = $s['slides'] ?? [];
        if ( empty( $slides ) ) return;

        $pad      = $s['section_padding']['size']   ?? 60;
        $bg       = $s['section_bg_color']          ?? '#F8FAFC';
        $gap      = $s['card_gap']['size']           ?? 8;
        $card_bg  = $s['card_bg_color']             ?? '#FFFFFF';
        $card_bdr = $s['card_border_color']         ?? '#E2E8F0';
        $card_rad = $s['card_border_radius']['size'] ?? 12;
        $yr_fs    = $s['year_font_size']['size']     ?? 26;
        $ttl_fs   = $s['title_font_size']['size']    ?? 10;
        $desc_fs  = $s['desc_font_size']['size']     ?? 11;
        $badge_sz = $s['icon_badge_size']['size']    ?? 52;
        $line_col = $s['timeline_line_color']        ?? '#E2E8F0';
        $count    = count( $slides );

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
        ?>

        <div class="ctjt-wrap"
             style="background:<?php echo esc_attr($bg);?>;padding:<?php echo esc_attr($pad);?>px 0;overflow:hidden;"
             data-card-bg="<?php echo esc_attr($card_bg);?>"
             data-card-border="<?php echo esc_attr($card_bdr);?>"
             data-card-radius="<?php echo esc_attr($card_rad);?>">
            <div class="ctjt-scroll">
            <div class="ctjt-inner" style="min-width:<?php echo ($count*148);?>px;--ctjt-cols:<?php echo $count;?>;">

                <!-- BADGES -->
                <div class="ctjt-grid" style="gap:<?php echo esc_attr($gap);?>px;margin-bottom:20px;">
                    <?php foreach($slides as $slide):
                        $ic  = $slide['icon_color']    ?: '#1A7FE8';
                        $ibg = $slide['icon_bg_color']  ?: '';
                        if(!$ibg){ $ibg = $ic.'1A'; }
                    ?>
                    <div class="ctjt-badge-col">
                        <div class="ctjt-badge" style="width:<?php echo esc_attr($badge_sz);?>px;height:<?php echo esc_attr($badge_sz);?>px;background:<?php echo esc_attr($ibg);?>;color:<?php echo esc_attr($ic);?>;">
                            <?php echo wp_kses($slide['slide_icon_svg'], $allowed_svg); ?>
                        </div>
                    </div>
                    <?php endforeach;?>
                </div>

                <!-- TIMELINE -->
                <div class="ctjt-timeline-row" style="margin-bottom:20px;">
                    <div class="ctjt-line" style="background:<?php echo esc_attr($line_col);?>;"></div>
                    <div class="ctjt-grid ctjt-dots" style="gap:<?php echo esc_attr($gap);?>px;height:100%;">
                        <?php foreach($slides as $slide):
                            $dc = $slide['dot_color'] ?: ($slide['icon_color'] ?: '#1A7FE8');
                        ?>
                        <div class="ctjt-dot-col">
                            <div class="ctjt-dot" data-color="<?php echo esc_attr($dc);?>"
                                 style="background:<?php echo esc_attr($dc);?>;box-shadow:0 0 0 3px <?php echo esc_attr($dc);?>40;"></div>
                        </div>
                        <?php endforeach;?>
                    </div>
                </div>

                <!-- CARDS -->
                <div class="ctjt-grid" style="gap:<?php echo esc_attr($gap);?>px;">
                    <?php foreach($slides as $slide):
                        $accent = $slide['accent_color'] ?: ($slide['icon_color'] ?: '#1A7FE8');
                        $yrc    = $slide['year_color']   ?: $accent;
                    ?>
                    <div class="ctjt-card"
                         data-accent="<?php echo esc_attr($accent);?>"
                         style="background:<?php echo esc_attr($card_bg);?>;border-radius:<?php echo esc_attr($card_rad);?>px;">
                        <div class="ctjt-card-bar" style="background:<?php echo esc_attr($accent);?>;border-radius:<?php echo esc_attr($card_rad);?>px <?php echo esc_attr($card_rad);?>px 0 0;"></div>
                        <div class="ctjt-shine"></div>
                        <div class="ctjt-year"  style="color:<?php echo esc_attr($yrc);?>;font-size:<?php echo esc_attr($yr_fs);?>px;"><?php echo esc_html($slide['slide_year']);?></div>
                        <div class="ctjt-title" style="font-size:<?php echo esc_attr($ttl_fs);?>px;"><?php echo esc_html($slide['slide_title']);?></div>
                        <div class="ctjt-desc"  style="font-size:<?php echo esc_attr($desc_fs);?>px;"><?php echo esc_html($slide['slide_desc']);?></div>
                        <div class="ctjt-bottom-bar" style="background:linear-gradient(90deg,<?php echo esc_attr($accent);?>,<?php echo esc_attr($accent);?>88);"></div>
                    </div>
                    <?php endforeach;?>
                </div>

            </div>
            </div>
        </div>
        <?php
    }
}
