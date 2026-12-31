/**
 * JC Cookie Notice: show the terminal note unless this message was dismissed.
 * The dismissal lives in localStorage, so the notice itself never sets a cookie.
 */
( function () {
	const notice = document.querySelector( '.jc-cookie-notice' );

	if ( ! notice ) {
		return;
	}

	const key = notice.dataset.dismissKey;
	const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	const storage = {
		get() {
			try {
				return window.localStorage.getItem( key );
			} catch ( error ) {
				return null;
			}
		},
		set() {
			try {
				window.localStorage.setItem( key, '1' );
			} catch ( error ) {
				// Storage blocked: the notice will simply show again next visit.
			}
		},
	};

	if ( storage.get() ) {
		notice.remove();
		return;
	}

	notice.hidden = false;
	window.requestAnimationFrame( () => {
		window.requestAnimationFrame( () => notice.classList.add( 'is-visible' ) );
	} );

	// The monster takes a few bites before the window closes.
	const eatCookie = ( done ) => {
		const cookie = notice.querySelector( '.jc-cookie-notice__cookie' );

		if ( ! cookie || reduceMotion ) {
			done();
			return;
		}

		const frames = [ '(::', '(:', '(', ' ', 'nom!' ];
		let frame = 0;
		const timer = window.setInterval( () => {
			cookie.textContent = frames[ frame ];
			frame += 1;

			if ( frame === frames.length ) {
				window.clearInterval( timer );
				window.setTimeout( done, 400 );
			}
		}, 120 );
	};

	const close = () => {
		if ( reduceMotion ) {
			notice.remove();
			return;
		}

		notice.classList.add( 'is-leaving' );
		notice.addEventListener( 'transitionend', () => notice.remove(), { once: true } );
		// Fallback in case the transition doesn't fire.
		window.setTimeout( () => notice.remove(), 500 );
	};

	notice.querySelectorAll( '[data-cookie-notice-dismiss]' ).forEach( ( button ) => {
		button.addEventListener(
			'click',
			() => {
				storage.set();
				notice.querySelectorAll( '[data-cookie-notice-dismiss]' ).forEach( ( el ) => {
					el.disabled = true;
				} );
				eatCookie( close );
			},
			{ once: true }
		);
	} );
} )();
