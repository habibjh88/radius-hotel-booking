/**
 * Translations (System): REST calls and React Query hooks.
 */
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';

import { get, put } from '@/api/client';

export const CONTENT_TRANSLATIONS_KEY = [ 'content-translations' ];

/**
 * The languages offered and the hotel's content with its translations.
 *
 * @param {Object}  options         Options.
 * @param {boolean} options.enabled Fetch (false when the user may not translate).
 * @return {Object} Query; data `{ default, languages, items }`.
 */
export const useContentTranslations = ( { enabled = true } = {} ) =>
	useQuery( {
		queryKey: CONTENT_TRANSLATIONS_KEY,
		queryFn: () => get( 'content-translations' ).then( ( r ) => r.data ),
		enabled,
	} );

/**
 * Save translations and typed-in languages; the response is the fresh list.
 *
 * @return {Object} Mutation; takes `{ translations: { locale: { key: text } }, sources: { key: locale } }`
 *                  or `{ entries: [ { context, text, source, translations } ] }`.
 */
export function useSaveContentTranslations() {
	const client = useQueryClient();
	return useMutation( {
		mutationFn: ( { translations = {}, sources = {}, entries = [] } ) =>
			put( 'content-translations', {
				translations,
				sources,
				entries,
			} ).then( ( r ) => r.data ),
		onSuccess: ( data ) =>
			client.setQueryData( CONTENT_TRANSLATIONS_KEY, data ),
	} );
}
