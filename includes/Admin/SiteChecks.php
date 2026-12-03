<?php
/**
 * Site configuration checks shown to administrators.
 *
 * @package RadiusTheme\RadiusHotelBooking\Admin
 */

namespace RadiusTheme\RadiusHotelBooking\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Problems in the site's own configuration that make the hotel's times or
 * reports wrong. Built on every dashboard load (so a check made at activation
 * keeps showing until it is fixed), for administrators only — they are the
 * ones who can change WordPress settings — and shown by the app as warnings
 * on the Dashboard and in Settings → General.
 *
 * Free checks a time zone set as a raw UTC offset ("UTC+1", which follows
 * no daylight-saving rule, so arrivals show an hour off for half the year),
 * and a proxy in front of the site that hides every visitor's address
 * (`Support\ClientIp::unresolved()`: all visitors share one rate limit). Add-ons add their own checks
 * through `rtbp_site_checks`.
 */
final class SiteChecks {

	/**
	 * The checks that fail, for the current user.
	 *
	 * @return array<int, array{id:string, message:string, action_label:string, action_url:string}>
	 */
	public static function params(): array {
		if ( ! current_user_can( 'manage_options' ) ) {
			return array();
		}

		$checks = array();
		if ( '' === (string) get_option( 'timezone_string', '' ) ) {
			$checks[] = array(
				'id'           => 'timezone_offset',
				'message'      => sprintf(
					/* translators: %s: the site's UTC offset, e.g. +01:00. */
					__( 'Your site\'s time zone is a fixed UTC offset (%s), which ignores daylight saving. Choose your city so arrival times and reports follow local time.', 'radius-hotel-booking' ),
					wp_timezone_string()
				),
				'action_label' => __( 'Choose the time zone', 'radius-hotel-booking' ),
				'action_url'   => admin_url( 'options-general.php#timezone_string' ),
			);
		}

		// On a developer's own computer the browser really is 127.0.0.1.
		$local = in_array( wp_get_environment_type(), array( 'local', 'development' ), true );
		if ( ! $local && \RadiusTheme\RadiusHotelBooking\Support\ClientIp::unresolved() ) {
			$headers  = \RadiusTheme\RadiusHotelBooking\Support\ClientIp::forwardingHeaders();
			$checks[] = array(
				'id'           => 'proxy_unresolved',
				'message'      => sprintf(
					/* translators: 1: the proxy's address, e.g. 127.0.0.1. 2: header names, e.g. "X-Forwarded-For", or "none". */
					__( 'Every visitor reaches your site through a proxy at %1$s, so they all share one booking search limit and guests may see "Too many requests". Forwarding headers received: %2$s. Ask your host to pass the visitor\'s address in X-Forwarded-For.', 'radius-hotel-booking' ),
					\RadiusTheme\RadiusHotelBooking\Support\ClientIp::address(),
					$headers ? implode( ', ', $headers ) : __( 'none', 'radius-hotel-booking' )
				),
				'action_label' => '',
				'action_url'   => '',
			);
		}

		/**
		 * Filter the site checks that fail. Each is `{ id, message,
		 * action_label, action_url }`; only administrators see them.
		 *
		 * @param array $checks Failing checks.
		 */
		$checks = (array) apply_filters( 'rtbp_site_checks', $checks );

		$clean = array();
		foreach ( $checks as $check ) {
			if ( ! is_array( $check ) || empty( $check['id'] ) || empty( $check['message'] ) ) {
				continue;
			}
			$clean[] = array(
				'id'           => sanitize_key( (string) $check['id'] ),
				'message'      => wp_strip_all_tags( (string) $check['message'] ),
				'action_label' => wp_strip_all_tags( (string) ( $check['action_label'] ?? '' ) ),
				'action_url'   => esc_url_raw( (string) ( $check['action_url'] ?? '' ) ),
			);
		}
		return $clean;
	}
}
