<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Choose what each staff role may open and do in the hotel dashboard: staff roles, administrators, and the Permissions screen.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Permissions</h1>
			<p class="lead">Decide which pages and actions your staff may use. Every page and every sensitive action can be set to <strong>Open</strong> or <strong>Locked</strong> for each staff role, and the server enforces it on every request.</p>

			<div class="callout pro"><strong>Pro</strong> adds a third level, <strong>Passcode</strong>, where an action asks for a PIN before it goes through, plus named access roles and per-person exceptions. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="staff-roles">Staff roles</h2>
			<p>The plugin adds two WordPress roles for your team. You give a person one of them in WordPress under <span class="path">Users → Edit user → Role</span>. In the Users list they appear as <strong>Manager - RHB</strong> and <strong>Staff - RHB</strong>, so you can tell them apart from other plugins' roles; inside the hotel dashboard they are simply <strong>Manager</strong> and <strong>Staff</strong>.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Role</th><th>Signs in to the dashboard</th><th>Starting permissions</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Manager</strong></td><td>Yes</td><td>Everything is <strong>Open</strong>. The manager runs the hotel, so you only narrow what you need to.</td></tr>
						<tr><td><strong>Staff</strong></td><td>Yes</td><td>Front desk work is <strong>Open</strong>. Rate plans and prices, exports, settings, room and rate management, voiding payments and permissions start <strong>Locked</strong>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Behind the scenes the roles carry two WordPress capabilities: <strong>View Dashboard</strong> (both roles) lets a person into the hotel dashboard at all, and <strong>Manage Settings</strong> (Manager only). Everything finer than "may this person sign in" is set on the Permissions screen described below.</p>
			<p>Accounts that guests create on your website get a separate <strong>Hotel Guest</strong> role. It has no access to the dashboard, and every page and action is locked for it whatever the Permissions screen says.</p>

			<h2 id="administrators">Administrators always have full access</h2>
			<p>WordPress administrators do not need a hotel role. They hold every plugin capability automatically, and anything that would be <strong>Locked</strong> for them is treated as <strong>Open</strong>. This is deliberate: a mistake on the Permissions screen can never lock the site owner out of the hotel.</p>
			<div class="callout">With Pro's Advanced staff access switched on, an administrator who set a personal PIN is asked for it on locked and Passcode pages. See <a href="#passcode-level">The Passcode level</a>.</div>

			<h2 id="permissions-screen">The Permissions screen</h2>
			<p>Open <span class="path">Staff &amp; access → Permissions</span>. The screen lists every page and action, grouped, with one column per staff role. Each cell is a switch between <strong>Open</strong> and <strong>Locked</strong>.</p>
			<figure class="shot" data-shot="permissions-matrix" data-how="#/permissions — Free only (Pro deactivated), desktop width; the Pages group and the Bookings group visible, Manager and Staff columns, Staff set to Locked on Rate plans and prices">
				<img src="images/permissions-matrix.png" alt="The Permissions screen with Manager and Staff columns" loading="lazy">
				<figcaption>One row per page or action, one column per staff role.</figcaption>
			</figure>

			<h3 id="levels">What the levels mean</h3>
			<ul>
				<li><strong>Open</strong>: staff with this role may use it.</li>
				<li><strong>Locked</strong>: the menu item or button is hidden, and the server refuses the request even if someone calls it directly. A person who opens a locked page by its address sees a "no access" screen.</li>
			</ul>

			<h3 id="groups">The groups</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Group</th><th>Examples</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Pages</strong></td><td>Dashboard, Bookings, Rooms, Rate plans and prices, Availability, Guests, Sales report, Rooms report, Exports, Settings</td></tr>
						<tr><td><strong>Bookings</strong></td><td>Add a booking, Approve, Decline, Cancel, Check in, Check out, Mark as no-show, Undo a check-in, Extend a guest's stay, Add, edit or remove a room on a booking, booking notes</td></tr>
						<tr><td><strong>Payments and invoices</strong></td><td>Record a payment, Change the payment status, Void a payment, Give a discount, Send an invoice, Regenerate an invoice</td></tr>
						<tr><td><strong>Guests</strong></td><td>Add a guest, Edit a guest, See identity documents, Ban a guest, Link a guest to a website account, guest notes</td></tr>
						<tr><td><strong>Rooms, rates and availability</strong></td><td>Manage rooms, Manage room types, Manage rate plans, Manage prices, Manage availability and blocks, room notes</td></tr>
						<tr><td><strong>Reports and exports</strong></td><td>Export a report, Generate, download or delete an export, Restore bookings from an export file</td></tr>
						<tr><td><strong>Settings and access</strong></td><td>One row per Settings section (Change general settings, Change booking rules…), and Manage permissions</td></tr>
					</tbody>
				</table>
			</div>
			<p>Pro and other add-ons add their own rows (staff, payroll, cash register…) to the same screen, so their pages and actions are controlled in the same place.</p>

			<h3 id="change-permissions">Change a permission</h3>
			<ol class="steps">
				<li>Open <span class="path">Staff &amp; access → Permissions</span>.</li>
				<li>Find the page or action, and click <strong>Open</strong> or <strong>Locked</strong> in the role's column.</li>
				<li>Click <strong>Save changes</strong>.</li>
			</ol>
			<p>Changes apply to everyone with that role after you save. Your own menus update straight away; other people get the new rules on their next request, so they may need to reload the page.</p>
			<div class="callout tip"><strong>Tip</strong> Only the cells you change are stored. Anything you leave alone keeps following its default, so a later update that adds a new action gives it a sensible starting level for every role.</div>

			<h3 id="who-can-edit">Who can change permissions</h3>
			<p>The screen itself is controlled by the <strong>Manage permissions</strong> row. It starts locked for Staff and open for Manager; administrators always have it. Someone who also has the <strong>Settings</strong> page locked cannot load the screen.</p>
			<p>When a person has more than one staff role, the most permissive level of their roles applies.</p>

			<h2 id="passcode-level">The Passcode level <span class="badge pro">Pro</span></h2>
			<p>With Pro and its <strong>Advanced staff access</strong> feature switched on (<span class="path">Settings → Pro features</span>), each cell on the Permissions screen offers a third choice between Open and Locked: <strong>Passcode</strong>. The page or action stays visible, but when someone uses it a window asks <strong>Enter your PIN</strong>. After a correct PIN the action goes through without a second click.</p>
			<figure class="shot narrow" data-shot="permissions-passcode-dialog" data-how="Signed in as the administrator, open a page protected by Passcode (the Rates tab of a room type) — the Enter your PIN dialog">
				<img src="images/permissions-passcode-dialog.png" alt="The Enter your PIN dialog" loading="lazy">
				<figcaption>A protected page or action asks for a PIN.</figcaption>
			</figure>
			<p>Use Passcode when an action is normally fine but should be confirmed, for example cancelling a booking or voiding a payment: the person must know a PIN, and the activity log records who confirmed it.</p>
			<p>When Pro is active, some actions start on Passcode for the Staff role instead of Open: the Sales report, cancelling a booking, editing or removing a room on a booking, removing a booking note or a guest note, changing the payment status, regenerating an invoice, banning a guest and exporting a report. For the Manager role, <strong>Manage permissions</strong>, <strong>Reset personal permission overrides</strong> and <strong>Void a payment</strong> start on Passcode.</p>
			<p>Administrators are never blocked by a lock. When Pro is active, an administrator is asked only for their own personal PIN, if they set one; never for the shared fallback PIN. Without a personal PIN they go straight through, so a new site can always set its first PIN. A forgotten PIN is reset from the dialog with <strong>Forgot your PIN?</strong> and the WordPress password.</p>
			<p>Personal PINs, the shared fallback PIN, how long a PIN stays valid and what happens after wrong attempts are explained in <a href="access-roles.php">Access roles &amp; PINs</a>.</p>
			<div class="callout warn"><strong>Important</strong> If you switch Advanced staff access off, Passcode cells are treated as Locked until you save the Permissions screen again, which then drops them. Check the screen after switching the feature off.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="access-roles.php">Access roles &amp; PINs</a>: named job roles, per-person overrides and PINs (Pro)</li>
				<li><a href="activity-log.php">Activity log</a>: who changed which permission, and when (Pro)</li>
				<li><a href="staff.php">Staff records</a>: creating staff accounts (Pro)</li>
				<li><a href="settings.php">Settings</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
