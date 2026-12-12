<?php
/**
 * Announcement bar, fed by the homepage options page.
 *
 * @package NexoraGaming
 */

defined( 'ABSPATH' ) || exit;

$nexora_announce = nexora_option(
	'announcement_text',
	__( 'Free shipping on orders over ₱3,000 · Use code NEXORA10 for 10% off your first order', 'nexora-gaming' )
);
?>
<div class="nx-announce">
	<div class="nx-container nx-announce__inner">
		<span class="nx-announce__ticker">
			<span class="nx-announce__dot" aria-hidden="true"></span>
			<?php echo wp_kses_post( $nexora_announce ); ?>
		</span>
	</div>
</div>
