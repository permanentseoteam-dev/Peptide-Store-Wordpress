<?php
/**
 * Footer: newsletter band, site footer, wp_footer.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

if ( psuk_get_option( 'psuk_newsletter_enabled' ) ) {
	echo psuk_render_newsletter(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper; shortcode output is trusted.
}

$psuk_copyright = str_replace( '{year}', wp_date( 'Y' ), (string) psuk_get_option( 'psuk_footer_copyright' ) );
?>
<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<a class="site-footer__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( psuk_get_option( 'psuk_footer_brand' ) ); ?></a>
				<p><?php echo esc_html( psuk_get_option( 'psuk_footer_disclaimer' ) ); ?></p>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Shop', 'peptide-store-uk' ); ?>">
				<h2 class="site-footer__heading"><?php echo esc_html( psuk_get_option( 'psuk_footer_shop_heading' ) ); ?></h2>
				<?php psuk_render_footer_links( 'footer-shop' ); ?>
			</nav>
			<nav aria-label="<?php esc_attr_e( 'Explore', 'peptide-store-uk' ); ?>">
				<h2 class="site-footer__heading"><?php echo esc_html( psuk_get_option( 'psuk_footer_explore_heading' ) ); ?></h2>
				<?php psuk_render_footer_links( 'footer-explore' ); ?>
			</nav>
		</div>
		<div class="site-footer__bottom"><p><?php echo esc_html( $psuk_copyright ); ?></p></div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
