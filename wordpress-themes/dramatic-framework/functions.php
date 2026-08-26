<?php
/**
 * Dramatic Framework parent theme.
 *
 * @package DramaticFramework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dramatic_framework_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 160,
			'width'       => 160,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'dramatic_framework_setup' );

function dramatic_framework_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'dramatic-framework', get_template_directory_uri() . '/style.css', array(), $version );
	wp_enqueue_style( 'dramatic-framework-layout', get_template_directory_uri() . '/assets/css/framework.css', array( 'dramatic-framework' ), $version );
}
add_action( 'wp_enqueue_scripts', 'dramatic_framework_assets' );

function dramatic_framework_pattern_categories() {
	register_block_pattern_category(
		'dramatic-pages',
		array( 'label' => __( 'Dramatic Pages', 'dramatic-framework' ) )
	);
}
add_action( 'init', 'dramatic_framework_pattern_categories' );
