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
   (on `shutdown`), and an error there can never stop an order. No Food Menu file is edited in Phase 1.
2. **One source of truth.** Pro stores only the link (order ↔ booking). Items, amount and status are
   always read live from the order.
3. **The stay decides, not the room and date.** An order belongs to the stay that was checked in to
   that room at the moment it was placed. None, or more than one: it waits under *Not linked*.
4. **Staff have the last word.** An order staff linked or unlinked is never re-linked automatically.
5. **Creating goes through Food Menu's own API** (`POST fmp/v1/orders`), under Food Menu's own
   permission, so stock, inventory log and kitchen behave as for any order. Prices come from the server.
6. **Nothing is shown to website visitors.** Every screen and route is staff only.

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
check-out; guests seeing their food bill online.

**Open client questions (block Phase 2):** (1) pay for food at check-out, on delivery, or both?
(2) food on the same invoice as the room?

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
| `created_at`, `updated_at` | datetime | site time |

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
| GET | `food-orders/menu` | create | products: `search`, `category`, `page`; categories |
| GET | `bookings/{id}/food-orders` | view | the booking's orders, total, rooms in house |
| POST | `bookings/{id}/food-orders` | create | `{ booking_room_id, items: [ { product_id, quantity } ], note, request_id }` |

## Access keys

| Key | Default |
|---|---|
| `food_orders.view` | locked; Receptionist, Night receptionist, Supervisor, Accountant templates open it |
| `food_orders.link` | locked; Receptionist, Night receptionist, Supervisor open it |
| `food_orders.create` | locked; same. Also needs Food Menu's *Create Order* permission |

## Activity log actions

`food_orders.link`, `food_orders.unlink`, `food_orders.create` (subject: the booking).

## Tasks

- [x] T1 [Pro] Table, feature, keys, matching and automatic linking (21.1, 21.2) — done 2026-12-24
- [x] T2 [Pro] Booking tab and Food orders page (21.3, 21.4) — done 2026-12-24
- [x] T3 [Pro] Add food order on the booking page (21.5) — done 2026-12-24
- [x] T4 [Free + Pro + Client] Docs, catalogue entry, TATA default, French (21.6) — done 2026-12-24
- [ ] T5 [Free] Booking charges seam (21.7)
- [ ] T6 [Pro] Paid now / Charge to room (21.8)
- [ ] T7 [Pro] Check-out balance and settlement (21.9)
- [ ] T8 [Free + Pro] Invoice, register, reports (21.10)
- [ ] T9 [Food Menu Pro + Pro] Live room list (21.11)
- [ ] T10 [Pro] Variations and add-ons (21.12)

## Acceptance (Phase 1)

1. Order food in Food Menu for a room with a checked-in guest: the order appears on that booking.
2. Order for an empty room: it is under *Not linked*; link it to a stay in one click.
3. Unlink an order, change its status in Food Menu: it stays unlinked.
4. On a checked-in booking, *Add food order*: it reaches the kitchen monitor and the booking.
5. Two guests in one room on one day: each booking shows only its own orders.
6. Switch the feature off: food ordering works, the tab, page and menu item are gone.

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
- **Next:** T5, once the client answers the two questions above.
