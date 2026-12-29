<?php
/**
 * Call posts "Notes" in the admin.
 *
 * Only the labels change. The post type is still `post`, so permalinks,
 * queries, REST routes and existing links are untouched.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Relabel the built-in post type.
 *
 * @param object $labels Post type labels.
 * @return object
 */
function wp_blog_filter_notes_labels( $labels ) {
	$notes = array(
		'name'                     => _x( 'Notes', 'post type general name', 'wp-blog-category-filter' ),
		'singular_name'            => _x( 'Note', 'post type singular name', 'wp-blog-category-filter' ),
		'add_new'                  => __( 'Add New Note', 'wp-blog-category-filter' ),
		'add_new_item'             => __( 'Add New Note', 'wp-blog-category-filter' ),
		'edit_item'                => __( 'Edit Note', 'wp-blog-category-filter' ),
		'new_item'                 => __( 'New Note', 'wp-blog-category-filter' ),
		'view_item'                => __( 'View Note', 'wp-blog-category-filter' ),
		'view_items'               => __( 'View Notes', 'wp-blog-category-filter' ),
		'search_items'             => __( 'Search Notes', 'wp-blog-category-filter' ),
		'not_found'                => __( 'No notes found.', 'wp-blog-category-filter' ),
		'not_found_in_trash'       => __( 'No notes found in Trash.', 'wp-blog-category-filter' ),
		'all_items'                => __( 'All Notes', 'wp-blog-category-filter' ),
		'archives'                 => __( 'Note Archives', 'wp-blog-category-filter' ),
		'attributes'               => __( 'Note Attributes', 'wp-blog-category-filter' ),
		'insert_into_item'         => __( 'Insert into note', 'wp-blog-category-filter' ),
		'uploaded_to_this_item'    => __( 'Uploaded to this note', 'wp-blog-category-filter' ),
		'filter_items_list'        => __( 'Filter notes list', 'wp-blog-category-filter' ),
		'items_list_navigation'    => __( 'Notes list navigation', 'wp-blog-category-filter' ),
		'items_list'               => __( 'Notes list', 'wp-blog-category-filter' ),
		'item_published'           => __( 'Note published.', 'wp-blog-category-filter' ),
		'item_published_privately' => __( 'Note published privately.', 'wp-blog-category-filter' ),
		'item_reverted_to_draft'   => __( 'Note reverted to draft.', 'wp-blog-category-filter' ),
		'item_trashed'             => __( 'Note trashed.', 'wp-blog-category-filter' ),
		'item_scheduled'           => __( 'Note scheduled.', 'wp-blog-category-filter' ),
		'item_updated'             => __( 'Note updated.', 'wp-blog-category-filter' ),
		'item_link'                => _x( 'Note Link', 'navigation link block title', 'wp-blog-category-filter' ),
		'item_link_description'    => _x( 'A link to a note.', 'navigation link block description', 'wp-blog-category-filter' ),
		'menu_name'                => _x( 'Notes', 'admin menu', 'wp-blog-category-filter' ),
		'name_admin_bar'           => _x( 'Note', 'add new from admin bar', 'wp-blog-category-filter' ),
	);

	foreach ( $notes as $key => $value ) {
		$labels->$key = $value;
	}

	return $labels;
}
add_filter( 'post_type_labels_post', 'wp_blog_filter_notes_labels' );

/**
 * Relabel the classic-editor save messages, which core hard-codes.
 *
 * @param array<string,array<int,string>> $messages Messages keyed by post type.
 * @return array<string,array<int,string>>
 */
function wp_blog_filter_notes_updated_messages( $messages ) {
	if ( isset( $messages['post'] ) ) {
		foreach ( $messages['post'] as $i => $message ) {
			// Swap the word only in visible text, never inside tags or URLs.
			$parts = preg_split( '/(<[^>]*>)/', (string) $message, -1, PREG_SPLIT_DELIM_CAPTURE );
			foreach ( $parts as $j => $part ) {
				if ( '' !== $part && '<' !== $part[0] ) {
					$parts[ $j ] = preg_replace( array( '/\bPost\b/', '/\bpost\b/' ), array( 'Note', 'note' ), $part );
				}
			}
			$messages['post'][ $i ] = implode( '', $parts );
		}
	}

	return $messages;
}
add_filter( 'post_updated_messages', 'wp_blog_filter_notes_updated_messages' );

/**
 * Relabel the bulk action notices on the Notes list.
 *
 * @param array<string,array<string,string>> $messages Messages keyed by post type.
 * @param array<string,int>                  $counts   Item counts per action.
 * @return array<string,array<string,string>>
 */
function wp_blog_filter_notes_bulk_messages( $messages, $counts ) {
	$messages['post'] = array(
		/* translators: %s: Number of notes. */
		'updated'   => _n( '%s note updated.', '%s notes updated.', $counts['updated'], 'wp-blog-category-filter' ),
		'locked'    => 1 === $counts['locked'] ? __( '1 note not updated, somebody is editing it.', 'wp-blog-category-filter' ) :
			/* translators: %s: Number of notes. */
			_n( '%s note not updated, somebody is editing it.', '%s notes not updated, somebody is editing them.', $counts['locked'], 'wp-blog-category-filter' ),
		/* translators: %s: Number of notes. */
		'deleted'   => _n( '%s note permanently deleted.', '%s notes permanently deleted.', $counts['deleted'], 'wp-blog-category-filter' ),
		/* translators: %s: Number of notes. */
		'trashed'   => _n( '%s note moved to the Trash.', '%s notes moved to the Trash.', $counts['trashed'], 'wp-blog-category-filter' ),
		/* translators: %s: Number of notes. */
		'untrashed' => _n( '%s note restored from the Trash.', '%s notes restored from the Trash.', $counts['untrashed'], 'wp-blog-category-filter' ),
	);

	return $messages;
}
add_filter( 'bulk_post_updated_messages', 'wp_blog_filter_notes_bulk_messages', 10, 2 );
