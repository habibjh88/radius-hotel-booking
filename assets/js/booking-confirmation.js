/**
 * The guest's booking page: counts down the payment deadline.
 * Texts come from `rtbpConfirmation` (wp_add_inline_script, BookingConfirmationPage).
 */
( function () {
	var box = document.querySelector( '.deadline[data-due]' );
	var out = box && box.querySelector( '.rtbp-left' );
	var tpl = window.rtbpConfirmation;
	if ( ! out || ! tpl ) {
		return;
	}
	var due = new Date( box.getAttribute( 'data-due' ) ).getTime();
	function tick() {
		var min = Math.max( 0, Math.round( ( due - Date.now() ) / 60000 ) );
		var d = Math.floor( min / 1440 ),
			h = Math.floor( ( min % 1440 ) / 60 ),
			m = min % 60;
		out.textContent =
			' ' +
			( d
				? tpl.d.replace( '%1$d', d ).replace( '%2$d', h )
				: h
				? tpl.h.replace( '%1$d', h ).replace( '%2$d', m )
				: tpl.m.replace( '%d', m ) );
	}
	tick();
	setInterval( tick, 30000 );
} )();
