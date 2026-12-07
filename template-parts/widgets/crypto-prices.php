<?php
/**
 * Crypto Prices Widget
 *
 * @package CoinCurrent
 */
?>

<section class="price-widget">

	<h3 class="widget-title">

		Prices

	</h3>

	<?php

	if ( shortcode_exists( 'vunelix_ticker' ) ) {

		echo do_shortcode(
			'[vunelix_ticker symbols="BTC,ETH,SOL,XRP"]'
		);

	}

	?>

</section>
