<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mp-font', 'https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@400;600;700&display=swap', array(), null );
	wp_enqueue_style( 'mp-style', get_stylesheet_uri(), array(), '3.0' );
} );

// Create one page per project when the theme version changes. Existing pages are left alone.
add_action( 'init', function () {
	if ( get_option( 'mp_pages_version' ) === '3.0' ) {
		return;
	}
	update_option( 'mp_pages_version', '3.0' );
	$projects = array(
		'smk-wayfinder' => 'SMK Wayfinder',
		'flexcut' => 'FlexCut',
		'adwise-media' => 'Adwise Media',
		'vilma-filmfestival' => 'Vilma Filmfestival',
		'ecoassist-projekt' => 'EcoAssist',
	);
	foreach ( $projects as $slug => $title ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $slug,
				'post_title'  => $title,
			) );
		}
	}
} );

// Works with both plain and pretty permalinks.
function mp_project_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	return is_front_page() ? 'Mohamed Abdihaq | Multimediedesigner og webudvikler' : $title;
} );
