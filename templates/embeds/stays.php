<?php
/**
 * The stay option cards — rendered the same way by `[rtbp_stays]`, the
 * *Hotel stay options* block and the Elementor widget.
 *
 * Override from a theme at `radius-hotel-booking/embeds/stays.php`.
 *
 * @var array  $plans      Rate plans: name, when, icon (sun|moon|clock), features, from, types.
 * @var int    $columns    2–4.
 * @var bool   $show_price Show the "from" price.
 * @var string $book_url   The booking page ('' when none is chosen).
 *
 * @package RadiusTheme\RadiusHotelBooking
 */

use RadiusTheme\RadiusHotelBooking\Support\Icons;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- the template's documented variables, local to rtbp_get_template().
// The template's arguments, from rtbp_get_template() (no extract()).
$plans      = (array) ( $args['plans'] ?? array() );
$columns    = min( 4, max( 2, (int) ( $args['columns'] ?? 3 ) ) );
$show_price = ! empty( $args['show_price'] );
$book_url   = (string) ( $args['book_url'] ?? '' );

// Literal classes, so Tailwind compiles them.
$rtbp_grid = array(
	2 => 'sm:grid-cols-2',
	3 => 'sm:grid-cols-2 lg:grid-cols-3',
	4 => 'sm:grid-cols-2 lg:grid-cols-4',
)[ $columns ];
?>
<div class="rtbp-root rtbp-stays text-foreground"<?php echo \RadiusTheme\RadiusHotelBooking\Support\GuestLanguage::rootAttributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed attribute. ?>>
	<?php if ( ! $plans ) : ?>
		<p class="rounded-xl border border-dashed border-border bg-muted/40 p-6 text-center text-sm text-muted-foreground">
			<?php esc_html_e( 'No stay options to show yet.', 'radius-hotel-booking' ); ?>
		</p>
	<?php else : ?>
		<div class="grid gap-6 <?php echo esc_attr( $rtbp_grid ); ?>">
			<?php foreach ( $plans as $rtbp_plan ) : ?>
				<article class="flex flex-col gap-4 rounded-2xl border border-border bg-card p-6 shadow-sm transition-shadow duration-200 hover:shadow-lg">
					<span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-primary/10 text-primary">
						<?php echo Icons::svg( $rtbp_plan['icon'], 'h-6 w-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised SVG (Icons::svg). ?>
					</span>

					<div class="space-y-1">
						<h3 class="m-0 text-lg font-bold leading-snug text-heading"><?php echo esc_html( $rtbp_plan['name'] ); ?></h3>
						<p class="m-0 text-sm text-muted-foreground"><?php echo esc_html( $rtbp_plan['when'] ); ?></p>
					</div>

					<?php if ( $rtbp_plan['features'] ) : ?>
						<ul class="m-0 flex list-none flex-col gap-1.5 p-0 text-sm text-foreground">
							<?php foreach ( $rtbp_plan['features'] as $rtbp_feature ) : ?>
								<li class="inline-flex items-center gap-2">
									<span class="text-success"><?php echo Icons::svg( 'check', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised SVG (Icons::svg). ?></span>
									<?php echo esc_html( $rtbp_feature ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $show_price || '' !== $book_url ) : ?>
						<div class="mt-auto flex flex-wrap items-end justify-between gap-3 border-t border-border pt-4">
							<div class="min-w-0">
								<?php if ( $show_price ) : ?>
									<span class="block text-xs text-muted-foreground"><?php esc_html_e( 'From', 'radius-hotel-booking' ); ?></span>
									<span class="block text-xl font-bold leading-tight text-heading"><?php echo esc_html( $rtbp_plan['from'] ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( '' !== $book_url ) : ?>
								<a href="<?php echo esc_url( $book_url ); ?>" class="inline-flex h-10 items-center gap-1.5 rounded-md bg-primary px-4 text-sm font-semibold text-primary-foreground no-underline transition-colors hover:bg-primary-hover hover:text-primary-foreground">
									<?php esc_html_e( 'Book now', 'radius-hotel-booking' ); ?>
									<?php echo Icons::svg( 'arrow-right', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised SVG (Icons::svg). ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
