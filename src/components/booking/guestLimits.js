/**
 * The arrivals a guest may pick on the website (M04, 4.8, 4.9) — the server's
 * own rules (`AvailabilityService`), mirrored so the date pickers disable what
 * the API would refuse anyway:
 * - today only while same-day booking is on **and** the cut-off has not been
 *   reached (the server refuses at `now >= cutoff`), or, past it, while the
 *   website sells slots that have already started (the server then decides
 *   slot by slot: started ones until their stop time, the rest refused);
 * - yesterday while a stay that started yesterday evening is still on sale
 *   (`startedOvernightUntil`, site time): a guest arriving at 03:00 books last
 *   night's Overnight 20:00→08:00 by choosing yesterday, as the server allows;
 * - no later than today + the booking window (0 = no limit).
 */
import { addDaysYmd, siteNowTime, siteToday } from '@/lib/format';

/**
 * @param {Object}  rules                   `radius_hotel_booking_site_param.booking`.
 * @param {number}  rules.bookingWindowDays Days ahead (0 = unlimited).
 * @param {boolean} rules.sameDayEnabled    Same-day bookings allowed.
 * @param {string}  rules.sameDayCutoff     `HH:MM`, site time.
 * @param {boolean} rules.startedSlots      Started same-day slots on sale.
 * @param {string}  rules.startedOvernightUntil `HH:MM` until which yesterday's overnight stays sell ('' = never).
 * @return {{min: string, max: string}} First and last arrival, `Y-m-d` ('' = no limit).
 */
export function guestDateLimits( rules = {} ) {
	const today = siteToday();
	const sameDayOpen =
		Boolean( rules.sameDayEnabled ) &&
		( Boolean( rules.startedSlots ) ||
			siteNowTime() < ( rules.sameDayCutoff || '14:00' ) );
	const window = Number( rules.bookingWindowDays ) || 0;
	const lastNightOpen =
		Boolean( rules.startedOvernightUntil ) &&
		siteNowTime() < rules.startedOvernightUntil;
	let min = sameDayOpen ? today : addDaysYmd( today, 1 );
	if ( lastNightOpen ) {
		min = addDaysYmd( today, -1 );
	}
	return {
		min,
		max: window > 0 ? addDaysYmd( today, window ) : '',
	};
}

/**
 * The public booking rules from the site payload.
 *
 * @return {Object} Rules (`Frontend\Embeds::rules()`).
 */
export function siteBookingRules() {
	return (
		( typeof window !== 'undefined' &&
			window.radius_hotel_booking_site_param?.booking ) ||
		{}
	);
}

/**
 * The search a guest arrived with (the search bar's query string), kept only
 * where it fits the website's rules; the rest falls back to the defaults.
 * The dates have no default: a guest must pick them before any room is shown.
 *
 * @param {Object} rules  Public booking rules.
 * @param {Object} limits `{ min, max }` arrivals (`guestDateLimits()`).
 * @return {Object} `{ arrival, departure, adults, children, rooms, room_type_id }`.
 */
export function searchFromUrl( rules, limits ) {
	const url = new URLSearchParams( window.location.search );
	const valid = ( ymd ) =>
		/^\d{4}-\d{2}-\d{2}$/.test( ymd || '' ) &&
		ymd >= limits.min &&
		( ! limits.max || ymd <= limits.max );
	// Arrival only: the form opens on today, like a hotel's desk.
	const today = siteToday();
	const fallback =
		'arrival' === rules.searchDates && valid( today ) ? today : '';
	const arrival = valid( url.get( 'arrival' ) )
		? url.get( 'arrival' )
		: fallback;
	// Arrival only (Settings → Website): the search is that one day.
	const departure =
		arrival &&
		'arrival' !== rules.searchDates &&
		valid( url.get( 'departure' ) ) &&
		url.get( 'departure' ) >= arrival
			? url.get( 'departure' )
			: arrival;
	const between = ( value, min, max, fallback ) => {
		const n = Number( value );
		return Number.isInteger( n ) && n >= min && n <= max ? n : fallback;
	};
	return {
		arrival,
		departure,
		adults: between( url.get( 'adults' ), 1, 20, rules.defaultAdults || 2 ),
		// No Children field (Settings → Public booking): adults only.
		children:
			false === rules.childrenField
				? 0
				: between( url.get( 'children' ), 0, 10, 0 ),
		rooms: between( url.get( 'rooms' ), 1, 10, 1 ),
		// From a room type page's *Book this room* (0 = every room type).
		room_type_id: between( url.get( 'room_type' ), 1, 1000000000, 0 ),
	};
}

/**
 * Whether the website asks the arrival date only (Settings → Website): a
 * stay longer than a day then asks its dates when chosen (`needsStayDates`).
 *
 * @param {Object} rules Public booking rules.
 * @return {boolean} Arrival only.
 */
export function arrivalOnly( rules = {} ) {
	return 'arrival' === rules.searchDates;
}

/**
 * Whether a rate asks its own check-in and check-out when the search has the
 * arrival date only: a flexible stay (its check-in time) or one that can
 * last several days or nights (`multi_unit`). Others are that day's slot.
 *
 * @param {Object} rate A rate from the search.
 * @return {boolean} Asks its dates.
 */
export function needsStayDates( rate ) {
	return Boolean( rate?.checkin || rate?.multi_unit );
}
