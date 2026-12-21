<?php
/**
 * Mini-cart (basket drawer rows).
 *
 * This template overrides woocommerce/templates/cart/mini-cart.php.
 *
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );
?>

<?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>
	<div class="cart-panel__body">
		<ul class="cart-list woocommerce-mini-cart">
			<?php
			do_action( 'woocommerce_before_mini_cart_contents' );
			foreach ( WC()->cart->get_cart() as $psuk_key => $psuk_item ) {
				$psuk_product = apply_filters( 'woocommerce_cart_item_product', $psuk_item['data'], $psuk_item, $psuk_key );
				if ( ! $psuk_product || ! $psuk_product->exists() || $psuk_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_widget_cart_item_visible', true, $psuk_item, $psuk_key ) ) {
					continue;
				}
				$psuk_parent = $psuk_product->is_type( 'variation' ) ? wc_get_product( $psuk_product->get_parent_id() ) : $psuk_product;
				$psuk_name   = $psuk_parent ? $psuk_parent->get_name() : $psuk_product->get_name();
				$psuk_link   = apply_filters( 'woocommerce_cart_item_permalink', $psuk_product->is_visible() ? $psuk_product->get_permalink( $psuk_item ) : '', $psuk_item, $psuk_key );
				$psuk_size   = psuk_cart_item_size( $psuk_item );
				$psuk_label  = trim( $psuk_name . ' ' . $psuk_size );
				?>
				<li class="cart-item woocommerce-mini-cart-item" data-key="<?php echo esc_attr( $psuk_key ); ?>">
					<div class="cart-item__info">
						<p class="cart-item__name">
							<?php if ( $psuk_link ) : ?>
								<a href="<?php echo esc_url( $psuk_link ); ?>"><?php echo esc_html( $psuk_name ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $psuk_name ); ?>
							<?php endif; ?>
						</p>
						<?php if ( '' !== $psuk_size ) : ?>
							<p class="cart-item__size"><?php echo esc_html( $psuk_size ); ?></p>
						<?php endif; ?>
						<button type="button" class="cart-item__remove" data-remove aria-label="<?php /* translators: %s: product name and size */ echo esc_attr( sprintf( __( 'Remove %s', 'peptide-store-uk' ), $psuk_label ) ); ?>"><?php esc_html_e( 'Remove', 'peptide-store-uk' ); ?></button>
					</div>
					<div class="qty">
						<button type="button" class="qty__btn" data-qty="-1" aria-label="<?php /* translators: %s: product name */ echo esc_attr( sprintf( __( 'Decrease quantity of %s', 'peptide-store-uk' ), $psuk_name ) ); ?>">&minus;</button>
						<span class="qty__value" aria-live="polite"><?php echo esc_html( (string) $psuk_item['quantity'] ); ?></span>
						<button type="button" class="qty__btn" data-qty="1" aria-label="<?php /* translators: %s: product name */ echo esc_attr( sprintf( __( 'Increase quantity of %s', 'peptide-store-uk' ), $psuk_name ) ); ?>">+</button>
					</div>
					<p class="cart-item__price"><?php echo wp_kses_post( WC()->cart->get_product_subtotal( $psuk_product, $psuk_item['quantity'] ) ); ?></p>
				</li>
				<?php
			}
			do_action( 'woocommerce_mini_cart_contents' );
			?>
		</ul>
	</div>
	<div class="cart-panel__foot">
		<div class="cart-subtotal"><span><?php esc_html_e( 'Subtotal', 'peptide-store-uk' ); ?></span><span><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span></div>
		<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>
		<a class="btn btn--primary btn--block" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'peptide-store-uk' ); ?></a>
		<a class="cart-panel__view" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View basket', 'peptide-store-uk' ); ?></a>
		<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>
	</div>
<?php else : ?>
	<div class="cart-panel__body">
		<div class="cart-empty">
			<p><?php esc_html_e( 'Your basket is empty.', 'peptide-store-uk' ); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop peptides', 'peptide-store-uk' ); ?></a>
		</div>
	</div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
