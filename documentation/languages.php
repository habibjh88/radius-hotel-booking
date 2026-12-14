<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Translate Radius Hotel Booking with Loco Translate or translate.wordpress.org, let each staff member pick a language, and translate your room types, rate plans, amenities and floors.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Languages &amp; translation</h1>
			<p class="lead">The plugin is written in English and every word of it can be translated. This page covers the three parts: the plugin's own text, the language each staff member works in, and your hotel's own content such as room names.</p>

			<h2 id="what-gets-translated">What gets translated, and how</h2>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Text</th><th>Examples</th><th>Translated with</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>The plugin's text</strong></td><td>Screens, buttons, the booking form, e-mails, invoices</td><td>Loco Translate or translate.wordpress.org</td></tr>
						<tr><td><strong>Your hotel's content</strong></td><td>Room type names and descriptions, rate plan names, amenities, floors</td><td><span class="path">System → Translations</span> (or Loco Translate)</td></tr>
						<tr><td><strong>Your own settings text</strong></td><td>Payment instructions, house rules, invoice footer</td><td>Typed in your language in Settings</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="translate-the-plugin">Translate the plugin</h2>
			<p>The plugin uses the text domain <code>radius-hotel-booking</code> (Pro: <code>radius-hotel-booking-pro</code>). A French translation is included. For any other language:</p>
			<h3>With Loco Translate</h3>
			<ol class="steps">
				<li>Install and activate the free <strong>Loco Translate</strong> plugin.</li>
				<li>Open <span class="path">Loco Translate → Plugins → Radius Hotel Booking</span>.</li>
				<li>Click <strong>New language</strong>, choose the language, and translate the strings.</li>
				<li>Save. The plugin's screens, booking form, e-mails and documents all pick up the translation.</li>
			</ol>
			<p>Do the same for <strong>Radius Hotel Booking Pro</strong> if you use it.</p>
			<div class="callout tip"><strong>Tip</strong> Loco Translate can save files in more than one place. The plugin reads translations from all of them and uses the newest, so the dashboard and booking form show your latest work wherever it was saved.</div>
			<h3>From translate.wordpress.org</h3>
			<p>The free plugin is on wordpress.org, so volunteers can translate it on translate.wordpress.org. When a language is ready there, WordPress downloads it by itself for sites in that language, with the usual translation updates.</p>

			<h2 id="site-language">Site language and staff language</h2>
			<p>Your website's booking pages use your site language, set in WordPress under <span class="path">Settings → General → Site Language</span>.</p>
			<p>Each staff member can work in their own language. In the dashboard, open the <strong>account menu</strong> (your name, top right) and choose <strong>Language</strong>. The list offers English and every language installed on your site. The page reloads in the language picked.</p>
			<ul>
				<li>The choice is saved as the person's WordPress profile language, so wp-admin follows it too.</li>
				<li>It applies in wp-admin and on the Hotel Dashboard page on your website.</li>
				<li>The <strong>Language</strong> item shows only when at least one language other than English is installed. Install languages under <span class="path">Settings → General → Site Language</span> in WordPress.</li>
			</ul>
			<figure class="shot narrow" data-shot="languages-user-menu" data-how="#/ — the account menu open (top right), Language submenu showing English and French">
				<img src="images/languages-user-menu.png" alt="The Language choice in the account menu" loading="lazy">
				<figcaption>Each staff member picks their language in the account menu.</figcaption>
			</figure>

			<h2 id="content-translations">Translate your room types, rate plans and amenities</h2>
			<p>The names and descriptions you type for your hotel are not part of the plugin, so Loco cannot see them in the usual way. The <strong>Translations</strong> screen lets you translate them into each language installed on your site. Guests then see their language on the room page, the room list and the booking form. Text left untranslated shows as typed.</p>
			<p>What you can translate:</p>
			<ul>
				<li>Room type names, short descriptions and descriptions (basic HTML is allowed in descriptions)</li>
				<li>Rate plan names, tags, policies, and check-in and check-out rules</li>
				<li>Amenity sections and amenities</li>
				<li>Floor names</li>
				<li>Expense category names (Pro)</li>
			</ul>
			<ol class="steps">
				<li>Open <span class="path">System → Translations</span>.</li>
				<li>Pick the <strong>Language</strong> to translate into.</li>
				<li>Use <strong>Show</strong> to list <strong>All</strong> texts or only the ones <strong>Not translated</strong>, and <strong>Search the text</strong> to find one.</li>
				<li>Type the translation under each original text.</li>
				<li>Click <strong>Save translations</strong>.</li>
			</ol>
			<figure class="shot" data-shot="languages-content-translations" data-how="#/translations — the Translations screen with French selected, Room type names and Rate plan names partly translated">
				<img src="images/languages-content-translations.png" alt="The Translations screen" loading="lazy">
				<figcaption>Room type and rate plan names, with their French translations.</figcaption>
			</figure>
			<p>Each text shows under the language it is typed in, already filled in as the original. A badge next to each text shows the language it is typed in. Pick a language tab at the top to translate into it: each box shows the translation saved for that language, or the original text greyed out as a hint while it is empty. The copy button in a box fills it with the original text, to change only the words that differ. The edit forms for room types and rate plans always show the text as you typed it; translations apply only to what guests see.</p>
			<p>If no other language is installed, the screen says so: install a language in WordPress first. Staff need the matching permission to open this screen (see <a href="permissions.php">Permissions</a>).</p>
			<div class="callout">Prefer Loco Translate? Your hotel content also appears there as a second translation set of the plugin, named <code>radius-hotel-booking-content</code>. Translations saved on the Translations screen take priority over Loco's.</div>

			<h3>Which language do guests see?</h3>
			<p>Guests see the language WordPress serves the page in: your site language, or the visitor's language when a multilingual plugin sets it for the page. When a page translator such as GTranslate picks the language in the browser, the plugin follows that choice too (see below).</p>

			<h2 id="page-translators">Page translators (GTranslate, Google Translate)</h2>
			<p>Tools that translate the page in the visitor's browser, such as GTranslate, the Google Translate widget or the browser's own Translate button, work with the booking form and the dashboard. They rewrite the text on screen; the plugin is built to keep working while they do, so prices, availability and the hold countdown keep updating.</p>
			<p>When a visitor picks a language with GTranslate (or the Google Translate widget) and the plugin is translated into that language, the plugin shows its own parts in it with your real translations, not the machine ones:</p>
			<ul>
				<li>the search bar, the booking form, the room and stay cards and the room pages;</li>
				<li>the guest's booking page (the link in their e-mails), with a language switch at the top, and their invoice and receipts;</li>
				<li>the e-mails about a booking made on the website: they are written in the language the guest booked in, whoever sends them later.</li>
			</ul>
			<p>The languages offered are those of the dashboard's <strong>Language</strong> menu. Switching language on the page reloads it in the new language. Bookings made at the front desk use your site language.</p>
			<div class="callout">Using a page cache (Hummingbird, WP Rocket…)? Pages shown in a visitor's chosen language are never cached. For a cached page to never be served in the wrong language, add the cookie <code>googtrans</code> to your cache's cookie exclusions.</div>
			<p>Without a translation of the plugin for that language, these tools translate by machine and only what is on screen; e-mails, invoices and PDF documents then stay in your site language. Translate the plugin with Loco Translate and your content on the Translations screen.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="settings.php">Settings</a></li>
				<li><a href="rooms.php">Rooms &amp; floors</a></li>
				<li><a href="rate-plans.php">Rate plans</a></li>
				<li><a href="faq.php">FAQ &amp; troubleshooting</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
