<?php
/**
 * Customizer settings and option helpers.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every theme option (the prototype's real copy).
 */
function psuk_option_defaults() {
	$disclaimer = __( 'For laboratory research use only. Not for human or veterinary use. Not a medicine, food or cosmetic. 18+.', 'peptide-store-uk' );
	$delivery   = __( 'Tracked UK delivery in plain packaging.', 'peptide-store-uk' );

	return array(
		'psuk_topbar_text'           => $delivery,
		'psuk_wordmark'              => 'Peptide Store UK',
		'psuk_show_search'           => true,
		'psuk_show_account'          => true,
		'psuk_footer_brand'          => 'Peptide Store UK',
		'psuk_footer_disclaimer'     => $disclaimer,
		'psuk_footer_shop_heading'   => __( 'Shop', 'peptide-store-uk' ),
		'psuk_footer_explore_heading' => __( 'Explore', 'peptide-store-uk' ),
		'psuk_footer_copyright'      => '© {year} Peptide Store UK',
		'psuk_age_gate_enabled'      => true,
		'psuk_age_gate_title'        => __( 'Are you 18 or over?', 'peptide-store-uk' ),
		'psuk_age_gate_text'         => __( 'This site sells laboratory research products to adults only.', 'peptide-store-uk' ),
		'psuk_age_gate_yes'          => __( 'I am 18 or over', 'peptide-store-uk' ),
		'psuk_age_gate_no'           => __( 'Leave', 'peptide-store-uk' ),
		'psuk_age_gate_leave_url'    => 'https://www.google.co.uk',
		'psuk_dispatch_line'         => $delivery,
		'psuk_disclaimer'            => $disclaimer,
		'psuk_checkout_consent'      => __( 'I confirm I am 18+, these products are for laboratory research use only, and I agree to the Terms.', 'peptide-store-uk' ),
		'psuk_newsletter_enabled'    => true,
		'psuk_newsletter_heading'    => __( 'Get 10% off your first order.', 'peptide-store-uk' ),
		'psuk_newsletter_shortcode'  => '',
		'psuk_newsletter_action'     => '',
		'psuk_newsletter_field'      => 'email',
		'psuk_newsletter_button'     => __( 'Subscribe', 'peptide-store-uk' ),
		'psuk_newsletter_placeholder' => __( 'Email address', 'peptide-store-uk' ),
		'psuk_color_cobalt'          => '#0047AB',
		'psuk_color_navy'            => '#1A2C5B',
		'psuk_color_sky'             => '#AFDBF5',
		'psuk_color_white'           => '#FFFFFF',
		'psuk_color_light_blue'      => '#F2F8FD',
		'psuk_color_light_blue_2'    => '#EAF4FC',
		'psuk_color_border'          => '#E4ECF5',
		'psuk_color_muted'           => '#4A5A80',
		'psuk_color_footer_text'     => '#C9D6EA',
		'psuk_color_footer_line'     => '#2E4170',
	);
}

/**
 * Read an option, falling back to its default.
 *
 * @param string $id Setting ID.
 * @return mixed
 */
function psuk_get_option( $id ) {
	$defaults = psuk_option_defaults();
	$default  = $defaults[ $id ] ?? '';
	return get_theme_mod( $id, $default );
}

/**
 * Colour setting ID => CSS custom property.
 */
function psuk_colour_map() {
	return array(
		'psuk_color_cobalt'       => '--cobalt',
		'psuk_color_navy'         => '--navy',
		'psuk_color_sky'          => '--sky',
		'psuk_color_white'        => '--white',
		'psuk_color_light_blue'   => '--light-blue',
		'psuk_color_light_blue_2' => '--light-blue-2',
		'psuk_color_border'       => '--border',
		'psuk_color_muted'        => '--muted',
		'psuk_color_footer_text'  => '--footer-text',
		'psuk_color_footer_line'  => '--footer-line',
	);
}

function psuk_sanitize_checkbox( $value ) {
	return (bool) $value;
}

function psuk_sanitize_colour( $value ) {
	$value = sanitize_hex_color( (string) $value );
	return $value ? $value : '';
}

function psuk_customize_register( $wp_customize ) {
	$defaults = psuk_option_defaults();

	$wp_customize->add_panel(
		'psuk_panel',
		array(
			'title'    => __( 'Peptide Store', 'peptide-store-uk' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'psuk_section_header'     => __( 'Header', 'peptide-store-uk' ),
		'psuk_section_footer'     => __( 'Footer', 'peptide-store-uk' ),
		'psuk_section_age_gate'   => __( 'Age gate', 'peptide-store-uk' ),
		'psuk_section_compliance' => __( 'Compliance text', 'peptide-store-uk' ),
		'psuk_section_newsletter' => __( 'Newsletter', 'peptide-store-uk' ),
		'psuk_section_colours'    => __( 'Colours', 'peptide-store-uk' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'psuk_panel',
			)
		);
	}

	// id => array( section, control type, label, sanitize callback ).
	$fields = array(
		'psuk_topbar_text'            => array( 'psuk_section_header', 'text', __( 'Top bar text (empty hides the bar)', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_wordmark'               => array( 'psuk_section_header', 'text', __( 'Wordmark (used when no logo is set)', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_show_search'            => array( 'psuk_section_header', 'checkbox', __( 'Show search icon', 'peptide-store-uk' ), 'psuk_sanitize_checkbox' ),
		'psuk_show_account'           => array( 'psuk_section_header', 'checkbox', __( 'Show account icon', 'peptide-store-uk' ), 'psuk_sanitize_checkbox' ),
		'psuk_footer_brand'           => array( 'psuk_section_footer', 'text', __( 'Footer brand name', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_footer_disclaimer'      => array( 'psuk_section_footer', 'textarea', __( 'Footer disclaimer', 'peptide-store-uk' ), 'sanitize_textarea_field' ),
		'psuk_footer_shop_heading'    => array( 'psuk_section_footer', 'text', __( 'Shop column heading', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_footer_explore_heading' => array( 'psuk_section_footer', 'text', __( 'Explore column heading', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_footer_copyright'       => array( 'psuk_section_footer', 'text', __( 'Copyright line ({year} = current year)', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_age_gate_enabled'       => array( 'psuk_section_age_gate', 'checkbox', __( 'Enable age gate', 'peptide-store-uk' ), 'psuk_sanitize_checkbox' ),
		'psuk_age_gate_title'         => array( 'psuk_section_age_gate', 'text', __( 'Title', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_age_gate_text'          => array( 'psuk_section_age_gate', 'textarea', __( 'Text', 'peptide-store-uk' ), 'sanitize_textarea_field' ),
		'psuk_age_gate_yes'           => array( 'psuk_section_age_gate', 'text', __( 'Confirm button', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_age_gate_no'            => array( 'psuk_section_age_gate', 'text', __( 'Leave button', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_age_gate_leave_url'     => array( 'psuk_section_age_gate', 'url', __( 'Leave URL', 'peptide-store-uk' ), 'esc_url_raw' ),
		'psuk_dispatch_line'          => array( 'psuk_section_compliance', 'text', __( 'Dispatch line (product page)', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_disclaimer'             => array( 'psuk_section_compliance', 'textarea', __( 'Disclaimer (product page, article)', 'peptide-store-uk' ), 'sanitize_textarea_field' ),
		'psuk_checkout_consent'       => array( 'psuk_section_compliance', 'textarea', __( 'Checkout tick box label', 'peptide-store-uk' ), 'sanitize_textarea_field' ),
		'psuk_newsletter_enabled'     => array( 'psuk_section_newsletter', 'checkbox', __( 'Show newsletter band (needs a shortcode or form action)', 'peptide-store-uk' ), 'psuk_sanitize_checkbox' ),
		'psuk_newsletter_heading'     => array( 'psuk_section_newsletter', 'text', __( 'Heading', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_newsletter_shortcode'   => array( 'psuk_section_newsletter', 'text', __( 'Form shortcode (from your email plugin)', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_newsletter_action'      => array( 'psuk_section_newsletter', 'url', __( 'Form action URL (used when no shortcode)', 'peptide-store-uk' ), 'esc_url_raw' ),
		'psuk_newsletter_field'       => array( 'psuk_section_newsletter', 'text', __( 'Email field name', 'peptide-store-uk' ), 'sanitize_key' ),
		'psuk_newsletter_button'      => array( 'psuk_section_newsletter', 'text', __( 'Button text', 'peptide-store-uk' ), 'sanitize_text_field' ),
		'psuk_newsletter_placeholder' => array( 'psuk_section_newsletter', 'text', __( 'Field placeholder', 'peptide-store-uk' ), 'sanitize_text_field' ),
	);

	$colour_labels = array(
		'psuk_color_cobalt'       => __( 'Cobalt (buttons, links)', 'peptide-store-uk' ),
		'psuk_color_navy'         => __( 'Navy (text, dark sections)', 'peptide-store-uk' ),
		'psuk_color_sky'          => __( 'Sky (accents)', 'peptide-store-uk' ),
		'psuk_color_white'        => __( 'White (background)', 'peptide-store-uk' ),
		'psuk_color_light_blue'   => __( 'Light blue', 'peptide-store-uk' ),
		'psuk_color_light_blue_2' => __( 'Light blue 2', 'peptide-store-uk' ),
		'psuk_color_border'       => __( 'Border', 'peptide-store-uk' ),
		'psuk_color_muted'        => __( 'Muted text', 'peptide-store-uk' ),
		'psuk_color_footer_text'  => __( 'Footer text', 'peptide-store-uk' ),
		'psuk_color_footer_line'  => __( 'Footer line', 'peptide-store-uk' ),
	);
	foreach ( $colour_labels as $id => $label ) {
		$fields[ $id ] = array( 'psuk_section_colours', 'color', $label, 'psuk_sanitize_colour' );
	}

	foreach ( $fields as $id => $field ) {
		list( $section, $type, $label, $sanitize ) = $field;

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $id ],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		if ( 'color' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => $label,
						'section' => $section,
					)
				)
			);
		} else {
			$wp_customize->add_control(
				$id,
				array(
					'label'   => $label,
					'section' => $section,
					'type'    => $type,
				)
			);
		}
	}
}
add_action( 'customize_register', 'psuk_customize_register' );
