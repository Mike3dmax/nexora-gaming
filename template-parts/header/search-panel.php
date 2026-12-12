<?php
/**
 * Slide-down product search.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="nx-search" id="nx-search-panel" data-nx-search>
	<div class="nx-search__panel">
		<div class="nx-container">
			<form role="search" method="get" class="nx-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="nx-search-input"><?php esc_html_e( 'Search for products', 'nexora-gaming' ); ?></label>
				<input type="search" id="nx-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search mechanical keyboards, headsets, mice…', 'nexora-gaming' ); ?>" autocomplete="off">
				<input type="hidden" name="post_type" value="product">
				<button type="submit" class="nx-btn nx-btn--accent">
					<?php echo nexora_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php esc_html_e( 'Search', 'nexora-gaming' ); ?></span>
				</button>
			</form>

			<?php
			$nexora_hot = array();
			if ( function_exists( 'wc_get_products' ) ) {
				$nexora_hot = get_terms( array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'number'     => 5,
					'orderby'    => 'count',
					'order'      => 'DESC',
				) );
			}
			if ( $nexora_hot && ! is_wp_error( $nexora_hot ) ) :
				?>
				<p class="nx-search__hint">
					<?php esc_html_e( 'Popular:', 'nexora-gaming' ); ?>
					<?php
					$nexora_links = array();
					foreach ( $nexora_hot as $nexora_term ) {
						$nexora_links[] = sprintf(
							'<a href="%s">%s</a>',
							esc_url( get_term_link( $nexora_term ) ),
							esc_html( $nexora_term->name )
						);
					}
					echo wp_kses_post( implode( ', ', $nexora_links ) );
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</div>
