<?php
/**
 * Header: head, skip link, topbar, site header.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

$psuk_topbar   = trim( (string) psuk_get_option( 'psuk_topbar_text' ) );
$psuk_logo_id  = (int) get_theme_mod( 'custom_logo' );
$psuk_wordmark = (string) psuk_get_option( 'psuk_wordmark' );
$psuk_account  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'peptide-store-uk' ); ?></a>
<?php if ( '' !== $psuk_topbar ) : ?>
	<div class="topbar"><div class="container"><?php echo esc_html( $psuk_topbar ); ?></div></div>
<?php endif; ?>
<header class="site-header">
	<div class="site-header__inner">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			if ( $psuk_logo_id ) {
				echo wp_get_attachment_image(
					$psuk_logo_id,
					'full',
					false,
					array(
						'class'  => 'custom-logo',
						'alt'    => get_bloginfo( 'name' ),
						'height' => 32,
					)
				);
			} else {
				echo '<span class="logo-text">' . esc_html( $psuk_wordmark ) . '</span>';
			}
			?>
		</a>
		<nav id="main-nav" class="main-nav" aria-label="<?php esc_attr_e( 'Main', 'peptide-store-uk' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new PSUK_Link_Walker(),
						'fallback_cb'    => false,
					)
				);
			} else {
				psuk_render_fallback_nav();
			}
			?>
		</nav>
		<div class="header-actions">
			<?php if ( psuk_get_option( 'psuk_show_search' ) ) : ?>
				<a class="icon-btn" href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" aria-label="<?php esc_attr_e( 'Search', 'peptide-store-uk' ); ?>"><?php echo psuk_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php if ( psuk_get_option( 'psuk_show_account' ) ) : ?>
				<a class="icon-btn" href="<?php echo esc_url( $psuk_account ); ?>" aria-label="<?php esc_attr_e( 'Account', 'peptide-store-uk' ); ?>"><?php echo psuk_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php if ( function_exists( 'psuk_cart_count_markup' ) ) : ?>
				<button type="button" class="icon-btn header-basket" data-cart-open aria-label="<?php esc_attr_e( 'Open basket', 'peptide-store-uk' ); ?>">
					<?php
					echo psuk_icon( 'bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo wp_kses(
						psuk_cart_count_markup(),
						array(
							'span' => array(
								'class'           => true,
								'data-cart-count' => true,
								'hidden'          => true,
							),
						)
					);
					?>
				</button>
			<?php endif; ?>
			<button class="icon-btn menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="<?php esc_attr_e( 'Menu', 'peptide-store-uk' ); ?>"><?php echo psuk_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	</div>
</header>
