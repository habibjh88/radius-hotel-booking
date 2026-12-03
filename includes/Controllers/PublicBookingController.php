<?php
/**
 * The public booking API: search, hold, book, and the guest's booking (M04, M05).
 *
 * @package RadiusTheme\RadiusHotelBooking\Controllers
 */

namespace RadiusTheme\RadiusHotelBooking\Controllers;

use RadiusTheme\RadiusHotelBooking\Abstracts\BaseController;
use RadiusTheme\RadiusHotelBooking\Core\Api\ApiResponse;
use RadiusTheme\RadiusHotelBooking\Core\Api\Middleware\RateLimitMiddleware;
use RadiusTheme\RadiusHotelBooking\Frontend\ExpressCheckout;
use RadiusTheme\RadiusHotelBooking\Frontend\GuestAccount;
use RadiusTheme\RadiusHotelBooking\Frontend\PublicSession;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRepository;
use RadiusTheme\RadiusHotelBooking\Services\Booking\PublicBookingService;
use RadiusTheme\RadiusHotelBooking\Services\Payments\GuestBookingView;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

/**
 * Every route here is **public** (no account, no nonce: the visitor is
 * anonymous) and listed through `rtbp_public_api_route_patterns`. Each has
 * its own per-IP limit (RateLimitMiddleware scopes), so staff routes are never
 * throttled and a busy search never uses up the booking limit:
 *
 * | Route | Limit |
 * |---|---|
 * | GET `public/availability` | 30 / min |
 * | POST `public/holds`, DELETE `public/holds/{token}` | 10 / min |
 * | POST `public/bookings` | 5 / min |
 * | GET `public/bookings/{token}` (M05, the 128-bit token is the key) | 30 / min |
 * | GET `public/account` (the signed-in visitor, Frontend\GuestAccount) | 30 / min |
 * | POST `public/account/sign-in` (the sign-in popup, GuestAccount::signIn()) | 10 / min |
 * | POST `public/account/register` (its "Create an account" tab, GuestAccount::register()) | 5 / min |
 * | POST `public/express/start`, `public/express/verify` (Frontend\ExpressCheckout) | 5 / min, 10 / min |
 *
 * Holds belong to the visitor's `rtbp_guest` cookie (Frontend\PublicSession).
 * The rules live in `PublicBookingService`; this only reads input and answers.
 */
class PublicBookingController extends BaseController {

	/**
	 * Resolve dependencies.
	 */
	public function __construct() {
		parent::__construct( new BookingRepository() );
	}

	/**
	 * Let the routes through the capability check (they have none).
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter(
			'rtbp_public_api_route_patterns',
			static function ( $patterns ) {
				$base                 = '#^/radius-hotel-booking/v1/public/';
				$patterns['GET'][]    = $base . 'bookings/[a-f0-9]{32}$#';
				$patterns['GET'][]    = $base . 'availability$#';
				$patterns['POST'][]   = $base . 'holds$#';
				$patterns['DELETE'][] = $base . 'holds/[A-Za-z0-9]{32}$#';
				$patterns['PUT'][]    = $base . 'holds/[A-Za-z0-9]{32}$#';
				$patterns['POST'][]   = $base . 'bookings$#';
				$patterns['GET'][]    = $base . 'account$#';
				$patterns['POST'][]   = $base . 'account/(sign-in|register)$#';
				$patterns['POST'][]   = $base . 'express/(start|verify)$#';
				return $patterns;
			}
		);
	}

	/**
	 * GET public/availability?arrival=&departure=&adults=&children=&child_ages=&room_type_id=&rate_plan_id=&checkin_time=.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function availability( WP_REST_Request $request ) {
		return self::limited(
			$request,
			30,
			'public_availability',
			static function ( $request ) {
				$input = self::scalars( $request, array( 'arrival', 'departure', 'adults', 'children', 'room_type_id', 'rate_plan_id', 'checkin_time', 'hold_token' ) );
				$ages  = self::ages( $request->get_param( 'child_ages' ) );
				if ( $ages ) {
					$input['child_ages'] = $ages;
				}
				return ApiResponse::success( ( new PublicBookingService() )->availability( $input ) );
			}
		);
	}

	/**
	 * POST public/holds `{ room_type_id, rate_plan_id, arrival, departure, units?, checkin_time?, adults, children?, child_ages?, room_id?, room_ids?, token? }`.
	 * `room_ids` holds several rooms at once (all or none) and counts as one request.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function holdStore( WP_REST_Request $request ) {
		return self::limited(
			$request,
			10,
			'public_holds',
			static function ( $request ) {
				$input = self::scalars( $request, array( 'room_type_id', 'rate_plan_id', 'arrival', 'departure', 'units', 'checkin_time', 'adults', 'children', 'room_id', 'quantity', 'token' ) );
				$ages  = self::ages( $request->get_param( 'child_ages' ) );
				if ( $ages ) {
					$input['child_ages'] = $ages;
				}
				$room_ids = $request->get_param( 'room_ids' );
				if ( is_array( $room_ids ) && $room_ids ) {
					$input['room_ids'] = array_slice( array_map( 'absint', $room_ids ), 0, 100 );
				}
				// Settings → Guest accounts → Require sign-in (the cookie is enough to hold).
				PublicBookingService::assertSignedIn( GuestAccount::user() );
				$hold = ( new PublicBookingService() )->hold( $input, PublicSession::key( true ) );
				return ApiResponse::created( $hold, __( 'Room held for you.', 'radius-hotel-booking' ) );
			}
		);
	}

	/**
	 * PUT public/holds/{token}: keep the visitor's held rooms another hold period.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function holdExtend( WP_REST_Request $request ) {
		return self::limited(
			$request,
			10,
			'public_holds',
			static function ( $request ) {
				return ApiResponse::success( ( new PublicBookingService() )->extend( (string) $request->get_param( 'token' ), PublicSession::key() ) );
			}
		);
	}

	/**
	 * DELETE public/holds/{token}[?hold_id=]: let the visitor's held rooms (or one) go.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function holdDestroy( WP_REST_Request $request ) {
		return self::limited(
			$request,
			10,
			'public_holds',
			static function ( $request ) {
				$released = ( new PublicBookingService() )->release( (string) $request->get_param( 'token' ), PublicSession::key(), absint( $request->get_param( 'hold_id' ) ) );
				return ApiResponse::success( array( 'released' => $released ) );
			}
		);
	}

	/**
	 * POST public/bookings `{ hold_token, lines[], guest{}, special_requests?, consent, accept_new_price? }`.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function store( WP_REST_Request $request ) {
		return self::limited(
			$request,
			5,
			'public_bookings',
			static function ( $request ) {
				// The account counts only with the token it was given (no cross-site bookings).
				$account = GuestAccount::verified( (string) $request->get_header( 'x-rtbp-account' ) );
				$result  = ( new PublicBookingService() )->create( (array) $request->get_json_params(), PublicSession::key(), null, $account );
				return ApiResponse::created( $result, __( 'Thank you — your booking has been received.', 'radius-hotel-booking' ) );
			}
		);
	}

	/**
	 * GET public/account: the signed-in visitor, their token and the details
	 * the booking form starts with (`{ signed_in: false }` otherwise).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function account( WP_REST_Request $request ) {
		$response = self::limited(
			$request,
			30,
			'public_account',
			static fn() => ApiResponse::success( GuestAccount::payload() )
		);
		// Personal: no page or proxy cache may keep it (WordPress only adds
		// these for requests it sees as signed in, and this one it does not).
		if ( $response instanceof \WP_REST_Response ) {
			$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
		}
		return $response;
	}

	/**
	 * POST public/account/sign-in `{ login, password, remember? }`: the
	 * booking page's sign-in popup (GuestAccount::signIn()).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function accountSignIn( WP_REST_Request $request ) {
		$response = self::limited(
			$request,
			10,
			'public_sign_in',
			static function ( $request ) {
				$source = (string) $request->get_header( 'origin' );
				$source = '' !== $source ? $source : (string) $request->get_header( 'referer' );
				return ApiResponse::success(
					GuestAccount::signIn(
						is_scalar( $request->get_param( 'login' ) ) ? (string) $request->get_param( 'login' ) : '',
						// As typed: a password is never sanitised (wp-login.php does not).
						is_scalar( $request->get_param( 'password' ) ) ? (string) $request->get_param( 'password' ) : '',
						rest_sanitize_boolean( $request->get_param( 'remember' ) ),
						$source
					)
				);
			}
		);
		if ( $response instanceof \WP_REST_Response ) {
			$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
		}
		return $response;
	}

	/**
	 * POST public/account/register `{ first_name, last_name, phone, email,
	 * password, remember?, website? }`: the popup's "Create an account" tab
	 * (GuestAccount::register()).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function accountRegister( WP_REST_Request $request ) {
		$response = self::limited(
			$request,
			5,
			'public_register',
			static function ( $request ) {
				$source = (string) $request->get_header( 'origin' );
				$source = '' !== $source ? $source : (string) $request->get_header( 'referer' );
				return ApiResponse::success( GuestAccount::register( (array) $request->get_json_params(), $source ) );
			}
		);
		if ( $response instanceof \WP_REST_Response ) {
			$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
		}
		return $response;
	}

	/**
	 * The `embed` key a booking embed with express="yes" sends
	 * (ExpressCheckout::available()); anything else is ''.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return string
	 */
	private static function embedKey( WP_REST_Request $request ): string {
		$key = $request->get_param( 'embed' );
		return is_string( $key ) && strlen( $key ) <= 64 ? $key : '';
	}

	/**
	 * POST public/express/start `{ phone, embed? }`: send a returning guest their code.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function expressStart( WP_REST_Request $request ) {
		return self::limited(
			$request,
			5,
			'public_express_start',
			static fn( $request ) => ApiResponse::success( ExpressCheckout::start( (string) $request->get_param( 'phone' ), PublicSession::key( true ), self::embedKey( $request ) ) )
		);
	}

	/**
	 * POST public/express/verify `{ challenge, code, embed? }`: the guest's details and proof.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function expressVerify( WP_REST_Request $request ) {
		$response = self::limited(
			$request,
			10,
			'public_express_verify',
			static fn( $request ) => ApiResponse::success( ExpressCheckout::verify( (string) $request->get_param( 'challenge' ), (string) $request->get_param( 'code' ), PublicSession::key(), self::embedKey( $request ) ) )
		);
		// Personal: never cached.
		if ( $response instanceof \WP_REST_Response ) {
			$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
		}
		return $response;
	}

	/**
	 * GET public/bookings/{token}: the guest's booking (M05).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function showByToken( WP_REST_Request $request ) {
		return self::limited(
			$request,
			30,
			'public_booking_view',
			static function ( $request ) {
				$booking = GuestBookingView::byToken( sanitize_key( (string) $request->get_param( 'token' ) ) );
				if ( ! $booking ) {
					return ApiResponse::notFound( __( 'We could not find this booking.', 'radius-hotel-booking' ) );
				}
				return ApiResponse::success( array( 'booking' => GuestBookingView::publicData( $booking ) ) );
			}
		);
	}

	/**
	 * Run a handler under a per-IP limit; any error becomes the envelope.
	 *
	 * @param WP_REST_Request $request Request.
	 * @param int             $max     Requests per minute.
	 * @param string          $scope   Limit scope.
	 * @param callable        $handler Returns an ApiResponse.
	 * @return mixed
	 */
	private static function limited( WP_REST_Request $request, int $max, string $scope, callable $handler ) {
		return ( new RateLimitMiddleware( $max, MINUTE_IN_SECONDS, $scope ) )->handle(
			$request,
			static function ( $request ) use ( $handler ) {
				try {
					return $handler( $request )->send();
				} catch ( \Throwable $e ) {
					return ApiResponse::fromThrowable( $e )->send();
				}
			}
		);
	}

	/**
	 * Scalar request parameters, sanitised.
	 *
	 * @param WP_REST_Request $request Request.
	 * @param string[]        $keys    Keys.
	 * @return array
	 */
	private static function scalars( WP_REST_Request $request, array $keys ): array {
		$out = array();
		foreach ( $keys as $key ) {
			$value = $request->get_param( $key );
			if ( null !== $value && '' !== $value && is_scalar( $value ) ) {
				$out[ $key ] = sanitize_text_field( (string) $value );
			}
		}
		return $out;
	}

	/**
	 * Child ages from `1,4` or an array.
	 *
	 * @param mixed $ages Raw.
	 * @return int[]
	 */
	private static function ages( $ages ): array {
		if ( is_string( $ages ) && '' !== $ages ) {
			$ages = explode( ',', $ages );
		}
		return is_array( $ages ) ? array_slice( array_map( 'absint', array_filter( $ages, 'is_scalar' ) ), 0, 10 ) : array();
	}

	/**
	 * Transform a single item.
	 *
	 * @param mixed $item Item.
	 * @return array
	 */
	protected function transformItem( $item ): array {
		return (array) $item;
	}

	/**
	 * Transform a collection.
	 *
	 * @param array $items Items.
	 * @return array
	 */
	protected function transformCollection( array $items ): array {
		return $items;
	}

	/**
	 * Validation rules (none: the service validates).
	 *
	 * @param mixed  $request Request.
	 * @param string $context Context.
	 * @return array
	 */
	protected function getValidationRules( $request, string $context = 'create' ) {
		unset( $request, $context );
		return array();
	}

	/**
	 * Resource type.
	 *
	 * @return string
	 */
	protected function getResourceType(): string {
		return 'Booking';
	}
}
