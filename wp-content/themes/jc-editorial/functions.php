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
	wp_enqueue_script(
		'editorial-mobile-menu',
		get_theme_file_uri( 'assets/js/mobile-menu.js' ),
		array(),
		editorial_asset_version( 'assets/js/mobile-menu.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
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
		return sprintf( __( '© %s Josh Coast. Custom designed and built in WordPress.', 'editorial' ), gmdate( 'Y' ) );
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
 * Path of the nav page that holds the current view, for views without their own nav link.
 *
 * Notes (single posts, category and tag archives) belong to the page with the notes
 * filter; clients belong to the Projects page.
 *
 * @return string Path with a trailing slash, or '' when the view has no parent section.
 */
function editorial_navigation_section_path() {
	$page_id = 0;

	if ( is_singular( 'post' ) || is_category() || is_tag() ) {
		if ( function_exists( 'wp_blog_filter_get_listing_page_id' ) ) {
			$page_id = wp_blog_filter_get_listing_page_id();
		}
		if ( ! $page_id ) {
			$page    = get_page_by_path( 'joshs-notes' );
			$page_id = $page ? $page->ID : 0;
		}
	} elseif ( is_singular( 'client' ) || is_post_type_archive( 'client' ) ) {
		$page    = get_page_by_path( 'projects' );
		$page_id = $page ? $page->ID : 0;
	}

	return $page_id ? trailingslashit( (string) wp_parse_url( get_permalink( $page_id ), PHP_URL_PATH ) ) : '';
}

/**
 * Mark the navigation link for the current page or section.
 *
 * Core only does this for links to a post or term by ID. The header uses plain URLs so the
 * template works on any install, so links are matched on their path instead. A link to the
 * page that holds the current view (for example Notes on a single note) gets
 * aria-current="true" so it shows as active without claiming to be this exact page.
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
	} elseif ( $link_path === editorial_navigation_section_path() ) {
		$processor->set_attribute( 'aria-current', 'true' );
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'editorial_navigation_link_current' );

/**
 * theme.json turns the Image block lightbox on for every image. Opt some back out when the
 * block hasn't set "Expand on click" itself:
 *
 * - GIFs, such as the joke at the end of each note, which should stay plain.
 * - Images no wider than the reading column (40rem), which can't get any bigger. This
 *   also covers the animated WebP jokes on older notes.
 * - Images that aren't in the Media Library, such as the home portrait from the theme.
 *
 * An image linked to its own file ("Link to image file", the old way to see it larger) opens
 * in the lightbox instead. Other links are left alone, since core skips linked images.
 *
 * @param array $parsed_block Parsed block.
 * @return array
 */
function editorial_image_lightbox_defaults( $parsed_block ) {
	if ( 'core/image' !== ( $parsed_block['blockName'] ?? '' ) || isset( $parsed_block['attrs']['lightbox'] ) ) {
		return $parsed_block;
	}

	$attachment_id = (int) ( $parsed_block['attrs']['id'] ?? 0 );
	$enlargeable   = false;

	if ( $attachment_id && 'image/gif' !== get_post_mime_type( $attachment_id ) ) {
		$metadata    = wp_get_attachment_metadata( $attachment_id );
		$enlargeable = (int) ( $metadata['width'] ?? 0 ) > 640;
	}

	if ( ! $enlargeable ) {
		$parsed_block['attrs']['lightbox'] = array( 'enabled' => false );
		return $parsed_block;
	}

	if ( 'media' === ( $parsed_block['attrs']['linkDestination'] ?? '' ) ) {
		$unlinked = preg_replace( '#<a\b[^>]*>\s*(<img\b[^>]*>)\s*</a>#i', '$1', $parsed_block['innerHTML'], 1, $count );

		if ( $count ) {
			$parsed_block['attrs']['linkDestination'] = 'none';
			$parsed_block['innerHTML']                = $unlinked;
			$parsed_block['innerContent']             = array( $unlinked );
		}
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'editorial_image_lightbox_defaults' );

/**
 * Load the script that fits the enlarged image to the window, only on pages that have one.
 *
 * @param string $block_content Rendered Image block.
 * @return string
 */
function editorial_image_lightbox_fit_script( $block_content ) {
	if ( str_contains( $block_content, 'wp-lightbox-container' ) ) {
		wp_enqueue_script(
			'editorial-image-lightbox-fit',
			get_theme_file_uri( 'assets/js/image-lightbox-fit.js' ),
			array(),
			editorial_asset_version( 'assets/js/image-lightbox-fit.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	return $block_content;
}
add_filter( 'render_block_core/image', 'editorial_image_lightbox_fit_script', 20 );
