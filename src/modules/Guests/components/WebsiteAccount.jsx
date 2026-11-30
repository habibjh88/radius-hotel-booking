/**
 * The website login that books as this guest (`guests.link_account`). Signed
 * in with it, the booking form fills in this guest's details and shows their
 * identity document as on file; what the guest record lacks (an e-mail) comes
 * from the account's profile. Staff link, change or unlink it here: the
 * website never links an account to a guest by its phone or name, since
 * anyone can type those into a profile. A guest has one account and an
 * account one guest: picking an account linked elsewhere asks to move it.
 * The account's roles never change (an administrator stays one).
 */
import { useEffect, useState } from 'react';
import { __, sprintf } from '@wordpress/i18n';
import { Link2, Link2Off, Loader2, Search, UserRound } from 'lucide-react';

import ConfirmDialog from '@/components/common/ConfirmDialog';
import { Button } from '@/components/ui/button';
import {
	Dialog,
	DialogContent,
	DialogDescription,
	DialogHeader,
	DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { toast, toastError } from '@/lib/toast';
import { useAccountSearch, useLinkAccount } from '../api';

/**
 * @param {Object} props         Props.
 * @param {Object} props.account `{ login, name, email, roles }`.
 * @return {JSX.Element} The account's name, login, e-mail and roles.
 */
function AccountLines( { account } ) {
	return (
		<div className="min-w-0">
			<p className="m-0 truncate text-sm font-semibold text-heading">
				{ account.name || account.login }
			</p>
			<p className="m-0 truncate text-xs text-muted-foreground">
				{ [ account.login, account.email ]
					.filter( Boolean )
					.join( ' · ' ) }
			</p>
			{ account.roles?.length ? (
				<p className="m-0 truncate text-xs text-muted-foreground">
					{ account.roles.join( ', ' ) }
				</p>
			) : null }
		</div>
	);
}

/**
 * Search the accounts and pick one.
 *
 * @param {Object}   props         Props.
 * @param {Object}   props.guest   Guest (detail shape).
 * @param {Function} props.onPick  Called with the account.
 * @param {Function} props.onClose Close.
 * @param {boolean}  props.busy    A link is being saved.
 * @return {JSX.Element} Dialog.
 */
function PickAccount( { guest, onPick, onClose, busy } ) {
	const [ text, setText ] = useState( '' );
	const [ q, setQ ] = useState( '' );
	// Ask once the typing pauses.
	useEffect( () => {
		const timer = setTimeout( () => setQ( text ), 300 );
		return () => clearTimeout( timer );
	}, [ text ] );
	const { data: accounts = [], isFetching } = useAccountSearch( q );
	const short = q.trim().length < 2;

	return (
		<Dialog open onOpenChange={ ( open ) => ! open && onClose() }>
			<DialogContent className="max-h-[90vh] max-w-lg overflow-y-auto">
				<DialogHeader>
					<DialogTitle>
						{ __(
							'Link a website account',
							'radius-hotel-booking'
						) }
					</DialogTitle>
					<DialogDescription>
						{ sprintf(
							/* translators: %s: guest name. */
							__(
								'Signed in with this account, the booking form fills in the details of %s, identity document included. Only link an account you know is theirs.',
								'radius-hotel-booking'
							),
							guest.name
						) }
					</DialogDescription>
				</DialogHeader>
				<div className="relative">
					<Search
						className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
						aria-hidden="true"
					/>
					<Input
						autoFocus
						value={ text }
						onChange={ ( e ) => setText( e.target.value ) }
						maxLength={ 100 }
						className="pl-9"
						placeholder={ __(
							'Username, e-mail or name',
							'radius-hotel-booking'
						) }
						aria-label={ __(
							'Search accounts',
							'radius-hotel-booking'
						) }
					/>
					{ isFetching ? (
						<Loader2
							className="absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 animate-spin text-muted-foreground"
							aria-hidden="true"
						/>
					) : null }
				</div>
				{ short ? (
					<p className="m-0 text-sm text-muted-foreground">
						{ __(
							'Type at least 2 characters.',
							'radius-hotel-booking'
						) }
					</p>
				) : ! accounts.length && ! isFetching ? (
					<p className="m-0 text-sm text-muted-foreground">
						{ __( 'No account found.', 'radius-hotel-booking' ) }
					</p>
				) : (
					<ul className="m-0 list-none divide-y divide-border rounded-lg border border-border p-0">
						{ accounts.map( ( account ) => {
							const current = account.id === guest.account?.id;
							const elsewhere =
								account.guest && account.guest.id !== guest.id
									? account.guest
									: null;
							return (
								<li
									key={ account.id }
									className="flex items-center justify-between gap-3 px-3 py-2.5"
								>
									<div className="min-w-0">
										<AccountLines account={ account } />
										{ elsewhere ? (
											<p className="m-0 text-xs text-warning">
												{ sprintf(
													/* translators: 1: guest name, 2: guest reference. */
													__(
														'Linked to %1$s (%2$s)',
														'radius-hotel-booking'
													),
													elsewhere.name,
													elsewhere.reference
												) }
											</p>
										) : null }
									</div>
									<Button
										type="button"
										size="sm"
										variant={
											current ? 'ghost' : 'outline'
										}
										disabled={ current || busy }
										onClick={ () => onPick( account ) }
									>
										{ current
											? __(
													'Linked',
													'radius-hotel-booking'
											  )
											: elsewhere
											? __(
													'Move here',
													'radius-hotel-booking'
											  )
											: __(
													'Link',
													'radius-hotel-booking'
											  ) }
									</Button>
								</li>
							);
						} ) }
					</ul>
				) }
			</DialogContent>
		</Dialog>
	);
}

/**
 * @param {Object} props       Props.
 * @param {Object} props.guest Guest (detail shape, with `account` and `can_link_account`).
 * @return {JSX.Element|null} Card body; null without `guests.link_account`.
 */
export default function WebsiteAccount( { guest } ) {
	const link = useLinkAccount( guest.id );
	const [ picking, setPicking ] = useState( false );
	// The account to move from another guest, while its confirmation is open.
	const [ moving, setMoving ] = useState( null );
	const [ unlinking, setUnlinking ] = useState( false );

	if ( ! guest.can_link_account ) {
		return null;
	}
	const account = guest.account;

	const save = ( body ) =>
		link.mutateAsync( body ).then( () => {
			setPicking( false );
			toast.success(
				body.user_id
					? __( 'Website account linked.', 'radius-hotel-booking' )
					: __( 'Website account unlinked.', 'radius-hotel-booking' )
			);
		} );

	const pick = ( picked ) => {
		if ( picked.guest && picked.guest.id !== guest.id ) {
			setMoving( picked );
			return;
		}
		save( { user_id: picked.id } ).catch( ( err ) => {
			// Linked elsewhere meanwhile: ask to move it.
			if ( 'account_in_use' === err?.code && err.data?.guest ) {
				setMoving( { ...picked, guest: err.data.guest } );
				return;
			}
			toastError( err );
		} );
	};

	return (
		<>
			{ account ? (
				<div className="space-y-3">
					<div className="flex items-start gap-3">
						<UserRound
							className="mt-0.5 h-5 w-5 shrink-0 text-muted-foreground"
							aria-hidden="true"
						/>
						<AccountLines account={ account } />
					</div>
					<div className="flex flex-wrap gap-2">
						<Button
							type="button"
							variant="outline"
							size="sm"
							onClick={ () => setPicking( true ) }
						>
							<Link2 className="h-4 w-4" aria-hidden="true" />
							{ __( 'Change', 'radius-hotel-booking' ) }
						</Button>
						<Button
							type="button"
							variant="ghost"
							size="sm"
							className="text-destructive"
							onClick={ () => setUnlinking( true ) }
						>
							<Link2Off className="h-4 w-4" aria-hidden="true" />
							{ __( 'Unlink', 'radius-hotel-booking' ) }
						</Button>
					</div>
				</div>
			) : (
				<div className="space-y-3">
					<p className="m-0 text-sm text-muted-foreground">
						{ __(
							'No website account. Link one so this guest books online with their details and document filled in.',
							'radius-hotel-booking'
						) }
					</p>
					<Button
						type="button"
						variant="outline"
						size="sm"
						onClick={ () => setPicking( true ) }
					>
						<Link2 className="h-4 w-4" aria-hidden="true" />
						{ __( 'Link an account', 'radius-hotel-booking' ) }
					</Button>
				</div>
			) }

			{ picking ? (
				<PickAccount
					guest={ guest }
					onPick={ pick }
					onClose={ () => setPicking( false ) }
					busy={ link.isPending }
				/>
			) : null }

			<ConfirmDialog
				open={ Boolean( moving ) }
				onOpenChange={ ( open ) => ! open && setMoving( null ) }
				title={ __(
					'Move this account to this guest?',
					'radius-hotel-booking'
				) }
				description={
					moving
						? sprintf(
								/* translators: 1: account username, 2: other guest name, 3: this guest name. */
								__(
									'%1$s is linked to %2$s. Moving it unlinks %2$s: signed in with it, the booking form will fill in the details of %3$s instead.',
									'radius-hotel-booking'
								),
								moving.login,
								moving.guest?.name,
								guest.name
						  )
						: ''
				}
				confirmLabel={ __( 'Move account', 'radius-hotel-booking' ) }
				onConfirm={ () =>
					save( { user_id: moving.id, move: true } ).then( () =>
						setMoving( null )
					)
				}
			/>

			<ConfirmDialog
				open={ unlinking }
				onOpenChange={ setUnlinking }
				title={ __(
					'Unlink the website account?',
					'radius-hotel-booking'
				) }
				description={
					account
						? sprintf(
								/* translators: 1: account username, 2: guest name. */
								__(
									'Signed in as %1$s, the booking form will no longer fill in the details of %2$s. The account itself is kept.',
									'radius-hotel-booking'
								),
								account.login,
								guest.name
						  )
						: ''
				}
				confirmLabel={ __( 'Unlink', 'radius-hotel-booking' ) }
				destructive
				onConfirm={ () => save( { user_id: 0 } ) }
			/>
		</>
	);
}
