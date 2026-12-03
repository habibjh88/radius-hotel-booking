<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Keep each room in step with Booking.com, Airbnb and similar sites through iCal links: share your room calendars and read theirs back as blocked dates.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Calendar sync (iCal) <span class="badge pro">Pro</span></h1>
			<p class="lead">Sell the same rooms on your website and on sites such as Booking.com or Airbnb without selling a night twice. Each room shares its calendar with those sites, and reads their calendars back as blocked dates.</p>

			<p>Calendar sync uses iCal (<code>.ics</code>) links, the standard way booking sites share calendars. It works per <strong>physical room</strong>, not per room type: on the booking site, link each listing to the room it stands for.</p>
			<p>Open <strong>Calendar sync</strong> in the sidebar. It needs Pro with <strong>iCal calendar sync</strong> on under <span class="path">Settings → Pro features</span>, and the permission to manage availability. The screen shows one card per room; filter them with <strong>Room type</strong>.</p>

			<figure class="shot" data-shot="calendar-sync-screen" data-how="#/calendar-sync — room 101 shared (link shown with Copy, &quot;Last read by a channel&quot; a few minutes ago) and one channel calendar &quot;Airbnb&quot; Up to date, every hour, 2 blocked periods; room 102 not shared and not reading any channel calendar">
				<img src="images/calendar-sync-screen.png" alt="The Calendar sync screen" loading="lazy">
				<figcaption>Each room: its shared link on top, the channel calendars it reads below.</figcaption>
			</figure>

			<h2 id="share">Share a room's calendar with a channel</h2>
			<p>This tells the booking site when the room is taken in your hotel.</p>
			<ol class="steps">
				<li>On the room's card, click <strong>Share calendar</strong>.</li>
				<li>Under <strong>Link for the channels (keep it private)</strong>, click <strong>Copy</strong>.</li>
				<li>On the booking site, open the listing for this room and paste the link into its "import calendar" setting.</li>
			</ol>
			<p>The booking site then reads the link on its own schedule, usually every few hours. The card shows <strong>Last read by a channel</strong>, or <strong>No channel has read it yet</strong>.</p>

			<h3 id="what-is-shared">What the link shows</h3>
			<ul>
				<li>The room's bookings and blocked periods, from yesterday to two years ahead.</li>
				<li>Each one only as "Not available". Guest names, booking references and block reasons are never included.</li>
				<li>Whole nights, as booking sites expect. A night counts as taken when anything overlaps it between the check-in time and the next morning's check-out time, set under <span class="path">Settings → Booking rules → Nightly stays</span> (<strong>Check-in from</strong>, default 14:00, and <strong>Check-out by</strong>, default 12:00). A daytime Half Day can therefore close a night on the channel, so the channel never sells over it.</li>
			</ul>
			<p>Holds and a room's maintenance state are not shared. To close a room on the channels for a period, block it: see <a href="availability.php#blocked-dates">Blocked dates</a>.</p>

			<h3 id="link-security">Keep the link private</h3>
			<p>Anyone with the link can see when the room is taken, without signing in. It contains no personal data, but treat it like a password:</p>
			<ul>
				<li>Each link has a long random code that cannot be guessed.</li>
				<li>Reads are limited: 120 per hour for each link, and 30 per hour from one address trying unknown links.</li>
				<li>If a link leaks, click <strong>New link</strong>, then <strong>Make a new link</strong>. The old link stops working at once; paste the new one into every channel that used the old one.</li>
				<li><strong>Stop sharing</strong> turns the link off. Channels will no longer see when this room is taken.</li>
			</ul>

			<h2 id="import">Read a channel's calendar</h2>
			<p>This blocks the room in your hotel for the dates booked on the channel.</p>
			<ol class="steps">
				<li>On the booking site, copy the "export calendar" or iCal link of this room's listing.</li>
				<li>On the room's card, under <strong>Channel calendars</strong>, click <strong>Add</strong>.</li>
				<li>Under <strong>Channel</strong>, give it a name such as Airbnb. It becomes the reason on the blocked dates.</li>
				<li>Paste the link into <strong>Calendar address</strong>. A <code>webcal://</code> link is accepted.</li>
				<li>Under <strong>Read it</strong>, choose how often: every 15 or 30 minutes, every hour (the default), every 3, 6 or 12 hours, or once a day.</li>
				<li>Click <strong>Save and read</strong>. The calendar is read straight away, and the result says how many periods were added, changed and removed.</li>
			</ol>

			<figure class="shot narrow" data-shot="calendar-sync-add" data-how="#/calendar-sync — the &quot;Read a channel calendar into room 101&quot; dialog: Channel &quot;Airbnb&quot;, a Calendar address filled in, Read it = Every hour">
				<img src="images/calendar-sync-add.png" alt="Adding a channel calendar" loading="lazy">
				<figcaption>Adding a channel calendar to a room.</figcaption>
			</figure>

			<p>A room can read up to 10 channel calendars, each address once.</p>

			<h3 id="how-imports-work">What a read does</h3>
			<ul>
				<li>Each booking on the channel becomes a blocked period on the room. A channel stay from D to E is blocked from the check-in time on D to the check-out time on E. The room is then closed for those dates on your website and at the desk.</li>
				<li>Each read compares the channel's calendar with the blocks it made before. New stays are added, stays whose dates changed are updated, and stays that are gone (cancelled on the channel) are removed, which reopens the room. Blocks that have already ended are left alone.</li>
				<li>Only dates are read. Guest names the channel may include are ignored.</li>
			</ul>
			<p>These blocks appear in <strong>Blocked dates</strong> as <strong>Calendar sync</strong> and cannot be edited there, because the next read would undo the edit. Each channel calendar on the card shows how many blocked periods it holds.</p>

			<h3 id="status">Status, Read now, Change and Remove</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Up to date</strong></td><td>The last read worked.</td></tr>
						<tr><td><strong>Check bookings</strong></td><td>A channel stay overlaps a booking made in your hotel: a possible double booking. It stays until the overlap is resolved.</td></tr>
						<tr><td><strong>Could not read</strong></td><td>The last read failed. The error is shown under the calendar.</td></tr>
						<tr><td><strong>Not read yet</strong></td><td>The calendar has not been read.</td></tr>
					</tbody>
				</table>
			</div>
			<ul>
				<li><strong>Read now</strong> reads the calendar immediately.</li>
				<li><strong>Change</strong> edits the name, address or interval.</li>
				<li><strong>Remove</strong> stops reading it and removes all its blocked periods, so those dates can be sold again.</li>
			</ul>

			<h2 id="how-often">How often it syncs</h2>
			<p>Your site checks every 15 minutes which channel calendars are due, and reads them on the interval you chose. The other direction depends on the channel: it reads your link on its own schedule, often every 1 to 6 hours.</p>
			<div class="callout warn"><strong>Important</strong> iCal is not instant. A room booked on your website can still look free on a channel until that channel reads your link again. Only a real-time channel manager closes that gap. Keep the gap small on your side by reading channel calendars every 15 minutes.</div>
			<div class="callout tip"><strong>Tip</strong> The 15-minute check runs on WP-Cron, which only fires when someone visits your site. On a quiet site, ask your host to set up a real server cron job that calls <code>wp-cron.php</code>, or reads will arrive late.</div>

			<h2 id="conflicts">Safety and conflicts</h2>
			<ul>
				<li><strong>A failed read changes nothing.</strong> If the channel is down, the link is wrong, or the file is cut off or larger than 2 MB, the existing blocks stay and the error shows on that calendar. An outage at the channel never reopens rooms.</li>
				<li><strong>An empty calendar is not trusted automatically.</strong> If an automatic read suddenly returns no stays while future blocks exist, the blocks are kept and a message asks you to check. Click <strong>Read now</strong> to accept the empty calendar.</li>
				<li><strong>Double bookings are flagged, not fixed.</strong> When a channel stay overlaps a booking already in your hotel, both stay in place and the calendar shows <strong>Check bookings</strong>. Move one of the guests, then read again.</li>
				<li><strong>No race with guests.</strong> A read locks the room the same way a booking does, so a guest booking at that moment cannot slip past a block being written.</li>
				<li><strong>Only public addresses are read.</strong> Links must use http or https on port 80, 443 or 8080. Addresses on your own server or private network are refused.</li>
			</ul>
			<p>With Pro's activity log, sharing a link, making a new link, adding or removing a calendar and <strong>Read now</strong> are recorded. Full channel links are never written to the log.</p>

			<h2 id="switching-off">Switching calendar sync off</h2>
			<p>Turning off <strong>iCal calendar sync</strong> under <span class="path">Settings → Pro features</span> stops reading channel calendars, and your shared links stop working. Your settings are kept for when you switch it back on. Blocks already imported stay in place; they can be removed from <strong>Blocked dates</strong>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="availability.php#blocked-dates">Blocked dates</a> <span class="badge pro">Pro</span>.</li>
				<li><a href="settings.php">Settings</a>: check-in and check-out times under Booking rules.</li>
				<li><a href="activity-log.php">Activity log</a> <span class="badge pro">Pro</span>.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
