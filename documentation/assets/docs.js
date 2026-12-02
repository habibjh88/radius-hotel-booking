/*
 * Radius Hotel Booking documentation: mobile menu, sidebar filter and the
 * on-page contents built from each page's h2 headings. The pages read fine
 * without it.
 */
( function () {
	'use strict';

	// Mobile menu.
	var toggle = document.querySelector( '.menu-toggle' );
	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			document.body.classList.toggle( 'nav-open' );
		} );
	}

	// Bring the current page's link into view inside the sidebar (only the
	// sidebar scrolls, never the page), centred when it sits below the fold.
	var sidebar = document.querySelector( '.sidebar' );
	var current = sidebar && sidebar.querySelector( 'a.active' );
	if ( current ) {
		var top = current.offsetTop - sidebar.offsetTop;
		if ( top + current.offsetHeight > sidebar.clientHeight - 24 ) {
			sidebar.scrollTop = top - sidebar.clientHeight / 2 + current.offsetHeight / 2;
		}
	}

	// Sidebar filter: hides the links whose title does not match.
	var search = document.querySelector( '.search' );
	if ( search ) {
		search.addEventListener( 'input', function () {
			var query = search.value.trim().toLowerCase();
			document.querySelectorAll( '.nav-group' ).forEach( function ( group ) {
				var shown = 0;
				group.querySelectorAll( 'li' ).forEach( function ( item ) {
					var match =
						! query ||
						item.textContent.toLowerCase().indexOf( query ) !== -1 ||
						( item.getAttribute( 'data-keywords' ) || '' ).indexOf( query ) !== -1;
					item.classList.toggle( 'hidden', ! match );
					shown += match ? 1 : 0;
				} );
				group.style.display = shown ? '' : 'none';
			} );
		} );
	}

	// On-page contents.
	var toc = document.querySelector( '.toc ul' );
	var headings = document.querySelectorAll( 'article h2[id]' );
	if ( ! toc || headings.length < 2 ) {
		var box = document.querySelector( '.toc' );
		if ( box ) {
			box.style.visibility = 'hidden';
		}
		return;
	}
	var links = [];
	headings.forEach( function ( heading ) {
		var item = document.createElement( 'li' );
		var link = document.createElement( 'a' );
		link.href = '#' + heading.id;
		// The heading's own text, without a badge.
		link.textContent = ( heading.firstChild && heading.firstChild.nodeType === 3
			? heading.firstChild.textContent
			: heading.textContent
		).trim();
		item.appendChild( link );
		toc.appendChild( item );
		links.push( { link: link, heading: heading } );
	} );

	var mark = function () {
		var current = links[ 0 ];
		links.forEach( function ( entry ) {
			if ( entry.heading.getBoundingClientRect().top < 120 ) {
				current = entry;
			}
		} );
		links.forEach( function ( entry ) {
			entry.link.classList.toggle( 'active', entry === current );
		} );
	};
	window.addEventListener( 'scroll', mark, { passive: true } );
	mark();
} )();
