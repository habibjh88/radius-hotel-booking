/**
 * Follows a language switcher that translates in the browser (GTranslate's
 * free widget, Google's website translator). Data: `rtbpLanguage`
 * (`{ locale, site, chosen, offered }`, GuestLanguage::siteParams()).
 *
 * Those switchers keep the visitor's choice in the `googtrans` cookie
 * (`/en/fr`) and translate the page without reloading it. The server renders
 * the plugin's own output in that language with its real translations
 * (GuestLanguage) and marks it `translate="no"`, so when the choice changes
 * on the page, the page is loaded again to get it in the new language. A
 * page cache may still serve the site language: then, after one try, the
 * marks come off and the browser translator translates the plugin's output
 * like the rest of the page.
 */
( function () {
	var params = window.rtbpLanguage;
	var KEY = 'rtbp-language-reload';
	if (
		! params ||
		! params.locale ||
		! params.offered ||
		params.offered.length < 2
	) {
		return;
	}

	// The offered locale a code stands for (`fr`, `fr-FR` → fr_FR), or ''.
	function match( code ) {
		var wanted = String( code || '' )
			.replace( '-', '_' )
			.toLowerCase();
		var language = wanted.split( '_' )[ 0 ];
		var i;
		if ( ! wanted ) {
			return '';
		}
		for ( i = 0; i < params.offered.length; i++ ) {
			if ( params.offered[ i ].toLowerCase() === wanted ) {
				return params.offered[ i ];
			}
		}
		for ( i = 0; i < params.offered.length; i++ ) {
			if (
				params.offered[ i ].toLowerCase().split( '_' )[ 0 ] === language
			) {
				return params.offered[ i ];
			}
		}
		return '';
	}

	// The language the visitor wants now: the cookie's, else the site's.
	function wanted() {
		var found = document.cookie.match( /(?:^|;\s*)googtrans=([^;]*)/ );
		var value = '';
		try {
			value = found ? decodeURIComponent( found[ 1 ] ) : '';
		} catch ( e ) {
			value = '';
		}
		return ( value && match( value.split( '/' ).pop() ) ) || params.site;
	}

	// Let the browser translator translate the plugin's output.
	function unmark() {
		var nodes = document.querySelectorAll( '.rtbp-root[translate="no"]' );
		for ( var i = 0; i < nodes.length; i++ ) {
			nodes[ i ].removeAttribute( 'translate' );
		}
	}

	// Reload once for a language (per page and tab), else unmark.
	function follow( target ) {
		var page =
			target + '|' + window.location.pathname + window.location.search;
		var tried = true;
		try {
			tried = window.sessionStorage.getItem( KEY ) === page;
			if ( ! tried ) {
				window.sessionStorage.setItem( KEY, page );
			}
		} catch ( e ) {
			// No storage (private mode): never risk a reload loop.
		}
		if ( tried ) {
			unmark();
			return;
		}
		window.location.reload();
	}

	var last = wanted();
	if ( last !== params.locale ) {
		follow( last );
		return;
	}
	try {
		window.sessionStorage.removeItem( KEY );
	} catch ( e ) {
		// Nothing to clear.
	}
	// The switcher writes the cookie without an event to listen to.
	window.setInterval( function () {
		var now = wanted();
		if ( now !== last ) {
			last = now;
			if ( now !== params.locale ) {
				follow( now );
			}
		}
	}, 1000 );
} )();
