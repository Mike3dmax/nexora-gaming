<?php
/**
 * Fallback template.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="nx-pagehero">
	<div class="nx-container">
		<h1>
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_search() ) {
				printf( /* translators: %s: search query */ esc_html__( 'Search: %s', 'nexora-gaming' ), esc_html( get_search_query() ) );
			} else {
				the_archive_title();
			}
			?>
		</h1>
	</div>
</div>

<div class="nx-container nx-section">
	<?php if ( have_posts() ) : ?>
		<div class="nx-grid-3">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'nx-card nx-card--post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="nx-card__media">
							<a href="<?php the_permalink(); ?>" class="nx-card__link">
								<?php the_post_thumbnail( 'nexora-card', array( 'class' => 'nx-card__img' ) ); ?>
							</a>
						</div>
					<?php endif; ?>
					<div class="nx-card__body">
						<span class="nx-card__cat"><?php echo esc_html( get_the_date() ); ?></span>
						<h3 class="nx-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p style="color:var(--nx-text-2);font-size:.9rem;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<div class="nx-pagination">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 1,
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
			) );
			?>
		</div>
	<?php else : ?>
		<div class="nx-empty">
			<h3><?php esc_html_e( 'Nothing here yet', 'nexora-gaming' ); ?></h3>
			<p><?php esc_html_e( 'No content matched this request.', 'nexora-gaming' ); ?></p>
			<a class="nx-btn nx-btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'nexora-gaming' ); ?></a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
