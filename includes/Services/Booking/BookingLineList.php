<?php
/**
 * The front desk booking list, one row per booked room (M01, 1.5–1.9).
 *
 * @package RadiusTheme\RadiusHotelBooking\Services\Booking
 */

namespace RadiusTheme\RadiusHotelBooking\Services\Booking;

use DateTimeImmutable;
use RadiusTheme\RadiusHotelBooking\Exceptions\DomainException;
use RadiusTheme\RadiusHotelBooking\Resources\BookingResource;
use RadiusTheme\RadiusHotelBooking\Services\Dashboard\DashboardCounters;
use RadiusTheme\RadiusHotelBooking\Services\Guests\GuestService;
use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\Money;
use RadiusTheme\RadiusHotelBooking\Support\ContentText;

defined( 'ABSPATH' ) || exit;

/**
 * Reads the list behind the Bookings screen:
 *
 * - **Tabs** (1.6): `all`, `awaiting` (pending rooms of pending bookings),
 *   `arriving` / `leaving` (stay starting / ending today, site time, from 00:00
 *   included — the counters' rule), `in_house` (checked in), `overdue`
 *   (the M05 rule: money due, deadline passed). Every tab's count comes back
 *   with the page, under the same date range and search.
 * - **Date range** (1.7, 1.8): one continuous span `from` – `to` in site time
 *   (`Y-m-d` or `Y-m-d H:i`; a bare `to` date runs to the end of that day),
 *   meaning the stay's start (`mode=arrival`, legacy `checkin` / `stay`) or the
 *   booking's creation (`mode=created`).
 * - **Search** (1.9): a leading `#` is dropped; the booking reference (part of
 *   it), the room number, or the guest's name / phone by the guest list's own
 *   rules (`GuestService::terms()`).
 * - Pages of 20, at most 100 (legacy). Two queries: the counts, then the page.
 *
 * Counts are of booked rooms (lines). The dashboard's *Awaiting approval* and
 * *Payment overdue* count bookings, so a booking of two rooms shows 1 there
 * and 2 here.
 */
class BookingLineList {

	/**
	 * Tabs, in display order.
	 */
	public const TABS = array( 'all', 'awaiting', 'arriving', 'leaving', 'in_house', 'overdue' );

	/**
	 * Date modes.
	 */
	public const MODES = array( 'arrival', 'created' );

	/**
	 * Default and largest page size.
	 */
	public const PER_PAGE = 20;

	/**
	 * Status moves offered on a row (the booking screen has the rest).
	 */
	public const ROW_MOVES = array( 'approve', 'decline', 'cancel', 'check_in', 'check_out', 'undo_check_in' );
	public const MAX_PER_PAGE = 100;

	/**
	 * Most name words the search matches (each must appear); more are ignored.
	 */
	private const NAME_WORDS = 10;

	/*
	 * The list's SQL is written as fixed text: the fragments below are class
	 * constants (no runtime data), every value goes through a placeholder, and
	 * bound flags pick the tab, the date column and the search terms in use.
	 */

	/**
	 * The joined tables: lines, their booking and guest (three %i).
	 */
	private const FROM_SQL = '%i r INNER JOIN %i b ON b.id = r.booking_id AND b.deleted_at IS NULL LEFT JOIN %i g ON g.id = b.guest_id';

	/**
	 * A room that counts on its day: the statuses of DashboardCounters::DAY_STATUSES.
	 */
	private const DAY_SQL = "r.status IN ( 'pending', 'confirmed', 'checked_in', 'checked_out' )";

	/**
	 * Tab `awaiting`: pending rooms of pending bookings.
	 */
	private const AWAITING_SQL = "r.status = 'pending' AND b.status = 'pending'";

	/**
	 * Tab `arriving`: the stay starts today (two %s: today, tomorrow; GMT).
	 */
	private const ARRIVING_SQL = self::DAY_SQL . ' AND r.start_at_gmt >= %s AND r.start_at_gmt < %s';

	/**
	 * Tab `leaving`: the stay ends today (two %s: today, tomorrow; GMT).
	 */
	private const LEAVING_SQL = self::DAY_SQL . ' AND r.end_at_gmt >= %s AND r.end_at_gmt < %s';

	/**
	 * Tab `in_house`: checked in.
	 */
	private const IN_HOUSE_SQL = "r.status = 'checked_in'";

	/**
	 * Tab `overdue`, the M05 rule: money due, deadline passed (one %s: now, GMT).
	 */
	private const OVERDUE_SQL = "b.status IN ('pending','confirmed') AND b.payment_status IN ('unpaid','partially_paid') AND b.balance_due > 0 AND b.payment_due_at_gmt IS NOT NULL AND b.payment_due_at_gmt < %s";

	/**
	 * The shared WHERE: date range and search, every part switched by its own
	 * bound flag or value (0 or '' = not used). Values in filterArgs()' order.
	 */
	private const FILTER_SQL = "( %d = 0 OR ( %d = 1 AND b.created_at_gmt >= %s ) OR ( %d = 0 AND r.start_at_gmt >= %s ) )
		AND ( %d = 0 OR ( %d = 1 AND b.created_at_gmt < %s ) OR ( %d = 0 AND r.start_at_gmt < %s ) )
		AND ( %s = ''
			OR b.reference LIKE %s OR b.former_reference LIKE %s OR r.room_number = %s
			OR ( %d = 1 AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s
				AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s AND g.name_search LIKE %s )
			OR ( %s <> '' AND g.phone_tail = %s )
			OR ( %s <> '' AND g.phone_e164 LIKE %s )
			OR ( %d = 1 AND b.id IN ( SELECT pp.booking_id FROM %i pp WHERE pp.reference = %s ) ) )";

	/**
	 * A page of the list with every tab's count.
	 *
	 * @param array                  $params `{ tab?, from?, to?, mode?, q?, page?, per_page? }`.
	 * @param DateTimeImmutable|null $now    Now.
	 * @return array{rows: array[], counts: array<string, int>, total: int, page: int, per_page: int}
	 * @throws DomainException 422 for a bad tab, mode or date.
	 */
	public function search( array $params, ?DateTimeImmutable $now = null ): array {
		global $wpdb;
		$now      = $now ?? Dates::now();
		$filters  = self::validate( $params );
		$page     = max( 1, (int) ( $params['page'] ?? 1 ) );
		$per_page = max( 1, min( self::MAX_PER_PAGE, (int) ( $params['per_page'] ?? self::PER_PAGE ) ) );

		$filter                   = self::filterArgs( $filters );
		$from                     = array( rtbp_table( 'booking_rooms' ), rtbp_table( 'bookings' ), rtbp_table( 'guests' ) );
		list( $today, $tomorrow ) = DashboardCounters::day( $now );
		$now_gmt                  = Dates::to_gmt_db( $now );

		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the SQL is this class's constants (fixed text); every value is bound. A live list.
		// 1. Every tab's count under the same filters.
		$counts = (array) $wpdb->get_row(
			$wpdb->prepare(
				'SELECT COUNT(*) AS `all`,
					COALESCE( SUM( CASE WHEN ' . self::AWAITING_SQL . ' THEN 1 ELSE 0 END ), 0 ) AS awaiting,
					COALESCE( SUM( CASE WHEN ' . self::ARRIVING_SQL . ' THEN 1 ELSE 0 END ), 0 ) AS arriving,
					COALESCE( SUM( CASE WHEN ' . self::LEAVING_SQL . ' THEN 1 ELSE 0 END ), 0 ) AS leaving,
					COALESCE( SUM( CASE WHEN ' . self::IN_HOUSE_SQL . ' THEN 1 ELSE 0 END ), 0 ) AS in_house,
					COALESCE( SUM( CASE WHEN ' . self::OVERDUE_SQL . ' THEN 1 ELSE 0 END ), 0 ) AS overdue
				FROM ' . self::FROM_SQL . '
				WHERE ' . self::FILTER_SQL,
				array_merge( array( $today, $tomorrow, $today, $tomorrow, $now_gmt ), $from, $filter )
			),
			ARRAY_A
		);
		$counts = array_map( 'intval', array_merge( array_fill_keys( self::TABS, 0 ), $counts ) );

		// 2. The page: the tab is picked by its bound name, the order by a bound number.
		$tab   = $filters['tab'];
		$rows  = array();
		$total = $counts[ $tab ];
		$order = self::orderKey( $tab, $filters['mode'], $filters['has_range'] );
		if ( $total > 0 ) {
			$rows = (array) $wpdb->get_results(
				$wpdb->prepare(
					"SELECT r.id, r.booking_id, r.status, r.room_number, r.floor_name, r.rate_plan_name, r.start_at_gmt, r.end_at_gmt, r.moved_from,
						r.units, r.adults, r.children, r.total,
						b.reference, b.guest_id, b.status AS booking_status, b.payment_status, b.balance_due, b.payment_due_at_gmt, b.on_hold, b.source, b.created_at_gmt,
						COALESCE( t.name, '' ) AS room_type,
						TRIM( CONCAT( COALESCE( g.first_name, '' ), ' ', COALESCE( g.last_name, '' ) ) ) AS guest_name, COALESCE( g.phone, '' ) AS guest_phone,
						COALESCE( u.display_name, '' ) AS created_by_name,
						( SELECT p.method FROM %i p WHERE p.booking_id = b.id AND p.type = 'payment'
							AND NOT EXISTS ( SELECT 1 FROM %i v WHERE v.voids_payment_id = p.id )
							ORDER BY p.received_at_gmt DESC, p.id DESC LIMIT 1 ) AS payment_method,
						EXISTS ( SELECT 1 FROM %i i WHERE i.booking_id = b.id ) AS has_invoice,
						( " . self::OVERDUE_SQL . ' ) AS is_overdue
					FROM ' . self::FROM_SQL . ' LEFT JOIN %i t ON t.id = r.room_type_id LEFT JOIN %i u ON u.ID = b.created_by
					WHERE ' . self::FILTER_SQL . "
						AND ( %s = 'all'
							OR ( %s = 'awaiting' AND " . self::AWAITING_SQL . " )
							OR ( %s = 'arriving' AND " . self::ARRIVING_SQL . " )
							OR ( %s = 'leaving' AND " . self::LEAVING_SQL . " )
							OR ( %s = 'in_house' AND " . self::IN_HOUSE_SQL . " )
							OR ( %s = 'overdue' AND " . self::OVERDUE_SQL . ' ) )
					ORDER BY CASE %d WHEN 1 THEN r.start_at_gmt WHEN 2 THEN r.end_at_gmt WHEN 3 THEN b.created_at_gmt WHEN 4 THEN b.payment_due_at_gmt END ASC,
						CASE WHEN %d = 5 THEN b.created_at_gmt END DESC, CASE WHEN %d = 5 THEN b.id END DESC,
						b.id ASC, r.id ASC
					LIMIT %d OFFSET %d',
					array_merge(
						array( rtbp_table( 'payments' ), rtbp_table( 'payments' ), rtbp_table( 'invoices' ), $now_gmt ),
						$from,
						array( rtbp_table( 'room_types' ), $wpdb->users ),
						$filter,
						array( $tab, $tab, $tab, $today, $tomorrow, $tab, $today, $tomorrow, $tab, $tab, $now_gmt ),
						array( $order, $order, $order, $per_page, ( $page - 1 ) * $per_page )
					)
				),
				ARRAY_A
			);
		}
		// phpcs:enable
		if ( '' !== (string) $wpdb->last_error ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw new DomainException( 'list_failed', __( 'The bookings could not be loaded. Please try again.', 'radius-hotel-booking' ), 503 );
		}

		$items   = array_map( static fn( $row ) => self::row( $row, $now ), $rows );
		$leaving = array_filter( $items, static fn( $item ) => in_array( 'check_out', $item['actions'], true ) );
		$notices = self::checkOutNotices( array_values( array_unique( array_column( $leaving, 'booking_id' ) ) ) );
		foreach ( $items as $index => $item ) {
			$items[ $index ]['check_out_notices'] = isset( $leaving[ $index ] ) ? ( $notices[ $item['booking_id'] ] ?? array() ) : array();
		}

		return array(
			'rows'     => $items,
			'counts'   => $counts,
			'total'    => $total,
			'page'     => $page,
			'per_page' => $per_page,
		);
	}

	/**
	 * What staff should settle before the guests of these bookings leave, in
	 * words, for the check-out question. It warns; it does not refuse.
	 *
	 * @param int[] $booking_ids Bookings with a guest in house.
	 * @return array<int, string[]> Booking id => sentences.
	 */
	public static function checkOutNotices( array $booking_ids ): array {
		if ( ! $booking_ids ) {
			return array();
		}
		/**
		 * Filters the warnings shown when checking a guest out (Pro: food orders
		 * nobody charged yet). One call for a whole page of bookings.
		 *
		 * @param array<int, string[]> $notices     Booking id => sentences.
		 * @param int[]                $booking_ids Bookings.
		 */
		$notices = (array) apply_filters( 'rtbp_check_out_notices', array(), $booking_ids );
		$out     = array();
		foreach ( $notices as $id => $sentences ) {
			$out[ (int) $id ] = array_values( array_filter( (array) $sentences, 'is_string' ) );
		}
		return $out;
	}

	/**
	 * Check and normalise the filters.
	 *
	 * @param array $params Request parameters.
	 * @return array{tab: string, mode: string, from: ?string, to: ?string, q: string, has_range: bool}
	 * @throws DomainException 422.
	 */
	public static function validate( array $params ): array {
		$errors = array();
		$tab    = sanitize_key( (string) ( $params['tab'] ?? 'all' ) );
		$tab    = '' === $tab ? 'all' : $tab;
		if ( ! in_array( $tab, self::TABS, true ) ) {
			$errors['tab'] = __( 'Unknown list tab.', 'radius-hotel-booking' );
		}
		$mode = sanitize_key( (string) ( $params['mode'] ?? 'arrival' ) );
		// Legacy values: `checkin` and `stay` meant the arrival.
		$mode = in_array( $mode, array( '', 'checkin', 'stay' ), true ) ? 'arrival' : $mode;
		if ( ! in_array( $mode, self::MODES, true ) ) {
			$errors['mode'] = __( 'Choose arrival or created.', 'radius-hotel-booking' );
		}
		$from = self::parseDate( (string) ( $params['from'] ?? '' ), false );
		$to   = self::parseDate( (string) ( $params['to'] ?? '' ), true );
		if ( false === $from ) {
			$errors['from'] = __( 'Use a date such as 2026-10-01 or 2026-10-01 08:30.', 'radius-hotel-booking' );
		}
		if ( false === $to ) {
			$errors['to'] = __( 'Use a date such as 2026-10-01 or 2026-10-01 08:30.', 'radius-hotel-booking' );
		}
		if ( is_string( $from ) && is_string( $to ) && '' !== $from && '' !== $to && $to <= $from ) {
			$errors['to'] = __( 'The end must come after the start.', 'radius-hotel-booking' );
		}
		if ( $errors ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( $errors );
		}
		$q = trim( wp_strip_all_tags( (string) ( $params['q'] ?? '' ) ) );
		$q = ltrim( $q, '#' );
		return array(
			'tab'       => $tab,
			'mode'      => $mode,
			'from'      => $from ? $from : null,
			'to'        => $to ? $to : null,
			'q'         => mb_substr( trim( $q ), 0, 100 ),
			'has_range' => (bool) ( $from || $to ),
		);
	}

	/**
	 * A site-time date or date-time as GMT `Y-m-d H:i:s`; '' when empty, false when malformed.
	 *
	 * @param string $value  `Y-m-d` or `Y-m-d H:i`.
	 * @param bool   $is_end A bare date ends at the next midnight; a time at the end of that minute.
	 * @return string|false
	 */
	private static function parseDate( string $value, bool $is_end ) {
		$value = trim( $value );
		if ( '' === $value ) {
			return '';
		}
		$tz = Dates::timezone();
		foreach ( array(
			'!Y-m-d H:i' => '+1 minute',
			'!Y-m-d' => '+1 day',
		) as $format => $end_step ) {
			$at = DateTimeImmutable::createFromFormat( $format, $value, $tz );
			if ( $at && $at->format( substr( $format, 1 ) ) === $value ) {
				return Dates::to_gmt_db( $is_end ? $at->modify( $end_step ) : $at );
			}
		}
		return false;
	}

	/**
	 * The values bound to FILTER_SQL, in its order: the date range, then the
	 * search (0 or '' switches a part off).
	 *
	 * @param array $filters Validated filters.
	 * @return array
	 */
	private static function filterArgs( array $filters ): array {
		global $wpdb;
		$created = 'created' === $filters['mode'] ? 1 : 0;
		// A date that is not set still binds a valid DATETIME: strict SQL refuses ''.
		$from = (string) $filters['from'];
		$to   = (string) $filters['to'];
		$args = array(
			'' !== $from ? 1 : 0,
			$created,
			'' !== $from ? $from : '1970-01-01 00:00:00',
			$created,
			'' !== $from ? $from : '1970-01-01 00:00:00',
			'' !== $to ? 1 : 0,
			$created,
			'' !== $to ? $to : '1970-01-01 00:00:00',
			$created,
			'' !== $to ? $to : '1970-01-01 00:00:00',
		);

		$q     = $filters['q'];
		$terms = '' !== $q ? GuestService::terms( $q ) : array(
			'name'   => '',
			'digits' => '',
			'tail'   => '',
		);
		// A renumbered booking is still found by its former reference.
		$like = '%' . $wpdb->esc_like( strtoupper( $q ) ) . '%';
		array_push( $args, $q, $like, $like, $q );
		// Every word must appear, as in the guest list; unused slots match any name.
		$words = '' !== $terms['name'] ? array_slice( explode( ' ', $terms['name'] ), 0, self::NAME_WORDS ) : array();
		$args[] = $words ? 1 : 0;
		for ( $i = 0; $i < self::NAME_WORDS; $i++ ) {
			$args[] = isset( $words[ $i ] ) ? '%' . $wpdb->esc_like( $words[ $i ] ) . '%' : '%';
		}
		$tail   = '' !== $terms['digits'] ? (string) $terms['tail'] : '';
		$digits = (string) $terms['digits'];
		array_push( $args, $tail, $tail, $digits, '%' . $wpdb->esc_like( $digits ) . '%' );
		// A payment's reference, e.g. a mobile money transaction number (R3-T3): exact, to find the booking it paid.
		array_push( $args, mb_strlen( trim( $q ) ) >= 4 ? 1 : 0, rtbp_table( 'payments' ), trim( $q ) );
		return $args;
	}

	/**
	 * Row order per tab, as the number the page query's ORDER BY reads: what
	 * the desk handles next comes first. 1 by arrival, 2 by departure, 3 by
	 * creation (oldest first), 4 by payment deadline, 5 newest bookings first.
	 *
	 * @param string $tab       Tab.
	 * @param string $mode      Date mode.
	 * @param bool   $has_range A date range is set.
	 * @return int
	 */
	private static function orderKey( string $tab, string $mode, bool $has_range ): int {
		switch ( $tab ) {
			case 'arriving':
				return 1;
			case 'leaving':
			case 'in_house':
				return 2;
			case 'awaiting':
				return 3;
			case 'overdue':
				return 4;
		}
		// All: a range reads in its own order; otherwise the newest bookings first.
		if ( $has_range ) {
			return 'created' === $mode ? 3 : 1;
		}
		return 5;
	}

	/**
	 * One list row, with the moves the desk can make on it (1.10): the room's
	 * own status moves (the booking screen's rule, `BookingResource::lineActions()`)
	 * and *record a payment* while money is due on a booking still going ahead.
	 *
	 * @param array             $row Database row.
	 * @param DateTimeImmutable $now Now.
	 * @return array
	 */
	public static function row( array $row, DateTimeImmutable $now ): array {
		$moves   = BookingResource::lineActions( (string) $row['status'], (string) $row['start_at_gmt'], $now->getTimestamp(), $now->setTimezone( Dates::timezone() )->format( 'Y-m-d' ) );
		/**
		 * Filters the room moves the front desk list offers on a row (Pro adds its own).
		 *
		 * @param string[] $moves Moves.
		 */
		$allowed = (array) apply_filters( 'rtbp_booking_row_moves', self::ROW_MOVES );
		$actions = array_values( array_intersect( $moves, $allowed ) );
		if ( (int) ( $row['moved_from'] ?? 0 ) > 0 ) {
			// A stay carrying on after a room move: its check-in is not undone.
			$actions = array_values( array_diff( $actions, array( 'undo_check_in' ) ) );
		}
		if ( (float) $row['balance_due'] > 0 && ! in_array( (string) $row['booking_status'], array( 'cancelled', 'declined', 'no_show' ), true ) ) {
			$actions[] = 'record_payment';
		}
		// The room can still be changed (the booking screen's rule), for the row's Edit button (R1-T8).
		if ( in_array( (string) $row['status'], BookingLineService::EDITABLE, true ) ) {
			$actions[] = 'line_edit';
		}
		return array(
			'id'             => (int) $row['id'],
			'booking_id'     => (int) $row['booking_id'],
			'reference'      => (string) $row['reference'],
			'guest'          => array(
				'id'    => (int) $row['guest_id'],
				'name'  => (string) $row['guest_name'],
				'phone' => (string) $row['guest_phone'],
			),
			'room_type'      => ContentText::text( (string) $row['room_type'], ContentText::TYPE_NAME ),
			'rate_plan'      => ContentText::text( (string) $row['rate_plan_name'], ContentText::PLAN_NAME ),
			'floor'          => ContentText::text( (string) $row['floor_name'], ContentText::FLOOR ),
			'room'           => (string) $row['room_number'],
			'start'          => Dates::to_iso( Dates::from_gmt( (string) $row['start_at_gmt'] ) ),
			'end'            => Dates::to_iso( Dates::from_gmt( (string) $row['end_at_gmt'] ) ),
			'units'          => (int) $row['units'],
			'adults'         => (int) $row['adults'],
			'children'       => (int) $row['children'],
			'total'          => Money::round( (float) $row['total'] ),
			'status'         => (string) $row['status'],
			'booking_status' => (string) $row['booking_status'],
			'payment_status' => (string) $row['payment_status'],
			'balance_due'    => Money::round( (float) $row['balance_due'] ),
			'on_hold'        => (bool) $row['on_hold'],
			'overdue'        => (bool) $row['is_overdue'],
			'source'         => (string) $row['source'],
			// Who took it at the desk, and how it was last paid (R1-T7).
			'created_by'     => (string) ( $row['created_by_name'] ?? '' ),
			'payment_method' => ( $row['payment_method'] ?? '' ) ? \RadiusTheme\RadiusHotelBooking\Settings\PaymentSettings::method_label( (string) $row['payment_method'], true ) : '',
			// The invoice's print view, for the row's Invoice button (R1-T8).
			'invoice_url'    => ! empty( $row['has_invoice'] ) ? \RadiusTheme\RadiusHotelBooking\Documents\DocumentService::url( 'invoice', (int) $row['booking_id'] ) : '',
			'created_at'     => Dates::to_iso( Dates::from_gmt( (string) $row['created_at_gmt'] ) ),
			'actions'        => $actions,
		);
	}
}
