<?php
/**
 * Point front-end category links at the filtered listing page.
 *
 * Category chips (for example the core Post Terms block) link to the
 * page that holds the filter, with `?wpbf_cat=<id>` preselecting that
 * category, instead of the theme's category archive.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const WP_BLOG_FILTER_LISTING_PAGE_OPTION = 'wp_blog_filter_listing_page_id';

/**
 * Find the published page that renders the filter block or shortcode.
 *
 * The result is cached in an option and cleared when a page is saved or deleted.
 *
 * @return int Page ID, or 0 when no page uses the filter.
 */
function wp_blog_filter_get_listing_page_id() {
	$page_id = get_option( WP_BLOG_FILTER_LISTING_PAGE_OPTION, false );

	if ( false === $page_id ) {
		global $wpdb;

		$page_id = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts}
				WHERE post_type = 'page' AND post_status = 'publish'
				AND ( post_content LIKE %s OR post_content LIKE %s )
				ORDER BY menu_order ASC, ID ASC
				LIMIT 1",
				'%' . $wpdb->esc_like( '<!-- wp:wp-blog-category-filter/posts-filter' ) . '%',
				'%' . $wpdb->esc_like( '[wp_blog_filter' ) . '%'
			)
		);

		update_option( WP_BLOG_FILTER_LISTING_PAGE_OPTION, $page_id, true );
	}

	/**
	 * Filters the page that category links deep link into.
	 *
	 * @param int $page_id Page ID, or 0 to keep the default category archive links.
	 */
	return (int) apply_filters( 'wp_blog_filter_listing_page_id', (int) $page_id );
}

/**
 * Forget the cached listing page when pages change.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function wp_blog_filter_reset_listing_page( $post_id, $post = null ) {
	$post = $post ? $post : get_post( $post_id );

	if ( $post && 'page' === $post->post_type ) {
		delete_option( WP_BLOG_FILTER_LISTING_PAGE_OPTION );
	}
}
add_action( 'save_post', 'wp_blog_filter_reset_listing_page', 10, 2 );
add_action( 'deleted_post', 'wp_blog_filter_reset_listing_page', 10, 2 );

/**
 * Rewrite category links on front-end pages to the filtered listing.
 *
 * Admin screens, REST/AJAX requests, feeds and sitemaps keep the real
 * category archive URL.
 *
 * @param string  $url      Term link.
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy slug.
 * @return string
 */
function wp_blog_filter_category_term_link( $url, $term, $taxonomy ) {
	if ( 'category' !== $taxonomy ) {
		return $url;
	}

	if ( is_admin() || ! did_action( 'wp' ) || wp_doing_ajax() || is_feed() || get_query_var( 'sitemap' )
		|| ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $url;
	}

	$page_id = wp_blog_filter_get_listing_page_id();

	if ( ! $page_id ) {
		return $url;
	}

	return add_query_arg( 'wpbf_cat', (int) $term->term_id, get_permalink( $page_id ) );
}
add_filter( 'term_link', 'wp_blog_filter_category_term_link', 10, 3 );
