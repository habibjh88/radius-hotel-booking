<?php
/**
 * Activity sentences in the reader's language.
 *
 * @package RadiusTheme\RadiusHotelBooking\ActivityLog
 */

namespace RadiusTheme\RadiusHotelBooking\ActivityLog;

defined( 'ABSPATH' ) || exit;

/**
 * An activity description is written in the language of whoever acted
 * ("Changed the price of room A1"), so a mixed team reads a mixed log. This
 * keeps, with each new event, the English pattern and values the sentence was
 * built from, so it can be shown again in any reader's language.
 *
 * Emitters stay as they are (`sprintf( __( … ), … )`): while a request runs,
 * the plugin's own translations are noted (translated text → English
 * original); when an event fires, the newest noted pattern that rebuilds the
 * description **exactly** is kept as its recipe. No exact rebuild, no recipe:
 * the stored sentence is then shown as written, as before.
 *
 * Recipe: `{ f, d, c?, p?, n?, a? }` — format (English), text domain,
 * context, plural form and count, and the values (each a string, a number,
 * or a nested recipe for a value that was itself a translated word).
 */
final class ActivityText {

	/**
	 * How many recent translations are remembered.
	 */
	private const BUFFER = 300;

	/**
	 * Recent translations of the plugin's domains, oldest first.
	 *
	 * @var array<int, array>
	 */
	private static array $seen = array();

	/**
	 * Whether the gettext filters are on.
	 *
	 * @var bool
	 */
	private static bool $listening = false;

	/**
	 * Start noting translations (once per request).
	 */
	public static function listen(): void {
		if ( self::$listening ) {
			return;
		}
		self::$listening = true;
		add_filter( 'gettext', array( self::class, 'on_gettext' ), PHP_INT_MAX, 3 );
		add_filter( 'gettext_with_context', array( self::class, 'on_gettext_context' ), PHP_INT_MAX, 4 );
		add_filter( 'ngettext', array( self::class, 'on_ngettext' ), PHP_INT_MAX, 5 );
		add_filter( 'ngettext_with_context', array( self::class, 'on_ngettext_context' ), PHP_INT_MAX, 6 );
	}

	/**
	 * The text domains whose sentences are kept.
	 *
	 * @return string[]
	 */
	private static function domains(): array {
		static $domains = null;
		static $final   = false;
		// Cached only once `init` has run, so add-ons that hook later are included.
		if ( ! $final ) {
			$final = (bool) did_action( 'init' );
			/**
			 * Filters the text domains whose activity sentences are kept for
			 * translation on display. Add-ons add their own.
			 *
			 * @param string[] $domains Text domains.
			 */
			$domains = (array) apply_filters( 'rtbp_activity_text_domains', array( 'radius-hotel-booking', 'radius-hotel-booking-pro' ) );
		}
		return $domains;
	}

	/**
	 * `gettext` filter.
	 *
	 * @param string $translation Translation.
	 * @param string $text        Original.
	 * @param string $domain      Domain.
	 * @return string Unchanged translation.
	 */
	public static function on_gettext( $translation, $text, $domain ) {
		self::note( (string) $translation, array( 'f' => (string) $text ), (string) $domain );
		return $translation;
	}

	/**
	 * `gettext_with_context` filter.
	 *
	 * @param string $translation Translation.
	 * @param string $text        Original.
	 * @param string $context     Context.
	 * @param string $domain      Domain.
	 * @return string Unchanged translation.
	 */
	public static function on_gettext_context( $translation, $text, $context, $domain ) {
		self::note(
			(string) $translation,
			array(
				'f' => (string) $text,
				'c' => (string) $context,
			),
			(string) $domain
		);
		return $translation;
	}

	/**
	 * `ngettext` filter.
	 *
	 * @param string $translation Translation.
	 * @param string $single      Singular original.
	 * @param string $plural      Plural original.
	 * @param int    $number      Count.
	 * @param string $domain      Domain.
	 * @return string Unchanged translation.
	 */
	public static function on_ngettext( $translation, $single, $plural, $number, $domain ) {
		self::note(
			(string) $translation,
			array(
				'f' => (string) $single,
				'p' => (string) $plural,
				'n' => (int) $number,
			),
			(string) $domain
		);
		return $translation;
	}

	/**
	 * `ngettext_with_context` filter.
	 *
	 * @param string $translation Translation.
	 * @param string $single      Singular original.
	 * @param string $plural      Plural original.
	 * @param int    $number      Count.
	 * @param string $context     Context.
	 * @param string $domain      Domain.
	 * @return string Unchanged translation.
	 */
	public static function on_ngettext_context( $translation, $single, $plural, $number, $context, $domain ) {
		self::note(
			(string) $translation,
			array(
				'f' => (string) $single,
				'p' => (string) $plural,
				'n' => (int) $number,
				'c' => (string) $context,
			),
			(string) $domain
		);
		return $translation;
	}

	/**
	 * Remember one translation of the plugin's domains.
	 *
	 * @param string $translation Translated text.
	 * @param array  $recipe      Original parts.
	 * @param string $domain      Domain.
	 */
	private static function note( string $translation, array $recipe, string $domain ): void {
		if ( '' === $translation || ! in_array( $domain, self::domains(), true ) ) {
			return;
		}
		$recipe['d']  = $domain;
		self::$seen[] = array( $translation, $recipe );
		$overflow     = count( self::$seen ) - self::BUFFER;
		if ( $overflow > 0 ) {
			self::$seen = array_slice( self::$seen, $overflow );
		}
	}

	/**
	 * The recipe of a description, or null when none rebuilds it exactly.
	 *
	 * @param string $description Description as written.
	 * @return array|null
	 */
	public static function recipe( string $description ): ?array {
		if ( '' === $description || ! self::$seen ) {
			return null;
		}
		for ( $i = count( self::$seen ) - 1; $i >= 0; $i-- ) {
			list( $translated, $recipe ) = self::$seen[ $i ];
			if ( $translated === $description ) {
				return $recipe;
			}
			if ( false === strpos( $translated, '%' ) ) {
				continue;
			}
			$args = self::match( $translated, $description );
			if ( null === $args ) {
				continue;
			}
			$recipe['a'] = array_map( array( self::class, 'value' ), $args );
			return $recipe;
		}
		return null;
	}

	/**
	 * A value: a nested recipe when it is exactly a noted translation
	 * without placeholders (a status, a language name), else itself.
	 *
	 * @param string|int $value Value.
	 * @return mixed
	 */
	private static function value( $value ) {
		if ( is_string( $value ) && '' !== $value ) {
			for ( $i = count( self::$seen ) - 1; $i >= 0; $i-- ) {
				if ( self::$seen[ $i ][0] === $value && false === strpos( $value, '%' ) ) {
					// `v`: the value as written, shown if it cannot be translated.
					return self::$seen[ $i ][1] + array( 'v' => $value );
				}
			}
		}
		return $value;
	}

	/**
	 * The values that turn a translated format into the description, in
	 * argument order, or null when it does not rebuild it exactly.
	 *
	 * @param string $format      Translated format.
	 * @param string $description Description.
	 * @return array|null
	 */
	private static function match( string $format, string $description ): ?array {
		if ( ! preg_match_all( '/%%|%(?:(\d+)\$)?([sd])/', $format, $placeholders, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
			return null;
		}
		$regex  = '';
		$slots  = array();
		$next   = 1;
		$cursor = 0;
		foreach ( $placeholders as $placeholder ) {
			list( $full, $offset ) = $placeholder[0];
			$regex                .= preg_quote( substr( $format, $cursor, $offset - $cursor ), '/' );
			$cursor                = $offset + strlen( $full );
			if ( '%%' === $full ) {
				$regex .= '%';
				continue;
			}
			$position = isset( $placeholder[1] ) && '' !== $placeholder[1][0] ? (int) $placeholder[1][0] : $next++;
			$type     = $placeholder[2][0];
			$slots[]  = array( $position, $type );
			$regex   .= 'd' === $type ? '(-?\d+)' : '(.*?)';
		}
		$regex .= preg_quote( substr( $format, $cursor ), '/' );
		if ( ! $slots || ! preg_match( '/^' . $regex . '$/su', $description, $found ) ) {
			return null;
		}
		$args = array();
		foreach ( $slots as $index => $slot ) {
			list( $position, $type ) = $slot;
			$value                   = $found[ $index + 1 ];
			if ( isset( $args[ $position ] ) && (string) $args[ $position ] !== $value ) {
				return null;
			}
			$args[ $position ] = 'd' === $type ? (int) $value : $value;
		}
		ksort( $args );
		if ( array_keys( $args ) !== range( 1, count( $args ) ) ) {
			return null;
		}
		$args = array_values( $args );
		try {
			$rebuilt = vsprintf( $format, $args );
		} catch ( \Throwable $e ) {
			return null;
		}
		return $rebuilt === $description ? $args : null;
	}

	/**
	 * A recipe as text in the current language.
	 *
	 * @param mixed  $recipe   Recipe.
	 * @param string $fallback Text when the recipe cannot be used.
	 * @return string
	 */
	public static function render( $recipe, string $fallback ): string {
		if ( ! is_array( $recipe ) || ! isset( $recipe['f'], $recipe['d'] ) || ! is_string( $recipe['f'] ) || ! is_string( $recipe['d'] ) ) {
			return $fallback;
		}
		// Only the plugin's own domains: a stored recipe never picks other strings.
		if ( ! in_array( $recipe['d'], self::domains(), true ) ) {
			return $fallback;
		}
		$domain  = $recipe['d'];
		$context = isset( $recipe['c'] ) ? (string) $recipe['c'] : '';
		if ( isset( $recipe['p'] ) ) {
			$number = (int) ( $recipe['n'] ?? 1 );
			// phpcs:disable WordPress.WP.I18n -- re-translating a stored original.
			$format = '' !== $context
				? _nx( $recipe['f'], (string) $recipe['p'], $number, $context, $domain )
				: _n( $recipe['f'], (string) $recipe['p'], $number, $domain );
		} else {
			$format = '' !== $context
				? _x( $recipe['f'], $context, $domain )
				: __( $recipe['f'], $domain );
			// phpcs:enable WordPress.WP.I18n
		}
		$args = array();
		foreach ( (array) ( $recipe['a'] ?? array() ) as $arg ) {
			$args[] = is_array( $arg ) ? self::render( $arg, (string) ( $arg['v'] ?? '' ) ) : ( is_scalar( $arg ) ? $arg : '' );
		}
		if ( ! $args ) {
			return $format;
		}
		try {
			return vsprintf( $format, $args );
		} catch ( \Throwable $e ) {
			return $fallback;
		}
	}
}
