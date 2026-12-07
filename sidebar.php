<?php
/**
 * Sidebar
 *
 * @package CoinCurrent
 */

if ( ! is_active_sidebar( 'sidebar-main' ) ) {
	return;
}
?>

<aside class="news-sidebar">

	<?php dynamic_sidebar( 'sidebar-main' ); ?>

</aside>
