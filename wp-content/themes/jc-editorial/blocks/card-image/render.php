<?php
/**
 * Card Image block.
 *
 * Card variant: a linked thumbnail. Hero variant: a large, unlinked figure for single views.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 * @package editorial
 */

$editorial_post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
if ( ! $editorial_post_id ) {
	return;
}

$editorial_is_hero = isset( $attributes['variant'] ) && 'hero' === $attributes['variant'];
$editorial_img_atts = array(
	'decoding' => 'async',
	'loading'  => $editorial_is_hero ? 'eager' : 'lazy',
);

if ( $editorial_is_hero ) {
	$editorial_img_atts['fetchpriority'] = 'high';
}

if ( 'client' === get_post_type( $editorial_post_id ) ) {
	$editorial_modifier = 'client';
	$editorial_image    = $editorial_is_hero
		? get_the_post_thumbnail( $editorial_post_id, 'full', $editorial_img_atts )
		: editorial_get_client_teaser_image( $editorial_post_id );
} else {
	$editorial_art      = editorial_get_post_category_image( $editorial_post_id, ! $editorial_is_hero );
	$editorial_modifier = $editorial_art['slug'];
	$editorial_image    = $editorial_art['url'] ? sprintf(
		'<img src="%s" alt="%s" decoding="async" loading="%s"%s />',
		esc_url( $editorial_art['url'] ),
		esc_attr( $editorial_art['label'] ),
		esc_attr( $editorial_img_atts['loading'] ),
		$editorial_is_hero ? ' fetchpriority="high"' : ''
	) : '';
}

if ( ! $editorial_image ) {
	return;
}

$editorial_class = sprintf(
	'editorial-card-image editorial-card-image--%s editorial-card-image--%s',
	$editorial_is_hero ? 'hero' : 'card',
	sanitize_html_class( $editorial_modifier )
);

if ( $editorial_is_hero ) {
	printf(
		'<figure %s>%s</figure>',
		get_block_wrapper_attributes( array( 'class' => $editorial_class ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$editorial_image // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
	return;
}

// The title link beside the card is the accessible link, so this duplicate is hidden from assistive tech.
printf(
	'<a %s href="%s" tabindex="-1" aria-hidden="true">%s</a>',
	get_block_wrapper_attributes( array( 'class' => $editorial_class ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	esc_url( get_permalink( $editorial_post_id ) ),
	$editorial_image // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
);
