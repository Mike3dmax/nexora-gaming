<?php
/**
 * Single post.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="nx-pagehero">
		<div class="nx-container">
			<p class="nx-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nexora-gaming' ); ?></a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Blog', 'nexora-gaming' ); ?></a>
			</p>
			<h1><?php the_title(); ?></h1>
			<p style="font-size:.85rem;color:var(--nx-text-3);margin-top:12px;">
				<?php echo esc_html( get_the_date() ); ?>
				<?php esc_html_e( '·', 'nexora-gaming' ); ?>
				<?php the_author(); ?>
			</p>
		</div>
	</div>

	<div class="nx-container nx-section">
		<article <?php post_class( 'nx-prose' ); ?> style="max-width:760px;margin-inline:auto;">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:32px;">
					<?php the_post_thumbnail( 'nexora-hero', array( 'style' => 'border-radius:var(--nx-radius-lg);border:1px solid var(--nx-border);' ) ); ?>
				</div>
			<?php endif; ?>

			<?php the_content(); ?>

			<?php
			$nexora_tags = get_the_tags();
			if ( $nexora_tags ) :
				?>
				<div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:32px;">
					<?php foreach ( $nexora_tags as $nexora_tag ) : ?>
						<a class="nx-chip" href="<?php echo esc_url( get_tag_link( $nexora_tag ) ); ?>">#<?php echo esc_html( $nexora_tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</article>

		<?php
		$nexora_prev = get_previous_post();
		$nexora_next = get_next_post();
		if ( $nexora_prev || $nexora_next ) :
			?>
			<nav class="nx-container" style="max-width:760px;display:flex;justify-content:space-between;gap:16px;margin-top:40px;padding-top:26px;border-top:1px solid var(--nx-border);" aria-label="<?php esc_attr_e( 'Post navigation', 'nexora-gaming' ); ?>">
				<?php if ( $nexora_prev ) : ?>
					<a class="nx-btn nx-btn--ghost nx-btn--sm" href="<?php echo esc_url( get_permalink( $nexora_prev ) ); ?>">&larr; <?php echo esc_html( wp_trim_words( get_the_title( $nexora_prev ), 5 ) ); ?></a>
				<?php else : ?><span></span><?php endif; ?>
				<?php if ( $nexora_next ) : ?>
					<a class="nx-btn nx-btn--ghost nx-btn--sm" href="<?php echo esc_url( get_permalink( $nexora_next ) ); ?>"><?php echo esc_html( wp_trim_words( get_the_title( $nexora_next ), 5 ) ); ?> &rarr;</a>
				<?php endif; ?>
			</nav>
			<?php
		endif;
		?>
	</div>
	<?php
endwhile;

get_footer();
