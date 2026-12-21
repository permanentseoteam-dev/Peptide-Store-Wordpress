<?php
/**
 * Empty state.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="blog-none">
	<p><?php echo is_search() ? esc_html__( 'No results found.', 'peptide-store-uk' ) : esc_html__( 'No guides yet.', 'peptide-store-uk' ); ?></p>
	<?php if ( is_search() ) : ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
