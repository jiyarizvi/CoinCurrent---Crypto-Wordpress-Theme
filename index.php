<?php get_header(); ?>
<main id="main-content" class="cc-container cc-section">
	<header class="cc-section-heading">
		<div>
			<h1><?php echo is_search() ? esc_html__( 'Search results', 'coincurrent' ) : esc_html( get_the_archive_title() ?: __( 'Latest News', 'coincurrent' ) ); ?></h1>
			<?php the_archive_description( '<div class="cc-muted">', '</div>' ); ?>
		</div>
	</header>

	<div class="cc-article-grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', 'card' ); ?>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="cc-empty-state"><?php esc_html_e( 'No articles found.', 'coincurrent' ); ?></p>
		<?php endif; ?>
	</div>

	<div class="cc-section"><?php the_posts_pagination(); ?></div>
</main>
<?php get_footer(); ?>
