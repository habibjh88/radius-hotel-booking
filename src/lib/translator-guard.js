/**
 * Lets page translators (GTranslate, Google Translate, the browser's own) and
 * WordPress's emoji script (wp-emoji / twemoji, which swaps emoji such as the
 * language flags for <img class="emoji">) rewrite the React apps' text
 * without breaking them.
 *
 * A translator swaps each text node for <font> elements carrying the
 * translation and removes the original node. React still holds the removed
 * node, so its next update either throws (removeChild/insertBefore on a node
 * that moved: the app vanishes) or writes to a detached node (the new figure
 * never shows). This guard remembers which <font> run replaced which text
 * node, inside the plugin's own roots only, and puts the original back just
 * before React touches it. The translator sees fresh text and translates it
 * again, and React keeps working on the nodes it owns.
 *
 * Installed once per page, shared by the admin and public bundles.
 */

const ROOTS = '.rtbp-root, #radius-hotel-booking';
const FLAG = '__rtbpTranslatorGuard';

/** @type {WeakMap<Text, { texts: Text[], fonts: Node[] }>} */
const replaced = new WeakMap();

const inRoot = ( node ) => {
	const element = 1 === node?.nodeType ? node : node?.parentElement;
	return !! element?.closest?.( ROOTS );
};

const isFont = ( node ) => 1 === node?.nodeType && 'FONT' === node.nodeName;

let originalInsert;
let originalRemove;

/**
 * Put a replaced text node (and any text replaced by the same <font> run)
 * back where the translation or emoji pieces sit, and drop those pieces.
 *
 * @param {Node} node A node React is about to touch.
 */
function restore( node ) {
	const group = 3 === node?.nodeType ? replaced.get( node ) : null;
	if ( ! group ) {
		return;
	}
	group.texts.forEach( ( text ) => replaced.delete( text ) );
	const fonts = group.fonts.filter( ( font ) => font.isConnected );
	if ( ! fonts.length || node.isConnected ) {
		return;
	}
	const anchor = fonts[ 0 ];
	const parent = anchor.parentNode;
	group.texts.forEach( ( text ) => {
		// Google's translator marks a node it has done (`_gt_<id>`) and skips
		// it afterwards; clear the mark so the new text is translated again.
		Object.keys( text ).forEach( ( key ) => {
			if ( key.startsWith( '_gt_' ) ) {
				delete text[ key ];
			}
		} );
		if ( ! text.isConnected ) {
			originalInsert.call( parent, text, anchor );
		}
	} );
	fonts.forEach( ( font ) => {
		if ( font.parentNode ) {
			originalRemove.call( font.parentNode, font );
		}
	} );
}

/**
 * Record, per batch of mutations, which <font> run or emoji pieces replaced
 * which text.
 *
 * @param {MutationRecord[]} records Mutations.
 */
function track( records ) {
	const added = new Set();
	let elements = false;
	records.forEach( ( record ) =>
		record.addedNodes.forEach( ( node ) => {
			elements = elements || 1 === node.nodeType;
			if ( isFont( node ) ) {
				added.add( node );
			}
		} )
	);
	if ( ! elements ) {
		return;
	}
	const groups = new Map();
	records.forEach( ( record ) => {
		if ( 'childList' !== record.type || ! record.removedNodes.length ) {
			return;
		}
		// Twemoji swaps one text node for text and <img> pieces in a single
		// replaceChild. An element among the added nodes tells it apart from a
		// plain `textContent` write, which adds text only.
		const removed = record.removedNodes[ 0 ];
		const pieces = [ ...record.addedNodes ];
		if (
			1 === record.removedNodes.length &&
			3 === removed.nodeType &&
			pieces.some( ( node ) => 1 === node.nodeType ) &&
			inRoot( record.target )
		) {
			replaced.set( removed, { texts: [ removed ], fonts: pieces } );
			return;
		}
		// The translator inserts the run right before the text, then removes
		// the text: the run ends at the removal's previous sibling.
		let start = null;
		let prev = record.previousSibling;
		const fonts = [];
		while ( prev && added.has( prev ) ) {
			fonts.unshift( prev );
			start = prev;
			prev = prev.previousSibling;
		}
		if ( ! start || ! inRoot( record.target ) ) {
			return;
		}
		record.removedNodes.forEach( ( node ) => {
			if ( 3 !== node.nodeType ) {
				return;
			}
			const group = groups.get( start ) || { texts: [], fonts };
			if ( fonts.length > group.fonts.length ) {
				group.fonts = fonts;
			}
			group.texts.push( node );
			groups.set( start, group );
			replaced.set( node, group );
		} );
	} );
}

/**
 * Install the guard (idempotent).
 */
export function installTranslatorGuard() {
	if (
		'undefined' === typeof window ||
		window[ FLAG ] ||
		'function' !== typeof MutationObserver
	) {
		return;
	}
	window[ FLAG ] = true;

	const proto = Node.prototype;
	originalInsert = proto.insertBefore;
	originalRemove = proto.removeChild;

	proto.removeChild = function ( child ) {
		restore( child );
		// Moved by a translator despite the restore: nothing to remove here.
		if ( child?.parentNode !== this && inRoot( this ) ) {
			return child;
		}
		return originalRemove.call( this, child );
	};

	proto.insertBefore = function ( node, ref ) {
		restore( ref );
		if ( ref && ref.parentNode !== this && inRoot( this ) ) {
			return originalInsert.call( this, node, null );
		}
		return originalInsert.call( this, node, ref );
	};

	// React writes text updates through nodeValue; keep `data` in step too.
	[
		[ Node.prototype, 'nodeValue' ],
		[ CharacterData.prototype, 'data' ],
	].forEach( ( [ target, key ] ) => {
		const descriptor = Object.getOwnPropertyDescriptor( target, key );
		if ( ! descriptor?.set || ! descriptor.configurable ) {
			return;
		}
		Object.defineProperty( target, key, {
			...descriptor,
			set( value ) {
				restore( this );
				descriptor.set.call( this, value );
			},
		} );
	} );

	const start = () =>
		new MutationObserver( track ).observe( document.body, {
			childList: true,
			subtree: true,
		} );
	if ( document.body ) {
		start();
	} else {
		document.addEventListener( 'DOMContentLoaded', start, { once: true } );
	}
}
