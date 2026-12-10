<?php
/**
 * The language a guest reads the plugin in: the one they picked on the
 * website, or the one their booking was made in.
 *
 * @package RadiusTheme\RadiusHotelBooking\Support
 */

namespace RadiusTheme\RadiusHotelBooking\Support;

use RadiusTheme\RadiusHotelBooking\Models\Booking;
use RadiusTheme\RadiusHotelBooking\Services\Account\UserLanguage;

defined( 'ABSPATH' ) || exit;

/**
 * WordPress shows the front end in the site language. A multilingual plugin
 * that changes the locale itself (WPML, Polylang, TranslatePress) needs
 * nothing from here. A language switcher that only translates in the browser
 * (GTranslate's free widget, Google's website translator) leaves WordPress in
 * the site language; it remembers the choice in the `googtrans` cookie
 * (`/en/fr`). This class reads that choice, or the page's `?rtbp_lang=`, and
 * shows the plugin's own output in that language with its real translations:
 *
 * - the booking page (`?rtbp_booking=`), the guest's invoice and receipts,
 *   the room type page, the embeds (search bar, booking form, room and stay
 *   cards), the public app and the answers to its REST calls
 *   (`X-RTBP-Lang` header);
 * - a web booking keeps the language it was made in (`bookings.locale`), so
 *   its e-mails and documents come out in that language later, whoever
 *   triggers them.
 *
 * Only a language the site offers is used (`rtbp_guest_languages`, by
 * default the dashboard's Language menu). The rest of the site is left alone.
 * Output rendered in a chosen language other than the site's is marked
 * `translate="no"` (the browser translator must not translate it again) and
 * never page-cached (`DONOTCACHEPAGE`), so a cached page is always in the
 * site language.
 */
final class GuestLanguage {

	/**
	 * Query argument that picks the language (the booking page's switcher).
	 */
	public const QUERY_ARG = 'rtbp_lang';

	/**
	 * Header the public app sends with the language its screens are in.
	 */
	public const HEADER = 'HTTP_X_RTBP_LANG';

	/**
	 * Cookie in which GTranslate / Google's website translator keep the choice.
	 */
	private const TRANSLATOR_COOKIE = 'googtrans';

	/**
	 * The plugin's REST namespace, as it appears in a request path.
	 */
	private const REST_PATH = '/radius-hotel-booking/v1/';

	/**
	 * Locales switched to by run()/useLocale(), innermost last.
	 *
	 * @var string[]
	 */
	private static array $stack = array();

	/**
	 * The site's language for this request, read before any switch.
	 *
	 * @var string|null
	 */
	private static ?string $site = null;

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init(): void {
		// After UserLanguage (20): the public app's REST calls answer in its language.
		add_filter( 'determine_locale', array( self::class, 'restLocale' ), 30 );
	}

	/**
	 * Locales offered to guests.
	 *
	 * @return string[]
	 */
	public static function offered(): array {
		static $offered = null;
		if ( null === $offered ) {
			/**
			 * Filters the languages the plugin's guest pages may be shown in
			 * (locales such as fr_FR). Default: the dashboard's Language menu.
			 *
			 * @param string[] $locales Locales.
			 */
			$locales = (array) apply_filters( 'rtbp_guest_languages', array_column( UserLanguage::options(), 'locale' ) );
			$offered = array_values( array_unique( array_filter( array_map( 'strval', $locales ), static fn( $l ) => (bool) preg_match( '/^[a-z]{2,3}(_[A-Za-z0-9]{2,8})*$/', $l ) ) ) );
		}
		return $offered;
	}

	/**
	 * The offered locale a code stands for: `fr`, `fr-FR`, `fr_FR` → fr_FR.
	 *
	 * @param string $code Language code or locale.
	 * @return string Offered locale, or ''.
	 */
	public static function match( string $code ): string {
		$code = str_replace( '-', '_', trim( $code ) );
		if ( '' === $code || ! preg_match( '/^[A-Za-z]{2,3}(_[A-Za-z0-9]{2,8})*$/', $code ) ) {
			return '';
		}
		$offered = self::offered();
		foreach ( $offered as $locale ) {
			if ( 0 === strcasecmp( $locale, $code ) ) {
				return $locale;
			}
		}
		$language = strtolower( strtok( $code, '_' ) );
		foreach ( $offered as $locale ) {
			if ( strtolower( strtok( $locale, '_' ) ) === $language ) {
				return $locale;
			}
		}
		return '';
	}

	/**
	 * The site's language for this request (what WordPress shows without us).
	 *
	 * @return string
	 */
	public static function site(): string {
		if ( null === self::$site ) {
			// Without restLocale() (the app's header is not the site's language).
			self::$site = '';
			self::$site = self::$stack ? (string) get_locale() : (string) determine_locale();
		}
		return self::$site;
	}

	/**
	 * The language the visitor picked: `?rtbp_lang=`, else the translator
	 * cookie. Only an offered one.
	 *
	 * @return string Locale, or ''.
	 */
	public static function requested(): string {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- a display preference, no state change.
		$picked = isset( $_GET[ self::QUERY_ARG ] ) ? self::match( sanitize_text_field( wp_unslash( (string) $_GET[ self::QUERY_ARG ] ) ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( '' === $picked && isset( $_COOKIE[ self::TRANSLATOR_COOKIE ] ) ) {
			// `/en/fr`: from the page's language to the visitor's.
			$value  = sanitize_text_field( wp_unslash( (string) $_COOKIE[ self::TRANSLATOR_COOKIE ] ) );
			$parts  = explode( '/', trim( $value, '/' ) );
			$picked = self::match( (string) end( $parts ) );
		}

		/**
		 * Filters the language a visitor picked (a language switcher that
		 * keeps the choice elsewhere can supply it here).
		 *
		 * @param string $picked Offered locale, or '' when none was picked.
		 */
		$picked = (string) apply_filters( 'rtbp_guest_language_request', $picked );
		return '' !== $picked ? self::match( $picked ) : '';
	}

	/**
	 * The language the public app says its screens are in (`X-RTBP-Lang`).
	 *
	 * @return string Locale, or ''.
	 */
	public static function header(): string {
		return isset( $_SERVER[ self::HEADER ] ) ? self::match( sanitize_text_field( wp_unslash( (string) $_SERVER[ self::HEADER ] ) ) ) : '';
	}

	/**
	 * The visitor's language when it is not the site's: what the plugin's
	 * output on this page is shown in. '' = the site language.
	 *
	 * @return string
	 */
	public static function chosen(): string {
		$picked = self::requested();
		return '' !== $picked && $picked !== self::site() ? $picked : '';
	}

	/**
	 * The language to save on a new web booking: the visitor's choice, else
	 * the language the booking form was shown in.
	 *
	 * @return string Locale, or ''.
	 */
	public static function forNewBooking(): string {
		$picked = self::requested();
		return '' !== $picked ? $picked : self::header();
	}

	/**
	 * The language a booking was made in, if the site still offers it.
	 *
	 * @param Booking|null $booking Booking.
	 * @return string Locale, or '' (the site language).
	 */
	public static function forBooking( ?Booking $booking ): string {
		$saved = $booking ? (string) ( $booking->locale ?? '' ) : '';
		return '' !== $saved ? self::match( $saved ) : '';
	}

	/**
	 * The language of a guest's own page or document: the visitor's choice,
	 * else the booking's.
	 *
	 * @param Booking|null $booking Booking.
	 * @return string Locale, or ''.
	 */
	public static function forGuestPage( ?Booking $booking ): string {
		$picked = self::requested();
		return '' !== $picked ? $picked : self::forBooking( $booking );
	}

	/**
	 * The guest language switched to right now, '' outside a switch. Links
	 * made meanwhile (e-mails, the booking page) carry it.
	 *
	 * @return string
	 */
	public static function active(): string {
		return self::$stack ? (string) end( self::$stack ) : '';
	}

	/**
	 * Run a callback in a language, then switch back.
	 *
	 * @template T
	 * @param string          $locale   Locale ('' = as now).
	 * @param callable(): T   $callback Callback.
	 * @return T
	 */
	public static function run( string $locale, callable $callback ) {
		$restore = self::switchTo( $locale );
		try {
			return $callback();
		} finally {
			if ( $restore ) {
				$restore();
			}
		}
	}

	/**
	 * Run a callback in the visitor's chosen language (the embeds, the
	 * public app's data); output in it is not page-cached.
	 *
	 * @template T
	 * @param callable(): T $callback Callback.
	 * @return T
	 */
	public static function visitor( callable $callback ) {
		$locale = self::chosen();
		if ( '' !== $locale ) {
			self::noPageCache();
		}
		return self::run( $locale, $callback );
	}

	/**
	 * Switch the rest of the request to a language (a page of the plugin's
	 * own that ends the request: the booking page, a guest document, the
	 * room type page).
	 *
	 * @param string $locale Locale ('' = as now).
	 * @return void
	 */
	public static function useLocale( string $locale ): void {
		if ( '' !== $locale && $locale !== self::site() ) {
			self::noPageCache();
		}
		self::switchTo( $locale );
	}

	/**
	 * ` translate="no"` for the root element of output shown in the visitor's
	 * chosen language (the browser translator must leave it alone), else ''.
	 *
	 * @return string Safe attribute markup.
	 */
	public static function rootAttributes(): string {
		$active = self::active();
		return '' !== $active && $active !== self::site() ? ' translate="no"' : '';
	}

	/**
	 * What the public app needs to know (`radius_hotel_booking_site_param.language`).
	 *
	 * @return array{locale: string, site: string, chosen: bool, offered: string[]}
	 */
	public static function siteParams(): array {
		$chosen = self::chosen();
		return array(
			'locale'  => '' !== $chosen ? $chosen : self::site(),
			'site'    => self::site(),
			'chosen'  => '' !== $chosen,
			'offered' => self::offered(),
		);
	}

	/**
	 * The booking page's language links: `{ locale, label, flag, url, current }`.
	 *
	 * @param string $url     The page's address.
	 * @param string $current The language the page is in.
	 * @return array[] Empty when only one language is offered.
	 */
	public static function switcher( string $url, string $current ): array {
		$offered = self::offered();
		if ( count( $offered ) < 2 ) {
			return array();
		}
		$labels = array();
		foreach ( UserLanguage::options() as $option ) {
			$labels[ $option['locale'] ] = $option;
		}
		return array_map(
			static fn( $locale ) => array(
				'locale'  => $locale,
				'label'   => (string) ( $labels[ $locale ]['label'] ?? $locale ),
				'flag'    => (string) ( $labels[ $locale ]['flag'] ?? '' ),
				'url'     => add_query_arg( self::QUERY_ARG, $locale, remove_query_arg( self::QUERY_ARG, $url ) ),
				'current' => $locale === $current,
			),
			$offered
		);
	}

	/**
	 * `determine_locale`: a REST call of the public app answers in the
	 * language its screens are in.
	 *
	 * @param string $locale Locale.
	 * @return string
	 */
	public static function restLocale( $locale ) {
		if ( self::$stack || '' === self::$site || ! isset( $_SERVER[ self::HEADER ] ) ) {
			return $locale;
		}
		$uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only routing hint (?rest_route=…).
		$route = isset( $_GET['rest_route'] ) ? sanitize_text_field( wp_unslash( $_GET['rest_route'] ) ) : '';
		if ( false === strpos( $uri, self::REST_PATH ) && false === strpos( $route, self::REST_PATH ) ) {
			return $locale;
		}
		$wanted = self::header();
		return '' !== $wanted ? $wanted : $locale;
	}

	/**
	 * Switch to a language. WordPress switches only to a language whose core
	 * files are installed (dates then follow too); the plugin's own
	 * translations may be installed without them (Loco, an add-on), so the
	 * request's language is also forced on the plugin's text domains, which
	 * reload just in time.
	 *
	 * @param string $locale Locale.
	 * @return callable|null What switches back, or null when nothing changed.
	 */
	private static function switchTo( string $locale ): ?callable {
		if ( '' === $locale || $locale === determine_locale() ) {
			return null;
		}
		self::site();
		$force = static fn() => $locale;
		// Last: a staff member's own language (UserLanguage) must not win here.
		add_filter( 'determine_locale', $force, PHP_INT_MAX );
		$switched      = function_exists( 'switch_to_locale' ) && switch_to_locale( $locale );
		self::$stack[] = $locale;
		self::reloadDomains();

		// Without a core switch, day and month names come from this plugin's
		// translation (LocaleNames), on a copy put back afterwards.
		$names = null;
		if ( ! $switched && isset( $GLOBALS['wp_locale'] ) && $GLOBALS['wp_locale'] instanceof \WP_Locale ) {
			$names               = $GLOBALS['wp_locale'];
			$GLOBALS['wp_locale'] = clone $names; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- a copy, restored below.
			LocaleNames::fill();
		}

		return static function () use ( $force, $switched, $names ) {
			array_pop( self::$stack );
			remove_filter( 'determine_locale', $force, PHP_INT_MAX );
			if ( $switched ) {
				restore_previous_locale();
			}
			if ( $names ) {
				$GLOBALS['wp_locale'] = $names; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the original, put back.
			}
			self::reloadDomains();
		};
	}

	/**
	 * Drop the loaded catalogues of this plugin family (free, Pro, add-ons,
	 * hotel content), so each reloads in the current language when next used.
	 *
	 * @return void
	 */
	private static function reloadDomains(): void {
		global $l10n;
		foreach ( array_keys( is_array( $l10n ) ? $l10n : array() ) as $domain ) {
			if ( 0 === strpos( (string) $domain, 'radius-hotel-booking' ) ) {
				unload_textdomain( (string) $domain, true );
			}
		}
	}

	/**
	 * Enqueue the small script that follows the visitor's language switcher
	 * (`assets/js/language-watch.js`) on a page showing the plugin's output.
	 *
	 * @return void
	 */
	public static function enqueueWatcher(): void {
		if ( is_admin() || count( self::offered() ) < 2 || wp_script_is( 'rtbp-language-watch', 'enqueued' ) ) {
			return;
		}
		wp_register_script( 'rtbp-language-watch', RADIUS_HOTEL_BOOKING_ASSETS . '/js/language-watch.js', array(), RADIUS_HOTEL_BOOKING_VERSION, true );
		wp_add_inline_script( 'rtbp-language-watch', 'window.rtbpLanguage = ' . wp_json_encode( self::siteParams() ) . ';', 'before' );
		wp_enqueue_script( 'rtbp-language-watch' );
	}

	/**
	 * Keep a page cache from storing this page when the plugin's output on it
	 * is in the visitor's chosen language (the public app is enqueued).
	 *
	 * @return void
	 */
	public static function keepOutOfPageCache(): void {
		if ( '' !== self::chosen() ) {
			self::noPageCache();
		}
	}

	/**
	 * Keep a page cache from storing this page (it is in the visitor's language).
	 *
	 * @return void
	 */
	private static function noPageCache(): void {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- the constant page-cache plugins read.
			define( 'DONOTCACHEPAGE', true );
		}
	}
}
