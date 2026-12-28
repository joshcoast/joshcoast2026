<?php
/**
 * Title: Experience and credentials
 * Slug: editorial/credentials
 * Categories: editorial, about
 * Description: Skills, work experience, education, and certifications as four ruled lists.
 * Keywords: resume, skills, experience, education, certifications
 * Viewport Width: 960
 *
 * The data lives here, so the pattern inserts as ordinary editable blocks: a list per card,
 * with each item's label in bold, its meta in italics, and optional detail sub-lists.
 *
 * @package editorial
 */

$editorial_sections = array(
	array(
		'title' => __( 'Skills', 'editorial' ),
		'lead'  => __( 'Core capabilities and adjacent tools I use to ship clean, maintainable work.', 'editorial' ),
		'icon'  => 'skill',
		'items' => array(
			array( 'WordPress Development', 'Custom blocks, themes, and scalable sites' ),
			array( 'Custom Blocks & Themes', 'Reusable systems with editor-friendly patterns' ),
			array( 'PHP, CSS, JavaScript, React', 'Full front-end to back-end implementation' ),
			array( 'Git, Webpack, PHPUnit', 'Shipping, bundling, and test coverage workflows' ),
			array( 'Full Stack Development', 'Delivery across design, data, and deployment' ),
			array( 'Agentic Engineer', 'Tool-assisted workflows with human review' ),
			array( 'Design Thinking', 'Systems-first problem solving for product work' ),
			array( 'Figma & Adobe Creative Suite', 'Visual design, prototyping, and handoff' ),
			array( 'Project Lifecycle Management', 'Planning through launch and iteration' ),
		),
	),
	array(
		'title' => __( 'Work experience', 'editorial' ),
		'lead'  => __( 'Over a decade of building digital experiences across agencies, product teams, and internal orgs.', 'editorial' ),
		'icon'  => 'work',
		'items' => array(
			array(
				'Senior Applications Developer',
				'Janus Henderson Investors - 2021 - Present',
				array( 'Developed and scaled custom multi-site WordPress solutions supporting global operations and cross-regional content distribution.', 'API Connectivity', 'Website and UI Design' ),
			),
			array(
				'Web Developer',
				'Culture Foundry - 2011 - 2021',
				array( 'Multi Client and Multi Tech Stack Development', 'CMS Developer (WordPress, Drupal, Modx, Craft)', 'Website and UI Design' ),
			),
			array(
				'Designer | Frontend Developer',
				'Claremont Information Systems - 2010 - 2011',
				array( 'Ruby on Rails Website Development', 'Frontend Website Development (HAML, SASS)', 'Website and UI Design' ),
			),
		),
	),
	array(
		'title' => __( 'Education', 'editorial' ),
		'lead'  => __( 'Academic foundation that shaped my design and systems thinking approach.', 'editorial' ),
		'icon'  => 'edu',
		'items' => array(
			array( 'Bachelor of Fine Arts', 'Colorado State University', array( '1996 - 2000' ) ),
			array( 'Communication Design', 'Metropoliten State University', array( '2004 - 2006' ) ),
		),
	),
	array(
		'title' => __( 'Certifications', 'editorial' ),
		'lead'  => __( 'Focused credentials that support the technical and product work above.', 'editorial' ),
		'icon'  => 'cert',
		'items' => array(
			array( 'Full Stack Development', 'University of Denver' ),
			array( 'JavaScript Circuit', 'General Assembly' ),
			array( 'User Experience Design', 'General Assembly' ),
		),
	),
);
?>
<!-- wp:group {"className":"editorial-section","layout":{"type":"default"}} -->
<div class="wp-block-group editorial-section">
	<!-- wp:heading {"className":"is-style-rule"} -->
	<h2 class="wp-block-heading is-style-rule"><?php esc_html_e( 'Experience & credentials', 'editorial' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"editorial-lead"} -->
	<p class="editorial-lead"><?php esc_html_e( 'A quick scan of the stack, the roles behind it, and the credentials that keep the work sharp.', 'editorial' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"editorial-credentials","layout":{"type":"grid","minimumColumnWidth":"17rem"}} -->
	<div class="wp-block-group editorial-credentials">
		<?php foreach ( $editorial_sections as $editorial_section ) : ?>
		<!-- wp:group {"className":"editorial-credentials__card editorial-credentials__card--<?php echo esc_attr( $editorial_section['icon'] ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group editorial-credentials__card editorial-credentials__card--<?php echo esc_attr( $editorial_section['icon'] ); ?>">
			<!-- wp:heading {"level":3,"className":"editorial-credentials__card-title"} -->
			<h3 class="wp-block-heading editorial-credentials__card-title"><?php echo esc_html( $editorial_section['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"editorial-credentials__card-lead"} -->
			<p class="editorial-credentials__card-lead"><?php echo esc_html( $editorial_section['lead'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"editorial-credentials__list"} -->
			<ul class="wp-block-list editorial-credentials__list">
				<?php foreach ( $editorial_section['items'] as $editorial_item ) : ?>
				<!-- wp:list-item -->
				<li><strong><?php echo esc_html( $editorial_item[0] ); ?></strong><em><?php echo esc_html( $editorial_item[1] ); ?></em>
					<?php if ( ! empty( $editorial_item[2] ) ) : ?>
					<!-- wp:list -->
					<ul class="wp-block-list">
						<?php foreach ( $editorial_item[2] as $editorial_detail ) : ?>
						<!-- wp:list-item -->
						<li><?php echo esc_html( $editorial_detail ); ?></li>
						<!-- /wp:list-item -->
						<?php endforeach; ?>
					</ul>
					<!-- /wp:list -->
					<?php endif; ?>
				</li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
