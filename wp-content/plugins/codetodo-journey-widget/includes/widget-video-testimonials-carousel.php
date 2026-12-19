<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Utils;

class CodeTodo_Video_Testimonials_Carousel_Widget extends Widget_Base {

    public function get_name() { return 'codetodo_video_testimonials_carousel'; }
    public function get_title() { return __( 'Video Testimonials Carousel', 'codetodo-journey' ); }
    public function get_icon() { return 'eicon-video-camera'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords() { return [ 'video', 'testimonials', 'carousel', 'reviews', 'slider', 'codetodo' ]; }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', [
            'label' => __( 'Cards', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'autoplay_all', [
            'label' => __( 'Autoplay Videos on Section View', 'codetodo-journey' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'codetodo-journey' ),
            'label_off' => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default' => '',
            'description' => __( 'When enabled, videos try to play muted automatically after the section enters the viewport.', 'codetodo-journey' ),
        ] );

        $this->add_control( 'loop_videos', [
            'label' => __( 'Loop Videos', 'codetodo-journey' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'codetodo-journey' ),
            'label_off' => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ] );

        $this->add_control( 'show_controls', [
            'label' => __( 'Show Video Controls', 'codetodo-journey' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'codetodo-journey' ),
            'label_off' => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default' => '',
        ] );

        $repeater = new Repeater();

        $repeater->add_control( 'video_source', [
            'label' => __( 'Video Source Type', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => 'upload',
            'options' => [
                'upload' => __( 'Uploaded Video', 'codetodo-journey' ),
                'external' => __( 'External Video URL', 'codetodo-journey' ),
            ],
        ] );

        $repeater->add_control( 'video_file', [
            'label' => __( 'Uploaded Video', 'codetodo-journey' ),
            'type' => Controls_Manager::MEDIA,
            'media_types' => [ 'video' ],
            'condition' => [ 'video_source' => 'upload' ],
        ] );

        $repeater->add_control( 'video_url', [
            'label' => __( 'External Video URL', 'codetodo-journey' ),
            'type' => Controls_Manager::URL,
            'placeholder' => __( 'https://example.com/video.mp4', 'codetodo-journey' ),
            'show_external' => false,
            'dynamic' => [ 'active' => true ],
            'condition' => [ 'video_source' => 'external' ],
            'description' => __( 'Use a direct MP4/WebM file URL. YouTube and Vimeo links are not supported in this widget.', 'codetodo-journey' ),
        ] );

        $repeater->add_control( 'thumbnail', [
            'label' => __( 'Thumbnail / Poster', 'codetodo-journey' ),
            'type' => Controls_Manager::MEDIA,
            'default' => [ 'url' => Utils::get_placeholder_image_src() ],
        ] );

        $repeater->add_control( 'quote', [
            'label' => __( 'Quote', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXTAREA,
            'rows' => 4,
            'default' => 'Code Todo helped us ship faster without compromising quality.',
        ] );

        $repeater->add_control( 'rating', [
            'label' => __( 'Star Rating', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => '5',
            'options' => [ '1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4', '5'=>'5' ],
        ] );

        $repeater->add_control( 'author_name', [
            'label' => __( 'Author Name', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => 'Coleton Wright',
            'label_block' => true,
        ] );

        $repeater->add_control( 'author_role', [
            'label' => __( 'Designation', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => 'Founder, Ditytruck.com',
            'label_block' => true,
        ] );

        $repeater->add_control( 'quote_icon_show', [
            'label' => __( 'Show Quote Badge', 'codetodo-journey' ),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'codetodo-journey' ),
            'label_off' => __( 'No', 'codetodo-journey' ),
            'return_value' => 'yes',
            'default' => 'yes',
        ] );

        $repeater->add_control( 'card_accent', [
            'label' => __( 'Card Accent Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->add_control( 'cards', [
            'label' => __( 'Video Testimonial Cards', 'codetodo-journey' ),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'title_field' => '{{{ author_name }}}',
            'default' => [
                [
                    'quote' => 'What stood out to me was their professionalism and attention to detail. One of the best teams we have worked with.',
                    'author_name' => 'Coleton Wright',
                    'author_role' => 'Founder, Ditytruck.com',
                    'rating' => '5',
                    'quote_icon_show' => 'yes',
                    'card_accent' => '#1A7FE8',
                ],
                [
                    'quote' => 'They built our mobile app on time and on budget. Communication was smooth from start to finish.',
                    'author_name' => 'Mitch Jorgensen',
                    'author_role' => 'Founder, Dream Ring Labs',
                    'rating' => '5',
                    'quote_icon_show' => 'yes',
                    'card_accent' => '#1A7FE8',
                ],
                [
                    'quote' => 'Their work created real operational impact for us in a very short time.',
                    'author_name' => 'Priya Mehta',
                    'author_role' => 'CTO, AutoFlow',
                    'rating' => '5',
                    'quote_icon_show' => 'yes',
                    'card_accent' => '#1A7FE8',
                ],
            ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_layout', [
            'label' => __( 'Layout', 'codetodo-journey' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'outer_padding', [
            'label' => __( 'Outer Side Padding', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 120 ] ],
            'desktop_default' => [ 'size' => 0, 'unit' => 'px' ],
            'tablet_default' => [ 'size' => 0, 'unit' => 'px' ],
            'mobile_default' => [ 'size' => 0, 'unit' => 'px' ],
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

        $this->add_control( 'card_radius', [
            'label' => __( 'Card Radius', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default' => [ 'size' => 20, 'unit' => 'px' ],
        ] );

        $this->add_control( 'card_height_desktop', [
            'label' => __( 'Card Height Desktop', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 280, 'max' => 700 ] ],
            'default' => [ 'size' => 420, 'unit' => 'px' ],
        ] );

        $this->add_control( 'card_height_mobile', [
            'label' => __( 'Card Height Mobile', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 280, 'max' => 800 ] ],
            'default' => [ 'size' => 460, 'unit' => 'px' ],
        ] );

        $this->add_control( 'gap_desktop', [
            'label' => __( 'Desktop / Tablet Gap', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
            'default' => [ 'size' => 20, 'unit' => 'px' ],
        ] );

        $this->add_control( 'gap_mobile', [
            'label' => __( 'Mobile Gap', 'codetodo-journey' ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px' ],
            'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
            'default' => [ 'size' => 14, 'unit' => 'px' ],
        ] );

        $this->add_control( 'media_fit', [
            'label' => __( 'Thumbnail / Video Fit', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => 'cover',
            'options' => [
                'cover' => __( 'Cover', 'codetodo-journey' ),
                'contain' => __( 'Contain', 'codetodo-journey' ),
                'fill' => __( 'Fill', 'codetodo-journey' ),
            ],
        ] );

        $this->add_control( 'media_position', [
            'label' => __( 'Thumbnail / Video Position', 'codetodo-journey' ),
            'type' => Controls_Manager::TEXT,
            'default' => 'center center',
            'description' => __( 'Example: center center, center top, 50% 30%', 'codetodo-journey' ),
        ] );

        $this->add_control( 'visible_desktop', [
            'label' => __( 'Cards on Desktop', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => '3',
            'options' => [ '1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4' ],
        ] );

        $this->add_control( 'visible_tablet', [
            'label' => __( 'Cards on Tablet', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => '2',
            'options' => [ '1'=>'1', '2'=>'2', '3'=>'3' ],
        ] );

        $this->add_control( 'visible_mobile', [
            'label' => __( 'Cards on Mobile', 'codetodo-journey' ),
            'type' => Controls_Manager::SELECT,
            'default' => '1',
            'options' => [ '1'=>'1', '2'=>'2' ],
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_style', [
            'label' => __( 'Colors', 'codetodo-journey' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_control( 'overlay_color', [
            'label' => __( 'Overlay Gradient Base', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(5,9,22,0.98)',
        ] );
        $this->add_control( 'text_color', [
            'label' => __( 'Quote Text Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.93)',
        ] );
        $this->add_control( 'role_color', [
            'label' => __( 'Designation Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => 'rgba(255,255,255,0.58)',
        ] );
        $this->add_control( 'star_color', [
            'label' => __( 'Star Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FBBF24',
        ] );
        $this->add_control( 'nav_bg', [
            'label' => __( 'Prev Button Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#FFFFFF',
        ] );
        $this->add_control( 'nav_border', [
            'label' => __( 'Prev Button Border', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#E2E8F0',
        ] );
        $this->add_control( 'next_bg', [
            'label' => __( 'Next Button Background', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );
        $this->add_control( 'next_bg_secondary', [
            'label' => __( 'Next Button Gradient End', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#0D5DB5',
        ] );
        $this->add_control( 'dot_inactive', [
            'label' => __( 'Inactive Dot Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#CBD5E1',
        ] );
        $this->add_control( 'dot_active', [
            'label' => __( 'Active Dot Color', 'codetodo-journey' ),
            'type' => Controls_Manager::COLOR,
            'default' => '#1A7FE8',
        ] );

        $this->end_controls_section();

        $this->start_controls_section( 'section_typography', [
            'label' => __( 'Typography', 'codetodo-journey' ),
            'tab' => Controls_Manager::TAB_STYLE,
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'quote_typography',
            'label' => __( 'Quote / Description Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctvtc-quote',
        ] );
        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'name_typography',
            'label' => __( 'Author Name Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctvtc-name',
        ] );
        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name' => 'role_typography',
            'label' => __( 'Designation Typography', 'codetodo-journey' ),
            'selector' => '{{WRAPPER}} .ctvtc-role',
        ] );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $cards = ! empty( $settings['cards'] ) ? $settings['cards'] : [];
        if ( empty( $cards ) ) return;

        $id = 'ctvtc-' . $this->get_id();
        $outer_padding_desktop = isset( $settings['outer_padding']['size'] ) ? (int) $settings['outer_padding']['size'] : 0;
        $outer_padding_tablet = isset( $settings['outer_padding_tablet']['size'] ) ? (int) $settings['outer_padding_tablet']['size'] : 0;
        $outer_padding_mobile = isset( $settings['outer_padding_mobile']['size'] ) ? (int) $settings['outer_padding_mobile']['size'] : 0;
        $section_padding_y = isset( $settings['section_padding_y']['size'] ) ? (int) $settings['section_padding_y']['size'] : 0;
        $card_radius = isset( $settings['card_radius']['size'] ) ? (int) $settings['card_radius']['size'] : 20;
        $card_height_desktop = isset( $settings['card_height_desktop']['size'] ) ? (int) $settings['card_height_desktop']['size'] : 420;
        $card_height_mobile = isset( $settings['card_height_mobile']['size'] ) ? (int) $settings['card_height_mobile']['size'] : 460;
        $gap_desktop = isset( $settings['gap_desktop']['size'] ) ? (int) $settings['gap_desktop']['size'] : 20;
        $gap_mobile = isset( $settings['gap_mobile']['size'] ) ? (int) $settings['gap_mobile']['size'] : 14;
        $visible_desktop = isset( $settings['visible_desktop'] ) ? max(1, (int) $settings['visible_desktop']) : 3;
        $visible_tablet = isset( $settings['visible_tablet'] ) ? max(1, (int) $settings['visible_tablet']) : 2;
        $visible_mobile = isset( $settings['visible_mobile'] ) ? max(1, (int) $settings['visible_mobile']) : 1;

        // Pre-calculate initial card width CSS vars (desktop) to prevent
        // flash of incorrect card sizes before JS fires on page load.
        $init_card_width_pct = round( 100 / $visible_desktop, 4 );
        $init_gap_offset     = round( $gap_desktop * ( $visible_desktop - 1 ) / $visible_desktop, 4 );

        $this->add_render_attribute( 'wrap', [
            'id'    => $id,
            'class' => 'ctvtc-wrap',
            'data-autoplay'        => ( $settings['autoplay_all']  === 'yes' ) ? 'yes' : 'no',
            'data-loop'            => ( $settings['loop_videos']   === 'yes' ) ? 'yes' : 'no',
            'data-controls'        => ( $settings['show_controls'] === 'yes' ) ? 'yes' : 'no',
            'data-visible-desktop' => $visible_desktop,
            'data-visible-tablet'  => $visible_tablet,
            'data-visible-mobile'  => $visible_mobile,
            'data-gap-desktop'     => $gap_desktop,
            'data-gap-mobile'      => $gap_mobile,
        ] );
        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrap' ); ?> style="
            --ctvtc-section-bg:           <?php echo esc_attr( $settings['section_bg']           ?: 'transparent' ); ?>;
            --ctvtc-overlay-base:         <?php echo esc_attr( $settings['overlay_color']         ?: 'rgba(5,9,22,0.98)' ); ?>;
            --ctvtc-text-color:           <?php echo esc_attr( $settings['text_color']            ?: 'rgba(255,255,255,0.93)' ); ?>;
            --ctvtc-role-color:           <?php echo esc_attr( $settings['role_color']            ?: 'rgba(255,255,255,0.58)' ); ?>;
            --ctvtc-star-color:           <?php echo esc_attr( $settings['star_color']            ?: '#FBBF24' ); ?>;
            --ctvtc-nav-bg:               <?php echo esc_attr( $settings['nav_bg']               ?: '#FFFFFF' ); ?>;
            --ctvtc-nav-border:           <?php echo esc_attr( $settings['nav_border']           ?: '#E2E8F0' ); ?>;
            --ctvtc-next-bg:              <?php echo esc_attr( $settings['next_bg']              ?: '#1A7FE8' ); ?>;
            --ctvtc-next-bg-secondary:    <?php echo esc_attr( $settings['next_bg_secondary']    ?: '#0D5DB5' ); ?>;
            --ctvtc-dot-inactive:         <?php echo esc_attr( $settings['dot_inactive']         ?: '#CBD5E1' ); ?>;
            --ctvtc-dot-active:           <?php echo esc_attr( $settings['dot_active']           ?: '#1A7FE8' ); ?>;
            --ctvtc-card-radius:          <?php echo (int) $card_radius; ?>px;
            --ctvtc-card-height:          <?php echo (int) $card_height_desktop; ?>px;
            --ctvtc-card-height-mobile:   <?php echo (int) $card_height_mobile; ?>px;
            --ctvtc-side-padding-desktop: <?php echo (int) $outer_padding_desktop; ?>px;
            --ctvtc-side-padding-tablet:  <?php echo (int) $outer_padding_tablet; ?>px;
            --ctvtc-side-padding-mobile:  <?php echo (int) $outer_padding_mobile; ?>px;
            --ctvtc-section-padding-y:    <?php echo (int) $section_padding_y; ?>px;
            --ctvtc-media-fit:            <?php echo esc_attr( ! empty( $settings['media_fit'] )      ? $settings['media_fit']      : 'cover' ); ?>;
            --ctvtc-media-position:       <?php echo esc_attr( ! empty( $settings['media_position'] ) ? $settings['media_position'] : 'center center' ); ?>;
            --ctvtc-gap:                  <?php echo (int) $gap_desktop; ?>px;
            --ctvtc-card-width:           <?php echo $init_card_width_pct; ?>%;
            --ctvtc-card-gap-offset:      <?php echo $init_gap_offset; ?>px;
        ">
            <div class="ctvtc-outer">
                <div class="ctvtc-nav-row">
                    <div class="ctvtc-dots" aria-label="Carousel Navigation"></div>
                    <div class="ctvtc-nav-buttons">
                        <button class="ctvtc-nav ctvtc-prev" type="button" aria-label="Previous slide">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m7-7-7 7 7 7"/></svg>
                        </button>
                        <button class="ctvtc-nav ctvtc-next" type="button" aria-label="Next slide">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
                <div class="ctvtc-track-mask">
                    <div class="ctvtc-track">
                        <?php foreach ( $cards as $index => $card ) :
                            $video_url = '';
                            if ( isset( $card['video_source'] ) && 'external' === $card['video_source'] ) {
                                $video_url = ! empty( $card['video_url']['url'] ) ? $card['video_url']['url'] : '';
                            } else {
                                $video_url = ! empty( $card['video_file']['url'] ) ? $card['video_file']['url'] : '';
                            }
                            $poster = ! empty( $card['thumbnail']['url'] ) ? $card['thumbnail']['url'] : '';
                            $has_custom_poster = ! empty( $poster );
                            $accent = ! empty( $card['card_accent'] ) ? $card['card_accent'] : '#1A7FE8';
                            $rating = ! empty( $card['rating'] ) ? (int) $card['rating'] : 5;
                            $show_quote_badge = ! empty( $card['quote_icon_show'] ) && 'yes' === $card['quote_icon_show'];
                            $name_initial = ! empty( $card['author_name'] ) ? strtoupper( substr( trim( $card['author_name'] ), 0, 1 ) ) : 'C';
                            ?>
                            <article class="ctvtc-card" data-index="<?php echo esc_attr( $index ); ?>" data-video-url="<?php echo esc_url( $video_url ); ?>" style="--ctvtc-card-accent: <?php echo esc_attr( $accent ); ?>;">
                                <div class="ctvtc-media">
                                    <?php if ( $video_url ) : ?>
                                        <video class="ctvtc-video" playsinline preload="metadata" poster="<?php echo esc_url( $poster ); ?>" <?php echo ( $settings['loop_videos'] === 'yes' ) ? 'loop muted' : 'muted'; ?> <?php echo ( $settings['show_controls'] === 'yes' ) ? 'controls' : ''; ?>>
                                            <source src="<?php echo esc_url( $video_url ); ?>" type="<?php echo esc_attr( wp_check_filetype( $video_url )['type'] ?: 'video/mp4' ); ?>">
                                        </video>
                                    <?php else : ?>
                                        <img class="ctvtc-fallback" src="<?php echo esc_url( $has_custom_poster ? $poster : Utils::get_placeholder_image_src() ); ?>" alt="<?php echo esc_attr( $card['author_name'] ?? 'Video testimonial' ); ?>">
                                    <?php endif; ?>

                                    <?php if ( $has_custom_poster ) : ?>
                                        <div class="ctvtc-poster-layer">
                                            <img class="ctvtc-poster" src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $card['author_name'] ?? 'Video testimonial poster' ); ?>">
                                        </div>
                                    <?php endif; ?>

                                    <div class="ctvtc-overlay"></div>

                                    <div class="ctvtc-rating">
                                        <?php for ( $i = 0; $i < $rating; $i++ ) : ?>
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="var(--ctvtc-star-color)"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                        <?php endfor; ?>
                                    </div>

                                    <?php if ( $show_quote_badge ) : ?>
                                        <div class="ctvtc-quote-badge">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"></path></svg>
                                        </div>
                                    <?php endif; ?>

                                    <div class="ctvtc-content">
                                        <?php if ( ! empty( $card['quote'] ) ) : ?>
                                            <p class="ctvtc-quote">&ldquo;<?php echo esc_html( $card['quote'] ); ?>&rdquo;</p>
                                        <?php endif; ?>
                                        <div class="ctvtc-divider"></div>
                                        <div class="ctvtc-author-row">
                                            <div class="ctvtc-avatar"><?php echo esc_html( $name_initial ); ?></div>
                                            <div class="ctvtc-author-text">
                                                <div class="ctvtc-name"><?php echo esc_html( $card['author_name'] ?: '' ); ?></div>
                                                <div class="ctvtc-role"><?php echo esc_html( $card['author_role'] ?: '' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
