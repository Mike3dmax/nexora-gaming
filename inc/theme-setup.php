<?php
/**
 * Theme setup: supports, menus, image sizes, widget areas.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function nexora_theme_setup() {
	load_theme_textdomain( 'nexora-gaming', NEXORA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 48,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	// WooCommerce: declare support instead of letting the plugin inject its own layout.
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
		'product_grid'          => array(
			'default_rows'    => 4,
			'min_rows'        => 2,
			'max_rows'        => 8,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 5,
		),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary'      => __( 'Primary Menu', 'nexora-gaming' ),
		'footer-shop'  => __( 'Footer: Shop Links', 'nexora-gaming' ),
		'footer-links' => __( 'Footer: Useful Links', 'nexora-gaming' ),
		'footer-help'  => __( 'Footer: Help & Information', 'nexora-gaming' ),
	) );

	// Product card, hero and category artwork sizes.
	add_image_size( 'nexora-card', 640, 640, true );
	add_image_size( 'nexora-category', 560, 420, true );
	add_image_size( 'nexora-hero', 1400, 900, true );
	add_image_size( 'nexora-logo', 240, 64, false );
}
add_action( 'after_setup_theme', 'nexora_theme_setup' );

/**
 * Content width used by oEmbeds and wide blocks.
 */
function nexora_content_width() {
	$GLOBALS['content_width'] = 1240;
}
add_action( 'after_setup_theme', 'nexora_content_width', 0 );

/**
 * Widget areas: shop sidebar plus three footer columns.
 */
function nexora_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Shop Sidebar', 'nexora-gaming' ),
		'id'            => 'shop-sidebar',
		'description'   => __( 'Filters and widgets shown on the shop archive.', 'nexora-gaming' ),
		'before_widget' => '<div id="%1$s" class="nx-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="nx-widget__title">',
		'after_title'   => '</h4>',
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer column number */
			'name'          => sprintf( __( 'Footer Column %d', 'nexora-gaming' ), $i ),
			'id'            => 'footer-' . $i,
			'before_widget' => '<div id="%1$s" class="nx-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'nexora_widgets_init' );

/**
 * Body classes that make the dark theme opt-in per view.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function nexora_body_classes( $classes ) {
	$classes[] = 'nx-body';
	if ( is_front_page() ) {
		$classes[] = 'nx-home';
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'nx-woo';
	}
	return $classes;
}
add_filter( 'body_class', 'nexora_body_classes' );

/**
 * Drop the "Category:" / "Tag:" prefixes from archive titles.
 *
 * @param string $title Archive title.
 * @return string
 */
function nexora_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	} elseif ( is_author() ) {
		$title = get_the_author();
	} elseif ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'nexora_archive_title' );
