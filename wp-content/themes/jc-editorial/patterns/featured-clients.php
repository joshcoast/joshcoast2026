<?php
/**
 * Title: Featured client projects
 * Slug: editorial/featured-clients
 * Categories: editorial, query
 * Description: A Query Loop of three client case studies, ordered like the Clients admin list.
 * Keywords: clients, projects, portfolio, work
 * Viewport Width: 1280
 *
 * @package editorial
 */

?>
<!-- wp:group {"align":"wide","className":"editorial-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide editorial-section">
	<!-- wp:paragraph {"className":"editorial-eyebrow"} -->
	<p class="editorial-eyebrow"><?php esc_html_e( 'Selected work', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"className":"is-style-rule"} -->
	<h2 class="wp-block-heading is-style-rule"><?php esc_html_e( 'Featured client projects', 'editorial' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"editorial-lead"} -->
	<p class="editorial-lead"><?php esc_html_e( 'The fastest way to evaluate fit is to review shipped client work. These highlights spotlight implementation quality, UX thinking, and production-ready details.', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:query {"queryId":10,"query":{"perPage":3,"pages":0,"offset":0,"postType":"client","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
	<div class="wp-block-query">
		<!-- wp:post-template {"className":"editorial-cards","layout":{"type":"grid","minimumColumnWidth":"18rem"}} -->
			<!-- wp:editorial/card-image /-->
			<!-- wp:post-title {"level":3,"isLink":true} /-->
			<!-- wp:post-excerpt {"excerptLength":24} /-->
			<!-- wp:read-more {"content":"<?php echo esc_attr__( 'Read case study', 'editorial' ); ?>"} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Client entries will appear here automatically from the Client post type.', 'editorial' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

	<!-- wp:buttons {"className":"editorial-section__actions"} -->
	<div class="wp-block-buttons editorial-section__actions">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/clients/"><?php esc_html_e( 'View all client work', 'editorial' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
