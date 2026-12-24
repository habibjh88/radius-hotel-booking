<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Read the sales report, choose the period and date mode, export to CSV, and use Pro\'s rooms, availability, occupancy and revenue reports.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Reports</h1>
			<p class="lead">See what you sold and collected for any period, by payment method, and export the figures to a spreadsheet.</p>

			<div class="callout pro"><strong>Pro</strong> adds the Rooms and Room availability reports, an Occupancy report, a Revenue breakdown by room type, rate plan and staff member, and Excel export. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="open">Open the Reports screen</h2>
			<p>Open <span class="path">Reports</span> in the dashboard menu. Each report is a tab; Free has <strong>Sales</strong>, and Pro adds more tabs next to it. The tab bar shows once there are two or more reports.</p>
			<p>Who can open a report is set under <span class="path">Permissions</span>: <strong>Sales report</strong> and <strong>Rooms report</strong> are separate, and <strong>Export a report</strong> controls the <strong>Export</strong> button. See <a href="permissions.php">Permissions</a>.</p>

			<h2 id="period">Choose the period</h2>
			<p>At the top, pick the dates with the date picker. Quick choices such as <strong>This month</strong> and <strong>Last month</strong> are offered. The screen opens on the current month, from the 1st to today.</p>
			<p>Under <strong>Dates mean</strong>, choose how bookings fall into the period:</p>
			<ul>
				<li><strong>Arrival date</strong> (default): stays starting in the period.</li>
				<li><strong>Booking date</strong>: bookings taken in the period, whatever their stay dates.</li>
			</ul>
			<p>The period and the mode are shared by every tab and kept in the address, so you can bookmark a report or send the link to a colleague who has access.</p>
			<div class="callout tip"><strong>Tip</strong> Use <strong>Arrival date</strong> to see what a month earned from its stays, and <strong>Booking date</strong> to see how well your sales went in a month.</div>

			<h2 id="sales">Sales report</h2>
			<figure class="shot" data-shot="reports-sales" data-how="#/reports — Sales tab for last month by arrival date, with sales on several days, two payment methods (Cash, Bank transfer) and some unpaid bookings; figures in USD">
				<img src="images/reports-sales.png" alt="The Sales report" loading="lazy">
				<figcaption>The Sales report: six figures, the chart and the payment methods.</figcaption>
			</figure>
			<h3 id="sales-figures">The figures</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Figure</th><th>What it counts</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Net sales</strong></td><td>Sales without the tax. The total with tax included is shown under it.</td></tr>
						<tr><td><strong>Tax</strong> (your tax name)</td><td>The tax included in the prices, at the rate set under <span class="path">Settings → Invoices</span>. Without a tax rate, the card says so.</td></tr>
						<tr><td><strong>Collected</strong></td><td>Money in the payments ledger, refunds and voided payments taken off. By arrival date: paid on these stays so far. By booking date: payments received in the period.</td></tr>
						<tr><td><strong>Rooms sold</strong></td><td>Booked rooms counted in the sales.</td></tr>
						<tr><td><strong>Completed</strong></td><td>Booked rooms on fully paid bookings.</td></tr>
						<tr><td><strong>Unsuccessful</strong></td><td>Rooms cancelled or declined, and rooms of refunded bookings. No-shows are counted apart.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Sales are the prices fixed on the booked rooms when they were booked. Nothing is re-priced, so changing a rate plan's price later never changes a past report. Cancelled, declined and no-show rooms, and refunded bookings, are left out of sales.</p>
			<div class="callout">Prices include tax. Net sales use the tax rate set now in <span class="path">Settings → Invoices</span>, so if you change the rate, past periods are shown at the new rate.</div>

			<h3 id="sales-chart">Sales by payment method</h3>
			<p>The chart shows sales split by payment method:</p>
			<ul>
				<li>For a single day: one bar per payment method.</li>
				<li>Up to 62 days: one bar per day.</li>
				<li>Longer: one bar per month.</li>
			</ul>
			<p>A booking counts under its latest payment's method. Bookings not paid yet are shown on their own.</p>

			<h3 id="sales-methods">Payment methods</h3>
			<p>The table lists each payment method with its bookings, rooms, sales and the amount collected. <strong>How these figures are counted</strong>, at the bottom, repeats these rules on screen.</p>

			<h2 id="export">Export a report</h2>
			<ol class="steps">
				<li>Choose the tab, the period and the date mode.</li>
				<li>Click <strong>Export</strong> next to the date picker. With Pro's Excel format, choose <strong>CSV (spreadsheet)</strong> or <strong>Excel (XLSX)</strong> from the menu.</li>
				<li>Your browser saves the file, for example <code>report-sales-2026-11-01-2026-11-30.csv</code>.</li>
			</ol>
			<p>The Sales export holds the figures, the payment methods and the chart's days or months, with a column per method. CSV files open in Excel with accents intact. Report files always separate columns with a comma; the separator setting under <span class="path">Settings → Exports</span> applies to the Exports screen only.</p>
			<p>A guest name or note starting with <code>=</code>, <code>+</code>, <code>-</code> or <code>@</code> is exported as plain text, so a spreadsheet never runs it as a formula.</p>
			<p>To export bookings or the guest list rather than a report, use <a href="exports.php">Exports</a>.</p>

			<h2 id="rooms-report">Rooms report <span class="badge pro">Pro</span></h2>
			<p>With <strong>Rooms and room availability reports</strong> switched on, Reports gains a <strong>Rooms</strong> tab, also listed in the menu as <strong>Rooms report</strong>. It answers: which rooms were rented in the period, and which stayed empty?</p>
			<ul>
				<li><strong>Counts</strong>: available, rented and empty rooms, plus rooms in maintenance and out of service. Rented and empty split the available rooms. By arrival date, a room counts as rented if a stay occupied it at any moment of the period, even one that began before.</li>
				<li><strong>Empty rooms by floor</strong>: available rooms that no stay occupied.</li>
				<li><strong>Booked rooms by floor</strong>: rooms taken in the period, waiting for their guest or with the guest in the room.</li>
				<li><strong>Booked rooms (details)</strong>: every booked room in the period, with the booking, guest, room type, room, stay, payment, status and subtotal. Click a row to open the booking.</li>
			</ul>
			<figure class="shot" data-shot="reports-rooms" data-how="#/reports?tab=rooms — this month by arrival date, with rooms on two floors, some rented and some empty, and the booked rooms table">
				<img src="images/reports-rooms.png" alt="The Rooms report" loading="lazy">
				<figcaption>Rooms report: rented and empty rooms by floor.</figcaption>
			</figure>

			<h2 id="room-availability">Room availability <span class="badge pro">Pro</span></h2>
			<p>The <strong>Room availability</strong> tab (also in the menu) shows every room, grouped by room type and floor, and whether it is free for a window you choose.</p>
			<ul>
				<li>Pick the days, then optionally a <strong>From time</strong> and <strong>To time</strong>. Leave them empty for <strong>Whole days</strong>, or click <strong>Right now</strong> for this minute.</li>
				<li>Counters show the rooms, how many are occupied, how many are free for the whole window, and the bookings.</li>
				<li>Each room tile is coloured by its status: free, booked, held, blocked, or its room state such as maintenance. Click a room to see its bookings in the window and open one.</li>
			</ul>
			<p>A pending booking already takes its room here. Cleaning time between stays is not counted: the grid answers "is someone in this room", not "can it be sold".</p>
			<figure class="shot" data-shot="reports-room-availability" data-how="#/reports?tab=availability — today 08:30 to 17:00, two room types on two floors, some rooms booked, one held, one blocked, with a room popover open">
				<img src="images/reports-room-availability.png" alt="The Room availability grid" loading="lazy">
				<figcaption>Room availability for a chosen window, room by room.</figcaption>
			</figure>

			<h2 id="occupancy">Occupancy <span class="badge pro">Pro</span></h2>
			<p>With <strong>Advanced reports</strong> switched on, the <strong>Occupancy</strong> tab shows how full the hotel was, measured in room-hours, which suits rooms sold by the hour as well as by the night.</p>
			<ul>
				<li><strong>Occupancy rate</strong>: occupied room-hours out of the sellable ones.</li>
				<li><strong>Occupied room-hours</strong>, <strong>Most rooms at once</strong> and <strong>Rooms occupied on average</strong>.</li>
				<li>A chart per day (per month for periods over 62 days), and the rate <strong>By room type</strong>.</li>
			</ul>
			<p>Occupied means a confirmed, in-house or departed stay in the room. Sellable means rooms in the available state, minus blocked hours. There is no arrival/booking-date switch on this tab: occupancy is about stays.</p>
			<div class="callout warn"><strong>Important</strong> Rooms are counted as they are today, also for past periods. A room taken out of service last week lowers the sellable hours of last year too.</div>

			<h2 id="other-charges">Food and other charges</h2>
			<p>Food charged to a room (Pro) has its own figure on the Sales report. It is not part of the revenue of the rooms, but payments that cover it are counted as collected, so the money collected can be higher than the room revenue.</p>

			<h2 id="revenue">Revenue breakdown <span class="badge pro">Pro</span></h2>
			<p>The <strong>Revenue breakdown</strong> tab splits the Sales report's figure (sales with tax included) three ways, largest first, each with its share:</p>
			<ul>
				<li><strong>By room type</strong></li>
				<li><strong>By rate plan</strong>, under the name the rate plan had when booked.</li>
				<li><strong>By staff member</strong>: who took the booking. Website bookings and imported or channel bookings are listed apart.</li>
			</ul>
			<figure class="shot" data-shot="reports-revenue" data-how="#/reports?tab=revenue — last month, three room types, two rate plans (Half Day, Overnight), two staff members plus website bookings">
				<img src="images/reports-revenue.png" alt="The Revenue breakdown" loading="lazy">
				<figcaption>Revenue by room type, rate plan and staff member.</figcaption>
			</figure>

			<h2 id="excel">Excel export <span class="badge pro">Pro</span></h2>
			<p>With <strong>Advanced reports</strong> (or <strong>Advanced exports and archiving</strong>) switched on, <strong>Export</strong> becomes a menu with <strong>Excel (XLSX)</strong> next to CSV, on every report tab. Each table of the report goes on its own sheet, with a bold, frozen header row and numbers as real numbers. Excel export needs the PHP <code>zip</code> extension on your server; without it, only CSV is offered.</p>
			<p>With <strong>Payroll and HR</strong> on, a <strong>Payroll</strong> tab is added too. See <a href="payroll.php">Payroll</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="exports.php">Exports &amp; archiving</a>: bookings and guest list files.</li>
				<li><a href="dashboard.php">Dashboard</a>: today's figures.</li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
