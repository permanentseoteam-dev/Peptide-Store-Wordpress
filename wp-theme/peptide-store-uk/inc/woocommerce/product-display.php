<?php
/**
 * Product page output, built on WooCommerce hooks.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_wc_empty_slot(): string {
	return function_exists( 'psuk_render_empty_slot' )
		? psuk_render_empty_slot()
		: '<div class="product-card product-card--empty" aria-hidden="true"></div>';
}

add_action(
	'init',
	static function () {
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

		// Top section: gallery + summary.
		add_action( 'woocommerce_before_single_product_summary', 'psuk_wc_top_open', 1 );
		add_action( 'woocommerce_before_single_product_summary', 'psuk_wc_gallery', 20 );
		add_action( 'woocommerce_before_single_product_summary', 'psuk_wc_gallery_close', 99 );
		add_action( 'woocommerce_after_single_product_summary', 'psuk_wc_top_close', 1 );

		// Summary extras.
		add_action( 'woocommerce_single_product_summary', 'psuk_wc_lab_box', 35 );
		add_action( 'woocommerce_single_product_summary', 'psuk_wc_dispatch', 40 );
		add_action( 'woocommerce_single_product_summary', 'psuk_wc_disclaimer_line', 45 );

		// Details (tabs) and related.
		add_action( 'woocommerce_after_single_product_summary', 'psuk_wc_details_open', 5 );
		add_action( 'woocommerce_after_single_product_summary', 'psuk_wc_details_close', 11 );
		add_action( 'woocommerce_after_single_product_summary', 'psuk_wc_related', 20 );
	},
	21
);

function psuk_wc_top_open(): void {
	echo '<section class="pp-top"><div class="container pp-grid"><div class="pp-gallery">';
}

function psuk_wc_gallery(): void {
	global $product;
	if ( $product instanceof WC_Product && ( $product->get_image_id() || $product->get_gallery_image_ids() ) ) {
		woocommerce_show_product_images();
	} else {
		echo '<div class="pp-main"></div>';
	}
}

function psuk_wc_gallery_close(): void {
	echo '</div>';
}

function psuk_wc_top_close(): void {
	echo '</div></section>';
}

function psuk_wc_lab_box(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$lab = psuk_get_lab_data( $product->get_id() );
	if ( '' === $lab['purity'] && '' === $lab['batch'] ) {
		return;
	}
	$date = '';
	if ( '' !== $lab['test_date'] ) {
		$ts   = strtotime( $lab['test_date'] . ' 12:00:00 UTC' );
		$date = $ts ? wp_date( 'j F Y', $ts, new DateTimeZone( 'UTC' ) ) : $lab['test_date'];
	}
	$rows = array(
		__( 'Purity', 'peptide-store-uk' )    => $lab['purity'],
		__( 'Batch', 'peptide-store-uk' )     => $lab['batch'],
		__( 'Method', 'peptide-store-uk' )    => $lab['method'],
		__( 'Test date', 'peptide-store-uk' ) => $date,
	);
	echo '<div class="pp-lab" id="lab"><div class="pp-lab__head"><h2 class="pp-lab__title">' . esc_html__( 'Lab report', 'peptide-store-uk' ) . '</h2>';
	if ( '' !== $lab['coa_url'] ) {
		echo '<a href="' . esc_url( $lab['coa_url'] ) . '" download>' . esc_html__( 'Download', 'peptide-store-uk' ) . '</a>';
	}
	echo '</div><dl class="pp-lab__rows">';
	foreach ( $rows as $label => $value ) {
		if ( '' !== $value ) {
			echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
		}
	}
	echo '</dl></div>';
}

function psuk_wc_dispatch(): void {
	$line = psuk_wc_opt( 'psuk_dispatch_line', 'Tracked UK delivery in plain packaging.' );
	if ( '' !== $line ) {
		echo '<p class="pp-dispatch">' . esc_html( $line ) . '</p>';
	}
}

function psuk_wc_disclaimer_line(): void {
	echo '<p class="pp-disclaimer">' . esc_html( psuk_wc_disclaimer() ) . '</p>';
}

/* Size buttons that drive the hidden vial-size select. */
add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'psuk_wc_size_buttons', 10, 2 );

function psuk_wc_size_buttons( string $html, array $args ): string {
	if ( 'pa_vial-size' !== ( $args['attribute'] ?? '' ) || empty( $args['product'] ) || empty( $args['options'] ) ) {
		return $html;
	}
	$prices = array();
	foreach ( (array) $args['product']->get_available_variations() as $v ) {
		$slug = $v['attributes']['attribute_pa_vial-size'] ?? '';
		if ( '' !== $slug && ! isset( $prices[ $slug ] ) ) {
			$prices[ $slug ] = wc_price( (float) $v['display_price'] );
		}
	}
	$buttons = '';
	foreach ( $args['options'] as $slug ) {
		$term   = get_term_by( 'slug', $slug, 'pa_vial-size' );
		$name   = $term ? $term->name : $slug;
		$active = isset( $args['selected'] ) && (string) $args['selected'] === (string) $slug ? 'true' : 'false';
		$buttons .= '<button type="button" class="pp-size" data-psuk-size="' . esc_attr( $slug ) . '" aria-pressed="' . esc_attr( $active ) . '">' . esc_html( $name );
		if ( isset( $prices[ $slug ] ) ) {
			$buttons .= ' <span class="pp-size__price">' . wp_kses_post( $prices[ $slug ] ) . '</span>';
		}
		$buttons .= '</button>';
	}
	$html = str_replace( '<select', '<select tabindex="-1" aria-hidden="true"', $html );
	return '<div class="pp-select-hidden">' . $html . '</div><div class="pp-sizes" role="group" aria-label="' . esc_attr__( 'Vial size', 'peptide-store-uk' ) . '">' . $buttons . '</div>';
}

/* Tabs: Specs, Storage, Description (WooCommerce default). */
add_filter( 'woocommerce_product_tabs', 'psuk_wc_tabs', 20 );

function psuk_wc_specs_rows( WC_Product $product ): array {
	$lab  = psuk_get_lab_data( $product->get_id() );
	$rows = array();
	if ( $product->is_type( 'variable' ) ) {
		$sizes = wc_get_product_terms( $product->get_id(), 'pa_vial-size', array( 'fields' => 'names' ) );
		if ( $sizes ) {
			$rows[] = array( __( 'Sizes', 'peptide-store-uk' ), implode( ', ', $sizes ), false );
		}
	}
	$cats = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
	if ( $cats ) {
		$rows[] = array( __( 'Category', 'peptide-store-uk' ), $cats[0], false );
	}
	$map = array(
		array( __( 'Purity', 'peptide-store-uk' ), $lab['purity'], true ),
		array( __( 'Batch', 'peptide-store-uk' ), $lab['batch'], true ),
		array( __( 'CAS number', 'peptide-store-uk' ), $lab['cas'], true ),
		array( __( 'Molecular formula', 'peptide-store-uk' ), $lab['formula'], true ),
		array( __( 'Molecular weight', 'peptide-store-uk' ), $lab['mw'], true ),
		array( __( 'Form', 'peptide-store-uk' ), $lab['form'], false ),
	);
	foreach ( $map as $row ) {
		if ( '' !== $row[1] ) {
			$rows[] = $row;
		}
	}
	return $rows;
}

function psuk_wc_tabs( array $tabs ): array {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	if ( psuk_wc_specs_rows( $product ) ) {
		$tabs['psuk_specs'] = array(
			'title'    => __( 'Specs', 'peptide-store-uk' ),
			'priority' => 5,
			'callback' => 'psuk_wc_specs_panel',
		);
	}
	$lab = psuk_get_lab_data( $product->get_id() );
	if ( '' !== trim( $lab['storage'] ) ) {
		$tabs['psuk_storage'] = array(
			'title'    => __( 'Storage', 'peptide-store-uk' ),
			'priority' => 8,
			'callback' => 'psuk_wc_storage_panel',
		);
	}
	return $tabs;
}

function psuk_wc_specs_panel(): void {
	global $product;
	echo '<dl class="pp-specs">';
	foreach ( psuk_wc_specs_rows( $product ) as $row ) {
		echo '<div><dt>' . esc_html( $row[0] ) . '</dt><dd' . ( $row[2] ? ' class="pp-mono"' : '' ) . '>' . esc_html( $row[1] ) . '</dd></div>';
	}
	echo '</dl>';
}

function psuk_wc_storage_panel(): void {
	global $product;
	$lab = psuk_get_lab_data( $product->get_id() );
	echo wp_kses_post( wpautop( esc_html( $lab['storage'] ) ) );
}

function psuk_wc_has_tabs(): bool {
	return ! empty( apply_filters( 'woocommerce_product_tabs', array() ) );
}

function psuk_wc_details_open(): void {
	if ( psuk_wc_has_tabs() ) {
		echo '<section class="pp-details"><div class="container"><h2 class="pp-h2">' . esc_html__( 'Details', 'peptide-store-uk' ) . '</h2>';
	}
}

function psuk_wc_details_close(): void {
	if ( psuk_wc_has_tabs() ) {
		echo '</div></section>';
	}
}

function psuk_wc_related(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$cards = array();
	foreach ( wc_get_related_products( $product->get_id(), 4 ) as $id ) {
		$p = wc_get_product( $id );
		if ( $p && $p->is_visible() ) {
			$cards[] = psuk_render_product_card( $p );
		}
	}
	while ( count( $cards ) < 4 ) {
		$cards[] = psuk_wc_empty_slot();
	}
	echo '<section class="pp-related"><div class="container"><h2 class="pp-h2">' . esc_html__( 'Often ordered with', 'peptide-store-uk' ) . '</h2><div class="pp-related__grid">';
	echo implode( '', array_slice( $cards, 0, 4 ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- cards are escaped in psuk_render_product_card().
	echo '</div></div></section>';
}
