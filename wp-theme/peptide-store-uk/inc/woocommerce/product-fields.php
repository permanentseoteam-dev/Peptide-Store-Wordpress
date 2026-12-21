<?php
/**
 * Lab data fields on the product edit screen.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

add_action( 'woocommerce_product_options_general_product_data', 'psuk_render_lab_fields' );
add_action( 'woocommerce_admin_process_product_object', 'psuk_save_lab_fields' );
add_action( 'admin_enqueue_scripts', 'psuk_enqueue_admin_lab' );

function psuk_render_lab_fields(): void {
	echo '<div class="options_group psuk-lab-fields">';
	echo '<p class="form-field"><strong>' . esc_html__( 'Lab data', 'peptide-store-uk' ) . '</strong></p>';

	$text = array(
		'_psuk_cas'     => __( 'CAS number', 'peptide-store-uk' ),
		'_psuk_formula' => __( 'Molecular formula', 'peptide-store-uk' ),
		'_psuk_mw'      => __( 'Molecular weight', 'peptide-store-uk' ),
		'_psuk_form'    => __( 'Form', 'peptide-store-uk' ),
		'_psuk_purity'  => __( 'Purity', 'peptide-store-uk' ),
		'_psuk_batch'   => __( 'Batch', 'peptide-store-uk' ),
		'_psuk_method'  => __( 'Test method', 'peptide-store-uk' ),
	);
	foreach ( $text as $key => $label ) {
		woocommerce_wp_text_input(
			array(
				'id'    => $key,
				'label' => $label,
			)
		);
	}
	woocommerce_wp_text_input(
		array(
			'id'    => '_psuk_test_date',
			'label' => __( 'Test date', 'peptide-store-uk' ),
			'type'  => 'date',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_psuk_coa_url',
			'label'       => __( 'Lab report (COA) URL', 'peptide-store-uk' ),
			'type'        => 'url',
			'description' => '<button type="button" class="button" data-psuk-coa-pick>' . esc_html__( 'Choose file', 'peptide-store-uk' ) . '</button>',
			'desc_tip'    => false,
		)
	);
	woocommerce_wp_textarea_input(
		array(
			'id'    => '_psuk_storage',
			'label' => __( 'Storage', 'peptide-store-uk' ),
		)
	);
	woocommerce_wp_select(
		array(
			'id'      => '_psuk_badge',
			'label'   => __( 'Card tag', 'peptide-store-uk' ),
			'options' => array(
				'none'        => __( 'None', 'peptide-store-uk' ),
				'best-seller' => __( 'Best seller', 'peptide-store-uk' ),
				'new'         => __( 'New', 'peptide-store-uk' ),
			),
		)
	);
	echo '</div>';
}

/**
 * WooCommerce verifies the product nonce and capability before this runs.
 *
 * @param WC_Product $product Product being saved.
 */
function psuk_save_lab_fields( $product ): void {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$text = array( '_psuk_cas', '_psuk_formula', '_psuk_mw', '_psuk_form', '_psuk_purity', '_psuk_batch', '_psuk_method' );
	foreach ( $text as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		$product->update_meta_data( $key, $value );
	}

	$date = isset( $_POST['_psuk_test_date'] ) ? sanitize_text_field( wp_unslash( $_POST['_psuk_test_date'] ) ) : '';
	$d    = DateTime::createFromFormat( 'Y-m-d', $date );
	$product->update_meta_data( '_psuk_test_date', ( $d && $d->format( 'Y-m-d' ) === $date ) ? $date : '' );

	$product->update_meta_data( '_psuk_coa_url', isset( $_POST['_psuk_coa_url'] ) ? esc_url_raw( wp_unslash( $_POST['_psuk_coa_url'] ) ) : '' );
	$product->update_meta_data( '_psuk_storage', isset( $_POST['_psuk_storage'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_psuk_storage'] ) ) : '' );

	$badge = isset( $_POST['_psuk_badge'] ) ? sanitize_key( wp_unslash( $_POST['_psuk_badge'] ) ) : 'none';
	$product->update_meta_data( '_psuk_badge', in_array( $badge, array( 'none', 'best-seller', 'new' ), true ) ? $badge : 'none' );
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}

function psuk_enqueue_admin_lab( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'product' !== get_post_type() ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'psuk-admin-lab', PSUK_URI . '/assets/js/admin-lab.js', array( 'jquery' ), PSUK_VERSION, true );
}
