<?php
/**
 * Shared base for Peptide Store widgets.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

abstract class PSUK_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'peptide-store' );
	}

	/** Build a render-attribute string (href etc.) for a URL control value. */
	protected function link_attrs( string $key, $setting, string $fallback = '' ): string {
		$setting = is_array( $setting ) ? $setting : array();
		if ( empty( $setting['url'] ) ) {
			$setting['url'] = $fallback;
		}
		if ( '' === $setting['url'] ) {
			return '';
		}
		$this->add_link_attributes( $key, $setting );
		return $this->get_render_attribute_string( $key );
	}

	protected function safe_tag( $tag, array $allowed, string $default ): string {
		return in_array( $tag, $allowed, true ) ? $tag : $default;
	}

	protected function shop_url(): string {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			return wc_get_page_permalink( 'shop' );
		}
		return home_url( '/' );
	}

	/** Product categories, slug => name. */
	protected function category_options(): array {
		$out = array( '' => esc_html__( 'None', 'peptide-store-uk' ) );
		if ( taxonomy_exists( 'product_cat' ) ) {
			$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
			if ( is_array( $terms ) ) {
				foreach ( $terms as $t ) {
					$out[ $t->slug ] = $t->name;
				}
			}
		}
		return $out;
	}

	/** Post categories, slug => name. */
	protected function post_category_options(): array {
		$out   = array();
		$terms = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
		if ( is_array( $terms ) ) {
			foreach ( $terms as $t ) {
				$out[ $t->slug ] = $t->name;
			}
		}
		return $out;
	}

	/** Heading plus optional link row (.home-head). */
	protected function render_head( string $tag, string $heading, string $link_text, $link, string $key ): void {
		if ( '' === $heading && '' === $link_text ) {
			return;
		}
		echo '<div class="home-head" data-reveal>';
		if ( '' !== $heading ) {
			printf( '<%1$s>%2$s</%1$s>', esc_attr( $tag ), esc_html( $heading ) );
		}
		if ( '' !== $link_text ) {
			printf( '<a %s>%s</a>', $this->link_attrs( $key, $link ), esc_html( $link_text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}

	/**
	 * Standard style controls.
	 *
	 * @param array $sel Selector overrides. Keys: root, heading, text, link, btn.
	 */
	protected function add_style_controls( array $sel = array() ): void {
		$sel   = wp_parse_args( $sel, array(
			'root'    => '{{WRAPPER}} section',
			'heading' => '{{WRAPPER}} h1, {{WRAPPER}} h2, {{WRAPPER}} h3',
			'text'    => '{{WRAPPER}} p',
			'link'    => '{{WRAPPER}} .home-head a, {{WRAPPER}} .quality-band a:not(.btn)',
			'btn'     => '{{WRAPPER}} .btn',
		) );
		$hover = implode( ', ', array_map( static fn( $s ) => trim( $s ) . ':hover', explode( ',', $sel['btn'] ) ) );

		$this->start_controls_section( 'psuk_style', array(
			'label' => esc_html__( 'Style', 'peptide-store-uk' ),
			'tab'   => Controls_Manager::TAB_STYLE,
		) );
		$this->add_control( 'st_bg', array(
			'label'     => esc_html__( 'Section background', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['root'] => 'background-color: {{VALUE}};' ),
		) );
		$this->add_responsive_control( 'st_pad', array(
			'label'              => esc_html__( 'Padding top / bottom', 'peptide-store-uk' ),
			'type'               => Controls_Manager::DIMENSIONS,
			'size_units'         => array( 'px', 'em', 'rem' ),
			'allowed_dimensions' => array( 'top', 'bottom' ),
			'selectors'          => array( $sel['root'] => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};' ),
		) );
		$this->add_control( 'st_heading_color', array(
			'label'     => esc_html__( 'Heading colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['heading'] => 'color: {{VALUE}};' ),
		) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'     => 'st_heading_typo',
			'label'    => esc_html__( 'Heading typography', 'peptide-store-uk' ),
			'selector' => $sel['heading'],
		) );
		$this->add_control( 'st_text_color', array(
			'label'     => esc_html__( 'Text colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['text'] => 'color: {{VALUE}};' ),
		) );
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'     => 'st_text_typo',
			'label'    => esc_html__( 'Text typography', 'peptide-store-uk' ),
			'selector' => $sel['text'],
		) );
		$this->add_control( 'st_link_color', array(
			'label'     => esc_html__( 'Link colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['link'] => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'st_btn_color', array(
			'label'     => esc_html__( 'Button text colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['btn'] => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'st_btn_bg', array(
			'label'     => esc_html__( 'Button background', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $sel['btn'] => 'background-color: {{VALUE}};' ),
		) );
		$this->add_control( 'st_btn_bg_hover', array(
			'label'     => esc_html__( 'Button hover background', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( $hover => 'background-color: {{VALUE}};' ),
		) );
		$this->add_responsive_control( 'st_radius', array(
			'label'      => esc_html__( 'Button radius', 'peptide-store-uk' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
			'selectors'  => array( $sel['btn'] => 'border-radius: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();
	}

	/** Heading text + tag controls. */
	protected function heading_controls( string $default_tag, array $tags = array( 'h1', 'h2', 'h3' ), string $text = '' ): void {
		$this->add_control( 'heading', array(
			'label'       => esc_html__( 'Heading', 'peptide-store-uk' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => $text,
			'label_block' => true,
		) );
		$this->add_control( 'tag', array(
			'label'   => esc_html__( 'Heading tag', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => $default_tag,
			'options' => array_combine( $tags, $tags ),
		) );
	}

	/** Link text + URL controls named {prefix}_text and {prefix}_url. */
	protected function link_controls( string $prefix, string $text_default = '' ): void {
		$this->add_control( $prefix . '_text', array(
			'label'   => esc_html__( 'Link text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => $text_default,
		) );
		$this->add_control( $prefix . '_url', array(
			'label'   => esc_html__( 'Link URL (empty = shop)', 'peptide-store-uk' ),
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => '' ),
		) );
	}
}
