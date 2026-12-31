<?php
/**
 * Settings → Cookie Notice.
 *
 * @package JC_Cookie_Notice
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the option and its fields.
 */
function jc_cookie_notice_register_settings() {
	register_setting(
		'jc_cookie_notice',
		JC_COOKIE_NOTICE_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'jc_cookie_notice_sanitize',
			'default'           => jc_cookie_notice_defaults(),
		)
	);

	add_settings_section( 'jc_cookie_notice_main', '', '__return_false', 'jc-cookie-notice' );

	$fields = array(
		'enabled'      => __( 'Show the notice', 'jc-cookie-notice' ),
		'title'        => __( 'Window title', 'jc-cookie-notice' ),
		'message'      => __( 'Message', 'jc-cookie-notice' ),
		'button_label' => __( 'Dismiss button', 'jc-cookie-notice' ),
		'show_monster' => __( 'Cookie monster', 'jc-cookie-notice' ),
	);

	foreach ( $fields as $key => $label ) {
		$is_checkbox = in_array( $key, array( 'enabled', 'show_monster' ), true );

		add_settings_field(
			'jc_cookie_notice_' . $key,
			$label,
			'jc_cookie_notice_render_field',
			'jc-cookie-notice',
			'jc_cookie_notice_main',
			$is_checkbox
				? array( 'key' => $key )
				: array(
					'key'       => $key,
					'label_for' => 'jc_cookie_notice_' . $key,
				)
		);
	}
}
add_action( 'admin_init', 'jc_cookie_notice_register_settings' );

/**
 * Sanitize the submitted settings. Empty text fields fall back to the defaults.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function jc_cookie_notice_sanitize( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = jc_cookie_notice_defaults();

	$title   = isset( $input['title'] ) ? sanitize_text_field( $input['title'] ) : '';
	$message = isset( $input['message'] ) ? trim( wp_kses( $input['message'], jc_cookie_notice_allowed_html() ) ) : '';
	$button  = isset( $input['button_label'] ) ? sanitize_text_field( $input['button_label'] ) : '';

	return array(
		'enabled'      => empty( $input['enabled'] ) ? 0 : 1,
		'title'        => '' !== $title ? $title : $defaults['title'],
		'message'      => '' !== $message ? $message : $defaults['message'],
		'button_label' => '' !== $button ? $button : $defaults['button_label'],
		'show_monster' => empty( $input['show_monster'] ) ? 0 : 1,
	);
}

/**
 * Render one settings field.
 *
 * @param array $args Field args.
 */
function jc_cookie_notice_render_field( $args ) {
	$settings = jc_cookie_notice_get_settings();
	$key      = $args['key'];
	$id       = 'jc_cookie_notice_' . $key;
	$name     = JC_COOKIE_NOTICE_OPTION . '[' . $key . ']';

	switch ( $key ) {
		case 'enabled':
		case 'show_monster':
			$text = 'enabled' === $key
				? __( 'Show the notice on the front end', 'jc-cookie-notice' )
				: __( 'Show the text cookie monster', 'jc-cookie-notice' );
			printf(
				'<label><input type="checkbox" name="%1$s" value="1" %2$s /> %3$s</label>',
				esc_attr( $name ),
				checked( $settings[ $key ], 1, false ),
				esc_html( $text )
			);
			break;

		case 'message':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( $settings['message'] )
			);
			echo '<p class="description">' . esc_html__( 'Allowed tags: a, strong, em, code, br. Changing the message or button label shows the notice again to visitors who dismissed it.', 'jc-cookie-notice' ) . '</p>';
			break;

		default:
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $settings[ $key ] )
			);
	}
}

/**
 * Add the page under Settings.
 */
function jc_cookie_notice_add_settings_page() {
	add_options_page(
		__( 'Cookie Notice', 'jc-cookie-notice' ),
		__( 'Cookie Notice', 'jc-cookie-notice' ),
		'manage_options',
		'jc-cookie-notice',
		'jc_cookie_notice_render_settings_page'
	);
}
add_action( 'admin_menu', 'jc_cookie_notice_add_settings_page' );

/**
 * Render the settings page.
 */
function jc_cookie_notice_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p><?php esc_html_e( 'A small terminal-style note fixed to the bottom right of every page. When a visitor dismisses it, the choice is remembered in their browser’s local storage, not in a cookie.', 'jc-cookie-notice' ); ?></p>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'jc_cookie_notice' );
			do_settings_sections( 'jc-cookie-notice' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
