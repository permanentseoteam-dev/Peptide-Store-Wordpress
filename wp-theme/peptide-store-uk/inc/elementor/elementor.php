<?php
/**
 * Elementor integration (free Elementor only).
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
} );

/**
 * Hooks are registered once Elementor has loaded. If Elementor loaded before
 * the theme file ran, register immediately.
 */
function psuk_elementor_boot() {

	add_action( 'elementor/elements/categories_registered', function ( $manager ) {
		$manager->add_category( 'peptide-store', array(
			'title' => esc_html__( 'Peptide Store', 'peptide-store-uk' ),
			'icon'  => 'eicon-font',
		) );
	} );

	add_action( 'elementor/widgets/register', function ( $widgets_manager ) {
		require_once PSUK_DIR . '/inc/elementor/class-psuk-widget-base.php';
		$names = array( 'hero', 'product-grid', 'category-cards', 'quality-band', 'guide-list', 'blog-cards', 'accordion', 'newsletter' );
		foreach ( $names as $name ) {
			$file = PSUK_DIR . '/inc/elementor/widgets/class-psuk-widget-' . $name . '.php';
			if ( ! file_exists( $file ) ) {
				continue;
			}
			require_once $file;
			$class = 'PSUK_Widget_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $name ) ) );
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	} );

	add_action( 'wp_enqueue_scripts', function () {
		wp_enqueue_style( 'psuk-elementor', PSUK_URI . '/assets/css/elementor.css', array( 'psuk-components' ), PSUK_VERSION );
	}, 20 );
}

if ( did_action( 'elementor/loaded' ) ) {
	psuk_elementor_boot();
} else {
	add_action( 'elementor/loaded', 'psuk_elementor_boot' );
}
