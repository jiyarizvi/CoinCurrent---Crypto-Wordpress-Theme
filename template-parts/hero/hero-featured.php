<?php
/**
 * Hero Featured Story
 *
 * @package CoinCurrent
 */

$hero_query = new WP_Query(
	array(
		'posts_per_page' => 1,
	)
);

if ( $hero_query->have_posts() ) :

	while ( $hero_query->have_posts() ) :

		$hero_query->the_post();
		?>

		<article class="hero-card">

			<?php the_post_thumbnail( 'full' ); ?>

			<div class="hero-overlay">

				<div class="eyebrow">

					FEATURED

				</div>

				<h1 class="hero-title">

					<a href="<?php the_permalink(); ?>">

						<?php the_title(); ?>

					</a>

				</h1>

				<p class="hero-excerpt">

					<?php echo esc_html( get_the_excerpt() ); ?>

				</p>

				<div class="entry-meta">

					<?php echo esc_html( get_the_date() ); ?>

				</div>

			</div>

		</article>

		<?php
	endwhile;

	wp_reset_postdata();

endif;
