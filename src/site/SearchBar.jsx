/**
 * The search bar on the website (M04, 4.1, 4.2): arrival, departure, guests
 * (adults, children and, when Settings → Public booking asks for it, rooms)
 * and *Find a room*. It sends the guest to the booking page with the search
 * in the URL; the booking flow there (M04 T2b) starts from it.
 *
 * A guest-facing layout of its own: one horizontal bar on wide screens
 * (segments with the label inside, dividers between them, the button at the
 * end), stacked on phones. The staff desk keeps `DatesBar`.
 *
 * The dates follow the website's rules: today only while same-day bookings
 * are open, nothing beyond the booking window.
 */
import { useRef, useState } from 'react';
import { __, _n, sprintf } from '@wordpress/i18n';
import { CalendarDays, ChevronDown, Search, Users } from 'lucide-react';

import { Button } from '@/components/ui/button';
import { Calendar } from '@/components/ui/calendar';
import { NumberStepper } from '@/components/ui/number-stepper';
import {
	Popover,
	PopoverContent,
	PopoverTrigger,
} from '@/components/ui/popover';
import {
	arrivalOnly,
	guestDateLimits,
	searchFromUrl,
	siteBookingRules,
} from '@/components/booking/guestLimits';
import {
	addDaysYmd,
	dateToYmd,
	formatDateAs,
	siteToday,
	ymdToDate,
} from '@/lib/format';
import { cn } from '@/lib/utils';

// One clickable segment of the bar: small label, then the value.
const SEGMENT =
	'group flex h-full min-h-[68px] w-full cursor-pointer flex-col justify-center gap-1 rounded-xl border-0 bg-transparent px-5 py-3 text-left font-normal normal-case tracking-normal shadow-none transition-colors hover:bg-muted/60 focus-visible:bg-muted/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring data-[state=open]:bg-muted/60';

/**
 * Label line of a segment.
 *
 * @param {Object}      props       Props.
 * @param {JSX.Element} props.icon  Lucide icon.
 * @param {string}      props.text  Label.
 * @return {JSX.Element} Label.
 */
function SegmentLabel( { icon: Icon, text } ) {
	return (
		<span className="flex items-center gap-1.5 text-[11px] font-semibold uppercase leading-none tracking-[0.12em] text-muted-foreground">
			<Icon className="h-3.5 w-3.5" aria-hidden="true" />
			{ text }
		</span>
	);
}

/**
 * Value line of a segment, with an optional quiet hint after it.
 *
 * @param {Object} props             Props.
 * @param {string} props.value       Value, or '' for the placeholder.
 * @param {string} props.placeholder Placeholder.
 * @param {string} props.hint        Hint.
 * @return {JSX.Element} Value.
 */
function SegmentValue( { value, placeholder, hint = '' } ) {
	return (
		<span className="flex min-w-0 items-baseline gap-2">
			<span
				className={ cn(
					'truncate text-base font-semibold leading-tight',
					value ? 'text-heading' : 'text-muted-foreground'
				) }
			>
				{ value || placeholder }
			</span>
			{ hint ? (
				<span className="truncate text-xs text-muted-foreground">
					{ hint }
				</span>
			) : null }
		</span>
	);
}

/**
 * A date segment with its calendar.
 *
 * @param {Object}   props             Props.
 * @param {string}   props.label       Label.
 * @param {string}   props.value       `Y-m-d`.
 * @param {string}   props.min         First day allowed.
 * @param {string}   props.max         Last day allowed.
 * @param {string}   props.hint        Hint after the value.
 * @param {boolean}  props.open        Calendar open.
 * @param {Function} props.onOpen      Called with true / false.
 * @param {Function} props.onChange    Called with the new `Y-m-d`.
 * @param {boolean}  props.invalid     Marks the segment as wrong.
 * @param {Function} props.onCloseAutoFocus Radix close focus handler.
 * @return {JSX.Element} Segment.
 */
function DateSegment( {
	label,
	value,
	min,
	max,
	hint,
	open,
	onOpen,
	onChange,
	invalid = false,
	onCloseAutoFocus,
} ) {
	const selected = value ? ymdToDate( value ) : undefined;
	const disabled = [];
	if ( min ) {
		disabled.push( { before: ymdToDate( min ) } );
	}
	if ( max ) {
		disabled.push( { after: ymdToDate( max ) } );
	}
	return (
		<Popover open={ open } onOpenChange={ onOpen }>
			<PopoverTrigger asChild>
				<button
					type="button"
					className={ SEGMENT }
					aria-invalid={ invalid || undefined }
				>
					<SegmentLabel icon={ CalendarDays } text={ label } />
					<SegmentValue
						value={ value ? formatDateAs( value, 'D, j M Y' ) : '' }
						placeholder={ __( 'Add date', 'radius-hotel-booking' ) }
						hint={ hint }
					/>
				</button>
			</PopoverTrigger>
			<PopoverContent
				align="start"
				className="w-auto p-3"
				onCloseAutoFocus={ onCloseAutoFocus }
			>
				<Calendar
					mode="single"
					selected={ selected }
					defaultMonth={
						selected || ymdToDate( min ) || ymdToDate( siteToday() )
					}
					disabled={ disabled }
					onSelect={ ( date ) =>
						date && onChange( dateToYmd( date ) )
					}
				/>
			</PopoverContent>
		</Popover>
	);
}

/**
 * One counter row in the guests panel.
 *
 * @param {Object}   props          Props.
 * @param {string}   props.label    Label.
 * @param {string}   props.help     Help under the label.
 * @param {number}   props.value    Value.
 * @param {number}   props.min      Minimum.
 * @param {number}   props.max      Maximum.
 * @param {Function} props.onChange Called with the new value.
 * @return {JSX.Element} Row.
 */
function CounterRow( { label, help, value, min, max, onChange } ) {
	return (
		<div className="flex items-center justify-between gap-6 py-3">
			<div className="min-w-0">
				<p className="m-0 text-sm font-semibold text-heading">
					{ label }
				</p>
				{ help ? (
					<p className="m-0 text-xs text-muted-foreground">
						{ help }
					</p>
				) : null }
			</div>
			<NumberStepper
				className="w-32 shrink-0"
				min={ min }
				max={ max }
				value={ value }
				aria-label={ label }
				decrementLabel={ sprintf(
					/* translators: %s: field name, e.g. Adults. */
					__( 'Fewer %s', 'radius-hotel-booking' ),
					label
				) }
				incrementLabel={ sprintf(
					/* translators: %s: field name, e.g. Adults. */
					__( 'More %s', 'radius-hotel-booking' ),
					label
				) }
				onChange={ ( e ) => {
					const next = parseInt( e.target.value, 10 );
					onChange(
						Number.isNaN( next )
							? min
							: Math.min( max, Math.max( min, next ) )
					);
				} }
			/>
		</div>
	);
}

/**
 * "2 adults · 1 child · 1 room".
 *
 * @param {Object}  search    Search.
 * @param {boolean} children  Children are asked.
 * @param {boolean} rooms     Rooms are asked.
 * @return {string} Summary.
 */
function guestSummary( search, children, rooms ) {
	const adults = Number( search.adults );
	const kids = Number( search.children );
	const parts = [
		sprintf(
			/* translators: %d: number of adults. */
			_n( '%d adult', '%d adults', adults, 'radius-hotel-booking' ),
			adults
		),
	];
	if ( children && kids > 0 ) {
		parts.push(
			sprintf(
				/* translators: %d: number of children. */
				_n( '%d child', '%d children', kids, 'radius-hotel-booking' ),
				kids
			)
		);
	}
	if ( rooms ) {
		const count = Number( search.rooms );
		parts.push(
			sprintf(
				/* translators: %d: number of rooms. */
				_n( '%d room', '%d rooms', count, 'radius-hotel-booking' ),
				count
			)
		);
	}
	return parts.join( ' · ' );
}

/**
 * @return {JSX.Element} Search bar.
 */
export default function SearchBar() {
	const rules = siteBookingRules();
	const limits = guestDateLimits( rules );
	const [ search, setSearch ] = useState( () =>
		searchFromUrl( rules, limits )
	);
	// Which panel is open: 'arrival' | 'departure' | 'guests' | ''.
	const [ panel, setPanel ] = useState( '' );
	// Set while the arrival calendar hands over to the departure one: the
	// arrival popover must not pull focus back to its button as it closes.
	const handingOver = useRef( false );
	const showChildren = false !== rules.childrenField;
	const showRooms = !! rules.showRoomsField;
	const onlyArrival = arrivalOnly( rules );

	const today = siteToday();
	// The website's first arrival (guestDateLimits): yesterday while last night's stays are on sale.
	const first = limits?.min || today;
	const last = limits?.max || undefined;
	const badSpan =
		search.arrival && search.departure && search.departure < search.arrival;
	const ready = search.arrival && search.departure && ! badSpan;

	const update = ( changes ) =>
		setSearch( ( prev ) => ( { ...prev, ...changes } ) );
	// A closing popover clears only itself, so the arrival calendar closing
	// does not shut the departure calendar it has just opened.
	const opener = ( name ) => ( isOpen ) =>
		setPanel( ( current ) => {
			if ( isOpen ) {
				return name;
			}
			return current === name ? '' : current;
		} );

	const nights =
		search.arrival && search.departure && ! badSpan
			? Math.round(
					( ymdToDate( search.departure ) -
						ymdToDate( search.arrival ) ) /
						86400000
			  )
			: null;
	let stayHint = '';
	if ( 0 === nights ) {
		stayHint = __( 'Day stay', 'radius-hotel-booking' );
	} else if ( nights > 0 ) {
		stayHint = sprintf(
			/* translators: %d: number of nights. */
			_n( '%d night', '%d nights', nights, 'radius-hotel-booking' ),
			nights
		);
	}

	const pickArrival = ( arrival ) => {
		// Arrival only (Settings → Website): the search is that one day.
		if ( onlyArrival ) {
			update( { arrival, departure: arrival } );
			setPanel( '' );
			return;
		}
		// Keep the stay's length when the arrival moves.
		const keep =
			search.arrival &&
			search.departure &&
			search.departure >= search.arrival
				? Math.round(
						( ymdToDate( search.departure ) -
							ymdToDate( search.arrival ) ) /
							86400000
				  )
				: null;
		update( {
			arrival,
			departure: null === keep ? '' : addDaysYmd( arrival, keep ),
		} );
		// Straight on to the departure while it is still empty.
		handingOver.current = null === keep;
		setPanel( null === keep ? 'departure' : '' );
	};

	const submit = ( event ) => {
		event.preventDefault();
		if ( ! search.arrival ) {
			setPanel( 'arrival' );
			return;
		}
		if ( ! ready ) {
			setPanel( 'departure' );
			return;
		}
		const target = new URL(
			rules.resultsUrl || window.location.href,
			window.location.href
		);
		const query = {
			arrival: search.arrival,
			departure: search.departure,
			adults: search.adults,
			children: search.children,
			...( showRooms ? { rooms: search.rooms } : {} ),
		};
		Object.entries( query ).forEach( ( [ key, value ] ) =>
			target.searchParams.set( key, String( value ) )
		);
		window.location.assign( target.toString() );
	};

	return (
		<form
			onSubmit={ submit }
			className="rounded-2xl border border-border bg-card p-2 text-foreground shadow-lg"
			aria-label={ __( 'Find a room', 'radius-hotel-booking' ) }
		>
			<div
				className={ cn(
					'grid grid-cols-1 sm:grid-cols-2 lg:items-stretch',
					onlyArrival
						? 'lg:grid-cols-[1fr_1.15fr_auto]'
						: 'lg:grid-cols-[1fr_1fr_1.15fr_auto]'
				) }
			>
				<div className="border-0 border-b border-solid border-border sm:border-r lg:border-b-0">
					<DateSegment
						label={ __( 'Check-in', 'radius-hotel-booking' ) }
						value={ search.arrival }
						min={ first }
						max={ last }
						open={ 'arrival' === panel }
						onOpen={ opener( 'arrival' ) }
						onChange={ pickArrival }
						onCloseAutoFocus={ ( event ) => {
							if ( handingOver.current ) {
								event.preventDefault();
								handingOver.current = false;
							}
						} }
					/>
				</div>
				{ onlyArrival ? null : (
					<div className="border-0 border-b border-solid border-border lg:border-b-0 lg:border-r">
						<DateSegment
							label={ __( 'Check-out', 'radius-hotel-booking' ) }
							value={ search.departure }
							min={ search.arrival || first }
							hint={ stayHint }
							invalid={ !! badSpan }
							open={ 'departure' === panel }
							onOpen={ opener( 'departure' ) }
							onChange={ ( departure ) => {
								update( { departure } );
								setPanel( '' );
							} }
						/>
					</div>
				) }
				<div
					className={
						onlyArrival ? undefined : 'sm:col-span-2 lg:col-span-1'
					}
				>
					<Popover
						open={ 'guests' === panel }
						onOpenChange={ opener( 'guests' ) }
					>
						<PopoverTrigger asChild>
							<button type="button" className={ SEGMENT }>
								<SegmentLabel
									icon={ Users }
									text={ __(
										'Guests',
										'radius-hotel-booking'
									) }
								/>
								<span className="flex w-full items-center justify-between gap-2">
									<SegmentValue
										value={ guestSummary(
											search,
											showChildren,
											showRooms
										) }
									/>
									<ChevronDown
										className="h-4 w-4 shrink-0 text-muted-foreground transition-transform group-data-[state=open]:rotate-180"
										aria-hidden="true"
									/>
								</span>
							</button>
						</PopoverTrigger>
						<PopoverContent
							align="start"
							className="w-[min(22rem,calc(100vw-2rem))] p-4"
						>
							<div className="divide-y divide-border">
								<CounterRow
									label={ __(
										'Adults',
										'radius-hotel-booking'
									) }
									value={ Number( search.adults ) }
									min={ 1 }
									max={ 20 }
									onChange={ ( adults ) =>
										update( { adults } )
									}
								/>
								{ showChildren ? (
									<CounterRow
										label={ __(
											'Children',
											'radius-hotel-booking'
										) }
										value={ Number( search.children ) }
										min={ 0 }
										max={ 10 }
										onChange={ ( children ) =>
											update( { children } )
										}
									/>
								) : null }
								{ showRooms ? (
									<CounterRow
										label={ __(
											'Rooms',
											'radius-hotel-booking'
										) }
										value={ Number( search.rooms ) }
										min={ 1 }
										max={ 10 }
										onChange={ ( rooms ) =>
											update( { rooms } )
										}
									/>
								) : null }
							</div>
							<Button
								type="button"
								className="mt-3 w-full"
								onClick={ () => setPanel( '' ) }
							>
								{ __( 'Done', 'radius-hotel-booking' ) }
							</Button>
						</PopoverContent>
					</Popover>
				</div>
				<div className="p-2 pt-3 sm:col-span-2 lg:col-span-1 lg:pt-2">
					<Button
						type="submit"
						size="lg"
						className="h-full min-h-[56px] w-full gap-2 rounded-xl px-8 text-base lg:w-auto"
					>
						<Search className="h-5 w-5" aria-hidden="true" />
						{ __( 'Find a room', 'radius-hotel-booking' ) }
					</Button>
				</div>
			</div>
			{ badSpan ? (
				<p className="m-0 px-5 pb-2 pt-1 text-sm text-destructive">
					{ __(
						'The check-out cannot be before the check-in.',
						'radius-hotel-booking'
					) }
				</p>
			) : null }
		</form>
	);
}
