<?php
/**
 * WooCommerce wrapper template.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="psuk-wc">
	<?php
	if ( is_product() ) {
		woocommerce_content();
	} else {
		require PSUK_DIR . '/inc/woocommerce/views/shop-archive.php';
	}
	?>
</main>
<?php
get_footer();
