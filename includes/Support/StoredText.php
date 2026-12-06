<?php
/**
 * Translate text that was saved in English (an activity entry, a pay line
 * label) into the reader's language.
 *
 * @package RadiusTheme\RadiusHotelBooking\Support
 */

namespace RadiusTheme\RadiusHotelBooking\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Saved text is not a gettext call: every original was written as a literal
 * `__( '…', 'radius-hotel-booking' )` where it was made, and that is what the
 * `.pot` extracts. Showing it later in another language only looks the
 * original up in the loaded catalogue, through the same API and filters
 * `__()` uses, so translation plugins still apply. Nothing is extracted from
 * here, and the result is plain text the caller escapes.
 */
class StoredText {

	/**
	 * The catalogue's translation of a saved original, or the original.
	 *
	 * @param string $text    Saved English original.
	 * @param string $domain  Text domain it was written in.
	 * @param string $context Gettext context, '' for none.
	 * @return string
	 */
	public static function translate( string $text, string $domain, string $context = '' ): string {
		if ( '' === $text ) {
			return $text;
		}
		$catalogue = get_translations_for_domain( $domain );
		if ( '' === $context ) {
			$out = $catalogue->translate( $text );
			// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress' own gettext filters, as __() applies them.
			$out = apply_filters( 'gettext', $out, $text, $domain );
			return (string) apply_filters( "gettext_{$domain}", $out, $text, $domain );
		}
		$out = $catalogue->translate( $text, $context );
		$out = apply_filters( 'gettext_with_context', $out, $text, $context, $domain );
		return (string) apply_filters( "gettext_with_context_{$domain}", $out, $text, $context, $domain );
		// phpcs:enable
	}

	/**
	 * The singular or plural form, for a number, of a saved original.
	 *
	 * @param string $single  Saved English singular.
	 * @param string $plural  Saved English plural.
	 * @param int    $number  Number deciding the form.
	 * @param string $domain  Text domain.
	 * @param string $context Gettext context, '' for none.
	 * @return string
	 */
	public static function translatePlural( string $single, string $plural, int $number, string $domain, string $context = '' ): string {
		$catalogue = get_translations_for_domain( $domain );
		// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress' own gettext filters, as _n() applies them.
		if ( '' === $context ) {
			$out = $catalogue->translate_plural( $single, $plural, $number );
			$out = apply_filters( 'ngettext', $out, $single, $plural, $number, $domain );
			return (string) apply_filters( "ngettext_{$domain}", $out, $single, $plural, $number, $domain );
		}
		$out = $catalogue->translate_plural( $single, $plural, $number, $context );
		$out = apply_filters( 'ngettext_with_context', $out, $single, $plural, $number, $context, $domain );
		return (string) apply_filters( "ngettext_with_context_{$domain}", $out, $single, $plural, $number, $context, $domain );
		// phpcs:enable
	}
}
