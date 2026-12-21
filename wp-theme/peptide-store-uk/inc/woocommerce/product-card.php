<?php
/**
 * Product card, product queries, lab data.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_get_lab_data( int $id ): array {
	$keys = array( 'cas', 'formula', 'mw', 'form', 'purity', 'batch', 'method', 'test_date', 'coa_url', 'storage', 'badge' );
	$out  = array();
	foreach ( $keys as $key ) {
		$out[ $key ] = (string) get_post_meta( $id, '_psuk_' . $key, true );
	}
	if ( '' === $out['badge'] ) {
		$out['badge'] = 'none';
	}
	return $out;
}

/**
 * @param array $args source (best_sellers|featured|category|latest), count, category (slug).
 * @return WC_Product[]
 */
function psuk_get_products( array $args ): array {
	$source = $args['source'] ?? 'latest';
	$count  = max( 1, (int) ( $args['count'] ?? 4 ) );
	$query  = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => $count,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-catalog' ),
				'operator' => 'NOT IN',
			),
		),
	);
	if ( 'best_sellers' === $source ) {
		$query['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$query['orderby']  = 'meta_value_num';
		$query['order']    = 'DESC';
	} elseif ( 'featured' === $source ) {
		$query['tax_query'][] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'featured' ),
		);
	} elseif ( 'category' === $source && ! empty( $args['category'] ) ) {
		$query['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array( sanitize_title( $args['category'] ) ),
		);
	}
	$out = array();
	foreach ( get_posts( $query ) as $id ) {
		$p = wc_get_product( $id );
		if ( $p ) {
			$out[] = $p;
		}
	}
	return $out;
}

/**
 * Smallest numeric vial-size purchasable variation, or null.
 *
 * @return array{id:int,size:string,price:string}|null
 */
function psuk_card_variation( WC_Product $p ): ?array {
	$best   = null;
	$best_n = INF;
	foreach ( (array) $p->get_available_variations() as $v ) {
		if ( empty( $v['is_in_stock'] ) || ! ( $v['is_purchasable'] ?? true ) ) {
			continue;
		}
		$slug = $v['attributes']['attribute_pa_vial-size'] ?? '';
		$term = $slug ? get_term_by( 'slug', $slug, 'pa_vial-size' ) : false;
		$size = $term ? $term->name : (string) $slug;
		$n    = preg_match( '/\d/', $size ) ? floatval( $size ) : INF;
		if ( null === $best || $n < $best_n ) {
			$best   = array(
				'id'    => (int) $v['variation_id'],
				'size'  => $size,
				'price' => wc_price( (float) $v['display_price'] ),
			);
			$best_n = $n;
		}
	}
	return $best;
}

function psuk_render_product_card( WC_Product $p, array $attrs = array() ): string {
	$name = $p->get_name();
	$lab  = psuk_get_lab_data( $p->get_id() );
	$tag  = 'best-seller' === $lab['badge'] ? __( 'Best seller', 'peptide-store-uk' ) : ( 'new' === $lab['badge'] ? __( 'New', 'peptide-store-uk' ) : '' );

	$attr_html = '';
	foreach ( $attrs as $k => $v ) {
		$attr_html .= ' ' . esc_attr( $k ) . ( '' === $v || true === $v ? '' : '="' . esc_attr( $v ) . '"' );
	}

	$img = '';
	if ( $p->get_image_id() ) {
		$img = wp_get_attachment_image(
			$p->get_image_id(),
			'woocommerce_thumbnail',
			false,
			array(
				'alt'     => '',
				'loading' => 'lazy',
			)
		);
	}

	$buy = null;
	if ( $p->is_type( 'variable' ) ) {
		$buy = psuk_card_variation( $p );
	} elseif ( $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() ) {
		$buy = array(
			'id'    => $p->get_id(),
			'size'  => '',
			'price' => wc_price( (float) wc_get_price_to_display( $p ) ),
		);
	}

	$html  = '<article class="product-card"' . $attr_html . '>';
	$html .= '<div class="product-card__media">' . $img;
	if ( $tag ) {
		$html .= '<span class="product-card__tag">' . esc_html( $tag ) . '</span>';
	}
	$html .= '</div><div class="product-card__body">';
	$html .= '<h3 class="product-card__title"><a class="product-card__link" href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $name ) . '</a></h3>';
	if ( $buy ) {
		$label = trim( $name . ' ' . $buy['size'] );
		$html .= '<p class="product-card__meta">';
		if ( '' !== $buy['size'] ) {
			$html .= '<span class="product-card__size">' . esc_html( $buy['size'] ) . '</span>';
		}
		$html .= '<span class="product-card__price">' . wp_kses_post( $buy['price'] ) . '</span></p>';
		$html .= '<button type="button" class="product-card__add add_to_cart_button ajax_add_to_cart" data-add-to-cart data-product_id="' . esc_attr( (string) $buy['id'] ) . '" data-quantity="1" aria-label="' .
			/* translators: %s: product name and size */
			esc_attr( sprintf( __( 'Add %s to basket', 'peptide-store-uk' ), $label ) ) . '">' .
			'<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="10" y1="4" x2="10" y2="16"/><line x1="4" y1="10" x2="16" y2="10"/></svg></button>';
	}
	return $html . '</div></article>';
}
