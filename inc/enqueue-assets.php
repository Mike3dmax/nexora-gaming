<?php
/**
 * Asset loading. All paths go through theme helpers so nothing is hardcoded.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end styles and scripts.
 */
function nexora_enqueue_assets() {
	$uri = NEXORA_URI;

	// Self-hosted fonts (Inter variable + Poppins static) declared in base.css.
	wp_enqueue_style( 'nexora-base', $uri . '/assets/css/base.css', array(), NEXORA_VERSION );
	wp_enqueue_style( 'nexora-header', $uri . '/assets/css/header.css', array( 'nexora-base' ), NEXORA_VERSION );
	wp_enqueue_style( 'nexora-home', $uri . '/assets/css/home.css', array( 'nexora-base' ), NEXORA_VERSION );
	wp_enqueue_style( 'nexora-footer', $uri . '/assets/css/footer.css', array( 'nexora-base' ), NEXORA_VERSION );

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'nexora-woo', $uri . '/assets/css/woocommerce.css', array( 'nexora-base' ), NEXORA_VERSION );
	}

	wp_enqueue_style( 'nexora-responsive', $uri . '/assets/css/responsive.css', array( 'nexora-base' ), NEXORA_VERSION );

	// The compiled theme stylesheet carries the theme header and the tokens.
	wp_enqueue_style( 'nexora-style', get_stylesheet_uri(), array( 'nexora-base' ), NEXORA_VERSION );

	wp_enqueue_script( 'nexora-navigation', $uri . '/assets/js/navigation.js', array(), NEXORA_VERSION, true );
	wp_enqueue_script( 'nexora-main', $uri . '/assets/js/main.js', array( 'nexora-navigation' ), NEXORA_VERSION, true );

	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() || is_product() ) ) {
		wp_enqueue_script( 'nexora-shop', $uri . '/assets/js/shop.js', array( 'jquery' ), NEXORA_VERSION, true );
	}

	wp_localize_script( 'nexora-main', 'NexoraData', array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'cartUrl'    => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'nonce'      => wp_create_nonce( 'nexora_ajax' ),
		'isHome'     => is_front_page() ? '1' : '0',
		'strings'    => array(
			'added'     => __( 'Added to cart', 'nexora-gaming' ),
			'error'     => __( 'Something went wrong. Please try again.', 'nexora-gaming' ),
			'subscribed' => __( 'You are subscribed. Welcome to the squad!', 'nexora-gaming' ),
		),
	) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nexora_enqueue_assets' );

/**
 * Preload the primary font so the dark UI paints without a flash of fallback text.
 */
function nexora_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( NEXORA_URI . '/assets/fonts/inter-var.woff2' )
	);
}
add_action( 'wp_head', 'nexora_preload_fonts', 1 );

/**
 * Admin styles for the Nexora reports screen only.
 *
 * @param string $hook Current admin page hook.
 */
function nexora_admin_assets( $hook ) {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'nexora-reports' !== $page ) {
		return;
	}
	wp_enqueue_style( 'nexora-admin', NEXORA_URI . '/assets/css/admin-reports.css', array(), NEXORA_VERSION );
}
add_action( 'admin_enqueue_scripts', 'nexora_admin_assets' );
