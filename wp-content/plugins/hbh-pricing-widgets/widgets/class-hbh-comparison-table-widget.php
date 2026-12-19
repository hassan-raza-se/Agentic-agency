<?php
/**
 * HBH Comparison Table Widget for Elementor.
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
use Elementor\Repeater;

/**
 * Class HBH_Comparison_Table_Widget
 */
class HBH_Comparison_Table_Widget extends Widget_Base {

	public function get_name() {
		return 'hbh_comparison_table';
	}

	public function get_title() {
		return esc_html__( 'HBH Comparison Table', 'hbh-pricing-widgets' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_keywords() {
		return [ 'comparison', 'table', 'pricing', 'hbh', 'compare', 'versus' ];
	}

	public function get_style_depends() {
		return [ 'hbh-pricing-widgets' ];
	}

	// ─── Default Data ─────────────────────────────────────────────────────────

	private function get_default_columns() {
		return [
			[
				'col_label'      => 'Code Todo',
				'col_highlighted' => 'yes',
			],
			[
				'col_label'      => 'Freelancer',
				'col_highlighted' => '',
			],
			[
				'col_label'      => 'Agency',
				'col_highlighted' => '',
			],
		];
	}

	private function get_default_rows() {
		return [
			[
				'row_feature'  => 'Monthly Cost',
				'row_values'   => wp_json_encode( [
					[ 'text' => '$1,500–$8,000', 'type' => 'neutral' ],
					[ 'text' => '$2,000–$5,000', 'type' => 'neutral' ],
					[ 'text' => '$10,000+',      'type' => 'neutral' ],
				] ),
			],
			[
				'row_feature'  => 'Turnaround',
				'row_values'   => wp_json_encode( [
					[ 'text' => '3–5 days',   'type' => 'neutral' ],
					[ 'text' => '1–2 weeks',  'type' => 'neutral' ],
					[ 'text' => '2–4 weeks',  'type' => 'neutral' ],
				] ),
			],
			[
				'row_feature'  => 'Design Quality',
				'row_values'   => wp_json_encode( [
					[ 'text' => '★★★★★', 'type' => 'neutral' ],
					[ 'text' => '★★★',   'type' => 'neutral' ],
					[ 'text' => '★★★★',  'type' => 'neutral' ],
				] ),
			],
			[
				'row_feature'  => 'Development',
				'row_values'   => wp_json_encode( [
					[ 'text' => '✓ Included',   'type' => 'yes' ],
					[ 'text' => '✗ Extra cost', 'type' => 'no'  ],
					[ 'text' => '✓ Extra cost', 'type' => 'yes' ],
				] ),
			],
			[
				'row_feature'  => 'AI Integration',
				'row_values'   => wp_json_encode( [
					[ 'text' => '✓ Included', 'type' => 'yes' ],
					[ 'text' => '✗ Rarely',   'type' => 'no'  ],
					[ 'text' => '✗ Rarely',   'type' => 'no'  ],
				] ),
			],
			[
				'row_feature'  => 'Dedicated PM',
				'row_values'   => wp_json_encode( [
					[ 'text' => '✓ Always',    'type' => 'yes' ],
					[ 'text' => '✗',           'type' => 'no'  ],
					[ 'text' => '✓ Sometimes', 'type' => 'yes' ],
				] ),
			],
			[
				'row_feature'  => 'Cancel Anytime',
				'row_values'   => wp_json_encode( [
					[ 'text' => '✓',          'type' => 'yes' ],
					[ 'text' => '✗ Contract', 'type' => 'no'  ],
					[ 'text' => '✗ Contract', 'type' => 'no'  ],
				] ),
			],
		];
	}

	// ─── Controls ─────────────────────────────────────────────────────────────

	protected function register_controls() {

		// ── CONTENT TAB ──────────────────────────────────────────────────────

		// Section: Columns
		$this->start_controls_section(
			'section_columns',
			[
				'label' => esc_html__( 'Table Columns', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'feature_col_label',
			[
				'label'   => esc_html__( 'Feature Column Label', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'FEATURE',
			]
		);

		$col_repeater = new Repeater();

		$col_repeater->add_control(
			'col_label',
			[
				'label'   => esc_html__( 'Column Label', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Column',
			]
		);

		$col_repeater->add_control(
			'col_highlighted',
			[
				'label'        => esc_html__( 'Highlighted (Your Brand)', 'hbh-pricing-widgets' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'hbh-pricing-widgets' ),
				'label_off'    => esc_html__( 'No', 'hbh-pricing-widgets' ),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'table_columns',
			[
				'label'       => esc_html__( 'Columns', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $col_repeater->get_controls(),
				'default'     => $this->get_default_columns(),
				'title_field' => '{{{ col_label }}}',
			]
		);

		$this->end_controls_section();

		// Section: Rows
		$this->start_controls_section(
			'section_rows',
			[
				'label' => esc_html__( 'Table Rows', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$row_repeater = new Repeater();

		$row_repeater->add_control(
			'row_feature',
			[
				'label'   => esc_html__( 'Feature Name', 'hbh-pricing-widgets' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Feature',
			]
		);

		$row_repeater->add_control(
			'row_values',
			[
				'label'       => esc_html__( 'Values (JSON)', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::TEXTAREA,
				'description' => esc_html__( 'JSON array matching column count. type: "yes" (green), "no" (red), "neutral" (default). Example: [{"text":"✓ Yes","type":"yes"},{"text":"✗ No","type":"no"},{"text":"Maybe","type":"neutral"}]', 'hbh-pricing-widgets' ),
				'default'     => '[{"text":"✓ Value","type":"yes"},{"text":"✗ No","type":"no"},{"text":"Value","type":"neutral"}]',
			]
		);

		$this->add_control(
			'table_rows',
			[
				'label'       => esc_html__( 'Rows', 'hbh-pricing-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $row_repeater->get_controls(),
				'default'     => $this->get_default_rows(),
				'title_field' => '{{{ row_feature }}}',
			]
		);

		$this->end_controls_section();

		// ── STYLE TAB ────────────────────────────────────────────────────────

		// Section: Table Wrapper
		$this->start_controls_section(
			'style_table_wrap',
			[
				'label' => esc_html__( 'Table Wrapper', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'table_shadow',
				'selector' => '{{WRAPPER}} .hbh-ct-outer',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'table_border',
				'selector' => '{{WRAPPER}} .hbh-ct-outer',
				'fields_options' => [
					'border' => [ 'default' => 'solid' ],
					'width'  => [ 'default' => [ 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px' ] ],
					'color'  => [ 'default' => '#E2E8F0' ],
				],
			]
		);

		$this->add_responsive_control(
			'table_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [ 'top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20, 'unit' => 'px' ],
				'selectors'  => [ '{{WRAPPER}} .hbh-ct-outer' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Header Row Style
		$this->start_controls_section(
			'style_header',
			[
				'label' => esc_html__( 'Header Row', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'header_feature_bg',
			[
				'label'     => esc_html__( 'Feature Cell Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F8FAFC',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-feature-cell' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'header_feature_color',
			[
				'label'     => esc_html__( 'Feature Label Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#94A3B8',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-feature-cell span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'header_feature_typography',
				'label'    => esc_html__( 'Feature Label Typography', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-ct-header .hbh-ct-feature-cell span',
			]
		);

		$this->add_control(
			'header_normal_bg',
			[
				'label'     => esc_html__( 'Normal Column Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F8FAFC',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-col:not(.highlighted)' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'header_normal_color',
			[
				'label'     => esc_html__( 'Normal Column Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#64748B',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-col:not(.highlighted) span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'header_col_typography',
				'label'    => esc_html__( 'Column Header Typography', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-ct-header .hbh-ct-col span',
			]
		);

		$this->add_control(
			'header_highlighted_bg',
			[
				'label'     => esc_html__( 'Highlighted Column Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-col.highlighted' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'header_highlighted_color',
			[
				'label'     => esc_html__( 'Highlighted Column Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-header .hbh-ct-col.highlighted span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'header_padding',
			[
				'label'      => esc_html__( 'Header Cell Padding', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 20, 'right' => 24, 'bottom' => 20, 'left' => 24, 'unit' => 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .hbh-ct-header .hbh-ct-feature-cell' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .hbh-ct-header .hbh-ct-col'          => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'header_border_color',
			[
				'label'     => esc_html__( 'Header Bottom Border Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#E2E8F0',
				'selectors' => [
					'{{WRAPPER}} .hbh-ct-header .hbh-ct-feature-cell' => 'border-bottom-color: {{VALUE}};',
					'{{WRAPPER}} .hbh-ct-header .hbh-ct-col'          => 'border-bottom-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// Section: Data Rows Style
		$this->start_controls_section(
			'style_rows',
			[
				'label' => esc_html__( 'Data Rows', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'row_odd_bg',
			[
				'label'     => esc_html__( 'Odd Row Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row:nth-child(even)' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'row_even_bg',
			[
				'label'     => esc_html__( 'Even Row Background', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F8FAFC',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row:nth-child(odd)' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'row_divider_color',
			[
				'label'     => esc_html__( 'Row Divider Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F1F5F9',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row:not(:last-child)' => 'border-bottom: 1px solid {{VALUE}};' ],
			]
		);

		$this->add_responsive_control(
			'row_cell_padding',
			[
				'label'      => esc_html__( 'Cell Padding', 'hbh-pricing-widgets' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'default'    => [ 'top' => 18, 'right' => 24, 'bottom' => 18, 'left' => 24, 'unit' => 'px' ],
				'selectors'  => [
					'{{WRAPPER}} .hbh-ct-row .hbh-ct-feature-cell' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .hbh-ct-row .hbh-ct-col'          => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'feature_col_typography',
				'label'    => esc_html__( 'Feature Column Typography', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-ct-row .hbh-ct-feature-cell span',
			]
		);

		$this->add_control(
			'feature_col_color',
			[
				'label'     => esc_html__( 'Feature Column Text Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#334155',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-feature-cell span' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'data_col_typography',
				'label'    => esc_html__( 'Data Column Typography', 'hbh-pricing-widgets' ),
				'selector' => '{{WRAPPER}} .hbh-ct-row .hbh-ct-col span',
			]
		);

		$this->add_control(
			'highlighted_col_bg',
			[
				'label'     => esc_html__( 'Highlighted Column Cell BG', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => 'rgba(26,127,232,0.05)',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-col.highlighted' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'highlighted_col_left_border_color',
			[
				'label'     => esc_html__( 'Highlighted Column Left Border Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1A7FE8',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-col.highlighted' => 'border-left-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'highlighted_col_left_border_width',
			[
				'label'     => esc_html__( 'Highlighted Column Left Border Width (px)', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => [ 'px' => [ 'min' => 0, 'max' => 10 ] ],
				'default'   => [ 'size' => 2 ],
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-col.highlighted' => 'border-left-width: {{SIZE}}px; border-left-style: solid;' ],
			]
		);

		$this->add_control(
			'highlighted_col_text_weight',
			[
				'label'     => esc_html__( 'Highlighted Column Font Weight', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '700',
				'options'   => [
					'400' => 'Normal',
					'600' => 'Semi Bold',
					'700' => 'Bold',
					'800' => 'Extra Bold',
				],
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-col.highlighted span' => 'font-weight: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'col_divider_color',
			[
				'label'     => esc_html__( 'Column Right Divider Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F1F5F9',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-row .hbh-ct-col:not(:last-child):not(.highlighted)' => 'border-right: 1px solid {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// Section: Value Colors
		$this->start_controls_section(
			'style_value_colors',
			[
				'label' => esc_html__( 'Value Colors', 'hbh-pricing-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'color_yes',
			[
				'label'     => esc_html__( 'Yes / Positive Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#16A34A',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-val-yes' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'color_no',
			[
				'label'     => esc_html__( 'No / Negative Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#EF4444',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-val-no' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'color_neutral',
			[
				'label'     => esc_html__( 'Neutral Color', 'hbh-pricing-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#0F172A',
				'selectors' => [ '{{WRAPPER}} .hbh-ct-val-neutral' => 'color: {{VALUE}};' ],
			]
		);

		$this->end_controls_section();

		// ── ADVANCED TAB (Elementor handles automatically) ────────────────────
	}

	// ─── Render ───────────────────────────────────────────────────────────────

	protected function render() {
		$s        = $this->get_settings_for_display();
		$columns  = $s['table_columns'] ?? [];
		$rows     = $s['table_rows']    ?? [];
		$feat_lbl = $s['feature_col_label'] ?? 'FEATURE';

		// Build grid template columns: feature col + data cols
		$num_cols   = count( $columns );
		$col_widths = [ '1fr' ]; // feature col
		foreach ( $columns as $col ) {
			$col_widths[] = 'yes' === ( $col['col_highlighted'] ?? '' ) ? '1.1fr' : '1fr';
		}
		$grid_template = implode( ' ', $col_widths );
		?>
		<div class="hbh-ct-wrap">
			<div class="hbh-ct-outer">
				<div class="hbh-ct-inner">

					<!-- Header Row -->
					<div class="hbh-ct-header hbh-ct-grid" style="grid-template-columns: <?php echo esc_attr( $grid_template ); ?>;">
						<div class="hbh-ct-feature-cell">
							<span><?php echo esc_html( $feat_lbl ); ?></span>
						</div>
						<?php foreach ( $columns as $col ) :
							$is_hl = 'yes' === ( $col['col_highlighted'] ?? '' );
						?>
						<div class="hbh-ct-col <?php echo $is_hl ? 'highlighted' : ''; ?>" data-label="<?php echo esc_attr( $col['col_label'] ?? '' ); ?>">
							<span><?php echo esc_html( $col['col_label'] ?? '' ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>

					<!-- Data Rows -->
					<?php foreach ( $rows as $row ) :
						$values  = [];
						$raw_val = $row['row_values'] ?? '[]';
						$decoded = json_decode( $raw_val, true );
						if ( is_array( $decoded ) ) {
							$values = $decoded;
						}
					?>
					<div class="hbh-ct-row hbh-ct-grid" style="grid-template-columns: <?php echo esc_attr( $grid_template ); ?>;">
						<div class="hbh-ct-feature-cell">
							<span><?php echo esc_html( $row['row_feature'] ?? '' ); ?></span>
						</div>
						<?php foreach ( $columns as $ci => $col ) :
							$is_hl    = 'yes' === ( $col['col_highlighted'] ?? '' );
							$val_data = $values[ $ci ] ?? [ 'text' => '', 'type' => 'neutral' ];
							$val_text = $val_data['text'] ?? '';
							$val_type = $val_data['type'] ?? 'neutral';
							$val_class = 'hbh-ct-val-' . esc_attr( $val_type );
						?>
						<div class="hbh-ct-col <?php echo $is_hl ? 'highlighted' : ''; ?>" data-label="<?php echo esc_attr( $col['col_label'] ?? '' ); ?>">
							<span class="<?php echo esc_attr( $val_class ); ?>"><?php echo esc_html( $val_text ); ?></span>
						</div>
						<?php endforeach; ?>
					</div>
					<?php endforeach; ?>

				</div>
			</div>
		</div>
		<?php
	}

	protected function content_template() {}
}
