<?php
/**
 * Plugin Name:  Journey Timeline Widget for Elementor
 * Plugin URI:   https://github.com/your-repo
 * Description:  A fully customisable alternating journey-timeline section widget for Elementor Free. Supports dynamic repeater items, per-item accent colours, Font Awesome icons, SVG uploads, and complete style control.
 * Version:      1.0.0
 * Author:       Your Studio
 * Text Domain:  journey-timeline
 * License:      GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JTW_VERSION',  '1.0.0' );
define( 'JTW_PATH',     plugin_dir_path( __FILE__ ) );
define( 'JTW_URL',      plugin_dir_url( __FILE__ ) );

/**
 * Main loader — fires after Elementor itself is ready.
 * We check on plugins_loaded whether Elementor is active,
 * but we delay the require_once until elementor/widgets/register
 * so that Elementor's own classes (Widget_Base etc.) are
 * guaranteed to exist before our file is parsed.
 */
function jtw_load() {
	/* Bail early if Elementor plugin is not active at all */
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'jtw_missing_elementor_notice' );
		return;
	}

	/* Register the widget only after Elementor has fully booted */
	add_action( 'elementor/widgets/register', function ( $manager ) {
		require_once JTW_PATH . 'widgets/journey-timeline-widget.php';
		$manager->register( new \JTW\Journey_Timeline_Widget() );
	} );
}
add_action( 'plugins_loaded', 'jtw_load' );

/**
 * Admin notice when Elementor is missing.
 */
function jtw_missing_elementor_notice() {
	echo '<div class="notice notice-warning is-dismissible">
		<p><strong>Journey Timeline Widget</strong> requires <strong>Elementor</strong> to be installed and activated.</p>
	</div>';
}
