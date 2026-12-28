<?php
/**
 * Previous / Next Cards block.
 *
 * @var WP_Block $block Block instance.
 * @package editorial
 */

$editorial_post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
$editorial_current = $editorial_post_id ? get_post( $editorial_post_id ) : null;

if ( ! $editorial_current ) {
	return;
}

$editorial_is_client = 'client' === $editorial_current->post_type;
$editorial_labels    = $editorial_is_client
	? array(
		'previous' => __( 'Previous project', 'editorial' ),
		'next'     => __( 'Next project', 'editorial' ),
		'nav'      => __( 'More projects', 'editorial' ),
	)
	: array(
		'previous' => __( 'Previous post', 'editorial' ),
		'next'     => __( 'Next post', 'editorial' ),
		'nav'      => __( 'More posts', 'editorial' ),
	);

/**
 * Find the adjacent post, wrapping to the other end of the list at either end.
 *
 * get_adjacent_post() reads the global post, so it's swapped in for the lookup.
 */
$editorial_find = static function ( $direction ) use ( $editorial_current ) {
	global $post;

	$is_previous = 'previous' === $direction;
	$saved       = $post;
	$post        = $editorial_current; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	$adjacent    = get_adjacent_post( false, '', $is_previous );
	$post        = $saved; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

	if ( $adjacent instanceof WP_Post ) {
		return $adjacent;
	}

	$wrapped = get_posts(
		array(
			'post_type'        => $editorial_current->post_type,
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'orderby'          => 'date',
			'order'            => $is_previous ? 'DESC' : 'ASC',
			'exclude'          => array( $editorial_current->ID ),
			'suppress_filters' => false,
		)
	);

	return $wrapped ? $wrapped[0] : null;
};

$editorial_items = array_filter(
	array(
		'previous' => $editorial_find( 'previous' ),
		'next'     => $editorial_find( 'next' ),
	)
);

if ( ! $editorial_items ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'editorial-adjacent' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $editorial_labels['nav'] ); ?>">
	<?php
	foreach ( $editorial_items as $editorial_direction => $editorial_target ) :
		if ( $editorial_is_client ) {
			$editorial_media = get_the_post_thumbnail(
				$editorial_target,
				'medium',
				array(
					'loading'  => 'lazy',
					'decoding' => 'async',
					'alt'      => '',
				)
			);
		} else {
			$editorial_art   = editorial_get_post_category_image( $editorial_target->ID );
			$editorial_media = $editorial_art['url'] ? sprintf( '<img src="%s" alt="" loading="lazy" decoding="async" />', esc_url( $editorial_art['url'] ) ) : '';
		}
		?>
		<a class="editorial-adjacent__item editorial-adjacent__item--<?php echo esc_attr( $editorial_direction ); ?>" href="<?php echo esc_url( get_permalink( $editorial_target ) ); ?>" rel="<?php echo 'previous' === $editorial_direction ? 'prev' : 'next'; ?>">
			<?php if ( $editorial_media ) : ?>
				<span class="editorial-adjacent__media" aria-hidden="true"><?php echo $editorial_media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
			<span class="editorial-adjacent__copy">
				<span class="editorial-adjacent__eyebrow">
					<svg class="editorial-adjacent__arrow" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2 8h11M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					<?php echo esc_html( $editorial_labels[ $editorial_direction ] ); ?>
				</span>
				<span class="editorial-adjacent__title"><?php echo esc_html( get_the_title( $editorial_target ) ); ?></span>
			</span>
		</a>
	<?php endforeach; ?>
</nav>
