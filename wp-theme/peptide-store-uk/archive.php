<?php
/**
 * Archives.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="blog">
		<div class="container">
			<h1 class="blog__title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php
			if ( have_posts() ) {
				get_template_part( 'template-parts/loop', 'posts', array( 'feature' => true ) );
			} else {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>
		</div>
	</section>
</main>
<?php
get_footer();
