=== Radius Hotel Booking ===
Contributors: radiustheme
Tags: hotel booking, room booking, reservation, hotel, front desk
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Book hotel rooms by time window (half day, overnight or 24 hours) at the front desk or online. No WooCommerce needed.

== Description ==

Radius Hotel Booking runs a small hotel or residence from WordPress. It books
rooms by **time window**, not only by night, so the same room can be sold as a
half day in the afternoon and again overnight.

= Built around how the front desk works =

* **Stay windows you define.** Half Day 08:30–17:00, Overnight 20:00→08:00,
  24 hours from check-in, or any window you need, each with its own price.
* **No double bookings.** Every booking holds its room for its exact hours,
  including the cleaning time between guests.
* **A dashboard for the desk.** Today's arrivals and departures, bookings
  waiting for approval, and which rooms are free right now.
* **Walk-in bookings in a few taps**, on a computer, tablet or phone.
* **An availability calendar** to see free rooms by day, change a price for a
  date, close dates or block a room for maintenance.
* **Rate plans and prices** per room type, with a price per window.
* **Guest records** with stay history and notes.
* **Online booking** on your website, from a shortcode, a block or an
  Elementor widget, with a confirmation page and e-mails for the guest.
* **Manual payments** such as cash, bank transfer or mobile money, with
  invoices and receipts.
* **Reports** on sales, rooms and availability, with CSV export.
* **Staff accounts** with their own roles and permissions. Staff can work from
  wp-admin or from a Hotel Dashboard page on your website.
* **Your brand colour** across the dashboard and the booking pages.
* **Translation ready.** Every text can be translated with Loco Translate or
  on translate.wordpress.org.

= No WooCommerce =

The plugin does not need WooCommerce and does not change it. It keeps working
if WooCommerce is installed on the same site.

= Your data =

Bookings, guests and settings are kept in the plugin's own tables. Deleting the
plugin keeps them. To erase everything when the plugin is deleted, add
`define( 'RTBP_REMOVE_ALL_DATA', true );` to wp-config.php first.

= Pro =

Radius Hotel Booking Pro adds features for larger teams, such as the activity
log. This plugin is fully usable without it.

Administrators see Pro's pages, settings and actions marked with a PRO badge.
To hide them all, turn off Settings → Display → "Show Pro features".

= Source code and build =

The JavaScript and CSS in `build/` are compiled. Their full source is in the
`src/` folder, with `package.json` and the build configuration. To rebuild:
`bun install && bun run build` (or `npm install && npm run build`).

== Installation ==

1. In wp-admin, go to Plugins → Add New and search for "Radius Hotel Booking",
   or upload the plugin zip.
2. Activate the plugin.
3. Open **Radius Hotel Booking** in the admin menu and follow the setup steps
   on the dashboard: hotel details, room types, rooms, rate plans and payment
   instructions.

A **Hotel Dashboard** page is created for your staff. Staff sign in there with
their WordPress account.

== Frequently Asked Questions ==

= Can a room be booked twice on the same day? =

Yes, if the stays do not overlap. A room booked for a half day until 17:00 can
be booked again from 20:00 overnight.

= Do I need WooCommerce? =

No. Bookings, payments and invoices are handled by the plugin itself. If your
site already runs a WooCommerce shop, it keeps working as before.

= Which payment methods are supported? =

Payments are recorded by your staff: cash, bank transfer, mobile money or any
method you add in Settings → Payments. Guests booking online see your payment
instructions. Online card payments are not included.

= Does it work on a phone? =

Yes. Every staff screen and the guest booking flow work on a phone, so the desk
can take a walk-in booking from a tablet or phone.

= How do I translate it? =

Install Loco Translate, open Loco Translate → Plugins → Radius Hotel Booking and
add your language. The plugin's screens, e-mails and documents all pick up the
translation.

= Why are times one hour off? =

Check Settings → General in WordPress: choose your city as the time zone, not a
UTC offset such as "UTC+1", which ignores daylight saving. The plugin's
dashboard shows a warning to administrators when this needs fixing.

= How do I export or erase a guest's data? =

Use WordPress's Tools → Export Personal Data and Erase Personal Data with the
guest's e-mail address. Erasing clears the guest's name, phone, e-mail, identity
document, notes and special requests; bookings, payments and issued invoices
stay as accounting records. A guest with a current or upcoming booking is
skipped until the stay is over. Guests saved without an e-mail are edited by
hand. Settings → Privacy → Policy Guide has suggested text for your policy.

= Where are uploaded documents stored? =

In a protected folder in uploads, served only to staff who may see them. On
nginx, add `define( 'RTBP_PROTECTED_DIR', '/path/outside/the/web/root' );` to
wp-config.php to keep them outside the public folder.

== Screenshots ==

1. The front desk dashboard: today's arrivals and departures, rooms free now and bookings to approve.
2. A walk-in booking: choose the stay window, the room and the guest.
3. The availability calendar with free rooms and prices per date.
4. A booking with its rooms, payments and invoice.
5. Online booking on the website, on a phone.
6. Reports: sales by day and by payment method.

== Changelog ==

= 1.0.0.1 ( UNRELEASE ) =
Removed the wp-env Docker environment, Playwright end-to-end tests and the PHPUnit test setup.
Moved rtbp_table_prefix() into the core functions file with the other global helpers.
Fixed admin screens failing when another plugin changes WordPress's shared REST request settings.
Added extension points so add-ons can add settings tabs and reuse the admin interface.
New admin dashboard with a grouped sidebar, today's arrivals and departures, and a setup checklist.
The brand colour chosen in Settings now restyles the whole dashboard, including the logo.
New Settings → Display option sets the room type page's content width.
Security: list sorting, search and filter parameters can no longer inject SQL.
Fixed Plugin Check errors and warnings in shipped code.
Removed the example Items screen, shortcode, block, widget and e-mail.
Now requires PHP 8.0 or later.
New Hotel Dashboard page: staff use the dashboard on your website, with a sign-in screen.
On phones, the dashboard has a bottom tab bar; press Ctrl+K (⌘K) to jump to any screen.
Saving settings now shows a short confirmation message in the corner.
French translation included; staff see the dashboard in their own profile language.
Fixed a possible error after an update when the Hotel Dashboard page had been deleted.
Longer labels on the dashboard and phone tab bar now wrap instead of being cut off.
Now requires WordPress 6.2 or later.
Add-ons can now add screens, handle request errors, and reuse dialogs, menus and forms.
Fixed add-on screens sometimes missing when the admin page loaded slowly.
Settings are now checked before saving; invalid values are refused with a message per field.
Redesigned Settings screen: side tabs, an unsaved-changes bar, and reset each tab to defaults.
New Booking rules settings: booking window, same-day cut-off, manual approval, holds and cleaning time.
General settings now include address, phone, logo, tax and social security numbers, with live previews.
Fixed the hotel logo never appearing in e-mails.
New Notifications settings: new-booking alert, check interval, and a built-in chime or your own sound.
New E-mail settings: master switch, sender, reply-to, and an on/off switch for each e-mail.
New General setting to delete all plugin data when the plugin is deleted (off by default).
Added an Upgrade link and one dismissible Pro notice on the Settings screen.
Staff pages and settings are now open or locked per role, enforced on the server.
New Settings → Permissions tab: choose what Managers and Staff may open and do.
New room types: photos, amenities, occupancy, bed and size details; types with rooms cannot be deleted.
Fixed empty optional numbers being saved as zero instead of left blank.
New Rooms & floors screen: a card per room type with photo, room counts and readiness.
New Floors screen: add, rename, reorder and delete floors; floors holding rooms stay protected.
Room types now list their rooms by floor: add, rename, set maintenance or out of service, remove.
Room numbers are unique across the hotel; removed rooms keep their number.
New Bulk add: create a range of rooms like A1–A12 with a preview; existing numbers skipped.
Move a room to another room type, with a warning listing its upcoming bookings.
New Rate plans screen: stay windows like Half Day or Overnight, with a live window preview.
Fresh installs start with three rate plans: Half Day, Overnight and 24 Hours Flexible.
New Rates tab per room type: price, sale price and minimum or maximum stay per rate plan.
Room type cards now list the rate plans each type sells.
New price simulator on the Rates tab: see what a stay costs and each step behind it.
New Availability calendar: prices, free rooms and closed dates per room type and month.
Set a one-day price, or close a rate or a whole room type that day.
Update many calendar dates at once: set or clear prices, open or close, by weekday.
New Blocked dates screen: close a room, room type, floor or the whole property for a while.
New Guests screen: search by name, phone or e-mail; guests already on file are offered.
Guest page: edit contact details, and reveal the ID number (logged) when allowed.
Guest page: stay history, and ban or lift a ban with a recorded reason.
Guest notes: add, edit and remove notes marked note, caution or warning, with author and time.
New booking screen: choose dates and guests, then see every rate with its live price.
Pick rooms floor by floor; each is held while the booking is completed, several per booking.
Find the guest by name, phone or e-mail, or add them with their ID; banned guests are flagged.
Confirm a booking with its payment state; a changed price or taken room is shown first.
New booking record screen: rooms with their own status, money summary, guest and note.
Approve, decline, cancel, check in, check out or mark a no-show, per room or booking.
Checking in can move the guest to another free room of the same type.
Guests get an e-mail when their booking is approved, declined or cancelled.
A declined or cancelled room no longer counts towards the booking total.
Add a room to a booking, change its room, rate or dates, or remove it.
Changing a booked room keeps its price unless the rate, room type or times change.
Booking notes for the team, and the guest's own notes, right on the booking.
Edit the guest's contact and identity document from the booking.
Early arrivals can be checked in on the arrival day; the room is held from then.
New Settings → Payments: the payment methods you accept, with instructions guests receive.
New Settings → Invoices: invoice number prefix, first number, included tax and footer text.
Booking rules gain a payment deadline: hours after booking, capped before arrival.
Record payments and refunds on a booking; the status follows what was actually received.
Payment history on each booking; a mistaken payment is voided with a reason, never edited.
Paid now at the front desk records the method and reference as a real payment.
Unpaid bookings get a payment deadline, counted down on the booking; overdue ones are flagged.
Every booking gets a numbered invoice; changes re-issue it under the same number.
Print the invoice and a receipt for each payment from the booking screen.
Guests get an e-mail with how to pay, the deadline and their invoice.
Guests get a receipt e-mail for each payment recorded.
A booking page for guests: status, amount to pay, instructions, invoice and receipts.
New Payments screen lists unpaid bookings past their deadline, to remind or release.
Remind a guest to pay by e-mail, or release an overdue booking to free its rooms.
Dashboard counters now show live figures, plus in-house guests and overdue payments.
New Bookings screen: quick tabs with counts, date range by arrival or booking date, search.
Approve, check in, check out, cancel or record a payment straight from a booking row.
Choosing an item from a list row's menu no longer opens the row as well.
Today's overview on the dashboard: arrivals, departures and check-ins in one timeline, late ones flagged.
New bookings now chime and pop up on every staff screen; the bell counts those awaiting approval.
New Settings → Public booking tab: booking page, preselected adults, rooms field, room choice, privacy consent.
New hotel search bar for your website: [rtbp_search] shortcode, block or Elementor widget.
Settings → Public booking can create the booking page for you in one click.
Guests can now book online: rates, room choice, their details and ID, then payment instructions.
Website booking requests are rate-limited per visitor; forged forwarded-IP headers are ignored.
New page per room type at /rooms/{name}: photos, details, prices "from" and Book this room.
Fixed booking scripts loading on search results pages when the booking page was found.
Website bookings use a guest on file only when the name and identity document match.
Banned guests are now also recognised on the website by their identity document.
Website room holds are capped per visitor and can no longer be extended indefinitely.
New Sales report: net sales, tax, money collected, paid and unsuccessful bookings, by payment method.
Reports can be read by arrival date or by booking date.
Fixed the date range picker overflowing its box on narrow screens.
New Rooms report: rented and empty rooms, empty rooms by floor, and the period's bookings.
New Room availability report: every room booked, held, blocked or free for any time window.
Every report can be exported as a CSV spreadsheet; exports are recorded in the activity log.
New booking export: one row per booked room, legacy columns first, any date range.
Settings → Exports: choose a comma or semicolon separator for CSV files.
New Exports screen: make a booking file for any period and see the file library.
Export the whole guest list; download or delete export files, each recorded in the activity log.
Pro features can now add their own sections to the Exports screen.
Fixed: stored files could be reached directly by anyone who had seen their download link.
Fixed: a failed database read or disk write could leave an export file silently incomplete.
Only an administrator can delete an archive file whose bookings were removed.
Click your name in the dashboard sidebar for the account menu, with Sign out.
Fixed: some screen-reader labels, error messages and room counts could not be translated.
Administrators are warned when the site time zone is a fixed UTC offset.
Fixed: the dashboard's Timeline / Arrivals / Departures switch pushed the page sideways on phones.
The plugin zip no longer bundles a partial French translation; translate with Loco Translate instead.
Database updates no longer write to the PHP error log unless WP_DEBUG is on.
Fixed: a room's guest count could not be changed while its room was under maintenance.
Fixed: a booking's room could not be edited once its rate plan was no longer sold.
New status colours for documents that are drafted, finalised, settled or voided.
New status colours for requests awaiting approval, approved, declined or cancelled.
New shared amenity list: tick amenities on each room type instead of typing them again.
Renaming or deleting an amenity updates every room type; duplicates can be merged into one.
New "Add common amenities" button adds a ready-made list of standard hotel amenities in one click.
Date and time fields now use modern calendar and time pickers instead of browser inputs.
Tick several rooms on the floor plan and hold them together; "Pick any" selects free rooms.
New settings: most rooms per booking at the front desk (50) and on the website (10).
New booking: choosing a rate opens the rooms in a side panel instead of below the page.
Fixed: choosing "Now" as check-in time on the booking page hid the time field.
Redesigned booking page: new search bar, and room types as cards with photo and rates.
Booking page steps redesigned, with a progress bar on phones; fixed "See all rooms" hover.
Phone fields now have a country picker with flags and check that the number is valid.
New Settings → Phone numbers: default country, allowed countries and custom calling codes.
Booking page rates show the regular price struck through beside the discounted price.
Guest forms now check the e-mail and other fields as soon as you leave them.
Removed region-specific defaults: phone country follows the site language; payment defaults are cash, card, transfer.
"CNPS number" is now "Social security number" on settings and invoices.
New currency presets: pound sterling and Indian rupee; US dollar listed first.
Room pages show four photos with a full-screen gallery: next/previous, zoom and thumbnails.
New icon library with every Lucide icon: search, categories and recently used, Elementor-style.
Amenities can each have an icon; common amenities come with matching icons.
Room pages show each amenity's icon, or a check-mark icon when it has none.
Amenities are now in sections; drag sections and amenities into order, or move them.
Existing amenities are sorted into the common sections automatically, the rest into Other.
Room pages and the room type form list amenities by section.
Leaving a room type, its prices or Settings with unsaved changes now asks first.
After a plugin update, browsers load the new dashboard code instead of cached files.
Room choice now shows a clear status line: rooms free and how many you can book.
Rooms are now shown in floor cards with free counts, a legend and clearer room tiles.
Rooms & floors menu now has Add room type, Floors and Amenities sub-links.
New Shortcodes page under System lists every shortcode with a description and copy button.
New [rtbp_rooms] shortcode, block and Elementor widget show room types as cards.
Shortcodes page builds shortcodes with options from dropdowns and fields, then copies them.
Booking page no longer preselects today; choosing a room first asks the guest for dates.
Booking steps have a clearer back button; leaving mid-booking with browser Back asks first.
Phone fields show an example number for the chosen country as the placeholder.
Refused website bookings now say which details to fix instead of a generic message.
Room step shows the stay being booked: check-in, check-out, rate and guests.
Website lists one-day and one-night packages greyed out with an info note, not under Other options.
Same-day cut-off setting now explains clearly what it does and when today closes.
Rate plan form highlights the "Sold for several days or nights" switch in a framed box.
Bookings list groups a booking's rooms under one booking cell with a room count.
Add a room starts from the booking's own stay, package and guests; Change stay opens all.
Staff can add several rooms to a booking at once; all are added or none.
New booking discount: an amount or percentage with a reason, shown on totals and invoice.
New Give a discount permission, locked by default; open it per role under Permissions.
Desk rate lists are compact rows with sale prices, without the Why this price link.
Booking form colours unavailable rooms by status; hover shows the reason staff gave.
Booking form lists rates in the room type's dashboard order; unavailable rates go last.
Availability calendar colours status labels: free green, full orange, blocked grey, closed red.
Browser Back now returns to the previous booking step instead of asking to leave.
Unavailable rooms now show as unavailable in search results by default.
New one-page booking form: [rtbp_booking layout="onepage"], also in the block and Elementor widget.
Booking form can open in a popup from a Book now button or any #rtbp-booking link.
Booking form room photos open the room type photo gallery, as on its page.
Booking form amenities show their icons, as on the room type page.
New room_details="popup" option shows room details and a photo slider without leaving the form.
Shortcodes page remembers the options you last chose for each shortcode.
New room_card="split" design: room photo and facts, kept in view, beside separate rate cards.
New rates_shown option sets rates shown before "Show more rates"; 0 shows all.
One-page booking form: softly tinted parts, no inner stay box, details form on white.
Fixed the booking form showing "Cookie check failed" to signed-in users after a while.
Booking form marks the rates and room types your added rooms came from.
Fixed the room "From" price dropping below a long room name or description.
New Highlighted amenities on each room type pick which amenities its booking card shows.
New All rooms screen: see every room together; add, set state, move or remove in bulk.
Adding a removed room's number now brings that room back instead of refusing it.
Rate plan features (Non-refundable…) now show under each rate in the booking form.
New price_breakdown option on the booking form: an info icon shows how each price is made.
The booking form now shows only the selling price, without the crossed-out regular price.
Floors whose rooms were all removed can now be deleted.
New Rate details popup in the booking form: features, check-in and check-out times, and policy.
Rate plans can set their own check-in and check-out text; empty uses the plan's times.
Room details and Rate details popups now fade in when they open.
Room amenities in the booking form are now smaller and softer grey, icons matching the text.
Deleting the plugin erases data only with RTBP_REMOVE_ALL_DATA in wp-config.php; the switch is gone.
New Settings → Guest accounts: signed-in guests book without typing their details again.
Existing WordPress accounts are linked to their guest record on their first booking.
Optional: require sign-in to book, or create an account for new website guests.
Guests can sign in with their phone number written with or without the country code.
New Express checkout: returning guests confirm their phone with a code and skip typing details.
Fixed a banned guest getting the "details do not match" message instead of a refusal.
Fixed the phone country list opening behind the Express checkout window.
Express checkout: new option to skip the e-mail code and recognise returning guests by phone.
Fixed Express checkout showing an older saved phone number under the wrong country.
Returning and signed-in guests now see their details on file locked instead of editable.
New setting: show, hide or require each guest field on the booking form.
Fixed the guest field settings dropdown dropping below a long description.
New setting: your own label and placeholder for each booking form field.
New setting: add, rename or remove the identity documents guests can choose.
New Hotel Guest role for guest accounts; WooCommerce's Customer role is no longer offered.
Hotel booking shortcode now defaults to one page, room popup, split cards, two rates, price breakdown.
Opening another dashboard page now starts at its top, not where the last page was scrolled.
Express checkout no longer asks for a code by default; turn it on under Guest accounts.
Express checkout without a code now also uses the guest's identity document on file.
The front-end staff dashboard page no longer shows the WordPress admin bar.
The theme's Additional CSS no longer adds borders or oversized headings to the staff dashboard page.
Add buttons on the front-end staff dashboard now show their label on desktop, only + on mobile.
Payment methods now show an icon on the guest booking page; pick it in Settings → Payments.
Permissions is now its own page in a new Staff & access menu section, no longer a Settings tab.
Fixed guest records showing 0 stays and an empty stays list on some databases.
Fixed the dashboard's recent bookings, rooms by status and setup checklist always showing empty.
Rooms report and Room availability now have their own menu items; daily menus come before setup.
Account menu moved to the top right, with your role and a Language choice.
Complete French translation; add-on screens are translated through the same loader.
Booking list shows order time, separate check-in and check-out, payment method, and desk or online.
Each booking row has one-click Check in or out, View, Invoice, Edit and Cancel.
Booking list filter by check-in or creation date and time, with search above the table.
The dashboard shows the full booking list under its counters, replacing the recent bookings panel.
Guest names in lists, payments and reports open the guest's stays, notes and history.
Reports filter by check-in, check-out or booking date, with times, including their exports.
Notes on rooms and room types; a History drawer on rooms, floors, rate plans and blocked dates.
Invoice and Edit buttons on the booking page, each room, guest stays and the rooms report.
The applied period shows under the date filter, as on the old dashboard.
Add-ons can link other dashboards from the menu, under Other dashboards.
Dashboard counters take the old dashboard's look: coloured outline icons on a soft tint.
Restore bookings from an export file: missing ones are re-created, existing ones never changed.
Large restores run in batches with a progress bar and a Stop button.
File library: a Restore action previews a bookings CSV for restoring, without re-uploading.
Exports: "Any date" exports every booking; clearing the period restores this month.
The bookings list has a rows-per-page choice: 20, 40, 60 or 100.
Bookings list: Check in and Check out are labelled buttons instead of icons.
Dashboard screens use the full screen width on wide monitors.
Payment badge now reads "Overdue" instead of "Payment overdue".
New hooks let add-ons add blocks to invoices, receipts, the guest booking page and top bar.
The booking approved e-mail now runs the after-content hook like the other guest e-mails.
Admin screens such as Blocked dates, Rooms and Guests now use the full page width.
Reports: the date filter now sits on a white card like the rest of the page.
Date filters: picking a From date after Until now moves Until forward automatically.
Date filters: the chosen period now shows inside the filter box, bottom left.
Room availability report redesigned: calmer colours, more space, room states named on every tile.
Rooms report: empty rooms by floor are clearer, with larger green tiles and each room type.
The dashboard sidebar now shows the hotel name and logo from Settings → General.
Room availability now matches the old dashboard: state badges and "booked N times" on each room.
New: choose the booking reference format (prefix, year, digits) in Settings → Booking rules.
Bookings list: shorter tab names and dates without the year when it is this year.
The plugin now creates a "Book a room" page on activation and selects it as the booking page.
Settings → Public booking: a View page link opens the chosen booking page.
Payment methods can have a short name (OM, Cash) for the dashboard; guests see the full name.
Sales report: every accepted payment method is listed, at zero when unused in the period.
Summary cards now show their icon on a soft brand-coloured background.
New: Settings → Booking rules can renumber existing bookings to the saved reference format.
Renumbered bookings are still found by their old reference in search.
Invoices and receipts show the hotel name beside the logo; the legal name sits underneath.
Settings → Payments: the merge tags ({amount}, {reference}…) are now highlighted.
The account menu can show the user's photo (Pro sets it from the staff file).
Tables now show an "Action" heading above the row action buttons.
Booking rows show only Check in / Check out; other actions moved to the ⋯ menu.
Fixed: a switch field’s label touching its options; the label now sits above them.
The guest booking page lists each payment with its method, reference and receipt.
The guest booking page shows the guest's phone and e-mail; receipts show the guest's e-mail.
Each payment method can ask for a reference: not asked, optional or required.
Bookings search finds a booking by a payment's reference, e.g. a transaction ID.
A booking link ending in ?pay=1 opens Record payment straight away.
Developers: new rtbp_payment_validated action lets add-ons refuse a payment before it is saved.
Confirmation dialogs can require typing a word, such as DELETE, before confirming.
Add-ons can now add their own cards to the Dashboard.
User roles now end in "- RHB" (Staff - RHB) so they stand apart from other plugins.
Redesigned the account menu header: larger photo, online dot, email, role badge and job line.
New booking: a flexible rate's arrival time is now asked in the room selection panel.
Guests list: choose how many guests to show per page.
Booking page: "Choose your room" now fits phones and tablets without cramped or oversized room cards.
Fixed booking page headings growing huge when the theme forces heading sizes with !important.
Bookings list on phones: date filter folds away, wider booking cards, page title no longer cut.
Dashboard on phones: compact top bar and counters, search moved into the menu drawer.
Move a checked-in guest to another room; the stay and its price are split between both rooms.
Fixed a room still occupied past its check-out time being sold, or a guest moved into it.
Check-in into a room in maintenance is refused; choose another room instead.
All rooms list: each room has its own Set state and Edit actions.
Lists: the Action column heading now lines up with its buttons.
Undo check-in: a room checked in by mistake goes back to confirmed, with a reason.
Extend stay: a checked-in guest takes the next slot in the same room, price added.
Booking page: each room shows its extensions, with slot, time, price added, who and when.
Booking page: the room a guest moved out of is shown dimmed.
New setting: the front desk can sell a slot that has already started, until it ends.
Rooms report: booked rooms shown as tiles by floor; departed rooms drop off.
Rooms report: clearer summary cards, one colour each, all on one row.
Reminders: the bell and an alert flag rooms not checked in or out on time.
French translation completed; wrong French labels such as "Overdue" fixed.
Day and month names on documents follow the staff language, even without WordPress language files.
Booking pages keep the brand colour on Bootstrap themes that forced links blue.
Booking page: a flexible rate now asks the arrival time with the chosen room, not the dates.
Booking page: flexible rates ask the arrival time with the rate, even when guests cannot pick rooms.
Express checkout finds returning guests in any phone format, with or without country code.
Express checkout no longer opens for signed-in guests whose account has no name.
Express checkout shows the guest's details masked and read-only; bookings always use the record's details.
Booking page: "Sign in" opens a secure popup, so guests stay on the page.
New booking: customer and order summary in a right panel, rates side by side.
New booking: the chosen customer shows contact, ID, stays, balance owed and latest bookings.
Edit guest: staff allowed to see ID numbers can show and correct the number on file.
Check-in and check-out can record the actual time, for staff with the new permission.
New booking: guest search results open in a dropdown, chosen with mouse or arrow keys.
Booking page: "Create an account" link and tab in the sign-in popup; guests stay signed in.
Booking page: Express checkout before choosing rooms; each account button can be switched off.
Booking shortcode: new "Rooms left" option (room_counts) to hide the rooms available/free counts.
Shortcodes page: "Rates shown first" now starts at 0 (all rates) in the booking builder.
Bookings list: the payment method is now centred under the payment badge.
Sign-in and Express checkout popups now show the hotel logo and name from Settings → General.
Settings: resetting a tab now asks you to type RESET to confirm.
Settings: new Import / Export tab saves settings to a file and loads them back.
New booking: each room type is a numbered full-width block; its name stays visible while scrolling.
New: house rules shown before confirming a website booking, in the e-mail, with an optional accept checkbox.
New: "Ask for children" setting hides the children field so guests book for adults only.
Booking form: chosen rooms now have a light brand-colour background so they stand out.
New booking: new layout setting; room types side by side (default) or one per row.
Rooms: new Reorder button to drag room types; the booking page and New booking follow it.
Rooms: a new room type is now added at the end of the list, not the top.
Rooms: switch room types between grid and list view; your choice is remembered.
New booking: more space between room type blocks.
Rooms: room counts now sit inside their status badge, e.g. "23 Available".
Fixed dashboard screens not loading when a caching plugin combines or moves JavaScript files.
The Hotel Dashboard page is no longer stored by page-caching plugins.
Settings: "Maximum child age" is hidden when "Ask for children" is turned off.
Booking page: "Express checkout" is now a large "Express booking" button with simple steps.
Booking page: the Select button shows a spinner while a room is being held.
French translation completed for every new text, including Express booking and house rules.
Room type page: content now sits in a centred 1200px container instead of full width.
Security: guest name, e-mail and phone are masked on public booking pages (new setting).
New setting: choose whether code-free express checkout fills details from the guest's record.
Security: a booking links a guest record to an account only when proven theirs.
Security: API requests are accepted only from the site's exact address.
Security: exports that need a PIN can no longer be downloaded without it.
Security: restoring bookings from a file now needs create-booking and create-guest permissions.
Security: guest sign-in lockout now counts per account, whatever way the phone is typed.
New: without Pro, the dashboard lists Pro pages and settings with a lock and PRO badge.
Changed: the Rooms and Room availability reports are now part of Pro.
Changed: the Availability calendar and Blocked dates screens are now part of Pro.
Changed: Move to another room and Extend stay are now Pro, shown with a Pro badge without it.
Changed: Add a room on the booking screen is now Pro, shown with a Pro badge.
Changed: a room no longer needs a floor; hotels on one level can skip floors.
Changed: the Floors screen is now Pro; existing floors still group rooms.
Improved: Save buttons show a spinner while saving, so slow saves are clear.
Improved: "Use express booking" on the guest form is now a button.
Improved: express booking steps say the room is chosen automatically when guests cannot pick.
Changed: "Express checkout" is now called "Express booking" everywhere, matching the booking form.
New: search box on the Settings screen finds any setting and jumps to it.
New: started same-day slots can be sold on the website too, until 30 minutes before the end.
Changed: started slots stop selling a set number of minutes before they end (default 30).
Changed: the same-day cut-off no longer stops started slots the website still sells.
Changed: the front desk can sell any started slot, overnight too; the website only same-day ones.
New: when guests do not choose their room, a popup asks how many rooms to book.
Add-ons can now show a panel in the account menu, such as a check-in card.
Completed and corrected the French translation; every interface string is now translated.
Payments made with a removed built-in method now show its translated name, not its key.
Built-in payment methods and ID types saved in English now show in the staff member's language.
French: New booking plurals and wording fixed, e.g. "4 libres sur 7", "Nouveau" guest badge.
Bookings list: in French the Status column is no longer hidden behind the Action buttons.
Record payment dialog: the received date shows in full instead of being cut off.
French: Guests wording made consistent ("Bannir", "Bannis"); ID document "Aucune" agrees correctly.
French: Payments to follow up wording clarified for releasing unpaid bookings.
French: Sales report explains payment-method grouping correctly; no-shows worded consistently.
French: Exports and restore messages reworded; File library named correctly.
Activity log: dashboard language changes show an action name instead of a code.
Activity log: new entries keep their sentence pattern, so they show in each reader's language.
Request statuses (approved, declined, cancelled) agree with "demande" in French.
Permissions: payment, invoice and guest account settings rows named; role columns use translated names.
Settings: the reset-to-defaults question reads correctly in French on every tab.
Room types, amenities and rate plans can be translated in Loco Translate ("Content" set).
New System → Translations screen: translate room types, rate plans and amenities, typed in any language.
Room type and rate plan forms: language switch beside the name and descriptions.
Rate plans: language switch on features, policy and check-in/check-out rules.
Translated room type and rate plan names show across the dashboard, e-mails and invoices.
Amenities and amenity sections: language switch when renaming them.
Floor names can be translated and show in each reader's language.
Every dashboard page: page buttons moved from the header into a toolbar, so none are cut off.
New booking: guest steppers and rate cards no longer squeeze or overflow in narrow layouts.
Number fields for guests, rooms and minutes use a new joined − | value | + stepper.
Room selection: the Hold rooms bar stays pinned on screen until rooms are held or cleared.
Payment methods can be offered on the dashboard only, hidden from guests' pages and e-mails.
Settings → Payments: removed built-in methods such as Cash can be added back.
Booking form: the "How many rooms?" popup now centres its title, stepper and buttons.
Fixed: signed-in guests whose profile phone lacks a country code got "Enter a valid phone number".
Guest page: new Website account card links, changes or unlinks the login that books as this guest.
Booking form: signed-in guests without an e-mail on file can type one; it is saved.
Developers: payment hooks and slots let add-ons attach data to payments and payment methods.
Booking page: clearer payment rows with method tags and tidy receipt buttons.
French: website account, payment method and payment row texts are now translated.
Express booking: a filter lets a site greet phone-recognised guests by full name.
Dashboard: the logo and hotel name in the sidebar now open the Dashboard.
Focus outlines on links, buttons and fields now use the brand colour, not blue.
Sidebar: after a reload, the menu scrolls so the open page stays visible.
Fixed: booking form vanished when GTranslate or Google Translate translated the page.
New Settings → Display → "Show Pro features" hides every PRO badge and locked Pro item.
Privacy: guests can be exported and erased with WordPress's personal data tools.
Tweaked: the "How many rooms?" number no longer shows a selection highlight.
Fixed: GTranslate and browser translators now translate the booking panel without breaking it.
Fixed: dashboard vanished when opening a language dropdown on sites showing WordPress emoji images.
New: links in a payment method's account details are clickable for guests and in e-mails.
Tweaked: the room hold countdown reads "14 min 35 s" and no longer flickers when translated.
Tweaked: the booking confirmation page shows the guest's full name, without phone or e-mail.
Tweaked: e-mail header is white with the hotel's brand colour; the logo keeps its shape.
New: sidebar sub-links can open a page's tab directly, for add-ons.
Fixed: booking form rate names no longer squeeze to one letter per line in narrow theme columns.
Fixed: price simulator's "Nights or days" field now sits under its label.
Tweaked: staff guest search shows a neutral example in the search box.

= 1.0.0 =
Initial release.
