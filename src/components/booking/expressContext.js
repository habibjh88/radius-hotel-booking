/**
 * Express booking on one booking form: the embed's `express` attribute
 * (`[rtbp_booking express="yes|no"]`, the block or the Elementor widget)
 * overrides Settings → Guest accounts → Express booking for that form only.
 *
 * - `mode` '' follows the settings; 'yes' shows the button and the guest
 *   details offer; 'no' hides both.
 * - `key` (with 'yes'): sent with the express requests so the server answers
 *   this form while the setting is off (ExpressCheckout::available()).
 */
import { createContext, useContext } from 'react';

import { accountSettings } from './AccountBar';

export const ExpressContext = createContext( { mode: '', key: '' } );

/**
 * This form's express choice.
 *
 * @return {{ mode: string, key: string }} Choice.
 */
export function useExpressEmbed() {
	return useContext( ExpressContext );
}

/**
 * accountSettings() with this form's express choice applied.
 *
 * @return {Object} Settings.
 */
export function useAccountSettings() {
	const { mode } = useExpressEmbed();
	const settings = accountSettings();
	if ( 'yes' === mode ) {
		return { ...settings, express: true, showExpress: true };
	}
	if ( 'no' === mode ) {
		return { ...settings, express: false, showExpress: false };
	}
	return settings;
}
