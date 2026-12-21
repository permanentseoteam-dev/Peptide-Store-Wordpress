<?php
/**
 * WooCommerce loader.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme option with a hard fallback, so this module works if the customizer file is absent.
 */
function psuk_wc_opt( string $id, string $fallback = '' ): string {
	$value = function_exists( 'psuk_get_option' ) ? psuk_get_option( $id ) : '';
	return ( is_string( $value ) && '' !== $value ) ? $value : $fallback;
}

function psuk_wc_disclaimer(): string {
	return psuk_wc_opt( 'psuk_disclaimer', 'For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+.' );
}

$psuk_wc_files = array( 'setup', 'product-fields', 'product-card', 'product-display', 'shop', 'checkout', 'mini-cart', 'batch-lookup' );
foreach ( $psuk_wc_files as $psuk_wc_file ) {
	require_once __DIR__ . '/' . $psuk_wc_file . '.php';
}
unset( $psuk_wc_files, $psuk_wc_file );
