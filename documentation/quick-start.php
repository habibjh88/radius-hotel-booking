<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'A short checklist from a fresh install of Radius Hotel Booking to your first booking.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Quick start</h1>
			<p class="lead">From a fresh install to your first booking in seven steps. Each step links to the page with the details.</p>

			<p>The dashboard shows the same steps in its <strong>Get your hotel ready</strong> checklist, with a link to each screen. The example below sets up <strong>Radius Hotel</strong> with a Standard Room type, rooms 101 to 104, and prices in USD.</p>

			<h2 id="before-you-start">Before you start</h2>
			<ul>
				<li>The plugin is installed and active (<a href="installation.php">Installation</a>).</li>
				<li>Your WordPress time zone is set to your city under <span class="path">Settings → General</span> in WordPress. Every stay window uses it.</li>
			</ul>

			<h2 id="step-1-hotel-details">1. Add your hotel details</h2>
			<ol class="steps">
				<li>Open <span class="path">Settings → General</span> in the plugin.</li>
				<li>Fill in <strong>Hotel name</strong>, <strong>Address</strong>, <strong>Phone</strong> and <strong>Contact e-mail</strong>, and choose a <strong>Logo</strong>. They appear on e-mails, invoices and the booking pages.</li>
				<li>Under <strong>Currency</strong>, check the <strong>Currency code</strong> (USD by default), <strong>Symbol</strong> and separators.</li>
				<li>Click <strong>Save changes</strong>.</li>
			</ol>
			<p>Then open <strong>Booking rules</strong> and look at the defaults, in particular <strong>Same-day bookings</strong> (off: guests cannot book a stay that starts today on the website) and <strong>Cleaning time after a stay</strong> (0 minutes). See <a href="settings.php#booking-rules">Settings → Booking rules</a>.</p>

			<h2 id="step-2-rate-plans">2. Check your rate plans</h2>
			<p>A rate plan is a stay window you sell, such as a half day or a night. A fresh install already has <strong>Half Day</strong> (08:30–17:00), <strong>Overnight</strong> (20:00–08:00) and <strong>24 Hours Flexible</strong>.</p>
			<ol class="steps">
				<li>Open <span class="path">Hotel setup → Rate plans</span>.</li>
				<li>Change the times to match your hotel, or click <strong>Add rate plan</strong> to add another window.</li>
			</ol>
			<p>Details: <a href="rate-plans.php">Rate plans</a>. New to stay windows? Read <a href="concepts.php">Key concepts</a> first.</p>

			<h2 id="step-3-room-type">3. Add a room type</h2>
			<ol class="steps">
				<li>Open <span class="path">Hotel setup → Rooms &amp; floors</span> and click <strong>Add room type</strong>.</li>
				<li>Enter a <strong>Name</strong> (Standard Room), a short description, photos, <strong>Max adults</strong> and <strong>Max children</strong>.</li>
				<li>Leave <strong>Available for booking</strong> on, and click <strong>Add room type</strong>.</li>
			</ol>
			<figure class="shot" data-shot="quick-start-room-type-form" data-how="#/rooms/new — the Add room type form filled in for Standard Room, 2 adults, 1 child">
				<img src="images/quick-start-room-type-form.png" alt="The Add room type form" loading="lazy">
				<figcaption>A new room type with its name, photos and guest limits.</figcaption>
			</figure>

			<h2 id="step-4-rooms">4. Add the rooms</h2>
			<ol class="steps">
				<li>On the room type, open the <strong>Rooms</strong> tab.</li>
				<li>Click <strong>Add room</strong> for one room, or <strong>Bulk add</strong> to create a range such as 101–104 in one go.</li>
			</ol>
			<p>Each room belongs to one room type only. Details: <a href="rooms.php">Rooms &amp; floors</a>.</p>

			<h2 id="step-5-prices">5. Set the prices</h2>
			<ol class="steps">
				<li>On the room type, open the <strong>Rates</strong> tab.</li>
				<li>Switch on <strong>Sell</strong> for each rate plan this room type offers, and enter its <strong>Price</strong>, for example $40 for Half Day and $70 for Overnight.</li>
				<li>Click <strong>Save prices</strong>.</li>
			</ol>
			<figure class="shot" data-shot="quick-start-rates-tab" data-how="#/rooms/&lt;id&gt; — Rates tab of Standard Room with Half Day $40 and Overnight $70 switched on">
				<img src="images/quick-start-rates-tab.png" alt="The Rates tab of a room type" loading="lazy">
				<figcaption>Each rate plan the room type sells, with its price.</figcaption>
			</figure>
			<p>A room type is offered only when it has at least one room and one rate plan switched on.</p>

			<h2 id="step-6-payments">6. Set up payment methods</h2>
			<ol class="steps">
				<li>Open <span class="path">Settings → Payments</span>.</li>
				<li>Check the methods you accept. <strong>Cash at the desk</strong> and <strong>Card at the desk</strong> are on by default; <strong>Bank transfer</strong> is off.</li>
				<li>Write the <strong>Instructions for the guest</strong> for each method, and add account details for a bank transfer.</li>
				<li>Click <strong>Save changes</strong>.</li>
			</ol>
			<p>The plugin records payments; it does not take card payments online. Details: <a href="settings.php#payments">Settings → Payments</a> and <a href="payments.php">Payments &amp; invoices</a>.</p>

			<h2 id="step-7-booking-page">7. Put the booking form on your website</h2>
			<p>Activation created a <strong>Book a room</strong> page with the <code>[rtbp_booking]</code> shortcode, and chose it as your booking page under <span class="path">Settings → Public booking → Booking page</span>. Add it to your site menu, or use the shortcode, the <strong>Hotel booking</strong> block or the <strong>Hotel booking</strong> Elementor widget on any page.</p>
			<p>To show a search bar on your home page that sends guests to the booking page, add the <code>[rtbp_search]</code> shortcode or the <strong>Hotel search bar</strong> block. Details: <a href="website-booking.php">Online booking</a> and <a href="shortcodes.php">Shortcodes, blocks &amp; widgets</a>.</p>

			<h2 id="test-booking">Make a test booking</h2>
			<h3>As a guest</h3>
			<ol class="steps">
				<li>Open the <strong>Book a room</strong> page in a private browser window.</li>
				<li>Choose tomorrow's date (same-day bookings are off by default) and the number of guests.</li>
				<li>Pick a rate and a room. The room is held for you while you book; a countdown shows how long.</li>
				<li>Fill in your details and confirm. The confirmation page shows the payment instructions.</li>
			</ol>
			<figure class="shot" data-shot="quick-start-guest-booking" data-how="front end: the Book a room page with tomorrow's date, Standard Room listed with Half Day and Overnight prices">
				<img src="images/quick-start-guest-booking.png" alt="The booking form on the website" loading="lazy">
				<figcaption>The booking form, as guests see it.</figcaption>
			</figure>
			<h3>At the front desk</h3>
			<ol class="steps">
				<li>Open <span class="path">Front desk → New booking</span>.</li>
				<li>Choose the dates and guests, pick a rate and a room, find or add the guest, and confirm.</li>
			</ol>
			<p>The booking appears under <strong>Bookings</strong> and on the dashboard. Details: <a href="new-booking.php">Taking a booking</a> and <a href="bookings.php">Managing bookings</a>.</p>
			<div class="callout tip"><strong>Tip</strong> Cancel your test bookings once you have checked them, so their rooms are free again.</div>

			<h2 id="next-steps">Next steps</h2>
			<ul>
				<li><a href="emails.php">E-mails</a>: check the sender address and which e-mails go out.</li>
				<li><a href="permissions.php">Permissions</a>: add your staff and choose what each role may do.</li>
				<li><a href="languages.php">Languages &amp; translation</a>: translate the plugin and your room names.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
