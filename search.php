<?php
/**
 * Search Template
 *
 * @package CoinCurrent
 */

get_header();
?>

<main class="site-main container">

	<header class="archive-header">

		<h1 class="archive-title">

			<?php
			printf(
				esc_html__(
					'Search Results for: %s',
					'coincurrent'
				),
				get_search_query()
			);
			?>

		</h1>

	</header>

	<div class="latest-news-grid">

		<?php

		if ( have_posts() ) :

			while ( have_posts() ) :

				the_post();

				get_template_part(
					'template-parts/cards/news',
					'card'
				);

			endwhile;

		else :

			get_template_part(
				'template-parts/content/content',
				'none'
			);

		endif;

		?>

	</div>

</main>

<?php
get_footer();
