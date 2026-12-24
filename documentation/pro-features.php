<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Switch each Radius Hotel Booking Pro feature on or off, what each one does, which are on by default, and what happens to its data when it is off.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Pro features switches <span class="badge pro">Pro</span></h1>
			<p class="lead">Every Pro feature can be switched on or off on its own, so your team only sees what you use. This page lists each feature, its default, and what switching it off does.</p>

			<h2 id="open-the-switches">Open the switches</h2>
			<ol class="steps">
				<li>Open <span class="path">Settings → Pro features</span> (<code>#/settings?section=pro_features</code>).</li>
				<li>Turn each feature on or off with its switch.</li>
				<li>Click <strong>Save changes</strong>. Changes apply on the next page load.</li>
			</ol>
			<p>The tab is shown to people who may manage permissions; administrators always see it. Every change is recorded in the <a href="activity-log.php">activity log</a> when that feature is on.</p>
			<figure class="shot" data-shot="pro-features-switches" data-how="#/settings?section=pro_features — the Pro features tab with all five groups; on the demo every feature is on except Automatic release">
				<img src="images/pro-features-switches.png" alt="The Pro features tab" loading="lazy">
				<figcaption>Pro features, grouped, each with its own switch.</figcaption>
			</figure>

			<h2 id="features">The features</h2>
			<p>A fresh install of Pro switches on every feature except <strong>Automatic release of unpaid bookings</strong>, <strong>Attendance</strong> and <strong>Final settlements</strong>.</p>

			<h3>Operations and security</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Feature</th><th>What it adds</th><th>Default</th><th>Requires</th></tr>
					</thead>
					<tbody>
						<tr><td><strong><a href="activity-log.php">Activity log</a></strong></td><td>Record who did what, with before-and-after values, tamper evidence and automatic archiving.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="access-roles.php">Advanced staff access</a></strong></td><td>Passcode-protected actions, personal PINs, custom access roles, per-person overrides and profile-field control.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="rooms.php">Floors</a></strong></td><td>Add, rename, order and delete the floors rooms sit on.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="bookings.php">Add a room</a></strong></td><td>Add another room to a booking already made, from its booking screen.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="bookings.php">Move to another room and Extend stay</a></strong></td><td>Move a checked-in guest to another room, or let them stay on for another slot.</td><td>On</td><td>—</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Pricing and availability</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Feature</th><th>What it adds</th><th>Default</th><th>Requires</th></tr>
					</thead>
					<tbody>
						<tr><td><strong><a href="pricing-rules.php">Advanced pricing rules</a></strong></td><td>Seasonal pricing, occupancy pricing, early-bird and last-minute discounts.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="calendar-sync.php">iCal calendar sync</a></strong></td><td>Import and export room availability with Booking.com, Airbnb and similar channels.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="availability.php">Availability calendar and blocked dates</a></strong></td><td>Open, close and price each room type by date, and block the hotel, a floor or a room for a while.</td><td>On</td><td>—</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Payments and documents</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Feature</th><th>What it adds</th><th>Default</th><th>Requires</th></tr>
					</thead>
					<tbody>
						<tr><td><strong><a href="payments.php">PDF invoices and receipts</a></strong></td><td>Generate invoices and receipts as PDF files and attach them to guest e-mails.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="payments.php">Booking QR codes</a></strong></td><td>A QR code on guest e-mails, invoices and receipts; scan it at arrival to open the booking.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="payments.php">Automatic release of unpaid bookings</a></strong></td><td>Free the room automatically when a booking passes its payment deadline.</td><td>Off</td><td>—</td></tr>
						<tr><td><strong><a href="food-orders.php">Food orders</a></strong></td><td>Restaurant orders taken in Food Menu Pro appear on the booking of the guest in that room, staff add new ones from the booking, and food can be paid with the room on one invoice.</td><td>Off</td><td>WooCommerce and Food Menu Pro</td></tr>
						<tr><td><strong><a href="cash-register.php">Cash register</a></strong></td><td>Staff open and close their register each shift; payments are tallied per method and the cash is counted.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="payments.php">Receipt photos</a></strong></td><td>Staff take or attach a photo of the payment proof when recording a payment.</td><td>On</td><td>—</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Reports and exports</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Feature</th><th>What it adds</th><th>Default</th><th>Requires</th></tr>
					</thead>
					<tbody>
						<tr><td><strong><a href="reports.php">Rooms and room availability reports</a></strong></td><td>Rented and empty rooms by floor, and which rooms are free for any stay window.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="reports.php">Advanced reports</a></strong></td><td>Occupancy rate, revenue by room type, rate plan and staff member, and Excel export.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="exports.php">Advanced exports and archiving</a></strong></td><td>Excel exports, archive-and-remove of old bookings, and scheduled exports.</td><td>On</td><td>—</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Staff</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Feature</th><th>What it adds</th><th>Default</th><th>Requires</th></tr>
					</thead>
					<tbody>
						<tr><td><strong><a href="staff.php">Staff records</a></strong></td><td>Full employee files: contracts, emergency contacts, documents, notes and history.</td><td>On</td><td>—</td></tr>
						<tr><td><strong><a href="staff.php">Staff self-service</a></strong></td><td>Staff manage their own profile, password and PIN within the fields you allow.</td><td>On</td><td>Staff records</td></tr>
						<tr><td><strong><a href="payroll.php">Payroll and HR</a></strong></td><td>Pay runs and payslips, taxes and contributions, deductions, shifts, time off and staff self-service payslips.</td><td>On</td><td>Staff records</td></tr>
						<tr><td><strong><a href="attendance.php">Attendance</a></strong></td><td>Record the hours staff actually work, day by day, approve overtime, and pay from it. Optional self check-in.</td><td>Off</td><td>Payroll and HR</td></tr>
						<tr><td><strong><a href="final-settlements.php">Final settlements</a></strong></td><td>When a worker leaves, list what is owed to them or by them and print one document to sign.</td><td>Off</td><td>Payroll and HR</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="requirements">Features that need another feature</h2>
			<p>Some features build on others, as shown in the <strong>Requires</strong> column.</p>
			<ul>
				<li>While a required feature is off, the switch of the feature that needs it is greyed out, with <em>Requires: …</em> under it.</li>
				<li>Switching a feature off also switches off every feature that needs it. Switching off <strong>Staff records</strong> turns off Staff self-service, Payroll and HR, Attendance and Final settlements. Switch them back on one by one afterwards.</li>
			</ul>

			<h2 id="switching-off">What switching a feature off does</h2>
			<p>A feature that is off adds nothing to the site: its pages leave the menu, its Settings tab and its buttons disappear, and its server endpoints are not loaded. <strong>Its data is kept</strong>, in Pro's tables, for when you switch it back on.</p>
			<ul>
				<li><strong>Scheduled work stops.</strong> Automatic release, iCal sync and scheduled exports stop running. iCal feeds and export schedules are kept.</li>
				<li><strong>Prices.</strong> With <strong>Advanced pricing rules</strong> off, new quotes use the room type's own prices and date prices only. Bookings already made keep the price they were made at.</li>
				<li><strong>Blocked dates and date prices still apply.</strong> With <strong>Availability calendar and blocked dates</strong> off, dates you already closed, rooms you blocked and one-day prices you set still count when rooms are searched and priced, but the screens to change them are hidden. Clear them before you switch the feature off if you no longer want them.</li>
			</ul>
			<div class="callout warn"><strong>Important</strong> Deactivating the whole Pro plugin works the same way: Pro's screens go, its data stays. Blocked dates and date prices made with Pro keep applying.</div>

			<h2 id="states">Labels next to a feature</h2>
			<p>A feature that is on and running, or switched off, shows no label. Otherwise one of these appears next to its name:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Label</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Waiting for a required feature</strong></td><td>It is on, but a feature it needs is off.</td></tr>
						<tr><td><strong>Needs a newer Radius Hotel Booking</strong></td><td>It is on, but the free plugin is too old for it. Update the free plugin.</td></tr>
						<tr><td><strong>In development</strong></td><td>Listed, but not available in this version of Pro yet.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="show-pro-features">"Show Pro features" in the free plugin</h2>
			<p>The free plugin has one related setting, under <span class="path">Settings → Display → Show Pro features</span> (on by default). While Pro is <strong>not</strong> active, it lists Pro's pages, Settings tabs and actions for administrators, each with a lock and a PRO badge, so you can see what Pro adds. Opening one shows what it does; no Pro code is included in the free plugin. Turn the setting off to hide them all; the page reloads after you save.</p>
			<p>Staff who are not administrators never see these entries. Once Pro is active, the setting has no effect: Pro's real screens appear, and the switches on this page decide which.</p>
			<figure class="shot" data-shot="pro-features-locked-teaser" data-how="Free only (Pro inactive), as administrator: #/calendar — the locked Availability calendar panel with its PRO badge">
				<img src="images/pro-features-locked-teaser.png" alt="A locked Pro page in the free plugin" loading="lazy">
				<figcaption>Without Pro, administrators see Pro pages with a lock and a PRO badge.</figcaption>
			</figure>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="installation.php#install-pro">Install Pro</a></li>
				<li><a href="settings.php#pro-tabs">Settings tabs added by Pro</a></li>
				<li><a href="index.php#free-and-pro">Compare Free and Pro</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
