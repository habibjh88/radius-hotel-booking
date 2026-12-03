<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Keep a complete file for each employee: personal details, contracts, documents, notes and history, and let staff update their own profile.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Staff records <span class="badge pro">Pro</span></h1>
			<p class="lead">Keep one file per employee, with their sign-in, personal and contact details, contracts, documents, notes and full change history. Staff can keep their own profile up to date within the fields you allow.</p>

			<div class="callout">Two features under <span class="path">Settings → Pro features</span>: <strong>Staff records</strong> and <strong>Staff self-service</strong> (which needs Staff records). Both are on by default.</div>

			<h2 id="staff-list">The Staff screen</h2>
			<p>Open <span class="path">Staff &amp; access → Staff</span>. The list shows each employee's name, job title, department, shift, phone, access role and status.</p>
			<ul>
				<li><strong>Show</strong>: <strong>Active</strong>, <strong>Deactivated</strong> or <strong>All</strong>.</li>
				<li><strong>All departments</strong> and <strong>All job titles</strong>: narrow the list.</li>
				<li>Search by name, employee number, phone or job.</li>
			</ul>
			<figure class="shot" data-shot="staff-list" data-how="#/staff — five active employees including Daniel Reed (Receptionist, Reception), with shifts and access roles filled in">
				<img src="images/staff-list.png" alt="The Staff list" loading="lazy">
				<figcaption>Your team, with their job, shift and access role.</figcaption>
			</figure>

			<h3 id="deactivate">Deactivate an employee</h3>
			<p>Click <strong>Deactivate</strong> on the list or on the employee's file. The person is signed out at once and cannot sign in again. Their file, bookings and history are kept. <strong>Reactivate</strong> lets them sign in again with their user name and password.</p>
			<div class="callout tip"><strong>Tip</strong> Ending a contract does not deactivate anyone. When someone leaves, end their contract <em>and</em> deactivate them.</div>

			<h3 id="departments">Departments and job titles</h3>
			<p>The lists to pick from on staff files and contracts are set under <span class="path">Settings → Staff</span>: <strong>Departments</strong> (for example Reception, Housekeeping, Kitchen) and <strong>Job titles</strong> (for example Receptionist, Supervisor, Cook). Removing an entry does not change the files that already use it; it is just no longer offered for new files and contracts.</p>

			<h2 id="add-employee">Add an employee</h2>
			<p>Click <strong>Add staff</strong>. The form has two steps.</p>
			<ol class="steps">
				<li><strong>Who they are.</strong> First name, last name and phone are required. Add an e-mail if you want to send them a password link, and optionally the date of birth, marital status, address, number of children, job title and department. Click <strong>Next</strong>.</li>
				<li><strong>How they sign in.</strong> Choose <strong>New sign-in</strong> to create a WordPress account with the Staff role, or <strong>Existing sign-in</strong> to link an account that already opens the dashboard but has no staff file.</li>
				<li>For a new sign-in, enter the <strong>User name</strong> (it cannot be changed later), then either <strong>Set a password</strong> (at least 8 characters; give it to them in person, or use <strong>Suggest a password</strong>) or <strong>E-mail them a link</strong> to choose their own.</li>
				<li>Pick an <strong>Access role</strong>, or leave <strong>Staff defaults</strong>. See <a href="access-roles.php">Access roles &amp; PINs</a>.</li>
				<li>Optionally set a <strong>PIN</strong> of 4 to 8 digits, used to confirm protected actions.</li>
				<li>Click <strong>Add staff</strong>.</li>
			</ol>
			<figure class="shot" data-shot="staff-add-step2" data-how="#/staff/new — step 2 of 2 for Daniel Reed: New sign-in, user name filled in, E-mail them a link selected, Access role Receptionist">
				<img src="images/staff-add-step2.png" alt="Step 2 of adding a staff member" loading="lazy">
				<figcaption>Step 2: the sign-in, access role and PIN.</figcaption>
			</figure>
			<p>When you link an existing sign-in, that account's password, access role and PIN stay as they are.</p>

			<h2 id="employee-file">The employee file</h2>
			<p>Click a name on the list to open the file. The header shows the person's access and whether they are deactivated. The file is split into tabs:</p>
			<figure class="shot" data-shot="staff-file-personal" data-how="#/staff/<id of Daniel Reed> — the Personal tab with details filled in and the Statutory numbers box showing masked numbers">
				<img src="images/staff-file-personal.png" alt="An employee file on the Personal tab" loading="lazy">
				<figcaption>The employee file, Personal tab.</figcaption>
			</figure>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Tab</th><th>What it holds</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Personal</strong></td><td>First and last name, date of birth, marital status, number of children; phone, e-mail and address; the statutory numbers (social security and tax numbers).</td></tr>
						<tr><td><strong>Emergency contact</strong></td><td>Full name, relationship, phone and address of the person to call.</td></tr>
						<tr><td><strong>Employment</strong></td><td>The current job and the history of contracts.</td></tr>
						<tr><td><strong>Pay</strong></td><td>How they are paid, their schedule and shift, additional pay and deductions. Shown when Payroll is on and payroll is not locked for you. See <a href="payroll.php#pay-tab">Payroll</a>.</td></tr>
						<tr><td><strong>Notes</strong></td><td>Notes about the employee, with who wrote them and when.</td></tr>
						<tr><td><strong>History</strong></td><td>Every change to the file, from the <a href="activity-log.php">activity log</a>. Shown when the Activity log feature is on.</td></tr>
						<tr><td><strong>Documents</strong></td><td>Contracts, ID copies, diplomas and other files. Only for staff who may edit employee files.</td></tr>
						<tr><td><strong>Account</strong></td><td>The user name and e-mail, the password, the access role and the personal PIN.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Edit a tab and click <strong>Save</strong>, or <strong>Undo changes</strong> to drop your edits.</p>

			<h3 id="contracts">Contracts</h3>
			<p>On the <strong>Employment</strong> tab, <strong>Contracts</strong> lists every contract the person has had. Click <strong>Add a contract</strong> and fill in the status (Active or Ended), job type (Full time, Part time, Fixed-term contract, Internship or Other), job title, department, start date, optional end date and notes.</p>
			<ul>
				<li>Adding an active contract ends the current one on the day before the new one starts, so the history has no overlap.</li>
				<li><strong>End</strong> closes a contract on a <strong>Last day</strong>, with an optional reason. The employee stays active and can still sign in; deactivate them separately if they leave.</li>
				<li><strong>Delete</strong> is only for a contract entered by mistake: it removes it from the history. To close a contract, end it instead.</li>
			</ul>
			<figure class="shot" data-shot="staff-file-employment" data-how="#/staff/<id of Daniel Reed> — Employment tab with a current Full time contract and one ended Fixed-term contract below">
				<img src="images/staff-file-employment.png" alt="The Employment tab with the contract history" loading="lazy">
				<figcaption>The current job and the contract history.</figcaption>
			</figure>

			<h3 id="documents">Documents</h3>
			<p>On the <strong>Documents</strong> tab, click <strong>Add a document</strong>, choose a file (PDF, image, Word or OpenDocument, up to 10 MB or your server's upload limit if lower), a category (Contract, Identity document, Diploma or certificate, Medical, Other) and an optional title, then <strong>Upload</strong>.</p>
			<p>Documents are kept in protected storage, not in the public media library. Only staff who may edit employee files can open or download them, and every opening is recorded. <strong>Delete</strong> removes a file for good; the history keeps its title and who deleted it.</p>

			<h3 id="sensitive-numbers">Masked sensitive numbers</h3>
			<p>The social security and tax numbers are shown masked, for example <code>••••3456</code>. People with the <strong>See social security and tax numbers</strong> permission can click <strong>Show numbers</strong> to see them in full; each time they do, it is recorded in the activity log. The activity log never stores the date of birth, address, statutory numbers or emergency contact: it only records that they changed.</p>

			<h3 id="account-tab">Account</h3>
			<p>The <strong>Account</strong> tab has two parts:</p>
			<ul>
				<li><strong>Sign-in</strong>: the user name and e-mail. Use <strong>Set password</strong> to type a new password (at least 8 characters), or <strong>E-mail a password link</strong>.</li>
				<li><strong>Access and PIN</strong>: the access role (or <strong>Staff defaults</strong>), and the personal PIN, which you can set or remove. You cannot change your own access role.</li>
			</ul>

			<h3 id="staff-permissions">Who can do what</h3>
			<p>The Staff page and each staff action (add an employee, edit an employee file, deactivate or reactivate, see social security and tax numbers, manage employment contracts, employee notes) start <strong>Locked</strong> for the Staff role and open for Manager. Change them under <a href="permissions.php">Permissions</a>.</p>

			<h2 id="self-service">Staff self-service</h2>
			<p>Each member of staff gets a <strong>My account</strong> group in the dashboard menu, also reachable from their avatar menu. It holds <strong>My profile</strong>, and, when the features are on, <strong>My paychecks</strong> (<a href="payroll.php#my-paychecks">Payroll</a>) and <strong>My attendance</strong> (<a href="attendance.php#self-check-in">Attendance</a>).</p>

			<h3 id="my-profile">My profile</h3>
			<p>On <strong>My profile</strong>, staff see their own details and can change the fields you allow: about them, their contact details, their emergency contact and their photo. A field they may not change shows <strong>Locked</strong> with "Only a manager can change this." If they try to change it anyway, the server refuses.</p>
			<figure class="shot" data-shot="staff-my-profile" data-how="#/me/profile — signed in as Daniel Reed (Staff role, default profile fields): name and photo editable, phone and date of birth shown as Locked">
				<img src="images/staff-my-profile.png" alt="The My profile screen of a staff member" loading="lazy">
				<figcaption>Staff edit their own profile; restricted fields are locked.</figcaption>
			</figure>
			<p>By default staff may change their first and last name, photo, personal PIN and password. Username, date of birth, address, marital status, number of children, phone, e-mail and emergency contact are restricted. Change this for everyone, per access role or per person; see <a href="access-roles.php#profile-fields">Profile fields</a>.</p>

			<h3 id="password-and-pin">Password and PIN</h3>
			<ul>
				<li><strong>Password</strong>: staff enter their current password and the new one twice (at least 8 characters). Changing it signs them out on every other device.</li>
				<li><strong>Personal PIN</strong>: staff confirm with their current PIN, or with their password if they forgot it, then enter the new PIN twice (4 to 8 digits). Changing it ends any PIN confirmation still open.</li>
			</ul>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="access-roles.php">Access roles &amp; PINs</a></li>
				<li><a href="payroll.php">Payroll</a></li>
				<li><a href="attendance.php">Attendance</a></li>
				<li><a href="final-settlements.php">Final settlements</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
