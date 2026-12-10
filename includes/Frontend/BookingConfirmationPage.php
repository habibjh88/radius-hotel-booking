<?php
/**
 * The guest's booking page (M05, 5.2, 5.4).
 *
 * @package RadiusTheme\RadiusHotelBooking\Frontend
 */

namespace RadiusTheme\RadiusHotelBooking\Frontend;

use RadiusTheme\RadiusHotelBooking\Services\Payments\GuestBookingView;
use RadiusTheme\RadiusHotelBooking\Support\GuestLanguage;

defined( 'ABSPATH' ) || exit;

/**
 * `/?rtbp_booking=<public token>`: what the guest sees after booking and in
 * their e-mails — the status, the rooms, the money, the deadline counted
 * down, how to pay (every method the hotel offers, with the exact amount and
 * the reference to quote), the invoice and receipts. A page of its own
 * (`templates/booking/confirmation.php`, overridable from a theme), so it
 * reads the same whatever the theme; `noindex`, never cached.
 */
class BookingConfirmationPage {

	/**
	 * Hook the page.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter(
			'query_vars',
			static function ( $vars ) {
				$vars[] = GuestBookingView::QUERY_VAR;
				return $vars;
			}
		);
		add_action( 'template_redirect', array( self::class, 'maybe_render' ), 1 );
	}

	/**
	 * Answer the page when its query var is present.
	 *
	 * @return void
	 */
	public static function maybe_render(): void {
		$token = (string) get_query_var( GuestBookingView::QUERY_VAR );
		if ( '' === $token ) {
			return;
		}
		$booking = GuestBookingView::byToken( sanitize_key( $token ) );
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		// The language the guest picked on the website (or here), else the one they booked in.
		GuestLanguage::useLocale( GuestLanguage::forGuestPage( $booking ? $booking : null ) );
		if ( ! $booking ) {
			status_header( 404 );
			wp_die(
				esc_html__( 'We could not find this booking. Check the link in your e-mail, or contact the hotel.', 'radius-hotel-booking' ),
				esc_html__( 'Booking not found', 'radius-hotel-booking' ),
				array( 'response' => 404 )
			);
		}
		status_header( 200 );
		self::register_assets();
		$language = '' !== GuestLanguage::active() ? GuestLanguage::active() : GuestLanguage::site();
		rtbp_get_template(
			'booking/confirmation.php',
			array(
				'view'      => GuestBookingView::publicData( $booking ),
				// `{ locale, label, flag, url, current }` per language; empty with one language.
				'languages' => GuestLanguage::switcher( GuestBookingView::pageUrl( $booking ), $language ),
			)
		);
		exit;
	}

	/**
	 * The page's stylesheet and deadline countdown, printed by the template
	 * (`wp_print_styles()` / `wp_print_scripts()`): the page is a document of
	 * its own, without the theme's wp_head().
	 *
	 * @return void
	 */
	private static function register_assets(): void {
		$color = sanitize_hex_color( (string) rtbp_setting( 'display', 'primaryColor', '#1d4ed8' ) );
		wp_register_style( 'rtbp-booking-confirmation', RADIUS_HOTEL_BOOKING_ASSETS . '/css/booking-confirmation.css', array(), RADIUS_HOTEL_BOOKING_VERSION );
		wp_add_inline_style( 'rtbp-booking-confirmation', ':root{--rtbp-primary:' . ( $color ? $color : '#1d4ed8' ) . '}' );

		wp_register_script( 'rtbp-booking-confirmation', RADIUS_HOTEL_BOOKING_ASSETS . '/js/booking-confirmation.js', array(), RADIUS_HOTEL_BOOKING_VERSION, true );
		wp_add_inline_script(
			'rtbp-booking-confirmation',
			'window.rtbpConfirmation = ' . wp_json_encode(
				array(
					/* translators: 1: days, 2: hours. */
					'd' => __( '(%1$d d %2$d h left)', 'radius-hotel-booking' ),
					/* translators: 1: hours, 2: minutes. */
					'h' => __( '(%1$d h %2$d min left)', 'radius-hotel-booking' ),
					/* translators: %d: minutes. */
					'm' => __( '(%d min left)', 'radius-hotel-booking' ),
				)
			) . ';',
			'before'
		);
	}
}
