# wordpress.org submission: to-do list

Started 2026-11-30. Rules: ADR-016 (`decisions.md`) and the Plugin Directory
guidelines. Last full Plugin Check: 2026-10-04 (M18 T1d, 0 errors); a lot has
changed since, so every check below is re-run.

Legend: **[Blocker]** = the review is likely to reject it; **[Decide]** = needs
the owner's choice first.

## 1. Fix what reviewers reject

- [x] **Human-readable source** (2026-11-30): the zip ships `src/`,
  `package.json`, `bun.lock`, the build configs and
  `bin/postcss-theme-proof-colors.js`; `readme.txt` has a "Source code and
  build" section. Proven: the unzipped plugin rebuilds (`bun install && bun
  run build`) to the same files as shipped. The GitHub repo can stay private.
- [x] **`README.md` left out of the zip** (2026-11-30): it named the client,
  Pro and the add-on folders. `LICENSE.txt` ships instead.
- [x] **PRO badges** (2026-11-30, ADR-016 amended): kept, one build for review
  and after (never hide for review and restore later). New Settings → Display
  → "Show Pro features" (default on) hides every lock and badge; readme says so.
  If the reviewer still objects, change it in their thread and keep it.
- [x] **CNPS field** (checked 2026-11-30): not an issue. Everything Free shows
  is generic ("Social security number", "Social security no. %s"); the TATA
  add-on relabels it "CNPS" (`CnpsLabels`). Only the internal keys
  (`cnpsNumber`, `cnps_number`) carry the name; renaming them would need a
  data migration on every site and Pro template changes for no visible gain,
  so they stay. XOF appears only as an example in code comments.
- [ ] **Changelog for a first release.** The `1.0.0.1 ( UNRELEASE )` block is
  internal history (removed Docker env, PHPUnit…). For the first submission:
  one `= 1.0.0 =` block, "Initial release." **[Decide]** the version (1.0.0)
  and keep the internal log in git only.
- [ ] **Contributors** in `readme.txt` must be the wordpress.org username(s)
  that submit and own the plugin (`radiustheme` now). **[Decide]**.
- [ ] Check the slug `radius-hotel-booking` is free on wordpress.org
  (`https://wordpress.org/plugins/radius-hotel-booking/` must 404).

## 2. Privacy and data (expected by reviewers for guest data)

- [x] Personal data **exporter** and **eraser** for guests (2026-11-30,
  `Privacy\GuestPrivacy`): found by the guest's e-mail or linked account;
  export = profile + bookings (rooms, totals, special requests, invoice
  numbers); erase = anonymise (name, phone, e-mail, ID, ban reason, account
  link, guest notes, special requests), bookings / payments / invoices kept,
  a guest with a pending, confirmed or checked-in booking skipped. Logged
  `guests.erase`; hooks `rtbp_privacy_guest_export`, `rtbp_guest_erased` for
  add-ons. TATA unaffected (nothing runs unless an admin starts a request).
  **Follow-up (Pro):** Pro's activity log keeps guest names in past entries
  (hash-chained, so not edited); decide whether Pro hooks `rtbp_guest_erased`.
- [x] Suggested privacy-policy text (`wp_add_privacy_policy_content`):
  checked in Settings → Privacy → Policy Guide; readme FAQ added.
- [ ] Confirm the protected-files note (ID scans, receipts) is in the FAQ:
  nginx needs a deny rule or `RTBP_PROTECTED_DIR` outside the web root.

## 3. Code checks

- [ ] `composer phpcs` clean on `includes/`, `templates/`, `views/`.
- [ ] **Plugin Check** on the packaged zip (unzip into a temporary inactive
  folder, `wp plugin check … --slug=radius-hotel-booking`): 0 errors, every
  warning reviewed and documented.
- [ ] No external calls: no CDN, remote fonts or tracking in `build/` and PHP
  (quick grep 2026-11-30: only library comments, OK).
- [ ] Every REST route: capability check + nonce, public routes rate-limited
  (express booking phone lookup, public availability, holds, sign-in).
- [ ] Run `/security-review` (uploads, public endpoints, express booking).
- [ ] Prefixes: no unprefixed global functions, classes, options, hooks.
- [ ] Uninstall removes data only with `RTBP_REMOVE_ALL_DATA` (re-test).
- [ ] `bun run check:woocommerce` and the bundle-size check pass.

## 4. Works on a clean site

- [ ] Fresh WordPress (latest) + default theme, no other plugins: activate,
  setup checklist, create room type / rooms / rate plan, book from the desk
  and online, check-in/out, invoice, e-mails. No PHP notices with `WP_DEBUG`.
- [ ] Same with PHP 8.0 (minimum) and the newest PHP.
- [ ] Multisite: network activate, new subsite.
- [ ] Activate / deactivate / delete with no errors; Pro absent everywhere.
- [ ] Mobile booking page check (stepper, sticky bar).

## 5. readme.txt and listing

- [ ] Headers: `Tested up to` = current WordPress, `Requires at least`,
  `Requires PHP`, `Stable tag` = the release version.
- [ ] Short description ≤ 150 characters; at most 5 tags; no keyword stuffing.
- [ ] Description, FAQ, the "Source code and build" section, Pro mentioned
  once at most, plainly.
- [ ] Screenshots: capture 6 images matching the readme captions
  (`screenshot-1.png` …).
- [ ] Plugin icon (`icon-128x128.png`, `icon-256x256.png`) and banner
  (`banner-772x250.png`, `banner-1544x500.png`); they go to SVN `assets/`,
  not the zip.
- [ ] Translation: the zip ships only the `.pot`; French goes to
  translate.wordpress.org after approval.

## 6. Submit and after

- [ ] Final `bun run package`, test the zip once more on the clean site.
- [ ] Submit at wordpress.org/plugins/developers/add/ (zip upload).
- [ ] Answer the reviewer's e-mail; fix and re-upload in the same thread.
- [ ] After approval: SVN checkout, `trunk/` = zip contents, `assets/` =
  icon/banner/screenshots, tag `1.0.0`.
- [ ] Turn the UNRELEASE block into the dated 1.0.0 release; bump
  `Stable tag`, `Version:` and the constant together.
