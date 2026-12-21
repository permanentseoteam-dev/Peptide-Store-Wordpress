<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PSUK_Widget_Category_Cards extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-category-cards';
	}

	public function get_title() {
		return esc_html__( 'PSUK Category Cards', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h2', array( 'h2', 'h3' ), 'Shop by category' );

		$r = new Repeater();
		$r->add_control( 'name', array(
			'label'   => esc_html__( 'Name', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Single peptides',
		) );
		$r->add_control( 'link_text', array(
			'label'   => esc_html__( 'Link text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Browse →',
		) );
		$r->add_control( 'url', array(
			'label'   => esc_html__( 'URL', 'peptide-store-uk' ),
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => '' ),
		) );
		$r->add_control( 'variant', array(
			'label'   => esc_html__( 'Variant', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'single',
			'options' => array(
				'single'   => esc_html__( 'Single', 'peptide-store-uk' ),
				'blend'    => esc_html__( 'Blend', 'peptide-store-uk' ),
				'supplies' => esc_html__( 'Supplies', 'peptide-store-uk' ),
			),
		) );
		$r->add_control( 'bg', array(
			'label'     => esc_html__( 'Background colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};' ),
		) );
		$r->add_control( 'color', array(
			'label'     => esc_html__( 'Text colour', 'peptide-store-uk' ),
			'type'      => Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} {{CURRENT_ITEM}}' => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'items', array(
			'label'       => esc_html__( 'Cards', 'peptide-store-uk' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => array(
				array( 'name' => 'Single peptides', 'variant' => 'single', 'link_text' => 'Browse →', 'url' => array( 'url' => '/product-category/single-peptides/' ) ),
				array( 'name' => 'Peptide blends', 'variant' => 'blend', 'link_text' => 'Browse →', 'url' => array( 'url' => '/product-category/peptide-blends/' ) ),
				array( 'name' => 'Lab supplies', 'variant' => 'supplies', 'link_text' => 'Browse →', 'url' => array( 'url' => '/product-category/lab-supplies/' ) ),
			),
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .home-section',
			'text' => '{{WRAPPER}} .cat-card',
			'link' => '{{WRAPPER}} .cat-card span:last-child',
			'btn'  => '{{WRAPPER}} .cat-card',
		) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$tag   = $this->safe_tag( $s['tag'], array( 'h2', 'h3' ), 'h2' );
		$delay = array( 0, 60, 100 );
		?>
		<section class="home-section home-section--tight-top">
			<div class="container">
				<?php $this->render_head( $tag, (string) $s['heading'], '', array(), 'x' ); ?>
				<div class="cat-grid">
					<?php
					foreach ( (array) $s['items'] as $i => $item ) {
						$variant = in_array( $item['variant'], array( 'single', 'blend', 'supplies' ), true ) ? $item['variant'] : 'single';
						$key     = 'cat-' . $i;
						$d       = $delay[ $i ] ?? 100;
						printf(
							'<a class="cat-card cat-card--%1$s elementor-repeater-item-%2$s" data-reveal style="--delay:%3$dms" %4$s><span class="cat-card__name">%5$s</span><span>%6$s</span></a>',
							esc_attr( $variant ),
							esc_attr( $item['_id'] ),
							(int) $d,
							$this->link_attrs( $key, $item['url'], $this->shop_url() ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							esc_html( $item['name'] ),
							esc_html( $item['link_text'] )
						);
					}
					?>
				</div>
			</div>
		</section>
		<?php
	}
}
