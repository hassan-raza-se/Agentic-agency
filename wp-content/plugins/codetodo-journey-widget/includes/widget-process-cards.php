<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Utils;

class CodeTodo_Process_Cards_Widget extends Widget_Base {

    public function get_name() { return 'codetodo_process_cards'; }
    public function get_title() { return __( 'Process Cards Vertical', 'codetodo-journey' ); }
    public function get_icon() { return 'eicon-time-line'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords() { return [ 'process', 'timeline', 'cards', 'vertical', 'steps', 'codetodo' ]; }

    protected function register_controls() {

        $this->start_controls_section( 'section_cards', [
            'label' => __( 'Cards', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $repeater = new Repeater();

        $repeater->add_control( 'media_type', [
            'label'   => __( 'Visual Type', 'codetodo-journey' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'icon',
            'options' => [
                'icon'  => __( 'Icon', 'codetodo-journey' ),
                'image' => __( 'Image', 'codetodo-journey' ),
            ],
        ] );

        $repeater->add_control( 'selected_icon', [
            'label'   => __( 'Icon', 'codetodo-journey' ),
            'type'    => Controls_Manager::ICONS,
            'default' => [
                'value'   => 'fas fa-search',
                'library' => 'fa-solid',
            ],
            'condition' => [ 'media_type' => 'icon' ],
        ] );

        $repeater->add_control( 'selected_image', [
            'label' => __( 'Image', 'codetodo-journey' ),
            'type'  => Controls_Manager::MEDIA,
            'default' => [ 'url' => Utils::get_placeholder_image_src() ],
            'condition' => [ 'media_type' => 'image' ],
        ] );

        $repeater->add_control( 'step', [
            'label'       => __( 'Step Label', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => 'DISCOVERY',
            'label_block' => true,
        ] );

        $repeater->add_control( 'duration', [
            'label'       => __( 'Duration', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => '1–2 weeks',
            'label_block' => true,
        ] );

        $repeater->add_control( 'title', [
            'label'       => __( 'Title', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => 'Understanding Your Vision',
            'label_block' => true,
        ] );

        $repeater->add_control( 'description', [
            'label'   => __( 'Description', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXTAREA,
            'rows'    => 4,
            'default' => 'Deep dive into your goals, target users, market position, and success metrics. We identify challenges and opportunities.',
        ] );

        $repeater->add_control( 'deliverables_heading', [
            'label'   => __( 'Deliverables Heading', 'codetodo-journey' ),
            'type'    => Controls_Manager::TEXT,
            'default' => 'KEY DELIVERABLES',
        ] );

        $repeater->add_control( 'deliverables', [
            'label'       => __( 'Deliverables (one per line)', 'codetodo-journey' ),
            'type'        => Controls_Manager::TEXTAREA,
            'rows'        => 4,
            'default'     => "Research report\nCompetitive analysis\nProject roadmap",
            'placeholder' => "Research report\nCompetitive analysis\nProject roadmap",
        ] );

        $repeater->add_control( 'is_ongoing', [
            'label'        => __( 'Ongoing Style for Duration', 'codetodo-journey' ),
            'type'         => Controls_Manager::SWITCHER,
            'label_on'     => __( 'Yes', 'codetodo-journey' ),
            'label_off'    => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default'      => '',
        ] );

        $repeater->add_control( 'item_style_heading', [
            'label'     => __( 'Per Card Colors', 'codetodo-journey' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ] );

        $repeater->add_control( 'accent_color', [
            'label'       => __( 'Accent Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '#1A7FE8',
            'description' => __( 'Used for icon background, hover highlights, chips, and line highlight.', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'accent_secondary_color', [
            'label'       => __( 'Accent Secondary Color', 'codetodo-journey' ),
            'type'        => Controls_Manager::COLOR,
            'default'     => '#7C3AED',
            'description' => __( 'Used in the icon gradient and left hover bar.', 'codetodo-journey' ),
        ] );

        $this->add_control( 'cards', [
            'label'       => __( 'Process Cards', 'codetodo-journey' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                [
                    'media_type' => 'icon',
                    'step' => 'DISCOVERY',
                    'duration' => '1–2 weeks',
                    'title' => 'Understanding Your Vision',
                    'description' => 'Deep dive into your goals, target users, market position, and success metrics. We identify challenges and opportunities.',
                    'deliverables_heading' => 'KEY DELIVERABLES',
                    'deliverables' => "Research report\nCompetitive analysis\nProject roadmap",
                    'accent_color' => '#1A7FE8',
                    'accent_secondary_color' => '#7C3AED',
                    'selected_icon' => [ 'value' => 'fas fa-search', 'library' => 'fa-solid' ],
                ],
                [
                    'media_type' => 'icon',
                    'step' => 'DESIGN',
                    'duration' => '2–4 weeks',
                    'title' => 'Creating User-Centered Designs',
                    'description' => 'Wireframes, prototypes, and high-fidelity designs focused on user experience and your brand identity.',
                    'deliverables_heading' => 'KEY DELIVERABLES',
                    'deliverables' => "Wireframes\nInteractive prototypes\nDesign system",
                    'accent_color' => '#1A7FE8',
                    'accent_secondary_color' => '#7C3AED',
                    'selected_icon' => [ 'value' => 'fas fa-pen', 'library' => 'fa-solid' ],
                ],
                [
                    'media_type' => 'icon',
                    'step' => 'DEVELOP',
                    'duration' => '4–8 weeks',
                    'title' => 'Building With Modern Tech',
                    'description' => 'Clean, scalable code using industry best practices. Regular updates and iterative development.',
                    'deliverables_heading' => 'KEY DELIVERABLES',
                    'deliverables' => "Functional application\nCode repository\nDocumentation",
                    'accent_color' => '#1A7FE8',
                    'accent_secondary_color' => '#7C3AED',
                    'selected_icon' => [ 'value' => 'fas fa-code', 'library' => 'fa-solid' ],
                ],
            ],
            'title_field' => '{{{ step }}} — {{{ title }}}',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', [
            'label' => __( 'Layout', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'container_max_width', [
            'label' => __( 'Container Max Width', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'range' => [
                'px' => [ 'min' => 320, 'max' => 1600 ],
                '%'  => [ 'min' => 50, 'max' => 100 ],
            ],
            'default' => [ 'unit' => 'px', 'size' => 860 ],
        ] );

        $this->add_responsive_control( 'outer_padding', [
            'label' => __( 'Outer Side Padding', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
            'desktop_default' => [ 'size' => 80, 'unit' => 'px' ],
            'tablet_default' => [ 'size' => 40, 'unit' => 'px' ],
            'mobile_default' => [ 'size' => 20, 'unit' => 'px' ],
        ] );

        $this->add_responsive_control( 'section_padding_y', [
            'label' => __( 'Section Top/Bottom Padding', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 200 ] ],
            'default' => [ 'size' => 0, 'unit' => 'px' ],
        ] );

        $this->add_control( 'section_bg', [
            'label' => __( 'Section Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'transparent',
        ] );

        $this->add_control( 'card_gap', [
            'label' => __( 'Card Gap', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default' => [ 'size' => 16, 'unit' => 'px' ],
        ] );

        $this->add_control( 'timeline_column_width', [
            'label' => __( 'Left Timeline Width', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 32, 'max' => 100 ] ],
            'default' => [ 'size' => 48, 'unit' => 'px' ],
        ] );

        $this->add_control( 'timeline_card_spacing', [
            'label' => __( 'Timeline to Card Spacing', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            'default' => [ 'size' => 16, 'unit' => 'px' ],
        ] );

        $this->add_control( 'mobile_tilt', [
            'label' => __( 'Enable 3D Tilt on Desktop Only', 'codetodo-journey' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'codetodo-journey' ),
            'label_off' => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default' => 'yes',
            'description' => __( 'Disables tilt effect on touch devices for smoother mobile UX.', 'codetodo-journey' ),
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_card_style', [
            'label' => __( 'Card Style', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'card_bg', [
            'label' => __( 'Card Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'card_border', [
            'label' => __( 'Card Border Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#D9E4F1',
        ] );

        $this->add_control( 'card_border_width', [
            'label' => __( 'Card Border Width', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 4 ] ],
            'default' => [ 'size' => 1, 'unit' => 'px' ],
        ] );

        $this->add_control( 'card_radius', [
            'label' => __( 'Card Border Radius', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default' => [ 'size' => 16, 'unit' => 'px' ],
        ] );

        $this->add_responsive_control( 'card_padding', [
            'label' => __( 'Card Padding', 'codetodo-journey' ),
            'type' => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px' ],
            'default' => [ 'top' => 28, 'right' => 32, 'bottom' => 28, 'left' => 32, 'unit' => 'px' ],
        ] );

        $this->add_control( 'card_shadow', [
            'label' => __( 'Card Shadow', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => '0 2px 12px rgba(0,0,0,0.05)',
        ] );

        $this->add_control( 'card_shadow_hover', [
            'label' => __( 'Card Hover Shadow', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => '0 20px 56px rgba(26,127,232,0.14), 0 6px 20px rgba(0,0,0,0.08)',
        ] );

        $this->add_control( 'divider_color', [
            'label' => __( 'Divider Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#E8EEF5',
        ] );

        $this->add_control( 'watermark_size', [
            'label' => __( 'Watermark Number Size', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 40, 'max' => 180 ] ],
            'default' => [ 'size' => 88, 'unit' => 'px' ],
        ] );

        $this->add_control( 'watermark_color', [
            'label' => __( 'Watermark Default Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(226,232,240,0.55)',
        ] );

        $this->add_control( 'watermark_hover_color', [
            'label' => __( 'Watermark Hover Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(26,127,232,0.07)',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_timeline_style', [
            'label' => __( 'Timeline Style', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'number_color', [
            'label' => __( 'Number Default Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#C5D4E8',
        ] );

        $this->add_control( 'timeline_line_color', [
            'label' => __( 'Line Default Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->add_control( 'timeline_number_top_offset', [
            'label' => __( 'Number Top Offset', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
            'default' => [ 'size' => 32, 'unit' => 'px' ],
        ] );

        $this->add_control( 'timeline_line_top_space', [
            'label' => __( 'Line Space Below Number', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default' => [ 'size' => 8, 'unit' => 'px' ],
        ] );

        $this->add_control( 'timeline_line_width', [
            'label' => __( 'Line Width', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 1, 'max' => 6 ] ],
            'default' => [ 'size' => 2, 'unit' => 'px' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_icon_style', [
            'label' => __( 'Icon / Image Box', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'icon_box_size', [
            'label' => __( 'Box Size', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 28, 'max' => 90 ] ],
            'default' => [ 'size' => 44, 'unit' => 'px' ],
        ] );

        $this->add_control( 'icon_box_radius', [
            'label' => __( 'Box Border Radius', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 30 ] ],
            'default' => [ 'size' => 10, 'unit' => 'px' ],
        ] );

        $this->add_control( 'icon_color', [
            'label' => __( 'Icon Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );

        $this->add_control( 'icon_size', [
            'label' => __( 'Icon Size', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 10, 'max' => 40 ] ],
            'default' => [ 'size' => 18, 'unit' => 'px' ],
        ] );

        $this->add_control( 'image_size', [
            'label' => __( 'Image Size', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 10, 'max' => 42 ] ],
            'default' => [ 'size' => 20, 'unit' => 'px' ],
        ] );

        $this->add_control( 'icon_shadow', [
            'label' => __( 'Box Shadow', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => '0 3px 10px rgba(26,127,232,0.2)',
        ] );

        $this->add_control( 'icon_shadow_hover', [
            'label' => __( 'Hover Shadow', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => '0 8px 24px rgba(26,127,232,0.45)',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_chip_style', [
            'label' => __( 'Duration & Deliverable Chips', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'chip_radius', [
            'label' => __( 'Chip Border Radius', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 999 ] ],
            'default' => [ 'size' => 999, 'unit' => 'px' ],
        ] );

        $this->add_control( 'duration_bg', [
            'label' => __( 'Duration Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#EFF6FF',
        ] );

        $this->add_control( 'duration_text', [
            'label' => __( 'Duration Text Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'duration_border', [
            'label' => __( 'Duration Border Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#DBEAFE',
        ] );

        $this->add_control( 'ongoing_bg', [
            'label' => __( 'Ongoing Duration Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FFF7ED',
        ] );

        $this->add_control( 'ongoing_text', [
            'label' => __( 'Ongoing Duration Text Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#EA580C',
        ] );

        $this->add_control( 'ongoing_border', [
            'label' => __( 'Ongoing Duration Border Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FED7AA',
        ] );

        $this->add_control( 'deliverable_bg', [
            'label' => __( 'Deliverable Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#F8FAFC',
        ] );

        $this->add_control( 'deliverable_bg_hover', [
            'label' => __( 'Deliverable Hover Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#EFF6FF',
        ] );

        $this->add_control( 'deliverable_border', [
            'label' => __( 'Deliverable Border', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );

        $this->add_control( 'deliverable_border_hover', [
            'label' => __( 'Deliverable Hover Border', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#BFDBFE',
        ] );

        $this->add_control( 'deliverable_text', [
            'label' => __( 'Deliverable Text Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#334155',
        ] );

        $this->add_control( 'deliverable_text_hover', [
            'label' => __( 'Deliverable Hover Text Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_typography', [
            'label' => __( 'Typography', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'number_typography',
            'label' => __( 'Number Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-number',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'step_typography',
            'label' => __( 'Step Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-step-label',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'duration_typography',
            'label' => __( 'Duration Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-duration',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'title_typography',
            'label' => __( 'Title Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-title',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'description_typography',
            'label' => __( 'Description Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-desc',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'deliverables_heading_typography',
            'label' => __( 'Deliverables Heading Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-deliverables-heading',
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'deliverable_typography',
            'label' => __( 'Deliverable Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctpp-chip',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $cards = $s['cards'] ?? [];
        if ( empty( $cards ) ) {
            return;
        }

        $uid = 'ctpp-' . $this->get_id();
        $max_width = ! empty( $s['container_max_width']['size'] ) ? $s['container_max_width']['size'] . ( $s['container_max_width']['unit'] ?? 'px' ) : '860px';
        $section_pad = ! empty( $s['section_padding_y']['size'] ) ? $s['section_padding_y']['size'] . 'px' : '0px';
        $outer_padding_desktop = ! empty( $s['outer_padding']['size'] ) ? $s['outer_padding']['size'] . 'px' : '80px';
        $card_gap = $s['card_gap']['size'] ?? 16;
        $timeline_col_width = $s['timeline_column_width']['size'] ?? 48;
        $timeline_card_spacing = $s['timeline_card_spacing']['size'] ?? 16;
        $line_width = $s['timeline_line_width']['size'] ?? 2;
        $number_top = $s['timeline_number_top_offset']['size'] ?? 32;
        $line_space_below_number = $s['timeline_line_top_space']['size'] ?? 8;
        $card_radius = $s['card_radius']['size'] ?? 16;
        $border_width = $s['card_border_width']['size'] ?? 1;
        $icon_box_size = $s['icon_box_size']['size'] ?? 44;
        $icon_box_radius = $s['icon_box_radius']['size'] ?? 10;
        $icon_size = $s['icon_size']['size'] ?? 18;
        $image_size = $s['image_size']['size'] ?? 20;
        $watermark_size = $s['watermark_size']['size'] ?? 88;
        $chip_radius = $s['chip_radius']['size'] ?? 999;

        $card_padding = $s['card_padding'] ?? [ 'top' => 28, 'right' => 32, 'bottom' => 28, 'left' => 32, 'unit' => 'px' ];
        $card_padding_css = sprintf(
            '%s%s %s%s %s%s %s%s',
            $card_padding['top'] ?? 28, $card_padding['unit'] ?? 'px',
            $card_padding['right'] ?? 32, $card_padding['unit'] ?? 'px',
            $card_padding['bottom'] ?? 28, $card_padding['unit'] ?? 'px',
            $card_padding['left'] ?? 32, $card_padding['unit'] ?? 'px'
        );

        $card_bg = $s['card_bg'] ?? '#FFFFFF';
        $card_border = $s['card_border'] ?? '#D9E4F1';
        $card_shadow = $s['card_shadow'] ?? '0 2px 12px rgba(0,0,0,0.05)';
        $card_shadow_hover = $s['card_shadow_hover'] ?? '0 20px 56px rgba(26,127,232,0.14), 0 6px 20px rgba(0,0,0,0.08)';
        $divider_color = $s['divider_color'] ?? '#E8EEF5';
        $section_bg = $s['section_bg'] ?? 'transparent';
        $number_color = $s['number_color'] ?? '#C5D4E8';
        $timeline_line_color = $s['timeline_line_color'] ?? '#E2E8F0';
        $watermark_color = $s['watermark_color'] ?? 'rgba(226,232,240,0.55)';
        $watermark_hover_color = $s['watermark_hover_color'] ?? 'rgba(26,127,232,0.07)';
        $icon_color = $s['icon_color'] ?? '#FFFFFF';
        $icon_shadow = $s['icon_shadow'] ?? '0 3px 10px rgba(26,127,232,0.2)';
        $icon_shadow_hover = $s['icon_shadow_hover'] ?? '0 8px 24px rgba(26,127,232,0.45)';
        $duration_bg = $s['duration_bg'] ?? '#EFF6FF';
        $duration_text = $s['duration_text'] ?? '#1A7FE8';
        $duration_border = $s['duration_border'] ?? '#DBEAFE';
        $ongoing_bg = $s['ongoing_bg'] ?? '#FFF7ED';
        $ongoing_text = $s['ongoing_text'] ?? '#EA580C';
        $ongoing_border = $s['ongoing_border'] ?? '#FED7AA';
        $deliverable_bg = $s['deliverable_bg'] ?? '#F8FAFC';
        $deliverable_bg_hover = $s['deliverable_bg_hover'] ?? '#EFF6FF';
        $deliverable_border = $s['deliverable_border'] ?? '#E2E8F0';
        $deliverable_border_hover = $s['deliverable_border_hover'] ?? '#BFDBFE';
        $deliverable_text = $s['deliverable_text'] ?? '#334155';
        $deliverable_text_hover = $s['deliverable_text_hover'] ?? '#1A7FE8';
        $desktop_only_tilt = ( $s['mobile_tilt'] ?? 'yes' ) === 'yes' ? 'yes' : 'no';

        $this->add_render_attribute( 'wrap', [
            'class' => [ 'ctpp-wrap', $uid ],
            'data-card-border' => $card_border,
            'data-card-shadow' => $card_shadow,
            'data-card-shadow-hover' => $card_shadow_hover,
            'data-desktop-only-tilt' => $desktop_only_tilt,
        ] );
        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrap' ); ?> style="background:<?php echo esc_attr( $section_bg ); ?>;padding:<?php echo esc_attr( $section_pad ); ?> 0;">
            <div class="ctpp-outer" style="max-width:<?php echo esc_attr( $max_width ); ?>;padding-left:<?php echo esc_attr( $outer_padding_desktop ); ?>;padding-right:<?php echo esc_attr( $outer_padding_desktop ); ?>;">
                <div class="ctpp-list" style="gap:0;">
                    <?php foreach ( $cards as $index => $card ) :
                        $number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
                        $accent = ! empty( $card['accent_color'] ) ? $card['accent_color'] : '#1A7FE8';
                        $accent_secondary = ! empty( $card['accent_secondary_color'] ) ? $card['accent_secondary_color'] : '#7C3AED';
                        $duration_class = ! empty( $card['is_ongoing'] ) ? 'ctpp-duration--ongoing' : '';
                        $deliverables = preg_split( '/\r\n|\r|\n/', (string) ( $card['deliverables'] ?? '' ) );
                        $deliverables = array_filter( array_map( 'trim', $deliverables ) );
                        ?>
                        <div class="ctpp-row">
                            <div class="ctpp-timeline" style="width:<?php echo esc_attr( $timeline_col_width ); ?>px;padding-top:<?php echo esc_attr( $number_top ); ?>px;">
                                <span class="ctpp-number" style="color:<?php echo esc_attr( $number_color ); ?>;"><?php echo esc_html( $number ); ?></span>
                                <?php if ( $index !== count( $cards ) - 1 ) : ?>
                                    <span class="ctpp-line" style="margin-top:<?php echo esc_attr( $line_space_below_number ); ?>px;background:<?php echo esc_attr( $timeline_line_color ); ?>;width:<?php echo esc_attr( $line_width ); ?>px;"></span>
                                <?php endif; ?>
                            </div>

                            <div class="ctpp-card-wrap" style="margin-left:<?php echo esc_attr( $timeline_card_spacing ); ?>px;margin-bottom:<?php echo $index !== count( $cards ) - 1 ? esc_attr( $card_gap ) . 'px' : '0'; ?>;">
                                <div class="ctpp-card" data-accent="<?php echo esc_attr( $accent ); ?>" data-accent-secondary="<?php echo esc_attr( $accent_secondary ); ?>" style="background:<?php echo esc_attr( $card_bg ); ?>;border:<?php echo esc_attr( $border_width ); ?>px solid <?php echo esc_attr( $card_border ); ?>;border-radius:<?php echo esc_attr( $card_radius ); ?>px;padding:<?php echo esc_attr( $card_padding_css ); ?>;box-shadow:<?php echo esc_attr( $card_shadow ); ?>;--ctpp-watermark-size:<?php echo esc_attr( $watermark_size ); ?>px;--ctpp-icon-box-size:<?php echo esc_attr( $icon_box_size ); ?>px;--ctpp-icon-box-radius:<?php echo esc_attr( $icon_box_radius ); ?>px;--ctpp-icon-size:<?php echo esc_attr( $icon_size ); ?>px;--ctpp-image-size:<?php echo esc_attr( $image_size ); ?>px;--ctpp-chip-radius:<?php echo esc_attr( $chip_radius ); ?>px;--ctpp-divider-color:<?php echo esc_attr( $divider_color ); ?>;--ctpp-watermark-color:<?php echo esc_attr( $watermark_color ); ?>;--ctpp-watermark-hover-color:<?php echo esc_attr( $watermark_hover_color ); ?>;--ctpp-icon-color:<?php echo esc_attr( $icon_color ); ?>;--ctpp-icon-shadow:<?php echo esc_attr( $icon_shadow ); ?>;--ctpp-icon-shadow-hover:<?php echo esc_attr( $icon_shadow_hover ); ?>;--ctpp-duration-bg:<?php echo esc_attr( $duration_bg ); ?>;--ctpp-duration-text:<?php echo esc_attr( $duration_text ); ?>;--ctpp-duration-border:<?php echo esc_attr( $duration_border ); ?>;--ctpp-ongoing-bg:<?php echo esc_attr( $ongoing_bg ); ?>;--ctpp-ongoing-text:<?php echo esc_attr( $ongoing_text ); ?>;--ctpp-ongoing-border:<?php echo esc_attr( $ongoing_border ); ?>;--ctpp-deliverable-bg:<?php echo esc_attr( $deliverable_bg ); ?>;--ctpp-deliverable-bg-hover:<?php echo esc_attr( $deliverable_bg_hover ); ?>;--ctpp-deliverable-border:<?php echo esc_attr( $deliverable_border ); ?>;--ctpp-deliverable-border-hover:<?php echo esc_attr( $deliverable_border_hover ); ?>;--ctpp-deliverable-text:<?php echo esc_attr( $deliverable_text ); ?>;--ctpp-deliverable-text-hover:<?php echo esc_attr( $deliverable_text_hover ); ?>;">
                                    <div class="ctpp-shine"></div>
                                    <div class="ctpp-left-bar"></div>
                                    <div class="ctpp-watermark"><?php echo esc_html( $number ); ?></div>

                                    <div class="ctpp-top-row">
                                        <div class="ctpp-media-box">
                                            <?php if ( ( $card['media_type'] ?? 'icon' ) === 'image' && ! empty( $card['selected_image']['url'] ) ) : ?>
                                                <img class="ctpp-image" src="<?php echo esc_url( $card['selected_image']['url'] ); ?>" alt="<?php echo esc_attr( $card['title'] ?? $card['step'] ?? 'Process image' ); ?>">
                                            <?php else : ?>
                                                <span class="ctpp-icon">
                                                    <?php Icons_Manager::render_icon( $card['selected_icon'] ?? [], [ 'aria-hidden' => 'true' ] ); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="ctpp-meta">
                                            <span class="ctpp-step-label"><?php echo esc_html( $card['step'] ?? '' ); ?></span>
                                            <span class="ctpp-meta-dot"></span>
                                            <span class="ctpp-duration <?php echo esc_attr( $duration_class ); ?>">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                                <span><?php echo esc_html( $card['duration'] ?? '' ); ?></span>
                                            </span>
                                        </div>
                                    </div>

                                    <h3 class="ctpp-title"><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
                                    <div class="ctpp-desc"><?php echo esc_html( $card['description'] ?? '' ); ?></div>
                                    <div class="ctpp-divider"></div>

                                    <div class="ctpp-deliverables-heading"><?php echo esc_html( $card['deliverables_heading'] ?? 'KEY DELIVERABLES' ); ?></div>
                                    <?php if ( ! empty( $deliverables ) ) : ?>
                                        <div class="ctpp-chips">
                                            <?php foreach ( $deliverables as $item ) : ?>
                                                <span class="ctpp-chip">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                    <span><?php echo esc_html( $item ); ?></span>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
