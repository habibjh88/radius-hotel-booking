<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'When a worker leaves, list what is owed to them or by them and print one document for both sides to sign.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Final settlements <span class="badge pro">Pro</span></h1>
			<p class="lead">When a worker leaves, list everything owed to them or by them, let the plugin work out the total, and print one document for both sides to sign.</p>

			<div class="callout"><strong>Off by default.</strong> Switch on <strong>Final settlements</strong> under <span class="path">Settings → Pro features</span>. It needs <strong>Payroll and HR</strong>. It then appears at <span class="path">Staff &amp; access → Final settlements</span>.</div>

			<h2 id="list">The Final settlements screen</h2>
			<p>Use <strong>Show</strong> to switch between views:</p>
			<ul>
				<li><strong>Staff</strong>: every employee with their job, contract and final settlement status (<strong>Not started</strong> or the settlement's status). Click <strong>Start</strong> on the worker who is leaving. Search and filter Active or Deactivated staff.</li>
				<li><strong>Draft</strong>, <strong>Finalised</strong>, <strong>Voided</strong> and <strong>All settlements</strong>: the settlements themselves, with the last day, the reason, the status and the total.</li>
			</ul>
			<figure class="shot" data-shot="final-settlements-list" data-how="#/final-settlements — Show: Staff, with Daniel Reed showing a Draft settlement and the other employees Not started">
				<img src="images/final-settlements-list.png" alt="The Final settlements screen" loading="lazy">
				<figcaption>Start a settlement from the worker who is leaving.</figcaption>
			</figure>

			<h2 id="create">Prepare a settlement</h2>
			<ol class="steps">
				<li>Click <strong>Start</strong> next to the employee, or <strong>New final settlement</strong> and choose them.</li>
				<li>Under <strong>Employee and departure</strong>, check the <strong>Contract that ends</strong>, enter the <strong>Last day of work</strong>, and choose <strong>Why the employment ends</strong>: Resignation, Dismissal, Dismissal for serious misconduct, Redundancy (economic reasons), End of fixed-term contract, End of trial period, Mutual agreement, Retirement, Death or Other.</li>
				<li>Click <strong>Create the draft</strong>.</li>
				<li>Under <strong>What is owed</strong>, use <strong>Fill from the employee's file</strong> to list what the file already holds. Check each item, fill in any blank amount, remove what does not apply and <strong>Add an item</strong> for the rest.</li>
				<li>Under <strong>On the document</strong>, set the date of the document (empty: the day it is finalised), the town it is signed at, how it is paid, a payment reference and notes.</li>
				<li>Click <strong>Save</strong>. The totals are worked out again on every save.</li>
			</ol>
			<p>Only the items listed appear on the document. There can be only one live settlement (draft or finalised) per employee.</p>
			<figure class="shot" data-shot="final-settlements-draft" data-how="#/final-settlements/<id> — a Draft for Daniel Reed, reason Resignation, items: Salary for days worked, Pay for leave not taken, Salary advances and loans still owed; totals at the bottom in USD">
				<img src="images/final-settlements-draft.png" alt="A draft final settlement with its items" loading="lazy">
				<figcaption>A draft: what is owed to the employee and what is taken back.</figcaption>
			</figure>

			<h3 id="from-file">What is filled from the file</h3>
			<p>The panel <strong>From the employee's file</strong> shows the figures used to fill new items: start of the contract, length of service, monthly pay, the daily rate (monthly ÷ 30), the hourly rate and anything still owed from an earlier pay. <strong>Fill from the employee's file</strong> can add:</p>
			<ul>
				<li>salary for the days not yet paid since the last payslip,</li>
				<li>the regular pay items on their Pay tab (allowances, bonuses and so on),</li>
				<li>pay for leave not taken this year, when a yearly vacation quota is set,</li>
				<li>salary advances and loans still owed, and any balance owed from an earlier pay.</li>
			</ul>
			<p>These are starting points. Change any figure on the item itself.</p>

			<h3 id="items">Items</h3>
			<p>Items are grouped as <strong>Pay still owed</strong>, <strong>Paid on leaving</strong> and <strong>Taken back</strong>.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Group</th><th>Items</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Pay still owed</strong></td><td>Salary for days worked, Overtime pay, Paid time off, Sick pay, Bonus, Commission, Transport allowance, Gratification, Vacation pay</td></tr>
						<tr><td><strong>Paid on leaving</strong></td><td>Pay for leave not taken, Pay in lieu of notice, Severance pay, End-of-contract indemnity, Retirement indemnity, Damages awarded, Other amount owed to the employee</td></tr>
						<tr><td><strong>Taken back</strong></td><td>Notice not worked by the employee, Salary advances and loans still owed, Balance owed from earlier pay, Income tax withheld, Social contributions (employee share), Other amount owed by the employee</td></tr>
					</tbody>
				</table>
			</div>
			<p>For each item choose <strong>How it is worked out</strong>: an <strong>Amount</strong>, <strong>Quantity × rate</strong> (hours, days or months at a rate per unit), or a <strong>Percentage</strong> of an amount, such as the monthly salary or the pay of the last 12 months. Add a <strong>Note on the document</strong> if needed.</p>
			<p>The total can be below zero: the document then shows what <strong>The employee owes</strong> instead of what is <strong>To pay the employee</strong>.</p>

			<h3 id="legal-references">Legal references</h3>
			<p>Each item can carry a <strong>Legal reference</strong>, the rule behind it, printed under the item. Set the usual ones once under <span class="path">Settings → Payroll → Legal references</span>, and change one on an item when needed. They are empty unless you fill them in; references for your country can also be supplied by an add-on. Have your accountant check them.</p>

			<h2 id="finalise">Finalise, print and sign</h2>
			<p>When the draft is right, save it and click <strong>Finalise</strong>. The settlement is locked and ready to print and sign. In the confirmation you can tick <strong>Also end the contract</strong> on the last day of work. Each item's legal reference is copied in at this point, so a later settings change never alters a signed document.</p>
			<p>Click <strong>Print</strong>, or <strong>PDF</strong> when PDF documents are on, and have both sides sign. The document is printed in the <strong>Document language</strong> set under <span class="path">Settings → Payroll</span>, and shows the town and date it was made.</p>
			<div class="callout tip"><strong>Tip</strong> A final settlement does not deactivate the worker. When they leave, also <a href="staff.php#deactivate">deactivate them</a> so they can no longer sign in.</div>

			<h3 id="void">Correct a finalised settlement</h3>
			<p>A finalised settlement is never edited. Click <strong>Void</strong> and give a reason: it stays on file, marked voided, and you make a new one. A contract it ended is not reopened. A draft that was never finalised can be deleted with <strong>Remove draft</strong>.</p>

			<h2 id="permissions">Who can do what</h2>
			<p>The <strong>Final settlements</strong> page, <strong>Prepare a final settlement</strong>, <strong>Finalise a final settlement</strong> and <strong>Void a final settlement</strong> start <strong>Locked</strong> for the Staff role and open for Manager. Change them on <a href="permissions.php">Permissions</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="payroll.php">Payroll</a></li>
				<li><a href="staff.php">Staff records</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
