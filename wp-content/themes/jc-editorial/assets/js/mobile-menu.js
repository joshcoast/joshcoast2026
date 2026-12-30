/**
 * Mobile menu: slide the panel out before core closes it, and close it when the scrim
 * (the dimmed area beside the panel) is tapped.
 */
( function () {
	const CLOSE_DURATION = 200;
	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	document.querySelectorAll( '.editorial-nav .wp-block-navigation__responsive-container' ).forEach( ( menu ) => {
		const closeButton = menu.querySelector( '.wp-block-navigation__responsive-container-close' );
		if ( ! closeButton ) {
			return;
		}

		let letCoreClose = false;

		function closeWithSlide( event ) {
			if ( letCoreClose || ! menu.classList.contains( 'is-menu-open' ) ) {
				return;
			}

			event.preventDefault();
			event.stopImmediatePropagation();

			if ( menu.classList.contains( 'is-closing' ) ) {
				return;
			}

			menu.classList.add( 'is-closing' );
			window.setTimeout(
				() => {
					letCoreClose = true;
					closeButton.click();
					letCoreClose = false;
					menu.classList.remove( 'is-closing' );
				},
				reducedMotion.matches ? 0 : CLOSE_DURATION
			);
		}

		// Capture runs before core's click handler on the same button.
		closeButton.addEventListener( 'click', closeWithSlide, true );

		menu.addEventListener( 'click', ( event ) => {
			if ( event.target === menu ) {
				closeWithSlide( event );
			}
		} );
	} );
} )();
