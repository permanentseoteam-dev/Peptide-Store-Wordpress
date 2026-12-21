<?php
/**
 * Pages. Elementor pages output their content only.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<?php
	while ( have_posts() ) {
		the_post();
		if ( psuk_is_elementor_page( get_the_ID() ) ) {
			the_content();
		} else {
			get_template_part( 'template-parts/content', 'page' );
		}
	}
	?>
</main>
<?php
get_footer();
