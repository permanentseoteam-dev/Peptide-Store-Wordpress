<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

class PSUK_Widget_Hero extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-hero';
	}

	public function get_title() {
		return esc_html__( 'PSUK Hero', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h1', array( 'h1', 'h2' ), 'Research peptides, lab tested.' );
		$this->add_control( 'text', array(
			'label'   => esc_html__( 'Text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'A lab report with every vial.',
		) );
		$this->add_control( 'button_text', array(
			'label'   => esc_html__( 'Button text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Shop peptides →',
		) );
		$this->add_control( 'button_url', array(
			'label'   => esc_html__( 'Button link (empty = shop)', 'peptide-store-uk' ),
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => '' ),
		) );
		$this->add_control( 'image_source', array(
			'label'   => esc_html__( 'Panel image', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'best_seller',
			'options' => array(
				'best_seller' => esc_html__( 'Best seller photo', 'peptide-store-uk' ),
				'custom'      => esc_html__( 'Custom image', 'peptide-store-uk' ),
				'none'        => esc_html__( 'None', 'peptide-store-uk' ),
			),
		) );
		$this->add_control( 'image', array(
			'label'     => esc_html__( 'Custom image', 'peptide-store-uk' ),
			'type'      => Controls_Manager::MEDIA,
			'condition' => array( 'image_source' => 'custom' ),
		) );
		$this->add_control( 'float', array(
			'label'        => esc_html__( 'Floating motion', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .home-hero',
			'link' => '{{WRAPPER}} .home-hero a:not(.btn)',
			'btn'  => '{{WRAPPER}} .home-hero .btn',
		) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$tag   = $this->safe_tag( $s['tag'], array( 'h1', 'h2' ), 'h1' );
		$class = ( 'yes' === $s['float'] ) ? 'home-hero__img float' : 'home-hero__img';
		$img   = '';

		if ( 'custom' === $s['image_source'] && ! empty( $s['image']['id'] ) ) {
			$img = wp_get_attachment_image( (int) $s['image']['id'], 'large', false, array( 'class' => $class ) );
		} elseif ( 'custom' === $s['image_source'] && ! empty( $s['image']['url'] ) ) {
			$img = '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $s['image']['url'] ) . '" alt="">';
		} elseif ( 'best_seller' === $s['image_source'] && function_exists( 'psuk_get_products' ) ) {
			$top = psuk_get_products( array( 'source' => 'best_sellers', 'count' => 1 ) );
			if ( ! empty( $top[0] ) && $top[0]->get_image_id() ) {
				$img = wp_get_attachment_image( $top[0]->get_image_id(), 'large', false, array(
					'class' => $class,
					'alt'   => $top[0]->get_name(),
				) );
			}
		}
		?>
		<section class="home-hero">
			<div class="container home-hero__grid">
				<div class="home-hero__text">
					<?php if ( '' !== $s['heading'] ) : ?>
						<<?php echo esc_attr( $tag ); ?> class="fade-up"><?php echo esc_html( $s['heading'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>
					<?php if ( '' !== $s['text'] ) : ?>
						<p class="fade-up" style="--delay: 120ms"><?php echo esc_html( $s['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $s['button_text'] ) : ?>
						<a class="btn btn--primary fade-up" style="--delay: 240ms" <?php echo $this->link_attrs( 'btn', $s['button_url'], $this->shop_url() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $s['button_text'] ); ?></a>
					<?php endif; ?>
				</div>
				<div class="home-hero__panel"><?php echo wp_kses_post( $img ); ?></div>
			</div>
		</section>
		<?php
	}
}
