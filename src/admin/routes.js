/**
 * Admin routes: the single source of truth for the router, the sidebar and
 * the page header (title + description).
 *
 * Each route:
 * - `path`        Hash-router path.
 * - `group`       Sidebar section (see NAV_GROUPS). Omit or set `hidden` to
 *                 keep a route out of the sidebar (detail/create pages).
 * - `label`       Sidebar label; also the page title unless `title` is set.
 * - `description` One line under the page title.
 * - `icon`        lucide-react component.
 * - `capability`  WordPress capability needed to see it (localized caps).
 * - `accessKey`   M13 access key(s) of the page; hidden when every one is
 *                 locked (src/lib/access.js). The server enforces the same keys.
 * - `mobileTab`   Shown in the bottom tab bar on phones (keep it to 4);
 *                 `mobileLabel` is its tab label, an `_x()` string with a
 *                 "phone tab bar" context so a translator can pick a
 *                 shorter word than the menu label (French: "Accueil").
 * - `subnav`      Optional `[ { path, label, search? } ]` sub-links shown under
 *                 the item in the sidebar while one of its pages is open (or
 *                 the item is clicked); they need the item's own capability and
 *                 keys. `search` (`{ tab: 'shifts' }`) links to a tab of a
 *                 page, active only while that query matches.
 * - `redirect`    Path to send the user to instead of rendering a screen.
 * - `navOnly`     A sidebar (and search) entry only, never a router route: it
 *                 links to another route's `path`, with `navSearch`
 *                 (`{ tab: 'rooms' }`) added as the query. It is active while
 *                 that query matches; the plain entry of the same path is
 *                 not (R1-T5: report tabs as their own menu items). With
 *                 `href` it links to another page instead (an add-on's other
 *                 dashboard, R1-T18); its `subnav` items then take `href` too,
 *                 and the item folds them open instead of linking.
 * - `groupLabel`  Optional heading for the route's sidebar section, replacing
 *                 the built-in one (the first route that has it wins).
 * - `element`     Lazy component. Routes without one render the module
 *                 placeholder until their module (`module`) is built.
 *
 * Add-ons append routes through the `rtbp.admin.routes` filter (ADR-015) —
 * the free plugin never lists Pro screens itself.
 */
import { lazy } from 'react';
import { applyFilters } from '@wordpress/hooks';
import { __, _x } from '@wordpress/i18n';

import { canAccess } from '@/lib/access';
import { proPages, showsProLocked } from '@/admin/proCatalog';
import {
	BarChart3,
	BedDouble,
	CalendarPlus,
	Clock,
	Code,
	Languages,
	DoorOpen,
	Download,
	LayoutDashboard,
	Settings,
	ShieldCheck,
	Users,
	Wallet,
} from 'lucide-react';

/**
 * Sidebar sections, in display order.
 *
 * @type {Array<{key: string, label: string}>}
 */
export const NAV_GROUPS = [
	// Daily work first, then setup (R1-T5: the order hotels know from their old dashboard).
	{ key: 'overview', label: __( 'Overview', 'radius-hotel-booking' ) },
	{ key: 'frontDesk', label: __( 'Front desk', 'radius-hotel-booking' ) },
	// Empty in free; add-ons put each staff member's own pages here (My profile, My payroll).
	{ key: 'me', label: __( 'My account', 'radius-hotel-booking' ) },
	{ key: 'insights', label: __( 'Reports & data', 'radius-hotel-booking' ) },
	// Permissions; add-ons put their staff pages here too (Staff, Access roles…).
	{ key: 'team', label: __( 'Staff & access', 'radius-hotel-booking' ) },
	{ key: 'hotel', label: __( 'Hotel setup', 'radius-hotel-booking' ) },
	{ key: 'system', label: __( 'System', 'radius-hotel-booking' ) },
	// Empty in free; add-ons link the other dashboards of the site here (R1-T18).
	{
		key: 'apps',
		label: __( 'Other dashboards', 'radius-hotel-booking' ),
	},
];

/**
 * The sidebar sections holding these routes, in display order: the built-in
 * ones, then those an add-on introduces. Empty sections are left out.
 *
 * @param {Array<Object>} routes Routes to place.
 * @return {Array<{key: string, label: string, routes: Array<Object>}>} Sections.
 */
export function groupRoutes( routes ) {
	const known = NAV_GROUPS.map( ( group ) => group.key );
	const added = [ ...new Set( routes.map( ( route ) => route.group ) ) ]
		.filter( ( key ) => ! known.includes( key ) )
		.map( ( key ) => ( { key, label: key } ) );
	return [ ...NAV_GROUPS, ...added ]
		.map( ( group ) => {
			const own = routes.filter( ( route ) => route.group === group.key );
			const named = own.find( ( route ) => route.groupLabel );
			return {
				...group,
				label: named ? named.groupLabel : group.label,
				routes: own,
			};
		} )
		.filter( ( group ) => group.routes.length );
}

const VIEW = 'rtbp_view_dashboard';

const baseRoutes = [
	{
		path: '/',
		mobileTab: true,
		mobileLabel: _x(
			'Dashboard',
			'phone tab bar: keep it short',
			'radius-hotel-booking'
		),
		group: 'overview',
		label: __( 'Dashboard', 'radius-hotel-booking' ),
		description: __(
			'Today at your hotel, at a glance',
			'radius-hotel-booking'
		),
		icon: LayoutDashboard,
		capability: VIEW,
		accessKey: 'page.dashboard',
		element: lazy( () => import( '@/modules/Dashboard' ) ),
	},
	{
		path: '/bookings/new',
		mobileTab: true,
		mobileLabel: _x(
			'New',
			'phone tab bar: new booking, keep it short',
			'radius-hotel-booking'
		),
		group: 'frontDesk',
		label: __( 'New booking', 'radius-hotel-booking' ),
		description: __(
			'Take a walk-in booking at the front desk',
			'radius-hotel-booking'
		),
		icon: CalendarPlus,
		capability: VIEW,
		accessKey: 'bookings.create',
		element: lazy( () => import( '@/modules/Bookings/New' ) ),
	},
	{
		path: '/bookings',
		mobileTab: true,
		mobileLabel: _x(
			'Bookings',
			'phone tab bar: keep it short',
			'radius-hotel-booking'
		),
		group: 'frontDesk',
		label: __( 'Bookings', 'radius-hotel-booking' ),
		description: __(
			'Every booking, arrival and departure',
			'radius-hotel-booking'
		),
		icon: BedDouble,
		capability: VIEW,
		accessKey: 'page.bookings',
		element: lazy( () => import( '@/modules/Bookings' ) ),
	},
	{
		path: '/guests',
		mobileTab: true,
		mobileLabel: _x(
			'Guests',
			'phone tab bar: keep it short',
			'radius-hotel-booking'
		),
		group: 'frontDesk',
		label: __( 'Guests', 'radius-hotel-booking' ),
		description: __(
			'Guest records, documents and stay history',
			'radius-hotel-booking'
		),
		icon: Users,
		capability: VIEW,
		accessKey: 'page.guests',
		element: lazy( () => import( '@/modules/Guests' ) ),
	},
	{
		// One booking (M03). Title comes from the `/bookings` route.
		path: '/bookings/:id',
		hidden: true,
		label: __( 'Booking', 'radius-hotel-booking' ),
		capability: VIEW,
		accessKey: 'page.bookings',
		element: lazy( () => import( '@/modules/Bookings/Detail' ) ),
	},
	{
		// One guest. Title comes from the `/guests` route.
		path: '/guests/:id',
		hidden: true,
		label: __( 'Guest', 'radius-hotel-booking' ),
		capability: VIEW,
		accessKey: 'page.guests',
		element: lazy( () => import( '@/modules/Guests/Detail' ) ),
	},
	{
		path: '/payments',
		group: 'frontDesk',
		label: __( 'Payments', 'radius-hotel-booking' ),
		description: __(
			'Payments received and bookings to follow up',
			'radius-hotel-booking'
		),
		icon: Wallet,
		capability: VIEW,
		accessKey: 'page.bookings',
		element: lazy( () => import( '@/modules/Payments' ) ),
	},
	{
		path: '/rooms',
		group: 'hotel',
		label: __( 'Rooms & floors', 'radius-hotel-booking' ),
		description: __(
			'Room types, floors and every physical room',
			'radius-hotel-booking'
		),
		icon: DoorOpen,
		capability: VIEW,
		accessKey: 'page.rooms',
		subnav: [
			{
				path: '/rooms/new',
				label: __( 'Add room type', 'radius-hotel-booking' ),
			},
			{
				path: '/rooms/all',
				label: __( 'All rooms', 'radius-hotel-booking' ),
			},
			{
				path: '/rooms/floors',
				label: __( 'Floors', 'radius-hotel-booking' ),
			},
			{
				path: '/rooms/amenities',
				label: __( 'Amenities', 'radius-hotel-booking' ),
			},
		],
		element: lazy( () => import( '@/modules/Rooms' ) ),
	},
	{
		path: '/rooms/all',
		hidden: true,
		label: __( 'All rooms', 'radius-hotel-booking' ),
		description: __(
			'Every room of the hotel; select rooms to change them together',
			'radius-hotel-booking'
		),
		capability: VIEW,
		accessKey: 'page.rooms',
		element: lazy( () => import( '@/modules/Rooms/AllRooms' ) ),
	},
	{
		path: '/rooms/amenities',
		hidden: true,
		label: __( 'Amenities', 'radius-hotel-booking' ),
		description: __(
			'The amenities room types pick from',
			'radius-hotel-booking'
		),
		capability: VIEW,
		accessKey: 'page.rooms',
		element: lazy( () => import( '@/modules/Rooms/Amenities' ) ),
	},
	{
		// One room type (`new` = add one). Title comes from the `/rooms` route.
		path: '/rooms/:id',
		hidden: true,
		label: __( 'Room type', 'radius-hotel-booking' ),
		capability: VIEW,
		accessKey: 'page.rooms',
		element: lazy( () => import( '@/modules/Rooms/Detail' ) ),
	},
	{
		path: '/rate-plans',
		group: 'hotel',
		label: __( 'Rate plans', 'radius-hotel-booking' ),
		description: __(
			'Stay windows such as Half Day or Overnight, and their prices',
			'radius-hotel-booking'
		),
		icon: Clock,
		capability: VIEW,
		accessKey: 'page.rates',
		element: lazy( () => import( '@/modules/RatePlans' ) ),
	},
	{
		path: '/reports',
		group: 'insights',
		label: __( 'Reports', 'radius-hotel-booking' ),
		description: __( 'Sales and other reports', 'radius-hotel-booking' ),
		icon: BarChart3,
		capability: VIEW,
		accessKey: [ 'page.reports_sales', 'page.reports_rooms' ],
		element: lazy( () => import( '@/modules/Reports' ) ),
	},
	{
		path: '/exports',
		group: 'insights',
		label: __( 'Exports', 'radius-hotel-booking' ),
		description: __(
			'Export bookings and guests to a spreadsheet',
			'radius-hotel-booking'
		),
		icon: Download,
		capability: VIEW,
		accessKey: 'page.exports',
		element: lazy( () => import( '@/modules/Exports' ) ),
	},
	{
		path: '/permissions',
		group: 'team',
		label: __( 'Permissions', 'radius-hotel-booking' ),
		description: __(
			'Choose what each staff role may open and do',
			'radius-hotel-booking'
		),
		icon: ShieldCheck,
		capability: VIEW,
		accessKey: 'access.manage',
		// The permission map is stored as the `access` settings section.
		element: lazy( () => import( '@/modules/Permissions' ) ),
	},
	{
		path: '/shortcodes',
		group: 'system',
		label: __( 'Shortcodes', 'radius-hotel-booking' ),
		description: __(
			'Shortcodes to place the booking pages on your site',
			'radius-hotel-booking'
		),
		icon: Code,
		capability: VIEW,
		accessKey: 'page.settings',
		element: lazy( () => import( '@/modules/Shortcodes' ) ),
	},
	{
		path: '/translations',
		group: 'system',
		label: __( 'Translations', 'radius-hotel-booking' ),
		description: __(
			'Room types, rate plans, amenities and floors in each language',
			'radius-hotel-booking'
		),
		icon: Languages,
		capability: VIEW,
		accessKey: 'room_types.translate',
		element: lazy( () => import( '@/modules/ContentTranslations' ) ),
	},
	{
		path: '/settings',
		group: 'system',
		label: __( 'Settings', 'radius-hotel-booking' ),
		description: __(
			'Hotel details, booking rules and appearance',
			'radius-hotel-booking'
		),
		icon: Settings,
		capability: VIEW,
		accessKey: 'page.settings',
		element: lazy( () => import( '@/modules/Settings' ) ),
	},
];

/*
 * Developer UI kit (#/dev/ui): only with WP_DEBUG on, for administrators
 * (LoadAssets localizes `dev_ui`). Lazy chunk; hidden from menu and search.
 */
if ( window.radius_hotel_booking_param?.dev_ui ) {
	baseRoutes.push( {
		path: '/dev/ui',
		hidden: true,
		label: 'UI kit',
		description: 'Every shared component in every state (WP_DEBUG only)',
		element: lazy( () => import( '@/modules/DevUi' ) ),
	} );
}

let cache = null;

/**
 * All routes, including those add-ons register. Computed once, on first use;
 * main.jsx mounts on DOMContentLoaded so every add-on script has run by then.
 *
 * @return {Array<Object>} Routes.
 */
export function getRoutes() {
	if ( ! cache ) {
		const filtered = applyFilters( 'rtbp.admin.routes', baseRoutes );
		cache = ( Array.isArray( filtered ) ? filtered : baseRoutes ).filter(
			( route ) => route && typeof route.path === 'string'
		);
		// Pro not active: its pages show locked (lock + PRO badge, an upgrade page).
		if ( showsProLocked() ) {
			const Screen = lazy( () => import( '@/modules/ProLocked' ) );
			proPages()
				.filter(
					( page ) => ! cache.some( ( r ) => r.path === page.path )
				)
				.forEach( ( { after, ...page } ) => {
					const route = { ...page, locked: true, element: Screen };
					// `after`: right below that page in its sidebar group.
					const at = after
						? cache.map( ( r ) => r.path ).lastIndexOf( after )
						: -1;
					if ( at >= 0 ) {
						cache.splice( at + 1, 0, route );
					} else {
						cache.push( route );
					}
				} );
		}
	}
	return cache;
}

/**
 * Whether the current user may see a route: its capability, and its access
 * key(s) not all locked. The REST layer is the real gate; this keeps the menu
 * honest. Components that call it subscribe with `useAccessMap()` so they
 * re-render when the map changes.
 *
 * @param {Object} route Route.
 * @return {boolean} Visible.
 */
export function canSee( route ) {
	// A locked Pro page: PHP shows these to administrators only (upgrade.locked).
	if ( route.locked ) {
		return showsProLocked();
	}
	const caps = window.radius_hotel_booking_param?.capabilities;
	if ( route.capability && caps && caps[ route.capability ] !== true ) {
		return false;
	}
	return canAccess( route.accessKey );
}

/**
 * The route that best matches a pathname: exact first, then the longest
 * matching prefix (so `/bookings/42` resolves to `/bookings`), then a route
 * with `:params` and no parent (an add-on's `/scan/:id`).
 *
 * @param {string} pathname Current pathname.
 * @return {Object|undefined} Route.
 */
export function matchRoute( pathname ) {
	const routes = getRoutes().filter( ( route ) => ! route.navOnly );
	const exact = routes.find( ( route ) => route.path === pathname );
	if ( exact ) {
		return exact;
	}
	const prefix = routes
		.filter(
			( route ) =>
				route.path !== '/' && pathname.startsWith( route.path + '/' )
		)
		.sort( ( a, b ) => b.path.length - a.path.length )[ 0 ];
	if ( prefix ) {
		return prefix;
	}
	const parts = pathname.split( '/' );
	return routes.find( ( route ) => {
		const pattern = String( route.path || '' ).split( '/' );
		return (
			route.path.includes( ':' ) &&
			pattern.length === parts.length &&
			pattern.every( ( part, i ) =>
				part.startsWith( ':' ) ? '' !== parts[ i ] : part === parts[ i ]
			)
		);
	} );
}

/**
 * Where a menu entry links to: its path, plus `navSearch` as the query.
 *
 * @param {Object} route Route.
 * @return {string} Link target.
 */
export function navTarget( route ) {
	if ( route.href ) {
		return route.href;
	}
	if ( ! route.navSearch ) {
		return route.path;
	}
	return `${ route.path }?${ new URLSearchParams( route.navSearch ) }`;
}

/**
 * A key unique among menu entries (several can share a path).
 *
 * @param {Object} route Route.
 * @return {string} Key.
 */
export function navKey( route ) {
	return navTarget( route );
}
