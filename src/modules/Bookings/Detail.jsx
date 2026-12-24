/**
 * One booking (`#/bookings/:id`, features 3.1, 3.2): a header card with the
 * reference, the stay and payment status, when and by whom it was made;
 * the room lines (each with its own status, window, guests, room and frozen
 * price); the money summary; the guest; the booking's note; and the panels
 * add-ons register on `rtbp.booking.panels` (Pro: History). Two columns on
 * a desktop, one on a phone. Actions (3.5–3.10): approve / decline / cancel
 * the booking in the header; per room, check in (optionally into another
 * room) or check out as a button, the rest in a menu; each shown only when
 * the status allows it and the viewer holds the key.
 */
import { Suspense, useEffect, useMemo, useState } from 'react';
import { Link, useParams, useSearchParams } from 'react-router-dom';
import { applyFilters } from '@wordpress/hooks';
import { __, _n, sprintf } from '@wordpress/i18n';
import {
	ArrowLeft,
	BedDouble,
	CalendarCheck,
	Check,
	FileText,
	History,
	LogIn,
	LogOut,
	Mail,
	MoreHorizontal,
	Pencil,
	Plus,
	BellRing,
	CalendarPlus,
	Unlock,
	Phone,
	X,
} from 'lucide-react';

import ConfirmDialog from '@/components/common/ConfirmDialog';
import ActualTimeField from './components/ActualTimeField';
import CheckOutNotices from './components/CheckOutNotices';
import EmptyState from '@/components/common/EmptyState';
import NotesPanel from '@/components/common/NotesPanel';
import Money from '@/components/common/Money';
import Panel from '@/components/common/Panel';
import { PriceBreakdownPopover } from '@/components/common/PriceBreakdown';
import StatusBadge from '@/components/common/StatusBadge';
import { Button } from '@/components/ui/button';
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuItem,
	DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Skeleton } from '@/components/ui/skeleton';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useAccess } from '@/lib/access';
import { actionLabel, lineQuestion } from './moves';
import { formatDateRange, formatDateTime, formatMoney } from '@/lib/format';
import { toast, toastError } from '@/lib/toast';
import { cn } from '@/lib/utils';
import { useBooking, useBookingAction, useLineChange } from './api';
import CheckInDialog from './components/CheckInDialog';
import {
	canUseExtra,
	extraLineAction,
	extraLineActions,
	lockedLineActions,
} from './lineActions';
import ProBadge from '@/modules/ProLocked/ProBadge';
import { proAddRoom, showsProLocked } from '@/admin/proCatalog';
import ProLockedDialog from '@/modules/ProLocked/ProLockedDialog';
import EditBookingGuest from './components/EditBookingGuest';
import PaymentDue from '@/components/booking/PaymentDue';
import LineEditor from './components/LineEditor';
import PaymentsPanel from './components/PaymentsPanel';

/**
 * Where a booking came from, in words.
 *
 * @param {string} source Source.
 * @return {string} Label.
 */
const sourceLabel = ( source ) =>
	( {
		desk: __( 'At the desk', 'radius-hotel-booking' ),
		web: __( 'On the website', 'radius-hotel-booking' ),
		import: __( 'Imported', 'radius-hotel-booking' ),
		ical: __( 'From a calendar feed', 'radius-hotel-booking' ),
	} )[ source ] || source;

/**
 * Guests on a line: `2 adults · 1 child`.
 *
 * @param {Object} line Line.
 * @return {string} Text.
 */
const guestsLabel = ( line ) =>
	[
		sprintf(
			/* translators: %d: number of adults. */
			_n( '%d adult', '%d adults', line.adults, 'radius-hotel-booking' ),
			line.adults
		),
		line.children
			? sprintf(
					/* translators: %d: number of children. */
					_n(
						'%d child',
						'%d children',
						line.children,
						'radius-hotel-booking'
					),
					line.children
			  )
			: '',
	]
		.filter( Boolean )
		.join( ' · ' );

/**
 * Whether *Add a room* shows locked (PRO badge): Pro not active, for the site
 * owner, on a booking still going ahead.
 *
 * @param {Object} booking Booking.
 * @return {boolean} Locked button shown.
 */
const lockedAddRoom = ( booking ) =>
	showsProLocked() &&
	[ 'pending', 'confirmed', 'checked_in' ].includes( booking?.status );

/**
 * One room line.
 *
 * @param {Object}   props          Props.
 * @param {Object}   props.line     Line.
 * @param {string[]} props.actions  The actions this viewer may take on it.
 * @param {Function} props.onAction Called with `( action, line )`.
 * @return {JSX.Element} Line.
 */
function Line( { line, actions = [], onAction, onLocked } ) {
	// Pro's actions, locked while Pro is not active (PRO badge).
	const locked = lockedLineActions( line );
	// The main move of the stay as a button; the rest in a menu.
	const primary = [ 'check_in', 'check_out' ].find( ( a ) =>
		actions.includes( a )
	);
	// Change the room is its own button (R1-T15); the rest in the menu, remove last.
	const canEdit = actions.includes( 'line_edit' );
	const others = [
		...actions.filter(
			( a ) =>
				a !== primary && ! [ 'line_edit', 'line_remove' ].includes( a )
		),
		...actions.filter( ( a ) => 'line_remove' === a ),
	];
	// The part of a stay before a room move is history too: shown dimmed.
	const ended =
		[ 'cancelled', 'declined', 'no_show' ].includes( line.status ) ||
		Boolean( line.moved_to_room );
	return (
		<li
			className={ cn(
				'space-y-2 rounded-lg border border-border p-3',
				ended && 'bg-muted'
			) }
		>
			<div className="flex flex-wrap items-start justify-between gap-2">
				<div className="flex min-w-0 items-start gap-3">
					<BedDouble
						className="mt-0.5 h-5 w-5 shrink-0 text-muted-foreground"
						aria-hidden="true"
					/>
					<div className="min-w-0">
						<p className="m-0 flex flex-wrap items-center gap-2 text-sm font-semibold text-heading">
							{ sprintf(
								/* translators: %s: room number. */
								__( 'Room %s', 'radius-hotel-booking' ),
								line.room_number
							) }
							{ line.moved_to_room ? (
								// The part of the stay before a room move (split at the move).
								<span className="inline-flex rounded-full bg-primary-soft px-2 py-0.5 text-[11px] font-semibold text-primary">
									{ sprintf(
										/* translators: %s: room number. */
										__(
											'Moved to room %s',
											'radius-hotel-booking'
										),
										line.moved_to_room
									) }
								</span>
							) : (
								<StatusBadge
									domain="stay"
									value={ line.status }
								/>
							) }
							{ line.moved_from_room ? (
								<span className="inline-flex rounded-full bg-primary-soft px-2 py-0.5 text-[11px] font-semibold text-primary">
									{ sprintf(
										/* translators: %s: room number. */
										__(
											'From room %s',
											'radius-hotel-booking'
										),
										line.moved_from_room
									) }
								</span>
							) : null }
							{ 'removed' === line.room_state ? (
								<span className="text-xs font-normal text-muted-foreground">
									{ __(
										'(room since removed)',
										'radius-hotel-booking'
									) }
								</span>
							) : null }
						</p>
						<p className="m-0 text-sm text-muted-foreground">
							{ [
								line.room_type,
								line.rate_plan_name,
								line.floor_name,
							]
								.filter( Boolean )
								.join( ' · ' ) }
						</p>
					</div>
				</div>
				<div className="text-right">
					<p
						className={ cn(
							'm-0 text-sm font-semibold text-heading',
							ended && 'text-muted-foreground',
							// A no-show is still charged; a declined or cancelled room is not.
							[ 'cancelled', 'declined' ].includes(
								line.status
							) && 'line-through'
						) }
					>
						<Money value={ line.total } />
					</p>
					<PriceBreakdownPopover
						quote={ { total: line.total, steps: line.price_steps } }
						label={ __( 'Price details', 'radius-hotel-booking' ) }
					/>
				</div>
			</div>
			<p className="m-0 flex flex-wrap gap-x-4 gap-y-1 pl-8 text-xs text-muted-foreground">
				<span>{ formatDateRange( line.start, line.end ) }</span>
				<span>{ guestsLabel( line ) }</span>
				{ line.checked_in_at ? (
					<span>
						{ sprintf(
							line.moved_from_room
								? /* translators: 1: date and time, 2: staff name. */
								  __(
										'Moved in %1$s by %2$s',
										'radius-hotel-booking'
								  )
								: /* translators: 1: date and time, 2: staff name. */
								  __(
										'In %1$s by %2$s',
										'radius-hotel-booking'
								  ),
							formatDateTime( line.checked_in_at ),
							line.checked_in_by || '—'
						) }
					</span>
				) : null }
				{ line.checked_out_at ? (
					<span>
						{ sprintf(
							line.moved_to_room
								? /* translators: 1: date and time, 2: staff name. */
								  __(
										'Moved out %1$s by %2$s',
										'radius-hotel-booking'
								  )
								: /* translators: 1: date and time, 2: staff name. */
								  __(
										'Out %1$s by %2$s',
										'radius-hotel-booking'
								  ),
							formatDateTime( line.checked_out_at ),
							line.checked_out_by || '—'
						) }
					</span>
				) : null }
			</p>
			{ line.extensions?.length ? (
				// Each Extend stay on this room: the slot, its time, what it added, who and when.
				<ul className="m-0 ml-8 list-none space-y-2 p-0">
					{ line.extensions.map( ( extension, index ) => (
						<li
							key={ `${ extension.start }-${ index }` }
							className="m-0 flex items-start gap-3 rounded-lg border border-primary-soft bg-primary-softer px-3 py-2"
						>
							<span className="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-md bg-primary-soft text-primary">
								<CalendarPlus className="size-4" aria-hidden />
							</span>
							<span className="min-w-0 flex-1">
								<span className="flex flex-wrap items-baseline justify-between gap-x-3">
									<span className="text-sm font-semibold text-heading">
										{ sprintf(
											/* translators: %s: rate plan name. */
											__(
												'Extended with %s',
												'radius-hotel-booking'
											),
											extension.plan
										) }
									</span>
									<span className="text-sm font-semibold text-primary">
										+<Money value={ extension.total } />
									</span>
								</span>
								<span className="block text-xs text-heading">
									{ formatDateRange(
										extension.start,
										extension.end
									) }
								</span>
								{ extension.at ? (
									<span className="block text-[11px] text-muted-foreground">
										{ sprintf(
											/* translators: 1: date and time, 2: staff name. */
											__(
												'Added %1$s by %2$s',
												'radius-hotel-booking'
											),
											formatDateTime( extension.at ),
											extension.by || '—'
										) }
									</span>
								) : null }
							</span>
						</li>
					) ) }
				</ul>
			) : null }
			{ primary || others.length || locked.length || canEdit ? (
				<div className="flex flex-wrap justify-end gap-2 pl-8">
					{ canEdit ? (
						<Button
							type="button"
							variant="outline"
							size="sm"
							onClick={ () => onAction( 'line_edit', line ) }
						>
							<Pencil className="h-4 w-4" aria-hidden="true" />
							{ __( 'Edit', 'radius-hotel-booking' ) }
						</Button>
					) : null }
					{ others.length || locked.length ? (
						<DropdownMenu>
							<DropdownMenuTrigger asChild>
								<Button
									type="button"
									variant="ghost"
									size="sm"
									aria-label={ sprintf(
										/* translators: %s: room number. */
										__(
											'More for room %s',
											'radius-hotel-booking'
										),
										line.room_number
									) }
								>
									<MoreHorizontal
										className="h-4 w-4"
										aria-hidden="true"
									/>
								</Button>
							</DropdownMenuTrigger>
							<DropdownMenuContent
								align="end"
								className="rtbp-root"
							>
								{ others.map( ( action ) => (
									<DropdownMenuItem
										key={ action }
										onSelect={ () =>
											onAction( action, line )
										}
										className={
											[
												'cancel',
												'decline',
												'no_show',
												'line_remove',
											].includes( action )
												? 'text-destructive'
												: ''
										}
									>
										{ 'cancel' === action
											? __(
													'Cancel this room',
													'radius-hotel-booking'
											  )
											: 'decline' === action
											? __(
													'Decline this room',
													'radius-hotel-booking'
											  )
											: 'approve' === action
											? __(
													'Approve this room',
													'radius-hotel-booking'
											  )
											: 'line_edit' === action
											? __(
													'Change room, rate or dates',
													'radius-hotel-booking'
											  )
											: 'line_remove' === action
											? __(
													'Remove this room',
													'radius-hotel-booking'
											  )
											: actionLabel( action ) }
									</DropdownMenuItem>
								) ) }
								{ locked.map( ( item ) => (
									<DropdownMenuItem
										key={ item.action }
										onSelect={ () => onLocked( item ) }
									>
										{ item.label }
										<ProBadge className="ml-auto" />
									</DropdownMenuItem>
								) ) }
							</DropdownMenuContent>
						</DropdownMenu>
					) : null }
					{ primary ? (
						<Button
							type="button"
							size="sm"
							variant={
								'check_in' === primary ? 'default' : 'outline'
							}
							onClick={ () => onAction( primary, line ) }
						>
							{ 'check_in' === primary ? (
								<LogIn className="h-4 w-4" aria-hidden="true" />
							) : (
								<LogOut
									className="h-4 w-4"
									aria-hidden="true"
								/>
							) }
							{ actionLabel( primary ) }
						</Button>
					) : null }
				</div>
			) : null }
		</li>
	);
}

/**
 * @return {JSX.Element} Screen.
 */
export default function BookingDetail() {
	const { id: param } = useParams();
	const id = Number( param ) || 0;
	const { data: booking, isPending, error, refetch } = useBooking( id );
	const canSeeGuest = useAccess( 'page.guests' ) !== 'locked';
	const guestEditLevel = useAccess( 'guests.edit' );
	const canEditGuest = canSeeGuest && 'locked' !== guestEditLevel;
	const act = useBookingAction( id );
	// Each action shows only when the viewer holds its key (a PIN level still shows it).
	const levels = {
		approve: useAccess( 'bookings.approve' ),
		decline: useAccess( 'bookings.decline' ),
		cancel: useAccess( 'bookings.cancel' ),
		check_in: useAccess( 'bookings.check_in' ),
		check_out: useAccess( 'bookings.check_out' ),
		no_show: useAccess( 'bookings.no_show' ),
		undo_check_in: useAccess( 'bookings.undo_check_in' ),
		line_add: useAccess( 'bookings.line_add' ),
		line_edit: useAccess( 'bookings.line_edit' ),
		line_remove: useAccess( 'bookings.line_remove' ),
		remind: useAccess( 'invoices.send' ),
		release: useAccess( 'bookings.cancel' ),
	};
	const allowed = ( list ) =>
		( list || [] ).filter( ( action ) =>
			// An add-on's action (Pro: move, extend) by its own access key.
			extraLineAction( action )
				? canUseExtra( action )
				: 'locked' !== levels[ action ]
		);
	// The dialog open: `{ action, line? }`.
	const [ dialog, setDialog ] = useState( null );
	// A check-out recorded late: when the guest really left ('' = now).
	const [ actualAt, setActualAt ] = useState( '' );
	useEffect( () => setActualAt( '' ), [ dialog ] );
	// The room editor: `{ line }` (line null = add a room).
	const [ editor, setEditor ] = useState( null );
	// A locked Pro action opened from a room's menu (Pro not active).
	const [ lockedItem, setLockedItem ] = useState( null );
	const lineChange = useLineChange( id );

	// `?edit=<line id>` (the list's Edit button, R1-T8): open that room's editor once.
	const [ params, setParams ] = useSearchParams();
	const editParam = Number( params.get( 'edit' ) ) || 0;
	useEffect( () => {
		if ( ! editParam || ! booking ) {
			return;
		}
		const line = ( booking.lines || [] ).find(
			( item ) => item.id === editParam
		);
		if ( line && allowed( line.actions ).includes( 'line_edit' ) ) {
			setEditor( { line } );
		}
		setParams(
			( prev ) => {
				const next = new URLSearchParams( prev );
				next.delete( 'edit' );
				return next;
			},
			{ replace: true }
		);
	}, [ editParam, booking ] );

	const run = (
		action,
		{ line = null, reason = '', roomId = 0, at = '' } = {}
	) =>
		act
			.mutateAsync( {
				action,
				lineId: line?.id,
				reason,
				roomId,
				at,
			} )
			.then( ( result ) => {
				toast.success( result.message );
				return result;
			} )
			.catch( ( err ) => {
				toastError( err );
				throw err;
			} );

	const onLineAction = ( action, line ) => {
		if ( 'approve' === action ) {
			run( 'approve', { line } ).catch( () => {} );
			return;
		}
		if ( 'line_edit' === action ) {
			setEditor( { line } );
			return;
		}
		setDialog( { action, line } );
	};
	const [ tab, setTab ] = useState( '' );

	// Side panels: the booking's notes (3.13), the guest's notes (3.15), then
	// the ones add-ons register on `rtbp.booking.panels` (Pro: History).
	const panels = useMemo( () => {
		if ( ! booking ) {
			return [];
		}
		const base = [
			{
				key: 'notes',
				label: __( 'Notes', 'radius-hotel-booking' ),
				order: 10,
				render: () => <NotesPanel type="booking" id={ booking.id } />,
			},
		];
		if ( booking.guest && canSeeGuest ) {
			base.push( {
				key: 'guest-notes',
				label: __( 'Guest notes', 'radius-hotel-booking' ),
				order: 20,
				render: () => (
					<NotesPanel type="guest" id={ booking.guest.id } />
				),
			} );
		}
		const filtered = applyFilters( 'rtbp.booking.panels', base, {
			booking,
		} );
		return ( Array.isArray( filtered ) ? filtered : base )
			.filter( ( panel ) => panel && panel.key && panel.render )
			.sort( ( a, b ) => ( a.order ?? 50 ) - ( b.order ?? 50 ) );
	}, [ booking, canSeeGuest ] );

	// The header's buttons: the whole booking's status moves.
	const headerActions = allowed( booking?.actions ).filter( ( action ) =>
		[ 'approve', 'decline', 'cancel', 'remind', 'release' ].includes(
			action
		)
	);

	const back = (
		<Link
			to="/bookings"
			className="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground no-underline hover:text-heading"
		>
			<ArrowLeft className="h-4 w-4" aria-hidden="true" />
			{ __( 'Bookings', 'radius-hotel-booking' ) }
		</Link>
	);

	if ( isPending ) {
		return (
			<div className="space-y-4">
				{ back }
				<Skeleton className="h-28 w-full rounded-xl" />
				<Skeleton className="h-64 w-full rounded-xl" />
			</div>
		);
	}
	if ( error || ! booking ) {
		return (
			<div className="space-y-4">
				{ back }
				<Panel>
					<EmptyState
						icon={ CalendarCheck }
						title={
							404 === error?.status
								? __(
										'This booking does not exist',
										'radius-hotel-booking'
								  )
								: __(
										'The booking could not be loaded',
										'radius-hotel-booking'
								  )
						}
						description={
							404 === error?.status ? '' : error?.message
						}
						action={
							404 === error?.status ? null : (
								<Button
									variant="outline"
									onClick={ () => refetch() }
								>
									{ __(
										'Try again',
										'radius-hotel-booking'
									) }
								</Button>
							)
						}
						className="border-0"
					/>
				</Panel>
			</div>
		);
	}

	const guest = booking.guest;
	const activeTab = panels.some( ( p ) => p.key === tab )
		? tab
		: panels[ 0 ]?.key;

	return (
		<div className="space-y-4">
			{ back }

			<Panel>
				<div className="flex flex-wrap items-start justify-between gap-3">
					<div className="min-w-0 space-y-1">
						<div className="flex flex-wrap items-center gap-2">
							<h2 className="m-0 text-xl font-semibold text-heading">
								{ booking.reference }
							</h2>
							<StatusBadge
								domain="stay"
								value={ booking.status }
							/>
							<StatusBadge
								domain="payment"
								value={ booking.payment_status }
							/>
							{ booking.on_hold ? (
								<StatusBadge domain="payment" value="on_hold" />
							) : null }
						</div>
						<p className="m-0 text-sm text-muted-foreground">
							{ [
								booking.created_at
									? sprintf(
											/* translators: %s: date and time. */
											__(
												'Made %s',
												'radius-hotel-booking'
											),
											formatDateTime( booking.created_at )
									  )
									: '',
								booking.created_by
									? sprintf(
											/* translators: %s: staff name. */
											__(
												'by %s',
												'radius-hotel-booking'
											),
											booking.created_by
									  )
									: '',
								sourceLabel( booking.source ),
								sprintf(
									/* translators: %d: number of rooms. */
									_n(
										'%d room',
										'%d rooms',
										booking.rooms_count,
										'radius-hotel-booking'
									),
									booking.rooms_count
								),
							]
								.filter( Boolean )
								.join( ' · ' ) }
						</p>
						<PaymentDue booking={ booking } className="pt-1" />
						{ booking.cancelled_reason ? (
							<p className="m-0 text-sm text-destructive">
								{ sprintf(
									/* translators: %s: reason. */
									__( 'Reason: %s', 'radius-hotel-booking' ),
									booking.cancelled_reason
								) }
							</p>
						) : null }
					</div>
					{ headerActions.length ? (
						<div className="flex flex-wrap gap-2">
							{ booking.invoice?.urls?.html ? (
								// The invoice one click away (R1-T15), as on the list rows.
								<Button asChild variant="outline">
									<a
										href={ booking.invoice.urls.html }
										target="_blank"
										rel="noopener noreferrer"
									>
										<FileText
											className="h-4 w-4"
											aria-hidden="true"
										/>
										{ __(
											'Invoice',
											'radius-hotel-booking'
										) }
									</a>
								</Button>
							) : null }
							{ headerActions.includes( 'approve' ) ? (
								<Button
									type="button"
									disabled={ act.isPending }
									onClick={ () =>
										run( 'approve' ).catch( () => {} )
									}
								>
									<Check
										className="h-4 w-4"
										aria-hidden="true"
									/>
									{ __( 'Approve', 'radius-hotel-booking' ) }
								</Button>
							) : null }
							{ headerActions.includes( 'decline' ) ? (
								<Button
									type="button"
									variant="outline"
									className="text-destructive"
									onClick={ () =>
										setDialog( { action: 'decline' } )
									}
								>
									{ __( 'Decline', 'radius-hotel-booking' ) }
								</Button>
							) : null }
							{ headerActions.includes( 'cancel' ) ? (
								<Button
									type="button"
									variant="outline"
									className="text-destructive"
									onClick={ () =>
										setDialog( { action: 'cancel' } )
									}
								>
									<X className="h-4 w-4" aria-hidden="true" />
									{ __(
										'Cancel booking',
										'radius-hotel-booking'
									) }
								</Button>
							) : null }
							{ headerActions.includes( 'remind' ) ? (
								<Button
									type="button"
									variant="outline"
									disabled={ act.isPending }
									onClick={ () =>
										run( 'remind' ).catch( () => {} )
									}
								>
									<BellRing
										className="h-4 w-4"
										aria-hidden="true"
									/>
									{ __( 'Remind', 'radius-hotel-booking' ) }
								</Button>
							) : null }
							{ headerActions.includes( 'release' ) ? (
								<Button
									type="button"
									variant="outline"
									className="text-destructive"
									onClick={ () =>
										setDialog( { action: 'release' } )
									}
								>
									<Unlock
										className="h-4 w-4"
										aria-hidden="true"
									/>
									{ __( 'Release', 'radius-hotel-booking' ) }
								</Button>
							) : null }
						</div>
					) : null }
				</div>
			</Panel>

			<div className="grid gap-4 lg:grid-cols-3">
				<div className="space-y-4 lg:col-span-2">
					<Panel
						title={ __( 'Rooms', 'radius-hotel-booking' ) }
						actions={
							allowed( booking.actions ).includes(
								'line_add'
							) ? (
								<Button
									type="button"
									variant="outline"
									size="sm"
									onClick={ () =>
										setEditor( { line: null } )
									}
								>
									<Plus
										className="h-4 w-4"
										aria-hidden="true"
									/>
									{ __(
										'Add a room',
										'radius-hotel-booking'
									) }
								</Button>
							) : lockedAddRoom( booking ) ? (
								// Pro's Add a room, locked while Pro is not active.
								<Button
									type="button"
									variant="outline"
									size="sm"
									onClick={ () =>
										setLockedItem( proAddRoom() )
									}
								>
									<Plus
										className="h-4 w-4"
										aria-hidden="true"
									/>
									{ __(
										'Add a room',
										'radius-hotel-booking'
									) }
									<ProBadge />
								</Button>
							) : null
						}
					>
						<ul className="m-0 list-none space-y-2 p-0">
							{ booking.lines.map( ( line ) => (
								<Line
									key={ line.id }
									line={ line }
									actions={ allowed( line.actions ) }
									onAction={ onLineAction }
									onLocked={ setLockedItem }
								/>
							) ) }
						</ul>
					</Panel>
					<PaymentsPanel booking={ booking } />
				</div>

				<div className="space-y-4">
					<Panel
						title={ __( 'Guest', 'radius-hotel-booking' ) }
						actions={
							guest && canEditGuest ? (
								<EditBookingGuest guestId={ guest.id } />
							) : null
						}
					>
						{ guest ? (
							<div className="space-y-3">
								<div>
									<p className="m-0 flex flex-wrap items-center gap-2 text-sm font-semibold text-heading">
										{ canSeeGuest ? (
											<Link
												to={ `/guests/${ guest.id }` }
												className="text-heading no-underline hover:underline"
											>
												{ guest.name }
											</Link>
										) : (
											guest.name
										) }
										{ 'banned' === guest.standing ? (
											<StatusBadge
												domain="standing"
												value="banned"
											/>
										) : null }
									</p>
									<p className="m-0 text-xs text-muted-foreground">
										{ guest.reference }
									</p>
									{ canSeeGuest ? (
										// Their other bookings, notes and edits, one click away (R1-T11).
										<Link
											to={ `/guests/${ guest.id }` }
											className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-primary no-underline hover:underline"
										>
											<History
												className="h-3.5 w-3.5"
												aria-hidden="true"
											/>
											{ sprintf(
												/* translators: %d: the guest's number of stays. */
												_n(
													'Stays and history (%d stay)',
													'Stays and history (%d stays)',
													guest.stays_count || 0,
													'radius-hotel-booking'
												),
												guest.stays_count || 0
											) }
										</Link>
									) : null }
								</div>
								<p className="m-0 flex items-center gap-2 text-sm text-heading">
									<Phone
										className="h-4 w-4 shrink-0 text-muted-foreground"
										aria-hidden="true"
									/>
									{ guest.phone || '—' }
								</p>
								<p className="m-0 flex items-center gap-2 break-all text-sm text-heading">
									<Mail
										className="h-4 w-4 shrink-0 text-muted-foreground"
										aria-hidden="true"
									/>
									{ guest.email || (
										<span className="text-muted-foreground">
											{ __(
												'None given',
												'radius-hotel-booking'
											) }
										</span>
									) }
								</p>
								{ guest.id_number_masked ? (
									<p className="m-0 text-sm text-muted-foreground">
										{ `${ guest.id_type_label } ${ guest.id_number_masked }` }
									</p>
								) : null }
							</div>
						) : (
							<p className="m-0 text-sm text-muted-foreground">
								{ __(
									'No guest on this booking.',
									'radius-hotel-booking'
								) }
							</p>
						) }
					</Panel>

					{ booking.special_requests ? (
						<Panel
							title={ __(
								'Note from booking',
								'radius-hotel-booking'
							) }
						>
							<p
								className="m-0 text-sm text-heading"
								style={ { whiteSpace: 'pre-line' } }
							>
								{ booking.special_requests }
							</p>
						</Panel>
					) : null }

					{ panels.length ? (
						<Panel>
							{ panels.length > 1 ? (
								<Tabs
									value={ activeTab }
									onValueChange={ setTab }
								>
									<TabsList className="h-auto flex-wrap justify-start">
										{ panels.map( ( panel ) => (
											<TabsTrigger
												key={ panel.key }
												value={ panel.key }
											>
												{ panel.label }
											</TabsTrigger>
										) ) }
									</TabsList>
									{ panels.map( ( panel ) => (
										<TabsContent
											key={ panel.key }
											value={ panel.key }
											className="pt-2"
										>
											{ panel.render() }
										</TabsContent>
									) ) }
								</Tabs>
							) : (
								<div className="space-y-2">
									<h3 className="m-0 text-base font-semibold text-heading">
										{ panels[ 0 ].label }
									</h3>
									{ panels[ 0 ].render() }
								</div>
							) }
						</Panel>
					) : null }
				</div>
			</div>

			<ConfirmDialog
				open={ 'release' === dialog?.action }
				onOpenChange={ ( open ) => ! open && setDialog( null ) }
				title={ __(
					'Release this unpaid booking?',
					'radius-hotel-booking'
				) }
				description={ __(
					'Its rooms are free again at once, and the guest is told by e-mail that the booking was released for non-payment.',
					'radius-hotel-booking'
				) }
				confirmLabel={ __( 'Release booking', 'radius-hotel-booking' ) }
				destructive
				onConfirm={ () =>
					run( 'release' ).then( () => setDialog( null ) )
				}
			/>
			<LineEditor
				booking={ booking }
				line={ editor?.line || null }
				open={ Boolean( editor ) }
				onClose={ () => setEditor( null ) }
			/>
			<ConfirmDialog
				open={ 'line_remove' === dialog?.action }
				onOpenChange={ ( open ) => ! open && setDialog( null ) }
				title={
					dialog?.line
						? sprintf(
								/* translators: %s: room number. */
								__(
									'Remove room %s from the booking?',
									'radius-hotel-booking'
								),
								dialog.line.room_number
						  )
						: ''
				}
				description={ __(
					'For a room booked by mistake: it is taken off the booking, free again at once, and no longer counts towards the total. The history keeps it.',
					'radius-hotel-booking'
				) }
				confirmLabel={ __( 'Remove room', 'radius-hotel-booking' ) }
				destructive
				onConfirm={ () =>
					lineChange
						.mutateAsync( {
							kind: 'remove',
							lineId: dialog.line.id,
						} )
						.then( ( { message } ) => {
							toast.success( message );
							setDialog( null );
						} )
						.catch( ( err ) => {
							toastError( err );
							throw err;
						} )
				}
			/>
			<ProLockedDialog
				item={ lockedItem }
				onClose={ () => setLockedItem( null ) }
			/>
			{ /* Add-on actions on a room (Pro: Extend stay, Move to another room). */ }
			<Suspense fallback={ null }>
				{ extraLineActions().map( ( { action, Dialog } ) => (
					<Dialog
						key={ action }
						line={ action === dialog?.action ? dialog.line : null }
						onClose={ () => setDialog( null ) }
						onConfirm={ ( values ) =>
							act
								.mutateAsync( {
									...values,
									action,
									lineId: dialog.line.id,
								} )
								.then( ( result ) => {
									toast.success( result.message );
									return result;
								} )
								.catch( ( err ) => {
									toastError( err );
									throw err;
								} )
						}
					/>
				) ) }
			</Suspense>
			<CheckInDialog
				line={ 'check_in' === dialog?.action ? dialog.line : null }
				onClose={ () => setDialog( null ) }
				onConfirm={ ( roomId, at ) =>
					run( 'check_in', { line: dialog.line, roomId, at } )
				}
			/>
			<ConfirmDialog
				open={ [ 'decline', 'cancel' ].includes( dialog?.action ) }
				onOpenChange={ ( open ) => ! open && setDialog( null ) }
				title={
					dialog?.line
						? lineQuestion( dialog.action, dialog.line.room_number )
						: 'decline' === dialog?.action
						? __( 'Decline this booking?', 'radius-hotel-booking' )
						: __( 'Cancel this booking?', 'radius-hotel-booking' )
				}
				description={
					dialog?.line
						? __(
								'This room is free again at once and no longer counts towards the total.',
								'radius-hotel-booking'
						  )
						: __(
								'The rooms are free again at once. A guest with an e-mail address is sent the reason.',
								'radius-hotel-booking'
						  )
				}
				confirmLabel={
					'decline' === dialog?.action
						? __( 'Decline', 'radius-hotel-booking' )
						: __( 'Cancel booking', 'radius-hotel-booking' )
				}
				destructive
				requireReason
				reasonLabel={ __( 'Reason', 'radius-hotel-booking' ) }
				onConfirm={ ( reason ) =>
					run( dialog.action, { line: dialog.line, reason } ).then(
						() => setDialog( null )
					)
				}
			/>
			<ConfirmDialog
				open={ 'undo_check_in' === dialog?.action }
				onOpenChange={ ( open ) => ! open && setDialog( null ) }
				title={
					dialog?.line
						? lineQuestion( dialog.action, dialog.line.room_number )
						: ''
				}
				description={ __(
					'For a check-in made by mistake: the room waits for its guest again, from the booked start time. The reason is kept in the history.',
					'radius-hotel-booking'
				) }
				confirmLabel={ actionLabel( 'undo_check_in' ) }
				requireReason
				reasonLabel={ __( 'Reason', 'radius-hotel-booking' ) }
				onConfirm={ ( reason ) =>
					run( 'undo_check_in', { line: dialog.line, reason } ).then(
						() => setDialog( null )
					)
				}
			/>
			<ConfirmDialog
				open={ [ 'check_out', 'no_show' ].includes( dialog?.action ) }
				onOpenChange={ ( open ) => ! open && setDialog( null ) }
				title={
					dialog?.line
						? lineQuestion( dialog.action, dialog.line.room_number )
						: ''
				}
				description={
					'no_show' === dialog?.action
						? __(
								'The guest did not come. The room is free again from now.',
								'radius-hotel-booking'
						  )
						: Number( booking.money.balance_due ) > 0
						? sprintf(
								/* translators: %s: amount still due. */
								__(
									'%s is still due on this booking. Check out anyway?',
									'radius-hotel-booking'
								),
								formatMoney( booking.money.balance_due )
						  )
						: __(
								'The room is free again once the guest has left.',
								'radius-hotel-booking'
						  )
				}
				confirmLabel={ actionLabel( dialog?.action ) }
				destructive={
					'no_show' === dialog?.action ||
					Number( booking.money.balance_due ) > 0
				}
				onConfirm={ () =>
					run( dialog.action, {
						line: dialog.line,
						at: 'check_out' === dialog.action ? actualAt : '',
					} ).then( () => setDialog( null ) )
				}
			>
				{ 'check_out' === dialog?.action ? (
					<CheckOutNotices notices={ booking.check_out_notices } />
				) : null }
				{ 'check_out' === dialog?.action ? (
					<ActualTimeField
						key={ dialog.line.id }
						kind="check_out"
						value={ actualAt }
						onChange={ setActualAt }
						earliest={
							dialog.line.checked_in_at || dialog.line.start
						}
					/>
				) : null }
			</ConfirmDialog>
		</div>
	);
}
