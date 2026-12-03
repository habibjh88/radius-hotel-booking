<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Take a booking at the front desk: the customer, dates and rate, room numbers, the hold, payment and confirmation.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Taking a booking</h1>
			<p class="lead">Book a walk-in or a phone guest in four steps on one screen: the customer, the dates and rate, the room numbers, then the order summary. The rooms you pick are held for you while you finish, so nobody else can take them.</p>

			<p>Click <strong>New booking</strong> on the dashboard or on the Bookings screen. You need the permission to create bookings; see <a href="permissions.php">Permissions</a>.</p>

			<figure class="shot" data-shot="new-booking-screen" data-how="#/bookings/new — on a desktop: guest Maria Lopez chosen in Customer, today's date, a Standard room type with Half Day and Overnight rates, Half Day selected, room 101 held and shown in the Order summary with the countdown chip">
				<img src="images/new-booking-screen.png" alt="The New booking screen" loading="lazy">
				<figcaption>New booking: Customer and Order summary on the right, dates, rates and room numbers on the left.</figcaption>
			</figure>

			<p>On a desktop the <strong>Customer</strong> and <strong>Order summary</strong> panels sit on the right and stay in view as you scroll. On a phone or tablet the steps follow each other: customer, dates and rooms, then the summary.</p>

			<h2 id="customer">1. Customer</h2>
			<p>Choose the customer first: find someone already on file, or add a new guest.</p>

			<h3 id="existing-guest">An existing guest</h3>
			<ol class="steps">
				<li>In <strong>Find the guest</strong>, type at least two characters of a name, phone number or e-mail.</li>
				<li>Pick the guest from <strong>Guests found</strong>. The list shows how many stays each guest has, or <strong>New</strong> for a guest with none yet.</li>
			</ol>
			<p>The guest's card then shows their phone, e-mail, identity document and last stay, any room they are staying in now, and their latest bookings with any amount due. If no identity document is on file, the card says so: ask for it at check-in. Click <strong>Change</strong> to pick someone else, or <strong>Open the guest record</strong> to see everything about them.</p>
			<div class="callout warn"><strong>Important</strong> A guest marked as banned shows <strong>This guest is banned</strong>. The booking cannot be confirmed for them; the guest record says why.</div>

			<h3 id="new-guest">A new guest</h3>
			<p>Click <strong>New guest</strong> and fill in:</p>
			<ul>
				<li><strong>First name</strong>, <strong>Last name</strong> and <strong>Phone</strong>: required.</li>
				<li><strong>E-mail</strong>: optional, used for the confirmation e-mail.</li>
				<li><strong>Identity document</strong> and <strong>Document number</strong>: optional. Leave the type on <strong>Not shown</strong> if the guest has not shown one yet.</li>
			</ul>
			<p>If the phone or e-mail you type is already on file under another name, confirming stops with a message naming that guest. Click <strong>Use</strong> followed by the guest's name to book under them, or correct the details. This keeps one person from getting two guest records, and keeps a booking from landing on the wrong person. To go back to the search, click <strong>Find an existing guest instead</strong>.</p>

			<h2 id="dates-and-rate">2. Dates and rate</h2>
			<p>Set the stay and the guests:</p>
			<ul>
				<li><strong>Arrival</strong>: today by default.</li>
				<li><strong>Departure</strong>: the same day by default, for day stays. Moving the arrival keeps the number of nights.</li>
				<li><strong>Adults</strong> and <strong>Children</strong>.</li>
			</ul>
			<p>The rates appear below, grouped by room type. Each rate shows its stay window (for example 08:30 – 17:00), its price for this stay and how many rooms are free. When a discount applies, the regular price is shown struck through next to it. A rate that cannot be sold is greyed out with the reason. Click a rate to choose it.</p>
			<p>When no rate fits your dates but one would fit other dates, <strong>Other stay options</strong> lists them. Click <strong>Use these dates</strong> to switch.</p>
			<div class="callout tip"><strong>Tip</strong> You can show room types side by side or one per row. Change <strong>New booking layout (front desk)</strong> under <span class="path">Settings → Booking rules → At the front desk</span>, then reload the page.</div>

			<h3 id="arrival-time">Flexible rates: the arrival time</h3>
			<p>A flexible rate, such as 24 hours from check-in, starts when the guest arrives. After you choose one, an <strong>Arrival time</strong> field appears above the room numbers. The stay is counted from this time. For today it starts at the next half hour; for later days at 08:00. If the rate plan limits arrival times, the field says between which hours.</p>

			<h2 id="room-number">3. Room number</h2>
			<p>Once a rate is chosen, the <strong>Room number</strong> panel shows that room type's rooms, floor by floor.</p>
			<ul>
				<li>Free rooms can be ticked. Tick one or several rooms of the same rate.</li>
				<li>Other rooms are greyed out with their reason: <strong>Booked</strong>, <strong>Being booked</strong> (held by someone else right now), <strong>Blocked</strong>, <strong>Cleaning</strong>, <strong>Maintenance</strong> or <strong>Out of service</strong>. Hover a booked room to see the booking reference.</li>
			</ul>
			<p>Click <strong>Hold</strong> (for example <strong>Hold 2 rooms</strong>). The rooms go into the order summary and a message confirms they are held for this booking. If another desk took one of them a moment earlier, nothing is held, that room is unticked and you can pick another.</p>

			<figure class="shot" data-shot="new-booking-rooms" data-how="#/bookings/new — Room number panel for a room type on two floors: two free rooms ticked, rooms Booked and one in Maintenance, the Hold 2 rooms button visible">
				<img src="images/new-booking-rooms.png" alt="Choosing room numbers by floor" loading="lazy">
				<figcaption>Room numbers by floor: tick free rooms, then hold them.</figcaption>
			</figure>

			<h3 id="more-rooms">More than one room</h3>
			<p>A booking can hold several rooms, each with its own rate and window. After holding, the screen stays on the same rate so you can tick more rooms. Click <strong>Other rates</strong> to choose a different rate or room type, then hold its rooms the same way.</p>
			<p>A front desk booking can take up to 50 rooms. Change the limit under <span class="path">Settings → Booking rules → Rooms per booking</span>.</p>

			<h2 id="the-hold">The hold and its countdown</h2>
			<p>A held room is kept for this booking only. Other staff and the website see it as <strong>Being booked</strong> and cannot sell it. This is what stops a room being sold twice while you fill in the form.</p>
			<ul>
				<li>The order summary shows the time left, for example <strong>Rooms held for 14 min 32 s</strong>. The chip turns orange in the last two minutes.</li>
				<li>While you keep working on the form, the hold is extended by itself near the end, at most twice.</li>
				<li>Leaving the screen, or closing the tab, releases the held rooms.</li>
				<li>Remove a room from the summary with its <strong>×</strong> button to release it.</li>
			</ul>
			<p>The hold lasts 15 minutes by default. Change <strong>Hold a selected room for</strong> under <span class="path">Settings → Booking rules → Rooms between stays</span> (5 to 120 minutes).</p>

			<h3 id="hold-expired">When the hold expires</h3>
			<p>The chip then reads <strong>Hold expired: rooms are checked again on confirm</strong>. You can still confirm. The plugin checks every room again: if they are still free, the booking goes through. If one was taken in the meantime, that room is marked in the summary, a message explains why, and the room numbers refresh. Remove the marked room, pick another and confirm again. The rest of the form is kept.</p>

			<h2 id="order-summary">4. Order summary</h2>
			<p>The summary lists each room with its rate, window, guests and price, and the <strong>Total</strong>.</p>

			<h3 id="payment">Payment</h3>
			<p>Choose <strong>Unpaid</strong> or <strong>Paid now</strong>.</p>
			<ul>
				<li><strong>Unpaid</strong>: the booking is created with the full amount due. Take payments later from the booking. See <a href="payments.php">Payments &amp; invoices</a>.</li>
				<li><strong>Paid now</strong>: the full total is recorded as paid. Choose how in <strong>Paid by</strong> (the methods from <span class="path">Settings → Payments</span>, for example Cash, Bank transfer or Mobile money). Some methods ask for a reference such as a transaction number, either required or optional.</li>
			</ul>
			<p><strong>Paid now</strong> appears only for staff allowed to record payments.</p>
			<div class="callout pro"><strong>Pro</strong> can add a receipt photo field to <strong>Paid now</strong>. See <a href="payments.php">Payments &amp; invoices</a>.</div>

			<h3 id="note">Note</h3>
			<p>Use <strong>Note</strong> for special requests or anything the team should know. It is optional and is kept on the booking.</p>

			<h3 id="confirm">Confirm</h3>
			<p>Click <strong>Confirm booking</strong>. If the button is greyed out, a line under it says what is missing, for example <strong>Choose the customer first, or add a new guest.</strong> or <strong>Add a room first.</strong></p>
			<p>If a room's price changed since you picked it (a pricing rule started, for example), the summary says <strong>The price of room 101 changed from $80.00 to $95.00.</strong> Check it with the guest, then click <strong>Accept the new price and confirm</strong>. Nothing else in the form changes.</p>

			<h2 id="after-confirm">After confirming</h2>
			<p>The screen shows <strong>Booking RT-2026-000016 is confirmed</strong>, with the guest, each room and the total. Click <strong>Open the booking</strong> to go to its record, or <strong>Take another booking</strong> to start again with an empty form.</p>

			<figure class="shot narrow" data-shot="new-booking-done" data-how="#/bookings/new — after Confirm booking: the confirmation for guest Maria Lopez with two rooms and the total in USD, the Open the booking and Take another booking buttons">
				<img src="images/new-booking-done.png" alt="A booking confirmed at the desk" loading="lazy">
				<figcaption>The booking is made: open it or take the next one.</figcaption>
			</figure>

			<p>What happens next:</p>
			<ul>
				<li>Bookings taken at the desk start as <strong>Confirmed</strong>. Manual approval applies only to bookings from your website.</li>
				<li>The booking gets its reference, for example RT-2026-000016. The format is set under <span class="path">Settings → Booking rules → Booking reference</span>.</li>
				<li>Its invoice is created and numbered at once.</li>
				<li>With <strong>Paid now</strong>, the payment is on the booking.</li>
				<li>Every other open staff screen gets a new booking alert.</li>
			</ul>

			<h2 id="walk-ins">Walk-ins and slots already started</h2>
			<p>For a guest at the desk, keep today's date and pick a rate. A same-day slot can normally be sold only within 30 minutes of its start. If your hotel sells day-use slots late, for example a Half Day 08:30 – 17:00 to a walk-in at 15:00, turn on <strong>Sell them at the front desk</strong> under <span class="path">Settings → Booking rules → Slots that have already started</span>. The slot is then sold at the full price while a room is free until it ends, up to <strong>Stop selling before the slot ends</strong> (30 minutes by default).</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="concepts.php">Key concepts</a>: rate plans, stay windows and holds</li>
				<li><a href="bookings.php">Managing bookings</a></li>
				<li><a href="guests.php">Guests</a></li>
				<li><a href="payments.php">Payments &amp; invoices</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
