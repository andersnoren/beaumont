<?php

/*	-----------------------------------------------------------------------------------------------
	THEME SUPPORTS
--------------------------------------------------------------------------------------------------- */

function beaumont_setup() {

	add_editor_style( 'style.css' );

}
add_action( 'after_setup_theme', 'beaumont_setup' );


/*	-----------------------------------------------------------------------------------------------
	ENQUEUE STYLESHEETS
--------------------------------------------------------------------------------------------------- */

function beaumont_styles() {

	wp_enqueue_style( 'beaumont-styles', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );

}
add_action( 'wp_enqueue_scripts', 'beaumont_styles' );


/*	-----------------------------------------------------------------------------------------------
	BLOCK PATTERNS
	Register theme specific block pattern categories. The patterns themselves are stored in /patterns/.
--------------------------------------------------------------------------------------------------- */

function beaumont_register_block_patterns() {

	// The block pattern categories included in Beaumont.
	$beaumont_block_pattern_categories = apply_filters( 'beaumont_block_pattern_categories', array(
		'beaumont'  => array(
			'label'			=> esc_html__( 'Beaumont Patterns', 'beaumont' ),
		)
	) );

	// Sort the block pattern categories alphabetically based on the label value, to ensure alphabetized order when the strings are localized.
	uasort( $beaumont_block_pattern_categories, function( $a, $b ) { 
		return strcmp( $a["label"], $b["label"] ); }
	);

	// Register block pattern categories.
	foreach ( $beaumont_block_pattern_categories as $slug => $settings ) {
		register_block_pattern_category( $slug, $settings );
	}

}
add_action( 'init', 'beaumont_register_block_patterns' );


/*	-----------------------------------------------------------------------------------------------
	BLOCK STYLES
	Register theme specific block styles.
--------------------------------------------------------------------------------------------------- */

function beaumont_register_block_styles() {

	// Pagination: Vertical Separators
	register_block_style( 'core/query-pagination', array(
		'name'  	=> 'beaumont-vertical-separators',
		'label' 	=> esc_html__( 'Vertical Separators', 'beaumont' ),
	) );

	// Separator: Diamond
	register_block_style( 'core/separator', array(
		'name'  	=> 'beaumont-diamond',
		'label' 	=> esc_html__( 'Diamond', 'beaumont' ),
	) );

	// Separator: Diamond Wide
	register_block_style( 'core/separator', array(
		'name'  	=> 'beaumont-diamond-wide',
		'label' 	=> esc_html__( 'Diamond Wide', 'beaumont' ),
	) );
	
}
add_action( 'init', 'beaumont_register_block_styles' );


/*	-----------------------------------------------------------------------------------------------
	BLOCK BINDINGS
	Register theme specific block binding sources.
--------------------------------------------------------------------------------------------------- */

function beaumont_register_block_bindings() {

	// Copyright year: "© 2026" in the footer, updated every year.
	register_block_bindings_source( 'beaumont/copyright-year', array(
		'label'              => esc_html__( 'Copyright year', 'beaumont' ),
		'get_value_callback' => 'beaumont_copyright_year_binding',
	) );

	// Blog title: the title of the posts page, used as the heading of the blog when the front page is static.
	register_block_bindings_source( 'beaumont/blog-title', array(
		'label'              => esc_html__( 'Blog title', 'beaumont' ),
		'get_value_callback' => 'beaumont_blog_title_binding',
	) );

}
add_action( 'init', 'beaumont_register_block_bindings' );

function beaumont_copyright_year_binding() {
	return '© ' . wp_date( 'Y' );
}

function beaumont_blog_title_binding() {
	$posts_page = (int) get_option( 'page_for_posts' );
	return $posts_page ? esc_html( get_the_title( $posts_page ) ) : esc_html__( 'Blog', 'beaumont' );
}
