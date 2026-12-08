/**
 * Public app entry.
 *
 * Every public embed (shortcode, block, Elementor widget — M04) prints its own
 * mount node, `<div class="rtbp-root rtbp-site-mount" data-embed="search|booking" …>`,
 * so a search bar and the booking flow can share a page. Each node gets its own
 * React root; its `data-*` attributes carry the embed's options. The original
 * single node `#radius-hotel-booking-site` still mounts as a booking embed.
 */
// First: sets where lazy chunks load from (see the file).
import '@/lib/public-path';
import { createRoot } from 'react-dom/client';

import App from './App';
import { installTranslatorGuard } from '@/lib/translator-guard';
import '../site.css';

// Page translators (GTranslate, the browser's own) may translate the app.
installTranslatorGuard();

/**
 * Mount every embed node inside `root` that has no app yet.
 *
 * @param {ParentNode} root Where to look.
 */
function mountAll( root ) {
	root.querySelectorAll(
		'.rtbp-site-mount, #radius-hotel-booking-site'
	).forEach( ( node ) => {
		// Mount once, even if the page prints the same node twice or the script runs again.
		if ( node.dataset.rtbpMounted ) {
			return;
		}
		node.dataset.rtbpMounted = '1';
		const { embed = 'booking', ...options } = node.dataset;
		createRoot( node ).render(
			<App embed={ embed } options={ options } />
		);
	} );
}

mountAll( document );

// Elementor's editor re-renders a widget after the page has loaded (dropped in,
// or a control changed): mount the new node it prints.
function hookElementor() {
	window.elementorFrontend?.hooks?.addAction(
		'frontend/element_ready/global',
		( $scope ) => $scope?.[ 0 ] && mountAll( $scope[ 0 ] )
	);
}
if ( window.elementorFrontend?.hooks ) {
	hookElementor();
} else {
	window.addEventListener( 'elementor/frontend/init', hookElementor, {
		once: true,
	} );
}
