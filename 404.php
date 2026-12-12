<?php
/**
 * 404.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="nx-container nx-section" style="text-align:center;min-height:52vh;display:grid;place-items:center;">
	<div style="max-width:560px;">
		<p class="nx-eyebrow" style="justify-content:center;"><?php esc_html_e( 'Error 404', 'nexora-gaming' ); ?></p>
		<h1 style="font-size:clamp(3.4rem,12vw,7rem);line-height:1;margin-bottom:8px;">
			<span style="color:var(--nx-accent);">4</span>0<span style="color:var(--nx-accent-2);">4</span>
		</h1>
		<h2><?php esc_html_e( 'This page respawned elsewhere', 'nexora-gaming' ); ?></h2>
		<p style="color:var(--nx-text-2);margin-bottom:28px;">
			<?php esc_html_e( 'The link you followed is broken or the page has moved. Let’s get you back in the game.', 'nexora-gaming' ); ?>
		</p>
		<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
			<a class="nx-btn nx-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'nexora-gaming' ); ?></a>
			<a class="nx-btn nx-btn--ghost" href="<?php echo esc_url( nexora_shop_url() ); ?>"><?php esc_html_e( 'Browse the shop', 'nexora-gaming' ); ?></a>
		</div>

		<div style="margin-top:44px;">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>

<?php
get_footer();
