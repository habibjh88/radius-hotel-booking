<?php
/**
 * Express booking on the website booking form: a returning guest proves
 * their phone number with a one-time code, and their details fill the form.
 *
 * @package RadiusTheme\RadiusHotelBooking\Frontend
 */

namespace RadiusTheme\RadiusHotelBooking\Frontend;

use RadiusTheme\RadiusHotelBooking\Emails\EmailSender;
use RadiusTheme\RadiusHotelBooking\Exceptions\DomainException;
use RadiusTheme\RadiusHotelBooking\Models\Guest;
use RadiusTheme\RadiusHotelBooking\Repositories\GuestRepository;
use RadiusTheme\RadiusHotelBooking\Settings\WebsiteSettings;
use RadiusTheme\RadiusHotelBooking\Support\Phone;
use WP_User;

defined( 'ABSPATH' ) || exit;

/**
 * Settings → Guest accounts → Express booking.
 *
 * A phone number alone never shows anyone's details (the legacy
 * `/customer/lookup?phone=` leaked ID numbers): start() sends a 6-digit code
 * to the guest's own e-mail on file — or by SMS, when an add-on answers
 * `rtbp_express_send_code` — and only verify() with that code returns them.
 *
 * - Known means a guest record with that number, else a WordPress account
 *   (GuestAccount::findUserByPhone(): any stored form of the number).
 * - Every valid number gets the same answer (`code_sent`, no hint of where
 *   it went): a known number, a known one that cannot be reached and an
 *   unknown one alike. The last two get a challenge no code opens, so a
 *   wrong code, the lock and the send limit behave the same for all and
 *   nobody can learn which numbers are on file.
 * - Codes are kept hashed for 10 minutes, tied to the visitor's session
 *   cookie, 5 tries; any number typed may ask for 3 codes per 15 minutes
 *   (counted before the lookup), and one guest receives at most 3.
 * - The proof (a token, 1 hour, same session) goes with the booking; the
 *   server then takes every detail the record has from the record and
 *   ignores what the browser sent for it (the phone too), so a value
 *   injected into the read-only fields changes nothing. The document number
 *   never reaches the browser.
 * - Only when an add-on turns the code off (`rtbp_express_require_code`;
 *   the plugin never does), start() answers `recognised` at once: a
 *   masked hint only (`H••• R•••`, `h•••@site.com`, `Passport •••• 4813`)
 *   and an unverified proof that fills the name, e-mail and the document on
 *   file at booking — its number never reaches the browser — but never links
 *   the booking to an account.
 */
class ExpressCheckout {

	/**
	 * Minutes a code is valid.
	 */
	const CODE_MINUTES = 10;

	/**
	 * Wrong codes before the code is dropped.
	 */
	const MAX_TRIES = 5;

	/**
	 * Codes one number may receive per window.
	 */
	const MAX_SENDS = 3;

	/**
	 * Whether the website offers it (Settings → Guest accounts), which needs
	 * the form's phone field (Settings → Website).
	 *
	 * @return bool
	 */
	public static function enabled(): bool {
		return (bool) rtbp_setting( 'accounts', 'expressCheckout', true )
			&& 'hidden' !== WebsiteSettings::guestField( 'phone' );
	}

	/**
	 * Whether a booking form may offer it: the setting, or a booking embed
	 * that turns it on for itself (`[rtbp_booking express="yes"]`) and handed
	 * the browser embedKey(). Either way it needs the form's phone field.
	 *
	 * @param string $embed_key The key from the embed, or ''.
	 * @return bool
	 */
	public static function available( string $embed_key = '' ): bool {
		if ( self::enabled() ) {
			return true;
		}
		return '' !== $embed_key
			&& 'hidden' !== WebsiteSettings::guestField( 'phone' )
			&& hash_equals( self::embedKey(), $embed_key );
	}

	/**
	 * The key a booking embed with `express="yes"` gives the browser, so the
	 * express endpoints answer it while the setting is off. Signed with the
	 * site's salt, so only a page this site rendered can hold it; the same on
	 * every page, so cached pages keep working.
	 *
	 * @return string
	 */
	public static function embedKey(): string {
		return wp_hash( 'rtbp_express_embed', 'nonce' );
	}

	/**
	 * Whether a code proves the phone first: always. A phone number alone
	 * never shows or uses anyone's details.
	 *
	 * @return bool
	 */
	public static function verifies(): bool {
		/**
		 * Filters whether express booking needs the one-time code. Leave it on:
		 * without the code, anyone who types a known phone number is recognised
		 * (masked details) and can book with that guest's details on file. Only
		 * an add-on built for one hotel that accepts this risk turns it off.
		 *
		 * @param bool $require Require the code (default true).
		 */
		return (bool) apply_filters( 'rtbp_express_require_code', true );
	}

	/**
	 * Step 1: the number typed in the popup.
	 *
	 * The number is looked up in E.164 first; when nobody has it, in any
	 * form (Phone::sameNumber()), so a record kept before numbers carried a
	 * country code (`01 92 26 43`) is still found, as the old site did. With
	 * the code on, the answer is the same whether the number is known or not.
	 *
	 * @param string $phone     As typed.
	 * @param string $session   The visitor's session key.
	 * @param string $embed_key The booking embed's key (available()), or ''.
	 * @return array `{ status: 'code_sent', challenge, phone }`, or without verification
	 *               `{ status: 'recognised', token, hint: { name, email, document }, phone }` / `{ status: 'new', phone }`.
	 * @throws DomainException 422 an invalid number, 429 too many codes, 403 off.
	 */
	public static function start( string $phone, string $session, string $embed_key = '' ): array {
		self::assertEnabled( $embed_key );
		$e164   = Phone::toE164( $phone );
		$digits = strlen( preg_replace( '/\D+/', '', $phone ) );
		if ( null === $e164 && ( $digits < 8 || $digits > 15 ) ) {
			$message = __( 'Enter a valid phone number.', 'radius-hotel-booking' );
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( array( 'phone' => $message ), $message );
		}
		// The number in E.164 when it can be placed ('' otherwise: the form keeps its own).
		$e164 = (string) $e164;
		$new  = array(
			'status' => 'new',
			'phone'  => $e164,
		);
		$verifies = self::verifies();

		if ( $verifies ) {
			// One limit for every number typed, counted before anyone is looked up:
			// a known and an unknown number reach it after the same tries, so the
			// 429 tells nothing about who is on file.
			$sends_key = self::sendsKey( '' !== $e164 ? $e164 : 'n:' . preg_replace( '/\D+/', '', $phone ) );
			$sends     = (int) get_transient( $sends_key );
			if ( $sends >= self::MAX_SENDS ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
				throw new DomainException( 'too_many_codes', __( 'Too many codes were asked for this number. Please wait a few minutes, or fill in your details.', 'radius-hotel-booking' ), 429 );
			}
			set_transient( $sends_key, $sends + 1, 15 * MINUTE_IN_SECONDS );
		}

		$target = '' !== $e164 ? self::target( $e164 ) : null;
		if ( ! $target ) {
			$ids    = ( new GuestRepository() )->idsByAnyPhoneForm( $phone );
			$target = $ids ? self::target( $e164, $ids ) : null;
		}

		if ( ! $verifies ) {
			if ( ! $target ) {
				return $new;
			}
			// A record kept without a country code: the number as typed, which matched it.
			return self::recognise( $target, $session, '' !== $target['phone'] ? $target['phone'] : sanitize_text_field( $phone ) );
		}

		// Every valid number gets the same answer: "if we know it, a code is on
		// its way". A number nobody has (or a guest who cannot be reached) gets a
		// challenge that no code opens, so verify() answers it like a wrong code.
		$challenge = bin2hex( random_bytes( 16 ) );
		$state     = array(
			'hash'     => '',
			'session'  => $session,
			'tries'    => 0,
			'guest_id' => 0,
			'user_id'  => 0,
			'phone'    => $e164,
		);
		if ( $target ) {
			// Each guest gets at most MAX_SENDS codes per window, however the number is spelt.
			$guest_key = self::sendsKey( 'target:' . $target['guest_id'] . ':' . $target['user_id'] );
			$guest_n   = (int) get_transient( $guest_key );
			$code      = (string) random_int( 100000, 999999 );
			$sent      = $guest_n < self::MAX_SENDS ? self::send( $code, $target ) : null;
			if ( $sent ) {
				set_transient( $guest_key, $guest_n + 1, 15 * MINUTE_IN_SECONDS );
				$state = array(
					'hash'     => self::hash( $code, $challenge ),
					'session'  => $session,
					'tries'    => 0,
					'guest_id' => $target['guest_id'],
					'user_id'  => $target['user_id'],
					// The guest's own saved number (its E.164) is the one that is proved.
					'phone'    => $target['phone'],
				);
				rtbp_activity(
					'security.express_code_sent',
					self::subject( $target ),
					array(
						/* translators: %s: how the code was sent (e-mail, SMS…). */
						'description' => sprintf( __( 'Sent an express booking code by %s', 'radius-hotel-booking' ), $sent['channel'] ),
					)
				);
			}
		}
		set_transient( self::challengeKey( $challenge ), $state, self::CODE_MINUTES * MINUTE_IN_SECONDS );

		return array(
			'status'    => 'code_sent',
			'challenge' => $challenge,
			'phone'     => $e164,
		);
	}

	/**
	 * Step 2: the code the guest received.
	 *
	 * @param string $challenge From start().
	 * @param string $code      As typed.
	 * @param string $session   The visitor's session key.
	 * @param string $embed_key The booking embed's key (available()), or ''.
	 * @return array `{ token, details }` (GuestAccount::details() shape).
	 * @throws DomainException 422 a wrong code, 410 expired or locked, 403 off.
	 */
	public static function verify( string $challenge, string $code, string $session, string $embed_key = '' ): array {
		self::assertEnabled( $embed_key );
		$key   = self::challengeKey( $challenge );
		$state = preg_match( '/^[a-f0-9]{32}$/', $challenge ) ? get_transient( $key ) : false;
		if ( ! is_array( $state ) || '' === $session || ! hash_equals( (string) $state['session'], $session ) ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw new DomainException( 'code_expired', __( 'This code has expired. Ask for a new one.', 'radius-hotel-booking' ), 410 );
		}

		$code = preg_replace( '/\D+/', '', $code );
		// A challenge for a number nobody has (hash '') never opens: it fails like a wrong code.
		if ( '' === (string) $state['hash'] || ! hash_equals( (string) $state['hash'], self::hash( $code, $challenge ) ) ) {
			++$state['tries'];
			if ( $state['tries'] >= self::MAX_TRIES ) {
				delete_transient( $key );
				if ( (int) $state['guest_id'] || (int) $state['user_id'] ) {
					rtbp_activity( 'security.express_locked', self::subject( $state ), array( 'description' => __( 'Express booking code locked after wrong tries', 'radius-hotel-booking' ) ) );
				}
				// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
				throw new DomainException( 'code_expired', __( 'Too many wrong codes. Ask for a new one.', 'radius-hotel-booking' ), 410 );
			}
			set_transient( $key, $state, self::CODE_MINUTES * MINUTE_IN_SECONDS );
			$message = __( 'This code is not right. Check it and try again.', 'radius-hotel-booking' );
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw DomainException::invalid( array( 'code' => $message ), $message );
		}

		delete_transient( $key );
		$token = self::issueProof( $session, (int) $state['guest_id'], (int) $state['user_id'], true, (string) $state['phone'] );

		$details = self::details( (int) $state['guest_id'], (int) $state['user_id'] );
		// The number just proved, in E.164: an older record may hold `01 92…`,
		// which the form would read in the wrong country.
		if ( '' !== (string) $state['phone'] ) {
			$details['phone'] = (string) $state['phone'];
		}
		return array(
			'token'   => $token,
			'details' => $details,
		);
	}

	/**
	 * A known number without verification: a masked hint and an unverified proof.
	 *
	 * The form shows each detail masked and read-only (`A•••• B•••••`,
	 * `a•••@gmail.com`, `•••• 1142`), the phone in full; the booking takes
	 * them from the record, whatever the browser sends.
	 *
	 * @param array  $target  target().
	 * @param string $session The visitor's session key.
	 * @param string $phone   The number the booking uses (the record's, as proved).
	 * @return array `{ status: 'recognised', token, hint: { name, first_name, last_name, email, document }, phone }`.
	 */
	private static function recognise( array $target, string $session, string $phone ): array {
		$details = self::details( $target['guest_id'], $target['user_id'] );
		rtbp_activity(
			'security.express_recognised',
			self::subject( $target ),
			array( 'description' => __( 'Recognised a guest at express booking without a code', 'radius-hotel-booking' ) )
		);
		/**
		 * Whether a guest recognised by phone alone (no code) sees their name in
		 * full instead of `H••• R•••`. Off by default: anyone who types a phone
		 * number would learn its owner's name and that they stayed here. The
		 * e-mail and the document stay masked either way.
		 *
		 * @param bool $show Show the full name.
		 */
		$name = (bool) apply_filters( 'rtbp_express_show_name', false )
			? static fn( string $value ): string => $value
			: array( self::class, 'maskName' );
		return array(
			'status' => 'recognised',
			'token'  => self::issueProof( $session, $target['guest_id'], $target['user_id'], false, $phone ),
			'hint'   => array(
				'name'       => $name( $target['name'] ),
				'first_name' => $name( $details['first_name'] ),
				'last_name'  => $name( $details['last_name'] ),
				'email'      => '' !== $target['email'] ? self::maskEmail( $target['email'] ) : '',
				// The document on file: its type and last 4 only; the server adds the number at booking.
				'document' => $details['id_on_file']
					? array(
						'id_type' => $details['id_type'],
						'id_hint' => $details['id_hint'],
					)
					: null,
			),
			'phone'  => $phone,
		);
	}

	/**
	 * Store the proof a booking carries (1 hour, this session).
	 *
	 * @param string $session  The visitor's session key.
	 * @param int    $guest_id Guest record (0 = none).
	 * @param int    $user_id  Account (0 = none).
	 * @param bool   $verified Proved with a code.
	 * @param string $phone    The number the booking uses ('' = the record's own).
	 * @return string Token.
	 */
	private static function issueProof( string $session, int $guest_id, int $user_id, bool $verified, string $phone = '' ): string {
		$token = bin2hex( random_bytes( 16 ) );
		set_transient(
			self::proofKey( $token ),
			array(
				'session'  => $session,
				'guest_id' => $guest_id,
				'user_id'  => $user_id,
				'verified' => $verified,
				'phone'    => $phone,
			),
			HOUR_IN_SECONDS
		);
		return $token;
	}

	/**
	 * The record a booking's proof stands for (PublicBookingService).
	 *
	 * @param string $token   From verify() or start() (no code).
	 * @param string $session The visitor's session key.
	 * @return array{ guest: Guest|null, user: WP_User|null, verified: bool, phone: string }|null Null when the proof is missing or not this visitor's.
	 */
	public static function proof( string $token, string $session ): ?array {
		if ( ! preg_match( '/^[a-f0-9]{32}$/', $token ) || '' === $session ) {
			return null;
		}
		$state = get_transient( self::proofKey( $token ) );
		if ( ! is_array( $state ) || ! hash_equals( (string) $state['session'], $session ) ) {
			return null;
		}
		$guest = $state['guest_id'] ? ( new GuestRepository() )->find( (int) $state['guest_id'] ) : null;
		$user  = $state['user_id'] ? get_userdata( (int) $state['user_id'] ) : false;
		return array(
			'guest'    => $guest instanceof Guest ? $guest : null,
			'user'     => $user instanceof WP_User ? $user : null,
			// Older proofs (before the setting) were all verified.
			'verified' => (bool) ( $state['verified'] ?? true ),
			'phone'    => (string) ( $state['phone'] ?? '' ),
		);
	}

	/**
	 * The guest details a record gives the form and the booking: a guest
	 * record first, completed by its account.
	 *
	 * @param Guest|null   $guest Guest record.
	 * @param WP_User|null $user  Account.
	 * @return array{ first_name: string, last_name: string, phone: string, email: string, id_type: string, id_number: string }
	 */
	public static function fields( ?Guest $guest, ?WP_User $user ): array {
		if ( $user ) {
			$fields = GuestAccount::fields( $user );
			if ( ! $guest || (int) $guest->id === (int) ( GuestAccount::guest( $user )->id ?? 0 ) ) {
				return $fields;
			}
		}
		$own = array(
			'first_name' => (string) $guest->first_name,
			'last_name'  => (string) $guest->last_name,
			'phone'      => (string) $guest->phone,
			'email'      => $guest->email_is_placeholder ? '' : (string) $guest->email,
			'id_type'    => (string) $guest->id_type,
			'id_number'  => (string) $guest->id_number,
		);
		if ( isset( $fields ) ) {
			foreach ( $own as $key => $value ) {
				if ( '' === trim( $value ) && 'id_' !== substr( $key, 0, 3 ) ) {
					$own[ $key ] = $fields[ $key ];
				}
			}
		}
		return $own;
	}

	/**
	 * What verify() hands the form: fields() without the document number.
	 *
	 * @param int $guest_id Guest record (0 = none).
	 * @param int $user_id  Account (0 = none).
	 * @return array
	 */
	private static function details( int $guest_id, int $user_id ): array {
		$guest  = $guest_id ? ( new GuestRepository() )->find( $guest_id ) : null;
		$user   = $user_id ? get_userdata( $user_id ) : false;
		$guest  = $guest instanceof Guest ? $guest : null;
		$user   = $user instanceof WP_User ? $user : null;
		$fields = self::fields( $guest, $user );
		$number = preg_replace( '/[^A-Za-z0-9]/', '', $fields['id_number'] );
		return array(
			'first_name' => $fields['first_name'],
			'last_name'  => $fields['last_name'],
			// E.164, like the form stores it (a record's phone may be saved without a code).
			'phone'      => $guest && '' !== (string) $guest->phone_e164 && (string) $guest->phone === $fields['phone']
				? (string) $guest->phone_e164
				: ( Phone::toE164( (string) $fields['phone'] ) ?? $fields['phone'] ),
			'email'      => $fields['email'],
			'id_type'    => $fields['id_type'],
			'id_on_file' => '' !== $number && '' !== $fields['id_type'],
			'id_hint'    => '' !== $number ? '•••• ' . substr( $number, -4 ) : '',
			// A guest record: the booking goes to it as it is (the form locks the details).
			'on_file'    => $guest || ( $user && GuestAccount::guest( $user ) ),
		);
	}

	/**
	 * Who has this number: a guest record (only one), else an account; with
	 * where a code can go.
	 *
	 * @param string     $e164 Number ('' when it could not be placed).
	 * @param int[]|null $ids  The matching guests when already found (any phone form).
	 * @return array|null `{ guest_id, user_id, email, phone, name }`.
	 */
	private static function target( string $e164, ?array $ids = null ): ?array {
		if ( null === $ids ) {
			$rows = ( new GuestRepository() )->duplicates( $e164, Phone::tail( $e164 ), null );
			$ids  = array_values( array_unique( array_map( static fn( $row ) => (int) $row['id'], array_filter( $rows, static fn( $row ) => 'phone' === ( $row['match'] ?? '' ) ) ) ) );
		}
		$guest = 1 === count( $ids ) ? ( new GuestRepository() )->find( $ids[0] ) : null;
		if ( $guest instanceof Guest && Guest::BANNED === (string) $guest->standing ) {
			// Booking is refused anyway; nothing to speed up.
			return null;
		}
		if ( $guest instanceof Guest && '' !== (string) $guest->phone_e164 ) {
			// The number as the guest record holds it.
			$e164 = (string) $guest->phone_e164;
		}
		$user_id = $guest instanceof Guest && (int) $guest->wp_user_id ? (int) $guest->wp_user_id : ( '' !== $e164 ? GuestAccount::findUserByPhone( $e164, true ) : 0 );
		$user    = $user_id ? get_userdata( $user_id ) : false;
		$user    = $user instanceof WP_User ? $user : null;
		if ( ! $guest instanceof Guest && ! $user ) {
			return null;
		}
		$fields = self::fields( $guest instanceof Guest ? $guest : null, $user );
		return array(
			'guest_id' => $guest instanceof Guest ? (int) $guest->id : 0,
			'user_id'  => $user ? (int) $user->ID : 0,
			'email'    => is_email( $fields['email'] ) ? $fields['email'] : '',
			'phone'    => $e164,
			'name'     => trim( $fields['first_name'] . ' ' . $fields['last_name'] ),
		);
	}

	/**
	 * Send the code: an add-on first (SMS…), else the e-mail on file.
	 *
	 * @param string $code   Code.
	 * @param array  $target target().
	 * @return array|null `{ channel, to }` (masked), or null when it could not be sent.
	 */
	private static function send( string $code, array $target ): ?array {
		/**
		 * Send an express booking code another way than e-mail (SMS,
		 * WhatsApp…). Return `[ 'channel' => 'SMS', 'to' => '•••• 56' ]` when
		 * sent; null to let the e-mail (if any) go instead.
		 *
		 * @param array|null $sent   Null.
		 * @param string     $code   The 6-digit code.
		 * @param array      $target `{ guest_id, user_id, email, phone (E.164), name }`.
		 */
		$sent = apply_filters( 'rtbp_express_send_code', null, $code, $target );
		if ( is_array( $sent ) && ! empty( $sent['channel'] ) ) {
			return array(
				'channel' => (string) $sent['channel'],
				'to'      => (string) ( $sent['to'] ?? '' ),
			);
		}
		if ( '' === $target['email'] ) {
			return null;
		}

		$hotel = (string) rtbp_setting( 'general', 'companyName', get_bloginfo( 'name' ) );
		/* translators: 1: the code, 2: hotel name. */
		$subject = sprintf( __( '%1$s is your %2$s booking code', 'radius-hotel-booking' ), $code, $hotel );
		// The plugin's e-mails are HTML (EmailSender).
		$message = '<p>' . esc_html(
			sprintf(
				/* translators: %s: guest name. */
				__( 'Hello %s,', 'radius-hotel-booking' ),
				'' !== $target['name'] ? $target['name'] : __( 'there', 'radius-hotel-booking' )
			)
		) . '</p><p>' . esc_html__( 'Your code to fill in your details on our booking form is:', 'radius-hotel-booking' ) . '</p>'
			. '<p style="font-size:28px;font-weight:700;letter-spacing:6px;">' . esc_html( $code ) . '</p><p>' . esc_html(
				sprintf(
					/* translators: %d: minutes the code is valid. */
					__( 'It is valid for %d minutes. If you did not ask for it, you can ignore this e-mail: nobody can see your details without it.', 'radius-hotel-booking' ),
					self::CODE_MINUTES
				)
			) . '</p>';
		if ( ! EmailSender::send( $target['email'], $subject, $message ) ) {
			return null;
		}
		return array(
			'channel' => __( 'e-mail', 'radius-hotel-booking' ),
			'to'      => self::maskEmail( $target['email'] ),
		);
	}

	/**
	 * `H••• R•••`.
	 *
	 * @param string $name Full name.
	 * @return string
	 */
	private static function maskName( string $name ): string {
		$words = preg_split( '/\s+/u', trim( $name ), -1, PREG_SPLIT_NO_EMPTY );
		return implode( ' ', array_map( static fn( $word ) => mb_substr( $word, 0, 1 ) . '•••', $words ) );
	}

	/**
	 * `a•••@gmail.com`.
	 *
	 * @param string $email E-mail.
	 * @return string
	 */
	private static function maskEmail( string $email ): string {
		list( $local, $domain ) = array_pad( explode( '@', $email, 2 ), 2, '' );
		return mb_substr( $local, 0, 1 ) . '•••@' . $domain;
	}

	/**
	 * The activity subject: the guest record, else the account.
	 *
	 * @param array $target `{ guest_id, user_id }`.
	 * @return array
	 */
	private static function subject( array $target ): array {
		return (int) ( $target['guest_id'] ?? 0 )
			? array(
				'type'  => 'guest',
				'id'    => (int) $target['guest_id'],
				'label' => '',
			)
			: array(
				'type'  => 'user',
				'id'    => (int) ( $target['user_id'] ?? 0 ),
				'label' => '',
			);
	}

	/**
	 * Refuse when Settings → Guest accounts → Express booking is off and the
	 * booking embed did not turn it on for itself.
	 *
	 * @param string $embed_key The key from the embed, or ''.
	 * @return void
	 * @throws DomainException 403.
	 */
	private static function assertEnabled( string $embed_key = '' ): void {
		if ( ! self::available( $embed_key ) ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
			throw new DomainException( 'express_off', __( 'Express booking is not available.', 'radius-hotel-booking' ), 403 );
		}
	}

	/**
	 * The code's hash (never stored as typed).
	 *
	 * @param string $code      Code.
	 * @param string $challenge Challenge.
	 * @return string
	 */
	private static function hash( string $code, string $challenge ): string {
		return hash_hmac( 'sha256', $code, wp_salt( 'nonce' ) . $challenge );
	}

	/**
	 * Transient keys (`rtbp_` prefix: removed with the plugin's data).
	 *
	 * @param string $id Id.
	 * @return string
	 */
	private static function challengeKey( string $id ): string {
		return 'rtbp_xc_' . $id;
	}

	/**
	 * Proof transient key.
	 *
	 * @param string $id Id.
	 * @return string
	 */
	private static function proofKey( string $id ): string {
		return 'rtbp_xp_' . $id;
	}

	/**
	 * Per-number send counter key.
	 *
	 * @param string $e164 Number.
	 * @return string
	 */
	private static function sendsKey( string $e164 ): string {
		return 'rtbp_xs_' . md5( $e164 );
	}
}
