<?php
/**
 * Hotel content (room type names, descriptions, amenities, rate plans) in
 * the reader's language, translated with a translation tool such as Loco.
 *
 * @package RadiusTheme\RadiusHotelBooking\Support
 */

namespace RadiusTheme\RadiusHotelBooking\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Text the hotel types is saved once, in one language. Gettext tools only
 * see strings written in code, so this gives that text its own text domain,
 * `radius-hotel-booking-content`:
 *
 * - a template (`wp-content/languages/plugins/radius-hotel-booking-content.pot`)
 *   lists every room type name, short description and description, rate
 *   plan name and tag, amenity and amenity section; it is rebuilt when
 *   Loco Translate opens the plugin, so it is always current;
 * - Loco lists it as a second translation set of the plugin;
 * - the dashboard's Translations screen (System → Translations) saves
 *   translations in the `rtbp_content_translations` option; they come first;
 * - text shown to guests goes through text(), so a translation saved for the
 *   reader's language replaces it. Without one, the text shows as typed.
 *
 * Edit forms never use it: what is saved stays what was typed.
 */
final class ContentText {

	/**
	 * The text domain of hotel content.
	 */
	public const DOMAIN = 'radius-hotel-booking-content';

	/**
	 * Contexts, one per kind of text (Loco shows them next to each string).
	 */
	public const TYPE_NAME        = 'room type name';
	public const TYPE_SHORT       = 'room type short description';
	public const TYPE_DESCRIPTION = 'room type description';
	public const PLAN_NAME        = 'rate plan name';
	public const PLAN_FEATURE     = 'rate plan tag';
	public const AMENITY          = 'amenity';
	public const SECTION          = 'amenity section';
	public const FLOOR            = 'floor name';
	public const PLAN_POLICY      = 'rate plan policy';
	public const PLAN_RULES       = 'rate plan check-in rules';

	/**
	 * Option holding translations saved on the dashboard:
	 * locale => key => `{ t: translation, s: source text, c: context }`.
	 */
	public const OPTION = 'rtbp_content_translations';

	/**
	 * Option holding the language each text is typed in, where it is not the
	 * site language: key => locale.
	 */
	public const SOURCES_OPTION = 'rtbp_content_sources';

	/**
	 * Longest translation kept (characters).
	 */
	private const MAX_LENGTH = 10000;

	/**
	 * Saved translations of the current request, by locale.
	 *
	 * @var array<string, array>|null
	 */
	private static ?array $saved = null;

	/**
	 * Typed-in languages of the current request (key => locale).
	 *
	 * @var array<string, string>|null
	 */
	private static ?array $sources = null;

	/**
	 * The locale the domain is loaded for ('' = not loaded yet).
	 *
	 * @var string
	 */
	private static string $loaded = '';

	/**
	 * Hook in: Loco's translation set, and a reload when the language changes.
	 */
	public static function init(): void {
		add_action( 'loco_bundle_configured', array( self::class, 'loco' ) );
		add_action(
			'change_locale',
			static function () {
				self::$loaded = '';
			}
		);
	}

	/**
	 * One piece of hotel content in the reader's language.
	 *
	 * @param string $text    Text as saved.
	 * @param string $context One of the context constants.
	 * @return string
	 */
	public static function text( string $text, string $context ): string {
		$text = self::normalise( $text );
		if ( '' === trim( $text ) ) {
			return $text;
		}
		// In the language it is typed in, it shows as typed.
		$locale = determine_locale();
		$key    = self::key( $context, $text );
		if ( self::sourceOf( $key ) === $locale ) {
			return $text;
		}
		// A translation saved on the dashboard first, then a translation file (Loco).
		$saved = self::saved()[ $locale ][ $key ]['t'] ?? '';
		if ( is_string( $saved ) && '' !== $saved ) {
			return $saved;
		}
		self::load();
		// Hotel content is data, not code strings: look it up in its own catalogue (no gettext call with a variable).
		return StoredText::translate( $text, self::DOMAIN, $context );
	}

	/**
	 * Each item of a list of hotel content in the reader's language.
	 *
	 * @param array  $items   Texts.
	 * @param string $context Context.
	 * @return string[]
	 */
	public static function list( array $items, string $context ): array {
		return array_map( static fn( $item ) => self::text( (string) $item, $context ), array_values( $items ) );
	}

	/**
	 * The language the hotel types its content in by default: the site
	 * language (Settings → General), not the language of the current request.
	 * One text can be marked as typed in another language (sourceOf()).
	 *
	 * @return string Locale.
	 */
	public static function sourceLocale(): string {
		$site = (string) get_option( 'WPLANG', '' );
		if ( '' === $site && is_multisite() ) {
			$site = (string) get_site_option( 'WPLANG', '' );
		}
		/**
		 * Filters the language the hotel's content (room types, rate plans,
		 * amenities) is typed in unless a text is marked otherwise.
		 *
		 * @param string $locale Locale.
		 */
		return (string) apply_filters( 'rtbp_content_source_language', '' !== $site ? $site : 'en_US' );
	}

	/**
	 * The key of one piece of content.
	 *
	 * @param string $context Context.
	 * @param string $text    Text (normalised).
	 * @return string
	 */
	public static function key( string $context, string $text ): string {
		return md5( $context . "\x04" . $text );
	}

	/**
	 * The key of a text as typed (normalised the way it is stored).
	 *
	 * @param string $context Context.
	 * @param string $text    Text.
	 * @return string
	 */
	public static function keyOf( string $context, string $text ): string {
		return self::key( $context, self::normalise( $text ) );
	}

	/**
	 * The language one text is typed in.
	 *
	 * @param string $key Key (key()).
	 * @return string Locale.
	 */
	public static function sourceOf( string $key ): string {
		if ( null === self::$sources ) {
			$value         = get_option( self::SOURCES_OPTION, array() );
			self::$sources = is_array( $value ) ? $value : array();
		}
		$locale = self::$sources[ $key ] ?? '';
		return is_string( $locale ) && '' !== $locale ? $locale : self::sourceLocale();
	}

	/**
	 * Translations saved on the dashboard.
	 *
	 * @return array<string, array> Locale => key => entry.
	 */
	private static function saved(): array {
		if ( null === self::$saved ) {
			$value       = get_option( self::OPTION, array() );
			self::$saved = is_array( $value ) ? $value : array();
		}
		return self::$saved;
	}

	/**
	 * Everything the Translations screen shows: each piece of content with
	 * its translation per language.
	 *
	 * @param string[] $locales Languages offered.
	 * @return array[] `{ key, context, text, source, translations: { locale: string } }`.
	 */
	public static function catalogue( array $locales ): array {
		$saved = self::saved();
		$out   = array();
		foreach ( self::strings() as $pair ) {
			list( $context, $text ) = $pair;
			$key                    = self::key( $context, $text );
			$translations           = array();
			foreach ( $locales as $locale ) {
				$translations[ $locale ] = (string) ( $saved[ $locale ][ $key ]['t'] ?? '' );
			}
			$out[] = array(
				'key'          => $key,
				'context'      => $context,
				'text'         => $text,
				'source'       => self::sourceOf( $key ),
				'translations' => (object) $translations,
			);
		}
		return $out;
	}

	/**
	 * Save translations and typed-in languages. Only keys of current content
	 * are kept, so entries for text since changed or removed go.
	 *
	 * @param array    $translations Locale => key => translation ('' removes it).
	 * @param array    $sources      Key => locale the text is typed in.
	 * @param string[] $locales      Languages offered; anything else is ignored.
	 * @return int How many translations are kept in all.
	 */
	public static function save( array $translations, array $sources, array $locales ): int {
		$current = array();
		foreach ( self::strings() as $pair ) {
			$current[ self::key( $pair[0], $pair[1] ) ] = $pair;
		}

		// Typed-in languages first: they decide which translations are needed.
		self::sourceOf( '' );
		$typed = array();
		foreach ( (array) self::$sources as $key => $locale ) {
			if ( isset( $current[ $key ] ) ) {
				$typed[ $key ] = $locale;
			}
		}
		$default = self::sourceLocale();
		foreach ( $sources as $key => $locale ) {
			$key = (string) $key;
			if ( ! isset( $current[ $key ] ) || ! is_string( $locale ) || ! in_array( $locale, $locales, true ) ) {
				continue;
			}
			if ( $default === $locale ) {
				unset( $typed[ $key ] );
			} else {
				$typed[ $key ] = $locale;
			}
		}
		update_option( self::SOURCES_OPTION, $typed, false );
		self::$sources = $typed;

		$saved = array();
		foreach ( self::saved() as $locale => $entries ) {
			foreach ( (array) $entries as $key => $entry ) {
				if ( isset( $current[ $key ] ) ) {
					$saved[ $locale ][ $key ] = $entry;
				}
			}
		}
		foreach ( $translations as $locale => $entries ) {
			$locale = (string) $locale;
			if ( ! in_array( $locale, $locales, true ) || ! is_array( $entries ) ) {
				continue;
			}
			foreach ( $entries as $key => $value ) {
				$key = (string) $key;
				if ( ! isset( $current[ $key ] ) || ! is_scalar( $value ) ) {
					continue;
				}
				list( $context, $text ) = $current[ $key ];
				$value                  = self::clean( (string) $value, $context );
				if ( '' === $value ) {
					unset( $saved[ $locale ][ $key ] );
					continue;
				}
				$saved[ $locale ][ $key ] = array(
					't' => $value,
					's' => $text,
					'c' => $context,
				);
			}
		}
		// A text needs no translation into the language it is typed in.
		$count = 0;
		foreach ( $saved as $locale => $entries ) {
			foreach ( array_keys( $entries ) as $key ) {
				if ( self::sourceOf( (string) $key ) === $locale ) {
					unset( $saved[ $locale ][ $key ] );
				}
			}
			if ( empty( $saved[ $locale ] ) ) {
				unset( $saved[ $locale ] );
				continue;
			}
			$count += count( $saved[ $locale ] );
		}
		update_option( self::OPTION, $saved, false );
		self::$saved = $saved;
		return $count;
	}

	/**
	 * A list column as saved (the model stores JSON or, for older rows, PHP
	 * serialisation). Objects are never built from it.
	 *
	 * @param mixed $raw Column value.
	 * @return array
	 */
	private static function listOf( $raw ): array {
		$raw  = (string) $raw;
		$list = json_decode( $raw, true );
		if ( ! is_array( $list ) && is_serialized( $raw ) ) {
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize -- our own column; objects are refused.
			$list = unserialize( $raw, array( 'allowed_classes' => false ) );
		}
		return is_array( $list ) ? $list : array();
	}

	/**
	 * A translation as it may be kept: the same rules as the text it translates.
	 *
	 * @param string $value   Translation.
	 * @param string $context Context.
	 * @return string
	 */
	private static function clean( string $value, string $context ): string {
		$value = self::normalise( mb_substr( $value, 0, self::MAX_LENGTH ) );
		if ( self::TYPE_DESCRIPTION === $context ) {
			return trim( wp_kses_post( $value ) );
		}
		if ( self::PLAN_POLICY === $context ) {
			// The tags a policy itself may use.
			return trim( wp_kses( $value, \RadiusTheme\RadiusHotelBooking\Services\Pricing\RatePlanService::POLICY_TAGS ) );
		}
		if ( self::TYPE_SHORT === $context || self::PLAN_RULES === $context ) {
			return trim( sanitize_textarea_field( $value ) );
		}
		return trim( sanitize_text_field( $value ) );
	}

	/**
	 * Load the domain for the current language: Loco's folder first, then
	 * the system one. Reloaded when the language changes.
	 */
	private static function load(): void {
		$locale = determine_locale();
		if ( self::$loaded === $locale ) {
			return;
		}
		self::$loaded = $locale;
		unload_textdomain( self::DOMAIN, true );
		foreach ( array( WP_LANG_DIR . '/loco/plugins', WP_LANG_DIR . '/plugins' ) as $dir ) {
			$file = $dir . '/' . self::DOMAIN . '-' . $locale . '.mo';
			if ( is_readable( $file ) || is_readable( substr( $file, 0, -3 ) . '.l10n.php' ) ) {
				load_textdomain( self::DOMAIN, $file, $locale );
				return;
			}
		}
	}

	/**
	 * `loco_bundle_configured`: add "Content" to this plugin's translation
	 * sets, with a fresh template.
	 *
	 * @param object $bundle Loco bundle.
	 */
	public static function loco( $bundle ): void {
		if ( ! is_object( $bundle ) || ! method_exists( $bundle, 'getHandle' ) || ! method_exists( $bundle, 'addProject' ) ) {
			return;
		}
		if ( plugin_basename( RADIUS_HOTEL_BOOKING_FILE ) !== $bundle->getHandle() ) {
			return;
		}
		if ( ! class_exists( '\Loco_package_TextDomain' ) || ! class_exists( '\Loco_fs_File' ) ) {
			return;
		}
		$pot = self::refresh();
		if ( '' === $pot ) {
			return;
		}
		$domain  = new \Loco_package_TextDomain( self::DOMAIN );
		$project = $domain->createProject( $bundle, __( 'Radius Hotel Booking – Content', 'radius-hotel-booking' ) );
		$project->setSlug( self::DOMAIN );
		// Loco saves the hotel's translations in the usual language folder; only the template lives in uploads.
		$project->addTargetDirectory( WP_LANG_DIR . '/plugins' );
		$project->setPot( new \Loco_fs_File( $pot ) );
		// The template is built from the hotel's data, never from code.
		$project->setPotLock( true );
		$bundle->addProject( $project );
	}

	/**
	 * The folder of the template: `uploads/radius-hotel-booking/languages`,
	 * found at runtime, with the deny-all guards of the plugin's uploads.
	 *
	 * @return string Absolute folder ('' when uploads are not available).
	 */
	public static function templateDir(): string {
		$uploads = wp_upload_dir( null, false );
		if ( ! empty( $uploads['error'] ) || empty( $uploads['basedir'] ) ) {
			return '';
		}
		return trailingslashit( $uploads['basedir'] ) . 'radius-hotel-booking/languages';
	}

	/**
	 * Write the template when its strings changed (only when Loco Translate
	 * opens the plugin).
	 *
	 * @return string Template path ('' when it cannot be written).
	 */
	public static function refresh(): string {
		$dir = self::templateDir();
		if ( '' === $dir ) {
			return '';
		}
		try {
			\RadiusTheme\RadiusHotelBooking\Storage\ProtectedFiles::ensure_protected_dir( $dir );
		} catch ( \RuntimeException $e ) {
			return '';
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		if ( ! WP_Filesystem() ) {
			return '';
		}
		global $wp_filesystem;
		$file = $dir . '/' . self::DOMAIN . '.pot';
		$pot  = self::pot( self::strings() );
		if ( ! $wp_filesystem->exists( $file ) || (string) $wp_filesystem->get_contents( $file ) !== $pot ) {
			if ( ! $wp_filesystem->put_contents( $file, $pot, FS_CHMOD_FILE ) ) {
				return '';
			}
		}
		return $file;
	}

	/**
	 * Every piece of hotel content, as [ context, text ] pairs, without repeats.
	 *
	 * @return array[]
	 */
	public static function strings(): array {
		global $wpdb;
		$out = array();
		$add = static function ( string $context, $text ) use ( &$out ) {
			$text = self::normalise( (string) $text );
			if ( '' !== trim( $text ) ) {
				$out[ $context . "\x04" . $text ] = array( $context, $text );
			}
		};

		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- read once, when the template is rebuilt.
		$types = (array) $wpdb->get_results( $wpdb->prepare( 'SELECT name, short_description, description FROM %i WHERE deleted_at IS NULL ORDER BY sort_order, id', rtbp_table( 'room_types' ) ), ARRAY_A );
		$plans = (array) $wpdb->get_results( $wpdb->prepare( 'SELECT name, features, policy, checkin_rules FROM %i WHERE deleted_at IS NULL ORDER BY sort_order, id', rtbp_table( 'rate_plans' ) ), ARRAY_A );
		$secs  = (array) $wpdb->get_col( $wpdb->prepare( 'SELECT name FROM %i ORDER BY sort_order, id', rtbp_table( 'amenity_sections' ) ) );
		$items = (array) $wpdb->get_col( $wpdb->prepare( 'SELECT name FROM %i ORDER BY sort_order, id', rtbp_table( 'amenities' ) ) );
		$levels = (array) $wpdb->get_col( $wpdb->prepare( 'SELECT name FROM %i ORDER BY sort_order, id', rtbp_table( 'floors' ) ) );
		// phpcs:enable

		foreach ( $types as $type ) {
			$add( self::TYPE_NAME, $type['name'] );
			$add( self::TYPE_SHORT, $type['short_description'] );
			$add( self::TYPE_DESCRIPTION, $type['description'] );
		}
		foreach ( $plans as $plan ) {
			$add( self::PLAN_NAME, $plan['name'] );
			$add( self::PLAN_POLICY, $plan['policy'] ?? '' );
			$add( self::PLAN_RULES, $plan['checkin_rules'] ?? '' );
			$features = self::listOf( $plan['features'] ?? '' );
			foreach ( is_array( $features ) ? $features : array() as $feature ) {
				if ( is_scalar( $feature ) ) {
					$add( self::PLAN_FEATURE, $feature );
				}
			}
		}
		foreach ( $secs as $name ) {
			$add( self::SECTION, $name );
		}
		foreach ( $levels as $name ) {
			$add( self::FLOOR, $name );
		}
		foreach ( $items as $name ) {
			$add( self::AMENITY, $name );
		}

		/**
		 * Filters the extra hotel text an add-on offers for translation (Pro's
		 * expense categories, for example). Each pair's context must not be one
		 * of this class's own; the add-on shows the translation with text().
		 * A pair left out here loses its translations at the next save.
		 *
		 * @param array[] $pairs [ context, text ] pairs.
		 */
		$extra = apply_filters( 'rtbp_content_strings', array() );
		foreach ( is_array( $extra ) ? $extra : array() as $pair ) {
			if ( is_array( $pair ) && is_string( $pair[0] ?? null ) && is_scalar( $pair[1] ?? null ) && '' !== trim( $pair[0] ) ) {
				$add( mb_substr( $pair[0], 0, 100 ), mb_substr( (string) $pair[1], 0, self::MAX_LENGTH ) );
			}
		}
		return array_values( $out );
	}

	/**
	 * The template text.
	 *
	 * @param array[] $strings [ context, text ] pairs.
	 * @return string
	 */
	private static function pot( array $strings ): string {
		$pot = "msgid \"\"\nmsgstr \"\"\n"
			. "\"Project-Id-Version: Radius Hotel Booking content\\n\"\n"
			. "\"MIME-Version: 1.0\\n\"\n"
			. "\"Content-Type: text/plain; charset=UTF-8\\n\"\n"
			. "\"Content-Transfer-Encoding: 8bit\\n\"\n"
			. '"X-Domain: ' . self::DOMAIN . "\\n\"\n";
		foreach ( $strings as $pair ) {
			$pot .= "\nmsgctxt " . self::quote( $pair[0] ) . "\nmsgid " . self::quote( $pair[1] ) . "\nmsgstr \"\"\n";
		}
		return $pot;
	}

	/**
	 * A string as a PO value (multi-line when it has line breaks).
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function quote( string $text ): string {
		$text = str_replace( array( '\\', '"', "\t" ), array( '\\\\', '\\"', '\\t' ), $text );
		if ( false === strpos( $text, "\n" ) ) {
			return '"' . $text . '"';
		}
		$lines = explode( "\n", $text );
		$last  = count( $lines ) - 1;
		$out   = '""';
		foreach ( $lines as $i => $line ) {
			$out .= "\n\"" . $line . ( $i < $last ? '\\n' : '' ) . '"';
		}
		return $out;
	}

	/**
	 * One line-break style, so the saved text and the template match.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function normalise( string $text ): string {
		return str_replace( array( "\r\n", "\r" ), "\n", $text );
	}
}
