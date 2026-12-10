<?php
/**
 * Settings → Payments and Settings → Invoices (M05).
 *
 * @package RadiusTheme\RadiusHotelBooking\Settings
 */

namespace RadiusTheme\RadiusHotelBooking\Settings;

defined( 'ABSPATH' ) || exit;

use RadiusTheme\RadiusHotelBooking\Support\Icons;
use RadiusTheme\RadiusHotelBooking\Support\StoredText;

/**
 * The payment methods the hotel accepts, with the instructions guests see
 * (17.12, 5.3), and how invoices are numbered and printed (17.13). Hotel
 * name, address, tax and social security numbers and the logo come from General, so
 * they are typed once. Registered by `CoreSettings::register()`.
 */
class PaymentSettings {

	/**
	 * Most payment methods a hotel can list.
	 */
	public const MAX_METHODS = 20;

	/**
	 * Longest short name (the dashboard's abbreviation of a method).
	 */
	public const SHORT_LENGTH = 12;

	/**
	 * Whether a method asks for a reference (the transaction number) when a payment is recorded.
	 */
	public const REFERENCE_RULES = array( 'none', 'optional', 'required' );

	/**
	 * Where an enabled method is offered: `both` (the dashboard and the guests' pages and e-mails)
	 * or `desk` (the dashboard only, e.g. cash taken at reception). Staff always see every enabled
	 * method, since payments are only recorded on the dashboard.
	 */
	public const SHOW_ON = array( 'both', 'desk' );

	/**
	 * Merge tags the instructions may use, replaced per booking.
	 */
	public const MERGE_TAGS = array( '{amount}', '{reference}', '{deadline}', '{hotel_name}' );

	/**
	 * Settings → Payments.
	 *
	 * @return array
	 */
	public static function payments(): array {
		return array(
			// The methods guests may pay with, in display order: `{ key, label, short, instructions, account, reference,
			// reference_label, show_on, enabled }` (17.12); `show_on` is both|desk (SHOW_ON); `short` is the dashboard's abbreviation (OM, Cash), the full label is what
			// guests see; `reference` is whether staff are asked for the transaction number (R3-T3).
			'methods' => array(
				'type'     => 'array',
				'default'  => array( self::class, 'default_methods' ),
				'sanitize' => array( self::class, 'methods' ),
			),
		);
	}

	/**
	 * Settings → Invoices.
	 *
	 * @return array
	 */
	public static function invoices(): array {
		return array(
			// Text before the year in the number: FAC- gives FAC-2026-000001 (5.8).
			'prefix'      => array(
				'type'      => 'string',
				'default'   => 'FAC-',
				'maxLength' => 20,
				'sanitize'  => array( self::class, 'prefix' ),
			),
			// First number of each year's sequence (used when the year's first invoice is issued).
			'startNumber' => array(
				'type'    => 'int',
				'default' => 1,
				'min'     => 1,
				'max'     => 999999,
			),
			// Name of the tax shown on invoices (VAT, TVA …); prices include it.
			'taxLabel'    => array(
				'type'      => 'string',
				'default'   => '',
				'maxLength' => 40,
			),
			// Tax rate in percent included in the prices; 0 = no tax line.
			'taxRate'     => array(
				'type'    => 'float',
				'default' => 0,
				'min'     => 0,
				'max'     => 100,
			),
			// Text at the foot of every invoice and receipt (bank details, legal mentions).
			'footerText'  => array(
				'type'      => 'text',
				'default'   => '',
				'maxLength' => 1000,
			),
		);
	}

	/**
	 * The methods a fresh install offers (the client's four).
	 *
	 * @return array[]
	 */
	public static function default_methods(): array {
		return array(
			array(
				'key'          => 'cash',
				'icon'         => 'banknote',
				'label'        => __( 'Cash at the desk', 'radius-hotel-booking' ),
				'short'        => __( 'Cash', 'radius-hotel-booking' ),
				/* translators: Keep the {…} merge tags as they are. */
				'instructions' => __( 'Pay {amount} in cash at reception, quoting booking {reference}.', 'radius-hotel-booking' ),
				'account'      => '',
				'reference'    => 'none',
				'show_on'      => 'both',
				'enabled'      => true,
			),
			array(
				'key'          => 'card',
				'icon'         => 'credit-card',
				'label'        => __( 'Card at the desk', 'radius-hotel-booking' ),
				'short'        => __( 'Card', 'radius-hotel-booking' ),
				/* translators: Keep the {…} merge tags as they are. */
				'instructions' => __( 'Pay {amount} by card at reception, quoting booking {reference}.', 'radius-hotel-booking' ),
				'account'      => '',
				'show_on'      => 'both',
				'enabled'      => true,
			),
			array(
				'key'          => 'bank_transfer',
				'icon'         => 'landmark',
				'label'        => __( 'Bank transfer', 'radius-hotel-booking' ),
				/* translators: Keep the {…} merge tags as they are. */
				'instructions' => __( 'Transfer {amount} to the account below before {deadline}, with {reference} as the transfer reference.', 'radius-hotel-booking' ),
				'account'      => '',
				'show_on'      => 'both',
				'enabled'      => false,
			),
		);
	}

	/**
	 * Clean the methods list: each needs a label; keys are slugs, unique,
	 * made from the label when missing (a key never changes once saved: the
	 * ledger stores it).
	 *
	 * @param mixed $value Raw list.
	 * @return array|\WP_Error
	 */
	public static function methods( $value ) {
		if ( ! is_array( $value ) ) {
			return new \WP_Error( 'rtbp_invalid_setting', __( 'This value is not valid.', 'radius-hotel-booking' ) );
		}
		if ( count( $value ) > self::MAX_METHODS ) {
			/* translators: %d: most payment methods. */
			return new \WP_Error( 'rtbp_invalid_setting', sprintf( __( 'List at most %d payment methods.', 'radius-hotel-booking' ), self::MAX_METHODS ) );
		}
		$clean = array();
		$keys  = array();
		foreach ( array_values( $value ) as $index => $method ) {
			$method = is_array( $method ) ? $method : array();
			$label  = sanitize_text_field( (string) ( $method['label'] ?? '' ) );
			if ( '' === $label || mb_strlen( $label ) > 60 ) {
				return new \WP_Error(
					'rtbp_invalid_setting',
					/* translators: %d: position of the method in the list. */
					sprintf( __( 'Method %d needs a name of at most 60 characters.', 'radius-hotel-booking' ), $index + 1 )
				);
			}
			$key = sanitize_key( str_replace( '-', '_', (string) ( $method['key'] ?? '' ) ) );
			if ( '' === $key ) {
				$key = sanitize_key( str_replace( '-', '_', sanitize_title( $label ) ) );
			}
			if ( '' === $key ) {
				$key = 'method_' . ( $index + 1 );
			}
			$key = substr( $key, 0, 40 );
			if ( isset( $keys[ $key ] ) ) {
				/* translators: %s: payment method name. */
				return new \WP_Error( 'rtbp_invalid_setting', sprintf( __( '"%s" is listed twice.', 'radius-hotel-booking' ), $label ) );
			}
			$keys[ $key ] = true;
			$clean[]      = array(
				'key'          => $key,
				'label'        => $label,
				'short'        => mb_substr( sanitize_text_field( (string) ( $method['short'] ?? '' ) ), 0, self::SHORT_LENGTH ),
				'icon'         => Icons::clean( $method['icon'] ?? '' ),
				'instructions' => mb_substr( sanitize_textarea_field( (string) ( $method['instructions'] ?? '' ) ), 0, 2000 ),
				'account'      => mb_substr( sanitize_textarea_field( (string) ( $method['account'] ?? '' ) ), 0, 500 ),
				'reference'    => in_array( $method['reference'] ?? '', self::REFERENCE_RULES, true ) ? (string) $method['reference'] : 'optional',
				'reference_label' => mb_substr( sanitize_text_field( (string) ( $method['reference_label'] ?? '' ) ), 0, 40 ),
				'show_on'      => in_array( $method['show_on'] ?? '', self::SHOW_ON, true ) ? (string) $method['show_on'] : 'both',
				'enabled'      => ! empty( $method['enabled'] ) && 'false' !== $method['enabled'],
			);
			/**
			 * One payment method as saved: an add-on keeps and cleans its own keys
			 * (Pro: `receipt_photo`). Unknown keys are dropped otherwise.
			 *
			 * @param array $clean  The method, cleaned.
			 * @param array $method As sent.
			 */
			$filtered = apply_filters( 'rtbp_payment_method_clean', $clean[ count( $clean ) - 1 ], $method );
			if ( is_array( $filtered ) ) {
				// The plugin's own keys stay as cleaned here.
				$clean[ count( $clean ) - 1 ] = array_merge( $filtered, $clean[ count( $clean ) - 1 ] );
			}
		}
		return $clean;
	}

	/**
	 * A method's icon (Lucide name): the one picked in Settings, else a guess
	 * from its key and name, so methods saved before icons existed get one too.
	 *
	 * @param array $method Method.
	 * @return string
	 */
	public static function icon( array $method ): string {
		$icon = Icons::clean( $method['icon'] ?? '' );
		if ( '' !== $icon ) {
			return $icon;
		}
		$words = strtolower( ( $method['key'] ?? '' ) . ' ' . ( $method['label'] ?? '' ) );
		foreach ( array(
			'banknote'    => '/cash|esp[eè]ce/u',
			'credit-card' => '/card|carte/u',
			'landmark'    => '/bank|transfer|virement|wire/u',
			'smartphone'  => '/mobile|money|momo|phone/u',
		) as $guess => $pattern ) {
			if ( preg_match( $pattern, $words ) ) {
				return $guess;
			}
		}
		return 'wallet';
	}

	/**
	 * An invoice prefix: letters, digits, `-`, `/`, `_` and `.` only (it is part of a number).
	 *
	 * @param mixed $value Raw prefix.
	 * @return string|\WP_Error
	 */
	public static function prefix( $value ) {
		$value = trim( (string) $value );
		if ( mb_strlen( $value ) > 20 || ! preg_match( '#^[A-Za-z0-9/_.\-]*$#', $value ) ) {
			return new \WP_Error( 'rtbp_invalid_setting', __( 'Use up to 20 letters, digits and - / _ . only.', 'radius-hotel-booking' ) );
		}
		return $value;
	}

	/**
	 * The enabled methods, in order: what staff may record a payment with (the record dialog,
	 * *Paid now*, reports, the cash register). Guests get guest_methods().
	 *
	 * @return array[]
	 */
	public static function enabled_methods(): array {
		$methods = rtbp_setting( 'payments', 'methods', array() );
		return array_values( array_filter( is_array( $methods ) ? $methods : array(), static fn( $method ) => is_array( $method ) && ! empty( $method['enabled'] ) ) );
	}

	/**
	 * The enabled methods guests are told about (the confirmation page and e-mails): every
	 * enabled one except those offered on the dashboard only. A method saved before the
	 * choice existed is offered on both.
	 *
	 * @return array[]
	 */
	public static function guest_methods(): array {
		return array_values( array_filter( self::enabled_methods(), static fn( $method ) => 'desk' !== ( $method['show_on'] ?? 'both' ) ) );
	}

	/**
	 * A saved method text in the reader's language when it is still one of the
	 * plugin's English defaults. Settings keep the defaults as plain text in the
	 * language active when they were first saved, so a site set up in English
	 * shows "Bank transfer" to a French user; a text the hotel typed is kept as
	 * it is. Add-ons add their own defaults on `rtbp_payment_default_texts`
	 * (`English text => translated text`).
	 *
	 * @param string $text Saved text.
	 * @return string
	 */
	public static function display_text( string $text ): string {
		// Per language: a guest's page or e-mail may switch it (GuestLanguage).
		static $cache = array();
		$locale = determine_locale();
		if ( ! isset( $cache[ $locale ] ) ) {
			$known            = apply_filters(
				'rtbp_payment_default_texts',
				array(
					'Cash at the desk' => __( 'Cash at the desk', 'radius-hotel-booking' ),
					'Cash'             => __( 'Cash', 'radius-hotel-booking' ),
					'Card at the desk' => __( 'Card at the desk', 'radius-hotel-booking' ),
					'Card'             => __( 'Card', 'radius-hotel-booking' ),
					'Bank transfer'    => __( 'Bank transfer', 'radius-hotel-booking' ),
					'Reference'        => __( 'Reference', 'radius-hotel-booking' ),
				)
			);
			$cache[ $locale ] = is_array( $known ) ? $known : array();
		}
		$known = $cache[ $locale ];
		return isset( $known[ $text ] ) && is_string( $known[ $text ] ) ? $known[ $text ] : $text;
	}

	/**
	 * A method's saved payment instructions in the reader's language when they
	 * are still a default written in code (saved as English text): the
	 * original is looked up in each text domain listed on
	 * `rtbp_payment_text_domains` (this plugin's; an add-on adds its own for
	 * the defaults it ships). Instructions the hotel typed are kept as typed.
	 *
	 * @param string $text Saved instructions.
	 * @return string
	 */
	public static function display_instructions( string $text ): string {
		if ( '' === trim( $text ) ) {
			return $text;
		}
		/**
		 * Filters the text domains whose catalogues may hold a saved payment
		 * instruction's original.
		 *
		 * @param string[] $domains Text domains.
		 */
		foreach ( (array) apply_filters( 'rtbp_payment_text_domains', array( 'radius-hotel-booking' ) ) as $domain ) {
			$translated = StoredText::translate( $text, (string) $domain );
			if ( $translated !== $text ) {
				return $translated;
			}
		}
		return $text;
	}

	/**
	 * Whether a method asks staff for a reference, and under what name (R3-T3).
	 * A method saved before the rule existed asks for an optional one.
	 *
	 * @param string $key Method key.
	 * @return array{rule: string, label: string} `rule`: none|optional|required.
	 */
	public static function reference_rule( string $key ): array {
		foreach ( (array) rtbp_setting( 'payments', 'methods', array() ) as $method ) {
			if ( ( $method['key'] ?? '' ) === $key ) {
				$rule  = (string) ( $method['reference'] ?? '' );
				$label = trim( (string) ( $method['reference_label'] ?? '' ) );
				return array(
					'rule'  => in_array( $rule, self::REFERENCE_RULES, true ) ? $rule : 'optional',
					'label' => '' !== $label ? self::display_text( $label ) : __( 'Reference', 'radius-hotel-booking' ),
				);
			}
		}
		return array(
			'rule'  => 'optional',
			'label' => __( 'Reference', 'radius-hotel-booking' ),
		);
	}

	/**
	 * A method as the record dialogs need it: key, name and its reference rule.
	 *
	 * @param array $method Method.
	 * @return array{key: string, label: string, reference: string, reference_label: string}
	 */
	public static function method_for_desk( array $method ): array {
		$rule = self::reference_rule( (string) $method['key'] );
		$desk = array(
			'key'             => (string) $method['key'],
			'label'           => self::display_text( (string) $method['label'] ),
			'reference'       => $rule['rule'],
			'reference_label' => $rule['label'],
		);
		/**
		 * A method as the record dialogs get it: an add-on adds its own rule (Pro: `receipt_photo`).
		 *
		 * @param array $desk   `{ key, label, reference, reference_label }`.
		 * @param array $method The saved method.
		 */
		$filtered = apply_filters( 'rtbp_payment_method_for_desk', $desk, $method );
		return is_array( $filtered ) ? array_merge( $filtered, $desk ) : $desk;
	}

	/**
	 * A method's name from its key. When the method was removed since, a
	 * built-in method (cash, card, bank transfer) keeps its translated name;
	 * any other key is shown as it is.
	 *
	 * @param string $key   Method key.
	 * @param bool   $short The short name when it has one (the dashboard); guests get the full name.
	 * @return string
	 */
	public static function method_label( string $key, bool $short = false ): string {
		$pick = static function ( array $method ) use ( $short ): string {
			return self::display_text( $short && '' !== (string) ( $method['short'] ?? '' ) ? (string) $method['short'] : (string) ( $method['label'] ?? '' ) );
		};
		foreach ( (array) rtbp_setting( 'payments', 'methods', array() ) as $method ) {
			if ( is_array( $method ) && ( $method['key'] ?? '' ) === $key ) {
				return $pick( $method );
			}
		}
		foreach ( self::default_methods() as $method ) {
			if ( $method['key'] === $key ) {
				return $pick( $method );
			}
		}
		return $key;
	}
}
