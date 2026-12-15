<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Every tab of the Radius Hotel Booking Settings screen: hotel details, booking rules, public booking, guest accounts, phone numbers, payments, invoices, exports, notifications, e-mail and display.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Settings</h1>
			<p class="lead">What each Settings tab controls, with the defaults a fresh install starts from. Open it from <span class="path">System → Settings</span> in the dashboard, or <span class="path">Radius Hotel Booking → Settings</span> in wp-admin.</p>

			<div class="callout pro"><strong>Pro</strong> adds tabs of its own: Pro features, Passcodes, Staff, Cash register, Automatic release, Activity log and Payroll. They are listed <a href="#pro-tabs">at the end of this page</a>. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="using-settings">Using the Settings screen</h2>
			<p>The tabs are listed down the side. Each tab is a set of cards with one save for the whole tab.</p>
			<ul>
				<li><strong>Search.</strong> Type in the settings search box to find a setting by name.</li>
				<li><strong>Unsaved changes.</strong> When you change something, a bar appears at the bottom with <strong>Discard</strong> and <strong>Save changes</strong>. Leaving the tab with unsaved changes asks you first.</li>
				<li><strong>Checked before saving.</strong> An invalid value is refused with a message next to the field; nothing in the tab is saved until it is fixed.</li>
				<li><strong>Reset to defaults</strong> puts the current tab back to its defaults, after you confirm.</li>
				<li><strong>Access.</strong> A tab is hidden from staff whose role has it locked. See <a href="permissions.php">Permissions</a>.</li>
			</ul>
			<p>The address of each tab is <code>#/settings?section=…</code>, so you can bookmark or share a tab.</p>
			<figure class="shot" data-shot="settings-overview" data-how="#/settings?section=general — the Settings screen with the tab list on the side and the General tab open">
				<img src="images/settings-overview.png" alt="The Settings screen with its tabs" loading="lazy">
				<figcaption>The Settings screen: tabs on the side, the selected tab's cards on the right.</figcaption>
			</figure>

			<h2 id="general">General</h2>
			<p>Your hotel's details, date and time formats, and currency.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Hotel name</strong></td><td>Shown on e-mails, invoices and the booking pages.</td><td>Your site title</td></tr>
						<tr><td><strong>Legal name</strong></td><td>The registered company name on invoices. Empty uses the hotel name.</td><td>Empty</td></tr>
						<tr><td><strong>Address</strong>, <strong>Phone</strong></td><td>Your hotel's contact details.</td><td>Empty</td></tr>
						<tr><td><strong>Contact e-mail</strong></td><td>The hotel's e-mail address.</td><td>The site admin e-mail</td></tr>
						<tr><td><strong>Logo</strong></td><td>Shown at the top of e-mails and documents. A square image works best.</td><td>None</td></tr>
						<tr><td><strong>Tax number</strong>, <strong>Social security number</strong></td><td>Registration numbers, printed on invoices when filled in.</td><td>Empty</td></tr>
						<tr><td><strong>Date format</strong></td><td>How dates appear across the dashboard, e-mails and documents. Choose <strong>Custom…</strong> to type your own.</td><td>The WordPress date format</td></tr>
						<tr><td><strong>Time format</strong></td><td>24-hour or 12-hour clock. A preview shows the result.</td><td>Follows the WordPress time format</td></tr>
						<tr><td><strong>Currency code</strong>, <strong>Symbol</strong></td><td>Every price, payment, invoice and report uses this currency. <strong>Quick setup</strong> fills in common currencies.</td><td>USD, $</td></tr>
						<tr><td><strong>Symbol position</strong></td><td>Before, Before with a space, After, or After with a space.</td><td>Before</td></tr>
						<tr><td><strong>Thousands separator</strong>, <strong>Decimal separator</strong>, <strong>Decimals</strong></td><td>How amounts are written. A space is allowed as thousands separator.</td><td>Comma, dot, 2</td></tr>
					</tbody>
				</table>
			</div>
			<p>The <strong>Uninstall</strong> card shows what happens to your data when the plugin is deleted: kept by default, or erased when <code>RTBP_REMOVE_ALL_DATA</code> is set in <code>wp-config.php</code>. See <a href="installation.php#uninstalling">Uninstalling and your data</a>.</p>
			<p>If your WordPress time zone is a fixed UTC offset, administrators see a warning here with a link to fix it.</p>

			<h2 id="booking-rules">Booking rules</h2>
			<p>Rules for online bookings, rooms between stays, the desk, payment deadlines and booking references.</p>
			<figure class="shot" data-shot="settings-booking-rules" data-how="#/settings?section=booking — the Booking rules tab, scrolled to Online bookings and Rooms between stays">
				<img src="images/settings-booking-rules.png" alt="The Booking rules tab" loading="lazy">
				<figcaption>Booking rules: online booking limits, holds and cleaning time.</figcaption>
			</figure>
			<h3>Online bookings</h3>
			<p>These apply to guests on your website only. Staff at the front desk are not limited by them.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Booking window</strong></td><td>How many days ahead guests can book. 0 means no limit.</td><td>0</td></tr>
						<tr><td><strong>Same-day bookings</strong></td><td>Lets guests book a stay that starts today.</td><td>Off</td></tr>
						<tr><td><strong>Cut-off time</strong></td><td>The last time of day guests can book a stay that starts today.</td><td>23:59</td></tr>
						<tr><td><strong>Approve bookings manually</strong></td><td>New online bookings stay <em>Awaiting approval</em> until staff approve them. The room is held meanwhile.</td><td>Off</td></tr>
						<tr><td><strong>Unavailable rooms in search results</strong></td><td><strong>Hide them</strong> or <strong>Show as unavailable</strong>.</td><td>Show as unavailable</td></tr>
					</tbody>
				</table>
			</div>
			<h3>Guests</h3>
			<p><strong>Maximum child age</strong> (default 16 years): guests up to this age count as children, older guests as adults, when a room type's guest limits are checked.</p>
			<h3>Rooms between stays</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Hold a selected room for</strong></td><td>While a booking is filled in, nobody else can take the room. The hold ends after this time (5 to 120 minutes).</td><td>15 minutes</td></tr>
						<tr><td><strong>Cleaning time after a stay</strong></td><td>The room can be sold again only this long after the previous guest leaves. A room type can override it.</td><td>0 minutes</td></tr>
					</tbody>
				</table>
			</div>
			<p>Why holds and cleaning time matter: <a href="concepts.php#holds">Key concepts</a>.</p>
			<h3>Slots that have already started</h3>
			<p>By default a stay cannot be sold once its window has started (the desk has 30 minutes of grace). Switch these on to keep selling a started slot at the full price while a room is free until the slot ends.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Sell them at the front desk</strong></td><td>Any slot, overnight too: a walk-in at 15:00 can take a Half Day 08:30–17:00.</td><td>Off</td></tr>
						<tr><td><strong>Sell them on the website</strong></td><td>Same-day slots such as Half Day. <strong>Same-day bookings</strong> must be on.</td><td>Off</td></tr>
						<tr><td><strong>Overnight slots too, on the website</strong></td><td>As at the front desk: a guest at 22:00 can book an Overnight 20:00–08:00. In the early morning, guests can also pick yesterday to book last night's stay while it still sells.</td><td>Off</td></tr>
						<tr><td><strong>Offer tonight's midnight slots for today</strong></td><td>Once today's slot starting at midnight has passed, booking it for today gives tonight's, shown as Tonight. Desk and website.</td><td>Off</td></tr>
						<tr><td><strong>Stop selling before the slot ends</strong></td><td>With 30 minutes, a Half Day ending at 17:00 can be booked until 16:30.</td><td>30 minutes</td></tr>
					</tbody>
				</table>
			</div>
			<h3>At the front desk</h3>
			<ul>
				<li><strong>New booking layout (front desk)</strong>: <strong>Room types side by side</strong> (default) or <strong>One room type per row</strong>. Reload the page after saving to see it.</li>
				<li><strong>Rooms per booking</strong>: the most rooms one booking can take, <strong>At the front desk</strong> (default 50) and <strong>On the website</strong> (default 10). The website limit is also the most rooms one visitor can hold at once.</li>
			</ul>
			<h3>Nightly stays</h3>
			<p><strong>Check-in from</strong> (default 14:00) and <strong>Check-out by</strong> (default 12:00): the default times for rate plans sold by the night. A rate plan with its own times uses those instead.</p>
			<h3>Payment deadline</h3>
			<p><strong>Due after booking</strong> (default 24 hours; 0 means no deadline) and <strong>At the latest, before arrival</strong> (default 2 hours). See <a href="concepts.php#payment-deadline">The payment deadline</a>.</p>
			<h3>Booking reference</h3>
			<p>How booking numbers look: <strong>Prefix</strong> (default <code>RT-</code>), <strong>Minimum digits</strong> (default 6, padded with zeros) and <strong>Year</strong>: <strong>Full year</strong> (default), <strong>Two digits</strong> or <strong>No year</strong>. With a year, the number restarts at 1 each year; with no year it keeps counting up. An example shows the result, such as <code>RT-2026-000001</code>.</p>
			<p>Existing bookings keep their reference. To give them the new format, save it first, then click <strong>Renumber existing bookings</strong>. Each booking keeps its number, the old reference stays searchable, and invoices already issued keep the reference printed on them.</p>

			<h2 id="public-booking">Public booking</h2>
			<p>The search bar, the booking page and the booking form your guests use.</p>
			<h3>Search and results</h3>
			<ul>
				<li><strong>Booking page</strong>: the page with the <code>[rtbp_booking]</code> shortcode or the booking block. The search bar sends guests there. Activation creates a <strong>Book a room</strong> page and chooses it; if none is chosen, click <strong>Create the booking page</strong>.</li>
				<li><strong>Adults preselected</strong>: default 2.</li>
				<li><strong>Ask the arrival date only</strong>: the search shows only the arrival date, with every stay for that day. A flexible stay, or one sold for several days or nights, asks its check-in and check-out when chosen. Default off (arrival and departure dates).</li>
				<li><strong>Ask how many rooms</strong>: adds a rooms field to the search bar, for groups. Default off.</li>
				<li><strong>Ask for children</strong>: adds a children field. Turn it off when children are not accepted. Default on.</li>
			</ul>
			<h3>Booking form</h3>
			<ul>
				<li><strong>Guests choose their room</strong>: guests pick the room number. When off, the first free room is given to them. Default on.</li>
				<li><strong>Ask guests to accept the privacy policy</strong>: a checkbox linking to the privacy policy page set in WordPress under <span class="path">Settings → Privacy</span>. Default on.</li>
			</ul>
			<h3>House rules</h3>
			<p>Rules guests must know before they come (pets, outside food, age…), shown on the booking page before the guest confirms and in the booking e-mail. Switch on <strong>Show house rules</strong> (default off), set a <strong>Heading</strong>, and add one rule per line with an icon. <strong>Guests must accept the house rules</strong> (default on) adds a checkbox that must be ticked to book.</p>
			<h3>Guest details</h3>
			<p>Choose which fields the booking form asks for: <strong>Required</strong>, <strong>Optional</strong> or <strong>Hidden</strong>. The first name is always required. You can also change each field's label and placeholder.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Field</th><th>Default</th><th>Note</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Last name</strong></td><td>Required</td><td></td></tr>
						<tr><td><strong>Phone</strong></td><td>Required</td><td>Hiding it turns express booking off.</td></tr>
						<tr><td><strong>E-mail</strong></td><td>Optional</td><td>Needed for the confirmation e-mail. The phone or the e-mail must be required.</td></tr>
						<tr><td><strong>Identity document</strong></td><td>Required</td><td>The document type and number.</td></tr>
						<tr><td><strong>Special requests</strong></td><td>Optional</td><td></td></tr>
					</tbody>
				</table>
			</div>
			<p><strong>Document types</strong> lists the identity documents guests choose from: National ID card, Passport, Consular card, National ID receipt, Identity certificate and Driver license to start with. Edit, remove or add your own.</p>
			<figure class="shot" data-shot="settings-public-booking" data-how="#/settings?section=website — the Public booking tab, Guest details card with the Required / Optional / Hidden choices">
				<img src="images/settings-public-booking.png" alt="The Public booking tab" loading="lazy">
				<figcaption>Public booking: which guest details the form asks for.</figcaption>
			</figure>
			<p>More on the guest's side: <a href="website-booking.php">Online booking</a>.</p>

			<h2 id="guest-accounts">Guest accounts</h2>
			<p>How guests sign in on the booking form, and how new guests get an account. Guests sign in or register in a popup without leaving the page.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Buttons above the rooms</strong></td><td>Which of <strong>Express booking</strong>, <strong>Sign in</strong> and <strong>Create an account</strong> show at the top of the booking form for guests not signed in. Turn off all three to hide the line.</td><td>All on</td></tr>
						<tr><td><strong>Require sign-in to book</strong></td><td>Only signed-in guests can book on the website.</td><td>Off</td></tr>
						<tr><td><strong>Offer express booking on the booking form</strong></td><td>Returning guests enter their phone number; if the hotel knows it, a 6-digit code is sent to their e-mail on file, and entering it fills in their details. The answer is the same for every number, so the popup never shows whether a number is on file.</td><td>On</td></tr>
						<tr><td><strong>Mask guest details on public pages</strong></td><td>Invoice and receipt links show a shortened name, e-mail and phone. Staff screens and e-mails always show everything.</td><td>On</td></tr>
						<tr><td><strong>Create an account for new guests</strong></td><td>Guests can register in the popup, and a booking from an unknown phone and e-mail creates an account with an e-mail to set the password.</td><td>Off</td></tr>
						<tr><td><strong>Username</strong></td><td>What guests type to sign in: <strong>Phone number</strong> or <strong>E-mail address</strong>.</td><td>Phone number</td></tr>
						<tr><td><strong>Role for new accounts</strong></td><td>Only roles without access to manage the website are offered.</td><td>Guest - RHB</td></tr>
					</tbody>
				</table>
			</div>
			<p>Details: <a href="guest-accounts.php">Guest accounts</a>.</p>

			<h2 id="phone-numbers">Phone numbers</h2>
			<p>Every phone field (booking form, guests, staff) starts on the default country and offers the allowed ones.</p>
			<ul>
				<li><strong>Default country</strong>: numbers typed without a code are read in this country. It starts from your site language.</li>
				<li><strong>Allowed countries</strong>: only these are offered. Leave it empty to allow every country.</li>
				<li><strong>Custom codes</strong>: calling codes the country list does not cover, such as a private network, with the <strong>Fewest digits</strong> and <strong>Most digits</strong> a number may have.</li>
				<li><strong>Try it</strong>: a test phone field with the settings above, before you save. Nothing typed there is kept.</li>
			</ul>

			<h2 id="payments">Payments</h2>
			<p>How guests can pay you, in the order they see them. Guests get these instructions on the confirmation page and in the e-mail; staff pick the method when recording a payment. Online card payments are not included.</p>
			<p>A fresh install has <strong>Cash at the desk</strong> and <strong>Card at the desk</strong> switched on and <strong>Bank transfer</strong> switched off. Use <strong>Add a method</strong> for others, up to 20.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Field</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Name</strong></td><td>The name guests see.</td></tr>
						<tr><td><strong>Short name</strong></td><td>Used on the dashboard, where space is tight.</td></tr>
						<tr><td><strong>Offered on</strong></td><td><strong>Dashboard and website</strong>: guests see it with its instructions. <strong>Dashboard only</strong>: staff can record payments with it, guests never see it.</td></tr>
						<tr><td><strong>Instructions for the guest</strong></td><td>What the guest should do. These tags are replaced for each booking: <code>{amount}</code>, <code>{reference}</code>, <code>{deadline}</code>, <code>{hotel_name}</code>.</td></tr>
						<tr><td><strong>Account details</strong></td><td>The number or account to pay into, shown under the instructions. Optional.</td></tr>
						<tr><td><strong>Payment reference</strong></td><td><strong>Not asked</strong>, <strong>Optional</strong> or <strong>Required</strong>. When required, a payment by this method cannot be saved without it.</td></tr>
						<tr><td><strong>Name of the reference</strong></td><td>What staff are asked for, such as <em>Transaction ID</em>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Each method has an on/off switch, an icon, and up and down arrows to change the order.</p>
			<figure class="shot" data-shot="settings-payments" data-how="#/settings?section=payments — the Payments tab with Cash at the desk expanded and Bank transfer switched off">
				<img src="images/settings-payments.png" alt="The Payments tab" loading="lazy">
				<figcaption>Payment methods, with the instructions guests receive.</figcaption>
			</figure>
			<p>Details: <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="invoices">Invoices</h2>
			<p>Every booking gets an invoice with the next number. Numbers never skip, and start again each year.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Prefix</strong></td><td>Letters, digits and <code>- / _ .</code> only.</td><td><code>FAC-</code></td></tr>
						<tr><td><strong>First number</strong></td><td>Where each year's numbering starts.</td><td>1</td></tr>
						<tr><td><strong>Tax name</strong>, <strong>Rate</strong></td><td>Your prices include the tax; the invoice shows how much of the total it is. Leave the rate at 0 for no tax line.</td><td>Empty, 0</td></tr>
						<tr><td><strong>Footer text</strong></td><td>Printed at the bottom of every invoice and receipt.</td><td>Empty</td></tr>
					</tbody>
				</table>
			</div>
			<p>The hotel name, address, registration numbers and logo on invoices come from <a href="#general">General</a>.</p>

			<h2 id="exports">Exports</h2>
			<p><strong>Column separator</strong> for CSV files: <strong>Comma ( , )</strong> (default) or <strong>Semicolon ( ; )</strong>. Some spreadsheet programs, such as Excel in some languages, expect a semicolon. Files already made keep theirs. See <a href="exports.php">Exports &amp; archiving</a>.</p>

			<h2 id="notifications">Notifications</h2>
			<p>How staff hear about new bookings and late arrivals while a dashboard screen is open.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Alert on new bookings</strong></td><td>Shows an alert on every staff screen when a booking arrives.</td><td>On</td></tr>
						<tr><td><strong>Play a sound</strong></td><td><strong>Built-in chime</strong> or <strong>Your own sound</strong> (an MP3, WAV, OGG or M4A file from the media library). Browsers play sound only after someone has clicked on the page.</td><td>On, built-in chime</td></tr>
						<tr><td><strong>Check for new bookings every</strong></td><td>Shorter is quicker to notice; longer puts less load on the server (10 to 300 seconds).</td><td>30 seconds</td></tr>
						<tr><td><strong>Remind staff of late check-ins and check-outs</strong></td><td>The bell lists guests who should be checked in, or are still in after their stay ended, and an alert repeats every 30 minutes until it is done.</td><td>On</td></tr>
						<tr><td><strong>Remind after</strong></td><td>How long after the stay starts or ends (5 to 240 minutes).</td><td>30 minutes</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="email">E-mail</h2>
			<ul>
				<li><strong>Send e-mails</strong> (default on): turn off to stop every e-mail from the booking system, for example while testing.</li>
				<li><strong>Sender name</strong> (default: your site title) and <strong>Sender e-mail</strong> (default: the site admin e-mail). Use an address on your own domain so e-mails are not marked as spam.</li>
				<li><strong>Reply-to e-mail</strong>: where guests' replies go. Empty uses the sender e-mail.</li>
				<li><strong>E-mails</strong>: an on/off switch for each e-mail, grouped by who receives it.</li>
			</ul>
			<p>The plugin sends through WordPress's own mail function, so an SMTP plugin you use for the rest of the site handles these e-mails too. Details: <a href="emails.php">E-mails</a>.</p>

			<h2 id="display">Display</h2>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Brand colour</strong></td><td>Used for buttons, links, the logo and highlights across the dashboard and the booking pages. Pick a suggested colour or your own; a preview shows the result.</td><td><code>#0040ff</code></td></tr>
						<tr><td><strong>Content width</strong></td><td>The widest the room type page (<code>/rooms/…</code>) grows, 600 to 2560 px. Your theme may keep it narrower.</td><td>1200 px</td></tr>
						<tr><td><strong>Show Pro features</strong></td><td>Lists Pro pages, settings and actions with a PRO badge for administrators while Pro is not active. Turn off to hide them all. The page reloads after saving a change.</td><td>On</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="import-export">Import / Export</h2>
			<p>Save your settings to a file, or load them from one, for a backup or to set up another site the same way.</p>
			<ul>
				<li><strong>Export settings</strong>: choose the tabs, then <strong>Download file</strong>. Passwords, PINs and API keys are never included.</li>
				<li><strong>Import settings</strong>: drop a <code>.json</code> file exported from Radius Hotel Booking. You see what changes before anything is saved, choose the settings to import, and confirm. Settings for an add-on not active on this site are skipped.</li>
			</ul>

			<h2 id="permissions">Permissions</h2>
			<p>What each staff role may open and do has its own page: <span class="path">Staff &amp; access → Permissions</span>. See <a href="permissions.php">Permissions</a>.</p>

			<h2 id="pro-tabs">Tabs added by Pro <span class="badge pro">Pro</span></h2>
			<p>Each tab appears while its Pro feature is switched on.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Tab</th><th>What it holds</th><th>Feature</th><th>Read more</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Pro features</strong></td><td>The on/off switch of every Pro feature</td><td>Always</td><td><a href="pro-features.php">Pro features switches</a></td></tr>
						<tr><td><strong>Passcodes</strong></td><td>PIN confirmation, the fallback PIN and the locked message</td><td>Advanced staff access</td><td><a href="access-roles.php">Access roles &amp; PINs</a></td></tr>
						<tr><td><strong>Staff</strong></td><td>Departments and job titles</td><td>Staff records</td><td><a href="staff.php">Staff records</a></td></tr>
						<tr><td><strong>Cash register</strong></td><td>Whether payments need an open register</td><td>Cash register</td><td><a href="cash-register.php">Cash register</a></td></tr>
						<tr><td><strong>Automatic release</strong></td><td>Free the room when a booking stays unpaid past its deadline</td><td>Automatic release of unpaid bookings</td><td><a href="payments.php">Payments &amp; invoices</a></td></tr>
						<tr><td><strong>Activity log</strong></td><td>Archiving, removing archived entries and page views</td><td>Activity log</td><td><a href="activity-log.php">Activity log</a></td></tr>
						<tr><td><strong>Payroll</strong></td><td>Taxes and contributions, and the vacation quota</td><td>Payroll and HR</td><td><a href="payroll.php">Payroll</a></td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="concepts.php">Key concepts</a></li>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
