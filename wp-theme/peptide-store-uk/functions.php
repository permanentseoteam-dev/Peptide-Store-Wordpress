<?php
/**
 * Peptide Store UK theme bootstrap.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

define( 'PSUK_VERSION', '1.0.0' );
define( 'PSUK_DIR', get_template_directory() . '/' );
define( 'PSUK_URI', get_template_directory_uri() . '/' );

foreach ( array( 'setup', 'customizer', 'template-tags', 'age-gate', 'post-meta', 'elementor/elementor' ) as $psuk_file ) {
	if ( file_exists( PSUK_DIR . 'inc/' . $psuk_file . '.php' ) ) {
		require_once PSUK_DIR . 'inc/' . $psuk_file . '.php';
	}
}
unset( $psuk_file );

if ( class_exists( 'WooCommerce' ) && file_exists( PSUK_DIR . 'inc/woocommerce/woocommerce.php' ) ) {
	require_once PSUK_DIR . 'inc/woocommerce/woocommerce.php';
}
