<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PSUK_Widget_Guide_List extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-guide-list';
	}

	public function get_title() {
		return esc_html__( 'PSUK Guide List', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-bullet-list';
	}

	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h2', array( 'h2', 'h3' ), 'Guides' );
		$this->link_controls( 'link', 'All guides →' );
		$this->add_control( 'source', array(
			'label'   => esc_html__( 'Source', 'peptide-store-uk' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'latest',
			'options' => array(
				'latest'   => esc_html__( 'Latest posts', 'peptide-store-uk' ),
				'category' => esc_html__( 'Post category', 'peptide-store-uk' ),
				'manual'   => esc_html__( 'Manual', 'peptide-store-uk' ),
			),
		) );
		$this->add_control( 'category', array(
			'label'     => esc_html__( 'Category', 'peptide-store-uk' ),
			'type'      => Controls_Manager::SELECT,
			'options'   => $this->post_category_options(),
			'condition' => array( 'source' => 'category' ),
		) );
		$this->add_control( 'count', array(
			'label'     => esc_html__( 'Count', 'peptide-store-uk' ),
			'type'      => Controls_Manager::NUMBER,
			'min'       => 1,
			'max'       => 20,
			'default'   => 5,
			'condition' => array( 'source!' => 'manual' ),
		) );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => esc_html__( 'Title', 'peptide-store-uk' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'url', array( 'label' => esc_html__( 'URL', 'peptide-store-uk' ), 'type' => Controls_Manager::URL ) );
		$this->add_control( 'rows', array(
			'label'       => esc_html__( 'Guides', 'peptide-store-uk' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ title }}}',
			'condition'   => array( 'source' => 'manual' ),
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .home-section',
			'text' => '{{WRAPPER}} .guide-row',
			'link' => '{{WRAPPER}} .home-head a',
			'btn'  => '{{WRAPPER}} .guide-row',
		) );
	}

	private function row( string $title, string $url ): string {
		if ( function_exists( 'psuk_render_guide_row' ) ) {
			return psuk_render_guide_row( $title, $url );
		}
		return '<a class="guide-row" href="' . esc_url( $url ) . '"><span>' . esc_html( $title ) . '</span></a>';
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$tag  = $this->safe_tag( $s['tag'], array( 'h2', 'h3' ), 'h2' );
		$rows = array();

		if ( 'manual' === $s['source'] ) {
			foreach ( (array) $s['rows'] as $row ) {
				if ( ! empty( $row['title'] ) ) {
					$rows[] = $this->row( $row['title'], (string) ( $row['url']['url'] ?? '' ) );
				}
			}
		} else {
			$args = array(
				'post_type'           => 'post',
				'posts_per_page'      => max( 1, min( 20, (int) $s['count'] ) ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			);
			if ( 'category' === $s['source'] && ! empty( $s['category'] ) ) {
				$args['category_name'] = sanitize_title( $s['category'] );
			}
			foreach ( get_posts( $args ) as $post ) {
				$rows[] = $this->row( get_the_title( $post ), get_permalink( $post ) );
			}
		}
		?>
		<section class="home-section">
			<div class="container">
				<?php $this->render_head( $tag, (string) $s['heading'], (string) $s['link_text'], $s['link_url'], 'head-link' ); ?>
				<div class="guide-list" data-reveal>
					<?php echo implode( '', $rows ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by renderers ?>
				</div>
			</div>
		</section>
		<?php
	}
}
