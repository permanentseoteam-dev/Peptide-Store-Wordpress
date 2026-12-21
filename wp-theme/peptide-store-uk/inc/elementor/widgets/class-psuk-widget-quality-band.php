<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

class PSUK_Widget_Quality_Band extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-quality-band';
	}

	public function get_title() {
		return esc_html__( 'PSUK Quality Band', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h2', array( 'h2', 'h3' ), 'Tested before it ships.' );
		$this->add_control( 'text', array(
			'label'   => esc_html__( 'Text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'Find your lab report using the batch number on your vial.',
		) );
		$this->link_controls( 'link', 'View lab reports' );
		$this->add_control( 'field_label', array(
			'label'   => esc_html__( 'Field label', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Batch number',
		) );
		$this->add_control( 'button_text', array(
			'label'   => esc_html__( 'Button text', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'Find report',
		) );
		$this->add_control( 'miss_text', array(
			'label'   => esc_html__( 'Not found message', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'No report found for that batch.',
		) );
		$this->add_control( 'show_report', array(
			'label'        => esc_html__( 'Show report card', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		$this->add_control( 'report_title', array(
			'label'     => esc_html__( 'Report title', 'peptide-store-uk' ),
			'type'      => Controls_Manager::TEXT,
			'default'   => 'Lab report',
			'condition' => array( 'show_report' => 'yes' ),
		) );
		$this->add_control( 'report_source', array(
			'label'     => esc_html__( 'Report product', 'peptide-store-uk' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'best_seller',
			'options'   => array(
				'best_seller' => esc_html__( 'Best seller', 'peptide-store-uk' ),
				'id'          => esc_html__( 'Product ID', 'peptide-store-uk' ),
			),
			'condition' => array( 'show_report' => 'yes' ),
		) );
		$this->add_control( 'report_id', array(
			'label'     => esc_html__( 'Product ID', 'peptide-store-uk' ),
			'type'      => Controls_Manager::NUMBER,
			'condition' => array( 'show_report' => 'yes', 'report_source' => 'id' ),
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root'    => '{{WRAPPER}} .quality-band',
			'text'    => '{{WRAPPER}} .quality-band p',
			'link'    => '{{WRAPPER}} .quality-band a:not(.btn)',
			'btn'     => '{{WRAPPER}} .quality-band .btn',
		) );
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$tag  = $this->safe_tag( $s['tag'], array( 'h2', 'h3' ), 'h2' );
		$name = '';
		$lab  = array();

		if ( 'yes' === $s['show_report'] && function_exists( 'psuk_get_lab_data' ) && function_exists( 'wc_get_product' ) ) {
			$product = null;
			if ( 'id' === $s['report_source'] && ! empty( $s['report_id'] ) ) {
				$product = wc_get_product( (int) $s['report_id'] );
			} elseif ( function_exists( 'psuk_get_products' ) ) {
				$top     = psuk_get_products( array( 'source' => 'best_sellers', 'count' => 1 ) );
				$product = $top[0] ?? null;
			}
			if ( $product ) {
				$name = $product->get_name();
				$lab  = (array) psuk_get_lab_data( $product->get_id() );
			}
		}
		$purity = (string) ( $lab['purity'] ?? '' );
		$batch  = (string) ( $lab['batch'] ?? '' );
		$hide   = ( '' === $purity && '' === $batch );
		$miss   = isset( $_GET['psuk_batch_miss'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		?>
		<section class="quality-band" id="psuk-batch">
			<div class="container quality-band__grid">
				<div>
					<?php if ( '' !== $s['heading'] ) : ?>
						<<?php echo esc_attr( $tag ); ?>><?php echo esc_html( $s['heading'] ); ?></<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>
					<?php if ( '' !== $s['text'] ) : ?>
						<p><?php echo esc_html( $s['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $s['link_text'] ) : ?>
						<a <?php echo $this->link_attrs( 'ql', $s['link_url'], $this->shop_url() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $s['link_text'] ); ?></a>
					<?php endif; ?>
					<form class="batch-lookup" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label for="psuk-batch-input-<?php echo esc_attr( $this->get_id() ); ?>"><?php echo esc_html( $s['field_label'] ); ?></label>
						<div class="batch-lookup__row">
							<input id="psuk-batch-input-<?php echo esc_attr( $this->get_id() ); ?>" name="psuk_batch" autocomplete="off" spellcheck="false" required>
							<button type="submit" class="btn btn--sky"><?php echo esc_html( $s['button_text'] ); ?></button>
						</div>
						<p class="batch-lookup__msg" role="status"><?php echo $miss ? esc_html( $s['miss_text'] ) : ''; ?></p>
					</form>
				</div>
				<?php if ( 'yes' === $s['show_report'] ) : ?>
					<div class="report-card" data-reveal<?php echo $hide ? ' hidden' : ''; ?>>
						<h3><?php echo esc_html( $s['report_title'] ); ?></h3>
						<dl class="report-card__rows">
							<div><dt><?php esc_html_e( 'Product', 'peptide-store-uk' ); ?></dt><dd><?php echo esc_html( $name ); ?></dd></div>
							<div><dt><?php esc_html_e( 'Purity', 'peptide-store-uk' ); ?></dt><dd><?php echo esc_html( $purity ); ?></dd></div>
							<div><dt><?php esc_html_e( 'Batch', 'peptide-store-uk' ); ?></dt><dd><?php echo esc_html( $batch ); ?></dd></div>
						</dl>
						<svg class="report-card__chart" viewBox="0 0 400 90" preserveAspectRatio="none" fill="none" stroke="var(--cobalt)" stroke-width="1.5" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M0 80 H70 Q76 80 80 74 Q84 80 90 80 H150 L160 76 L166 80 H200 L208 8 L216 80 H250 Q256 80 260 70 Q264 80 270 80 H400" vector-effect="non-scaling-stroke"/>
						</svg>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
