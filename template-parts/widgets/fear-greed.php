<?php
/**
 * Fear & Greed Widget
 *
 * @package CoinCurrent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="widget widget-fear-greed">

	<h3 class="widget-title">

		<?php esc_html_e( 'Fear & Greed Index', 'coincurrent' ); ?>

	</h3>

	<?php if ( shortcode_exists( 'vunelix_fear_greed' ) ) : ?>

		<div class="fear-greed-widget">

			<?php
			echo do_shortcode(
				'[vunelix_fear_greed]'
			);
			?>

		</div>

	<?php else : ?>

		<p>

			<?php
			esc_html_e(
				'Fear & Greed widget is unavailable.',
				'coincurrent'
			);
			?>

		</p>

	<?php endif; ?>

</section>
