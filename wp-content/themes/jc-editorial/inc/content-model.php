<?php
/**
 * Content model: Clients, References, and Client Skills.
 *
 * Copied from jc-theme-switcher so the content keeps working when this theme is active.
 * Post type, taxonomy, and meta keys match that theme exactly, so both read the same data.
 * A good next step is to move this file into a small plugin, so it no longer depends on the active theme.
 *
 * @package editorial
 */

/**
 * Register a lightweight Client post type used by legacy portfolio content.
 */
function editorial_register_client_post_type() {
	$labels = array(
		'name'                  => __( 'Clients', 'editorial' ),
		'singular_name'         => __( 'Client', 'editorial' ),
		'menu_name'             => __( 'Clients', 'editorial' ),
		'name_admin_bar'        => __( 'Client', 'editorial' ),
		'add_new'               => __( 'Add New', 'editorial' ),
		'add_new_item'          => __( 'Add New Client', 'editorial' ),
		'new_item'              => __( 'New Client', 'editorial' ),
		'edit_item'             => __( 'Edit Client', 'editorial' ),
		'view_item'             => __( 'View Client', 'editorial' ),
		'all_items'             => __( 'All Clients', 'editorial' ),
		'search_items'          => __( 'Search Clients', 'editorial' ),
		'not_found'             => __( 'No clients found.', 'editorial' ),
		'not_found_in_trash'    => __( 'No clients found in Trash.', 'editorial' ),
		'archives'              => __( 'Client Archives', 'editorial' ),
		'attributes'            => __( 'Client Attributes', 'editorial' ),
		'insert_into_item'      => __( 'Insert into client', 'editorial' ),
		'uploaded_to_this_item' => __( 'Uploaded to this client', 'editorial' ),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'has_archive'         => 'clients',
		'rewrite'             => array(
			'slug'       => 'clients',
			'with_front' => false,
		),
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-groups',
		'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
		'publicly_queryable'  => true,
		'exclude_from_search' => false,
	);

	register_post_type( 'client', $args );

	register_post_meta(
		'client',
		'_jc_client_teaser_image_id',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => array(
				'schema' => array(
					'type'    => 'integer',
					'minimum' => 0,
				),
			),
			'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'editorial_register_client_post_type' );

/** Add a separate image picker to the Client document settings. */
function editorial_client_teaser_editor_assets() {
	$screen = get_current_screen();
	if ( ! $screen || 'client' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script(
		'jc-client-teaser-image',
		get_theme_file_uri( 'assets/js/client-teaser-image.js' ),
		array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-core-data', 'wp-i18n' ),
		editorial_asset_version( 'assets/js/client-teaser-image.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'editorial_client_teaser_editor_assets' );

/**
 * Get homepage teaser markup without changing the client's main featured image.
 *
 * @param int $post_id Client post ID.
 * @return string Image markup, or an empty string when neither image is available.
 */
function editorial_get_client_teaser_image( $post_id ) {
	$image_id   = (int) get_post_meta( $post_id, '_jc_client_teaser_image_id', true );
	$attributes = array( 'loading' => 'lazy', 'decoding' => 'async' );
	$image      = $image_id ? wp_get_attachment_image( $image_id, 'large', false, $attributes ) : '';

	return $image ?: get_the_post_thumbnail( $post_id, 'large', $attributes );
}

/**
 * Register a References post type for the front-page reference cards.
 */
function editorial_register_reference_post_type() {
	$labels = array(
		'name'               => __( 'References', 'editorial' ),
		'singular_name'      => __( 'Reference', 'editorial' ),
		'menu_name'          => __( 'References', 'editorial' ),
		'name_admin_bar'     => __( 'Reference', 'editorial' ),
		'add_new'            => __( 'Add New', 'editorial' ),
		'add_new_item'       => __( 'Add New Reference', 'editorial' ),
		'new_item'           => __( 'New Reference', 'editorial' ),
		'edit_item'          => __( 'Edit Reference', 'editorial' ),
		'view_item'          => __( 'View Reference', 'editorial' ),
		'all_items'          => __( 'All References', 'editorial' ),
		'search_items'       => __( 'Search References', 'editorial' ),
		'not_found'          => __( 'No references found.', 'editorial' ),
		'not_found_in_trash' => __( 'No references found in Trash.', 'editorial' ),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'show_in_rest'        => false,
		'menu_icon'           => 'dashicons-format-quote',
		'supports'            => array( 'title', 'page-attributes', 'thumbnail' ),
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
	);

	register_post_type( 'jc_reference', $args );
}
add_action( 'init', 'editorial_register_reference_post_type' );



/**
 * Add custom fields for reference cards.
 */
function editorial_add_reference_meta_box() {
	add_meta_box(
		'jc-reference-fields',
		__( 'Reference Card Fields', 'editorial' ),
		'editorial_render_reference_meta_box',
		'jc_reference',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'editorial_add_reference_meta_box' );

/**
 * Render meta fields for reference cards.
 *
 * @param WP_Post $post Post object.
 */
function editorial_render_reference_meta_box( $post ) {
	wp_nonce_field( 'editorial_reference_meta', 'editorial_reference_meta_nonce' );

	$reference_name       = (string) get_post_meta( $post->ID, '_jc_reference_name', true );
	$reference_title      = (string) get_post_meta( $post->ID, '_jc_reference_title', true );
	$reference_quote      = (string) get_post_meta( $post->ID, '_jc_reference_quote', true );
	$reference_linkedin   = (string) get_post_meta( $post->ID, '_jc_reference_linkedin_url', true );
	$avatar_arcade_url    = (string) get_post_meta( $post->ID, '_jc_reference_avatar_arcade_url', true );
	$avatar_stripes_url   = (string) get_post_meta( $post->ID, '_jc_reference_avatar_stripes_url', true );
	$avatar_editorial_url = (string) get_post_meta( $post->ID, '_jc_reference_avatar_editorial_url', true );
	$reference_background = (string) get_post_meta( $post->ID, '_jc_reference_avatar_bg', true );
	?>
	<p>
		<label for="jc_reference_name"><strong><?php esc_html_e( 'Display Name', 'editorial' ); ?></strong></label><br />
		<input type="text" id="jc_reference_name" name="jc_reference_name" class="widefat" value="<?php echo esc_attr( $reference_name ); ?>" />
	</p>

	<p>
		<label for="jc_reference_title"><strong><?php esc_html_e( 'Title / Role', 'editorial' ); ?></strong></label><br />
		<input type="text" id="jc_reference_title" name="jc_reference_title" class="widefat" value="<?php echo esc_attr( $reference_title ); ?>" />
	</p>

	<p>
		<label for="jc_reference_quote"><strong><?php esc_html_e( 'Quote', 'editorial' ); ?></strong></label><br />
		<textarea id="jc_reference_quote" name="jc_reference_quote" rows="5" class="widefat"><?php echo esc_textarea( $reference_quote ); ?></textarea>
	</p>

	<p>
		<label for="jc_reference_linkedin_url"><strong><?php esc_html_e( 'LinkedIn URL', 'editorial' ); ?></strong></label><br />
		<input type="url" id="jc_reference_linkedin_url" name="jc_reference_linkedin_url" class="widefat" value="<?php echo esc_attr( $reference_linkedin ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_arcade_url"><strong><?php esc_html_e( 'Arcade Mode Image URL', 'editorial' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_arcade_url" name="jc_reference_avatar_arcade_url" class="widefat" value="<?php echo esc_attr( $avatar_arcade_url ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_stripes_url"><strong><?php esc_html_e( 'Stripes Mode Image URL', 'editorial' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_stripes_url" name="jc_reference_avatar_stripes_url" class="widefat" value="<?php echo esc_attr( $avatar_stripes_url ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_editorial_url"><strong><?php esc_html_e( 'Editorial Mode Image URL', 'editorial' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_editorial_url" name="jc_reference_avatar_editorial_url" class="widefat" value="<?php echo esc_attr( $avatar_editorial_url ); ?>" aria-describedby="jc_reference_avatar_editorial_description" />
		<span class="description" id="jc_reference_avatar_editorial_description"><?php esc_html_e( 'Optional. Uses the Stripes image when left blank.', 'editorial' ); ?></span>
	</p>

	<p>
		<label for="jc_reference_avatar_bg"><strong><?php esc_html_e( 'Arcade Card Background Color (optional)', 'editorial' ); ?></strong></label><br />
		<input type="text" id="jc_reference_avatar_bg" name="jc_reference_avatar_bg" class="widefat" placeholder="#d1e2aa" value="<?php echo esc_attr( $reference_background ); ?>" />
	</p>

	<p>
		<em><?php esc_html_e( 'Tip: Keep post title as an internal label. The card uses Display Name, Title / Role, Quote, LinkedIn URL, and style-mode images above.', 'editorial' ); ?></em>
	</p>
	<?php
}

/**
 * Save reference card meta fields.
 *
 * @param int $post_id Post ID.
 */
function editorial_save_reference_meta( $post_id ) {
	if ( 'jc_reference' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['editorial_reference_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['editorial_reference_meta_nonce'] ) ), 'editorial_reference_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'_jc_reference_name'              => array(
			'input'    => 'jc_reference_name',
			'sanitize' => 'sanitize_text_field',
		),
		'_jc_reference_title'             => array(
			'input'    => 'jc_reference_title',
			'sanitize' => 'sanitize_text_field',
		),
		'_jc_reference_quote'             => array(
			'input'    => 'jc_reference_quote',
			'sanitize' => 'sanitize_textarea_field',
		),
		'_jc_reference_linkedin_url'      => array(
			'input'    => 'jc_reference_linkedin_url',
			'sanitize' => 'esc_url_raw',
		),
		'_jc_reference_avatar_arcade_url' => array(
			'input'    => 'jc_reference_avatar_arcade_url',
			'sanitize' => 'esc_url_raw',
		),
		'_jc_reference_avatar_stripes_url' => array(
			'input'    => 'jc_reference_avatar_stripes_url',
			'sanitize' => 'esc_url_raw',
		),
		'_jc_reference_avatar_editorial_url' => array(
			'input'    => 'jc_reference_avatar_editorial_url',
			'sanitize' => 'esc_url_raw',
		),
		'_jc_reference_avatar_bg'         => array(
			'input'    => 'jc_reference_avatar_bg',
			'sanitize' => 'sanitize_hex_color',
		),
	);

	foreach ( $fields as $meta_key => $field ) {
		$raw_value = isset( $_POST[ $field['input'] ] ) ? wp_unslash( $_POST[ $field['input'] ] ) : '';

		if ( 'sanitize_hex_color' === $field['sanitize'] ) {
			$sanitized_value = sanitize_hex_color( (string) $raw_value );
		} else {
			$sanitized_value = call_user_func( $field['sanitize'], (string) $raw_value );
		}

		if ( '' === $sanitized_value || null === $sanitized_value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $sanitized_value );
		}
	}
}
add_action( 'save_post', 'editorial_save_reference_meta' );

/**
 * Register a skills taxonomy for the Client post type.
 */
function editorial_register_client_skill_taxonomy() {
	$labels = array(
		'name'                       => __( 'Client Skills', 'editorial' ),
		'singular_name'              => __( 'Client Skill', 'editorial' ),
		'menu_name'                  => __( 'Client Skills', 'editorial' ),
		'all_items'                  => __( 'All Client Skills', 'editorial' ),
		'edit_item'                  => __( 'Edit Client Skill', 'editorial' ),
		'view_item'                  => __( 'View Client Skill', 'editorial' ),
		'update_item'                => __( 'Update Client Skill', 'editorial' ),
		'add_new_item'               => __( 'Add New Client Skill', 'editorial' ),
		'new_item_name'              => __( 'New Client Skill Name', 'editorial' ),
		'search_items'               => __( 'Search Client Skills', 'editorial' ),
		'popular_items'              => __( 'Popular Client Skills', 'editorial' ),
		'separate_items_with_commas' => __( 'Separate client skills with commas', 'editorial' ),
		'add_or_remove_items'        => __( 'Add or remove client skills', 'editorial' ),
		'choose_from_most_used'      => __( 'Choose from the most used client skills', 'editorial' ),
		'not_found'                  => __( 'No client skills found.', 'editorial' ),
	);

	$args = array(
		'labels'            => $labels,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'hierarchical'      => false,
		'rewrite'           => array(
			'slug'       => 'client-skill',
			'with_front' => false,
		),
	);

	register_taxonomy( 'client_skill', array( 'client' ), $args );
}
add_action( 'init', 'editorial_register_client_skill_taxonomy' );

/**
 * Seed baseline client skills used by the Projects page.
 */
function editorial_seed_client_skill_terms() {
	$seed_terms = array(
		'REST API',
		'WordPress',
		'Design',
		'SCSS/HTML/JSX',
		'WP Theme',
		'SCSS/HTML/JS',
		'Figma',
		'React',
		'Custom Blocks',
		'UX Design',
		'Headless',
		'Craft CMS',
		'PHP',
		'Twig',
		'Tailwind',
	);

	foreach ( $seed_terms as $term_name ) {
		$slug       = sanitize_title( $term_name );
		$term_check = term_exists( $slug, 'client_skill' );

		if ( $term_check ) {
			continue;
		}

		wp_insert_term(
			$term_name,
			'client_skill',
			array(
				'slug' => $slug,
			)
		);
	}
}
add_action( 'init', 'editorial_seed_client_skill_terms', 20 );

/**
 * Register the custom project block for selecting and rendering Client content.
 */
function editorial_register_project_client_block() {
	$script_handle = 'jc-project-client-card-block';
	$script_url    = get_template_directory_uri() . '/assets/js/project-client-card.js';
	$script_ver    = editorial_asset_version( 'assets/js/project-client-card.js' );

	wp_register_script(
		$script_handle,
		$script_url,
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-i18n' ),
		$script_ver,
		true
	);

	register_block_type(
		'jc/project-client-card',
		array(
			'api_version'     => 2,
			'editor_script'   => $script_handle,
			'render_callback' => 'editorial_render_project_client_block',
			'attributes'      => array(
				'clientId' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'title' => array(
					'type'    => 'string',
					'default' => '',
				),
				'description' => array(
					'type'    => 'string',
					'default' => '',
				),
				'actionLabel' => array(
					'type'    => 'string',
					'default' => __( 'View Project', 'editorial' ),
				),
				'actionUrl' => array(
					'type'    => 'string',
					'default' => '',
				),
				'imageId' => array(
					'type'    => 'number',
					'default' => 0,
				),
				'imageUrl' => array(
					'type'    => 'string',
					'default' => '',
				),
				'imageAlt' => array(
					'type'    => 'string',
					'default' => '',
				),
				'imageOnRight' => array(
					'type'    => 'boolean',
					'default' => false,
				),
			),
		)
	);
}
add_action( 'init', 'editorial_register_project_client_block', 30 );

/**
 * Render callback for the project client card block.
 *
 * @param array<string,mixed> $attributes Block attributes.
 * @return string
 */
function editorial_render_project_client_block( $attributes ) {
	$client_id      = isset( $attributes['clientId'] ) ? absint( $attributes['clientId'] ) : 0;
	$image_id       = isset( $attributes['imageId'] ) ? absint( $attributes['imageId'] ) : 0;
	$image_url      = isset( $attributes['imageUrl'] ) ? esc_url_raw( (string) $attributes['imageUrl'] ) : '';
	$image_alt      = isset( $attributes['imageAlt'] ) ? sanitize_text_field( (string) $attributes['imageAlt'] ) : '';
	$title          = isset( $attributes['title'] ) ? sanitize_text_field( (string) $attributes['title'] ) : '';
	$description    = isset( $attributes['description'] ) ? trim( (string) $attributes['description'] ) : '';
	$action_label   = isset( $attributes['actionLabel'] ) ? sanitize_text_field( (string) $attributes['actionLabel'] ) : '';
	$action_url     = isset( $attributes['actionUrl'] ) ? esc_url_raw( (string) $attributes['actionUrl'] ) : '';
	$image_on_right = ! empty( $attributes['imageOnRight'] );

	if ( ! $client_id || 'client' !== get_post_type( $client_id ) ) {
		if ( is_admin() ) {
			return '<div class="jc-project-client-card jc-project-client-card--placeholder"><p>' . esc_html__( 'Select a Client to render this block.', 'editorial' ) . '</p></div>';
		}

		return '';
	}

	$client_title = get_the_title( $client_id );

	if ( '' === $title ) {
		$title = $client_title;
	}

	if ( '' === $action_label ) {
		$action_label = __( 'View Project', 'editorial' );
	}

	if ( '' === $action_url ) {
		$action_url = get_permalink( $client_id );
	}

	if ( '' === $image_alt ) {
		$image_alt = $title;
	}

	$image_markup = '';

	if ( $image_id ) {
		$image_markup = wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array(
				'class'    => 'jc-project-client-card__image',
				'loading'  => 'lazy',
				'decoding' => 'async',
				'alt'      => $image_alt,
			)
		);
	} elseif ( '' !== $image_url ) {
		$image_markup = '<img class="jc-project-client-card__image" src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $image_alt ) . '" loading="lazy" decoding="async" />';
	} elseif ( has_post_thumbnail( $client_id ) ) {
		$image_markup = get_the_post_thumbnail(
			$client_id,
			'large',
			array(
				'class'    => 'jc-project-client-card__image',
				'loading'  => 'lazy',
				'decoding' => 'async',
				'alt'      => $image_alt,
			)
		);
	}

	if ( '' === $image_markup ) {
		$image_markup = '<div class="jc-project-client-card__image-placeholder">' . esc_html__( 'No client image selected.', 'editorial' ) . '</div>';
	}

	$skills = get_the_terms( $client_id, 'client_skill' );
	$classes = array( 'jc-project-client-card' );

	if ( $image_on_right ) {
		$classes[] = 'jc-project-client-card--image-right';
	}

	$wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => implode( ' ', $classes ),
		)
	);

	ob_start();
	?>
	<article <?php echo $wrapper_attributes; ?>>
		<figure class="jc-project-client-card__media">
			<div class="jc-project-client-card__media-frame">
				<?php echo $image_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</figure>
		<div class="jc-project-client-card__content">
			<?php if ( '' !== $title ) : ?>
				<h2 class="jc-project-client-card__title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== $description ) : ?>
				<p class="jc-project-client-card__description"><?php echo nl2br( esc_html( $description ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $skills ) && ! is_wp_error( $skills ) ) : ?>
				<ul class="jc-project-client-card__skills" aria-label="<?php esc_attr_e( 'Client skills', 'editorial' ); ?>">
					<?php foreach ( $skills as $skill ) : ?>
						<li class="jc-project-client-card__skill"><?php echo esc_html( $skill->name ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $action_url ) : ?>
				<a class="wp-element-button jc-project-client-card__action" href="<?php echo esc_url( $action_url ); ?>"><?php echo esc_html( $action_label ); ?></a>
			<?php endif; ?>
		</div>
	</article>
	<?php

	return (string) ob_get_clean();
}
