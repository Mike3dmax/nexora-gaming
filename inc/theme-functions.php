<?php
/**
 * Shared theme helpers used by the templates.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read an ACF value with a safe fallback when ACF is unavailable.
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback value.
 * @param mixed  $post_id Optional post/options id.
 * @return mixed
 */
function nexora_field( $name, $default = '', $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, $post_id ? $post_id : null );
	return ( '' === $value || null === $value || false === $value ) ? $default : $value;
}

/**
 * Option-page field helper.
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function nexora_option( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( '' === $value || null === $value || false === $value ) ? $default : $value;
}

/**
 * Query a content CPT with the active-status filter applied.
 *
 * @param string $post_type CPT slug.
 * @param int    $limit     Number of posts, -1 for all.
 * @param string $orderby   Order by clause.
 * @return WP_Query
 */
function nexora_query_cpt( $post_type, $limit = 12, $orderby = 'menu_order' ) {
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'orderby'        => $orderby,
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);

	// Status fields exist on brands, testimonials and banners.
	$status_map = array(
		'nexora_brand'       => 'brand_status',
		'nexora_testimonial' => 'testimonial_status',
		'nexora_banner'      => 'banner_status',
	);
	if ( isset( $status_map[ $post_type ] ) && function_exists( 'get_field' ) ) {
		$args['meta_query'] = array(
			'relation' => 'OR',
			array(
				'key'     => $status_map[ $post_type ],
				'value'   => 'active',
				'compare' => '=',
			),
			array(
				'key'     => $status_map[ $post_type ],
				'compare' => 'NOT EXISTS',
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * The single Store Information record, cached per request.
 *
 * @return WP_Post|null
 */
function nexora_store_post() {
	static $post = null;
	if ( null !== $post ) {
		return $post;
	}
	$q = new WP_Query( array(
		'post_type'      => 'nexora_store',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	) );
	$post = $q->have_posts() ? $q->posts[0] : null;
	wp_reset_postdata();
	return $post;
}

/**
 * Store detail with a fallback to sensible defaults.
 *
 * @param string $key     ACF field name.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function nexora_store_info( $key, $default = '' ) {
	$post = nexora_store_post();
	if ( ! $post ) {
		return $default;
	}
	return nexora_field( $key, $default, $post->ID );
}

/**
 * Inline SVG icon set, so the theme ships no icon-font dependency.
 *
 * @param string $name Icon key.
 * @param int    $size Pixel size.
 * @return string
 */
function nexora_icon( $name, $size = 24 ) {
	$paths = array(
		'truck'   => '<path d="M1 3h11v11H1z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M12 7h5l3 3v4h-8z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="5.5" cy="16.5" r="2.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="16.5" cy="16.5" r="2.2" fill="none" stroke="currentColor" stroke-width="1.6"/>',
		'shield'  => '<path d="M10 1.5 17.5 4v6c0 4.2-3.1 7.6-7.5 9-4.4-1.4-7.5-4.8-7.5-9V4z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m6.3 10.2 2.6 2.6 4.9-5" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'headset' => '<path d="M4 12V9a6 6 0 0 1 12 0v3" fill="none" stroke="currentColor" stroke-width="1.6"/><rect x="1.6" y="11" width="3.6" height="6.4" rx="1.6" fill="none" stroke="currentColor" stroke-width="1.6"/><rect x="14.8" y="11" width="3.6" height="6.4" rx="1.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M16.6 17.4v1a2.6 2.6 0 0 1-2.6 2.6h-2" fill="none" stroke="currentColor" stroke-width="1.6"/>',
		'bolt'    => '<path d="M11.4 1 4 11.2h4.6L7.6 19l7.8-10.6h-4.7z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
		'medal'   => '<circle cx="10" cy="12.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6.6 1.6 8.6 8M13.4 1.6 11.4 8" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m10 10.4.9 1.9 2 .3-1.5 1.4.4 2-1.8-1-1.8 1 .4-2-1.5-1.4 2-.3z" fill="currentColor"/>',
		'refresh' => '<path d="M3.4 9a7 7 0 0 1 11.9-3.4L18 8.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M18 3.6v4.6h-4.6" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16.6 11a7 7 0 0 1-11.9 3.4L2 11.8" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M2 16.4v-4.6h4.6" fill="none" stroke="currentColor" stroke-width="1.7"/>',
		'star'    => '<path d="m10 1.8 2.5 5.1 5.6.8-4 4 .9 5.6-5-2.7-5 2.7.9-5.6-4-4 5.6-.8z" fill="currentColor"/>',
		'cart'    => '<path d="M1.5 1.8h2.4l2.6 9.6h9.2l2.2-6.6H5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7.4" cy="16.6" r="1.7" fill="currentColor"/><circle cx="15.4" cy="16.6" r="1.7" fill="currentColor"/>',
		'search'  => '<circle cx="8.6" cy="8.6" r="6.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m13.4 13.4 4.4 4.4" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>',
		'user'    => '<circle cx="10" cy="6.6" r="3.6" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.2 18.4a6.9 6.9 0 0 1 13.6 0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>',
		'menu'    => '<path d="M3 5h14M3 10h14M3 15h14" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>',
		'close'   => '<path d="m4.5 4.5 11 11M15.5 4.5l-11 11" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/>',
		'arrow'   => '<path d="M3.5 10h13M11 4.5l5.5 5.5L11 15.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron' => '<path d="m6 8 4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'check'   => '<path d="m4 10.5 4 4 8-9" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'facebook'  => '<path d="M12.5 7H15V4h-2.5C10.6 4 9 5.6 9 7.5V10H6.6v3H9v7h3v-7h2.6l.4-3H12v-1.8c0-.7.2-1.2 1-1.2z" fill="currentColor" transform="translate(-2)"/>',
		'instagram' => '<rect x="2.6" y="2.6" width="14.8" height="14.8" rx="4.4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="10" cy="10" r="3.6" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="14.6" cy="5.4" r="1.1" fill="currentColor"/>',
		'tiktok'    => '<path d="M12.4 2h2.4a4.6 4.6 0 0 0 3 3.4v2.4a7 7 0 0 1-3.2-.9v5.4a5.6 5.6 0 1 1-5.6-5.6c.3 0 .6 0 .9.1v2.5a3.1 3.1 0 1 0 2.2 3V2z" fill="currentColor"/>',
		'filter'    => '<path d="M2.5 4h15M5.5 10h9M8.5 16h3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'package'   => '<path d="M10 1.8 18 6v8L10 18.2 2 14V6z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M2 6l8 4 8-4M10 10v8" fill="none" stroke="currentColor" stroke-width="1.6"/>',
		'credit'    => '<rect x="1.6" y="4.4" width="16.8" height="11.2" rx="2.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M1.6 8.4h16.8" stroke="currentColor" stroke-width="1.7"/>',
		'trash'     => '<path d="M4 6h12M8 6V3.6h4V6M5.8 6l.9 11h6.6l.9-11" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="nx-icon nx-icon--%1$s" width="%2$d" height="%2$d" viewBox="0 0 20 20" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * Star rating markup.
 *
 * @param float $rating Rating from 0 to 5.
 * @param bool  $echo   Whether to print or return.
 * @return string
 */
function nexora_stars( $rating = 5, $echo = true ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$html   = '<span class="nx-stars" aria-label="' . esc_attr( sprintf( /* translators: %s: rating value */ __( 'Rated %s out of 5', 'nexora-gaming' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$html .= '<span class="nx-star' . ( $i <= round( $rating ) ? ' is-on' : '' ) . '">' . nexora_icon( 'star', 14 ) . '</span>';
	}
	$html .= '</span>';

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- markup built above from escaped parts.
		return '';
	}
	return $html;
}

/**
 * Cart item count and subtotal for the header.
 *
 * @return array
 */
function nexora_cart_summary() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return array( 'count' => 0, 'total' => '' );
	}
	return array(
		'count' => WC()->cart->get_cart_contents_count(),
		'total' => WC()->cart->get_cart_subtotal(),
	);
}

/**
 * Cart URL with a fallback when WooCommerce is inactive.
 *
 * @return string
 */
function nexora_cart_url() {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
}

/**
 * Account URL with a fallback when WooCommerce is inactive.
 *
 * @return string
 */
function nexora_account_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
}

/**
 * Shop URL with a fallback.
 *
 * @return string
 */
function nexora_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Refresh the header cart counter after an AJAX add-to-cart.
 *
 * @param array $fragments Fragments to replace.
 * @return array
 */
function nexora_cart_fragments( $fragments ) {
	$summary = nexora_cart_summary();

	ob_start();
	?>
	<span class="nx-cart-count" data-cart-count><?php echo esc_html( $summary['count'] ); ?></span>
	<?php
	$fragments['[data-cart-count]'] = ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'nexora_cart_fragments' );

/**
 * Newsletter subscription handler.
 *
 * Stores the address as a private CPT entry so the administrator can export it,
 * and rejects duplicates. Nonce + sanitisation are enforced.
 */
function nexora_handle_newsletter() {
	check_ajax_referer( 'nexora_ajax', 'nonce' );

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'nexora-gaming' ) ), 400 );
	}

	// De-duplicate against previously stored subscribers.
	$existing = get_posts( array(
		'post_type'      => 'nexora_subscriber',
		'post_status'    => 'private',
		'posts_per_page' => 1,
		'meta_key'       => '_nexora_email',
		'meta_value'     => $email,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	) );

	if ( ! empty( $existing ) ) {
		wp_send_json_success( array( 'message' => __( 'You are already on the list. Watch your inbox!', 'nexora-gaming' ) ) );
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'nexora_subscriber',
		'post_title'  => $email,
		'post_status' => 'private',
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		wp_send_json_error( array( 'message' => __( 'Could not save your subscription. Please try again.', 'nexora-gaming' ) ), 500 );
	}

	update_post_meta( $post_id, '_nexora_email', $email );
	update_post_meta( $post_id, '_nexora_subscribed_at', current_time( 'mysql' ) );

	wp_send_json_success( array( 'message' => __( 'You are subscribed. Welcome to the squad!', 'nexora-gaming' ) ) );
}
add_action( 'wp_ajax_nexora_newsletter', 'nexora_handle_newsletter' );
add_action( 'wp_ajax_nopriv_nexora_newsletter', 'nexora_handle_newsletter' );

/**
 * Contact form handler, saving enquiries privately and emailing the store.
 */
function nexora_handle_contact() {
	check_ajax_referer( 'nexora_ajax', 'nonce' );

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$errors = array();
	if ( '' === $name ) {
		$errors['name'] = __( 'Please tell us your name.', 'nexora-gaming' );
	}
	if ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'nexora-gaming' );
	}
	if ( mb_strlen( $message ) < 10 ) {
		$errors['message'] = __( 'Please write at least 10 characters.', 'nexora-gaming' );
	}

	if ( $errors ) {
		wp_send_json_error( array( 'message' => __( 'Please fix the highlighted fields.', 'nexora-gaming' ), 'errors' => $errors ), 400 );
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'nexora_message',
		'post_title'   => sprintf( '%s — %s', $name, $subject ? $subject : __( 'Website enquiry', 'nexora-gaming' ) ),
		'post_content' => $message,
		'post_status'  => 'private',
	) );

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_nexora_name', $name );
		update_post_meta( $post_id, '_nexora_email', $email );
		update_post_meta( $post_id, '_nexora_subject', $subject );
	}

	$to = nexora_store_info( 'store_email', get_option( 'admin_email' ) );
	wp_mail(
		$to,
		sprintf( /* translators: %s: subject line */ __( '[Nexora Gaming] %s', 'nexora-gaming' ), $subject ? $subject : __( 'Website enquiry', 'nexora-gaming' ) ),
		sprintf( "%s <%s>\n\n%s", $name, $email, $message )
	);

	wp_send_json_success( array( 'message' => __( 'Thanks! Our team will get back to you within 24 hours.', 'nexora-gaming' ) ) );
}
add_action( 'wp_ajax_nexora_contact', 'nexora_handle_contact' );
add_action( 'wp_ajax_nopriv_nexora_contact', 'nexora_handle_contact' );

/**
 * Human-readable order status label without WooCommerce markup.
 *
 * @param string $status Raw status slug.
 * @return string
 */
function nexora_status_label( $status ) {
	$status = str_replace( 'wc-', '', $status );
	$labels = array(
		'pending'    => __( 'Pending payment', 'nexora-gaming' ),
		'processing' => __( 'Processing', 'nexora-gaming' ),
		'on-hold'    => __( 'On hold', 'nexora-gaming' ),
		'completed'  => __( 'Completed', 'nexora-gaming' ),
		'cancelled'  => __( 'Cancelled', 'nexora-gaming' ),
		'refunded'   => __( 'Refunded', 'nexora-gaming' ),
		'failed'     => __( 'Failed', 'nexora-gaming' ),
	);
	return isset( $labels[ $status ] ) ? $labels[ $status ] : ucfirst( $status );
}

/**
 * Render one product card.
 *
 * Shared by the shop loop (content-product.php) and the homepage rails, so
 * there is exactly one card implementation to maintain.
 *
 * @param WC_Product|int|null $product Product object or id.
 * @param array               $args    Optional overrides: show_stock, show_add.
 */
function nexora_product_card( $product = null, $args = array() ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return;
	}

	$product = $product ? wc_get_product( $product ) : wc_get_product( get_the_ID() );
	if ( ! $product ) {
		return;
	}

	$args = wp_parse_args( $args, array(
		'show_stock' => true,
		'show_add'   => true,
	) );

	$id        = $product->get_id();
	$link      = get_permalink( $id );
	$on_sale   = $product->is_on_sale();
	$in_stock  = $product->is_in_stock();
	$classes   = array( 'nx-card' );

	if ( $on_sale ) {
		$classes[] = 'is-sale';
	}
	if ( ! $in_stock ) {
		$classes[] = 'is-outofstock';
	}

	// Percentage off, simple products only.
	$discount = 0;
	if ( $on_sale && $product->is_type( 'simple' ) ) {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 ) {
			$discount = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
		}
	}

	// Category label: the first assigned, without the link nesting.
	$cat_name = '';
	$terms    = get_the_terms( $id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$cat_name = $terms[0]->name;
	}

	$created = $product->get_date_created();
	$is_new  = $created && ( time() - $created->getTimestamp() ) < ( 30 * DAY_IN_SECONDS );
	?>
	<article class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-product-id="<?php echo esc_attr( $id ); ?>">
		<div class="nx-card__media">
			<?php if ( $on_sale ) : ?>
				<span class="nx-badge nx-badge--sale"><?php echo $discount > 0 ? esc_html( '-' . $discount . '%' ) : esc_html__( 'Sale', 'nexora-gaming' ); ?></span>
			<?php elseif ( $is_new ) : ?>
				<span class="nx-badge nx-badge--new"><?php esc_html_e( 'New', 'nexora-gaming' ); ?></span>
			<?php endif; ?>

			<a href="<?php echo esc_url( $link ); ?>" class="nx-card__link" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
				<?php if ( has_post_thumbnail( $id ) ) : ?>
					<?php echo get_the_post_thumbnail( $id, 'nexora-card', array( 'class' => 'nx-card__img', 'loading' => 'lazy', 'alt' => esc_attr( $product->get_name() ) ) ); ?>
				<?php else : ?>
					<span class="nx-card__placeholder"><?php echo nexora_icon( 'package', 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php endif; ?>
			</a>

			<div class="nx-card__actions">
				<a class="nx-card__action" href="<?php echo esc_url( $link ); ?>" title="<?php esc_attr_e( 'View product', 'nexora-gaming' ); ?>" aria-label="<?php esc_attr_e( 'View product', 'nexora-gaming' ); ?>">
					<?php echo nexora_icon( 'search', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
				<?php if ( $args['show_add'] && $in_stock && $product->is_type( 'simple' ) ) : ?>
					<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
						data-quantity="1"
						data-product_id="<?php echo esc_attr( $id ); ?>"
						data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
						class="nx-card__action ajax_add_to_cart add_to_cart_button"
						title="<?php esc_attr_e( 'Add to cart', 'nexora-gaming' ); ?>"
						aria-label="<?php esc_attr_e( 'Add to cart', 'nexora-gaming' ); ?>">
						<?php echo nexora_icon( 'cart', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="nx-card__body">
			<?php if ( $cat_name ) : ?>
				<span class="nx-card__cat"><?php echo esc_html( $cat_name ); ?></span>
			<?php endif; ?>

			<h3 class="nx-card__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>

			<?php
			$review_count = (int) $product->get_review_count();
			$avg          = (float) $product->get_average_rating();
			?>
			<div class="nx-card__rating">
				<?php nexora_stars( $avg ); ?>
				<span class="nx-card__reviews">
					<?php
					if ( $review_count > 0 ) {
						echo esc_html( sprintf( /* translators: %s: review count */ _n( '%s review', '%s reviews', $review_count, 'nexora-gaming' ), number_format_i18n( $review_count ) ) );
					} else {
						esc_html_e( 'No reviews yet', 'nexora-gaming' );
					}
					?>
				</span>
			</div>

			<div class="nx-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
		</div>

		<div class="nx-card__footer">
			<?php if ( $args['show_stock'] ) : ?>
				<span class="nx-card__stock <?php echo $in_stock ? 'is-in' : 'is-out'; ?>">
					<?php echo $in_stock ? esc_html__( 'In stock', 'nexora-gaming' ) : esc_html__( 'Out of stock', 'nexora-gaming' ); ?>
				</span>
			<?php else : ?>
				<span></span>
			<?php endif; ?>

			<?php if ( $args['show_add'] ) : ?>
				<?php if ( ! $in_stock ) : ?>
					<span class="nx-card__add nx-btn nx-btn--sm nx-btn--ghost disabled"><?php esc_html_e( 'Sold out', 'nexora-gaming' ); ?></span>
				<?php elseif ( $product->is_type( 'simple' ) ) : ?>
					<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
						data-quantity="1"
						data-product_id="<?php echo esc_attr( $id ); ?>"
						data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
						class="nx-btn nx-btn--accent nx-btn--sm nx-card__add ajax_add_to_cart add_to_cart_button"
						rel="nofollow"><?php esc_html_e( 'Add to cart', 'nexora-gaming' ); ?></a>
				<?php else : ?>
					<a href="<?php echo esc_url( $link ); ?>" class="nx-btn nx-btn--accent nx-btn--sm nx-card__add"><?php esc_html_e( 'Choose options', 'nexora-gaming' ); ?></a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Render a grid or rail of products from a WP_Query or an array of products.
 *
 * @param WP_Query|WC_Product[]|int[] $source  Query or product list.
 * @param array                       $args    wrap_class, card_args, empty_text.
 */
function nexora_product_grid( $source, $args = array() ) {
	$args = wp_parse_args( $args, array(
		'wrap_class' => 'nx-grid-4',
		'card_args'  => array(),
		'empty_text' => __( 'No products yet.', 'nexora-gaming' ),
	) );

	$products = array();

	if ( $source instanceof WP_Query ) {
		$products = $source->posts;
	} elseif ( is_array( $source ) ) {
		$products = $source;
	}

	if ( empty( $products ) ) {
		echo '<div class="nx-empty"><p>' . esc_html( $args['empty_text'] ) . '</p></div>';
		return;
	}

	echo '<div class="' . esc_attr( $args['wrap_class'] ) . '">';
	foreach ( $products as $product ) {
		nexora_product_card( $product, $args['card_args'] );
	}
	echo '</div>';
}


/**
 * Footer fallback: shop links, generated from the live product categories.
 *
 * @param array $args wp_nav_menu args.
 */
function nexora_footer_shop_fallback( $args = array() ) {
	$links = array(
		array( 'label' => __( 'All products', 'nexora-gaming' ), 'url' => nexora_shop_url() ),
	);

	$terms = function_exists( 'wc_get_products' ) ? get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'number'     => 4,
		'orderby'    => 'count',
		'order'      => 'DESC',
	) ) : array();

	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$links[] = array( 'label' => $term->name, 'url' => get_term_link( $term ) );
		}
	}

	nexora_render_footer_links( $links );
}

/**
 * Footer fallback: company links.
 *
 * @param array $args wp_nav_menu args.
 */
function nexora_footer_links_fallback( $args = array() ) {
	nexora_render_footer_links( array(
		array( 'label' => __( 'About us', 'nexora-gaming' ), 'url' => home_url( '/about/' ) ),
		array( 'label' => __( 'Contact', 'nexora-gaming' ), 'url' => home_url( '/contact/' ) ),
		array( 'label' => __( 'Blog', 'nexora-gaming' ), 'url' => home_url( '/blog/' ) ),
		array( 'label' => __( 'Store location', 'nexora-gaming' ), 'url' => home_url( '/contact/' ) ),
	) );
}

/**
 * Footer fallback: help links, pointing at the live WooCommerce pages.
 *
 * @param array $args wp_nav_menu args.
 */
function nexora_footer_help_fallback( $args = array() ) {
	$account  = nexora_account_url();
	$cart     = nexora_cart_url();
	$checkout = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );

	nexora_render_footer_links( array(
		array( 'label' => __( 'My account', 'nexora-gaming' ), 'url' => $account ),
		array( 'label' => __( 'Order tracking', 'nexora-gaming' ), 'url' => $account ),
		array( 'label' => __( 'Shipping & returns', 'nexora-gaming' ), 'url' => home_url( '/shipping-returns/' ) ),
		array( 'label' => __( 'Warranty', 'nexora-gaming' ), 'url' => home_url( '/warranty/' ) ),
	) );
}

/**
 * Print a footer link list.
 *
 * @param array $links Array of label/url pairs.
 */
function nexora_render_footer_links( $links ) {
	echo '<ul class="nx-footer__links">';
	foreach ( $links as $link ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $link['url'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</ul>';
}
