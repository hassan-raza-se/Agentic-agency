<?php
// Run by ./setup.sh with `wp eval-file`. Restores the settings that a content export does not carry.

function bx_page_id( $slug, $type = 'page' ) {
	$p = get_page_by_path( $slug, OBJECT, $type );
	return $p ? (int) $p->ID : 0;
}

// Reading: static home page + blog page.
$home = bx_page_id( 'home' );
$blog = bx_page_id( 'blog' );
if ( $home ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );
}
if ( $blog ) {
	update_option( 'page_for_posts', $blog );
}

update_option( 'blogname', 'Birunix' );
update_option( 'blogdescription', 'AI agents, engineered for production' );
update_option( 'timezone_string', 'Asia/Karachi' );

// Privacy policy page used by WordPress.
$privacy = bx_page_id( 'privacy-policy' );
if ( $privacy ) {
	update_option( 'wp_page_for_privacy_policy', $privacy );
}

// Elementor: active kit (global colours, fonts, site settings).
$kit = get_page_by_path( 'default-kit', OBJECT, 'elementor_library' );
if ( $kit ) {
	update_option( 'elementor_active_kit', $kit->ID );
}
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'elementor_unfiltered_files_upload', '1' );

// Elementor Pro / PRO Elements: header and footer shown on the entire site.
$conditions = array();
foreach ( array( 'elementor-header-32' => 'header', 'elementor-footer-39' => 'footer' ) as $slug => $type ) {
	$t = get_page_by_path( $slug, OBJECT, 'elementor_library' );
	if ( $t ) {
		update_post_meta( $t->ID, '_elementor_conditions', array( 'include/general' ) );
		$conditions[ $type ][ $t->ID ] = array( 'include/general' );
	}
}
if ( $conditions ) {
	update_option( 'elementor_pro_theme_builder_conditions', $conditions );
}

// Old "[Backup …]" drafts stay as drafts; nothing to do.
echo "Settings restored. Home={$home} Blog={$blog} Kit=" . ( $kit ? $kit->ID : 'none' ) . "\n";
