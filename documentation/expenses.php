<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Record what the hotel spends with a photo of each receipt, approve expenses, track unpaid bills and budgets, and see what the hotel kept.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Expenses <span class="badge pro">Pro</span></h1>
			<p class="lead">Record every expense the hotel pays, such as electricity, laundry, repairs, supplies or fuel, with a photo of the receipt. Staff record what they spend, an approver checks and approves it, and the report shows where the money went and what the hotel kept after expenses.</p>

			<h2 id="before-you-start">Before you start</h2>
			<ul>
				<li>Switch on the <strong>Expenses</strong> feature under <span class="path">Settings → Pro features</span>. It is off by default.</li>
				<li>Four permissions control it, all <strong>locked by default</strong>. Open them per role in <a href="permissions.php">Permissions</a>:
					<ul>
						<li><strong>Record expenses and attach receipts</strong>: staff record expenses and see only the ones they recorded.</li>
						<li><strong>See every expense and the expense report</strong>.</li>
						<li><strong>Approve or reject expenses and mark them paid</strong>.</li>
						<li><strong>Change any expense, categories, budgets and expense settings</strong>.</li>
					</ul>
				</li>
				<li>The access role templates already include them. Receptionists can record expenses. Supervisors can also see every expense. Accountants have all four. Managers have everything. Site administrators always have all four.</li>
			</ul>
			<p>Expenses is in the Front desk menu, after Cash register. It has three tabs: <strong>Expenses</strong>, <strong>Reports</strong> and <strong>Categories</strong>. You only see the tabs your permissions allow.</p>

			<h2 id="record">Recording an expense</h2>
			<ol class="steps">
				<li>Click <strong>Record expense</strong> in the top bar.</li>
				<li>Fill in the <strong>Date</strong>, the <strong>Category</strong> and the <strong>Amount</strong>. The amount is what was paid, <strong>tax included</strong>. If the bill shows VAT or another tax, enter that part in <strong>Tax part</strong>.</li>
				<li>Optionally enter the <strong>Supplier or paid to</strong>, the supplier's <strong>Bill or receipt number</strong> and some notes.</li>
				<li>Choose the <strong>Payment method</strong>. The list holds your hotel's payment methods plus <strong>Other</strong>.</li>
				<li>Choose <strong>Paid</strong>, or <strong>Not paid yet</strong> for a bill you will pay later. For an unpaid bill, enter its <strong>Due date</strong>.</li>
				<li>Add the receipt (see below) and click <strong>Record expense</strong>.</li>
			</ol>
			<p>The expense gets a reference such as <strong>EXP-000012</strong>. The date cannot be in the future or before the date the books are closed.</p>

			<h2 id="receipts">Receipt photos</h2>
			<ul>
				<li><strong>Take a photo</strong>: on a phone or tablet this opens the camera. On a computer it opens the webcam inside the dialog, and you click <strong>Capture</strong>. The camera only works on a secure (https) site.</li>
				<li><strong>Choose a file</strong>: a photo (JPG, PNG, WebP) or a PDF, up to 10 MB.</li>
				<li>You can attach up to 5 receipts per expense. Large photos are made smaller before upload, so they send quickly on a slow connection.</li>
			</ul>
			<p>Receipts are private files. Only the person who recorded the expense and people who see every expense can open them, and each opening is written to the <a href="activity-log.php">activity log</a>.</p>

			<h2 id="approval">Approval</h2>
			<p>A new expense is <strong>Pending approval</strong>. An approver opens it and clicks <strong>Approve</strong>, or <strong>Reject</strong> with a reason the recorder can see. Select several expenses in the list to approve, reject, mark paid or delete them together.</p>
			<ul>
				<li>Nobody approves or rejects their own expense, unless <strong>Allow approving your own expenses</strong> is on. Site administrators always can.</li>
				<li>The recorder can change or delete their own expense while it is pending or rejected. A rejected expense goes back to pending when it is changed.</li>
				<li>Once an expense is approved, only someone with the <strong>Change any expense…</strong> permission can change or delete it. Every change is logged with before and after values.</li>
				<li>Only approved expenses count in the report.</li>
			</ul>

			<h2 id="bills">Unpaid bills</h2>
			<p>An expense recorded as <strong>Not paid yet</strong> shows as <strong>Unpaid</strong>. When its due date passes, it shows as <strong>Overdue</strong>. After it is approved, an approver clicks <strong>Mark paid</strong>. The <strong>Unpaid bills</strong> card at the top of the list counts them and shows how many are overdue.</p>

			<h2 id="list">Finding expenses</h2>
			<p>The cards at the top show this month's approved spending, last month's, what is waiting for approval and the unpaid bills. Below them, search by reference, supplier, bill number or notes, and filter by period, status, paid or unpaid, category and payment method. The total of every expense matching the filters is shown under the list. <strong>CSV</strong> downloads the filtered list, up to 5,000 rows.</p>

			<h2 id="reports">The expense report</h2>
			<p>Open the <strong>Reports</strong> tab and choose a period of up to 366 days. It shows:</p>
			<ul>
				<li><strong>Approved expenses</strong>: the total, the number of expenses and the average.</li>
				<li><strong>Money collected</strong>: the payments received in the period. This is the same figure as <em>Collected</em> in the sales report by booking date.</li>
				<li><strong>Kept after expenses</strong>: money collected minus approved expenses.</li>
				<li><strong>Tax included</strong>, plus the amounts still pending and unpaid.</li>
				<li>Spending per month, per category with its budget, per payment method, per supplier (top 10) and per staff member.</li>
			</ul>
			<p><strong>Print</strong> opens a printable copy, and <strong>CSV</strong> downloads the approved expenses of the period.</p>

			<h2 id="categories">Categories and budgets</h2>
			<p>The <strong>Categories</strong> tab lists what the hotel spends on. Fourteen common hotel categories are created for you. Add, rename or recolour them, pick an icon, and set a <strong>Monthly budget</strong>. The report compares spending with the budget for each month the period covers. A category that expenses already use cannot be deleted. Switch it off instead, so it is no longer offered for new expenses.</p>
			<p>Category names can be translated. In the category form, use the language buttons beside <strong>Name</strong>, or translate them all on <span class="path">System → Translations</span> under <strong>Expense categories</strong>. Each staff member then sees the names in their own language.</p>

			<h2 id="settings">Settings</h2>
			<p>Under <span class="path">Settings → Expenses</span>:</p>
			<div class="table-wrap">
				<table>
					<thead><tr><th>Setting</th><th>Default</th><th>What it does</th></tr></thead>
					<tbody>
						<tr><td>Expenses need approval</td><td>On</td><td>Off: every expense is approved as soon as it is recorded.</td></tr>
						<tr><td>Approve automatically below</td><td>0 (off)</td><td>Expenses below this amount are approved at once.</td></tr>
						<tr><td>Allow approving your own expenses</td><td>Off</td><td>Approvers may approve their own expenses.</td></tr>
						<tr><td>Require a receipt from</td><td>0 (never)</td><td>From this amount, an expense cannot be saved without a receipt.</td></tr>
						<tr><td>Books closed until</td><td>Empty</td><td>Expenses dated on or before this day can no longer be added, changed, approved, paid or deleted.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="cash-register.php">Cash register</a></li>
				<li><a href="reports.php">Reports</a></li>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
