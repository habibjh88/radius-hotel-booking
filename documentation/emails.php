<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Every e-mail the plugin sends to guests, when it is sent, how to set the sender and look, and how to make sure it arrives.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>E-mails</h1>
			<p class="lead">The plugin e-mails guests when they book, when their booking changes and when they pay. This page lists each e-mail, the settings that control them, and how to make sure they arrive.</p>

			<div class="callout pro"><strong>Pro</strong> attaches the invoice and receipts as PDF files, and can add a booking QR code to the e-mails. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="list">The e-mails</h2>
			<p>All e-mails go to the guest. They are sent for bookings made at the front desk and on the website alike, and only to a guest with a real e-mail address on file.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>E-mail</th><th>Sent when</th><th>What it contains</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Booking received</strong></td>
							<td>A booking is made.</td>
							<td>The rooms, the total and what is still to pay, the payment deadline, how to pay (every method with its instructions and the reference to quote), the house rules if you show them, and links to the booking page and the invoice. For a booking that waits for approval, it says the hotel will confirm it shortly.</td>
						</tr>
						<tr>
							<td><strong>Booking approved</strong></td>
							<td>The whole booking is approved and nothing waits for approval any more.</td>
							<td>"Your booking is confirmed", with the rooms booked.</td>
						</tr>
						<tr>
							<td><strong>Booking declined</strong></td>
							<td>Every room of the booking is declined.</td>
							<td>The declined rooms and the reason.</td>
						</tr>
						<tr>
							<td><strong>Booking cancelled</strong></td>
							<td>Every room of the booking is cancelled.</td>
							<td>The cancelled rooms and the reason.</td>
						</tr>
						<tr>
							<td><strong>Booking released (unpaid)</strong></td>
							<td>An unpaid booking is released after its payment deadline. Sent instead of <strong>Booking cancelled</strong>.</td>
							<td>That the payment did not arrive in time and the rooms are no longer held.</td>
						</tr>
						<tr>
							<td><strong>Payment received</strong></td>
							<td>A payment is recorded, including <strong>Paid now</strong> at the desk. Not for refunds or voided payments.</td>
							<td>The amount, how it was paid, the receipt number, what is paid to date and still to pay, and links to the receipt and the booking page.</td>
						</tr>
						<tr>
							<td><strong>Payment reminder</strong></td>
							<td>Staff send a reminder about an unpaid booking.</td>
							<td>What is still due, the deadline, how to pay and the links, with a reminder at the top.</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>A status change that leaves part of a booking undecided sends nothing. For example, cancelling one room of a two-room booking does not send <strong>Booking cancelled</strong>; cancelling the last one does, and lists only the cancelled rooms.</p>
			<p>Each e-mail has a link to the guest's booking page, where the guest can always see the current status, what to pay and the documents. See <a href="website-booking.php#booking-page-guest">the guest's booking page</a>.</p>

			<figure class="shot narrow" data-shot="emails-booking-received" data-how="The Booking received e-mail as rendered by the plugin for an unpaid website booking (RT-2026-000230, Emma Wilson, room 201 Overnight, $110.00 to pay) with the payment deadline and three payment methods">
				<img src="images/emails-booking-received.png" alt="The Booking received e-mail" loading="lazy">
				<figcaption>Booking received: what was booked and how to pay.</figcaption>
			</figure>

			<h3 id="other-emails">Other e-mails</h3>
			<ul>
				<li><strong>Express booking code.</strong> When <strong>Verify the phone with a code</strong> is on, a guest using Express booking receives a 6-digit code, valid for 10 minutes. See <a href="guest-accounts.php#express-booking">Guest accounts</a>.</li>
				<li><strong>Account e-mails.</strong> When an account is created for a new guest after a booking, WordPress sends them its usual e-mail to set their password. When a guest creates an account on the booking form, the site administrator gets WordPress's "new user" e-mail.</li>
			</ul>
			<div class="callout">The plugin sends no e-mail to staff about new bookings. Staff are alerted on screen instead, while any dashboard screen is open: see <strong>Alert on new bookings</strong> under <span class="path">Settings → Notifications</span>.</div>

			<h2 id="settings">Settings → E-mail</h2>
			<figure class="shot" data-shot="emails-settings" data-how="#/settings — E-mail tab with the Sending section filled in (Radius Hotel, bookings@radiushotel.example) and the list of e-mails with their switches">
				<img src="images/emails-settings.png" alt="The E-mail settings" loading="lazy">
				<figcaption>Settings → E-mail: the sender and a switch per e-mail.</figcaption>
			</figure>
			<h3 id="sending">Sending</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Send e-mails</strong></td><td>On</td><td>Turn off to stop every e-mail from the booking system, for example while testing.</td></tr>
						<tr><td><strong>Sender name</strong></td><td>Your site title</td><td>The name guests see as the sender.</td></tr>
						<tr><td><strong>Sender e-mail</strong></td><td>The WordPress administration e-mail</td><td>The address e-mails come from. Use an address on your own domain.</td></tr>
						<tr><td><strong>Reply-to e-mail</strong></td><td>Empty</td><td>Where guests' replies go. Empty: replies go to the sender e-mail.</td></tr>
					</tbody>
				</table>
			</div>
			<h3 id="switches">Turning e-mails on or off</h3>
			<p>Under <strong>E-mails</strong>, each e-mail is listed with who receives it and a short description, and has its own switch. All are on by default. While <strong>Send e-mails</strong> is off, the switches cannot be changed and nothing is sent.</p>
			<p>Click <strong>Save changes</strong> when you are done.</p>

			<h2 id="look">How the e-mails look</h2>
			<p>E-mails take their look from your other settings:</p>
			<ul>
				<li><strong>Logo</strong> and <strong>Hotel name</strong> (<span class="path">Settings → General</span>) at the top. Without a logo, the first letter of the hotel name is shown in a coloured square.</li>
				<li><strong>Brand colour</strong> (<span class="path">Settings → Display</span>) for the buttons and the letter square.</li>
				<li>A footer line with the year and your hotel name.</li>
			</ul>
			<p>E-mails are written in the site language. To change their wording, translate or adjust the plugin's texts with a translation plugin. See <a href="languages.php">Languages &amp; translation</a>. Developers can add content through the e-mail hooks described on the <a href="developers.php">Developers</a> page.</p>

			<h2 id="pdf-attachments">PDF attachments <span class="badge pro">Pro</span></h2>
			<p>With <strong>PDF invoices and receipts</strong> switched on (<span class="path">Settings → Pro features</span>):</p>
			<ul>
				<li><strong>Booking received</strong> carries the invoice as a PDF file.</li>
				<li><strong>Payment received</strong> carries the receipt as a PDF file.</li>
			</ul>
			<p>If a PDF cannot be made, the e-mail is still sent without it. Without this feature, the guest opens the invoice and receipts from the links in the e-mail.</p>

			<h2 id="qr-code">Booking QR code <span class="badge pro">Pro</span></h2>
			<p>With <strong>Booking QR codes</strong> switched on, <strong>Booking received</strong>, <strong>Booking approved</strong> and <strong>Payment received</strong> show a QR code for the booking. The desk scans it when the guest arrives to open the booking.</p>

			<h2 id="delivery">Making sure e-mails arrive</h2>
			<p>The plugin sends e-mails through WordPress. On many hosts, WordPress mail is slow, blocked or marked as spam. To make delivery reliable:</p>
			<ol class="steps">
				<li>Install an SMTP plugin (for example WP Mail SMTP or FluentSMTP) and connect it to a real mail service: your domain's mailbox or a sending service.</li>
				<li>Set <strong>Sender e-mail</strong> to an address on your own domain, such as <code>bookings@radiushotel.example</code>, not a free webmail address.</li>
				<li>Ask your host or mail provider to set up SPF and DKIM records for your domain.</li>
				<li>Make a test booking with your own e-mail address and check that <strong>Booking received</strong> arrives in the inbox, not in spam.</li>
			</ol>
			<div class="callout tip"><strong>Tip</strong> When a guest says nothing arrived, first check the e-mail address on their guest record for a typo, then whether <strong>Send e-mails</strong> and that e-mail's switch are on.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="website-booking.php">Online booking</a></li>
				<li><a href="payments.php">Payments &amp; invoices</a>: reminders, deadlines and receipts.</li>
				<li><a href="bookings.php">Managing bookings</a>: approve, decline and cancel.</li>
				<li><a href="settings.php">Settings</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
