<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'The front desk dashboard: today\'s counters, the booking list, the day\'s arrivals and departures, and the alerts in the top bar.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Dashboard</h1>
			<p class="lead">The dashboard is the screen the front desk keeps open. It shows what needs doing now: bookings to approve, guests arriving and leaving today, rooms free right now and payments that are late.</p>

			<div class="callout pro"><strong>Pro</strong> adds a <strong>Scan</strong> button in the top bar for booking QR codes, and your cash register on the dashboard. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<p>Open <strong>Dashboard</strong>, the first item of the menu. In wp-admin it is the plugin's home screen; on your website it is the first screen of the Hotel Dashboard page.</p>

			<figure class="shot" data-shot="dashboard-overview" data-how="#/ — the dashboard on a desktop: all six counters with figures above zero, the booking list below them, and the Today at the front desk panel with a few arrivals and departures">
				<img src="images/dashboard-overview.png" alt="The front desk dashboard" loading="lazy">
				<figcaption>The dashboard: counters at the top, the booking list, then today's timeline.</figcaption>
			</figure>

			<h2 id="top-bar">The top bar</h2>
			<p>The top bar stays at the top of every staff screen, not only the dashboard.</p>
			<ul>
				<li><strong>Screen title</strong> on the left, with a short description.</li>
				<li><strong>Search…</strong> opens a box to jump to any screen: type part of its name and press Enter. The shortcut is <strong>Ctrl K</strong> (<strong>⌘K</strong> on a Mac). To find a booking, use the search box of the booking list instead (see <a href="#booking-list">below</a>).</li>
				<li><strong>Today's date</strong>, in your hotel's time zone, on wide screens.</li>
				<li><strong>The bell</strong>: see <a href="#notifications">Notifications</a>.</li>
				<li><strong>Your user menu</strong>.</li>
			</ul>
			<p>The <strong>New booking</strong> button opens the booking form. See <a href="new-booking.php">Taking a booking</a>.</p>

			<h2 id="counters">The counters</h2>
			<p>Six counters sit at the top of the dashboard. Click one to open the booking list on the matching tab. On a phone the counters form a strip you scroll sideways.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Counter</th><th>What it counts</th><th>Opens</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Awaiting approval</strong></td>
							<td>Bookings still waiting for someone to approve or decline them, including those whose arrival has already passed: they still need a decision.</td>
							<td>The <strong>Pending</strong> tab</td>
						</tr>
						<tr>
							<td><strong>Arriving today</strong></td>
							<td>Rooms whose stay starts today, from 00:00 to midnight in your hotel's time zone. A stay starting at exactly 00:00 counts.</td>
							<td>The <strong>Arrivals</strong> tab</td>
						</tr>
						<tr>
							<td><strong>Leaving today</strong></td>
							<td>Rooms whose stay ends today.</td>
							<td>The <strong>Departures</strong> tab</td>
						</tr>
						<tr>
							<td><strong>In house</strong></td>
							<td>Rooms checked in right now.</td>
							<td>The <strong>In house</strong> tab</td>
						</tr>
						<tr>
							<td><strong>Rooms free now</strong></td>
							<td>Rooms that could take a guest at this minute, out of all the rooms of your active room types. A room is not free while a stay, a hold, a block or its cleaning time covers the current time.</td>
							<td>The availability calendar, when Pro's calendar is on; otherwise nothing</td>
						</tr>
						<tr>
							<td><strong>Payment overdue</strong></td>
							<td>Bookings with money still due after their payment deadline.</td>
							<td>The <strong>Overdue</strong> tab</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="callout"><strong>Awaiting approval</strong> and <strong>Payment overdue</strong> count bookings. The tabs of the booking list count rooms, so a two-room booking shows 1 on the dashboard and 2 on the tab.</div>
			<p>The figures refresh by themselves. Arrivals and departures count rooms that are pending, confirmed, checked in or checked out, so a guest who already checked in today still counts as an arrival.</p>

			<h2 id="booking-list">The booking list</h2>
			<p>Under the counters is the same booking list as on the <strong>Bookings</strong> screen, one row per room. Use it to act without leaving the dashboard.</p>
			<ul>
				<li><strong>Tabs</strong>: <strong>All</strong>, <strong>Pending</strong>, <strong>Arrivals</strong>, <strong>Departures</strong>, <strong>In house</strong> and <strong>Overdue</strong>, each with its count.</li>
				<li><strong>Search</strong> by reference, guest, phone or room. A leading <code>#</code> in a reference is ignored.</li>
				<li><strong>Date range</strong> on the arrival date or the booking date.</li>
				<li><strong>Row actions</strong>: the next step as a button (<strong>Approve</strong>, <strong>Check in</strong> or <strong>Check out</strong>), and more in the <strong>⋯</strong> menu, such as <strong>Record payment</strong> or <strong>View booking</strong>. You only see the actions your role allows.</li>
			</ul>
			<p>A booking made in the last hour carries a <strong>New</strong> tag. Under the reference you see where it came from: <strong>At the desk</strong> with the name of the staff member, or <strong>Online</strong>.</p>
			<p>The list, its filters and every action are described on <a href="bookings.php">Managing bookings</a>.</p>

			<h2 id="today">Today at the front desk</h2>
			<p>This panel lists today's arrivals and departures in time order, mixed with what the desk has actually done. Switch between <strong>Timeline</strong>, <strong>Arrivals</strong> and <strong>Departures</strong> at the top of the panel.</p>

			<figure class="shot" data-shot="dashboard-today" data-how="#/ early in the morning — the Today at the front desk panel on the Timeline tab: two arrivals done (tick) and this morning's departures still to do (circle)">
				<img src="images/dashboard-today.png" alt="The Today at the front desk panel" loading="lazy">
				<figcaption>Today's timeline: what is done and what is still to do.</figcaption>
			</figure>

			<p>Each row shows the time, what happens (<strong>Arrives</strong>, <strong>Leaves</strong>, <strong>Checked in</strong> or <strong>Checked out</strong>), the guest, the room type and the room number. Click a row to open its booking.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Mark</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td>Green tick</td><td>Done: the guest has checked in, or has checked out.</td></tr>
						<tr><td>Empty circle</td><td>To do.</td></tr>
						<tr><td>Red dot and <strong>Late</strong></td><td>An arrival whose start time has passed while the room is still pending or confirmed, or a departure whose end time has passed with the guest still checked in.</td></tr>
					</tbody>
				</table>
			</div>
			<p>A departure is listed only for rooms that were checked in. A room that never checked in has nothing to leave.</p>

			<h2 id="side-panels">Setup and room status</h2>
			<p>Next to today's timeline:</p>
			<ul>
				<li><strong>Get your hotel ready</strong> is the setup checklist: each step links to the screen where you do it, and is ticked once done. When every step is done it says <strong>Your hotel is ready to take bookings.</strong></li>
				<li><strong>Rooms by status</strong> counts your rooms as <strong>Available</strong>, <strong>Maintenance</strong> or <strong>Out of service</strong>. Change a room's status on <a href="rooms.php">Rooms &amp; floors</a>.</li>
			</ul>
			<p>If something in your site settings needs attention, a <strong>Site settings to check</strong> notice appears at the top of the dashboard.</p>

			<h2 id="notifications">Notifications</h2>
			<p>While any staff screen is open, the plugin checks for new bookings every 30 seconds. When someone else makes a booking, on the website or at another desk, every open staff screen shows a <strong>New booking</strong> alert with the reference, the guest, the number of rooms and the arrival, plus a <strong>View</strong> button. A chime plays with it. Bookings you make yourself do not alert you.</p>
			<div class="callout"><strong>No sound?</strong> Browsers play sound only after someone has clicked on the page or pressed a key. Click anywhere on the screen once after opening it.</div>

			<h3 id="bell">The bell</h3>
			<p>The red number on the bell counts what <strong>Needs attention</strong>. Click the bell to see:</p>
			<ul>
				<li><strong>Bookings awaiting approval</strong>: click to open the <strong>Pending</strong> tab.</li>
				<li><strong>Late rooms</strong>: a guest who should be checked in (<strong>Not checked in: arrival was due …</strong>) or a guest still in house after the stay ended (<strong>Still in house: check-out was due …</strong>). Click one to open its booking.</li>
			</ul>
			<p>A room counts as late 30 minutes after its stay starts or ends. An alert shows when it becomes late, then again every 30 minutes until the desk checks it in or out.</p>

			<h3 id="notification-settings">Changing the alerts</h3>
			<p>Under <span class="path">Settings → Notifications</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Alert on new bookings</strong></td><td>On</td><td>Off: no alert or sound; the bell and the lists still update.</td></tr>
						<tr><td><strong>Play a sound</strong></td><td>On</td><td>Choose the <strong>Built-in chime</strong> or <strong>Your own sound</strong> (an MP3, WAV, OGG or M4A file from the media library).</td></tr>
						<tr><td><strong>Check for new bookings every</strong></td><td>30 seconds</td><td>From 10 to 300 seconds. Shorter is quicker to notice; longer puts less load on the server.</td></tr>
						<tr><td><strong>Remind staff of late check-ins and check-outs</strong></td><td>On</td><td>Lists late rooms under the bell and shows the reminder alerts.</td></tr>
						<tr><td><strong>Remind after</strong></td><td>30 minutes</td><td>From 5 to 240 minutes after the stay starts or ends.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="scan">Scan a booking <span class="badge pro">Pro</span></h2>
			<p>With the booking QR feature on, a <strong>Scan</strong> button sits in the top bar of every staff screen. Guests find the QR code on their e-mail, invoice or receipt.</p>
			<ol class="steps">
				<li>Click <strong>Scan</strong>.</li>
				<li>Click <strong>Use the camera</strong> and hold the code up to it, or scan it with a handheld scanner, or type the booking reference and click <strong>Open</strong>.</li>
				<li>The booking opens on a short card where you can check the guest in or out straight away.</li>
			</ol>
			<p>A handheld scanner also works with no box open: scanning a booking code anywhere on a staff screen opens that booking. The camera needs your site on a secure (https) address.</p>
			<p>See <a href="bookings.php">Managing bookings</a> for what the scanned booking card shows.</p>

			<figure class="shot narrow" data-shot="dashboard-scan" data-how="#/ with Pro and the booking QR feature on — click Scan in the top bar; the Scan a booking dialog open, camera stopped, the reference field empty">
				<img src="images/dashboard-scan.png" alt="The Scan a booking dialog" loading="lazy">
				<figcaption>Scan a booking: camera, handheld scanner or reference.</figcaption>
			</figure>

			<h2 id="cash-register">Cash register on the dashboard <span class="badge pro">Pro</span></h2>
			<p>With the cash register feature on, staff who use a register see a <strong>Cash register</strong> card under the counters. It shows whether your register is open, since when, and the cash expected in the drawer. See <a href="cash-register.php">Cash register</a>.</p>

			<h2 id="access">Who sees what</h2>
			<p>Each counter, list action and panel follows the staff member's permissions. Someone who may not approve bookings, for example, sees no <strong>Approve</strong> button. The bell is hidden for anyone who may not open the dashboard. See <a href="permissions.php">Permissions</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="new-booking.php">Taking a booking</a></li>
				<li><a href="bookings.php">Managing bookings</a></li>
				<li><a href="payments.php">Payments &amp; invoices</a></li>
				<li><a href="settings.php">Settings</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
