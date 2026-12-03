<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Every shortcode, block and Elementor widget of Radius Hotel Booking, with all their options and defaults.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Shortcodes, blocks &amp; widgets</h1>
			<p class="lead">A reference of everything you can place on your website pages: the booking form, the search bar, the room type cards and the staff dashboard, with every option.</p>

			<h2 id="overview">Overview</h2>
			<p>Each guest-facing piece comes three ways: a shortcode, a block for the block editor and an Elementor widget. All three render the same template, so they look and behave the same.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Shortcode</th><th>Block</th><th>Elementor widget</th><th>What it shows</th></tr>
					</thead>
					<tbody>
						<tr><td><code>[rtbp_search]</code></td><td>Hotel search bar</td><td>Hotel search bar</td><td>Arrival, departure and guests in one bar, sending guests to the booking page.</td></tr>
						<tr><td><code>[rtbp_booking]</code></td><td>Hotel booking</td><td>Hotel booking</td><td>The full guest booking flow: rates, room choice, guest details and confirmation.</td></tr>
						<tr><td><code>[rtbp_rooms]</code></td><td>Hotel room types</td><td>Hotel room types</td><td>Your room types as cards with photo, guests, beds and "from" price.</td></tr>
						<tr><td><code>[rtbp_dashboard]</code></td><td>—</td><td>—</td><td>The staff dashboard on a page of your site.</td></tr>
					</tbody>
				</table>
			</div>
			<p>The blocks and widgets are in the <strong>Radius Hotel Booking</strong> category. Their options are in the block's settings sidebar or the widget's <strong>Content</strong> panel.</p>

			<h2 id="builder">The Shortcodes screen</h2>
			<p>Open <span class="path">Shortcodes</span> in the dashboard menu (under System). Every shortcode of the plugin, and of any add-on, is listed with what it shows and the block and widget that do the same.</p>
			<ol class="steps">
				<li>Find the shortcode you need, for example <strong>Hotel booking</strong>.</li>
				<li>Under <strong>Build your shortcode</strong>, choose its options. Options that do not apply are hidden; <strong>Button text</strong> only shows when the form opens in a popup.</li>
				<li>Click <strong>Copy</strong>. The shortcode, with your options, is copied.</li>
				<li>Paste it into a Shortcode block, the classic editor or an Elementor Shortcode widget.</li>
			</ol>
			<p>The builder remembers your last choices in this browser. <strong>Reset to defaults</strong> brings the options back to where they started.</p>

			<figure class="shot" data-shot="shortcodes-builder" data-how="#/shortcodes — the Hotel booking card with Build your shortcode open, Layout set to Steps and Display set to In a popup, so Button text shows">
				<img src="images/shortcodes-builder.png" alt="The Shortcodes screen with the builder" loading="lazy">
				<figcaption>Build a shortcode with its options and copy it.</figcaption>
			</figure>

			<h2 id="rtbp-booking">Hotel booking: <code>[rtbp_booking]</code></h2>
			<p>The guest booking flow. Put it on one page and choose that page as <strong>Booking page</strong> under <span class="path">Settings → Public booking</span>. See <a href="website-booking.php">Online booking</a> for what guests see.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Attribute</th><th>Option</th><th>Values</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><code>layout</code></td>
							<td>Layout</td>
							<td><code>steps</code>: Steps (one step at a time)<br><code>onepage</code>: One page (everything on one page)</td>
							<td><code>onepage</code></td>
						</tr>
						<tr>
							<td><code>display</code></td>
							<td>Display</td>
							<td><code>inline</code>: On the page<br><code>modal</code>: In a popup, opened by a button</td>
							<td><code>inline</code></td>
						</tr>
						<tr>
							<td><code>button_text</code></td>
							<td>Button text</td>
							<td>Any text. Used only with <code>display="modal"</code>.</td>
							<td>Empty, which shows "Book now"</td>
						</tr>
						<tr>
							<td><code>room_details</code></td>
							<td>Room details</td>
							<td><code>page</code>: Its own page<br><code>popup</code>: A popup, without leaving the form</td>
							<td><code>popup</code></td>
						</tr>
						<tr>
							<td><code>room_card</code></td>
							<td>Room type design</td>
							<td><code>classic</code>: Classic (rates in rows under the room)<br><code>split</code>: Split (room on the left, rate cards on the right)</td>
							<td><code>split</code></td>
						</tr>
						<tr>
							<td><code>rates_shown</code></td>
							<td>Rates shown first</td>
							<td>A number from 0 to 50: the rates per room type before <strong>Show more rates</strong>. <code>0</code> shows them all, without the button.</td>
							<td><code>2</code></td>
						</tr>
						<tr>
							<td><code>price_breakdown</code></td>
							<td>Price breakdown</td>
							<td><code>yes</code>: an info icon next to the price opens how it is made (the stay, any discount and the total)<br><code>no</code>: price only</td>
							<td><code>yes</code></td>
						</tr>
						<tr>
							<td><code>room_counts</code></td>
							<td>Rooms left</td>
							<td><code>yes</code>: show how many rooms are available on each room type's photo and free under each price<br><code>no</code>: hide</td>
							<td><code>yes</code></td>
						</tr>
						<tr>
							<td><code>express</code></td>
							<td>Express booking</td>
							<td>Empty: as in Settings → Guest accounts<br><code>yes</code> (or <code>1</code>): show Express booking on this form, even when the setting is off<br><code>no</code> (or <code>0</code>): hide it on this form, even when the setting is on</td>
							<td>Empty</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>Example: <code>[rtbp_booking layout="steps" display="modal" button_text="Book your room"]</code></p>
			<div class="callout"><strong>Starting values differ.</strong> The defaults above apply when an attribute is left out of the shortcode. The Shortcodes screen builder starts <strong>Rates shown first</strong> at 0 (all rates) and <strong>Rooms left</strong> at <strong>Hide</strong>; the block and the widget start <strong>Rates shown first</strong> at 2 and <strong>Rooms left</strong> off. Set the option you want and all three behave the same.</div>
			<p>A page just for returning guests: <code>[rtbp_booking express="yes"]</code>. Your other booking pages can use <code>express="no"</code>, so Express booking shows only where you want it.</p>
			<div class="callout tip"><strong>Tip</strong> With <code>display="modal"</code>, any link to <code>#rtbp-booking</code> on the same page also opens the form, for example a menu item or a button in your hero section.</div>
			<h3 id="booking-block-widget">Block and widget</h3>
			<p>The <strong>Hotel booking</strong> block and widget have the same options under the same names: Layout, Display, Button text (shown for a popup only), Room details, Room type design, Rates shown first (the block's slider goes from 0 to 20), Price breakdown and Rooms left (switches).</p>

			<h2 id="rtbp-search">Hotel search bar: <code>[rtbp_search]</code></h2>
			<p>Arrival, departure and guests in one bar. Place it on the home page or any page. <strong>Find a room</strong> sends the guest to the booking page with their dates; with no booking page chosen, it stays on the current page.</p>
			<p>It has no attributes. What it asks is set under <span class="path">Settings → Public booking</span>:</p>
			<ul>
				<li><strong>Adults preselected</strong>: the starting number of adults (2).</li>
				<li><strong>Ask how many rooms</strong>: adds a rooms field (off).</li>
				<li><strong>Ask for children</strong>: adds a children field (on).</li>
			</ul>
			<p>The dates offered follow your booking window and same-day rules. The bar also works before the page's scripts load, as a plain form.</p>

			<h2 id="rtbp-rooms">Room types: <code>[rtbp_rooms]</code></h2>
			<p>Your room types as cards, with photo, guests, beds and the "from" price, linking to each room type page (<strong>Details</strong>) and to booking (<strong>Book now</strong>). Only active room types are shown, in your catalogue order.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Attribute</th><th>Option</th><th>Values</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><code>layout</code></td>
							<td>Layout</td>
							<td><code>grid</code>: Grid<br><code>list</code>: List</td>
							<td><code>grid</code></td>
						</tr>
						<tr>
							<td><code>columns</code></td>
							<td>Columns</td>
							<td><code>2</code>, <code>3</code> or <code>4</code>. Grid only; on phones the cards stack in one column.</td>
							<td><code>3</code></td>
						</tr>
						<tr>
							<td><code>limit</code></td>
							<td>Limit</td>
							<td>How many room types to show. <code>0</code> shows them all.</td>
							<td><code>0</code></td>
						</tr>
						<tr>
							<td><code>show_count</code></td>
							<td>Number of rooms</td>
							<td><code>yes</code>: Show on the photo<br><code>no</code>: Hide</td>
							<td><code>no</code></td>
						</tr>
						<tr>
							<td><code>ids</code></td>
							<td>Room types</td>
							<td>Room type IDs, separated by commas, for example <code>ids="3,5"</code>. In the builder, tick the room types by name.</td>
							<td>Empty: every active room type</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>Example: <code>[rtbp_rooms layout="grid" columns="2" limit="4" show_count="yes"]</code></p>
			<h3 id="rooms-block-widget">Block and widget</h3>
			<p>The <strong>Hotel room types</strong> block and widget offer Layout, Columns (grid only), Limit and <strong>Show the number of rooms</strong>. To show only some room types, use the shortcode with <code>ids</code>.</p>

			<figure class="shot" data-shot="shortcodes-rooms-grid" data-how="Front end: a page with [rtbp_rooms columns=&quot;3&quot; show_count=&quot;yes&quot;] showing three room types (Standard Room, Deluxe Room, Family Suite) with photos and from prices in USD">
				<img src="images/shortcodes-rooms-grid.png" alt="Room type cards in a grid" loading="lazy">
				<figcaption>The room type cards in a three-column grid.</figcaption>
			</figure>

			<h2 id="rtbp-dashboard">Staff dashboard: <code>[rtbp_dashboard]</code></h2>
			<p>The hotel dashboard on a page of your site, so staff can work without wp-admin. Visitors who are not signed in see a sign-in form; only staff get in. It has no attributes.</p>
			<p>The plugin creates a <strong>Hotel Dashboard</strong> page with this shortcode when it is activated. The page uses its own full-screen layout instead of your theme. See <a href="website-booking.php#hotel-dashboard-page">The Hotel Dashboard page for staff</a>.</p>

			<h2 id="templates">Changing the look from a theme</h2>
			<p>The embeds and the guest pages are built from template files that a theme can override. Copy the file from the plugin's <code>templates/</code> folder into a <code>radius-hotel-booking/</code> folder in your (child) theme, keeping the same path:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Plugin file</th><th>Copy to your theme as</th></tr>
					</thead>
					<tbody>
						<tr><td><code>templates/embeds/search.php</code></td><td><code>radius-hotel-booking/embeds/search.php</code></td></tr>
						<tr><td><code>templates/embeds/booking.php</code></td><td><code>radius-hotel-booking/embeds/booking.php</code></td></tr>
						<tr><td><code>templates/embeds/rooms.php</code></td><td><code>radius-hotel-booking/embeds/rooms.php</code></td></tr>
						<tr><td><code>templates/booking/room-type.php</code></td><td><code>radius-hotel-booking/booking/room-type.php</code></td></tr>
						<tr><td><code>templates/booking/confirmation.php</code></td><td><code>radius-hotel-booking/booking/confirmation.php</code></td></tr>
						<tr><td><code>templates/dashboard/login.php</code></td><td><code>radius-hotel-booking/dashboard/login.php</code></td></tr>
					</tbody>
				</table>
			</div>
			<div class="callout warn"><strong>Important</strong> An overridden template does not receive the plugin's later fixes. After an update, compare your copy with the plugin's file. Most of the booking form is built by the plugin's script and cannot be changed this way.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="website-booking.php">Online booking</a></li>
				<li><a href="settings.php">Settings</a>: Public booking and Display.</li>
				<li><a href="developers.php">Developers</a>: hooks and template overrides.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
