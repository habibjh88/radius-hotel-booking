<?php
/**
 * REST route definitions.
 *
 * Loaded by Core\Api\ApiManager on `rest_api_init`. `$this->router` (also
 * available as `$router`) is a Core\Api\Routes\RouteRegistrar bound to the
 * `radius-hotel-booking/v1` namespace.
 *
 *   $this->router->resource( 'floors', FloorController::class );
 *     => GET    /floors           index
 *        POST   /floors           store
 *        GET    /floors/{id}      show
 *        PUT    /floors/{id}      update
 *        DELETE /floors/{id}      destroy
 *
 * @package RadiusTheme\RadiusHotelBooking\Routes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use RadiusTheme\RadiusHotelBooking\Controllers\AccessController;
use RadiusTheme\RadiusHotelBooking\Core\Api\Routes\RoutePermissions;
use RadiusTheme\RadiusHotelBooking\Controllers\DashboardController;
use RadiusTheme\RadiusHotelBooking\Controllers\AccountController;
use RadiusTheme\RadiusHotelBooking\Controllers\ExportController;
use RadiusTheme\RadiusHotelBooking\Controllers\ReportController;
use RadiusTheme\RadiusHotelBooking\Controllers\NotificationController;
use RadiusTheme\RadiusHotelBooking\Controllers\FileController;
use RadiusTheme\RadiusHotelBooking\Controllers\AmenityController;
use RadiusTheme\RadiusHotelBooking\Controllers\ContentTranslationController;
use RadiusTheme\RadiusHotelBooking\Controllers\FloorController;
use RadiusTheme\RadiusHotelBooking\Controllers\BookingController;
use RadiusTheme\RadiusHotelBooking\Controllers\GuestController;
use RadiusTheme\RadiusHotelBooking\Controllers\NoteController;
use RadiusTheme\RadiusHotelBooking\Controllers\PaymentController;
use RadiusTheme\RadiusHotelBooking\Controllers\PublicBookingController;
use RadiusTheme\RadiusHotelBooking\Controllers\AvailabilityController;
use RadiusTheme\RadiusHotelBooking\Controllers\HoldController;
use RadiusTheme\RadiusHotelBooking\Controllers\PricingController;
use RadiusTheme\RadiusHotelBooking\Controllers\RatePlanController;
use RadiusTheme\RadiusHotelBooking\Controllers\RoomTypeRateController;
use RadiusTheme\RadiusHotelBooking\Controllers\RoomController;
use RadiusTheme\RadiusHotelBooking\Controllers\RoomTypeController;
use RadiusTheme\RadiusHotelBooking\Controllers\SettingsController;

/** Dashboard. */
$this->router->get( 'access/me', array( AccessController::class, 'me' ) );
$this->router->get( 'access/registry', array( AccessController::class, 'registry' ) );

$this->router->get( 'dashboard/summary', array( DashboardController::class, 'summary' ) );
// The signed-in user's dashboard language (R1-T6).
$this->router->post( 'me/language', array( AccountController::class, 'language' ) );

// Exports and their file library (M11).
$this->router->get( 'exports', array( ExportController::class, 'index' ) );
$this->router->post( 'exports', array( ExportController::class, 'store' ) );
// Restore bookings from an export file (R1-T16).
$this->router->post( 'exports/restore', array( ExportController::class, 'restore' ) );
$this->router->delete( 'exports/(?P<id>\d+)', array( ExportController::class, 'destroy' ) );

// Reports (M10): every report of the `rtbp_report_definitions` registry.
$this->router->get( 'reports/(?P<name>[a-z0-9-]+)/export', array( ReportController::class, 'export' ) );
$this->router->get( 'reports/(?P<name>[a-z0-9-]+)', array( ReportController::class, 'show' ) );
// New-booking alerts on every staff screen (M01, ADR-006).
$this->router->get( 'notifications/poll', array( NotificationController::class, 'poll' ) );

/** Protected file download (plain links; see FileController). */
// Plain links (no nonce header): any signed-in user; the controller checks the file and answers 404 otherwise.
$this->router->get( 'files/(?P<token>[a-f0-9]{32})', array( FileController::class, 'download' ), array( 'permission_callback' => array( RoutePermissions::class, 'signedIn' ) ) );

/** Settings routes. */
// Fixed paths before the {section} pattern, which would also match them.
$this->router->get( 'settings', array( SettingsController::class, 'index' ) );
$this->router->put( 'settings', array( SettingsController::class, 'update' ) );
$this->router->get( 'settings/schema', array( SettingsController::class, 'schema' ) );
// Public booking (M04): create the booking page the search bar sends guests to.
$this->router->post( 'settings/website/booking-page', array( SettingsController::class, 'bookingPage' ) );
// Settings → Booking rules: give existing bookings the current reference format (preview, then apply).
$this->router->get( 'settings/booking/renumber', array( SettingsController::class, 'renumberPreview' ) );
$this->router->post( 'settings/booking/renumber', array( SettingsController::class, 'renumber' ) );
$this->router->put( 'settings/reset', array( SettingsController::class, 'reset' ) );
// Before settings/{section}, which would take "export" for a section.
$this->router->get( 'settings/export', array( SettingsController::class, 'export' ) );
$this->router->post( 'settings/import/preview', array( SettingsController::class, 'importPreview' ) );
$this->router->post( 'settings/import', array( SettingsController::class, 'import' ) );
$this->router->put( 'settings/(?P<section>[a-zA-Z0-9_-]+)/reset', array( SettingsController::class, 'resetSection' ) ); // phpcs:ignore
$this->router->get( 'settings/(?P<section>[a-zA-Z0-9_-]+)', array( SettingsController::class, 'show' ) ); // phpcs:ignore
$this->router->put( 'settings/(?P<section>[a-zA-Z0-9_-]+)', array( SettingsController::class, 'updateSection' ) ); // phpcs:ignore

/** Inventory (M06). */
// Floors: the list is free (rooms keep their floor); adding, renaming,
// reordering and deleting floors is Pro (feature `floors`).
$this->router->get( 'floors', array( FloorController::class, 'index' ) );
$this->router->get( 'floors/(?P<id>\d+)', array( FloorController::class, 'show' ) );
$this->router->put( 'amenities/order', array( AmenityController::class, 'order' ) );
$this->router->put( 'amenities/layout', array( AmenityController::class, 'layout' ) );
$this->router->post( 'amenities/sections', array( AmenityController::class, 'sectionStore' ) );
$this->router->put( 'amenities/sections/(?P<section>\d+)', array( AmenityController::class, 'sectionUpdate' ) );
$this->router->delete( 'amenities/sections/(?P<section>\d+)', array( AmenityController::class, 'sectionDestroy' ) );
$this->router->get( 'amenities/common', array( AmenityController::class, 'common' ) );
$this->router->post( 'amenities/import', array( AmenityController::class, 'import' ) );
$this->router->resource( 'amenities', AmenityController::class );
// System → Translations: the hotel's own text in each dashboard language.
$this->router->get( 'content-translations', array( ContentTranslationController::class, 'index' ) );
$this->router->put( 'content-translations', array( ContentTranslationController::class, 'update' ) );
$this->router->put( 'room-types/order', array( RoomTypeController::class, 'order' ) );
$this->router->resource( 'room-types', RoomTypeController::class );
$this->router->get( 'room-types/(?P<id>\d+)/rooms', array( RoomController::class, 'ofType' ) );
// Before the resource: `rooms/bulk…` is not an id.
$this->router->post( 'rooms/bulk', array( RoomController::class, 'bulk' ) );
$this->router->post( 'rooms/bulk-action', array( RoomController::class, 'bulkAction' ) );
$this->router->post( 'rooms/bulk-move', array( RoomController::class, 'bulkMove' ) );
$this->router->resource( 'rooms', RoomController::class );
$this->router->post( 'rooms/(?P<id>\d+)/state', array( RoomController::class, 'state' ) );
$this->router->post( 'rooms/(?P<id>\d+)/move', array( RoomController::class, 'move' ) );

/** Rate plans and pricing (M07). */
$this->router->resource( 'rate-plans', RatePlanController::class );
$this->router->get( 'room-types/(?P<id>\d+)/rates', array( RoomTypeRateController::class, 'grid' ) );
$this->router->put( 'room-types/(?P<id>\d+)/rates', array( RoomTypeRateController::class, 'save' ) );
$this->router->post( 'pricing/quote', array( PricingController::class, 'quote' ) );

// Availability (M08): the staff search. The rate calendar and blocked dates
// screens (and their endpoints) are Pro's (`room_calendar`); the engine here
// still honours their data.
$this->router->get( 'availability', array( AvailabilityController::class, 'search' ) );
$this->router->post( 'holds', array( HoldController::class, 'store' ) );
$this->router->put( 'holds/(?P<token>[A-Za-z0-9]{32})', array( HoldController::class, 'extend' ) );
$this->router->delete( 'holds/(?P<token>[A-Za-z0-9]{32})', array( HoldController::class, 'destroy' ) );

// Bookings (M02): creating one at the desk. The booking record (M03) adds the rest.
$this->router->post( 'bookings', array( BookingController::class, 'store' ) );
$this->router->get( 'bookings', array( BookingController::class, 'index' ) );
$this->router->get( 'bookings/(?P<id>\d+)', array( BookingController::class, 'show' ) );
$this->router->post( 'bookings/(?P<id>\d+)/approve', array( BookingController::class, 'approve' ) );
$this->router->post( 'bookings/(?P<id>\d+)/decline', array( BookingController::class, 'decline' ) );
$this->router->post( 'bookings/(?P<id>\d+)/cancel', array( BookingController::class, 'cancel' ) );
$this->router->post( 'bookings/(?P<id>\d+)/remind', array( BookingController::class, 'remind' ) );
$this->router->post( 'bookings/(?P<id>\d+)/release', array( BookingController::class, 'release' ) );
// The front desk list, one row per booked room (M01).
$this->router->get( 'booking-lines', array( BookingController::class, 'lines' ) );
$this->router->post( 'booking-lines/(?P<id>\d+)/check-in', array( BookingController::class, 'checkIn' ) );
$this->router->post( 'booking-lines/(?P<id>\d+)/check-out', array( BookingController::class, 'checkOut' ) );
$this->router->post( 'booking-lines/(?P<id>\d+)/no-show', array( BookingController::class, 'noShow' ) );
$this->router->get( 'booking-lines/(?P<id>\d+)/rooms', array( BookingController::class, 'freeRooms' ) );
$this->router->post( 'booking-lines/(?P<id>\d+)/undo-check-in', array( BookingController::class, 'undoCheckIn' ) );
$this->router->put( 'booking-lines/(?P<id>\d+)', array( BookingController::class, 'editLine' ) );
$this->router->delete( 'booking-lines/(?P<id>\d+)', array( BookingController::class, 'removeLine' ) );

// Payments (M05): the ledger per booking; a mistake is voided, never edited (ADR-010).
$this->router->get( 'bookings/(?P<id>\d+)/payments', array( PaymentController::class, 'ledger' ) );
$this->router->post( 'bookings/(?P<id>\d+)/payments', array( PaymentController::class, 'record' ) );
$this->router->post( 'payments/(?P<id>\d+)/void', array( PaymentController::class, 'voidRow' ) );
$this->router->put( 'bookings/(?P<id>\d+)/discount', array( PaymentController::class, 'discount' ) );
$this->router->post( 'bookings/(?P<id>\d+)/payment-status', array( PaymentController::class, 'setOnHold' ) );
// The guest's own booking, by its public token (public, rate-limited).
// Booking on the website (M04): public, rate-limited per route (PublicBookingController).
$this->router->get( 'public/availability', array( PublicBookingController::class, 'availability' ) );
$this->router->post( 'public/holds', array( PublicBookingController::class, 'holdStore' ) );
$this->router->delete( 'public/holds/(?P<token>[A-Za-z0-9]{32})', array( PublicBookingController::class, 'holdDestroy' ) );
$this->router->put( 'public/holds/(?P<token>[A-Za-z0-9]{32})', array( PublicBookingController::class, 'holdExtend' ) );
$this->router->post( 'public/bookings', array( PublicBookingController::class, 'store' ) );
$this->router->get( 'public/account', array( PublicBookingController::class, 'account' ) );
$this->router->post( 'public/account/sign-in', array( PublicBookingController::class, 'accountSignIn' ) );
$this->router->post( 'public/account/register', array( PublicBookingController::class, 'accountRegister' ) );
$this->router->post( 'public/express/start', array( PublicBookingController::class, 'expressStart' ) );
$this->router->post( 'public/express/verify', array( PublicBookingController::class, 'expressVerify' ) );
$this->router->get( 'public/bookings/(?P<token>[a-f0-9]{32})', array( PublicBookingController::class, 'showByToken' ) );

// Guests (M09). `guests/lookup` before the resource: it is not an id.
$this->router->get( 'guests/lookup', array( GuestController::class, 'lookup' ) );
$this->router->get( 'guests/accounts', array( GuestController::class, 'accounts' ) );
$this->router->resource( 'guests', GuestController::class );
$this->router->post( 'guests/(?P<id>\d+)/ban', array( GuestController::class, 'ban' ) );
$this->router->post( 'guests/(?P<id>\d+)/unban', array( GuestController::class, 'unban' ) );
$this->router->get( 'guests/(?P<id>\d+)/stays', array( GuestController::class, 'stays' ) );
$this->router->get( 'guests/(?P<id>\d+)/id-number', array( GuestController::class, 'idNumber' ) );
$this->router->put( 'guests/(?P<id>\d+)/account', array( GuestController::class, 'account' ) );
// Notes on guests (and, later, bookings and staff): `rtbp_note_types`.
$this->router->resource( 'notes', NoteController::class );

/**
 * Add-on routes — an add-on plugin registers its own endpoints here rather than
 * editing this file. It can also append a whole route file via the
 * `rtbp_api_route_paths` filter.
 *
 * @param \RadiusTheme\RadiusHotelBooking\Core\Api\Routes\RouteRegistrar $router
 */
do_action( 'rtbp_register_addon_routes', $this->router );
