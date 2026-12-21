<?php
/**
 * WooCommerce setup.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
);

add_filter(
	'woocommerce_enqueue_styles',
	static function ( $styles ) {
		unset( $styles['woocommerce-general'] );
		return $styles;
	}
);

add_filter( 'loop_shop_per_page', static fn() => 9, 20 );
add_filter( 'woocommerce_product_tabs', 'psuk_wc_remove_reviews_tab', 98 );
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );

function psuk_wc_remove_reviews_tab( array $tabs ): array {
	unset( $tabs['reviews'], $tabs['additional_information'] );
	return $tabs;
}

add_action(
	'init',
	static function () {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
	},
	20
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$uri = PSUK_URI . '/assets';
		wp_enqueue_style( 'psuk-woocommerce', $uri . '/css/woocommerce.css', array( 'psuk-components' ), PSUK_VERSION );

		wp_enqueue_script( 'wc-add-to-cart' );
		wp_enqueue_script( 'wc-cart-fragments' );
		wp_enqueue_script( 'psuk-mini-cart', $uri . '/js/mini-cart.js', array( 'jquery', 'wc-cart-fragments', 'wc-add-to-cart' ), PSUK_VERSION, true );
		wp_localize_script(
			'psuk-mini-cart',
			'psukCart',
			array(
				'endpoint' => WC_AJAX::get_endpoint( 'psuk_cart_qty' ),
				'nonce'    => wp_create_nonce( 'psuk-cart' ),
			)
		);

		if ( is_product() ) {
			wp_enqueue_script( 'psuk-product', $uri . '/js/product.js', array( 'jquery', 'wc-add-to-cart-variation' ), PSUK_VERSION, true );
		}
		if ( is_shop() || is_product_taxonomy() ) {
			wp_enqueue_script( 'psuk-shop', $uri . '/js/shop.js', array( 'jquery' ), PSUK_VERSION, true );
		}
	},
	20
);
