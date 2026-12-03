<?php
/**
 * The visitor's IP address, also behind a reverse proxy or CDN.
 *
 * @package RadiusTheme\RadiusHotelBooking\Support
 */

namespace RadiusTheme\RadiusHotelBooking\Support;

defined( 'ABSPATH' ) || exit;

/**
 * The client address is the TCP peer (`REMOTE_ADDR`), except when that peer
 * is a **trusted proxy**: then it is the right-most address in
 * `X-Forwarded-For` that is not itself a trusted proxy, or `X-Real-IP` when
 * the proxy sends only that (each proxy appends
 * the address it received the request from, so the right end is the part
 * our own proxies wrote; anything further left came from the visitor and
 * may be forged).
 *
 * Trusted proxies:
 * - the server itself (`127.0.0.0/8`, `::1`), always: a proxy on the same
 *   machine (nginx in front of PHP, a host's CDN hand-off). A visitor on the
 *   internet cannot send from a loopback address, so this cannot be abused;
 * - the addresses or ranges in the `RTBP_TRUSTED_PROXIES` constant
 *   (wp-config.php), e.g. `'10.0.0.0/8, 203.0.113.7'` or an array;
 * - the `rtbp_trusted_proxies` filter.
 *
 * Without a trusted proxy in front, every visitor behind it would share one
 * address, and so one rate limit.
 */
class ClientIp {

	/**
	 * Always trusted: the server itself.
	 */
	private const LOOPBACK = array( '127.0.0.0/8', '::1/128' );

	/**
	 * The visitor's IP address, or '' when unknown (WP-CLI, cron).
	 *
	 * @return string
	 */
	public static function address(): string {
		$peer = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( false === filter_var( $peer, FILTER_VALIDATE_IP ) ) {
			return '';
		}
		$trusted = self::trustedProxies();
		if ( ! self::matches( $peer, $trusted ) ) {
			return $peer;
		}

		if ( empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			// Some proxies (nginx's realip setups) send one address instead.
			$real = isset( $_SERVER['HTTP_X_REAL_IP'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_REAL_IP'] ) ) ) : '';
			return ( false !== filter_var( $real, FILTER_VALIDATE_IP ) && ! self::matches( $real, $trusted ) ) ? $real : $peer;
		}

		$header = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
		$hops   = array_slice( array_map( 'trim', explode( ',', $header ) ), -20 );
		foreach ( array_reverse( $hops ) as $hop ) {
			if ( false === filter_var( $hop, FILTER_VALIDATE_IP ) ) {
				// A malformed hop: stop rather than trust what lies beyond it.
				return $peer;
			}
			if ( ! self::matches( $hop, $trusted ) ) {
				return $hop;
			}
		}
		return $peer;
	}

	/**
	 * Whether the visitor could not be told apart from a trusted proxy: the
	 * request came through one, but no forwarding header named the visitor.
	 * Every visitor then shares one address (and one rate limit).
	 *
	 * @return bool
	 */
	public static function unresolved(): bool {
		$ip = self::address();
		return '' !== $ip && self::matches( $ip, self::trustedProxies() );
	}

	/**
	 * Names of the forwarding headers this request carries (never their
	 * values), to tell which one a host's proxy uses.
	 *
	 * @return string[]
	 */
	public static function forwardingHeaders(): array {
		$known = array(
			'HTTP_X_FORWARDED_FOR'          => 'X-Forwarded-For',
			'HTTP_X_REAL_IP'                => 'X-Real-IP',
			'HTTP_FORWARDED'                => 'Forwarded',
			'HTTP_CF_CONNECTING_IP'         => 'CF-Connecting-IP',
			'HTTP_TRUE_CLIENT_IP'           => 'True-Client-IP',
			'HTTP_X_CLIENT_IP'              => 'X-Client-IP',
			'HTTP_X_CLUSTER_CLIENT_IP'      => 'X-Cluster-Client-IP',
			'HTTP_FASTLY_CLIENT_IP'         => 'Fastly-Client-IP',
			'HTTP_X_ORIGINAL_FORWARDED_FOR' => 'X-Original-Forwarded-For',
		);
		$found = array();
		foreach ( $known as $key => $name ) {
			if ( ! empty( $_SERVER[ $key ] ) ) {
				$found[] = $name;
			}
		}
		return $found;
	}

	/**
	 * Trusted proxy addresses and ranges (CIDR).
	 *
	 * @return string[]
	 */
	public static function trustedProxies(): array {
		$list = self::LOOPBACK;
		if ( defined( 'RTBP_TRUSTED_PROXIES' ) ) {
			$extra = RTBP_TRUSTED_PROXIES;
			$extra = is_array( $extra ) ? $extra : explode( ',', (string) $extra );
			$list  = array_merge( $list, $extra );
		}

		/**
		 * Filters the proxies whose `X-Forwarded-For` header is trusted for
		 * the visitor's address (rate limits, holds, the activity log).
		 *
		 * @param string[] $list IP addresses or CIDR ranges, e.g. '10.0.0.0/8'.
		 */
		$list = (array) apply_filters( 'rtbp_trusted_proxies', $list );

		return array_values( array_filter( array_map( static fn( $item ) => trim( (string) $item ), $list ) ) );
	}

	/**
	 * Whether an address is one of the entries (an address or a CIDR range).
	 *
	 * @param string   $ip      Address.
	 * @param string[] $entries Addresses or ranges.
	 * @return bool
	 */
	public static function matches( string $ip, array $entries ): bool {
		$packed = inet_pton( $ip );
		if ( false === $packed ) {
			return false;
		}
		foreach ( $entries as $entry ) {
			[ $net, $bits ] = array_pad( explode( '/', $entry, 2 ), 2, null );
			$range          = filter_var( $net, FILTER_VALIDATE_IP ) ? inet_pton( $net ) : false;
			if ( false === $range || strlen( $range ) !== strlen( $packed ) ) {
				continue;
			}
			$max  = strlen( $packed ) * 8;
			$bits = null === $bits ? $max : (int) $bits;
			if ( $bits < 0 || $bits > $max ) {
				continue;
			}
			$bytes = intdiv( $bits, 8 );
			if ( substr( $packed, 0, $bytes ) !== substr( $range, 0, $bytes ) ) {
				continue;
			}
			$rest = $bits % 8;
			if ( 0 === $rest ) {
				return true;
			}
			$mask = ( 0xFF << ( 8 - $rest ) ) & 0xFF;
			if ( ( ord( $packed[ $bytes ] ) & $mask ) === ( ord( $range[ $bytes ] ) & $mask ) ) {
				return true;
			}
		}
		return false;
	}
}
