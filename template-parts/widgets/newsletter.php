<?php
/**
 * Newsletter Widget
 *
 * @package CoinCurrent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="newsletter-widget">

	<h3 class="newsletter-title">

		<?php esc_html_e(
			'Stay Ahead. Get the Edge.',
			'coincurrent'
		); ?>

	</h3>

	<p class="newsletter-description">

		<?php esc_html_e(
			'Get the latest cryptocurrency news, market intelligence, AI insights, and Web3 analysis delivered directly to your inbox.',
			'coincurrent'
		); ?>

	</p>

	<?php if ( is_active_sidebar( 'newsletter-widget' ) ) : ?>

		<?php dynamic_sidebar( 'newsletter-widget' ); ?>

	<?php else : ?>

		<form
			class="newsletter-form"
			method="post"
			action="#"
		>

			<label
				for="newsletter-email"
				class="screen-reader-text"
			>

				<?php esc_html_e(
					'Email Address',
					'coincurrent'
				); ?>

			</label>

			<input
				id="newsletter-email"
				type="email"
				name="newsletter_email"
				placeholder="<?php esc_attr_e(
					'Enter your email',
					'coincurrent'
				); ?>"
				required
			>

			<button type="submit">

				<?php esc_html_e(
					'Subscribe',
					'coincurrent'
				); ?>

			</button>

		</form>

		<p class="newsletter-disclaimer">

			🔒

			<?php esc_html_e(
				'No spam. Unsubscribe anytime.',
				'coincurrent'
			); ?>

		</p>

	<?php endif; ?>

</section>
