<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Record the hours staff actually work, approve overtime, and pay from the record. Staff can check in and out themselves.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Attendance <span class="badge pro">Pro</span></h1>
			<p class="lead">Record what each employee actually worked, day by day, and let payroll pay from it: night, Sunday and holiday hours, overtime and absences come from the record instead of the planned shift.</p>

			<div class="callout"><strong>Off by default.</strong> Switch on <strong>Attendance</strong> under <span class="path">Settings → Pro features</span>. It needs <strong>Payroll and HR</strong>. It then appears at <span class="path">Staff &amp; access → Attendance</span>.</div>

			<h2 id="how-it-works">How it works</h2>
			<p>Each employee's planned hours come from the work shift on their <a href="payroll.php#pay-tab">Pay tab</a>. Attendance records what really happened. For each day of a pay period, payroll uses, in order:</p>
			<ol>
				<li>the attendance record for that day,</li>
				<li>approved time off,</li>
				<li>the planned shift.</li>
			</ol>
			<p>So a day with nothing recorded is paid as planned, and a forgotten entry never breaks a month. Nothing cuts pay silently: a missing check-out, a day not recorded or overtime still waiting is flagged, never guessed. Overtime is paid only once approved.</p>
			<p>The manager is in control. Many staff cannot sign in, so the manager's daily sheet is the main way to record attendance; self check-in is optional. Anything a manager enters counts, and a manager can change any entry. Every change is recorded in the <a href="activity-log.php">activity log</a>.</p>
			<div class="callout warn"><strong>Important</strong> Days inside a finalised or settled pay run can no longer be changed. Void the run to change them.</div>

			<h2 id="daily-sheet">Record a day</h2>
			<p>Open the <strong>Day</strong> tab. It lists every employee planned that day, with their planned shift, what is recorded, the hours worked and a status (As planned, Late, Left early, No check-out, Absent…). Move with <strong>Previous day</strong>, <strong>Next day</strong> and <strong>Today</strong>.</p>
			<figure class="shot" data-shot="attendance-day" data-how="#/attendance — Day tab for yesterday: five planned employees, three recorded as planned, Daniel Reed late by 20 min, one not recorded yet; the Mark all as planned button visible">
				<img src="images/attendance-day.png" alt="The attendance daily sheet" loading="lazy">
				<figcaption>The daily sheet: planned against recorded, for everyone on shift.</figcaption>
			</figure>
			<ul>
				<li><strong>Mark all as planned</strong> records the planned shift for everyone with nothing recorded yet. Then change anyone who worked differently.</li>
				<li>Click a row to record or change it: <strong>Worked</strong> with a <strong>Start</strong>, an <strong>End</strong> (leave it empty while they are still at work; it can end the next day) and an <strong>Unpaid break</strong> in minutes, or <strong>Absent</strong> with a reason. <strong>Add another stretch</strong> records a split shift.</li>
				<li><strong>Add extra shift</strong> records work for someone who was not planned that day.</li>
			</ul>
			<p>Absence reasons are No show, Sick, Unpaid leave and Other. No show and unpaid leave are taken off pay; sick fills sick pay.</p>

			<h3 id="employee-month">One employee's month</h3>
			<p>The <strong>Employee</strong> tab shows one person's month day by day, planned against recorded, with totals: recorded as worked, overtime approved and pending, days late, days absent, missing check-outs and planned days not recorded. Add or correct any day that is not yet paid.</p>
			<figure class="shot" data-shot="attendance-employee" data-how="#/attendance — Employee tab, Daniel Reed, current month: the totals at the top and the day list with a few late days and one missing check-out">
				<img src="images/attendance-employee.png" alt="One employee's attendance month" loading="lazy">
				<figcaption>A month for one employee, with its totals.</figcaption>
			</figure>

			<h2 id="overtime">Approve overtime</h2>
			<p>When someone works longer than their planned shift beyond the <strong>Overtime after</strong> threshold, the extra time appears on the <strong>Overtime</strong> tab as <strong>Pending</strong>. Click <strong>Approve</strong> to pay it (lower <strong>Overtime to pay</strong> to pay only part of the time) or <strong>Reject</strong>. <strong>Change decision</strong> reopens it.</p>
			<p>Approved overtime is paid as <strong>Overtime pay</strong> on the pay run of its period.</p>

			<h2 id="corrections">Correction requests</h2>
			<p>Staff who check in themselves can ask for a correction when a day is wrong or missing. Requests arrive on the <strong>Corrections</strong> tab with what is recorded now, what they ask for and what happened. Click <strong>Approve and record</strong> to apply it, or <strong>Decline</strong>, with an optional note for the employee.</p>

			<h2 id="paying">Paying from attendance</h2>
			<p>With Attendance on, each pay run line shows an <strong>Attendance in this period</strong> card. Recorded days are paid as worked: night, Sunday and holiday hours come from the recorded times, approved overtime becomes Overtime pay, and absences become time off. For hourly pay, the line shows when recorded hours are more or less than planned.</p>
			<p>Before you finalise a run, it lists what still needs a look: overtime waiting for approval (not paid until approved), missing check-outs (paid as the planned shift) and correction requests still waiting. <strong>Open attendance</strong> takes you there. If attendance changes after a run is calculated, the run asks you to recalculate.</p>

			<h2 id="settings">Settings</h2>
			<p>Under <span class="path">Settings → Payroll</span>, the <strong>Attendance</strong> section sets how recorded times are read against each work shift.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Grace time</strong></td><td>Minutes late or early that still count as on time.</td><td>10 min</td></tr>
						<tr><td><strong>Overtime after</strong></td><td>Minutes beyond the planned shift before they count as overtime.</td><td>15 min</td></tr>
						<tr><td><strong>Round times to</strong></td><td>Off, 5, 10 or 15 minutes: recorded times are rounded to the nearest step.</td><td>Off</td></tr>
						<tr><td><strong>Staff can check in and out themselves</strong></td><td>Turns self check-in on or off.</td><td>On</td></tr>
						<tr><td><strong>Only from these networks</strong></td><td>IP addresses or ranges, such as <code>192.168.1.0/24</code>, that self check-in is allowed from. Empty: from anywhere.</td><td>Empty</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="self-check-in">Self check-in: My attendance</h2>
			<p>Staff whose sign-in is linked to a staff file can check in and out themselves, from their account menu or from <span class="path">My account → My attendance</span>. The screen shows today's planned shift, a <strong>Check in</strong> or <strong>Check out</strong> button, and their month as a list or a calendar.</p>
			<figure class="shot narrow" data-shot="attendance-my-attendance" data-how="#/me/attendance — signed in as Daniel Reed at phone width before his shift starts: Not checked in, the Check in button and the days of the month below">
				<img src="images/attendance-my-attendance.png" alt="The My attendance screen on a phone" loading="lazy">
				<figcaption>Staff check in and out from their phone.</figcaption>
			</figure>
			<ul>
				<li>If you limited self check-in to your networks, staff elsewhere see "You can only check in from the hotel's network."</li>
				<li>When self check-in is off, the screen says "A manager records your attendance."</li>
				<li>If a day is wrong or missing, they use <strong>Ask for a correction</strong>, describe what happened and click <strong>Send to a manager</strong>. <strong>My correction requests</strong> lists their requests and the answers; a waiting request can be withdrawn.</li>
			</ul>

			<h2 id="permissions">Who can do what</h2>
			<p>The <strong>Attendance</strong> page, <strong>Record and correct attendance</strong> and <strong>Approve or reject overtime</strong> start <strong>Locked</strong> for the Staff role and open for Manager. <strong>Check in and out myself</strong> starts <strong>Open</strong>. Change them on <a href="permissions.php">Permissions</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="payroll.php">Payroll</a></li>
				<li><a href="staff.php">Staff records</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
