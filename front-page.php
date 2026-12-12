<?php
get_header();
$used_ids = array();
?>
<main id="main-content" class="cc-container">

	<section class="cc-section" aria-label="<?php esc_attr_e( 'Featured news and market dashboard', 'coincurrent' ); ?>">
		<div class="cc-dashboard">
			<?php
			$hero_query = new WP_Query(
				array(
					'posts_per_page'      => 1,
					'ignore_sticky_posts' => true,
				)
			);

			if ( $hero_query->have_posts() ) :
				while ( $hero_query->have_posts() ) :
					$hero_query->the_post();
					$used_ids[] = get_the_ID();
					$categories = get_the_category();
					?>
					<article class="cc-card cc-hero-card">
						<a class="cc-hero-image" href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'cc-hero' ); ?>
							<?php endif; ?>
						</a>
						<div class="cc-hero-content">
							<?php if ( $categories ) : ?>
								<a class="cc-eyebrow" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>">
									<?php echo esc_html( $categories[0]->name ); ?>
								</a>
							<?php endif; ?>
							<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
							<div class="cc-hero-bottom">
								<div class="cc-author-meta">
									<?php echo wp_kses_post( get_avatar( get_the_author_meta( 'ID' ), 38 ) ); ?>
									<div class="cc-meta">
										<strong><?php echo esc_html( get_the_author() ); ?></strong><br>
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
										· <?php echo esc_html( cc_reading_time() ); ?>
									</div>
								</div>
								<a class="cc-button" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read full story', 'coincurrent' ); ?> →</a>
							</div>
						</div>
					</article>
					<?php
				endwhile;
			else :
				?>
				<div class="cc-card cc-empty-state"><?php esc_html_e( 'Publish a post to feature it here.', 'coincurrent' ); ?></div>
				<?php
			endif;
			wp_reset_postdata();
			?>

			<aside class="cc-dashboard-aside" aria-label="<?php esc_attr_e( 'Market intelligence widgets', 'coincurrent' ); ?>">
				<section class="cc-card cc-widget-card">
					<h2><?php esc_html_e( 'Top Cryptocurrency Prices', 'coincurrent' ); ?></h2>
					<div class="cc-price-list">
						<?php
						$coins = array(
							'BTC'  => 'Bitcoin',
							'ETH'  => 'Ethereum',
							'SOL'  => 'Solana',
							'BNB'  => 'BNB',
							'XRP'  => 'XRP',
							'DOGE' => 'Dogecoin',
						);
						foreach ( $coins as $symbol => $name ) :
							?>
							<div class="cc-price-row" data-market-symbol="<?php echo esc_attr( $symbol ); ?>">
								<div class="cc-coin-name"><span class="cc-coin-symbol"><?php echo esc_html( $symbol ); ?></span><?php echo esc_html( $name ); ?></div>
								<div class="cc-price-data">
									<strong class="cc-price" data-market-price="<?php echo esc_attr( $symbol ); ?>">—</strong><br>
									<span class="cc-change" data-market-change="<?php echo esc_attr( $symbol ); ?>">—</span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</section>

				<section class="cc-card cc-widget-card cc-newsletter-card">
					<h2><?php esc_html_e( 'Stay ahead of the market', 'coincurrent' ); ?></h2>
					<p><?php esc_html_e( 'Get essential crypto news and analysis in your inbox.', 'coincurrent' ); ?></p>
					<?php if ( get_theme_mod( 'cc_mailerlite_form_id', '' ) ) : ?>
						<?php echo cc_mailerlite_embed(); ?>
					<?php else : ?>
						<a class="cc-button" href="<?php echo esc_url( get_theme_mod( 'cc_newsletter_url', home_url( '/newsletter/' ) ) ); ?>"><?php esc_html_e( 'Join the newsletter', 'coincurrent' ); ?> →</a>
					<?php endif; ?>
				</section>

				<section class="cc-card cc-widget-card">
					<h2><?php esc_html_e( 'Fear & Greed Index', 'coincurrent' ); ?></h2>
					<div class="cc-fng-value" data-fng-value>—</div>
					<p class="cc-muted" data-fng-label><?php esc_html_e( 'Loading sentiment…', 'coincurrent' ); ?></p>
					<div class="cc-meter" role="meter" aria-label="<?php esc_attr_e( 'Market sentiment', 'coincurrent' ); ?>" aria-valuemin="0" aria-valuemax="100">
						<span data-fng-meter></span>
					</div>
					<p class="cc-meta"><?php esc_html_e( 'Alternative.me · Updated daily', 'coincurrent' ); ?></p>
				</section>

				<?php if ( is_active_sidebar( 'homepage-sidebar' ) ) : ?>
					<?php dynamic_sidebar( 'homepage-sidebar' ); ?>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<section id="latest-news" class="cc-section">
		<div class="cc-section-heading">
			<div><h2><?php esc_html_e( 'Latest News', 'coincurrent' ); ?></h2><p><?php esc_html_e( 'The stories moving digital assets today.', 'coincurrent' ); ?></p></div>
			<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'All news →', 'coincurrent' ); ?></a>
		</div>
		<div class="cc-article-grid">
			<?php
			$latest_query = new WP_Query(
				array(
					'posts_per_page'      => 6,
					'post__not_in'        => $used_ids,
					'ignore_sticky_posts' => true,
				)
			);
			if ( $latest_query->have_posts() ) :
				while ( $latest_query->have_posts() ) :
					$latest_query->the_post();
					$used_ids[] = get_the_ID();
					get_template_part( 'template-parts/cards/content', 'card' );
				endwhile;
			else :
				echo '<p class="cc-empty-state">' . esc_html__( 'More news will appear here as articles are published.', 'coincurrent' ) . '</p>';
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>

	<section class="cc-section" aria-labelledby="cc-trending-title">
		<div class="cc-section-heading"><div><h2 id="cc-trending-title"><?php esc_html_e( 'Trending Topics', 'coincurrent' ); ?></h2><p><?php esc_html_e( 'Explore the conversations shaping crypto.', 'coincurrent' ); ?></p></div></div>
		<div class="cc-topic-list">
			<?php foreach ( array( 'Bitcoin', 'Ethereum', 'Solana', 'DeFi', 'NFTs', 'Web3', 'AI & Crypto', 'Regulation' ) as $topic ) : ?>
				<a class="cc-topic-pill" href="<?php echo esc_url( get_search_link( $topic ) ); ?>"><?php echo esc_html( $topic ); ?></a>
			<?php endforeach; ?>
		</div>
	</section>

	<section id="market-updates" class="cc-section">
		<div class="cc-section-heading">
			<div><h2><?php esc_html_e( 'Market Updates', 'coincurrent' ); ?></h2><p><?php esc_html_e( 'Analysis and developments from across the digital asset economy.', 'coincurrent' ); ?></p></div>
		</div>
		<div class="cc-market-feed">
			<?php
			$feed_query = new WP_Query(
				array(
					'posts_per_page'      => 6,
					'post__not_in'        => $used_ids,
					'ignore_sticky_posts' => true,
				)
			);
			if ( $feed_query->have_posts() ) :
				while ( $feed_query->have_posts() ) :
					$feed_query->the_post();
					$used_ids[] = get_the_ID();
					get_template_part( 'template-parts/cards/content', 'market-row' );
				endwhile;
			else :
				echo '<p class="cc-empty-state">' . esc_html__( 'Market updates will appear here as articles are published.', 'coincurrent' ) . '</p>';
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>

	<section class="cc-section">
		<div class="cc-section-heading"><div><h2><?php esc_html_e( 'More from CoinCurrent', 'coincurrent' ); ?></h2><p><?php esc_html_e( 'Deeper perspectives, explainers, and editorial coverage.', 'coincurrent' ); ?></p></div></div>
		<div class="cc-article-grid">
			<?php
			$more_query = new WP_Query(
				array(
					'posts_per_page'      => 3,
					'post__not_in'        => $used_ids,
					'ignore_sticky_posts' => true,
				)
			);
			if ( $more_query->have_posts() ) :
				while ( $more_query->have_posts() ) :
					$more_query->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
			else :
				echo '<p class="cc-empty-state">' . esc_html__( 'Publish more articles to fill this section.', 'coincurrent' ) . '</p>';
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
