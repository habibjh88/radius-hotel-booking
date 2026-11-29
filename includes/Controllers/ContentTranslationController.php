<?php
/**
 * Hotel content translations API controller.
 *
 * @package RadiusTheme\RadiusHotelBooking\Controllers
 */

namespace RadiusTheme\RadiusHotelBooking\Controllers;

use RadiusTheme\RadiusHotelBooking\Core\Api\ApiResponse;
use RadiusTheme\RadiusHotelBooking\Core\Api\Middleware\AccessMiddleware;
use RadiusTheme\RadiusHotelBooking\Core\Api\Middleware\AuthMiddleware;
use RadiusTheme\RadiusHotelBooking\Core\Api\Middleware\PermissionMiddleware;
use RadiusTheme\RadiusHotelBooking\Core\Permissions\Capabilities;
use RadiusTheme\RadiusHotelBooking\Exceptions\DomainException;
use RadiusTheme\RadiusHotelBooking\Services\Account\UserLanguage;
use RadiusTheme\RadiusHotelBooking\Support\ContentText;
use WP_REST_Request;

defined( 'ABSPATH' ) || exit;

/**
 * System → Translations: the hotel's own text (room types, rate plans,
 * amenities), the language each is typed in, and a translation per other
 * dashboard language. Reading and saving
 * both need `room_types.translate`.
 */
class ContentTranslationController {

	/**
	 * GET /content-translations: `{ languages, items }`.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function index( WP_REST_Request $request ) {
		return self::guard(
			$request,
			fn() => ApiResponse::success( self::payload() )->send()
		);
	}

	/**
	 * PUT /content-translations:
	 * `{ translations: { locale: { key: text } }, sources: { key: locale } }`,
	 * or, from an edit form, `entries: [ { context, text, source, translations: { locale: text } } ]`
	 * addressed by the original text (saved just before).
	 *
	 * @param WP_REST_Request $request Request.
	 * @return mixed
	 */
	public function update( WP_REST_Request $request ) {
		return self::guard(
			$request,
			function ( WP_REST_Request $request ) {
				try {
					$params       = (array) $request->get_json_params();
					$translations = $params['translations'] ?? array();
					$sources      = $params['sources'] ?? array();
					$entries      = $params['entries'] ?? array();
					if ( ! is_array( $translations ) || ! is_array( $sources ) || ! is_array( $entries ) ) {
						// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- sent as JSON; React escapes it (phpcs.xml).
						throw new DomainException( 'invalid_translations', __( 'The translations could not be read.', 'radius-hotel-booking' ), 422 );
					}
					foreach ( array_slice( $entries, 0, 50 ) as $entry ) {
						if ( ! is_array( $entry ) || ! is_string( $entry['context'] ?? null ) || ! is_string( $entry['text'] ?? null ) ) {
							continue;
						}
						$key = ContentText::keyOf( $entry['context'], $entry['text'] );
						if ( is_string( $entry['source'] ?? null ) ) {
							$sources[ $key ] = $entry['source'];
						}
						foreach ( (array) ( $entry['translations'] ?? array() ) as $locale => $text ) {
							if ( is_scalar( $text ) && is_array( $translations[ (string) $locale ] ?? array() ) ) {
								$translations[ (string) $locale ][ $key ] = (string) $text;
							}
						}
					}
					$languages = self::languages();
					$count     = ContentText::save( $translations, $sources, array_column( $languages, 'locale' ) );

					rtbp_activity(
						'content.translate',
						null,
						array(
							'after'       => array(
								'languages'    => implode( ', ', array_keys( $translations ) ),
								'translations' => $count,
							),
							'description' => __( 'Changed the translations of the hotel content', 'radius-hotel-booking' ),
						)
					);

					return ApiResponse::success( self::payload(), __( 'Translations saved.', 'radius-hotel-booking' ) )->send();
				} catch ( \Throwable $e ) {
					return ApiResponse::fromThrowable( $e )->send();
				}
			}
		);
	}

	/**
	 * The languages offered: the dashboard's Language menu.
	 *
	 * @return array[] `{ locale, label, flag }`.
	 */
	private static function languages(): array {
		$out = array();
		foreach ( UserLanguage::options() as $row ) {
			$out[] = array(
				'locale' => (string) $row['locale'],
				'label'  => (string) $row['label'],
				'flag'   => (string) $row['flag'],
			);
		}
		return $out;
	}

	/**
	 * Languages and content with its translations.
	 *
	 * @return array
	 */
	private static function payload(): array {
		$languages = self::languages();
		return array(
			// The language text is typed in unless marked otherwise.
			'default'   => ContentText::sourceLocale(),
			'languages' => $languages,
			'items'     => ContentText::catalogue( array_column( $languages, 'locale' ) ),
		);
	}

	/**
	 * Signed in, a dashboard user, and `room_types.translate`.
	 *
	 * @param WP_REST_Request $request Request.
	 * @param callable        $next    Handler.
	 * @return mixed
	 */
	private static function guard( WP_REST_Request $request, callable $next ) {
		$auth       = new AuthMiddleware();
		$permission = new PermissionMiddleware( Capabilities::VIEW_DASHBOARD );
		$access     = new AccessMiddleware( 'room_types.translate' );

		return $auth->handle(
			$request,
			fn( $request ) => $permission->handle(
				$request,
				fn( $request ) => $access->handle( $request, $next )
			)
		);
	}
}
