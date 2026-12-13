<?php
/**
 * E-mails sent after the REST reply.
 *
 * @package RadiusTheme\RadiusHotelBooking\Emails
 */

namespace RadiusTheme\RadiusHotelBooking\Emails;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

/**
 * A slow mail server must not hold the visitor's request open: a booking
 * that waits on SMTP can outlast the host's proxy timeout, which then answers
 * with its own HTML page and the guest is told it failed although it was
 * saved. E-mails triggered during a REST request are therefore collected
 * here and sent on `shutdown`, after the reply has been handed to the
 * client (`fastcgi_finish_request()` on PHP-FPM, `litespeed_finish_request()`
 * on LiteSpeed; elsewhere they still go out, only without the speed-up).
 */
class DeferredEmails {

	/**
	 * Sends waiting for shutdown.
	 *
	 * @var callable[]
	 */
	private static array $queue = array();

	/**
	 * Whether the shutdown hook is registered.
	 *
	 * @var bool
	 */
	private static bool $hooked = false;

	/**
	 * Whether e-mails triggered now should wait for the end of the request:
	 * only during a REST request (not WP-CLI, cron or a page load), and only
	 * while the `rtbp_defer_emails` filter allows it.
	 *
	 * @param object $email The e-mail (BaseEmail) asking.
	 * @return bool
	 */
	public static function enabled( $email ): bool {
		$rest  = function_exists( 'wp_is_serving_rest_request' )
			? wp_is_serving_rest_request()
			: ( defined( 'REST_REQUEST' ) && REST_REQUEST );
		$defer = $rest && ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! wp_doing_cron();

		/**
		 * Whether to send this e-mail after the REST reply instead of during it.
		 *
		 * @param bool   $defer Default: true during a REST request.
		 * @param object $email The e-mail (BaseEmail).
		 */
		return (bool) apply_filters( 'rtbp_defer_emails', $defer, $email );
	}

	/**
	 * Queue one send for the end of the request.
	 *
	 * @param callable $send The send.
	 * @return void
	 */
	public static function add( callable $send ): void {
		self::$queue[] = $send;
		if ( ! self::$hooked ) {
			self::$hooked = true;
			// After WordPress' own wp_ob_end_flush_all (priority 1).
			add_action( 'shutdown', array( self::class, 'flush' ), 5 );
		}
	}

	/**
	 * Hand the reply to the client, then send everything queued.
	 *
	 * @return void
	 */
	public static function flush(): void {
		if ( empty( self::$queue ) ) {
			return;
		}
		ignore_user_abort( true );
		// Every buffer goes out before the connection closes.
		$levels = ob_get_level();
		for ( $i = 0; $i < $levels; $i++ ) {
			ob_end_flush();
		}
		if ( function_exists( 'fastcgi_finish_request' ) ) {
			fastcgi_finish_request();
		} elseif ( function_exists( 'litespeed_finish_request' ) ) {
			litespeed_finish_request();
		}

		$queue       = self::$queue;
		self::$queue = array();
		foreach ( $queue as $send ) {
			try {
				$send();
			} catch ( \Throwable $e ) {
				// One failed e-mail must not stop the others; details only in debug.
				if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
					error_log( 'Radius Hotel Booking e-mail failed: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				}
			}
		}
	}
}
