/**
 * Number stepper: one joined control, − | value | +, icons in the brand
 * colour. A drop-in for `<Input type="number">`: it takes the same props
 * (value, onChange(event), min, max, step, id, name, aria-*, a forwarded
 * ref) and puts them on the inner input. The − / + buttons set the input's
 * value and fire a real `input` event, so controlled inputs, uncontrolled
 * ones and react-hook-form's `register()` all see an ordinary change.
 *
 * Use it for counts and small bounded numbers (guests, rooms, minutes, a
 * day of the month), not for money, where stepping by 1 helps nobody.
 */
import * as React from 'react';
import { __ } from '@wordpress/i18n';
import { Minus, Plus } from 'lucide-react';

import { cn } from '@/lib/utils';

// A − / + segment: brand-coloured icon, soft tint on hover.
const STEP_BUTTON =
	'm-0 flex w-11 shrink-0 cursor-pointer items-center justify-center border-0 bg-transparent p-0 text-primary transition-colors hover:bg-primary-softer focus-visible:bg-primary-softer focus-visible:outline-none disabled:cursor-not-allowed disabled:text-muted-foreground disabled:opacity-50 disabled:hover:bg-transparent';

/**
 * A number, or null when the text is not one.
 *
 * @param {*} raw Value.
 * @return {number|null} Number.
 */
const toNumber = ( raw ) => {
	if ( raw === '' || raw === null || raw === undefined ) {
		return null;
	}
	const number = Number( raw );
	return Number.isFinite( number ) ? number : null;
};

/**
 * Decimals in a step, so 0.1 + 0.2 lands on 0.3.
 *
 * @param {number} step Step.
 * @return {number} Decimals.
 */
const decimalsOf = ( step ) => {
	const text = String( step );
	return text.includes( '.' ) ? text.split( '.' )[ 1 ].length : 0;
};

const NumberStepper = React.forwardRef(
	(
		{
			className,
			inputClassName,
			min,
			max,
			step,
			disabled,
			readOnly,
			value,
			decrementLabel,
			incrementLabel,
			...props
		},
		ref
	) => {
		const inner = React.useRef( null );
		const setRefs = ( node ) => {
			inner.current = node;
			if ( typeof ref === 'function' ) {
				ref( node );
			} else if ( ref ) {
				ref.current = node;
			}
		};

		const low = toNumber( min );
		const high = toNumber( max );
		const by =
			toNumber( step ) && toNumber( step ) > 0 ? Number( step ) : 1;
		const current = toNumber( value );
		const locked = disabled || readOnly;

		const nudge = ( direction ) => {
			const input = inner.current;
			if ( ! input || locked ) {
				return;
			}
			const now = toNumber( input.value );
			let next =
				null === now
					? low ?? 0
					: Number(
							( now + direction * by ).toFixed( decimalsOf( by ) )
					  );
			if ( null !== low ) {
				next = Math.max( low, next );
			}
			if ( null !== high ) {
				next = Math.min( high, next );
			}
			// React tracks the value it last set, so go through the native
			// setter: otherwise it swallows the event as "no change".
			const setter = Object.getOwnPropertyDescriptor(
				window.HTMLInputElement.prototype,
				'value'
			).set;
			setter.call( input, String( next ) );
			input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		};

		return (
			<div
				className={ cn(
					'inline-flex h-[45px] max-w-full items-stretch overflow-hidden rounded-md border border-border bg-white transition-colors focus-within:border-primary',
					// Field marks an error with this class on its child.
					props[ 'aria-invalid' ] && 'border-destructive',
					locked && 'opacity-60',
					className
				) }
			>
				<button
					type="button"
					className={ STEP_BUTTON }
					disabled={
						locked ||
						( null !== current && null !== low && current <= low )
					}
					onClick={ () => nudge( -1 ) }
					aria-label={
						decrementLabel ||
						__( 'Decrease', 'radius-hotel-booking' )
					}
				>
					<Minus className="h-4 w-4" aria-hidden="true" />
				</button>
				<input
					ref={ setRefs }
					type="number"
					inputMode={ by % 1 === 0 ? 'numeric' : 'decimal' }
					min={ min }
					max={ max }
					step={ step }
					value={ value }
					disabled={ disabled }
					readOnly={ readOnly }
					className={ cn(
						'm-0 w-14 min-w-0 flex-1 appearance-none rounded-none border-0 border-x border-solid border-border bg-transparent px-1 py-0 text-center text-base font-semibold text-heading shadow-none outline-none [-moz-appearance:textfield] focus:border-border focus:shadow-none focus:outline-none disabled:cursor-not-allowed [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none',
						inputClassName
					) }
					{ ...props }
				/>
				<button
					type="button"
					className={ STEP_BUTTON }
					disabled={
						locked ||
						( null !== current && null !== high && current >= high )
					}
					onClick={ () => nudge( 1 ) }
					aria-label={
						incrementLabel ||
						__( 'Increase', 'radius-hotel-booking' )
					}
				>
					<Plus className="h-4 w-4" aria-hidden="true" />
				</button>
			</div>
		);
	}
);
NumberStepper.displayName = 'NumberStepper';

export { NumberStepper };
