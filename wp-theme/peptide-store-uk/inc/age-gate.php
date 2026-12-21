<?php
/**
 * Age gate markup. Behaviour lives in assets/js/theme.js.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

function psuk_print_age_gate() {
	if ( ! psuk_get_option( 'psuk_age_gate_enabled' ) || is_admin() ) {
		return;
	}
	$leave = psuk_get_option( 'psuk_age_gate_leave_url' );
	?>
	<div class="age-gate" role="dialog" aria-modal="true" aria-labelledby="age-title" data-psuk-age-gate data-leave-url="<?php echo esc_url( $leave ); ?>" data-preview="<?php echo is_customize_preview() ? '1' : '0'; ?>" hidden>
		<div class="age-gate__card">
			<h2 id="age-title"><?php echo esc_html( psuk_get_option( 'psuk_age_gate_title' ) ); ?></h2>
			<p><?php echo esc_html( psuk_get_option( 'psuk_age_gate_text' ) ); ?></p>
			<div class="age-gate__actions">
				<button type="button" class="btn btn--primary" data-age-yes><?php echo esc_html( psuk_get_option( 'psuk_age_gate_yes' ) ); ?></button>
				<button type="button" class="btn age-gate__leave" data-age-leave><?php echo esc_html( psuk_get_option( 'psuk_age_gate_no' ) ); ?></button>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'psuk_print_age_gate', 5 );
