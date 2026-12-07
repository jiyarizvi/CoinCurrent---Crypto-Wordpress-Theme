<?php
/**
 * Author Archive
 *
 * @package CoinCurrent
 */

get_header();
?>

<main class="site-main container">

	<header class="archive-header">

		<h1 class="archive-title">

			<?php the_author(); ?>

		</h1>

	</header>

	<div class="latest-news-grid">

		<?php
		while ( have_posts() ) :

			the_post();

			get_template_part(
				'template-parts/cards/news',
				'card'
			);

		endwhile;
		?>

	</div>

	<?php the_posts_pagination(); ?>

</main>

<?php
get_footer();
