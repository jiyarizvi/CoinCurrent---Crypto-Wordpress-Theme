<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$categories = get_the_category();
?>
<article <?php post_class( 'cc-card cc-article-card' ); ?>>
	<a class="cc-article-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'cc-card' ); ?>
		<?php endif; ?>
	</a>
	<div class="cc-article-body">
		<?php if ( $categories ) : ?>
			<a class="cc-eyebrow" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
		<?php endif; ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<div class="cc-article-footer">
			<span class="cc-meta"><?php echo wp_kses_post( get_avatar( get_the_author_meta( 'ID' ), 28 ) ); ?> <?php echo esc_html( get_the_author() ); ?></span>
			<span class="cc-meta"><?php echo esc_html( get_the_date( 'M j' ) ); ?> · <?php echo esc_html( cc_reading_time() ); ?></span>
		</div>
	</div>
</article>
