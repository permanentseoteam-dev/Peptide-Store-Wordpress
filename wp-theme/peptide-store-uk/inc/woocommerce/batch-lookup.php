<?php
/**
 * Batch lookup: ?psuk_batch=CODE redirects to the product's lab report.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_find_product_by_batch( string $batch ): int {
	$batch = trim( $batch );
	if ( '' === $batch ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_psuk_batch',
					'value' => $batch,
				),
			),
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

add_action(
	'template_redirect',
	static function () {
		// Public read-only lookup (GET form), so no nonce.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $_GET['psuk_batch'] ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$batch = sanitize_text_field( wp_unslash( $_GET['psuk_batch'] ) );
		$id    = psuk_find_product_by_batch( $batch );
		if ( $id ) {
			wp_safe_redirect( get_permalink( $id ) . '#lab' );
			exit;
		}
		$back = wp_get_referer();
		$back = $back ? remove_query_arg( array( 'psuk_batch', 'psuk_batch_miss' ), $back ) : home_url( '/' );
		wp_safe_redirect( add_query_arg( 'psuk_batch_miss', '1', $back ) . '#psuk-batch' );
		exit;
	}
);
