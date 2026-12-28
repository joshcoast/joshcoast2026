/**
 * References block: open each portrait's quote in a speech bubble.
 *
 * The bubble is position: fixed so it can escape the grid, and is placed above the
 * portrait (or below when there's no room), clamped to the viewport.
 */
( () => {
	const init = () => {
		const cards = document.querySelectorAll( '.editorial-reference' );
		if ( ! cards.length ) {
			return;
		}

		const GAP = 14;
		const MARGIN = 10;

		const position = ( card, bubble ) => {
			const rect = card.getBoundingClientRect();
			const bw = bubble.offsetWidth || 300;
			const bh = bubble.offsetHeight || 200;

			let placement = 'top';
			let top = rect.top - bh - GAP;
			if ( top < MARGIN ) {
				placement = 'bottom';
				top = rect.bottom + GAP;
			}
			top = Math.min( top, window.innerHeight - bh - MARGIN );

			let left = rect.left + rect.width / 2 - bw / 2;
			left = Math.max( MARGIN, Math.min( left, window.innerWidth - bw - MARGIN ) );

			const center = rect.left + rect.width / 2;
			const tri = Math.max( 16, Math.min( center - left, bw - 16 ) );

			bubble.style.top = `${ top }px`;
			bubble.style.left = `${ left }px`;
			bubble.dataset.placement = placement;
			bubble.style.setProperty( '--editorial-tri-offset', `${ tri }px` );
		};

		const bubbleFor = ( card ) => card.querySelector( '.editorial-reference__bubble' );

		const close = ( card ) => {
			card.setAttribute( 'aria-expanded', 'false' );
			const bubble = bubbleFor( card );
			if ( bubble ) {
				bubble.classList.remove( 'is-open' );
				bubble.setAttribute( 'aria-hidden', 'true' );
			}
		};

		const open = ( card ) => {
			cards.forEach( ( other ) => other !== card && close( other ) );
			const bubble = bubbleFor( card );
			if ( ! bubble ) {
				return;
			}

			card.setAttribute( 'aria-expanded', 'true' );
			bubble.setAttribute( 'aria-hidden', 'false' );
			// Measure while hidden, then reveal on the next frame so it doesn't jump.
			bubble.classList.add( 'is-measuring' );
			position( card, bubble );
			requestAnimationFrame( () => {
				bubble.classList.remove( 'is-measuring' );
				if ( card.getAttribute( 'aria-expanded' ) === 'true' ) {
					position( card, bubble );
					bubble.classList.add( 'is-open' );
				}
			} );
		};

		const toggle = ( card ) => ( card.getAttribute( 'aria-expanded' ) === 'true' ? close( card ) : open( card ) );

		cards.forEach( ( card ) => {
			card.addEventListener( 'click', ( event ) => {
				if ( ! event.target.closest( '.editorial-reference__bubble' ) ) {
					toggle( card );
				}
			} );

			card.querySelector( '.editorial-reference__close' )?.addEventListener( 'click', ( event ) => {
				event.stopPropagation();
				close( card );
				card.focus();
			} );

			card.addEventListener( 'keydown', ( event ) => {
				if ( event.target !== card && event.key !== 'Escape' ) {
					return;
				}
				if ( event.key === 'Enter' || event.key === ' ' ) {
					event.preventDefault();
					toggle( card );
				}
				if ( event.key === 'Escape' ) {
					close( card );
					card.focus();
				}
			} );
		} );

		const reposition = () => {
			cards.forEach( ( card ) => {
				if ( card.getAttribute( 'aria-expanded' ) === 'true' ) {
					position( card, bubbleFor( card ) );
				}
			} );
		};

		window.addEventListener( 'resize', reposition );
		window.addEventListener( 'scroll', reposition, { passive: true } );
		document.addEventListener( 'click', ( event ) => {
			if ( ! event.target.closest( '.editorial-reference' ) ) {
				cards.forEach( close );
			}
		} );
	};

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
