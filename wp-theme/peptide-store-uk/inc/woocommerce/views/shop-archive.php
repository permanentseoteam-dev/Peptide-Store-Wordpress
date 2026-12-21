<?php
/**
 * Shop and product category archives.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

$psuk_sel     = psuk_shop_selected();
$psuk_shop    = wc_get_page_permalink( 'shop' );
$psuk_current = is_product_taxonomy() ? get_queried_object() : null;
$psuk_action  = ( $psuk_current instanceof WP_Term && ! is_wp_error( get_term_link( $psuk_current ) ) ) ? get_term_link( $psuk_current ) : $psuk_shop;
$psuk_title   = $psuk_current instanceof WP_Term ? $psuk_current->name : __( 'Research peptides', 'peptide-store-uk' );
$psuk_cats    = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$psuk_sizes   = get_terms(
	array(
		'taxonomy'   => 'pa_vial-size',
		'hide_empty' => true,
	)
);
$psuk_prices  = array(
	'lt30'  => __( 'Under £30', 'peptide-store-uk' ),
	'30-60' => __( '£30 to £60', 'peptide-store-uk' ),
	'gt60'  => __( 'Over £60', 'peptide-store-uk' ),
);
$psuk_any     = (int) ( wp_count_posts( 'product' )->publish ?? 0 ) > 0;
?>
<div class="container shop">
	<h1 class="shop__title"><?php echo esc_html( $psuk_title ); ?></h1>

	<?php if ( is_array( $psuk_cats ) && $psuk_cats ) : ?>
		<nav class="shop__cats" aria-label="<?php esc_attr_e( 'Category', 'peptide-store-uk' ); ?>">
			<a class="shop__cat" href="<?php echo esc_url( $psuk_shop ); ?>"<?php echo $psuk_current ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All', 'peptide-store-uk' ); ?></a>
			<?php foreach ( $psuk_cats as $psuk_cat ) : ?>
				<a class="shop__cat" href="<?php echo esc_url( get_term_link( $psuk_cat ) ); ?>"<?php echo ( $psuk_current && $psuk_current->term_id === $psuk_cat->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $psuk_cat->name ); ?></a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php wc_print_notices(); ?>

	<form method="get" action="<?php echo esc_url( $psuk_action ); ?>" data-psuk-filters>
		<div class="shop__layout">
			<aside class="filters" aria-label="<?php esc_attr_e( 'Filters', 'peptide-store-uk' ); ?>">
				<h2 class="filters__title"><?php esc_html_e( 'Filter', 'peptide-store-uk' ); ?></h2>

				<?php if ( is_array( $psuk_sizes ) && $psuk_sizes ) : ?>
					<details class="accordion" open>
						<summary class="accordion__summary"><span><?php esc_html_e( 'Vial size', 'peptide-store-uk' ); ?></span><span class="accordion__icon" aria-hidden="true"></span></summary>
						<div class="accordion__content">
							<?php foreach ( $psuk_sizes as $psuk_size ) : ?>
								<label class="check">
									<input type="checkbox" name="psuk_size[]" value="<?php echo esc_attr( $psuk_size->slug ); ?>"<?php checked( in_array( $psuk_size->slug, $psuk_sel['sizes'], true ) ); ?>>
									<span class="check__box" aria-hidden="true"></span>
									<span><?php echo esc_html( $psuk_size->name ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endif; ?>

				<details class="accordion" open>
					<summary class="accordion__summary"><span><?php esc_html_e( 'Price', 'peptide-store-uk' ); ?></span><span class="accordion__icon" aria-hidden="true"></span></summary>
					<div class="accordion__content">
						<?php foreach ( $psuk_prices as $psuk_val => $psuk_label ) : ?>
							<label class="check">
								<input type="radio" name="psuk_price" value="<?php echo esc_attr( $psuk_val ); ?>"<?php checked( $psuk_sel['price'], $psuk_val ); ?>>
								<span class="check__box" aria-hidden="true"></span>
								<span><?php echo esc_html( $psuk_label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</details>

				<details class="accordion" open>
					<summary class="accordion__summary"><span><?php esc_html_e( 'Availability', 'peptide-store-uk' ); ?></span><span class="accordion__icon" aria-hidden="true"></span></summary>
					<div class="accordion__content">
						<label class="check">
							<input type="checkbox" name="psuk_stock" value="1"<?php checked( $psuk_sel['stock'] ); ?>>
							<span class="check__box" aria-hidden="true"></span>
							<span><?php esc_html_e( 'In stock', 'peptide-store-uk' ); ?></span>
						</label>
					</div>
				</details>

				<button type="submit" class="btn btn--primary" data-filter-apply><?php esc_html_e( 'Apply', 'peptide-store-uk' ); ?></button>
			</aside>

			<div class="shop__content">
				<div class="shop__sort">
					<label for="psuk-sort"><?php esc_html_e( 'Sort', 'peptide-store-uk' ); ?></label>
					<select id="psuk-sort" name="orderby" class="shop__select">
						<?php foreach ( psuk_shop_sort_options() as $psuk_key => $psuk_label ) : ?>
							<option value="<?php echo esc_attr( $psuk_key ); ?>"<?php selected( $psuk_sel['order'], $psuk_key ); ?>><?php echo esc_html( $psuk_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<?php if ( have_posts() ) : ?>
					<?php wc_setup_loop(); ?>
					<div class="shop__grid">
						<?php
						while ( have_posts() ) {
							the_post();
							$psuk_p = wc_get_product( get_the_ID() );
							if ( $psuk_p ) {
								echo psuk_render_product_card( $psuk_p ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function.
							}
						}
						?>
					</div>
					<?php woocommerce_pagination(); ?>
				<?php elseif ( ! $psuk_any ) : ?>
					<div class="shop__grid">
						<?php
						for ( $psuk_i = 0; $psuk_i < 9; $psuk_i++ ) {
							echo psuk_wc_empty_slot(); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				<?php else : ?>
					<div class="shop__empty">
						<p><?php esc_html_e( 'No products match these filters.', 'peptide-store-uk' ); ?></p>
						<a class="btn btn--primary" href="<?php echo esc_url( $psuk_action ); ?>"><?php esc_html_e( 'Clear filters', 'peptide-store-uk' ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</form>
</div>
