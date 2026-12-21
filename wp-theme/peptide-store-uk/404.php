<?php
/**
 * 404.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="info-page">
		<div class="container">
			<div class="info-page__inner info-page__inner--thanks">
				<h1><?php esc_html_e( 'Page not found.', 'peptide-store-uk' ); ?></h1>
				<a class="btn btn--primary" href="<?php echo esc_url( psuk_shop_url() ); ?>"><?php esc_html_e( 'Back to shop', 'peptide-store-uk' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
