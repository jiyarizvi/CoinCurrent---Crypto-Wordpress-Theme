<?php
/**
 * 404 Template
 *
 * @package CoinCurrent
 */

get_header();
?>

<main class="site-main content-width">

	<section class="error-404">

		<h1>404</h1>

		<h2>

			<?php
			esc_html_e(
				'Page Not Found',
				'coincurrent'
			);
			?>

		</h2>

		<p>

			<?php
			esc_html_e(
				'The page you are looking for does not exist.',
				'coincurrent'
			);
			?>

		</p>

		<?php get_search_form(); ?>

	</section>

</main>

<?php
get_footer();
