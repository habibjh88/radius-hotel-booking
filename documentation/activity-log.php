<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'See who did what in the hotel dashboard, when and from which device, check that the log was not altered, and archive it.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Activity log <span class="badge pro">Pro</span></h1>
			<p class="lead">Every action in the hotel dashboard is recorded: who did it, when, from which device, and what changed. Entries cannot be edited or deleted from the dashboard, and you can prove the log was not altered.</p>

			<div class="callout">The log comes with the <strong>Activity log</strong> feature, which is on by default (<span class="path">Settings → Pro features</span>). Without it, nothing is stored.</div>

			<h2 id="what-is-recorded">What is recorded</h2>
			<p>Each entry holds:</p>
			<ul>
				<li><strong>Who</strong>: the staff member's name and role at the time. Events recorded with nobody signed in show "Nobody signed in".</li>
				<li><strong>When</strong>: date and time.</li>
				<li><strong>Record</strong>: what it touched, for example a booking, a guest or a room.</li>
				<li><strong>IP address</strong> and <strong>Device</strong>: the device and browser, for example "iPhone · iOS · Safari".</li>
				<li><strong>What changed</strong>: the fields that changed, with their value before and after. Passwords, PINs and similar secrets are never shown; the log only says they changed.</li>
			</ul>
			<p>Entries come in kinds, which you can filter on:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Kind</th><th>Examples</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Data changes</strong></td><td>A booking approved or cancelled, a guest edited, a room added</td></tr>
						<tr><td><strong>Page views</strong></td><td>Which screens staff open</td></tr>
						<tr><td><strong>Sign-in</strong></td><td>Staff signing in and out, failed sign-ins on a staff login</td></tr>
						<tr><td><strong>Payments</strong></td><td>Payments recorded, voided or changed</td></tr>
						<tr><td><strong>Permissions</strong></td><td>Permission changes, access roles, overrides reset, passcode settings</td></tr>
						<tr><td><strong>Security</strong></td><td>A locked page or action tried, a wrong PIN, a PIN lockout</td></tr>
						<tr><td><strong>System</strong></td><td>Settings changes, archives</td></tr>
					</tbody>
				</table>
			</div>
			<p>Repeated views of the same screen by the same person within 15 minutes become one line marked <strong>×N</strong>, so page views do not flood the log. Data changes are never grouped.</p>

			<h2 id="log-screen">The Activity log screen</h2>
			<p>Open <span class="path">Reports &amp; data → Activity log</span>. Entries are listed newest first, 25 to a page, with <strong>Newer</strong> and <strong>Older</strong> to move between pages. An entry with before/after values carries a <strong>Changes</strong> badge.</p>
			<figure class="shot" data-shot="activity-log-list" data-how="#/activity — filtered to Daniel Reed: entries of mixed kinds (page views, cash register, payments, receipts, bookings), a page-view row with ×N and rows with a Changes badge">
				<img src="images/activity-log-list.png" alt="The Activity log screen" loading="lazy">
				<figcaption>Who did what, when, and from which device.</figcaption>
			</figure>

			<h3 id="filters">Filter and search</h3>
			<ul>
				<li><strong>Staff</strong>: one person, or <strong>All staff</strong>.</li>
				<li><strong>Dates</strong>: a from and to date.</li>
				<li><strong>Kind</strong>: one of the kinds above, or <strong>All kinds</strong>.</li>
				<li><strong>Action</strong>: one specific action, such as cancelling a booking, or <strong>All actions</strong>.</li>
				<li><strong>Search the log</strong>: words in the description, the record or the person's name.</li>
			</ul>

			<h3 id="entry-detail">Entry details</h3>
			<p>Click an entry to see everything recorded: <strong>Who</strong>, <strong>When</strong>, <strong>Record</strong>, <strong>IP address</strong>, <strong>Device</strong>, how often it was <strong>Repeated</strong>, and <strong>What changed</strong> as a table of field, before and after.</p>
			<figure class="shot narrow" data-shot="activity-log-entry" data-how="#/activity — click an entry where a booking total changed: the details dialog showing Who, When, IP address, Device and the What changed table">
				<img src="images/activity-log-entry.png" alt="An activity log entry with before and after values" loading="lazy">
				<figcaption>Before and after values for one change.</figcaption>
			</figure>

			<h3 id="history">History on each record</h3>
			<p>Bookings and guests get a <strong>History</strong> panel, and other records (rooms, rate plans, employees…) show their history in their notes and history area. It lists the entries for that record only. People who may not open the record's page do not see its history.</p>

			<h3 id="who-sees-it">Who can see the log</h3>
			<p>The <strong>Activity log</strong> page starts <strong>Locked</strong> for staff, and <strong>Archive the activity log</strong> starts on <strong>Passcode</strong>. Change them under <a href="permissions.php">Permissions</a>. Someone trying to open the log without access is itself recorded.</p>

			<h2 id="tamper-evidence">Tamper evidence</h2>
			<p>Every entry is sealed with a code computed from its own contents and the entry before it, using a secret key. Changing an entry, removing one from the middle or the end, or adding a fake one breaks the chain. The dashboard has no way to edit or delete entries.</p>
			<p>To check the log, run this WP-CLI command on the server:</p>
			<pre><code>wp radius-hotel-booking log:verify</code></pre>
			<p>When everything is in place it reports "Chain intact" with the number of entries. Otherwise it lists each broken entry and why ("contents changed", or "a row before it was removed or inserted"), plus warnings such as "The newest entries are missing", and ends with an error. Add <code>--show=&lt;n&gt;</code> to list more or fewer broken entries (20 by default).</p>

			<h3 id="key-file">Back up the log key</h3>
			<p>The secret key lives outside the database, so someone who can only edit tables cannot reseal the log. By default it is a file named <code>.activity-log-key</code>, created on first use in the plugin's protected storage folder (<code>wp-content/uploads/radius-hotel-booking/</code>, or the folder set with <code>RTBP_PROTECTED_DIR</code>). You can instead define the key yourself as <code>RTBP_PRO_LOG_KEY</code> in <code>wp-config.php</code>.</p>
			<div class="callout warn"><strong>Important</strong> Back up the key file with your site, and keep it when you move the site. If the key is lost or changed, the existing log can no longer be verified. Do not reset it to "fix" a warning.</div>

			<h2 id="archives">Archives</h2>
			<p>An archive writes the log to two files: a <strong>CSV</strong> to open in a spreadsheet, and a <strong>JSON</strong> file with every entry and its seal, for verification. Each archive covers every entry since the previous one. The files are kept in protected storage and can only be downloaded by people allowed to archive the log; every download is recorded.</p>

			<h3 id="archive-on-demand">Archive now</h3>
			<ol class="steps">
				<li>On the Activity log screen, click <strong>Archives</strong>. The <strong>Log archives</strong> window lists past archives, their date range and number of entries, and the next automatic archive date.</li>
				<li>Optionally switch on <strong>Remove the archived entries after checking the file</strong>.</li>
				<li>Click <strong>Archive now</strong>, and confirm with your PIN if asked.</li>
				<li>Download the archive with <strong>CSV</strong> or <strong>JSON</strong>.</li>
			</ol>
			<figure class="shot narrow" data-shot="activity-log-archives" data-how="#/activity — click Archives: the Log archives dialog before the first archive, with the next automatic archive date and the Archive now button">
				<img src="images/activity-log-archives.png" alt="The Log archives window" loading="lazy">
				<figcaption>The archives window, before the first archive.</figcaption>
			</figure>

			<h3 id="automatic-archives">Automatic archives and removal</h3>
			<p>Under <span class="path">Settings → Activity log</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Archive every (months)</strong></td><td>1, 2, 3, 6, 12 or 24 months, or <strong>Off</strong>.</td><td>12</td></tr>
						<tr><td><strong>Remove archived entries</strong></td><td>After each archive, entries are removed from the database once the file has been checked.</td><td>Off</td></tr>
						<tr><td><strong>Record page views</strong></td><td>Record which screens staff open.</td><td>On</td></tr>
						<tr><td><strong>Group repeated views within</strong></td><td>Seconds within which repeated views of one screen become one line.</td><td>900 (15 minutes)</td></tr>
					</tbody>
				</table>
			</div>
			<p>Removal is careful on purpose. Before deleting anything, the plugin checks the archive file has not changed, re-checks the seals inside it, and compares it entry by entry with the database. Only entries that match the file exactly are removed, oldest archive first, and the chain is re-anchored so <code>log:verify</code> still reports the remaining log as intact. If a check fails, nothing is removed and the archive window says why.</p>
			<p>Changing these settings needs the <strong>Archive the activity log</strong> permission, because they can switch on removal.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="access-roles.php">Access roles &amp; PINs</a></li>
				<li><a href="exports.php">Exports &amp; archiving</a></li>
				<li><a href="developers.php">Developers</a>: WP-CLI commands</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
