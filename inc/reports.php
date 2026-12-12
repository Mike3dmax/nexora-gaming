<?php
/**
 * Admin reports screen.
 *
 * Reads straight from WooCommerce's own tables through wc_get_orders() and the
 * product CRUD API, so the numbers always match what the shop is actually
 * doing. Nothing here caches, and nothing is written back to the database.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the reports page under the WooCommerce menu.
 */
function nexora_reports_menu() {
	add_submenu_page(
		'woocommerce',
		__( 'Nexora Reports', 'nexora-gaming' ),
		__( 'Nexora Reports', 'nexora-gaming' ),
		'manage_woocommerce',
		'nexora-reports',
		'nexora_reports_render'
	);
}
add_action( 'admin_menu', 'nexora_reports_menu' );

/**
 * Number of days the range selector covers.
 *
 * @return int
 */
function nexora_reports_range() {
	$allowed = array( 7, 30, 90 );
	$range   = isset( $_GET['range'] ) ? absint( wp_unslash( $_GET['range'] ) ) : 30; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return in_array( $range, $allowed, true ) ? $range : 30;
}

/**
 * Collect every figure the screen displays.
 *
 * @param int $days Range in days.
 * @return array
 */
function nexora_reports_data( $days = 30 ) {
	$data = array(
		'revenue'        => 0.0,
		'orders'         => 0,
		'items'          => 0,
		'aov'            => 0.0,
		'prev_revenue'   => 0.0,
		'prev_orders'    => 0,
		'status_counts'  => array(),
		'daily'          => array(),
		'top_products'   => array(),
		'low_stock'      => array(),
		'out_of_stock'   => array(),
		'recent_orders'  => array(),
		'gateways'       => array(),
		'customers'      => 0,
		'new_customers'  => 0,
		'paid_statuses'  => array( 'processing', 'completed', 'on-hold' ),
	);

	if ( ! function_exists( 'wc_get_orders' ) ) {
		return $data;
	}

	$now        = current_time( 'timestamp' );
	$start      = $now - ( $days * DAY_IN_SECONDS );
	$prev_start = $start - ( $days * DAY_IN_SECONDS );

	// Current window, all statuses (needed for the status breakdown).
	$all_orders = wc_get_orders( array(
		'limit'        => -1,
		'date_created' => '>=' . gmdate( 'Y-m-d', $start ),
		'orderby'      => 'date',
		'order'        => 'DESC',
		'type'         => 'shop_order',
	) );

	// Previous window, paid only, for the period-over-period delta.
	$prev_orders = wc_get_orders( array(
		'limit'        => -1,
		'date_created' => gmdate( 'Y-m-d', $prev_start ) . '...' . gmdate( 'Y-m-d', $start ),
		'status'       => $data['paid_statuses'],
		'type'         => 'shop_order',
	) );

	// Seed the daily buckets so the chart has no gaps.
	for ( $i = $days - 1; $i >= 0; $i-- ) {
		$key                  = gmdate( 'Y-m-d', $now - ( $i * DAY_IN_SECONDS ) );
		$data['daily'][ $key ] = array(
			'label'   => gmdate( 'M j', $now - ( $i * DAY_IN_SECONDS ) ),
			'revenue' => 0.0,
			'orders'  => 0,
		);
	}

	$product_tally = array();

	foreach ( $all_orders as $order ) {
		if ( ! $order instanceof WC_Order ) {
			continue;
		}
		$status = $order->get_status();
		if ( ! isset( $data['status_counts'][ $status ] ) ) {
			$data['status_counts'][ $status ] = 0;
		}
		$data['status_counts'][ $status ]++;

		if ( ! in_array( $status, $data['paid_statuses'], true ) ) {
			continue;
		}

		$total            = (float) $order->get_total();
		$data['revenue'] += $total;
		$data['orders']++;
		$data['items']   += $order->get_item_count();

		$gateway = $order->get_payment_method() ? $order->get_payment_method() : 'unknown';
		if ( ! isset( $data['gateways'][ $gateway ] ) ) {
			$data['gateways'][ $gateway ] = array( 'count' => 0, 'total' => 0.0 );
		}
		$data['gateways'][ $gateway ]['count']++;
		$data['gateways'][ $gateway ]['total'] += $total;

		$created = $order->get_date_created();
		$day     = $created ? $created->date( 'Y-m-d' ) : '';
		if ( $day && isset( $data['daily'][ $day ] ) ) {
			$data['daily'][ $day ]['revenue'] += $total;
			$data['daily'][ $day ]['orders']++;
		}

		foreach ( $order->get_items() as $item ) {
			$pid = $item->get_product_id();
			if ( ! $pid ) {
				continue;
			}
			if ( ! isset( $product_tally[ $pid ] ) ) {
				$product_tally[ $pid ] = array( 'qty' => 0, 'total' => 0.0 );
			}
			$product_tally[ $pid ]['qty']   += $item->get_quantity();
			$product_tally[ $pid ]['total'] += (float) $item->get_total();
		}
	}

	foreach ( $prev_orders as $order ) {
		if ( $order instanceof WC_Order ) {
			$data['prev_revenue'] += (float) $order->get_total();
			$data['prev_orders']++;
		}
	}

	$data['aov'] = $data['orders'] > 0 ? $data['revenue'] / $data['orders'] : 0.0;

	// Recent orders list (the five newest of any status).
	$data['recent_orders'] = array_slice( $all_orders, 0, 5 );

	// Top products by revenue in the window.
	arsort( $product_tally );
	$top = array_slice( $product_tally, 0, 5, true );
	foreach ( $top as $pid => $row ) {
		$product = wc_get_product( $pid );
		$data['top_products'][] = array(
			'id'    => $pid,
			'name'  => $product ? $product->get_name() : sprintf( /* translators: %d: product id */ __( 'Product #%d', 'nexora-gaming' ), $pid ),
			'link'  => get_edit_post_link( $pid ),
			'qty'   => $row['qty'],
			'total' => $row['total'],
			'thumb' => $product && $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '',
		);
	}

	// Inventory watchlist. A direct meta query keeps this cheap and exact:
	// products that manage stock and sit at or below the low-stock threshold.
	$low_limit  = (int) apply_filters( 'woocommerce_low_stock_amount', 5 );
	$low_query  = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 5,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'key'   => '_manage_stock',
				'value' => 'yes',
			),
			array(
				'key'     => '_stock',
				'value'   => $low_limit,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			),
			array(
				'key'     => '_stock',
				'value'   => 0,
				'compare' => '>',
				'type'    => 'NUMERIC',
			),
		),
	) );

	foreach ( $low_query->posts as $pid ) {
		$product = wc_get_product( $pid );
		if ( ! $product ) {
			continue;
		}
		$data['low_stock'][] = array(
			'name' => $product->get_name(),
			'link' => get_edit_post_link( $pid ),
			'sku'  => $product->get_sku(),
			'qty'  => $product->get_stock_quantity(),
		);
	}

	$out = wc_get_products( array(
		'limit'        => 5,
		'status'       => 'publish',
		'stock_status' => 'outofstock',
	) );
	foreach ( $out as $product ) {
		$data['out_of_stock'][] = array(
			'name' => $product->get_name(),
			'link' => get_edit_post_link( $product->get_id() ),
			'sku'  => $product->get_sku(),
		);
	}

	// Customer figures: registered accounts, and how many signed up in the window.
	$counts                = count_users();
	$data['customers']     = isset( $counts['total_users'] ) ? (int) $counts['total_users'] : 0;
	$customer_query        = new WP_User_Query( array(
		'role__in'    => array( 'customer' ),
		'date_query'  => array( array( 'after' => gmdate( 'Y-m-d', $start ) ) ),
		'count_total' => true,
		'fields'      => 'ID',
		'number'      => 1,
	) );
	$data['new_customers'] = (int) $customer_query->get_total();

	return $data;
}

/**
 * Percentage change between two values, formatted for display.
 *
 * @param float $current  Current value.
 * @param float $previous Previous value.
 * @return array{value: float, dir: string}
 */
function nexora_reports_delta( $current, $previous ) {
	if ( $previous <= 0 ) {
		return array(
			'value' => $current > 0 ? 100.0 : 0.0,
			'dir'   => $current > 0 ? 'up' : 'flat',
		);
	}
	$change = ( ( $current - $previous ) / $previous ) * 100;
	return array(
		'value' => abs( $change ),
		'dir'   => $change > 0.5 ? 'up' : ( $change < -0.5 ? 'down' : 'flat' ),
	);
}

/**
 * Render the reports screen.
 */
function nexora_reports_render() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'You do not have permission to view store reports.', 'nexora-gaming' ) );
	}

	if ( ! function_exists( 'wc_get_orders' ) ) {
		echo '<div class="wrap"><h1>' . esc_html__( 'Nexora Reports', 'nexora-gaming' ) . '</h1>';
		echo '<div class="notice notice-error"><p>' . esc_html__( 'WooCommerce is not active, so no store data is available.', 'nexora-gaming' ) . '</p></div></div>';
		return;
	}

	$days = nexora_reports_range();
	$data = nexora_reports_data( $days );

	$revenue_delta = nexora_reports_delta( $data['revenue'], $data['prev_revenue'] );
	$orders_delta  = nexora_reports_delta( $data['orders'], $data['prev_orders'] );

	// Chart geometry.
	$max_revenue = 1;
	foreach ( $data['daily'] as $row ) {
		$max_revenue = max( $max_revenue, $row['revenue'] );
	}
	$bar_count = count( $data['daily'] );
	$bar_gap   = $bar_count > 60 ? 2 : 6;

	$gateway_labels = array();
	if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
		foreach ( WC()->payment_gateways()->payment_gateways() as $id => $gateway ) {
			$gateway_labels[ $id ] = $gateway->get_title();
		}
	}
	?>
	<div class="wrap nx-reports">

		<div class="nx-reports__head">
			<div>
				<h1><?php esc_html_e( 'Nexora Reports', 'nexora-gaming' ); ?></h1>
				<p class="nx-reports__sub">
					<?php
					printf(
						/* translators: %d: number of days */
						esc_html__( 'Sales, orders and inventory for the last %d days.', 'nexora-gaming' ),
						(int) $days
					);
					?>
				</p>
			</div>
			<div class="nx-reports__ranges">
				<?php
				foreach ( array( 7, 30, 90 ) as $option ) {
					$url = add_query_arg(
						array(
							'page'  => 'nexora-reports',
							'range' => $option,
						),
						admin_url( 'admin.php' )
					);
					printf(
						'<a class="nx-range%1$s" href="%2$s">%3$s</a>',
						$days === $option ? ' is-active' : '',
						esc_url( $url ),
						esc_html( sprintf( /* translators: %d: days */ __( '%d days', 'nexora-gaming' ), $option ) )
					);
				}
				?>
			</div>
		</div>

		<div class="nx-kpis">
			<div class="nx-kpi">
				<span class="nx-kpi__label"><?php esc_html_e( 'Revenue', 'nexora-gaming' ); ?></span>
				<strong class="nx-kpi__value"><?php echo wp_kses_post( wc_price( $data['revenue'] ) ); ?></strong>
				<span class="nx-kpi__delta is-<?php echo esc_attr( $revenue_delta['dir'] ); ?>">
					<?php
					echo esc_html( sprintf(
						/* translators: %s: percentage change */
						__( '%s vs previous period', 'nexora-gaming' ),
						number_format_i18n( $revenue_delta['value'], 1 ) . '%'
					) );
					?>
				</span>
			</div>
			<div class="nx-kpi">
				<span class="nx-kpi__label"><?php esc_html_e( 'Orders', 'nexora-gaming' ); ?></span>
				<strong class="nx-kpi__value"><?php echo esc_html( number_format_i18n( $data['orders'] ) ); ?></strong>
				<span class="nx-kpi__delta is-<?php echo esc_attr( $orders_delta['dir'] ); ?>">
					<?php
					echo esc_html( sprintf(
						/* translators: %s: percentage change */
						__( '%s vs previous period', 'nexora-gaming' ),
						number_format_i18n( $orders_delta['value'], 1 ) . '%'
					) );
					?>
				</span>
			</div>
			<div class="nx-kpi">
				<span class="nx-kpi__label"><?php esc_html_e( 'Average order value', 'nexora-gaming' ); ?></span>
				<strong class="nx-kpi__value"><?php echo wp_kses_post( wc_price( $data['aov'] ) ); ?></strong>
				<span class="nx-kpi__delta is-flat"><?php echo esc_html( sprintf( /* translators: %s: item count */ __( '%s items sold', 'nexora-gaming' ), number_format_i18n( $data['items'] ) ) ); ?></span>
			</div>
			<div class="nx-kpi">
				<span class="nx-kpi__label"><?php esc_html_e( 'Customers', 'nexora-gaming' ); ?></span>
				<strong class="nx-kpi__value"><?php echo esc_html( number_format_i18n( $data['customers'] ) ); ?></strong>
				<span class="nx-kpi__delta is-up"><?php echo esc_html( sprintf( /* translators: %s: number */ __( '%s new registered', 'nexora-gaming' ), number_format_i18n( $data['new_customers'] ) ) ); ?></span>
			</div>
		</div>

		<div class="nx-panel">
			<div class="nx-panel__head">
				<h2><?php esc_html_e( 'Daily revenue', 'nexora-gaming' ); ?></h2>
				<span class="nx-panel__meta"><?php echo esc_html( sprintf( /* translators: %s: currency amount */ __( 'Peak day: %s', 'nexora-gaming' ), wp_strip_all_tags( wc_price( $max_revenue ) ) ) ); ?></span>
			</div>
			<div class="nx-chart" role="img" aria-label="<?php esc_attr_e( 'Bar chart of daily revenue', 'nexora-gaming' ); ?>">
				<?php foreach ( $data['daily'] as $row ) : ?>
					<?php
					$height = $max_revenue > 0 ? ( $row['revenue'] / $max_revenue ) * 100 : 0;
					$height = $row['revenue'] > 0 ? max( 3, $height ) : 1;
					?>
					<div class="nx-chart__col" title="<?php echo esc_attr( $row['label'] . ' — ' . wp_strip_all_tags( wc_price( $row['revenue'] ) ) . ' / ' . $row['orders'] . ' orders' ); ?>">
						<span class="nx-chart__bar" style="height:<?php echo esc_attr( round( $height, 2 ) ); ?>%"></span>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="nx-chart__axis">
				<span><?php echo esc_html( gmdate( 'M j', current_time( 'timestamp' ) - ( ( $days - 1 ) * DAY_IN_SECONDS ) ) ); ?></span>
				<span><?php esc_html_e( 'Today', 'nexora-gaming' ); ?></span>
			</div>
		</div>

		<div class="nx-cols">
			<div class="nx-panel">
				<div class="nx-panel__head">
					<h2><?php esc_html_e( 'Top products', 'nexora-gaming' ); ?></h2>
				</div>
				<?php if ( $data['top_products'] ) : ?>
					<table class="nx-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Product', 'nexora-gaming' ); ?></th>
								<th class="is-num"><?php esc_html_e( 'Sold', 'nexora-gaming' ); ?></th>
								<th class="is-num"><?php esc_html_e( 'Revenue', 'nexora-gaming' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $data['top_products'] as $row ) : ?>
								<tr>
									<td>
										<a class="nx-table__link" href="<?php echo esc_url( $row['link'] ? $row['link'] : '#' ); ?>">
											<?php if ( $row['thumb'] ) : ?>
												<img src="<?php echo esc_url( $row['thumb'] ); ?>" alt="" width="34" height="34">
											<?php endif; ?>
											<span><?php echo esc_html( $row['name'] ); ?></span>
										</a>
									</td>
									<td class="is-num"><?php echo esc_html( number_format_i18n( $row['qty'] ) ); ?></td>
									<td class="is-num"><?php echo wp_kses_post( wc_price( $row['total'] ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="nx-muted"><?php esc_html_e( 'No paid orders in this period yet.', 'nexora-gaming' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="nx-panel">
				<div class="nx-panel__head">
					<h2><?php esc_html_e( 'Order status', 'nexora-gaming' ); ?></h2>
				</div>
				<?php if ( $data['status_counts'] ) : ?>
					<?php
					$status_total = array_sum( $data['status_counts'] );
					arsort( $data['status_counts'] );
					?>
					<ul class="nx-statuslist">
						<?php foreach ( $data['status_counts'] as $status => $count ) : ?>
							<?php $pct = $status_total > 0 ? ( $count / $status_total ) * 100 : 0; ?>
							<li>
								<span class="nx-statuslist__label"><?php echo esc_html( nexora_status_label( $status ) ); ?></span>
								<span class="nx-statuslist__bar"><i style="width:<?php echo esc_attr( round( $pct, 1 ) ); ?>%"></i></span>
								<span class="nx-statuslist__count"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="nx-muted"><?php esc_html_e( 'No orders in this period.', 'nexora-gaming' ); ?></p>
				<?php endif; ?>

				<div class="nx-panel__head is-sub">
					<h2><?php esc_html_e( 'Payment methods', 'nexora-gaming' ); ?></h2>
				</div>
				<?php if ( $data['gateways'] ) : ?>
					<ul class="nx-statuslist">
						<?php foreach ( $data['gateways'] as $gid => $row ) : ?>
							<li>
								<span class="nx-statuslist__label"><?php echo esc_html( isset( $gateway_labels[ $gid ] ) ? $gateway_labels[ $gid ] : $gid ); ?></span>
								<span class="nx-statuslist__count"><?php echo esc_html( number_format_i18n( $row['count'] ) ); ?></span>
								<span class="nx-statuslist__total"><?php echo wp_kses_post( wc_price( $row['total'] ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="nx-muted"><?php esc_html_e( 'No payments recorded yet.', 'nexora-gaming' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="nx-cols">
			<div class="nx-panel">
				<div class="nx-panel__head">
					<h2><?php esc_html_e( 'Inventory watchlist', 'nexora-gaming' ); ?></h2>
					<span class="nx-panel__meta"><?php esc_html_e( 'Low stock (≤ 5)', 'nexora-gaming' ); ?></span>
				</div>
				<?php if ( $data['low_stock'] ) : ?>
					<table class="nx-table">
						<tbody>
							<?php foreach ( $data['low_stock'] as $row ) : ?>
								<tr>
									<td>
										<a href="<?php echo esc_url( $row['link'] ? $row['link'] : '#' ); ?>"><?php echo esc_html( $row['name'] ); ?></a>
										<?php if ( $row['sku'] ) : ?>
											<span class="nx-sku"><?php echo esc_html( $row['sku'] ); ?></span>
										<?php endif; ?>
									</td>
									<td class="is-num"><span class="nx-tag is-warn"><?php echo esc_html( number_format_i18n( $row['qty'] ) ); ?></span></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="nx-muted"><?php esc_html_e( 'Every tracked product is comfortably in stock.', 'nexora-gaming' ); ?></p>
				<?php endif; ?>

				<?php if ( $data['out_of_stock'] ) : ?>
					<div class="nx-panel__head is-sub">
						<h2><?php esc_html_e( 'Out of stock', 'nexora-gaming' ); ?></h2>
					</div>
					<table class="nx-table">
						<tbody>
							<?php foreach ( $data['out_of_stock'] as $row ) : ?>
								<tr>
									<td><a href="<?php echo esc_url( $row['link'] ? $row['link'] : '#' ); ?>"><?php echo esc_html( $row['name'] ); ?></a></td>
									<td class="is-num"><span class="nx-tag is-bad"><?php esc_html_e( '0', 'nexora-gaming' ); ?></span></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<div class="nx-panel">
				<div class="nx-panel__head">
					<h2><?php esc_html_e( 'Latest orders', 'nexora-gaming' ); ?></h2>
				</div>
				<?php if ( $data['recent_orders'] ) : ?>
					<table class="nx-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Order', 'nexora-gaming' ); ?></th>
								<th><?php esc_html_e( 'Status', 'nexora-gaming' ); ?></th>
								<th class="is-num"><?php esc_html_e( 'Total', 'nexora-gaming' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $data['recent_orders'] as $order ) : ?>
								<tr>
									<td>
										<a href="<?php echo esc_url( $order->get_edit_order_url() ); ?>">#<?php echo esc_html( $order->get_order_number() ); ?></a>
										<span class="nx-sku"><?php echo esc_html( $order->get_formatted_billing_full_name() ? $order->get_formatted_billing_full_name() : __( 'Guest', 'nexora-gaming' ) ); ?></span>
									</td>
									<td><span class="nx-tag"><?php echo esc_html( nexora_status_label( $order->get_status() ) ); ?></span></td>
									<td class="is-num"><?php echo wp_kses_post( wc_price( $order->get_total() ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p class="nx-muted"><?php esc_html_e( 'No orders yet — place a test order to populate this screen.', 'nexora-gaming' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}
