<?php
/**
 * Static page template.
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
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="nx-container nx-section">
		<article <?php post_class( 'nx-prose' ); ?> style="max-width:820px;margin-inline:auto;">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:32px;">
					<?php the_post_thumbnail( 'nexora-hero', array( 'style' => 'border-radius:var(--nx-radius-lg);border:1px solid var(--nx-border);' ) ); ?>
				</div>
			<?php endif; ?>

			<?php the_content(); ?>

			<?php
			wp_link_pages( array(
				'before' => '<div class="nx-pagination">',
				'after'  => '</div>',
			) );
			?>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div style="max-width:820px;margin:48px auto 0;">';
			comments_template();
			echo '</div>';
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
