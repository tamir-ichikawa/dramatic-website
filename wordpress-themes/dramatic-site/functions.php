<?php
/**
 * Dramatic Site child theme.
 *
 * @package DramaticSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/starter-content.php';
require_once get_stylesheet_directory() . '/inc/contact.php';
require_once get_stylesheet_directory() . '/inc/works.php';
require_once get_stylesheet_directory() . '/inc/settings.php';

function dramatic_site_setup() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/site.css' );
}
add_action( 'after_setup_theme', 'dramatic_site_setup', 20 );

function dramatic_site_assets() {
	$theme   = wp_get_theme();
	$version = $theme->get( 'Version' );
	$css     = get_stylesheet_directory() . '/assets/css/site.css';
	$js      = get_stylesheet_directory() . '/assets/js/site.js';

	wp_enqueue_style( 'dramatic-site', get_stylesheet_uri(), array( 'dramatic-framework-layout' ), $version );
	wp_enqueue_style( 'dramatic-site-design', get_stylesheet_directory_uri() . '/assets/css/site.css', array( 'dramatic-site' ), file_exists( $css ) ? (string) filemtime( $css ) : $version );
	wp_enqueue_script( 'dramatic-site-motion', get_stylesheet_directory_uri() . '/assets/js/site.js', array(), file_exists( $js ) ? (string) filemtime( $js ) : $version, true );
}
add_action( 'wp_enqueue_scripts', 'dramatic_site_assets', 30 );

function dramatic_site_pattern_categories() {
	register_block_pattern_category( 'dramatic-site-pages', array( 'label' => 'Dramatic Site Pages' ) );
}
add_action( 'init', 'dramatic_site_pattern_categories' );

function dramatic_site_activate() {
	dramatic_site_install_pages();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'dramatic_site_activate' );

