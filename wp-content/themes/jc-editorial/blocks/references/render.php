<?php
/**
 * References block.
 *
 * @package editorial
 */

$editorial_references = editorial_query_references();

if ( ! $editorial_references->have_posts() ) {
	return;
}

$editorial_fallback_avatar = get_theme_file_uri( 'assets/img/person-1.svg' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'editorial-references' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php
	foreach ( $editorial_references->posts as $editorial_reference ) :
		$editorial_id = $editorial_reference->ID;
		$editorial_name = (string) get_post_meta( $editorial_id, '_jc_reference_name', true );
		$editorial_title = (string) get_post_meta( $editorial_id, '_jc_reference_title', true );
		$editorial_quote = (string) get_post_meta( $editorial_id, '_jc_reference_quote', true );
		$editorial_linkedin = (string) get_post_meta( $editorial_id, '_jc_reference_linkedin_url', true );
		$editorial_bg = (string) get_post_meta( $editorial_id, '_jc_reference_avatar_bg', true );

		$editorial_name = '' !== $editorial_name ? $editorial_name : get_the_title( $editorial_id );
		$editorial_quote = '' !== $editorial_quote ? $editorial_quote : (string) get_the_excerpt( $editorial_id );

		// The classic theme stored one avatar per style; use the editorial one first.
		$editorial_avatar = '';
		foreach ( array( 'editorial', 'stripes', 'arcade' ) as $editorial_style ) {
			$editorial_avatar = (string) get_post_meta( $editorial_id, '_jc_reference_avatar_' . $editorial_style . '_url', true );
			if ( '' !== $editorial_avatar ) {
				break;
			}
		}
		if ( '' === $editorial_avatar ) {
			$editorial_avatar = (string) get_the_post_thumbnail_url( $editorial_id, 'medium' );
		}
		if ( '' === $editorial_avatar ) {
			$editorial_avatar = $editorial_fallback_avatar;
		}

		$editorial_bubble_id = wp_unique_id( 'editorial-reference-bubble-' );
		?>
	<figure
		class="editorial-reference"
		<?php if ( '' !== $editorial_bg ) : ?>
		style="--editorial-reference-bg: <?php echo esc_attr( $editorial_bg ); ?>;"
		<?php endif; ?>
		tabindex="0"
		role="button"
		aria-expanded="false"
		aria-controls="<?php echo esc_attr( $editorial_bubble_id ); ?>"
		aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person's name. */ __( '%s, click to read reference', 'editorial' ), $editorial_name ) ); ?>"
	>
		<span class="editorial-reference__portrait" aria-hidden="true">
			<img class="editorial-reference__avatar" src="<?php echo esc_url( $editorial_avatar ); ?>" alt="" loading="lazy" decoding="async" />
		</span>
		<figcaption class="editorial-reference__caption"><?php echo esc_html( $editorial_name ); ?></figcaption>

		<div class="editorial-reference__bubble" id="<?php echo esc_attr( $editorial_bubble_id ); ?>" aria-hidden="true">
			<div class="editorial-reference__bubble-inner">
				<button class="editorial-reference__close" type="button" aria-label="<?php esc_attr_e( 'Close reference', 'editorial' ); ?>">&#x2715;</button>
				<blockquote class="editorial-reference__quote">
					<p><?php echo esc_html( $editorial_quote ); ?></p>
				</blockquote>
				<footer class="editorial-reference__footer">
					<strong class="editorial-reference__name"><?php echo esc_html( $editorial_name ); ?></strong>
					<?php if ( '' !== $editorial_title ) : ?>
						<span class="editorial-reference__title"><?php echo esc_html( $editorial_title ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $editorial_linkedin ) : ?>
						<a class="editorial-reference__link" href="<?php echo esc_url( $editorial_linkedin ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'View on LinkedIn', 'editorial' ); ?>
							<svg viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2 10h8V7h1v4H1V1h4v1H2z" fill="currentColor"/><path d="M6 1h5v5H9.5V3.9L6 7.4 4.6 6 8.1 2.5H6z" fill="currentColor"/></svg>
						</a>
					<?php endif; ?>
				</footer>
			</div>
		</div>
	</figure>
	<?php endforeach; ?>
</div>
