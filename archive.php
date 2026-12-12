<?php
/**
 * Archive Template
 *
 * @package CoinCurrent
 */

get_header();
?>

<main class="site-main container">

	<header class="archive-header">

		<h1 class="archive-title">
			<?php the_archive_title(); ?>
		</h1>

		<?php the_archive_description(); ?>

	</header>

	<div class="latest-news-grid">

		<?php
		if ( have_posts() ) :

			while ( have_posts() ) :

				the_post();

				get_template_part(
					'template-parts/cards/content',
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

	<?php the_posts_pagination(); ?>

</main>

<?php
get_footer();
