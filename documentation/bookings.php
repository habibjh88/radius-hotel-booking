<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Find bookings, follow each room from approval to check-out, and change rooms, rates, dates and stays from the booking record.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Managing bookings</h1>
			<p class="lead">Find any booking, then follow each of its rooms from approval to check-out: approve, check in, check out, cancel, change a room or its dates, and keep notes for the team.</p>

			<div class="callout pro"><strong>Pro</strong> adds <strong>Add a room</strong> to an existing booking, <strong>Move to another room</strong> and <strong>Extend stay</strong> for a guest in the room, a QR code scan at arrival, and a <strong>History</strong> tab on each booking. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="booking-list">The bookings list</h2>
			<p>Open <strong>Bookings</strong> in the dashboard menu. The list has <strong>one row per booked room</strong>. A booking with several rooms shows its reference and guest once, with a badge such as <strong>2 rooms</strong>, and its rooms sit together under it.</p>
			<p>Each row shows:</p>
			<ul>
				<li><strong>Booking</strong>: the reference, a <strong>New</strong> label for a booking made in the last hour, and where it came from (<strong>At the desk</strong> with the name of the staff member, <strong>Online</strong> or <strong>Calendar sync</strong>).</li>
				<li><strong>Guest</strong>: the name (a link to the guest record), how long ago the booking was made, and the phone number.</li>
				<li><strong>Room</strong>: room number and floor, then room type and rate plan.</li>
				<li><strong>Check-in</strong> and <strong>Check-out</strong>: date and time of the stay window.</li>
				<li><strong>Payment</strong>: the payment status, with the payment method under it.</li>
				<li><strong>Status</strong>: the stay status of that room.</li>
			</ul>
			<p>Click a row to open the booking. On a phone, the list shows one card per room instead of a table.</p>

			<figure class="shot" data-shot="bookings-list" data-how="#/bookings — All tab, at least 8 rows: one booking with 2 rooms, one pending, one checked in, one overdue payment, one made in the last hour (New label)">
				<img src="images/bookings-list.png" alt="The bookings list" loading="lazy">
				<figcaption>The bookings list: one row per room, grouped by booking.</figcaption>
			</figure>

			<h3>Tabs</h3>
			<p>The tabs above the table show how many rooms each one holds.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Tab</th><th>Shows</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>All</strong></td><td>Every room, newest booking first.</td></tr>
						<tr><td><strong>Pending</strong></td><td>Rooms waiting for approval, oldest request first.</td></tr>
						<tr><td><strong>Arrivals</strong></td><td>Rooms whose stay starts today.</td></tr>
						<tr><td><strong>Departures</strong></td><td>Rooms whose stay ends today.</td></tr>
						<tr><td><strong>In house</strong></td><td>Rooms with a guest checked in, ending soonest first.</td></tr>
						<tr><td><strong>Overdue</strong></td><td>Bookings still pending or confirmed whose payment deadline has passed with money still due.</td></tr>
					</tbody>
				</table>
			</div>

			<h3>Search and date filter</h3>
			<p>The search box (<strong>Reference, guest, phone or room</strong>) finds a booking by its reference, the guest's name or phone number, or a room number. It also finds a booking by the reference of one of its payments, for example a transfer number.</p>
			<p><strong>Filter by date</strong> limits the list to a period. Choose whether the dates mean the <strong>Check-in</strong> date or the <strong>Creation date &amp; time</strong> of the booking, set <strong>From</strong> and <strong>Until</strong>, then click <strong>Apply filter</strong>. <strong>Clear</strong> removes it.</p>
			<div class="callout tip"><strong>Tip</strong> The tab, search, dates and page are kept in the address of the page. Bookmark a filtered list, or share the link with a colleague, and it opens the same way.</div>
			<p>Under the table you can show 20, 40, 60 or 100 rows per page.</p>

			<h3>Row actions</h3>
			<p>The next step of the stay, <strong>Check in</strong> or <strong>Check out</strong>, is a button on the row. Everything else is in the row's <strong>⋯</strong> menu: <strong>Approve</strong>, <strong>View booking</strong>, <strong>Invoice</strong>, <strong>Edit</strong>, <strong>Record payment</strong>, <strong>Undo check-in</strong>, <strong>Decline</strong> and <strong>Cancel</strong>. With Pro, a checked-in room also has <strong>Extend stay</strong> and <strong>Move to another room</strong>. A menu shows only the actions the room's status allows and your permissions open.</p>

			<h2 id="statuses">Statuses</h2>
			<p>Every room on a booking has its own <strong>stay status</strong>. Two rooms on the same booking can be in different states: one guest checks in at noon, the other in the evening.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>Meaning</th><th>Next steps</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Awaiting approval</strong></td><td>A website booking waiting for a staff member. The room is held meanwhile.</td><td>Approve, Decline, Cancel</td></tr>
						<tr><td><strong>Confirmed</strong></td><td>The stay is going ahead.</td><td>Check in, No-show, Cancel</td></tr>
						<tr><td><strong>Checked in</strong></td><td>The guest is in the room.</td><td>Check out, Undo check-in</td></tr>
						<tr><td><strong>Checked out</strong></td><td>The guest has left. Final.</td><td>—</td></tr>
						<tr><td><strong>Declined</strong></td><td>The request was refused. Final.</td><td>—</td></tr>
						<tr><td><strong>Cancelled</strong></td><td>The room was cancelled. Final.</td><td>—</td></tr>
						<tr><td><strong>No-show</strong></td><td>The guest did not come. Final.</td><td>—</td></tr>
					</tbody>
				</table>
			</div>
			<p>The booking itself shows a summary status: <strong>Awaiting approval</strong> while any room waits, <strong>Checked in</strong> while any guest is in, <strong>Checked out</strong> when every room still going ahead has checked out, and <strong>Confirmed</strong> otherwise. When every room was cancelled, declined or marked a no-show, the booking shows that status.</p>
			<p>Bookings taken at the desk are always created <strong>Confirmed</strong>. Website bookings wait as <strong>Awaiting approval</strong> only when <strong>Approve bookings manually</strong> is on in <span class="path">Settings → Booking rules</span> (off by default); otherwise they are confirmed at once.</p>
			<p>The booking also carries a <strong>payment status</strong>: <strong>Unpaid</strong>, <strong>Partially paid</strong>, <strong>Paid</strong> or <strong>Refunded</strong>, shown as <strong>Overdue</strong> once the payment deadline has passed, and an <strong>On hold</strong> badge while the hotel waits for money the guest promised. See <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="booking-record">The booking record</h2>
			<p>Click a booking's reference anywhere in the dashboard to open its record. It has:</p>
			<ul>
				<li><strong>The header</strong>: the reference, the stay and payment badges, when the booking was made and by whom, where it came from and how many rooms it has. A cancelled or declined booking shows its reason. The buttons on the right act on the whole booking.</li>
				<li><strong>Rooms</strong>: one card per room with its status, room type, rate plan, floor, stay window, guests, the frozen price with <strong>Price details</strong>, and who checked the guest in and out, and when.</li>
				<li><strong>Money</strong>: rooms, discount and tax (when there are any), food charged to the room (Pro), total, paid and balance due, the payments, and the invoice. See <a href="payments.php">Payments &amp; invoices</a>.</li>
				<li><strong>Guest</strong>: name, guest reference, phone, e-mail and identity document (the number masked), with a link to the guest's <strong>Stays and history</strong>. A banned guest is marked <strong>Banned</strong>.</li>
				<li><strong>Note from booking</strong>: what the guest wrote when booking, when there is something.</li>
				<li><strong>Notes</strong> and <strong>Guest notes</strong> tabs, plus <strong>History</strong> with Pro.</li>
			</ul>
			<p>On a phone, the panels stack, and the notes sit in tabs.</p>

			<figure class="shot" data-shot="bookings-record" data-how="#/bookings/ID — a confirmed booking with 2 rooms (one Checked in, one Confirmed), one payment recorded, a booking note added">
				<img src="images/bookings-record.png" alt="A booking record with two rooms" loading="lazy">
				<figcaption>A booking record: each room with its own status, the money and the guest.</figcaption>
			</figure>

			<div class="callout"><strong>Prices are frozen.</strong> The price of each room is saved when the booking is made. Changing a rate plan's price later never changes existing bookings, so invoices and reports stay correct. Only an edit of that room (see below) can re-price it.</div>

			<h2 id="approve-decline">Approve or decline</h2>
			<p>A booking awaiting approval has <strong>Approve</strong> and <strong>Decline</strong> in its header. They act on every room still waiting. To act on one room only, use <strong>Approve this room</strong> or <strong>Decline this room</strong> in that room's <strong>⋯</strong> menu.</p>
			<p>Declining asks for a <strong>Reason</strong> (3 to 191 characters). The room is free again at once. When the whole booking is declined, a guest with an e-mail address is sent the reason.</p>
			<p>The guest gets an e-mail when a booking is approved, declined or cancelled. Each of these e-mails can be switched off under <span class="path">Settings → E-mail</span>; see <a href="emails.php">E-mails</a>.</p>

			<h2 id="check-in">Check in</h2>
			<ol class="steps">
				<li>Click <strong>Check in</strong> on the room, in the booking record or on its row in the list.</li>
				<li>The dialog proposes the booked room (<strong>Keep room 101</strong>). If that room is not right, pick another free room of the same type. The price stays the same.</li>
				<li>If the guest actually arrived earlier and you are recording it late, click <strong>Change the check-in time</strong> under <strong>Did the guest arrive earlier?</strong> and set the <strong>Actual check-in time</strong>.</li>
				<li>Click <strong>Check in</strong>.</li>
			</ol>
			<figure class="shot narrow" data-shot="bookings-check-in" data-how="#/bookings/ID — click Check in on a confirmed room whose stay starts today; the Check in dialog with the room choice listing 2 other free rooms">
				<img src="images/bookings-check-in.png" alt="The Check in dialog" loading="lazy">
				<figcaption>Checking in: keep the booked room or choose another free room of the same type.</figcaption>
			</figure>
			<ul>
				<li><strong>Check in</strong> appears from the <strong>arrival day</strong>. A guest who comes earlier that day can be checked in before the booked start time, if the room is free until then; the stay then starts at check-in and the price does not change. For an arrival on an earlier day, change the booking's dates first.</li>
				<li>A stay that has already ended cannot be checked in.</li>
				<li>The actual time cannot be in the future or before the stay starts. It is recorded in the activity log. Only staff allowed to set times see this option.</li>
			</ul>
			<h3>Undo a check-in</h3>
			<p>For a check-in made by mistake, choose <strong>Undo check-in</strong> in the room's menu and give a reason. The room goes back to <strong>Confirmed</strong> and waits for its guest from the booked start time. It cannot be undone once the stay has ended (check the guest out instead), or for a guest moved here from another room.</p>

			<h2 id="check-out">Check out</h2>
			<p>Click <strong>Check out</strong> on a checked-in room and confirm. If money is still due, the dialog says how much and asks whether to check out anyway. To record a departure after the fact, use <strong>Did the guest leave earlier?</strong> and set the <strong>Actual check-out time</strong>.</p>
			<p>A guest who leaves before the end of the stay frees the room for new bookings from the check-out time.</p>

			<h2 id="cancel-no-show">Cancel or mark a no-show</h2>
			<ul>
				<li><strong>Cancel booking</strong> in the header cancels every room that is awaiting approval or confirmed. <strong>Cancel this room</strong> in a room's menu cancels only that room. Both ask for a reason. The rooms are free again at once and no longer count towards the total. A guest with an e-mail address is sent the reason when the whole booking is cancelled.</li>
				<li><strong>No-show</strong> is in a confirmed room's menu once its stay has started. The room is free again from that moment.</li>
			</ul>
			<p>A checked-in room cannot be cancelled: check the guest out.</p>

			<h2 id="remind-release">Remind or release an unpaid booking</h2>
			<p>While money is due on a booking still going ahead, the header has <strong>Remind</strong>, which e-mails the guest how to pay. Once the payment deadline has passed, <strong>Release</strong> appears: confirm <strong>Release booking</strong> and its rooms are free again at once, and the guest is told by e-mail that the booking was released for non-payment. A booking marked <strong>On hold</strong> cannot be released. See <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="edit-rooms">Change a room, its rate or dates</h2>
			<p>While a room is awaiting approval or confirmed, click <strong>Edit</strong> on its card (or <strong>Change room, rate or dates</strong> in its menu, or <strong>Edit</strong> on its row in the list). A side panel opens with the booking's dates, the rates and the rooms, starting from the room as booked.</p>
			<ol class="steps">
				<li>Use <strong>Change stay</strong> to pick other dates or guest numbers, if needed.</li>
				<li>Choose the <strong>Rate</strong> and the room.</li>
				<li>Click <strong>Save changes</strong>.</li>
			</ol>
			<p>Availability is checked again, with the room locked, so the change can never double-book a room. If the new room or time is taken, the change is refused and the conflicting booking's reference is shown.</p>
			<p><strong>Keep the rate, room type and times to keep the price.</strong> Changing one of them takes today's price. When the price changes, the panel shows the old and new price and asks you to <strong>Accept the new price and save</strong>. Only the edited room is re-priced; the other rooms keep their price, and the invoice is re-issued.</p>
			<figure class="shot" data-shot="bookings-edit-room" data-how="#/bookings/ID — Edit on a confirmed room; the side panel with dates, guests and the rates of every room type, the current rate selected">
				<img src="images/bookings-edit-room.png" alt="Changing a booked room" loading="lazy">
				<figcaption>Changing a room's rate, room or dates.</figcaption>
			</figure>
			<h3>Remove a room</h3>
			<p>For a room booked by mistake on a booking with more than one room, choose <strong>Remove this room</strong> in its menu, then <strong>Remove room</strong>. It is taken off the booking and free again at once, and no longer counts towards the total. The history keeps it. The last room on a booking cannot be removed: cancel the booking instead.</p>

			<h2 id="notes">Notes</h2>
			<p>The <strong>Notes</strong> tab holds notes for the team about this booking. The <strong>Guest notes</strong> tab shows the guest's own notes, which follow the guest to every booking; a note added there is saved on the guest. Each note is a <strong>Note</strong>, a <strong>Caution</strong> or a <strong>Warning</strong>, and shows its author and time. Notes can be edited or removed; a removed note stays in the activity log.</p>
			<p>To correct the guest's phone, e-mail or identity document, click <strong>Edit</strong> on the <strong>Guest</strong> panel. See <a href="guests.php">Guests</a>.</p>

			<h2 id="food-orders">Food orders <span class="badge pro">Pro</span></h2>
			<p>With the Food orders feature on, the first tab beside the notes lists what the guest ordered from the restaurant, and <strong>Add food order</strong> sends a new order to the kitchen while the guest is checked in. See <a href="food-orders.php">Food orders</a>.</p>

			<h2 id="history">History <span class="badge pro">Pro</span></h2>
			<p>With the <strong>Activity log</strong> Pro feature on, the booking record has a <strong>History</strong> tab: every action on the booking, who did it and when, with the values before and after. See <a href="activity-log.php">Activity log</a>.</p>

			<h2 id="add-room">Add a room <span class="badge pro">Pro</span></h2>
			<p>On a booking awaiting approval, confirmed or checked in, click <strong>Add a room</strong> in the <strong>Rooms</strong> panel. The same side panel opens, starting from the booking's next stay. Choose the rate and one room or several, then click <strong>Add room</strong>. New rooms are priced at today's price and checked for availability like a new booking. A room added to a booking awaiting approval also awaits approval.</p>
			<p>Without Pro, the button shows with a Pro badge. The feature is <strong>Add a room</strong> under <span class="path">Settings → Pro features</span>, on by default.</p>

			<h2 id="move-room">Move to another room <span class="badge pro">Pro</span></h2>
			<p>When a checked-in guest has to change rooms (the air conditioning failed, for example), choose <strong>Move to another room</strong> in the room's menu.</p>
			<ol class="steps">
				<li>Pick the <strong>New room</strong>. The list shows free rooms of the same type, from now to the end of the stay.</li>
				<li>Give a <strong>Reason</strong>. It is kept in the history.</li>
				<li>Optionally tick <strong>Put room … in maintenance, with this reason</strong> so the old room is not sold until it is repaired. If you may not change room states, ask a manager.</li>
				<li>Click <strong>Move the guest</strong>.</li>
			</ol>
			<p>The booking total and payments stay the same. The stay is split at the move: the old room shows <strong>Moved to room …</strong>, the new one <strong>From room …</strong>, and the price is shared between the two rooms by time.</p>
			<figure class="shot narrow" data-shot="bookings-move-room" data-how="#/bookings/ID — on a checked-in Suite room, ⋯ → Move to another room; the dialog with a reason typed and the notice that no other room of this type is free until the end of the stay (Pro active)">
				<img src="images/bookings-move-room.png" alt="The Move the guest dialog" loading="lazy">
				<figcaption>Moving a checked-in guest: the dialog lists the free rooms of the same type, here none.</figcaption>
			</figure>

			<h2 id="extend-stay">Extend stay <span class="badge pro">Pro</span></h2>
			<p>When a checked-in guest wants to stay on, choose <strong>Extend stay</strong> in the room's menu. The dialog lists the <strong>Next slot</strong> of each rate plan of the room type, starting at or just after the end of the stay: an Overnight after a Half Day, another 24 hours after 24 hours. Pick one and click <strong>Extend stay</strong>.</p>
			<ul>
				<li>The guest keeps the same room. The slot's price is added to the booking, so the total and the balance due grow, and the invoice is re-issued.</li>
				<li>A gap between the end of the stay and the slot (17:00 to 20:00, for example) is held for the guest and not charged.</li>
				<li>If someone else has booked the room in between, the extension is refused with that booking's reference. Move the guest to another room first.</li>
			</ul>
			<p>Each extension is listed on the room's card: <strong>Extended with</strong> the rate plan, its window, its price, and who added it. <strong>Move to another room</strong> and <strong>Extend stay</strong> are one switch, <strong>Move to another room and Extend stay</strong>, under <span class="path">Settings → Pro features</span>, on by default.</p>

			<h2 id="qr-scan">Scan a booking at arrival <span class="badge pro">Pro</span></h2>
			<p>With <strong>Booking QR codes</strong> on (a Pro feature, on by default), every booking has a QR code on the guest's e-mails, booking page, invoice and receipts. At arrival:</p>
			<ul>
				<li><strong>With the dashboard</strong>: click <strong>Scan</strong> in the top bar. Scan the code with the camera (<strong>Use the camera</strong>), with a handheld scanner, or type the booking reference, then click <strong>Open</strong>. The camera works only on a secure (https) address.</li>
				<li><strong>With a phone</strong>: scan the code with the phone's camera. Signed in as staff allowed to open bookings, the link opens the booking in the dashboard. Anyone else, including the guest, lands on the guest's booking page.</li>
			</ul>
			<p>Either way, you land on the booking's quick card: each room with <strong>Check in</strong> or <strong>Check out</strong>, the <strong>Balance due</strong> with <strong>Record payment</strong>, and <strong>Open booking</strong> for the full record.</p>
			<figure class="shot narrow" data-shot="bookings-scan-card" data-how="#/scan/ID — the scanned booking's quick card for a confirmed booking arriving today, with balance due (Pro, Booking QR codes on)">
				<img src="images/bookings-scan-card.png" alt="The scanned booking card" loading="lazy">
				<figcaption>The quick card after a scan: check in and take payment in one place.</figcaption>
			</figure>

			<h2 id="permissions">Who can do what</h2>
			<p>Each action has its own permission (approve, decline, cancel, check in, check out, no-show, undo check-in, edit, remove a room, set the actual time, record a payment). An action you are not allowed to use is hidden. See <a href="permissions.php">Permissions</a>; with Pro, an action can also ask for a personal PIN (<a href="access-roles.php">Access roles &amp; PINs</a>).</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="new-booking.php">Taking a booking</a></li>
				<li><a href="payments.php">Payments &amp; invoices</a></li>
				<li><a href="guests.php">Guests</a></li>
				<li><a href="concepts.php">Key concepts</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
