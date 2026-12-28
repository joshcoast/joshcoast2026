<?php
/**
 * Homepage reference order and its admin screen.
 *
 * @package editorial
 */

function editorial_query_references() {
	return new WP_Query(
		array(
			'post_type'      => 'jc_reference',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

function editorial_reference_order_menu() {
	$hook = add_submenu_page(
		'edit.php?post_type=jc_reference',
		__( 'Reorder References', 'editorial' ),
		__( 'Reorder', 'editorial' ),
		'edit_others_posts',
		'jc-reference-order',
		'editorial_render_reference_order'
	);

	if ( $hook ) {
		add_action(
			"load-{$hook}",
			static function () {
				add_action( 'admin_enqueue_scripts', 'editorial_reference_order_assets' );
			}
		);
	}
}
add_action( 'admin_menu', 'editorial_reference_order_menu' );

function editorial_reference_order_assets() {
	$asset = 'assets/js/reference-order.js';
	wp_enqueue_script(
		'jc-reference-order',
		get_template_directory_uri() . '/' . $asset,
		array( 'jquery-ui-sortable', 'wp-a11y', 'wp-i18n' ),
		editorial_asset_version( $asset ),
		true
	);
	wp_set_script_translations( 'jc-reference-order', 'editorial' );
}

function editorial_render_reference_order() {
	$references = editorial_query_references()->posts;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Reorder References', 'editorial' ); ?></h1>
		<?php if ( isset( $_GET['order-saved'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Reference order saved.', 'editorial' ); ?></p></div>
		<?php endif; ?>

		<?php if ( count( $references ) < 2 ) : ?>
			<p><?php esc_html_e( 'Publish at least two references to change their homepage order.', 'editorial' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'Drag the handles or use the Move up and Move down buttons, then save the order. This list shows only published references, in the order they appear on the homepage.', 'editorial' ); ?></p>
			<p class="hide-if-js"><?php esc_html_e( 'Enable JavaScript to reorder this list, or use the Order field when editing an individual reference.', 'editorial' ); ?></p>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="jc_save_reference_order" />
				<?php wp_nonce_field( 'jc_save_reference_order' ); ?>
				<ol class="jc-reference-order">
					<?php foreach ( $references as $reference ) : ?>
						<?php $title = _draft_or_post_title( $reference->ID ); ?>
						<li class="jc-reference-order__item">
							<input type="hidden" name="reference_ids[]" value="<?php echo esc_attr( $reference->ID ); ?>" />
							<span class="jc-reference-order__handle dashicons dashicons-menu hide-if-no-js" aria-hidden="true"></span>
							<strong class="jc-reference-order__title"><?php echo esc_html( $title ); ?></strong>
							<button type="button" class="button jc-reference-order__up hide-if-no-js" aria-label="<?php echo esc_attr( sprintf( __( 'Move up: %s', 'editorial' ), $title ) ); ?>"><?php esc_html_e( 'Move up', 'editorial' ); ?></button>
							<button type="button" class="button jc-reference-order__down hide-if-no-js" aria-label="<?php echo esc_attr( sprintf( __( 'Move down: %s', 'editorial' ), $title ) ); ?>"><?php esc_html_e( 'Move down', 'editorial' ); ?></button>
						</li>
					<?php endforeach; ?>
				</ol>
				<div class="hide-if-no-js"><?php submit_button( __( 'Save order', 'editorial' ) ); ?></div>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

function editorial_save_reference_order() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( esc_html__( 'You cannot reorder references.', 'editorial' ), '', array( 'response' => 403, 'back_link' => true ) );
	}

	check_admin_referer( 'jc_save_reference_order' );

	$submitted = isset( $_POST['reference_ids'] ) && is_array( $_POST['reference_ids'] )
		? wp_unslash( $_POST['reference_ids'] )
		: array();
	$ids = array();
	foreach ( $submitted as $id ) {
		if ( ! is_string( $id ) || ! ctype_digit( $id ) || (string) (int) $id !== $id ) {
			wp_die( esc_html__( 'Invalid reference order. Go back and try again.', 'editorial' ), '', array( 'response' => 400, 'back_link' => true ) );
		}
		$ids[] = (int) $id;
	}

	$references = editorial_query_references()->posts;
	$current_ids = wp_list_pluck( $references, 'ID' );
	if ( count( $ids ) < 2 || count( $ids ) !== count( $current_ids ) || array_diff( $current_ids, $ids ) ) {
		wp_die( esc_html__( 'The list of published references has changed. Reload the Reorder screen and try again.', 'editorial' ), '', array( 'response' => 409, 'back_link' => true ) );
	}

	foreach ( $ids as $id ) {
		if ( ! current_user_can( 'edit_post', $id ) ) {
			wp_die( esc_html__( 'You cannot edit one or more of these references.', 'editorial' ), '', array( 'response' => 403, 'back_link' => true ) );
		}
	}

	$by_id = array_column( $references, null, 'ID' );
	foreach ( $ids as $position => $id ) {
		if ( (int) $by_id[ $id ]->menu_order === $position ) {
			continue;
		}

		$result = wp_update_post( array( 'ID' => $id, 'menu_order' => $position ), true );
		if ( is_wp_error( $result ) || ! $result ) {
			wp_die( esc_html__( 'Could not save the full reference order. Reload the Reorder screen to review the current order before trying again.', 'editorial' ), '', array( 'response' => 500, 'back_link' => true ) );
		}
	}

	wp_safe_redirect( admin_url( 'edit.php?post_type=jc_reference&page=jc-reference-order&order-saved=1' ) );
	exit;
}
add_action( 'admin_post_jc_save_reference_order', 'editorial_save_reference_order' );
