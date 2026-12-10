<?php
/**
 * A page per room type on the website (M04, 4.5).
 *
 * @package RadiusTheme\RadiusHotelBooking\Frontend
 */

namespace RadiusTheme\RadiusHotelBooking\Frontend;

use RadiusTheme\RadiusHotelBooking\Support\ContentText;
use RadiusTheme\RadiusHotelBooking\Support\GuestLanguage;
use RadiusTheme\RadiusHotelBooking\Assets\LoadAssets;
use RadiusTheme\RadiusHotelBooking\Repositories\AvailabilityRepository;
use RadiusTheme\RadiusHotelBooking\Support\Icons;
use RadiusTheme\RadiusHotelBooking\Support\Money;

defined( 'ABSPATH' ) || exit;

/**
 * `/rooms/{slug}` (the base is filterable: `rtbp_room_type_base`) — a virtual
 * page, not a post: a rewrite rule sets the `rtbp_room_type` query var and
 * `templates/booking/room-type.php` (theme-overridable at
 * `radius-hotel-booking/booking/room-type.php`) renders inside the theme's
 * header and footer. Rooms are not shop products (ADR-001), so nothing reaches
 * WooCommerce. An unknown or hidden room type answers 404.
 *
 * Shown: the gallery (featured image first), description, beds, size,
 * occupancy, amenities, each rate plan with its "from" price (the base price,
 * or the sale price when lower — pricing rules may change a given date), and
 * *Book* — the booking page with this room type chosen.
 */
class RoomTypePage {

	/**
	 * Query var.
	 */
	public const QUERY_VAR = 'rtbp_room_type';

	/**
	 * The room type of this request (null until resolved, false when none).
	 *
	 * @var array|false|null
	 */
	private static $current = null;

	/**
	 * Hook in.
	 *
	 * @return void
	 */
	public static function init(): void {
		self::rewrite();
		add_filter( 'query_vars', array( self::class, 'query_vars' ) );
		add_action( 'template_redirect', array( self::class, 'resolve' ) );
		add_filter( 'template_include', array( self::class, 'template' ) );
		add_filter( 'document_title_parts', array( self::class, 'title' ) );
		// Not the blog: no posts query, no blog styling.
		add_action( 'parse_query', array( self::class, 'not_blog' ) );
		add_filter( 'posts_pre_query', array( self::class, 'no_posts' ), 10, 2 );
		add_filter( 'pre_handle_404', array( self::class, 'not_404_yet' ), 10, 2 );
		add_filter( 'body_class', array( self::class, 'body_class' ) );
	}

	/**
	 * `pre_handle_404`: WordPress would call the empty main query a 404 (and
	 * the theme would style it so) before `resolve()` looks the room type up;
	 * `resolve()` decides instead.
	 *
	 * @param bool      $handled Whether something else handled it.
	 * @param \WP_Query $query   Main query.
	 * @return bool
	 */
	public static function not_404_yet( $handled, $query ) {
		if ( $query instanceof \WP_Query && '' !== (string) $query->get( self::QUERY_VAR ) ) {
			return true;
		}
		return $handled;
	}

	/**
	 * `parse_query`: a room type request is not the blog home.
	 *
	 * @param \WP_Query $query Query.
	 * @return void
	 */
	public static function not_blog( $query ): void {
		if ( $query instanceof \WP_Query && $query->is_main_query() && '' !== (string) $query->get( self::QUERY_VAR ) ) {
			$query->is_home    = false;
			$query->is_archive = false;
		}
	}

	/**
	 * `posts_pre_query`: skip the main posts query on a room type page.
	 *
	 * @param array|null $posts Posts, or null to run the query.
	 * @param \WP_Query  $query Query.
	 * @return array|null
	 */
	public static function no_posts( $posts, $query ) {
		if ( $query instanceof \WP_Query && $query->is_main_query() && '' !== (string) $query->get( self::QUERY_VAR ) ) {
			return array();
		}
		return $posts;
	}

	/**
	 * `body_class`: `rtbp-room-type-page` instead of `blog`.
	 *
	 * @param array $classes Classes.
	 * @return array
	 */
	public static function body_class( $classes ): array {
		$classes = (array) $classes;
		if ( '' === (string) get_query_var( self::QUERY_VAR ) ) {
			return $classes;
		}
		$classes   = array_values( array_diff( $classes, array( 'blog', 'home', 'archive' ) ) );
		$classes[] = 'rtbp-room-type-page';
		return $classes;
	}

	/**
	 * The URL base (`rooms`).
	 *
	 * @return string
	 */
	public static function base(): string {
		/**
		 * Filters the room type pages' URL base (`/rooms/{slug}`).
		 *
		 * @param string $base Base, without slashes.
		 */
		$base = trim( (string) apply_filters( 'rtbp_room_type_base', 'rooms' ), '/' );
		return '' !== $base ? $base : 'rooms';
	}

	/**
	 * A room type's page URL.
	 *
	 * @param string $slug Room type slug.
	 * @return string
	 */
	public static function url( string $slug ): string {
		return home_url( user_trailingslashit( self::base() . '/' . rawurlencode( $slug ) ) );
	}

	/**
	 * Add the rule, and make sure the saved rules carry it.
	 *
	 * Any flush made while the rule was not registered (activation, a database
	 * upgrade, another plugin) drops it; the saved rules are then cleared, and
	 * WordPress rebuilds them on demand later in the request — once every
	 * plugin has added its own rules (M04 critical review: a flush here at
	 * `init` lost later plugins' rules).
	 *
	 * @return void
	 */
	private static function rewrite(): void {
		$regex = '^' . preg_quote( self::base(), '#' ) . '/([^/]+)/?$';
		add_rewrite_rule( $regex, 'index.php?' . self::QUERY_VAR . '=$matches[1]', 'top' );
		$saved = get_option( 'rewrite_rules' );
		if ( is_array( $saved ) && ! isset( $saved[ $regex ] ) ) {
			delete_option( 'rewrite_rules' );
		}
	}

	/**
	 * `query_vars`: the room type slug.
	 *
	 * @param array $vars Query vars.
	 * @return array
	 */
	public static function query_vars( $vars ): array {
		$vars   = (array) $vars;
		$vars[] = self::QUERY_VAR;
		return $vars;
	}

	/**
	 * `template_redirect`: find the room type, or answer 404.
	 *
	 * @return void
	 */
	public static function resolve(): void {
		$slug = (string) get_query_var( self::QUERY_VAR );
		if ( '' === $slug ) {
			return;
		}
		// The page is the plugin's own: in the language the visitor picked on the website.
		GuestLanguage::useLocale( GuestLanguage::chosen() );
		self::$current = self::find( sanitize_title( $slug ) );
		if ( ! self::$current ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			return;
		}
		status_header( 200 );
		// The plugin's scoped styles (the page has no app to mount).
		wp_enqueue_style( LoadAssets::SITE_HANDLE );
		// A change of language on the page loads it again (GuestLanguage).
		GuestLanguage::enqueueWatcher();
		// The photo lightbox, once the scripts are registered.
		if ( ! empty( self::$current['images'] ) ) {
			add_action(
				'wp_enqueue_scripts',
				static function () {
					if ( wp_script_is( LoadAssets::GALLERY_HANDLE, 'registered' ) ) {
						wp_enqueue_script( LoadAssets::GALLERY_HANDLE );
					}
				},
				100
			);
		}
	}

	/**
	 * `template_include`: our template for a room type page.
	 *
	 * @param string $template Template.
	 * @return string
	 */
	public static function template( $template ) {
		if ( ! self::$current ) {
			return $template;
		}
		$ours = rtbp_locate_template( 'booking/room-type.php' );
		return $ours ? $ours : $template;
	}

	/**
	 * `document_title_parts`: the room type's name.
	 *
	 * @param array $parts Title parts.
	 * @return array
	 */
	public static function title( $parts ): array {
		$parts = (array) $parts;
		if ( self::$current ) {
			$parts['title'] = self::$current['name'];
		}
		return $parts;
	}

	/**
	 * The data the template receives.
	 *
	 * @return array|null
	 */
	public static function current(): ?array {
		return self::$current ? self::$current : null;
	}

	/**
	 * A live, active room type by slug, with everything the page shows.
	 *
	 * @param string $slug Slug.
	 * @return array|false
	 */
	public static function find( string $slug ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one row by its unique slug.
		$type = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE slug = %s AND deleted_at IS NULL AND is_active = 1', rtbp_table( 'room_types' ), $slug ), ARRAY_A );
		if ( ! $type ) {
			return false;
		}

		$images = self::imageIds( (int) $type['featured_image_id'], self::listOf( $type['gallery'] ) );

		// The rates sold for this room type, cheapest "from" price first.
		$rates = array();
		foreach ( ( new AvailabilityRepository() )->catalogue( (int) $type['id'] ) as $row ) {
			if ( empty( $row['rate_id'] ) || ! (int) $row['enabled'] || ! (int) $row['plan_active'] ) {
				continue;
			}
			$price = (float) $row['price'];
			if ( null !== $row['sale_price'] && '' !== (string) $row['sale_price'] && (float) $row['sale_price'] < $price ) {
				$price = (float) $row['sale_price'];
			}
			$rates[] = array(
				'name'  => ContentText::text( (string) $row['plan_name'], ContentText::PLAN_NAME ),
				'when'  => self::window( $row ),
				'from'  => Money::format( $price ),
				'price' => $price,
			);
		}
		usort( $rates, static fn( $a, $b ) => $a['price'] <=> $b['price'] );

		$results = (string) ( Embeds::rules()['resultsUrl'] ?? '' );
		return array(
			'id'                => (int) $type['id'],
			// The hotel's text in the reader's language (ContentText; as typed when untranslated).
			'name'              => ContentText::text( (string) $type['name'], ContentText::TYPE_NAME ),
			'slug'              => (string) $type['slug'],
			'short_description' => ContentText::text( (string) $type['short_description'], ContentText::TYPE_SHORT ),
			'description'       => ContentText::text( (string) $type['description'], ContentText::TYPE_DESCRIPTION ),
			'images'            => $images,
			'amenities'         => array_values( array_filter( array_map( 'strval', self::listOf( $type['amenities'] ) ) ) ),
			// The amenity library's sections and, per amenity (lower-case name), its icon and section.
			'amenity_library'   => ( new \RadiusTheme\RadiusHotelBooking\Services\Inventory\AmenityService() )->display(),
			'bed_info'          => (string) $type['bed_info'],
			'size_m2'           => null !== $type['size_m2'] ? (float) $type['size_m2'] : null,
			'max_adults'        => (int) $type['max_adults'],
			'max_children'      => (int) $type['max_children'],
			'rates'             => $rates,
			// The booking page with this room type chosen ('' when no booking page is set).
			'book_url'          => '' !== $results ? add_query_arg( 'room_type', (int) $type['id'], $results ) : '',
		);
	}

	/**
	 * Each amenity's icon (a Lucide name), as the room type page shows it:
	 * the amenity library's icon, else the default (`rtbp_amenity_default_icon`).
	 *
	 * @param string[]   $names   Amenity names.
	 * @param array|null $library AmenityService::display() (read when null).
	 * @return array<string,string> Name => icon.
	 */
	public static function amenityIcons( array $names, ?array $library = null ): array {
		if ( ! $names ) {
			return array();
		}
		$library = $library ?? ( new \RadiusTheme\RadiusHotelBooking\Services\Inventory\AmenityService() )->display();
		/**
		 * The icon of amenities that have none of their own (a Lucide icon name).
		 *
		 * @param string $icon Icon name.
		 */
		$default = Icons::clean( apply_filters( 'rtbp_amenity_default_icon', 'circle-check' ) );
		$icons   = array();
		foreach ( $names as $name ) {
			$icon                     = (string) ( $library['amenities'][ mb_strtolower( (string) $name ) ]['icon'] ?? '' );
			$icons[ (string) $name ] = '' !== $icon && Icons::valid( $icon ) ? $icon : $default;
		}
		return $icons;
	}

	/**
	 * Amenities by section, as the room type page lists them: the library's
	 * section order, each with its icon (amenityIcons()); amenities in no
	 * section under "Other", last; empty sections left out.
	 *
	 * @param string[]   $names   Amenity names.
	 * @param array|null $library AmenityService::display() (read when null).
	 * @return array[] `{ name, items: { name, icon }[] }`.
	 */
	public static function amenityGroups( array $names, ?array $library = null ): array {
		if ( ! $names ) {
			return array();
		}
		$library = $library ?? ( new \RadiusTheme\RadiusHotelBooking\Services\Inventory\AmenityService() )->display();
		$icons   = self::amenityIcons( $names, $library );
		$groups  = array();
		foreach ( (array) ( $library['sections'] ?? array() ) as $section ) {
			$groups[ (int) $section['id'] ] = array(
				'name'  => ContentText::text( (string) $section['name'], ContentText::SECTION ),
				'items' => array(),
			);
		}
		$other = array(
			'name'  => __( 'Other', 'radius-hotel-booking' ),
			'items' => array(),
		);
		foreach ( $names as $name ) {
			$section = (int) ( $library['amenities'][ mb_strtolower( (string) $name ) ]['section'] ?? 0 );
			$item    = array(
				'name' => ContentText::text( (string) $name, ContentText::AMENITY ),
				'icon' => $icons[ (string) $name ],
			);
			if ( isset( $groups[ $section ] ) ) {
				$groups[ $section ]['items'][] = $item;
			} else {
				$other['items'][] = $item;
			}
		}
		$groups[] = $other;
		return array_values( array_filter( $groups, static fn( $group ) => (bool) $group['items'] ) );
	}

	/**
	 * A room type's photos: the featured image first, then the gallery, each
	 * once, images only.
	 *
	 * @param int   $featured Featured image id.
	 * @param array $gallery  Gallery attachment ids.
	 * @return int[]
	 */
	public static function imageIds( int $featured, array $gallery ): array {
		$images = array();
		foreach ( array_merge( array( $featured ), array_map( 'intval', $gallery ) ) as $id ) {
			if ( $id > 0 && ! in_array( $id, $images, true ) && wp_attachment_is_image( $id ) ) {
				$images[] = $id;
			}
		}
		return $images;
	}

	/**
	 * The lightbox's slides for some photos (src/gallery): full size with
	 * its smaller sizes as a srcset, a thumbnail and the alt text. The room
	 * type page and the booking form's results both use it.
	 *
	 * @param int[] $ids Attachment ids, in order.
	 * @return array[] `{ src, width, height, alt, thumb, srcSet }`.
	 */
	public static function slides( array $ids ): array {
		$slides = array();
		foreach ( $ids as $id ) {
			$full = wp_get_attachment_image_src( (int) $id, 'full' );
			if ( ! $full ) {
				continue;
			}
			$thumb  = wp_get_attachment_image_src( (int) $id, 'medium' );
			$srcset = array();
			foreach ( array( 'medium_large', 'large', '1536x1536', '2048x2048' ) as $size ) {
				$src = wp_get_attachment_image_src( (int) $id, $size );
				if ( $src && $src[1] < $full[1] ) {
					$srcset[ $src[1] ] = array(
						'src'    => $src[0],
						'width'  => (int) $src[1],
						'height' => (int) $src[2],
					);
				}
			}
			$slides[] = array(
				'src'    => $full[0],
				'width'  => (int) $full[1],
				'height' => (int) $full[2],
				'alt'    => (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ),
				'thumb'  => $thumb ? $thumb[0] : $full[0],
				'srcSet' => array_values( $srcset ),
			);
		}
		return $slides;
	}

	/**
	 * A stored list — PHP-serialised (the ORM's json cast) or JSON.
	 *
	 * @param mixed $value Stored value.
	 * @return array
	 */
	public static function listOf( $value ): array {
		if ( is_array( $value ) ) {
			return $value;
		}
		$value = maybe_unserialize( (string) $value );
		if ( is_array( $value ) ) {
			return $value;
		}
		$json = json_decode( (string) $value, true );
		return is_array( $json ) ? $json : array();
	}

	/**
	 * The stay a rate plan sells, in words.
	 *
	 * @param array $row Catalogue row.
	 * @return string
	 */
	public static function window( array $row ): string {
		$format = (string) get_option( 'time_format', 'H:i' );
		$time   = static fn( $hm ) => $hm ? wp_date( $format, strtotime( '2000-01-01 ' . $hm . ' UTC' ), new \DateTimeZone( 'UTC' ) ) : '';
		if ( 'flexible' === (string) $row['plan_type'] ) {
			$hours = max( 1, (int) round( (int) $row['duration_minutes'] / 60 ) );
			/* translators: %d: number of hours. */
			return sprintf( _n( '%d hour, from the time you choose', '%d hours, from the time you choose', $hours, 'radius-hotel-booking' ), $hours );
		}
		/* translators: 1: start time, 2: end time. */
		return sprintf( __( '%1$s – %2$s', 'radius-hotel-booking' ), $time( (string) $row['start_time'] ), $time( (string) $row['end_time'] ) );
	}
}
