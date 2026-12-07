<?php
/**
 * Topic Pill
 *
 * @package CoinCurrent
 */

$topic = $args['topic'] ?? '';
$url   = $args['url'] ?? '#';
?>

<a
	href="<?php echo esc_url( $url ); ?>"
	class="topic-pill"
>

	<?php echo esc_html( $topic ); ?>

</a>
