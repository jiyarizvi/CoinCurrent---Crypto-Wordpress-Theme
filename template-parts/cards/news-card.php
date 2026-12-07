<?php
/**
 * News Card
 *
 * @package CoinCurrent
 */
?>

<article <?php post_class( 'news-card' ); ?>>

	<a href="<?php the_permalink(); ?>">

		<?php if ( has_post_thumbnail() ) : ?>

			<?php
			the_post_thumbnail(
				'large',
				array(
					'class' => 'news-card-image',
				)
			);
			?>

		<?php endif; ?>

	</a>

	<div class="news-card-content">

		<?php
		$categories = get_the_category();

		if ( ! empty( $categories ) ) :
			?>

			<div class="eyebrow">

				<?php echo esc_html( $categories[0]->name ); ?>

			</div>

		<?php endif; ?>

		<h3 class="news-card-title">

			<a href="<?php the_permalink(); ?>">

				<?php the_title(); ?>

			</a>

		</h3>

		<p class="news-card-excerpt">

			<?php
			echo esc_html(
				wp_trim_words(
					get_the_excerpt(),
					20
				)
			);
			?>

		</p>

		<div class="entry-meta">

			<?php echo esc_html( get_the_date() ); ?>

		</div>

	</div>

</article>
