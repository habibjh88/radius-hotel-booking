<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Put the booking form on your website and follow what a guest sees, from searching dates to the booking page with payment instructions.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Online booking</h1>
			<p class="lead">Let guests book rooms on your website. This page shows how to place the booking form, what a guest sees at each step, and the settings that shape it.</p>

			<div class="callout pro"><strong>Pro</strong> adds a booking QR code on the guest's booking page and e-mails, and the automatic release of unpaid bookings after their payment deadline. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="how-it-works">How it works</h2>
			<p>Online booking uses the same availability and prices as the front desk. A room a guest selects is held for them while they fill in the form, so nobody else can take it. When they confirm, the booking is made and the guest lands on their own booking page, with the payment instructions and the invoice.</p>
			<p>Three pieces make up the guest's side of your site:</p>
			<ul>
				<li><strong>The booking page.</strong> A page with the <strong>Hotel booking</strong> form. Guests choose dates, a stay and a room, then book. This is the one page you must have.</li>
				<li><strong>The search bar</strong> (optional). <strong>Check-in</strong>, <strong>Check-out</strong> and guests in one bar, for your home page. <strong>Find a room</strong> sends the guest to the booking page with their dates filled in.</li>
				<li><strong>Room type pages and cards</strong> (optional). Each room type has its own page with photos and prices, and the <strong>Hotel room types</strong> cards list them all.</li>
			</ul>
			<p>Rooms are not shop products. Nothing from the hotel appears in a WooCommerce shop, its search or its feeds.</p>

			<h2 id="booking-page">Set up the booking page</h2>
			<p>When the plugin is activated, it creates a page called <strong>Book a room</strong> with the booking form on it, and selects it as your booking page. Check it before you go live:</p>
			<ol class="steps">
				<li>Open <span class="path">Settings → Public booking</span>.</li>
				<li>Under <strong>Search and results</strong>, look at <strong>Booking page</strong>. It should show <strong>Book a room</strong> (or the page you chose). Click <strong>View page</strong> to open it.</li>
				<li>If it says <strong>Not chosen yet</strong>, click <strong>Create the booking page</strong>, or pick an existing page that holds the booking form.</li>
				<li>Click <strong>Save changes</strong>.</li>
			</ol>
			<p>The search bar and each room type page's <strong>Book this room</strong> button send guests to this page. Without a booking page, the search bar keeps guests on the page they are on, and room type pages hide <strong>Book this room</strong>.</p>

			<figure class="shot" data-shot="website-booking-settings-page" data-how="#/settings — Public booking tab, the Search and results section with Book a room chosen as Booking page">
				<img src="images/website-booking-settings-page.png" alt="The Public booking settings with the booking page chosen" loading="lazy">
				<figcaption>Settings → Public booking: the booking page and the search options.</figcaption>
			</figure>

			<h2 id="add-the-form">Add the form to a page</h2>
			<p>Each piece comes as a shortcode, a block and an Elementor widget. All three show exactly the same thing, so pick the one that suits your editor.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>What</th><th>Shortcode</th><th>Block</th><th>Elementor widget</th></tr>
					</thead>
					<tbody>
						<tr><td>Booking form</td><td><code>[rtbp_booking]</code></td><td>Hotel booking</td><td>Hotel booking</td></tr>
						<tr><td>Search bar</td><td><code>[rtbp_search]</code></td><td>Hotel search bar</td><td>Hotel search bar</td></tr>
						<tr><td>Room type cards</td><td><code>[rtbp_rooms]</code></td><td>Hotel room types</td><td>Hotel room types</td></tr>
					</tbody>
				</table>
			</div>
			<ul>
				<li><strong>Block editor:</strong> add a block and search for "Hotel". The blocks are in the <strong>Radius Hotel Booking</strong> category.</li>
				<li><strong>Elementor:</strong> the widgets are in the <strong>Radius Hotel Booking</strong> category of the widget panel.</li>
				<li><strong>Classic editor or any builder:</strong> paste the shortcode, or a Shortcode block or widget with the shortcode in it.</li>
			</ul>
			<p>The booking form has options: one page or steps, on the page or in a popup, the room card design and more. <a href="shortcodes.php">Shortcodes, blocks &amp; widgets</a> lists every option. Under <span class="path">Shortcodes</span> in the dashboard menu, you can build a shortcode with these options and copy it.</p>
			<div class="callout tip"><strong>Tip</strong> With <strong>Display</strong> set to <strong>In a popup, opened by a button</strong>, the form opens over the page from a <strong>Book now</strong> button. Any link to <code>#rtbp-booking</code> on the same page opens it too, so a menu item or a hero button can open the booking form.</div>

			<h2 id="guest-flow">What the guest sees, step by step</h2>
			<p>The form has two layouts. <strong>One page</strong> (the default) shows everything on a single page. <strong>Steps</strong> shows one step at a time, with a progress bar: <strong>Rates</strong>, <strong>Room</strong> (only when guests choose their room, or choose an arrival time), <strong>Your details</strong> and <strong>Review</strong>. On a phone, a bar at the bottom of the screen keeps the number of rooms, the total and the next button in reach.</p>

			<h3 id="step-dates">1. Dates and guests</h3>
			<p>The guest picks a <strong>Check-in</strong> and a <strong>Check-out</strong> date and the number of adults (and children, if you ask for them). A guest who came from the search bar finds these already filled in. The date picker only offers dates the guest may book:</p>
			<ul>
				<li><strong>Today</strong> only when same-day bookings are on and the cut-off time has not passed.</li>
				<li><strong>Yesterday</strong> in the early morning, while last night's stay can still be sold: with <strong>Overnight slots too, on the website</strong> on, a guest arriving at 03:00 picks yesterday to book the Overnight 20:00–08:00 that is still running. Yesterday disappears once those stays stop selling.</li>
				<li>No date further ahead than the booking window, if you set one.</li>
			</ul>
			<p>With <strong>Ask the arrival date only</strong> on (<span class="path">Settings → Website</span>), the form and the search bar show only the <strong>Check-in</strong> date, and the form opens on today. Every stay for that day is listed; a stay that can last more than one day asks its own dates when it is chosen (see below).</p>
			<p>Both rules are in <span class="path">Settings → Booking rules</span> under <strong>Online bookings</strong>, and the server checks them again when the guest books.</p>

			<h3 id="step-rates">2. Choose a room type and a stay</h3>
			<p>The guest sees the room types free for their dates, each with its photo, its guests and beds, and its rates: one per rate plan that fits the dates, such as Half Day, Overnight or 24 hours, with the price for the stay. The guest clicks <strong>Select</strong> on the rate they want.</p>
			<ul>
				<li><strong>Room details</strong> opens the room type's description and photos, in a popup or on its own page (your choice in the form's options).</li>
				<li>When the price breakdown is on, an info icon next to the price shows how it is made: the stay, any discount and the total.</li>
				<li>When rooms left are shown, the card says how many rooms are free, such as "Only 2 rooms left".</li>
				<li>Rooms that cannot be booked for these dates are either hidden or shown greyed out with the reason and an <strong>Unavailable</strong> button in place of Select, depending on <strong>Unavailable rooms in search results</strong> (<span class="path">Settings → Booking rules</span>). Shown as unavailable, a rate keeps its place in the list, in the order set on the room type's <strong>Rates</strong> tab.</li>
				<li>A rate plan with a flexible start, such as 24 hours from check-in, asks the guest for their arrival time.</li>
			</ul>
			<p id="stay-popup">With <strong>Ask the arrival date only</strong> on, <strong>Select</strong> on a stay that can last more than one day opens a <strong>Your stay</strong> window first:</p>
			<ul>
				<li>a flexible plan (such as 24 hours from check-in) asks the check-in date and time;</li>
				<li>a plan <a href="rate-plans.php#several-nights">sold for several days or nights</a> asks the check-out date;</li>
				<li>when guests do not choose their room, it also asks how many rooms.</li>
			</ul>
			<p><strong>Continue</strong> checks that exact stay. If it cannot be booked, the window says why and the guest can change the dates. Other plans (Half Day, a single Overnight) are booked for the chosen day straight from Select.</p>
			<figure class="shot narrow" data-shot="website-booking-stay-popup" data-how="Front end: the Book a room page with Settings → Website → Ask the arrival date only on and Guests choose their room off; an arrival date picked, then Select on a 24 hours plan: the Your stay window with Check-in date, Time 08:00, Check-out the next day and Rooms 1">
				<img src="images/website-booking-stay-popup.png" alt="The Your stay window: check-in date and time, check-out date and number of rooms" loading="lazy">
				<figcaption>A stay longer than a day asks its own check-in and check-out.</figcaption>
			</figure>

			<figure class="shot" data-shot="website-booking-rates" data-how="Front end: the Book a room page with dates filled in (2 adults, tomorrow to the day after), two room types (Standard Room, Deluxe Room) with their rates and prices in USD, Split room type design">
				<img src="images/website-booking-rates.png" alt="Room types and their rates on the booking form" loading="lazy">
				<figcaption>Room types free for the guest's dates, each with its rates and prices.</figcaption>
			</figure>

			<h3 id="step-room">3. The room and the number of rooms</h3>
			<p>What comes next depends on <strong>Guests choose their room</strong> (<span class="path">Settings → Public booking</span>, on by default):</p>
			<ul>
				<li><strong>On:</strong> the guest sees the free rooms of that type, such as 101 and 102, taps the ones they want and holds them.</li>
				<li><strong>Off:</strong> the guest only says how many rooms they need. The first free rooms, by room number, are given to them.</li>
			</ul>
			<p>One website booking can take up to 10 rooms by default. Change this under <span class="path">Settings → Booking rules → Rooms per booking → On the website</span>. It is also the most rooms one visitor can hold at once.</p>
			<p>To add another room type or rate to the same booking, the guest chooses another rate (one page) or clicks <strong>Add another room</strong> (steps).</p>

			<h3 id="hold">The hold countdown</h3>
			<p>As soon as the guest selects a room, it is held for them. A countdown such as "Rooms held for 14 min 32 s" shows how long the hold lasts. While it runs, no one else can book that room, on the website or at the desk.</p>
			<ul>
				<li>The hold lasts 15 minutes by default. Change it under <span class="path">Settings → Booking rules → Hold a selected room for</span> (5 to 120 minutes).</li>
				<li>While the guest keeps filling in the form, the hold is extended automatically, up to two times.</li>
				<li>If the guest leaves the page, the rooms are released at once. The form first asks <strong>Leave your booking?</strong>, because leaving starts the booking again from the beginning.</li>
				<li>If the hold runs out, the form says the rooms are no longer held. The guest removes them and chooses again.</li>
			</ul>
			<div class="callout">Holds stop two people from booking the same room in the same minute, and they stop a room from being held forever by a page left open. Read more in <a href="concepts.php">Key concepts</a>.</div>

			<h3 id="step-details">4. Guest details</h3>
			<p>Under <strong>Your details</strong>, the guest fills in their name, phone, e-mail, identity document (type and number) and any special requests. Which fields show, and which are required, is set under <span class="path">Settings → Public booking → Guest details</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Field</th><th>Default</th><th>Note</th></tr>
					</thead>
					<tbody>
						<tr><td>First name</td><td>Required</td><td>Always required.</td></tr>
						<tr><td>Last name</td><td>Required</td><td></td></tr>
						<tr><td>Phone</td><td>Required</td><td>Hiding it turns Express booking off.</td></tr>
						<tr><td>E-mail</td><td>Optional</td><td>Needed for the confirmation e-mail. The phone or the e-mail must be required.</td></tr>
						<tr><td>Identity document</td><td>Required</td><td>The type and the number. You choose the document types guests can pick.</td></tr>
						<tr><td>Special requests</td><td>Optional</td><td></td></tr>
					</tbody>
				</table>
			</div>
			<p>Each field can be <strong>Required</strong>, <strong>Optional</strong> or <strong>Hidden</strong>, and you can change its label and placeholder. Returning guests can sign in, or use <strong>Express booking</strong> with their phone number, to have their details filled in. See <a href="guest-accounts.php">Guest accounts</a>.</p>

			<figure class="shot narrow" data-shot="website-booking-details" data-how="Front end, phone width: Book a room page, the Your details step with the hold countdown, room 206 (Deluxe Room, Overnight) held, and the form filled in for Maria Lopez">
				<img src="images/website-booking-details.png" alt="The guest details step on a phone" loading="lazy">
				<figcaption>Your details, with the held room and its countdown.</figcaption>
			</figure>

			<h3 id="step-review">5. Review and confirm</h3>
			<p>The guest checks the rooms (number, type, rate, stay and price), their details and the total. Before confirming they may have to tick:</p>
			<ul>
				<li><strong>The privacy box</strong>, linking to your privacy policy page, when <strong>Ask guests to accept the privacy policy</strong> is on (the default). Set your privacy page under WordPress <span class="path">Settings → Privacy</span> so the box can link to it.</li>
				<li><strong>I have read and accept the house rules.</strong>, when house rules are shown and <strong>Guests must accept the house rules</strong> is on.</li>
			</ul>
			<p>The guest clicks <strong>Confirm my booking</strong>. If a price changed since they chose it, the form shows the new total and asks them to confirm again. If a room was taken in the meantime, it is marked so the guest can choose another.</p>
			<p>The guest does not pay on the website. They see "Payment instructions and your invoice are on the next page and in your e-mail."</p>

			<h2 id="booking-page-guest">The guest's booking page</h2>
			<p>After confirming, the guest lands on their own booking page. The same page is linked from their e-mails. Its address carries a private code, so only people with the link can open it. It is never cached and is hidden from search engines.</p>
			<p>The page shows:</p>
			<ul>
				<li>The booking reference, the guest's name and the booking's status, for example "We have received your booking. The hotel will confirm it shortly." or "Your booking is confirmed."</li>
				<li><strong>Your stay</strong>: each room with its rate plan and stay times.</li>
				<li><strong>Total</strong>, <strong>Paid</strong> and <strong>To pay</strong>, and the payments received with their receipt numbers.</li>
				<li>The payment deadline: "Please pay before …" with the time left. Once it has passed: "The payment was due … Please pay now or contact the hotel: your room may be released."</li>
				<li><strong>Payment</strong>: every payment method you offer, each with its instructions, and the reference the guest must quote with their payment.</li>
				<li><strong>Documents</strong>: links to the invoice and the receipts.</li>
			</ul>
			<p>If the hotel approves bookings by hand (<strong>Approve bookings manually</strong> in <span class="path">Settings → Booking rules</span>), new website bookings wait as pending and the page says so. The guest is e-mailed once the booking is approved or declined.</p>

			<figure class="shot narrow" data-shot="website-booking-guest-page" data-how="Front end, phone width: the guest booking page of an unpaid website booking (RT-2026-000230, Emma Wilson, room 201 Overnight, $110.00 to pay) with the deadline countdown and three payment methods (Cash, Card, Bank transfer) with instructions">
				<img src="images/website-booking-guest-page.png" alt="The guest's booking page with payment instructions" loading="lazy">
				<figcaption>The guest's booking page: status, stay, amount to pay, deadline and how to pay.</figcaption>
			</figure>

			<div class="callout tip"><strong>Tip</strong> Write clear instructions for each payment method under <span class="path">Settings → Payments</span>, such as the bank account and what to write as the transfer reference. They appear on this page and in the booking e-mail. See <a href="payments.php">Payments &amp; invoices</a>.</div>

			<h2 id="payment-deadline">Payment deadline</h2>
			<p>An unpaid booking must be paid by its deadline. Set it under <span class="path">Settings → Booking rules → Payment deadline</span>:</p>
			<ul>
				<li><strong>Due after booking</strong>: so many hours after the booking is made (24 by default; 0 means no deadline).</li>
				<li><strong>At the latest, before arrival</strong>: the deadline is never later than so many hours before the stay starts (2 by default).</li>
			</ul>
			<p>The guest sees the deadline counted down on their booking page and in the booking e-mail. Staff see unpaid bookings past their deadline and can send a reminder or release the room.</p>
			<h3 id="auto-release">Automatic release <span class="badge pro">Pro</span></h3>
			<p>With Pro's <strong>Automatic release of unpaid bookings</strong>, a booking that passes its deadline unpaid is released on its own, and the guest receives the "booking released" e-mail. See <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="room-type-pages">Room type pages and cards</h2>
			<p>Every active room type has its own page at <code>/rooms/&lt;room-type-slug&gt;/</code>. It shows the photo gallery, the description, guests, beds, size and amenities, and <strong>Stays and prices</strong>: each rate plan with its "from" price. <strong>Book this room</strong> opens the booking page showing only that room type; the guest can click <strong>See all rooms</strong> to see the others.</p>
			<p>The <strong>Hotel room types</strong> cards (<code>[rtbp_rooms]</code>) list your room types with photo, guests, beds and "from" price, with <strong>Details</strong> and <strong>Book now</strong> links. The width of the room type page's content is under <span class="path">Settings → Display → Room type page</span>.</p>

			<figure class="shot" data-shot="website-booking-room-type-page" data-how="Front end: /rooms/standard-room/ with the gallery, amenities and Stays and prices showing Half Day and Overnight with from prices">
				<img src="images/website-booking-room-type-page.png" alt="A room type page" loading="lazy">
				<figcaption>A room type page, with its stays and "from" prices.</figcaption>
			</figure>

			<h2 id="hotel-dashboard-page">The Hotel Dashboard page for staff</h2>
			<p>The plugin also creates a <strong>Hotel Dashboard</strong> page with the <code>[rtbp_dashboard]</code> shortcode. Staff open it to use the full dashboard from your website, without going into wp-admin.</p>
			<ul>
				<li>A visitor who is not signed in sees a sign-in form. After signing in, they come back to the page.</li>
				<li>A signed-in user without access to the dashboard sees a "no access" message.</li>
				<li>Staff see the same dashboard as in wp-admin, full screen, in their own profile language.</li>
			</ul>
			<p>The page uses its own full-screen layout, not your theme's. Other plugins' scripts and styles are left out, and the page is never served from a page cache.</p>

			<figure class="shot narrow" data-shot="website-booking-dashboard-login" data-how="Front end, signed out: the Hotel Dashboard page showing its sign-in card">
				<img src="images/website-booking-dashboard-login.png" alt="The Hotel Dashboard sign-in screen" loading="lazy">
				<figcaption>The Hotel Dashboard page asks staff to sign in.</figcaption>
			</figure>

			<h2 id="settings">Settings that shape online booking</h2>
			<h3 id="settings-public-booking">Settings → Public booking</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Booking page</strong></td><td>Book a room</td><td>The page with the booking form. The search bar and room type pages send guests there.</td></tr>
						<tr><td><strong>Adults preselected</strong></td><td>2</td><td>The number of adults the search starts with.</td></tr>
						<tr><td><strong>Ask the arrival date only</strong></td><td>Off</td><td>The search shows only the arrival date. A stay that can last more than one day asks its check-in and check-out when chosen.</td></tr>
						<tr><td><strong>Ask how many rooms</strong></td><td>Off</td><td>Adds a rooms field to the search bar, for groups.</td></tr>
						<tr><td><strong>Ask for children</strong></td><td>On</td><td>Adds a children field to the search bars. Off: guests book for adults only.</td></tr>
						<tr><td><strong>Guests choose their room</strong></td><td>On</td><td>Guests pick the room number. Off: the first free room is given to them.</td></tr>
						<tr><td><strong>Ask guests to accept the privacy policy</strong></td><td>On</td><td>A checkbox before booking, linking to your privacy policy page.</td></tr>
						<tr><td><strong>Show house rules</strong></td><td>Off</td><td>Shows your rules (pets, outside food, age…) before the guest confirms, and in the booking e-mail. You can set the heading and each rule.</td></tr>
						<tr><td><strong>Guests must accept the house rules</strong></td><td>On</td><td>Shown with house rules: a checkbox that must be ticked to book.</td></tr>
						<tr><td><strong>Guest details</strong></td><td>See above</td><td>Which fields the form asks for, their labels and placeholders, and the identity document types.</td></tr>
					</tbody>
				</table>
			</div>
			<h3 id="settings-booking-rules">Settings → Booking rules</h3>
			<ul>
				<li><strong>Booking window</strong>: how many days ahead guests can book online (0 = no limit).</li>
				<li><strong>Same-day bookings</strong> and <strong>Cut-off time</strong>: whether guests can book for today online, and until what time (off by default; cut-off 14:00).</li>
				<li><strong>Approve bookings manually</strong>: new bookings wait for staff approval (off by default).</li>
				<li><strong>Unavailable rooms in search results</strong>: <strong>Hide them</strong> or <strong>Show as unavailable</strong> (the default).</li>
				<li><strong>Hold a selected room for</strong>: the hold time (15 minutes).</li>
				<li><strong>Slots that have already started</strong> → <strong>Sell them on the website</strong>: lets guests book a same-day slot that has already begun, until <strong>Stop selling before the slot ends</strong>.</li>
				<li><strong>Rooms per booking</strong> → <strong>On the website</strong> (10) and <strong>Payment deadline</strong>, described above.</li>
			</ul>
			<p>See <a href="settings.php">Settings</a> for every option, and <span class="path">Settings → Display → Brand colour</span> for the colour of buttons and highlights on the booking pages.</p>

			<h2 id="protection">Protection against misuse</h2>
			<p>The booking form needs no CAPTCHA. Instead:</p>
			<ul>
				<li>Each visitor can only search, hold and book a limited number of times per minute.</li>
				<li>One visitor or network can hold only as many rooms as one website booking may take, and a hold cannot be extended forever.</li>
				<li>A hidden field catches spam bots.</li>
				<li>Details typed for a guest already on file are only used when the name and identity document (or the name and phone) agree. Otherwise the guest is asked to contact the hotel, so nobody can book in someone else's name.</li>
				<li>A banned guest's booking is refused with a general message.</li>
			</ul>
			<div class="callout warn"><strong>Important</strong> The limits go by the visitor's address as the server sees it. If your site is behind a proxy or CDN, every visitor may seem to come from the proxy's address, and the limits then apply to all visitors together. Ask your host to pass the real visitor address to the web server.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="shortcodes.php">Shortcodes, blocks &amp; widgets</a>: every option of the booking form.</li>
				<li><a href="guest-accounts.php">Guest accounts</a>: signing in and Express booking.</li>
				<li><a href="emails.php">E-mails</a>: what the guest receives.</li>
				<li><a href="payments.php">Payments &amp; invoices</a>: methods, instructions, deadlines.</li>
				<li><a href="rate-plans.php">Rate plans</a>: the stays guests choose from.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
