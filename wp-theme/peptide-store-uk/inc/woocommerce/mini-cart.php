<?php
/**
 * Mini-cart drawer, count badge, fragments, quantity endpoint.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_cart_count_markup(): string {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	return '<span class="cart-count" data-cart-count' . ( $count ? '' : ' hidden' ) . '>' . esc_html( (string) $count ) . '</span>';
}

/**
 * Vial size (or other variation value) for a cart row.
 */
function psuk_cart_item_size( array $cart_item ): string {
	$parts = array();
	foreach ( (array) ( $cart_item['variation'] ?? array() ) as $key => $value ) {
		$tax    = str_replace( 'attribute_', '', $key );
		$term   = taxonomy_exists( $tax ) ? get_term_by( 'slug', $value, $tax ) : false;
		$parts[] = $term ? $term->name : $value;
	}
	return implode( ', ', array_filter( $parts ) );
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	static function ( $fragments ) {
		$fragments['span.cart-count'] = psuk_cart_count_markup();
		return $fragments;
	}
);

add_action( 'wp_footer', 'psuk_render_cart_drawer', 5 );

function psuk_render_cart_drawer(): void {
	if ( is_admin() || ! function_exists( 'woocommerce_mini_cart' ) ) {
		return;
	}
	?>
	<div class="cart-overlay" data-cart-close></div>
	<aside class="cart-panel" role="dialog" aria-modal="true" aria-labelledby="cart-title">
		<div class="cart-panel__head">
			<h2 id="cart-title" class="cart-panel__title"><?php esc_html_e( 'Basket', 'peptide-store-uk' ); ?></h2>
			<button type="button" class="icon-btn" data-cart-close aria-label="<?php esc_attr_e( 'Close basket', 'peptide-store-uk' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/></svg>
			</button>
		</div>
		<div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div>
	</aside>
	<?php
}

/**
 * wc-ajax=psuk_cart_qty: set a line to an absolute quantity (0 removes it).
 */
add_action( 'wc_ajax_psuk_cart_qty', 'psuk_ajax_cart_qty' );

function psuk_ajax_cart_qty(): void {
	if ( ! check_ajax_referer( 'psuk-cart', 'nonce', false ) || ! WC()->cart ) {
		wp_send_json_error( null, 403 );
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified above.
	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? max( 0, (int) $_POST['qty'] ) : 0;
	// phpcs:enable WordPress.Security.NonceVerification.Missing
	$item = WC()->cart->get_cart_item( $key );
	if ( ! $item ) {
		wp_send_json_error( null, 404 );
	}
	if ( $qty > 0 && ! empty( $item['data'] ) ) {
		$max = $item['data']->get_max_purchase_quantity();
		$qty = min( $qty, $max > 0 ? $max : 99, 99 );
	}
	WC()->cart->set_quantity( $key, $qty, true );
	WC()->cart->calculate_totals();

	ob_start();
	woocommerce_mini_cart();
	$fragments = apply_filters(
		'woocommerce_add_to_cart_fragments',
		array( 'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . ob_get_clean() . '</div>' )
	);
	wp_send_json(
		array(
			'fragments' => $fragments,
			'cart_hash' => WC()->cart->get_cart_hash(),
		)
	);
}
