/**
 * The language switch beside a translatable field of an edit form (room
 * type, rate plan). The original language's button edits the text as typed;
 * another language's button edits its translation, saved with the form into
 * the same store as System → Translations (Support\ContentText). Shown only
 * when the site has more than one dashboard language and the user may
 * translate (`room_types.translate`).
 *
 * Usage in a form:
 *   const content = useContentFields( { name: 'room type name' }, { name: type?.name } );
 *   <Field action={ content.switcher( 'name' ) } description={ content.help( 'name', … ) }>
 *     { content.showsOriginal( 'name' ) ? <Input { ...register( 'name' ) } /> : <Input { ...content.inputProps( 'name' ) } /> }
 *   </Field>
 *   after the form saved: await content.save( { name: saved.name } );
 */
import { useState } from 'react';
import { useQueryClient } from '@tanstack/react-query';
import { __, sprintf } from '@wordpress/i18n';

import { useAccess } from '@/lib/access';
import { cn } from '@/lib/utils';
import {
	CONTENT_TRANSLATIONS_KEY,
	useContentTranslations,
	useSaveContentTranslations,
} from '@/modules/ContentTranslations/api';

/**
 * Line breaks as the server stores them.
 *
 * @param {string} text Text.
 * @return {string} Text.
 */
const normalise = ( text ) => String( text ?? '' ).replace( /\r\n?/g, '\n' );

/**
 * @param {Object<string, string>} contexts  Field => content context.
 * @param {Object<string, string>} originals Field => the text as saved.
 * @return {Object} Helpers (see the file comment).
 */
export function useContentFields( contexts, originals ) {
	const allowed = 'locked' !== useAccess( 'room_types.translate' );
	const query = useContentTranslations( { enabled: allowed } );
	const save = useSaveContentTranslations();
	const client = useQueryClient();
	const languages = query.data?.languages || [];
	const enabled = allowed && languages.length > 1;

	// Field => locale shown, and field => locale => unsaved translation.
	const [ active, setActive ] = useState( {} );
	const [ drafts, setDrafts ] = useState( {} );

	const item = ( field ) => {
		const text = normalise( originals[ field ] );
		return ( query.data?.items || [] ).find(
			( i ) => i.context === contexts[ field ] && i.text === text
		);
	};
	const sourceOf = ( field ) =>
		item( field )?.source || query.data?.default || '';
	const shown = ( field ) => active[ field ] || sourceOf( field );
	const showsOriginal = ( field ) =>
		! enabled || shown( field ) === sourceOf( field );
	const valueIn = ( field, locale ) =>
		drafts[ field ]?.[ locale ] ??
		item( field )?.translations?.[ locale ] ??
		'';

	const dirty = Object.values( drafts ).some(
		( byLocale ) => Object.keys( byLocale ).length > 0
	);

	// `group`: fields switched together (a list such as tags); `field` gives the state.
	const switcher = ( field, group = [ field ] ) => {
		if ( ! enabled ) {
			return null;
		}
		return (
			<span
				className="inline-flex shrink-0 overflow-hidden rounded-md border border-border"
				role="group"
				aria-label={ __( 'Language', 'radius-hotel-booking' ) }
			>
				{ languages.map( ( l ) => {
					const on = shown( field ) === l.locale;
					return (
						<button
							key={ l.locale }
							type="button"
							title={ l.label }
							aria-pressed={ on }
							onClick={ () =>
								setActive( ( a ) => {
									const next = { ...a, [ field ]: l.locale };
									group.forEach( ( f ) => {
										next[ f ] = l.locale;
									} );
									return next;
								} )
							}
							className={ cn(
								'h-6 border-0 px-2 text-xs font-semibold uppercase',
								on
									? 'bg-primary text-primary-foreground'
									: 'bg-card text-muted-foreground hover:text-heading'
							) }
						>
							{ l.locale.split( '_' )[ 0 ] }
						</button>
					);
				} ) }
			</span>
		);
	};

	// Help under a field: the usual text for the original, else what the box holds.
	const help = ( field, original ) => {
		if ( showsOriginal( field ) ) {
			return original;
		}
		const lang = languages.find( ( l ) => l.locale === shown( field ) );
		return sprintf(
			/* translators: %s: language name, e.g. Français. */
			__(
				'Translation into %s. Left empty, guests see the original text.',
				'radius-hotel-booking'
			),
			lang?.label || shown( field )
		);
	};

	const inputProps = ( field ) => {
		const locale = shown( field );
		return {
			value: valueIn( field, locale ),
			onChange: ( e ) =>
				setDrafts( ( d ) => ( {
					...d,
					[ field ]: {
						...( d[ field ] || {} ),
						[ locale ]: e.target.value,
					},
				} ) ),
			placeholder: normalise( originals[ field ] ),
			lang: locale.replace( '_', '-' ),
		};
	};

	/**
	 * Save the translations under the text as just saved; translations of a
	 * text that changed are carried over to the new text.
	 *
	 * @param {Object<string, string>} saved Field => text as saved now.
	 * @return {Promise<void>}
	 */
	const saveAll = async ( saved ) => {
		if ( ! enabled ) {
			return;
		}
		const entries = [];
		Object.keys( contexts ).forEach( ( field ) => {
			const text = normalise( saved[ field ] );
			const changedText = text !== normalise( originals[ field ] );
			if ( ! text.trim() || ( ! changedText && ! drafts[ field ] ) ) {
				return;
			}
			const source = sourceOf( field );
			const translations = {};
			languages.forEach( ( l ) => {
				if ( l.locale !== source ) {
					translations[ l.locale ] = valueIn( field, l.locale );
				}
			} );
			entries.push( {
				context: contexts[ field ],
				text,
				source,
				translations,
			} );
		} );
		if ( entries.length ) {
			await save.mutateAsync( { entries } );
		} else {
			client.invalidateQueries( { queryKey: CONTENT_TRANSLATIONS_KEY } );
		}
		setDrafts( {} );
	};

	return {
		enabled,
		dirty,
		// The language a field shows now (locale).
		shown,
		switcher,
		help,
		showsOriginal,
		inputProps,
		save: saveAll,
		reset: () => setDrafts( {} ),
	};
}
