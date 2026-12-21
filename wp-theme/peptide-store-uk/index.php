<?php
/**
 * Posts index (Guides).
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();

$psuk_posts_page = (int) get_option( 'page_for_posts' );
$psuk_title      = ( is_home() && $psuk_posts_page ) ? get_the_title( $psuk_posts_page ) : __( 'Guides', 'peptide-store-uk' );
?>
<main id="main">
	<section class="blog">
		<div class="container">
			<h1 class="blog__title"><?php echo esc_html( $psuk_title ); ?></h1>
			<p class="blog__intro"><?php esc_html_e( 'Clear, practical notes on lab reports, storage and handling.', 'peptide-store-uk' ); ?></p>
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
