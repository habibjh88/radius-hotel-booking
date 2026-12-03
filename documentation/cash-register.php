<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Open and close a cash register per shift, see takings per payment method, count the cash and check the difference.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Cash register <span class="badge pro">Pro</span></h1>
			<p class="lead">Each staff member opens their own register at the start of a shift, and every payment and refund they record is added up per payment method. At the end of the shift they count the cash and close the register; the difference is kept with the shift.</p>

			<h2 id="before-you-start">Before you start</h2>
			<ul>
				<li>The <strong>Cash register</strong> feature is on by default. You can switch it off under <span class="path">Settings → Pro features</span>.</li>
				<li>Give your desk staff access. Two permissions exist, both <strong>locked by default</strong>: <strong>Use their own cash register</strong> and <strong>See every cash register and its difference</strong>. Open them per role in <a href="permissions.php">Permissions</a>. Site administrators always have both.</li>
				<li>The register counts cash under the payment method whose key is <code>cash</code>, which is <strong>Cash at the desk</strong> on a new site. See <a href="payments.php#payment-methods">Payment methods</a>.</li>
			</ul>
			<p>The register is under <strong>Cash register</strong> in the Front desk menu, after Payments. Staff who can use a register also see a <strong>Cash register</strong> card on the <a href="dashboard.php">dashboard</a>, showing whether it is open and, while it is, a <strong>Close</strong> button.</p>

			<h2 id="open">Opening the register</h2>
			<ol class="steps">
				<li>Open <strong>Cash register</strong>, or use the card on the dashboard. It reads "Your cash register is closed".</li>
				<li>Count the cash already in the drawer and enter it in <strong>Cash in the drawer now</strong>. Enter 0 if the drawer is empty.</li>
				<li>Click <strong>Open</strong>.</li>
			</ol>
			<p>The register now reads "Your cash register is open" with the time it was opened. Each staff member has one register, and only one can be open at a time.</p>

			<figure class="shot" data-shot="cash-register-closed" data-how="#/cash-register — My register tab, register closed, with Cash in the drawer now filled with 100 and two earlier shifts listed under Your last shifts">
				<img src="images/cash-register-closed.png" alt="A closed cash register ready to open" loading="lazy">
				<figcaption>Opening the register with the cash already in the drawer.</figcaption>
			</figure>

			<h2 id="during-shift">During the shift</h2>
			<p>Every payment and refund you record while your register is open, on a booking or with <strong>Paid now</strong> at booking time, is added to it under its payment method. The register shows one total per method and the <strong>Cash expected in the drawer</strong>, which includes the opening cash.</p>
			<p>With the <strong>Hide the amounts until the register is closed</strong> setting on (the default), you see "Hidden until you close the register" instead of the amounts. This is a blind count: you count your drawer first, then see what was expected. Site administrators always see their own amounts. Managers who see every register still see other people's amounts.</p>

			<figure class="shot" data-shot="cash-register-open" data-how="#/cash-register — My register tab as a site administrator, register open since this morning, with 3 cash payments and 1 card payment recorded">
				<img src="images/cash-register-open.png" alt="An open cash register with totals per method" loading="lazy">
				<figcaption>An open register: what came in per payment method.</figcaption>
			</figure>

			<h3 id="cancelled-bookings">Cancelled bookings</h3>
			<p>If a booking you took money for is cancelled, it is listed under <strong>Cancelled bookings</strong> with what was <strong>Taken here</strong>, <strong>Refunded here</strong> and what the hotel <strong>Still held</strong>. "A refund may be due" means money is still held on that booking; "Fully refunded" means it has all been given back.</p>
			<p>Cancelling a booking does not change the register totals. They change only when a refund is recorded on the booking, so the cash count stays true.</p>

			<h2 id="close">Closing the register</h2>
			<ol class="steps">
				<li>At the end of the shift, click <strong>Close</strong>.</li>
				<li>Count the cash in the drawer and enter it in <strong>Cash counted</strong>.</li>
				<li>If the cash does not match, explain why in <strong>Note</strong> (optional).</li>
				<li>Click <strong>Close the register</strong>.</li>
			</ol>

			<figure class="shot narrow" data-shot="cash-register-close-dialog" data-how="#/cash-register — Close the cash register dialog open, Cash counted filled in, a short note">
				<img src="images/cash-register-close-dialog.png" alt="The Close the cash register dialog" loading="lazy">
				<figcaption>Counting the cash to close the register.</figcaption>
			</figure>

			<p>The register then shows, per payment method, what was <strong>Expected</strong>, what was <strong>Counted</strong> (cash only) and the <strong>Cash difference</strong>: red when the drawer is short, amber when it holds more than expected, green when it matches. Click <strong>Print</strong> to print the slip for the shift.</p>

			<figure class="shot" data-shot="cash-register-closed-summary" data-how="#/cash-register — My register right after closing: expected and counted per method, a cash difference of -$5.00 shown in red, Print button visible">
				<img src="images/cash-register-closed-summary.png" alt="The summary of a closed register" loading="lazy">
				<figcaption>A closed shift: expected, counted and the cash difference.</figcaption>
			</figure>

			<h2 id="history">History</h2>
			<p><strong>Your last shifts</strong>, under your own register, lists your recent closed shifts with their difference, and each can be printed again.</p>
			<p>Staff with <strong>See every cash register and its difference</strong> also get the <strong>All registers</strong> tab: every shift, with the staff member, when it was opened and closed, the cash expected and the difference. Filter it with <strong>All</strong>, <strong>Open</strong> or <strong>Closed</strong>. Someone who can see every register but has no register of their own, such as an accountant, sees only this tab.</p>

			<figure class="shot" data-shot="cash-register-all" data-how="#/cash-register — All registers tab as a manager, 4 shifts from two staff members, one still open">
				<img src="images/cash-register-all.png" alt="All cash registers" loading="lazy">
				<figcaption>Every register and its difference, for managers.</figcaption>
			</figure>
			<p>Opening and closing a register are recorded in the <a href="activity-log.php">activity log</a>.</p>

			<h2 id="settings">Settings</h2>
			<p>Open <span class="path">Settings → Cash register</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Require an open register to take a payment</strong></td>
							<td>Off</td>
							<td>Staff cannot record a payment or refund, or mark a new booking as paid, until they open their register. They see "Open your cash register first". Staff without a register of their own are not affected.</td>
						</tr>
						<tr>
							<td><strong>Hide the amounts until the register is closed</strong></td>
							<td>On</td>
							<td>Blind count: staff count their own drawer first, then see what was expected. Administrators always see the amounts.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<figure class="shot" data-shot="cash-register-settings" data-how="#/settings — Cash register tab (Pro) with both settings visible">
				<img src="images/cash-register-settings.png" alt="The Cash register settings" loading="lazy">
				<figcaption>Cash register settings.</figcaption>
			</figure>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="payments.php">Payments &amp; invoices</a></li>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
