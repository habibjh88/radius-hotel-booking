/**
 * REST client.
 *
 * Thin wrapper around @wordpress/api-fetch that points at the plugin's REST
 * namespace and unwraps the ApiResponse envelope the PHP side returns:
 *
 *   { success, status_code, message, data, errors, meta }
 *
 * Every helper resolves with `{ data, meta, message }` and rejects with an
 * Error carrying `.errors`, `.status` and `.code` so forms can show
 * field-level errors.
 *
 * Failed requests run the `rtbp.api.error` filter first (ADR-015), so an
 * add-on can recover from an error, for example Pro asking for a PIN on
 * `passcode_required` and retrying:
 *
 *   addFilter( 'rtbp.api.error', 'rtbp-pro/passcode', ( handled, error, { retry } ) =>
 *       handled || ( error.code === 'passcode_required'
 *           ? askForPin().then( ( pin ) => retry( { headers: { 'X-RTBP-Grant': pin } } ) )
 *           : handled ) );
 *
 * A handler returns a Promise to take over the request (its result becomes
 * the request's result) or passes `handled` through to let the error throw.
 * The retried request does not run the filter again.
 */
import apiFetch from '@wordpress/api-fetch';
import { applyFilters } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';

const params =
	( typeof window !== 'undefined' &&
		( window.radius_hotel_booking_param ||
			window.radius_hotel_booking_site_param ) ) ||
	{};

/*
 * The public app's screens are in the language the visitor picked on the
 * website (GuestLanguage): its REST calls ask for answers in it too. The
 * staff app has its own params and sends nothing.
 */
const languageHeader =
	( typeof window !== 'undefined' &&
		! window.radius_hotel_booking_param &&
		window.radius_hotel_booking_site_param?.language?.locale && {
			'X-RTBP-Lang':
				window.radius_hotel_booking_site_param.language.locale,
		} ) ||
	{};

/*
 * `apiFetch` is WordPress's shared global instance (externalised to
 * `wp.apiFetch`). Registering middleware on it with `apiFetch.use()` would
 * leak into every other plugin's requests, and another plugin's root-URL
 * middleware would hijack ours — so each request carries its own absolute
 * URL and nonce header instead.
 */

/**
 * Absolute URL for a path relative to the plugin's REST namespace.
 *
 * @param {string} path Path such as 'settings' or 'bookings/5?x=1'.
 * @return {string|undefined} URL, or undefined when the root is unknown.
 */
function toUrl( path ) {
	if ( ! params.rest_url ) {
		return undefined;
	}
	return `${ params.rest_url.replace( /\/+$/, '' ) }/${ String(
		path
	).replace( /^\/+/, '' ) }`;
}

/**
 * Turn the ApiResponse envelope into a resolved value or a rich Error.
 *
 * @param {Object} response Parsed JSON body.
 * @return {{data: *, meta: Object, message: string}} Unwrapped payload.
 */
function unwrap( response ) {
	if ( response && response.success === false ) {
		const error = new Error(
			response.message || __( 'Request failed.', 'radius-hotel-booking' )
		);
		error.errors = response.errors || {};
		error.status = response.status_code;
		// Machine-readable code from a DomainException (e.g. 'room_unavailable').
		error.code = response.code;
		// Error details, e.g. `{ key }` on `access_locked` / `passcode_required`.
		error.data = response.data;
		throw error;
	}

	return {
		data: response?.data ?? response,
		meta: response?.meta ?? {},
		message: response?.message ?? '',
	};
}

/**
 * Perform a request against the plugin's REST namespace.
 *
 * @param {string} path    Path relative to the namespace, e.g. 'bookings'.
 * @param {Object} options apiFetch options (method, data, …).
 * @return {Promise<{data: *, meta: Object, message: string}>} Unwrapped response.
 */
export async function request( path, options = {} ) {
	try {
		return await send( path, options );
	} catch ( error ) {
		const handled = applyFilters( 'rtbp.api.error', undefined, error, {
			path,
			options,
			retry: ( extra = {} ) =>
				send( path, {
					...options,
					...extra,
					headers: {
						...( options.headers || {} ),
						...( extra.headers || {} ),
					},
				} ),
		} );
		if ( handled && typeof handled.then === 'function' ) {
			return handled;
		}
		throw error;
	}
}

/**
 * One request, without the error filter.
 *
 * @param {string} path    Path relative to the namespace.
 * @param {Object} options apiFetch options.
 * @return {Promise<{data: *, meta: Object, message: string}>} Unwrapped response.
 */
async function send( path, options ) {
	options = {
		...options,
		headers: { ...languageHeader, ...( options.headers || {} ) },
	};
	try {
		const url = toUrl( path );
		// The website's endpoints (`public/…`: the booking form, holds, the
		// guest's booking page) are anonymous and must go without a nonce:
		// for a signed-in visitor WordPress refuses a stale one outright
		// ("Cookie check failed": a page left open for hours, a sign-in in
		// another tab, a cached page). apiFetch always adds WordPress's own
		// nonce, so these go through a plain fetch.
		const response =
			url && /^\/?public\//.test( String( path ) )
				? await publicFetch( url, options )
				: await apiFetch( {
						...( url ? { url } : { path } ),
						...options,
						headers: {
							// PermissionMiddleware requires the REST nonce on every staff request.
							...( params.nonce
								? { 'X-WP-Nonce': params.nonce }
								: {} ),
							...( options.headers || {} ),
						},
				  } );
		return unwrap( response );
	} catch ( error ) {
		// apiFetch rejects with the parsed body on a non-2xx response.
		if ( error && typeof error === 'object' && 'success' in error ) {
			return unwrap( error );
		}
		throw error;
	}
}

/**
 * A request without any nonce, answering like apiFetch: the parsed body, or
 * a rejection with the parsed body on a non-2xx status.
 *
 * @param {string} url     Absolute URL.
 * @param {Object} options `method`, `data`, `headers`, `signal`.
 * @return {Promise<Object>} Parsed body.
 */
async function publicFetch( url, options ) {
	const { method = 'GET', data, headers = {}, signal } = options;
	let response;
	try {
		response = await window.fetch( url, {
			method,
			credentials: 'same-origin',
			signal,
			headers: {
				Accept: 'application/json, */*;q=0.1',
				...( undefined !== data
					? { 'Content-Type': 'application/json' }
					: {} ),
				...headers,
			},
			...( undefined !== data ? { body: JSON.stringify( data ) } : {} ),
		} );
	} catch ( error ) {
		if ( 'AbortError' === error?.name ) {
			throw error;
		}
		const offline = new Error(
			__( 'You are probably offline.', 'radius-hotel-booking' )
		);
		// The request may still have reached the server (a POST can have been saved).
		offline.code = 'offline';
		offline.status = 0;
		throw offline;
	}
	let body = null;
	try {
		body = 204 === response.status ? null : await response.json();
	} catch ( error ) {
		// Not the plugin's answer: a host or CDN page (timeout, firewall,
		// PHP error). Keep the status so a form can say what may have happened.
		throw invalidResponse( response.status );
	}
	if ( ! response.ok ) {
		throw body && typeof body === 'object'
			? body
			: new Error( __( 'Request failed.', 'radius-hotel-booking' ) );
	}
	return body;
}

/**
 * The error for a reply that is not JSON, by HTTP status.
 *
 * @param {number} status HTTP status.
 * @return {Error} Error with `code` 'invalid_response' and `status`.
 */
function invalidResponse( status ) {
	let message;
	if ( 403 === status || 429 === status ) {
		message = __(
			"The website's security check stopped this request. Please wait a moment and try again.",
			'radius-hotel-booking'
		);
	} else if ( status >= 500 ) {
		message = sprintf(
			/* translators: %d: HTTP status code, e.g. 504. */
			__(
				'The server took too long or failed to answer (error %d). Please try again.',
				'radius-hotel-booking'
			),
			status
		);
	} else {
		message = sprintf(
			/* translators: %d: HTTP status code, e.g. 200. */
			__(
				'The server sent an unexpected answer (status %d). Please try again.',
				'radius-hotel-booking'
			),
			status
		);
	}
	const error = new Error( message );
	error.code = 'invalid_response';
	error.status = status;
	return error;
}

export const get = ( path, query ) =>
	request( addQueryArgs( path, query ), { method: 'GET' } );

export const post = ( path, data, options = {} ) =>
	request( path, { ...options, method: 'POST', data } );

export const put = ( path, data ) => request( path, { method: 'PUT', data } );

export const del = ( path ) => request( path, { method: 'DELETE' } );

/**
 * Append a query string, skipping empty values.
 *
 * @param {string} path  Base path.
 * @param {Object} query Query parameters.
 * @return {string} Path with query string.
 */
export function addQueryArgs( path, query ) {
	if ( ! query ) {
		return path;
	}

	const search = new URLSearchParams();

	Object.entries( query ).forEach( ( [ key, value ] ) => {
		if ( value !== undefined && value !== null && value !== '' ) {
			search.append( key, value );
		}
	} );

	const queryString = search.toString();

	return queryString ? `${ path }?${ queryString }` : path;
}

/**
 * Download URL of a protected file (Storage\ProtectedFiles). Carries the REST
 * nonce so it works as a plain link.
 *
 * @param {string}  token  File token.
 * @param {boolean} inline Show in the browser (PDFs) instead of downloading.
 * @return {string} URL.
 */
export function fileUrl( token, inline = false ) {
	const url = new URL(
		toUrl( `files/${ token }` ) || '',
		window.location.origin
	);
	if ( params.nonce ) {
		url.searchParams.set( '_wpnonce', params.nonce );
	}
	if ( inline ) {
		url.searchParams.set( 'inline', '1' );
	}
	return url.toString();
}

export default { request, get, post, put, del, fileUrl };
