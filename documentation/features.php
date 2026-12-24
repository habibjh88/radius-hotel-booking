<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Every feature of Radius Hotel Booking and Radius Hotel Booking Pro, by area, with Pro features marked.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Features</h1>
			<p class="lead">Everything Radius Hotel Booking and Radius Hotel Booking Pro do, area by area, with a link to the page that explains each one.</p>

			<div class="callout pro"><strong>Pro</strong> features carry this badge. Each one can be switched on or off under <span class="path">Settings → Pro features</span>. Everything else is in the free plugin. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="rooms-and-rate-plans">Rooms and rate plans</h2>
			<ul>
				<li><strong>Room types:</strong> descriptions, photo gallery with a cover, max adults and children, beds and size.</li>
				<li><strong>Rooms:</strong> numbered rooms, each owned by one room type; bulk add up to 200 at once.</li>
				<li><strong>Room states:</strong> Available, Maintenance or Out of service, with a reason.</li>
				<li><strong>All rooms list:</strong> filter every room, set states, move rooms to another type or remove them in bulk.</li>
				<li><strong>Room type order and sale status:</strong> drag types into order; each card says if it is ready to sell.</li>
				<li><strong>Amenities:</strong> one hotel-wide list in sections, with icons and a ready list of common amenities.</li>
				<li><strong>Highlighted amenities:</strong> up to 6 shown first on a room type's card.</li>
				<li><strong>Floors</strong> <span class="badge pro">Pro</span> add, rename, order and delete floors; rooms are grouped by floor.</li>
				<li><strong>Rate plan library:</strong> stay windows defined once and reused by every room type; three to start.</li>
				<li><strong>Fixed-time windows:</strong> same day, crossing midnight, or a full 24 hours, in half-hour steps.</li>
				<li><strong>Flexible check-in:</strong> a stay length counted from the arrival time the guest picks.</li>
				<li><strong>Several days or nights:</strong> book a plan several times in a row, each night priced on its own.</li>
				<li><strong>Rate details for guests:</strong> features, policy, and check-in and check-out rules.</li>
				<li><strong>Safe changes:</strong> new times apply to new bookings only; a plan in use cannot be deleted.</li>
			</ul>
			<p>More: <a href="rooms.php">Rooms &amp; floors</a>, <a href="rate-plans.php">Rate plans</a>, <a href="concepts.php">Key concepts</a>.</p>

			<h2 id="pricing">Pricing</h2>
			<ul>
				<li><strong>Price per room type and rate plan:</strong> with minimum and maximum nights per rate.</li>
				<li><strong>Sale price:</strong> replaces the price; guests see the regular price struck through.</li>
				<li><strong>Price simulator:</strong> shows what a stay costs and every step behind the price.</li>
				<li><strong>Frozen prices:</strong> a booking keeps its price and price steps; later changes never reprice it.</li>
				<li><strong>Price change check:</strong> staff and guests accept a price that changed before confirming.</li>
				<li><strong>Price for one date</strong> <span class="badge pro">Pro</span> set from the availability calendar.</li>
				<li><strong>Seasonal rules</strong> <span class="badge pro">Pro</span> reusable templates applied to date ranges, with priorities.</li>
				<li><strong>Occupancy pricing</strong> <span class="badge pro">Pro</span> raise or lower prices as a room type fills up.</li>
				<li><strong>Early-bird and last-minute discounts</strong> <span class="badge pro">Pro</span> by how many days ahead the guest books.</li>
			</ul>
			<p>More: <a href="rate-plans.php#price-per-room-type">Rate plans</a>, <a href="pricing-rules.php">Pricing rules</a>.</p>

			<h2 id="availability">Availability</h2>
			<ul>
				<li><strong>Time-based availability:</strong> checked to the minute, so one room can be sold several times a day.</li>
				<li><strong>Cleaning time:</strong> a buffer after each stay, for the hotel or per room type.</li>
				<li><strong>Holds:</strong> a picked room is held while the booking is made, 15 minutes by default.</li>
				<li><strong>No double bookings:</strong> every booking is written under a lock on its rooms and checked again.</li>
				<li><strong>Reasons shown:</strong> the desk and the booking form say why a rate or room cannot be sold.</li>
				<li><strong>Online booking limits:</strong> booking window, same-day bookings and a cut-off time.</li>
				<li><strong>Started slots at the desk:</strong> sell a window that has already begun, overnight too, at full price.</li>
				<li><strong>Started slots on the website:</strong> same-day windows such as Half Day.</li>
				<li><strong>Overnight slots on the website:</strong> a guest at 22:00 can book an Overnight 20:00–08:00.</li>
				<li><strong>Tonight's midnight slots:</strong> once today's midnight slot has passed, guests get tonight's, shown as Tonight.</li>
				<li><strong>Stop selling before the slot ends:</strong> 30 minutes by default.</li>
				<li><strong>"Not available right now" badge:</strong> marks a window guests can no longer book.</li>
				<li><strong>Unavailable rooms in results:</strong> hide them, or show them greyed out with the reason.</li>
				<li><strong>Availability calendar</strong> <span class="badge pro">Pro</span> open, close and price each rate by date, one date or many.</li>
				<li><strong>Blocked dates</strong> <span class="badge pro">Pro</span> block a room, room type, floor or the whole property, with a reason.</li>
				<li><strong>iCal calendar sync</strong> <span class="badge pro">Pro</span> two-way room calendars with Booking.com, Airbnb and similar channels.</li>
			</ul>
			<p>More: <a href="availability.php">Availability &amp; blocked dates</a>, <a href="calendar-sync.php">Calendar sync (iCal)</a>.</p>

			<h2 id="front-desk">Front desk</h2>
			<ul>
				<li><strong>Dashboard counters:</strong> awaiting approval, arriving, leaving, in house, rooms free now and payment overdue.</li>
				<li><strong>Today at the front desk:</strong> arrivals and departures in time order, with late ones marked.</li>
				<li><strong>Setup checklist and site checks:</strong> first steps, and notices when a site setting needs fixing.</li>
				<li><strong>New booking alerts:</strong> an alert and chime on every open staff screen.</li>
				<li><strong>Late reminders:</strong> the bell lists guests not checked in or still in after their stay.</li>
				<li><strong>New booking screen:</strong> customer, dates and rate, room numbers and summary on one screen.</li>
				<li><strong>Guest lookup:</strong> by name, phone or e-mail; details already on file are matched, not duplicated.</li>
				<li><strong>Room picking:</strong> tick free rooms floor by floor; up to 50 rooms on one booking.</li>
				<li><strong>Other stay options:</strong> rates that fit other dates, with a button to switch.</li>
				<li><strong>Paid now:</strong> record the full payment while booking.</li>
				<li><strong>Hotel Dashboard page:</strong> staff work from your website, full screen, without wp-admin.</li>
				<li><strong>Phone and tablet layouts:</strong> lists become cards and panels stack on small screens.</li>
				<li><strong>Scan a booking</strong> <span class="badge pro">Pro</span> open a booking from its QR code and check the guest in or out.</li>
				<li><strong>Cash register card</strong> <span class="badge pro">Pro</span> register status and expected cash on the dashboard.</li>
			</ul>
			<p>More: <a href="dashboard.php">Dashboard</a>, <a href="new-booking.php">Taking a booking</a>.</p>

			<h2 id="bookings">Bookings</h2>
			<ul>
				<li><strong>Bookings list:</strong> one row per room, with tabs for pending, arrivals, departures, in house and overdue.</li>
				<li><strong>Search and filters:</strong> by reference, guest, phone, room or payment reference, and by date.</li>
				<li><strong>Booking source:</strong> At the desk with the staff member's name, Online or Calendar sync.</li>
				<li><strong>Manual approval:</strong> optionally hold website bookings for staff to approve or decline.</li>
				<li><strong>Check in:</strong> keep the booked room or pick another of the same type; record an earlier arrival.</li>
				<li><strong>Undo check-in:</strong> back to Confirmed, with a reason.</li>
				<li><strong>Check out:</strong> warns about money still due; an early check-out frees the room at once.</li>
				<li><strong>Cancel and no-show:</strong> the whole booking or one room, with a reason.</li>
				<li><strong>Change a room, rate or dates:</strong> rechecked under lock; only the edited room is repriced.</li>
				<li><strong>Remind and release:</strong> e-mail payment instructions, or free the rooms of an overdue booking.</li>
				<li><strong>Booking notes:</strong> Note, Caution or Warning, with author and time.</li>
				<li><strong>Booking references:</strong> choose prefix, digits and year format, and renumber existing bookings.</li>
				<li><strong>History tab</strong> <span class="badge pro">Pro</span> every action on the booking, with before and after values.</li>
				<li><strong>Add a room</strong> <span class="badge pro">Pro</span> add rooms to a booking already made.</li>
				<li><strong>Move to another room</strong> <span class="badge pro">Pro</span> move a checked-in guest; the price is split by time.</li>
				<li><strong>Extend stay</strong> <span class="badge pro">Pro</span> add the next slot of any rate plan to a checked-in stay.</li>
			</ul>
			<p>More: <a href="bookings.php">Managing bookings</a>, <a href="concepts.php#booking-statuses">Booking statuses</a>.</p>

			<h2 id="guests">Guests</h2>
			<ul>
				<li><strong>One record per guest:</strong> added automatically from desk and website bookings.</li>
				<li><strong>Guest search:</strong> part of a name, any accents or capitals, a phone number in any format.</li>
				<li><strong>No duplicates:</strong> a phone number or e-mail address belongs to one guest only.</li>
				<li><strong>Identity document:</strong> type and number, shown masked; you choose the document types.</li>
				<li><strong>Stays and notes:</strong> every booking of the guest, and notes that follow them onto each booking.</li>
				<li><strong>Ban a guest:</strong> with a reason; banned guests cannot be booked at the desk or online.</li>
				<li><strong>Website account link:</strong> connect a guest record to a WordPress account.</li>
				<li><strong>History tab</strong> <span class="badge pro">Pro</span> every change to the guest, from the activity log.</li>
			</ul>
			<p>More: <a href="guests.php">Guests</a>.</p>

			<h2 id="payments-and-invoices">Payments and invoices</h2>
			<ul>
				<li><strong>Payment methods:</strong> up to 20, each offered on the dashboard and website, or dashboard only.</li>
				<li><strong>Instructions for the guest:</strong> with amount, reference and deadline tags; references optional or required.</li>
				<li><strong>Automatic payment status:</strong> Unpaid, Partially paid, Paid or Refunded, from the payments recorded.</li>
				<li><strong>Payment deadline:</strong> hours after booking, never later than hours before arrival; then Overdue.</li>
				<li><strong>Record payments and refunds:</strong> partial payments, method, reference and time received.</li>
				<li><strong>Void a payment:</strong> with a reason; it stays in the history, struck through.</li>
				<li><strong>On hold:</strong> flag a booking while the hotel waits for promised money.</li>
				<li><strong>Payments to follow up:</strong> every overdue booking, with Remind and Release.</li>
				<li><strong>Invoices:</strong> one per booking, numbered per year with your prefix; numbers never skip.</li>
				<li><strong>Invoice versions:</strong> a changed booking re-issues the invoice; earlier versions are kept.</li>
				<li><strong>Tax and printing:</strong> an included-tax line, your footer text, and print-ready invoices.</li>
				<li><strong>Receipts:</strong> one per payment, numbered after the invoice.</li>
				<li><strong>PDF invoices and receipts</strong> <span class="badge pro">Pro</span> attached to guest e-mails and downloadable from the booking.</li>
				<li><strong>Booking QR codes</strong> <span class="badge pro">Pro</span> on invoices, receipts, e-mails and the guest's booking page.</li>
				<li><strong>Receipt photos</strong> <span class="badge pro">Pro</span> take or attach a photo of the payment proof.</li>
				<li><strong>Automatic release of unpaid bookings</strong> <span class="badge pro">Pro</span> frees rooms past the deadline, with an optional delay.</li>
				<li><strong><a href="food-orders.php">Food orders</a></strong> <span class="badge pro">Pro</span> the restaurant orders of each guest on their booking, with Food Menu Pro.</li>
				<li><strong>Cash register</strong> <span class="badge pro">Pro</span> per-shift registers with a blind cash count and the difference kept.</li>
			</ul>
			<p>More: <a href="payments.php">Payments &amp; invoices</a>, <a href="cash-register.php">Cash register</a>.</p>

			<h2 id="online-booking">Online booking (website)</h2>
			<ul>
				<li><strong>Booking form:</strong> the same availability and prices as the front desk.</li>
				<li><strong>Layouts:</strong> one page or steps, on the page or in a popup.</li>
				<li><strong>Display options:</strong> room card design, room details, price breakdown and rooms left.</li>
				<li><strong>Room choice:</strong> guests pick the room number, or the first free rooms are given.</li>
				<li><strong>Several rooms per booking:</strong> up to 10 by default.</li>
				<li><strong>Hold countdown:</strong> extended while the guest works; leaving the page releases the rooms.</li>
				<li><strong>Guest details form:</strong> each field Required, Optional or Hidden, with your own labels.</li>
				<li><strong>Privacy policy and house rules:</strong> optional checkboxes before the guest confirms.</li>
				<li><strong>Guest booking page:</strong> status, payment instructions, deadline, invoice and receipts, on a private link.</li>
				<li><strong>Search bar:</strong> dates and guests that send guests to the booking page.</li>
				<li><strong>Room type pages and cards:</strong> a page per room type, and cards with "from" prices.</li>
				<li><strong>No WooCommerce needed:</strong> own tables and checkout; works alongside WooCommerce.</li>
			</ul>
			<p>More: <a href="website-booking.php">Online booking</a>.</p>

			<h2 id="guest-accounts">Guest accounts</h2>
			<ul>
				<li><strong>Optional accounts:</strong> sign in or create an account in a popup on the booking form.</li>
				<li><strong>Sign in by phone, e-mail or username:</strong> the guest's details are then filled in.</li>
				<li><strong>Express booking:</strong> a returning guest fills in their details with their phone number and a one-time code.</li>
				<li><strong>Phone verification code:</strong> a 6-digit code e-mailed to the guest, valid for 10 minutes.</li>
				<li><strong>Mask guest details on public pages:</strong> invoice and receipt links show shortened details.</li>
				<li><strong>Require sign-in to book:</strong> only signed-in guests can book online.</li>
				<li><strong>Accounts for new guests:</strong> optionally created after booking; guest accounts never open the dashboard.</li>
			</ul>
			<p>More: <a href="guest-accounts.php">Guest accounts</a>.</p>

			<h2 id="emails">E-mails</h2>
			<ul>
				<li><strong>Booking received:</strong> rooms, total, deadline, how to pay and links to the booking page and invoice.</li>
				<li><strong>Status e-mails:</strong> booking approved, declined, cancelled, or released for non-payment.</li>
				<li><strong>Payment received:</strong> the amount, receipt number and what is left to pay.</li>
				<li><strong>Payment reminder:</strong> sent by staff for an unpaid booking.</li>
				<li><strong>Express booking code:</strong> the 6-digit phone verification code.</li>
				<li><strong>Switches and sender:</strong> a switch per e-mail, sender name, sender e-mail and reply-to.</li>
				<li><strong>Your branding:</strong> logo, hotel name and brand colour; sent through WordPress mail.</li>
				<li><strong>PDF attachments</strong> <span class="badge pro">Pro</span> invoice and receipt PDFs attached to the e-mails.</li>
				<li><strong>QR code in e-mails</strong> <span class="badge pro">Pro</span> on Booking received, Booking approved and Payment received.</li>
			</ul>
			<p>More: <a href="emails.php">E-mails</a>.</p>

			<h2 id="shortcodes-blocks-widgets">Shortcodes, blocks and widgets</h2>
			<ul>
				<li><strong>Hotel booking:</strong> <code>[rtbp_booking]</code>, the full booking flow, with nine options.</li>
				<li><strong>Hotel search bar:</strong> <code>[rtbp_search]</code>, dates and guests that lead to the booking page.</li>
				<li><strong>Hotel room types:</strong> <code>[rtbp_rooms]</code>, cards in a grid or a list.</li>
				<li><strong>Staff dashboard:</strong> <code>[rtbp_dashboard]</code>, the hotel dashboard on a page of your site.</li>
				<li><strong>Blocks and Elementor widgets:</strong> each guest-facing shortcode also comes as both, rendering the same template.</li>
				<li><strong>Shortcodes screen:</strong> build a shortcode with its options and copy it; add-on shortcodes are listed too.</li>
			</ul>
			<p>More: <a href="shortcodes.php">Shortcodes, blocks &amp; widgets</a>.</p>

			<h2 id="reports">Reports</h2>
			<ul>
				<li><strong>Sales report:</strong> net sales, tax, collected and rooms sold, from the prices frozen on bookings.</li>
				<li><strong>Any period:</strong> by arrival date or booking date, kept in the page address.</li>
				<li><strong>Sales by payment method:</strong> a chart by day or month, and a table per method.</li>
				<li><strong>CSV export:</strong> opens in Excel with accents intact.</li>
				<li><strong>Rooms report</strong> <span class="badge pro">Pro</span> rented and empty rooms by floor, with booked room details.</li>
				<li><strong>Room availability</strong> <span class="badge pro">Pro</span> which rooms are free for any days and times, or right now.</li>
				<li><strong>Occupancy</strong> <span class="badge pro">Pro</span> occupancy rate in room-hours, per day and by room type.</li>
				<li><strong>Revenue breakdown</strong> <span class="badge pro">Pro</span> by room type, rate plan and staff member.</li>
				<li><strong>Excel export</strong> <span class="badge pro">Pro</span> one sheet per table, with real numbers.</li>
			</ul>
			<p>More: <a href="reports.php">Reports</a>.</p>

			<h2 id="exports">Exports</h2>
			<ul>
				<li><strong>Bookings and guests exports:</strong> every booked room of a period, or the whole guest list.</li>
				<li><strong>CSV files:</strong> comma or semicolon separator; formulas are written as plain text.</li>
				<li><strong>File library:</strong> every file made, in protected storage, to download or delete.</li>
				<li><strong>Locked by default:</strong> opening, making, downloading, deleting and restoring are separate permissions.</li>
				<li><strong>Restore bookings:</strong> re-create missing bookings from an export, previewed first, never double-booked.</li>
				<li><strong>Excel files</strong> <span class="badge pro">Pro</span> written row by row, so large exports work.</li>
				<li><strong>Scheduled exports</strong> <span class="badge pro">Pro</span> weekly or monthly, up to 10 schedules.</li>
			</ul>
			<p>More: <a href="exports.php">Exports &amp; archiving</a>.</p>

			<h2 id="staff-access">Staff access and permissions</h2>
			<ul>
				<li><strong>Staff roles:</strong> Manager and Staff, each with its own starting permissions.</li>
				<li><strong>Open or Locked:</strong> per page and per action, for each staff role, enforced on the server.</li>
				<li><strong>Administrators never locked out:</strong> a mistake on the Permissions screen cannot lock out the site owner.</li>
				<li><strong>Passcode level</strong> <span class="badge pro">Pro</span> an action asks for a PIN before it goes through.</li>
				<li><strong>Personal and fallback PINs</strong> <span class="badge pro">Pro</span> 4 to 8 digits, stored securely and never shown again.</li>
				<li><strong>PIN rules</strong> <span class="badge pro">Pro</span> how long a PIN stays valid, and a 15-minute lockout after 5 wrong PINs.</li>
				<li><strong>Access roles</strong> <span class="badge pro">Pro</span> six built-in job roles, such as Receptionist and Accountant, plus your own.</li>
				<li><strong>Per-person overrides</strong> <span class="badge pro">Pro</span> one exception for one person, showing what applies and why.</li>
				<li><strong>Profile field control</strong> <span class="badge pro">Pro</span> choose which profile fields staff may change themselves.</li>
			</ul>
			<p>More: <a href="permissions.php">Permissions</a>, <a href="access-roles.php">Access roles &amp; PINs</a>.</p>

			<h2 id="activity-log">Activity log <span class="badge pro">Pro</span></h2>
			<ul>
				<li><strong>Who did what:</strong> person, role, time, record, IP address and device.</li>
				<li><strong>Before and after values:</strong> secrets such as passwords and PINs are never shown.</li>
				<li><strong>Kinds and filters:</strong> data changes, page views, sign-ins, payments, permissions, security and system.</li>
				<li><strong>History on records:</strong> bookings, guests, rooms, rate plans and employees show their own entries.</li>
				<li><strong>Tamper evidence:</strong> each entry is sealed and chained to the one before.</li>
				<li><strong>Verify from WP-CLI:</strong> <code>wp radius-hotel-booking log:verify</code> reports any broken entry.</li>
				<li><strong>Archives:</strong> CSV and JSON files, by hand or on a schedule, with checked removal.</li>
			</ul>
			<p>More: <a href="activity-log.php">Activity log</a>.</p>

			<h2 id="staff-payroll-attendance">Staff, payroll and attendance <span class="badge pro">Pro</span></h2>
			<ul>
				<li><strong>Staff list:</strong> filter by status, department and job title; add staff with a new or existing sign-in.</li>
				<li><strong>Employee file:</strong> personal details, emergency contact, contracts, pay, notes, history and account.</li>
				<li><strong>Staff documents:</strong> protected storage; sensitive numbers are masked and every reveal is recorded.</li>
				<li><strong>Deactivate and reactivate:</strong> signs the person out at once; the file is kept.</li>
				<li><strong>Staff self-service:</strong> My profile, password and PIN, within the fields you allow.</li>
				<li><strong>Pay schedules:</strong> weekly, every two weeks, twice a month or monthly.</li>
				<li><strong>Work shifts:</strong> hours per weekday, night shifts, and a printable work schedule.</li>
				<li><strong>Pay per employee:</strong> salary or hourly rate, overtime, time off, bonuses, commission and allowances.</li>
				<li><strong>Additions, deductions and garnishments:</strong> before or after tax, with limits and totals.</li>
				<li><strong>Pay runs:</strong> draft, finalised, settled and voided, with per-line adjustments.</li>
				<li><strong>Payslips:</strong> print or PDF; staff download their own under My paychecks.</li>
				<li><strong>Taxes and contributions:</strong> contributions and income tax brackets, with statutory payments tracked.</li>
				<li><strong>Night, Sunday and holiday pay:</strong> with your public holidays.</li>
				<li><strong>Time off:</strong> requests, approval and a yearly vacation quota.</li>
				<li><strong>Attendance:</strong> a daily sheet of worked hours and absences, with overtime approval.</li>
				<li><strong>Self check-in:</strong> optional, can be limited to the hotel's network, with correction requests.</li>
				<li><strong>Final settlements:</strong> what is owed to or by a leaving worker, in one document to sign.</li>
			</ul>
			<p>More: <a href="staff.php">Staff records</a>, <a href="payroll.php">Payroll</a>, <a href="attendance.php">Attendance</a>, <a href="final-settlements.php">Final settlements</a>.</p>

			<h2 id="settings">Settings</h2>
			<ul>
				<li><strong>Settings screen:</strong> search, an unsaved-changes bar, checks before saving and reset per tab.</li>
				<li><strong>Hotel details and formats:</strong> name, address, logo, registration numbers, dates, times and currency.</li>
				<li><strong>Booking rules:</strong> online rules, holds, cleaning time, started slots, deadlines and references.</li>
				<li><strong>Phone numbers:</strong> default country, allowed countries and custom calling codes.</li>
				<li><strong>Notifications and display:</strong> alerts and sound, brand colour and room type page width.</li>
				<li><strong>Show Pro features:</strong> lets administrators preview Pro screens while Pro is not active.</li>
				<li><strong>Import and export settings:</strong> a JSON file, previewed before import; secrets are never exported.</li>
				<li><strong>Pro features switches</strong> <span class="badge pro">Pro</span> turn each Pro feature on or off; its data is kept.</li>
				<li><strong>Pro settings tabs</strong> <span class="badge pro">Pro</span> Passcodes, Staff, Cash register, Automatic release, Activity log and Payroll.</li>
			</ul>
			<p>More: <a href="settings.php">Settings</a>, <a href="pro-features.php">Pro features switches</a>.</p>

			<h2 id="languages">Languages and translation</h2>
			<ul>
				<li><strong>Fully translatable:</strong> with Loco Translate or on translate.wordpress.org.</li>
				<li><strong>Translations found wherever saved:</strong> files from every Loco location are read, newest first.</li>
				<li><strong>Staff language:</strong> each staff member picks their own language from the account menu.</li>
				<li><strong>Translations screen:</strong> translate room types, rate plans, amenities and floors for guests.</li>
				<li><strong>Language tabs:</strong> pick the language to translate into, and filter the texts not translated yet.</li>
				<li><strong>"Typed in" badge:</strong> shows the language each text was typed in.</li>
				<li><strong>Copy the original text:</strong> a button fills a translation box with the original.</li>
				<li><strong>Page translators:</strong> the booking form and dashboard keep working with GTranslate and similar tools.</li>
			</ul>
			<p>More: <a href="languages.php">Languages &amp; translation</a>.</p>

			<h2 id="developers">Developers</h2>
			<ul>
				<li><strong>REST API:</strong> namespace <code>radius-hotel-booking/v1</code>, one response shape, and routes for add-ons.</li>
				<li><strong>PHP actions:</strong> bookings created, status changes, payments, rooms and room types.</li>
				<li><strong>PHP filters:</strong> settings schema, pricing steps, access keys, activity actions, shortcodes and e-mails.</li>
				<li><strong>JavaScript filters:</strong> add dashboard screens, panels, settings tabs, report tabs and more.</li>
				<li><strong>Template overrides:</strong> booking, room type, embed, invoice, receipt and dashboard page templates.</li>
				<li><strong>E-mail hooks:</strong> change the header, body and footer of every e-mail.</li>
				<li><strong>WP-CLI</strong> <span class="badge pro">Pro</span> <code>log:verify</code> checks the activity log chain.</li>
				<li><strong>Multisite:</strong> per-site tables and settings; network activation sets up every site.</li>
			</ul>
			<p>More: <a href="developers.php">Developers</a>.</p>

			<h2 id="security-and-privacy">Security and privacy</h2>
			<ul>
				<li><strong>Request checks:</strong> staff requests need a valid nonce, a same-site Referer and the right permission.</li>
				<li><strong>Protected files:</strong> served only to allowed staff, and can be kept outside the web root.</li>
				<li><strong>Public booking protection:</strong> rate limits, hold limits, a hidden spam field and identity matching.</li>
				<li><strong>Private links:</strong> guest booking pages and iCal feeds open only with their private code.</li>
				<li><strong>Spreadsheet-safe files:</strong> text that looks like a formula is exported as plain text.</li>
				<li><strong>WordPress privacy tools:</strong> export a guest's data, or anonymise it while keeping accounting records.</li>
				<li><strong>Your data is kept:</strong> deleting the plugin removes code only, unless full removal is set in wp-config.php.</li>
				<li><strong>Tamper-evident log</strong> <span class="badge pro">Pro</span> sealed with a key kept outside the database.</li>
			</ul>
			<p>More: <a href="guests.php#privacy">Guests: privacy</a>, <a href="installation.php#uninstalling">Uninstalling and your data</a>, <a href="website-booking.php#protection">Protection against misuse</a>.</p>

<?php require __DIR__ . '/inc/footer.php'; ?>
