<?php
/**
 * Single article.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
<?php
while ( have_posts() ) :
	the_post();

	$psuk_art     = psuk_prepare_article( apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	$psuk_intro   = has_excerpt() ? psuk_get_intro( get_post() ) : '';
	$psuk_author  = get_the_author();
	$psuk_date    = get_the_date( 'Y-m-d' );
	$psuk_human   = get_the_date( 'j F Y' );
	$psuk_pid     = (int) get_post_meta( get_the_ID(), '_psuk_product_id', true );
	$psuk_product = ( $psuk_pid && function_exists( 'wc_get_product' ) ) ? wc_get_product( $psuk_pid ) : false;
	?>
	<article>
		<header class="art-head">
			<div class="container">
				<div class="art-head__inner">
					<h1 class="art-head__title"><?php the_title(); ?></h1>
					<?php if ( $psuk_intro ) : ?>
						<p class="art-head__intro"><?php echo esc_html( $psuk_intro ); ?></p>
					<?php endif; ?>
					<?php if ( $psuk_author || $psuk_human ) : ?>
						<p class="art-head__meta">
							<?php
							echo esc_html( $psuk_author );
							if ( $psuk_author && $psuk_human ) {
								echo ' &middot; ';
							}
							if ( $psuk_human ) {
								echo '<time datetime="' . esc_attr( $psuk_date ) . '">' . esc_html( $psuk_human ) . '</time>';
							}
							?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<div class="container">
			<div class="art-visual" aria-hidden="true">
				<div class="art-card">
					<p class="art-card__title"><?php esc_html_e( 'Lab report', 'peptide-store-uk' ); ?></p>
					<div class="art-card__rows">
						<div class="art-card__bars"><span></span><span></span></div>
						<div class="art-card__bars"><span></span><span></span></div>
						<div class="art-card__bars"><span></span><span></span></div>
					</div>
					<svg class="art-card__chart" viewBox="0 0 300 70" preserveAspectRatio="none" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M0 62 H52 Q57 62 60 56 Q63 62 68 62 H112 L120 59 L125 62 H150 L156 6 L162 62 H188 Q193 62 196 53 Q199 62 204 62 H300" vector-effect="non-scaling-stroke"/></svg>
				</div>
			</div>
		</div>

		<?php if ( $psuk_art['toc'] ) : ?>
			<nav class="art-toc" aria-label="<?php esc_attr_e( 'In this guide', 'peptide-store-uk' ); ?>">
				<div class="container">
					<ul class="art-toc__list">
						<?php foreach ( $psuk_art['toc'] as $psuk_item ) : ?>
							<li><a class="art-toc__link" href="#<?php echo esc_attr( $psuk_item['id'] ); ?>"><?php echo esc_html( $psuk_item['heading'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</nav>
		<?php endif; ?>

		<div class="art-body">
			<div class="container">
				<div class="art-body__col">
					<?php echo $psuk_art['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered post content. ?>
					<div class="art-product">
						<?php
						if ( $psuk_product && function_exists( 'psuk_render_product_card' ) ) {
							echo psuk_render_product_card( $psuk_product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by WooCommerce card renderer.
						} else {
							echo psuk_render_empty_slot(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
						}
						?>
					</div>
					<p class="art-ruo"><?php echo esc_html( psuk_get_option( 'psuk_disclaimer' ) ); ?></p>
				</div>
			</div>
		</div>
	</article>

	<?php
	$psuk_more = get_posts(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 2,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $psuk_more ) :
		?>
		<section class="art-more">
			<div class="container">
				<h2 class="art-more__title"><?php esc_html_e( 'Keep reading', 'peptide-store-uk' ); ?></h2>
				<div class="guide-list">
					<?php
					foreach ( $psuk_more as $psuk_post ) {
						echo psuk_render_guide_row( get_the_title( $psuk_post ), get_permalink( $psuk_post ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile; ?>
</main>
<?php
get_footer();
