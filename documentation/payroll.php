<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Pay your staff: pay schedules, work shifts, each employee\'s pay, pay runs and payslips, taxes and contributions, and time off.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Payroll <span class="badge pro">Pro</span></h1>
			<p class="lead">Pay your team from the hotel dashboard: set how often and when people are paid, what each person earns, then create a pay run each period, check it, settle it and hand out payslips.</p>

			<div class="callout">Payroll is the <strong>Payroll and HR</strong> feature under <span class="path">Settings → Pro features</span>. It is on by default and needs <strong>Staff records</strong>. Open it at <span class="path">Staff &amp; access → Payroll</span>.</div>

			<h2 id="overview">How it fits together</h2>
			<p>Payroll only pays someone who is on a <strong>pay schedule</strong>, has their pay set on the <strong>Pay</strong> tab of their staff file, and whose file is active. The one-time setup is:</p>
			<ol class="steps">
				<li>Create a pay schedule (<a href="#pay-schedules">Pay schedules</a>).</li>
				<li>Create work shifts, so hourly pay and overtime know the normal hours (<a href="#work-shifts">Work shifts</a>).</li>
				<li>Set taxes and contributions, if you withhold them (<a href="#taxes">Taxes and contributions</a>).</li>
				<li>On each employee's <strong>Pay</strong> tab, choose the schedule, the shift and the pay (<a href="#pay-tab">The Pay tab</a>).</li>
			</ol>
			<p>Then, each period, you run payroll (<a href="#pay-runs">Pay runs</a>).</p>
			<p>The Payroll screen has five tabs: <strong>Pay runs</strong>, <strong>Statutory</strong>, <strong>Time off</strong>, <strong>Pay schedules</strong> and <strong>Work shifts</strong>.</p>

			<h2 id="pay-schedules">Pay schedules</h2>
			<p>A pay schedule says how often employees are paid and on which day. One schedule covers every period: create one per way you pay staff (for example "Weekly" and "Monthly staff"), not one per month.</p>
			<ol class="steps">
				<li>Open the <strong>Pay schedules</strong> tab and click <strong>Add pay schedule</strong>.</li>
				<li>Enter a <strong>Name</strong>.</li>
				<li>Choose how often people are <strong>Paid</strong>: <strong>Weekly</strong>, <strong>Every two weeks</strong>, <strong>Twice a month</strong> or <strong>Monthly</strong>.</li>
				<li>Say when a period ends. The question depends on the choice above (see the table).</li>
				<li>Choose the <strong>Pay day</strong>: the same day the period ends, or a number of days after it.</li>
				<li>Check <strong>Next pay periods</strong> at the bottom of the form: it lists the coming periods and their pay days, worked out for you. The schedule then repeats by itself.</li>
				<li>Click <strong>Save</strong>.</li>
			</ol>
			<figure class="shot narrow" data-shot="payroll-schedule-form" data-how="#/payroll?tab=schedules — Add pay schedule dialog: name Monthly staff, Paid Monthly, Each period ends on Last day of the month, Pay day 5 days later; the Next pay periods preview filled">
				<img src="images/payroll-schedule-form.png" alt="The Add a pay schedule form with the next pay periods" loading="lazy">
				<figcaption>The form previews the next periods and their pay days.</figcaption>
			</figure>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Paid</th><th>The form asks</th><th>Pay day</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Weekly</strong></td><td><strong>Each week ends on</strong>: a weekday.</td><td>A weekday, from the same day up to a week later.</td></tr>
						<tr><td><strong>Every two weeks</strong></td><td><strong>One pay period ends on</strong>: any one end date; the next ones follow every two weeks.</td><td>The same day, or up to 14 days later.</td></tr>
						<tr><td><strong>Twice a month</strong></td><td>Nothing: periods run from the 1st to the 15th and from the 16th to the last day of each month.</td><td>The same day, or up to 15 days later.</td></tr>
						<tr><td><strong>Monthly</strong></td><td><strong>Each period ends on</strong>: day 1 to 28, or <strong>Last day of the month</strong>. Day 25 means periods run from the 26th to the 25th.</td><td>The same day, or up to 31 days later.</td></tr>
					</tbody>
				</table>
			</div>
			<p>The list shows each schedule's next pay period and how many employees are on it. A schedule with employees or pay runs cannot be deleted.</p>

			<h2 id="work-shifts">Work shifts</h2>
			<p>A work shift gives the working hours of each day of the week, for example "Day", "Night" or "Weekend". It is used for hourly pay, overtime, and night, Sunday and holiday work.</p>
			<ol class="steps">
				<li>Open the <strong>Work shifts</strong> tab and click <strong>Add work shift</strong>.</li>
				<li>Enter a <strong>Name</strong> and, for each day, either the start and end time or <strong>Day off</strong>. An end at or before the start runs past midnight, so 22:00 to 06:00 is a night shift.</li>
				<li>Optionally add a <strong>Description</strong>, then click <strong>Save</strong>.</li>
			</ol>
			<p>The list shows each shift's week, its hours a week and the number of employees on it. A shift that employees work cannot be deleted.</p>
			<p><strong>Print the work schedule</strong> on this tab prints every active employee with their shift hours, days off and approved time off, day by day, for a week or a month.</p>

			<h2 id="pay-tab">The Pay tab</h2>
			<p>Open the employee's file at <span class="path">Staff &amp; access → Staff</span> and click the <strong>Pay</strong> tab. It appears for anyone who may open Payroll.</p>
			<figure class="shot" data-shot="payroll-pay-tab" data-how="#/staff/<id of Daniel Reed> — Pay tab: pay schedule Monthly staff, work shift Day, Salary $2,400 per Month with the salary per pay period shown, Additional pay with Overtime pay switched on, one deduction listed">
				<img src="images/payroll-pay-tab.png" alt="An employee's Pay tab" loading="lazy">
				<figcaption>Daniel Reed's pay: schedule, shift, salary, additional pay and deductions.</figcaption>
			</figure>

			<h3 id="pay-basics">Schedule, shift and pay</h3>
			<ul>
				<li><strong>Pay schedule</strong>: how often they are paid. <strong>Not on a pay schedule</strong> means they never appear in a pay run.</li>
				<li><strong>Work shift</strong>: their working hours, or <strong>No work shift</strong>. Without a shift, the standard hours a week from <span class="path">Settings → Payroll</span> are used (40 by default).</li>
				<li><strong>How they are paid</strong>: <strong>Salary</strong>, the gross salary per <strong>Week</strong>, <strong>Month</strong> or <strong>Year</strong>, or <strong>Hourly rate</strong>, paid for each hour worked. Both are before tax and deductions. For a salary, the tab shows what it comes to for each pay period.</li>
			</ul>
			<p>Click <strong>Save</strong>, or <strong>Undo changes</strong>.</p>

			<h3 id="additional-pay">Additional pay</h3>
			<p>What this employee can receive on top of their pay. Switch on each kind that applies and set how it is counted:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Kind</th><th>How it works</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Overtime pay</strong></td><td>Per hour or per day. Leave the rate empty to use the employee's hourly rate (or a day's hours on their shift). Hours are entered on each pay run, or come from approved overtime when <a href="attendance.php">Attendance</a> is on.</td></tr>
						<tr><td><strong>Paid time off</strong>, <strong>Unpaid time off</strong>, <strong>Sick pay</strong></td><td>Per hour or per day, with the hours or days allowed a year. Unpaid time off is taken off pay.</td></tr>
						<tr><td><strong>Vacation pay</strong>, <strong>Gratification</strong></td><td>A percentage of the earnings you choose to count, worked out on each pay run.</td></tr>
						<tr><td><strong>Bonus</strong>, <strong>Commission</strong></td><td>An amount or a percentage of base pay. A commission is paid each pay period; a bonus only in a pay run that pays bonuses. Leave the amount empty to type it on each pay run.</td></tr>
						<tr><td><strong>Transport allowance</strong></td><td>An amount each pay period, or empty to type it on each pay run.</td></tr>
					</tbody>
				</table>
			</div>
			<p>A pay run can always change these amounts for one period.</p>

			<h3 id="deductions">Additions, deductions and garnishments</h3>
			<ul>
				<li><strong>Additions</strong> are added to every payslip, such as an allowance. A taxable one is part of gross pay; a non-taxable one is added to net pay.</li>
				<li><strong>Deductions</strong> (Health insurance, Other deduction) are taken before tax. A deduction can have a share the hotel adds.</li>
				<li><strong>Garnishments</strong> (Court order, Other garnishment) are taken after tax. Set the amount requested each pay period, the most that can be taken as a percentage of take-home pay, and an optional total to recover; the tab shows what is left.</li>
			</ul>
			<p>Each one is an amount or a percentage of base pay, taken every payslip or once a month, with a start and end date and a status (Active, Suspended or Completed). One that pay runs have already taken cannot be deleted: mark it completed instead.</p>

			<h3 id="bonus-rules">Bonus rules</h3>
			<p>Bonuses that every pay run adds on its own, such as seniority or a transport allowance, are set once under <span class="path">Settings → Payroll → Bonuses</span>: a name, a fixed amount each pay period or a percentage of base pay, taxable or not, and whether it applies to all employees or chosen ones. The Pay tab lists the rules that apply to the employee today. One-off bonuses are typed on a pay run line instead.</p>

			<h2 id="pay-runs">Pay runs</h2>
			<p>A pay run pays one schedule for one period. Open the <strong>Pay runs</strong> tab, which lists every run with its period, pay day, status, number of employees, gross and net pay.</p>

			<h3 id="create-run">Create a draft</h3>
			<ol class="steps">
				<li>Click <strong>Run payroll</strong>.</li>
				<li>Pick the <strong>Pay schedule</strong>. The run is for its next period that has no pay run yet.</li>
				<li>Switch on <strong>Pay bonuses in this run</strong> only if this run should pay the bonuses set on employees' Pay tabs.</li>
				<li>Click <strong>Create the draft</strong>.</li>
			</ol>
			<p>Every active employee on that schedule gets one line, with gross pay, taxes and contributions, and net pay calculated. Nothing is paid until the run is settled. Deactivated employees, and anyone already paid for some of these days on another schedule, are left out.</p>
			<div class="callout warn"><strong>Important</strong> A schedule can have only one live pay run per period. Running the same days again gives "These days are already in a pay run of this schedule"; void the old run first. "No employee on this pay schedule can be paid" means nobody active has that schedule on their Pay tab.</div>

			<h3 id="review-run">Review and adjust</h3>
			<p>Click a run to open it. Each line shows the employee, gross, taxes and contributions, net pay and cost to the hotel.</p>
			<figure class="shot" data-shot="payroll-run" data-how="#/payroll/runs/<id> — a Draft run for Monthly staff with four lines, totals at the top and the Finalise button visible">
				<img src="images/payroll-run.png" alt="A draft pay run with its lines" loading="lazy">
				<figcaption>A draft pay run: one line per employee.</figcaption>
			</figure>
			<p>Click a line to change it for this period only: hours worked (for hourly pay), days or hours of additional pay, one-off additions and deductions (an advance, an allowance), or a calculated amount you want to replace. Click <strong>Save and recalculate</strong>. The line also shows the approved time off in the period and, with Attendance on, the days recorded.</p>
			<p><strong>Recalculate</strong> on the run updates every line with each employee's current pay, additional pay and deductions, keeping what you typed on the lines. The run tells you when time off or attendance has changed since it was calculated.</p>
			<figure class="shot narrow" data-shot="payroll-line" data-how="#/payroll/runs/<id> — click Daniel Reed's line: the top of the line dialog with time off, attendance and This pay period">
				<img src="images/payroll-line.png" alt="One employee's pay run line" loading="lazy">
				<figcaption>One employee's line: the time off and attendance in the period, then the hours you can adjust for this run. Earnings, deductions and the payslip follow further down the dialog.</figcaption>
			</figure>

			<h3 id="run-stages">Stages of a pay run</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>What happens</th><th>Next steps</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Draft</strong></td><td>Lines can be edited and recalculated.</td><td><strong>Finalise</strong>, once the period's last day has come. <strong>Remove</strong> deletes the draft so the period can be run again.</td></tr>
						<tr><td><strong>Finalised</strong></td><td>The lines are locked as they are. A net pay below zero is kept: nothing is paid, and the employee owes it from the next pay.</td><td><strong>Settle</strong>, or <strong>Back to draft</strong> to fix a mistake.</td></tr>
						<tr><td><strong>Settled</strong></td><td>You recorded how each employee was paid. The payslips are final, and the taxes and contributions due are listed on the Statutory tab.</td><td><strong>Void</strong>, with a reason.</td></tr>
						<tr><td><strong>Voided</strong></td><td>The run stays in the history, marked voided. What it took from garnishments and time-off balances is given back.</td><td>The period can be run again.</td></tr>
					</tbody>
				</table>
			</div>
			<p>To settle, enter for each employee how they were <strong>Paid by</strong> (for example "Bank transfer" or "Cash") and an optional <strong>Reference</strong>. <strong>Same method for everyone</strong> with <strong>Apply</strong> fills them all at once.</p>
			<p>With <a href="attendance.php">Attendance</a> on, finalising warns about overtime still waiting for approval (not paid), missing check-outs (paid as the planned shift) and correction requests still waiting.</p>

			<h3 id="payslips">Payslips</h3>
			<p>Open a line and click <strong>Payslip</strong> to view or print it, or <strong>Payslip (PDF)</strong> when PDF documents are on. Staff can download their own payslips (see <a href="#my-paychecks">My paychecks</a>).</p>

			<h3 id="run-permissions">Who can do what</h3>
			<p>Payroll and every payroll action (run payroll, edit a line, change calculated amounts, finalise, settle, void, revert, remove a draft, manage pay schedules and work shifts, change an employee's pay, record a statutory payment, change payroll settings, approve time off) start <strong>Locked</strong> for the Staff role and open for Manager. Set them on <a href="permissions.php">Permissions</a>, for example a PIN to settle or void a run.</p>

			<h2 id="taxes">Taxes and contributions</h2>
			<p>Payroll has a general framework for what is withheld from pay and what the hotel pays on top. Set it under <span class="path">Settings → Payroll</span>:</p>
			<ul>
				<li><strong>Social contributions</strong>: pension, health, unemployment or other contributions as a percentage of taxable pay, each with an optional monthly ceiling, paid by the employee (taken from pay) or by the hotel (added to its cost), and who it is paid to.</li>
				<li><strong>Income tax</strong>: switch on <strong>Withhold income tax</strong> (off by default), name the tax and who it is paid to, and enter monthly brackets. Choose <strong>Each slice at its rate</strong> (progressive, the default) or <strong>One rate on the whole pay</strong>, and whether to <strong>Take employee contributions off first</strong> (on by default). Weekly and other pay periods are converted to a month.</li>
			</ul>
			<div class="callout">Your country's rules can be supplied by an add-on. When one is active, the settings show which calculator works out the taxes, and its figures are in that add-on's own settings tab.</div>
			<figure class="shot" data-shot="payroll-tax-settings" data-how="#/settings — Payroll tab, built-in calculator: two Social contributions rows (employee and hotel) and Income tax on with three monthly brackets">
				<img src="images/payroll-tax-settings.png" alt="Social contributions and income tax settings" loading="lazy">
				<figcaption>Contributions and income tax brackets.</figcaption>
			</figure>

			<h3 id="statutory-tab">Paying what is due</h3>
			<p>When a pay run is settled, the taxes and contributions it withheld or owes are listed on the <strong>Statutory</strong> tab, by month, with what is due, paid and left to pay. When you pay an authority, click <strong>Record payment</strong> and enter the amount, the date, how it was paid and a reference. A payment recorded by mistake can be voided with a reason; it stays listed, crossed out, and the amount is due again.</p>

			<h3 id="other-payroll-settings">Other payroll settings</h3>
			<ul>
				<li><strong>Working hours</strong>: <strong>Standard hours a week</strong> (40 by default) turns a salary into an hourly rate when the employee has no work shift.</li>
				<li><strong>Night, Sunday and holiday work</strong>: switch on <strong>Pay night, Sunday and holiday work</strong>, set the night hours, and pay each kind as a percentage of the hourly rate, an amount per hour or an amount per shift. Add your <strong>Public holidays</strong>, ticking <strong>Every year</strong> for fixed dates.</li>
				<li><strong>Payroll documents</strong>: the <strong>Document language</strong> for payslips and final settlements, and optional <strong>Legal references</strong> printed under each item. Have your accountant check them.</li>
				<li><strong>Time off</strong>: <strong>Vacation days a year</strong> per employee (0, the default, means unlimited).</li>
			</ul>

			<h3 id="payroll-reports">Reports</h3>
			<p>Under <span class="path">Reports &amp; data → Reports</span>, the <strong>Payroll</strong> tab totals settled pay runs by month and by employee (gross, deductions, net, hotel contributions, cost to the hotel), and <strong>Taxes and contributions</strong> shows what was due and paid per contribution.</p>

			<h2 id="time-off">Time off</h2>
			<p>The <strong>Time off</strong> tab lists requests by status and year: <strong>Awaiting approval</strong>, <strong>Approved</strong>, <strong>Declined</strong> and <strong>Cancelled</strong>. Types are Vacation day off, Sick, Absent, Late, Unpaid leave and Other.</p>
			<ul>
				<li>Click <strong>Request time off</strong> to add one for an employee: type, first and last day, and a reason.</li>
				<li><strong>Approve</strong> or <strong>Decline</strong> a waiting request, with an optional note.</li>
			</ul>
			<p>Vacation days count against the yearly quota once approved, and the request form shows how many are left. A vacation request beyond the quota is refused; sick leave and other absences do not count against it. Two requests cannot cover the same days. Approved time off flows into the pay run lines of its period.</p>
			<figure class="shot" data-shot="payroll-time-off" data-how="#/payroll?tab=time-off — the All tab for the current year: one request Awaiting approval and three Approved">
				<img src="images/payroll-time-off.png" alt="The Time off tab" loading="lazy">
				<figcaption>Time off requests, waiting and approved.</figcaption>
			</figure>

			<h2 id="my-paychecks">My paychecks</h2>
			<p>Each member of staff with a staff file sees <strong>My paychecks</strong> under <strong>My account</strong>. It shows:</p>
			<ul>
				<li><strong>Payslips</strong>: one row per settled pay run, with pay day, pay period, hours, gross and net pay, and <strong>Download PDF</strong> for their own payslip.</li>
				<li><strong>Your time off</strong>: a month calendar of their requests. <strong>Request time off</strong> sends a request for approval, and a waiting request can be cancelled.</li>
			</ul>
			<figure class="shot" data-shot="payroll-my-paychecks" data-how="#/me/payroll — signed in as Daniel Reed with three settled payslips and one approved vacation request this month">
				<img src="images/payroll-my-paychecks.png" alt="A staff member's My paychecks screen" loading="lazy">
				<figcaption>Staff see only their own payslips and time off.</figcaption>
			</figure>
			<p>The page is open to staff by default (<strong>My payslips and time off</strong> on the Permissions screen).</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="staff.php">Staff records</a></li>
				<li><a href="attendance.php">Attendance</a>: pay from recorded hours</li>
				<li><a href="final-settlements.php">Final settlements</a>: when someone leaves</li>
				<li><a href="permissions.php">Permissions</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
