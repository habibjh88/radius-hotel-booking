/**
 * The booking flow (M02; M04 mounts it with `mode="guest"`): dates and
 * guests → rates by room type → room (held on pick; several rooms per
 * booking) → guest (find or new, banned banner) → summary and confirm →
 * the booking's reference. One search drives every step; a chosen rate is kept by its
 * ids, so a new search updates its price and availability in place. The
 * check-in time is always part of the search (fixed plans ignore it): today
 * it starts at the next half hour, later days at 08:00.
 */
import { useEffect, useRef, useState } from 'react';
import { useQueryClient } from '@tanstack/react-query';
import { __, _n, sprintf } from '@wordpress/i18n';
import { AlertTriangle } from 'lucide-react';

import Panel from '@/components/common/Panel';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import {
	addDaysYmd,
	formatDate,
	formatDateRange,
	siteToday,
} from '@/lib/format';
import { toast, toastError } from '@/lib/toast';
import { post } from '@/api/client';
import AccountBar, {
	SignInGate,
	accountSettings,
	useAccount,
} from './AccountBar';
import BookingDone from './BookingDone';
import BookingLines from './BookingLines';
import DatesBar, { ArrivalTimeField } from './DatesBar';
import GuestStep, { EMPTY_GUEST } from './GuestStep';
import HoldChip from './HoldChip';
import RateList from './RateList';
import RoomSelection from './RoomSelection';
import SummaryStep from './SummaryStep';
import { AVAILABILITY_KEY, searchIsValid, useAvailability } from './api';
import GuestBookingOnePage from './GuestBookingOnePage';
import GuestBookingSteps from './GuestBookingSteps';
import { EMPTY_GUEST_FORM } from './GuestForm';
import { lockedFieldsOf } from './expressPatch';
import {
	arrivalOnly,
	guestDateLimits,
	needsStayDates,
	searchFromUrl,
	siteBookingRules,
} from './guestLimits';
import { RoomCountPrompt, StayPrompt } from './GuestParts';
import { useHolds } from './holds';
import { allowLeave } from './leaveGuard';
import { checkinRange, defaultCheckin } from './rates';

/**
 * A desk panel's title with its step number (customer first, as on the
 * hotel's old screen).
 *
 * @param {Object}      props          Props.
 * @param {number}      props.n        Step.
 * @param {JSX.Element} props.children Title.
 * @return {JSX.Element} Title.
 */
const StepTitle = ( { n, children } ) => (
	<span className="inline-flex items-center gap-2">
		<span className="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-foreground">
			{ n }
		</span>
		{ children }
	</span>
);

/**
 * The chosen rate, looked up in the latest search.
 *
 * @param {Object|undefined} data   Search result.
 * @param {Object|null}      choice `{ room_type_id, rate_plan_id }`.
 * @return {{type: Object, rate: Object}|null} The room type and rate, or null.
 */
const findChoice = ( data, choice ) => {
	if ( ! data || ! choice ) {
		return null;
	}
	const type = ( data.room_types || [] ).find(
		( t ) => t.id === choice.room_type_id
	);
	const rate = type?.rates?.find(
		( r ) => r.rate_plan_id === choice.rate_plan_id
	);
	return type && rate ? { type, rate } : null;
};

/**
 * Whether two windows (`{ start_gmt, end_gmt }`) overlap.
 *
 * @param {Object} a Window.
 * @param {Object} b Window.
 * @return {boolean} Overlap.
 */
const overlaps = ( a, b ) =>
	Boolean( a && b ) &&
	new Date( a.start_gmt ) < new Date( b.end_gmt ) &&
	new Date( b.start_gmt ) < new Date( a.end_gmt );

/**
 * @param {Object}  props           Props.
 * @param {string}  props.mode      `desk` (staff) or `guest` (the website, M04).
 * @param {string}  [props.layout]  Website: `steps` (one step at a time) or `onepage`.
 * @param {boolean} [props.visible] Website: false while its popup is closed.
 * @param {string}  [props.roomDetails] Website: "Room details" opens its `page` or a `popup`.
 * @param {string}  [props.roomCard] Website: room type card, `classic` or `split`.
 * @param {number}  [props.ratesShown] Website: rates per room type before "Show more" (0: all).
 * @param {boolean} [props.priceBreakdown] Website: an info icon beside each rate's price opens its breakdown.
 * @param {boolean} [props.roomCounts] Website: show how many rooms are available / free per room type and rate.
 * @return {JSX.Element} Flow.
 */
export default function BookingFlow( {
	mode = 'desk',
	layout = 'steps',
	visible = true,
	roomDetails = 'page',
	roomCard = 'classic',
	ratesShown = 4,
	priceBreakdown = false,
	roomCounts = true,
} ) {
	// The website (M04): its own endpoints and rules; the flow is the same.
	const guestMode = 'guest' === mode;
	const [ rules ] = useState( () => ( guestMode ? siteBookingRules() : {} ) );
	const [ limits ] = useState( () =>
		guestMode ? guestDateLimits( rules ) : null
	);
	const [ search, setSearch ] = useState( () => {
		if ( guestMode ) {
			// The search the guest brought from the search bar.
			const { arrival, departure, adults, children, room_type_id } =
				searchFromUrl( rules, limits );
			return {
				arrival,
				departure,
				adults,
				children,
				room_type_id,
				checkin_time: defaultCheckin( arrival ),
			};
		}
		const today = siteToday();
		return {
			arrival: today,
			departure: today,
			adults: 1,
			children: 0,
			// Always sent: fixed plans ignore it, flexible plans start there.
			checkin_time: defaultCheckin( today ),
		};
	} );
	// The guest's own details and consent (website only).
	const [ guestForm, setGuestForm ] = useState( EMPTY_GUEST_FORM );
	const [ consent, setConsent ] = useState( false );
	const [ rulesAccepted, setRulesAccepted ] = useState( false );
	// The signed-in visitor (Settings → Guest accounts): their details fill the form once.
	const { data: account, isFetched: accountChecked } =
		useAccount( guestMode );
	useEffect( () => {
		const details = account?.signed_in ? account.details : null;
		if ( ! details ) {
			return;
		}
		setGuestForm( ( prev ) => {
			// A guest record: the booking goes to it as it is, so its details
			// replace anything typed and are shown locked.
			const locked = !! details.on_file;
			const next = {
				...prev,
				details_locked: locked,
				// Only what the record has is locked; an e-mail it lacks is typed.
				locked_fields: locked ? lockedFieldsOf( details ) : [],
			};
			[ 'first_name', 'last_name', 'phone', 'email' ].forEach(
				( key ) => {
					if ( locked && details[ key ] ) {
						next[ key ] = details[ key ];
					} else if ( ! next[ key ] && details[ key ] ) {
						next[ key ] = details[ key ];
					}
				}
			);
			if ( details.id_on_file && ! next.id_number ) {
				next.id_on_file = true;
				next.id_type = details.id_type;
				next.id_hint = details.id_hint;
			}
			return next;
		} );
	}, [ account ] );
	// Until staff set the time themselves, it follows the arrival date.
	const [ timeTouched, setTimeTouched ] = useState( false );
	const [ choice, setChoice ] = useState( null );
	// Arrival only (Settings → Website): the stay asked for a longer rate, and
	// the rate waiting for that stay's search before it is held.
	const onlyArrival = guestMode && arrivalOnly( rules );
	const [ stayAsk, setStayAsk ] = useState( null );
	const [ pendingStay, setPendingStay ] = useState( null );
	// The booking's rooms so far (2.12), each held (2.14).
	const [ lines, setLines ] = useState( [] );
	const [ pending, setPending ] = useState( 0 );
	// The rate a room is being held at from its Select button (no room choice).
	const [ holding, setHolding ] = useState( null );
	// The guest (2.7–2.9): an existing one, or the fields of a new one.
	const [ guest, setGuest ] = useState( {
		mode: 'find',
		guest: null,
		fields: EMPTY_GUEST,
	} );
	// Summary (2.10, 2.11) and the answer of Confirm.
	const [ payment, setPayment ] = useState( 'unpaid' );
	// *Paid now*: how it was paid (a ledger row, M05) and its reference.
	const [ paidWith, setPaidWith ] = useState( {
		method: '',
		reference: '',
		extra: {},
	} );
	const [ note, setNote ] = useState( '' );
	const [ submitting, setSubmitting ] = useState( false );
	const [ failed, setFailed ] = useState( -1 );
	const [ priceChange, setPriceChange ] = useState( null );
	const [ guestErrors, setGuestErrors ] = useState( {} );
	// A new guest's phone or e-mail already on file under another name.
	const [ guestMatch, setGuestMatch ] = useState( null );
	const [ done, setDone ] = useState( null );
	const queryClient = useQueryClient();
	const holds = useHolds( guestMode ? 'public/holds' : 'holds' );
	// No dates picked yet on the website: show every room type for a day a
	// guest may book, so there is something to browse. Tomorrow at the
	// earliest: later today, the plans that already started would be missing.
	// Choosing a rate then asks for the dates (GuestBookingSteps).
	const previewDay = guestMode
		? [ limits.min, addDaysYmd( siteToday(), 1 ) ].sort()[ 1 ]
		: '';
	const browsed =
		guestMode && ! searchIsValid( search )
			? { ...search, arrival: previewDay, departure: previewDay }
			: search;
	// With the token, the booking's own holds do not count as busy.
	const availability = useAvailability(
		{
			...browsed,
			hold_token: holds.token,
		},
		guestMode ? 'public/availability' : 'availability'
	);
	const chosen = findChoice( availability.data, choice );
	// The time field stays once shown: a time that leaves no flexible rate in
	// the results (hidden when sold out) must not take the field away with it.
	const lastCheckin = useRef( null );
	const found = checkinRange( availability.data, chosen?.rate );
	if ( found ) {
		lastCheckin.current = found;
	}
	const checkin = found || lastCheckin.current;

	// Keep the default time inside the flexible plan's allowed range.
	useEffect( () => {
		if ( ! checkin || timeTouched ) {
			return;
		}
		const fitted = defaultCheckin( search.arrival, checkin );
		if ( fitted !== search.checkin_time ) {
			setSearch( ( prev ) => ( { ...prev, checkin_time: fitted } ) );
		}
	}, [ checkin, timeTouched, search.arrival, search.checkin_time ] );

	const change = ( fields ) => {
		if ( 'checkin_time' in fields ) {
			setTimeTouched( true );
		}
		setSearch( ( prev ) => {
			const next = { ...prev, ...fields };
			if (
				fields.arrival &&
				! timeTouched &&
				! ( 'checkin_time' in fields )
			) {
				next.checkin_time = defaultCheckin( fields.arrival, checkin );
			}
			return next;
		} );
	};

	const select = ( type, rate ) => {
		// Arrival only (Settings → Website): a stay of more than one day first
		// asks its own dates (StayPrompt), checked before anything is held.
		if ( onlyArrival && needsStayDates( rate ) ) {
			setStayAsk( {
				type,
				rate,
				error: '',
				most:
					false === rules.guestPicksRoom
						? Math.min( left, Number( rate.free_count ) || 1 )
						: 0,
				initial: {
					arrival: search.arrival,
					checkin_time: rate.checkin
						? defaultCheckin( search.arrival, rate.checkin )
						: '',
					departure: '',
					count: 1,
				},
			} );
			return;
		}
		// On the website without a choice of room, choosing a fixed rate holds a
		// room at once; a flexible one first asks its arrival time with the rate.
		if ( guestMode && false === rules.guestPicksRoom && ! rate.checkin ) {
			assign( type, rate );
			return;
		}
		setChoice( {
			room_type_id: type.id,
			rate_plan_id: rate.rate_plan_id,
		} );
		if ( ! guestMode ) {
			// The desk's room numbers sit under the rates: bring them into view.
			window.setTimeout(
				() =>
					roomRef.current?.scrollIntoView( {
						behavior: 'smooth',
						block: 'start',
					} ),
				150
			);
		}
	};

	// Rooms already in this booking for an overlapping time.
	const taken = chosen
		? lines
				.filter( ( line ) =>
					overlaps( line.window, chosen.rate.window )
				)
				.map( ( line ) => line.room_id )
		: [];

	// Rooms the booking may take (Settings → Booking; the server enforces it too).
	const maxRooms = Math.max(
		1,
		Number(
			guestMode
				? rules.maxRooms
				: window.radius_hotel_booking_param?.max_rooms
		) || ( guestMode ? 10 : 50 )
	);
	const left = Math.max( 0, maxRooms - lines.length );
	// The rate rooms were last held at: "Add another room" reopens it.
	const [ lastChoice, setLastChoice ] = useState( null );
	// The desk's room numbers, under the rates.
	const roomRef = useRef( null );

	// Without a choice of room: how many rooms, asked in a popup when more
	// than one can be taken; one room is held at once.
	const [ askCount, setAskCount ] = useState( null );
	const assign = ( type, rate ) => {
		if ( pending ) {
			return; // A room is already being held: no second hold.
		}
		const most = Math.min( left, Number( rate.free_count ) || 1 );
		if ( most > 1 ) {
			setAskCount( { type, rate, most } );
			return;
		}
		assignCount( type, rate, 1 );
	};
	const assignCount = ( type, rate, count ) => {
		setAskCount( null );
		// The clicked Select shows a spinner until the rooms are held.
		setHolding( {
			room_type_id: type.id,
			rate_plan_id: rate.rate_plan_id,
		} );
		( count > 1
			? holdRooms( count, { type, rate } )
			: holdRoom( type, rate, null )
		).finally( () => setHolding( null ) );
	};

	// The stay's dates from StayPrompt: search that exact stay; the effect
	// below holds the rate once the answer is in, or says why it cannot.
	const confirmStay = ( values ) => {
		setStayAsk( ( prev ) =>
			prev ? { ...prev, initial: values, error: '' } : prev
		);
		setPendingStay( {
			room_type_id: stayAsk.type.id,
			rate_plan_id: stayAsk.rate.rate_plan_id,
			count: values.count,
		} );
		change( {
			arrival: values.arrival,
			departure: values.departure,
			...( values.checkin_time
				? { checkin_time: values.checkin_time }
				: {} ),
		} );
	};
	useEffect( () => {
		if (
			! pendingStay ||
			availability.isFetching ||
			availability.isPlaceholderData
		) {
			return;
		}
		const data = availability.data;
		if (
			! data?.span ||
			data.span.arrival !== search.arrival ||
			data.span.departure !== search.departure
		) {
			return;
		}
		const found = findChoice( data, pendingStay );
		const wanted = pendingStay.count || 1;
		setPendingStay( null );
		const reason = found?.rate?.reasons?.[ 0 ];
		if ( ! found || ! found.rate.available ) {
			setStayAsk( ( prev ) =>
				prev
					? {
							...prev,
							error:
								reason && 'past' !== reason.code
									? reason.message
									: __(
											'This stay is not available for these dates. Please choose other dates.',
											'radius-hotel-booking'
									  ),
					  }
					: prev
			);
			return;
		}
		const free = Number( found.rate.free_count ) || 1;
		if ( false === rules.guestPicksRoom && wanted > free ) {
			setStayAsk( ( prev ) =>
				prev
					? {
							...prev,
							most: Math.min( left, free ),
							error: sprintf(
								/* translators: %d: rooms free for the stay. */
								_n(
									'Only %d room is free for these dates.',
									'Only %d rooms are free for these dates.',
									free,
									'radius-hotel-booking'
								),
								free
							),
					  }
					: prev
			);
			return;
		}
		setStayAsk( null );
		if ( false === rules.guestPicksRoom ) {
			assignCount( found.type, found.rate, Math.max( 1, wanted ) );
		} else {
			setChoice( {
				room_type_id: found.type.id,
				rate_plan_id: found.rate.rate_plan_id,
			} );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [
		pendingStay,
		availability.isFetching,
		availability.isPlaceholderData,
		availability.data,
		search.arrival,
		search.departure,
	] );
	// Arrival only: once nothing is being chosen or held, the search is that
	// one day again (a longer stay set its own departure to be checked).
	useEffect( () => {
		if (
			! onlyArrival ||
			choice ||
			pendingStay ||
			stayAsk ||
			holding ||
			pending ||
			search.departure === search.arrival
		) {
			return;
		}
		setSearch( ( prev ) => ( { ...prev, departure: prev.arrival } ) );
	}, [
		onlyArrival,
		choice,
		pendingStay,
		stayAsk,
		holding,
		pending,
		search.arrival,
		search.departure,
	] );

	// What every hold of this rate sends.
	const holdRequest = ( type, rate ) => ( {
		room_type_id: type.id,
		rate_plan_id: rate.rate_plan_id,
		arrival: search.arrival,
		units: rate.units,
		...( rate.checkin ? { checkin_time: search.checkin_time } : {} ),
		// The website always sends the party (checked against the room type) and the span.
		...( guestMode
			? {
					departure: search.departure,
					adults: Number( search.adults ),
					children: Number( search.children ),
			  }
			: {} ),
	} );

	// A held room as a line of the booking.
	const lineOf = ( hold, type, rate ) => ( {
		key: hold.id,
		hold_id: hold.id,
		room_id: hold.room_id,
		room_number: hold.room,
		room_type_id: type.id,
		room_type_name: type.name,
		rate_plan_id: rate.rate_plan_id,
		rate_name: rate.name,
		arrival: search.arrival,
		// Tonight's midnight slot starts the next day: show that date.
		arrival_label: formatDate(
			rate.tonight && rate.window ? rate.window.start : search.arrival
		),
		units: rate.units,
		checkin_time: rate.checkin ? search.checkin_time : '',
		adults: Number( search.adults ),
		children: Number( search.children ),
		window: hold.window,
		total: hold.total,
	} );

	// After rooms are held: the desk stays on the rate (more rooms can be
	// ticked); the website moves on to the details, and remembers the rate.
	const held = ( type, rate ) => {
		const at = { room_type_id: type.id, rate_plan_id: rate.rate_plan_id };
		// A stay with its own dates is chosen again from the rates (new dates).
		setLastChoice( {
			...at,
			stay: onlyArrival && needsStayDates( rate ),
		} );
		setChoice( guestMode ? null : at );
	};

	// Hold a room of this rate (room null: the website assigns the first free one).
	const holdRoom = async ( type, rate, room ) => {
		setPending( room ? room.id : -1 );
		try {
			const hold = await holds.place( {
				...( room ? { room_id: room.id } : {} ),
				...holdRequest( type, rate ),
			} );
			setLines( ( prev ) => [ ...prev, lineOf( hold, type, rate ) ] );
			held( type, rate );
			toast.success(
				sprintf(
					guestMode
						? /* translators: %s: room number. */
						  __(
								'Room %s is held for you while you book.',
								'radius-hotel-booking'
						  )
						: /* translators: %s: room number. */
						  __(
								'Room %s is held for this booking.',
								'radius-hotel-booking'
						  ),
					hold.room
				)
			);
		} catch ( err ) {
			if ( 'room_unavailable' === err?.code ) {
				// Someone was quicker (2.13): say so and show the rooms as they are now.
				toast.error(
					room
						? sprintf(
								/* translators: %s: room number. */
								__(
									'Room %s was just taken. Choose another room.',
									'radius-hotel-booking'
								),
								room.number
						  )
						: __(
								'The last room at this rate was just taken. Choose another rate.',
								'radius-hotel-booking'
						  )
				);
				availability.refetch();
			} else {
				toastError( err );
			}
		} finally {
			setPending( 0 );
		}
	};

	/**
	 * Hold the ticked rooms of the chosen rate, all or none; or, on the
	 * website without a choice of room, that many free rooms.
	 *
	 * @param {Object[]|number} rooms The rooms, or how many to assign.
	 * @param {Object}          at    `{ type, rate }` (default: the chosen rate).
	 * @return {Promise<number[]>} Room ids to keep ticked (none after a success).
	 */
	const holdRooms = async ( rooms, at = chosen ) => {
		const { type, rate } = at;
		const ids = Array.isArray( rooms )
			? rooms.map( ( room ) => room.id )
			: [];
		setPending( -1 );
		try {
			const placed = await holds.placeMany(
				holdRequest( type, rate ),
				Array.isArray( rooms ) ? ids : rooms
			);
			setLines( ( prev ) => [
				...prev,
				...placed.map( ( hold ) => lineOf( hold, type, rate ) ),
			] );
			held( type, rate );
			const numbers = placed.map( ( hold ) => hold.room ).join( ', ' );
			toast.success(
				sprintf(
					guestMode
						? /* translators: %s: room numbers. */
						  _n(
								'Room %s is held for you while you book.',
								'Rooms %s are held for you while you book.',
								placed.length,
								'radius-hotel-booking'
						  )
						: /* translators: %s: room numbers. */
						  _n(
								'Room %s is held for this booking.',
								'Rooms %s are held for this booking.',
								placed.length,
								'radius-hotel-booking'
						  ),
					numbers
				)
			);
			return [];
		} catch ( err ) {
			// Nothing was held. A room someone took meanwhile is unticked; the rest stay.
			const lost = Number( err?.data?.room_id || 0 );
			if ( 'room_unavailable' === err?.code ) {
				toast.error(
					err?.message ||
						__(
							'A room was just taken. Choose another room.',
							'radius-hotel-booking'
						)
				);
				availability.refetch();
			} else {
				toastError( err );
			}
			return ids.filter( ( id ) => id !== lost );
		} finally {
			setPending( 0 );
		}
	};

	const remove = ( line ) => {
		holds.release( line.hold_id );
		setLines( ( prev ) =>
			prev.filter( ( item ) => item.key !== line.key )
		);
		setFailed( -1 );
		setPriceChange( null );
	};

	// What still stops Confirm (shown under the button).
	const newGuest = guest.fields;
	const guestReady = guest.guest
		? true
		: 'new' === guest.mode &&
		  newGuest.first_name.trim() &&
		  newGuest.last_name.trim() &&
		  newGuest.phone.replace( /\D/g, '' ).length >= 8;
	let blocked = '';
	if (
		! guestMode &&
		! guestReady &&
		! guest.guest &&
		'new' !== guest.mode
	) {
		// The desk chooses the customer first.
		blocked = __(
			'Choose the customer first, or add a new guest.',
			'radius-hotel-booking'
		);
	} else if ( ! lines.length ) {
		blocked = __( 'Add a room first.', 'radius-hotel-booking' );
	} else if ( ! guestReady ) {
		blocked =
			guest.guest || 'new' === guest.mode
				? __(
						"Enter the guest's first name, last name and phone.",
						'radius-hotel-booking'
				  )
				: __(
						'Choose the guest or add a new one.',
						'radius-hotel-booking'
				  );
	}
	const banned = 'banned' === guest.guest?.standing;
	const total = lines.reduce(
		( sum, line ) => sum + Number( line.total ),
		0
	);

	// Accepting a new price just sends again: the line already carries the new
	// quote as its expected total, so any other price that moved is refused and shown too.
	// The website (M04): the guest's own details; on success, their booking page (M05).
	const confirmGuest = async () => {
		setSubmitting( true );
		setGuestErrors( {} );
		setPriceChange( null );
		try {
			const { data } = await post(
				'public/bookings',
				{
					hold_token: holds.token,
					lines: lines.map( ( line ) => ( {
						room_id: line.room_id,
						room_type_id: line.room_type_id,
						rate_plan_id: line.rate_plan_id,
						arrival: line.arrival,
						units: line.units,
						...( line.checkin_time
							? { checkin_time: line.checkin_time }
							: {} ),
						adults: line.adults,
						children: line.children,
						// The price shown: the server refuses if it moved (price_changed).
						expected_total: line.total,
					} ) ),
					guest: {
						// Express booking's masked details are not sent back:
						// the server takes them from the record.
						first_name: guestForm.express_hint?.first_name
							? ''
							: guestForm.first_name,
						last_name: guestForm.express_hint?.last_name
							? ''
							: guestForm.last_name,
						phone: guestForm.phone,
						email: guestForm.express_hint?.email
							? ''
							: guestForm.email,
						// A document on file is not sent: the server takes the one it has.
						id_type: guestForm.id_on_file ? '' : guestForm.id_type,
						id_number: guestForm.id_on_file
							? ''
							: guestForm.id_number,
					},
					special_requests: guestForm.special_requests,
					consent,
					house_rules: rulesAccepted,
					company_website: guestForm.company_website,
					// Express booking's proof: the server fills the rest from the record.
					...( guestForm.express_token
						? { express_token: guestForm.express_token }
						: {} ),
				},
				// The account's token: without it the booking is not theirs (no cross-site bookings).
				account?.token
					? { headers: { 'X-RTBP-Account': account.token } }
					: {}
			);
			// The booking consumed the holds; the guest's page has the instructions and invoice.
			holds.releaseAll( false );
			allowLeave();
			window.location.assign( data.page_url );
		} catch ( err ) {
			const index = Number.isInteger( err?.data?.index )
				? err.data.index
				: -1;
			if ( 'price_changed' === err?.code && index >= 0 ) {
				setFailed( index );
				setPriceChange( {
					index,
					room: lines[ index ]?.room_number,
					from: lines[ index ]?.total,
					to: err.data.quote?.total,
				} );
				setLines( ( prev ) =>
					prev.map( ( line, i ) =>
						i === index
							? { ...line, total: err.data.quote?.total }
							: line
					)
				);
			} else if ( index >= 0 ) {
				// A room was taken, a rate closed, the time passed: mark it, keep the rest.
				setFailed( index );
				toast.error( err.message );
				availability.refetch();
			} else if ( err?.errors && Object.keys( err.errors ).length ) {
				const mapped = {};
				Object.entries( err.errors ).forEach( ( [ field, value ] ) => {
					mapped[ field ] = value?.first_message || String( value );
				} );
				setGuestErrors( mapped );
				toast.error( err.message );
			} else if (
				'offline' === err?.code ||
				( 'invalid_response' === err?.code &&
					403 !== err.status &&
					429 !== err.status )
			) {
				// No answer from the plugin (a timeout, a lost connection): the
				// booking may have been saved. A second try cannot book twice
				// (the first one used the holds), but the guest should look first.
				toast.error(
					__(
						'We could not confirm your booking. It may still have been received: please check your e-mail before you try again.',
						'radius-hotel-booking'
					),
					{ duration: 20000 }
				);
			} else {
				toastError( err );
			}
			setSubmitting( false );
		}
	};

	const confirm = async () => {
		// *Paid now* with a method that requires its reference (R3-T3; the server checks again).
		if ( 'paid' === payment ) {
			const offered =
				window.radius_hotel_booking_param?.payment_methods || [];
			const paidBy =
				offered.find( ( m ) => m.key === paidWith.method ) ||
				offered[ 0 ];
			if (
				'required' === paidBy?.reference &&
				! String( paidWith.reference || '' ).trim()
			) {
				toast.error(
					sprintf(
						/* translators: %s: name of the reference, e.g. "Transaction ID". */
						__(
							'Enter the %s of this payment.',
							'radius-hotel-booking'
						),
						paidBy.reference_label
					)
				);
				return;
			}
		}
		setSubmitting( true );
		setGuestErrors( {} );
		setGuestMatch( null );
		setPriceChange( null );
		try {
			const { data } = await post( 'bookings', {
				hold_token: holds.token,
				lines: lines.map( ( line ) => ( {
					room_id: line.room_id,
					room_type_id: line.room_type_id,
					rate_plan_id: line.rate_plan_id,
					arrival: line.arrival,
					units: line.units,
					...( line.checkin_time
						? { checkin_time: line.checkin_time }
						: {} ),
					adults: line.adults,
					children: line.children,
					// The price shown: the server refuses if it moved (price_changed).
					expected_total: line.total,
				} ) ),
				...( guest.guest
					? { guest_id: guest.guest.id }
					: { guest: guest.fields } ),
				payment_state: payment,
				...( 'paid' === payment
					? {
							payment_method: paidWith.method,
							payment_reference: paidWith.reference,
							// Add-on fields (`rtbp_payment_extra`).
							payment_extra: paidWith.extra || {},
					  }
					: {} ),
				note,
			} );
			// The booking consumed the holds.
			holds.releaseAll( false );
			window.scrollTo( { top: 0 } );
			setDone( {
				booking: data.booking,
				// The guest the server used, not what was typed.
				guestName:
					data.booking.guest?.name ||
					( guest.guest
						? guest.guest.name
						: `${ newGuest.first_name } ${ newGuest.last_name }`.trim() ),
			} );
			queryClient.invalidateQueries( { queryKey: AVAILABILITY_KEY } );
			queryClient.invalidateQueries( { queryKey: [ 'guests' ] } );
		} catch ( err ) {
			const index = Number.isInteger( err?.data?.index )
				? err.data.index
				: -1;
			if ( 'price_changed' === err?.code && index >= 0 ) {
				// Show the new price and ask to accept it; the form stays as it is.
				setFailed( index );
				setPriceChange( {
					index,
					room: lines[ index ]?.room_number,
					from: lines[ index ]?.total,
					to: err.data.quote?.total,
				} );
				setLines( ( prev ) =>
					prev.map( ( line, i ) =>
						i === index
							? { ...line, total: err.data.quote?.total }
							: line
					)
				);
			} else if (
				'guest_exists' === err?.code &&
				err.data?.guests?.[ 0 ]
			) {
				// The phone or e-mail belongs to someone else: use them, or correct the details.
				setGuestMatch( {
					message: err.message,
					guest: err.data.guests[ 0 ],
				} );
			} else if ( 'guest_banned' === err?.code ) {
				toast.error( err.message );
				setGuest( ( prev ) =>
					prev.guest
						? {
								...prev,
								guest: { ...prev.guest, standing: 'banned' },
						  }
						: prev
				);
			} else if ( index >= 0 ) {
				// A room was taken, a rate closed, the time passed… (2.13): mark the line, keep the rest.
				setFailed( index );
				toast.error( err.message );
				availability.refetch();
			} else if ( err?.errors && Object.keys( err.errors ).length ) {
				// The new guest's details.
				const mapped = {};
				Object.entries( err.errors ).forEach( ( [ field, value ] ) => {
					mapped[ field ] = value?.first_message || String( value );
				} );
				setGuestErrors( mapped );
				// A field outside the guest form (an add-on's *Paid now* field, e.g. the
				// receipt photo) has nothing highlighted: say what it is.
				const other = Object.keys( mapped ).find(
					( field ) => ! ( field in EMPTY_GUEST )
				);
				toast.error( other ? mapped[ other ] : err.message );
			} else {
				toastError( err );
			}
		} finally {
			setSubmitting( false );
		}
	};

	// Start again for the next guest.
	const another = () => {
		setDone( null );
		setLines( [] );
		setChoice( null );
		setGuest( { mode: 'find', guest: null, fields: EMPTY_GUEST } );
		setPayment( 'unpaid' );
		setPaidWith( { method: '', reference: '', extra: {} } );
		setNote( '' );
		setFailed( -1 );
		setPriceChange( null );
		setGuestErrors( {} );
		setGuestMatch( null );
	};

	if ( done ) {
		return (
			<Panel>
				<BookingDone
					booking={ done.booking }
					guestName={ done.guestName }
					onAnother={ another }
				/>
			</Panel>
		);
	}

	if ( guestMode ) {
		const Face =
			'onepage' === layout ? GuestBookingOnePage : GuestBookingSteps;
		// Settings → Guest accounts → Require sign-in (the server refuses too).
		if (
			accountSettings().requireSignIn &&
			accountChecked &&
			! account?.signed_in
		) {
			return (
				<div data-mode={ mode } data-layout={ layout }>
					<SignInGate />
				</div>
			);
		}
		return (
			<div data-mode={ mode } data-layout={ layout }>
				<AccountBar
					account={ account }
					checked={ accountChecked }
					guestForm={ guestForm }
					onGuestForm={ ( patch ) =>
						setGuestForm( ( prev ) => ( { ...prev, ...patch } ) )
					}
					picksRoom={ false !== rules.guestPicksRoom }
				/>
				<Face
					visible={ visible }
					roomDetails={ roomDetails }
					roomCard={ roomCard }
					ratesShown={ ratesShown }
					priceBreakdown={ priceBreakdown }
					roomCounts={ roomCounts }
					rules={ rules }
					search={ search }
					limits={ limits }
					onSearch={ change }
					checkin={ checkin }
					availability={ availability }
					choice={ choice }
					holding={ holding }
					chosen={ chosen }
					onSelect={ select }
					onClearChoice={ () => setChoice( null ) }
					taken={ taken }
					pending={ pending }
					onHoldRooms={ holdRooms }
					onHoldFirstFree={ () =>
						chosen && assign( chosen.type, chosen.rate )
					}
					left={ left }
					onAddAnother={ () =>
						setChoice( lastChoice?.stay ? null : lastChoice )
					}
					lines={ lines }
					onRemove={ remove }
					failed={ failed }
					holds={ holds }
					total={ total }
					guest={ guestForm }
					onGuest={ ( fields ) => {
						setGuestForm( ( prev ) => ( { ...prev, ...fields } ) );
						setGuestErrors( {} );
					} }
					guestErrors={ guestErrors }
					consent={ consent }
					onConsent={ setConsent }
					rulesAccepted={ rulesAccepted }
					onRulesAccepted={ setRulesAccepted }
					priceChange={ priceChange }
					submitting={ submitting }
					onConfirm={ confirmGuest }
				/>
				{ stayAsk ? (
					<StayPrompt
						type={ stayAsk.type }
						rate={ stayAsk.rate }
						initial={ stayAsk.initial }
						limits={ limits }
						most={ stayAsk.most }
						search={ search }
						checking={ Boolean( pendingStay ) }
						error={ stayAsk.error }
						onConfirm={ confirmStay }
						onCancel={ () => {
							setPendingStay( null );
							setStayAsk( null );
						} }
					/>
				) : null }
				{ askCount ? (
					<RoomCountPrompt
						type={ askCount.type }
						rate={ askCount.rate }
						most={ askCount.most }
						search={ search }
						onConfirm={ ( count ) =>
							assignCount( askCount.type, askCount.rate, count )
						}
						onCancel={ () => setAskCount( null ) }
					/>
				) : null }
			</div>
		);
	}

	let body;
	if ( ! searchIsValid( search ) ) {
		body = (
			<p className="m-0 text-sm text-muted-foreground">
				{ __(
					'Choose the dates and the number of guests.',
					'radius-hotel-booking'
				) }
			</p>
		);
	} else if ( availability.isPending ) {
		body = (
			<div className="grid gap-3 md:grid-cols-3" role="status">
				<Skeleton className="h-40 w-full rounded-lg" />
				<Skeleton className="h-40 w-full rounded-lg" />
				<Skeleton className="h-40 w-full rounded-lg" />
			</div>
		);
	} else if ( availability.error ) {
		body = (
			<div className="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border p-4">
				<p className="m-0 flex items-center gap-2 text-sm text-destructive">
					<AlertTriangle className="h-4 w-4" aria-hidden="true" />
					{ availability.error.message ||
						__(
							'The rooms could not be loaded.',
							'radius-hotel-booking'
						) }
				</p>
				<Button
					type="button"
					variant="outline"
					size="sm"
					onClick={ () => availability.refetch() }
				>
					{ __( 'Try again', 'radius-hotel-booking' ) }
				</Button>
			</div>
		);
	} else {
		body = (
			<RateList
				compact
				layout={
					window.radius_hotel_booking_param?.desk_rate_layout ||
					'columns'
				}
				data={ availability.data }
				choice={ choice }
				onSelect={ select }
				onDates={ change }
			/>
		);
	}

	const times = chosen?.rate?.window
		? formatDateRange( chosen.rate.window.start, chosen.rate.window.end )
		: '';

	// The desk, laid out as the hotel's old screen: the customer and the order
	// summary in a panel on the right (kept in view), the dates, the rates
	// side by side and the room numbers on the left. On a phone or tablet:
	// customer, then dates and rooms, then the summary.
	return (
		<div
			className="flex flex-col gap-4 xl:grid xl:grid-cols-[minmax(0,1fr)_25rem] xl:items-start"
			data-mode={ mode }
		>
			<aside className="contents xl:sticky xl:top-[calc(var(--rtbp-top,0px)+5rem)] xl:col-start-2 xl:row-start-1 xl:block xl:max-h-[calc(100vh-var(--rtbp-top,0px)-6rem)] xl:space-y-4 xl:overflow-y-auto xl:pb-1">
				<Panel
					className="order-1"
					title={
						<StepTitle n={ 1 }>
							{ __( 'Customer', 'radius-hotel-booking' ) }
						</StepTitle>
					}
					description={ __(
						'Choose the customer first: find them, or add a new guest.',
						'radius-hotel-booking'
					) }
				>
					{ guestMatch ? (
						<div
							className="mb-4 space-y-3 rounded-lg border border-warning bg-warning-soft p-3 text-sm"
							role="alert"
						>
							<p className="m-0 font-semibold text-heading">
								{ guestMatch.message }
							</p>
							<Button
								type="button"
								size="sm"
								onClick={ () => {
									setGuest( {
										mode: 'find',
										guest: {
											id: guestMatch.guest.id,
											reference:
												guestMatch.guest.reference,
											name: guestMatch.guest.name,
											standing: '',
										},
										fields: EMPTY_GUEST,
									} );
									setGuestMatch( null );
								} }
							>
								{ sprintf(
									/* translators: %s: guest name. */
									__( 'Use %s', 'radius-hotel-booking' ),
									guestMatch.guest.name
								) }
							</Button>
						</div>
					) : null }
					<GuestStep
						compact
						value={ guest }
						onChange={ ( next ) => {
							setGuest( next );
							setGuestErrors( {} );
						} }
						errors={ guestErrors }
					/>
				</Panel>

				<Panel
					className="order-3"
					title={
						<StepTitle n={ 4 }>
							{ __( 'Order summary', 'radius-hotel-booking' ) }
						</StepTitle>
					}
					actions={
						lines.length ? (
							<HoldChip
								expiresAt={ holds.expiresAt }
								expired={ holds.expired }
							/>
						) : null
					}
				>
					<div className="space-y-4">
						{ lines.length ? (
							<BookingLines
								lines={ lines }
								onRemove={ remove }
								failed={ failed }
							/>
						) : (
							<p className="m-0 rounded-lg border border-dashed border-border px-3 py-4 text-center text-sm text-muted-foreground">
								{ __(
									'No room yet. Choose a rate, then a room number.',
									'radius-hotel-booking'
								) }
							</p>
						) }
						<SummaryStep
							compact
							total={ total }
							payment={ payment }
							paidWith={ paidWith }
							note={ note }
							onChange={ ( changed ) => {
								if ( 'paidWith' in changed ) {
									setPaidWith( ( prev ) => ( {
										...prev,
										...changed.paidWith,
									} ) );
								}
								if ( 'payment' in changed ) {
									setPayment( changed.payment );
								}
								if ( 'note' in changed ) {
									setNote( changed.note );
								}
							} }
							blocked={ blocked }
							banned={ banned }
							priceChange={ priceChange }
							submitting={ submitting }
							onConfirm={ confirm }
						/>
					</div>
				</Panel>
			</aside>

			<div className="order-2 min-w-0 space-y-4 xl:col-start-1 xl:row-start-1">
				<Panel
					title={
						<StepTitle n={ 2 }>
							{ __( 'Dates and rate', 'radius-hotel-booking' ) }
						</StepTitle>
					}
					description={ __(
						'Choose the dates and guests, then a rate.',
						'radius-hotel-booking'
					) }
					actions={
						availability.isFetching && ! availability.isPending ? (
							<span
								className="text-xs text-muted-foreground"
								role="status"
							>
								{ __( 'Updating…', 'radius-hotel-booking' ) }
							</span>
						) : null
					}
				>
					<div className="space-y-5">
						<DatesBar search={ search } onChange={ change } />
						<div className="border-t border-border pt-5">
							{ body }
						</div>
					</div>
				</Panel>

				<div ref={ roomRef } className="scroll-mt-28" />
				{ chosen ? (
					<Panel
						title={
							<StepTitle n={ 3 }>
								{ __( 'Room number', 'radius-hotel-booking' ) }
							</StepTitle>
						}
						description={ [
							sprintf(
								/* translators: 1: room type, 2: rate name. */
								__( '%1$s · %2$s', 'radius-hotel-booking' ),
								chosen.type.name,
								chosen.rate.name
							),
							times,
						]
							.filter( Boolean )
							.join( ' · ' ) }
						actions={
							<Button
								type="button"
								variant="ghost"
								size="sm"
								onClick={ () => setChoice( null ) }
							>
								{ __( 'Other rates', 'radius-hotel-booking' ) }
							</Button>
						}
					>
						<div className="space-y-4">
							{ chosen.rate.checkin ? (
								<ArrivalTimeField
									checkin={ chosen.rate.checkin }
									rateName={ chosen.rate.name }
									value={ search.checkin_time }
									onChange={ ( checkin_time ) =>
										change( { checkin_time } )
									}
								/>
							) : null }
							{ chosen.rate.available ? (
								<RoomSelection
									type={ chosen.type }
									rate={ chosen.rate }
									taken={ taken }
									pending={ Boolean( pending ) }
									left={ left }
									onHold={ holdRooms }
								/>
							) : (
								<p className="m-0 text-sm text-muted-foreground">
									{ chosen.rate.reasons?.[ 0 ]?.message ||
										__(
											'This rate is no longer available.',
											'radius-hotel-booking'
										) }
								</p>
							) }
						</div>
					</Panel>
				) : null }
			</div>
		</div>
	);
}
