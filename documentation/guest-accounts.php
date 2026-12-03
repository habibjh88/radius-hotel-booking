<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Let guests sign in, create an account or use Express booking on the booking form, and choose how their details are protected.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Guest accounts</h1>
			<p class="lead">Returning guests can sign in, or give their phone number, and find their details filled in on the booking form. This page explains what guests see and the options under <span class="path">Settings → Guest accounts</span>.</p>

			<h2 id="overview">How guest accounts work</h2>
			<p>A guest account is an ordinary WordPress user account. Guests never need one: anyone can book with just their details. An account only saves typing.</p>
			<ul>
				<li><strong>Sign in</strong> and <strong>Create an account</strong> open in a popup on the booking form, so the guest never leaves the page.</li>
				<li>The first time a signed-in guest books, their account is linked to their guest record. Later bookings reuse that record, and the form is filled in from it.</li>
				<li>Existing WordPress users, such as a shop's customers, are not copied. They are linked the first time they book.</li>
				<li>Nobody is ever signed in to an account automatically. An account found by phone or e-mail for a visitor who is not signed in is never used.</li>
			</ul>
			<p>There are three ways a returning guest can skip typing: <strong>Express booking</strong>, <strong>Sign in</strong> and <strong>Create an account</strong>. They appear as buttons at the top of the booking form, above the rooms.</p>

			<figure class="shot" data-shot="guest-accounts-bar" data-how="Front end, signed out: top of the Book a room page showing the line with Express booking, Sign in and Create an account">
				<img src="images/guest-accounts-bar.png" alt="The account buttons at the top of the booking form" loading="lazy">
				<figcaption>The buttons above the rooms, for guests who are not signed in.</figcaption>
			</figure>

			<h2 id="sign-in">Signing in during booking</h2>
			<ol class="steps">
				<li>The guest clicks <strong>Sign in</strong> at the top of the booking form.</li>
				<li>In the popup they enter their <strong>Phone number, e-mail or username</strong> and their <strong>Password</strong>, and can tick <strong>Keep me signed in</strong>.</li>
				<li>They click <strong>Sign in</strong>. The popup closes and their details are filled in on the form.</li>
			</ol>
			<p>A phone number works however it is written: with or without the country code, spaces or a leading zero. <strong>Forgot your password?</strong> leads to the WordPress password reset page.</p>

			<figure class="shot narrow" data-shot="guest-accounts-sign-in" data-how="Front end: Book a room page with the Sign in popup open (Sign in tab), phone field filled with a sample number">
				<img src="images/guest-accounts-sign-in.png" alt="The sign-in popup" loading="lazy">
				<figcaption>Guests sign in without leaving the booking form.</figcaption>
			</figure>

			<h2 id="create-account">Creating an account</h2>
			<p>A new guest can click <strong>Create an account</strong> and fill in their first name, last name, phone, e-mail and a password of at least 8 characters, then click <strong>Create my account</strong>. They are signed in at once and stay on the page.</p>
			<p><strong>Create an account</strong> is only offered while new accounts are allowed: when <strong>Create an account for new guests</strong> is on (see below), or when WordPress's own <strong>Anyone can register</strong> is ticked (WordPress <span class="path">Settings → General</span>). A phone or e-mail that already has an account is refused; that guest should sign in or reset their password instead. The site administrator gets WordPress's usual "new user" e-mail.</p>

			<h2 id="signed-in">What a signed-in guest sees</h2>
			<p>A signed-in guest sees "Signed in as Maria Lopez. Your details are filled in for you." at the top of the booking form, with <strong>Sign out</strong>. Their name, phone, e-mail and identity document are taken from their guest record or their account. The document number itself is never sent to the page: the form shows that a document is on file, and the guest can choose <strong>Use another document</strong>.</p>
			<p>Each booking has its own booking page, linked from the guest's e-mails, with its status, payment instructions and documents. The plugin does not add a "my bookings" list to the guest's account.</p>

			<h2 id="express-booking">Express booking</h2>
			<p>Express booking lets a returning guest fill in their details without an account, from their phone number alone.</p>
			<ol class="steps">
				<li>The guest clicks <strong>Express booking</strong> and enters their phone number.</li>
				<li>If the hotel knows the number, what happens depends on your settings (below). The guest then chooses their room.</li>
				<li>If the number is new, the form says "We do not know this number yet. Choose your room, then enter your details at checkout." Only the phone is filled in.</li>
			</ol>
			<p>Three ways to handle a known number:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Settings</th><th>What the guest sees</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Verify the phone with a code</strong> on</td>
							<td>A 6-digit code is sent to the guest's e-mail on file. Entering it fills in their details. The code is valid for 10 minutes. Guests without an e-mail address need an SMS add-on to receive a code.</td>
						</tr>
						<tr>
							<td>No code, <strong>Without a code, fill in the details on file</strong> on (the default)</td>
							<td>A masked name, e-mail and document, such as "M••• L•••". The booking uses the details on file, identity document included, and is added to that guest. It is not linked to their account.</td>
						</tr>
						<tr>
							<td>No code, <strong>Without a code, fill in the details on file</strong> off</td>
							<td>The number is recognised, but the guest types every detail and nothing is taken from the record.</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="callout warn"><strong>Important</strong> Without a code, anyone who knows a guest's phone number can book in that guest's name. Keep <strong>Mask guest details on public pages</strong> on, or turn on <strong>Verify the phone with a code</strong>.</div>

			<h2 id="require-sign-in">Requiring sign-in</h2>
			<p>With <strong>Require sign-in to book</strong> on, only signed-in guests can book on the website. Others see <strong>Sign in to book</strong> with buttons to sign in or create an account.</p>
			<p>Turn this on only when every guest can sign in. An account without a real e-mail address cannot reset a forgotten password.</p>

			<h2 id="settings">Settings → Guest accounts</h2>
			<figure class="shot" data-shot="guest-accounts-settings" data-how="#/settings — Guest accounts tab, all sections visible, Express booking on, Mask guest details on public pages on">
				<img src="images/guest-accounts-settings.png" alt="The Guest accounts settings" loading="lazy">
				<figcaption>Settings → Guest accounts.</figcaption>
			</figure>

			<h3 id="settings-signing-in">Signing in and creating an account</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Express booking</strong> (button)</td><td>On</td><td>Shows the Express booking button above the rooms. Shows only while Express booking is on.</td></tr>
						<tr><td><strong>Sign in</strong> (button)</td><td>On</td><td>Guests with an account sign in in a popup and their details are filled in.</td></tr>
						<tr><td><strong>Create an account</strong> (button)</td><td>On</td><td>New guests create an account in the same popup. Shows only while new accounts are allowed.</td></tr>
						<tr><td><strong>Require sign-in to book</strong></td><td>Off</td><td>Only signed-in guests can book on the website.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Turn off all three buttons to hide the line at the top of the booking form. Guests can still book without an account.</p>

			<h3 id="settings-express">Express booking</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Offer express booking on the booking form</strong></td><td>On</td><td>The guest enters their phone number; a known number fills in their details.</td></tr>
						<tr><td><strong>Verify the phone with a code</strong></td><td>Off</td><td>A 6-digit code is e-mailed to the guest before their details are used.</td></tr>
						<tr><td><strong>Without a code, fill in the details on file</strong></td><td>On</td><td>Shown while no code is asked. Off: the guest types every detail.</td></tr>
						<tr><td><strong>Mask guest details on public pages</strong></td><td>On</td><td>See <a href="#masking">below</a>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Express booking needs the phone field. Setting <strong>Phone</strong> to <strong>Hidden</strong> under <span class="path">Settings → Public booking → Guest details</span> turns it off.</p>

			<h3 id="masking">Mask guest details on public pages</h3>
			<p>The guest's invoice and receipt pages open with a link only, without signing in. With this option on (the default), they show the guest's details partly hidden, for example "Maria L.", "m•••@example.com" and "•••• 56". This keeps a guest's details private if someone else books with their phone number, or if the link is shared.</p>
			<p>The guest's booking page shows the full name and never the phone or e-mail. Staff screens and e-mails always show everything.</p>

			<h3 id="settings-new-accounts">New accounts</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Default</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>Create an account for new guests</strong></td>
							<td>Off</td>
							<td>Guests can create their own account in the sign-in popup. Also, when a booking comes from a phone and e-mail the website does not know, an account is created and the guest receives an e-mail to set their password. A guest without an e-mail address gets no account.</td>
						</tr>
						<tr>
							<td><strong>Username</strong></td>
							<td>Phone number</td>
							<td>What guests type to sign in: <strong>Phone number</strong> or <strong>E-mail address</strong>.</td>
						</tr>
						<tr>
							<td><strong>Role for new accounts</strong></td>
							<td>Guest - RHB</td>
							<td>The WordPress role new accounts get. Only roles without access to manage the website are offered (the plugin's guest role and Subscriber).</td>
						</tr>
					</tbody>
				</table>
			</div>
			<div class="callout">The plugin's guest role carries no hotel permissions: a guest account cannot open the hotel dashboard.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="website-booking.php">Online booking</a>: the whole booking flow.</li>
				<li><a href="guests.php">Guests</a>: guest records, matching and privacy.</li>
				<li><a href="emails.php">E-mails</a>: what guests receive.</li>
				<li><a href="settings.php">Settings</a>: every settings tab.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
