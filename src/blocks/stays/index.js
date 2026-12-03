/**
 * The *Hotel stay options* block: the rate plan cards. Dynamic: PHP renders it
 * (Frontend\Embeds::stays(), the same template as `[rtbp_stays]`), so the
 * editor shows a placeholder with the options in the sidebar.
 */
import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	Placeholder,
	RangeControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

registerBlockType( 'radius-hotel-booking/stays', {
	apiVersion: 3,
	title: __( 'Hotel stay options', 'radius-hotel-booking' ),
	description: __(
		'Your rate plans as cards, with their times and "from" price.',
		'radius-hotel-booking'
	),
	category: 'radius-hotel-booking',
	icon: 'clock',
	keywords: [ 'hotel', 'stay', 'rate plans', 'prices' ],
	attributes: {
		columns: { type: 'number', default: 3 },
		showPrice: { type: 'boolean', default: true },
	},
	supports: { html: false, multiple: true },
	edit: function Edit( { attributes, setAttributes } ) {
		const { columns, showPrice } = attributes;
		return (
			<div { ...useBlockProps() }>
				<InspectorControls>
					<PanelBody title={ __( 'Layout', 'radius-hotel-booking' ) }>
						<RangeControl
							label={ __( 'Columns', 'radius-hotel-booking' ) }
							value={ columns }
							min={ 2 }
							max={ 4 }
							onChange={ ( value ) =>
								setAttributes( { columns: value || 3 } )
							}
						/>
						<ToggleControl
							label={ __(
								'Show the "from" price',
								'radius-hotel-booking'
							) }
							checked={ showPrice }
							onChange={ ( value ) =>
								setAttributes( { showPrice: value } )
							}
						/>
					</PanelBody>
				</InspectorControls>
				<Placeholder
					icon="clock"
					label={ __( 'Hotel stay options', 'radius-hotel-booking' ) }
					instructions={ __(
						'Your rate plans appear here as cards on the site, with their times and "from" price.',
						'radius-hotel-booking'
					) }
				/>
			</div>
		);
	},
	save: () => null,
} );
