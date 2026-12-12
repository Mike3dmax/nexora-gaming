<?php
/**
 * Primary navigation with a product-category dropdown.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

$nexora_cats = array();
if ( function_exists( 'wc_get_products' ) ) {
	$nexora_cats = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => 8,
	) );
}
?>
<nav class="nx-nav" aria-label="<?php esc_attr_e( 'Primary', 'nexora-gaming' ); ?>">
	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'nx-menu',
			'depth'          => 2,
			'link_before'    => '',
			'link_after'     => '',
		) );
		?>
	<?php else : ?>
		<ul class="nx-menu">
			<li class="<?php echo is_front_page() ? 'current-menu-item' : ''; ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nexora-gaming' ); ?></a>
			</li>
			<li class="<?php echo function_exists( 'is_shop' ) && is_shop() ? 'current-menu-item' : ''; ?>">
				<a href="<?php echo esc_url( nexora_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'nexora-gaming' ); ?></a>
				<?php if ( $nexora_cats && ! is_wp_error( $nexora_cats ) ) : ?>
					<ul class="sub-menu">
						<?php foreach ( $nexora_cats as $nexora_cat ) : ?>
							<li>
								<a href="<?php echo esc_url( get_term_link( $nexora_cat ) ); ?>">
									<?php echo esc_html( $nexora_cat->name ); ?>
									<span class="nx-dropdown__count"><?php echo esc_html( $nexora_cat->count ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
			<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'nexora-gaming' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'nexora-gaming' ); ?></a></li>
		</ul>
	<?php endif; ?>
</nav>
