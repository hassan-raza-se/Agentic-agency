<?php
namespace PGW\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Core\Kits\Documents\Tabs\Global_Colors;
use Elementor\Core\Kits\Documents\Tabs\Global_Typography;

if ( ! defined( 'ABSPATH' ) ) exit;

class Portfolio_Grid_Widget extends Widget_Base {

    public function get_name()  { return 'pgw_portfolio_grid'; }
    public function get_title() { return __( 'Portfolio Grid', 'portfolio-grid-widget' ); }
    public function get_icon()  { return 'eicon-gallery-masonry'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords() { return [ 'portfolio', 'grid', 'masonry', 'gallery', 'projects' ]; }

    public function get_style_depends()  { return [ 'pgw-widget', 'pgw-font' ]; }
    public function get_script_depends() { return [ 'pgw-frontend' ]; }

    // ─────────────────────────────────────────────────────────────────────────
    // CONTROLS
    // ─────────────────────────────────────────────────────────────────────────
    protected function register_controls() {

        /* ══════════════════════════════════════════════
           SECTION: Grid ID
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'section_grid_id', [
            'label' => __( 'Grid Settings', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'grid_id', [
            'label'       => __( 'Grid ID', 'portfolio-grid-widget' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => 'pgw-grid-1',
            'description' => __( 'Unique ID to link this grid with the [pgw_filter grid_id="pgw-grid-1"] shortcode. Use different IDs if you have multiple grids on one page.', 'portfolio-grid-widget' ),
        ]);

        $this->add_control( 'show_meta_bar', [
            'label'        => __( 'Show "Showing X projects + Hover to preview" Bar', 'portfolio-grid-widget' ),
            'type'         => Controls_Manager::SWITCHER,
            'label_on'     => __( 'Show', 'portfolio-grid-widget' ),
            'label_off'    => __( 'Hide', 'portfolio-grid-widget' ),
            'return_value' => 'yes',
            'default'      => 'yes',
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           SECTION: Categories
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'section_categories', [
            'label' => __( 'Categories', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control( 'categories_info', [
            'type'            => Controls_Manager::RAW_HTML,
            'raw'             => __( '<small>Add your categories below. The <strong>"All"</strong> filter is always added automatically. These categories will appear in the <code>[pgw_filter]</code> shortcode bar.</small>', 'portfolio-grid-widget' ),
            'content_classes' => 'elementor-descriptor',
        ]);

        $cat_repeater = new Repeater();
        $cat_repeater->add_control( 'cat_name', [
            'label'   => __( 'Category Name', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => __( 'Web Design', 'portfolio-grid-widget' ),
        ]);

        $this->add_control( 'categories', [
            'label'       => __( 'Categories', 'portfolio-grid-widget' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $cat_repeater->get_controls(),
            'default'     => [
                [ 'cat_name' => 'Web Design' ],
                [ 'cat_name' => 'Mobile App' ],
                [ 'cat_name' => 'SaaS' ],
                [ 'cat_name' => 'Branding' ],
                [ 'cat_name' => 'AI Products' ],
            ],
            'title_field' => '{{{ cat_name }}}',
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           SECTION: Projects (Repeater)
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'section_projects', [
            'label' => __( 'Projects', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new Repeater();

        // ── Card Image
        $repeater->add_control( 'card_image', [
            'label'   => __( 'Image', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::MEDIA,
            'default' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ],
        ]);

        // ── Card Title
        $repeater->add_control( 'card_title', [
            'label'   => __( 'Title', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => __( 'Project Title', 'portfolio-grid-widget' ),
        ]);

        // ── Card Subtitle
        $repeater->add_control( 'card_subtitle', [
            'label'   => __( 'Subtitle', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => __( 'Project Subtitle', 'portfolio-grid-widget' ),
        ]);

        // ── Card Category
        $repeater->add_control( 'card_category', [
            'label'   => __( 'Category', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'Web Design',
            'description' => __( 'Must match a category name defined in the Categories section.', 'portfolio-grid-widget' ),
        ]);

        // ── Card Year
        $repeater->add_control( 'card_year', [
            'label'   => __( 'Year', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => date('Y'),
        ]);

        // ── Card Accent Color
        $repeater->add_control( 'card_accent', [
            'label'   => __( 'Accent Color', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ]);

        // ── Button Label
        $repeater->add_control( 'card_btn_label', [
            'label'   => __( 'Button Label', 'portfolio-grid-widget' ),
            'type'    => Controls_Manager::TEXT,
            'default' => __( 'View Case Study', 'portfolio-grid-widget' ),
        ]);

        // ── Card Link
        $repeater->add_control( 'card_link', [
            'label'         => __( 'Link', 'portfolio-grid-widget' ),
            'type'          => Controls_Manager::URL,
            'placeholder'   => 'https://your-site.com',
            'show_external' => true,
            'default'       => [ 'url' => '', 'is_external' => false, 'nofollow' => false ],
        ]);

        $this->add_control( 'projects', [
            'label'       => __( 'Projects', 'portfolio-grid-widget' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'card_title'     => 'FinanceFlow',
                    'card_subtitle'  => 'Fintech Dashboard',
                    'card_category'  => 'SaaS',
                    'card_year'      => '2025',
                    'card_accent'    => '#1A7FE8',
                    'card_btn_label' => 'View Case Study',
                ],
                [
                    'card_title'     => 'HealthHub',
                    'card_subtitle'  => 'Telemedicine Platform',
                    'card_category'  => 'Mobile App',
                    'card_year'      => '2025',
                    'card_accent'    => '#0891B2',
                    'card_btn_label' => 'View Case Study',
                ],
                [
                    'card_title'     => 'RetailPro',
                    'card_subtitle'  => 'E-commerce Solution',
                    'card_category'  => 'Web Design',
                    'card_year'      => '2024',
                    'card_accent'    => '#F97316',
                    'card_btn_label' => 'View Case Study',
                ],
            ],
            'title_field' => '{{{ card_title }}}',
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Grid Layout
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_grid', [
            'label' => __( 'Grid Layout', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'grid_gap', [
            'label'      => __( 'Column & Row Gap (px)', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 20 ],
            'selectors'  => [
                '{{WRAPPER}} .pgw-masonry-grid' => 'gap: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .pgw-card-wrap'    => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'section_padding', [
            'label'      => __( 'Section Padding', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', '%' ],
            'selectors'  => [
                '{{WRAPPER}} .pgw-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'section_bg', [
            'label'     => __( 'Section Background', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#FFFFFF',
            'selectors' => [ '{{WRAPPER}} .pgw-section' => 'background-color: {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Card
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_card', [
            'label' => __( 'Card', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'card_border_radius', [
            'label'      => __( 'Border Radius', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 16 ],
            'selectors'  => [ '{{WRAPPER}} .pgw-card' => 'border-radius: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_control( 'card_min_height', [
            'label'      => __( 'Minimum Card Height (px)', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range'      => [ 'px' => [ 'min' => 100, 'max' => 600 ] ],
            'default'    => [ 'unit' => 'px', 'size' => 280 ],
            'selectors'  => [ '{{WRAPPER}} .pgw-card' => 'min-height: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->add_group_control( Group_Control_Box_Shadow::get_type(), [
            'name'     => 'card_shadow',
            'label'    => __( 'Box Shadow', 'portfolio-grid-widget' ),
            'selector' => '{{WRAPPER}} .pgw-card',
        ]);

        $this->add_control( 'card_hover_shadow_color', [
            'label'     => __( 'Hover Shadow Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(26,127,232,0.22)',
            'selectors' => [ '{{WRAPPER}} .pgw-card:hover' => 'box-shadow: 0 12px 40px {{VALUE}};' ],
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Overlay
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_overlay', [
            'label' => __( 'Card Overlay', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'overlay_gradient_start', [
            'label'     => __( 'Gradient Start (bottom)', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.88)',
            'selectors' => [
                '{{WRAPPER}} .pgw-overlay' =>
                    'background: linear-gradient(to top, {{VALUE}} 0%, var(--pgw-overlay-mid) 50%, var(--pgw-overlay-top) 100%);',
            ],
        ]);

        $this->add_control( 'overlay_padding', [
            'label'      => __( 'Overlay Inner Padding', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default'    => [ 'top' => 24, 'right' => 24, 'bottom' => 24, 'left' => 24, 'unit' => 'px' ],
            'selectors'  => [
                '{{WRAPPER}} .pgw-overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Typography — Title
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_title', [
            'label' => __( 'Card Title', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'title_color', [
            'label'     => __( 'Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#FFFFFF',
            'selectors' => [ '{{WRAPPER}} .pgw-card-title' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .pgw-card-title',
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Typography — Subtitle
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_subtitle', [
            'label' => __( 'Card Subtitle', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'subtitle_color', [
            'label'     => __( 'Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(255,255,255,0.65)',
            'selectors' => [ '{{WRAPPER}} .pgw-card-subtitle' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'subtitle_typography',
            'selector' => '{{WRAPPER}} .pgw-card-subtitle',
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Category Badge
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_badge', [
            'label' => __( 'Category Badge', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'badge_bg', [
            'label'     => __( 'Background', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#EFF6FF',
            'selectors' => [ '{{WRAPPER}} .pgw-badge' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'badge_color', [
            'label'     => __( 'Text Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1A7FE8',
            'selectors' => [ '{{WRAPPER}} .pgw-badge' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'badge_typography',
            'selector' => '{{WRAPPER}} .pgw-badge',
        ]);

        $this->add_control( 'badge_border_radius', [
            'label'      => __( 'Border Radius', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'default'    => [ 'size' => 9999, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .pgw-badge' => 'border-radius: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Button
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_button', [
            'label' => __( 'Card Button', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'btn_text_color', [
            'label'     => __( 'Text Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#FFFFFF',
            'selectors' => [ '{{WRAPPER}} .pgw-btn' => 'color: {{VALUE}};' ],
        ]);

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'btn_typography',
            'selector' => '{{WRAPPER}} .pgw-btn',
        ]);

        $this->add_control( 'btn_padding', [
            'label'      => __( 'Padding', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default'    => [ 'top' => 9, 'right' => 18, 'bottom' => 9, 'left' => 18, 'unit' => 'px', 'isLinked' => false ],
            'selectors'  => [
                '{{WRAPPER}} .pgw-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_control( 'btn_border_radius', [
            'label'      => __( 'Border Radius', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'default'    => [ 'size' => 9999, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .pgw-btn' => 'border-radius: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();

        /* ══════════════════════════════════════════════
           STYLE: Meta Bar
        ══════════════════════════════════════════════ */
        $this->start_controls_section( 'style_meta', [
            'label' => __( 'Meta Bar (Showing N projects)', 'portfolio-grid-widget' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_control( 'meta_text_color', [
            'label'     => __( 'Text Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#94A3B8',
            'selectors' => [ '{{WRAPPER}} .pgw-meta-bar .pgw-count-text' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control( 'meta_count_color', [
            'label'     => __( 'Count Number Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#0F172A',
            'selectors' => [ '{{WRAPPER}} .pgw-meta-bar .pgw-count-num' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control( 'meta_pill_bg', [
            'label'     => __( '"Hover to preview" Pill Background', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#EFF6FF',
            'selectors' => [ '{{WRAPPER}} .pgw-hover-pill' => 'background-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'meta_pill_color', [
            'label'     => __( '"Hover to preview" Pill Text Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#1A7FE8',
            'selectors' => [ '{{WRAPPER}} .pgw-hover-pill' => 'color: {{VALUE}};' ],
        ]);

        $this->add_control( 'meta_pill_border_color', [
            'label'     => __( '"Hover to preview" Pill Border Color', 'portfolio-grid-widget' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#DBEAFE',
            'selectors' => [ '{{WRAPPER}} .pgw-hover-pill' => 'border-color: {{VALUE}};' ],
        ]);

        $this->add_control( 'meta_margin_bottom', [
            'label'      => __( 'Margin Bottom', 'portfolio-grid-widget' ),
            'type'       => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'default'    => [ 'size' => 36, 'unit' => 'px' ],
            'selectors'  => [ '{{WRAPPER}} .pgw-meta-bar' => 'margin-bottom: {{SIZE}}{{UNIT}};' ],
        ]);

        $this->end_controls_section();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // RENDER
    // ─────────────────────────────────────────────────────────────────────────
    protected function render() {
        $settings  = $this->get_settings_for_display();
        $grid_id   = esc_attr( $settings['grid_id'] ?? 'pgw-grid-1' );
        $projects  = $settings['projects'] ?? [];
        $cats_raw  = $settings['categories'] ?? [];
        $show_meta = ( $settings['show_meta_bar'] ?? 'yes' ) === 'yes';

        // Build categories list
        $categories = [];
        foreach ( $cats_raw as $cat ) {
            $name = trim( $cat['cat_name'] );
            if ( $name ) $categories[] = $name;
        }

        // Encode data for JS
        $projects_data = [];
        foreach ( $projects as $p ) {
            $link_url    = isset( $p['card_link']['url'] ) ? $p['card_link']['url'] : '';
            $link_ext    = isset( $p['card_link']['is_external'] ) && $p['card_link']['is_external'] ? 'target="_blank" rel="noopener noreferrer"' : '';
            $link_nofollow = isset( $p['card_link']['nofollow'] ) && $p['card_link']['nofollow'] ? ' rel="nofollow"' : '';

            $projects_data[] = [
                'image'    => isset( $p['card_image']['url'] ) ? esc_url( $p['card_image']['url'] ) : '',
                'title'    => esc_html( $p['card_title'] ?? '' ),
                'subtitle' => esc_html( $p['card_subtitle'] ?? '' ),
                'category' => esc_html( $p['card_category'] ?? '' ),
                'year'     => esc_html( $p['card_year'] ?? '' ),
                'accent'   => esc_attr( $p['card_accent'] ?? '#1A7FE8' ),
                'btn'      => esc_html( $p['card_btn_label'] ?? 'View Case Study' ),
                'link'     => esc_url( $link_url ),
                'external' => ! empty( $p['card_link']['is_external'] ),
                'nofollow' => ! empty( $p['card_link']['nofollow'] ),
            ];
        }
        ?>

        <div class="pgw-section">
            <div
                class="pgw-grid-root"
                id="<?php echo $grid_id; ?>"
                data-grid-id="<?php echo $grid_id; ?>"
                data-projects="<?php echo esc_attr( wp_json_encode( $projects_data ) ); ?>"
                data-categories="<?php echo esc_attr( wp_json_encode( $categories ) ); ?>"
                data-show-meta="<?php echo $show_meta ? 'yes' : 'no'; ?>"
            >
                <?php if ( $show_meta ) : ?>
                <div class="pgw-meta-bar">
                    <p class="pgw-count-text">
                        Showing <span class="pgw-count-num"><?php echo count( $projects ); ?></span>
                        <span class="pgw-count-label"><?php echo count( $projects ) === 1 ? 'project' : 'projects'; ?></span>
                    </p>
                    <div class="pgw-hover-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 7H4M16 12H8M12 17H8"/>
                        </svg>
                        <span>Hover to preview</span>
                    </div>
                </div>
                <?php endif; ?>

                <div class="pgw-masonry-grid">
                    <div class="pgw-col"></div>
                    <div class="pgw-col"></div>
                    <div class="pgw-col"></div>
                </div>
            </div>
        </div>

        <?php
    }
}
