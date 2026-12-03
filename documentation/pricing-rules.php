<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Raise or lower prices automatically for seasons, busy nights, early bookings and last-minute bookings, and see the order in which they apply.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Pricing rules <span class="badge pro">Pro</span></h1>
			<p class="lead">Change prices automatically on top of each room type's rates: higher prices for a busy season, a surcharge when the hotel fills up, a discount for guests who book early or at the last minute.</p>

			<p>Open <strong>Pricing rules</strong> in the sidebar. The screen needs Pro with <strong>Advanced pricing rules</strong> switched on under <span class="path">Settings → Pro features</span>, and the permission to manage pricing. Its four tabs are in the order the rules apply: <strong>Seasonal</strong>, <strong>Occupancy</strong>, <strong>Booking window</strong> and <strong>Templates</strong>.</p>

			<div class="callout">Pricing rules start from the price set on each room type's <strong>Rates</strong> tab. Set those first: see <a href="rate-plans.php#price-per-room-type">Rate plans</a>.</div>

			<h2 id="order">The order prices are worked out in</h2>
			<p>Every stay is priced the same way at the desk and on the website. Each night (or each window, for part-day plans) goes through these steps, one after the other. Each step starts from the result of the one before.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>#</th><th>Step</th><th>What happens</th></tr>
					</thead>
					<tbody>
						<tr><td>1</td><td><strong>Base price</strong></td><td>The room type's price for the rate plan.</td></tr>
						<tr><td>2</td><td><strong>Sale price</strong></td><td>When set and lower, it replaces the base price.</td></tr>
						<tr><td>3</td><td><strong>Price for this date</strong></td><td>A price set for that date in the availability calendar replaces steps 1 and 2.</td></tr>
						<tr><td>4</td><td><strong>Seasonal</strong></td><td>At most one seasonal rule for the date.</td></tr>
						<tr><td>5</td><td><strong>Occupancy</strong></td><td>At most one occupancy rule, from how full the room type is that night.</td></tr>
						<tr><td>6</td><td><strong>Booking window</strong></td><td>At most one early-bird or last-minute discount.</td></tr>
						<tr><td>7</td><td><strong>Rounded</strong></td><td>Never below zero, rounded to your currency.</td></tr>
					</tbody>
				</table>
			</div>
			<p>A multi-night stay adds up the price of each night, so a season that starts in the middle of a stay applies only to its own nights.</p>
			<p><strong>Example.</strong> A Standard Room sells Overnight at $100 with a sale price of $90. A seasonal rule adds 20 % from 20 to 31 December, and an early-bird rule takes off 10 % for bookings made 30 days or more ahead. A night on 24 December booked on 1 November costs $90 → $108 → $97.20.</p>

			<figure class="shot narrow" data-shot="pricing-rules-breakdown" data-how="#/rooms/ID — Rates tab, Price simulator: Overnight, arrival 24 December, 1 night, booked on 1 November; the result shows the base price, the sale price $55, Festive season +20 %, Early bird −10 % and the total $59.40">
				<img src="images/pricing-rules-breakdown.png" alt="A price breakdown in the price simulator" loading="lazy">
				<figcaption>The price simulator shows each step that applied, with the rule's name.</figcaption>
			</figure>

			<p>To check a price, use the <strong>Price simulator</strong> on a room type's <strong>Rates</strong> tab (see <a href="rate-plans.php#price-simulator">Rate plans</a>). Bookings show the same breakdown.</p>
			<div class="callout warn"><strong>Important</strong> Rules change prices for new bookings only. A booking keeps the price it was made at, and deleting or editing a rule does not reprice it.</div>

			<h2 id="templates">Templates</h2>
			<p>A template is an adjustment you reuse in seasonal rules, such as "Festive season +20 %". Changing a template changes every rule that uses it, for new bookings.</p>
			<ol class="steps">
				<li>On the <strong>Templates</strong> tab, click <strong>Add template</strong>.</li>
				<li>Give it a <strong>Name</strong>.</li>
				<li>Choose the <strong>Adjustment</strong>: <strong>Increase</strong>, <strong>Decrease</strong> or <strong>Set a price</strong>.</li>
				<li>For Increase or Decrease, choose the <strong>Amount type</strong>: <strong>Percentage</strong> or <strong>Fixed amount</strong>. Set a price is always an amount.</li>
				<li>Enter the <strong>Amount</strong> (or <strong>Price</strong>). The editor shows an example, such as "Example: $100 becomes $120".</li>
				<li>Click <strong>Save</strong>.</li>
			</ol>
			<p>A decrease never takes a price below zero, and a percentage decrease is at most 100 %. Each template shows how many seasonal rules use it. A template used by rules cannot be deleted.</p>

			<h2 id="seasonal">Seasonal rules</h2>
			<p>A seasonal rule applies a template to a date range: higher prices for the festive season, lower ones in the quiet months, or a fixed price for a public holiday.</p>
			<ol class="steps">
				<li>On the <strong>Seasonal</strong> tab, click <strong>Add seasonal rule</strong>. (Create a template first, on the <strong>Templates</strong> tab.)</li>
				<li>Choose the <strong>Template</strong>. The <strong>Name</strong> takes the template's name; change it if you like.</li>
				<li>Set <strong>From</strong> and <strong>To</strong>. Both dates are included.</li>
				<li>Under <strong>Room types</strong> and <strong>Rate plans</strong>, tick the ones it covers. None ticked means all.</li>
				<li>Set the <strong>Priority</strong> (default 10, from −1000 to 1000). Higher wins when rules overlap on a date.</li>
				<li>Leave <strong>Active</strong> on, and click <strong>Save</strong>.</li>
			</ol>
			<p>The tab shows a year timeline with a bar for each rule; use the arrows to move between years. Below it, each rule shows its template, dates, priority and what it covers.</p>

			<figure class="shot" data-shot="pricing-rules-seasonal" data-how="#/pricing?tab=seasonal — the year timeline with three rules (Festive season 20–31 Dec, Summer 1 Jul–31 Aug, Low season 10 Jan–28 Feb) and the list below">
				<img src="images/pricing-rules-seasonal.png" alt="Seasonal rules on a year timeline" loading="lazy">
				<figcaption>Seasonal rules on the year timeline.</figcaption>
			</figure>

			<h3 id="overlapping-seasons">When seasons overlap</h3>
			<p>Only one seasonal rule applies to a date. When several cover it, the winner is chosen in this order:</p>
			<ol>
				<li>The highest <strong>Priority</strong>.</li>
				<li>Then the most specific: a rule limited to room types beats one for all room types, and a rule limited to rate plans beats one for all plans.</li>
				<li>Then the newest rule.</li>
			</ol>
			<div class="callout tip"><strong>Tip</strong> Give short events (a holiday weekend) a higher priority than the long season around them, so the event wins on its own dates.</div>

			<h2 id="occupancy">Occupancy pricing</h2>
			<p>An occupancy rule raises or lowers the price once a room type is filling up. Occupancy is the share of the room type's sellable rooms that are taken on that day: booked, held while a booking is made, or blocked. Rooms in maintenance or out of service are not counted as sellable.</p>
			<ol class="steps">
				<li>On the <strong>Occupancy</strong> tab, click <strong>Add rule</strong>.</li>
				<li>Set <strong>When the room type is at least (% full)</strong>, from 1 to 100.</li>
				<li>Choose the <strong>Adjustment</strong> (<strong>Increase</strong> or <strong>Decrease</strong>), the <strong>Amount type</strong> and the <strong>Amount</strong>.</li>
				<li>Optionally limit it to <strong>Room types</strong> and <strong>Rate plans</strong>, and give it a <strong>Name</strong>. Left empty, it is named automatically, for example "Occupancy 80 %+".</li>
				<li>Click <strong>Save</strong>.</li>
			</ol>
			<p>One occupancy rule applies per night: the most specific rule first, then the highest occupancy reached. For example, with +10 % from 60 % full and +15 % from 80 % full, a night at 85 % gets +15 %. Nothing applies to a night with no bookings.</p>

			<h2 id="booking-window">Early-bird and last-minute discounts</h2>
			<p>A booking-window rule gives a discount depending on how far ahead the guest books. Days are counted from the booking date to the arrival date.</p>
			<ol class="steps">
				<li>On the <strong>Booking window</strong> tab, click <strong>Add discount</strong>.</li>
				<li>Choose the <strong>Kind of discount</strong>:
					<ul>
						<li><strong>Early bird</strong>: <strong>Booked at least (days before arrival)</strong>, from 1 to 730.</li>
						<li><strong>Last minute</strong>: <strong>Booked at most (days before arrival)</strong>, from 0 to 730. 0 means a booking for today.</li>
					</ul>
				</li>
				<li>Choose the <strong>Amount type</strong> and the <strong>Discount</strong>. These rules always lower the price.</li>
				<li>Optionally limit it to <strong>Room types</strong> and <strong>Rate plans</strong>, name it, and click <strong>Save</strong>.</li>
			</ol>
			<p>Only one booking-window discount applies to a stay, and it applies to every night of it:</p>
			<ul>
				<li>The most specific rule first (limited to room types, then to rate plans).</li>
				<li>Then early bird over last minute, when both match.</li>
				<li>Then, among early birds, the highest number of days reached; among last-minute rules, the lowest.</li>
			</ul>

			<figure class="shot" data-shot="pricing-rules-booking-window" data-how="#/pricing?tab=window — two rules listed: &quot;Early bird · booked 30 days or more before arrival&quot; −10 % and &quot;Last minute · booked 3 days or less before arrival&quot; −5 %; the Add discount editor open with Early bird selected">
				<img src="images/pricing-rules-booking-window.png" alt="Booking-window discounts" loading="lazy">
				<figcaption>An early-bird and a last-minute discount.</figcaption>
			</figure>

			<h2 id="switching-off">Switching rules off</h2>
			<ul>
				<li>Turn a single rule's <strong>Active</strong> switch off to pause it. Inactive rules show <strong>Off</strong> in the list.</li>
				<li>Deleting a rule sets prices back to what they would be without it, for new bookings.</li>
				<li>Turning off <strong>Advanced pricing rules</strong> under <span class="path">Settings → Pro features</span> stops every rule. Prices go back to the base, sale and date prices; your rules are kept for when you switch it on again.</li>
			</ul>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="rate-plans.php">Rate plans</a>: base and sale prices per room type, and the price simulator.</li>
				<li><a href="availability.php#availability-calendar">Availability calendar</a> <span class="badge pro">Pro</span>: a price for one date.</li>
				<li><a href="pro-features.php">Pro features switches</a>.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
