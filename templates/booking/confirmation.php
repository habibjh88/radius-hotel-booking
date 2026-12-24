<?php
/**
 * The guest's booking page (M05, 5.2, 5.4): status, rooms, money, the
 * deadline counted down, how to pay, the invoice and receipts.
 *
 * Override from a theme at `radius-hotel-booking/booking/confirmation.php`.
 *
 * @var array $view      `GuestBookingView::data()`.
 * @var array $languages The language links `{ locale, label, flag, url, current }`; empty with one language.
 *
 * @package RadiusTheme\RadiusHotelBooking
 */

use RadiusTheme\RadiusHotelBooking\Support\Dates;
use RadiusTheme\RadiusHotelBooking\Support\Money;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- the template's documented variables, local to rtbp_get_template().
// The template's arguments, from rtbp_get_template() (no extract()).
$view           = (array) ( $args['view'] ?? array() );
$rtbp_languages = (array) ( $args['languages'] ?? array() );

$rtbp_fmt   = static fn( $iso, $type = 'datetime' ) => $iso ? Dates::format( Dates::from_iso( (string) $iso ), $type ) : '';
$rtbp_state = array(
	'pending'     => __( 'We have received your booking. The hotel will confirm it shortly.', 'radius-hotel-booking' ),
	'confirmed'   => __( 'Your booking is confirmed.', 'radius-hotel-booking' ),
	'checked_in'  => __( 'Welcome! Enjoy your stay.', 'radius-hotel-booking' ),
	'checked_out' => __( 'Thank you for staying with us.', 'radius-hotel-booking' ),
	'cancelled'   => __( 'This booking was cancelled.', 'radius-hotel-booking' ),
	'declined'    => __( 'The hotel could not accept this booking.', 'radius-hotel-booking' ),
	'no_show'     => __( 'This booking is closed.', 'radius-hotel-booking' ),
);
$rtbp_due   = (float) $view['balance_due'];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="robots" content="noindex, nofollow" />
	<title>
	<?php
	/* translators: 1: booking reference, 2: hotel name. */
	echo esc_html( sprintf( __( 'Booking %1$s · %2$s', 'radius-hotel-booking' ), $view['reference'], $view['hotel']['name'] ) );
	?>
	</title>
	<?php wp_print_styles( 'rtbp-booking-confirmation' ); ?>
</head>
<body>
<div class="wrap">
	<div class="hotel">
		<?php if ( ! empty( $view['hotel']['logo'] ) ) : ?>
			<img src="<?php echo esc_url( $view['hotel']['logo'] ); ?>" alt="" />
		<?php endif; ?>
		<h1><?php echo esc_html( $view['hotel']['name'] ); ?></h1>
	</div>

	<?php if ( $rtbp_languages ) : ?>
		<nav class="languages" aria-label="<?php esc_attr_e( 'Language', 'radius-hotel-booking' ); ?>">
			<?php foreach ( $rtbp_languages as $rtbp_language ) : ?>
				<a href="<?php echo esc_url( $rtbp_language['url'] ); ?>" hreflang="<?php echo esc_attr( str_replace( '_', '-', $rtbp_language['locale'] ) ); ?>" lang="<?php echo esc_attr( str_replace( '_', '-', $rtbp_language['locale'] ) ); ?>"<?php echo $rtbp_language['current'] ? ' aria-current="true"' : ''; ?>>
					<?php if ( '' !== $rtbp_language['flag'] ) : ?>
						<span aria-hidden="true"><?php echo esc_html( $rtbp_language['flag'] ); ?></span>
					<?php endif; ?>
					<?php echo esc_html( $rtbp_language['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<div class="card">
		<div class="muted"><?php esc_html_e( 'Booking', 'radius-hotel-booking' ); ?></div>
		<p class="ref"><?php echo esc_html( $view['reference'] ); ?></p>
		<p class="lead <?php echo in_array( $view['status'], array( 'cancelled', 'declined' ), true ) ? 'bad' : ''; ?>"><?php echo esc_html( $rtbp_state[ $view['status'] ] ?? '' ); ?></p>
		<?php if ( '' !== $view['guest_name'] ) : ?>
			<p class="muted">
			<?php
			/* translators: %s: guest name. */
			echo esc_html( sprintf( __( 'In the name of %s', 'radius-hotel-booking' ), $view['guest_name'] ) );
			?>
			</p>
		<?php endif; ?>
	</div>

	<?php
	/**
	 * After the booking's status card: room for an add-on's card (Pro's booking QR code).
	 *
	 * @param array $view `GuestBookingView::data()`.
	 */
	do_action( 'rtbp_booking_confirmation_after_status', $view );
	?>

	<div class="card">
		<h2><?php esc_html_e( 'Your stay', 'radius-hotel-booking' ); ?></h2>
		<?php foreach ( $view['rooms'] as $rtbp_room ) : ?>
			<div class="row">
				<div class="<?php echo $rtbp_room['charged'] ? '' : 'strike'; ?>">
					<div class="strong">
					<?php
					/* translators: 1: room number, 2: rate name. */
					echo esc_html( sprintf( __( 'Room %1$s · %2$s', 'radius-hotel-booking' ), $rtbp_room['room'], $rtbp_room['rate_plan'] ) );
					?>
					</div>
					<div class="muted"><?php echo esc_html( $rtbp_fmt( $rtbp_room['start'] ) . ' → ' . $rtbp_fmt( $rtbp_room['end'] ) ); ?></div>
				</div>
				<div class="<?php echo $rtbp_room['charged'] ? '' : 'strike'; ?>"><?php echo esc_html( Money::format( $rtbp_room['total'] ) ); ?></div>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="card">
		<h2><?php esc_html_e( 'Payment', 'radius-hotel-booking' ); ?></h2>
		<?php foreach ( (array) ( $view['charges'] ?? array() ) as $rtbp_charge ) : ?>
			<div class="row"><span><?php echo esc_html( $rtbp_charge['label'] ); ?></span><span><?php echo esc_html( Money::format( $rtbp_charge['amount'] ) ); ?></span></div>
		<?php endforeach; ?>
		<div class="row"><span><?php esc_html_e( 'Total', 'radius-hotel-booking' ); ?></span><span class="strong"><?php echo esc_html( Money::format( $view['total'] ) ); ?></span></div>
		<?php if ( $view['paid_total'] > 0 ) : ?>
			<div class="row"><span><?php esc_html_e( 'Paid', 'radius-hotel-booking' ); ?></span><span><?php echo esc_html( Money::format( $view['paid_total'] ) ); ?></span></div>
		<?php endif; ?>
		<?php if ( $rtbp_due > 0 ) : ?>
			<div class="row"><span class="strong"><?php esc_html_e( 'To pay', 'radius-hotel-booking' ); ?></span><span class="strong due"><?php echo esc_html( Money::format( $rtbp_due ) ); ?></span></div>
		<?php elseif ( 'paid' === $view['payment_status'] ) : ?>
			<div class="row"><span class="strong ok"><?php esc_html_e( 'Paid in full. Thank you!', 'radius-hotel-booking' ); ?></span></div>
		<?php endif; ?>

		<?php if ( ! empty( $view['payments'] ) ) : ?>
			<div class="payments">
				<div class="muted strong" style="margin: 12px 0 4px;"><?php esc_html_e( 'Payments', 'radius-hotel-booking' ); ?></div>
				<?php foreach ( $view['payments'] as $rtbp_payment ) : ?>
					<div class="row">
						<div>
							<div class="strong">
							<?php
							echo esc_html(
								'refund' === $rtbp_payment['type']
									/* translators: %s: payment method, e.g. Wave. */
									? sprintf( __( 'Refund · %s', 'radius-hotel-booking' ), $rtbp_payment['method'] )
									: $rtbp_payment['method']
							);
							?>
							</div>
							<div class="muted">
							<?php
							echo esc_html( $rtbp_fmt( $rtbp_payment['received_at'] ) );
							if ( '' !== $rtbp_payment['reference'] ) {
								/* translators: %s: payment reference, e.g. a transaction number. */
								echo ' · ' . esc_html( sprintf( __( 'Ref. %s', 'radius-hotel-booking' ), $rtbp_payment['reference'] ) );
							}
							?>
							</div>
							<?php if ( '' !== $rtbp_payment['url'] ) : ?>
								<a class="muted" href="<?php echo esc_url( $rtbp_payment['url'] ); ?>" target="_blank" rel="noopener">
								<?php
								/* translators: %s: receipt number. */
								echo esc_html( sprintf( __( 'Receipt %s', 'radius-hotel-booking' ), $rtbp_payment['receipt_no'] ) );
								?>
								</a>
							<?php endif; ?>
						</div>
						<div class="strong"><?php echo esc_html( ( 'refund' === $rtbp_payment['type'] ? '−' : '' ) . Money::format( $rtbp_payment['amount'] ) ); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $view['instructions'] && $view['payment_due_at'] ) : ?>
			<div class="deadline <?php echo $view['overdue'] ? 'late' : ''; ?>" data-due="<?php echo esc_attr( $view['payment_due_at'] ); ?>">
				<?php if ( $view['overdue'] ) : ?>
					<?php
					/* translators: %s: date and time. */
					echo esc_html( sprintf( __( 'The payment was due %s. Please pay now or contact the hotel: your room may be released.', 'radius-hotel-booking' ), $rtbp_fmt( $view['payment_due_at'] ) ) );
					?>
				<?php else : ?>
					<?php
					/* translators: %s: date and time. */
					echo esc_html( sprintf( __( 'Please pay before %s.', 'radius-hotel-booking' ), $rtbp_fmt( $view['payment_due_at'] ) ) );
					?>
					<strong class="rtbp-left"></strong>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $view['instructions'] ) : ?>
			<div class="quote">
				<?php
				/* translators: %s: booking reference. */
				echo wp_kses( sprintf( __( 'Quote the reference %s with your payment.', 'radius-hotel-booking' ), '<strong>' . esc_html( $view['reference'] ) . '</strong>' ), array( 'strong' => array() ) );
				?>
			</div>
			<?php foreach ( $view['instructions'] as $rtbp_method ) : ?>
				<div class="method">
					<h3>
						<?php if ( ! empty( $rtbp_method['icon'] ) ) : ?>
							<span class="method-icon"><?php echo RadiusTheme\RadiusHotelBooking\Support\Icons::svg( $rtbp_method['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised SVG from the plugin's icon files. ?></span>
						<?php endif; ?>
						<?php echo esc_html( $rtbp_method['label'] ); ?>
					</h3>
					<?php if ( '' !== $rtbp_method['instructions'] ) : ?>
						<p><?php echo esc_html( $rtbp_method['instructions'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $rtbp_method['account'] ) : ?>
						<?php
						// A payment link in the account details is clickable.
						$rtbp_link_tags = array(
							'a' => array(
								'href'   => true,
								'target' => true,
								'rel'    => true,
							),
						);
						?>
						<div class="account"><?php echo wp_kses( rtbp_clickable_text( $rtbp_method['account'] ), $rtbp_link_tags ); ?></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

	<?php if ( $view['invoice'] || ( $view['receipts'] && ! isset( $view['payments'] ) ) ) : ?>
	<div class="card links">
		<h2><?php esc_html_e( 'Documents', 'radius-hotel-booking' ); ?></h2>
		<?php if ( $view['invoice'] ) : ?>
			<p style="margin: 0 0 8px;"><a class="btn" href="<?php echo esc_url( $view['invoice']['url'] ); ?>" target="_blank" rel="noopener">
			<?php
			/* translators: %s: invoice number. */
			echo esc_html( sprintf( __( 'Invoice %s', 'radius-hotel-booking' ), $view['invoice']['number'] ) );
			?>
			</a></p>
		<?php endif; ?>
		<?php foreach ( isset( $view['payments'] ) ? array() : $view['receipts'] as $rtbp_receipt ) : ?>
			<p style="margin: 4px 0;"><a href="<?php echo esc_url( $rtbp_receipt['url'] ); ?>" target="_blank" rel="noopener">
			<?php
			/* translators: 1: receipt number, 2: amount. */
			echo esc_html( sprintf( __( 'Receipt %1$s · %2$s', 'radius-hotel-booking' ), $rtbp_receipt['number'], Money::format( $rtbp_receipt['amount'] ) ) );
			?>
			</a></p>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<div class="card muted">
		<?php echo esc_html( implode( ' · ', array_filter( array( $view['hotel']['phone'], $view['hotel']['email'] ) ) ) ); ?>
		<?php if ( '' !== $view['hotel']['address'] ) : ?>
			<div class="address"><?php echo esc_html( $view['hotel']['address'] ); ?></div>
		<?php endif; ?>
	</div>
</div>
<?php wp_print_scripts( 'rtbp-booking-confirmation' ); ?>
</body>
</html>
