<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PSUK_Widget_Accordion extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-accordion';
	}

	public function get_title() {
		return esc_html__( 'PSUK Accordion', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h2', array( 'h2', 'h3' ), 'FAQs' );
		$this->add_control( 'variant', array(
			'label'   => esc_html__( 'Variant', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'faq',
			'options' => array(
				'faq'   => esc_html__( 'FAQ', 'peptide-store-uk' ),
				'terms' => esc_html__( 'Lab terms', 'peptide-store-uk' ),
			),
		) );
		$r = new Repeater();
		$r->add_control( 'question', array(
			'label'       => esc_html__( 'Question', 'peptide-store-uk' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
		) );
		$r->add_control( 'answer', array(
			'label' => esc_html__( 'Answer', 'peptide-store-uk' ),
			'type'  => Controls_Manager::WYSIWYG,
		) );
		$this->add_control( 'items', array(
			'label'       => esc_html__( 'Items', 'peptide-store-uk' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ question }}}',
			'default'     => array(
				array( 'question' => 'Are these for human use?', 'answer' => '<p>No. Research use only.</p>' ),
				array( 'question' => 'Where is my lab report?', 'answer' => '<p>On the product page.</p>' ),
			),
		) );
		$this->add_control( 'first_open', array(
			'label'        => esc_html__( 'First item open', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .home-section',
			'text' => '{{WRAPPER}} .accordion__content, {{WRAPPER}} .accordion__content p',
			'link' => '{{WRAPPER}} .accordion__content a',
			'btn'  => '{{WRAPPER}} .accordion',
		) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$tag   = $this->safe_tag( $s['tag'], array( 'h2', 'h3' ), 'h2' );
		$class = 'terms' === $s['variant'] ? 'home-section blog-terms' : 'home-section home-section--faq';
		?>
		<section class="<?php echo esc_attr( $class ); ?>">
			<div class="container">
				<?php $this->render_head( $tag, (string) $s['heading'], '', array(), 'x' ); ?>
				<div class="accordion-list" data-reveal>
					<?php
					foreach ( (array) $s['items'] as $i => $item ) {
						$open = ( 0 === $i && 'yes' === $s['first_open'] );
						$html = wp_kses_post( $item['answer'] );
						if ( function_exists( 'psuk_render_accordion_item' ) ) {
							echo psuk_render_accordion_item( (string) $item['question'], $html, $open ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						} else {
							printf(
								'<details class="accordion"%s><summary class="accordion__summary"><span>%s</span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content">%s</div></details>',
								$open ? ' open' : '',
								esc_html( $item['question'] ),
								$html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							);
						}
					}
					?>
				</div>
			</div>
		</section>
		<?php
	}
}
