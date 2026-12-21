<?php
defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

class PSUK_Widget_Blog_Cards extends PSUK_Widget_Base {

	public function get_name() {
		return 'psuk-blog-cards';
	}

	public function get_title() {
		return esc_html__( 'PSUK Blog Cards', 'peptide-store-uk' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'peptide-store-uk' ) ) );
		$this->heading_controls( 'h1', array( 'h1', 'h2' ), 'Guides' );
		$this->add_control( 'intro', array(
			'label'   => esc_html__( 'Intro', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'Clear, practical notes on lab reports, storage and handling.',
		) );
		$this->add_control( 'filter', array(
			'label'        => esc_html__( 'Topic filter', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		$this->add_control( 'topics', array(
			'label'       => esc_html__( 'Topics (empty = all)', 'peptide-store-uk' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'options'     => $this->post_category_options(),
			'label_block' => true,
		) );
		$this->add_control( 'all_label', array(
			'label'   => esc_html__( '"All" label', 'peptide-store-uk' ),
			'type'    => Controls_Manager::TEXT,
			'default' => 'All',
		) );
		$this->add_control( 'count', array(
			'label'   => esc_html__( 'Count', 'peptide-store-uk' ),
			'type'    => Controls_Manager::NUMBER,
			'min'     => 1,
			'max'     => 24,
			'default' => 9,
		) );
		$this->add_control( 'feature', array(
			'label'        => esc_html__( 'Feature first post', 'peptide-store-uk' ),
			'type'         => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default'      => 'yes',
		) );
		$this->end_controls_section();

		$this->add_style_controls( array(
			'root' => '{{WRAPPER}} .blog',
			'text' => '{{WRAPPER}} .blog__intro',
			'link' => '{{WRAPPER}} .blog-card a, {{WRAPPER}} .blog-feature a',
			'btn'  => '{{WRAPPER}} .shop__cat',
		) );
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$tag     = $this->safe_tag( $s['tag'], array( 'h1', 'h2' ), 'h1' );
		$allowed = array();
		$terms   = array();
		$base    = get_permalink() ? get_permalink() : home_url( '/' );
		if ( ! empty( $s['topics'] ) ) {
			$allowed = array_map( 'sanitize_title', (array) $s['topics'] );
		}
		$found = get_terms( array( 'taxonomy' => 'category', 'hide_empty' => true, 'slug' => $allowed ? $allowed : '' ) );
		foreach ( is_array( $found ) ? $found : array() as $t ) {
			$terms[ $t->slug ] = $t->name;
		}
		$active = isset( $_GET['topic'] ) ? sanitize_title( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $active && ! isset( $terms[ $active ] ) ) {
			$active = '';
		}

		$args = array(
			'post_type'           => 'post',
			'posts_per_page'      => max( 1, min( 24, (int) $s['count'] ) ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		if ( '' !== $active ) {
			$args['category_name'] = $active;
		} elseif ( $allowed ) {
			$args['category_name'] = implode( ',', $allowed );
		}
		$posts = get_posts( $args );
		?>
		<section class="blog">
			<div class="container">
				<?php if ( '' !== $s['heading'] ) : ?>
					<<?php echo esc_attr( $tag ); ?> class="blog__title"><?php echo esc_html( $s['heading'] ); ?></<?php echo esc_attr( $tag ); ?>>
				<?php endif; ?>
				<?php if ( '' !== $s['intro'] ) : ?>
					<p class="blog__intro"><?php echo esc_html( $s['intro'] ); ?></p>
				<?php endif; ?>
				<?php if ( 'yes' === $s['filter'] && $terms ) : ?>
					<nav class="shop__cats blog__topics" aria-label="<?php esc_attr_e( 'Filter guides by topic', 'peptide-store-uk' ); ?>">
						<a class="shop__cat" href="<?php echo esc_url( $base ); ?>"<?php echo '' === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $s['all_label'] ); ?></a>
						<?php foreach ( $terms as $slug => $label ) : ?>
							<a class="shop__cat" href="<?php echo esc_url( add_query_arg( 'topic', $slug, $base ) ); ?>"<?php echo $slug === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
				<?php
				if ( function_exists( 'psuk_render_post_card' ) ) {
					$rest = $posts;
					if ( 'yes' === $s['feature'] && $rest ) {
						echo psuk_render_post_card( array_shift( $rest ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					if ( $rest ) {
						echo '<div class="blog-grid">';
						foreach ( $rest as $p ) {
							echo psuk_render_post_card( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						echo '</div>';
					}
				}
				?>
			</div>
		</section>
		<?php
	}
}
