/**
 * Fits core's image lightbox to the window with room around it.
 *
 * Core already enlarges an image up to its real size, but it leaves no side gap on phones
 * and can tuck the image's top corner under the Close button. Core writes the sizes as
 * custom properties on the overlay; this scales them down on the image containers when
 * needed, so the zoom animation still starts from the thumbnail.
 */
( function () {
	const SIZES = [
		'--wp--lightbox-container-width',
		'--wp--lightbox-container-height',
		'--wp--lightbox-image-width',
		'--wp--lightbox-image-height',
		'--wp--lightbox-thumbnail-width',
		'--wp--lightbox-thumbnail-height',
	];
	const CLOSE_CLEARANCE = 8;

	function edgeGap( viewWidth ) {
		return viewWidth > 600 ? 40 : 16;
	}

	function fitScale( overlay, width, height ) {
		const viewWidth = overlay.clientWidth;
		const viewHeight = overlay.clientHeight;
		const gap = edgeGap( viewWidth );
		let scale = Math.min( 1, ( viewWidth - 2 * gap ) / width, ( viewHeight - 2 * gap ) / height );

		const close = overlay.querySelector( '.wp-lightbox-close-button' );
		if ( close ) {
			const button = close.getBoundingClientRect();
			const top = ( viewHeight - height * scale ) / 2;
			const right = ( viewWidth + width * scale ) / 2;

			if ( top < button.bottom + CLOSE_CLEARANCE && right > button.left - CLOSE_CLEARANCE ) {
				// Shrink just enough to clear the button, either below it or beside it.
				const below = ( viewHeight - 2 * ( button.bottom + CLOSE_CLEARANCE ) ) / height;
				const beside = ( 2 * ( button.left - CLOSE_CLEARANCE ) - viewWidth ) / width;
				scale = Math.min( scale, Math.max( below, beside ) );
			}
		}

		return scale;
	}

	function fit( overlay ) {
		const containers = overlay.querySelectorAll( '.lightbox-image-container' );
		containers.forEach( ( container ) => container.removeAttribute( 'style' ) );

		const vars = overlay.style;
		const width = parseFloat( vars.getPropertyValue( '--wp--lightbox-image-width' ) );
		const height = parseFloat( vars.getPropertyValue( '--wp--lightbox-image-height' ) );
		if ( ! width || ! height ) {
			return;
		}

		const scale = fitScale( overlay, width, height );
		if ( scale >= 1 || scale <= 0 ) {
			return;
		}

		const declarations = SIZES.map(
			( name ) => `${ name }: ${ parseFloat( vars.getPropertyValue( name ) ) * scale }px;`
		);
		declarations.push(
			`--wp--lightbox-scale: ${ parseFloat( vars.getPropertyValue( '--wp--lightbox-scale' ) ) / scale };`
		);

		const clip = vars.getPropertyValue( '--wp--lightbox-initial-clip' ).match( /-?[\d.]+/g );
		if ( clip && clip.length >= 2 ) {
			declarations.push(
				`--wp--lightbox-initial-clip: inset(${ clip[ 0 ] * scale }px ${ clip[ 1 ] * scale }px);`
			);
		}

		const css = declarations.join( ' ' );
		containers.forEach( ( container ) => container.setAttribute( 'style', css ) );
	}

	function watch( overlay ) {
		new MutationObserver( () => fit( overlay ) ).observe( overlay, {
			attributes: true,
			attributeFilter: [ 'style' ],
		} );
		fit( overlay );
	}

	document.querySelectorAll( '.wp-lightbox-overlay' ).forEach( watch );
} )();
