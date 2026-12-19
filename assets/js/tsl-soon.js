/**
 * The waiting page of taselo.soon, in the visitor's browser: the countdown, the pictures of Slideshow, the sign-up,
 * and one "seen" for the numbers of the panel (once a visit, nobody recognised).
 *
 * window.taseloSoon.start( page ) starts a page and gives back what stops it: the panel's preview changes the page
 * at every letter written.
 */
( function () {
	'use strict';

	const W = window.taseloSoonWords || {};
	const SITE = window.taseloSoonSite || {};
	const still = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const two = ( n ) => String( n ).padStart( 2, '0' );

	/** The countdown, every second, to the moment written on it. */
	function clock( page ) {
		const box = page.querySelector( '[data-until]' );
		if ( ! box ) {
			return () => {};
		}
		const at = Date.parse( box.dataset.until );
		if ( Number.isNaN( at ) ) {
			return () => {}; // a moment the browser cannot read: the numbers written by the site stay
		}
		const parts = {};
		box.querySelectorAll( '[data-part]' ).forEach( ( u ) => ( parts[ u.dataset.part ] = u.querySelector( 'b' ) ) );
		const tick = () => {
			const left = Math.max( 0, Math.floor( ( at - Date.now() ) / 1000 ) );
			const now = { d: Math.floor( left / 86400 ), h: Math.floor( ( left % 86400 ) / 3600 ), m: Math.floor( ( left % 3600 ) / 60 ), s: left % 60 };
			Object.keys( now ).forEach( ( k ) => {
				const v = two( now[ k ] );
				if ( parts[ k ] && parts[ k ].textContent !== v ) {
					parts[ k ].textContent = v;
				}
			} );
			box.classList.toggle( 'is-over', left === 0 );
			const today = new Date( Date.now() - new Date().getTimezoneOffset() * 6e4 ).toISOString().slice( 0, 10 );
			box.querySelectorAll( '.tsl-soon__cal [data-d]' ).forEach( ( d ) => d.classList.toggle( 'is-gone', d.dataset.d < today ) ); // Calendar: the days gone, crossed out
		};
		tick();
		const timer = setInterval( tick, 1000 );
		return () => clearInterval( timer );
	}

	/** Slideshow: the pictures take turns, slowly, where the layout of this screen asks for it (--s-cycle: 1). A small
	 * button stops them and starts them again: nothing on the page moves for ever without a way to stop it. */
	function pictures( page ) {
		const pics = [ ...page.querySelectorAll( '.tsl-soon__pic' ) ];
		if ( pics.length < 2 ) {
			return () => {};
		}
		let timer = 0;
		let held = false;
		const hold = document.createElement( 'button' );
		hold.type = 'button';
		hold.className = 'tsl-soon__pause';
		const say = () => {
			hold.setAttribute( 'aria-label', held ? W.play || 'Play the pictures' : W.pause || 'Pause the pictures' );
			hold.classList.toggle( 'is-held', held );
		};
		hold.addEventListener( 'click', () => {
			held = ! held;
			say();
		} );
		say();
		page.appendChild( hold );
		const next = () => {
			const cycles = getComputedStyle( page ).getPropertyValue( '--s-cycle' ).trim() === '1' && ! still.matches;
			hold.hidden = ! cycles;
			const wanted = cycles && ! held && ! document.hidden;
			if ( wanted ) {
				const at = pics.findIndex( ( p ) => p.classList.contains( 'is-on' ) );
				const go = pics[ ( at + 1 ) % pics.length ];
				if ( go.complete ) {
					pics.forEach( ( p ) => p.classList.toggle( 'is-on', p === go ) );
				} else {
					go.loading = 'eager';
				}
			}
			const seconds = parseFloat( getComputedStyle( page ).getPropertyValue( '--s-speed' ) ) || 6;
			timer = setTimeout( next, seconds * 1000 );
		};
		const seconds = parseFloat( getComputedStyle( page ).getPropertyValue( '--s-speed' ) ) || 6;
		pics.slice( 1, 2 ).forEach( ( p ) => ( p.loading = 'eager' ) ); // the next one ready in time
		hold.hidden = ! ( getComputedStyle( page ).getPropertyValue( '--s-cycle' ).trim() === '1' && ! still.matches );
		timer = setTimeout( next, seconds * 1000 );
		return () => {
			clearTimeout( timer );
			hold.remove();
		};
	}

	/** "Tell me when you open": the address goes to the site, with the box ticked. */
	function join( page ) {
		const form = page.querySelector( '.tsl-soon__join' );
		if ( ! form ) {
			return;
		}
		const said = form.querySelector( '.tsl-soon__said' );
		/** A mistake is said at once to screen readers (an alert), then the field to put it right. */
		const wrong = ( text, field ) => {
			said.setAttribute( 'role', 'alert' );
			said.textContent = text;
			field.focus();
		};
		form.addEventListener( 'submit', async ( e ) => {
			e.preventDefault();
			const email = form.email.value.trim();
			said.setAttribute( 'role', 'status' );
			said.textContent = '';
			if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( email ) ) {
				form.email.setAttribute( 'aria-invalid', 'true' );
				wrong( email ? W.bad || 'This email address does not look right.' : W.email || 'Write your email address.', form.email );
				return;
			}
			form.email.removeAttribute( 'aria-invalid' );
			if ( ! form.agree.checked ) {
				wrong( W.agree || 'Tick the box to agree first.', form.agree );
				return;
			}
			const done = () => {
				form.classList.add( 'is-done' );
				form.querySelector( '.tsl-soon__thanks' ).hidden = false;
				form.querySelector( '.tsl-soon__thanks' ).focus && form.querySelector( '.tsl-soon__thanks' ).setAttribute( 'tabindex', '-1' );
				form.querySelector( '.tsl-soon__thanks' ).focus();
			};
			if ( page.hasAttribute( 'data-here' ) ) {
				done(); // the panel's preview: nobody is signed up
				return;
			}
			const button = form.querySelector( 'button[type="submit"]' );
			button.disabled = true;
			try {
				const r = await fetch( SITE.rest + 'join', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify( { page: form.dataset.join, email, name: form.name ? form.name.value.trim() : '', agree: true, website: form.website.value, took: Math.round( performance.now() ), at: location.href } ),
				} );
				if ( ! r.ok ) {
					const body = await r.json().catch( () => ( {} ) );
					throw new Error( body.message || W.wrong );
				}
				done();
			} catch ( err ) {
				button.disabled = false;
				wrong( ( err && err.message ) || W.wrong || 'It did not work. Try again.', form.email );
			}
		} );
	}

	/** Scratch: the small line under silver foil, scratched with a finger or the mouse; a button shows it at once. The
	 * line is always in the page for screen readers: the foil is only drawn over it. */
	function scratch( page ) {
		const line = page.querySelector( '.tsl-soon__kicker[data-scratch]' );
		if ( ! line ) {
			return () => {};
		}
		const foil = document.createElement( 'span' );
		foil.className = 'tsl-soon__foil';
		foil.setAttribute( 'aria-hidden', 'true' );
		const can = document.createElement( 'canvas' );
		foil.appendChild( can );
		const show = document.createElement( 'button' );
		show.type = 'button';
		show.className = 'tsl-soon__show';
		show.textContent = line.dataset.show || 'Show it';
		line.appendChild( foil );
		line.after( show );
		const pen = can.getContext( '2d' );
		let done = false;
		let rubs = 0;
		const draw = () => {
			const r = foil.getBoundingClientRect();
			const k = window.devicePixelRatio || 1;
			if ( ! r.width || done ) {
				return;
			}
			can.width = Math.round( r.width * k );
			can.height = Math.round( r.height * k );
			pen.setTransform( k, 0, 0, k, 0, 0 );
			pen.globalCompositeOperation = 'source-over';
			const g = pen.createLinearGradient( 0, 0, r.width, r.height );
			g.addColorStop( 0, '#b8bcc2' );
			g.addColorStop( 0.5, '#e5e7eb' );
			g.addColorStop( 1, '#9ca3af' );
			pen.fillStyle = g;
			pen.fillRect( 0, 0, r.width, r.height );
			pen.fillStyle = 'rgba(255,255,255,.35)';
			for ( let x = 6; x < r.width; x += 11 ) {
				for ( let y = 6; y < r.height; y += 11 ) {
					pen.fillRect( x + ( ( y / 11 ) % 2 ) * 5, y, 1.5, 1.5 );
				}
			}
			pen.fillStyle = '#4b5563';
			pen.font = '600 ' + Math.max( 13, Math.min( 18, r.height / 3 ) ) + 'px system-ui, sans-serif';
			pen.textAlign = 'center';
			pen.textBaseline = 'middle';
			pen.fillText( line.dataset.scratch || '', r.width / 2, r.height / 2 );
		};
		const open = () => {
			done = true;
			foil.classList.add( 'is-gone' );
			show.hidden = true;
		};
		const rub = ( e ) => {
			const r = can.getBoundingClientRect();
			pen.globalCompositeOperation = 'destination-out';
			pen.beginPath();
			pen.arc( e.clientX - r.left, e.clientY - r.top, Math.max( 16, r.height / 4 ), 0, Math.PI * 2 );
			pen.fill();
			if ( ++rubs % 6 === 0 ) {
				const px = pen.getImageData( 0, 0, can.width, can.height ).data;
				let clear = 0;
				let all = 0;
				for ( let i = 3; i < px.length; i += 64 ) {
					all++;
					clear += px[ i ] === 0 ? 1 : 0;
				}
				if ( clear / all > 0.5 ) {
					open();
				}
			}
		};
		can.addEventListener( 'pointerdown', ( e ) => {
			can.setPointerCapture( e.pointerId );
			rub( e );
		} );
		can.addEventListener( 'pointermove', ( e ) => {
			if ( e.buttons || e.pointerType === 'touch' ) {
				rub( e );
			}
		} );
		show.addEventListener( 'click', open );
		const watch = window.ResizeObserver ? new ResizeObserver( draw ) : null;
		if ( watch ) {
			watch.observe( foil );
		} else {
			requestAnimationFrame( draw );
		}
		return () => {
			watch && watch.disconnect();
			foil.remove();
			show.remove();
		};
	}

	/** One "seen", once a visit, for the numbers of the panel. */
	function seen( page ) {
		if ( page.hasAttribute( 'data-here' ) || ! SITE.rest ) {
			return;
		}
		const key = 'taseloSoonSeen-' + page.dataset.page;
		try {
			if ( sessionStorage.getItem( key ) ) {
				return;
			}
			sessionStorage.setItem( key, '1' );
		} catch ( e ) {}
		fetch( SITE.rest + 'tell', { method: 'POST', keepalive: true, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify( { page: page.dataset.page, what: 'seen' } ) } ).catch( () => {} );
	}

	// Bigtype: the small line is one huge word, as wide as the card (the layout asks with --s-fit: 1).
	function fit( page ) {
		const word = page.querySelector( '.tsl-soon__kicker' );
		if ( ! word || ! window.ResizeObserver ) {
			return () => {};
		}
		let room = -1;
		const size = () => {
			const wanted = getComputedStyle( page ).getPropertyValue( '--s-fit' ).trim() === '1';
			const now = wanted ? word.parentElement.clientWidth : 0;
			if ( now === room ) {
				return;
			}
			room = now;
			word.style.fontSize = '';
			if ( ! wanted ) {
				return;
			}
			word.style.cssText = 'font-size:100px;white-space:nowrap;width:max-content;max-width:none';
			const wide = word.getBoundingClientRect().width;
			word.style.cssText = '';
			word.style.fontSize = Math.min( window.innerHeight * .44, ( 100 * room ) / Math.max( wide, 1 ) ) + 'px';
		};
		const watch = new ResizeObserver( size );
		watch.observe( page );
		if ( document.fonts ) {
			document.fonts.ready.then( () => {
				room = -1;
				size();
			} );
		}
		return () => watch.disconnect();
	}

	/** On a computer the whole message fits the screen: when every part is on and it would not, the card is drawn
	 * a little smaller, never under 80%. A phone scrolls, as everyone expects there. */
	function room( page ) {
		const card = page.querySelector( '.tsl-soon__card' );
		if ( ! card || ! ( 'zoom' in card.style ) ) {
			return () => {};
		}
		let timer = 0;
		const size = () => {
			card.style.zoom = '';
			const high = parseFloat( getComputedStyle( page ).minHeight ) || window.innerHeight;
			if ( page.clientWidth < 1025 ) {
				return;
			}
			const all = page.offsetHeight;
			if ( all <= high + 1 ) {
				return;
			}
			const own = card.offsetHeight;
			if ( own < 1 ) {
				return;
			}
			const z = Math.max( 0.8, Math.min( 1, ( high - ( all - own ) ) / own ) );
			card.style.zoom = String( Math.floor( z * 100 ) / 100 );
		};
		const later = () => {
			clearTimeout( timer );
			timer = setTimeout( size, 120 );
		};
		size();
		window.addEventListener( 'resize', later );
		window.addEventListener( 'load', size );
		if ( document.fonts ) {
			document.fonts.ready.then( size );
		}
		return () => {
			clearTimeout( timer );
			window.removeEventListener( 'resize', later );
			window.removeEventListener( 'load', size );
			card.style.zoom = '';
		};
	}

	/** Spotlight and 3D card: the pointer moves the light or leans the card (--mx, --my, from 0 to 1). Only with a
	 * mouse, and never when the visitor asks for less motion. */
	function follow( page ) {
		const wanted = () => getComputedStyle( page ).getPropertyValue( '--s-follow' ).trim() === '1';
		if ( ! window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches || still.matches ) {
			return () => {};
		}
		let frame = 0;
		const move = ( e ) => {
			if ( frame || ! wanted() ) {
				return;
			}
			frame = requestAnimationFrame( () => {
				frame = 0;
				const r = page.getBoundingClientRect();
				page.style.setProperty( '--mx', Math.min( 1, Math.max( 0, ( e.clientX - r.left ) / r.width ) ).toFixed( 3 ) );
				page.style.setProperty( '--my', Math.min( 1, Math.max( 0, ( e.clientY - r.top ) / r.height ) ).toFixed( 3 ) );
			} );
		};
		page.addEventListener( 'pointermove', move );
		return () => {
			cancelAnimationFrame( frame );
			page.removeEventListener( 'pointermove', move );
			page.style.removeProperty( '--mx' );
			page.style.removeProperty( '--my' );
		};
	}

	function start( page ) {
		const stops = [ clock( page ), pictures( page ), scratch( page ), fit( page ), room( page ), follow( page ) ];
		join( page );
		seen( page );
		requestAnimationFrame( () => page.classList.add( 'is-in' ) );
		return () => stops.forEach( ( s ) => s() );
	}

	window.taseloSoon = { start };
	const page = document.querySelector( '.tsl-soon' );
	if ( page ) {
		start( page );
	}
} )();
