<?php
/**
 * Theme setup and asset loading.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_setup() {
	load_theme_textdomain( 'peptide-store-uk', PSUK_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 32,
			'flex-width'  => true,
			'flex-height' => false,
		)
	);

	register_nav_menus(
		array(
			'primary'        => __( 'Main menu', 'peptide-store-uk' ),
			'footer-shop'    => __( 'Footer: Shop', 'peptide-store-uk' ),
			'footer-explore' => __( 'Footer: Explore', 'peptide-store-uk' ),
		)
	);
}
add_action( 'after_setup_theme', 'psuk_setup' );

function psuk_content_width() {
	$GLOBALS['content_width'] = 1180;
}
add_action( 'after_setup_theme', 'psuk_content_width', 0 );

function psuk_enqueue_assets() {
	$css = PSUK_URI . 'assets/css/';

	wp_enqueue_style(
		'psuk-fonts',
		'https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@500;600;700&family=Instrument+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	wp_enqueue_style( 'psuk-tokens', $css . 'tokens.css', array( 'psuk-fonts' ), PSUK_VERSION );
	wp_enqueue_style( 'psuk-base', $css . 'base.css', array( 'psuk-tokens' ), PSUK_VERSION );
	wp_enqueue_style( 'psuk-components', $css . 'components.css', array( 'psuk-base' ), PSUK_VERSION );
	wp_enqueue_style( 'psuk-sections', $css . 'sections.css', array( 'psuk-components' ), PSUK_VERSION );
	wp_enqueue_style( 'psuk-animations', $css . 'animations.css', array( 'psuk-sections' ), PSUK_VERSION );

	$vars = psuk_colour_overrides();
	if ( $vars ) {
		wp_add_inline_style( 'psuk-tokens', ':root{' . $vars . '}' );
	}

	wp_enqueue_script( 'psuk-theme', PSUK_URI . 'assets/js/theme.js', array(), PSUK_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'psuk_enqueue_assets' );

/**
 * CSS custom properties for Customizer colours that differ from the defaults.
 */
function psuk_colour_overrides() {
	$defaults = psuk_option_defaults();
	$out      = '';
	foreach ( psuk_colour_map() as $id => $var ) {
		$value = sanitize_hex_color( (string) psuk_get_option( $id ) );
		if ( $value && strtolower( $value ) !== strtolower( $defaults[ $id ] ) ) {
			$out .= $var . ':' . $value . ';';
		}
	}
	return $out;
}
