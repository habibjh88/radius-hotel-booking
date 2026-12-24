<?php
/**
 * Booking charge model.
 *
 * @package RadiusTheme\RadiusHotelBooking\Models
 */

namespace RadiusTheme\RadiusHotelBooking\Models;

use RadiusTheme\RadiusHotelBooking\Abstracts\BaseModel;

defined( 'ABSPATH' ) || exit;

/**
 * One thing charged to a booking besides its rooms (table `booking_charges`,
 * M21). Written only through `Services\Payments\ChargeService`.
 *
 * @property int         $id
 * @property int         $booking_id
 * @property string      $source
 * @property int         $source_id
 * @property string      $number
 * @property string|null $details
 * @property float       $amount
 * @property string      $charged_at_gmt
 * @property int|null    $created_by
 */
class BookingCharge extends BaseModel {

	/**
	 * Table, without the WordPress prefix.
	 *
	 * @var string
	 */
	protected string $table = 'radius_hotel_booking_booking_charges';

	/**
	 * Mass-assignable columns.
	 *
	 * @var string[]
	 */
	protected array $fillable = array(
		'booking_id',
		'source',
		'source_id',
		'number',
		'details',
		'amount',
		'charged_at_gmt',
		'created_by',
	);

	/**
	 * Casts.
	 *
	 * @var array
	 */
	protected array $casts = array(
		'id'         => 'int',
		'booking_id' => 'int',
		'source_id'  => 'int',
		'amount'     => 'float',
		'created_by' => 'int',
	);
}
