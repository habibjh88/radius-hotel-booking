<?php
/**
 * Guest data access.
 *
 * @package RadiusTheme\RadiusHotelBooking\Repositories
 */

namespace RadiusTheme\RadiusHotelBooking\Repositories;

use RadiusTheme\RadiusHotelBooking\Abstracts\BaseRepository;
use RadiusTheme\RadiusHotelBooking\Models\Guest;
use RadiusTheme\RadiusHotelBooking\Support\Phone;

defined( 'ABSPATH' ) || exit;

/**
 * Queries on `guests`. Removed (soft-deleted) guests are never returned.
 */
class GuestRepository extends BaseRepository {

	/**
	 * Most name words the search matches (each must appear); more are ignored.
	 */
	private const NAME_WORDS = 10;

	/**
	 * The list's and the lookup's WHERE, as fixed text: every part is switched
	 * by its own bound flag or value. Values in filterArgs()' order.
	 */
	private const FILTER_SQL = "deleted_at IS NULL
		AND ( %s = '' OR standing = %s )
		AND ( %d = 0
			OR ( %d = 1 AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s
				AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s AND name_search LIKE %s )
			OR ( %d = 1 AND email_key LIKE %s )
			OR ( %d = 1 AND reference = %s )
			OR ( %s <> '' AND phone_tail = %s )
			OR ( %s <> '' AND phone_e164 LIKE %s ) )";

	/**
	 * Model class.
	 *
	 * @var string
	 */
	protected string $model = Guest::class;

	/**
	 * Live guests that are the same person as the given contact details: the
	 * same E.164 phone, the same real e-mail, or — when either number could
	 * not be placed in E.164 — the same last 8 digits.
	 *
	 * @param string|null $e164      E.164 phone.
	 * @param string      $tail      Last 8 digits.
	 * @param string|null $email_key Lower-cased real e-mail.
	 * @param int         $except_id A guest being edited.
	 * @return array[] Rows `{ id, reference, first_name, last_name, phone, email, match }`
	 *                 (`match` = phone | email).
	 */
	public function duplicates( ?string $e164, string $tail, ?string $email_key, int $except_id = 0 ): array {
		global $wpdb;
		$table = rtbp_table( 'guests' );
		$out   = array();
		if ( null !== $e164 || '' !== $tail ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- duplicate check, indexed.
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT id, reference, first_name, last_name, phone, email FROM %i
					WHERE deleted_at IS NULL AND id <> %d
						AND ( ( %s <> '' AND phone_e164 = %s )
							OR ( %s <> '' AND phone_tail = %s AND ( phone_e164 IS NULL OR %s = '' ) ) )
					ORDER BY id LIMIT 5",
					$table,
					$except_id,
					(string) $e164,
					(string) $e164,
					$tail,
					$tail,
					(string) $e164
				),
				ARRAY_A
			);
			foreach ( (array) $rows as $row ) {
				$out[ (int) $row['id'] ] = $row + array( 'match' => 'phone' );
			}
		}
		if ( null !== $email_key && '' !== $email_key ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- duplicate check, unique key.
			$row = $wpdb->get_row( $wpdb->prepare( 'SELECT id, reference, first_name, last_name, phone, email FROM %i WHERE deleted_at IS NULL AND id <> %d AND email_key = %s LIMIT 1', $table, $except_id, $email_key ), ARRAY_A );
			if ( $row && ! isset( $out[ (int) $row['id'] ] ) ) {
				$out[ (int) $row['id'] ] = $row + array( 'match' => 'email' );
			}
		}
		return array_values( $out );
	}

	/**
	 * Guests whose saved phone is this number in any form, whatever country
	 * code was (or was not) saved with it (Phone::sameNumber()). For records
	 * kept before numbers carried a country code (`01 92 26 43`).
	 *
	 * @param string $raw As typed, at least 8 digits.
	 * @return int[] Guest ids (at most 20 looked at).
	 */
	public function idsByAnyPhoneForm( string $raw ): array {
		global $wpdb;
		$tail = Phone::tail( $raw );
		if ( '' === $tail ) {
			return array();
		}
		// Every form of a number ends with the same 8 digits: the indexed tail finds the candidates.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- express lookup, indexed on phone_tail.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT id, phone, phone_e164 FROM %i WHERE deleted_at IS NULL AND phone_tail = %s ORDER BY id LIMIT 20',
				rtbp_table( 'guests' ),
				$tail
			),
			ARRAY_A
		);
		$ids = array();
		foreach ( (array) $rows as $row ) {
			if ( Phone::sameNumber( $raw, (string) $row['phone'] ) || Phone::sameNumber( $raw, (string) $row['phone_e164'] ) ) {
				$ids[] = (int) $row['id'];
			}
		}
		return array_values( array_unique( $ids ) );
	}

	/**
	 * A banned guest with this identity document (0 = none).
	 *
	 * @param string $id_type Document type.
	 * @param string $number  Number, letters and digits upper case.
	 * @return int Guest id.
	 */
	public function bannedByDocument( string $id_type, string $number ): int {
		global $wpdb;
		if ( '' === $id_type || '' === $number ) {
			return 0;
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- ban check, banned guests only (indexed).
		return (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT id FROM %i WHERE deleted_at IS NULL AND standing = 'banned' AND id_type = %s
					AND UPPER( REPLACE( REPLACE( REPLACE( REPLACE( id_number, ' ', '' ), '-', '' ), '.', '' ), '/', '' ) ) = %s
				LIMIT 1",
				rtbp_table( 'guests' ),
				$id_type,
				$number
			)
		);
	}

	/**
	 * A page of guests.
	 *
	 * @param array $filters `{ q?: search terms (see terms()), standing?: normal|banned }`.
	 * @param int   $page    Page (1-based).
	 * @param int   $per     Rows per page.
	 * @return array{items: array[], total: int}
	 */
	public function page( array $filters, int $page, int $per ): array {
		global $wpdb;
		$args  = $this->filterArgs( $filters );
		$table = rtbp_table( 'guests' );
		// Recently seen first; guests who never stayed by newest record.
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- FILTER_SQL is a class constant (fixed text); every value is bound.
		$total = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM %i WHERE ' . self::FILTER_SQL, array_merge( array( $table ), $args ) ) );
		$rows  = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM %i WHERE ' . self::FILTER_SQL . ' ORDER BY last_stay_at IS NULL, last_stay_at DESC, id DESC LIMIT %d OFFSET %d',
				array_merge( array( $table ), $args, array( $per, ( max( 1, $page ) - 1 ) * $per ) )
			),
			ARRAY_A
		);
		// phpcs:enable
		return array(
			'items' => (array) $rows,
			'total' => $total,
		);
	}

	/**
	 * The quick lookup of the booking forms: an exact phone first, then names
	 * and e-mails, at most `$limit`.
	 *
	 * @param array $terms See terms().
	 * @param int   $limit Most rows.
	 * @return array[] Rows.
	 */
	public function lookup( array $terms, int $limit ): array {
		global $wpdb;
		$args = $this->filterArgs( array( 'q' => $terms ) );
		$tail = $terms['tail'] ?? '';
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- FILTER_SQL is a class constant (fixed text); every value is bound.
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM %i WHERE ' . self::FILTER_SQL . " ORDER BY ( %s <> '' AND phone_tail = %s ) DESC, name_search, id LIMIT %d",
				array_merge( array( rtbp_table( 'guests' ) ), $args, array( $tail, $tail, $limit ) )
			),
			ARRAY_A
		);
		// phpcs:enable
		return (array) $rows;
	}

	/**
	 * A guest's bookings, newest arrival first, each with its lines (9.4).
	 * Filled once bookings are written (M02); cancelled ones included.
	 *
	 * @param int $guest_id Guest id.
	 * @param int $limit    Most bookings.
	 * @return array[] Booking rows with `lines`.
	 */
	public function stays( int $guest_id, int $limit = 100 ): array {
		global $wpdb;
		// No GROUP BY: MariaDB with ONLY_FULL_GROUP_BY refuses non-grouped columns, which left the list empty.
		// phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the guest's history, index guest_id.
		$bookings = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT b.id, b.reference, b.status, b.payment_status, b.total, b.balance_due, b.source,
					( SELECT MIN( br.start_at ) FROM %i br WHERE br.booking_id = b.id ) AS arrival,
					( SELECT MAX( br.end_at ) FROM %i br WHERE br.booking_id = b.id ) AS departure,
					EXISTS ( SELECT 1 FROM %i i WHERE i.booking_id = b.id ) AS has_invoice
				FROM %i b
				WHERE b.guest_id = %d AND b.deleted_at IS NULL
				ORDER BY arrival IS NULL, arrival DESC, b.id DESC
				LIMIT %d',
				rtbp_table( 'booking_rooms' ),
				rtbp_table( 'booking_rooms' ),
				rtbp_table( 'invoices' ),
				rtbp_table( 'bookings' ),
				$guest_id,
				$limit
			),
			ARRAY_A
		);
		if ( ! $bookings ) {
			return array();
		}
		$ids          = array_map( static fn( $row ) => (int) $row['id'], $bookings );
		$placeholders = implode( ', ', array_fill( 0, count( $ids ), '%d' ) );
		// phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- $placeholders is only "%d,…".
		$lines = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, booking_id, room_number, rate_plan_name, start_at, end_at, status, total FROM %i WHERE booking_id IN ( {$placeholders} ) ORDER BY start_at, id",
				array_merge( array( rtbp_table( 'booking_rooms' ) ), $ids )
			),
			ARRAY_A
		);
		// phpcs:enable
		$by = array();
		foreach ( (array) $lines as $line ) {
			$by[ (int) $line['booking_id'] ][] = $line;
		}
		foreach ( $bookings as &$booking ) {
			$booking['lines'] = $by[ (int) $booking['id'] ] ?? array();
		}
		unset( $booking );
		return $bookings;
	}

	/**
	 * Recount `stays_count` and `last_stay_at` from the bookings (9.4): a stay is
	 * a confirmed, checked-in or checked-out booking; the last stay is the latest
	 * arrival among its rooms in those states.
	 *
	 * @param int|null $guest_id One guest, or null for every guest.
	 * @return void
	 */
	public function refreshStays( ?int $guest_id = null ): void {
		global $wpdb;
		$statuses = ReportRepository::OCCUPYING_STATUSES;
		// One %s per status: the statuses are bound like any value.
		$in = implode( ', ', array_fill( 0, count( $statuses ), '%s' ) );
		// 0 = every guest; a guest id of 0 or less matches nobody (-1), as before.
		$one = null === $guest_id ? 0 : ( $guest_id > 0 ? $guest_id : -1 );
		// phpcs:disable PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- $in is one %s per status, each status bound.
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE %i g SET
					g.stays_count = ( SELECT COUNT(*) FROM %i b WHERE b.guest_id = g.id AND b.deleted_at IS NULL AND b.status IN ( {$in} ) ),
					g.last_stay_at = ( SELECT MAX( br.start_at ) FROM %i br JOIN %i b ON b.id = br.booking_id
						WHERE b.guest_id = g.id AND b.deleted_at IS NULL AND b.status IN ( {$in} ) AND br.status IN ( {$in} ) )
				WHERE ( %d = 0 OR g.id = %d )",
				array_merge(
					array( rtbp_table( 'guests' ), rtbp_table( 'bookings' ) ),
					$statuses,
					array( rtbp_table( 'booking_rooms' ), rtbp_table( 'bookings' ) ),
					$statuses,
					$statuses,
					array( $one, $one )
				)
			)
		);
		// phpcs:enable
	}

	/**
	 * The live guest linked to a WordPress account, if any.
	 *
	 * @param int $user_id WordPress user id.
	 * @return Guest|null
	 */
	public function findByUser( int $user_id ): ?Guest {
		if ( $user_id <= 0 ) {
			return null;
		}
		$row = Guest::query()->where( 'wp_user_id', '=', $user_id )->orderBy( 'id' )->first();
		return $row ? Guest::hydrate( $row ) : null;
	}

	/**
	 * Lock a guest row until the transaction ends.
	 *
	 * @param int $id Guest id.
	 * @return bool Whether it exists (and is live).
	 */
	public function lock( int $id ): bool {
		return $this->lockRow( 'guests', $id, true );
	}

	/**
	 * The values bound to FILTER_SQL, in its order (0 or '' switches a part off).
	 *
	 * @param array $filters `{ q?: { name, digits, tail, email }, standing? }`.
	 * @return array
	 */
	private function filterArgs( array $filters ): array {
		global $wpdb;
		$standing = (string) ( $filters['standing'] ?? '' );
		$q        = is_array( $filters['q'] ?? null ) ? $filters['q'] : array(
			'name'   => '',
			'digits' => '',
			'tail'   => '',
			'email'  => '',
		);
		$name   = (string) $q['name'];
		$digits = (string) $q['digits'];
		$args   = array( $standing, $standing, ( '' !== $name || '' !== $digits ) ? 1 : 0 );
		// Every word must appear: "kone awa" finds "Awa Koné". Unused slots match any name.
		$words  = '' !== $name ? array_slice( explode( ' ', $name ), 0, self::NAME_WORDS ) : array();
		$args[] = $words ? 1 : 0;
		for ( $i = 0; $i < self::NAME_WORDS; $i++ ) {
			$args[] = isset( $words[ $i ] ) ? '%' . $wpdb->esc_like( $words[ $i ] ) . '%' : '%';
		}
		// An e-mail starts with what was typed; a guest reference matches whole.
		array_push( $args, $words ? 1 : 0, $wpdb->esc_like( (string) $q['email'] ) . '%', $words ? 1 : 0, strtoupper( (string) $q['email'] ) );
		// Digits-only phone matching (legacy): the tail, or part of the number.
		$tail = '' !== $digits ? (string) $q['tail'] : '';
		array_push( $args, $tail, $tail, $digits, '%' . $wpdb->esc_like( $digits ) . '%' );
		return $args;
	}
}
