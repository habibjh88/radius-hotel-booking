<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Set up payment methods, record payments and refunds, follow up overdue bookings, and print invoices and receipts.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Payments &amp; invoices</h1>
			<p class="lead">Guests pay by the methods you set up, such as cash, card or bank transfer, and your staff record each payment on the booking. This page covers the payment methods, the payment deadline, recording payments and refunds, following up unpaid bookings, and invoices and receipts.</p>

			<div class="callout pro"><strong>Pro</strong> adds PDF invoices and receipts attached to guest e-mails, a photo of the payment proof, a booking QR code on documents, automatic release of unpaid bookings and a <a href="cash-register.php">cash register</a> per shift. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="how-it-works">How payment works</h2>
			<p>There is no online card payment. A booking is made unpaid and its rooms are kept for the guest. The guest receives payment instructions and an invoice. When money comes in, a staff member records it on the booking.</p>
			<p>The payment status is never set by hand. It follows the payments recorded:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Status</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Unpaid</strong></td><td>Nothing has been paid yet.</td></tr>
						<tr><td><strong>Partially paid</strong></td><td>Some money came in, but less than the total.</td></tr>
						<tr><td><strong>Paid</strong></td><td>The total has been paid.</td></tr>
						<tr><td><strong>Refunded</strong></td><td>Money was paid and has all been given back.</td></tr>
						<tr><td><strong>Overdue</strong></td><td>Unpaid or partly paid, and the payment deadline has passed.</td></tr>
						<tr><td><strong>On hold</strong></td><td>A flag your staff set while waiting for money the guest promised. See <a href="#on-hold">On hold</a>.</td></tr>
					</tbody>
				</table>
			</div>

			<h2 id="payment-methods">Payment methods</h2>
			<p>Open <span class="path">Settings → Payments</span>. The methods are listed in the order guests see them. Guests get the instructions on their booking page and in the e-mail; staff pick a method when they record a payment.</p>
			<p>A new site starts with three methods: <strong>Cash at the desk</strong> and <strong>Card at the desk</strong> switched on, and <strong>Bank transfer</strong> switched off. Edit them, remove them or add your own, up to 20, for example a mobile money service.</p>

			<figure class="shot" data-shot="payments-settings-methods" data-how="#/settings — Payments tab, with Cash at the desk, Card at the desk and a Bank transfer method switched on and its account details filled in">
				<img src="images/payments-settings-methods.png" alt="The payment methods in Settings" loading="lazy">
				<figcaption>Payment methods, each with its instructions for the guest.</figcaption>
			</figure>

			<p>Each method has these fields:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Field</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Offer this method</strong></td><td>The switch at the top of the card. A method switched off is not offered to guests or staff.</td></tr>
						<tr><td><strong>Name</strong></td><td>What guests and staff see, for example "Bank transfer". Required, up to 60 characters.</td></tr>
						<tr><td><strong>Short name</strong></td><td>Used on the dashboard, where space is tight, for example "Cash". Guests always see the full name.</td></tr>
						<tr><td>Icon</td><td>Shown beside the name on the guest's booking page. Left empty, one is picked from the name.</td></tr>
						<tr><td><strong>Offered on</strong></td><td><strong>Dashboard and website</strong>: staff can record payments with it, and guests see it with its instructions. <strong>Dashboard only</strong>: staff can record payments with it, but guests never see it on the website or in e-mails.</td></tr>
						<tr><td><strong>Instructions for the guest</strong></td><td>How to pay. You can use the tags below.</td></tr>
						<tr><td><strong>Account details</strong></td><td>The number or account to pay into, shown under the instructions. Optional.</td></tr>
						<tr><td><strong>Payment reference</strong></td><td><strong>Not asked</strong>, <strong>Optional</strong> or <strong>Required</strong>. When required, a payment by this method cannot be saved without its reference, so it can be checked later.</td></tr>
						<tr><td><strong>Name of the reference</strong></td><td>What staff are asked for, for example "Transaction ID". Defaults to "Reference".</td></tr>
						<tr><td><strong>Receipt photo</strong> <span class="badge pro">Pro</span></td><td><strong>Not asked</strong>, <strong>Optional</strong> or <strong>Required</strong>. See <a href="#receipt-photo">Receipt photos</a>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Use <strong>Move up</strong> and <strong>Move down</strong> to change the order, and <strong>Add a method</strong> to add one. A default method you removed can be put back from the <strong>Add back</strong> links.</p>

			<h3 id="merge-tags">Tags in the instructions</h3>
			<p>These tags are replaced for each booking:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Tag</th><th>Replaced by</th></tr>
					</thead>
					<tbody>
						<tr><td><code>{amount}</code></td><td>The amount still to pay.</td></tr>
						<tr><td><code>{reference}</code></td><td>The booking reference the guest should quote.</td></tr>
						<tr><td><code>{deadline}</code></td><td>The payment deadline, or "your arrival" when there is none.</td></tr>
						<tr><td><code>{hotel_name}</code></td><td>Your hotel's name from <span class="path">Settings → General</span>.</td></tr>
					</tbody>
				</table>
			</div>
			<p>For example: "Transfer {amount} to the account below before {deadline}, with {reference} as the transfer reference." A guest of Radius Hotel then reads "Transfer $240.00 to the account below before …, with RH-1042 as the transfer reference."</p>
			<div class="callout">Guests only see the instructions while money is due on a booking that is still going ahead. Once the booking is paid or cancelled, they disappear.</div>

			<h2 id="deadline">Payment deadline</h2>
			<p>Every unpaid booking gets a deadline. Set it in <span class="path">Settings → Booking rules → Payment deadline</span>:</p>
			<ul>
				<li><strong>Due after booking</strong>: how many hours after the booking is made. Default 24. <strong>0</strong> means no deadline.</li>
				<li><strong>At the latest, before arrival</strong>: the deadline never falls later than this many hours before the first stay starts. Default 2.</li>
			</ul>
			<p>With the defaults, a booking made on Monday at 10:00 for Friday is due Tuesday at 10:00. A booking made on Monday at 10:00 for Monday at 20:00 is due at 18:00.</p>
			<p>If the guest arrives so soon that the "before arrival" time has already passed when the booking is made, the booking is due by arrival instead, so it is not overdue the moment it is made.</p>
			<p>The deadline is stored on the booking. Changing the settings later does not move the deadline of existing bookings. It is worked out again only when the first stay of the booking changes, for example when a room is added or changed.</p>
			<p>The booking shows <strong>Payment due in …</strong> with a countdown, and the guest sees "Please pay before …" on their booking page. Once the deadline passes, the booking shows the <strong>Overdue</strong> badge with "Was due … ago". A checked-in guest, or a booking with nothing to pay, is never overdue.</p>
			<div class="callout warn"><strong>Important</strong> Nothing happens on its own when a deadline passes in the free plugin. The booking stays, and appears on the <a href="#follow-up">Payments</a> screen for your staff to remind the guest or release the rooms. Pro can <a href="#auto-release">release unpaid bookings automatically</a>.</div>

			<h2 id="paid-at-booking">Payment when the booking is made</h2>
			<p>When you take a booking at the desk, the last step has a <strong>Payment</strong> choice: <strong>Unpaid</strong> or <strong>Paid now</strong>. With <strong>Paid now</strong>, choose the method under <strong>Paid by</strong> (the first enabled method is preselected) and add the reference if the method asks for one. The full total is then recorded as a real payment, with a receipt, exactly as if you had recorded it on the booking afterwards. See <a href="new-booking.php">Taking a booking</a>.</p>

			<h2 id="money-panel">The Money panel on a booking</h2>
			<p>Open a booking from <strong>Bookings</strong>. The <strong>Money</strong> panel shows the rooms, any discount, the included tax, the <strong>Total</strong>, what was <strong>Paid</strong> and the <strong>Balance due</strong>. If a room was removed after the guest paid, the balance reads <strong>Refund owed</strong> instead.</p>
			<p>Below the totals you find the invoice, the methods the guest paid by (<strong>Paid by</strong>), the <strong>On hold</strong> switch and the <strong>Payments</strong> history.</p>

			<figure class="shot" data-shot="payments-money-panel" data-how="#/bookings/ID — a confirmed booking with 2 rooms, total $480, one bank transfer payment of $200 recorded with a reference, status Partially paid">
				<img src="images/payments-money-panel.png" alt="The Money panel of a booking" loading="lazy">
				<figcaption>The Money panel: totals, invoice, and the payment history.</figcaption>
			</figure>

			<h3 id="record-payment">Recording a payment</h3>
			<ol class="steps">
				<li>On the booking, click <strong>Record payment</strong>.</li>
				<li>The <strong>Amount</strong> is filled in with the balance due. Change it for a partial payment.</li>
				<li>Choose the <strong>Method</strong>.</li>
				<li>Enter the <strong>Reference</strong>: the transaction number, or anything to find the payment by. Some methods require it.</li>
				<li>Check <strong>Received</strong>: the date and time the money came in. It defaults to now, and cannot be in the future.</li>
				<li>Add a <strong>Note</strong> if useful, then click <strong>Record payment</strong>.</li>
			</ol>

			<figure class="shot narrow" data-shot="payments-record-dialog" data-how="#/bookings/ID — Record payment dialog open on a booking with $280 due, method Bank transfer chosen, a reference typed">
				<img src="images/payments-record-dialog.png" alt="The Record a payment dialog" loading="lazy">
				<figcaption>Recording a payment, with the amount prefilled.</figcaption>
			</figure>

			<p>The payment status, the balance and the receipt are updated at once, and the guest gets the <strong>Payment received</strong> e-mail with the receipt (when the guest has an e-mail address and the e-mail is switched on in <span class="path">Settings → E-mail</span>).</p>
			<p>A payment cannot be more than the balance due. If nothing is due, the dialog says so. If two staff members record the full balance at the same moment, only the first is saved.</p>

			<h3 id="partial-payments">Partial payments</h3>
			<p>Record each instalment as it comes in. Maria Lopez pays $200 by bank transfer on a $480 booking: the booking shows <strong>Partially paid</strong> with $280 due. When she pays the remaining $280 in cash at arrival, it shows <strong>Paid</strong>, and <strong>Paid by</strong> lists both methods.</p>

			<h3 id="refunds">Refunds</h3>
			<p>Once something has been paid, the booking offers <strong>Record refund</strong> (or choose <strong>Refund</strong> under <strong>Type</strong> in the dialog). The amount is filled in with the refund owed after a room came off, or else with what was paid. A refund cannot be more than what was paid. When all the money has been given back, the status becomes <strong>Refunded</strong>.</p>
			<p>Refunds have no receipt number, and no receipt e-mail is sent.</p>

			<h3 id="void">Voiding a payment recorded by mistake</h3>
			<p>Payments are never edited or deleted. To correct a mistake, click <strong>Void</strong> on the payment row, give a reason, and confirm with <strong>Void payment</strong>. The payment stays in the history, struck through with "Voided: <em>reason</em>", and no longer counts. Then record the correct payment.</p>
			<p>If money was refunded against a payment, void the refund first. Voiding is locked by default: a site administrator can open it to a role in <a href="permissions.php">Permissions</a> (<strong>Void a payment</strong>).</p>

			<h3 id="on-hold">On hold</h3>
			<p>Switch <strong>On hold</strong> on when the guest has promised a payment and you are waiting for it. An <strong>On hold</strong> badge shows on the booking and on the follow-up list. The first payment recorded takes the booking off hold. The switch is hidden once the booking is paid.</p>
			<p>On hold does not stop the booking from becoming overdue. It does stop Pro's <a href="#auto-release">automatic release</a>; staff can still release a held booking by hand.</p>

			<h2 id="follow-up">Following up unpaid bookings</h2>
			<p>Open <strong>Payments</strong> in the Front desk menu. <strong>Payments to follow up</strong> lists every unpaid or partly paid booking past its payment deadline, the oldest first: the booking, the guest and their phone, the arrival date, what is <strong>Still due</strong> and how late it is. The list refreshes every minute.</p>

			<figure class="shot" data-shot="payments-follow-up" data-how="#/payments — Payments to follow up with 2 overdue bookings, one of them On hold, the row action menu open on the other">
				<img src="images/payments-follow-up.png" alt="The Payments to follow up list" loading="lazy">
				<figcaption>Bookings past their payment deadline.</figcaption>
			</figure>

			<p>Each row has two actions. They are also on the booking itself, as <strong>Remind</strong> (while money is due) and <strong>Release</strong> (once it is overdue).</p>
			<ul>
				<li><strong>Remind</strong> sends the guest the <strong>Payment reminder</strong> e-mail: what is still due, how to pay, the reference and their links. It needs a guest e-mail address and the reminder switched on in <span class="path">Settings → E-mail</span>.</li>
				<li><strong>Release</strong> cancels the booking for non-payment. After you confirm, its rooms are free again at once, the reason "Not paid by the deadline." is stored, the invoice is marked cancelled, and the guest gets the <strong>Booking released (unpaid)</strong> e-mail.</li>
			</ul>
			<p>If a payment arrives while you are releasing, the payment wins: a booking that is no longer overdue is not released.</p>
			<p>When nothing is overdue, the screen shows "Nothing to follow up".</p>

			<h2 id="invoices">Invoices</h2>
			<p>Every booking gets an invoice when it is made, at the desk or online. Set the invoice up in <span class="path">Settings → Invoices</span>:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Setting</th><th>What it does</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Prefix</strong></td><td>Text before the year. Default <code>FAC-</code>. Letters, digits and <code>- / _ .</code> only, up to 20 characters.</td></tr>
						<tr><td><strong>First number</strong></td><td>Where each year's numbering starts. Default 1. The screen shows what the first invoice of the year will be.</td></tr>
						<tr><td><strong>Tax name</strong> and <strong>Rate</strong></td><td>Your prices include the tax. The invoice shows how much of the total it is, for example "Including VAT 10 %". Leave the rate at 0 for no tax line.</td></tr>
						<tr><td><strong>Footer text</strong></td><td>Printed at the bottom of every invoice and receipt.</td></tr>
					</tbody>
				</table>
			</div>
			<p>Your hotel's name, address, tax and social security numbers and logo come from <span class="path">Settings → General</span>.</p>

			<figure class="shot" data-shot="payments-settings-invoices" data-how="#/settings — Invoices tab with prefix INV-, first number 1, tax name VAT at 10 %, a footer text">
				<img src="images/payments-settings-invoices.png" alt="The Invoices settings" loading="lazy">
				<figcaption>Invoice numbering, tax and footer.</figcaption>
			</figure>

			<h3 id="invoice-numbers">Invoice numbers</h3>
			<p>A number is the prefix, the year and six digits: with the prefix <code>INV-</code>, the first invoice of 2026 is <code>INV-2026-000001</code>. Numbers never skip, even when two bookings are made in the same second, and start again each year.</p>
			<p>When the rooms or totals of a booking change, the invoice is re-issued under the <strong>same number</strong> as a new version, marked "Revised, version 2". Earlier versions are kept and listed under <strong>Earlier versions</strong>. Recording a payment never revises the invoice. When the booking is cancelled, the invoice is marked <strong>Cancelled</strong>; it is never deleted.</p>

			<h3 id="print-invoice">Printing an invoice</h3>
			<p>In the Money panel, the invoice row shows the number and its version. Click <strong>Print</strong> to open it in a new tab, ready to print. With Pro, <strong>Download PDF</strong> is there too.</p>

			<figure class="shot" data-shot="payments-invoice-print" data-how="Print from the Money panel of a booking for guest Maria Lopez with 2 rooms and VAT 10 % set — the invoice page open in its tab">
				<img src="images/payments-invoice-print.png" alt="A printed invoice" loading="lazy">
				<figcaption>The invoice, ready to print.</figcaption>
			</figure>

			<h2 id="receipts">Receipts</h2>
			<p>Every payment gets a receipt numbered after the invoice: the first payment on invoice <code>INV-2026-000001</code> has receipt <code>R-INV-2026-000001-1</code>, the second <code>-2</code>, and so on. The receipt shows the payment, method, reference, who recorded it, the paid total so far and the balance right after that payment. A voided payment's receipt carries a <strong>Voided</strong> stamp.</p>
			<p>Open a receipt from the <strong>Receipt</strong> link under each payment in the history.</p>

			<h2 id="guest-page">What the guest sees</h2>
			<p>Every booking has a private page for the guest, linked from their e-mails (<strong>See your booking</strong>). No account is needed. It shows the booking status, the stay, the total, what was paid and what is left to pay, "Please pay before …" with a countdown, the reference to quote, the instructions of each method offered on the website, the invoice and receipts, and your hotel's contact details.</p>
			<p>The <strong>Booking received</strong> e-mail sends the same instructions, the deadline and the invoice link when the booking is made.</p>

			<figure class="shot narrow" data-shot="payments-guest-page" data-how="The guest booking page (link from the Booking received e-mail) of an unpaid website booking (RT-2026-000230, Emma Wilson), phone width: amount to pay, the deadline countdown and three payment methods with instructions">
				<img src="images/payments-guest-page.png" alt="The guest's booking page with payment instructions" loading="lazy">
				<figcaption>The guest's booking page with how to pay.</figcaption>
			</figure>

			<h2 id="pdf-documents">PDF invoices and receipts <span class="badge pro">Pro</span></h2>
			<p>With the <strong>PDF invoices and receipts</strong> feature (on by default), invoices and receipts are also made as PDF files:</p>
			<ul>
				<li>The <strong>Booking received</strong> e-mail has the invoice attached, and the <strong>Payment received</strong> e-mail the receipt.</li>
				<li>The invoice row on the booking gets <strong>Download PDF</strong>.</li>
			</ul>
			<p>If a PDF cannot be made, the e-mail still goes out with its links.</p>

			<h2 id="booking-qr">Booking QR code on documents <span class="badge pro">Pro</span></h2>
			<p>With the <strong>Booking QR codes</strong> feature (on by default), invoices and receipts, printed or PDF, carry the booking's QR code, as do the guest e-mails and booking page. It is shown while the booking is pending, confirmed or checked in. Staff scan it at arrival to open the booking; see <a href="bookings.php">Managing bookings</a>.</p>

			<h2 id="receipt-photo">Receipt photos <span class="badge pro">Pro</span></h2>
			<p>With the <strong>Receipt photos</strong> feature (on by default), the Record payment dialog and <strong>Paid now</strong> get a <strong>Receipt photo</strong> field: a photo of the proof, such as the transfer screenshot or the card slip. Click <strong>Take a photo</strong> to use the device camera, or <strong>Choose a file</strong>. JPEG, PNG, WebP or PDF files up to 10 MB are accepted.</p>
			<p>Each payment method decides whether the photo is <strong>Not asked</strong>, <strong>Optional</strong> (the default) or <strong>Required</strong>, under <span class="path">Settings → Payments</span>.</p>
			<p>The photo is stored as a protected file. Only staff who can see bookings can open it from the payment row, and each opening is recorded.</p>

			<figure class="shot narrow" data-shot="payments-receipt-photo" data-how="#/bookings/ID — Record payment dialog with Pro active, method Bank transfer, a receipt photo attached">
				<img src="images/payments-receipt-photo.png" alt="The receipt photo field in the Record payment dialog" loading="lazy">
				<figcaption>A photo of the proof, attached to the payment.</figcaption>
			</figure>
			<div class="callout tip"><strong>Tip</strong> The camera only works on a site served over https. On plain http, choose a file instead.</div>

			<h2 id="auto-release">Automatic release of unpaid bookings <span class="badge pro">Pro</span></h2>
			<p>The <strong>Automatic release of unpaid bookings</strong> feature is <strong>off by default</strong>. Switch it on under <span class="path">Settings → Pro features</span>. An <strong>Automatic release</strong> tab then appears in Settings.</p>
			<p>Every 15 minutes, any booking that is unpaid or partly paid and past its deadline by more than <strong>Release after the deadline</strong> (in hours, default 0) is cancelled and its rooms freed. The guest gets the <strong>Booking released (unpaid)</strong> e-mail, the invoice is marked cancelled, and the activity is recorded as done by the system.</p>
			<p>Two kinds of booking are never released automatically:</p>
			<ul>
				<li>bookings <strong>On hold</strong>;</li>
				<li>bookings whose stay has already begun, such as a walk-in guest already in the room.</li>
			</ul>

			<figure class="shot" data-shot="payments-auto-release" data-how="#/settings — Automatic release tab (Pro, feature switched on), Release after the deadline set to 2 hours">
				<img src="images/payments-auto-release.png" alt="The Automatic release settings" loading="lazy">
				<figcaption>How long after the deadline an unpaid booking is released.</figcaption>
			</figure>
			<div class="callout warn"><strong>Important</strong> Before switching it on, check the <a href="#follow-up">Payments</a> screen: every booking already overdue by more than the delay will be released within the next runs.</div>

			<h2 id="permissions">Who can do what</h2>
			<p>These actions can be opened or locked per role in <a href="permissions.php">Permissions</a>:</p>
			<ul>
				<li><strong>Record a payment</strong>: open by default.</li>
				<li><strong>Change the payment status</strong> (the On hold switch): open by default.</li>
				<li><strong>Void a payment</strong>: locked by default.</li>
				<li><strong>Send an invoice</strong> (used by Remind): open by default.</li>
				<li>Release uses the permission to cancel a booking.</li>
			</ul>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="new-booking.php">Taking a booking</a></li>
				<li><a href="bookings.php">Managing bookings</a></li>
				<li><a href="cash-register.php">Cash register</a> <span class="badge pro">Pro</span></li>
				<li><a href="emails.php">E-mails</a></li>
				<li><a href="settings.php">Settings</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
