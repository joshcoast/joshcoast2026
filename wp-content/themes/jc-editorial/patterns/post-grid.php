<?php
/**
 * Title: Post grid (current query)
 * Slug: editorial/post-grid
 * Inserter: no
 * Description: Card grid for whatever the current page is listing: the blog, an archive, or search results.
 *
 * @package editorial
 */

?>
<!-- wp:query {"queryId":30,"query":{"inherit":true},"align":"wide"} -->
<div class="wp-block-query alignwide">
	<!-- wp:post-template {"className":"editorial-cards","layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
		<!-- wp:editorial/card-image /-->
		<!-- wp:post-title {"level":2,"isLink":true} /-->

		<!-- wp:group {"className":"editorial-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group editorial-meta">
			<!-- wp:post-date /-->
			<!-- wp:post-author-name /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-terms {"term":"category","className":"is-style-chips"} /-->
		<!-- wp:post-excerpt {"excerptLength":30} /-->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"left"}} -->
		<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Newer', 'editorial' ); ?>"} /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Older', 'editorial' ); ?>"} /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Nothing here yet. Try a search instead.', 'editorial' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'editorial' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'editorial' ); ?>"} /-->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
