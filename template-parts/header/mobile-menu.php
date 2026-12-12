<?php
/**
 * Off-canvas mobile menu.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

$nexora_phone   = nexora_store_info( 'store_phone', '+63 912 345 6789' );
$nexora_email   = nexora_store_info( 'store_email', get_option( 'admin_email' ) );
$nexora_hours   = nexora_store_info( 'store_hours', __( 'Mon–Sat · 9:00 AM – 8:00 PM', 'nexora-gaming' ) );
?>
<div class="nx-mobile" id="nx-mobile" data-nx-mobile aria-hidden="true">
	<div class="nx-mobile__scrim" data-nx-menu-close></div>

	<div class="nx-mobile__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'nexora-gaming' ); ?>">
		<div class="nx-mobile__head">
			<span class="nx-logo__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<button type="button" class="nx-iconbtn" data-nx-menu-close aria-label="<?php esc_attr_e( 'Close menu', 'nexora-gaming' ); ?>">
				<?php echo nexora_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
		</div>

		<nav aria-label="<?php esc_attr_e( 'Mobile', 'nexora-gaming' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nx-mobile__menu',
					'depth'          => 2,
				) );
				?>
			<?php else : ?>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nexora-gaming' ); ?></a></li>
					<li><a href="<?php echo esc_url( nexora_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'nexora-gaming' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'nexora-gaming' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'nexora-gaming' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="nx-mobile__foot">
			<a class="nx-btn nx-btn--accent nx-btn--block" href="<?php echo esc_url( nexora_shop_url() ); ?>">
				<?php esc_html_e( 'Shop all gear', 'nexora-gaming' ); ?>
			</a>
			<a class="nx-btn nx-btn--ghost nx-btn--block" href="<?php echo esc_url( nexora_account_url() ); ?>">
				<?php echo nexora_icon( 'user', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php esc_html_e( 'My account', 'nexora-gaming' ); ?>
			</a>

			<div class="nx-mobile__meta">
				<?php if ( $nexora_phone ) : ?>
					<span><?php esc_html_e( 'Call us:', 'nexora-gaming' ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $nexora_phone ) ); ?>"><?php echo esc_html( $nexora_phone ); ?></a></span>
				<?php endif; ?>
				<?php if ( $nexora_email ) : ?>
					<span><?php esc_html_e( 'Email:', 'nexora-gaming' ); ?> <a href="mailto:<?php echo esc_attr( $nexora_email ); ?>"><?php echo esc_html( $nexora_email ); ?></a></span>
				<?php endif; ?>
				<?php if ( $nexora_hours ) : ?>
					<span><?php echo esc_html( $nexora_hours ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
