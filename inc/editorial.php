<?php
/**
 * Editorial components, MailerLite integration, and structured data.
 *
 * @package CoinCurrent
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** MailerLite embedded form. Store only the public form ID; never an API token. */
function cc_mailerlite_embed() {
	$form_id = sanitize_text_field( get_theme_mod( 'cc_mailerlite_form_id', '' ) );
	if ( ! $form_id ) {
		return '<div class="cc-mailerlite-notice">' . esc_html__( 'Newsletter signup is being configured.', 'coincurrent' ) . '</div>';
	}
	wp_enqueue_script( 'cc-mailerlite-universal', 'https://assets.mailerlite.com/js/universal.js', array(), null, true );
	return '<div class="ml-embedded" data-form="' . esc_attr( $form_id ) . '"></div>';
}
add_shortcode( 'cc_mailerlite_form', 'cc_mailerlite_embed' );

/** Add a MailerLite form ID setting to the theme customizer. */
function cc_mailerlite_customizer( $wp_customize ) {
	$wp_customize->add_setting( 'cc_mailerlite_form_id', array(
		'default' => '', 'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'cc_mailerlite_form_id', array(
		'label' => __( 'MailerLite embedded form ID', 'coincurrent' ),
		'description' => __( 'Paste the public form ID from your MailerLite embedded form. Do not enter an API key.', 'coincurrent' ),
		'section' => 'cc_theme_options', 'type' => 'text',
	) );
}
add_action( 'customize_register', 'cc_mailerlite_customizer', 20 );

/** Server-rendered newsletter block. */
function cc_render_newsletter_block( $attributes = array(), $content = '' ) {
	$title = isset( $attributes['title'] ) ? sanitize_text_field( $attributes['title'] ) : __( 'The Coin Gazette briefing', 'coincurrent' );
	$description = isset( $attributes['description'] ) ? sanitize_text_field( $attributes['description'] ) : __( 'Get essential crypto news, market analysis, and policy updates in your inbox.', 'coincurrent' );
	return '<section class="cc-newsletter-panel"><div class="cc-newsletter-copy"><p class="cc-kicker">' . esc_html__( 'The Coin Gazette newsletter', 'coincurrent' ) . '</p><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $description ) . '</p></div><div class="cc-newsletter-form">' . cc_mailerlite_embed() . '</div></section>';
}

/** Editorial callout block for explainers and reporting notes. */
function cc_render_editorial_callout( $attributes = array(), $content = '' ) {
	$label = isset( $attributes['label'] ) ? sanitize_text_field( $attributes['label'] ) : __( 'Key context', 'coincurrent' );
	return '<aside class="cc-editorial-callout"><p class="cc-kicker">' . esc_html( $label ) . '</p><div>' . wp_kses_post( $content ) . '</div></aside>';
}

/** Register reusable blocks. */
function cc_register_editorial_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) { return; }
	register_block_type( 'coincurrent/newsletter', array(
		'api_version' => 2,
		'attributes' => array(
			'title' => array( 'type' => 'string', 'default' => __( 'The Coin Gazette briefing', 'coincurrent' ) ),
			'description' => array( 'type' => 'string', 'default' => __( 'Get essential crypto news and analysis in your inbox.', 'coincurrent' ) ),
		),
		'render_callback' => 'cc_render_newsletter_block',
	) );
	register_block_type( 'coincurrent/editorial-callout', array(
		'api_version' => 2,
		'attributes' => array( 'label' => array( 'type' => 'string', 'default' => __( 'Key context', 'coincurrent' ) ) ),
		'render_callback' => 'cc_render_editorial_callout',
	) );
}
add_action( 'init', 'cc_register_editorial_blocks' );

/** Shortcode-friendly editorial components. */
add_shortcode( 'cc_newsletter', 'cc_render_newsletter_block' );

/** Fallback Article / NewsArticle schema; defer to SEO plugins when active. */
function cc_output_article_schema() {
	if ( ! is_singular( 'post' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) { return; }
	$post_id = get_queried_object_id();
	$author_id = (int) get_post_field( 'post_author', $post_id );
	$image = get_the_post_thumbnail_url( $post_id, 'full' );
	$description = get_post_meta( $post_id, '_yoast_wpseo_metadesc', true );
	if ( ! $description ) { $description = get_the_excerpt( $post_id ); }
	$data = array(
		'@context' => 'https://schema.org',
		'@type' => 'NewsArticle',
		'mainEntityOfPage' => get_permalink( $post_id ),
		'headline' => wp_strip_all_tags( get_the_title( $post_id ) ),
		'description' => wp_strip_all_tags( $description ),
		'datePublished' => get_the_date( DATE_W3C, $post_id ),
		'dateModified' => get_the_modified_date( DATE_W3C, $post_id ),
		'author' => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $author_id ) ),
		'publisher' => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
	);
	if ( $image ) { $data['image'] = array( $image ); }
	echo "\n<script type=\"application/ld+json\">" . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'cc_output_article_schema', 30 );

/** Lightweight fallback meta description; avoid duplicates from SEO plugins. */
function cc_output_meta_description() {
	if ( ! is_singular() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) { return; }
	$description = get_the_excerpt( get_queried_object_id() );
	if ( $description ) { echo '<meta name="description" content="' . esc_attr( wp_trim_words( wp_strip_all_tags( $description ), 30, '' ) ) . '">' . "\n"; }
}
add_action( 'wp_head', 'cc_output_meta_description', 5 );

/** Add useful editorial image sizes. */
function cc_editorial_image_sizes() {
	add_image_size( 'cc-editorial-wide', 1600, 900, true );
	add_image_size( 'cc-editorial-card', 800, 500, true );
	add_image_size( 'cc-editorial-inline', 1200, 0, false );
}
add_action( 'after_setup_theme', 'cc_editorial_image_sizes', 20 );
