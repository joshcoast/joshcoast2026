<?php
/**
 * Plugin Name: JC Cookie Notice
 * Description: A tiny, dismissable terminal-style note (with a text cookie monster) saying the site doesn't use third-party cookies. Edit it under Settings → Cookie Notice.
 * Version: 1.1.1
 * Author: Josh Coast
 * Text Domain: jc-cookie-notice
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI: false
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JC_COOKIE_NOTICE_VERSION', '1.1.1' );
define( 'JC_COOKIE_NOTICE_OPTION', 'jc_cookie_notice' );

/**
 * Default settings, used until the settings page is saved.
 *
 * @return array
 */
function jc_cookie_notice_defaults() {
	return array(
		'enabled'      => 1,
		'title'        => 'cookies.txt',
		'message'      => 'No third-party cookies here. No trackers, no ads, nothing sold. The only cookie on this site is the one I’m eating.',
		'button_label' => 'ok, nom nom',
		'show_monster' => 1,
	);
}

/**
 * Saved settings merged over the defaults.
 *
 * @return array
 */
function jc_cookie_notice_get_settings() {
	$saved = get_option( JC_COOKIE_NOTICE_OPTION, array() );

	return wp_parse_args( is_array( $saved ) ? $saved : array(), jc_cookie_notice_defaults() );
}

/**
 * Tags allowed in the message: enough for a link or a bit of emphasis.
 *
 * @return array
 */
function jc_cookie_notice_allowed_html() {
	return array(
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
		),
		'strong' => array(),
		'em'     => array(),
		'code'   => array(),
		'br'     => array(),
	);
}

require_once plugin_dir_path( __FILE__ ) . 'includes/settings.php';

/**
 * Enqueue the notice assets on the front end.
 */
function jc_cookie_notice_enqueue_assets() {
	if ( ! jc_cookie_notice_get_settings()['enabled'] ) {
		return;
	}

	$url = plugin_dir_url( __FILE__ );

	wp_enqueue_style( 'jc-cookie-notice', $url . 'assets/css/cookie-notice.css', array(), JC_COOKIE_NOTICE_VERSION );
	wp_enqueue_script(
		'jc-cookie-notice',
		$url . 'assets/js/cookie-notice.js',
		array(),
		JC_COOKIE_NOTICE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'jc_cookie_notice_enqueue_assets' );

/**
 * Print the notice. It starts hidden; the script reveals it unless this exact message was dismissed.
 */
function jc_cookie_notice_render() {
	$settings = jc_cookie_notice_get_settings();

	if ( ! $settings['enabled'] ) {
		return;
	}

	$message = wp_kses( $settings['message'], jc_cookie_notice_allowed_html() );

	// Dismissal is stored per message, so editing the message shows it to everyone again.
	$dismiss_key = 'jcCookieNotice:' . substr( md5( $message . '|' . $settings['button_label'] ), 0, 10 );

	$monster = implode(
		"\n",
		array(
			'  .-(o)(o)-.',
			' (  .----.  )',
			'  \\ \'----\' /',
			'   \'------\'',
		)
	);
	?>
	<aside class="jc-cookie-notice" aria-label="<?php esc_attr_e( 'Cookie notice', 'jc-cookie-notice' ); ?>" data-dismiss-key="<?php echo esc_attr( $dismiss_key ); ?>" hidden>
		<div class="jc-cookie-notice__bar">
			<span class="jc-cookie-notice__lights" aria-hidden="true">
				<span class="jc-cookie-notice__light jc-cookie-notice__light--close"></span>
				<span class="jc-cookie-notice__light jc-cookie-notice__light--min"></span>
				<span class="jc-cookie-notice__light jc-cookie-notice__light--max"></span>
			</span>
			<span class="jc-cookie-notice__title"><?php echo esc_html( $settings['title'] ); ?></span>
			<button type="button" class="jc-cookie-notice__close" data-cookie-notice-dismiss aria-label="<?php esc_attr_e( 'Dismiss cookie notice', 'jc-cookie-notice' ); ?>">
				<svg class="jc-cookie-notice__close-icon" viewBox="0 0 16 16" width="12" height="12" aria-hidden="true" focusable="false">
					<path d="M3 3l10 10M13 3L3 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none" />
				</svg>
			</button>
		</div>
		<div class="jc-cookie-notice__body">
			<p class="jc-cookie-notice__line" aria-hidden="true"><span class="jc-cookie-notice__prompt">$</span> cat <?php echo esc_html( $settings['title'] ); ?></p>
			<?php if ( $settings['show_monster'] ) : ?>
				<div class="jc-cookie-notice__art" aria-hidden="true">
					<pre class="jc-cookie-notice__monster"><?php echo esc_html( $monster ); ?></pre>
					<span class="jc-cookie-notice__cookie">(::)</span>
				</div>
			<?php endif; ?>
			<p class="jc-cookie-notice__message"><?php echo $message; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Passed through wp_kses above. ?></p>
			<p class="jc-cookie-notice__line jc-cookie-notice__line--input">
				<span class="jc-cookie-notice__prompt" aria-hidden="true">$</span>
				<button type="button" class="jc-cookie-notice__button" data-cookie-notice-dismiss><?php echo esc_html( $settings['button_label'] ); ?></button><span class="jc-cookie-notice__cursor" aria-hidden="true"></span>
			</p>
		</div>
	</aside>
	<?php
}
add_action( 'wp_footer', 'jc_cookie_notice_render' );

/**
 * Add a Settings link on the Plugins screen.
 *
 * @param array $links Plugin action links.
 * @return array
 */
function jc_cookie_notice_action_links( $links ) {
	array_unshift(
		$links,
		sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=jc-cookie-notice' ) ), esc_html__( 'Settings', 'jc-cookie-notice' ) )
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'jc_cookie_notice_action_links' );
