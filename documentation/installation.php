<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Requirements, installing Radius Hotel Booking and Pro, what activation sets up, updating, uninstalling and multisite.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Installation</h1>
			<p class="lead">Install the free plugin, add Pro if you have it, and know what the plugin sets up on your site, how it updates and what happens to your data when you remove it.</p>

			<div class="callout pro"><strong>Pro</strong> is a second plugin installed next to the free one. It needs the free plugin to be active. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="requirements">Requirements</h2>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th></th><th>Radius Hotel Booking</th><th>Radius Hotel Booking Pro</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>WordPress</strong></td><td>6.2 or later</td><td>6.5 or later</td></tr>
						<tr><td><strong>PHP</strong></td><td>8.0 or later</td><td>8.0 or later</td></tr>
						<tr><td><strong>Database</strong></td><td colspan="2">MySQL or MariaDB with InnoDB tables (the WordPress default)</td></tr>
						<tr><td><strong>Other plugins</strong></td><td>None. WooCommerce is not needed.</td><td>Radius Hotel Booking, active</td></tr>
					</tbody>
				</table>
			</div>
			<p>The plugin works out every stay window in your site's time zone. Before you take bookings, open <span class="path">Settings → General</span> in WordPress and choose your <strong>city</strong> as the time zone, not a fixed offset such as "UTC+1". A fixed offset ignores daylight saving, so arrival times would be an hour off for half the year. While the time zone is a fixed offset, administrators see a warning on the plugin's dashboard with a <strong>Choose the time zone</strong> link.</p>

			<h2 id="install-free">Install the free plugin</h2>
			<p>From wordpress.org:</p>
			<ol class="steps">
				<li>In wp-admin, open <span class="path">Plugins → Add New Plugin</span>.</li>
				<li>Search for <strong>Radius Hotel Booking</strong>, then click <strong>Install Now</strong>.</li>
				<li>Click <strong>Activate</strong>.</li>
			</ol>
			<p>From a zip file:</p>
			<ol class="steps">
				<li>Open <span class="path">Plugins → Add New Plugin</span> and click <strong>Upload Plugin</strong>.</li>
				<li>Choose the zip file, click <strong>Install Now</strong>, then <strong>Activate Plugin</strong>.</li>
			</ol>
			<p>After activation, WordPress takes you straight to the plugin's dashboard, where a <strong>Get your hotel ready</strong> checklist lists the first steps. The <a href="quick-start.php">Quick start</a> walks through them.</p>

			<figure class="shot" data-shot="installation-setup-checklist" data-how="#/ — the Get your hotel ready checklist on the demo dashboard, all five steps done (a fresh install shows the same list with no step ticked)">
				<img src="images/installation-setup-checklist.png" alt="The Get your hotel ready checklist on the dashboard" loading="lazy">
				<figcaption>The setup checklist on the dashboard, here with every step done.</figcaption>
			</figure>

			<h2 id="install-pro">Install Pro <span class="badge pro">Pro</span></h2>
			<ol class="steps">
				<li>Make sure <strong>Radius Hotel Booking</strong> (free) is installed and active.</li>
				<li>Open <span class="path">Plugins → Add New Plugin → Upload Plugin</span> and upload the Pro zip file you received.</li>
				<li>Click <strong>Activate Plugin</strong>.</li>
				<li>Open <span class="path">Radius Hotel Booking → Settings → Pro features</span> and switch on the features you want. See <a href="pro-features.php">Pro features switches</a>.</li>
			</ol>
			<p>Pro declares the free plugin as a required plugin, so WordPress does not let you activate Pro until the free plugin is active. If the free plugin is missing, inactive or older than Pro supports, Pro loads nothing at all and shows administrators the notice <em>"Radius Hotel Booking Pro needs Radius Hotel Booking … or later to be installed and active."</em> Nothing breaks, and your Pro data stays in the database.</p>

			<h2 id="what-activation-creates">What activation sets up</h2>
			<p>Activating the free plugin prepares everything it needs. Nothing in your theme or other plugins is changed.</p>
			<ul>
				<li><strong>Database tables.</strong> The plugin keeps rooms, rate plans, bookings, guests, payments, invoices and holds in its own tables, named with the prefix <code>radius_hotel_booking_</code> after your WordPress table prefix. Pro adds its own tables with the same prefix.</li>
				<li><strong>Three rate plans</strong> to start from: <strong>Half Day</strong> (08:30–17:00), <strong>Overnight</strong> (20:00–08:00) and <strong>24 Hours Flexible</strong>. Rename, change or delete them under <span class="path">Hotel setup → Rate plans</span>.</li>
				<li><strong>Two pages.</strong> <strong>Hotel Dashboard</strong>, with the <code>[rtbp_dashboard]</code> shortcode, where staff can use the dashboard on your website; and <strong>Book a room</strong>, with the <code>[rtbp_booking]</code> shortcode, where guests book. If you delete either page, it is created again the next time the plugin is activated or upgrades its database.</li>
				<li><strong>Roles.</strong> <strong>Manager - RHB</strong> and <strong>Staff - RHB</strong> for your team, and <strong>Guest - RHB</strong> for guests who create an account on your website. Guest accounts can only read; they never get access to the dashboard. See <a href="permissions.php">Permissions</a>.</li>
				<li><strong>A protected folder</strong> in your uploads folder (<code>uploads/radius-hotel-booking</code>) for documents staff upload. Its files are served only to staff who may see them.</li>
				<li><strong>Scheduled jobs</strong> on WP-Cron, for example clearing expired room holds every 5 minutes.</li>
			</ul>
			<div class="callout tip"><strong>Tip</strong> WP-Cron runs only when someone visits the site. On a quiet site, ask your host to call <code>wp-cron.php</code> from a real server cron job so scheduled work runs on time.</div>
			<div class="callout">On nginx, the protected folder can be reached directly unless your host blocks it. Add <code>define( 'RTBP_PROTECTED_DIR', '/path/outside/the/web/root' );</code> to <code>wp-config.php</code> to keep uploaded documents outside the public folder.</div>

			<h2 id="where-to-find-it">Where to find it</h2>
			<h3>In wp-admin</h3>
			<p>The plugin adds a <strong>Radius Hotel Booking</strong> menu with <strong>Dashboard</strong>, <strong>Bookings</strong>, <strong>Availability</strong>, <strong>Guests</strong>, <strong>Rooms &amp; floors</strong> and <strong>Settings</strong>. Each opens the same app, which has its own sidebar with every screen grouped by task. Staff see only the screens their role may open.</p>
			<figure class="shot" data-shot="installation-admin-menu" data-how="wp-admin with the Radius Hotel Booking menu expanded in the WordPress sidebar, dashboard (#/) open">
				<img src="images/installation-admin-menu.png" alt="The Radius Hotel Booking menu in wp-admin" loading="lazy">
				<figcaption>The plugin's menu in wp-admin and the dashboard app.</figcaption>
			</figure>

			<h3>On your website: the Hotel Dashboard page</h3>
			<p>Staff can also work from the <strong>Hotel Dashboard</strong> page, without going into wp-admin. A visitor who is not signed in sees a sign-in form. A signed-in user without dashboard access sees a "no access" message. Staff see the same app as in wp-admin. The page uses its own full-screen layout, not your theme's, and is kept out of page caches so one person's dashboard is never shown to another.</p>
			<figure class="shot" data-shot="installation-hotel-dashboard-signin" data-how="front end: the Hotel Dashboard page (/hotel-dashboard/) while logged out, showing the sign-in form">
				<img src="images/installation-hotel-dashboard-signin.png" alt="The sign-in form of the Hotel Dashboard page" loading="lazy">
				<figcaption>The Hotel Dashboard page asks staff to sign in with their WordPress account.</figcaption>
			</figure>

			<h2 id="updating">Updating</h2>
			<p>Update the free plugin from <span class="path">Dashboard → Updates</span> or the Plugins screen, like any wordpress.org plugin. To update Pro, upload the new Pro zip from <span class="path">Plugins → Add New Plugin → Upload Plugin</span>; WordPress offers to replace the installed version. Update the free plugin first when both have a new version.</p>
			<p>When an update changes the database, the plugin upgrades its tables by itself on the first page load after the update, on the front end too. You do not need to deactivate or reactivate anything. Your bookings and settings are kept.</p>

			<h2 id="deactivating">Deactivating</h2>
			<p>Deactivating the plugin stops its scheduled jobs and hides its screens. It never deletes data. Activate it again and everything is back as it was.</p>

			<h2 id="uninstalling">Uninstalling and your data</h2>
			<p>Deleting the plugin from the Plugins screen removes its code only. Bookings, guests, rooms, payments, settings and files stay in the database and come back when you install the plugin again. This protects your records if you delete the plugin to reinstall it.</p>
			<p>To erase everything when the plugin is deleted, add this line to <code>wp-config.php</code>, above the line <em>"That's all, stop editing!"</em>, before you delete the plugin:</p>
			<pre><code>define( 'RTBP_REMOVE_ALL_DATA', true );</code></pre>
			<p>With that line in place, deleting the free plugin removes, on every site:</p>
			<ul>
				<li>every table that starts with the plugin's prefix, including Pro's tables;</li>
				<li>every <code>rtbp_</code> option and temporary value;</li>
				<li>the pages the plugin created, such as Hotel Dashboard;</li>
				<li>the plugin's roles, and its capabilities on every other role;</li>
				<li>the protected files folder in uploads (a folder set with <code>RTBP_PROTECTED_DIR</code> is left alone);</li>
				<li>the content translation template it wrote. Translation files you saved with Loco Translate are kept.</li>
			</ul>
			<div class="callout warn"><strong>Important</strong> Full removal cannot be undone. Export what you need first (see <a href="exports.php">Exports &amp; archiving</a>). It is a line in <code>wp-config.php</code> rather than a setting on purpose, so nobody can switch it on by accident. <span class="path">Settings → General → Uninstall</span> shows whether it is on for your site.</div>
			<p>Deleting Pro on its own removes Pro's code only; its data stays until the free plugin is deleted with full removal on.</p>

			<h2 id="multisite">Multisite</h2>
			<p>The plugin works on WordPress multisite. Each site has its own tables, settings, rooms and bookings.</p>
			<ul>
				<li><strong>Activate on one site</strong> to use it there only.</li>
				<li><strong>Network activate</strong> to set it up on every site at once. Sites created later are set up automatically while the plugin stays network active.</li>
				<li>On uninstall with <code>RTBP_REMOVE_ALL_DATA</code>, the data of every site in the network is removed.</li>
			</ul>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="quick-start.php">Quick start</a></li>
				<li><a href="settings.php">Settings</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
				<li><a href="permissions.php">Permissions</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
