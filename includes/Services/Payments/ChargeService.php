<?php
/**
 * Charges on a booking besides its rooms (M21).
 *
 * @package RadiusTheme\RadiusHotelBooking\Services\Payments
 */

namespace RadiusTheme\RadiusHotelBooking\Services\Payments;

use DateTimeImmutable;
use RadiusTheme\RadiusHotelBooking\Core\Database\Transaction;
use RadiusTheme\RadiusHotelBooking\Exceptions\DomainException;
use RadiusTheme\RadiusHotelBooking\Models\Booking;
use RadiusTheme\RadiusHotelBooking\Models\BookingCharge;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingChargeRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRoomRepository;
use RadiusTheme\RadiusHotelBooking\Services\Booking\BookingTotals;
use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\Money;

defined( 'ABSPATH' ) || exit;

/**
 * For add-ons: put something the guest had on the booking's bill (a meal, a
 * service), change its amount or take it off. The booking's total, balance
 * and payment status follow in the same transaction, under the booking's
 * lock; the invoice is revised after the commit (`rtbp_booking_changed`).
 *
 * Nothing in the free plugin or its API calls this. **The caller checks the
 * access key**: a charge may also follow an order that changed by itself,
 * with nobody signed in.
 */
class ChargeService {

	/**
	 * Bookings.
	 *
	 * @var BookingRepository
	 */
	private BookingRepository $bookings;

	/**
	 * Charges.
	 *
	 * @var BookingChargeRepository
	 */
	private BookingChargeRepository $charges;

	/**
	 * Constructor.
	 *
	 * @param BookingRepository|null       $bookings Bookings.
	 * @param BookingChargeRepository|null $charges  Charges.
	 */
	public function __construct( ?BookingRepository $bookings = null, ?BookingChargeRepository $charges = null ) {
		$this->bookings = $bookings ?? new BookingRepository();
		$this->charges  = $charges ?? new BookingChargeRepository();
	}

	/**
	 * What a source is called on the bill and in reports.
	 *
	 * @param string $source Source key.
	 * @return string
	 */
	public static function label( string $source ): string {
		/**
		 * Filters the kinds of charges, as named on the booking, the invoice and in reports.
		 *
		 * @param array<string, string> $sources Source key => label.
		 */
		$sources = (array) apply_filters( 'rtbp_charge_sources', array() );
		return isset( $sources[ $source ] ) && is_string( $sources[ $source ] ) ? $sources[ $source ] : __( 'Other charges', 'radius-hotel-booking' );
	}

	/**
	 * A booking's charges added up per source, for its money summary.
	 *
	 * @param BookingCharge[] $charges Charges.
	 * @return array[] `{ source, label, amount }`.
	 */
	public static function bySource( array $charges ): array {
		$sums = array();
		foreach ( $charges as $charge ) {
			$sums[ (string) $charge->source ][] = (float) $charge->amount;
		}
		$out = array();
		foreach ( $sums as $source => $amounts ) {
			$out[] = array(
				'source' => $source,
				'label'  => self::label( $source ),
				'amount' => Money::sum( $amounts ),
			);
		}
		return $out;
	}

	/**
	 * Charge something to a booking, or change what it costs. The same thing
	 * again with nothing new does nothing.
	 *
	 * @param int   $booking_id Booking.
	 * @param array $input      `{ source, source_id, number, details?, amount, charged_at: DateTimeImmutable }`.
	 * @return bool Whether something changed.
	 * @throws DomainException 404, 409 `booking_closed` / `charged_elsewhere`, 422 `amount`.
	 * @throws \InvalidArgumentException When the source or its id is missing.
	 */
	public function put( int $booking_id, array $input ): bool {
		$source    = substr( sanitize_key( (string) ( $input['source'] ?? '' ) ), 0, 20 );
		$source_id = absint( $input['source_id'] ?? 0 );
		$amount    = Money::round( (float) ( $input['amount'] ?? 0 ) );
		$at        = ( $input['charged_at'] ?? null ) instanceof DateTimeImmutable ? $input['charged_at'] : Dates::now();
		$fields    = array(
			'number'         => mb_substr( sanitize_text_field( (string) ( $input['number'] ?? '' ) ), 0, 50 ),
			'details'        => mb_substr( sanitize_textarea_field( (string) ( $input['details'] ?? '' ) ), 0, 5000 ),
			'amount'         => $amount,
			'charged_at_gmt' => Dates::to_gmt_db( $at ),
		);
		if ( '' === $source || ! $source_id ) {
			throw new \InvalidArgumentException( 'A charge needs a source and its id.' );
		}
		if ( $amount <= 0 ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( array( 'amount' => __( 'Enter an amount above zero.', 'radius-hotel-booking' ) ) );
		}

		return (bool) Transaction::run(
			function () use ( $booking_id, $source, $source_id, $fields ) {
				$booking = $this->locked( $booking_id );
				$charge  = $this->charges->forSource( $source, $source_id );
				if ( $charge && (int) $charge->booking_id !== $booking_id ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
					throw DomainException::conflict( 'charged_elsewhere', __( 'This is already charged to another booking.', 'radius-hotel-booking' ) );
				}
				if ( ! $charge && in_array( (string) $booking->status, array( 'cancelled', 'declined' ), true ) ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
					throw DomainException::conflict( 'booking_closed', __( 'This booking is closed: its price cannot change.', 'radius-hotel-booking' ) );
				}
				if ( $charge && Money::equals( (float) $charge->amount, $fields['amount'] ) && (string) $charge->number === $fields['number'] && (string) $charge->details === $fields['details'] ) {
					return false;
				}
				if ( $charge ) {
					if ( ! $this->charges->update( (int) $charge->id, $fields ) ) {
						throw new \RuntimeException( 'The charge could not be saved.' );
					}
				} else {
					$created = $this->charges->create(
						$fields + array(
							'booking_id' => $booking_id,
							'source'     => $source,
							'source_id'  => $source_id,
							'created_by' => get_current_user_id() ? get_current_user_id() : null,
						)
					);
					if ( ! $created->id ) {
						throw new \RuntimeException( 'The charge could not be saved.' );
					}
				}
				$this->settle( $booking, $source, $fields['number'], $charge ? (float) $charge->amount : 0.0, $fields['amount'] );
				return true;
			}
		);
	}

	/**
	 * Take a charge off its booking.
	 *
	 * @param string $source     Source.
	 * @param int    $source_id  Its id there.
	 * @param bool   $keep_money Refuse when the booking would then be paid more than it costs
	 *                           (a person takes it off). Without it the difference shows as
	 *                           *Refund owed* (the order was cancelled at its source).
	 * @return bool Whether there was one.
	 * @throws DomainException 409 `below_paid`.
	 */
	public function remove( string $source, int $source_id, bool $keep_money = false ): bool {
		$first = $this->charges->forSource( $source, $source_id );
		if ( ! $first ) {
			return false;
		}
		return (bool) Transaction::run(
			function () use ( $first, $source, $source_id, $keep_money ) {
				$booking = $this->locked( (int) $first->booking_id );
				$charge  = $this->charges->forSource( $source, $source_id );
				if ( ! $charge || (int) $charge->booking_id !== (int) $booking->id ) {
					return false;
				}
				$paid = (float) $booking->paid_total;
				if ( $keep_money && $paid > 0 && Money::round( (float) $booking->total - (float) $charge->amount ) < Money::round( $paid ) ) {
					// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
					throw DomainException::conflict(
						'below_paid',
						sprintf(
							/* translators: %s: amount already paid. */
							__( 'The guest already paid for this (%s paid on the booking). Record a refund first.', 'radius-hotel-booking' ),
							Money::format( $paid )
						)
					);
					// phpcs:enable WordPress.Security.EscapeOutput.ExceptionNotEscaped
				}
				if ( ! $this->charges->delete( (int) $charge->id ) ) {
					throw new \RuntimeException( 'The charge could not be removed.' );
				}
				$this->settle( $booking, $source, (string) $charge->number, (float) $charge->amount, 0.0 );
				return true;
			}
		);
	}

	/**
	 * Bring the booking's money in line with its charges, log it, and tell
	 * listeners after the commit. Inside the transaction, the booking locked.
	 *
	 * @param Booking $booking Booking (old values).
	 * @param string  $source  Source.
	 * @param string  $number  The thing's number.
	 * @param float   $before  Amount before (0 = new).
	 * @param float   $after   Amount now (0 = taken off).
	 * @return void
	 */
	private function settle( Booking $booking, string $source, string $number, float $before, float $after ): void {
		$id        = (int) $booking->id;
		$old_total = Money::round( (float) $booking->total );

		$booking->charges_total = Money::sum( array_map( static fn( $charge ) => (float) $charge->amount, $this->charges->forBooking( $id ) ) );

		$money = BookingTotals::changes( $booking, ( new BookingRoomRepository() )->forBooking( $id ) );
		$this->bookings->update( $id, array_merge( array( 'charges_total' => $booking->charges_total ), $money ) );

		$label = trim( self::label( $source ) . ' ' . ( '' !== $number ? '#' . $number : '' ) );
		$old   = array(
			'amount' => $before,
			'total'  => $old_total,
		);
		$new   = array(
			'amount' => $after,
			'total'  => Money::round( (float) ( $money['total'] ?? $booking->total ) ),
		);
		if ( $after <= 0 ) {
			/* translators: 1: what was charged, 2: amount, 3: booking reference. */
			$sentence = __( 'Took %1$s (%2$s) off the bill of %3$s', 'radius-hotel-booking' );
		} elseif ( $before > 0 ) {
			/* translators: 1: what was charged, 2: new amount, 3: booking reference. */
			$sentence = __( 'Changed %1$s to %2$s on the bill of %3$s', 'radius-hotel-booking' );
		} else {
			/* translators: 1: what is charged, 2: amount, 3: booking reference. */
			$sentence = __( 'Charged %1$s (%2$s) to %3$s', 'radius-hotel-booking' );
		}
		rtbp_activity(
			'payments.charge',
			array(
				'type'  => 'booking',
				'id'    => $id,
				'label' => (string) $booking->reference,
			),
			array(
				'before'      => $old,
				'after'       => $new,
				'description' => sprintf( $sentence, $label, Money::format( $after > 0 ? $after : $before ), $booking->reference ),
			)
		);

		Transaction::afterCommit(
			function () use ( $id, $old, $new ) {
				$booking = $this->bookings->find( $id );
				if ( $booking instanceof Booking ) {
					/** This action is documented in includes/Services/Booking/BookingLineService.php */
					do_action( 'rtbp_booking_changed', $booking, 'charge', 0, $old, $new );
				}
			}
		);
	}

	/**
	 * Lock a booking and read it.
	 *
	 * @param int $booking_id Booking.
	 * @return Booking
	 * @throws DomainException 404.
	 */
	private function locked( int $booking_id ): Booking {
		$booking = $booking_id > 0 ? $this->bookings->lockedFind( $booking_id ) : null;
		if ( ! $booking instanceof Booking ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::notFound( __( 'This booking does not exist.', 'radius-hotel-booking' ) );
		}
		return $booking;
	}
}
