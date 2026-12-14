/**
 * Translations (System): the hotel's own text — room type names and
 * descriptions, rate plan names and tags, amenities and their sections, floors,
 * and text add-ons list (`rtbp.content.kinds`) — with
 * the language each text is typed in (the site language unless marked) and a
 * translation into each other dashboard language. In its own language's tab a
 * text shows filled in as the original. Guests see the translation for their
 * language on the room page, the rooms list and the booking form; text left
 * untranslated shows as typed. Saved by `PUT content-translations`
 * (Support\ContentText); the edit forms keep showing the text as typed.
 */
import { useEffect, useMemo, useState } from 'react';
import { __, sprintf } from '@wordpress/i18n';
import { applyFilters } from '@wordpress/hooks';
import { Copy, Languages, Search } from 'lucide-react';

import EmptyState from '@/components/common/EmptyState';
import FilterTabs from '@/components/common/FilterTabs';
import LeaveGuard from '@/components/common/LeaveGuard';
import Panel from '@/components/common/Panel';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Skeleton } from '@/components/ui/skeleton';
import { Textarea } from '@/components/ui/textarea';
import { toast, toastError } from '@/lib/toast';
import { cn } from '@/lib/utils';

import { useContentTranslations, useSaveContentTranslations } from './api';

/**
 * The kinds of content, in screen order (contexts from ContentText).
 *
 * @return {Array<{context: string, title: string, long?: boolean, help?: string}>} Kinds.
 */
const kinds = () => [
	{
		context: 'room type name',
		title: __( 'Room type names', 'radius-hotel-booking' ),
	},
	{
		context: 'room type short description',
		title: __( 'Room type short descriptions', 'radius-hotel-booking' ),
		long: true,
	},
	{
		context: 'room type description',
		title: __( 'Room type descriptions', 'radius-hotel-booking' ),
		long: true,
		help: __( 'Basic HTML is allowed.', 'radius-hotel-booking' ),
	},
	{
		context: 'rate plan name',
		title: __( 'Rate plan names', 'radius-hotel-booking' ),
	},
	{
		context: 'rate plan tag',
		title: __( 'Rate plan tags', 'radius-hotel-booking' ),
	},
	{
		context: 'rate plan policy',
		title: __( 'Rate plan policies', 'radius-hotel-booking' ),
		long: true,
		help: __(
			'Basic formatting is allowed. Start a line with * or - for a bullet point.',
			'radius-hotel-booking'
		),
	},
	{
		context: 'rate plan check-in rules',
		title: __(
			'Rate plan check-in and check-out rules',
			'radius-hotel-booking'
		),
		long: true,
		help: __( 'One rule per line.', 'radius-hotel-booking' ),
	},
	{
		context: 'amenity section',
		title: __( 'Amenity sections', 'radius-hotel-booking' ),
	},
	{
		context: 'amenity',
		title: __( 'Amenities', 'radius-hotel-booking' ),
	},
	{
		context: 'floor name',
		title: __( 'Floor names', 'radius-hotel-booking' ),
	},
];

/**
 * The built-in kinds plus those an add-on lists on `rtbp.content.kinds`
 * (each `{ context, title, long?, help? }`, its text sent by the PHP filter
 * `rtbp_content_strings`).
 *
 * @return {Array} Kinds.
 */
const allKinds = () => {
	const list = applyFilters( 'rtbp.content.kinds', kinds() );
	return Array.isArray( list )
		? list.filter( ( k ) => k && 'string' === typeof k.context )
		: kinds();
};

/**
 * The language to start on: the first one offered.
 *
 * @param {Array} languages Languages.
 * @return {string} Locale.
 */
const firstLocale = ( languages ) => languages[ 0 ]?.locale || '';

/**
 * A language's tab or menu label.
 *
 * @param {Object} l Language `{ flag, label }`.
 * @return {string} Label.
 */
const languageLabel = ( l ) => `${ l.flag ? l.flag + ' ' : '' }${ l.label }`;

export default function ContentTranslations() {
	const query = useContentTranslations();
	const save = useSaveContentTranslations();
	const languages = query.data?.languages || [];
	// Only text of a kind listed here (an add-on's kinds come with its screen).
	const kindList = useMemo( () => allKinds(), [] );
	const items = useMemo( () => {
		const contexts = kindList.map( ( k ) => k.context );
		return ( query.data?.items || [] ).filter( ( item ) =>
			contexts.includes( item.context )
		);
	}, [ query.data, kindList ] );

	const [ locale, setLocale ] = useState( '' );
	const [ show, setShow ] = useState( 'all' );
	const [ search, setSearch ] = useState( '' );
	// Unsaved edits: locale => key => text.
	const [ drafts, setDrafts ] = useState( {} );

	useEffect( () => {
		if ( ! locale && languages.length ) {
			setLocale( firstLocale( languages ) );
		}
	}, [ locale, languages ] );

	const saved = ( item, loc ) => item.translations?.[ loc ] || '';
	// In the language it is typed in, a text is the original, not a translation.
	const isOriginal = ( item ) => item.source === locale;
	const valueOf = ( item ) =>
		isOriginal( item )
			? item.text
			: drafts[ locale ]?.[ item.key ] ?? saved( item, locale );
	const copyTitle = __( 'Copy the original text', 'radius-hotel-booking' );
	const languageOf = ( loc ) => languages.find( ( l ) => l.locale === loc );

	// Only the edits that differ from what is saved.
	const changed = useMemo( () => {
		const out = {};
		Object.entries( drafts ).forEach( ( [ loc, keys ] ) => {
			Object.entries( keys ).forEach( ( [ key, text ] ) => {
				const item = items.find( ( i ) => i.key === key );
				if ( item && ( text || '' ) !== saved( item, loc ) ) {
					out[ loc ] = { ...( out[ loc ] || {} ), [ key ]: text };
				}
			} );
		} );
		return out;
	}, [ drafts, items ] );
	const dirty = Object.keys( changed ).length > 0;

	const needsTranslation = ( item ) =>
		! isOriginal( item ) && ! valueOf( item ).trim();
	const missing = items.filter( needsTranslation ).length;
	const term = search.trim().toLowerCase();
	const visible = items.filter(
		( item ) =>
			( 'all' === show || needsTranslation( item ) ) &&
			( ! term ||
				item.text.toLowerCase().includes( term ) ||
				valueOf( item ).toLowerCase().includes( term ) )
	);

	const edit = ( key, text ) =>
		setDrafts( ( d ) => ( {
			...d,
			[ locale ]: { ...( d[ locale ] || {} ), [ key ]: text },
		} ) );

	// Save every change in one go; true when it worked.
	const saveAll = async () => {
		try {
			await save.mutateAsync( {
				translations: changed,
			} );
			setDrafts( {} );
			toast.success(
				__( 'Translations saved.', 'radius-hotel-booking' )
			);
			return true;
		} catch ( error ) {
			toastError(
				error,
				__(
					'The translations could not be saved.',
					'radius-hotel-booking'
				)
			);
			return false;
		}
	};

	if ( query.isLoading ) {
		return (
			<div className="space-y-4" role="status" aria-live="polite">
				<Skeleton className="h-24 w-full rounded-xl" />
				<Skeleton className="h-64 w-full rounded-xl" />
			</div>
		);
	}
	if ( query.error ) {
		return (
			<Panel>
				<div
					className="flex flex-wrap items-center justify-between gap-3 p-5"
					role="alert"
				>
					<p className="m-0 text-sm text-destructive">
						{ query.error.message ||
							__(
								'The translations could not be loaded.',
								'radius-hotel-booking'
							) }
					</p>
					<Button
						type="button"
						variant="outline"
						onClick={ () => query.refetch() }
					>
						{ __( 'Try again', 'radius-hotel-booking' ) }
					</Button>
				</div>
			</Panel>
		);
	}
	if ( ! items.length ) {
		return (
			<EmptyState
				icon={ Languages }
				title={ __(
					'Nothing to translate yet',
					'radius-hotel-booking'
				) }
				description={ __(
					'Room types, rate plans, amenities and floors appear here once they are added.',
					'radius-hotel-booking'
				) }
			/>
		);
	}

	if ( languages.length < 2 ) {
		return (
			<EmptyState
				icon={ Languages }
				title={ __(
					'No other language to translate into',
					'radius-hotel-booking'
				) }
				description={ __(
					'Install another language on the site to translate your content.',
					'radius-hotel-booking'
				) }
			/>
		);
	}

	return (
		<div className="space-y-4">
			<LeaveGuard when={ dirty } onSave={ saveAll } />

			<Panel
				title={ __( 'Translations', 'radius-hotel-booking' ) }
				description={ __(
					'Each text shows filled in under the language it is typed in. Translate it under the other languages. Guests see their language on the room page, the rooms list and the booking form; text left empty shows as typed.',
					'radius-hotel-booking'
				) }
				bodyClassName="space-y-3 px-5 pb-4"
			>
				<FilterTabs
					label={ __( 'Language', 'radius-hotel-booking' ) }
					tabs={ languages.map( ( l ) => ( {
						value: l.locale,
						label: languageLabel( l ),
					} ) ) }
					value={ locale }
					onChange={ setLocale }
				/>
				<div className="flex flex-wrap items-center justify-between gap-3">
					<FilterTabs
						label={ __( 'Show', 'radius-hotel-booking' ) }
						tabs={ [
							{
								value: 'all',
								label: __( 'All', 'radius-hotel-booking' ),
							},
							{
								value: 'missing',
								label: sprintf(
									/* translators: %d: number of texts without a translation. */
									__(
										'Not translated (%d)',
										'radius-hotel-booking'
									),
									missing
								),
							},
						] }
						value={ show }
						onChange={ setShow }
					/>
					<div className="relative w-full sm:w-64">
						<Search
							className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
							aria-hidden="true"
						/>
						<Input
							type="search"
							value={ search }
							onChange={ ( e ) => setSearch( e.target.value ) }
							placeholder={ __(
								'Search the text',
								'radius-hotel-booking'
							) }
							aria-label={ __(
								'Search the text',
								'radius-hotel-booking'
							) }
							className="pl-9"
						/>
					</div>
				</div>
			</Panel>

			{ ! visible.length ? (
				<EmptyState
					icon={ Languages }
					title={
						term
							? __(
									'No text matches your search',
									'radius-hotel-booking'
							  )
							: __(
									'Everything is translated',
									'radius-hotel-booking'
							  )
					}
				/>
			) : null }

			{ kindList.map( ( kind ) => {
				const rows = visible.filter(
					( item ) => item.context === kind.context
				);
				if ( ! rows.length ) {
					return null;
				}
				return (
					<Panel
						key={ kind.context }
						title={ kind.title }
						description={ kind.help }
						bodyClassName="p-0"
					>
						<ul className="m-0 list-none divide-y divide-border p-0">
							{ rows.map( ( item ) => {
								const id = `rtbp-tr-${ item.key }`;
								const Control = kind.long ? Textarea : Input;
								return (
									<li
										key={ item.key }
										className="grid gap-2 px-5 py-3 md:grid-cols-2 md:gap-4"
									>
										<div className="flex min-w-0 flex-wrap items-start gap-2">
											<label
												htmlFor={ id }
												className="m-0 block min-w-0 whitespace-pre-wrap break-words text-sm text-heading"
											>
												{ item.text }
											</label>
											<Badge
												variant="outline"
												className="shrink-0 font-normal text-muted-foreground"
											>
												{ sprintf(
													/* translators: %s: language, e.g. 🇬🇧 English. */
													__(
														'Typed in %s',
														'radius-hotel-booking'
													),
													languageOf( item.source )
														? languageLabel(
																languageOf(
																	item.source
																)
														  )
														: item.source
												) }
											</Badge>
										</div>
										<div className="min-w-0 space-y-1">
											<div className="relative">
												<Control
													id={ id }
													value={ valueOf( item ) }
													onChange={ ( e ) =>
														edit(
															item.key,
															e.target.value
														)
													}
													// The original is changed on its own screen, not here.
													readOnly={ isOriginal(
														item
													) }
													className={
														isOriginal( item )
															? 'bg-muted text-muted-foreground'
															: 'pr-10'
													}
													// Empty: guests see the text as typed.
													placeholder={ item.text }
													rows={
														kind.long
															? 3
															: undefined
													}
													lang={ locale.replace(
														'_',
														'-'
													) }
												/>
												{ ! isOriginal( item ) ? (
													<Button
														type="button"
														variant="ghost"
														size="icon"
														className={ cn(
															'absolute right-1 h-8 w-8 text-muted-foreground hover:text-foreground',
															kind.long
																? 'top-1'
																: 'top-1/2 -translate-y-1/2'
														) }
														title={ copyTitle }
														aria-label={ copyTitle }
														onClick={ () =>
															edit(
																item.key,
																item.text
															)
														}
													>
														<Copy
															className="h-4 w-4"
															aria-hidden="true"
														/>
													</Button>
												) : null }
											</div>
											{ isOriginal( item ) ? (
												<Badge variant="secondary">
													{ __(
														'Original text',
														'radius-hotel-booking'
													) }
												</Badge>
											) : null }
										</div>
									</li>
								);
							} ) }
						</ul>
					</Panel>
				);
			} ) }

			<div className="sticky bottom-[4.5rem] z-10 flex flex-wrap items-center justify-end gap-2 rounded-xl border border-border bg-card px-4 py-3 shadow-lg md:bottom-4">
				{ dirty ? (
					<Button
						type="button"
						variant="ghost"
						onClick={ () => {
							setDrafts( {} );
						} }
					>
						{ __( 'Discard changes', 'radius-hotel-booking' ) }
					</Button>
				) : null }
				<Button
					type="button"
					onClick={ saveAll }
					disabled={ ! dirty || save.isPending }
				>
					{ save.isPending
						? __( 'Saving…', 'radius-hotel-booking' )
						: __( 'Save translations', 'radius-hotel-booking' ) }
				</Button>
			</div>
		</div>
	);
}
