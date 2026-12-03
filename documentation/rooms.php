<?php
$doc = array(
	'file'        => basename( __FILE__ ),
	'description' => 'Set up room types with photos, capacity and amenities, add the physical rooms of each type, manage the amenity list and, with Pro, the floors.',
);
require __DIR__ . '/inc/header.php';
?>
			<h1>Rooms &amp; floors</h1>
			<p class="lead">Describe what you sell and what you own: room types such as Standard Room or Suite, the physical rooms of each type with their numbers, the amenities guests see, and, with Pro, the floors your rooms sit on.</p>

			<div class="callout pro"><strong>Pro</strong> adds the <strong>Floors</strong> screen, to name and order your floors and group rooms by floor. <a href="index.php#free-and-pro">Compare Free and Pro</a>.</div>

			<h2 id="how-it-fits">How rooms are organised</h2>
			<ul>
				<li>A <strong>room type</strong> is what guests choose: its name, photos, capacity and amenities, and the rate plans it sells.</li>
				<li>A <strong>room</strong> is a physical room with a number, such as 101. Each room belongs to exactly one room type, so a room can never be sold twice under two types.</li>
				<li>Room numbers are unique across the hotel. Adding 101 to a second room type is refused with a message naming the type that already owns it.</li>
			</ul>
			<p>Open <strong>Rooms &amp; floors</strong> in the sidebar. Its sub-menu holds <strong>Add room type</strong>, <strong>All rooms</strong>, <strong>Floors</strong> and <strong>Amenities</strong>.</p>

			<h2 id="room-types">Room types</h2>
			<p>The <strong>Rooms &amp; floors</strong> screen shows one card per room type: its cover photo, guests and beds, the room count with a badge per state, and the rate plans it sells (<strong>Sells: Half Day, Overnight</strong>, or <strong>No rate plans on sale yet</strong>). Switch between <strong>Grid view</strong> and <strong>List view</strong> at the top.</p>
			<p>Each card also shows whether the type can be sold:</p>
			<ul>
				<li><strong>Ready to sell</strong>: the type is on sale and has rooms.</li>
				<li><strong>No rooms to sell</strong>: add rooms, or set a room back to available.</li>
				<li><strong>Hidden from sale</strong>: <strong>Available for booking</strong> is off on the type.</li>
			</ul>

			<figure class="shot" data-shot="rooms-type-list" data-how="#/rooms — Grid view with three room types (Standard Room, Deluxe Room, Suite), each with a cover photo, room counts and a Sells: line; one card showing No rooms to sell">
				<img src="images/rooms-type-list.png" alt="The room types grid" loading="lazy">
				<figcaption>Room types, with their rooms, readiness and the rate plans they sell.</figcaption>
			</figure>

			<p>Click <strong>Reorder</strong> to change the order of the types: drag a card or use the arrows, then click <strong>Done</strong>. Each move is saved at once. The booking page, New booking and the reports show room types in this order.</p>

			<h3 id="add-room-type">Add or edit a room type</h3>
			<p>Click <strong>Add room type</strong>, or open a card to edit it. A room type has three tabs: <strong>Details</strong>, <strong>Rooms</strong> and <strong>Rates</strong>.</p>
			<p>The <strong>Details</strong> tab is a form in five parts:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>Part</th><th>Fields</th></tr>
					</thead>
					<tbody>
						<tr>
							<td><strong>About the room</strong></td>
							<td><strong>Name</strong> (required, up to 120 characters), <strong>Short description</strong> (one or two lines for the room list, up to 500 characters) and <strong>Description</strong> (the full text on the room page; basic HTML is allowed). Guests see all three on the booking form.</td>
						</tr>
						<tr>
							<td><strong>Photos</strong></td>
							<td><strong>Gallery</strong>: pick images from the media library, drag them into order, and choose the cover. The cover is shown first.</td>
						</tr>
						<tr>
							<td><strong>Room facts</strong></td>
							<td><strong>Max adults</strong> (1 to 20), <strong>Max children</strong> (0 to 20), <strong>Beds</strong> (for example "1 king bed") and <strong>Size (m²)</strong>. The occupancy limits apply to every booking of this type.</td>
						</tr>
						<tr>
							<td><strong>Amenities</strong></td>
							<td>Tick what this room type offers from the shared amenity list (up to 40). Under <strong>Highlighted amenities</strong>, pick up to 6 of them, in order, to show first on the room type's card on the booking page. The others show as "+N more" and in the room details. With none picked, the card shows the first amenities of the list.</td>
						</tr>
						<tr>
							<td><strong>Selling</strong></td>
							<td><strong>Available for booking</strong>: off hides the type from the booking form and the desk. <strong>Buffer between stays</strong>: minutes the room stays blocked after checkout for cleaning (0 to 720). Leave it empty to use <strong>Cleaning time after a stay</strong> from the Booking rules settings.</td>
						</tr>
					</tbody>
				</table>
			</div>
			<p>Click <strong>Add room type</strong> (or <strong>Save changes</strong>). <strong>Discard</strong> drops unsaved edits.</p>

			<figure class="shot" data-shot="rooms-type-form" data-how="#/rooms/new — the Details tab filled in for &quot;Deluxe Room&quot;: short description, three photos with one marked as cover, Max adults 2, Max children 1, Beds &quot;1 king bed&quot;, Size 28, six amenities ticked and three highlighted, Available for booking on">
				<img src="images/rooms-type-form.png" alt="The room type form" loading="lazy">
				<figcaption>The Details tab of a room type.</figcaption>
			</figure>

			<p>The <strong>Rates</strong> tab sets which rate plans this type sells and their prices. It is described on <a href="rate-plans.php#price-per-room-type">Rate plans</a>.</p>
			<p>The <strong>Notes and history</strong> button at the top of a room type opens its notes. With Pro's activity log it also shows who changed what, and when.</p>

			<h3 id="delete-room-type">Delete a room type</h3>
			<p>Click <strong>Delete</strong> at the top of the room type. A room type that still has rooms cannot be deleted: move or remove its rooms first. Once deleted, the type disappears from the admin and the booking form. Past bookings keep its name.</p>
			<div class="callout tip"><strong>Tip</strong> To stop selling a type for a while, turn off <strong>Available for booking</strong> instead of deleting it.</div>

			<h2 id="rooms">Rooms of a room type</h2>
			<p>Open a room type and choose the <strong>Rooms</strong> tab. Rooms are listed in natural order (101, 102 … 110; A2 before A10), grouped under their floor when you use floors. Each tile shows the room number and its state.</p>

			<figure class="shot" data-shot="rooms-rooms-tab" data-how="#/rooms/1 — Rooms tab of Standard Room with two floor groups (Floor 1: 101–104, Floor 2: 201–204); room 103 in Maintenance with reason &quot;AC repair&quot;, the room menu of 102 open">
				<img src="images/rooms-rooms-tab.png" alt="The Rooms tab of a room type" loading="lazy">
				<figcaption>Rooms grouped by floor, with their state and the room menu.</figcaption>
			</figure>

			<h3 id="add-room">Add one room</h3>
			<ol class="steps">
				<li>Click <strong>Add room</strong> (at the top, or on a floor group to preset that floor).</li>
				<li>Type the <strong>Room number</strong>: up to 20 letters, digits, spaces and <code>- / .</code>, for example 101 or A1.</li>
				<li>If you use floors, choose the <strong>Floor</strong>, or <strong>No floor</strong>.</li>
				<li>Click <strong>Add room</strong>.</li>
			</ol>
			<p>Numbers are compared without regard to case, so "a1" and "A1" are the same room.</p>

			<h3 id="bulk-add">Add many rooms at once</h3>
			<p>Click <strong>Bulk add</strong> to create a range of numbers in one go:</p>
			<ol class="steps">
				<li>Choose the <strong>Floor</strong> (if you use floors).</li>
				<li>Fill in <strong>Prefix</strong> (optional, for example A), <strong>From</strong> and <strong>To</strong>. Tick <strong>Pad with zeros</strong> to get A01 … A12.</li>
				<li>Click <strong>Preview</strong>. The list shows the rooms that will be added, numbers that already exist (skipped, with the type that owns them) and removed rooms that come back.</li>
				<li>Click <strong>Add N rooms</strong>.</li>
			</ol>
			<p>Up to 200 rooms can be added at a time. Changing any field clears the preview, so you always confirm what you saw.</p>

			<h3 id="room-state">Room state: maintenance and out of service</h3>
			<p>Open the room's menu and choose <strong>Change state</strong>. A room is one of:</p>
			<div class="table-wrap">
				<table>
					<thead>
						<tr><th>State</th><th>Meaning</th></tr>
					</thead>
					<tbody>
						<tr><td><strong>Available</strong></td><td>Can be booked.</td></tr>
						<tr><td><strong>Maintenance</strong></td><td>Not sold until set back to available, for example during a repair.</td></tr>
						<tr><td><strong>Out of service</strong></td><td>Not sold until set back to available, for a longer closure.</td></tr>
					</tbody>
				</table>
			</div>
			<p>For maintenance and out of service, add a <strong>Reason</strong> (for example "AC repair"). Staff see it on the room tiles. On the website, the booking form shows it as a tooltip on the greyed-out room, so keep it suitable for guests.</p>
			<div class="callout">A room's state has no dates: it applies from now until you change it. To close a room for a set period, use a blocked date (Pro). See <a href="availability.php#blocked-dates">Blocked dates</a>.</div>

			<h3 id="edit-room">Rename, move or remove a room</h3>
			<ul>
				<li><strong>Rename or change floor</strong>: change the number or the floor.</li>
				<li><strong>Move to another room type</strong>: choose the new type and click <strong>Continue</strong>. The dialog lists the room's upcoming bookings, if any. They keep the room, which becomes busy under the new type. Click <strong>Move room</strong> to confirm. A room with a guest in it cannot be moved.</li>
				<li><strong>Remove room</strong>: the room is no longer sold, and past bookings keep it. A room with upcoming bookings cannot be removed. Adding its number again later brings it back.</li>
			</ul>
			<p>Moving a room to another type is a separate permission, so it may be hidden for some staff. See <a href="permissions.php">Permissions</a>.</p>

			<h2 id="all-rooms">All rooms</h2>
			<p><span class="path">Rooms &amp; floors → All rooms</span> lists every room of the hotel in one table: <strong>Room</strong>, <strong>Room type</strong>, <strong>Floor</strong>, <strong>State</strong> and <strong>Reason</strong>. Use it to find a room fast or to change many rooms together.</p>
			<ul>
				<li>Filter with <strong>Search room number…</strong>, <strong>Room type</strong>, <strong>Floor</strong> and <strong>State</strong> (<strong>All</strong>, <strong>Available</strong>, <strong>Maintenance</strong>, <strong>Out of service</strong>). <strong>Clear filters</strong> resets them.</li>
				<li>Each row has <strong>Set state</strong> and <strong>Edit</strong>.</li>
				<li><strong>Add room</strong> and <strong>Bulk add</strong> work as on a room type, with a room type to choose.</li>
			</ul>
			<p>Tick rooms to open <strong>Bulk actions</strong>:</p>
			<ul>
				<li><strong>Set state</strong>: one state and reason for all selected rooms.</li>
				<li><strong>Move to type</strong>: rooms with upcoming bookings or a guest in them are skipped. Move those one by one from their room type.</li>
				<li><strong>Remove</strong>: rooms with upcoming bookings are skipped.</li>
			</ul>
			<p>Rooms that could not be changed stay selected, with a message saying how many.</p>

			<figure class="shot" data-shot="rooms-all-rooms" data-how="#/rooms/all — 12 rooms across two room types, three rooms ticked so the Bulk actions bar shows Set state, Move to type and Remove">
				<img src="images/rooms-all-rooms.png" alt="The All rooms list with rooms selected" loading="lazy">
				<figcaption>All rooms, with three rooms selected for a bulk action.</figcaption>
			</figure>

			<h2 id="amenities">Amenities</h2>
			<p><span class="path">Rooms &amp; floors → Amenities</span> is one list for the whole hotel, in sections (for example Wi-Fi under Technology). Room types tick from it, and room pages show the amenities by section, in this order.</p>
			<ul>
				<li><strong>Add common amenities</strong> offers a ready list of amenities most hotels offer. Untick any your rooms do not have, then click <strong>Add N amenities</strong>. Amenities already in your list show as <strong>Added</strong>.</li>
				<li><strong>Add section</strong> creates a section. Sections can be renamed, moved up or down, or deleted.</li>
				<li>To add one amenity, choose its <strong>Section</strong>, type the name and, optionally, pick an icon, then click <strong>Add amenity</strong>. Guests see the icon next to the name on room pages.</li>
				<li>Each amenity can be renamed, given or changed an icon, moved up or down, moved to another section, or deleted. Each row shows which room types use it.</li>
			</ul>

			<figure class="shot" data-shot="rooms-amenities" data-how="#/rooms/amenities — three sections (Technology, Bathroom, Comfort) with several amenities each, icons visible, one amenity showing &quot;2 room types: Standard Room, Suite&quot;">
				<img src="images/rooms-amenities.png" alt="The Amenities list in sections" loading="lazy">
				<figcaption>The amenity list, in sections, with icons.</figcaption>
			</figure>

			<h3 id="amenity-icons">Icons</h3>
			<p>Click the icon button at the end of the amenity's name field (<strong>Add icon</strong>, or <strong>Change icon</strong> when it has one) to open the <strong>Icon library</strong>. Browse by category or <strong>Recently used</strong>, or type in <strong>Search icons</strong> (for example wifi, bed or coffee). Pick an icon and click <strong>Insert</strong>, or double-click it. To take an icon off, open the library and click <strong>Remove icon</strong>.</p>

			<h3 id="rename-delete-amenity">Renaming and deleting</h3>
			<ul>
				<li>Renaming changes the name on every room type that offers it.</li>
				<li>Renaming to the name of another amenity asks to <strong>Merge</strong>: room types that offered the first one offer the second instead, and the first is removed from the list.</li>
				<li>Deleting an amenity also takes it off every room type. The confirmation lists them.</li>
			</ul>

			<h2 id="floors">Floors <span class="badge pro">Pro</span></h2>
			<p>Floors are optional. A hotel on one level can skip them: with no floors at all, the room screens hide the floor field, column, filter and headings.</p>
			<p>With Pro, open <span class="path">Rooms &amp; floors → Floors</span>:</p>
			<ul>
				<li>Type a name (for example Ground Floor, Floor 1) and click <strong>Add floor</strong>. Add them from the bottom up.</li>
				<li>Drag floors, or use the arrows, to set the order. This order is used everywhere rooms are grouped by floor.</li>
				<li>Rename a floor in place. Each row shows how many rooms it holds.</li>
				<li>A floor with rooms cannot be deleted. This includes removed rooms, which keep their floor for the booking history.</li>
			</ul>

			<figure class="shot" data-shot="rooms-floors" data-how="#/rooms/floors — with Pro active: four floors (Ground Floor, Floor 1, Floor 2, Floor 3) with room counts; the delete button of a floor with rooms disabled">
				<img src="images/rooms-floors.png" alt="The Floors screen" loading="lazy">
				<figcaption>Floors in order, with their room counts.</figcaption>
			</figure>

			<p>With floors in place, the Rooms tab and <strong>New booking</strong> list rooms floor by floor, and a whole floor can be blocked for works (see <a href="availability.php#blocked-dates">Blocked dates</a>).</p>
			<div class="callout">Without Pro, floors you already created keep working: rooms stay on their floor and are still grouped by it. Only adding, renaming, ordering and deleting floors needs Pro.</div>

			<h2 id="related">Related</h2>
			<ul>
				<li><a href="rate-plans.php">Rate plans</a>: the stay windows each room type sells, and their prices.</li>
				<li><a href="availability.php">Availability &amp; blocked dates</a>: how a room becomes free or busy.</li>
				<li><a href="concepts.php">Key concepts</a>: room types, rooms and stay windows.</li>
			</ul>

<?php require __DIR__ . '/inc/footer.php'; ?>
