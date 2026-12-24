<?php
/**
 * What the guest sees about their booking (M05, 5.2, 5.7).
 *
 * @package RadiusTheme\RadiusHotelBooking\Services\Payments
 */

namespace RadiusTheme\RadiusHotelBooking\Services\Payments;

use RadiusTheme\RadiusHotelBooking\Helpers\SettingsHelper;
use RadiusTheme\RadiusHotelBooking\Models\Booking;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingChargeRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\BookingRoomRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\GuestRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\InvoiceRepository;
use RadiusTheme\RadiusHotelBooking\Repositories\PaymentRepository;
use RadiusTheme\RadiusHotelBooking\Services\Booking\BookingTotals;
use RadiusTheme\RadiusHotelBooking\Settings\PaymentSettings;
use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\GuestLanguage;
use RadiusTheme\RadiusHotelBooking\Support\Money;
use RadiusTheme\RadiusHotelBooking\Support\ContentText;

defined( 'ABSPATH' ) || exit;

/**
 * One source for the guest's view of a booking — the confirmation page, its
 * JSON for the booking flow (M04) and the e-mails: the status, the rooms,
 * the money, the deadline, the **payment instructions** of every method the
 * hotel offers (Settings → Payments, merge tags filled in: `{amount}` = the
 * balance, `{reference}` = the booking reference, `{deadline}`,
 * `{hotel_name}`), and the guest's links (the page, the invoice, receipts).
 *
 * The guest reaches all of it with the booking's **public token** (128 bits,
 * set at creation) — no account. Nothing staff-only is exposed: no notes,
 * no identity document, no one else's data.
 */
class GuestBookingView {

	/**
	 * The admin-post action of the guest's documents.
	 */
	public const DOCUMENT_ACTION = 'rtbp_guest_document';

	/**
	 * The query var of the confirmation page.
	 */
	public const QUERY_VAR = 'rtbp_booking';

	/**
	 * A booking from its public token (null when unknown or malformed).
	 *
	 * @param string $token Token.
	 * @return Booking|null
	 */
	public static function byToken( string $token ): ?Booking {
		if ( ! preg_match( '/^[a-f0-9]{32}$/', $token ) ) {
			return null;
		}
		$rows = Booking::query()->where( 'public_token', '=', $token )->limit( 1 )->get();
		return $rows ? Booking::hydrate( $rows[0] ) : null;
	}

	/**
	 * The guest's page for a booking.
	 *
	 * @param Booking $booking Booking.
	 * @return string
	 */
	public static function pageUrl( Booking $booking ): string {
		return add_query_arg(
			array_filter(
				array(
					self::QUERY_VAR            => (string) $booking->public_token,
					// Made in a guest's language (an e-mail, the page itself): opens in it.
					GuestLanguage::QUERY_ARG => GuestLanguage::active(),
				)
			),
			home_url( '/' )
		);
	}

	/**
	 * A guest's document link (the current invoice, or one of their receipts).
	 *
	 * @param Booking $booking Booking.
	 * @param string  $type    invoice|receipt.
	 * @param int     $id      Payment id for a receipt.
	 * @param string  $format  Format.
	 * @return string
	 */
	public static function documentUrl( Booking $booking, string $type, int $id = 0, string $format = 'html' ): string {
		return add_query_arg(
			array_filter(
				array(
					'action' => self::DOCUMENT_ACTION,
					'token'  => (string) $booking->public_token,
					'doc'    => $type,
					'id'     => $id ? $id : null,
					'format' => $format,
					// Linked from a page or e-mail in a guest's language: opens in it.
					GuestLanguage::QUERY_ARG => GuestLanguage::active(),
				)
			),
			admin_url( 'admin-post.php' )
		);
	}

	/**
	 * The payment instructions of the methods offered, filled in for a booking.
	 *
	 * @param Booking $booking Booking.
	 * @return array[] `{ key, label, icon, instructions, account }`.
	 */
	public static function instructions( Booking $booking ): array {
		$due  = max( 0, (float) $booking->balance_due );
		$tags = array(
			'{amount}'     => Money::format( $due ),
			'{reference}'  => (string) $booking->reference,
			'{deadline}'   => $booking->payment_due_at_gmt ? Dates::format( Dates::from_gmt( (string) $booking->payment_due_at_gmt ), 'datetime' ) : __( 'your arrival', 'radius-hotel-booking' ),
			'{hotel_name}' => (string) ( SettingsHelper::get_setting( 'general' )['companyName'] ?? get_bloginfo( 'name' ) ),
		);
		return array_map(
			static fn( $method ) => array(
				'key'          => (string) $method['key'],
				'label'        => PaymentSettings::display_text( (string) $method['label'] ),
				'icon'         => PaymentSettings::icon( $method ),
				'instructions' => strtr( PaymentSettings::display_instructions( (string) $method['instructions'] ), $tags ),
				'account'      => (string) $method['account'],
			),
			PaymentSettings::guest_methods()
		);
	}

	/**
	 * Whether public pages show guest contact details masked (Settings → Accounts).
	 *
	 * @return bool
	 */
	public static function masksContact(): bool {
		return (bool) rtbp_setting( 'accounts', 'maskGuestContact' );
	}

	/**
	 * `alice@gmail.com` → `a•••@gmail.com`.
	 *
	 * @param string $email E-mail.
	 * @return string
	 */
	public static function maskEmail( string $email ): string {
		$at = strrpos( $email, '@' );
		if ( '' === $email || false === $at ) {
			return '' === $email ? '' : '•••';
		}
		return mb_substr( $email, 0, 1 ) . '•••' . substr( $email, $at );
	}

	/**
	 * `+225 07 07 12 34 56` → `•••• 56`.
	 *
	 * @param string $phone Phone.
	 * @return string
	 */
	public static function maskPhone( string $phone ): string {
		$digits = preg_replace( '/\D+/', '', $phone );
		return '' === $digits ? '' : '•••• ' . substr( $digits, -2 );
	}

	/**
	 * `Alice Durand` → `Alice D.` (the first name and the last name's initial).
	 *
	 * @param string $name Full name.
	 * @return string
	 */
	public static function maskName( string $name ): string {
		$parts = preg_split( '/\s+/', trim( $name ) );
		$first = (string) array_shift( $parts );
		$last  = $parts ? (string) end( $parts ) : '';
		return trim( $first . ( '' !== $last ? ' ' . mb_strtoupper( mb_substr( $last, 0, 1 ) ) . '.' : '' ) );
	}

	/**
	 * Mask the `phone` / `email` of a contact block when the setting asks for it.
	 *
	 * @param array|null $contact `{ phone?, email? }`.
	 * @return array|null
	 */
	public static function maskContact( ?array $contact ): ?array {
		if ( ! $contact || ! self::masksContact() ) {
			return $contact;
		}
		if ( isset( $contact['phone'] ) ) {
			$contact['phone'] = self::maskPhone( (string) $contact['phone'] );
		}
		if ( isset( $contact['email'] ) ) {
			$contact['email'] = self::maskEmail( (string) $contact['email'] );
		}
		if ( isset( $contact['name'] ) ) {
			$contact['name'] = self::maskName( (string) $contact['name'] );
		}
		return $contact;
	}

	/**
	 * Everything the guest sees on the confirmation page. The token is the only
	 * key, so the phone and e-mail are left out (the page does not show them).
	 * The name is always in full (client, 2026-12-02); the invoice and receipt
	 * links still follow "Mask guest details on public pages".
	 *
	 * @param Booking $booking Booking.
	 * @return array
	 */
	public static function publicData( Booking $booking ): array {
		$data                = self::data( $booking );
		$data['guest_phone'] = '';
		$data['guest_email'] = '';
		return $data;
	}

	/**
	 * Everything the guest sees.
	 *
	 * @param Booking $booking Booking.
	 * @return array
	 */
	public static function data( Booking $booking ): array {
		$general  = (array) SettingsHelper::get_setting( 'general' );
		$guest    = $booking->guest_id ? ( new GuestRepository() )->find( (int) $booking->guest_id ) : null;
		$invoice  = ( new InvoiceRepository() )->forBooking( (int) $booking->id );
		$rooms    = array();
		foreach ( ( new BookingRoomRepository() )->forBooking( (int) $booking->id ) as $line ) {
			$rooms[] = array(
				'room'      => (string) $line->room_number,
				'rate_plan' => ContentText::text( (string) $line->rate_plan_name, ContentText::PLAN_NAME ),
				'start'     => Dates::to_iso( Dates::from_gmt( (string) $line->start_at_gmt ) ),
				'end'       => Dates::to_iso( Dates::from_gmt( (string) $line->end_at_gmt ) ),
				'status'    => (string) $line->status,
				'charged'   => ! in_array( (string) $line->status, BookingTotals::NOT_CHARGED, true ),
				'total'     => Money::round( (float) $line->total ),
			);
		}
		$receipts = array();
		$payments = array();
		$ledger   = ( new PaymentRepository() )->forBooking( (int) $booking->id );
		$voided   = array();
		foreach ( $ledger as $row ) {
			if ( 'void' === (string) $row->type ) {
				$voided[ (int) $row->voids_payment_id ] = true;
			}
		}
		foreach ( $ledger as $row ) {
			$url = '' !== (string) $row->receipt_no ? self::documentUrl( $booking, 'receipt', (int) $row->id ) : '';
			if ( $url ) {
				$receipts[] = array(
					'number'      => (string) $row->receipt_no,
					'amount'      => Money::round( (float) $row->amount ),
					'received_at' => Dates::to_iso( Dates::from_gmt( (string) $row->received_at_gmt ) ),
					'url'         => $url,
				);
			}
			// What the guest paid and got back, with how (R3-T1); voided entries and internal adjustments left out.
			if ( in_array( (string) $row->type, array( 'payment', 'refund' ), true ) && ! isset( $voided[ (int) $row->id ] ) ) {
				$payments[] = array(
					'type'        => (string) $row->type,
					'amount'      => Money::round( abs( (float) $row->amount ) ),
					'method'      => PaymentSettings::method_label( (string) $row->method ),
					'reference'   => (string) $row->reference,
					'received_at' => Dates::to_iso( Dates::from_gmt( (string) $row->received_at_gmt ) ),
					'receipt_no'  => (string) $row->receipt_no,
					'url'         => $url,
				);
			}
		}
		$due = (float) $booking->balance_due;
		return array(
			'reference'      => (string) $booking->reference,
			'status'         => (string) $booking->status,
			'payment_status' => (string) $booking->payment_status,
			'guest_name'     => $guest ? $guest->fullName() : '',
			// How the hotel reaches them (R3-T2); a placeholder e-mail is not theirs.
			'guest_phone'    => $guest ? (string) $guest->phone : '',
			'guest_email'    => $guest && ! $guest->email_is_placeholder ? (string) $guest->email : '',
			'rooms'          => $rooms,
			// Added up per kind only: what was ordered is on the invoice.
			'charges'        => (float) $booking->charges_total ? ChargeService::bySource( ( new BookingChargeRepository() )->forBooking( (int) $booking->id ) ) : array(),
			'total'          => Money::round( (float) $booking->total ),
			'paid_total'     => Money::round( (float) $booking->paid_total ),
			'balance_due'    => Money::round( $due ),
			'currency'       => (string) $booking->currency,
			'payment_due_at' => $booking->payment_due_at_gmt ? Dates::to_iso( Dates::from_gmt( (string) $booking->payment_due_at_gmt ) ) : null,
			'overdue'        => PaymentDeadline::overdue( $booking ),
			// Instructions only while money is due on a booking still going ahead.
			'instructions'   => $due > 0 && in_array( (string) $booking->status, array( 'pending', 'confirmed' ), true ) ? self::instructions( $booking ) : array(),
			'invoice'        => $invoice ? array(
				'number' => (string) $invoice->number,
				'status' => (string) $invoice->status,
				'url'    => self::documentUrl( $booking, 'invoice' ),
			) : null,
			'receipts'       => $receipts,
			'payments'       => $payments,
			'page_url'       => self::pageUrl( $booking ),
			'hotel'          => array(
				'name'    => (string) ( $general['companyName'] ?? get_bloginfo( 'name' ) ),
				'address' => (string) ( $general['address'] ?? '' ),
				'phone'   => (string) ( $general['phone'] ?? '' ),
				'email'   => (string) ( $general['contactEmail'] ?? '' ),
				'logo'    => ! empty( $general['logo'] ) ? (string) wp_get_attachment_image_url( (int) $general['logo'], 'medium' ) : '',
			),
		);
	}

	/**
	 * A booking by id (for the e-mails, after the commit).
	 *
	 * @param int $id Booking id.
	 * @return Booking|null
	 */
	public static function booking( int $id ): ?Booking {
		return ( new BookingRepository() )->find( $id );
	}
}
