<?php
/**
 * Search results: guides as post cards, products as product cards.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="blog">
		<div class="container">
			<h1 class="blog__title">
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'Search: %s', 'peptide-store-uk' ), esc_html( get_search_query() ) );
				?>
			</h1>
			<?php
			if ( have_posts() ) {
				get_template_part( 'template-parts/loop', 'posts' );
			} else {
				get_template_part( 'template-parts/content', 'none' );
			}
			?>
		</div>
	</section>
</main>
<?php
get_footer();
