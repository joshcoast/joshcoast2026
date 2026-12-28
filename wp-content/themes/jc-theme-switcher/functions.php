<?php
/**
 * Theme setup for JC 16-Bit Arcade Resume.
 *
 * @package jc_16bit_arcade
 */

if ( ! function_exists( 'jc_16bit_arcade_setup' ) ) {
	function jc_16bit_arcade_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'jc-16bit-arcade' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'jc_16bit_arcade_setup' );

/**
 * Fallback menu output for the primary nav when no menu is assigned.
 *
 * @return void
 */
function jc_16bit_arcade_primary_menu_fallback() {
	$home_url     = home_url( '/' );
	$projects_url = home_url( '/projects/' );
	$notes_url    = home_url( '/joshs-notes/' );
	$resume_url   = apply_filters( 'jc_16bit_arcade_resume_url', home_url( '/resume.pdf' ) );
	$linkedin_url = apply_filters( 'jc_16bit_arcade_linkedin_url', 'https://www.linkedin.com/' );

	$items = array(
		array(
			'label' => __( 'Home', 'jc-16bit-arcade' ),
			'url'   => $home_url,
		),
		array(
			'label' => __( 'Projects', 'jc-16bit-arcade' ),
			'url'   => $projects_url,
		),
		array(
			'label' => __( 'Notes', 'jc-16bit-arcade' ),
			'url'   => $notes_url,
		),
		array(
			'label'    => __( 'Resume', 'jc-16bit-arcade' ),
			'url'      => $resume_url,
			'download' => true,
			'classes'  => array( 'jc-menu-icon-download' ),
		),
		array(
			'label'    => __( 'LinkedIn', 'jc-16bit-arcade' ),
			'url'      => $linkedin_url,
			'external' => true,
			'classes'  => array( 'jc-menu-icon-external' ),
		),
	);

	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		$is_external = ! empty( $item['external'] );
		$is_download = ! empty( $item['download'] );
		$item_class  = ! empty( $item['classes'] ) && is_array( $item['classes'] ) ? array_filter( $item['classes'] ) : array();
		$target      = $is_external ? ' target="_blank" rel="noopener noreferrer"' : '';
		$download    = $is_download ? ' download' : '';

		$icon_markup = '';
		if ( in_array( 'jc-menu-icon-external', $item_class, true ) ) {
			$icon_markup = jc_16bit_arcade_external_link_icon_markup();
		} elseif ( in_array( 'jc-menu-icon-download', $item_class, true ) ) {
			$icon_markup = jc_16bit_arcade_download_icon_markup();
		}

		$li_class_attr = '';
		if ( ! empty( $item_class ) ) {
			$li_class_attr = ' class="menu-item ' . esc_attr( implode( ' ', $item_class ) ) . '"';
		}

		echo '<li' . $li_class_attr . '>';
		echo '<a href="' . esc_url( $item['url'] ) . '"' . $target . $download . '>' . esc_html( $item['label'] ) . $icon_markup . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * External-site icon markup used in nav/buttons for off-site new-tab links.
 *
 * @return string
 */
function jc_16bit_arcade_external_link_icon_markup() {
	return ' <span class="jc-icon-external" aria-hidden="true"><svg viewBox="0 0 12 12" focusable="false"><path d="M2 10h8V7h1v4H1V1h4v1H2z" fill="currentColor"/><path d="M6 1h5v5H9.5V3.9L6 7.4 4.6 6 8.1 2.5H6z" fill="currentColor"/></svg></span><span class="screen-reader-text"> Opens on another site in a new tab</span>';
}

/**
 * Download icon markup used for resume links in nav/buttons.
 *
 * @return string
 */
function jc_16bit_arcade_download_icon_markup() {
	return ' <span class="jc-icon-external" aria-hidden="true"><svg viewBox="0 0 12 12" focusable="false"><path d="M6 1v5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M4.3 4.8 6 6.7l1.7-1.9" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 8.5h8V11H2z" fill="currentColor"/></svg></span><span class="screen-reader-text"> Download resume</span>';
}

/**
 * Register a lightweight Client post type used by legacy portfolio content.
 */
function jc_16bit_arcade_register_client_post_type() {
	$labels = array(
		'name'                  => __( 'Clients', 'jc-16bit-arcade' ),
		'singular_name'         => __( 'Client', 'jc-16bit-arcade' ),
		'menu_name'             => __( 'Clients', 'jc-16bit-arcade' ),
		'name_admin_bar'        => __( 'Client', 'jc-16bit-arcade' ),
		'add_new'               => __( 'Add New', 'jc-16bit-arcade' ),
		'add_new_item'          => __( 'Add New Client', 'jc-16bit-arcade' ),
		'new_item'              => __( 'New Client', 'jc-16bit-arcade' ),
		'edit_item'             => __( 'Edit Client', 'jc-16bit-arcade' ),
		'view_item'             => __( 'View Client', 'jc-16bit-arcade' ),
		'all_items'             => __( 'All Clients', 'jc-16bit-arcade' ),
		'search_items'          => __( 'Search Clients', 'jc-16bit-arcade' ),
		'not_found'             => __( 'No clients found.', 'jc-16bit-arcade' ),
		'not_found_in_trash'    => __( 'No clients found in Trash.', 'jc-16bit-arcade' ),
		'archives'              => __( 'Client Archives', 'jc-16bit-arcade' ),
		'attributes'            => __( 'Client Attributes', 'jc-16bit-arcade' ),
		'insert_into_item'      => __( 'Insert into client', 'jc-16bit-arcade' ),
		'uploaded_to_this_item' => __( 'Uploaded to this client', 'jc-16bit-arcade' ),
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
add_action( 'init', 'jc_16bit_arcade_register_client_post_type' );

/** Add a separate image picker to the Client document settings. */
function jc_16bit_arcade_client_teaser_editor_assets() {
	$screen = get_current_screen();
	if ( ! $screen || 'client' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_script(
		'jc-client-teaser-image',
		get_theme_file_uri( 'assets/js/client-teaser-image.js' ),
		array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-core-data', 'wp-i18n' ),
		jc_16bit_arcade_asset_version( 'assets/js/client-teaser-image.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'jc_16bit_arcade_client_teaser_editor_assets' );

/**
 * Get homepage teaser markup without changing the client's main featured image.
 *
 * @param int $post_id Client post ID.
 * @return string Image markup, or an empty string when neither image is available.
 */
function jc_16bit_arcade_get_client_teaser_image( $post_id ) {
	$image_id   = (int) get_post_meta( $post_id, '_jc_client_teaser_image_id', true );
	$attributes = array( 'loading' => 'lazy', 'decoding' => 'async' );
	$image      = $image_id ? wp_get_attachment_image( $image_id, 'large', false, $attributes ) : '';

	return $image ?: get_the_post_thumbnail( $post_id, 'large', $attributes );
}

/**
 * Register a References post type for the front-page reference cards.
 */
function jc_16bit_arcade_register_reference_post_type() {
	$labels = array(
		'name'               => __( 'References', 'jc-16bit-arcade' ),
		'singular_name'      => __( 'Reference', 'jc-16bit-arcade' ),
		'menu_name'          => __( 'References', 'jc-16bit-arcade' ),
		'name_admin_bar'     => __( 'Reference', 'jc-16bit-arcade' ),
		'add_new'            => __( 'Add New', 'jc-16bit-arcade' ),
		'add_new_item'       => __( 'Add New Reference', 'jc-16bit-arcade' ),
		'new_item'           => __( 'New Reference', 'jc-16bit-arcade' ),
		'edit_item'          => __( 'Edit Reference', 'jc-16bit-arcade' ),
		'view_item'          => __( 'View Reference', 'jc-16bit-arcade' ),
		'all_items'          => __( 'All References', 'jc-16bit-arcade' ),
		'search_items'       => __( 'Search References', 'jc-16bit-arcade' ),
		'not_found'          => __( 'No references found.', 'jc-16bit-arcade' ),
		'not_found_in_trash' => __( 'No references found in Trash.', 'jc-16bit-arcade' ),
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
add_action( 'init', 'jc_16bit_arcade_register_reference_post_type' );

require_once __DIR__ . '/inc/reference-order.php';

/**
 * Add custom fields for reference cards.
 */
function jc_16bit_arcade_add_reference_meta_box() {
	add_meta_box(
		'jc-reference-fields',
		__( 'Reference Card Fields', 'jc-16bit-arcade' ),
		'jc_16bit_arcade_render_reference_meta_box',
		'jc_reference',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'jc_16bit_arcade_add_reference_meta_box' );

/**
 * Render meta fields for reference cards.
 *
 * @param WP_Post $post Post object.
 */
function jc_16bit_arcade_render_reference_meta_box( $post ) {
	wp_nonce_field( 'jc_16bit_arcade_reference_meta', 'jc_16bit_arcade_reference_meta_nonce' );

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
		<label for="jc_reference_name"><strong><?php esc_html_e( 'Display Name', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="text" id="jc_reference_name" name="jc_reference_name" class="widefat" value="<?php echo esc_attr( $reference_name ); ?>" />
	</p>

	<p>
		<label for="jc_reference_title"><strong><?php esc_html_e( 'Title / Role', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="text" id="jc_reference_title" name="jc_reference_title" class="widefat" value="<?php echo esc_attr( $reference_title ); ?>" />
	</p>

	<p>
		<label for="jc_reference_quote"><strong><?php esc_html_e( 'Quote', 'jc-16bit-arcade' ); ?></strong></label><br />
		<textarea id="jc_reference_quote" name="jc_reference_quote" rows="5" class="widefat"><?php echo esc_textarea( $reference_quote ); ?></textarea>
	</p>

	<p>
		<label for="jc_reference_linkedin_url"><strong><?php esc_html_e( 'LinkedIn URL', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="url" id="jc_reference_linkedin_url" name="jc_reference_linkedin_url" class="widefat" value="<?php echo esc_attr( $reference_linkedin ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_arcade_url"><strong><?php esc_html_e( 'Arcade Mode Image URL', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_arcade_url" name="jc_reference_avatar_arcade_url" class="widefat" value="<?php echo esc_attr( $avatar_arcade_url ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_stripes_url"><strong><?php esc_html_e( 'Stripes Mode Image URL', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_stripes_url" name="jc_reference_avatar_stripes_url" class="widefat" value="<?php echo esc_attr( $avatar_stripes_url ); ?>" />
	</p>

	<p>
		<label for="jc_reference_avatar_editorial_url"><strong><?php esc_html_e( 'Editorial Mode Image URL', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="url" id="jc_reference_avatar_editorial_url" name="jc_reference_avatar_editorial_url" class="widefat" value="<?php echo esc_attr( $avatar_editorial_url ); ?>" aria-describedby="jc_reference_avatar_editorial_description" />
		<span class="description" id="jc_reference_avatar_editorial_description"><?php esc_html_e( 'Optional. Uses the Stripes image when left blank.', 'jc-16bit-arcade' ); ?></span>
	</p>

	<p>
		<label for="jc_reference_avatar_bg"><strong><?php esc_html_e( 'Arcade Card Background Color (optional)', 'jc-16bit-arcade' ); ?></strong></label><br />
		<input type="text" id="jc_reference_avatar_bg" name="jc_reference_avatar_bg" class="widefat" placeholder="#d1e2aa" value="<?php echo esc_attr( $reference_background ); ?>" />
	</p>

	<p>
		<em><?php esc_html_e( 'Tip: Keep post title as an internal label. The card uses Display Name, Title / Role, Quote, LinkedIn URL, and style-mode images above.', 'jc-16bit-arcade' ); ?></em>
	</p>
	<?php
}

/**
 * Save reference card meta fields.
 *
 * @param int $post_id Post ID.
 */
function jc_16bit_arcade_save_reference_meta( $post_id ) {
	if ( 'jc_reference' !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['jc_16bit_arcade_reference_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jc_16bit_arcade_reference_meta_nonce'] ) ), 'jc_16bit_arcade_reference_meta' ) ) {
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
add_action( 'save_post', 'jc_16bit_arcade_save_reference_meta' );

/**
 * Register a skills taxonomy for the Client post type.
 */
function jc_16bit_arcade_register_client_skill_taxonomy() {
	$labels = array(
		'name'                       => __( 'Client Skills', 'jc-16bit-arcade' ),
		'singular_name'              => __( 'Client Skill', 'jc-16bit-arcade' ),
		'menu_name'                  => __( 'Client Skills', 'jc-16bit-arcade' ),
		'all_items'                  => __( 'All Client Skills', 'jc-16bit-arcade' ),
		'edit_item'                  => __( 'Edit Client Skill', 'jc-16bit-arcade' ),
		'view_item'                  => __( 'View Client Skill', 'jc-16bit-arcade' ),
		'update_item'                => __( 'Update Client Skill', 'jc-16bit-arcade' ),
		'add_new_item'               => __( 'Add New Client Skill', 'jc-16bit-arcade' ),
		'new_item_name'              => __( 'New Client Skill Name', 'jc-16bit-arcade' ),
		'search_items'               => __( 'Search Client Skills', 'jc-16bit-arcade' ),
		'popular_items'              => __( 'Popular Client Skills', 'jc-16bit-arcade' ),
		'separate_items_with_commas' => __( 'Separate client skills with commas', 'jc-16bit-arcade' ),
		'add_or_remove_items'        => __( 'Add or remove client skills', 'jc-16bit-arcade' ),
		'choose_from_most_used'      => __( 'Choose from the most used client skills', 'jc-16bit-arcade' ),
		'not_found'                  => __( 'No client skills found.', 'jc-16bit-arcade' ),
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
add_action( 'init', 'jc_16bit_arcade_register_client_skill_taxonomy' );

/**
 * Seed baseline client skills used by the Projects page.
 */
function jc_16bit_arcade_seed_client_skill_terms() {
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
add_action( 'init', 'jc_16bit_arcade_seed_client_skill_terms', 20 );

/**
 * Register the custom project block for selecting and rendering Client content.
 */
function jc_16bit_arcade_register_project_client_block() {
	$script_handle = 'jc-project-client-card-block';
	$script_url    = get_template_directory_uri() . '/assets/js/blocks/project-client-card.js';
	$script_ver    = jc_16bit_arcade_asset_version( 'assets/js/blocks/project-client-card.js' );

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
			'render_callback' => 'jc_16bit_arcade_render_project_client_block',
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
					'default' => __( 'View Project', 'jc-16bit-arcade' ),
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
add_action( 'init', 'jc_16bit_arcade_register_project_client_block', 30 );

/**
 * Render callback for the project client card block.
 *
 * @param array<string,mixed> $attributes Block attributes.
 * @return string
 */
function jc_16bit_arcade_render_project_client_block( $attributes ) {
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
			return '<div class="jc-project-client-card jc-project-client-card--placeholder"><p>' . esc_html__( 'Select a Client to render this block.', 'jc-16bit-arcade' ) . '</p></div>';
		}

		return '';
	}

	$client_title = get_the_title( $client_id );

	if ( '' === $title ) {
		$title = $client_title;
	}

	if ( '' === $action_label ) {
		$action_label = __( 'View Project', 'jc-16bit-arcade' );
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
		$image_markup = '<div class="jc-project-client-card__image-placeholder">' . esc_html__( 'No client image selected.', 'jc-16bit-arcade' ) . '</div>';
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
				<ul class="jc-project-client-card__skills" aria-label="<?php esc_attr_e( 'Client skills', 'jc-16bit-arcade' ); ?>">
					<?php foreach ( $skills as $skill ) : ?>
						<li class="jc-project-client-card__skill"><?php echo esc_html( $skill->name ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $action_url ) : ?>
				<a class="jc-btn jc-btn--sm jc-project-client-card__action" href="<?php echo esc_url( $action_url ); ?>"><?php echo esc_html( $action_label ); ?></a>
			<?php endif; ?>
		</div>
	</article>
	<?php

	return (string) ob_get_clean();
}

/**
 * Build a cache-busting version string for a theme asset.
 *
 * The theme version is hardcoded, so it never changes on deploy and browsers
 * keep serving stale CSS and JS. Keying the version to the file's modification
 * time busts the cache exactly when the file changes, and no more often.
 *
 * @param string $relative_path Theme-relative path, e.g. 'assets/css/style.min.css'.
 * @return string
 */
function jc_16bit_arcade_asset_version( $relative_path ) {
	$path = get_theme_file_path( $relative_path );

	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}

	return (string) wp_get_theme()->get( 'Version' );
}

function jc_16bit_arcade_assets() {
	wp_enqueue_style( 'jc-16bit-google-fonts', 'https://fonts.googleapis.com/css2?family=Ultra&family=Press+Start+2P&family=VT323&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;1,400&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600&display=swap', array(), null );
	wp_enqueue_style( 'jc-16bit-style', get_template_directory_uri() . '/assets/css/style.min.css', array( 'jc-16bit-google-fonts' ), jc_16bit_arcade_asset_version( 'assets/css/style.min.css' ) );
	wp_enqueue_style( 'jc-16bit-theme-arcade', get_template_directory_uri() . '/assets/css/theme-arcade.min.css', array( 'jc-16bit-style' ), jc_16bit_arcade_asset_version( 'assets/css/theme-arcade.min.css' ) );
	wp_enqueue_style( 'jc-16bit-theme-stripes', get_template_directory_uri() . '/assets/css/theme-stripes.min.css', array( 'jc-16bit-theme-arcade' ), jc_16bit_arcade_asset_version( 'assets/css/theme-stripes.min.css' ) );
	wp_enqueue_style( 'jc-16bit-theme-editorial', get_template_directory_uri() . '/assets/css/theme-editorial.min.css', array( 'jc-16bit-theme-stripes' ), jc_16bit_arcade_asset_version( 'assets/css/theme-editorial.min.css' ) );
	wp_enqueue_script( 'jc-16bit-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), jc_16bit_arcade_asset_version( 'assets/js/theme.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'jc_16bit_arcade_assets' );

/**
 * Keep WP preset text colors readable against the dark arcade theme in the editor.
 */
function jc_16bit_arcade_editor_palette_fixes() {
	$editor_css = '.editor-styles-wrapper{--wp--preset--color--base-3:#ff4fd8;}.editor-styles-wrapper .has-base-3-color{color:var(--wp--preset--color--base-3)!important;}';
	wp_add_inline_style( 'wp-edit-blocks', $editor_css );
}
add_action( 'enqueue_block_editor_assets', 'jc_16bit_arcade_editor_palette_fixes' );

/**
 * List the valid style schemes.
 *
 * @return string[]
 */
function jc_16bit_arcade_style_schemes() {
	return array( 'arcade', 'stripes', 'editorial' );
}

/**
 * Resolve the active style scheme with a safe default.
 *
 * @return string 'arcade', 'stripes', or 'editorial'.
 */
function jc_16bit_arcade_get_style_scheme() {
	$style_scheme = '';

	if ( isset( $_COOKIE['jc_style_scheme'] ) ) {
		$cookie_scheme = sanitize_key( wp_unslash( $_COOKIE['jc_style_scheme'] ) );
		if ( 'neon' === $cookie_scheme ) {
			$cookie_scheme = 'stripes';
		}

		if ( in_array( $cookie_scheme, jc_16bit_arcade_style_schemes(), true ) ) {
			$style_scheme = $cookie_scheme;
		}
	}

	if ( '' === $style_scheme ) {
		$style_scheme = 'editorial';
	}

	return $style_scheme;
}

function jc_16bit_arcade_body_classes( $classes ) {
	$style_scheme = jc_16bit_arcade_get_style_scheme();

	$classes[] = 'jc-16bit-theme';
	$classes[] = 'style-scheme-' . $style_scheme;

	if ( is_front_page() ) {
		$classes[] = 'is-theme-home';
	}

	return $classes;
}
add_filter( 'body_class', 'jc_16bit_arcade_body_classes' );

/**
 * Add icon markup to primary nav links via menu item CSS classes.
 *
 * @param string   $title Item title HTML.
 * @param WP_Post  $item  Menu item object.
 * @param stdClass $args  Nav menu args.
 * @param int      $depth Menu depth.
 * @return string
 */
function jc_16bit_arcade_nav_linkedin_icon( $title, $item, $args, $depth ) {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $title;
	}

	if ( false !== strpos( $title, 'jc-icon-external' ) || false !== strpos( $title, 'jc-external-icon' ) ) {
		return $title;
	}

	$item_classes = isset( $item->classes ) && is_array( $item->classes ) ? array_filter( $item->classes ) : array();

	if ( in_array( 'jc-menu-icon-download', $item_classes, true ) ) {
		return $title . jc_16bit_arcade_download_icon_markup();
	}

	if ( in_array( 'jc-menu-icon-external', $item_classes, true ) ) {
		return $title . jc_16bit_arcade_external_link_icon_markup();
	}

	return $title;
}
add_filter( 'nav_menu_item_title', 'jc_16bit_arcade_nav_linkedin_icon', 10, 4 );

/**
 * Add link attributes for icon-flagged primary nav items.
 *
 * @param array    $atts Link attributes.
 * @param WP_Post  $item Menu item object.
 * @param stdClass $args Nav menu args.
 * @param int      $depth Menu depth.
 * @return array
 */
function jc_16bit_arcade_primary_nav_link_attributes( $atts, $item, $args, $depth ) {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $atts;
	}

	$item_classes = isset( $item->classes ) && is_array( $item->classes ) ? array_filter( $item->classes ) : array();

	if ( in_array( 'jc-menu-icon-download', $item_classes, true ) ) {
		$atts['download'] = '';
	}

	if ( in_array( 'jc-menu-icon-external', $item_classes, true ) ) {
		$atts['target'] = '_blank';
		$atts['rel']    = 'noopener noreferrer';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'jc_16bit_arcade_primary_nav_link_attributes', 10, 4 );

function jc_16bit_arcade_humor_line( $scheme = 'arcade' ) {
	$stripes_lines = array(
		'Powered by WordPress, soft shadows, and the belief that beige can still party.',
		'Retro enough to own a record player, modern enough to cache aggressively.',
		'Carefully arranged with rounded corners and one very opinionated throw pillow.',
		'Please admire the earth tones while the pixels pretend to be mature.',
		'Designed somewhere between a mood board and a very productive coffee shop.',
	);

	$arcade_lines = array(
		'New challenge unlocked: Making deadlines look easy.',
		'Powered by coffee, curiosity, and occasional boss battles.',
		'Currently grinding side quests for better UX loot.',
		'No NPCs were harmed in the making of this portfolio.',
		'Please enjoy this handcrafted chaos in glorious pseudo-8K.',
	);

	$lines = 'stripes' === $scheme ? $stripes_lines : $arcade_lines;

	return $lines[ array_rand( $lines ) ];
}

function jc_16bit_arcade_post_count( $post_type = 'post' ) {
	$count = wp_count_posts( $post_type );
	if ( ! $count || ! isset( $count->publish ) ) {
		return 0;
	}

	return (int) $count->publish;
}

function jc_16bit_arcade_category_icon_svg( $slug ) {
	$key = sanitize_title( (string) $slug );

	switch ( $key ) {
		case 'wordpress':
		case 'wp':
				return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#21759b"/><circle cx="10" cy="10" r="7" fill="#fff"/><path d="M5.9 6.2h1.8l1.6 6.1 1.1-3.7h1.2l1.1 3.7 1.6-6.1h1.8l-2.5 8.3h-1.6l-1-3.2-1 3.2H8.4z" fill="#21759b"/></svg>';

		case 'javascript':
		case 'js':
			return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#f7df1e"/><rect x="4" y="4" width="12" height="12" rx="1" fill="#121212"/><path d="M8 7v4.8c0 1.2-.6 1.9-1.8 1.9-.6 0-1.1-.2-1.5-.5" fill="none" stroke="#f7df1e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9 7.2c-.9 0-1.5.4-1.5 1s.5.9 1.4 1.2c1.3.4 2.1 1 2.1 2.3 0 1.4-1.2 2.3-2.8 2.3-1.1 0-2.1-.4-2.7-1.2" fill="none" stroke="#f7df1e" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		case 'css':
		case 'css3':
			return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#0b3a7e"/><path d="M4 4h12l-1 10-5 2-5-2z" fill="#42a5f5"/><path d="M10 6v8l4-2 .6-6z" fill="#90caf9"/></svg>';

		case 'react':
			return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#102332"/><circle cx="10" cy="10" r="2" fill="#61dafb"/><ellipse cx="10" cy="10" rx="7" ry="3" fill="none" stroke="#61dafb" stroke-width="1.2"/><ellipse cx="10" cy="10" rx="7" ry="3" fill="none" stroke="#61dafb" stroke-width="1.2" transform="rotate(60 10 10)"/><ellipse cx="10" cy="10" rx="7" ry="3" fill="none" stroke="#61dafb" stroke-width="1.2" transform="rotate(120 10 10)"/></svg>';

		case 'php':
			return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#4f5b93"/><ellipse cx="10" cy="10" rx="7" ry="4" fill="#fff"/><rect x="5" y="9" width="2" height="2" fill="#4f5b93"/><rect x="8" y="9" width="2" height="2" fill="#4f5b93"/><rect x="11" y="9" width="2" height="2" fill="#4f5b93"/><rect x="14" y="9" width="1" height="2" fill="#4f5b93"/></svg>';

		default:
			return '<svg viewBox="0 0 20 20" class="jc-cats__icon" aria-hidden="true" focusable="false"><rect width="20" height="20" rx="3" fill="#5e35b1"/><rect x="4" y="6" width="12" height="9" fill="#d1c4e9"/><rect x="4" y="5" width="6" height="3" fill="#b39ddb"/></svg>';
	}
}

function jc_16bit_arcade_render_category_icons( $post_id = 0 ) {
	$post_id    = $post_id ? (int) $post_id : get_the_ID();
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) || is_wp_error( $categories ) ) {
		return;
	}

	echo '<ul class="jc-cats" aria-label="Post categories">';
	foreach ( $categories as $category ) {
		$chip_slug = sanitize_html_class( $category->slug );
		echo '<li class="jc-cats__chip jc-cats__chip--' . esc_attr( $chip_slug ) . '">';
		echo jc_16bit_arcade_category_icon_svg( $category->slug );
		echo '<span class="jc-cats__name">' . esc_html( $category->name ) . '</span>';
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Register per-category teaser image fields for each style scheme.
 */
function jc_16bit_arcade_register_category_teaser_image_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_jc_category_teaser_images',
			'title'                 => __( 'Teaser Images', 'jc-16bit-arcade' ),
			'fields'                => array(
				array(
					'key'           => 'field_jc_teaser_image_arcade',
					'label'         => __( 'Arcade Teaser Image', 'jc-16bit-arcade' ),
					'name'          => 'jc_teaser_image_arcade',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_jc_teaser_image_stripes',
					'label'         => __( 'Stripes Teaser Image', 'jc-16bit-arcade' ),
					'name'          => 'jc_teaser_image_stripes',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'           => 'field_jc_teaser_image_editorial',
					'label'         => __( 'Editorial Teaser Image', 'jc-16bit-arcade' ),
					'name'          => 'jc_teaser_image_editorial',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
					'instructions'  => __( 'Optional. Overrides the bundled Editorial illustration for this category.', 'jc-16bit-arcade' ),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'category',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => '',
		)
	);
}
add_action( 'acf/init', 'jc_16bit_arcade_register_category_teaser_image_fields' );

/**
 * Resolve a style-scheme teaser image URL for a category term.
 *
 * @param int    $term_id Category term ID.
 * @param string $scheme  Style scheme key.
 * @return string
 */
function jc_16bit_arcade_get_category_teaser_image_url( $term_id, $scheme ) {
	$term_id    = (int) $term_id;
	$field_name = 'jc_teaser_image_' . sanitize_key( $scheme );
	$image_id   = 0;

	if ( function_exists( 'get_field' ) ) {
		$acf_value = get_field( $field_name, 'category_' . $term_id );

		if ( is_numeric( $acf_value ) ) {
			$image_id = (int) $acf_value;
		} elseif ( is_array( $acf_value ) && isset( $acf_value['ID'] ) ) {
			$image_id = (int) $acf_value['ID'];
		} elseif ( is_array( $acf_value ) && isset( $acf_value['id'] ) ) {
			$image_id = (int) $acf_value['id'];
		} elseif ( is_string( $acf_value ) && filter_var( $acf_value, FILTER_VALIDATE_URL ) ) {
			return $acf_value;
		}
	}

	if ( ! $image_id ) {
		$meta_value = get_term_meta( $term_id, $field_name, true );

		if ( is_numeric( $meta_value ) ) {
			$image_id = (int) $meta_value;
		} elseif ( is_string( $meta_value ) && filter_var( $meta_value, FILTER_VALIDATE_URL ) ) {
			return $meta_value;
		}
	}

	if ( ! $image_id ) {
		return '';
	}

	$image_url = wp_get_attachment_image_url( $image_id, 'large' );

	return $image_url ? $image_url : '';
}

/** Prefer a small copy of the bundled Editorial art for cards, when available. */
function jc_16bit_arcade_get_category_art_path( $slug, $scheme, $is_teaser ) {
	$base = 'assets/img/catagories/';
	if ( 'editorial' === $scheme ) {
		$base .= 'editorial-';
		$slug  = 'artificial-intelligence' === $slug ? 'ai' : $slug;
		$thumb = $base . $slug . '-teaser.webp';
		if ( $is_teaser && file_exists( get_theme_file_path( $thumb ) ) ) {
			return $thumb;
		}
	}

	return $base . $slug . '.jpg';
}

/**
 * Resolve the image URL for a category under a given style scheme.
 *
 * @param WP_Term $primary Category term.
 * @param string  $scheme  Style scheme key ('arcade', 'stripes', or 'editorial').
 * @param bool    $is_teaser Whether to prefer thumbnail-sized artwork.
 * @return string
 */
function jc_16bit_arcade_resolve_category_image_url_for_scheme( $primary, $scheme, $is_teaser = true ) {
	$custom_url = jc_16bit_arcade_get_category_teaser_image_url( (int) $primary->term_id, $scheme );
	if ( $custom_url ) {
		return $custom_url;
	}

	$relative_path = jc_16bit_arcade_get_category_art_path( sanitize_title( $primary->slug ), $scheme, $is_teaser );
	$absolute_path = get_theme_file_path( $relative_path );

	if ( ! file_exists( $absolute_path ) ) {
		return '';
	}

	return get_theme_file_uri( $relative_path );
}

/**
 * List the category artwork a post may use in one scheme, in preference order.
 * Editorial offers every matching category in random order. Arcade and Stripes
 * lead with their first-category art or Tools fallback, followed by any other
 * categories with art of their own.
 *
 * @param WP_Term[] $categories Assigned categories.
 * @param string    $scheme     Style scheme.
 * @param bool      $is_teaser  Whether to prefer thumbnail-sized artwork.
 * @return array<int,array{slug:string,label:string,url:string}>
 */
function jc_16bit_arcade_get_category_image_options( $categories, $scheme, $is_teaser = true ) {
	$editorial = 'editorial' === $scheme;
	if ( $editorial ) {
		shuffle( $categories );
	}

	$fallback_url = get_theme_file_uri( jc_16bit_arcade_get_category_art_path( $editorial ? 'uncatagorized' : 'tools', $scheme, $is_teaser ) );
	$fallback     = array(
		'slug'  => $editorial ? 'uncategorized' : 'tools',
		'label' => $editorial ? __( 'Uncategorized', 'jc-16bit-arcade' ) : __( 'Tools', 'jc-16bit-arcade' ),
		'url'   => $fallback_url,
	);
	$options      = array();
	foreach ( array_values( $categories ) as $index => $category ) {
		$slug    = sanitize_title( $category->slug );
		$skipped = 'uncategorized' === $slug || ( $editorial && 'uncatagorized' === $slug );
		$url     = $skipped ? '' : jc_16bit_arcade_resolve_category_image_url_for_scheme( $category, $scheme, $is_teaser );

		if ( $url ) {
			$options[] = array(
				'slug'  => $slug,
				'label' => $category->name,
				'url'   => $url,
			);
		} elseif ( ! $editorial && 0 === $index ) {
			$options[] = $skipped ? $fallback : array(
				'slug'  => $slug,
				'label' => $category->name,
				'url'   => $fallback_url,
			);
		}
	}

	return $options ? $options : array( $fallback );
}

/**
 * Get the active image plus the alternatives for live scheme switching.
 *
 * Each scheme prefers an image not in `$used`. `unused_schemes` tells the
 * caller which schemes can show this post without repeating artwork.
 * The caller records the chosen URLs only for schemes that include the post.
 *
 * @param int                          $post_id   Post ID.
 * @param bool                         $is_teaser Whether to prefer thumbnail-sized artwork.
 * @param array<string,string[]>       $used      Image URLs already shown, keyed by scheme.
 * @return array{slug:string,label:string,url:string,urls:array<string,string>,labels:array<string,string>,unused_schemes:string[]}
 */
function jc_16bit_arcade_get_post_category_image( $post_id = 0, $is_teaser = true, $used = array() ) {
	$categories     = get_the_category( $post_id ?: get_the_ID() );
	$active         = jc_16bit_arcade_get_style_scheme();
	$images         = array();
	$unused_schemes = array();
	foreach ( jc_16bit_arcade_style_schemes() as $scheme ) {
		$options = jc_16bit_arcade_get_category_image_options( $categories, $scheme, $is_teaser );
		$shown   = isset( $used[ $scheme ] ) ? $used[ $scheme ] : array();
		$unused  = array_values(
			array_filter(
				$options,
				function ( $option ) use ( $shown ) {
					return ! in_array( $option['url'], $shown, true );
				}
			)
		);

		if ( $unused ) {
			$unused_schemes[] = $scheme;
		}

		$images[ $scheme ] = $unused ? $unused[0] : $options[0];
	}

	$image                   = $images[ $active ];
	$image['urls']           = wp_list_pluck( $images, 'url' );
	$image['labels']         = wp_list_pluck( $images, 'label' );
	$image['unused_schemes'] = $unused_schemes;
	return $image;
}

/** Render a category illustration with its scheme-specific sources and text alternatives. */
function jc_16bit_arcade_render_category_image( $image, $is_hero = false ) {
	echo '<img src="' . esc_url( $image['url'] ) . '" alt="' . esc_attr( $image['label'] ) . '" decoding="async"';
	echo $is_hero ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"';
	foreach ( $image['urls'] as $scheme => $url ) {
		echo ' data-style-scheme-src-' . esc_attr( $scheme ) . '="' . esc_url( $url ) . '"';
		echo ' data-style-scheme-alt-' . esc_attr( $scheme ) . '="' . esc_attr( $image['labels'][ $scheme ] ) . '"';
	}
	echo ' />';
}

/**
 * Render the category image as a link to the post.
 *
 * @param int        $post_id Post ID.
 * @param array|null $image   Optional image already chosen for this post.
 */
function jc_16bit_arcade_render_post_card_image( $post_id = 0, $image = null ) {
	$image = $image ?: jc_16bit_arcade_get_post_category_image( $post_id );

	printf(
		'<a class="jc-card__thumb jc-card__thumb--category jc-card__thumb--%s" href="%s" aria-label="%s">',
		esc_attr( $image['slug'] ),
		esc_url( get_permalink( $post_id ) ),
		esc_attr( wp_strip_all_tags( get_the_title( $post_id ) ) )
	);
	jc_16bit_arcade_render_category_image( $image );
	echo '</a>';
}

/**
 * Render the category image as a full-width hero for single posts.
 *
 * @param int $post_id Post ID.
 */
function jc_16bit_arcade_render_single_post_hero( $post_id = 0 ) {
	$image = jc_16bit_arcade_get_post_category_image( $post_id, false );

	echo '<figure class="jc-single-post__hero jc-single-post__hero--' . esc_attr( $image['slug'] ) . '">';
	jc_16bit_arcade_render_category_image( $image, true );
	echo '</figure>';
}

/**
 * Get the adjacent blog post, wrapping around the ends of the list.
 *
 * @param string $direction Either 'next' or 'previous'.
 * @return WP_Post|null
 */
function jc_16bit_arcade_get_adjacent_post( $direction = 'next' ) {
	$is_previous = ( 'previous' === $direction );
	$adjacent    = $is_previous ? get_previous_post() : get_next_post();

	if ( $adjacent instanceof WP_Post ) {
		return $adjacent;
	}

	$wrapped = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'orderby'          => 'date',
			'order'            => $is_previous ? 'DESC' : 'ASC',
			'exclude'          => array( get_the_ID() ),
			'suppress_filters' => false,
		)
	);

	return $wrapped ? $wrapped[0] : null;
}

/**
 * Get the adjacent client project, wrapping around the ends of the list.
 *
 * Wrapping keeps the project tour from dead-ending on the first and last
 * entries. Returns null only when there is no other published client.
 *
 * @param string $direction Either 'next' or 'previous'.
 * @return WP_Post|null
 */
function jc_16bit_arcade_get_adjacent_client( $direction = 'next' ) {
	$is_previous = ( 'previous' === $direction );
	$adjacent    = $is_previous ? get_previous_post() : get_next_post();

	if ( $adjacent instanceof WP_Post ) {
		return $adjacent;
	}

	// At one end of the list, so wrap to the opposite end.
	$wrapped = get_posts(
		array(
			'post_type'        => 'client',
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'orderby'          => 'date',
			'order'            => $is_previous ? 'DESC' : 'ASC',
			'exclude'          => array( get_the_ID() ),
			'suppress_filters' => false,
		)
	);

	return $wrapped ? $wrapped[0] : null;
}
