<?php
/**
 * Creating bookings (M02).
 *
 * @package RadiusTheme\RadiusHotelBooking\Services\Booking
 */

namespace RadiusTheme\RadiusHotelBooking\Services\Booking;

use DateTimeImmutable;
use RadiusTheme\RadiusHotelBooking\Access\Access;
use RadiusTheme\RadiusHotelBooking\Core\Database\Transaction;
use RadiusTheme\RadiusHotelBooking\Exceptions\DomainException;
use RadiusTheme\RadiusHotelBooking\Models\Booking;
use RadiusTheme\RadiusHotelBooking\Models\Guest;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRoomRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\HoldRepository;
use RadiusTheme\RadiusHotelBooking\Services\Availability\AvailabilityService;
use RadiusTheme\RadiusHotelBooking\Services\Payments\InvoiceService;
use RadiusTheme\RadiusHotelBooking\Services\Payments\PaymentDeadline;
use RadiusTheme\RadiusHotelBooking\Services\Payments\PaymentService;
use RadiusTheme\RadiusHotelBooking\Settings\PaymentSettings;
use RadiusTheme\RadiusHotelBooking\Services\Availability\HoldService;
use RadiusTheme\RadiusHotelBooking\Services\Guests\GuestService;
use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\GuestLanguage;
use RadiusTheme\RadiusHotelBooking\Support\Money;
use RadiusTheme\RadiusHotelBooking\Support\Sequence;

defined( 'ABSPATH' ) || exit;

/**
 * `create()` writes a booking and its lines on the locked path
 * (booking-engine §7.1): inside one transaction it locks the rooms and
 * re-checks every line (`BookingWriter::lockAndCheck()`), refuses a price
 * that moved unless accepted, then resolves the guest, writes the booking
 * (reference from Settings → Booking rules, `RT-{year}-{000001}` by default), the lines (snapshots and the frozen
 * price), consumes the holds and logs `bookings.create`. Any failure rolls
 * everything back: a multi-room booking never half-succeeds. The
 * `rtbp_booking_created` action fires after the commit.
 *
 * Nothing is read inside the transaction before the lock: on hosts where
 * READ COMMITTED is unavailable the guarantee rests on that (§7.1).
 */
class BookingService {

	/**
	 * Most lines one booking can take before the settings existed; the limit
	 * now comes from `maxRooms()` (Settings → Booking).
	 *
	 * @deprecated Use BookingService::maxRooms().
	 */
	public const MAX_LINES = 10;

	/**
	 * Version of the import mode (`create( …, 'import' )`, M18) add-ons check
	 * before using it: 1 = status, check-in, paid amount, price override;
	 * 2 = also `paid_at`; 3 = also `reference` (keep an order ID, R1-T16).
	 */
	public const IMPORT_MODE = 3;

	/**
	 * The locked write path.
	 *
	 * @var BookingWriter
	 */
	private BookingWriter $writer;

	/**
	 * Guests.
	 *
	 * @var GuestService
	 */
	private GuestService $guests;

	/**
	 * Holds.
	 *
	 * @var HoldService
	 */
	private HoldService $holds;

	/**
	 * Bookings.
	 *
	 * @var BookingRepository
	 */
	private BookingRepository $bookings;

	/**
	 * Booking lines.
	 *
	 * @var BookingRoomRepository
	 */
	private BookingRoomRepository $lines;

	/**
	 * Constructor.
	 *
	 * @param BookingWriter|null         $writer   The locked write path.
	 * @param GuestService|null          $guests   Guests.
	 * @param HoldService|null           $holds    Holds.
	 * @param BookingRepository|null     $bookings Bookings.
	 * @param BookingRoomRepository|null $lines    Booking lines.
	 */
	public function __construct( ?BookingWriter $writer = null, ?GuestService $guests = null, ?HoldService $holds = null, ?BookingRepository $bookings = null, ?BookingRoomRepository $lines = null ) {
		$this->writer   = $writer ?? new BookingWriter();
		$this->guests   = $guests ?? new GuestService();
		$this->holds    = $holds ?? new HoldService();
		$this->bookings = $bookings ?? new BookingRepository();
		$this->lines    = $lines ?? new BookingRoomRepository();
	}

	/**
	 * Create a booking.
	 *
	 * @param array                  $input  `{ hold_token?, lines: [ { room_id, rate_plan_id, arrival, units?,
	 *                                       checkin_time?, adults, children?, room_type_id?, expected_total? } ],
	 *                                       guest_id | guest: { first_name, last_name, phone, email?, id_type?,
	 *                                       id_number? }, payment_state (unpaid|paid), payment_method?, payment_reference?,
	 *                                       note?, accept_new_price? }`. With `$source = import` (M18, staff
	 *                                       only) also `status` (pending|confirmed|checked_in, default
	 *                                       confirmed), `checked_in_at` (site time), `paid_amount`, `paid_at`
	 *                                       (site time), and per line `price_override` — see importFields().
	 * @param array                  $actor  `{ audience (staff|public), user_id?, session_key? }`.
	 * @param string                 $source `desk` (default), `web`, `import`.
	 * @param DateTimeImmutable|null $now    Now (checks).
	 * @return Booking
	 * @throws DomainException 409 `room_unavailable` / `price_changed` / `guest_banned` / engine rules, 422 input.
	 */
	public function create( array $input, array $actor, string $source = 'desk', ?DateTimeImmutable $now = null ): Booking {
		$now      = $now ?? Dates::now();
		$source   = in_array( $source, Booking::SOURCES, true ) ? $source : 'desk';
		$audience = AvailabilityService::PUBLIC === ( $actor['audience'] ?? '' ) ? AvailabilityService::PUBLIC : AvailabilityService::STAFF;
		$data     = $this->validate( $input, $audience );
		$token    = $data['hold_token'];
		// An existing booking brought over from the old system (M18): the same lock and
		// overlap check, but its own status and price, no payment deadline, no e-mails.
		$importing = 'import' === $source && AvailabilityService::STAFF === $audience;
		$import    = $importing ? self::importFields( $input, $data ) : null;

		// Outside the transaction: fast answers before any lock is taken.
		$this->holds->assertUsable( $token, $actor );
		// The web books exactly what it holds (M04 critical review): a visitor
		// cannot post another room, or one with no hold at all.
		$held = array();
		if ( AvailabilityService::PUBLIC === $audience ) {
			$held = '' !== $token ? $this->holds->live( $token, $actor, $now ) : array();
			if ( ! $held ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
				throw new DomainException( 'hold_expired', __( 'The room is no longer held. Check that it is still free and choose it again.', 'radius-hotel-booking' ), 410 );
			}
		}
		// "Paid now" marks money as taken: M13's `payments.record` (legacy mark-as-paid).
		$paid_now = null;
		if ( 'paid' === $data['payment_state'] || ( $import && $import['paid_amount'] > 0 ) ) {
			self::requireKey( 'payments.record' );
			// A real ledger row (ADR-010), checked before any lock; the amount is the total, known after the quote.
			$paid_now = ( new PaymentService() )->validate(
				array(
					'type'        => 'payment',
					'amount'      => 1,
					'method'      => $data['payment_method'],
					'reference'   => $data['payment_reference'],
					// Add-on fields of *Paid now* (`rtbp_payment_extra`; Pro: the receipt photo).
					'extra'       => $data['payment_extra'],
					// An import keeps the day the old desk took the money: reports bucket on it.
					'received_at' => $import ? $import['paid_at'] : '',
				),
				$now,
				// An old payment brought over keeps what it had, even without a now-required reference.
				! $import
			);
		}
		// Staff need the key to add a guest; a web booking brings its own guest (M04, public rules).
		if ( ! $data['guest_id'] && AvailabilityService::STAFF === $audience ) {
			self::requireKey( 'guests.create' );
		}
		if ( $data['guest_id'] ) {
			$this->refuseBanned( $this->guests->get( $data['guest_id'] ) );
		}

		$result = Transaction::run(
			function () use ( $data, $token, $audience, $source, $now, $paid_now, $held, $importing, $import ) {
				// 1–3. Lock the rooms, re-check, re-quote. Nothing is read before this.
				$checked = $this->writer->lockAndCheck(
					$data['requests'],
					$token,
					array(
						'audience'         => $audience,
						'accept_new_price' => $data['accept_new_price'],
						'now'              => $now,
						'importing'        => $importing,
					)
				);

				if ( AvailabilityService::PUBLIC === $audience ) {
					self::assertHeld( $checked, $held );
				}

				// The guest after the lock (a new one is created in this transaction).
				$guest = $data['guest_id'] ? $this->guests->get( $data['guest_id'] ) : $this->newGuest( $data['guest'], AvailabilityService::PUBLIC === $audience );
				$this->refuseBanned( $guest );

				// 4. Write.
				$status   = $import ? $import['status'] : BookingWriter::initialStatus( $source );
				$total    = Money::sum( array_map( static fn( $item ) => (float) $item['quote']['total'], $checked ) );
				$paid     = null !== $paid_now;
				// An import records what the old system had received, up to the total.
				$paid_amount = ! $paid ? 0.0 : ( $import && $import['paid_amount'] > 0 ? min( $total, $import['paid_amount'] ) : $total );
				$year     = $now->setTimezone( Dates::timezone() )->format( 'Y' );
				$user_id  = get_current_user_id();
				$booking  = $this->bookings->create(
					array(
						'reference'        => $import && '' !== $import['reference'] ? self::keptReference( $import['reference'] ) : self::newReference( $year ),
						'guest_id'         => (int) $guest->id,
						'source'           => $source,
						'status'           => $status,
						// Unpaid until the ledger says otherwise (*Paid now* writes its row below).
						'payment_status'   => 'unpaid',
						'subtotal'         => $total,
						'total'            => $total,
						'paid_total'       => 0,
						'balance_due'      => $total,
						'currency'         => (string) rtbp_setting( 'general', 'currencyCode', 'USD' ),
						'adults'           => array_sum( array_column( $data['requests'], 'adults' ) ),
						'children'         => array_sum( array_column( $data['requests'], 'children' ) ),
						'special_requests' => $data['note'],
						'public_token'     => bin2hex( random_bytes( 16 ) ),
						// A web booking keeps the guest's language for its e-mails and documents.
						'locale'           => 'web' === $source ? GuestLanguage::forNewBooking() : '',
						'created_by'       => 'web' === $source || ! $user_id ? null : $user_id,
						'created_at_gmt'   => Dates::to_gmt_db( $now ),
					)
				);
				if ( ! $booking->id ) {
					throw new \RuntimeException( 'The booking could not be saved.' );
				}

				$logged_lines = array();
				foreach ( $checked as $index => $item ) {
					$request = $data['requests'][ $index ];
					$line    = $this->lines->create(
						array_merge(
							BookingWriter::lineFields( $item, $request ),
							array(
								'booking_id' => (int) $booking->id,
								'status'     => $status,
							),
							// An imported stay already under way: in the house since the old system's check-in.
							$import && 'checked_in' === $status ? array( 'checked_in_at' => $import['checked_in_at'] ) : array()
						)
					);
					if ( ! $line->id ) {
						// A failed insert must not commit a booking without its room (the room would stay sellable).
						throw new \RuntimeException( 'A booking line could not be saved.' );
					}
					$logged_lines[] = sprintf( '%s · %s · %s', $item['room']['number'], $item['plan']->name, $line->start_at );
				}

				// The payment deadline (5.4, D6), from the booking's first stay. Not for an import:
				// the old system's arrangement stands, and an automatic release must not cancel it.
				$due = $import ? array() : PaymentDeadline::fields( $booking, $this->lines->forBooking( (int) $booking->id ) );
				if ( $due ) {
					$this->bookings->update( (int) $booking->id, $due );
					foreach ( $due as $key => $value ) {
						$booking->{$key} = $value;
					}
				}

				// The holds were for this booking.
				if ( '' !== $token ) {
					( new HoldRepository() )->delete( $token );
				}

				// 5. Log, inside the transaction.
				rtbp_activity(
					'bookings.create',
					array(
						'type'  => 'booking',
						'id'    => (int) $booking->id,
						'label' => (string) $booking->reference,
					),
					array(
						'after'       => array(
							'reference'      => (string) $booking->reference,
							'guest'          => $guest->fullName(),
							'lines'          => implode( '; ', $logged_lines ),
							'total'          => $total,
							'payment_status' => PaymentService::statusFor( $paid_amount, $total, false ),
							'status'         => $status,
							'source'         => $source,
						),
						'description' => sprintf(
							/* translators: 1: booking reference, 2: guest name, 3: number of rooms. */
							_n( 'Created booking %1$s for %2$s (%3$d room)', 'Created booking %1$s for %2$s (%3$d rooms)', count( $checked ), 'radius-hotel-booking' ),
							$booking->reference,
							$guest->fullName(),
							count( $checked )
						),
					)
				);

				// The invoice, numbered in this transaction: a rolled-back booking gives its number back (5.8).
				( new InvoiceService() )->issue( $booking, $now );

				// *Paid now* (2.11): the payment, as the desk records any other (M05), logged after the creation.
				$paid_row = null;
				if ( $paid && $total > 0 ) {
					$paid_row = ( new PaymentService() )->insert( $booking, array_merge( $paid_now, array( 'amount' => $paid_amount ) ) );
				}
				return array( (int) $booking->id, $paid_row );
			}
		);

		list( $id, $paid_row ) = $result;
		$booking               = $this->get( $id );

		// After the outermost commit: an import (M18) may wrap many bookings in one transaction.
		Transaction::afterCommit(
			static function () use ( $booking, $source ) {
				/**
				 * A booking was created (after the commit): e-mails, notifications.
				 *
				 * @param Booking $booking The booking.
				 * @param string  $source  desk|web|import.
				 */
				do_action( 'rtbp_booking_created', $booking, $source );
			}
		);
		// *Paid now*'s payment after the booking itself: the guest hears "booking received", then "payment received".
		// An import tells nobody (the guest booked and paid long ago).
		if ( $paid_row && ! $importing ) {
			( new PaymentService() )->announce( $id, $paid_row );
		}

		return $booking;
	}

	/**
	 * One booking, or 404.
	 *
	 * @param int $id Id.
	 * @return Booking
	 * @throws DomainException 404.
	 */
	public function get( int $id ): Booking {
		$booking = $id > 0 ? $this->bookings->find( $id ) : null;
		if ( ! $booking instanceof Booking ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::notFound( __( 'This booking does not exist.', 'radius-hotel-booking' ) );
		}
		return $booking;
	}

	/**
	 * A booking's lines.
	 *
	 * @param int $booking_id Booking id.
	 * @return \RadiusTheme\RadiusHotelBooking\Models\BookingRoom[]
	 */
	public function lines( int $booking_id ): array {
		return $this->lines->forBooking( $booking_id );
	}

	// phpcs:disable Squiz.Commenting.FunctionCommentThrowTag.WrongNumber -- `throw $e` and the static factory are DomainException too; the sniff cannot tell.
	/**
	 * The guest of a "new guest" booking. A phone or e-mail already on file
	 * under **another name** is refused (409 `guest_exists` with the match),
	 * so the desk picks that guest or corrects the details — never a silent
	 * booking under someone else. Under the same name, that guest is used and
	 * their empty details are filled in only with `guests.edit`.
	 *
	 * A **web** booking (M04) never learns who is on file: a phone or e-mail
	 * already known is matched silently to that guest (their details are not
	 * changed), and a ban is then refused by the caller.
	 *
	 * @param array $input  New guest fields.
	 * @param bool  $public A web booking.
	 * @return Guest
	 * @throws DomainException 409 `guest_exists` (desk, another name on file), 422 fields.
	 * @throws DomainException 409 `guest_details_mismatch` (web booking), with field errors.
	 */
	private function newGuest( array $input, bool $public = false ): Guest { // phpcs:enable Squiz.Commenting.FunctionCommentThrowTag.WrongNumber
		try {
			return $this->guests->create( $input );
		} catch ( DomainException $e ) {
			$match = $e->getContext()['guests'][0] ?? null;
			if ( 'guest_exists' !== $e->getErrorCode() || ! $match ) {
				throw $e;
			}
			if ( $public ) {
				// The web never books under a guest it was not matched to (M04
				// critical review): that would show their details to the visitor.
				// Say what to change, never whose details these are.
				$kind = (string) ( $match['match'] ?? '' );
				// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- fixed translated messages, sent as JSON; React escapes them.
				throw PublicBookingService::mismatch( 'name', in_array( $kind, array( 'phone', 'email' ), true ) ? array( $kind ) : array() );
			}
			$existing = $this->guests->get( (int) $match['id'] );
			$typed    = trim( (string) ( $input['first_name'] ?? '' ) . ' ' . (string) ( $input['last_name'] ?? '' ) );
			if ( self::nameKey( $typed ) !== self::nameKey( $existing->fullName() ) ) {
				// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
				throw DomainException::conflict(
					'guest_exists',
					sprintf(
						/* translators: 1: 'phone' or 'e-mail', 2: guest name, 3: guest reference. */
						__( 'This %1$s is already on file for %2$s (%3$s). Use that guest, or correct the details.', 'radius-hotel-booking' ),
						'email' === ( $match['match'] ?? '' ) ? __( 'e-mail', 'radius-hotel-booking' ) : __( 'phone', 'radius-hotel-booking' ),
						$existing->fullName(),
						$existing->reference
					),
					$e->getContext()
				);
				// phpcs:enable WordPress.Security.EscapeOutput.ExceptionNotEscaped
			}
			return Access::can( 'guests.edit' ) ? $this->guests->findOrCreate( $input ) : $existing;
		}
	}

	/**
	 * Each web line must be one of the visitor's live holds: the same room
	 * and the same window, each hold used once.
	 *
	 * @param array[] $checked `lockAndCheck()` items.
	 * @param array[] $held    The token's live hold rows.
	 * @return void
	 * @throws DomainException 409 `hold_mismatch`.
	 */
	private static function assertHeld( array $checked, array $held ): void {
		foreach ( $checked as $index => $item ) {
			$start = Dates::to_gmt_db( $item['window']->startGmt() );
			$end   = Dates::to_gmt_db( $item['window']->endGmt() );
			$found = null;
			foreach ( $held as $key => $row ) {
				if ( (int) $row['room_id'] === (int) $item['room']['id'] && (string) $row['start_at_gmt'] === $start && (string) $row['end_at_gmt'] === $end ) {
					$found = $key;
					break;
				}
			}
			if ( null === $found ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
				throw DomainException::conflict( 'hold_mismatch', __( 'This booking does not match the rooms held for you. Choose the rooms again.', 'radius-hotel-booking' ), array( 'index' => $index ) );
			}
			unset( $held[ $found ] );
		}
	}

	/**
	 * A name for comparing: lower case, no accents, single spaces.
	 *
	 * @param string $name Name.
	 * @return string
	 */
	public static function nameKey( string $name ): string {
		return (string) preg_replace( '/\s+/', ' ', trim( mb_strtolower( remove_accents( $name ) ) ) );
	}

	/**
	 * Refuse unless the current user holds a key (services re-check what the
	 * controller asked for; a PIN-level key passes with the request's grant).
	 *
	 * @param string $key Access key.
	 * @return void
	 * @throws DomainException 403 `access_locked`.
	 */
	private static function requireKey( string $key ): void {
		if ( class_exists( Access::class ) && ! Access::can( $key ) ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw new DomainException( 'access_locked', __( 'You do not have permission to do this.', 'radius-hotel-booking' ), 403, array(), array( 'key' => $key ) );
		}
	}

	/**
	 * Refuse a banned guest (9.11).
	 *
	 * @param Guest $guest Guest.
	 * @return void
	 * @throws DomainException 409 `guest_banned`.
	 */
	private function refuseBanned( Guest $guest ): void {
		if ( Guest::BANNED === (string) $guest->standing ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::conflict( 'guest_banned', __( 'This guest is banned. A booking cannot be made for them.', 'radius-hotel-booking' ), array( 'guest_id' => (int) $guest->id ) );
		}
	}

	/**
	 * One room request from the input, for `BookingWriter::lockAndCheck()`
	 * (creation, and a line added or edited on the booking, 3.11–3.12).
	 *
	 * @param array  $line   `{ room_id, rate_plan_id, arrival, units?, checkin_time?, adults, children?,
	 *                       room_type_id?, expected_total? }`.
	 * @param string $prefix Error key prefix (`lines.0.`, or '' for a single line).
	 * @param array  $errors Field errors, added to.
	 * @return array The request.
	 */
	public static function lineRequest( array $line, string $prefix, array &$errors ): array {
		$arrival = sanitize_text_field( (string) ( $line['arrival'] ?? '' ) );
		$adults  = (int) ( $line['adults'] ?? 1 );
		$kids    = (int) ( $line['children'] ?? 0 );
		if ( ! Dates::is_date( $arrival ) ) {
			$errors[ $prefix . 'arrival' ] = __( 'Choose the arrival date.', 'radius-hotel-booking' );
		}
		if ( (int) ( $line['room_id'] ?? 0 ) <= 0 ) {
			$errors[ $prefix . 'room_id' ] = __( 'Choose a room.', 'radius-hotel-booking' );
		}
		if ( (int) ( $line['rate_plan_id'] ?? 0 ) <= 0 ) {
			$errors[ $prefix . 'rate_plan_id' ] = __( 'Choose a rate.', 'radius-hotel-booking' );
		}
		if ( $adults < 1 || $adults > 50 || $kids < 0 || $kids > 50 ) {
			$errors[ $prefix . 'adults' ] = __( 'Enter the number of guests.', 'radius-hotel-booking' );
		}
		$request = array(
			'room_id'      => (int) ( $line['room_id'] ?? 0 ),
			'room_type_id' => (int) ( $line['room_type_id'] ?? 0 ),
			'rate_plan_id' => (int) ( $line['rate_plan_id'] ?? 0 ),
			'arrival'      => $arrival,
			'units'        => max( 1, (int) ( $line['units'] ?? 1 ) ),
			'checkin_time' => sanitize_text_field( (string) ( $line['checkin_time'] ?? '' ) ),
			'adults'       => $adults,
			'children'     => $kids,
		);
		if ( isset( $line['expected_total'] ) && is_numeric( $line['expected_total'] ) ) {
			$request['expected_total'] = (float) $line['expected_total'];
		}
		return $request;
	}

	/**
	 * The import-only fields (M18): the line status (`pending`, `confirmed` or
	 * `checked_in`; `confirmed` by default), when a stay under way was checked
	 * in (site time, default now), the amount already paid (`paid_amount`,
	 * recorded with `payment_method` / `payment_reference`, received at
	 * `paid_at`, site time, default now), each line's
	 * `price_override` — the legacy price, frozen as is — and the `reference`
	 * to keep (an order ID that is free; a new one is given otherwise). Adds the
	 * overrides to the requests.
	 *
	 * @param array $input Input.
	 * @param array $data  Validated data (its `requests` gain `price_override`).
	 * @return array `{ status, checked_in_at, paid_amount, paid_at, reference }`.
	 * @throws DomainException 422.
	 */
	private static function importFields( array $input, array &$data ): array {
		$errors = array();
		$status = sanitize_key( (string) ( $input['status'] ?? BookingWriter::CONFIRMED ) );
		if ( ! in_array( $status, array( BookingWriter::PENDING, BookingWriter::CONFIRMED, 'checked_in' ), true ) ) {
			$errors['status'] = __( 'Choose from the list.', 'radius-hotel-booking' );
		}
		$checked_in = trim( (string) ( $input['checked_in_at'] ?? '' ) );
		if ( '' !== $checked_in && ! preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/', $checked_in ) ) {
			$errors['checked_in_at'] = __( 'Enter a valid date and time.', 'radius-hotel-booking' );
		}
		$paid_at = trim( (string) ( $input['paid_at'] ?? '' ) );
		if ( '' !== $paid_at && ! preg_match( '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/', $paid_at ) ) {
			$errors['paid_at'] = __( 'Enter a valid date and time.', 'radius-hotel-booking' );
		}
		$reference = trim( (string) ( $input['reference'] ?? '' ) );
		if ( '' !== $reference && ! preg_match( '/^[A-Za-z0-9][A-Za-z0-9_-]{0,39}$/', $reference ) ) {
			$errors['reference'] = __( 'Enter a valid order ID.', 'radius-hotel-booking' );
		}
		$paid = $input['paid_amount'] ?? 0;
		if ( ! is_numeric( $paid ) || (float) $paid < 0 ) {
			$errors['paid_amount'] = __( 'Enter an amount of 0 or more.', 'radius-hotel-booking' );
		}
		foreach ( array_values( (array) ( $input['lines'] ?? array() ) ) as $index => $line ) {
			if ( ! isset( $line['price_override'] ) || '' === $line['price_override'] ) {
				continue;
			}
			if ( ! is_numeric( $line['price_override'] ) || (float) $line['price_override'] < 0 ) {
				$errors[ "lines.$index.price_override" ] = __( 'Enter an amount of 0 or more.', 'radius-hotel-booking' );
				continue;
			}
			$data['requests'][ $index ]['price_override'] = (float) $line['price_override'];
		}
		if ( $errors ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( $errors );
		}
		return array(
			'status'        => $status,
			'checked_in_at' => '' !== $checked_in ? substr( $checked_in . ':00', 0, 19 ) : Dates::to_db( Dates::now() ),
			'paid_amount'   => (float) Money::round( (float) $paid ),
			// PaymentService::validate() reads `Y-m-d H:i`; empty means now.
			'paid_at'       => substr( $paid_at, 0, 16 ),
			'reference'     => $reference,
		);
	}

	/**
	 * An imported booking's own order ID: kept when free (the year's counter
	 * moves past an `RT-YYYY-n` number so new bookings never take it), else a
	 * new one. Runs inside the booking transaction.
	 *
	 * @param string $reference Order ID.
	 * @return string
	 */
	private static function keptReference( string $reference ): string {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- uniqueness check inside the write transaction.
		$taken = (bool) $wpdb->get_var( $wpdb->prepare( 'SELECT 1 FROM %i WHERE reference = %s LIMIT 1', rtbp_table( 'bookings' ), $reference ) );
		if ( preg_match( '/^RT-(\d{4})-(\d+)$/', $reference, $m ) ) {
			Sequence::atLeast( 'booking_' . $m[1], (int) $m[2] );
		}
		if ( ! $taken ) {
			return $reference;
		}
		return self::newReference( Dates::now()->setTimezone( Dates::timezone() )->format( 'Y' ) );
	}

	/**
	 * A new booking reference in the Settings → Booking rules format:
	 * prefix, year (`2026`, `26` or none), `-`, the number padded to the
	 * minimum digits — RT-2026-000016 by default, RT26-017 when shortened.
	 * With a year the number restarts each year; without one it never does.
	 * A reference already taken (an older format can produce the same text)
	 * is skipped. Runs inside the booking transaction.
	 *
	 * @param string $year The site's current year, `Y`.
	 * @return string
	 */
	private static function newReference( string $year ): string {
		global $wpdb;
		$format = self::referenceFormat( $year );

		for ( $tries = 0; $tries < 20; $tries++ ) {
			$reference = Sequence::format( $format['start'], Sequence::next( $format['counter'] ), $format['digits'] );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- uniqueness check inside the write transaction.
			if ( ! $wpdb->get_var( $wpdb->prepare( 'SELECT 1 FROM %i WHERE reference = %s LIMIT 1', rtbp_table( 'bookings' ), $reference ) ) ) {
				return $reference;
			}
		}
		return $reference;
	}

	/**
	 * The Settings → Booking rules reference format for a year: the text
	 * before the number, the minimum digits, and the counter that numbers it
	 * (per year as before, `booking_2026`, or one running `booking`). Shared
	 * by new bookings and the renumbering of old ones (ReferenceRenumber).
	 *
	 * @param string $year Year, `Y`.
	 * @return array `{ start, digits, counter }`.
	 */
	public static function referenceFormat( string $year ): array {
		$mode   = (string) rtbp_setting( 'booking', 'referenceYear', 'full' );
		$prefix = (string) rtbp_setting( 'booking', 'referencePrefix', 'RT-' );
		$shown  = 'short' === $mode ? substr( $year, -2 ) : $year;
		return array(
			'start'   => 'none' === $mode ? $prefix : $prefix . $shown . '-',
			'digits'  => max( 1, min( 8, (int) rtbp_setting( 'booking', 'referenceDigits', 6 ) ) ),
			'counter' => 'none' === $mode ? 'booking' : 'booking_' . $year,
		);
	}

	/**
	 * Most rooms one booking may take (Settings → Booking): at the front desk,
	 * or on the website (which is also the rooms one visitor may hold at once).
	 *
	 * @param string $audience staff|public.
	 * @return int
	 */
	public static function maxRooms( string $audience ): int {
		return AvailabilityService::PUBLIC === $audience
			? max( 1, (int) rtbp_setting( 'booking', 'maxRoomsWeb', 10 ) )
			: max( 1, (int) rtbp_setting( 'booking', 'maxRoomsDesk', 50 ) );
	}

	/**
	 * Validate the input (the engine checks the rooms, windows and prices).
	 *
	 * @param array  $input    Input.
	 * @param string $audience staff|public (the most rooms differ).
	 * @return array `{ requests, guest_id, guest, payment_state, note, hold_token, accept_new_price }`.
	 * @throws DomainException 422.
	 */
	private function validate( array $input, string $audience ): array {
		$errors = array();
		$lines  = isset( $input['lines'] ) && is_array( $input['lines'] ) ? array_values( $input['lines'] ) : array();
		$most   = self::maxRooms( $audience );
		if ( ! $lines ) {
			$errors['lines'] = __( 'Add at least one room.', 'radius-hotel-booking' );
		} elseif ( count( $lines ) > $most ) {
			/* translators: %d: most rooms per booking. */
			$errors['lines'] = sprintf( __( 'A booking can take at most %d rooms.', 'radius-hotel-booking' ), $most );
		}

		$requests = array();
		foreach ( $lines as $index => $line ) {
			$requests[] = self::lineRequest( is_array( $line ) ? $line : array(), "lines.$index.", $errors );
		}

		$guest_id = (int) ( $input['guest_id'] ?? 0 );
		$guest    = isset( $input['guest'] ) && is_array( $input['guest'] ) ? $input['guest'] : array();
		if ( ! $guest_id && ! $guest ) {
			$errors['guest'] = __( 'Choose the guest or add a new one.', 'radius-hotel-booking' );
		}

		$payment = sanitize_key( (string) ( $input['payment_state'] ?? 'unpaid' ) );
		if ( ! in_array( $payment, Booking::PAYMENT_STATES, true ) ) {
			$errors['payment_state'] = __( 'Choose from the list.', 'radius-hotel-booking' );
		}
		$note = sanitize_textarea_field( (string) ( $input['note'] ?? '' ) );
		if ( mb_strlen( $note ) > 2000 ) {
			$errors['note'] = __( 'This is too long.', 'radius-hotel-booking' );
		}
		$token = sanitize_text_field( (string) ( $input['hold_token'] ?? '' ) );
		// *Paid now*: how it was paid (default: the first method offered) and its reference.
		$method = sanitize_key( (string) ( $input['payment_method'] ?? '' ) );
		if ( '' === $method ) {
			$method = (string) ( PaymentSettings::enabled_methods()[0]['key'] ?? '' );
		}

		if ( $errors ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( $errors );
		}
		return array(
			'requests'         => $requests,
			'guest_id'         => $guest_id,
			'guest'            => $guest,
			'payment_state'    => $payment,
			'payment_method'   => $method,
			'payment_reference' => sanitize_text_field( (string) ( $input['payment_reference'] ?? '' ) ),
			// Checked by the add-on that reads it (`rtbp_payment_extra`).
			'payment_extra'     => is_array( $input['payment_extra'] ?? null ) ? $input['payment_extra'] : array(),
			'note'             => $note,
			'hold_token'       => $token,
			'accept_new_price' => ! empty( $input['accept_new_price'] ) && 'false' !== $input['accept_new_price'],
		);
	}
}
