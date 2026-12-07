<?php
/**
 * Market Card
 *
 * @package CoinCurrent
 */
?>

<section class="price-widget">

	<h3 class="widget-title">

		Top Cryptocurrencies

	</h3>

	<?php

	if ( shortcode_exists( 'vunelix_ticker' ) ) {

		echo do_shortcode(
			'[vunelix_ticker symbols="BTC,ETH,SOL,XRP,BNB,DOGE"]'
		);

	}

	?>

</section>
