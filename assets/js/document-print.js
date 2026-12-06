/**
 * Invoices and receipts shown in the browser: the Print button.
 * Added by DocumentEndpoint only when a document is shown (not downloaded or
 * rendered to PDF), so the button stays hidden where it cannot work.
 */
( function () {
	document.querySelectorAll( '[data-rtbp-print]' ).forEach( function ( button ) {
		var bar = button.closest( '.actions' );
		if ( bar ) {
			bar.hidden = false;
		}
		button.addEventListener( 'click', function () {
			window.print();
		} );
	} );
} )();
