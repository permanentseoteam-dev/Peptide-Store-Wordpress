<?php
/**
 * Checkout: required research-use confirmation (classic and block), thank-you text.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_checkout_consent_text(): string {
	return psuk_wc_opt( 'psuk_checkout_consent', 'I confirm I am 18+, these products are for laboratory research use only, and I agree to the Terms.' );
}

/* Classic checkout. */
add_action( 'woocommerce_review_order_before_submit', 'psuk_classic_consent_field' );
add_action( 'woocommerce_checkout_process', 'psuk_classic_consent_validate' );
add_action( 'woocommerce_checkout_create_order', 'psuk_classic_consent_save' );
add_action( 'woocommerce_admin_order_data_after_billing_address', 'psuk_consent_admin_line' );

/**
 * True when the box was ticked, on submit or in the refresh payload (update_order_review).
 */
function psuk_classic_consent_ticked(): bool {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
	if ( ! empty( $_POST['psuk_ruo_confirm'] ) ) {
		return true;
	}
	if ( ! empty( $_POST['post_data'] ) && is_string( $_POST['post_data'] ) ) {
		$data = array();
		wp_parse_str( wp_unslash( $_POST['post_data'] ), $data );
		return ! empty( $data['psuk_ruo_confirm'] );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing
	return false;
}

function psuk_classic_consent_field(): void {
	?>
	<p class="form-row psuk-ruo validate-required">
		<label class="pp-check woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
			<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="psuk_ruo_confirm" value="yes" required<?php checked( psuk_classic_consent_ticked() ); ?>>
			<span><?php echo esc_html( psuk_checkout_consent_text() ); ?></span>
		</label>
	</p>
	<?php
}

function psuk_classic_consent_validate(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
	if ( empty( $_POST['psuk_ruo_confirm'] ) ) {
		wc_add_notice( esc_html__( 'Please confirm the research use statement to place your order.', 'peptide-store-uk' ), 'error' );
	}
}

function psuk_classic_consent_save( $order ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
	if ( ! empty( $_POST['psuk_ruo_confirm'] ) ) {
		$order->update_meta_data( '_psuk_ruo_confirm', 'yes' );
	}
}

function psuk_consent_admin_line( $order ): void {
	if ( 'yes' === $order->get_meta( '_psuk_ruo_confirm' ) ) {
		echo '<p><strong>' . esc_html__( 'Research use confirmed', 'peptide-store-uk' ) . '</strong></p>';
	}
}

/* Block checkout. */
add_action(
	'woocommerce_init',
	static function () {
		if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}
		woocommerce_register_additional_checkout_field(
			array(
				'id'       => 'psuk/ruo-confirm',
				'label'    => psuk_checkout_consent_text(),
				'location' => 'order',
				'type'     => 'checkbox',
				'required' => true,
			)
		);
	}
);

/* Thank-you page. */
add_filter(
	'woocommerce_thankyou_order_received_text',
	static fn() => esc_html__( 'Thank you for your order.', 'peptide-store-uk' )
);
add_action(
	'woocommerce_thankyou',
	static function () {
		echo '<p><a class="btn btn--primary" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Back to shop', 'peptide-store-uk' ) . '</a></p>';
	},
	50
);
