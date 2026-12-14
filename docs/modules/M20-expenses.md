# M20 — Expenses

| | |
|---|---|
| **Client module** | — (new scope, 2026-12-14; not one of the 18 signed modules) |
| **Features** | 20.1 – 20.10 |
| **Depends on** | M13 (access keys), M14 (activity log), M05 (payment methods, protected files), M10 (income for the profit view) |
| **Tier** | **Pro**, switchable feature `expenses` (default off; the TATA add-on turns it on). Nothing country-specific |
| **Engine** | no |
| **Critical review** | yes (money: totals, approvals, access to other people's expenses and receipts) |
| **Status** | see `docs/project/roadmap.md` |

## Goal

The hotel records every expense it pays (electricity, laundry, repairs, supplies, fuel…) with
a photo of the receipt, taken with the phone or the computer's camera or chosen from a file.
Staff record what they spend; an accountant or manager approves it, marks bills paid, and reads
a report: what was spent per category against a monthly budget, per month, per payment method,
per supplier and per staff member, and what the hotel kept after expenses (money collected −
approved expenses).

## Principles

1. **Server computes every total.** The client sends one amount and one tax amount per expense;
   reports, totals and budgets are summed in SQL. Money is rounded with the free `Money` helper.
2. **Nobody sees more than their role allows.** Without `expenses.view_all` (or `approve` / `manage`, which need to see what they act on), a person lists,
   opens, exports and sums only the expenses they recorded, and opens only those receipts.
3. **Separation of duties.** An approver cannot approve or reject their own expense unless
   *Allow self-approval* is on (site administrators always may).
4. **Approved means fixed.** Once approved, only `expenses.manage` may edit or delete it, and
   only while its date is after *Books closed until*. Every write is logged with before/after.
5. **Receipts are private.** Protected files (kind `expense_receipt`), opened only through
   `GET files/{token}` by someone who may see the expense; each opening is logged.

## Scope

| Feature | Summary | Task |
|---|---|---|
| 20.1 | Tables `pro_expenses`, `pro_expense_categories`, `pro_expense_receipts`; default categories seeded | T1 |
| 20.2 | Record / edit / delete an expense: date, category, amount (tax included), tax part, supplier, bill number, payment method, paid or unpaid with due date, notes, up to 5 receipts | T1, T2 |
| 20.3 | Receipt capture: take a photo (phone camera, or the webcam on a computer), or choose JPG/PNG/WebP/PDF; photos shrunk in the browser; private storage | T1, T2 |
| 20.4 | Approval: pending → approved / rejected (reason required), auto-approve below an amount, approval off, no self-approval, bulk approve/reject/pay/delete | T1, T2 |
| 20.5 | Bills: unpaid expenses with a due date, overdue flag, *Mark paid* | T1, T2 |
| 20.6 | List: search, filters (period, category, status, paid, method, staff), sort, totals of the filtered list, stat cards | T2 |
| 20.7 | Report: totals, by category vs monthly budget, by month, by method, top suppliers, by staff, money collected − expenses; print and CSV | T1, T3 |
| 20.8 | Categories: add, rename, icon, colour, monthly budget, deactivate, delete when unused | T1, T3 |
| 20.9 | Settings → Expenses: approval required, auto-approve below, self-approval, receipt required from an amount, books closed until | T1, T3 |
| 20.10 | Access keys, role templates, activity log, Pro feature switch, free upsell entry, TATA default on, user docs | T1, T4 |

**Deferred:** recurring expenses (a monthly rent or salary advance repeated automatically);
paying an expense out of an open cash register (would lower the register's expected cash —
needs a change to the register maths and its own review); OCR of the receipt; supplier records;
multi-currency.

## Data

`{prefix}pro_expense_categories`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | |
| `name` | varchar(100) | unique among non-deleted |
| `icon` | varchar(50) | Lucide kebab name, default `receipt` |
| `color` | varchar(20) | `#rrggbb` or '' |
| `budget` | decimal(14,2) null | monthly budget; null = none |
| `is_active` | tinyint | inactive: kept on old expenses, not offered for new ones |
| `sort_order` | int | |
| `created_at`, `updated_at` | datetime | site time |

`{prefix}pro_expenses`

| Column | Type | Notes |
|---|---|---|
| `id` | bigint PK | |
| `reference` | varchar(20) unique | `EXP-000001`, free `Sequence::next( 'expense' )` inside the insert transaction |
| `expense_date` | date | the day the money was spent (site day) |
| `category_id` | bigint null, index | |
| `amount` | decimal(14,2) | total paid, **tax included**, > 0 |
| `tax_amount` | decimal(14,2) | the tax part, 0 ≤ tax ≤ amount |
| `payee` | varchar(190) | supplier / who was paid |
| `reference_no` | varchar(100) | the supplier's bill or receipt number |
| `payment_method` | varchar(40) | a free payment method key, or `other` |
| `payment_status` | varchar(10) | `paid` / `unpaid` |
| `due_date` | date null | unpaid bills |
| `paid_at` | date null | |
| `description` | text | |
| `status` | varchar(10) | `pending` / `approved` / `rejected` |
| `status_note` | text | rejection reason, or approval note |
| `created_by` | bigint | recorder |
| `approved_by` | bigint null | who approved or rejected |
| `approved_at` | datetime null | |
| `deleted_at` | datetime null | soft delete |
| `created_at`, `updated_at` | datetime | site time |

Indexes: `(status, expense_date)`, `(created_by, expense_date)`, `(category_id, expense_date)`,
`(payment_status, due_date)`.

`{prefix}pro_expense_receipts` — like `pro_payment_receipts`: `id`, `expense_id` null (uploaded
before the expense is saved), `file_token` unique, `name`, `mime`, `size`, `uploaded_by`,
`created_at_gmt`. An upload no expense took within a day is deleted.

## API

All under `radius-hotel-booking/v1`, behind `GuardsRequests` (signed in, dashboard cap, nonce,
referer, access key). Envelope as everywhere: `{ success, data, message, errors, meta }`.

| Method | Route | Access key | Purpose |
|---|---|---|---|
| GET | `expenses/meta` | record or view_all | categories (active + inactive), methods, settings, `can`, upload limits |
| GET | `expenses` | record or view_all | page of expenses (own only without view_all) + totals of the filtered list |
| GET | `expenses/summary` | record or view_all | stat cards |
| GET | `expenses/{id}` | record or view_all | one expense |
| POST | `expenses` | record | create |
| PUT | `expenses/{id}` | record | edit (rules below) |
| DELETE | `expenses/{id}` | record | soft delete (rules below) |
| POST | `expenses/{id}/approve` | approve | `{ note? }` |
| POST | `expenses/{id}/reject` | approve | `{ reason }` required |
| POST | `expenses/{id}/pay` | approve | `{ paid_at?, payment_method? }` |
| POST | `expenses/bulk` | record (+ the action's key, per row) | `{ action: approve\|reject\|pay\|delete, ids[], reason? }` → `{ done, skipped: [ { id, reference, message } ] }` |
| GET | `expenses/report` | view_all or manage | report for `from`, `to` (≤ 366 days) |
| GET | `expenses/export` | record or view_all | CSV of the filtered list (own only without view_all), ≤ 5000 rows → `{ filename, content }` |
| POST | `expense-receipts` | record | multipart `file` → `{ receipt: { token, name, mime, size, url } }` |
| DELETE | `expense-receipts/{token}` | record | drop your own unused upload |
| GET | `expense-categories` | record or view_all | list with `expenses` (use count) |
| POST | `expense-categories` | manage | create |
| PUT | `expense-categories/{id}` | manage | edit |
| DELETE | `expense-categories/{id}` | manage | delete; 409 `category_used` when expenses use it |

### List filters (`GET expenses`, `GET expenses/export`)

`page`, `per_page` (≤ 100), `q` (reference, supplier, bill no., notes), `status`
(`pending|approved|rejected`), `payment_status` (`paid|unpaid|overdue`), `category_id`,
`method`, `user_id` (view_all only), `from`, `to` (`Y-m-d`, on `expense_date`), `sort`
(`expense_date|amount|created_at|reference`), `dir` (`asc|desc`). Answer:
`{ items: Expense[], total, totals: { amount, tax, count } }`, meta `{ total, page, per_page }`.

### Expense shape

```
{
  id, reference, expense_date, amount, tax_amount, net_amount,
  category: { id, name, icon, color } | null,
  payee, reference_no, payment_method, payment_method_label,
  payment_status, due_date, paid_at, overdue,
  description, status, status_note,
  created_by: { id, name }, approved_by: { id, name } | null, approved_at,
  created_at, updated_at,
  receipts: [ { token, name, mime, size, url } ],   // url = inline protected file
  can: { edit, delete, approve, reject, pay }
}
```

### Write body (`POST` / `PUT expenses`)

`{ expense_date, category_id, amount, tax_amount, payee, reference_no, payment_method,
payment_status, due_date, description, receipts: [ token… ] }`. On `PUT`, `receipts` is the full
list to keep (existing tokens of this expense plus new unused uploads of the current user);
any other receipt of the expense is removed. Field errors come back under their field name
(`receipts` for the receipt rule).

### Rules

- **Create:** status `approved` when approval is off, or the amount is below *Auto-approve
  below* (> 0), or the recorder holds `expenses.approve` and may self-approve; otherwise `pending`.
- **Edit:** the recorder edits their own `pending` or `rejected` expense (a rejected one goes back
  to `pending`); `expenses.manage` edits any. An approved expense stays approved when edited by
  `expenses.manage`, and the change is logged.
- **Delete:** the recorder deletes their own `pending`/`rejected`; `expenses.manage` any.
- **Books closed:** nothing dated on or before *Books closed until* can be created, edited,
  approved, rejected, paid or deleted (422 `expense_date` / 409 `books_closed`).
- **Receipt required:** when *Require a receipt from* > 0 and amount ≥ it, at least one receipt.
- Status changes run in a transaction with the row locked (`FOR UPDATE`), so two approvers or a
  double click cannot both act.

### Summary (`GET expenses/summary`)

`{ month: { amount, count }, last_month: { amount, count }, pending: { amount, count },
unpaid: { amount, count, overdue } }` — approved expenses for month figures; own scope
without view_all.

### Report (`GET expenses/report?from&to`)

Only **approved** expenses count, except `pending` which is shown on its own.

```
{
  range: { from, to, months },
  totals: { amount, tax, net, count, average, pending_amount, pending_count,
            unpaid_amount, income, profit },
  by_category: [ { id, name, icon, color, amount, count, share, budget, budget_used } ],
  by_month:    [ { month: 'YYYY-MM', amount, count } ],
  by_method:   [ { key, label, amount, count } ],
  top_payees:  [ { payee, amount, count } ],        // top 10
  by_staff:    [ { user_id, name, amount, count } ]
}
```

`income` = money collected in the period (free payments ledger, signed, by `received_at_gmt`,
same as the sales report's *Collected* by booking date). `profit = income − amount`.
`budget` = monthly budget × the number of calendar months the period touches; `budget_used` is
a percentage or null.

## Screens

Route `/expenses` (Front desk group, after Cash register / Payments), accessKey
`[ expenses.record, expenses.view_all ]`, tabs by `?tab=`:

- **Expenses** (default): stat cards (this month, vs last month, pending approval, unpaid bills
  with overdue); DataTable with search, filters, sort, totals row, selection + bulk actions; row
  actions View, Edit, Approve, Reject, Mark paid, Delete; *Record expense* in the top bar.
- **Record / edit dialog**: date, category, amount, tax part, supplier, bill no., payment method,
  Paid / Not paid yet (+ due date), notes, receipts (Take a photo / Choose a file, thumbnails,
  remove). Phone width: full-screen.
- **Expense sheet**: every field, receipts (open: logged), status history, actions, the
  activity-log history (`RecordHistory type="expense"`).
- **Reports** (view_all): period picker, KPI cards, by-month chart, by category with budget bars,
  by method, top suppliers, by staff, Print, CSV.
- **Categories** (manage): list, add/edit (name, icon, colour, monthly budget, active), delete.
- **Settings → Expenses** (section `pro_expenses`, saved with `expenses.manage`).

## Settings (section `pro_expenses`)

| Key | Default | Meaning |
|---|---|---|
| `approvalRequired` | true | expenses wait for approval |
| `autoApproveBelow` | 0 | approved at once when amount is below this (0 = off) |
| `allowSelfApproval` | false | an approver may approve their own expense |
| `receiptRequiredFrom` | 0 | a receipt is required from this amount (0 = never required) |
| `lockedUntil` | '' | books closed until this day (`Y-m-d`), '' = open |

## Access keys

| Key | Default | Templates opening it |
|---|---|---|
| `expenses.record` | locked | Receptionist, Night receptionist, Supervisor, Accountant, Manager (`*`) |
| `expenses.view_all` | locked | Supervisor, Accountant, Manager |
| `expenses.approve` | locked | Accountant, Manager |
| `expenses.manage` | locked | Accountant, Manager |

Roles seeded before this feature get the template keys once (only keys they do not set).

## Activity log actions

`expenses.create`, `expenses.update`, `expenses.delete`, `expenses.approve`, `expenses.reject`,
`expenses.pay`, `expenses.receipt_view`, `expenses.export`, `expenses.category_save`,
`expenses.category_delete`. Target type `expense` (label = reference), `expense_category`.

## Tasks

- [x] T1 [Pro] Backend: tables, seeding, repository, service, controllers, receipts, settings, access keys, role grants, activity actions, feature switch
- [x] T2 [Pro] Expenses list, record/edit dialog with receipt capture, expense sheet, bulk actions
- [x] T3 [Pro] Reports tab, Categories tab, Settings → Expenses
- [x] T4 [Free/Client] Free upsell entry (proCatalog), TATA default on, user docs, changelogs

## Acceptance

1. Pro features → switch on *Expenses*. Front desk → Expenses appears for an admin.
2. As a receptionist (Receptionist role): Record expense on a phone, take a photo, save → pending,
   reference EXP-…; the list shows only their own expenses; no Reports tab.
3. As an accountant: sees all, approves it; cannot approve their own (self-approval off).
4. Unpaid bill with a past due date → *Overdue*; Mark paid clears it.
5. Report for the month: category totals match the list filtered to approved; income matches the
   sales report's *Collected* (booking date mode); profit = income − expenses.
6. Books closed until yesterday → editing an expense dated yesterday is refused.
7. Open a receipt → activity log shows *Opened an expense receipt*. The receipt URL fails for a
   receptionist who did not record that expense.

## Progress notes

- 2026-12-14 verification on live-residencetata-test.local: scripted scenario (receptionist,
  second receptionist, accountant; in-memory settings, activity captured not stored, own data
  cleaned up) — 51/52 checks passed; the one miss was the test expecting 2 decimals on a CFA site
  (`Money::round` rounds tax to whole francs, correct). Report income = sales *Collected* on real
  data (520 000 over May–Nov). REST: 14 routes, hostile sort/search params ignored, 401 signed
  out, 422 field errors. Browser: list, dialog, reports, categories render, no console errors.
- An admin with a personal PIN gets the usual `passcode_required` prompt on the any-of routes
  (`ExpenseAccess::requireAny` mirrors AccessMiddleware).
- Critical review (2026-12-14), all fixed and re-tested (61/61): an approved expense whose
  amount, tax, category, date or supplier changes goes back to pending unless the editor may
  approve it (then they become the approver) or the auto rule covers it; approve/reject/pay/bulk
  carry `seen` (the `updated_at` shown) and refuse a changed row with 409 `expense_changed`;
  bulk names only rows the user may see; report income/profit only with `page.reports_sales`;
  Unpaid/Overdue filters skip rejected bills; category delete and expense save lock the
  category row. Kept as is: an approver may mark their own approved expense paid.
- Not yet done: screenshots for documentation/expenses.php;
  French strings for Pro (no Pro .po exists yet, seeded categories are English on a French site).

- 2026-12-14: built in one pass (backend in Pro `includes/Expenses/`, screens in Pro
  `src/admin/expenses/`). The camera and photo-shrinking code was moved out of
  `payments/receiptPhoto.jsx` into `src/admin/camera.jsx` and is shared by both features.
