<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Define the stay windows you sell, such as Half Day or Overnight, and give each room type a price for each window.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Rate plans</h1>
			<p class="lead">A rate plan is a stay window you sell, such as Half Day 08:30–17:00 or Overnight 20:00–08:00. You define each window once, then give every room type its own price for it.</p>

			<div class="callout pro"><strong>Pro</strong> adds seasonal, occupancy, early-bird and last-minute prices on top of these. See <a href="pricing-rules.php">Pricing rules</a>.</div>

			<h2 id="what-is-a-rate-plan">What a rate plan is</h2>
			<p>Rate plans live in one shared library. A rate plan does not own rooms and has no price of its own: it only says <em>when</em> a stay starts and ends. Each room type then switches on the plans it sells and sets a price for each (see <a href="#price-per-room-type">Price per room type</a>). The same Overnight can cost $60 in a Standard Room and $90 in a Suite.</p>
			<p>A new install starts with three plans you can edit or delete:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Plan</th><th>Stay window</th><th>Sold for several nights</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Half Day</strong></td><td>Fixed times, 08:30 to 17:00 (8 h 30)</td><td>No</td></tr>
						<tr><td><strong>Overnight</strong></td><td>Fixed times, 20:00 to 08:00 the next day (12 h)</td><td>Yes</td></tr>
						<tr><td><strong>24 Hours Flexible</strong></td><td>Flexible check-in at any time of day, 24 hours from check-in</td><td>Yes</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="library">The rate plan library</h2>
			<p>Open <strong>Rate plans</strong> in the sidebar. Each plan shows its window in words, its features and badges: <strong>Flexible</strong>, <strong>Several days or nights</strong> or <strong>Inactive</strong>. It also says how many room types sell it and how many upcoming bookings use it.</p>

			<figure class="shot" data-shot="rate-plans-library" data-how="#/rate-plans — the library with Half Day, Overnight and 24 Hours Flexible, each with its window line, features and &quot;Sold by 2 room types&quot;">
				<img src="images/rate-plans-library.png" alt="The rate plan library" loading="lazy">
				<figcaption>The rate plan library: each stay window once, priced later per room type.</figcaption>
			</figure>

			<h2 id="add-rate-plan">Add or edit a rate plan</h2>
			<p>Click <strong>Add rate plan</strong>, or click a plan to edit it. The editor opens at the side.</p>
			<ol class="steps">
				<li>Give it a <strong>Name</strong>, for example Half Day.</li>
				<li>Under <strong>Stay window</strong>, choose <strong>Fixed times</strong> or <strong>Flexible check-in</strong>, then fill in the times (see below). A line under the fields describes the window as you go, for example "Check-in 20:00, check-out 08:00 the next day (12 h)".</li>
				<li>Turn <strong>Sold for several days or nights</strong> on or off.</li>
				<li>Optionally add <strong>Features</strong>, a <strong>Policy</strong> and <strong>Check-in &amp; check-out</strong> rules for guests.</li>
				<li>Leave <strong>Active</strong> on, and click <strong>Add rate plan</strong> (or <strong>Save</strong>).</li>
			</ol>

			<figure class="shot narrow" data-shot="rate-plans-editor" data-how="#/rate-plans — the editor of Overnight open: Fixed times, Check-in 20:00, Check-out 08:00, the preview line &quot;Check-in 20:00, check-out 08:00 the next day (12 h)&quot;, Sold for several days or nights on, feature &quot;12 hours stay&quot;">
				<img src="images/rate-plans-editor.png" alt="The rate plan editor" loading="lazy">
				<figcaption>Editing Overnight: a fixed window that crosses midnight.</figcaption>
			</figure>

			<h3 id="fixed-times">Fixed times</h3>
			<p>Choose <strong>Check-in</strong> and <strong>Check-out</strong> in half-hour steps. The window is the same every day.</p>
			<ul>
				<li><strong>Same day</strong>: a check-out later than the check-in, such as 08:30 to 17:00.</li>
				<li><strong>Crossing midnight</strong>: a check-out earlier than the check-in ends the next day. 20:00 to 08:00 is a 12-hour overnight stay. Nothing else needs setting.</li>
				<li><strong>24 hours</strong>: the same time for check-in and check-out, such as 12:00 to 12:00, is a full 24-hour stay.</li>
			</ul>

			<h3 id="flexible-check-in">Flexible check-in</h3>
			<p>For a stay counted from the moment the guest arrives, such as 24 hours from check-in:</p>
			<ul>
				<li><strong>Stay length (hours)</strong>: in half hours, for example 24 or 8.5. From 30 minutes up to 7 days.</li>
				<li><strong>Earliest check-in</strong> and <strong>Latest check-in</strong>: the arrival times allowed, in half-hour steps.</li>
			</ul>
			<p>The guest, or the desk, then chooses an arrival time within that range, and the stay ends the chosen number of hours later.</p>

			<h3 id="several-nights">Sold for several days or nights</h3>
			<p>Turn it <strong>on</strong> for Overnight or 24-hour plans a guest can book several times in a row: a three-night stay is three Overnight windows back to back, each priced for its own date. Turn it <strong>off</strong> for part-day plans such as Half Day, which are always one window.</p>
			<p>With <a href="website-booking.php#stay-popup">Ask the arrival date only</a> on, a plan sold for several days or nights asks guests for its check-out date when they select it. Turn the option off for a plan that is always one night (such as a single Overnight) and Select books it straight away.</p>

			<h3 id="guest-information">Features, policy and check-in rules</h3>
			<ul>
				<li><strong>Features</strong>: short tags shown to guests, such as Non-refundable or Flexible check-in. Up to 10, each up to 60 characters.</li>
				<li><strong>Policy</strong>: rules guests see in the rate's <strong>Rate details</strong> pop-up. Start a line with <code>*</code> or <code>-</code> for a bullet point.</li>
				<li><strong>Check-in &amp; check-out</strong>: one rule per line, also shown in <strong>Rate details</strong>. Leave it empty to show rules worked out from the plan's times; they appear greyed out as a suggestion.</li>
			</ul>

			<h3 id="deactivate-delete">Deactivate or delete</h3>
			<p>Turning <strong>Active</strong> off stops new bookings of the plan. Existing bookings keep it.</p>
			<p>A rate plan in use cannot be deleted: a room type sells it, or upcoming bookings use it. Deactivate it instead. A plan that is not in use can be deleted with <strong>Delete</strong>; it disappears from the library, and past bookings keep its name and window.</p>
			<div class="callout warn"><strong>Important</strong> Editing a plan's times changes the window for new bookings only. Bookings already made keep the exact hours they were booked for.</div>

			<h2 id="price-per-room-type">Price per room type</h2>
			<p>Prices are set on each room type. Open <strong>Rooms &amp; floors</strong>, click a room type and choose the <strong>Rates</strong> tab. Every plan in the library is listed:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Column</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Sell</strong></td><td>Switch the plan on for this room type. Only plans switched on can be booked.</td></tr>
						<tr><td><strong>Price</strong></td><td>The price of one window (one night for multi-night plans). Required when the plan is on.</td></tr>
						<tr><td><strong>Sale price</strong></td><td>Optional. Must be lower than the price. When set, it replaces the price and guests see the regular price struck through.</td></tr>
						<tr><td><strong>Min</strong> and <strong>Max</strong></td><td>The fewest and most nights or days one booking can take (minimum 1 to 365; maximum empty for no limit). Part-day plans show <strong>One stay</strong> instead.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Drag rows, or use the arrows, to change the order: guests see the rates in this order. A plan that is switched off in the library is marked <strong>Plan inactive</strong>. Click <strong>Save prices</strong> when done, or <strong>Discard</strong>.</p>

			<figure class="shot" data-shot="rate-plans-rates-tab" data-how="#/rooms/1 — the Rates tab of Standard Room: Half Day on at $40, Overnight on at $60 with sale price $55, Min 1 and Max 14, 24 Hours Flexible off; the Price simulator below">
				<img src="images/rate-plans-rates-tab.png" alt="The Rates tab of a room type" loading="lazy">
				<figcaption>The Rates tab: which plans this room type sells, and at what price.</figcaption>
			</figure>

			<p>Prices use your currency's decimals (<span class="path">Settings → General</span>). A room type that sells no plan cannot be booked.</p>

			<h3 id="price-simulator">Price simulator</h3>
			<p>Under the grid, the <strong>Price simulator</strong> shows what a stay costs and why. Choose a <strong>Rate plan</strong>, an <strong>Arrival</strong> date, the <strong>Nights or days</strong> (multi-night plans), a <strong>Check-in</strong> time (flexible plans) and the <strong>Booked on</strong> date, then click <strong>Show the price</strong>. The result lists every step: the base price, a sale price, a price set for that date and, with Pro, each pricing rule that applied. It uses the saved prices, so save your changes first.</p>

			<h2 id="how-guests-pick">How a guest picks a rate</h2>
			<p>On the website and at the desk, the guest gives an arrival date, a departure date and the number of guests. For each room type, the booking form then lists the plans that fit those dates, with their window, price and features:</p>
			<ul>
				<li><strong>Arrival and departure on the same day</strong>: same-day plans such as Half Day.</li>
				<li><strong>Departure the next day</strong>: windows that cross midnight or last 24 hours, such as Overnight, for one night.</li>
				<li><strong>Several nights</strong>: plans sold for several days or nights, for that many nights, within the rate's minimum and maximum.</li>
			</ul>
			<p>Plans that would fit other dates are listed under <strong>Other stay options</strong>, with a button to switch to those dates. When a flexible plan is offered, a <strong>Check-in time</strong> field appears, limited to the plan's earliest and latest check-in.</p>
			<p>The guest clicks <strong>Select</strong> on a rate, then picks or is given a room. <strong>Rate details</strong> shows the plan's policy and check-in rules. See <a href="website-booking.php">Online booking</a> and <a href="new-booking.php">Taking a booking</a>.</p>

			<h2 id="price-is-frozen">Prices on existing bookings</h2>
			<p>A booking keeps the price it was made at. Changing a price, a sale price or a rule later never changes existing bookings, only new ones. The price and its steps are saved on the booking, so staff can always see why it cost what it did.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="rooms.php">Rooms &amp; floors</a>: the room types that sell these plans.</li>
				<li><a href="pricing-rules.php">Pricing rules</a> <span class="badge pro">Pro</span>: seasons, occupancy and booking-window prices.</li>
				<li><a href="availability.php">Availability &amp; blocked dates</a>: when a window can be sold, and cleaning time.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
