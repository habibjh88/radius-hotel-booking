<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Export bookings and the guest list to spreadsheet files, keep them in the file library, restore bookings from an export, and schedule exports with Pro.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Exports &amp; archiving</h1>
			<p class="lead">Make spreadsheet files of your bookings and guests, keep them in a protected file library, and restore bookings from them if needed.</p>

			<div class="callout pro"><strong>Pro</strong> adds Excel (XLSX) files and scheduled exports, made on their own every week or month. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="open">Open the Exports screen</h2>
			<p>Open <span class="path">Exports</span> in the dashboard menu. The screen has three parts: <strong>New export</strong> to make a file, <strong>Restore bookings</strong>, and the <strong>File library</strong> with every file made.</p>
			<p>Export files hold every guest's identity document, so Exports is locked for staff roles by default. Administrators always have access. Under <span class="path">Permissions</span>, you can open these one by one for a role:</p>
			<ul>
				<li><strong>Exports</strong>: open the screen.</li>
				<li><strong>Generate an export</strong>: make files.</li>
				<li><strong>Download an export</strong>: download files from the library.</li>
				<li><strong>Delete an export</strong>: delete files.</li>
				<li><strong>Restore bookings from an export file</strong>.</li>
			</ul>
			<p>Each export, download and deletion is recorded for the activity log (stored with Pro's <a href="activity-log.php">Activity log</a>).</p>

			<h2 id="new-export">Make an export</h2>
			<ol class="steps">
				<li>Under <strong>New export</strong>, choose the <strong>Contents</strong>: <strong>Bookings</strong> or <strong>Guests</strong>.</li>
				<li>Choose the <strong>Format</strong>: CSV, or with Pro, Excel.</li>
				<li>For bookings, choose the <strong>Period</strong> and what the dates mean: <strong>Arrival date</strong> (stays starting in the period) or <strong>Booking date</strong> (bookings taken in the period). The guest list has no period: it is always the whole list.</li>
				<li>Click <strong>Make the file</strong>. A message such as "bookings-2026-11-01-2026-11-30.csv is ready: 142 rows." confirms it, and the file appears in the library.</li>
			</ol>
			<figure class="shot" data-shot="exports-screen" data-how="#/exports — New export with Bookings, CSV and last month by arrival date chosen; the File library below with three files (two bookings exports, one guests export)">
				<img src="images/exports-screen.png" alt="The Exports screen" loading="lazy">
				<figcaption>The Exports screen: make a file, then find it in the library.</figcaption>
			</figure>

			<h3 id="bookings-file">What the bookings file holds</h3>
			<p>One row per booked room, with every status included: cancelled, declined and no-show rooms too. Each row carries the booking, the guest (name, contact, identity document), the room, the rate plan, the stay, the price and the payment summary. There is no row limit: a file holds every booking of the period, however many.</p>

			<h3 id="guests-file">What the guests file holds</h3>
			<p>The whole guest list, oldest first: reference, name, phone, e-mail, identity document type and number, standing and ban reason, number of stays, last stay, website account and the date the guest was added.</p>

			<h3 id="csv">CSV files</h3>
			<p>CSV files open in Excel with accents intact. Text that starts like a formula (<code>=</code>, <code>+</code>, <code>-</code>, <code>@</code>) is written as plain text, so a spreadsheet never runs it.</p>
			<p>Set the column separator under <span class="path">Settings → Exports</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Options</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Column separator</strong></td>
							<td><strong>Comma ( , )</strong> or <strong>Semicolon ( ; )</strong>. Excel in some languages, such as French, expects a semicolon; most other spreadsheets expect a comma.</td>
							<td>Comma</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>The separator is used by every CSV file made on this screen from then on, scheduled ones included. Files already made keep theirs. Report exports (the <strong>Export</strong> button on Reports) always use a comma.</p>

			<h2 id="library">The file library</h2>
			<p>The <strong>File library</strong> lists every file made, newest first, with when it was made, its contents, period, format, number of rows, size and who made it (or <strong>Scheduled</strong>). Each file has:</p>
			<ul>
				<li><strong>Download</strong>, when your role may download exports.</li>
				<li><strong>Delete</strong>, after you confirm. Only the file goes: the bookings and guests it copied stay in the system.</li>
				<li><strong>Restore</strong>, in the row's menu, to send a bookings file to the restore panel (see below).</li>
			</ul>
			<p>Files are stored in a protected folder with random names, and are served only to signed-in staff with the right access. Delete files you no longer need, and keep downloaded copies safe: they hold guests' identity documents.</p>
			<div class="callout warn"><strong>Important</strong> On an nginx server, the folder's <code>.htaccess</code> protection does not apply. Ask your host to deny direct access to <code>wp-content/uploads/radius-hotel-booking/</code>, or set <code>RTBP_PROTECTED_DIR</code> in <code>wp-config.php</code> to a folder outside the website.</div>

			<h2 id="restore">Restore bookings from an export</h2>
			<p><strong>Restore bookings</strong> reads a bookings export (CSV) and re-creates the bookings in it that are no longer on the site, for example after the site was put back to an older server backup. Bookings already on the site are never changed, so the same file can be restored twice safely.</p>
			<ol class="steps">
				<li>Click <strong>Choose a CSV file</strong> and pick a bookings export made by Exports (at most 50 MB, or less if your host's upload limit is lower). Or choose <strong>Restore</strong> on a file in the library.</li>
				<li>Click <strong>Preview</strong>. Each booking is listed as <strong>Will be restored</strong>, <strong>Already on the site</strong> or <strong>Cannot be restored</strong>, with the reason, such as a room that is now taken.</li>
				<li>Click <strong>Restore</strong>. A large file is restored in short batches with a progress bar. Keep the page open until it says <strong>Restore finished.</strong></li>
			</ol>
			<p><strong>Stop after this batch</strong> ends the run safely. To carry on, preview the same file again and restore: bookings already back are skipped.</p>
			<p>A restored booking keeps its reference, its original price and the amount paid. Ended stays come back as checked out; cancelled, declined and no-show rooms come back cancelled with their reason. A room already taken at that time is refused, never double-booked.</p>
			<div class="callout">Restoring is not a full backup: notes and documents are not in an export file. Keep a server backup as well (see below).</div>

			<h2 id="excel">Excel files <span class="badge pro">Pro</span></h2>
			<p>With <strong>Advanced exports and archiving</strong> (or <strong>Advanced reports</strong>) switched on, <strong>Excel (XLSX)</strong> appears as a format next to CSV. Excel files are written row by row, so large exports work as well as small ones. They need the PHP <code>zip</code> extension on your server.</p>

			<h2 id="scheduled">Scheduled exports <span class="badge pro">Pro</span></h2>
			<p>With <strong>Advanced exports and archiving</strong> on, a <strong>Scheduled exports</strong> panel makes files on its own, into the library, marked <strong>Scheduled</strong>.</p>
			<ol class="steps">
				<li>Click <strong>New scheduled export</strong>.</li>
				<li>Choose the <strong>Contents</strong>, <strong>How often</strong> (<strong>Weekly</strong> on a day of the week, or <strong>Monthly</strong> on a <strong>Day of the month</strong> from 1 to 28), the <strong>Time</strong>, <strong>Bookings by</strong> (arrival or booking date) and the <strong>File format</strong>.</li>
				<li>Click <strong>Save</strong>.</li>
			</ol>
			<ul>
				<li>A weekly export covers the previous full week, Monday to Sunday. A monthly export covers the previous calendar month. A guest list export is always the whole list.</li>
				<li>Each schedule shows its <strong>Next</strong> and <strong>Last</strong> run, and <strong>Last run failed</strong> when something went wrong. A failed run does not stop the next one.</li>
				<li>Use the switch to pause a schedule, <strong>Edit</strong> to change it, or <strong>Remove</strong> to delete it. Files it already made stay in the library.</li>
				<li>You can have up to 10 scheduled exports. Times are the hotel's time zone.</li>
			</ul>
			<p>Scheduled exports are checked every 15 minutes by the WordPress scheduler, which runs when someone visits the site. On a quiet site, a file may be made a little after its time.</p>
			<figure class="shot" data-shot="exports-scheduled" data-how="#/exports with Pro — the Scheduled exports panel with two schedules (weekly bookings CSV on Monday 06:00, monthly guests XLSX on day 1), showing Next and Last runs">
				<img src="images/exports-scheduled.png" alt="Scheduled exports" loading="lazy">
				<figcaption>Scheduled exports, each with its next run.</figcaption>
			</figure>

			<h2 id="archiving">Archiving old bookings</h2>
			<p>Bookings are never deleted from the Exports screen, in Free or Pro. To archive a period, make a bookings export for it (or let a monthly schedule do it), download the file and keep it somewhere safe. The bookings stay in the system, so reports and guest histories stay complete.</p>

			<h2 id="backup">Exports are not a site backup</h2>
			<p>An export is a copy of your data for records, accountants or spreadsheets. To recover from a failure, you need a regular server backup (from your host or a backup plugin) that includes:</p>
			<ol>
				<li>The whole WordPress database, which holds the plugin's tables (their names contain <code>radius_hotel_booking_</code>): bookings, guests, payments, invoices, rooms and settings.</li>
				<li>The protected files folder, <code>wp-content/uploads/radius-hotel-booking/</code> (or the folder set in <code>RTBP_PROTECTED_DIR</code>): export files and generated documents.</li>
				<li><code>wp-config.php</code> and the rest of <code>wp-content</code>, as for any WordPress site.</li>
			</ol>
			<p>Restore the database and the files from the same backup date, so they match. Keep at least one copy away from the server.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="reports.php">Reports</a>: export a report's figures.</li>
				<li><a href="permissions.php">Permissions</a>: who may export.</li>
				<li><a href="guests.php">Guests</a>: export or erase one guest's personal data.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
