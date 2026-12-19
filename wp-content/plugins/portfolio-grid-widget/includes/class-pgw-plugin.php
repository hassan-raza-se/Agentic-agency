<?php
namespace PGW;

if ( ! defined( 'ABSPATH' ) ) exit;

class Plugin {

    private static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    private function __construct() {
        add_action( 'elementor/widgets/register',   [ $this, 'register_widgets' ] );
        add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'enqueue_styles' ] );
        add_action( 'wp_enqueue_scripts',           [ $this, 'enqueue_frontend' ] );
        add_shortcode( 'pgw_filter',                [ $this, 'filter_shortcode' ] );
    }

    public function register_widgets( $widgets_manager ) {
        require_once PGW_PATH . 'widgets/class-portfolio-grid-widget.php';
        $widgets_manager->register( new \PGW\Widgets\Portfolio_Grid_Widget() );
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            'pgw-widget',
            PGW_ASSETS_URL . 'css/portfolio-grid.css',
            [],
            PGW_VERSION
        );
        // Google Font — Plus Jakarta Sans
        wp_enqueue_style(
            'pgw-font',
            'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap',
            [],
            null
        );
    }

    public function enqueue_frontend() {
        wp_enqueue_style(
            'pgw-widget',
            PGW_ASSETS_URL . 'css/portfolio-grid.css',
            [],
            PGW_VERSION
        );
        wp_enqueue_style(
            'pgw-font',
            'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap',
            [],
            null
        );
        wp_enqueue_script(
            'pgw-frontend',
            PGW_ASSETS_URL . 'js/portfolio-grid.js',
            [],
            PGW_VERSION,
            true
        );
    }

    /**
     * Shortcode: [pgw_filter grid_id="my-grid"]
     */
    public function filter_shortcode( $atts ) {
        $atts = shortcode_atts( [ 'grid_id' => 'pgw-grid-1' ], $atts, 'pgw_filter' );
        $grid_id = esc_attr( $atts['grid_id'] );

        // Categories will be injected by JS from the grid's data attribute.
        ob_start(); ?>
        <div class="pgw-filter-bar" data-grid-id="<?php echo $grid_id; ?>">
            <div class="pgw-filter-inner">
                <!-- JS will populate filter buttons here -->
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
