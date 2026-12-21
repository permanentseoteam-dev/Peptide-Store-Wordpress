<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

class PSUK_Widget_Newsletter extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-newsletter';
	}

	public function get_title() {
		return esc_html__( 'PSUK Newsletter', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-mail';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->add_control( 'heading', array(
			'label'       => esc_html__( 'Heading', 'peptide-store-uk' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => 'Get 10% off your first order.',
			'label_block' => true,
		) );
		$this->add_control( 'shortcode', array(
			'label'       => esc_html__( 'Form shortcode', 'peptide-store-uk' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
		) );
		$this->add_control( 'action', array(
			'label'       => esc_html__( 'Form action URL', 'peptide-store-uk' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
		) );
		$this->add_control( 'field', array(
			'label'   => esc_html__( 'Email field name', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'email',
		) );
		$this->add_control( 'button', array(
			'label'   => esc_html__( 'Button text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Subscribe',
		) );
		$this->add_control( 'placeholder', array(
			'label'   => esc_html__( 'Placeholder', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Email address',
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root'    => '{{WRAPPER}} .newsletter-band',
			'heading' => '{{WRAPPER}} .newsletter-band h2, {{WRAPPER}} .newsletter-band h3, {{WRAPPER}} .newsletter-band p',
			'text'    => '{{WRAPPER}} .newsletter-band label, {{WRAPPER}} .newsletter-band input',
			'link'    => '{{WRAPPER}} .newsletter-band a',
			'btn'     => '{{WRAPPER}} .newsletter-band .btn, {{WRAPPER}} .newsletter-band button',
		) );
	}

	protected function render() {
		if ( ! function_exists( 'psuk_render_newsletter' ) ) {
			return;
		}
		$s = $this->get_settings_for_display();
		echo psuk_render_newsletter( array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'heading'     => $s['heading'],
			'shortcode'   => $s['shortcode'],
			'action'      => $s['action'],
			'field'       => $s['field'],
			'button'      => $s['button'],
			'placeholder' => $s['placeholder'],
		) );
	}
}
