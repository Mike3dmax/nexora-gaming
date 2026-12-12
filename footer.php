<?php
/**
 * Site footer.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

$nexora_store_name = nexora_store_info( 'store_name', get_bloginfo( 'name' ) );
$nexora_desc       = nexora_store_info( 'store_description', __( 'Gaming accessories and computer peripherals for players who take their setup seriously. Curated gear, tested by gamers, shipped nationwide.', 'nexora-gaming' ) );
$nexora_address    = nexora_store_info( 'store_address', "123 Cyber Avenue, Brgy. San Juan\nDavao City, 8000 Philippines" );
$nexora_phone      = nexora_store_info( 'store_phone', '+63 912 345 6789' );
$nexora_email      = nexora_store_info( 'store_email', get_option( 'admin_email' ) );
$nexora_hours      = nexora_store_info( 'store_hours', __( 'Mon–Sat · 9:00 AM – 8:00 PM', 'nexora-gaming' ) );

$nexora_socials = array(
	'facebook'  => nexora_store_info( 'store_facebook', '' ),
	'instagram' => nexora_store_info( 'store_instagram', '' ),
	'tiktok'    => nexora_store_info( 'store_tiktok', '' ),
);
?>
	</div><!-- #content -->

	<footer class="nx-footer">
		<div class="nx-container">
			<div class="nx-footer__top">
				<div class="nx-footer__brand">
					<a class="nx-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<span class="nx-logo__mark" aria-hidden="true">N</span>
						<span class="nx-logo__text">
							<span class="nx-logo__name"><?php echo esc_html( $nexora_store_name ); ?></span>
							<span class="nx-logo__tag"><?php esc_html_e( 'Gaming Gear', 'nexora-gaming' ); ?></span>
						</span>
					</a>

					<p class="nx-footer__desc"><?php echo esc_html( $nexora_desc ); ?></p>

					<ul class="nx-footer__contact">
						<?php if ( $nexora_address ) : ?>
							<li>
								<?php echo nexora_icon( 'package', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><?php echo nl2br( esc_html( $nexora_address ) ); ?></span>
							</li>
						<?php endif; ?>
						<?php if ( $nexora_phone ) : ?>
							<li>
								<?php echo nexora_icon( 'headset', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $nexora_phone ) ); ?>"><?php echo esc_html( $nexora_phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $nexora_email ) : ?>
							<li>
								<?php echo nexora_icon( 'shield', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<a href="mailto:<?php echo esc_attr( $nexora_email ); ?>"><?php echo esc_html( $nexora_email ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $nexora_hours ) : ?>
							<li>
								<?php echo nexora_icon( 'bolt', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><?php echo esc_html( $nexora_hours ); ?></span>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<div>
					<h4><?php esc_html_e( 'Shop', 'nexora-gaming' ); ?></h4>
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php else : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-shop',
							'container'      => false,
							'menu_class'     => 'nx-footer__links',
							'fallback_cb'    => 'nexora_footer_shop_fallback',
							'depth'          => 1,
						) );
						?>
					<?php endif; ?>
				</div>

				<div>
					<h4><?php esc_html_e( 'Company', 'nexora-gaming' ); ?></h4>
					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<?php dynamic_sidebar( 'footer-2' ); ?>
					<?php else : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-links',
							'container'      => false,
							'menu_class'     => 'nx-footer__links',
							'fallback_cb'    => 'nexora_footer_links_fallback',
							'depth'          => 1,
						) );
						?>
					<?php endif; ?>
				</div>

				<div>
					<h4><?php esc_html_e( 'Help', 'nexora-gaming' ); ?></h4>
					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<?php dynamic_sidebar( 'footer-3' ); ?>
					<?php else : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-help',
							'container'      => false,
							'menu_class'     => 'nx-footer__links',
							'fallback_cb'    => 'nexora_footer_help_fallback',
							'depth'          => 1,
						) );
						?>
					<?php endif; ?>

					<?php if ( array_filter( $nexora_socials ) ) : ?>
						<div class="nx-socials">
							<?php foreach ( $nexora_socials as $nexora_net => $nexora_url ) : ?>
								<?php if ( ! $nexora_url ) : continue; endif; ?>
								<a href="<?php echo esc_url( $nexora_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $nexora_net ) ); ?>">
									<?php echo nexora_icon( $nexora_net, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="nx-footer__bottom">
				<p>
					&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $nexora_store_name ); ?>.
					<?php esc_html_e( 'All rights reserved.', 'nexora-gaming' ); ?>
				</p>

				<div class="nx-footer__pay">
					<span class="nx-pay"><?php echo nexora_icon( 'credit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Visa', 'nexora-gaming' ); ?></span>
					<span class="nx-pay"><?php echo nexora_icon( 'credit', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Mastercard', 'nexora-gaming' ); ?></span>
					<span class="nx-pay"><?php echo nexora_icon( 'package', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'COD', 'nexora-gaming' ); ?></span>
					<span class="nx-pay"><?php echo nexora_icon( 'shield', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Secure checkout', 'nexora-gaming' ); ?></span>
				</div>

				<nav class="nx-footer__legal" aria-label="<?php esc_attr_e( 'Legal', 'nexora-gaming' ); ?>">
					<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'nexora-gaming' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'nexora-gaming' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>"><?php esc_html_e( 'Shipping &amp; Returns', 'nexora-gaming' ); ?></a>
				</nav>
			</div>
		</div>
	</footer>

	<button type="button" class="nx-totop" data-nx-totop aria-label="<?php esc_attr_e( 'Back to top', 'nexora-gaming' ); ?>">
		<?php echo nexora_icon( 'arrow', 18 ); ?>
	</button>

	<?php wp_footer(); ?>
</body>
</html>
