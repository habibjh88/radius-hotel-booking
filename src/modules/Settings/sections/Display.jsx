/**
 * Settings → Display: the brand colour, the room type page's width and, while
 * Pro is not active, whether Pro's features are listed with a PRO badge.
 */
import { __ } from '@wordpress/i18n';

import { Field } from '@/components/common/Form';
import SettingsSection from '@/components/common/SettingsSection';
import BrandColorField from '../BrandColorField';
import { NumberInput, ToggleRow } from './fields';

/**
 * @param {Object}   props          Props.
 * @param {Object}   props.value    Section values.
 * @param {Function} props.setField `setField( key )( value )`.
 * @param {Object}   props.errors   Key => server message.
 * @param {Object}   props.schema   Key => schema.
 * @return {JSX.Element} Tab.
 */
export default function Display( { value, setField, errors, schema } ) {
	return (
		<>
			<SettingsSection
				title={ __( 'Appearance', 'radius-hotel-booking' ) }
				description={ __(
					'How the dashboard and the booking pages look.',
					'radius-hotel-booking'
				) }
			>
				<Field error={ errors.primaryColor }>
					<div>
						<BrandColorField
							value={ value.primaryColor }
							onChange={ setField( 'primaryColor' ) }
						/>
					</div>
				</Field>
			</SettingsSection>
			<SettingsSection
				title={ __( 'Room type page', 'radius-hotel-booking' ) }
				description={ __(
					'The page each room type gets on the website (/rooms/…).',
					'radius-hotel-booking'
				) }
			>
				<Field
					label={ __( 'Content width', 'radius-hotel-booking' ) }
					description={ __(
						'The widest the page content grows. Your theme may still keep it narrower.',
						'radius-hotel-booking'
					) }
					error={ errors.roomPageWidth }
				>
					<NumberInput
						value={ value.roomPageWidth }
						onChange={ setField( 'roomPageWidth' ) }
						unit={ __( 'px', 'radius-hotel-booking' ) }
						limits={ schema?.roomPageWidth }
					/>
				</Field>
			</SettingsSection>
			{ /* With Pro active there is nothing to list. */ }
			{ ! window.radius_hotel_booking_param?.is_addon ? (
				<SettingsSection
					title={ __( 'Pro features', 'radius-hotel-booking' ) }
					description={ __(
						'What the Pro version adds, shown to administrators only.',
						'radius-hotel-booking'
					) }
				>
					<ToggleRow
						label={ __(
							'Show Pro features',
							'radius-hotel-booking'
						) }
						description={ __(
							'List Pro pages, settings and actions with a PRO badge. Turn off to hide them all.',
							'radius-hotel-booking'
						) }
						checked={ value.showProFeatures }
						onChange={ setField( 'showProFeatures' ) }
						error={ errors.showProFeatures }
					/>
				</SettingsSection>
			) : null }
		</>
	);
}
