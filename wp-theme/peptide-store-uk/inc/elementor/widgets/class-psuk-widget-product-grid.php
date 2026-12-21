<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

class PSUK_Widget_Product_Grid extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-product-grid';
	}

	public function get_title() {
		return esc_html__( 'PSUK Product Grid', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-products';
	}

	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h2', array( 'h2', 'h3' ), 'Best sellers' );
		$this->link_controls( 'link', 'View all →' );
		$this->add_control( 'source', array(
			'label'   => esc_html__( 'Source', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'best_sellers',
			'options' => array(
				'best_sellers' => esc_html__( 'Best sellers', 'peptide-store-uk' ),
				'featured'     => esc_html__( 'Featured', 'peptide-store-uk' ),
				'category'     => esc_html__( 'Category', 'peptide-store-uk' ),
				'latest'       => esc_html__( 'Latest', 'peptide-store-uk' ),
			),
		) );
		$this->add_control( 'category', array(
			'label'     => esc_html__( 'Category', 'peptide-store-uk' ),
			'type'      => Controls_Manager::SELECT,
			'options'   => $this->category_options(),
			'default'   => '',
			'condition' => array( 'source' => 'category' ),
		) );
		$this->add_control( 'count', array(
			'label'   => esc_html__( 'Count', 'peptide-store-uk' ),
			'type'    => Controls_Manager::NUMBER,
			'min'     => 1,
			'max'     => 12,
			'default' => 4,
		) );
		$this->add_control( 'columns', array(
			'label'   => esc_html__( 'Columns', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => '4',
			'options' => array( '2' => '2', '3' => '3', '4' => '4' ),
		) );
		$this->add_control( 'fill', array(
			'label'        => esc_html__( 'Fill empty slots', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		$this->add_control( 'tight', array(
			'label'        => esc_html__( 'Tight top spacing', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => '',
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .home-section',
			'link' => '{{WRAPPER}} .home-head a',
			'btn'  => '{{WRAPPER}} .product-card__add',
		) );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$tag   = $this->safe_tag( $s['tag'], array( 'h2', 'h3' ), 'h2' );
		$count = max( 1, min( 12, (int) $s['count'] ) );
		$cols  = in_array( $s['columns'], array( '2', '3', '4' ), true ) ? $s['columns'] : '4';
		$src   = in_array( $s['source'], array( 'best_sellers', 'featured', 'category', 'latest' ), true ) ? $s['source'] : 'best_sellers';
		$items = array();

		if ( function_exists( 'psuk_get_products' ) && function_exists( 'psuk_render_product_card' ) ) {
			$products = psuk_get_products( array(
				'source'   => $src,
				'count'    => $count,
				'category' => (string) $s['category'],
			) );
			$delays = array( 0, 50, 90, 120 );
			foreach ( (array) $products as $i => $p ) {
				$d       = $delays[ $i ] ?? 120;
				$items[] = psuk_render_product_card( $p, array( 'data-reveal' => '', 'style' => '--delay:' . $d . 'ms' ) );
			}
		}
		if ( 'yes' === $s['fill'] ) {
			while ( count( $items ) < $count ) {
				$items[] = function_exists( 'psuk_render_empty_slot' ) ? psuk_render_empty_slot() : '<div class="product-card product-card--empty" aria-hidden="true"></div>';
			}
		}
		$section = 'home-section' . ( 'yes' === $s['tight'] ? ' home-section--tight-top' : '' );
		?>
		<section class="<?php echo esc_attr( $section ); ?>">
			<div class="container">
				<?php $this->render_head( $tag, (string) $s['heading'], (string) $s['link_text'], $s['link_url'], 'head-link' ); ?>
				<div class="home-grid-4 psuk-cols-<?php echo esc_attr( $cols ); ?>">
					<?php echo implode( '', $items ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by renderers ?>
				</div>
			</div>
		</section>
		<?php
	}
}
