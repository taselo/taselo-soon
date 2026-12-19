/**
 * Inside the preview of the panel: the waiting page, alone, as visitors will see it. The panel sends the page it is
 * making, and it is shown at once.
 *
 *   panel → frame  { html, again }    frame → panel  { ready } { undo } { redo }
 *
 * again: show it arriving once more (a layout or a screen changed). Without it the page changes in its place,
 * without arriving again at every letter written.
 */
( function () {
	'use strict';

	if ( window.parent === window ) {
		return;
	}
	const origin = window.location.origin;
	const send = ( message ) => window.parent.postMessage( Object.assign( { taselo: 'soon-frame' }, message ), origin );
	let stop = null;

	window.addEventListener( 'message', ( e ) => {
		if ( e.origin !== origin || ! e.data || e.data.taselo !== 'soon-panel' || typeof e.data.html !== 'string' ) {
			return;
		}
		const old = document.querySelector( '.tsl-soon' );
		const box = document.createElement( 'div' );
		box.innerHTML = e.data.html;
		const page = box.querySelector( '.tsl-soon' );
		if ( ! page || ! old ) {
			return;
		}
		if ( ! e.data.again ) {
			page.setAttribute( 'data-still', '' );
			// The same pictures: the one shown stays shown.
			const was = old.querySelector( '.tsl-soon__pic.is-on' );
			const at = was ? [ ...old.querySelectorAll( '.tsl-soon__pic' ) ].indexOf( was ) : 0;
			const pics = page.querySelectorAll( '.tsl-soon__pic' );
			if ( pics[ at ] ) {
				pics.forEach( ( p, i ) => p.classList.toggle( 'is-on', i === at ) );
			}
		}
		if ( stop ) {
			stop();
		}
		old.replaceWith( page );
		stop = window.taseloSoon ? window.taseloSoon.start( page ) : null;
	} );
	// Links go nowhere here.
	document.addEventListener( 'click', ( e ) => e.target.closest( 'a' ) && e.preventDefault(), true );
	document.addEventListener( 'keydown', ( e ) => {
		if ( ( e.metaKey || e.ctrlKey ) && e.key.toLowerCase() === 'z' && ! e.target.closest( 'input, textarea' ) ) {
			e.preventDefault();
			send( e.shiftKey ? { redo: true } : { undo: true } );
		}
	} );
	send( { ready: true } );
} )();
