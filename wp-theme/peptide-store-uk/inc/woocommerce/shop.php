<?php
/**
 * Shop query: filters, sort labels, default sort.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_default_catalog_orderby', static fn() => 'popularity' );
add_filter(
	'woocommerce_catalog_orderby',
	static function () {
		return psuk_shop_sort_options();
	}
);

function psuk_shop_sort_options(): array {
	return array(
		'popularity' => __( 'Best sellers', 'peptide-store-uk' ),
		'price'      => __( 'Price low to high', 'peptide-store-uk' ),
		'price-desc' => __( 'Price high to low', 'peptide-store-uk' ),
		'date'       => __( 'Newest', 'peptide-store-uk' ),
	);
}

/**
 * Map the form fields (psuk_size[], psuk_price) onto the GET keys WooCommerce reads
 * (filter_vial-size, min_price, max_price). Runs before the main query is built.
 */
add_action(
	'init',
	static function () {
		if ( is_admin() ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['psuk_size'] ) && is_array( $_GET['psuk_size'] ) ) {
			$sizes = array_filter( array_map( 'sanitize_title', wp_unslash( $_GET['psuk_size'] ) ) );
			if ( $sizes ) {
				$_GET['filter_vial-size'] = implode( ',', $sizes );
			}
		}
		if ( isset( $_GET['psuk_price'] ) ) {
			switch ( sanitize_key( wp_unslash( $_GET['psuk_price'] ) ) ) {
				case 'lt30':
					$_GET['max_price'] = '30';
					break;
				case '30-60':
					$_GET['min_price'] = '30';
					$_GET['max_price'] = '60';
					break;
				case 'gt60':
					$_GET['min_price'] = '60';
					break;
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
	},
	1
);

add_action(
	'woocommerce_product_query',
	static function ( $q ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( empty( $_GET['psuk_stock'] ) ) {
			return;
		}
		$meta   = (array) $q->get( 'meta_query' );
		$meta[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$q->set( 'meta_query', $meta );
	}
);

/**
 * Selected values for the filter form.
 */
function psuk_shop_selected(): array {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$sizes = array();
	if ( isset( $_GET['filter_vial-size'] ) && is_string( $_GET['filter_vial-size'] ) ) {
		$sizes = array_filter( array_map( 'sanitize_title', explode( ',', wp_unslash( $_GET['filter_vial-size'] ) ) ) );
	}
	$price = isset( $_GET['psuk_price'] ) ? sanitize_key( wp_unslash( $_GET['psuk_price'] ) ) : '';
	$order = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'popularity';
	$stock = ! empty( $_GET['psuk_stock'] );
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	if ( ! isset( psuk_shop_sort_options()[ $order ] ) ) {
		$order = 'popularity';
	}
	return compact( 'sizes', 'price', 'order', 'stock' );
}
