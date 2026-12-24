=== Radius Hotel Booking ===
Contributors: techlabpro1, mamunnu
Tags: hotel booking, room booking, hotel reservation, hourly booking, front desk
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hotel room booking by time window: half day, overnight or 24 hours, at the front desk or on your website. No WooCommerce needed.

== Description ==

**Radius Hotel Booking** runs a hotel, guest house, residence or motel from WordPress. Your front desk takes walk-in bookings, your guests book online, and everyone works from the same live list of rooms.

Most booking plugins sell a room by the night. Radius Hotel Booking sells a room by **time window**. A window can be a half day from 08:30 to 17:00, an overnight stay from 20:00 to 08:00, or 24 hours from the moment the guest checks in. You define the windows and their prices, so one room can be sold for an afternoon and sold again for the night that follows. The plugin keeps the windows apart, so a room is never sold twice for the same hours.

It is a complete system on its own: rooms, rates, bookings, guests, payments, invoices, e-mails and reports. It does not need WooCommerce, and it keeps your bookings and guests in your own WordPress database.

= Stay windows (rate plans) =

A rate plan is a stay window you can reuse across room types.

* **Fixed windows** with a start and end time, such as Half Day 08:30–17:00. Windows may cross midnight, such as Overnight 20:00→08:00.
* **Flexible windows** where the guest picks the arrival time and stays a set length, from 30 minutes to 7 days, in half-hour steps.
* **Multi-day stays** priced per day, with a minimum and maximum number of days per room type.
* Each rate plan has its own check-in and check-out rules, policy text and a list of what is included, shown to guests as tags.
* A fresh install starts with three plans you can edit or replace: Half Day, Overnight and 24 Hours Flexible.

= Rooms and room types =

* Room types with a description, a photo gallery and cover photo, the number of adults and children, beds and room size.
* An amenity library grouped in sections, with an icon for each amenity. Add common amenities in one click, then highlight up to six per room type.
* Rooms with unique room numbers. Add one room at a time, or create a whole range such as A1–A12 in one step, with a preview first.
* Mark a room as available, in maintenance or out of service, with a reason.
* Move a room to another room type, rename it, or remove it while keeping its booking history.
* A per-room-type Rates tab: turn each rate plan on or off, set its price and sale price, and choose the display order.
* A **price simulator** that shows what a stay will cost and every step behind the price.
* An optional cleaning buffer between two guests, for the whole hotel or per room type.

= The front desk =

* A **dashboard** with what needs attention now: bookings awaiting approval, arrivals and departures today, guests in house, rooms free now and payments overdue.
* A "Today at the front desk" timeline of arrivals and departures, marked done, to do or late.
* A setup checklist that walks a new hotel through its first rooms, rates and payment methods.
* **New-booking alerts** on every open staff screen, with a built-in chime or your own sound, and a bell for late check-ins and check-outs.
* A screen search: press Ctrl+K (⌘K on a Mac) to jump to any screen.
* Works on a phone, with a bottom tab bar, so the desk can take a booking from a tablet or phone.

= Taking a booking at the desk =

* One screen for the whole booking: find or add the guest, choose dates and a rate, pick room numbers, then confirm.
* Several rooms in one booking, each with its own rate plan and stay window.
* Pick the room numbers yourself. A room that cannot be sold says why: booked, being booked, cleaning, maintenance or out of service.
* Rooms are **held** while the booking is completed, with a countdown, so two staff members cannot sell the same room at the same time.
* When the chosen stay is full, "Other stay options" suggests nearby times that fit.
* Duplicate guests are detected by phone or e-mail, and banned guests are flagged before the booking is made.
* Record the payment straight away, or leave the booking unpaid with a payment deadline.
* If a price or a room changed while you were working, you see it and confirm before the booking is saved.

= Managing bookings =

* A booking list with tabs for pending, arrivals, departures, in house and overdue, with search by reference, guest, phone, room or payment reference.
* Filters are kept in the address, so a filtered list can be bookmarked or shared with a colleague.
* Approve or decline a booking, check in, check out, cancel or mark a no-show, for the whole booking or one room at a time.
* Check in early, swap to another room of the same type at check-in, or undo a check-in.
* Change a room's rate, room or dates; availability is checked again before the change is saved.
* Each room in a booking keeps its own status, and each booking keeps notes for the team.
* Prices are frozen on the booking when it is made, so a later price change never alters an existing booking.

= Online booking on your website =

* A booking form shown as **one page** or as **steps**, placed on the page or opened in a **popup** from any button or link.
* Room types shown as cards with photos, amenities, prices and the number of rooms left. Unavailable rooms can be hidden or greyed out.
* A clear price breakdown before the guest confirms.
* The guest can choose a room number, or one is assigned automatically.
* Guest fields you control: required, optional or hidden, with your own labels and the identity documents you accept.
* A privacy-policy checkbox and your house rules with an acceptance checkbox.
* Booking rules: how far ahead guests may book, a same-day cut-off time, and optional manual approval of every web booking.
* A private booking page for each guest, with the stay, totals, payments, payment deadline, payment instructions and invoice.
* A page for each room type, with its gallery, amenities and rate plans.
* Protection against abuse without a CAPTCHA: rate limits per visitor, a cap on held rooms and a hidden spam trap.

= Guest accounts and express booking =

* Guests can sign in or create an account in a popup on the booking form, with a phone number, e-mail or username.
* Signed-in guests find the form filled in with their details.
* **Express booking** lets a returning guest fill in their details with their phone number and a 6-digit code sent by e-mail. Turn it on for the whole site, or only on chosen booking forms.
* Optionally require sign-in to book, or create an account automatically for each new guest.
* Guest details are masked on public pages by default.

= Shortcodes, blocks and Elementor widgets =

Every embed is available as a shortcode, a block and an Elementor widget. All three render the same template, so they always look and behave the same.

* `[rtbp_booking]`: the booking form, with options for layout, popup, room cards, price breakdown, rooms left and express booking.
* `[rtbp_search]`: a search bar for dates and guests that leads to the booking form.
* `[rtbp_rooms]`: a grid or list of your room types.
* `[rtbp_stays]`: your stay options (rate plans) as cards with times, what is included and a starting price.
* `[rtbp_dashboard]`: the staff dashboard on a page of your website.

The Shortcodes screen in the dashboard lists every shortcode with a builder for its options and a copy button.

= Guests =

* Guest records with search by name, phone or e-mail. Search ignores accents, letter case and phone number format.
* Stay history for each guest, and notes marked as note, caution or warning that also show on their bookings.
* Identity document type and number, masked by default, revealed only to staff allowed to see them.
* Ban a guest or lift a ban, with a recorded reason.
* Link a guest record to a WordPress account.

= Payments and invoices =

The plugin records payments your staff take, so you can accept any method your hotel uses. It does not process online card payments.

* Ready-made methods: cash at the desk, card at the desk and bank transfer. Add up to 20 of your own, such as mobile money.
* Each method has its own instructions for guests, with placeholders for the amount, booking reference, deadline and hotel name.
* Choose whether a payment reference is not asked, optional or required for each method.
* Partial payments, refunds and voided payments. Payments are never edited or deleted, so the record stays complete.
* A payment deadline for unpaid bookings, and a "Payments to follow up" screen to remind the guest or release the room.
* **Invoices** numbered without gaps per year, with your legal name, tax details, logo and footer text. A revised invoice keeps its number and the earlier versions are kept.
* A **receipt** for every payment.
* Invoices and receipts open as print-ready pages, and guests reach theirs from a private link.

= E-mails to guests =

* Booking received, approved, declined, cancelled and released.
* Payment received, with a link to the receipt, and payment reminders.
* Each e-mail can be turned on or off, with your own sender name, sender address and reply-to address.
* E-mails carry your logo and brand colour, and their templates can be overridden from your theme.
* Sent through WordPress's own mail function, so they work with any SMTP plugin.

= Reports and exports =

* A sales report: net sales, tax, amount collected and rooms sold for any period, with a chart and table by payment method.
* Report by arrival date or by booking date.
* Export bookings or guests as CSV files that open cleanly in Excel, with a comma or semicolon separator.
* Exported files are protected against spreadsheet formula injection.
* Restore bookings from a bookings CSV, with a preview before anything is written.

= Staff, roles and permissions =

* Three roles are added: Manager, Staff and Guest. Administrators always keep full access.
* A Permissions screen lists every page and sensitive action. Open or lock each one for Managers and Staff.
* Permissions are checked on the server for every request, not only hidden in the screen.
* Staff can work in wp-admin or on a **Hotel Dashboard** page on your website, with its own sign-in screen.
* Each staff member can choose the language of their own dashboard.

= Settings =

* Hotel details, address, phone, logo, currency, date and time format.
* Booking rules, room holds, cleaning time and manual approval.
* Public booking options, guest fields and guest accounts.
* Phone numbers: default country and the countries you accept.
* Payment methods, invoice details, e-mails and notifications.
* Booking reference format, such as a prefix and a number.
* **Your brand colour** across the dashboard, the booking pages and the e-mails.
* Import and export all settings as a file, to set up a second site quickly.

= Translations =

* Translation ready: every text in the screens, e-mails and documents can be translated with Loco Translate or on translate.wordpress.org.
* Includes a French translation.
* Room types, rate plans and amenities you write can be translated from the plugin's Translations screen.

= Privacy =

* Bookings, guests and settings are kept in the plugin's own database tables on your site.
* Works with WordPress's **Export Personal Data** and **Erase Personal Data** tools.
* Suggested text for your privacy policy is added to WordPress's privacy policy guide.
* Identity documents and other uploaded files are stored in a protected folder and served only to staff allowed to see them.

= No WooCommerce needed =

Radius Hotel Booking has its own booking flow, payments and invoices. It does not need WooCommerce and does not change it. If your site already runs a WooCommerce shop, both keep working side by side.

= For developers =

* A REST API under `radius-hotel-booking/v1`, used by the plugin's own screens.
* PHP actions and filters prefixed `rtbp_`, and JavaScript filters for the dashboard screens.
* Templates for the booking embeds, room type pages, confirmation page, invoices, receipts and e-mails can be overridden from a theme.
* Multisite ready: each site keeps its own data, and network activation also sets up sites created later.

= Radius Hotel Booking Pro =

The free plugin is complete and has no time limit. Radius Hotel Booking Pro is a separate plugin for larger hotels and teams: availability calendar, seasonal and occupancy pricing, iCal sync, PDF documents, cash register, advanced reports, activity log, staff PINs and payroll. Every Pro feature can be switched on or off.

= Source code and build =

The JavaScript and CSS in `build/` are compiled. Their full source code is in the `src/` folder, with `package.json` and the build configuration. To rebuild: `npm install && npm run build` (or `bun install && bun run build`).

= Credits =

Parts of the plugin's framework layer are based on work by Code Rex, released under the MIT License. The notice is in `licenses/code-rex-mit.txt`.

= External services =

This plugin does not connect to any external service or API by itself, and loads no remote scripts or fonts. Bookings, guests and settings are stored in your own WordPress database.

The plugin sends e-mails (booking confirmations, reminders, staff notices) through WordPress's own mail function. These e-mails contain the guest's name, booking details and, where needed, contact details, and they go to the guest's and the hotel's e-mail addresses. How they are delivered depends on your site: your web host's mail server, or the SMTP or e-mail service plugin you have installed, which then handles that data under its own terms.

== Installation ==

= Automatic installation =

1. In wp-admin, go to **Plugins → Add New Plugin** and search for "Radius Hotel Booking".
2. Click **Install Now**, then **Activate**.

= Manual installation =

1. Download the plugin zip.
2. Go to **Plugins → Add New Plugin → Upload Plugin**, choose the zip and click **Install Now**.
3. Activate the plugin.

= First steps =

1. Open **Radius Hotel Booking** in the admin menu. The dashboard shows a setup checklist.
2. Under **Settings → General**, enter your hotel's name, address, phone, logo and currency.
3. Add your **room types**, with photos and amenities, then add their **rooms**.
4. Review the **rate plans** (Half Day, Overnight and 24 Hours Flexible are ready to edit) and set a price for each room type on its Rates tab.
5. Under **Settings → Payments**, choose the payment methods you accept and write your payment instructions.
6. Visit the **Book a room** page created on activation and make a test booking.

Activation also creates a **Hotel Dashboard** page where staff sign in with their WordPress account.

= Requirements =

* WordPress 6.2 or later.
* PHP 8.0 or later.
* MySQL or MariaDB with InnoDB tables.
* Your site's time zone set to a city under **Settings → General** (not a UTC offset), so stay times follow daylight saving.

== Frequently Asked Questions ==

= Can a room be booked twice on the same day? =

Yes, as long as the stays do not overlap. A room booked for a half day until 17:00 can be booked again from 20:00 for the night. If you set a cleaning time, it is kept free between the two guests.

= Can I still sell rooms by the night? =

Yes. The Overnight rate plan works like a classic night, and multi-day plans are priced per day with a minimum and maximum stay.

= Can two staff members sell the same room at the same time? =

No. A room is held while a booking is being completed, and every booking is saved under a database lock, so the second person sees the room as taken.

= Do I need WooCommerce? =

No. Bookings, payments and invoices are handled by the plugin itself. If your site already runs a WooCommerce shop, it keeps working as before.

= Which payment methods are supported? =

Any method your staff take: cash, card at the desk, bank transfer, mobile money or a method you add in Settings → Payments. Guests booking online see your payment instructions. The plugin does not process online card payments.

= Does it charge a commission on bookings? =

No. Guests book on your own website and there is no fee per booking.

= Can guests book without creating an account? =

Yes. Accounts are optional. You can also require sign-in, or create an account automatically for each new guest.

= How do I add the booking form to a page? =

Use the `[rtbp_booking]` shortcode, the "Hotel booking" block or the "Hotel booking" Elementor widget. The Shortcodes screen in the dashboard has a builder for every option and a copy button.

= Can the booking form open in a popup? =

Yes. Set the booking form to popup, then any button or link that points to `#rtbp-booking` opens it.

= Does it work with my theme? =

The booking screens are styled in their own scope, so they do not change your theme and your theme does not break them. Templates can be overridden from your theme when you want a different layout.

= Does it work on a phone? =

Yes. Every staff screen and the guest booking flow work on a phone, so the desk can take a walk-in booking from a tablet or phone.

= Can staff use it without going into wp-admin? =

Yes. Staff can sign in on the Hotel Dashboard page on your website and work from there. What each role may see and do is set on the Permissions screen.

= How do I translate it? =

Install Loco Translate, open Loco Translate → Plugins → Radius Hotel Booking and add your language. The screens, e-mails and documents all use the translation. Your own room types, rate plans and amenities are translated from the plugin's Translations screen.

= Why are times one hour off? =

Check Settings → General in WordPress and choose your city as the time zone, not a UTC offset such as "UTC+1", which ignores daylight saving. The plugin's dashboard warns administrators when this needs fixing.

= How do I export or erase a guest's data? =

Use WordPress's Tools → Export Personal Data and Erase Personal Data with the guest's e-mail address. Erasing clears the guest's name, phone, e-mail, identity document, notes and special requests; bookings, payments and issued invoices stay as accounting records. A guest with a current or upcoming booking is skipped until the stay is over. Guests saved without an e-mail are edited by hand. Settings → Privacy → Policy Guide has suggested text for your policy.

= Where are uploaded documents stored? =

In a protected folder in uploads, served only to staff allowed to see them. On nginx, add `define( 'RTBP_PROTECTED_DIR', '/path/outside/the/web/root' );` to wp-config.php to keep them outside the public folder.

= What happens to my data if I delete the plugin? =

Your bookings, guests and settings are kept, so reinstalling brings everything back. To erase all plugin data when the plugin is deleted, add `define( 'RTBP_REMOVE_ALL_DATA', true );` to wp-config.php before deleting it.

= My site is behind a proxy or CDN. Is that a problem? =

No. The plugin limits how often one visitor can search or book, and it needs the visitor's real address for that. A proxy on the same server is recognised automatically. For a proxy or load balancer elsewhere, list its addresses in wp-config.php, for example `define( 'RTBP_TRUSTED_PROXIES', '10.0.0.0/8, 203.0.113.7' );`. Only list proxies you run, so visitors cannot fake their address.

= Does it work on multisite? =

Yes. Each site has its own rooms, bookings and settings. Network activation sets up every site, including sites created later.

== Screenshots ==

1. The front desk dashboard: bookings to approve, today's arrivals and departures, and rooms free now.
2. A walk-in booking: choose the stay window, pick room numbers and find the guest.
3. A booking record with its rooms, statuses, payments and invoice.
4. Room types with photos, amenities and the rooms of each type.
5. Rate plans: half day, overnight and 24-hour stay windows.
6. The Rates tab and price simulator for a room type.
7. Online booking on the website, as one page or in steps.
8. Online booking on a phone, with express booking for returning guests.
9. A printable invoice and receipt.
10. The sales report, with CSV export.
11. The Permissions screen: open or lock each page and action per role.
12. Settings, with your brand colour across the dashboard and booking pages.

== Changelog ==

= 1.0.2.1 ( UNRELEASE ) =
* Links to other dashboards in the menu can now be grouped into fold-out sections.
* The list of Pro features now includes Food orders.
* Bookings can carry other charges, such as food, on the balance, invoice, reports and exports.
* The check-out dialog can show warnings from add-ons.

= 1.0.2 =
* Express booking now answers every phone number the same way, so guest numbers cannot be discovered.
* The express booking popup adds "I did not get a code" to continue without one.
* Database queries now pass every value through its own placeholder.
* Stricter checks on table and column names used in database queries.

= 1.0.1 =
* The booking summary and Confirm button now sit in the page on phones, not fixed to the screen.
* Clarified the readme’s description of guest emails and SMTP services.
* Enqueued booking confirmation scripts and styles through WordPress.
* Added nonce and capability checks to protected requests.
* Removed bundled translation files and the unnecessary translation loading call.
* Saved generated translation templates in the plugin’s uploads directory.
* Secured express booking to prevent unverified access to guest details and booking tokens.
* Updated translation calls to use literal strings and the correct text domain.
* Used the site’s configured charset and collation when creating database tables.
* Verified clean plugin activation with debugging enabled.

= 1.0.0 =
* First release of Radius Hotel Booking.
