<?php
/**
 * "Featured product" meta box for posts.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_add_post_meta_box() {
	add_meta_box(
		'psuk_featured_product',
		__( 'Featured product', 'peptide-store-uk' ),
		'psuk_render_post_meta_box',
		'post',
		'side',
		'default',
		array( '__block_editor_compatible_meta_box' => true )
	);
}
add_action( 'add_meta_boxes', 'psuk_add_post_meta_box' );

function psuk_render_post_meta_box( $post ) {
	wp_nonce_field( 'psuk_product_id', 'psuk_product_id_nonce' );
	$value = (int) get_post_meta( $post->ID, '_psuk_product_id', true );
	?>
	<p>
		<label for="psuk_product_id"><?php esc_html_e( 'Product ID', 'peptide-store-uk' ); ?></label><br>
		<input type="number" min="0" step="1" class="widefat" id="psuk_product_id" name="psuk_product_id" value="<?php echo $value ? esc_attr( (string) $value ) : ''; ?>">
	</p>
	<p class="description"><?php esc_html_e( 'Shown as a product card under the article. Leave empty for an empty card.', 'peptide-store-uk' ); ?></p>
	<?php
}

function psuk_save_post_meta( $post_id ) {
	if ( ! isset( $_POST['psuk_product_id_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['psuk_product_id_nonce'] ) ), 'psuk_product_id' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$id = isset( $_POST['psuk_product_id'] ) ? absint( wp_unslash( $_POST['psuk_product_id'] ) ) : 0;
	if ( $id ) {
		update_post_meta( $post_id, '_psuk_product_id', $id );
	} else {
		delete_post_meta( $post_id, '_psuk_product_id' );
	}
}
add_action( 'save_post_post', 'psuk_save_post_meta' );
