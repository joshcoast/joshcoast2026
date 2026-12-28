<?php
/**
 * Brand Mark block.
 *
 * @var array $attributes Block attributes.
 * @package editorial
 */

$editorial_label      = isset( $attributes['label'] ) ? (string) $attributes['label'] : '';
$editorial_show_label = ! empty( $attributes['showLabel'] ) && '' !== $editorial_label;
$editorial_is_link    = ! empty( $attributes['isLink'] );
$editorial_size       = isset( $attributes['size'] ) && 'small' === $attributes['size'] ? 'small' : 'default';
$editorial_tag        = $editorial_is_link ? 'a' : 'span';

$editorial_extra = array( 'class' => 'editorial-brand-mark editorial-brand-mark--' . $editorial_size );
if ( $editorial_is_link ) {
	$editorial_extra['href'] = home_url( '/' );
	if ( is_front_page() ) {
		$editorial_extra['aria-current'] = 'page';
	}
	if ( ! $editorial_show_label ) {
		$editorial_extra['aria-label'] = $editorial_label ? $editorial_label : get_bloginfo( 'name' );
	}
}
?>
<<?php echo $editorial_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo get_block_wrapper_attributes( $editorial_extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<span class="editorial-brand-mark__mark" aria-hidden="true"><?php echo file_get_contents( __DIR__ . '/mark.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents ?></span>
	<?php if ( $editorial_show_label ) : ?>
		<span class="editorial-brand-mark__label"><?php echo esc_html( $editorial_label ); ?></span>
	<?php endif; ?>
</<?php echo $editorial_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
