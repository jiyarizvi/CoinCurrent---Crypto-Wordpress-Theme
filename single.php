<?php
get_header();
while ( have_posts() ) :
	the_post();
	$categories = get_the_category();
	?>
	<main id="main-content" class="cc-container">
		<article <?php post_class( 'cc-card cc-single' ); ?>>
			<?php if ( $categories ) : ?>
				<a class="cc-eyebrow" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div class="cc-author-meta">
				<?php echo wp_kses_post( get_avatar( get_the_author_meta( 'ID' ), 38 ) ); ?>
				<div class="cc-meta"><?php echo esc_html( get_the_author() ); ?><br>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					· <?php echo esc_html( cc_reading_time() ); ?>
				</div>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="cc-single-featured"><?php the_post_thumbnail( 'cc-hero' ); ?></div>
			<?php endif; ?>
			<div class="cc-single-content"><?php the_content(); ?></div>
			<?php wp_link_pages(); ?>
		</article>
	</main>
	<?php
endwhile;
get_footer();
