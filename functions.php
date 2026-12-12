<?php
/**
 * CoinCurrent theme functions.
 *
 * @package CoinCurrent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cc_theme_setup() {

	load_theme_textdomain(
		'coincurrent',
		get_template_directory() . '/languages'
	);

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_image_size( 'cc-hero', 1400, 850, true );
	add_image_size( 'cc-card', 720, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'coincurrent' ),
			'footer'  => __( 'Footer Navigation', 'coincurrent' ),
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Homepage Sidebar', 'coincurrent' ),
			'id'            => 'homepage-sidebar',
			'before_widget' => '<section class="cc-card cc-widget-card %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2>',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Newsletter Widget', 'coincurrent' ),
			'id'            => 'newsletter-widget',
			'before_widget' => '',
			'after_widget'  => '',
			'before_title'  => '',
			'after_title'   => '',
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {

		register_sidebar(
			array(
				/* translators: %d footer column number */
				'name' => sprintf(
					__( 'Footer Column %d', 'coincurrent' ),
					$i
				),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section class="cc-footer-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3>',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'after_setup_theme', 'cc_theme_setup' );

require_once get_template_directory() . '/inc/editorial.php';

/**
 * Enqueue assets.
 */
function cc_enqueue_assets() {

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'coincurrent-style',
		get_stylesheet_uri(),
		array(),
		$version
	);

	wp_enqueue_script(
		'coincurrent-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$version,
		true
	);

	wp_localize_script(
		'coincurrent-theme',
		'coinCurrent',
		array(
			'marketsUrl' => esc_url_raw(
				rest_url( 'coincurrent/v1/markets' )
			),
			'fngUrl'     => esc_url_raw(
				rest_url( 'coincurrent/v1/fear-greed' )
			),
		)
	);

	$primary = sanitize_hex_color(
		get_theme_mod(
			'cc_primary_color',
			'#2563EB'
		)
	);

	$accent = sanitize_hex_color(
		get_theme_mod(
			'cc_accent_color',
			'#10BCD4'
		)
	);

	if ( $primary || $accent ) {

		$inline = '';

		if ( $primary ) {
			$inline .= ':root{--cc-primary:' . $primary . ';}';
		}

		if ( $accent ) {
			$inline .= ':root{--cc-accent:' . $accent . ';}';
		}

		wp_add_inline_style(
			'coincurrent-style',
			$inline
		);
	}
}
add_action(
	'wp_enqueue_scripts',
	'cc_enqueue_assets'
);

/**
 * Customizer.
 */
function cc_register_customizer( $wp_customize ) {

	$blogname = $wp_customize->get_setting( 'blogname' );

	if ( $blogname ) {
		$blogname->transport = 'postMessage';
	}

	$blogdescription = $wp_customize->get_setting(
		'blogdescription'
	);

	if ( $blogdescription ) {
		$blogdescription->transport = 'postMessage';
	}

	$wp_customize->add_section(
		'cc_theme_options',
		array(
			'title'    => __(
				'CoinCurrent Theme Options',
				'coincurrent'
			),
			'priority' => 30,
		)
	);

	$colors = array(
		'cc_primary_color' => array(
			__(
				'Primary Color',
				'coincurrent'
			),
			'#2563EB',
		),
		'cc_accent_color' => array(
			__(
				'Accent Color',
				'coincurrent'
			),
			'#10BCD4',
		),
	);

	foreach ( $colors as $setting => $details ) {

		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $details[1],
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting,
				array(
					'label'   => $details[0],
					'section' => 'cc_theme_options',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'cc_newsletter_url',
		array(
			'default'           => home_url( '/newsletter/' ),
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		'cc_newsletter_url',
		array(
			'label'       => __(
				'Newsletter signup URL',
				'coincurrent'
			),
			'description' => __(
				'Link to your newsletter signup page.',
				'coincurrent'
			),
			'section'     => 'cc_theme_options',
			'type'        => 'url',
		)
	);
}
add_action(
	'customize_register',
	'cc_register_customizer'
);

/**
 * Customizer preview script.
 */
add_action(
	'customize_preview_init',
	function () {

		wp_enqueue_script(
			'coincurrent-customizer-preview',
			get_template_directory_uri() . '/assets/js/customizer-preview.js',
			array( 'customize-preview' ),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
);

/**
 * Reading time.
 */
function cc_reading_time( $post_id = 0 ) {

	$post_id = $post_id ? $post_id : get_the_ID();

	$content = get_post_field(
		'post_content',
		$post_id
	);

	$words = str_word_count(
		wp_strip_all_tags(
			strip_shortcodes( $content )
		)
	);

	$minutes = max(
		1,
		(int) ceil( $words / 220 )
	);

	return sprintf(
		_n(
			'%s min read',
			'%s min read',
			$minutes,
			'coincurrent'
		),
		number_format_i18n( $minutes )
	);
}

/**
 * Menu fallback.
 */
function cc_primary_menu_fallback() {

	$items = array(
		__( 'News', 'coincurrent' )     => home_url( '/#latest-news' ),
		__( 'Markets', 'coincurrent' )  => home_url( '/#market-updates' ),
		__( 'Analysis', 'coincurrent' ) => get_search_link( 'analysis' ),
		__( 'Guides', 'coincurrent' )   => get_search_link( 'guides' ),
		__( 'DeFi', 'coincurrent' )     => get_search_link( 'DeFi' ),
		__( 'NFTs', 'coincurrent' )     => get_search_link( 'NFTs' ),
		__( 'Web3', 'coincurrent' )     => get_search_link( 'Web3' ),
		__( 'AI', 'coincurrent' )       => get_search_link( 'AI crypto' ),
	);

	echo '<ul class="menu">';

	foreach ( $items as $label => $url ) {

		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}

	echo '</ul>';
}

/**
 * Helper.
 */
function cc_page_url( $slug ) {

	$page = get_page_by_path( $slug );

	return $page
		? get_permalink( $page )
		: home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * REST routes.
 */
function cc_register_market_routes() {

	register_rest_route(
		'coincurrent/v1',
		'/markets',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'cc_rest_markets',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'coincurrent/v1',
		'/fear-greed',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'cc_rest_fear_greed',
			'permission_callback' => '__return_true',
		)
	);
}
add_action(
	'rest_api_init',
	'cc_register_market_routes'
);

/**
 * Market data endpoint.
 *
 * @return WP_REST_Response|WP_Error
 */
function cc_rest_markets() {

	$cached = get_transient( 'cc_market_data' );

	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$url = 'https://api.coingecko.com/api/v3/simple/price?ids=bitcoin,ethereum,solana,binancecoin,ripple,dogecoin&vs_currencies=usd&include_24hr_change=true';

	$response = wp_safe_remote_get(
		$url,
		array(
			'timeout' => 8,
			'headers' => array(
				'Accept' => 'application/json',
			),
		)
	);

	if (
		is_wp_error( $response ) ||
		200 !== wp_remote_retrieve_response_code( $response )
	) {
		return new WP_Error(
			'cc_market_unavailable',
			__( 'Market data is temporarily unavailable.', 'coincurrent' ),
			array(
				'status' => 503,
			)
		);
	}

	$data = json_decode(
		wp_remote_retrieve_body( $response ),
		true
	);

	$map = array(
		'BTC'  => 'bitcoin',
		'ETH'  => 'ethereum',
		'SOL'  => 'solana',
		'BNB'  => 'binancecoin',
		'XRP'  => 'ripple',
		'DOGE' => 'dogecoin',
	);

	$result = array();

	foreach ( $map as $symbol => $coin_id ) {

		if ( isset( $data[ $coin_id ]['usd'] ) ) {

			$result[ $symbol ] = array(
				'price'  => (float) $data[ $coin_id ]['usd'],
				'change' => isset(
					$data[ $coin_id ]['usd_24h_change']
				)
					? (float) $data[ $coin_id ]['usd_24h_change']
					: 0,
			);
		}
	}

	if ( empty( $result ) ) {

		return new WP_Error(
			'cc_market_invalid',
			__( 'Market data is temporarily unavailable.', 'coincurrent' ),
			array(
				'status' => 503,
			)
		);
	}

	set_transient(
		'cc_market_data',
		$result,
		MINUTE_IN_SECONDS
	);

	return rest_ensure_response( $result );
}

/**
 * Fear & Greed endpoint.
 *
 * @return WP_REST_Response|WP_Error
 */
function cc_rest_fear_greed() {

	$cached = get_transient(
		'cc_fear_greed_data'
	);

	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$response = wp_safe_remote_get(
		'https://api.alternative.me/fng/?limit=1',
		array(
			'timeout' => 8,
			'headers' => array(
				'Accept' => 'application/json',
			),
		)
	);

	if (
		is_wp_error( $response ) ||
		200 !== wp_remote_retrieve_response_code( $response )
	) {

		return new WP_Error(
			'cc_fng_unavailable',
			__(
				'Sentiment data is temporarily unavailable.',
				'coincurrent'
			),
			array(
				'status' => 503,
			)
		);
	}

	$data = json_decode(
		wp_remote_retrieve_body( $response ),
		true
	);

	if (
		empty( $data['data'][0]['value'] ) ||
		! is_numeric(
			$data['data'][0]['value']
		)
	) {

		return new WP_Error(
			'cc_fng_invalid',
			__(
				'Sentiment data is temporarily unavailable.',
				'coincurrent'
			),
			array(
				'status' => 503,
			)
		);
	}

	$result = array(
		'value' => min(
			100,
			max(
				0,
				(int) $data['data'][0]['value']
			)
		),
		'label' => sanitize_text_field(
			$data['data'][0]['value_classification'] ?? ''
		),
	);

	set_transient(
		'cc_fear_greed_data',
		$result,
		15 * MINUTE_IN_SECONDS
	);

	return rest_ensure_response( $result );
}
