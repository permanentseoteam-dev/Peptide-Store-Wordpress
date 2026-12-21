<?php
/**
 * Search form.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

$psuk_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="newsletter" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $psuk_uid ); ?>"><?php esc_html_e( 'Search', 'peptide-store-uk' ); ?></label>
	<input id="<?php echo esc_attr( $psuk_uid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'peptide-store-uk' ); ?>">
	<button type="submit" class="newsletter__btn"><?php esc_html_e( 'Search', 'peptide-store-uk' ); ?></button>
</form>
