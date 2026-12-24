# Architecture

This document explains how the product is put together. The framework mechanics (DI container,
ORM, REST router, i18n, Tailwind scoping) are in the root `CLAUDE.md`, and the booking engine has
its own document, `booking-engine.md`.

---

## 1. System view

```
                ┌──────────────────────────── WordPress ────────────────────────────┐
 Staff browser  │  wp-admin page  ──┐                                               │
 (desk, phone)  │  /hotel-dashboard ┴─► admin bundle (React SPA, HashRouter)         │
                │                          │  REST  radius-hotel-booking/v1          │
 Guest browser  │  booking page ─────► site bundle (BookingFlow mode="guest")        │
                │                          │                                         │
                │                ┌─────────▼──────────┐                              │
                │                │ Middleware          │ Auth · Access (M13) ·       │
                │                │                     │ RateLimit · Nonce+Referer   │
                │                ├─────────────────────┤                              │
                │                │ Controllers (thin)  │                              │
                │                ├─────────────────────┤                              │
                │                │ Services (rules)    │──► rtbp_activity() ─► Pro log │
                │                │  Availability       │──► EventDispatcher / hooks   │
                │                │  Pricing · Booking  │──► Emails · PDFs             │
                │                │  Payment · …        │                              │
                │                ├─────────────────────┤                              │
                │                │ Repositories (SQL)  │                              │
                │                └─────────┬───────────┘                              │
                │                          ▼                                          │
                │            MySQL/InnoDB  radius_hotel_booking_* tables              │
                │            uploads/radius-hotel-booking/ (protected files)          │
                │            WP-Cron: holds · deadlines · exports · log archive       │
                └────────────────────────────────────────────────────────────────────┘
```

WooCommerce may be installed for the restaurant. This plugin never touches it (ADR-001).

## 2. Code layout

The target layout. Domains get their own sub-namespace once they have more than two classes.

```
includes/
  Abstracts/            BaseController, BaseModel, BaseRepository, BaseResource, BaseEmail, Migration
  Core/                 framework: Api, Container, Database, ORM, Events, Validation, Support
  Access/               AccessRegistry, Access, AccessMiddleware, PasscodeService            (M13)
  Activity/             rtbp_activity() emitter, ActionCatalog, ChangeDiff                  (M14, free)
  Settings/             SettingsSchema, sections                                            (M17)
  Support/              Money, Dates, Phone, Sequence, Transaction, ProtectedFiles          (M00)
  Exceptions/           DomainException + codes                                            (M00)
  Models/               one class per table
  Repositories/         one per aggregate root + query-specific repos (AvailabilityRepository)
  Services/
    Inventory/          RoomTypeService, RoomService, FloorService                          (M06)
    Pricing/            RatePlanService, PriceResolver, rules/                               (M07)
    Availability/       StayWindow, AvailabilityService, HoldService, BlockService, Ical/    (M08)
    Guests/             GuestService, NoteService                                            (M09)
    Booking/            BookingService, StatusMachine, BookingQuery                          (M02, M03)
    Payment/            PaymentService, InvoiceService, DeadlineService                      (M05)
    Reports/            ReportService                                                        (M10)
    Export/             ExportService, writers/                                              (M11)
    Staff/              EmployeeService                                                      (M12)
    Payroll/            StatutoryTable, PayrollCalculator, RunService, TimeOffService        (M15)
    Import/             LegacyImporter, readers/                                             (M18)
  Controllers/          one per resource; Public/ for unauthenticated endpoints
  Resources/            API shapes
  Emails/               BaseEmail subclasses (Guest/, Staff/)
  Documents/            PdfRenderer + document models (invoice, receipt, payslip)
  Setup/                Installer, Scheduler, PermissionsInstaller, PageInstaller
  Routes/routes.php
src/
  admin/                staff SPA entry, routes.js (grouped, access-keyed)
  site/                 public entry
  components/ui/        shadcn primitives
  components/           shared composites (design-system §5)
  modules/<Module>/     screens + api.js + queries.js
  lib/                  format.js, status.js, access.js, query-client.js
templates/
  emails/  documents/  booking/
```

## 3. Request lifecycle (a staff action)

1. React calls `post( 'bookings/841/approve' )` through `src/api/client.js`, which sends the nonce
   and any passcode token.
2. `AuthMiddleware` checks that the user is logged in. `AccessMiddleware` resolves the level of
   `bookings.approve` (M13): *locked* returns 403, *passcode* without a valid token returns 403
   `passcode_required` (the client opens `PasscodeDialog`, then retries), *open* continues.
3. The controller validates the input and calls `BookingService::approve( 841, $reason )`.
4. The service loads the booking, asks `StatusMachine` whether the transition is legal, and
   writes inside a `Transaction`. It emits `rtbp_activity( 'bookings.approve', … before/after )` (Pro stores it)
   and fires `rtbp_booking_status_changed` and `rtbp_booking_changed`.
5. Listeners send e-mails, invalidate the counter and report caches, and recompute the invoice
   if needed.
6. The controller returns `ApiResponse::success( BookingResource )`.
7. React Query invalidates `['bookings']`, `['dashboard','counters']` and `['booking', 841]`.

## 4. Data model

All tables are prefixed with `{wp_prefix}radius_hotel_booking_` and use InnoDB. Every table has
`created_at` and `updated_at` unless noted. Money is `DECIMAL(12,2)`. Time columns that drive
availability or reports have a `_gmt` twin. Status-like values are `VARCHAR`, not MySQL `ENUM`.

```
floors ◄──┐
          │ N:1
room_types ◄── rooms (room_type_id ★ exclusive, floor_id, number UNIQUE, state)
    │
    │ 1:N                                 rate_plans (library: fixed | flexible, times, hours)
    └── room_type_rates (room_type_id × rate_plan_id: price, sale_price, min_units, enabled, sort)
                         │
rate_calendar (room_type_id, rate_plan_id|NULL, date: price_override, closed)
pricing_templates ◄── pricing_rules (kind: seasonal | occupancy | early_bird | last_minute, scope)
blocks (scope: property | floor | room_type | room, start_at, end_at, source, reason)
ical_feeds (room_id | room_type_id, direction, url, token, last_sync)

guests ◄── bookings ──► booking_rooms (one per physical room × window; frozen price)
              │                 ▲
              │                 └── holds (room_id, window, token, expires_at) — pre-booking
              ├──► payments (ledger)      invoices ──► invoice_versions
              └──► notes (polymorphic: booking | guest | employee)

activity_log · log_archives · access_roles · sequences · exports · import_map
employees ──► employee_contracts · employee_pay_items · employee_documents
pay_schedules · work_shifts · payroll_runs ──► payroll_lines · statutory_* · time_off_*
```

### 4.1 Inventory (M06)

| Table | Columns |
|---|---|
| `floors` | `id`, `name`, `sort_order` |
| `room_types` | `id`, `name`, `slug`, `description`, `short_description`, `gallery` (JSON attachment ids), `featured_image_id`, `amenities` (JSON names, kept in step with `amenities` below), `highlights` (JSON names, ≤ 6, a subset of `amenities` in the chosen order: the booking card's amenities; DB 1.0.18), `bed_info`, `size_m2`, `max_adults`, `max_children`, `buffer_minutes` (NULL → setting), `is_active`, `sort_order`, soft delete |
| `amenities` | `id`, `name` (unique ignoring case, ≤ 60), `sort_order`, timestamps. The shared library room types tick from; a rename / merge / delete rewrites every room type's list, a name saved on a room type that the library lacks is added to it (DB 1.0.14; seeded once from existing room types, option `rtbp_amenities_seeded`) |
| `rooms` | `id`, `room_type_id` ★, `floor_id`, `number` **UNIQUE**, `number_sort` (natural-sort key), `state` (available / maintenance / out_of_service), `state_note`, `sort_order`, soft delete. Index `(room_type_id, state)`, `(floor_id)` |

### 4.2 Pricing (M07)

| Table | Columns |
|---|---|
| `rate_plans` | `id`, `name`, `code`, `type` (fixed / flexible), `start_time`, `end_time` (fixed), `duration_minutes` (derived for fixed, set for flexible), `checkin_from`, `checkin_until` (flexible), `multi_unit` (bool: may span several days/nights), `features` (JSON tag list), `policy` (text), `is_active`, `sort_order`, soft delete |
| `room_type_rates` | `id`, `room_type_id`, `rate_plan_id`, `price`, `sale_price` (NULL = none), `min_units`, `max_units`, `enabled`, `sort_order`. UNIQUE `(room_type_id, rate_plan_id)` |
| `pricing_templates` | `id`, `name`, `mode` (increase / decrease / set), `amount_type` (percent / fixed), `amount` |
| `pricing_rules` | `id`, `kind` (seasonal / occupancy / early_bird / last_minute), `template_id` (seasonal) or `mode` + `amount_type` + `amount`, `room_type_ids` (JSON, empty = all), `rate_plan_ids` (JSON, empty = all), `date_from`, `date_to`, `threshold` (occupancy % or days ahead), `priority`, `is_active` |

### 4.3 Availability (M08)

| Table | Columns |
|---|---|
| `rate_calendar` | `id`, `room_type_id`, `rate_plan_id` (**0** = the whole room type; not NULL, since a UNIQUE key allows many NULLs), `date`, `price_override` (NULL), `is_closed`. UNIQUE `(room_type_id, rate_plan_id, date)` |
| `blocks` | `id`, `scope` (property / floor / room_type / room), `scope_id`, `start_at`, `end_at`, `start_at_gmt`, `end_at_gmt`, `source` (manual / ical), `feed_id`, `external_uid`, `reason`, `created_by`. Index `(scope, scope_id, start_at_gmt, end_at_gmt)` |
| `ical_feeds` | `id`, `room_id`, `direction` (import / export), `name`, `url` (import), `token` (export, random), `interval_minutes`, `last_synced_at`, `last_status` |
| `holds` | `id`, `room_id`, `room_type_id`, `rate_plan_id`, `start_at_gmt`, `end_at_gmt`, `token`, `user_id` / `session_key`, `expires_at_gmt`. Index `(room_id, start_at_gmt, end_at_gmt)`, `(expires_at_gmt)` |

### 4.4 Bookings (M02, M03, M05)

| Table | Columns |
|---|---|
| `bookings` | `id`, `reference` UNIQUE (`RT-2026-000841`), `guest_id`, `source` (desk / web / import / ical), `status` (summary of the lines, §5 of the booking-engine doc), `payment_status`, `on_hold`, `subtotal`, `discount_total`, `tax_total`, `total`, `paid_total`, `balance_due`, `currency` (XOF), `payment_due_at`(+gmt), `adults`, `children`, `special_requests`, `public_token` (confirmation page), `created_by` (user or NULL for web), `approved_by`, `approved_at`, `cancelled_reason`, timestamps + `created_at_gmt`, soft delete. Indexes `(status)`, `(payment_status, payment_due_at_gmt)`, `(created_at_gmt)`, `(guest_id)` |
| `booking_rooms` | `id`, `booking_id`, `room_id`, `room_type_id` (snapshot), `rate_plan_id` (snapshot), `rate_plan_name` (snapshot), `room_number` (snapshot), `floor_name` (snapshot), `start_at`, `end_at`, `start_at_gmt`, `end_at_gmt`, `occupied_until_gmt` (= `end_at_gmt` until an early check-out), `units`, `adults`, `children`, `status` (pending / confirmed / checked_in / checked_out / cancelled / declined / no_show), `unit_price`, `total`, `price_breakdown` (JSON: each pricing step), `checked_in_at`, `checked_out_at`, `checked_in_by`, `checked_out_by`. Indexes **`(room_id, start_at_gmt, occupied_until_gmt)`**, `(start_at_gmt)`, `(end_at_gmt)`, `(status)`, `(booking_id)` |
| `payments`, `invoices`, `invoice_versions` | see M05 |

### 4.5 Platform and people

`sequences`, `files` (M00: the protected-file index; `token` UNIQUE, `kind`, `path`, `original_name`, `mime`, `size`, `sha256`, `created_by`) · `pro_access_roles` (M13, **Pro**: `id`, `slug` UNIQUE, `name`, `description`, `levels` JSON, `profile_fields` JSON, `is_template`) · `pro_activity_log`, `pro_log_archives` (M14, **Pro**; hash-chained, append-only) · `guests` (M09: as the M09 doc, plus `phone_tail` — the last 8 digits, matching old and new Ivorian numbers — and `email_key`, the lower-cased real e-mail or NULL for a placeholder, carrying the UNIQUE key), `notes` (M09: `notable_type`, `notable_id`, `type` general/caution/warning, `body`, `author_id`, `author_name`, `edited_by`)
(M09) · `exports` (M11) · `employees`, `employee_contracts`, `employee_pay_items`,
`employee_documents` (M12) · the payroll tables (M15) · `tata_import_map` (M18, **client add-on**: `id`, `entity`, `legacy_id`, `new_id`, `checksum`, timestamps; UNIQUE `entity` + `legacy_id`). The column lists are
in each module doc.

## 5. Cross-cutting services

| Service | Module | Used by |
|---|---|---|
| `Money`, `Dates`, `Phone`, `Sequence`, `Transaction` | M00 | everyone |
| `BaseRepository::lockRow()` (row `FOR UPDATE`, 503 "busy" on a lock failure), `Support\Db::quietly()` / `duplicateKey()` (writes a UNIQUE index may refuse) | M06 | every write that locks a parent row or races on a unique column (M02 booking writes) |
| `SettingsSchema` / `rtbp_setting()` | M17 | everyone |
| `Access` / `AccessMiddleware` | M13 | every controller |
| `rtbp_activity()` (free emitter; Pro stores) | M14 | every service that changes state |
| `NoteService` / `NotesPanel` | M09 | M03, M12 |
| `PdfRenderer` | M05 | M05, M15 |
| `ExportWriter` | M10/M11 | M10, M11, M14, M15 |
| `AvailabilityService` / `PriceResolver` | M08 / M07 | M02, M03, M04, M10 |
| `Support\ContentText` (hotel-typed text in the reader's language: own text domain `radius-hotel-booking-content`, a template built from the data in `uploads/radius-hotel-booking/languages/` (translations still saved in `wp-content/languages/plugins/` by Loco), listed by Loco through `loco_bundle_configured`; applied where guests see the text, never in edit forms; translations saved on System → Translations (`content-translations`, key `room_types.translate`, option `rtbp_content_translations`) come before Loco's; each text is typed in the site language unless marked otherwise, option `rtbp_content_sources`, filter `rtbp_content_source_language`; add-ons add their own text with `rtbp_content_strings` and its screen group with the JS filter `rtbp.content.kinds`) | M04 / M06 | `AvailabilityResource::public()`, `RoomTypePage` (room page, `[rtbp_rooms]`) |

## 6. Hooks (public contract)

| Hook | Fired by | Payload |
|---|---|---|
| `rtbp_booking_created` | BookingService | booking |
| `rtbp_booking_status_changed` | `BookingStatusService`, after the commit | booking, action, changes (line id → `{ room, from, to }`), reason, line id (0 = whole booking) |
| `rtbp_booking_changed` | `BookingLineService` (a room added, edited or removed), after the commit | booking, action (`line_add` / `line_edit` / `line_remove`, and `charge` from `ChargeService`), line id, before, after |
| `rtbp_payment_recorded` | `PaymentService` (a payment, refund or void; *Paid now* too), after the commit | payment row, booking as it is now |
| `rtbp_payment_validated` | `PaymentService::validate()` for a payment or refund staff take now (not imports), before anything is written; throw a `DomainException` to refuse it | `{ type, amount, method, reference, note, received_at }` |
| `rtbp_charge_sources` (filter) | `ChargeService` | charge source => label (Pro `food`) |
| `rtbp_check_out_notices` (filter) | `BookingLineList` | booking id => sentences for the check-out dialog, booking ids |
| `rtbp_document_renderers` (filter) | `DocumentService` | format => `callable( type, data ) → { body, content_type, filename }`; free `html`, Pro `pdf` |
| `rtbp_payment_recorded` | PaymentService | payment, booking |
| `rtbp_settings_updated` | SettingsService | section, before, after |
| `rtbp_room_type_created` / `_updated` / `_deleted` | RoomTypeService (M06) | room type (+ diff on update) |
| `rtbp_room_created` / `rtbp_room_deleted` / `rtbp_room_state_changed` | RoomService (M06) | room (+ old, new state) |
| `rtbp_room_future_bookings` (filter) | RoomService (M06); M02 fills it | count (0), room id. A room with any is not removed; moving it needs confirmation |
| `rtbp_room_future_booking_list` (filter) | RoomService (M06); M02 fills it | `[ { id, reference, start, end, guest } ]`, room id. Listed in the move warning |
| `rtbp_room_in_use` (filter) | RoomService (M06); M02/M03 fill it | false, room id. An occupied room is not moved |
| `rtbp_room_moved` | RoomService (M06) | room, from type id, to type id, upcoming count |
| `rtbp_access_changed` / `rtbp_access_denied` / `rtbp_passcode_failed` / `rtbp_page_viewed` | M13 | … |
| `rtbp_price_steps` (filter) | PriceResolver (M07) | `name => [ position, apply( float $before, array $context ): ?[ after, label, rule_id ] ]`. Core positions: base 10, sale 20, date_override 30, floor_round 90 (base stays first, floor_round last; add-ons are clamped to 11–89). Pro: seasonal 40, occupancy 50, booking_window 60. Context: room_type_id, rate_plan_id, date (the unit's local date), unit, units, arrival, booked_at, rate (row), window (StayWindow) |
| `rtbp_translation_dirs` (filter) | LoadAssets | `( string[] $dirs, string $domain )`: extra folders a domain's .mo and JSON translations are read from (newest file wins). TATA adds `languages/radius-hotel-booking/` with the free plugin's French. |
| `rtbp_price_date_override` (filter) | PriceResolver (M07); filled by `RateCalendar` (M08) | null, room type id, rate plan id, local date → a price replacing base + sale |
| `rtbp_occupied_rooms` (filter) | OccupancyCalculator (M07); filled by the engine (M08: sellable rooms with a line, live hold or block that day) | 0, room type id, local date → rooms occupied that day |
| `rtbp_access_keys`, `rtbp_activity_actions`, `rtbp_settings`, `rtbp_email_classes`, `rtbp_id_document_types` (filters) | registries | add-on extension points |

## 7. Performance budget

| Operation | Budget | How |
|---|---|---|
| Availability search (all room types × rate plans, 30 rooms) | < 300 ms | Four queries in total (booking-engine §5.3), evaluated in memory |
| Dashboard counters | < 100 ms | One conditional-aggregate query, cached for 15 s |
| Booking list page | < 300 ms | Indexed filters, `LIMIT` pagination, batch-loaded guests and rooms |
| Reports for one year | < 500 ms | One aggregate pass, transient cache per filter hash |
| New-booking poll | < 30 ms | An indexed `created_at_gmt > ?` check |

## 8. Security

- Nonce + Referer + AccessMiddleware on every staff endpoint. Public endpoints (availability
  search, create a guest booking, the confirmation page, the iCal export) are listed in the
  `rtbp_public_api_routes` filter, rate-limited, and never return personal data beyond the
  requester's own booking (tokenised).
- The legacy security holes in `legacy-reference.md` are explicitly **not** reproduced. The
  public lookup endpoint is replaced by a staff-only lookup (`guests/lookup`). No auto-login.
- PINs and the fallback PIN are hashed. Identity numbers are masked in lists and logs.
- The iCal export uses a random token per feed, and the import URL is SSRF-checked (no private or
  loopback IPs, http/https only).
- Files live only in protected storage.

## 9. Three plugins and their extension points

The product ships as Free (wordpress.org), Pro, and a Residence TATA add-on (ADR-014). Everything
above describes the **free** plugin. Pro and the add-on are sibling repos built on the same
framework:

```
../radius-hotel-booking-pro/                ../radius-hotel-booking-residencetata/
  radius-hotel-booking-pro.php  (requires free)      …-residencetata.php  (requires free + pro)
  includes/  RadiusTheme\RadiusHotelBookingPro\     includes/  RadiusTheme\RadiusHotelBookingTata\
    Access/  ActivityLog/  Pricing/  Ical/            Payroll/  Import/  Branding/
    Documents/Pdf/  Reports/  Export/  Staff/  SelfService/
  src/  (webpack externals → window.rtbp)             src/
```

- **PHP seams:** the tables in ADR-015 (`rtbp_activity`, `rtbp_access_level`,
  `rtbp_access_passcode_check`, `rtbp_price_steps`, `rtbp_document_renderers`,
  `rtbp_report_definitions`, `rtbp_export_formats`, `rtbp_block_sources`,
  `rtbp_migration_classes`, `rtbp_register_addon_routes`, `SettingsSchema::register()`,
  `rtbp_email_classes`, `rtbp_access_keys`, `rtbp_activity_actions`), and for the website (M04)
  `rtbp_room_type_base`, `rtbp_public_hold_limit`, `rtbp_enqueue_site_assets`, and for guest
  accounts `rtbp_account_guest_profile`, `rtbp_account_find_user`, `rtbp_account_roles`,
  `rtbp_account_phone_meta_key`, `rtbp_account_phone_logins`, `rtbp_guest_account_created`, `rtbp_express_send_code`,
  and for the booking QR code (Pro) `rtbp_document_before_footer`, `rtbp_booking_confirmation_after_status`
  and `rtbp_email_after_content` (now in every guest e-mail template).
  Activity sentences in the reader's language: `ActivityLog\ActivityText` keeps each new event's
  English pattern under `meta._text` (an add-on adds its text domain on `rtbp_activity_text_domains`);
  Pro's `ActivityQuery::shape()` rebuilds it with `ActivityText::render()`.
- **JS seams:** the `window.rtbp` runtime (`ui`, `lib`, `React`, `hooks`) and the filters
  `rtbp.admin.routes`, `rtbp.settings.sections`, `rtbp.booking.panels`, `rtbp.guest.panels`,
  `rtbp.api.error`, `rtbp.dashboard.widgets`, `rtbp.reports.tabs`, `rtbp.topbar.actions`, `rtbp.content.kinds`, `rtbp.user.menu.panels`
  (`{ key, Component }` next to the bell).
- **Adding a seam** is a free-plugin task. It lands in the free repo *before* the Pro task that
  uses it, and it is documented in ADR-015 in the same task.
- **Data ownership:** Pro's tables, options and meta use `rtbp_pro_`, and the add-on's use
  `rtbp_tata_`. Free never reads them. Deactivating Pro leaves free fully working.
