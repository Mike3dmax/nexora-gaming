<?php
/**
 * Logo: custom logo if set, otherwise the Nexora wordmark.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

if ( has_custom_logo() ) :
	?>
	<div class="nx-logo">
		<?php
		$nexora_logo_id = get_theme_mod( 'custom_logo' );
		echo wp_get_attachment_image(
			$nexora_logo_id,
			'nexora-logo',
			false,
			array(
				'class' => 'nx-logo__img',
				'alt'   => get_bloginfo( 'name' ),
			)
		);
		?>
	</div>
	<?php
else :
	?>
	<a class="nx-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<span class="nx-logo__mark" aria-hidden="true">N</span>
		<span class="nx-logo__text">
			<span class="nx-logo__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<span class="nx-logo__tag"><?php esc_html_e( 'Gaming Gear', 'nexora-gaming' ); ?></span>
		</span>
	</a>
	<?php
endif;
