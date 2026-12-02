/**
 * The hold's countdown (2.14): how long the chosen rooms stay held. Amber in
 * the last two minutes; once expired, the rooms are checked again when the
 * booking is confirmed.
 */
import { useEffect, useState } from 'react';
import { __, sprintf } from '@wordpress/i18n';
import { Timer } from 'lucide-react';

import { cn } from '@/lib/utils';

/**
 * @param {Object}  props           Props.
 * @param {string}  props.expiresAt ISO 8601.
 * @param {boolean} props.expired   The holds ran out.
 * @return {JSX.Element|null} Chip.
 */
export default function HoldChip( { expiresAt, expired } ) {
	const [ now, setNow ] = useState( Date.now() );
	useEffect( () => {
		const timer = window.setInterval( () => setNow( Date.now() ), 1000 );
		return () => window.clearInterval( timer );
	}, [] );

	if ( ! expiresAt ) {
		return null;
	}
	const left = Math.max( 0, new Date( expiresAt ).getTime() - now );
	const minutes = Math.floor( left / 60000 );
	const seconds = Math.floor( ( left % 60000 ) / 1000 );
	const over = expired || left <= 0;

	// The sentence stays fixed and only the countdown changes, so a page
	// translator (GTranslate) translates the words once instead of every
	// second (the chip blinked between languages), and leaves the countdown,
	// which it would read as a time of day.
	const [ before, after = '' ] = __(
		/* translators: %s: time left, e.g. 9 min 05 s. */
		'Rooms held for %s',
		'radius-hotel-booking'
	).split( '%s' );
	const clock = minutes
		? sprintf(
				/* translators: Time left on a hold. 1: minutes, 2: seconds (two digits). */
				__( '%1$d min %2$s s', 'radius-hotel-booking' ),
				minutes,
				String( seconds ).padStart( 2, '0' )
		  )
		: sprintf(
				/* translators: Time left on a hold, under a minute. %d: seconds. */
				__( '%d s', 'radius-hotel-booking' ),
				seconds
		  );

	return (
		<span
			className={ cn(
				'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold',
				over && 'bg-muted text-muted-foreground',
				! over && left <= 120000 && 'bg-warning-soft text-warning',
				! over && left > 120000 && 'bg-primary-soft text-primary'
			) }
			role="timer"
			aria-live="off"
		>
			<Timer className="h-3.5 w-3.5" aria-hidden="true" />
			{ over ? (
				__(
					'Hold expired: rooms are checked again on confirm',
					'radius-hotel-booking'
				)
			) : (
				// A flex gap, not a space: page translators drop the space.
				<span className="inline-flex items-center gap-1">
					{ before.trim() && <span>{ before.trim() }</span> }
					<span
						className="notranslate whitespace-nowrap tabular-nums"
						translate="no"
					>
						{ clock }
					</span>
					{ after.trim() && <span>{ after.trim() }</span> }
				</span>
			) }
		</span>
	);
}
