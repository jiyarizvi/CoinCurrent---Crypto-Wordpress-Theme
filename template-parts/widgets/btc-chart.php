<?php
/**
 * BTC Chart Widget
 *
 * @package CoinCurrent
 */
?>

<section class="widget">

	<h3 class="widget-title">
 
		Bitcoin Chart

	</h3>

	<?php

	if ( shortcode_exists( 'vunelix_advanced_chart' ) ) {

		echo do_shortcode(
			'[vunelix_advanced_chart symbol="BINANCE:BTCUSDT"]'
		);

	}

	?>

</section>
