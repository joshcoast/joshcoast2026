<?php
/**
 * Title: Home hero
 * Slug: editorial/home-hero
 * Categories: editorial, banner
 * Description: Name, role, portrait, intro, calls to action, and a quick-facts list.
 * Keywords: hero, intro, about
 * Viewport Width: 1280
 *
 * @package editorial
 */

$editorial_facts = array(
	__( 'Currently', 'editorial' )  => __( 'Senior Applications Developer, Janus Henderson Investors', 'editorial' ),
	__( 'Previously', 'editorial' ) => __( 'Web Developer, Culture Foundry, 2011–2021', 'editorial' ),
	__( 'Focus', 'editorial' )      => __( 'WordPress platforms, custom blocks, front-end engineering, UI design', 'editorial' ),
	__( 'Education', 'editorial' )  => __( 'BFA, Colorado State University', 'editorial' ),
);
?>
<!-- wp:group {"align":"wide","className":"editorial-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide editorial-hero">
	<!-- wp:heading {"level":1,"className":"editorial-hero__title"} -->
	<h1 class="wp-block-heading editorial-hero__title"><?php esc_html_e( 'Josh Coast', 'editorial' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"editorial-hero__subtitle"} -->
	<p class="editorial-hero__subtitle"><?php esc_html_e( 'WordPress engineer, front-end developer, designer at heart', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"editorial-hero__portrait"} -->
	<figure class="wp-block-image size-full editorial-hero__portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-editorial-portrait.webp' ) ); ?>" alt="<?php esc_attr_e( 'Illustrated portrait of Josh Coast holding a pen and pencil inside a circular brass frame.', 'editorial' ); ?>"/></figure>
	<!-- /wp:image -->

	<!-- wp:paragraph {"className":"editorial-hero__lead"} -->
	<p class="editorial-hero__lead"><?php esc_html_e( 'I design and build WordPress platforms that hold up at enterprise scale: custom blocks, themes, and the integrations that connect them.', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"className":"editorial-hero__body"} -->
	<p class="editorial-hero__body"><?php esc_html_e( 'I’m a Senior Applications Developer at Janus Henderson Investors, where I build and scale multi-site WordPress solutions for global teams. Before that I spent ten years at Culture Foundry shipping client work across WordPress, Drupal, Craft and more. I trained as a designer first, which is why the details still matter to me.', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"className":"editorial-hero__cta"} -->
	<div class="wp-block-buttons editorial-hero__cta">
		<!-- wp:button {"className":"has-icon-external"} -->
		<div class="wp-block-button has-icon-external"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/in/joshcoast/" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Get in touch', 'editorial' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"has-icon-download"} -->
		<div class="wp-block-button has-icon-download"><a class="wp-block-button__link wp-element-button" href="https://joshcoast.com/wp-content/uploads/2026/08/Resume-2026.pdf"><?php esc_html_e( 'Download résumé', 'editorial' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/projects/"><?php esc_html_e( 'Selected work', 'editorial' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:group {"className":"editorial-hero__facts","layout":{"type":"default"}} -->
	<div class="wp-block-group editorial-hero__facts">
		<?php foreach ( $editorial_facts as $editorial_term => $editorial_desc ) : ?>
		<!-- wp:group {"className":"editorial-hero__fact","layout":{"type":"default"}} -->
		<div class="wp-block-group editorial-hero__fact">
			<!-- wp:paragraph {"className":"editorial-hero__fact-term"} -->
			<p class="editorial-hero__fact-term"><?php echo esc_html( $editorial_term ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"editorial-hero__fact-desc"} -->
			<p class="editorial-hero__fact-desc"><?php echo esc_html( $editorial_desc ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
