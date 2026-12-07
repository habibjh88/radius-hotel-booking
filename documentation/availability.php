<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'How the plugin decides whether a room is free, the booking rules that control what guests can book, and Pro\'s availability calendar and blocked dates.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Availability &amp; blocked dates</h1>
			<p class="lead">How the plugin decides whether a room can be sold for a stay window, the booking rules you control, and, with Pro, how to open, close and price dates and block rooms for a period.</p>

			<div class="callout pro"><strong>Pro</strong> adds the <strong>Availability</strong> calendar (open, close and price each room type by date) and <strong>Blocked dates</strong> (close the hotel, a floor, a room type or a room for a period). <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="how-availability-works">How availability is decided</h2>
			<p>A room is free for a stay when nothing else on that room overlaps the stay's exact hours, plus the cleaning time. The plugin checks this down to the minute, room by room, so the same room can be sold several times on one day.</p>
			<ul>
				<li>Times are compared exactly. A Half Day ending at 17:00 and a Rest Time starting at 17:00 do not collide.</li>
				<li>The <strong>cleaning time</strong> is added after every stay. With 30 minutes, a room whose guest leaves at 17:00 can be sold again from 17:30.</li>
				<li>A room type only ever sells its own rooms. Two room types never share a room, even when they sell the same window.</li>
			</ul>

			<h3 id="what-occupies-a-room">What makes a room busy</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>What</th><th>When it takes the room</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Bookings</strong></td><td>Pending (waiting for approval), confirmed and checked-in stays, for their whole window. A checked-out stay holds the room until the guest left. Cancelled, declined and no-show stays free it.</td></tr>
						<tr><td><strong>Holds</strong></td><td>While someone is completing a booking for that room, until the hold expires.</td></tr>
						<tr><td><strong>Blocked dates</strong></td><td>A block on the room, its room type, its floor or the whole property, for the block's period. No cleaning time is added around a block.</td></tr>
						<tr><td><strong>Room state</strong></td><td>A room in <strong>Maintenance</strong> or <strong>Out of service</strong> cannot be sold for any date until it is set back to available. See <a href="rooms.php#room-state">Room state</a>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Checking a guest out early frees the room from that moment. A guest who stays past the check-out time keeps the room busy until they are checked out; the dashboard flags it.</p>

			<h3 id="cleaning-time">Cleaning time</h3>
			<p>Set the default under <span class="path">Settings → Booking rules → Rooms between stays → Cleaning time after a stay</span> (default 0 minutes). A room type can override it with <strong>Buffer between stays</strong> on its Details tab (see <a href="rooms.php#add-room-type">Rooms &amp; floors</a>). When a room is free except for its cleaning time, the desk sees it as <strong>Cleaning</strong>.</p>

			<h3 id="holds">Holds: why a room can look taken for a few minutes</h3>
			<p>When the desk or a guest picks a room, the plugin holds it while the booking is completed, so nobody else can take it meanwhile. The hold ends when the booking is saved, when it is released, or when its time runs out: <span class="path">Settings → Booking rules → Hold a selected room for</span> (default 15 minutes, from 5 to 120). An expired hold stops counting at once.</p>
			<p>At the desk, a room held by someone else shows as <strong>Being booked</strong>. On the website, one visitor can hold at most the number of rooms set in <strong>Rooms per booking → On the website</strong>.</p>
			<div class="callout">Two people can never book the same room for overlapping hours. When two desks or guests try at the same moment, the plugin locks the room, checks again and lets exactly one through. The other gets a message that the room was just taken and picks another.</div>

			<h3 id="why-not-available">Why a rate or room is not available</h3>
			<p>The booking form and New booking always say why something cannot be sold. A rate can be unavailable because:</p>
			<ul>
				<li>the time has already passed;</li>
				<li>the date is too far ahead to book online, or same-day bookings are closed for today (website only);</li>
				<li>the rate is not sold for this room type, or the plan is inactive;</li>
				<li>the room type or the rate is closed on that date (Pro calendar);</li>
				<li>the stay is shorter or longer than the rate's minimum or maximum;</li>
				<li>there are too many guests for the room type;</li>
				<li>the room type has no rooms that can be sold, or every room is taken (<strong>Fully booked</strong>).</li>
			</ul>
			<p>At the desk, each room shows its own reason: <strong>Booked</strong> (hover to see the booking reference), <strong>Being booked</strong>, <strong>Blocked</strong>, <strong>Cleaning</strong>, <strong>Maintenance</strong> or <strong>Out of service</strong>. Guests on the website never see booking references or block reasons.</p>

			<h2 id="booking-rules">Booking rules</h2>
			<p>Open <span class="path">Settings → Booking rules</span>. The settings that affect availability are below; the rest of the tab is described on <a href="settings.php">Settings</a>.</p>

			<figure class="shot" data-shot="availability-booking-rules" data-how="#/settings — Booking rules tab, scrolled to show Online bookings, Guests and Rooms between stays with their default values">
				<img src="images/availability-booking-rules.png" alt="The Booking rules settings" loading="lazy">
				<figcaption>Booking rules: what guests can book online, and how rooms turn over.</figcaption>
			</figure>

			<h3 id="online-bookings">Online bookings</h3>
			<p>These rules apply to guests on your website. Staff at the front desk are not limited by them.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Booking window</strong></td><td>0 days</td><td>How many days ahead guests can book. 0 means no limit.</td></tr>
						<tr><td><strong>Same-day bookings</strong></td><td>Off</td><td>Lets guests book a stay that starts today.</td></tr>
						<tr><td><strong>Cut-off time</strong></td><td>14:00</td><td>The last time of day guests can book a stay that starts today.</td></tr>
						<tr><td><strong>Approve bookings manually</strong></td><td>Off</td><td>New bookings stay pending until a staff member approves them. The room stays taken meanwhile.</td></tr>
						<tr><td><strong>Unavailable rooms in search results</strong></td><td>Show as unavailable</td><td><strong>Hide them</strong>, or <strong>Show as unavailable</strong> (greyed out with the reason).</td></tr>
					</tbody>
				</table>
			</div>

			<h3 id="guests-and-rooms">Guests and rooms between stays</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Maximum child age</strong></td><td>16 years</td><td>Guests up to this age count as children; older guests count as adults when the room type's limits are checked.</td></tr>
						<tr><td><strong>Hold a selected room for</strong></td><td>15 minutes</td><td>How long a picked room is held while the booking is filled in.</td></tr>
						<tr><td><strong>Cleaning time after a stay</strong></td><td>0 minutes</td><td>The room can be sold again only this long after the previous guest leaves. A room type can override it.</td></tr>
					</tbody>
				</table>
			</div>

			<h3 id="started-slots">Slots that have already started</h3>
			<p>By default, a window that has already started is no longer sold, except at the desk within 30 minutes of its start (for a guest arriving a little late). For day-use hotels you can sell started windows at full price, as long as a room is free from now until the window ends:</p>
			<ul>
				<li><strong>Sell them at the front desk</strong> (off by default): any window, overnight too. A walk-in at 15:00 can take a Half Day 08:30–17:00.</li>
				<li><strong>Sell them on the website</strong> (off by default): same-day windows such as Half Day. <strong>Same-day bookings</strong> must be on.</li>
				<li><strong>Overnight slots too, on the website</strong> (off by default): as at the desk, a guest at 22:00 can book an Overnight 20:00–08:00. After midnight the booking calendar also offers yesterday, so a guest arriving at 03:00 can still book last night's Overnight, until it stops selling.</li>
				<li><strong>Offer tonight's midnight slots for today</strong> (off by default): once today's slot starting at midnight has passed, booking it for today gives tonight's (00:00–08:00 the next morning), shown as <em>Tonight</em>. At the desk and on the website.</li>
				<li><strong>Stop selling before the slot ends</strong> (default 30 minutes): with 30 minutes, a Half Day ending at 17:00 can be booked until 16:30.</li>
			</ul>
			<p>A window guests can no longer book stays in the list with a <strong>Not available right now</strong> note and an <strong>Unavailable</strong> button, unless <span class="path">Unavailable rooms in search results</span> is set to hide them.</p>

			<h2 id="availability-calendar">Availability calendar <span class="badge pro">Pro</span></h2>
			<p>The calendar shows, for one room type and one month, what each rate sells for and how many rooms are free on each date. Use it to set a special price for a date, or to stop selling a rate or the whole room type on some dates.</p>
			<p>Open <strong>Availability</strong> in the sidebar (Pro, with <strong>Availability calendar and blocked dates</strong> on under <span class="path">Settings → Pro features</span>). Choose the <strong>Room type</strong>, and move with <strong>Previous month</strong>, <strong>Next month</strong> and <strong>This month</strong>.</p>

			<figure class="shot" data-shot="availability-calendar" data-how="#/calendar — Standard Room in the current month: the Whole room type row with free counts, rows for Half Day and Overnight with prices, one date with a price set for that date, one date Closed, two dates Full, one date Blocked; the Blocked in &lt;month&gt; list below">
				<img src="images/availability-calendar.png" alt="The availability calendar" loading="lazy">
				<figcaption>One room type by month: a row for the whole room type, then one row per rate.</figcaption>
			</figure>

			<h3 id="reading-the-calendar">Reading the calendar</h3>
			<ul>
				<li>The <strong>Whole room type</strong> row shows how many rooms are free all day, how many are blocked, or <strong>Closed</strong>.</li>
				<li>Each rate row shows the price of a stay starting that day, with every pricing rule applied, and how many rooms are free for that rate's window: <strong>N free</strong>, <strong>Full</strong>, <strong>Blocked</strong> or <strong>Closed</strong>. A room with a Half Day booking can still be free for an evening window, so the counts can differ between rows.</li>
				<li>A date with its own price is marked as such.</li>
				<li>Below the grid, <strong>Blocked in</strong> the month lists the blocks that touch this room type, with <strong>Block dates</strong> and a link to <strong>All blocked dates</strong>.</li>
			</ul>

			<h3 id="change-one-date">Change one date</h3>
			<p>Click a cell. For a rate on that date you can:</p>
			<ul>
				<li>Turn <strong>Open for bookings</strong> off to close the rate on that date only.</li>
				<li>Enter a <strong>Price for this date</strong>. It replaces the usual price and sale price; seasonal and other rules still apply on top. Leave it empty, or click <strong>Use the usual price</strong>, to go back to the normal price.</li>
			</ul>
			<p>Clicking a cell of the <strong>Whole room type</strong> row opens or closes the room type for that date. Closing it stops every rate from being sold. Click <strong>Save</strong>.</p>

			<h3 id="change-many-dates">Change many dates at once</h3>
			<p>Click <strong>Update several dates</strong>:</p>
			<ol class="steps">
				<li>Under <strong>Change</strong>, choose <strong>Close</strong>, <strong>Open</strong>, <strong>Set a price</strong> (then enter the <strong>Price</strong>) or <strong>Use the usual price</strong>.</li>
				<li>Choose the <strong>Dates</strong>.</li>
				<li>Under <strong>On these days</strong>, tick the days of the week, or use <strong>Every day</strong> or <strong>Friday and Saturday</strong>.</li>
				<li>Under <strong>Rates</strong>, tick the rates, or <strong>Whole room type</strong> to open or close the type itself. Prices are set per rate.</li>
				<li>Check the count of changes shown, then click <strong>Apply</strong>.</li>
			</ol>
			<p>Dates can be set from today up to about three years ahead.</p>
			<div class="callout">Viewing the calendar and changing it are separate permissions. Staff who can only view see a note asking them to ask a manager. See <a href="permissions.php">Permissions</a>.</div>

			<h2 id="blocked-dates">Blocked dates <span class="badge pro">Pro</span></h2>
			<p>A block closes rooms for a period: a room for repairs, a floor for painting, or the whole property for a private event. Nothing in a block can be booked while it lasts.</p>
			<p>Open <strong>Blocked dates</strong> in the sidebar. Under <strong>Show</strong>, choose <strong>Current and coming</strong>, <strong>Past</strong> or <strong>All</strong>. The list shows what is blocked, when, the reason and who added it.</p>

			<figure class="shot" data-shot="availability-blocked-dates" data-how="#/blocks — Current and coming: three blocks (room 103 &quot;Water works&quot;, Floor 2 &quot;Painting&quot;, the whole property &quot;Private event&quot;) and one Calendar sync block from &quot;Airbnb&quot; without actions">
				<img src="images/availability-blocked-dates.png" alt="The Blocked dates list" loading="lazy">
				<figcaption>Blocked dates, including one imported by calendar sync.</figcaption>
			</figure>

			<h3 id="add-block">Block dates</h3>
			<ol class="steps">
				<li>Click <strong>Block dates</strong>.</li>
				<li>Under <strong>What to block</strong>, choose <strong>One room</strong>, <strong>A room type</strong>, <strong>A floor</strong> or <strong>The whole property</strong>, then the room, room type or floor.</li>
				<li>With <strong>Whole days</strong> on, pick the <strong>First day</strong> and <strong>Last day</strong>. Turn it off to set exact <strong>Starts</strong> and <strong>Ends</strong> dates and times.</li>
				<li>Enter a <strong>Reason</strong> (required), for example "Painting".</li>
				<li>Click <strong>Block</strong>.</li>
			</ol>

			<figure class="shot narrow" data-shot="availability-block-editor" data-how="#/blocks — the Block dates dialog: What to block = A floor, Floor 2, Whole days on, first and last day set, Reason &quot;Painting&quot;">
				<img src="images/availability-block-editor.png" alt="The Block dates dialog" loading="lazy">
				<figcaption>Blocking a floor for painting.</figcaption>
			</figure>

			<div class="callout warn"><strong>Important</strong> A block does not move bookings already inside it. When you save, the plugin says how many booked rooms fall in the period. Move those guests yourself if needed.</div>
			<p>Click <strong>Change</strong> to edit a block, or <strong>Remove</strong> to delete it; the rooms can be booked again straight away. Blocks created by <a href="calendar-sync.php">Calendar sync</a> show as <strong>Calendar sync</strong> and cannot be changed here: the next sync would undo the change.</p>

			<h3 id="block-or-state">Block or room state?</h3>
			<ul>
				<li>Use a <strong>block</strong> when you know the dates. The room comes back on sale by itself when the block ends.</li>
				<li>Use the room's <strong>Maintenance</strong> or <strong>Out of service</strong> state when you do not know how long it will take. It lasts until you change it.</li>
			</ul>

			<h3 id="without-pro">If Pro is switched off</h3>
			<p>Blocks, closed dates and date prices you already set keep applying without Pro, so rooms do not reopen by surprise. Only the Availability and Blocked dates screens need Pro; without it, they show how many entries are still in force.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="rooms.php">Rooms &amp; floors</a>: rooms, states and cleaning time per room type.</li>
				<li><a href="rate-plans.php">Rate plans</a>: the windows being checked.</li>
				<li><a href="calendar-sync.php">Calendar sync (iCal)</a> <span class="badge pro">Pro</span>: block dates booked on Booking.com or Airbnb.</li>
				<li><a href="new-booking.php">Taking a booking</a>: how the desk sees free and busy rooms.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
