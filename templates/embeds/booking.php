<?php
/**
 * The guest booking flow (M04, 4.3–4.10) — rendered the same way by
 * `[rtbp_booking]`, the *Hotel booking* block and the Elementor widget.
 *
 * The outer element is the mount node the public app takes over
 * (`data-embed` = booking); it reads the search from the URL the search bar
 * sent. The message inside shows only until the app starts — or for a
 * visitor without JavaScript, who is asked to call.
 *
 * Override from a theme at `radius-hotel-booking/embeds/booking.php`; keep the
 * outer element's class and `data-embed`.
 *
 * @var string $phone       The hotel's phone (Settings → General), may be empty.
 * @var string $layout      `steps` (one step at a time) or `onepage`.
 * @var string $display     `inline` (on the page) or `modal` (a button opens a popup).
 * @var string $button_text The popup button's text.
 * @var string $page_url     The booking page (Settings → Public booking), may be empty.
 * @var string $room_details What "Room details" opens: `page` or `popup`.
 * @var string $room_card    Room type design in the results: `classic` or `split`.
 * @var int    $rates_shown  Rates per room type before "Show more rates" (0: all).
 * @var bool   $breakdown    An info icon beside each rate's price opens its price breakdown.
 * @var bool   $room_counts  Show how many rooms are available / free on each room type and rate.
 * @var string $express      Express booking on this form: '' (as in Settings), `yes` or `no`.
 * @var string $express_key  With `yes`: the key the express endpoints accept while the setting is off.
 *
 * @package RadiusTheme\RadiusHotelBooking
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- the template's documented variables, local to rtbp_get_template(); renaming them would break theme overrides.

// The template's arguments, from rtbp_get_template() (no extract()).
$phone       = (string) ( $args['phone'] ?? '' );
$layout      = $args['layout'] ?? \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['layout'];
$display     = $args['display'] ?? 'inline';
$button_text = $args['button_text'] ?? __( 'Book now', 'radius-hotel-booking' );
$page_url    = $args['page_url'] ?? '';
$room_details = $args['room_details'] ?? \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['room_details'];
$room_card    = $args['room_card'] ?? \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['room_card'];
$rates_shown  = (int) ( $args['rates_shown'] ?? \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['rates_shown'] );
$breakdown    = $args['breakdown'] ?? 'yes' === \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['price_breakdown'];
$breakdown    = ! empty( $breakdown );
$room_counts  = $args['room_counts'] ?? 'yes' === \RadiusTheme\RadiusHotelBooking\Frontend\Embeds::BOOKING_DEFAULTS['room_counts'];
$room_counts  = ! empty( $room_counts );
$express      = in_array( $args['express'] ?? '', array( 'yes', 'no' ), true ) ? $args['express'] : '';
$express_key  = 'yes' === $express ? (string) ( $args['express_key'] ?? '' ) : '';
?>
<?php if ( 'modal' === $display ) : ?>
	<?php // Before the app starts (or without JavaScript) the button is a link to the booking page. ?>
	<div class="rtbp-root rtbp-site-mount" data-embed="booking" data-display="modal"<?php echo \RadiusTheme\RadiusHotelBooking\Support\GuestLanguage::rootAttributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed attribute. ?> data-layout="<?php echo esc_attr( $layout ); ?>" data-room-details="<?php echo esc_attr( $room_details ); ?>" data-room-card="<?php echo esc_attr( $room_card ); ?>" data-rates-shown="<?php echo (int) $rates_shown; ?>" data-price-breakdown="<?php echo $breakdown ? 'yes' : 'no'; ?>" data-room-counts="<?php echo $room_counts ? 'yes' : 'no'; ?>" data-express="<?php echo esc_attr( $express ); ?>" data-express-key="<?php echo esc_attr( $express_key ); ?>" data-button-text="<?php echo esc_attr( $button_text ); ?>">
		<a class="rtbp-book-now inline-flex min-h-[44px] items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-base font-semibold text-primary-foreground no-underline shadow-sm hover:bg-primary-hover hover:text-primary-foreground" href="<?php echo esc_url( '' !== $page_url ? $page_url : '#rtbp-booking' ); ?>">
			<?php echo esc_html( $button_text ); ?>
		</a>
	</div>
<?php else : ?>
	<?php // Room reserved for the app, so the page below does not jump when it loads. ?>
	<div class="rtbp-root rtbp-site-mount min-h-[36rem]" data-embed="booking"<?php echo \RadiusTheme\RadiusHotelBooking\Support\GuestLanguage::rootAttributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed attribute. ?> data-layout="<?php echo esc_attr( $layout ); ?>" data-room-details="<?php echo esc_attr( $room_details ); ?>" data-room-card="<?php echo esc_attr( $room_card ); ?>" data-rates-shown="<?php echo (int) $rates_shown; ?>" data-price-breakdown="<?php echo $breakdown ? 'yes' : 'no'; ?>" data-room-counts="<?php echo $room_counts ? 'yes' : 'no'; ?>" data-express="<?php echo esc_attr( $express ); ?>" data-express-key="<?php echo esc_attr( $express_key ); ?>">
		<p class="rtbp-booking-fallback text-sm text-muted-foreground">
			<?php
			if ( '' !== $phone ) {
				printf(
					/* translators: %s: the hotel's phone number. */
					esc_html__( 'Loading the booking form… If it does not appear, please call us on %s to book.', 'radius-hotel-booking' ),
					esc_html( $phone )
				);
			} else {
				esc_html_e( 'Loading the booking form…', 'radius-hotel-booking' );
			}
			?>
		</p>
	</div>
<?php endif; ?>
