<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Room types, rooms, rate plans and stay windows, bookings and booking lines, cleaning time, holds, booking statuses and payment deadlines explained.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Key concepts</h1>
			<p class="lead">The few ideas the whole plugin is built on. Read this once and every screen makes sense: what you sell, how a room is kept free, and what each status means.</p>

			<h2 id="room-types-and-rooms">Room types and rooms</h2>
			<p>A <strong>room type</strong> is what guests choose: <em>Standard Room</em>, <em>Deluxe Room</em>. It has the photos, description, amenities, guest limits and prices.</p>
			<p>A <strong>room</strong> is a physical room with a number: 101, 102, 103. Every room belongs to exactly one room type, and the room type <strong>owns</strong> its rooms. Two room types never share a room. When a guest books a Standard Room, only Standard rooms are checked and offered.</p>
			<p>A room also has a <strong>state</strong>:</p>
			<ul>
				<li><strong>Available</strong>: it can be sold.</li>
				<li><strong>Maintenance</strong> or <strong>Out of service</strong>: it cannot be sold for any date until you set it back to Available. Add a reason so staff know why.</li>
			</ul>
			<p>Details: <a href="rooms.php">Rooms &amp; floors</a>.</p>

			<h2 id="rate-plans">Rate plans and stay windows</h2>
			<p>Most hotel software sells a room by the night. This plugin sells a room by <strong>stay window</strong>: a period of time with a start and an end. A <strong>rate plan</strong> is a stay window you define once and reuse on every room type, each with its own price there.</p>
			<p>A fresh install starts with three:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Rate plan</th><th>Stay window</th><th>Kind</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Half Day</strong></td><td>08:30 to 17:00 the same day</td><td>Fixed times</td></tr>
						<tr><td><strong>Overnight</strong></td><td>20:00 to 08:00 the next morning</td><td>Fixed times, crossing midnight</td></tr>
						<tr><td><strong>24 Hours Flexible</strong></td><td>24 hours from the check-in time the guest chooses</td><td>Flexible check-in</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Fixed times</h3>
			<p>The plan has a <strong>Check-in</strong> and a <strong>Check-out</strong> time, in half-hour steps. When the check-out time is earlier than the check-in time, the stay ends the next day: Overnight 20:00 → 08:00 lasts 12 hours. When both times are the same, the stay lasts 24 hours, for example 12:00 to 12:00 the next day.</p>

			<h3>Flexible check-in</h3>
			<p>The plan has a <strong>Stay length (hours)</strong>, such as 24 or 8.5, and an <strong>Earliest check-in</strong> and <strong>Latest check-in</strong>. The guest picks their arrival time within that range, and the stay ends that many hours later.</p>

			<h3>One stay or several days</h3>
			<p>A plan with <strong>Sold for several days or nights</strong> on can be booked several times in a row: three Overnights, or two 24-hour stays. Each day is priced on its own and the total is the sum. Part-day plans such as Half Day are sold one stay at a time.</p>

			<p>Because the plugin knows the exact hours, one room can be sold more than once on the same day: a Half Day until 17:00, then an Overnight from 20:00. Two stays touch without overlapping when one ends at the exact minute the next starts.</p>
			<p>Details: <a href="rate-plans.php">Rate plans</a>.</p>

			<figure class="shot" data-shot="concepts-rate-plan-window" data-how="#/rate-plans — the Overnight rate plan open in its edit panel, showing the live stay window preview crossing midnight">
				<img src="images/concepts-rate-plan-window.png" alt="A rate plan with its stay window preview" loading="lazy">
				<figcaption>The Overnight rate plan: the preview shows the stay ending the next morning.</figcaption>
			</figure>

			<h2 id="bookings-and-lines">Bookings and booking lines</h2>
			<p>A <strong>booking</strong> is what one guest books at one time. It has a reference (for example <code>RT-2026-000042</code>), the guest, the payments and the invoice.</p>
			<p>A booking has one or more <strong>booking lines</strong>. A line is <strong>one room for one stay window</strong>: room 101, Overnight, 12 March 20:00 to 13 March 08:00. A family taking two rooms has one booking with two lines. Each line has its own status, so one room can be checked in while the other is still waiting.</p>
			<p>The price of a line is fixed when the booking is made. Changing a rate plan's price later does not change bookings already made.</p>

			<h2 id="cleaning-time">Cleaning time between stays</h2>
			<p>A room usually needs cleaning before the next guest. The <strong>cleaning time</strong> (also called the buffer) is added after the end of every stay. During that time the room cannot be sold.</p>
			<ul>
				<li>Set it for the whole hotel in <span class="path">Settings → Booking rules → Cleaning time after a stay</span>. The default is 0 minutes.</li>
				<li>Override it for one room type in that room type's <strong>Buffer between stays</strong> field. Leave the field empty to use the hotel setting.</li>
			</ul>
			<p>Example: with 30 minutes of cleaning time, a Half Day ending at 17:00 keeps the room busy until 17:30, so a stay from 17:00 cannot be sold in that room, but one from 17:30 can.</p>
			<div class="callout">Blocked dates are closures, not stays, so no cleaning time is added after them.</div>

			<h2 id="holds">Holds and the countdown</h2>
			<p>Picking a room, on the website or at the desk, puts a <strong>hold</strong> on it. While the hold lasts, nobody else can take that room for that window, so two people filling in a form at the same time can never get the same room.</p>
			<ul>
				<li>A hold lasts 15 minutes by default. Change it in <span class="path">Settings → Booking rules → Hold a selected room for</span> (5 to 120 minutes).</li>
				<li>Guests see a countdown, <em>Rooms held for 12 min 30 s</em>, which turns amber in the last two minutes.</li>
				<li>Confirming the booking turns the hold into the booking.</li>
				<li>When the hold runs out, the room is free again at once. At the desk, the rooms are checked again when the booking is confirmed. On the website, the guest is asked to check the room is still free and choose it again.</li>
			</ul>
			<p>This is why a room can show as <strong>Held</strong> when nobody has booked it: someone is in the middle of booking it. Wait for the hold to run out, or pick another room.</p>
			<figure class="shot narrow" data-shot="concepts-hold-countdown" data-how="front end: Book a room page after choosing a room, showing the Rooms held for … countdown chip">
				<img src="images/concepts-hold-countdown.png" alt="The hold countdown on the booking form" loading="lazy">
				<figcaption>The countdown while a room is held for the guest.</figcaption>
			</figure>

			<h2 id="booking-statuses">Booking statuses</h2>
			<p>Each booking line moves through these statuses:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>Meaning</th><th>Room kept busy?</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Awaiting approval</strong></td><td>Made online while <strong>Approve bookings manually</strong> is on. Staff approve or decline it.</td><td>Yes</td></tr>
						<tr><td><strong>Confirmed</strong></td><td>The stay is booked. Bookings made at the desk, and online bookings when manual approval is off, start here.</td><td>Yes</td></tr>
						<tr><td><strong>Checked in</strong></td><td>The guest has arrived and is in the room.</td><td>Yes, until check-out, even past the planned end</td></tr>
						<tr><td><strong>Checked out</strong></td><td>The guest has left.</td><td>Until the time they left, plus cleaning time</td></tr>
						<tr><td><strong>Declined</strong></td><td>Staff refused a booking awaiting approval.</td><td>No</td></tr>
						<tr><td><strong>Cancelled</strong></td><td>Cancelled before arrival.</td><td>No</td></tr>
						<tr><td><strong>No-show</strong></td><td>The guest never came.</td><td>No</td></tr>
					</tbody>
				</table>
			</div>
			<p>The moves are: Awaiting approval → Confirmed (approve) or Declined (decline); Awaiting approval or Confirmed → Cancelled; Confirmed → Checked in → Checked out; Confirmed → No-show. A check-in made by mistake can be undone, back to Confirmed.</p>
			<p>A guest checked out early frees the room from that moment, plus cleaning time. A guest who stays past the end of the stay keeps the room until checked out; the dashboard flags it.</p>
			<p>The booking as a whole shows a summary: <strong>Awaiting approval</strong> if any room is; <strong>Checked in</strong> if any room is; <strong>Checked out</strong> once every remaining room is; Cancelled, Declined or No-show when every room ended that way; otherwise <strong>Confirmed</strong>. Details: <a href="bookings.php">Managing bookings</a>.</p>

			<h2 id="payment-statuses">Payment statuses</h2>
			<p>Payment is tracked separately from the stay. A booking can be checked in and still unpaid.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Unpaid</strong></td><td>Nothing paid yet.</td></tr>
						<tr><td><strong>Partially paid</strong></td><td>Part of the total is paid; a balance is due.</td></tr>
						<tr><td><strong>Paid</strong></td><td>The total is paid.</td></tr>
						<tr><td><strong>Refunded</strong></td><td>The money paid was refunded.</td></tr>
						<tr><td><strong>On hold</strong></td><td>Staff marked it: the desk is waiting for money the guest promised. Recording a payment clears it.</td></tr>
						<tr><td><strong>Overdue</strong></td><td>Shown automatically when the payment deadline has passed and money is still due.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="payment-deadline">The payment deadline</h2>
			<p>An unpaid booking gets a payment deadline, set by two values in <span class="path">Settings → Booking rules → Payment deadline</span>:</p>
			<ul>
				<li><strong>Due after booking</strong>: so many hours after the booking is made. Default 24 hours; 0 means no deadline.</li>
				<li><strong>At the latest, before arrival</strong>: but no later than so many hours before the stay starts. Default 2 hours.</li>
			</ul>
			<p>Example: a booking made on Monday at 10:00 for Wednesday is due Tuesday at 10:00. A booking made on Monday at 10:00 for Monday at 20:00 is due at 18:00, two hours before arrival. Guests see the deadline counted down.</p>
			<p>The deadline is saved on the booking when it is made, so changing the setting later does not move existing deadlines. When the deadline passes, the booking shows as <strong>Overdue</strong>; the room stays booked until staff act.</p>
			<div class="callout pro"><strong>Pro</strong> can free the room automatically when a booking passes its deadline unpaid, with an optional grace period. See <a href="pro-features.php">Pro features switches</a>.</div>
			<p>Details: <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="what-keeps-a-room-busy">What keeps a room busy</h2>
			<p>A room cannot be sold for a window when any of these overlaps it:</p>
			<ul>
				<li>a booking line that is awaiting approval, confirmed or checked in, or checked out but still within its time and cleaning time;</li>
				<li>someone else's hold that has not run out;</li>
				<li>a blocked date on the room, its room type, its floor or the whole hotel <span class="badge pro">Pro</span>;</li>
				<li>the room being in Maintenance or Out of service.</li>
			</ul>
			<p>Every booking is written under a lock on its rooms, and the room is checked once more inside that lock. If two people confirm the last free room at the same instant, exactly one booking succeeds; the other is told the room was just taken and can pick another.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="rate-plans.php">Rate plans</a></li>
				<li><a href="availability.php">Availability &amp; blocked dates</a></li>
				<li><a href="new-booking.php">Taking a booking</a></li>
				<li><a href="payments.php">Payments &amp; invoices</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
