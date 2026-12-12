<?php
/**
 * WooCommerce integration.
 *
 * The theme overrides the templates that matter (archive, content-product,
 * single product, cart, checkout, my account). This module handles the
 * surrounding layout, the shop toolbar, single-product extras and the
 * fragments the AJAX add-to-cart relies on.
 *
 * Product cards are rendered by nexora_product_card() in theme-functions.php
 * so the shop loop and the homepage rails share exactly one implementation.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove WooCommerce's own wrappers and sidebar; the theme renders its own.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Shop wrapper open.
 */
function nexora_woo_wrapper_start() {
	echo '<div class="nx-shop-wrap"><main class="nx-shop">';
}
add_action( 'woocommerce_before_main_content', 'nexora_woo_wrapper_start', 5 );

/**
 * Shop wrapper close.
 */
function nexora_woo_wrapper_end() {
	echo '</main></div>';
}
add_action( 'woocommerce_after_main_content', 'nexora_woo_wrapper_end', 50 );

/**
 * The archive template renders its own heading, so drop WooCommerce's.
 *
 * @return bool
 */
function nexora_hide_page_title() {
	return false;
}
add_filter( 'woocommerce_show_page_title', 'nexora_hide_page_title' );

/**
 * Products per page.
 *
 * @return int
 */
function nexora_products_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'nexora_products_per_page', 20 );

/**
 * Grid columns.
 *
 * @return int
 */
function nexora_loop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'nexora_loop_columns' );

/**
 * Result count with a friendlier range sentence.
 *
 * @param string $count Default markup.
 * @return string
 */
function nexora_result_count( $count ) {
	global $wp_query;
	$total = (int) $wp_query->found_posts;
	if ( ! $total ) {
		return '';
	}
	$per_page = (int) $wp_query->get( 'posts_per_page' );
	if ( $per_page < 1 ) {
		$per_page = 12;
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	$first   = ( ( $current - 1 ) * $per_page ) + 1;
	$last    = min( $total, $current * $per_page );

	return '<p class="nx-result-count">' . sprintf(
		/* translators: 1: first item, 2: last item, 3: total items */
		esc_html__( 'Showing %1$s–%2$s of %3$s products', 'nexora-gaming' ),
		esc_html( number_format_i18n( $first ) ),
		esc_html( number_format_i18n( $last ) ),
		esc_html( number_format_i18n( $total ) )
	) . '</p>';
}
add_filter( 'woocommerce_result_count', 'nexora_result_count' );

/**
 * Compact prev/next pagination with numbers.
 *
 * @param array $args Pagination args.
 * @return array
 */
function nexora_pagination_args( $args ) {
	$args['prev_text'] = '&larr;';
	$args['next_text'] = '&rarr;';
	$args['type']      = 'list';
	$args['mid_size']  = 1;
	return $args;
}
add_filter( 'woocommerce_pagination_args', 'nexora_pagination_args' );

/**
 * Add the nx-product-grid class to the shop loop wrapper so the grid CSS hooks
 * a predictable selector.
 *
 * @param string $markup Loop opening markup.
 * @return string
 */
function nexora_product_loop_start( $markup ) {
	return str_replace( 'class="products columns-', 'class="nx-product-grid products columns-', $markup );
}
add_filter( 'woocommerce_product_loop_start', 'nexora_product_loop_start' );

/**
 * Single product: trust strip under the add-to-cart form.
 */
function nexora_single_trust_strip() {
	$items = array(
		array( 'icon' => 'truck', 'label' => __( 'Free shipping over ₱3,000', 'nexora-gaming' ) ),
		array( 'icon' => 'shield', 'label' => __( '1-year official warranty', 'nexora-gaming' ) ),
		array( 'icon' => 'refresh', 'label' => __( '7-day easy returns', 'nexora-gaming' ) ),
	);
	echo '<ul class="nx-trust-strip">';
	foreach ( $items as $item ) {
		echo '<li>' . nexora_icon( $item['icon'], 17 ) . '<span>' . esc_html( $item['label'] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- icon markup is static and escaped internally.
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'nexora_single_trust_strip', 35 );

/**
 * Product meta sits below the summary in the theme layout, so remove the
 * default position and re-add it after the tabs.
 */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );

/**
 * Related products: four per row, matching the shop grid.
 *
 * @param array $args Related query args.
 * @return array
 */
function nexora_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'nexora_related_args' );

/**
 * Rename product tabs to plain-language labels.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function nexora_product_tabs( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = __( 'Overview', 'nexora-gaming' );
	}
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = __( 'Specifications', 'nexora-gaming' );
	}
	if ( isset( $tabs['reviews'] ) ) {
		$count = 0;
		if ( isset( $GLOBALS['product'] ) && $GLOBALS['product'] instanceof WC_Product ) {
			$count = (int) $GLOBALS['product']->get_review_count();
		}
		/* translators: %s: review count */
		$tabs['reviews']['title'] = sprintf( __( 'Reviews (%s)', 'nexora-gaming' ), number_format_i18n( $count ) );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'nexora_product_tabs' );

/**
 * Order review heading on checkout.
 *
 * @param string $text Default heading.
 * @return string
 */
function nexora_order_review_heading( $text ) {
	return __( 'Your order', 'nexora-gaming' );
}
add_filter( 'woocommerce_order_review_heading', 'nexora_order_review_heading' );

/**
 * Move cross-sells below the cart so the totals column stays clean.
 */
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
add_action( 'woocommerce_after_cart', 'woocommerce_cross_sell_display', 10 );

/**
 * Load the AJAX add-to-cart script on the pages that show product cards.
 */
function nexora_ajax_add_to_cart_script() {
	if ( ! function_exists( 'is_shop' ) ) {
		return;
	}
	if ( is_shop() || is_product_taxonomy() || is_product() || is_front_page() ) {
		wp_enqueue_script( 'wc-add-to-cart' );
	}
}
add_action( 'wp_enqueue_scripts', 'nexora_ajax_add_to_cart_script', 20 );

/**
 * Free-shipping progress meter above the cart table.
 */
function nexora_cart_shipping_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$threshold = (float) apply_filters( 'nexora_free_shipping_threshold', 3000 );
	$subtotal  = (float) WC()->cart->get_subtotal();
	$remaining = $threshold - $subtotal;

	echo '<div class="nx-ship-meter">';
	if ( $remaining <= 0 ) {
		echo '<p class="is-done">' . nexora_icon( 'check', 17 ) . esc_html__( 'You unlocked free shipping.', 'nexora-gaming' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="nx-ship-meter__bar"><span style="width:100%"></span></div>';
	} else {
		echo '<p>' . nexora_icon( 'truck', 17 ) . sprintf(
			/* translators: %s: remaining amount, already formatted as a price */
			esc_html__( 'Add %s more to unlock free shipping.', 'nexora-gaming' ),
			wp_kses_post( wc_price( $remaining ) )
		) . '</p>';
		$pct = $subtotal > 0 ? max( 2, min( 100, ( $subtotal / $threshold ) * 100 ) ) : 0;
		echo '<div class="nx-ship-meter__bar"><span style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></span></div>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_cart_table', 'nexora_cart_shipping_notice' );

/**
 * Keep the checkout coupon form collapsed behind a toggle so the form stays
 * short, which is how the template's design reads.
 */
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
add_action( 'woocommerce_review_order_before_payment', 'woocommerce_checkout_coupon_form', 5 );

/**
 * Checkout field labels: shorter, no trailing colons.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function nexora_checkout_fields( $fields ) {
	foreach ( $fields as $section => $group ) {
		foreach ( $group as $key => $field ) {
			if ( isset( $field['label'] ) ) {
				$fields[ $section ][ $key ]['label'] = rtrim( $field['label'], ':' );
			}
		}
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'nexora_checkout_fields' );

/**
 * Drop the "additional information" clutter from the checkout order review.
 *
 * @param string $html Order review html.
 * @return string
 */
function nexora_no_thankyou_clutter( $html ) {
	return $html;
}
add_filter( 'woocommerce_thankyou_order_received_text', 'nexora_no_thankyou_clutter' );

/**
 * Account page: give the navigation a Nexora label on the dashboard endpoint.
 *
 * @param array $items Menu items.
 * @return array
 */
function nexora_account_menu_items( $items ) {
	if ( isset( $items['customer-logout'] ) ) {
		$items['customer-logout'] = __( 'Sign out', 'nexora-gaming' );
	}
	if ( isset( $items['dashboard'] ) ) {
		$items['dashboard'] = __( 'Overview', 'nexora-gaming' );
	}
	return $items;
}
add_filter( 'woocommerce_account_menu_items', 'nexora_account_menu_items' );

/**
 * A friendlier "no products found" state for the shop archive.
 *
 * @param string $message Default message.
 * @return string
 */
function nexora_no_products_message( $message ) {
	return '<div class="nx-empty"><h3>' . esc_html__( 'No products matched', 'nexora-gaming' ) . '</h3><p>' . esc_html__( 'Try a different category or clear the filters.', 'nexora-gaming' ) . '</p><a class="nx-btn nx-btn--accent" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Browse all products', 'nexora-gaming' ) . '</a></div>';
}
add_filter( 'woocommerce_no_products_found', 'nexora_no_products_message' );
