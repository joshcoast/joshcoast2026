<?php
/**
 * Editorial: a block theme version of the jc-theme-switcher Editorial style.
 *
 * In a block theme, most of the work lives in theme.json, templates/, parts/, and patterns/.
 * This file only covers what those can't: assets, custom blocks, a block style, and a binding.
 *
 * @package editorial
 */

/**
 * Build a cache-busting version from a theme file's modification time.
 *
 * @param string $relative_path Theme-relative path.
 * @return string
 */
function editorial_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	return file_exists( $path ) ? (string) filemtime( $path ) : (string) wp_get_theme()->get( 'Version' );
}

require_once __DIR__ . '/inc/content-model.php';
require_once __DIR__ . '/inc/reference-order.php';
require_once __DIR__ . '/inc/category-art.php';

/** Theme supports. Block themes get most supports automatically. */
function editorial_setup() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'editorial_setup' );

/** The theme stylesheet holds what theme.json can't express. */
function editorial_enqueue_assets() {
	wp_enqueue_style( 'editorial', get_stylesheet_uri(), array(), editorial_asset_version( 'style.css' ) );
}
add_action( 'wp_enqueue_scripts', 'editorial_enqueue_assets' );

/**
 * Register the theme's custom blocks from their block.json files.
 *
 * Every block here is dynamic (rendered by render.php), so one small shared editor script
 * can preview them all without a build step.
 */
function editorial_register_blocks() {
	wp_register_script(
		'editorial-blocks-editor',
		get_theme_file_uri( 'assets/js/blocks-editor.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
		editorial_asset_version( 'assets/js/blocks-editor.js' ),
		true
	);

	foreach ( array( 'brand-mark', 'card-image', 'references', 'adjacent-posts' ) as $block ) {
		register_block_type( __DIR__ . '/blocks/' . $block );
	}
}
add_action( 'init', 'editorial_register_blocks' );

/** A heading style that draws the Editorial rule after the heading text. */
function editorial_register_block_styles() {
	register_block_style(
		'core/heading',
		array(
			'name'  => 'rule',
			'label' => __( 'With rule', 'editorial' ),
		)
	);

	register_block_style(
		'core/post-terms',
		array(
			'name'  => 'chips',
			'label' => __( 'Chips', 'editorial' ),
		)
	);
}
add_action( 'init', 'editorial_register_block_styles' );

/** Pattern category for the theme's patterns. */
function editorial_register_pattern_category() {
	register_block_pattern_category( 'editorial', array( 'label' => __( 'Editorial', 'editorial' ) ) );
}
add_action( 'init', 'editorial_register_pattern_category' );

/**
 * A block bindings source for values that must stay current, like the copyright year.
 *
 * Usage in block markup:
 * <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"editorial/site-info","args":{"key":"copyright"}}}}} -->
 */
function editorial_register_block_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'editorial/site-info',
		array(
			'label'              => __( 'Site info', 'editorial' ),
			'get_value_callback' => 'editorial_site_info_binding',
		)
	);
}
add_action( 'init', 'editorial_register_block_bindings' );

/**
 * Resolve an editorial/site-info binding.
 *
 * @param array $source_args Binding arguments.
 * @return string|null
 */
function editorial_site_info_binding( $source_args ) {
	$key = isset( $source_args['key'] ) ? $source_args['key'] : '';

	if ( 'copyright' === $key ) {
		/* translators: %s: current year. */
		return sprintf( __( '© %s Josh Coast. Designed and built in WordPress.', 'editorial' ), gmdate( 'Y' ) );
	}

	if ( 'year' === $key ) {
		return gmdate( 'Y' );
	}

	return null;
}

/**
 * The Navigation block can't add a download attribute, so links flagged with the
 * `is-download` class get it here.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function editorial_navigation_link_download( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';

	if ( false === strpos( $class_name, 'is-download' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( $processor->next_tag( 'a' ) ) {
		$processor->set_attribute( 'download', true );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'editorial_navigation_link_download', 10, 2 );

/**
 * Mark the navigation link for the current page.
 *
 * Core only does this for links to a post or term by ID. The header uses plain URLs so the
 * template works on any install, so links are matched on their path instead.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function editorial_navigation_link_current( $block_content ) {
	$processor = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $processor->next_tag( 'a' ) ) {
		return $block_content;
	}

	$href = (string) $processor->get_attribute( 'href' );
	if ( '' === $href || wp_parse_url( $href, PHP_URL_HOST ) && wp_parse_url( $href, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		return $block_content;
	}

	$link_path    = trailingslashit( (string) wp_parse_url( $href, PHP_URL_PATH ) );
	$request_path = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	if ( $link_path === $request_path ) {
		$processor->set_attribute( 'aria-current', 'page' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'editorial_navigation_link_current' );
