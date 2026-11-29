/**
 * The words of the status moves, shared by the booking screen and the
 * front desk list (M01).
 */
import { __, _x, sprintf } from '@wordpress/i18n';

import { extraLineAction } from './lineActions';

/**
 * An action in words.
 *
 * @param {string} action Action.
 * @return {string} Label.
 */
export const actionLabel = ( action ) =>
	( {
		approve: __( 'Approve', 'radius-hotel-booking' ),
		decline: __( 'Decline', 'radius-hotel-booking' ),
		cancel: _x(
			'Cancel',
			'action: cancel this room',
			'radius-hotel-booking'
		),
		check_in: __( 'Check in', 'radius-hotel-booking' ),
		check_out: __( 'Check out', 'radius-hotel-booking' ),
		no_show: _x(
			'No-show',
			'action: mark the guest as not arrived',
			'radius-hotel-booking'
		),
		undo_check_in: __( 'Undo check-in', 'radius-hotel-booking' ),
	} )[ action ] ||
	// An add-on's action on the room (`./lineActions`).
	extraLineAction( action )?.label ||
	action;

/**
 * The row button of the booking list: the next stay step, short enough
 * to keep the pinned Action column from covering the Status column.
 *
 * @param {string} action `check_in` or `check_out`.
 * @return {string} Label.
 */
export const shortActionLabel = ( action ) =>
	'check_in' === action
		? _x( 'Check in', 'row button: keep it short', 'radius-hotel-booking' )
		: _x(
				'Check out',
				'row button: keep it short',
				'radius-hotel-booking'
		  );

/**
 * The question asked before a move on one room.
 *
 * @param {string} action Action.
 * @param {string} room   Room number.
 * @return {string} Question.
 */
export const lineQuestion = ( action, room ) =>
	sprintf(
		{
			/* translators: %s: room number. */
			decline: __( 'Decline room %s?', 'radius-hotel-booking' ),
			/* translators: %s: room number. */
			cancel: __( 'Cancel room %s?', 'radius-hotel-booking' ),
			/* translators: %s: room number. */
			check_out: __( 'Check out room %s?', 'radius-hotel-booking' ),
			/* translators: %s: room number. */
			no_show: __( 'Mark room %s as a no-show?', 'radius-hotel-booking' ),
			/* translators: %s: room number. */
			undo_check_in: __(
				'Undo the check-in of room %s?',
				'radius-hotel-booking'
			),
		}[ action ] || '%s',
		room
	);
