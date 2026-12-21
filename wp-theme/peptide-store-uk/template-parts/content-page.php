<?php
/**
 * Page body: wide layout for cart, checkout and account, info layout otherwise.
 *
 * @package peptide-store-uk
 */

defined( 'ABSPATH' ) || exit;

$psuk_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
?>
<section class="info-page">
	<div class="container">
		<?php if ( $psuk_wide ) : ?>
			<h1 class="shop__title"><?php the_title(); ?></h1>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php else : ?>
			<div class="info-page__inner">
				<h1><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</div>
		<?php endif; ?>
	</div>
</section>
