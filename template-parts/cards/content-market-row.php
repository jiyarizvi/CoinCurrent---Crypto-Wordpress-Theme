<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$categories = get_the_category();
?>
<article <?php post_class( 'cc-card cc-market-row' ); ?>>
	<a class="cc-market-row-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'cc-card' ); ?>
		<?php endif; ?>
	</a>
	<div>
		<?php if ( $categories ) : ?>
			<a class="cc-eyebrow" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
		<?php endif; ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
		<span class="cc-meta"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?> · <?php echo esc_html( cc_reading_time() ); ?></span>
	</div>
</article>
