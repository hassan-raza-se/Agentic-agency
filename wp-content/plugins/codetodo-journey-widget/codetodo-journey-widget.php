<?php
/**
 * Plugin Name:       CodeTodo Elementor Widgets
 * Plugin URI:        https://codetodo.io
 * Description:       SEO-friendly production-ready Elementor widgets for timelines, service cards, process cards, testimonials, and video testimonial sliders.
 * Version:           2.2.0
 * Author:            Hafiz Burhan Ul Haq
 * Author URI:        https://codetodo.io
 * Text Domain:       codetodo-journey
 * Requires Plugins:  elementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'CODETODO_JOURNEY_VERSION', '2.2.0' );
define( 'CODETODO_JOURNEY_PATH',    plugin_dir_path( __FILE__ ) );
define( 'CODETODO_JOURNEY_URL',     plugin_dir_url( __FILE__ ) );

/**
 * Register BOTH widgets after Elementor is fully loaded.
 */
add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    require_once CODETODO_JOURNEY_PATH . 'includes/widget-journey-timeline.php';
    require_once CODETODO_JOURNEY_PATH . 'includes/widget-testimonials.php';
    require_once CODETODO_JOURNEY_PATH . 'includes/widget-service-cards.php';
    require_once CODETODO_JOURNEY_PATH . 'includes/widget-process-cards.php';
    require_once CODETODO_JOURNEY_PATH . 'includes/widget-video-testimonials-carousel.php';

    $widgets_manager->register( new \CodeTodo_Journey_Timeline_Widget() );
    $widgets_manager->register( new \CodeTodo_Testimonials_Widget() );
    $widgets_manager->register( new \CodeTodo_Service_Cards_Widget() );
    $widgets_manager->register( new \CodeTodo_Process_Cards_Widget() );
    $widgets_manager->register( new \CodeTodo_Video_Testimonials_Carousel_Widget() );
} );

/**
 * Enqueue all frontend assets.
 */
add_action( 'wp_enqueue_scripts', function() {

    /* Journey Timeline */
    wp_enqueue_style(
        'codetodo-journey-style',
        CODETODO_JOURNEY_URL . 'includes/journey-timeline.css',
        [],
        CODETODO_JOURNEY_VERSION
    );
    wp_enqueue_script(
        'codetodo-journey-script',
        CODETODO_JOURNEY_URL . 'includes/journey-timeline.js',
        [],
        CODETODO_JOURNEY_VERSION,
        true
    );

    /* Testimonials Grid */
    wp_enqueue_style(
        'codetodo-testimonials-style',
        CODETODO_JOURNEY_URL . 'includes/testimonials.css',
        [],
        CODETODO_JOURNEY_VERSION
    );
    wp_enqueue_script(
        'codetodo-testimonials-script',
        CODETODO_JOURNEY_URL . 'includes/testimonials.js',
        [],
        CODETODO_JOURNEY_VERSION,
        true
    );

    /* Service Cards */
    wp_enqueue_style(
        'codetodo-service-cards-style',
        CODETODO_JOURNEY_URL . 'includes/service-cards.css',
        [],
        CODETODO_JOURNEY_VERSION
    );
    wp_enqueue_script(
        'codetodo-service-cards-script',
        CODETODO_JOURNEY_URL . 'includes/service-cards.js',
        [],
        CODETODO_JOURNEY_VERSION,
        true
    );

    /* Process Cards Vertical */
    wp_enqueue_style(
        'codetodo-process-cards-style',
        CODETODO_JOURNEY_URL . 'includes/process-cards.css',
        [],
        CODETODO_JOURNEY_VERSION
    );
    wp_enqueue_script(
        'codetodo-process-cards-script',
        CODETODO_JOURNEY_URL . 'includes/process-cards.js',
        [],
        CODETODO_JOURNEY_VERSION,
        true
    );

    /* Video Testimonials Carousel */
    wp_enqueue_style(
        'codetodo-video-testimonials-carousel-style',
        CODETODO_JOURNEY_URL . 'includes/video-testimonials-carousel.css',
        [],
        CODETODO_JOURNEY_VERSION
    );
    wp_enqueue_script(
        'codetodo-video-testimonials-carousel-script',
        CODETODO_JOURNEY_URL . 'includes/video-testimonials-carousel.js',
        [],
        CODETODO_JOURNEY_VERSION,
        true
    );
} );
