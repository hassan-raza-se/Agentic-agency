<?php
/**
 * Plugin Name: Portfolio Grid Widget
 * Plugin URI:  https://hafizburhanulhaq.com
 * Description: A fully customizable Elementor Portfolio Masonry Grid widget with shortcode-based filtering.
 * Version:     1.0.0
 * Author:      Hafiz Burhan Ulhaq
 * Author URI:  https://hafizburhanulhaq.com
 * License:     GPL-2.0+
 * Text Domain: portfolio-grid-widget
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PGW_VERSION',     '1.0.0' );
define( 'PGW_FILE',        __FILE__ );
define( 'PGW_PATH',        plugin_dir_path( __FILE__ ) );
define( 'PGW_URL',         plugin_dir_url( __FILE__ ) );
define( 'PGW_ASSETS_URL',  PGW_URL . 'assets/' );

/**
 * Check Elementor is active before loading anything.
 */
function pgw_check_elementor() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-warning is-dismissible">
                    <p><strong>Portfolio Grid Widget</strong> requires <strong>Elementor</strong> to be installed and activated.</p>
                  </div>';
        });
        return;
    }
    require_once PGW_PATH . 'includes/class-pgw-plugin.php';
    \PGW\Plugin::instance();
}
add_action( 'plugins_loaded', 'pgw_check_elementor' );
