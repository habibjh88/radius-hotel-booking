<?php
/**
 * Guests in WordPress's privacy tools: export, erase, suggested policy text.
 *
 * @package RadiusTheme\RadiusHotelBooking\Privacy
 */

namespace RadiusTheme\RadiusHotelBooking\Privacy;

use RadiusTheme\RadiusHotelBooking\Services\Booking\StatusMachine;
use RadiusTheme\RadiusHotelBooking\Services\Guests\GuestService;

defined( 'ABSPATH' ) || exit;

/**
 * Tools → Export / Erase Personal Data find a guest by e-mail: the guest
 * record whose e-mail matches, or the one linked to the WordPress account
 * with that e-mail. Guests saved without an e-mail (phone only) cannot be
 * found this way; staff edit or anonymise them by hand.
 *
 * Erasing anonymises, it never deletes: the guest record stays (bookings,
 * invoices and payments point to it and are accounting records the hotel
 * must keep), with the name, phone, e-mail and identity document cleared,
 * the guest's notes deleted and their bookings' special requests emptied.
 * Issued invoices are legal copies and keep the name printed on them.
 * A guest with a booking still pending, confirmed or checked in is skipped
 * until the stay is over. Core checks the capability and the e-mail
 * confirmation before either tool runs.
 *
 * Add-ons add their own data with `rtbp_privacy_guest_export` and react to
 * an erase with `rtbp_guest_erased` (the activity log, for instance).
 */
final class GuestPrivacy {

	/**
	 * Bookings exported per page.
	 */
	private const PER_PAGE = 50;

	/**
	 * Hook into WordPress's privacy tools.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_filter( 'wp_privacy_personal_data_exporters', array( self::class, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( self::class, 'register_eraser' ) );
		add_action( 'admin_init', array( self::class, 'policy_content' ) );
	}

	/**
	 * `wp_privacy_personal_data_exporters`.
	 *
	 * @param array $exporters Exporters.
	 * @return array
	 */
	public static function register_exporter( $exporters ) {
		$exporters = is_array( $exporters ) ? $exporters : array();

		$exporters['radius-hotel-booking'] = array(
			'exporter_friendly_name' => __( 'Hotel guest and bookings', 'radius-hotel-booking' ),
			'callback'               => array( self::class, 'export' ),
		);
		return $exporters;
	}

	/**
	 * `wp_privacy_personal_data_erasers`.
	 *
	 * @param array $erasers Erasers.
	 * @return array
	 */
	public static function register_eraser( $erasers ) {
		$erasers = is_array( $erasers ) ? $erasers : array();

		$erasers['radius-hotel-booking'] = array(
			'eraser_friendly_name' => __( 'Hotel guest', 'radius-hotel-booking' ),
			'callback'             => array( self::class, 'erase' ),
		);
		return $erasers;
	}

	/**
	 * Export one page: the guest records on page 1, then their bookings.
	 *
	 * @param string $email E-mail address.
	 * @param int    $page  Page, from 1.
	 * @return array{data:array,done:bool}
	 */
	public static function export( $email, $page = 1 ) {
		$page   = max( 1, (int) $page );
		$guests = self::guests( (string) $email );
		$data   = array();

		if ( ! $guests ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		if ( 1 === $page ) {
			$types = GuestService::idTypeLabels();
			foreach ( $guests as $guest ) {
				$data[] = array(
					'group_id'    => 'rtbp-guest',
					'group_label' => __( 'Hotel guest', 'radius-hotel-booking' ),
					'item_id'     => 'rtbp-guest-' . (int) $guest['id'],
					'data'        => self::pairs(
						array(
							__( 'Guest reference', 'radius-hotel-booking' ) => $guest['reference'],
							__( 'First name', 'radius-hotel-booking' ) => $guest['first_name'],
							__( 'Last name', 'radius-hotel-booking' ) => $guest['last_name'],
							__( 'Phone', 'radius-hotel-booking' ) => $guest['phone'],
							__( 'E-mail', 'radius-hotel-booking' ) => $guest['email_is_placeholder'] ? '' : $guest['email'],
							__( 'Identity document', 'radius-hotel-booking' ) => (string) ( $types[ $guest['id_type'] ] ?? $guest['id_type'] ),
							__( 'Document number', 'radius-hotel-booking' ) => $guest['id_number'],
							__( 'Stays', 'radius-hotel-booking' ) => (string) (int) $guest['stays_count'],
							__( 'Last stay', 'radius-hotel-booking' ) => (string) $guest['last_stay_at'],
							__( 'Guest since', 'radius-hotel-booking' ) => (string) $guest['created_at'],
						)
					),
				);
			}
		}

		$bookings = self::bookings( array_column( $guests, 'id' ), $page );
		$stays    = self::stays( array_column( $bookings, 'id' ) );
		$invoices = self::invoices( array_column( $bookings, 'id' ) );
		foreach ( $bookings as $booking ) {
			$id     = (int) $booking['id'];
			$data[] = array(
				'group_id'    => 'rtbp-bookings',
				'group_label' => __( 'Hotel bookings', 'radius-hotel-booking' ),
				'item_id'     => 'rtbp-booking-' . $id,
				'data'        => self::pairs(
					array(
						__( 'Booking reference', 'radius-hotel-booking' ) => $booking['reference'],
						__( 'Status', 'radius-hotel-booking' ) => $booking['status'],
						__( 'Booked on', 'radius-hotel-booking' ) => (string) $booking['created_at'],
						__( 'Rooms', 'radius-hotel-booking' ) => implode( '; ', $stays[ $id ] ?? array() ),
						__( 'Adults', 'radius-hotel-booking' ) => (string) (int) $booking['adults'],
						__( 'Children', 'radius-hotel-booking' ) => (string) (int) $booking['children'],
						__( 'Total', 'radius-hotel-booking' ) => trim( $booking['total'] . ' ' . $booking['currency'] ),
						__( 'Paid', 'radius-hotel-booking' ) => trim( $booking['paid_total'] . ' ' . $booking['currency'] ),
						__( 'Special requests', 'radius-hotel-booking' ) => (string) $booking['special_requests'],
						__( 'Invoices', 'radius-hotel-booking' ) => implode( ', ', $invoices[ $id ] ?? array() ),
					)
				),
			);
		}

		/**
		 * Add-on data for these guests (export items in core's format).
		 *
		 * @param array  $data   Items of this page.
		 * @param array  $guests Matched guest rows.
		 * @param int    $page   Page.
		 * @param string $email  Requested e-mail.
		 */
		$data = (array) apply_filters( 'rtbp_privacy_guest_export', $data, $guests, $page, (string) $email );

		return array(
			'data' => $data,
			'done' => count( $bookings ) < self::PER_PAGE,
		);
	}

	/**
	 * Anonymise every guest found for the e-mail (one pass, no paging).
	 *
	 * @param string $email E-mail address.
	 * @param int    $page  Page (unused: everything is done at once).
	 * @return array{items_removed:bool,items_retained:bool,messages:array,done:bool}
	 */
	public static function erase( $email, $page = 1 ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- core's callback signature.
		global $wpdb;

		$result = array(
			'items_removed'  => false,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);

		$open = array( StatusMachine::PENDING, StatusMachine::CONFIRMED, StatusMachine::CHECKED_IN );
		foreach ( self::guests( (string) $email ) as $guest ) {
			$id = (int) $guest['id'];

			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- live check before erasing.
			$active = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE guest_id = %d AND deleted_at IS NULL AND status IN ( %s, %s, %s )', rtbp_table( 'bookings' ), $id, $open[0], $open[1], $open[2] ) );
			if ( $active > 0 ) {
				$result['items_retained'] = true;
				$result['messages'][]     = sprintf(
					/* translators: %s: guest reference. */
					__( 'Guest %s was not erased: they have a booking that is pending, confirmed or checked in. Erase again once the stay is over or cancelled.', 'radius-hotel-booking' ),
					$guest['reference']
				);
				continue;
			}

			$label = __( 'Erased guest', 'radius-hotel-booking' );
			// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own tables, one guest.
			$wpdb->query( 'START TRANSACTION' );
			$updated = $wpdb->update(
				rtbp_table( 'guests' ),
				array(
					'first_name'           => $label,
					'last_name'            => '',
					'name_search'          => GuestService::fold( $label ),
					'phone'                => '',
					'phone_e164'           => null,
					'phone_tail'           => '',
					'email'                => '',
					'email_key'            => null,
					'email_is_placeholder' => 0,
					'id_type'              => '',
					'id_number'            => '',
					'ban_reason'           => '',
					'wp_user_id'           => null,
				),
				array( 'id' => $id )
			);
			// Free text a guest or staff wrote about this person.
			$wpdb->query( $wpdb->prepare( 'UPDATE %i SET special_requests = NULL WHERE guest_id = %d', rtbp_table( 'bookings' ), $id ) );
			$wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE notable_type = %s AND notable_id = %d', rtbp_table( 'notes' ), 'guest', $id ) );
			if ( false === $updated ) {
				$wpdb->query( 'ROLLBACK' );
				$result['items_retained'] = true;
				$result['messages'][]     = sprintf(
					/* translators: %s: guest reference. */
					__( 'Guest %s could not be erased. Please try again.', 'radius-hotel-booking' ),
					$guest['reference']
				);
				continue;
			}
			$wpdb->query( 'COMMIT' );
			// phpcs:enable

			$result['items_removed']  = true;
			$result['items_retained'] = true;
			$result['messages'][]     = sprintf(
				/* translators: %s: guest reference. */
				__( 'Guest %s: name, phone, e-mail, identity document, guest notes and special requests erased. Bookings, payments and issued invoices are kept as accounting records; an issued invoice keeps the name printed on it.', 'radius-hotel-booking' ),
				$guest['reference']
			);

			rtbp_activity(
				'guests.erase',
				array(
					'type'  => 'guest',
					'id'    => $id,
					'label' => (string) $guest['reference'],
				),
				array(
					/* translators: %s: guest reference. */
					'description' => sprintf( __( 'Erased the personal data of guest %s (privacy request)', 'radius-hotel-booking' ), $guest['reference'] ),
				)
			);

			/**
			 * A guest's personal data was erased: add-ons clear their own copies.
			 *
			 * @param int   $id    Guest id.
			 * @param array $guest The row before erasing.
			 */
			do_action( 'rtbp_guest_erased', $id, $guest );
		}

		return $result;
	}

	/**
	 * Suggested text for Settings → Privacy → Policy Guide.
	 *
	 * @return void
	 */
	public static function policy_content(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		$paragraphs = array(
			__( 'When you book a room, we store your name, phone number, e-mail address (if you give one), the identity document type and number the hotel asks for, your stay dates, the number of guests, any special requests and your payments. We use them to manage your booking and stay, to send you booking e-mails and invoices, and to meet the hotel\'s legal duties (guest register and accounting).', 'radius-hotel-booking' ),
			__( 'If you have booked before, entering your phone number on the booking page fills in your details; private details such as your e-mail and document number are only partly shown there.', 'radius-hotel-booking' ),
			__( 'Hotel staff see your details in the dashboard. Bookings, invoices and payments are kept for as long as accounting law requires. You can ask for a copy of your data or for it to be erased; erasing removes your name, contact details and identity document; the accounting records stay, and an issued invoice keeps the name printed on it.', 'radius-hotel-booking' ),
		);
		$content = '';
		foreach ( $paragraphs as $paragraph ) {
			$content .= '<p class="privacy-policy-tutorial">' . esc_html__( 'Suggested text:', 'radius-hotel-booking' ) . '</p><p>' . esc_html( $paragraph ) . '</p>';
		}
		wp_add_privacy_policy_content( __( 'Radius Hotel Booking', 'radius-hotel-booking' ), wp_kses_post( $content ) );
	}

	/**
	 * Guest rows for an e-mail: the record's own e-mail, or the linked account.
	 * Soft-deleted guests are included: they still hold personal data.
	 *
	 * @param string $email E-mail address.
	 * @return array<int,array>
	 */
	private static function guests( string $email ): array {
		global $wpdb;
		$email = sanitize_email( $email );
		if ( '' === $email ) {
			return array();
		}
		$user    = get_user_by( 'email', $email );
		$user_id = $user ? (int) $user->ID : 0;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- privacy request, admin only.
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i WHERE email_key = %s OR ( %d > 0 AND wp_user_id = %d ) ORDER BY id', rtbp_table( 'guests' ), strtolower( $email ), $user_id, $user_id ), ARRAY_A );
		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * One page of the guests' bookings.
	 *
	 * @param array $guest_ids Guest ids.
	 * @param int   $page      Page, from 1.
	 * @return array<int,array>
	 */
	private static function bookings( array $guest_ids, int $page ): array {
		global $wpdb;
		$guest_ids = array_values( array_filter( array_map( 'intval', $guest_ids ) ) );
		if ( ! $guest_ids ) {
			return array();
		}
		$in = implode( ', ', array_fill( 0, count( $guest_ids ), '%d' ) );
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- `$in` is only %d placeholders; the values go in as one array.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, reference, status, created_at, adults, children, total, paid_total, currency, special_requests FROM %i WHERE guest_id IN ( {$in} ) ORDER BY id LIMIT %d OFFSET %d",
				array_merge( array( rtbp_table( 'bookings' ) ), $guest_ids, array( self::PER_PAGE, ( $page - 1 ) * self::PER_PAGE ) )
			),
			ARRAY_A
		);
		// phpcs:enable
		return is_array( $rows ) ? $rows : array();
	}

	/**
	 * Each booking's rooms as "Room type · Rate plan · start → end".
	 *
	 * @param array $booking_ids Booking ids.
	 * @return array<int,array<int,string>>
	 */
	private static function stays( array $booking_ids ): array {
		global $wpdb;
		$booking_ids = array_values( array_filter( array_map( 'intval', $booking_ids ) ) );
		if ( ! $booking_ids ) {
			return array();
		}
		$in = implode( ', ', array_fill( 0, count( $booking_ids ), '%d' ) );
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- `$in` is only %d placeholders; the values go in as one array.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT br.booking_id, br.rate_plan_name, br.start_at, br.end_at, rt.name AS room_type FROM %i br LEFT JOIN %i rt ON rt.id = br.room_type_id WHERE br.booking_id IN ( {$in} ) ORDER BY br.id",
				array_merge( array( rtbp_table( 'booking_rooms' ), rtbp_table( 'room_types' ) ), $booking_ids )
			),
			ARRAY_A
		);
		// phpcs:enable
		$out = array();
		foreach ( (array) $rows as $row ) {
			$parts = array_filter( array( (string) $row['room_type'], (string) $row['rate_plan_name'] ) );
			$out[ (int) $row['booking_id'] ][] = implode( ' · ', $parts ) . ' · ' . $row['start_at'] . ' → ' . $row['end_at'];
		}
		return $out;
	}

	/**
	 * Each booking's invoice numbers.
	 *
	 * @param array $booking_ids Booking ids.
	 * @return array<int,array<int,string>>
	 */
	private static function invoices( array $booking_ids ): array {
		global $wpdb;
		$booking_ids = array_values( array_filter( array_map( 'intval', $booking_ids ) ) );
		if ( ! $booking_ids ) {
			return array();
		}
		$in = implode( ', ', array_fill( 0, count( $booking_ids ), '%d' ) );
		// phpcs:disable WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- `$in` is only %d placeholders; the values go in as one array.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT booking_id, number FROM %i WHERE booking_id IN ( {$in} ) ORDER BY id",
				array_merge( array( rtbp_table( 'invoices' ) ), $booking_ids )
			),
			ARRAY_A
		);
		// phpcs:enable
		$out = array();
		foreach ( (array) $rows as $row ) {
			$out[ (int) $row['booking_id'] ][] = (string) $row['number'];
		}
		return $out;
	}

	/**
	 * Core's `[ name, value ]` pairs, empty values left out.
	 *
	 * @param array<string,mixed> $fields Label => value.
	 * @return array<int,array{name:string,value:string}>
	 */
	private static function pairs( array $fields ): array {
		$out = array();
		foreach ( $fields as $name => $value ) {
			$value = (string) $value;
			if ( '' !== trim( $value ) ) {
				$out[] = array(
					'name'  => (string) $name,
					'value' => $value,
				);
			}
		}
		return $out;
	}
}
