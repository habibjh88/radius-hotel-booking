<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'REST API, PHP hooks, JavaScript filters, template overrides, WP-CLI and uninstall options for developers extending Radius Hotel Booking.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Developers</h1>
			<p class="lead">How to extend Radius Hotel Booking from your own plugin or theme: the REST API, the PHP actions and filters, the JavaScript filters of the dashboard, template overrides, WP-CLI and data removal.</p>

			<div class="callout">Hook names, capabilities, options and functions are prefixed <code>rtbp_</code>. The PHP namespace is <code>RadiusTheme\RadiusHotelBooking</code>, the text domain <code>radius-hotel-booking</code>. Requirements: PHP 8.0+, WordPress 6.2+. Always guard calls into the plugin with <code>class_exists()</code> or <code>function_exists()</code>, so your code keeps working if it is deactivated.</div>

			<h2 id="rest-api">REST API</h2>
			<p>Every endpoint lives under the namespace <code>radius-hotel-booking/v1</code>, for example <code>/wp-json/radius-hotel-booking/v1/bookings</code>.</p>

			<h3 id="envelope">Response envelope</h3>
			<p>Every response, success or error, has the same shape:</p>
			<pre><code>{
	"success": true,
	"status_code": 200,
	"message": "",
	"data": { … },
	"errors": { "field": [ "message" ] },
	"meta": { "total": 120, "page": 1 },
	"code": "room_unavailable"
}</code></pre>
			<ul>
				<li><code>errors</code> is present on validation errors (422), keyed by field.</li>
				<li><code>meta</code> carries paging and similar extras when there are any.</li>
				<li><code>code</code> is a machine-readable error code, such as <code>room_unavailable</code> or <code>rate_plan_in_use</code>, when the request was refused for a known reason.</li>
				<li>Unexpected errors return a generic 500 message. Details are only included when <code>WP_DEBUG</code> is on.</li>
			</ul>

			<h3 id="authentication">Authentication</h3>
			<p>Every route has a <code>permission_callback</code>, checked by WordPress before the route runs:</p>
			<ul>
				<li><strong>Staff routes</strong> (the default): a signed-in user who may enter the hotel dashboard (<code>rtbp_view_dashboard</code>; administrators always may). Anyone else gets 401 or 403 from WordPress.</li>
				<li><strong>Guest routes</strong> under <code>public/</code> (availability, holds, bookings, the guest account, express booking, a booking or an iCal feed by its secret token) are open on purpose. They hold no staff data, check their own token or one-time code, are rate-limited and never return another guest's data.</li>
				<li><strong>Protected file downloads</strong> need any signed-in user; the file's own permission is then checked, and anything else answers 404.</li>
			</ul>
			<p>After that, staff routes check:</p>
			<ol>
				<li>A valid REST nonce in the <code>X-WP-Nonce</code> header (<code>wp_create_nonce( 'wp_rest' )</code>, with the user's login cookie).</li>
				<li>A <code>Referer</code> header on the site's exact origin: same scheme, host and port as <code>home_url()</code>. A request without a Referer gets 403 "Invalid request source".</li>
				<li>The access key of the screen or action (open, locked, or passcode with Pro). See <a href="permissions.php">Permissions</a>.</li>
			</ol>
			<p>An add-on route gets the staff check unless it says otherwise. For a route visitors can reach, put it under <code>public/</code>, or pass your own check as the route's third argument:</p>
			<pre><code>$router->post(
	'my-addon/enquiry',
	array( My_Controller::class, 'store' ),
	array( 'permission_callback' => '__return_true' ) // Public on purpose: validate, rate-limit, return nothing private.
);</code></pre>
			<div class="callout warn"><strong>Important</strong> A public route is open to anyone. Validate every input, rate-limit it and return nothing private.</div>

			<h3 id="add-routes">Adding routes</h3>
			<ul>
				<li><code>rtbp_register_addon_routes</code> (action): receives the plugin's router. Register routes with <code>$router-&gt;get()</code>, <code>post()</code>, <code>put()</code>, <code>delete()</code> or <code>resource()</code>, in the same namespace.</li>
				<li><code>rtbp_api_route_paths</code> (filter): an array of absolute paths to route files; append your own file.</li>
			</ul>

			<h2 id="php-hooks">PHP hooks</h2>
			<p>The main extension points, all verified in the current code. Actions are marked; the rest are filters.</p>

			<h3 id="hooks-settings">Settings, phone and site checks</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Hook</th><th>Arguments</th><th>Use</th></tr>
					</thead>
					<tbody>
						<tr><td><code>rtbp_settings_schema_init</code> (action)</td><td>none</td><td>Call <code>SettingsSchema::register( $section, $schema )</code> here to add a settings section. Each key has a <code>type</code> (string, int, bool, enum, time, color, media, array…), a <code>default</code> and limits such as <code>min</code>, <code>max</code>, <code>options</code>. Values are then sanitised for you.</td></tr>
						<tr><td><code>rtbp_settings_schema</code></td><td><code>$sections</code>: section =&gt; key =&gt; definition</td><td>Change the full settings schema, for example to change a core default.</td></tr>
						<tr><td><code>rtbp_settings</code></td><td><code>$data</code>: section =&gt; defaults</td><td>Older defaults map. Prefer the schema, which also sanitises.</td></tr>
						<tr><td><code>rtbp_settings_updated</code> (action)</td><td><code>$section</code>, <code>$before</code>, <code>$after</code></td><td>Runs after a settings section is saved.</td></tr>
						<tr><td><code>rtbp_phone_to_e164</code></td><td><code>null</code>, <code>$raw</code> (as typed), <code>$default</code> (default calling code)</td><td>Place a phone number by local numbering rules before the general ones. Return an E.164 string to use it, <code>false</code> to refuse the number, or <code>null</code> to leave it to the general rules.</td></tr>
						<tr><td><code>rtbp_site_checks</code></td><td><code>$checks</code>: list of <code>{ id, message, action_label, action_url }</code></td><td>Add a warning shown to administrators on the dashboard when something on the site needs fixing.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Read a setting with <code>rtbp_setting( $section, $key, $default )</code>, for example <code>rtbp_setting( 'booking', 'holdMinutes', 15 )</code>.</p>

			<h3 id="hooks-bookings">Bookings, payments, rooms and pricing</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Hook</th><th>Arguments</th><th>Use</th></tr>
					</thead>
					<tbody>
						<tr><td><code>rtbp_booking_created</code> (action)</td><td><code>$booking</code>, <code>$source</code> (<code>desk</code>, <code>web</code> or <code>import</code>)</td><td>After a booking is saved and committed.</td></tr>
						<tr><td><code>rtbp_booking_status_changed</code> (action)</td><td><code>$booking</code>, <code>$action</code>, <code>$changes</code>, <code>$reason</code>, <code>$line_id</code> (0 = whole booking)</td><td>After approve, decline, cancel, check-in, check-out and other status changes.</td></tr>
						<tr><td><code>rtbp_payment_recorded</code> (action)</td><td><code>$payment</code>, <code>$booking</code></td><td>After a payment, refund or void is recorded.</td></tr>
						<tr><td><code>rtbp_room_type_created</code>, <code>_updated</code>, <code>_deleted</code> (actions)</td><td><code>$type</code> (+ <code>$diff</code> on update)</td><td>Room type changes.</td></tr>
						<tr><td><code>rtbp_room_created</code>, <code>rtbp_room_deleted</code> (actions)</td><td><code>$room</code></td><td>Rooms added or removed.</td></tr>
						<tr><td><code>rtbp_room_state_changed</code> (action)</td><td><code>$room</code>, <code>$old_state</code>, <code>$new_state</code></td><td>A room set to available, maintenance or out of service.</td></tr>
						<tr><td><code>rtbp_room_moved</code> (action)</td><td><code>$room</code>, <code>$from_type_id</code>, <code>$to_type_id</code>, <code>$upcoming</code></td><td>A room moved to another room type.</td></tr>
						<tr><td><code>rtbp_common_amenities</code></td><td><code>$groups</code>: <code>[ { label, amenities: [ [ name, icon ] | name ] } ]</code></td><td>The list offered by <strong>Add common amenities</strong>. Icons are Lucide names such as <code>wifi</code>.</td></tr>
						<tr><td><code>rtbp_price_steps</code></td><td><code>$steps</code>: name =&gt; <code>[ 'position' =&gt; int, 'apply' =&gt; callable ]</code></td><td>Insert a pricing step. See <a href="#price-steps">below</a>.</td></tr>
					</tbody>
				</table>
			</div>

			<h3 id="price-steps">Adding a pricing step</h3>
			<p>Each night (or window) of a stay runs through the pricing steps in order of <code>position</code>. Core steps: <code>base</code> 10, <code>sale</code> 20, <code>date_override</code> 30, <code>floor_round</code> 90. Pro adds <code>seasonal</code> 40, <code>occupancy</code> 50 and <code>booking_window</code> 60. <code>base</code> always runs first and <code>floor_round</code> last; positions you give are kept between 11 and 89.</p>
			<p><code>apply( float $before, array $context )</code> returns <code>null</code> when it does not apply, or <code>[ 'after' =&gt; float, 'label' =&gt; string, 'rule_id' =&gt; ?int ]</code>. The context holds <code>room_type_id</code>, <code>rate_plan_id</code>, <code>date</code> (the night's local date), <code>unit</code>, <code>units</code>, <code>arrival</code>, <code>booked_at</code>, <code>rate</code> (the rate row) and <code>window</code>. Each applied step is shown in the price breakdown and saved on the booking.</p>
			<pre><code>add_filter( 'rtbp_price_steps', function ( $steps ) {
	$steps['my_weekend_fee'] = array(
		'position' =&gt; 70,
		'apply'    =&gt; function ( float $before, array $context ) {
			$day = (int) gmdate( 'N', strtotime( $context['date'] ) );
			if ( $day &lt; 5 ) {
				return null;
			}
			return array(
				'after' =&gt; $before + 10,
				'label' =&gt; __( 'Weekend fee', 'my-addon' ),
			);
		},
	);
	return $steps;
} );</code></pre>

			<h3 id="hooks-access">Access, capabilities and activity</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Hook</th><th>Arguments</th><th>Use</th></tr>
					</thead>
					<tbody>
						<tr><td><code>rtbp_access_registry_init</code> (action)</td><td>none</td><td>Call <code>AccessRegistry::register( $key, $definition )</code> to add an access key (a screen or an action staff can be allowed or refused). Keys look like <code>area.action</code>.</td></tr>
						<tr><td><code>rtbp_access_keys</code></td><td><code>$keys</code>: key =&gt; <code>{ kind, group, label, default, … }</code></td><td>Change the access key list.</td></tr>
						<tr><td><code>rtbp_access_level</code></td><td><code>$level</code> (<code>open</code>, <code>passcode</code> or <code>locked</code>), <code>$key</code>, <code>$user</code>, <code>$definition</code></td><td>Change one user's level for a key. Administrators are never locked out, whatever this returns.</td></tr>
						<tr><td><code>rtbp_capabilities</code></td><td><code>$caps</code></td><td>Register extra <code>rtbp_*</code> capabilities. Administrators hold every <code>rtbp_*</code> capability implicitly.</td></tr>
						<tr><td><code>rtbp_activity</code> (action)</td><td><code>$event</code>: <code>action</code>, <code>kind</code>, <code>time</code>, <code>actor</code>, <code>ip</code>, <code>subject</code>, <code>description</code>, <code>changes</code>, <code>meta</code></td><td>Fired for every recorded staff action. The free plugin stores nothing; Pro's activity log stores it. Emit your own with <code>rtbp_activity( $action, $subject, $context )</code>.</td></tr>
						<tr><td><code>rtbp_activity_actions</code></td><td><code>$actions</code></td><td>Describe your own activity actions so the log can label and filter them.</td></tr>
						<tr><td><code>rtbp_content_strings</code></td><td><code>$pairs</code>: <code>[ context, text ]</code> pairs</td><td>Offer your own hotel-typed text on <span class="path">System → Translations</span>. Show it with <code>Support\ContentText::text( $text, $context )</code>, and list the context on <code>rtbp.content.kinds</code>.</td></tr>
					</tbody>
				</table>
			</div>

			<h3 id="hooks-website">Website, shortcodes and e-mails</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Hook</th><th>Arguments</th><th>Use</th></tr>
					</thead>
					<tbody>
						<tr><td><code>rtbp_shortcodes</code></td><td><code>$shortcodes</code>: tag =&gt; callback</td><td>Register a shortcode through the plugin.</td></tr>
						<tr><td><code>rtbp_shortcode_catalog</code></td><td><code>$catalog</code>: tag =&gt; <code>{ title, description, also, order, attributes }</code></td><td>Describe the shortcode on <span class="path">System → Shortcodes</span>. <code>attributes</code> (<code>name</code>, <code>label</code>, <code>type</code> select | multiselect | number | text, <code>default</code>, <code>options</code>, <code>min</code>, <code>max</code>, <code>help</code>, <code>when</code>) turns its card into a builder. Keep each default equal to your <code>shortcode_atts()</code> default.</td></tr>
						<tr><td><code>rtbp_{tag}_shortcode_tag</code></td><td><code>$tag</code></td><td>Rename a shortcode tag.</td></tr>
						<tr><td><code>rtbp_room_type_base</code></td><td><code>'rooms'</code></td><td>The URL base of the public room type pages.</td></tr>
						<tr><td><code>rtbp_enqueue_site_assets</code></td><td><code>$needed</code> (bool)</td><td>Force the booking app's script and styles onto a page where the plugin did not find a shortcode or block. From PHP you can also call <code>LoadAssets::enqueue_site_app()</code>.</td></tr>
						<tr><td><code>rtbp_email_classes</code></td><td><code>$classes</code>: class names</td><td>Add an e-mail: a subclass of <code>Abstracts\BaseEmail</code> that names the action it sends on in <code>get_trigger_action()</code>.</td></tr>
						<tr><td><code>rtbp_defer_emails</code></td><td><code>$defer</code> (bool), <code>$email</code></td><td>E-mails fired during a REST request are sent after the reply, so a slow mail server never delays the guest. Return <code>false</code> to send this e-mail during the request instead.</td></tr>
						<tr><td><code>rtbp_translation_dirs</code></td><td><code>$dirs</code>: folders, <code>$domain</code></td><td>Add a folder the plugin's translations are read from (PHP <code>.mo</code> and the screens' JSON). The newest file across all folders wins. Use it to ship translations for a client in an add-on.</td></tr>
						<tr><td><code>rtbp_register_addon_integrations</code> (action)</td><td>none</td><td>Fires once the plugin has fully booted. Hook your add-on here.</td></tr>
						<tr><td><code>rtbp_admin_enqueue_scripts</code> (action)</td><td><code>$handle</code> (<code>radius-hotel-booking-admin</code>)</td><td>Enqueue your dashboard script with this handle as a dependency.</td></tr>
						<tr><td><code>rtbp_migration_classes</code></td><td><code>$classes</code></td><td>Add database table migrations. Add-on tables share the plugin's table prefix.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="js-filters">JavaScript filters</h2>
			<p>The staff dashboard is a React app. Add-ons extend it with <code>wp.hooks</code> filters, from a script enqueued on <code>rtbp_admin_enqueue_scripts</code>. Shared building blocks are published on <code>window.rtbp</code> (<code>ui</code> components, <code>lib</code> helpers, <code>React</code>, <code>hooks</code>), so your bundle can reuse the plugin's components and API client instead of copying them.</p>
			<pre><code>wp.hooks.addFilter( 'rtbp.booking.panels', 'my-addon/panel', ( panels, { booking } ) =&gt; [
	...panels,
	{ key: 'my-panel', label: 'Housekeeping', order: 30, render: () =&gt; /* JSX */ null },
] );</code></pre>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Filter</th><th>Value and context</th><th>Adds</th></tr>
					</thead>
					<tbody>
						<tr><td><code>rtbp.admin.routes</code></td><td>The route list. A route has <code>path</code>, <code>label</code>, <code>group</code>, <code>icon</code>, <code>capability</code>, <code>accessKey</code>, <code>element</code> and optionally <code>description</code>, <code>subnav</code>, <code>hidden</code>.</td><td>Dashboard screens and sidebar items.</td></tr>
						<tr><td><code>rtbp.settings.sections</code></td><td><code>[]</code>; a tab is <code>{ key, label, description, icon, Component }</code></td><td>Settings tabs.</td></tr>
						<tr><td><code>rtbp.booking.panels</code></td><td><code>panels</code>, <code>{ booking }</code>; a panel is <code>{ key, label, order, render }</code></td><td>Side panels on a booking.</td></tr>
						<tr><td><code>rtbp.guest.panels</code></td><td>Same shape, on a guest record.</td><td>Side panels on a guest.</td></tr>
						<tr><td><code>rtbp.record.panels</code></td><td>Same shape, in the <strong>Notes and history</strong> drawer of any record.</td><td>Record drawers (Pro: History).</td></tr>
						<tr><td><code>rtbp.booking.lineActions</code></td><td><code>[]</code>; an action is <code>{ action, label, icon, accessKey, Dialog, request }</code></td><td>Actions in a booked room's menu.</td></tr>
						<tr><td><code>rtbp.dashboard.widgets</code></td><td><code>[]</code>; a widget is <code>{ key, Component, area }</code>, <code>area</code> <code>top</code> or <code>side</code></td><td>Front desk dashboard widgets.</td></tr>
						<tr><td><code>rtbp.reports.tabs</code></td><td><code>[]</code>; a tab is <code>{ key, label, icon, accessKey, Component }</code></td><td>Reports tabs.</td></tr>
						<tr><td><code>rtbp.exports.panels</code></td><td><code>[]</code></td><td>Panels on the Exports screen.</td></tr>
						<tr><td><code>rtbp.topbar.actions</code></td><td><code>[]</code>, <code>{ route }</code>; <code>{ key, Component }</code></td><td>Buttons in the top bar.</td></tr>
						<tr><td><code>rtbp.user.menu</code>, <code>rtbp.user.menu.panels</code></td><td><code>[]</code>, <code>{ user }</code></td><td>Items and panels of the user menu.</td></tr>
						<tr><td><code>rtbp.payment.fields</code></td><td><code>null</code>, context</td><td>Extra fields when a payment is recorded.</td></tr>
						<tr><td><code>rtbp.content.kinds</code></td><td>The kind list; a kind is <code>{ context, title, long, help }</code></td><td>Groups on the Translations screen for text sent by <code>rtbp_content_strings</code>.</td></tr>
						<tr><td><code>rtbp.access.levels</code></td><td>The level list</td><td>Access levels on the Permissions screen (Pro: passcode).</td></tr>
						<tr><td><code>rtbp.api.error</code></td><td><code>undefined</code>, <code>error</code>, <code>{ path, options, retry }</code></td><td>Handle an API error, for example ask for a passcode and call <code>retry()</code>. Return a promise to take over.</td></tr>
						<tr><td><code>rtbp.staff.tabs</code> <span class="badge pro">Pro</span></td><td><code>tabs</code>, <code>{ employee, can }</code>; a tab is <code>{ key, label, render }</code></td><td>Tabs of a staff file.</td></tr>
						<tr><td><code>rtbp.staff.pay.panels</code> <span class="badge pro">Pro</span></td><td><code>[]</code>, <code>{ employee }</code>; a panel is <code>{ key, Component }</code></td><td>Panels on a staff file's Pay tab.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Wrap every string in <code>__()</code> from <code>@wordpress/i18n</code> with your own text domain, and use <code>sprintf</code> for values. Elements rendered in a portal (dialogs, dropdowns) need the class <code>rtbp-root</code> on their content to pick up the plugin's styles.</p>

			<h2 id="templates">Template overrides</h2>
			<p>Public templates can be overridden from a theme. Copy the file from the plugin's <code>templates/</code> folder into <code>radius-hotel-booking/</code> in your (child) theme, keeping the sub-folder:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Plugin file</th><th>Theme copy</th><th>Shows</th></tr>
					</thead>
					<tbody>
						<tr><td><code>templates/booking/confirmation.php</code></td><td><code>radius-hotel-booking/booking/confirmation.php</code></td><td>The guest's booking confirmation page.</td></tr>
						<tr><td><code>templates/booking/room-type.php</code></td><td><code>radius-hotel-booking/booking/room-type.php</code></td><td>A room type's public page.</td></tr>
						<tr><td><code>templates/embeds/search.php</code>, <code>booking.php</code>, <code>rooms.php</code>, <code>stays.php</code></td><td><code>radius-hotel-booking/embeds/…</code></td><td>The wrappers of the shortcodes, blocks and widgets.</td></tr>
						<tr><td><code>templates/documents/invoice.php</code>, <code>receipt.php</code>, <code>document-style.php</code></td><td><code>radius-hotel-booking/documents/…</code></td><td>Invoices and receipts.</td></tr>
						<tr><td><code>templates/dashboard/app-page.php</code>, <code>login.php</code>, <code>no-access.php</code></td><td><code>radius-hotel-booking/dashboard/…</code></td><td>The Hotel Dashboard page on the website.</td></tr>
					</tbody>
				</table>
			</div>
			<p>The folder name can be changed with the <code>rtbp_template_path</code> filter, and any located file with <code>rtbp_locate_template</code> (<code>$template</code>, <code>$template_name</code>, <code>$template_path</code>). Keep your copies up to date when the plugin's templates change.</p>
			<p>A template receives its data in <code>$args</code> (as WordPress' <code>load_template()</code> passes it), for example <code>$args['doc']</code> in an invoice or <code>$args['view']</code> on the confirmation page. The top of each plugin template lists its arguments and reads them into variables; keep those lines in your copy.</p>

			<h3 id="email-templates">E-mail templates</h3>
			<p>E-mail templates are not overridden from the theme: they are always loaded from the plugin. Change e-mails with their settings (see <a href="emails.php">E-mails</a>) or with these actions:</p>
			<ul>
				<li><code>rtbp_email_header</code>, <code>rtbp_email_header_content</code>, <code>rtbp_email_before_header</code>, <code>rtbp_email_after_header</code>: the header.</li>
				<li><code>rtbp_email_before_content</code> and <code>rtbp_email_after_content</code> (<code>$email</code>, <code>$data</code>): before and after the body of every guest e-mail.</li>
				<li><code>rtbp_email_before_footer</code>, <code>rtbp_email_footer_content</code>, <code>rtbp_email_after_footer</code>: the footer.</li>
			</ul>
			<p>The plugin's own header, heading and footer are attached to these actions by <code>Emails\TemplateHooks</code>, so you can remove and replace them.</p>

			<h2 id="wp-cli">WP-CLI</h2>
			<p>Database tables are created and upgraded automatically on activation and on the first request after an update, so the free plugin needs no command to run.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Command</th><th>Plugin</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><code>wp radius-hotel-booking log:verify [--show=&lt;n&gt;]</code></td>
							<td><span class="badge pro">Pro</span></td>
							<td>Checks that the activity log has not been altered: lists rows whose contents were changed and places where a row was removed or inserted (up to <code>--show</code>, default 20), and exits with an error when the chain is broken. Needs the activity log feature on.</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h2 id="uninstall">Removing all data</h2>
			<p>Deleting the plugin keeps all bookings, guests and settings, so a reinstall loses nothing. To erase everything when the plugin is deleted, add this to <code>wp-config.php</code> first:</p>
			<pre><code>define( 'RTBP_REMOVE_ALL_DATA', true );</code></pre>
			<p>Then deleting the free plugin from the Plugins screen removes, on each site: every table with the plugin's prefix (Pro's tables included), every <code>rtbp_</code> option and transient, the pages the plugin created, the <code>rtbp_</code> roles and capabilities, and the protected files folder in uploads. A folder you set with <code>RTBP_PROTECTED_DIR</code> is left alone.</p>
			<div class="callout warn"><strong>Important</strong> This cannot be undone. Export what you need first (see <a href="exports.php">Exports &amp; archiving</a>).</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="permissions.php">Permissions</a>: capabilities, access keys and levels.</li>
				<li><a href="shortcodes.php">Shortcodes, blocks &amp; widgets</a>.</li>
				<li><a href="languages.php">Languages &amp; translation</a>.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
