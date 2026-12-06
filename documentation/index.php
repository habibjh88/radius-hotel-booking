<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Documentation for Radius Hotel Booking and Radius Hotel Booking Pro: time-based room booking, front desk, online booking, payments, reports, staff and payroll.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Radius Hotel Booking</h1>
			<p class="lead">Run a hotel or residence from WordPress: rooms sold by time window, a front desk for your team, online booking for your guests, payments with invoices, and reports. Pro adds the tools larger teams need, from pricing rules to payroll.</p>

			<figure class="shot" data-shot="index-dashboard" data-how="#/ — the front desk dashboard with today's arrivals, departures and a few rooms occupied">
				<img src="images/index-dashboard.png" alt="The front desk dashboard" loading="lazy">
				<figcaption>The front desk dashboard: today's arrivals and departures, bookings to approve and the rooms free right now.</figcaption>
			</figure>

			<h2 id="what-it-does">What it does</h2>
			<p>Most booking plugins sell a room by the night. Radius Hotel Booking sells it by <strong>stay window</strong>: a half day from 08:30 to 17:00, an overnight from 20:00 to 08:00, 24 hours from check-in, or any window you define. The same room can be sold twice on one day, and the plugin keeps the exact hours, plus cleaning time, so a room is never booked twice.</p>
			<ul>
				<li><strong>Front desk.</strong> A dashboard for the day, walk-in bookings in a few taps, check-in and check-out, and a full record of every booking.</li>
				<li><strong>Your website.</strong> Guests pick dates, a room type and a stay window, and book. A shortcode, a block and an Elementor widget all show the same booking form.</li>
				<li><strong>Payments.</strong> Cash, bank transfer, mobile money or any method you add, with a payment deadline, invoices and receipts.</li>
				<li><strong>Your team.</strong> Staff accounts with roles and permissions. Staff can work in wp-admin or from a Hotel Dashboard page on your website.</li>
				<li><strong>No WooCommerce.</strong> The plugin has its own tables and checkout, and keeps working if WooCommerce is installed.</li>
			</ul>

			<h2 id="start-here">Start here</h2>
			<div class="cards">
				<a class="card" href="installation.php"><strong>Install</strong><span>Requirements, installing Free and Pro, and updates.</span></a>
				<a class="card" href="quick-start.php"><strong>Quick start</strong><span>From a fresh install to your first booking.</span></a>
				<a class="card" href="concepts.php"><strong>Key concepts</strong><span>Room types, rate plans, stay windows and holds.</span></a>
				<a class="card" href="new-booking.php"><strong>Take a booking</strong><span>The front desk booking flow, step by step.</span></a>
				<a class="card" href="website-booking.php"><strong>Book online</strong><span>Add the booking form to your website.</span></a>
				<a class="card" href="faq.php"><strong>FAQ</strong><span>Answers to common questions and problems.</span></a>
			</div>

			<h2 id="free-and-pro">Free and Pro</h2>
			<p><strong>Radius Hotel Booking</strong> is free on wordpress.org and runs a hotel on its own. <strong>Radius Hotel Booking Pro</strong> is a separate plugin installed next to it. Each Pro feature can be switched on or off under <span class="path">Settings → Pro features</span>, so you only see what you use.</p>

			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Area</th><th>Free</th><th>Pro adds</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Rooms</strong></td>
							<td>Room types with photos and amenities, rooms, rate plans with a price per stay window</td>
							<td>Floors</td>
						</tr>
						<tr>
							<td><strong>Pricing</strong></td>
							<td>A price per room type and rate plan</td>
							<td>Seasonal rules, occupancy pricing, early-bird and last-minute discounts</td>
						</tr>
						<tr>
							<td><strong>Availability</strong></td>
							<td>Overlap checks with cleaning buffer, holds while a booking is made</td>
							<td>Availability calendar with prices by date, blocked dates, iCal sync with Booking.com and Airbnb</td>
						</tr>
						<tr>
							<td><strong>Front desk</strong></td>
							<td>Dashboard, new booking, booking record, check-in and check-out, guests</td>
							<td>Add a room to a booking, move a guest to another room, extend a stay, QR code scan at arrival</td>
						</tr>
						<tr>
							<td><strong>Payments</strong></td>
							<td>Manual payment methods, deadlines, invoices and receipts</td>
							<td>PDF invoices and receipts attached to e-mails, receipt photos, cash register per shift, automatic release of unpaid bookings</td>
						</tr>
						<tr>
							<td><strong>Website</strong></td>
							<td>Booking form as shortcode, block or Elementor widget, guest accounts, e-mails</td>
							<td>—</td>
						</tr>
						<tr>
							<td><strong>Reports &amp; data</strong></td>
							<td>Sales report, CSV exports</td>
							<td>Rooms and room-availability reports, occupancy and revenue reports, Excel exports, scheduled exports</td>
						</tr>
						<tr>
							<td><strong>Staff &amp; access</strong></td>
							<td>Staff roles, permissions per screen and action (open or locked)</td>
							<td>Passcode-protected actions with personal PINs, custom access roles, per-person overrides, activity log</td>
						</tr>
						<tr>
							<td><strong>HR</strong></td>
							<td>—</td>
							<td>Staff records, staff self-service, payroll, attendance, final settlements</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>Throughout these pages, anything that needs Pro carries a <span class="badge pro">Pro</span> badge.</p>
			<p>See the <a href="features.php">full features list</a>.</p>

			<h2 id="requirements">Requirements</h2>
			<ul>
				<li>WordPress 6.2 or later (Pro: 6.5 or later)</li>
				<li>PHP 8.0 or later</li>
				<li>MySQL or MariaDB with InnoDB tables (the WordPress default)</li>
			</ul>
			<p>See <a href="installation.php">Installation</a> for the details.</p>

			<h2 id="help">Getting help</h2>
			<p>Read the <a href="faq.php">FAQ &amp; troubleshooting</a> page first. For the free plugin, ask on its wordpress.org support forum. Pro customers contact RadiusTheme support.</p>

<?php require __DIR__ . '/inc/footer.php'; ?>
