<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Answers to common questions about Radius Hotel Booking: double bookings, held rooms, e-mails, the booking form, times, translation, permissions and your data.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>FAQ &amp; troubleshooting</h1>
			<p class="lead">Short answers to the questions hotels ask most, and what to check when something does not work as expected.</p>

			<h2 id="bookings-and-rooms">Bookings and rooms</h2>

			<h3>Can a room be booked twice on the same day?</h3>
			<p>Yes, as long as the stays do not overlap. A room booked for a Half Day until 17:00 can be booked again from 20:00 for an Overnight. A stay that starts at the exact minute the previous one ends is fine. Any <a href="concepts.php#cleaning-time">cleaning time</a> you set is added after each stay.</p>

			<h3>How does the plugin prevent double bookings?</h3>
			<p>Three ways. Picking a room puts a <a href="concepts.php#holds">hold</a> on it, so nobody else can take it while the booking is filled in. When the booking is confirmed, the plugin locks the room in the database and checks it once more before saving. If two people confirm the last free room at the same instant, exactly one booking goes through; the other person is told the room was just taken and can choose another. The desk and the website use the same rules.</p>

			<h3>Why does a room show as Held or unavailable when nobody has booked it?</h3>
			<p>Someone is in the middle of booking it, on the website or at the desk, and the room is held for them. A hold lasts 15 minutes by default (<span class="path">Settings → Booking rules → Hold a selected room for</span>). When it runs out, the room is free again at once. Other reasons a room is not offered:</p>
			<ul>
				<li>it is in the cleaning time after the previous stay;</li>
				<li>it is set to <strong>Maintenance</strong> or <strong>Out of service</strong>;</li>
				<li>a booking awaiting approval is on it (unapproved bookings keep their room);</li>
				<li>the date or room is blocked <span class="badge pro">Pro</span>.</li>
			</ul>

			<h3>What is the cleaning time (buffer)?</h3>
			<p>Minutes after each stay during which the room cannot be sold, so housekeeping can prepare it. Set it for the hotel in <span class="path">Settings → Booking rules → Cleaning time after a stay</span> (default 0), or per room type in its <strong>Buffer between stays</strong> field. See <a href="concepts.php#cleaning-time">Key concepts</a>.</p>

			<h3>Guests cannot book a stay for today on the website</h3>
			<p><strong>Same-day bookings</strong> is off by default. Switch it on in <span class="path">Settings → Booking rules → Online bookings</span> and set the <strong>Cut-off time</strong>. Staff at the desk can always book today. To keep selling a slot after it has started, see <strong>Slots that have already started</strong> on the same tab.</p>

			<h3>An unpaid booking passed its deadline but the room is still booked</h3>
			<p>That is expected. The booking shows as <strong>Overdue</strong> and staff decide what to do: record the payment, contact the guest or cancel. With Pro, <strong>Automatic release of unpaid bookings</strong> can free the room automatically; it is off until you switch it on (<a href="pro-features.php">Pro features switches</a>).</p>

			<h2 id="website">Your website</h2>

			<h3>The booking form does not show on my page</h3>
			<ul>
				<li>Check that the page contains the <code>[rtbp_booking]</code> shortcode, the <strong>Hotel booking</strong> block or the <strong>Hotel booking</strong> Elementor widget. A fresh install creates a <strong>Book a room</strong> page with it.</li>
				<li>The search bar (<code>[rtbp_search]</code>) only sends guests to the page chosen under <span class="path">Settings → Public booking → Booking page</span>. If none is chosen, click <strong>Create the booking page</strong> there.</li>
			</ul>

			<h3>The booking form shows no rooms, or not the room type I expect</h3>
			<ul>
				<li>The room type needs <strong>Available for booking</strong> on, at least one room set to Available, and at least one rate plan switched on with a price on its <strong>Rates</strong> tab. The <strong>Rooms &amp; floors</strong> screen marks a type that is not ready as <strong>No rooms to sell</strong> or <strong>Hidden from sale</strong>.</li>
				<li>The guests asked for may exceed the room type's <strong>Max adults</strong> or <strong>Max children</strong>.</li>
				<li>The dates may be further ahead than the <strong>Booking window</strong>, or today while same-day bookings are off.</li>
				<li>A rate plan that does not fit the dates searched (a Half Day over three nights, for example) is listed apart, not as available.</li>
			</ul>

			<h3>Do I need WooCommerce?</h3>
			<p>No. The plugin has its own tables, checkout, payments and invoices. It does not use or change WooCommerce, and keeps working if WooCommerce is installed on the same site.</p>

			<h3>Can guests pay by card online?</h3>
			<p>Not with the plugin itself. It records payments taken by your staff: cash, card at the desk, bank transfer or any method you add in <span class="path">Settings → Payments</span>. Guests booking online see your payment instructions.</p>

			<h2 id="emails">E-mails</h2>

			<h3>Guests do not receive e-mails</h3>
			<ol class="steps">
				<li>In <span class="path">Settings → E-mail</span>, check that <strong>Send e-mails</strong> is on and that the e-mail in question is switched on.</li>
				<li>Check that the guest gave an e-mail address. The <strong>E-mail</strong> field is optional on the booking form by default; make it required in <span class="path">Settings → Public booking → Guest details</span> if you rely on e-mail.</li>
				<li>Set the <strong>Sender e-mail</strong> to an address on your own domain, so e-mails are not marked as spam.</li>
				<li>The plugin sends through WordPress's mail function. Many hosts deliver those poorly; install an SMTP plugin and connect it to a real mail service. Once WordPress mail works, the plugin's e-mails work too.</li>
			</ol>

			<h2 id="times-and-languages">Times and languages</h2>

			<h3>Why are times one hour off?</h3>
			<p>The plugin uses your WordPress time zone for every stay window. Open <span class="path">Settings → General</span> in WordPress and choose your <strong>city</strong> as the time zone, not a UTC offset such as "UTC+1", which ignores daylight saving. Administrators see a warning on the dashboard while the time zone needs fixing.</p>

			<h3>How do I translate the plugin, or my room names?</h3>
			<p>Translate the plugin with Loco Translate (<span class="path">Loco Translate → Plugins → Radius Hotel Booking</span>) or on translate.wordpress.org. Translate your room types, rate plans, amenities and floors under <span class="path">System → Translations</span>. Page translators such as GTranslate also work with the booking form. See <a href="languages.php">Languages &amp; translation</a>.</p>

			<h2 id="staff">Staff and access</h2>

			<h3>A staff member cannot see a screen or a button</h3>
			<ul>
				<li>Their WordPress user needs one of the plugin's roles, <strong>Manager - RHB</strong> or <strong>Staff - RHB</strong>, under <span class="path">Users → Edit user → Role</span>. Without one they cannot open the dashboard.</li>
				<li>Each page and action can be <strong>Open</strong> or <strong>Locked</strong> per role under <span class="path">Staff &amp; access → Permissions</span>. A locked page is hidden from the menu, and the server refuses it too.</li>
				<li>Pro pages appear only while the matching Pro feature is switched on (<a href="pro-features.php">Pro features switches</a>).</li>
			</ul>
			<p>Administrators always have full access and can never be locked out. See <a href="permissions.php">Permissions</a>.</p>

			<h3>Can staff work without going into wp-admin?</h3>
			<p>Yes. The <strong>Hotel Dashboard</strong> page, created on activation, shows the same dashboard on your website. Staff sign in there with their WordPress account. The page is kept out of page caches automatically.</p>

			<h2 id="data">Your data</h2>

			<h3>What happens to my data if I delete the plugin?</h3>
			<p>Nothing is deleted. Deleting the plugin removes its code only; bookings, guests, rooms, payments, settings and files stay and come back when you reinstall. To erase everything, add <code>define( 'RTBP_REMOVE_ALL_DATA', true );</code> to <code>wp-config.php</code> before deleting the plugin. Deactivating never deletes anything. See <a href="installation.php#uninstalling">Uninstalling and your data</a>.</p>

			<h3>How do I export or erase a guest's personal data?</h3>
			<p>Use WordPress's <span class="path">Tools → Export Personal Data</span> and <span class="path">Tools → Erase Personal Data</span> with the guest's e-mail address. Erasing clears the guest's name, phone, e-mail, identity document, notes and special requests; bookings, payments and issued invoices stay as accounting records. A guest with a current or upcoming booking is skipped until the stay is over. Guests saved without an e-mail address are edited by hand. <span class="path">Settings → Privacy → Policy Guide</span> in WordPress has suggested text for your privacy policy.</p>

			<h3>Where are uploaded documents stored?</h3>
			<p>In a protected folder in your uploads folder, served only to staff who may see them. On nginx, add <code>define( 'RTBP_PROTECTED_DIR', '/path/outside/the/web/root' );</code> to <code>wp-config.php</code> to keep them outside the public folder.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="concepts.php">Key concepts</a></li>
				<li><a href="settings.php">Settings</a></li>
				<li><a href="installation.php">Installation</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
