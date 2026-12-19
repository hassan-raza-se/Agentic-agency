<?php
/**
 * Plugin Name:       HBH Pricing Widgets
 * Plugin URI:        https://hafizburhanulhaq.com
 * Description:       Professional Elementor Pricing Table & Comparison Table widgets with full layout, style, and advanced controls.
 * Version:           1.0.0
 * Author:            Hafiz Burhan Ul Haq
 * Author URI:        https://hafizburhanulhaq.com
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hbh-pricing-widgets
 * Domain Path:       /languages
 * Elementor tested up to: 3.20.0
 * Elementor Pro tested up to: 3.20.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HBH_PW_VERSION',     '1.0.0' );
define( 'HBH_PW_FILE',        __FILE__ );
define( 'HBH_PW_PATH',        plugin_dir_path( __FILE__ ) );
define( 'HBH_PW_URL',         plugin_dir_url( __FILE__ ) );
define( 'HBH_PW_ASSETS_URL',  HBH_PW_URL . 'assets/' );

/**
 * Check if Elementor is active.
 *
 * @return bool
 */
function hbh_pw_is_elementor_active() {
	return did_action( 'elementor/loaded' ) || class_exists( '\\Elementor\\Plugin' );
}

/**
 * Admin notice when Elementor is not active.
 */
function hbh_pw_admin_notice_missing_elementor() {
	if ( isset( $_GET['activate'] ) ) {
		unset( $_GET['activate'] );
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor */
		esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'hbh-pricing-widgets' ),
		'<strong>' . esc_html__( 'HBH Pricing Widgets', 'hbh-pricing-widgets' ) . '</strong>',
		'<strong>' . esc_html__( 'Elementor', 'hbh-pricing-widgets' ) . '</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post( $message ) );
}

/**
 * Main plugin initialization.
 */
function hbh_pw_init() {
	if ( ! hbh_pw_is_elementor_active() ) {
		add_action( 'admin_notices', 'hbh_pw_admin_notice_missing_elementor' );
		return;
	}

	// Register widgets only after Elementor is fully initialized.
	add_action( 'elementor/widgets/register', 'hbh_pw_register_widgets' );

	// Enqueue frontend assets.
	add_action( 'elementor/frontend/after_enqueue_styles', 'hbh_pw_enqueue_styles' );
	add_action( 'wp_enqueue_scripts', 'hbh_pw_enqueue_scripts' );
}
add_action( 'plugins_loaded', 'hbh_pw_init' );

/**
 * Register widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager instance.
 */
function hbh_pw_register_widgets( $widgets_manager ) {
	if ( ! hbh_pw_is_elementor_active() ) {
		return;
	}

	// Load widget classes only when Elementor is ready.
	require_once HBH_PW_PATH . 'widgets/class-hbh-pricing-table-widget.php';
	require_once HBH_PW_PATH . 'widgets/class-hbh-comparison-table-widget.php';

	$widgets_manager->register( new \HBH_Pricing_Table_Widget() );
	$widgets_manager->register( new \HBH_Comparison_Table_Widget() );
}

/**
 * Enqueue frontend styles.
 */
function hbh_pw_enqueue_styles() {
	wp_enqueue_style(
		'hbh-pricing-widgets',
		HBH_PW_ASSETS_URL . 'css/hbh-pricing-widgets.css',
		[],
		HBH_PW_VERSION
	);
}

/**
 * Enqueue frontend scripts.
 */
function hbh_pw_enqueue_scripts() {
	wp_enqueue_script(
		'hbh-pricing-widgets',
		HBH_PW_ASSETS_URL . 'js/hbh-pricing-widgets.js',
		[ 'jquery' ],
		HBH_PW_VERSION,
		true
	);
}
