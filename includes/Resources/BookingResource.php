<?php
/**
 * Booking API shapes.
 *
 * @package RadiusTheme\RadiusHotelBooking\Resources
 */

namespace RadiusTheme\RadiusHotelBooking\Resources;

use RadiusTheme\RadiusHotelBooking\Documents\DocumentService;
use RadiusTheme\RadiusHotelBooking\Models\Booking;
use RadiusTheme\RadiusHotelBooking\Models\BookingRoom;
use RadiusTheme\RadiusHotelBooking\Models\Guest;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingChargeRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\InvoiceRepository;
use RadiusTheme\RadiusHotelBooking\Services\Booking\BookingLineService;
use RadiusTheme\RadiusHotelBooking\Services\Booking\BookingLineList;
use RadiusTheme\RadiusHotelBooking\Services\Booking\StatusMachine;
use RadiusTheme\RadiusHotelBooking\Services\Payments\ChargeService;
use RadiusTheme\RadiusHotelBooking\Services\Payments\PaymentDeadline;
use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\ContentText;

defined( 'ABSPATH' ) || exit;

/**
 * A booking with its lines, for staff (M02; the booking record screen, M03,
 * builds on it). Times are ISO 8601 in the site time zone.
 */
final class BookingResource {

	/**
	 * The booking and its lines.
	 *
	 * @param Booking       $booking Booking.
	 * @param BookingRoom[] $lines   Its lines.
	 * @param Guest|null    $guest   Its guest (the one the server used).
	 * @return array
	 */
	public static function detail( Booking $booking, array $lines, ?Guest $guest = null ): array {
		return array(
			'id'               => (int) $booking->id,
			'reference'        => (string) $booking->reference,
			'guest_id'         => $booking->guest_id ? (int) $booking->guest_id : null,
			'guest'            => $guest ? array(
				'id'        => (int) $guest->id,
				'reference' => (string) $guest->reference,
				'name'      => $guest->fullName(),
			) : null,
			'source'           => (string) $booking->source,
			'status'           => (string) $booking->status,
			'payment_status'   => (string) $booking->payment_status,
			'on_hold'          => (bool) (int) $booking->on_hold,
			'payment_due_at'   => $booking->payment_due_at_gmt ? Dates::to_iso( Dates::from_gmt( (string) $booking->payment_due_at_gmt ) ) : null,
			'overdue'          => PaymentDeadline::overdue( $booking ),
			'total'            => (float) $booking->total,
			'paid_total'       => (float) $booking->paid_total,
			'balance_due'      => (float) $booking->balance_due,
			'currency'         => (string) $booking->currency,
			'adults'           => (int) $booking->adults,
			'children'         => (int) $booking->children,
			'special_requests' => (string) $booking->special_requests,
			'created_at'       => $booking->created_at_gmt ? Dates::to_iso( Dates::from_gmt( (string) $booking->created_at_gmt ) ) : null,
			'lines'            => array_map( array( self::class, 'line' ), $lines ),
		);
	}

	/**
	 * One booking in a list (the overdue follow-up, M05; M01's bookings list
	 * builds on it): reference, guest, stay, money and deadline.
	 *
	 * @param Booking $booking Booking.
	 * @param array   $extra   `{ guest_name, guest_phone, first_start }` read with the list.
	 * @return array
	 */
	public static function summary( Booking $booking, array $extra ): array {
		return array(
			'id'             => (int) $booking->id,
			'reference'      => (string) $booking->reference,
			'status'         => (string) $booking->status,
			'payment_status' => (string) $booking->payment_status,
			'on_hold'        => (bool) (int) $booking->on_hold,
			'total'          => (float) $booking->total,
			'balance_due'    => (float) $booking->balance_due,
			'payment_due_at' => $booking->payment_due_at_gmt ? Dates::to_iso( Dates::from_gmt( (string) $booking->payment_due_at_gmt ) ) : null,
			'overdue'        => PaymentDeadline::overdue( $booking ),
			'guest_name'     => (string) ( $extra['guest_name'] ?? '' ),
			'guest_id'       => (int) $booking->guest_id,
			'guest_phone'    => (string) ( $extra['guest_phone'] ?? '' ),
			'first_start'    => ! empty( $extra['first_start'] ) ? Dates::to_iso( Dates::from_gmt( (string) $extra['first_start'] ) ) : null,
		);
	}

	/**
	 * The status moves a booked room allows now (one rule for the booking
	 * screen and the front desk list): the status machine's moves, a no-show
	 * only once the stay should have begun, a check-in from the arrival day
	 * (early arrival).
	 *
	 * @param string $status    Line status.
	 * @param string $start_gmt Stay start, GMT `Y-m-d H:i:s`.
	 * @param int    $now       Now (timestamp).
	 * @param string $today     Today in site time, `Y-m-d`.
	 * @return string[]
	 */
	public static function lineActions( string $status, string $start_gmt, int $now, string $today ): array {
		$actions = StatusMachine::actions( $status );
		if ( strtotime( $start_gmt . ' UTC' ) > $now ) {
			$actions = array_values( array_diff( $actions, array( 'no_show' ) ) );
		}
		if ( Dates::from_gmt( $start_gmt )->setTimezone( Dates::timezone() )->format( 'Y-m-d' ) > $today ) {
			$actions = array_values( array_diff( $actions, array( 'check_in' ) ) );
		}
		/**
		 * Filters the actions a booked room offers (Pro adds `move_room` and
		 * `extend_stay` to a checked-in room). The endpoint of each action
		 * still checks the move itself.
		 *
		 * @param string[] $actions   Actions.
		 * @param string   $status    Line status.
		 * @param string   $start_gmt Stay start, GMT.
		 * @param int      $now       Now (timestamp).
		 */
		return array_values( array_filter( (array) apply_filters( 'rtbp_booking_line_actions', $actions, $status, $start_gmt, $now ), 'is_string' ) );
	}

	/**
	 * The booking screen (M03, 3.1, 3.2): the booking, its money, its guest,
	 * its lines with their rooms and the actions each allows, and who did
	 * what. From `BookingQuery::load()`.
	 *
	 * @param array $loaded `{ booking, lines, guest, room_types, rooms, users }`.
	 * @return array
	 */
	public static function record( array $loaded ): array {
		$booking = $loaded['booking'];
		$users   = $loaded['users'];
		$now     = Dates::now()->getTimestamp();
		$today   = Dates::now()->setTimezone( Dates::timezone() )->format( 'Y-m-d' );
		$lines   = array();
		$statuses = array();
		$numbers  = array();
		foreach ( $loaded['lines'] as $line ) {
			$numbers[ (int) $line->id ] = (string) $line->room_number;
		}
		foreach ( $loaded['lines'] as $line ) {
			$item               = self::line( $line );
			$room               = $loaded['rooms'][ (int) $line->room_id ] ?? null;
			$item['room_type']  = ContentText::text( (string) ( $loaded['room_types'][ (int) $line->room_type_id ] ?? '' ), ContentText::TYPE_NAME );
			$item['room_state'] = $room ? ( $room['removed'] ? 'removed' : $room['state'] ) : 'removed';
			$item['checked_in_at']  = $line->checked_in_at ? Dates::to_iso( Dates::local( (string) $line->checked_in_at ) ) : null;
			$item['checked_out_at'] = $line->checked_out_at ? Dates::to_iso( Dates::local( (string) $line->checked_out_at ) ) : null;
			$item['checked_in_by']  = $line->checked_in_by ? ( $users[ (int) $line->checked_in_by ] ?? '' ) : '';
			$item['checked_out_by'] = $line->checked_out_by ? ( $users[ (int) $line->checked_out_by ] ?? '' ) : '';
			$actions                = self::lineActions( (string) $line->status, (string) $line->start_at_gmt, $now, $today );
			if ( (int) $line->moved_from > 0 ) {
				// A stay carrying on after a room move: its check-in is not undone.
				$actions = array_values( array_diff( $actions, array( 'undo_check_in' ) ) );
			}
			// A room can be changed or removed while not yet in use (the booking's only room is cancelled, not removed).
			if ( in_array( (string) $line->status, BookingLineService::EDITABLE, true ) ) {
				$actions[] = 'line_edit';
				if ( BookingLineService::liveCount( $loaded['lines'] ) > 1 ) {
					$actions[] = 'line_remove';
				}
			}
			$item['actions'] = $actions;
			// The rooms on each side of a move, for "Moved to room …" on the booking screen.
			$item['moved_from_room'] = (string) ( $numbers[ (int) $line->moved_from ] ?? '' );
			$item['moved_to_room']   = (string) ( $numbers[ (int) $line->moved_to ] ?? '' );
			$lines[]         = $item;
			$statuses[]      = (string) $line->status;
		}
		$any = static fn( array $wanted ) => (bool) array_intersect( $wanted, $statuses );

		return array_merge(
			self::detail( $booking, $loaded['lines'], $loaded['guest'] ),
			array(
				'lines'          => $lines,
				'guest'          => $loaded['guest'] ? GuestResource::summary( $loaded['guest'] ) : null,
				// A stay split by a room move is one room.
				'rooms_count'    => count( array_filter( $lines, static fn( $item ) => $item['moved_to'] <= 0 ) ),
				'created_by'     => $booking->created_by ? ( $users[ (int) $booking->created_by ] ?? '' ) : '',
				'money'          => array(
					'subtotal'       => (float) $booking->subtotal,
					'discount_total' => (float) $booking->discount_total,
					// The staff discount as given: `amount` | `percent` ('' = none), its value and reason.
					'discount'       => array(
						'type'   => (string) $booking->discount_type,
						'value'  => (float) $booking->discount_value,
						'reason' => (string) $booking->discount_reason,
					),
					'tax_total'      => (float) $booking->tax_total,
					// What is charged besides the rooms, added up per kind (ChargeService).
					'charges'        => (float) $booking->charges_total ? ChargeService::bySource( ( new BookingChargeRepository() )->forBooking( (int) $booking->id ) ) : array(),
					'total'          => (float) $booking->total,
					'paid_total'     => (float) $booking->paid_total,
					'balance_due'    => (float) $booking->balance_due,
					'currency'       => (string) $booking->currency,
				),
				// Whole-booking actions: approve / decline while a line waits, cancel while one is live.
				'actions'        => self::bookingActions(
					$booking,
					array(
						$any( array( StatusMachine::PENDING ) ) ? 'approve' : null,
						$any( array( StatusMachine::PENDING ) ) ? 'decline' : null,
						$any( array( StatusMachine::PENDING, StatusMachine::CONFIRMED ) ) ? 'cancel' : null,
						// M05: remind while money is due on a booking going ahead; release once it is overdue.
						(float) $booking->balance_due > 0 && in_array( (string) $booking->status, PaymentDeadline::OPEN, true ) ? 'remind' : null,
						PaymentDeadline::overdue( $booking ) ? 'release' : null,
					)
				),
				'cancelled_reason' => (string) $booking->cancelled_reason,
				// What to settle before the guest leaves, shown when checking out.
				'check_out_notices' => $any( array( StatusMachine::CHECKED_IN ) ) ? BookingLineList::checkOutNotices( array( (int) $booking->id ) )[ (int) $booking->id ] ?? array() : array(),
				// The invoice (M05): its number and version, and the links to print it (issued on first open for older bookings).
				'invoice'          => self::invoice( $booking ),
			)
		);
	}

	/**
	 * The whole-booking actions, then the ones an add-on offers (Pro: `line_add`).
	 *
	 * @param Booking $booking Booking.
	 * @param array   $actions Actions (nulls dropped).
	 * @return string[]
	 */
	private static function bookingActions( Booking $booking, array $actions ): array {
		/**
		 * Filters the actions the booking screen offers on the whole booking
		 * (Pro adds `line_add`: Add a room). Each action's endpoint still
		 * checks access and the booking itself.
		 *
		 * @param string[] $actions Actions.
		 * @param Booking  $booking Booking.
		 */
		$actions = (array) apply_filters( 'rtbp_booking_actions', array_values( array_filter( $actions ) ), $booking );
		return array_values( array_unique( array_filter( $actions, 'is_string' ) ) );
	}

	/**
	 * The booking's invoice for its screen: number, version, status and the
	 * print / download links of every format (and of each earlier version).
	 *
	 * @param Booking $booking Booking.
	 * @return array
	 */
	private static function invoice( Booking $booking ): array {
		$invoice = ( new InvoiceRepository() )->forBooking( (int) $booking->id );
		$older   = array();
		if ( $invoice ) {
			for ( $v = (int) $invoice->version - 1; $v >= 1; $v-- ) {
				$older[] = array(
					'version' => $v,
					'url'     => DocumentService::url( 'invoice', (int) $booking->id, 'html', array( 'version' => $v ) ),
				);
			}
		}
		return array(
			'number'    => $invoice ? (string) $invoice->number : '',
			'version'   => $invoice ? (int) $invoice->version : 0,
			'status'    => $invoice ? (string) $invoice->status : '',
			'issued_at' => $invoice ? Dates::to_iso( Dates::from_gmt( (string) $invoice->issued_at_gmt ) ) : null,
			'urls'      => DocumentService::urls( 'invoice', (int) $booking->id ),
			'older'     => $older,
		);
	}

	/**
	 * One line.
	 *
	 * @param BookingRoom $line Line.
	 * @return array
	 */
	public static function line( BookingRoom $line ): array {
		$breakdown = json_decode( (string) $line->price_breakdown, true );
		return array(
			'id'             => (int) $line->id,
			'room_id'        => (int) $line->room_id,
			'room_number'    => (string) $line->room_number,
			'floor_name'     => ContentText::text( (string) $line->floor_name, ContentText::FLOOR ),
			'room_type_id'   => (int) $line->room_type_id,
			'rate_plan_id'   => (int) $line->rate_plan_id,
			'rate_plan_name' => ContentText::text( (string) $line->rate_plan_name, ContentText::PLAN_NAME ),
			'start'          => Dates::to_iso( Dates::from_gmt( (string) $line->start_at_gmt ) ),
			'end'            => Dates::to_iso( Dates::from_gmt( (string) $line->end_at_gmt ) ),
			'units'          => (int) $line->units,
			'adults'         => (int) $line->adults,
			'children'       => (int) $line->children,
			'status'         => (string) $line->status,
			'unit_price'     => (float) $line->unit_price,
			'total'          => (float) $line->total,
			'price_steps'    => is_array( $breakdown ) ? ( $breakdown['steps'] ?? array() ) : array(),
			// The slots the stay was extended with (Extend stay), oldest first.
			'extensions'     => self::extensions( is_array( $breakdown ) ? (array) ( $breakdown['extensions'] ?? array() ) : array() ),
			// A room move during the stay split it: the line it carries on from / in (0 = none).
			'moved_from'     => (int) $line->moved_from,
			'moved_to'       => (int) $line->moved_to,
		);
	}

	/**
	 * A line's extensions for the booking screen.
	 *
	 * @param array[] $list Stored `{ plan, start, end, total, at?, by? }` (GMT).
	 * @return array[] `{ plan, start, end, total, at, by }` (ISO times; `at` null when not stored).
	 */
	private static function extensions( array $list ): array {
		$out = array();
		foreach ( $list as $item ) {
			if ( ! is_array( $item ) || empty( $item['start'] ) || empty( $item['end'] ) ) {
				continue;
			}
			$out[] = array(
				'plan'  => (string) ( $item['plan'] ?? '' ),
				'start' => Dates::to_iso( Dates::from_gmt( (string) $item['start'] ) ),
				'end'   => Dates::to_iso( Dates::from_gmt( (string) $item['end'] ) ),
				'total' => (float) ( $item['total'] ?? 0 ),
				'at'    => empty( $item['at'] ) ? null : Dates::to_iso( Dates::from_gmt( (string) $item['at'] ) ),
				'by'    => (string) ( $item['by'] ?? '' ),
			);
		}
		return $out;
	}
}
