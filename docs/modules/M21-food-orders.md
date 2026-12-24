# M21 — Food orders on the booking

| | |
|---|---|
| **Client module** | — (new scope, 2026-12-24; listed in `04-quotation.md` §5 as the add-on "Food & beverage charged to the room", $1,200) |
| **Features** | 21.1 – 21.12 |
| **Depends on** | M03 (booking record), M13 (access keys), M14 (activity log); Phase 2: M05, M10. External: WooCommerce + Food Menu Pro |
| **Tier** | **Pro**, switchable feature `food_orders` (default off; the TATA add-on turns it on). Phase 2 adds a generic charges seam to Free |
| **Engine** | no (reads checked-in stays only) |
| **Critical review** | yes (Phase 2: money) |
| **Status** | see `docs/project/roadmap.md` |

## Goal

Staff open one booking and see everything the guest had: the room, every food order, and (Phase 2)
one balance paid at check-out. They can take a food order from the booking page. The restaurant
keeps working in Food Menu exactly as today.

## Principles

1. **Food ordering does not change.** The order stays a WooCommerce order: same checkout, kitchen
   monitor, stock, statuses, printing and reports. The hotel only listens, after the order is saved
   (on `shutdown`), and an error there can never stop an order. Food Menu itself only gained a filter
   for the room list (T9). The one thing it writes on an order is a paid mark (paid date, note), never its status.
2. **One source of truth.** Pro stores the link (order ↔ booking) and who pays. Items, amount and
   status are read live from the order. A charged order is also a line on the booking's bill (Free
   `booking_charges`), brought in line each time the order is saved.
3. **The stay decides, not the room and date.** An order belongs to the stay that was checked in to
   that room at the moment it was placed. None, or more than one: it waits under *Not linked*.
4. **Staff have the last word.** An order staff linked or unlinked is never re-linked automatically.
5. **Creating goes through Food Menu's own API** (`POST fmp/v1/orders`), under Food Menu's own
   permission, so stock, inventory log and kitchen behave as for any order. Prices come from the server.
6. **Only staff put food on a bill.** Anyone can type a room number on the website, so an order that
   links itself waits for a decision and moves no money. Every route is staff only; a guest sees the
   food total on their own booking page and invoice once it is charged.

## Scope

| Feature | Summary | Phase | Task |
|---|---|---|---|
| 21.1 | Table `pro_food_orders` (the link), feature switch, access keys, role grants, activity actions | 1 | T1 |
| 21.2 | Automatic linking of new orders to the checked-in stay; follows a changed room number | 1 | T1 |
| 21.3 | *Food orders* tab on the booking: items, status, amount, total, link to Food Menu | 1 | T2 |
| 21.4 | *Food orders* page: Linked and Not linked, with a suggested stay; link, move, unlink | 1 | T2 |
| 21.5 | *Add food order* on the booking: menu search, categories, basket, kitchen note | 1 | T3 |
| 21.6 | User docs, free Pro-catalogue entry, TATA default on, French | 1 | T4 |
| 21.7 | Free: generic booking charges seam (total, balance, invoice section) | 2 | T5 |
| 21.8 | *Paid now* / *Charge to room* per order; website orders need staff confirmation | 2 | T6 |
| 21.9 | One balance at check-out; settling marks the food paid without moving its kitchen status | 2 | T7 |
| 21.10 | Invoice food section, cash register, food revenue separate from rooms in reports | 2 | T8 |
| 21.11 | Food Menu: live room list (all rooms, not only A1–A40) | 3 | T9 |
| 21.12 | Dishes with variations or add-ons in *Add food order* | 3 | T10 |

**Deferred:** linking old history (stays before the switch-on have no booking here); charging after
check-out.

**Decided 2026-12-24** (the user left both to our recommendation):

1. *When do guests pay for food?* **Both**, chosen per order: *Charge to room* (paid with the booking,
   normally at check-out) or *Already paid* (to the restaurant, outside the hotel's money).
2. *Same invoice as the room?* **Yes**, in its own *Food* section. The hotel's discount and included
   tax apply to the rooms only.

## Data

`{prefix}pro_food_orders`, one row per order the hotel has looked at:

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | |
| `order_id` | bigint unique | WooCommerce order |
| `booking_id` | bigint null, index | null = staff unlinked it (kept, so it is not re-linked) |
| `booking_room_id` | bigint null | the stay (booking line) |
| `room_number` | varchar(50) | as given on the order when linked |
| `source` | varchar(10) | `auto` · `staff` · `booking` (added on the booking page) |
| `linked_by` | bigint null | null for `auto` |
| `ordered_at_gmt` | datetime, index | when the order was placed |
| `billing` | varchar(10) | '' to decide · `room` · `paid`. Emptied when the order moves to another booking |
| `billed_by` | bigint null | who decided |
| `settled_at_gmt` | datetime null | since when the booking's payments cover it (`room` only) |
| `created_at`, `updated_at` | datetime | site time |

Free `booking_charges` (T5): `booking_id`, `source` (`food`), `source_id` (order id; unique with the
source), `number`, `details`, `amount`, `charged_at_gmt`, `created_by`; `bookings.charges_total` is
their sum. `total = max( 0, rooms − discount + tax ) + charges_total`. Written only by
`Services\Payments\ChargeService`, under the booking's row lock.

**Settlement:** the booking's payments cover the rooms first, then the charges in the order they were made. A
covered order is marked paid in WooCommerce; a voided payment takes the mark off again. A cancelled
or cheaper order lowers the bill by itself (the booking may then show *Refund owed*); staff taking
paid food off the bill must record the refund first.

The room on an order is read from `_hotel_room_number`, else from the Food Menu custom field whose
choices are hotel room numbers (filter `rtbp_pro_food_room_field` names it by hand). At TATA that is
`custom_0`, "Numero de Chambre", so no client code is needed.

Hotel room products (Food Menu's *excluded product types*) are never food orders. Cancelled orders
(`cancelled`, `failed`, `refunded`, trash, and Food Menu's own excluded statuses such as `annul`)
are shown but not counted; filter `rtbp_pro_food_cancelled_statuses`.

## API

All under `radius-hotel-booking/v1`, behind `GuardsRequests`.

| Method | Route | Access key | Purpose |
|---|---|---|---|
| GET | `food-orders` | view | `tab=linked\|unlinked`, `from`, `to`, `q` (linked), `with_room` (unlinked), page |
| GET | `food-orders/stays` | link | stays to link to: in house, or checked out in the last 7 days; `q` |
| POST | `food-orders/{order}/link` | link | `{ booking_id, booking_room_id }` |
| POST | `food-orders/{order}/unlink` | link | |
| POST | `food-orders/{order}/bill` | charge | `{ billing: room\|paid, method, reference }` |
| GET | `food-orders/menu` | create | products: `search`, `category`, `page`; categories |
| GET | `food-orders/menu/{product}/options` | create | variations and add-ons of a dish, with a `version` |
| GET | `bookings/{id}/food-orders` | view | the booking's orders, total, rooms in house |
| POST | `bookings/{id}/food-orders` | create | `{ booking_room_id, items: [ { product_id, quantity, variation_id, attributes, addons, version } ], note, billing, method, reference, request_id }` |

## Access keys

| Key | Default |
|---|---|
| `food_orders.view` | locked; Receptionist, Night receptionist, Supervisor, Accountant templates open it |
| `food_orders.link` | locked; Receptionist, Night receptionist, Supervisor open it |
| `food_orders.create` | locked; same. Also needs Food Menu's *Create Order* permission |
| `food_orders.charge` | locked; Receptionist, Night receptionist, Supervisor open it |

## Activity log actions

`food_orders.link`, `food_orders.unlink`, `food_orders.create`, `food_orders.paid`,
`food_orders.undecided` (a cancelled order active again after check-out)
(subject: the booking). Putting food on the bill, changing it or taking it off is Free's `payments.charge`.

## Tasks

- [x] T1 [Pro] Table, feature, keys, matching and automatic linking (21.1, 21.2) — done 2026-12-24
- [x] T2 [Pro] Booking tab and Food orders page (21.3, 21.4) — done 2026-12-24
- [x] T3 [Pro] Add food order on the booking page (21.5) — done 2026-12-24
- [x] T4 [Free + Pro + Client] Docs, catalogue entry, TATA default, French (21.6) — done 2026-12-24
- [x] T5 [Free] Booking charges seam (21.7) — done 2026-12-24
- [x] T6 [Pro] Paid now / Charge to room (21.8) — done 2026-12-24
- [x] T7 [Pro] Check-out balance and settlement (21.9) — done 2026-12-24
- [x] T8 [Free + Pro] Invoice, register, reports (21.10) — done 2026-12-24
- [x] T9 [Food Menu Pro + Pro] Live room list (21.11) — done 2026-12-24
- [x] T10 [Pro] Variations and add-ons (21.12) — done 2026-12-24

## Acceptance (Phase 1)

1. Order food in Food Menu for a room with a checked-in guest: the order appears on that booking.
2. Order for an empty room: it is under *Not linked*; link it to a stay in one click.
3. Unlink an order, change its status in Food Menu: it stays unlinked.
4. On a checked-in booking, *Add food order*: it reaches the kitchen monitor and the booking.
5. Two guests in one room on one day: each booking shows only its own orders.
6. Switch the feature off: food ordering works, the tab, page and menu item are gone.

## Acceptance (Phase 2)

1. A website order for the room appears as *To decide*; the balance does not change.
2. *Charge to room*: total, balance and invoice grow by the order's amount, once.
3. Pay the whole balance: the food says *Paid with the room*; its kitchen status is as it was.
4. Void that payment: the food is due again.
5. Cancel a paid food order in Food Menu: the booking shows *Refund owed*.
6. Check out with an undecided order: the dialog warns, and does not block.
7. Reports show food apart from room revenue.

## Progress notes

- 2026-12-24 — Measured on live-residencetata-test (1 Oct – 4 Nov): 1,918 food-only orders, 1,330 with
  a room (all match a hotel room), 588 without. The form's room list stops at A40 (no G, T, Z rooms).
- 2026-12-24 — User: food ordering must work as it does now, and *Add food order* comes in Phase 1.
- The guest's phone and e-mail are not copied to a food order: Food Menu's WhatsApp and
  WooCommerce's e-mails would then message guests they do not message today.
- 2026-12-24 — **Phase 1 (T1–T4) built and checked** on live-residencetata-test: 36 scripted checks (matching,
  past guests, room correction, unlink that sticks, cancelled, double send, bad input, permissions), the
  screens in Chrome at desktop and 360 px, and the feature off (no listener, no routes).
- Test scripts: `ActivityLogger` commits its own transaction, so a `START TRANSACTION … ROLLBACK` test must
  first `remove_all_actions( 'rtbp_activity' )`. An early run left orders behind; they were deleted by id.
  Its activity log entries stay (the log is a tamper-evident chain).
- *Add food order* keeps one dialog height on purpose: a jump made the second click on "+" miss.
- Pro's French catalogue still misses about 225 strings that are not from M21 (mostly Expenses and the PIN reset).
- 2026-12-24 — **Phase 2 (T5–T8) built.** 48 scripted checks (charge, amount change, payment, void, cancel,
  refunds, move, delete, trash, other currency, permission, reports), four processes writing one booking
  at once, and the screens in Chrome at desktop and 360 px.
- 2026-12-24 — Critical review: seven findings, all fixed. Main one: `sync()` took an order it could not read
  (Food Menu switched off) for a cancelled one and dropped its charge. `FoodMenu::fresh()` now reads past
  WooCommerce's object cache under the booking's lock.
- Known limit: with the feature switched off, food already on a bill stays there as *Other charges* and no
  longer follows its order.
- 2026-12-24 — **T9 built.** Food Menu Pro 6.0.7.1 (unreleased) has a filter `fmp_order_custom_fields`, read by
  every form that offers, checks or saves the extra fields; Pro's `FoodMenu::liveRooms()` fills the room field
  with it. Typed choices that are not rooms (a terrace) stay after the rooms; removed rooms go. All rooms are
  listed, never only the occupied ones: the list is public. The saved Food Menu setting is not changed.
- T9 checks: 21 scripted, with the repo's Food Menu Pro loaded in the script (51 rooms, was 38). Not yet seen in the
  browser: the test site runs its own copy of Food Menu Pro, 6.0.5, without the filter.
- **T9 needs Food Menu Pro 6.0.7.1 on the client's site.** With an older one the typed list stays, as before.
- 2026-12-24 — **T10 built.** `FoodOptions` checks the choices with the website's rules and works out every price:
  Food Menu's order endpoint checks nothing and takes add-on prices as sent. Add-ons have no ids, so the browser
  sends back the list's `version` (prices, variations, add-ons); a list changed since is refused, never guessed.
- The number of an add-on goes in its text and its price (`Fromage x2`), not in Food Menu's `qty`: Food Menu does not
  multiply. Its own dashboard therefore charged an add-on once; fixed there in `ProductOptionsModal.js` (its build
  is not in git: run it before the 6.0.7.1 release).
- A Food Menu too old to keep options on a new order (`OrdersApi::build_line_item` missing) shows the old message.
- T10 checks: 40 scripted on live-residencetata-test (rolled back), and the dialog in Chrome at desktop and 360 px with a
  mocked menu: no dish there has options, and the client's Food Menu excludes variable products.
- Critical review of T9–T10: five medium findings, all fixed (add-on price in the shop's decimals, changed variations,
  stock shared by variations, quantity shown after a size change, a "Room service?" question filled with rooms).
- Food Menu's own `check_stock()` still weighs variations that share stock one by one; the hotel checks them itself.
- The invoice names the dish, not its add-ons; its amount includes them.
- T9 and T10 committed and pushed 2026-12-24 (Free docs, Pro, Food Menu Pro).
- 2026-12-24 — **Payment method on food paid to the restaurant** (client request). `FoodPayment`: the hotel's enabled
  methods with their reference rule, plus *Other*; written on the WooCommerce order (`rtbp_<key>`, title, transaction ID),
  what it said before is kept and put back by *Charge to room* / *Take off*. Orders paid through a gateway are not touched.
  Still outside the hotel's ledger and register. The empty tab says why (`stage`: pending, before, left, closed).
  21 scripted checks with own orders, deleted after; dialogs seen in Chrome at desktop. Not committed yet.
- **Open:** the website's food checkout still offers only WooCommerce's gateways (at TATA one, "cash on delivery" with a
  notice). Wave / Orange Money as choices there would change the restaurant's checkout: ask the user.
- **Next:** module close: the user's acceptance (Phases 1 and 2).
