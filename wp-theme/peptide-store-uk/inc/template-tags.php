<?php
/**
 * Shared render helpers. Functions return escaped HTML strings.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icon (trusted constants).
 */
function psuk_icon( $name ) {
	$paths = array(
		'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20c.8-3.6 3.8-5.5 7.5-5.5s6.7 1.9 7.5 5.5"/>',
		'bag'    => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V7a3 3 0 0 1 6 0v1"/>',
		'menu'   => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'  => '<path d="M6 6l12 12M18 6L6 18"/>',
		'arrow'  => '<path d="M7 17L17 7M8 7h9v9"/>',
		'plus'   => '<path d="M12 5v14M5 12h14"/>',
		'tick'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Build an attribute string from a key => value array.
 */
function psuk_attr_string( array $attrs ) {
	$out = '';
	foreach ( $attrs as $key => $value ) {
		$key = preg_replace( '/[^a-zA-Z0-9_:-]/', '', (string) $key );
		if ( '' === $key ) {
			continue;
		}
		$out .= ' ' . $key . '="' . esc_attr( (string) $value ) . '"';
	}
	return $out;
}

function psuk_render_empty_slot( array $attrs = array() ) {
	return '<div class="product-card product-card--empty" aria-hidden="true"' . psuk_attr_string( $attrs ) . '></div>';
}

function psuk_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'shop' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/shop/' );
}

function psuk_guides_url() {
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		return get_permalink( $posts_page );
	}
	$guides = get_page_by_path( 'guides' );
	if ( $guides ) {
		return get_permalink( $guides );
	}
	return home_url( '/guides/' );
}

/**
 * Excerpt for cards and article headers.
 */
function psuk_get_intro( $post, $words = 28 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( has_excerpt( $post ) ) {
		return wp_strip_all_tags( get_the_excerpt( $post ) );
	}
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), $words );
}

/**
 * Blog card or feature (markup from js/articles.js).
 */
function psuk_render_post_card( $post, $feature = false ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$block = $feature ? 'blog-feature' : 'blog-card';
	$thumb = get_the_post_thumbnail(
		$post,
		'large',
		$feature ? array( 'alt' => '' ) : array(
			'alt'     => '',
			'loading' => 'lazy',
		)
	);
	$intro = psuk_get_intro( $post );
	$date  = get_the_date( 'Y-m-d', $post );
	$human = get_the_date( 'j F Y', $post );

	$html  = '<article class="' . esc_attr( $block ) . '">';
	$html .= '<div class="' . esc_attr( $block ) . '__media" aria-hidden="true">' . $thumb . '</div>';
	$html .= '<div class="' . esc_attr( $block ) . '__body">';
	$html .= '<h2 class="' . esc_attr( $block ) . '__title"><a class="blog-card__link" href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h2>';
	if ( $intro ) {
		$html .= '<p class="blog-card__intro">' . esc_html( $intro ) . '</p>';
	}
	if ( $human ) {
		$html .= '<p class="blog-card__meta"><time datetime="' . esc_attr( $date ) . '">' . esc_html( $human ) . '</time></p>';
	}
	$html .= '<span class="blog-card__more" aria-hidden="true">' . esc_html__( 'Read guide →', 'peptide-store-uk' ) . '</span>';
	$html .= '</div></article>';
	return $html;
}

function psuk_render_guide_row( $title, $url ) {
	return '<a class="guide-row" href="' . esc_url( $url ) . '"><span>' . esc_html( $title ) . '</span>' . psuk_icon( 'arrow' ) . '</a>';
}

function psuk_render_accordion_item( $summary, $html, $open = false ) {
	return '<details class="accordion"' . ( $open ? ' open' : '' ) . '><summary class="accordion__summary"><span>' . esc_html( $summary ) . '</span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content">' . wp_kses_post( $html ) . '</div></details>';
}

/**
 * Newsletter band. Returns '' without a shortcode or form action.
 *
 * @param array $args heading, shortcode, action, field, button, placeholder.
 */
function psuk_render_newsletter( array $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'heading'     => psuk_get_option( 'psuk_newsletter_heading' ),
			'shortcode'   => psuk_get_option( 'psuk_newsletter_shortcode' ),
			'action'      => psuk_get_option( 'psuk_newsletter_action' ),
			'field'       => psuk_get_option( 'psuk_newsletter_field' ),
			'button'      => psuk_get_option( 'psuk_newsletter_button' ),
			'placeholder' => psuk_get_option( 'psuk_newsletter_placeholder' ),
		)
	);
	if ( '' === trim( (string) $args['shortcode'] ) && '' === trim( (string) $args['action'] ) ) {
		return '';
	}
	$uid   = wp_unique_id( 'newsletter-' );
	$field = $args['field'] ? $args['field'] : 'email';

	$html  = '<section class="newsletter-band" aria-labelledby="' . esc_attr( $uid ) . '-title"><div class="container">';
	$html .= '<h2 id="' . esc_attr( $uid ) . '-title">' . esc_html( $args['heading'] ) . '</h2>';
	if ( '' !== trim( (string) $args['shortcode'] ) ) {
		$html .= do_shortcode( $args['shortcode'] );
	} else {
		$html .= '<form class="newsletter" method="post" action="' . esc_url( $args['action'] ) . '">';
		$html .= '<label class="visually-hidden" for="' . esc_attr( $uid ) . '-email">' . esc_html( $args['placeholder'] ) . '</label>';
		$html .= '<input id="' . esc_attr( $uid ) . '-email" type="email" name="' . esc_attr( $field ) . '" placeholder="' . esc_attr( $args['placeholder'] ) . '" required autocomplete="email">';
		$html .= '<button type="submit" class="newsletter__btn">' . esc_html( $args['button'] ) . '</button></form>';
	}
	$html .= '</div></section>';
	return $html;
}

function psuk_is_elementor_page( $id = 0 ) {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$id = $id ? (int) $id : (int) get_the_ID();
	if ( ! $id || empty( \Elementor\Plugin::$instance->documents ) ) {
		return false;
	}
	$doc = \Elementor\Plugin::$instance->documents->get( $id );
	return $doc && $doc->is_built_with_elementor();
}

/**
 * Nav walker: bare <a> elements, no <ul>/<li>.
 */
class PSUK_Link_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {} // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
	public function end_lvl( &$output, $depth = 0, $args = null ) {} // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
	public function end_el( &$output, $item, $depth = 0, $args = null ) {} // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		$classes = (array) $item->classes;
		$current = array_intersect( $classes, array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current-menu-parent' ) );
		$title   = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<a href="' . esc_url( $item->url ) . '"' . ( $current ? ' class="is-current" aria-current="page"' : '' ) . '>' . esc_html( $title ) . '</a>';
	}
}

/**
 * Fallback main nav: Home / Shop / Guides.
 */
function psuk_render_fallback_nav() {
	$shop_url   = psuk_shop_url();
	$guides_url = psuk_guides_url();
	$is_shop    = function_exists( 'is_woocommerce' ) && is_woocommerce();
	$is_guides  = is_home() || is_singular( 'post' ) || is_category() || is_tag();

	$items = array(
		array( __( 'Home', 'peptide-store-uk' ), home_url( '/' ), is_front_page() ),
		array( __( 'Shop', 'peptide-store-uk' ), $shop_url, $is_shop ),
		array( __( 'Guides', 'peptide-store-uk' ), $guides_url, $is_guides ),
	);
	foreach ( $items as $item ) {
		echo '<a href="' . esc_url( $item[1] ) . '"' . ( $item[2] ? ' class="is-current" aria-current="page"' : '' ) . '>' . esc_html( $item[0] ) . '</a>';
	}
}

/**
 * Footer column: a menu location, or fallback links.
 *
 * @param string $location footer-shop or footer-explore.
 */
function psuk_render_footer_links( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'footer-links',
				'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$links = array();
	if ( 'footer-shop' === $location ) {
		$terms = taxonomy_exists( 'product_cat' ) ? get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => 0,
				'exclude'    => (int) get_option( 'default_product_cat' ),
			)
		) : array();
		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$url = get_term_link( $term );
				if ( ! is_wp_error( $url ) ) {
					$links[] = array( $term->name, $url );
				}
			}
		}
		if ( ! $links ) {
			$links[] = array( __( 'Shop all', 'peptide-store-uk' ), psuk_shop_url() );
		}
	} else {
		$links = array(
			array( __( 'Home', 'peptide-store-uk' ), home_url( '/' ) ),
			array( __( 'Shop all', 'peptide-store-uk' ), psuk_shop_url() ),
			array( __( 'Guides', 'peptide-store-uk' ), psuk_guides_url() ),
		);
	}

	echo '<ul class="footer-links">';
	foreach ( $links as $link ) {
		echo '<li><a href="' . esc_url( $link[1] ) . '">' . esc_html( $link[0] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Add ids to H2s and build a table of contents.
 *
 * @param string $html Filtered post content.
 * @return array{html:string,toc:array<int,array{id:string,heading:string}>}
 */
function psuk_prepare_article( $html ) {
	$toc  = array();
	$used = array();

	$html = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#is',
		static function ( $m ) use ( &$toc, &$used ) {
			$text = trim( wp_strip_all_tags( $m[2] ) );
			if ( '' === $text ) {
				return $m[0];
			}
			if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $m[1], $idm ) ) {
				$id = $idm[2];
			} else {
				$base = sanitize_title( $text );
				$base = $base ? $base : 'section';
				$id   = $base;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n++;
				}
				$m[1] .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$toc[]       = array(
				'id'      => $id,
				'heading' => $text,
			);
			return '<h2' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$html
	);

	return array(
		'html' => (string) $html,
		'toc'  => $toc,
	);
}
