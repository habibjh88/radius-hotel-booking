<?php
/**
 * Booking charge data access.
 *
 * @package RadiusTheme\RadiusHotelBooking\Repositories
 */

namespace RadiusTheme\RadiusHotelBooking\Repositories;

use RadiusTheme\RadiusHotelBooking\Abstracts\BaseRepository;
use RadiusTheme\RadiusHotelBooking\Models\BookingCharge;

defined( 'ABSPATH' ) || exit;

/**
 * Queries on `booking_charges`.
 */
class BookingChargeRepository extends BaseRepository {

	/**
	 * Model class.
	 *
	 * @var string
	 */
	protected string $model = BookingCharge::class;

	/**
	 * A booking's charges, oldest first.
	 *
	 * @param int $booking_id Booking id.
	 * @return BookingCharge[]
	 */
	public function forBooking( int $booking_id ): array {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- money, read fresh.
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i WHERE booking_id = %d ORDER BY charged_at_gmt ASC, id ASC', rtbp_table( 'booking_charges' ), $booking_id ), ARRAY_A );
		return array_map( static fn( $row ) => BookingCharge::hydrate( $row ), (array) $rows );
	}

	/**
	 * The charge of one thing, or null.
	 *
	 * @param string $source    Who charges it.
	 * @param int    $source_id Its id there.
	 * @return BookingCharge|null
	 */
	public function forSource( string $source, int $source_id ): ?BookingCharge {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- money, read fresh.
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE source = %s AND source_id = %d', rtbp_table( 'booking_charges' ), $source, $source_id ), ARRAY_A );
		return $row ? BookingCharge::hydrate( $row ) : null;
	}
}
