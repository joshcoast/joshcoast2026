<?php
/**
 * Category illustrations for post cards and single-post heroes.
 *
 * Each category can have bundled art in assets/img/categories/{slug}.jpg, plus a smaller
 * {slug}-teaser.webp for cards. A category's `jc_teaser_image_editorial` term meta (or the
 * ACF field of the same name) overrides the bundled art.
 *
 * @package editorial
 */

/**
 * Get a category's uploaded override image URL, if it has one.
 *
 * @param int $term_id Category term ID.
 * @return string
 */
function editorial_get_category_override_url( $term_id ) {
	$value = function_exists( 'get_field' ) ? get_field( 'jc_teaser_image_editorial', 'category_' . $term_id ) : '';

	if ( ! $value ) {
		$value = get_term_meta( $term_id, 'jc_teaser_image_editorial', true );
	}

	if ( is_array( $value ) ) {
		$value = isset( $value['ID'] ) ? $value['ID'] : ( isset( $value['id'] ) ? $value['id'] : 0 );
	}

	if ( is_numeric( $value ) && (int) $value ) {
		return (string) wp_get_attachment_image_url( (int) $value, 'large' );
	}

	return is_string( $value ) && filter_var( $value, FILTER_VALIDATE_URL ) ? $value : '';
}

/**
 * Get the bundled art URL for a category slug.
 *
 * @param string $slug      Category slug.
 * @param bool   $is_teaser Prefer the small card version.
 * @return string Empty when there is no art for the slug.
 */
function editorial_get_bundled_category_art_url( $slug, $is_teaser ) {
	$slug = 'artificial-intelligence' === $slug ? 'ai' : $slug;
	$base = 'assets/img/categories/' . $slug;

	foreach ( $is_teaser ? array( '-teaser.webp', '.jpg' ) : array( '.jpg' ) as $suffix ) {
		if ( file_exists( get_theme_file_path( $base . $suffix ) ) ) {
			return get_theme_file_uri( $base . $suffix );
		}
	}

	return '';
}

/**
 * Pick a category illustration for a post.
 *
 * Categories are tried in random order. Within one page load, art that has already been
 * shown is skipped when the post has another option, so a list of cards doesn't repeat images.
 *
 * @param int  $post_id   Post ID.
 * @param bool $is_teaser Prefer the small card version.
 * @return array{slug:string,label:string,url:string}
 */
function editorial_get_post_category_image( $post_id, $is_teaser = true ) {
	static $shown = array();

	$options    = array();
	$categories = get_the_category( $post_id );
	shuffle( $categories );

	foreach ( $categories as $category ) {
		$slug = sanitize_title( $category->slug );
		if ( 'uncategorized' === $slug ) {
			continue;
		}

		$url = editorial_get_category_override_url( (int) $category->term_id );
		$url = $url ? $url : editorial_get_bundled_category_art_url( $slug, $is_teaser );
		if ( $url ) {
			$options[] = array(
				'slug'  => $slug,
				'label' => $category->name,
				'url'   => $url,
			);
		}
	}

	if ( ! $options ) {
		$options[] = array(
			'slug'  => 'uncategorized',
			'label' => __( 'Uncategorized', 'editorial' ),
			'url'   => editorial_get_bundled_category_art_url( 'uncategorized', $is_teaser ),
		);
	}

	$choice = $options[0];
	foreach ( $options as $option ) {
		if ( ! in_array( $option['url'], $shown, true ) ) {
			$choice = $option;
			break;
		}
	}

	$shown[] = $choice['url'];

	return $choice;
}

/*
 * The WP Blog Category Filter plugin (the Notes page) asks the theme for post art through this
 * function name, a hook left over from the classic theme. Answering it here keeps the plugin
 * from falling back to an image path this theme doesn't have.
 */
if ( ! function_exists( 'jc_16bit_arcade_get_post_category_image' ) ) {
	/**
	 * Category art for the blog filter plugin's cards.
	 *
	 * @param int $post_id Post ID.
	 * @return array{slug:string,label:string,url:string}
	 */
	function jc_16bit_arcade_get_post_category_image( $post_id ) {
		return editorial_get_post_category_image( (int) $post_id );
	}
}
