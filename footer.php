<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="cc-footer">
	<div class="cc-container">
		<div class="cc-footer-grid">
			<div class="cc-footer-brand">
				<a class="cc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<span class="cc-brand-mark" aria-hidden="true">C</span>
					<span class="cc-brand-name">The Coin Gazette</span>
				</a>
				<p><?php esc_html_e( 'Independent digital asset news, market analysis, and blockchain reporting.', 'coincurrent' ); ?></p>
			</div>

			<?php
			$footer_groups = array(
				__( 'Company', 'coincurrent' )   => array( 'about', 'contact', 'careers', 'advertise' ),
				__( 'Resources', 'coincurrent' ) => array( 'markets', 'newsletter', 'api', 'sitemap' ),
				__( 'Legal', 'coincurrent' )     => array( 'privacy', 'terms', 'cookies' ),
			);
			foreach ( $footer_groups as $heading => $slugs ) :
				?>
				<div>
					<h3><?php echo esc_html( $heading ); ?></h3>
					<div class="cc-footer-links">
						<?php foreach ( $slugs as $slug ) : ?>
							<a href="<?php echo esc_url( cc_page_url( $slug ) ); ?>"><?php echo esc_html( ucwords( $slug ) ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<div>
				<h3><?php esc_html_e( 'Social', 'coincurrent' ); ?></h3>
				<div class="cc-footer-links">
					<a href="https://x.com/" rel="noopener noreferrer">X</a>
					<a href="https://telegram.org/" rel="noopener noreferrer">Telegram</a>
					<a href="https://youtube.com/" rel="noopener noreferrer">YouTube</a>
					<a href="https://discord.com/" rel="noopener noreferrer">Discord</a>
				</div>
			</div>
		</div>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'coincurrent' ); ?>">
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false ) ); ?>
			</nav>
		<?php endif; ?>

		<div class="cc-footer-bottom">
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
			<?php esc_html_e( 'Market data is provided for informational purposes only.', 'coincurrent' ); ?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
