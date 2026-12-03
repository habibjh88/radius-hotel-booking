<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Find, add and edit guest records, see each guest\'s stays and notes, ban a guest, and handle personal data requests.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Guests</h1>
			<p class="lead">Every guest has one record: contact details, identity document, every stay and the team's notes. The guest is recognised when they come back, at the desk or on your website.</p>

			<div class="callout pro"><strong>Pro</strong> adds a <strong>History</strong> tab to each guest record, from the activity log. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="guest-list">The guest list</h2>
			<p>Open <strong>Guests</strong> in the dashboard menu. Each row shows the guest's name and reference, <strong>Phone</strong>, <strong>E-mail</strong>, <strong>Standing</strong>, number of <strong>Stays</strong> and <strong>Last stay</strong>. Click a row to open the guest.</p>
			<p>Search with <strong>Name, phone or e-mail</strong>. Part of a name works, accents and capitals do not matter, and a phone number is found however it was typed (with or without spaces or the country code). Use <strong>Show</strong> to switch between <strong>All guests</strong> and <strong>Banned</strong>.</p>
			<figure class="shot" data-shot="guests-list" data-how="#/guests — All guests, about 10 guests, one of them Banned, one with No e-mail">
				<img src="images/guests-list.png" alt="The guest list" loading="lazy">
				<figcaption>The guest list, with search and the Banned filter.</figcaption>
			</figure>
			<p>Guests are added automatically when they book at the desk or on your website. Guests are not WordPress users; a guest can be linked to a website account (see below).</p>

			<h2 id="add-guest">Add a guest</h2>
			<ol class="steps">
				<li>On the guest list, click <strong>Add guest</strong>.</li>
				<li>Enter the <strong>First name</strong> and <strong>Last name</strong>.</li>
				<li>Enter a <strong>Phone</strong> number, an <strong>E-mail (optional)</strong>, or both. One of the two is needed. The phone is best: it finds the guest next time.</li>
				<li>Optionally choose an <strong>Identity document</strong> type and enter the <strong>Document number</strong>.</li>
				<li>Click <strong>Add guest</strong>.</li>
			</ol>
			<p>If the phone number or e-mail already belongs to a guest, the dialog says <strong>This guest is already on file</strong> and shows that guest with <strong>same phone</strong> or <strong>same e-mail</strong>. Click <strong>Use this guest</strong> to open the existing record instead of creating a duplicate. A phone number and an e-mail address can each belong to only one guest.</p>
			<figure class="shot narrow" data-shot="guests-add" data-how="#/guests — Add guest dialog, phone typed that matches an existing guest, showing This guest is already on file">
				<img src="images/guests-add.png" alt="The Add a guest dialog with a match" loading="lazy">
				<figcaption>Adding a guest: a guest already on file is offered instead.</figcaption>
			</figure>
			<div class="callout">A guest saved without an e-mail shows <strong>No e-mail</strong>. The plugin never sends e-mail to such a guest.</div>

			<h2 id="guest-record">The guest record</h2>
			<p>The record shows:</p>
			<ul>
				<li><strong>The header</strong>: the name, guest reference, standing, number of stays and the date of the last stay, with <strong>Edit</strong> and <strong>Ban</strong> (or <strong>Lift ban</strong>).</li>
				<li><strong>Contact</strong>: phone and e-mail (<strong>None given</strong> when there is none).</li>
				<li><strong>Identity document</strong>: the type and the number, masked. <strong>Show number</strong> reveals it to staff allowed to see identity numbers; each reveal is recorded in the activity log.</li>
				<li><strong>Website account</strong>: the WordPress account that books as this guest, if any.</li>
				<li>When and by whom the guest was added (<strong>the website</strong> for an online booking).</li>
				<li>The <strong>Stays</strong> and <strong>Notes</strong> tabs, plus <strong>History</strong> with Pro.</li>
			</ul>
			<figure class="shot" data-shot="guests-record" data-how="#/guests/ID — a guest Maria Lopez with 3 stays, an identity document on file (masked), one caution note">
				<img src="images/guests-record.png" alt="A guest record" loading="lazy">
				<figcaption>A guest record with contact, identity document and stays.</figcaption>
			</figure>

			<h3>Stays</h3>
			<p>The <strong>Stays</strong> tab lists every booking for the guest, newest first: dates, rooms and rate plans, booking and payment status, and total. Each stay links to its booking, with <strong>Invoice</strong> and <strong>Edit</strong> next to it.</p>

			<h3>Notes</h3>
			<p>Notes help the team remember what matters about a guest: preferences, incidents, promises. Click <strong>Add note</strong>, choose the kind of note (<strong>Note</strong>, <strong>Caution</strong> or <strong>Warning</strong>), write it and save. Each note shows its author and time and can be edited or removed; the activity log keeps a copy of a removed note.</p>
			<p>A guest's notes also appear on every one of their bookings, in the <strong>Guest notes</strong> tab, so the desk sees a caution at check-in.</p>

			<h3>History <span class="badge pro">Pro</span></h3>
			<p>With the <strong>Activity log</strong> Pro feature on, the <strong>History</strong> tab lists every change to the guest: who did it, when, and the values before and after. See <a href="activity-log.php">Activity log</a>.</p>

			<h2 id="edit-guest">Edit a guest</h2>
			<p>Click <strong>Edit</strong> on the guest record, or on the <strong>Guest</strong> panel of a booking. Change the name, phone, e-mail or identity document, then click <strong>Save</strong>. Every change is recorded in the activity log.</p>
			<ul>
				<li>The document number on file is not shown in the form. Leave <strong>New number</strong> empty to keep it. Staff allowed to see identity numbers can click <strong>Show the number on file</strong> to correct it.</li>
				<li>Tick <strong>Remove the document on file</strong> to delete the document.</li>
			</ul>
			<p>The list of identity document types (National ID card, Passport, Driver license and others) is set under <span class="path">Settings → Public booking</span>.</p>

			<h2 id="website-account">Link a website account</h2>
			<p>A guest who books on your website while signed in gets their details, identity document included, filled in on the booking form. To connect an existing guest to their account, click <strong>Link an account</strong> in the <strong>Website account</strong> panel, search by <strong>Username, e-mail or name</strong> and click <strong>Link</strong>. Only link an account you know is theirs.</p>
			<ul>
				<li><strong>Change</strong> picks another account. An account already linked to another guest shows <strong>Move here</strong>; moving it unlinks the other guest.</li>
				<li><strong>Unlink</strong> removes the link. The account itself is kept.</li>
			</ul>
			<p>See <a href="guest-accounts.php">Guest accounts</a>.</p>

			<h2 id="ban">Ban a guest</h2>
			<p>Click <strong>Ban</strong> on the guest record, give a <strong>Reason</strong> and confirm with <strong>Ban guest</strong>. A banned guest cannot be booked, at the desk or online, until the ban is lifted. The record shows who banned the guest, when and why, and the guest is marked <strong>Banned</strong> in the list and on their bookings.</p>
			<p>To end it, click <strong>Lift ban</strong> and give a reason. The guest can be booked again, and the reason is recorded in the activity log.</p>

			<h2 id="privacy">Privacy and personal data</h2>
			<p>Guests are part of WordPress's own privacy tools. A site administrator handles a guest's request under <span class="path">Tools → Export Personal Data</span> or <span class="path">Tools → Erase Personal Data</span>, using the guest's e-mail address. WordPress e-mails the guest to confirm the request first.</p>
			<ul>
				<li><strong>Export</strong> includes the guest record (reference, name, phone, e-mail, identity document, stays, last stay, guest since) and each booking (reference, status, dates, rooms, guests, total, paid, special requests and invoice numbers).</li>
				<li><strong>Erase</strong> anonymises the guest instead of deleting them: the name becomes <strong>Erased guest</strong>, and the phone, e-mail, identity document, guest notes and the bookings' special requests are cleared. Bookings, payments and issued invoices are kept as accounting records; an issued invoice keeps the name printed on it.</li>
				<li>A guest with a booking that is awaiting approval, confirmed or checked in is skipped. Erase again once the stay is over or cancelled.</li>
			</ul>
			<div class="callout warn"><strong>Important</strong> The tools find a guest by e-mail only (the guest's own, or that of their linked website account). A guest saved with a phone number only must be edited by hand.</div>
			<p><span class="path">Settings → Privacy → Policy Guide</span> in WordPress has suggested text about guest data for your privacy policy.</p>

			<h3>Masked details on guest pages</h3>
			<p>Guests reach their invoice and receipt pages through a private link. With <strong>Mask guest details on public pages</strong> on (the default, under <span class="path">Settings → Guest accounts</span>), those pages show the name as "Maria L.", the e-mail partly hidden and only the last digits of the phone. The booking confirmation page shows the full name and never the phone or e-mail. Staff screens and e-mails always show everything.</p>

			<h2 id="permissions">Who can do what</h2>
			<p>Opening the guest list, adding, editing, seeing identity numbers, banning, linking website accounts and writing notes each have their own permission. See <a href="permissions.php">Permissions</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="bookings.php">Managing bookings</a></li>
				<li><a href="new-booking.php">Taking a booking</a></li>
				<li><a href="guest-accounts.php">Guest accounts</a></li>
				<li><a href="exports.php">Exports &amp; archiving</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
