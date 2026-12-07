<?php
/**
 * News List Card
 *
 * @package CoinCurrent
 */
?>

<article class="news-list-card">

	<a href="<?php the_permalink(); ?>">

		<?php if ( has_post_thumbnail() ) : ?>

			<?php
			the_post_thumbnail(
				'medium',
				array(
					'class' => 'news-list-image',
				)
			);
			?>

		<?php endif; ?>

	</a>

	<div class="news-list-content">

		<?php
		$categories = get_the_category();

		if ( ! empty( $categories ) ) :
			?>

			<div class="eyebrow">

				<?php echo esc_html( $categories[0]->name ); ?>

			</div>

		<?php endif; ?>

		<h2 class="news-list-title">

			<a href="<?php the_permalink(); ?>">

				<?php the_title(); ?>

			</a>

		</h2>

		<div class="news-list-excerpt">

			<?php

			echo esc_html(
				wp_trim_words(
					get_the_excerpt(),
					28
				)
			);

			?>

		</div>

		<div class="news-list-meta">

			<span>

				<?php echo esc_html( get_the_date() ); ?>

			</span>

			<span>

				<?php
				echo wp_kses_post(
					coincurrent_get_reading_time_html()
				);
				?>

			</span>

		</div>

	</div>

</article>
