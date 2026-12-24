<?php
/**
 * The booking charges table (M21).
 *
 * @package RadiusTheme\RadiusHotelBooking\Databases\Table
 */

namespace RadiusTheme\RadiusHotelBooking\Databases\Table;

use RadiusTheme\RadiusHotelBooking\Abstracts\Migration;
use RadiusTheme\RadiusHotelBooking\Core\Database\Schema\Blueprint;
use RadiusTheme\RadiusHotelBooking\Core\Database\Schema\Schema;

defined( 'ABSPATH' ) || exit;

/**
 * `…radius_hotel_booking_booking_charges`: what a booking owes besides its
 * rooms. One row per thing charged, named by who charges it (`source`) and
 * its id there (`source_id`), so the same thing is never charged twice. The
 * booking keeps their sum in `charges_total`. Written only by `ChargeService`.
 */
class BookingChargesTable extends Migration {

	/**
	 * Create or upgrade the table (dbDelta: safe to run again).
	 *
	 * @return void
	 */
	public function up(): void {
		Schema::create(
			$this->tablePrefix . 'booking_charges',
			function ( Blueprint $table ) {
				$table->id();
				$table->unsignedBigInteger( 'booking_id' );
				$table->string( 'source', 20 );
				$table->unsignedBigInteger( 'source_id' );
				$table->string( 'number', 50 )->default( '' );
				$table->text( 'details' )->nullable();
				$table->decimal( 'amount', 12, 2 )->default( 0 );
				$table->dateTime( 'charged_at_gmt' );
				$table->unsignedBigInteger( 'created_by' )->nullable();
				$table->timestamps();

				$table->unique( array( 'source', 'source_id' ), 'source_item' );
				$table->index( 'booking_id', 'booking' );
				$table->index( 'charged_at_gmt', 'charged_gmt' );
			}
		);
	}

	/**
	 * Drop the table.
	 *
	 * @return void
	 */
	public function down(): void {
		Schema::drop( $this->tablePrefix . 'booking_charges' );
	}
}
