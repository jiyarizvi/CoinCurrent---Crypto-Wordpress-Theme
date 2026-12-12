<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="cc-skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'coincurrent' ); ?></a>

<header class="cc-site-header">
	<div class="cc-container cc-header-inner">
		<a class="cc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'The Coin Gazette home', 'coincurrent' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="cc-brand-mark" aria-hidden="true">C</span>
				<span class="cc-brand-name">The Coin Gazette</span>
			<?php endif; ?>
		</a>

		<nav id="cc-primary-nav" class="cc-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'coincurrent' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'cc_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="cc-header-actions">
			<form class="cc-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="cc-search"><?php esc_html_e( 'Search articles', 'coincurrent' ); ?></label>
				<input id="cc-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'coincurrent' ); ?>">
				<button class="cc-icon-button" type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'coincurrent' ); ?>">
					<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
				</button>
			</form>
			<a class="cc-icon-button" href="<?php echo esc_url( wp_login_url() ); ?>" aria-label="<?php esc_attr_e( 'Account login', 'coincurrent' ); ?>">
				<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"></circle><path d="M5 21a7 7 0 0 1 14 0"></path></svg>
			</a>
			<button class="cc-icon-button" type="button" data-cc-theme-toggle aria-label="<?php esc_attr_e( 'Toggle dark mode', 'coincurrent' ); ?>" aria-pressed="false">
				<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.9 13A8.5 8.5 0 0 1 11 3.1 8.5 8.5 0 1 0 20.9 13Z"></path></svg>
			</button>
			<button class="cc-icon-button cc-menu-toggle" type="button" data-cc-menu-toggle aria-controls="cc-primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open navigation menu', 'coincurrent' ); ?>">☰</button>
		</div>
	</div>
</header>

<div class="cc-ticker" aria-label="<?php esc_attr_e( 'Cryptocurrency prices', 'coincurrent' ); ?>">
	<div class="cc-container cc-ticker-inner">
		<span class="cc-ticker-label"><?php esc_html_e( 'Live markets', 'coincurrent' ); ?></span>
		<?php foreach ( array( 'BTC', 'ETH', 'SOL', 'BNB', 'XRP', 'DOGE' ) as $symbol ) : ?>
			<div class="cc-ticker-item" data-market-symbol="<?php echo esc_attr( $symbol ); ?>">
				<strong><?php echo esc_html( $symbol ); ?></strong>
				<span class="cc-price" data-market-price="<?php echo esc_attr( $symbol ); ?>">—</span>
				<span class="cc-change" data-market-change="<?php echo esc_attr( $symbol ); ?>">—</span>
			</div>
		<?php endforeach; ?>
	</div>
</div>
