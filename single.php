<?php
/**
 * Editorial article template.
 *
 * @package CoinCurrent
 */
get_header();
while ( have_posts() ) :
	the_post();
	$categories = get_the_category();
	$primary_category = ! empty( $categories ) ? $categories[0] : null;
	$author_id = (int) get_the_author_meta( 'ID' );
	?>
	<main id="main-content" class="cc-container cc-article-shell">
		<nav class="cc-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'coincurrent' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'coincurrent' ); ?></a>
			<span aria-hidden="true">/</span>
			<?php if ( $primary_category ) : ?>
				<a href="<?php echo esc_url( get_category_link( $primary_category->term_id ) ); ?>"><?php echo esc_html( $primary_category->name ); ?></a>
				<span aria-hidden="true">/</span>
			<?php endif; ?>
			<span aria-current="page"><?php echo esc_html( wp_trim_words( get_the_title(), 8, '…' ) ); ?></span>
		</nav>
		<article <?php post_class( 'cc-single cc-editorial-article' ); ?>>
			<header class="cc-article-header">
				<?php if ( $primary_category ) : ?>
					<a class="cc-eyebrow" href="<?php echo esc_url( get_category_link( $primary_category->term_id ) ); ?>"><?php echo esc_html( $primary_category->name ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="cc-article-deck"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				<div class="cc-article-byline">
					<span class="cc-author-avatar"><?php echo wp_kses_post( get_avatar( $author_id, 44 ) ); ?></span>
					<span class="cc-byline-author"><strong><?php echo esc_html( get_the_author() ); ?></strong><span><?php esc_html_e( 'Author', 'coincurrent' ); ?></span></span>
					<span class="cc-byline-divider" aria-hidden="true"></span>
					<span class="cc-byline-dates"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time><?php if ( get_the_modified_time( 'U' ) !== get_the_time( 'U' ) ) : ?><span><?php esc_html_e( 'Updated', 'coincurrent' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_modified_date( 'M j, Y' ) ); ?></time></span><?php endif; ?></span>
					<span class="cc-byline-divider" aria-hidden="true"></span>
					<span class="cc-reading-time"><?php echo esc_html( cc_reading_time() ); ?></span>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="cc-single-featured">
					<?php the_post_thumbnail( 'cc-editorial-wide', array( 'fetchpriority' => 'high' ) ); ?>
					<?php $caption = get_the_post_thumbnail_caption(); if ( $caption ) : ?><figcaption><?php echo esc_html( $caption ); ?></figcaption><?php endif; ?>
				</figure>
			<?php endif; ?>
			<div class="cc-article-layout">
				<div class="cc-article-main">
					<div class="cc-single-content entry-content"><?php the_content(); ?></div>
					<?php wp_link_pages( array( 'before' => '<nav class="cc-page-links">' . esc_html__( 'Pages:', 'coincurrent' ), 'after' => '</nav>' ) ); ?>
					<div class="cc-article-tags"><?php the_tags( '<span>' . esc_html__( 'Topics:', 'coincurrent' ) . '</span> ', ', ' ); ?></div>
					<div class="cc-author-box">
						<?php echo wp_kses_post( get_avatar( $author_id, 64 ) ); ?>
						<div><p class="cc-kicker"><?php esc_html_e( 'About the author', 'coincurrent' ); ?></p><h2><?php echo esc_html( get_the_author() ); ?></h2><p><?php echo esc_html( get_the_author_meta( 'description', $author_id ) ); ?></p></div>
					</div>
				</div>
				<aside class="cc-article-rail" aria-label="<?php esc_attr_e( 'Article tools and newsletter', 'coincurrent' ); ?>">
					<div class="cc-rail-card"><p class="cc-kicker"><?php esc_html_e( 'Stay informed', 'coincurrent' ); ?></p><h2><?php esc_html_e( 'Get the daily briefing', 'coincurrent' ); ?></h2><p><?php esc_html_e( 'A concise selection of digital asset news and analysis.', 'coincurrent' ); ?></p><a href="<?php echo esc_url( get_theme_mod( 'cc_newsletter_url', home_url( '/newsletter/' ) ) ); ?>" class="cc-button"><?php esc_html_e( 'Subscribe', 'coincurrent' ); ?></a></div>
				</aside>
			</div>
		</article>
		<?php
		$related = new WP_Query( array(
			'posts_per_page' => 3,
			'post__not_in' => array( get_the_ID() ),
			'category__in' => $primary_category ? array( $primary_category->term_id ) : array(),
			'ignore_sticky_posts' => true,
		) );
		if ( $related->have_posts() ) :
			?>
			<section class="cc-related-section" aria-labelledby="cc-related-title">
				<div class="cc-section-heading"><h2 id="cc-related-title"><?php esc_html_e( 'Related coverage', 'coincurrent' ); ?></h2></div>
				<div class="cc-article-grid">
					<?php while ( $related->have_posts() ) : $related->the_post(); get_template_part( 'template-parts/cards/content', 'card' ); endwhile; ?>
				</div>
			</section>
			<?php
		endif;
		wp_reset_postdata();
		?>
	</main>
	<?php
endwhile;
get_footer();
