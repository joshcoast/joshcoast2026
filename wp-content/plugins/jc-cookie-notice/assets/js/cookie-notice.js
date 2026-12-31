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

	// Drag the window around by its title bar. Once moved, it's positioned by left/top
	// instead of the CSS right/bottom corner.
	const bar = notice.querySelector( '.jc-cookie-notice__bar' );
	const margin = 8;

	// Keep the window below a sticky or fixed site header, which sits above it.
	const topLimit = () => {
		let limit = margin;

		document.querySelectorAll( 'header' ).forEach( ( header ) => {
			const position = window.getComputedStyle( header ).position;

			if ( position === 'sticky' || position === 'fixed' ) {
				const rect = header.getBoundingClientRect();

				if ( rect.top <= 0 && rect.bottom > 0 ) {
					limit = Math.max( limit, rect.bottom + margin );
				}
			}
		} );

		return limit;
	};

	const moveTo = ( x, y ) => {
		const maxX = window.innerWidth - notice.offsetWidth - margin;
		const maxY = window.innerHeight - notice.offsetHeight - margin;

		notice.style.left = Math.max( margin, Math.min( x, maxX ) ) + 'px';
		notice.style.top = Math.max( topLimit(), Math.min( y, maxY ) ) + 'px';
		notice.style.right = 'auto';
		notice.style.bottom = 'auto';
	};

	if ( bar ) {
		let offsetX = 0;
		let offsetY = 0;

		bar.addEventListener( 'pointerdown', ( event ) => {
			if ( event.button !== 0 || event.target.closest( 'button' ) ) {
				return;
			}

			const rect = notice.getBoundingClientRect();
			offsetX = event.clientX - rect.left;
			offsetY = event.clientY - rect.top;
			bar.setPointerCapture( event.pointerId );
			notice.classList.add( 'is-dragging' );
			event.preventDefault();
		} );

		bar.addEventListener( 'pointermove', ( event ) => {
			if ( bar.hasPointerCapture( event.pointerId ) ) {
				moveTo( event.clientX - offsetX, event.clientY - offsetY );
			}
		} );

		const endDrag = ( event ) => {
			if ( bar.hasPointerCapture( event.pointerId ) ) {
				bar.releasePointerCapture( event.pointerId );
			}
			notice.classList.remove( 'is-dragging' );
		};

		bar.addEventListener( 'pointerup', endDrag );
		bar.addEventListener( 'pointercancel', endDrag );

		window.addEventListener( 'resize', () => {
			if ( notice.style.left ) {
				moveTo( parseFloat( notice.style.left ), parseFloat( notice.style.top ) );
			}
		} );
	}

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
