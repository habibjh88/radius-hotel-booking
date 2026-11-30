/**
 * Page actions: lets a screen put its buttons (e.g. "New booking") in a
 * toolbar at the top of the page body. They used to sit in the top bar, where
 * a long (translated) title plus the bar's own buttons pushed them off screen.
 */
import { createContext, useContext, useEffect, useState } from 'react';

const PageActionsContext = createContext( {
	actions: null,
	setActions: () => {},
} );

/**
 * Provider, mounted once by the app shell.
 *
 * @param {Object}      props          Props.
 * @param {JSX.Element} props.children Shell.
 * @return {JSX.Element} Provider.
 */
export function PageActionsProvider( { children } ) {
	const [ actions, setActions ] = useState( null );

	return (
		<PageActionsContext.Provider value={ { actions, setActions } }>
			{ children }
		</PageActionsContext.Provider>
	);
}

/**
 * The actions of the current page (read by the page toolbar).
 *
 * @return {JSX.Element|null} Actions.
 */
export function useCurrentPageActions() {
	return useContext( PageActionsContext ).actions;
}

/**
 * Register the current screen's toolbar actions. Cleared on unmount.
 *
 * @param {JSX.Element|null} node Buttons to show.
 * @param {Array}            deps Re-render dependencies.
 * @return {void}
 */
export function usePageActions( node, deps = [] ) {
	const { setActions } = useContext( PageActionsContext );

	useEffect( () => {
		setActions( node );
		return () => setActions( null );
	}, deps );
}

/**
 * The toolbar above the routed screen: the page description on the left,
 * the current page's actions on the right. Renders nothing when the page
 * registered no actions.
 *
 * @param {Object} props             Props.
 * @param {string} props.description The route's description.
 * @return {JSX.Element|null} Toolbar.
 */
export function PageToolbar( { description } ) {
	const actions = useCurrentPageActions();
	if ( ! actions ) {
		return null;
	}

	return (
		<div className="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-l-4 border-border border-l-primary bg-card px-4 py-3 shadow-sm">
			<p className="m-0 min-w-0 flex-1 text-sm text-muted-foreground">
				{ description || null }
			</p>
			{ /* A screen's own wrapper (flex row) may wrap on narrow widths. */ }
			<div className="flex max-w-full flex-wrap items-center justify-end gap-2 [&>div]:flex-wrap">
				{ actions }
			</div>
		</div>
	);
}
