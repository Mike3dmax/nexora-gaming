<?php
/**
 * Site header.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'nexora-gaming' ); ?></a>

<?php get_template_part( 'template-parts/header/announcement-bar' ); ?>

<header class="nx-header" id="nx-header" data-nx-header>
	<div class="nx-container nx-header__inner">
		<?php get_template_part( 'template-parts/header/logo' ); ?>

		<?php get_template_part( 'template-parts/header/navigation' ); ?>

		<div class="nx-actions">
			<button type="button" class="nx-iconbtn nx-search-toggle" data-nx-search-toggle aria-expanded="false" aria-controls="nx-search-panel">
				<?php echo nexora_icon( 'search', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search products', 'nexora-gaming' ); ?></span>
			</button>

			<a class="nx-iconbtn nx-account-btn" href="<?php echo esc_url( nexora_account_url() ); ?>">
				<?php echo nexora_icon( 'user', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'My account', 'nexora-gaming' ); ?></span>
			</a>

			<a class="nx-iconbtn nx-cart-toggle" href="<?php echo esc_url( nexora_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'View cart', 'nexora-gaming' ); ?>">
				<?php echo nexora_icon( 'cart', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="nx-cart-count" data-cart-count><?php echo esc_html( nexora_cart_summary()['count'] ); ?></span>
			</a>

			<button type="button" class="nx-iconbtn nx-burger" data-nx-menu-open aria-controls="nx-mobile" aria-expanded="false">
				<?php echo nexora_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'nexora-gaming' ); ?></span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/header/search-panel' ); ?>
</header>

<?php get_template_part( 'template-parts/header/mobile-menu' ); ?>

<div id="content" class="nx-main">
