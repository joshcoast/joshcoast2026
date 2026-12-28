<?php
/**
 * Title: Credentials with recent notes
 * Slug: editorial/home-split
 * Categories: editorial
 * Description: Experience and credentials in a wide column, with recent notes in a ruled sidebar.
 * Viewport Width: 1280
 *
 * @package editorial
 */

?>
<!-- wp:columns {"align":"wide","className":"editorial-split"} -->
<div class="wp-block-columns alignwide editorial-split">
	<!-- wp:column {"width":"66.66%","className":"editorial-split__main"} -->
	<div class="wp-block-column editorial-split__main" style="flex-basis:66.66%">
		<!-- wp:pattern {"slug":"editorial/credentials"} /-->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"33.33%","className":"editorial-split__aside"} -->
	<div class="wp-block-column editorial-split__aside" style="flex-basis:33.33%">
		<!-- wp:pattern {"slug":"editorial/recent-notes"} /-->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
