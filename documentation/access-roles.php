<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Give staff named access roles, set personal exceptions and PINs, and choose how passcode-protected actions behave.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Access roles &amp; PINs <span class="badge pro">Pro</span></h1>
			<p class="lead">Give each person a job profile such as Receptionist or Accountant, make single exceptions for one person, and protect sensitive actions with a personal PIN.</p>

			<div class="callout">These screens come with the <strong>Advanced staff access</strong> feature, which is on by default. You can switch it under <span class="path">Settings → Pro features</span>. Start with <a href="permissions.php">Permissions</a> if you have not read it yet: access roles build on it.</div>

			<h2 id="layers">How the layers fit together</h2>
			<p>Three screens decide what one person may open and do. Each one can change, in either direction, what the one before it decided.</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Screen</th><th>Sets</th><th>Applies to</th></tr>
					</thead>
					<tbody>
						<tr><td><span class="path">Staff &amp; access → Permissions</span></td><td>Open, Passcode or Locked per staff role</td><td>Everyone with the Manager or Staff role</td></tr>
						<tr><td><span class="path">Staff &amp; access → Access roles</span></td><td>Named job profiles</td><td>Everyone you give that access role</td></tr>
						<tr><td><span class="path">Staff &amp; access → Staff access</span></td><td>One person's access role, overrides and PIN</td><td>That person only</td></tr>
					</tbody>
				</table>
			</div>
			<p>For one person and one page or action, the first rule that says something wins:</p>
			<ol>
				<li>A personal override on <strong>Staff access</strong>.</li>
				<li>Their access role, if it sets this page or action.</li>
				<li>Their access role's <strong>Everything else</strong> level, if it has one.</li>
				<li>The <strong>Permissions</strong> screen, in the column of their staff role.</li>
				<li>The page or action's own default.</li>
			</ol>
			<p>Administrators are never locked out: anything that would be Locked for them is open, or asks for their own PIN if they set one (see <a href="#admin-pin">Administrators and PINs</a>).</p>
			<div class="callout"><strong>Two kinds of "role".</strong> Manager and Staff are WordPress roles: they decide whether a person may sign in to the dashboard, and their rules live on the Permissions screen. Access roles are job profiles on top. That is why Staff is not listed on the Access roles screen, and why the <strong>Manager</strong> access role is not linked to the Manager WordPress role, even though they share a name.</div>

			<h2 id="access-roles">Access roles</h2>
			<p>Open <span class="path">Staff &amp; access → Access roles</span>. Each role shows its description, how many people have it and a <strong>Built-in</strong> badge for the roles Pro installs. Set a role up once, then give it to each new member of staff.</p>
			<figure class="shot" data-shot="access-roles-list" data-how="#/access/roles — the six built-in roles, two of them assigned to at least one person">
				<img src="images/access-roles-list.png" alt="The Access roles list" loading="lazy">
				<figcaption>The built-in access roles, with the number of people who have each.</figcaption>
			</figure>

			<h3 id="templates">The built-in roles</h3>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Role</th><th>What it allows</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Receptionist</strong></td><td>Takes bookings, checks guests in and out, records payments. The Sales report, Exports and Settings are locked.</td></tr>
						<tr><td><strong>Night receptionist</strong></td><td>Like Receptionist, but cannot cancel a booking, remove a room from a booking, change the payment status, ban a guest or see the Rooms report.</td></tr>
						<tr><td><strong>Supervisor</strong></td><td>Runs the shift: may cancel and change bookings, remove notes, ban guests, see the Sales report and rate plans, and export reports. Managing rooms and availability needs a PIN.</td></tr>
						<tr><td><strong>Housekeeping</strong></td><td>Everything locked except the Dashboard, Rooms and Availability.</td></tr>
						<tr><td><strong>Accountant</strong></td><td>Payments, reports and exports. Changing a payment status or voiding a payment needs a PIN. Cannot add bookings or check guests in or out.</td></tr>
						<tr><td><strong>Manager</strong></td><td>Everything open, with a PIN for voiding payments, managing permissions, resetting overrides and archiving the activity log.</td></tr>
					</tbody>
				</table>
			</div>
			<p>You can edit the built-in roles to match your hotel, but you cannot delete them. Anything a built-in role does not set follows the Permissions screen.</p>

			<h3 id="edit-role">Create or edit a role</h3>
			<ol class="steps">
				<li>Click <strong>New role</strong>, or <strong>Edit</strong> on an existing role.</li>
				<li>Give it a <strong>Name</strong> and a short <strong>Description</strong>.</li>
				<li>Choose <strong>Everything else</strong>: the level of every page and action the role does not set below, including ones added later. Leave it on <strong>Default</strong> to follow the Permissions screen.</li>
				<li>In the list, set each page or action to <strong>Default</strong>, <strong>Open</strong>, <strong>Passcode</strong> or <strong>Locked</strong>. Use <strong>Find a page or action</strong> to search.</li>
				<li>Optionally set the <strong>Profile fields</strong> people with this role may change on their own profile (see <a href="#profile-fields">Profile fields</a>).</li>
				<li>Click <strong>Save role</strong>.</li>
			</ol>
			<figure class="shot" data-shot="access-roles-editor" data-how="#/access/roles?role=<id of Housekeeping> — the role editor: Everything else set to Locked, Dashboard, Rooms and Availability set to Open">
				<img src="images/access-roles-editor.png" alt="Editing the Housekeeping access role" loading="lazy">
				<figcaption>Housekeeping: everything else locked, three pages open.</figcaption>
			</figure>
			<div class="callout tip"><strong>Tip</strong> To build a "deny all, allow a few" role, set <strong>Everything else</strong> to Locked and open only the pages and actions the job needs. Housekeeping is built this way.</div>
			<div class="callout warn"><strong>Important</strong> Changing a role changes everyone who has it, straight away. Deleting a custom role sends its holders back to the default permissions; their personal overrides stay.</div>

			<h2 id="staff-access">Staff access: one person at a time</h2>
			<p>Open <span class="path">Staff &amp; access → Staff access</span>. It lists everyone who can use the dashboard (people with the Manager or Staff role, and administrators), with their access role, the number of personal overrides and whether they have a PIN. Click <strong>Manage</strong> to open a person.</p>
			<figure class="shot" data-shot="access-roles-staff-list" data-how="#/access/staff — several staff, one with an access role and 1 override, one with PIN set, one with No access role">
				<img src="images/access-roles-staff-list.png" alt="The Staff access list" loading="lazy">
				<figcaption>Each person's access role, overrides and PIN status.</figcaption>
			</figure>
			<p>On a person's page you can set:</p>
			<ul>
				<li><strong>Access role</strong>: one of your access roles, or <strong>No access role (defaults)</strong>, which means they simply follow the Permissions screen for their staff role. Everyone starts with no access role, so this is normal.</li>
				<li><strong>Personal overrides</strong>: a level for one page or action, for this person only. Each starts on <strong>Inherit</strong>. Next to each, <strong>Now</strong> shows what applies today and why, for example "Now: Locked · Access role".</li>
				<li><strong>Personal PIN</strong>: see <a href="#pins">PINs</a>.</li>
				<li><strong>Profile fields</strong>: which fields of their own profile this person may change.</li>
			</ul>
			<p>Click <strong>Save overrides</strong> to keep your changes, or <strong>Discard</strong> to drop them.</p>
			<figure class="shot" data-shot="access-roles-person" data-how="#/access/staff?user=<id of Daniel Reed> — Access role Night receptionist, an override on Cancel a booking set to Open, showing Now: Open · Personal override">
				<img src="images/access-roles-person.png" alt="One person's access page with an override" loading="lazy">
				<figcaption>An override for one person; "Now" shows where each level comes from.</figcaption>
			</figure>
			<p>The source shown after <strong>Now</strong> is one of:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Source</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Personal override</strong></td><td>Set on this person</td></tr>
						<tr><td><strong>Access role</strong></td><td>Set by their access role</td></tr>
						<tr><td><strong>Staff role default</strong></td><td>Set on the Permissions screen for their staff role</td></tr>
						<tr><td><strong>Default</strong></td><td>Nobody set it; the page or action's own default applies</td></tr>
						<tr><td><strong>Administrator</strong></td><td>They are a site administrator and cannot be locked out</td></tr>
					</tbody>
				</table>
			</div>

			<h3 id="reset-overrides">Reset overrides</h3>
			<p><strong>Reset overrides</strong> on a person removes all of their overrides; their access role and the defaults apply again. <strong>Reset all overrides</strong> on the list does it for everyone. Both ask for a PIN by default.</p>
			<p>Nobody can change their own permissions or reset their own overrides; ask an administrator. Only an administrator can change an administrator's permissions or PIN.</p>
			<div class="callout tip"><strong>Tip</strong> Use an override for a one-off exception. If several people need the same exception, make an access role instead: overrides are easy to forget.</div>

			<h2 id="pins">PINs</h2>
			<p>When a page or action is set to <strong>Passcode</strong>, the person confirms it with a PIN of <strong>4 to 8 digits</strong>. PINs are stored securely and are never shown again, not even to administrators.</p>

			<h3 id="personal-pin">Personal PIN</h3>
			<p>On <span class="path">Staff &amp; access → Staff access</span>, open the person and use <strong>Set PIN</strong> or <strong>Change PIN</strong> under <strong>Personal PIN</strong>, or <strong>Remove</strong> to clear it. Tell the person their PIN. Staff can also choose or change their own PIN on <strong>My profile</strong> if the <strong>Personal PIN</strong> profile field is allowed for them (see <a href="staff.php#self-service">Staff self-service</a>). Changing a PIN ends any PIN confirmation still open for that person.</p>

			<h3 id="fallback-pin">The shared fallback PIN</h3>
			<p>The fallback PIN is a shared PIN for staff who have no personal PIN. Administrators are never asked for it. Someone who has their own PIN must use it; the fallback does not work for them. Set it under <span class="path">Settings → Passcodes</span> with <strong>Set PIN</strong> (or <strong>Replace</strong>, <strong>Remove</strong>). Changing or removing it, or switching it off, ends every confirmation made with the old one.</p>
			<p>A person with neither a personal PIN nor a usable fallback PIN sees "You do not have a PIN yet. Ask a manager to set one for you." when they reach a protected action.</p>

			<h3 id="admin-pin">Administrators and PINs</h3>
			<p>An administrator is asked for a PIN only if they set a personal PIN for themselves, to protect a screen they leave signed in. Without one, they go straight through, even when a fallback PIN is set.</p>
			<p>An administrator who forgets their PIN clicks <strong>Forgot your PIN?</strong> in the PIN dialog, enters their WordPress password and chooses a new PIN. Five wrong passwords lock it for 15 minutes.</p>
			<div class="callout">A PIN does not limit a WordPress administrator, who controls the whole site. Give people who should not see hotel data a lower WordPress role, such as Editor, and no hotel role.</div>

			<h3 id="lockout">Wrong PINs</h3>
			<p>After <strong>5 wrong PINs</strong> in a row the person is locked out of PIN confirmation for <strong>15 minutes</strong>. The PIN window counts down the attempts left ("Wrong PIN. 4 attempts left."), and the lockout is recorded in the <a href="activity-log.php">activity log</a>. A correct PIN entered during the lockout is still refused until the 15 minutes are over.</p>

			<h2 id="passcode-settings">Settings → Passcodes</h2>
			<p>Open <span class="path">Settings → Passcodes</span>. Changing these settings needs the <strong>Manage permissions</strong> permission, and each change is recorded as a permission change.</p>
			<figure class="shot" data-shot="access-roles-passcode-settings" data-how="#/settings — Passcodes tab, After inactivity selected with 5 minutes, One PIN covers Everything, fallback PIN Set">
				<img src="images/access-roles-passcode-settings.png" alt="The Passcodes settings tab" loading="lazy">
				<figcaption>How long a PIN lasts, what it unlocks, and the fallback PIN.</figcaption>
			</figure>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>Options</th><th>Default</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>A PIN stays valid for</strong></td>
							<td><strong>After inactivity</strong>: the PIN is asked again after this many <strong>minutes without activity</strong> (up to 240); each protected page or action starts the time again. <strong>Until sign-out</strong>: staff enter their PIN once, and it is asked again after they close the browser or sign out.</td>
							<td>After inactivity, 5 minutes</td>
						</tr>
						<tr>
							<td><strong>One PIN covers</strong></td>
							<td><strong>Everything</strong>: one PIN unlocks every protected page and action until it expires. <strong>One page or action</strong>: each protected page or action asks for its own PIN.</td>
							<td>Everything</td>
						</tr>
						<tr>
							<td><strong>Allow the fallback PIN</strong></td>
							<td>Staff without a personal PIN may confirm with the shared PIN. Administrators are never asked for it.</td>
							<td>On</td>
						</tr>
						<tr>
							<td><strong>Fallback PIN</strong></td>
							<td>4 to 8 digits. Write-only: shown as <strong>Set</strong> or <strong>Not set</strong>.</td>
							<td>Not set</td>
						</tr>
						<tr>
							<td><strong>Profile fields</strong></td>
							<td>Which fields staff may change on their own profile.</td>
							<td>See below</td>
						</tr>
						<tr>
							<td><strong>Locked message</strong></td>
							<td>What staff see when they reach something they may not use, up to 300 characters. Leave it empty to use "You do not have access to this. Ask a manager if you need it."</td>
							<td>Empty</td>
						</tr>
					</tbody>
				</table>
			</div>

			<h2 id="default-passcode">Actions that ask for a PIN by default</h2>
			<p>With Advanced staff access on, these start on <strong>Passcode</strong> for anyone not covered by an access role or an override. You can change any of them on the Permissions screen.</p>
			<ul>
				<li>The Sales report</li>
				<li>Cancel a booking</li>
				<li>Edit a room on a booking, and remove a room from a booking</li>
				<li>Remove a booking note, and remove a guest note</li>
				<li>Change the payment status</li>
				<li>Regenerate an invoice</li>
				<li>Ban a guest</li>
				<li>Export a report</li>
				<li>Reset personal permission overrides</li>
			</ul>
			<p>For the Manager staff role, <strong>Manage permissions</strong>, <strong>Reset personal permission overrides</strong> and <strong>Void a payment</strong> also start on Passcode.</p>

			<h2 id="profile-fields">Profile fields</h2>
			<p>Staff with Pro's self-service can edit parts of their own profile. Each field is <strong>Allowed</strong> or <strong>Restricted</strong>. A restricted field shows as locked with "Only a manager can change this."</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Allowed by default</th><th>Restricted by default</th></tr>
					</thead>
					<tbody>
						<tr>
							<td>First name, Last name, Photo, Personal PIN, Password</td>
							<td>Username, Date of birth, Address, Marital status, Number of children, Phone, E-mail, Emergency contact</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>Like page permissions, the setting comes in layers: <span class="path">Settings → Passcodes</span> for everyone, then the access role, then the person on Staff access, each overriding the one before. Administrators may always change every field of their own profile.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="activity-log.php">Activity log</a>: permission changes and PIN failures are recorded</li>
				<li><a href="staff.php">Staff records</a>: choosing an access role when you add an employee</li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
