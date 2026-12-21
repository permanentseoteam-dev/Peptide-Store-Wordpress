<?php
/**
 * Post loop: optional feature, then the grid. Products (search) render as product cards.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

$psuk_use_feature = ! empty( $args['feature'] );
$psuk_cards       = array();
$psuk_products    = array();
$psuk_first       = true;

while ( have_posts() ) {
	the_post();
	if ( 'product' === get_post_type() ) {
		$psuk_product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : false;
		if ( $psuk_product && function_exists( 'psuk_render_product_card' ) ) {
			$psuk_products[] = psuk_render_product_card( $psuk_product );
		}
		continue;
	}
	if ( $psuk_use_feature && $psuk_first && ! is_paged() ) {
		echo psuk_render_post_card( get_post(), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	} else {
		$psuk_cards[] = psuk_render_post_card( get_post() );
	}
	$psuk_first = false;
}

if ( $psuk_cards ) {
	echo '<div class="blog-grid">' . implode( '', $psuk_cards ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
}
if ( $psuk_products ) {
	echo '<div class="home-grid-4">' . implode( '', $psuk_products ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce card renderer.
}

the_posts_pagination(
	array(
		'mid_size'  => 1,
		'prev_text' => esc_html__( 'Previous', 'peptide-store-uk' ),
		'next_text' => esc_html__( 'Next', 'peptide-store-uk' ),
	)
);
