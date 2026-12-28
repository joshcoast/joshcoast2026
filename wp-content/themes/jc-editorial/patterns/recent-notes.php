<?php
/**
 * Title: Recent notes
 * Slug: editorial/recent-notes
 * Categories: editorial, query
 * Description: The three latest posts as a compact, single-column list with category art.
 * Keywords: posts, blog, notes, latest
 * Viewport Width: 480
 *
 * @package editorial
 */

?>
<!-- wp:group {"className":"editorial-section","layout":{"type":"default"}} -->
<div class="wp-block-group editorial-section">
	<!-- wp:heading {"className":"is-style-rule"} -->
	<h2 class="wp-block-heading is-style-rule"><?php esc_html_e( 'Recent notes', 'editorial' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":20,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"editorial-cards","layout":{"type":"grid","columnCount":1}} -->
			<!-- wp:editorial/card-image /-->
			<!-- wp:post-title {"level":3,"isLink":true} /-->

			<!-- wp:group {"className":"editorial-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<div class="wp-block-group editorial-meta">
				<!-- wp:post-date /-->
				<!-- wp:post-author-name /-->
			</div>
			<!-- /wp:group -->

			<!-- wp:post-terms {"term":"category","className":"is-style-chips"} /-->
			<!-- wp:post-excerpt {"excerptLength":30} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No notes yet.', 'editorial' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
