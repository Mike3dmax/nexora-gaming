<?php
/**
 * Custom Post Types for editorial site content.
 *
 * Products are deliberately NOT registered here: all product data belongs to
 * WooCommerce. These CPTs cover the surrounding marketing content so the
 * administrator can manage the storefront without touching PHP.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared argument builder so every CPT behaves consistently in the admin.
 *
 * @param string $single Singular label.
 * @param string $plural Plural label.
 * @param array  $extra  Extra args to merge.
 * @return array
 */
function nexora_cpt_args( $single, $plural, $extra = array() ) {
	$labels = array(
		'name'               => $plural,
		'singular_name'      => $single,
		/* translators: %s: singular post type label */
		'add_new_item'       => sprintf( __( 'Add New %s', 'nexora-gaming' ), $single ),
		'edit_item'          => sprintf( __( 'Edit %s', 'nexora-gaming' ), $single ),
		'new_item'           => sprintf( __( 'New %s', 'nexora-gaming' ), $single ),
		'view_item'          => sprintf( __( 'View %s', 'nexora-gaming' ), $single ),
		/* translators: %s: plural post type label */
		'search_items'       => sprintf( __( 'Search %s', 'nexora-gaming' ), $plural ),
		'not_found'          => sprintf( __( 'No %s found', 'nexora-gaming' ), strtolower( $plural ) ),
		'not_found_in_trash' => sprintf( __( 'No %s found in Trash', 'nexora-gaming' ), strtolower( $plural ) ),
		'all_items'          => sprintf( __( 'All %s', 'nexora-gaming' ), $plural ),
		'menu_name'          => $plural,
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_icon'          => 'dashicons-screenoptions',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
	);

	return array_merge( $args, $extra );
}

/**
 * Register every content CPT used by the storefront.
 */
function nexora_register_post_types() {
	register_post_type(
		'nexora_brand',
		nexora_cpt_args(
			__( 'Brand', 'nexora-gaming' ),
			__( 'Brands', 'nexora-gaming' ),
			array(
				'menu_icon' => 'dashicons-awards',
				'rewrite'   => array( 'slug' => 'brand', 'with_front' => false ),
				'supports'  => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nexora_testimonial',
		nexora_cpt_args(
			__( 'Testimonial', 'nexora-gaming' ),
			__( 'Testimonials', 'nexora-gaming' ),
			array(
				'menu_icon' => 'dashicons-format-quote',
				'rewrite'   => array( 'slug' => 'testimonial', 'with_front' => false ),
				'supports'  => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nexora_banner',
		nexora_cpt_args(
			__( 'Promotional Banner', 'nexora-gaming' ),
			__( 'Promotional Banners', 'nexora-gaming' ),
			array(
				'menu_icon' => 'dashicons-images-alt2',
				'rewrite'   => array( 'slug' => 'promo', 'with_front' => false ),
				'supports'  => array( 'title', 'editor', 'thumbnail' ),
			)
		)
	);

	register_post_type(
		'nexora_service',
		nexora_cpt_args(
			__( 'Service', 'nexora-gaming' ),
			__( 'Services', 'nexora-gaming' ),
			array(
				'menu_icon' => 'dashicons-shield-alt',
				'rewrite'   => array( 'slug' => 'service', 'with_front' => false ),
				'supports'  => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nexora_store',
		nexora_cpt_args(
			__( 'Store Information', 'nexora-gaming' ),
			__( 'Store Information', 'nexora-gaming' ),
			array(
				'menu_icon'          => 'dashicons-store',
				'rewrite'            => false,
				'publicly_queryable' => false,
				'exclude_from_search' => true,
				'supports'           => array( 'title' ),
				'has_archive'        => false,
			)
		)
	);

	// Private stores for the newsletter and contact forms. Not public content.
	register_post_type(
		'nexora_subscriber',
		array(
			'labels'              => array(
				'name'          => __( 'Newsletter Subscribers', 'nexora-gaming' ),
				'singular_name' => __( 'Subscriber', 'nexora-gaming' ),
				'menu_name'     => __( 'Subscribers', 'nexora-gaming' ),
				'all_items'     => __( 'Newsletter Subscribers', 'nexora-gaming' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);

	register_post_type(
		'nexora_message',
		array(
			'labels'              => array(
				'name'          => __( 'Contact Messages', 'nexora-gaming' ),
				'singular_name' => __( 'Contact Message', 'nexora-gaming' ),
				'menu_name'     => __( 'Contact Messages', 'nexora-gaming' ),
				'all_items'     => __( 'Contact Messages', 'nexora-gaming' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email',
			'supports'            => array( 'title', 'editor' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'nexora_register_post_types' );

/**
 * Flush rewrite rules once after the theme is activated so CPT permalinks work.
 */
function nexora_flush_rewrites_once() {
	if ( get_option( 'nexora_rewrites_flushed' ) !== NEXORA_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'nexora_rewrites_flushed', NEXORA_VERSION );
	}
}
add_action( 'after_switch_theme', 'nexora_flush_rewrites_once' );

/**
 * Show the banner's order column in the admin list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function nexora_banner_admin_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['nexora_status'] = __( 'Status', 'nexora-gaming' );
		}
	}
	return $new;
}
add_filter( 'manage_nexora_banner_posts_columns', 'nexora_banner_admin_columns' );

/**
 * Render the banner status cell.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function nexora_banner_admin_column_content( $column, $post_id ) {
	if ( 'nexora_status' !== $column ) {
		return;
	}
	$status = function_exists( 'get_field' ) ? get_field( 'banner_status', $post_id ) : '';
	echo esc_html( $status ? $status : __( 'Active', 'nexora-gaming' ) );
}
add_action( 'manage_nexora_banner_posts_custom_column', 'nexora_banner_admin_column_content', 10, 2 );
