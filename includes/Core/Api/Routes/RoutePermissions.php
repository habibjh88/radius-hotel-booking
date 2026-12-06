<?php
/**
 * The permission_callback of every route the plugin registers.
 *
 * @package RadiusTheme\RadiusHotelBooking\Core\Api\Routes
 */

namespace RadiusTheme\RadiusHotelBooking\Core\Api\Routes;

use RadiusTheme\RadiusHotelBooking\Core\Permissions\Capabilities;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

/**
 * WordPress checks these before a route's callback runs:
 *
 * - `staff()`, the default: a signed-in user who may enter the hotel
 *   dashboard (`rtbp_view_dashboard`; administrators always may). The REST
 *   cookie check only signs a browser in with a valid `X-WP-Nonce`, so this
 *   also proves the request came from this site. The controllers then apply
 *   the finer checks (access keys, Referer, passcode).
 * - `signedIn()`: any signed-in user, for a route whose callback decides per
 *   object and answers 404 otherwise (protected file downloads).
 * - `__return_true`: only for the guest booking form's routes under
 *   `public/` (availability, holds, booking, guest account, express booking,
 *   a booking by its secret token, the iCal feed by its secret token). They
 *   hold no staff data, check their own token or one-time code, and are rate
 *   limited.
 */
class RoutePermissions {

	/**
	 * The permission callback a route gets when it names none.
	 *
	 * @param string $route Route path, e.g. `bookings/(?P<id>\d+)` or `public/holds`.
	 * @return callable
	 */
	public static function forRoute( string $route ): callable {
		return 0 === strpos( ltrim( $route, '/' ), 'public/' ) ? '__return_true' : array( self::class, 'staff' );
	}

	/**
	 * A signed-in user with access to the hotel dashboard.
	 *
	 * @param WP_REST_Request|null $request Request (unused).
	 * @return bool
	 */
	public static function staff( $request = null ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- WordPress passes the request.
		return is_user_logged_in() && Capabilities::userCan( Capabilities::VIEW_DASHBOARD );
	}

	/**
	 * Any signed-in user; the callback checks the object.
	 *
	 * @param WP_REST_Request|null $request Request (unused).
	 * @return bool
	 */
	public static function signedIn( $request = null ): bool { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- WordPress passes the request.
		return is_user_logged_in();
	}
}
