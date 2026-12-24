/**
 * What to settle before a guest leaves, in the check-out question (an add-on's
 * sentences, `rtbp_check_out_notices`: Pro's food orders nobody charged yet).
 */
import { AlertTriangle } from 'lucide-react';

/**
 * @param {Object}   props         Props.
 * @param {string[]} props.notices Sentences.
 * @return {JSX.Element|null} Notices.
 */
export default function CheckOutNotices( { notices } ) {
	if ( ! notices?.length ) {
		return null;
	}
	return (
		<ul className="m-0 list-none space-y-2 p-0">
			{ notices.map( ( notice ) => (
				<li
					key={ notice }
					className="m-0 flex items-start gap-2 rounded-lg bg-warning-soft p-3 text-sm text-heading"
				>
					<AlertTriangle
						className="mt-0.5 h-4 w-4 shrink-0 text-warning"
						aria-hidden="true"
					/>
					{ notice }
				</li>
			) ) }
		</ul>
	);
}
