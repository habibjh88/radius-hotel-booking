<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'See the restaurant orders of a guest on their hotel booking, add a food order from the booking, and link the orders the system could not match.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Food orders <span class="badge pro">Pro</span></h1>
			<p class="lead">If your restaurant takes orders with the Food Menu Pro plugin, each order for a room appears on the booking of the guest staying in that room. Staff open one booking and see everything the guest ate and drank. They can also take a new order from there.</p>

			<h2 id="before-you-start">Before you start</h2>
			<ul>
				<li>WooCommerce and <strong>Food Menu Pro</strong> must be active on the same site. Without them, nothing of this feature is shown.</li>
				<li>Switch on the <strong>Food orders</strong> feature under <span class="path">Settings → Pro features</span>. It is off by default.</li>
				<li>Four permissions control it, all <strong>locked by default</strong>. Open them per role in <a href="permissions.php">Permissions</a>:
					<ul>
						<li><strong>See the food orders of bookings</strong>.</li>
						<li><strong>Link food orders to a booking or take them off</strong>.</li>
						<li><strong>Add a food order from a booking</strong>. The person also needs the <strong>Create Order</strong> permission of Food Menu.</li>
						<li><strong>Charge a food order to the room or mark it paid</strong>.</li>
					</ul>
				</li>
			</ul>
			<div class="callout">
				<p>The restaurant keeps working as before. Orders, prices, stock and the kitchen screen stay in Food Menu, and the hotel never changes the status of an order.</p>
			</div>

			<h2 id="automatic">Orders that link by themselves</h2>
			<p>Nobody has to do anything extra. When an order is saved in Food Menu with a room number, the hotel looks for the guest who was checked in to that room at the time of the order and puts the order on their booking.</p>
			<ul>
				<li>If the room number of the order is corrected later, the order moves to the right booking, or leaves the booking if the new room is empty. An order you already charged or marked paid stays where it is.</li>
				<li>An order without a room number, or for a room with nobody checked in, is not linked. It waits under <strong>Not linked</strong>.</li>
				<li>A link made or removed by a member of staff is never changed by the system.</li>
				<li>Orders placed before the feature was switched on stay under <strong>Not linked</strong> until they are changed in Food Menu or linked by hand.</li>
			</ul>

			<h2 id="room-list">The room list in Food Menu</h2>
			<p>With Food Menu Pro 6.0.7.1 or later, the room field on the checkout and on the Food Menu order screens always offers the hotel's current rooms. A room you add or remove in the hotel appears or disappears there by itself.</p>
			<ul>
				<li>The room field is the one of type <strong>Select</strong> under Food Menu's <strong>Order Extra Fields</strong> whose options include room numbers, or whose label contains the word <strong>Room</strong> and which has no options yet.</li>
				<li>Options you typed there that are not rooms, such as <em>Terrace</em>, stay at the end of the list.</li>
				<li>Every room is listed, occupied or not, so the website never tells visitors which rooms are taken.</li>
				<li>With an older Food Menu Pro, the options you typed there are used as before.</li>
			</ul>

			<h2 id="booking">Food orders on the booking</h2>
			<p>Open a booking. The <strong>Food orders</strong> tab, beside the notes, lists each order with its time, room, dishes, note, status and total. <strong>Open</strong> shows the order in Food Menu, and <strong>Take off</strong> removes it from this booking without changing the order. Cancelled orders stay visible but do not count in the total.</p>
			<p>Food can be ordered only while the guest is checked in. Before that, the tab says what is missing: approve the booking, or check the guest in. After check-out or a cancellation it says that food can no longer be added.</p>

			<h2 id="who-pays">Who pays: the room bill or the restaurant</h2>
			<p>An order that links itself is marked <strong>To decide</strong> and does not change what the guest owes, because anyone can type a room number on the website. A member of staff chooses:</p>
			<ul>
				<li><strong>Charge to room</strong>: the order goes on the bill of the booking. The total, the balance and the invoice include it, and the guest pays everything together, for example at check-out. This is possible while the guest is checked in.</li>
				<li><strong>Already paid</strong>: the guest paid the restaurant. Choose how: any payment method switched on in <span class="path">Settings → Payments</span>, such as Orange Money or a bank transfer, or <strong>Other</strong> (<strong>Cash or other</strong> when the hotel has no cash method). If the method requires a transaction number, enter it. The hotel's balance, cash register and reports do not change.</li>
			</ul>
			<p>When several orders wait, <strong>Charge all to the room</strong> and <strong>All already paid</strong> decide them together. The check-out dialog warns when an order is still to decide; it does not stop the check-out.</p>
			<ul>
				<li>Payments on the booking cover the rooms first, then the food, in the order it was charged. A covered order shows <strong>Paid with the room</strong>, and gets a paid date and a note in WooCommerce.</li>
				<li>The payment method and transaction number show on the booking and on the order in WooCommerce and Food Menu. Click <strong>Payment method</strong> to correct them. An order the customer already paid online keeps its own payment.</li>
				<li>If the restaurant changes or cancels a charged order, the bill follows. If the guest had already paid, the booking shows a refund owed.</li>
				<li>To take an order the guest already paid off the bill, record the refund first.</li>
				<li>The hotel's discount and the tax shown on the invoice apply to the rooms only.</li>
				<li>An order in another currency than the booking cannot be charged to the room.</li>
				<li>Before you switch the feature off, settle the bookings with food on their bill. The amount stays on the bill as <strong>Other charges</strong>, but no longer follows the food order.</li>
			</ul>

			<h2 id="add">Adding a food order</h2>
			<ol class="steps">
				<li>On the booking of a checked-in guest, open <strong>Food orders</strong> and click <strong>Add food order</strong>.</li>
				<li>If the guest has several rooms, choose the <strong>Room</strong>.</li>
				<li>Search the menu or choose a category, and click <strong>+</strong> beside each dish. For a dish <strong>With options</strong>, choose its size, extras or other options, then click <strong>Add to order</strong>. Change quantities under <strong>This order</strong>.</li>
				<li>Optionally write a <strong>Note for the kitchen</strong>.</li>
				<li>Choose who pays: <strong>Charge to room</strong> or <strong>Paid now</strong>, with the payment method and its transaction number.</li>
				<li>Click <strong>Send to the kitchen</strong>.</li>
			</ol>
			<p>The order is created in Food Menu with the room number and the guest's name, and appears on its kitchen screen like any other. The options and extra prices are those set in Food Menu; the same dish with different options is a separate line of the order.</p>

			<h2 id="not-linked">Orders that are not linked</h2>
			<p><span class="path">Front desk → Food orders</span> has two tabs.</p>
			<ul>
				<li><strong>On a booking</strong>: every linked order. Search by order, room, guest or booking, and filter by date. The menu of a row can move the order to another booking or take it off.</li>
				<li><strong>Not linked</strong>: orders no booking has. When the system has a likely match, <strong>Link to…</strong> links it in one click. Otherwise use <strong>Choose the booking</strong> and pick a guest in house or one who checked out in the last 7 days.</li>
			</ul>
			<p>Turn off <strong>Only with a room number</strong> to include orders without one, for example from restaurant customers who are not staying at the hotel.</p>
			<p>Every link, removal and new order is written to the <a href="activity-log.php">activity log</a>.</p>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="bookings.php">Bookings</a></li>
				<li><a href="permissions.php">Permissions</a></li>
				<li><a href="pro-features.php">Pro features switches</a></li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
