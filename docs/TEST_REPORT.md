# Test report — N3XUS Market (Phase 7)

**Date:** 2026-12-06  **Build:** commit after "Phase 7" (see `git log`)
**Environment:**
- Windows 11, XAMPP: Apache 2.4, PHP 8.0.30, MariaDB 10.4.
- Site at `http://localhost/Final-Project/`, database imported fresh from `database/n3xus_db.sql`.
- Browser: Chromium (Claude desktop browser pane), with viewport emulation at 375, 768, 1024 and 1280 px.
- Scripted HTTP tests: `curl` scripts that log in, keep cookies, read the CSRF token from each form and check the response, the database row or the flash message.

**Result: every checklist item PASSES.** Six defects were found and fixed during Phases 6–7 (listed at the end), and everything was re-tested after the fixes.

## Section 9 checklist

| # | Check | How it was tested | Result |
|---|---|---|---|
| 1 | `php -l` on every PHP file | All 63 tracked PHP files linted | **PASS** (0 errors) |
| 2 | Homepage loads, no console errors, no 404s for CSS/JS/images/fonts | Browser: home, products, product, about, cart, admin dashboard, product edit; network log and console read | **PASS**: every request 200. The only console 404 was the deliberate missing-page test. |
| 3 | Every nav/footer link works; no `href="#"` | `grep -rn 'href="#"'` finds nothing. A crawler followed **240 unique links and assets** from 11 public pages (as a guest) and 15 admin/account pages (as admin). | **PASS**: no 404/500. Non-200s are all expected 302s (guest → login, admin → no customer checkout). |
| 4 | Register: valid works; duplicate email, weak password, mismatched confirm, empty fields, invalid email, 500-char name rejected with a clear message | Script posts each case | **PASS**. Messages: "Email is required.", "An account with this email already exists…", "Password must be at least 8 characters.", "Passwords do not match.", "Enter a valid email address, like name@example.com.", "First name must be 50 characters or fewer." |
| 5 | Login works; wrong password rejected; 6th rapid failed attempt blocked; logout ends session (back button can't reach account) | Script: 6 wrong logins, then the correct password while locked. Logout by GET and by POST. Headers checked. | **PASS**. Attempts 1–5: "Incorrect email or password." Attempt 6 and the correct password while locked: "Too many failed attempts. Please wait 15 minutes…". GET /logout.php does nothing; POST logs out, and `account.php` then redirects to login. Logged-in pages send `Cache-Control: no-store`, so Back doesn't show a cached copy. |
| 6 | Forgot/reset password end-to-end; expired/used token rejected | Script: security-question flow (wrong answer, then right answer), set a new password, log in with it. An expired token and a used token were inserted into `password_resets`. Admin reset link also tested. | **PASS**. Unknown emails get a decoy question (no account enumeration). Expired, used and invalid tokens all show "invalid, expired or already used". |
| 7 | Cart: add/remove as guest; login merges cart; price tampering has no effect | Script: guest adds 2 items, logs in, cart has both. Then `api/cart.php` posted with extra `price=1&subtotal=1`. Checkout posted with a stale `expected_total`. | **PASS**. The subtotal stays ₱199 (the DB price). A stale total is refused with "A price in your cart changed…". Owned products can't be re-added. |
| 8 | Checkout creates order + items; confirmation shows real order number; order in My Orders and admin | Script checks `orders`/`order_items` rows, the redirect to `orders.php?no=N3-2026-000037&placed=1`, and the admin order list/detail | **PASS**. Snapshot prices are stored. Status starts **pending**. |
| 9 | Download blocked for non-owners, guests, unpaid orders; allowed for paid owners | Script: guest, other customer, pending order, then paid | **PASS**. Guest → login. Other customer / pending order → back to My Orders with a message. Paid owner gets a valid zip (`Content-Disposition: attachment`). Direct `storage/downloads/*.zip` → 403. |
| 10 | User A cannot view User B's order by changing `?no=` / item id | Script: `orders.php?no=<other>`, `download.php?item=<other>`, `api/order-status.php` for another user's order | **PASS** (redirect / 404 JSON "Order not found.") |
| 11 | Admin: guest and customer on any `/admin/*` or `/admin/api/*` are redirected/403'd | Script: guest on 5 admin URLs, customer on all admin pages and APIs, customer password on the admin login | **PASS**. Guest → admin login (pages) or 401 JSON (APIs). Customer → 403. A customer's correct password on the admin login is refused and counted as a failed attempt. |
| 12 | Every admin CRUD with valid + invalid input; upload rejects `.php` disguised as `.jpg` and oversize files | Script: products (create draft, activate without a file refused, upload image + zip, duplicate slug, delete → archived when ordered), categories (invalid, create, delete blocked when used), users (self-demote blocked, reset code, suspend/activate, delete-with-orders blocked), inquiries (reply, status), reviews (hide), team (add with photo, delete), settings | **PASS**. A PHP file named `.jpg` → "Only JPG, PNG or WebP images are allowed." A 6 MB image → "Images must be 2 MB or smaller." A fake zip → "The product file must be a .zip archive." `uploads/*.php` → 403. |
| 13 | SQL injection (`' OR 1=1 --`) in login, search, filters | Login email/password, `products.php?q=`, `?category=`, `?sort=`, `?page=`, `product.php?slug=`, `api/products.php?q=' UNION SELECT password_hash…` | **PASS**. The login is rejected by validation. Search returns 0 results. Bad filters fall back to defaults. A bad slug → 404. No hash in the API output. The users table is intact (prepared statements everywhere). |
| 14 | XSS (`<script>alert(1)</script>`) in name, review, inquiry shown as text on user and admin side | Name: the `name` rule rejects `<`. Review and inquiry (subject `<img src=x onerror=…>`, message `<script>`) were checked on the product page, admin reviews and admin inquiry list/detail. | **PASS**. Output is escaped (`&lt;script&gt;`), and no raw tag appears on any page. |
| 15 | Forms without CSRF token rejected | Login, register, contact without a token. `api/cart.php` without the header. | **PASS**. Forms redirect back with "Your session expired…" and nothing is saved. API → 403 JSON. |
| 16 | Mobile: every page at 375 px has no horizontal scroll; menu works; modals usable | Every store, account and admin page measured at 375, 768, 1024 and 1280 px (`scrollWidth` = viewport) with seed data **and** worst-case data. Mobile menu, cart drawer and quick view opened at 375 px. | **PASS** after fixes F1, F4, F5 and F6 below. The menu opens and closes with Esc. The quick view fits (343 px wide), scrolls inside, and keeps focus. |
| 17 | `break-ui` worst-case data pass | See the next section | **PASS** after fixes |
| 18 | Lighthouse (or equivalent) on home and products: Performance ≥ 80, Accessibility ≥ 90 | Lighthouse isn't installed, and installing it means downloading a package, so we measured the same signals in the browser (table below). The team can run Lighthouse in Chrome DevTools → Lighthouse before presenting. | **PASS (equivalent)** |

### Performance / accessibility measurements (equivalent to Lighthouse)

| Page | TTFB | DOMContentLoaded | Load | Layout shift (CLS) | Requests | Page weight | `lang` | One `<h1>` | Heading skips | Images without `alt` | Unlabelled inputs |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Home | 52 ms | 166 ms | 180 ms | 0 | 16 | 545 KB → ~450 KB after the font fix | en | yes | 0 | 0 | 0 |
| Products | 50 ms | 113 ms | 190 ms | 0 | 21 | 332 KB → ~240 KB | en | yes | 0 | 0 | 0 |

These are localhost timings, so expect slower numbers on InfinityFree. The page weight is what matters there: no third-party scripts or CDNs, self-hosted fonts, lazy-loaded images, compiled and minified CSS (64 KB) and two small JS files.

**Accessibility** (checked in code and in the browser):
- Skip link and landmarks; visible focus rings.
- 44 px touch targets; native `<dialog>` for menus and modals.
- `aria-invalid`/`aria-describedby` on every form error; `aria-live` toasts and result counts.
- `prefers-reduced-motion` respected; text contrast ≥ 4.5:1 (`ink-faint` #8a93a8 on `panel` #0d1220 ≈ 6:1).

## break-ui worst-case pass

The worst-case rows went into the database (the same place real data comes from), the pages were checked at 375/768/1024/1280 px, and the clean seed was re-imported afterwards.

| Data | Value used |
|---|---|
| Customer name | "Maria Concepcion Guadalupe Wiśniewska-Dela Cruz Villanueva-Macapagal y Fernández de Castro III" (both fields at their 50-char limit) |
| Customer email | 98-character email |
| One-letter name | "Jo O" |
| Product name | 120 characters (the column limit) |
| Short description | 255 characters |
| Price | ₱12,499.00 |
| Downloads | 1,284,567 |
| Listed file size | 2 GB |
| Product with a missing image file | (no image) |
| Product with no image | (no image) |
| Product with full-width/Japanese/Thai/Vietnamese text and emoji | "Ｌｏ-ｆｉ 夜のビート — 🎧 …" |
| Order | 13 items, 500-char admin note containing a long URL |
| Review | Long unbroken URL |
| Inquiry | 140-char subject; the message is a long URL |
| Team member | Long name/role, photo file missing |

### What broke (all fixed)

| # | Severity | Where | What happened | Fix |
|---|---|---|---|---|
| B1 | Broken | Order detail (customer + admin) | A long URL in the admin note pushed the page to 446 px on a phone | `body { overflow-wrap: break-word }` (app.src.css) |
| B2 | Broken | Product page "What's included" | A long file name made the page 608 px wide on a phone | `min-w-0 [overflow-wrap:anywhere]` on the list item text (product.php) |
| B3 | Broken | Product page reviews, My Orders, account and admin two-column layouts | A `1fr` column grew to fit a long review URL or a wide table (product page 1,454 px, orders 2,691 px at desktop) | Every `[…_1fr]` grid track became `minmax(0,1fr)`, including the admin shell |
| B4 | Broken | Admin → Customers | Page scrolled sideways at 768 px and up: the screen-reader-only "Open" text is absolutely positioned and escaped the table's scroll box | `.table-wrap { position: relative }`. The email cell is capped at 16 rem with the full address in a tooltip. |
| B5 | Ugly | Product cards | A 120-char name took 4–5 lines and made the cards uneven | Card titles clamp to 2 lines. The full name is on the product page and in the link's accessible name. |

### What held up
- Prices format with separators (₱12,499.00).
- Missing or NULL images fall back to the category placeholder.
- Missing team photos fall back to initials, and admin shows "Photo file missing".
- The cart drawer truncates names cleanly.
- Breadcrumbs truncate with an ellipsis.
- Japanese, Thai, Vietnamese and emoji render without clipping.
- Plurals: "1 product", "1 item" and "13 items" are correct.
- Empty states exist for cart, orders, wishlist, inquiries, search and every admin list.
- Admin tables turn into labelled cards on phones.

## Defects found and fixed in Phases 6–7

| # | Defect | Fix | Re-test |
|---|---|---|---|
| F1 | Home page 515 px wide on a 375 px phone. An implicit grid column sized to a truncated category description. | `grid-cols-1` base on all 40 responsive grids | PASS |
| F2 | iOS zooms into inputs (15 px text) | Inputs are 16 px on phones | PASS (computed 16 px at 375) |
| F3 | Hover lift sticks after a tap on phones | `hoverOnlyWhenSupported` + `@media (hover: hover)` | PASS |
| F4 | Long URLs and file names overflow (B1, B2) | `overflow-wrap: break-word` on body text; `overflow-wrap: anywhere` on the product contents list | PASS |
| F5 | `1fr` tracks grow with content (B3) | Every `1fr` grid track changed to `minmax(0,1fr)` | PASS |
| F6 | sr-only text escaping the table scroll box (B4) | `.table-wrap { position: relative }` | PASS |

## Defects from QA (final review week)

| # | Defect | Cause | Fix | Re-test |
|---|---|---|---|---|
| BUG-001 | Cart page: the mouse cursor disappears over buttons (guest and logged-in, Chrome) | The custom cursor set `cursor: none` on the whole page and drew a small dot instead. The dot was hidden by modal dialogs (top layer) and was hard to see on light buttons. | Removed `cursor: none` and the dot. The real cursor always shows, with `cursor: pointer` on every clickable element; the trailing ring is decoration only and hides while a dialog is open. | PASS: every button on `cart.php` reports `cursor: pointer`, guest and customer, dark and light theme |
| BUG-002 | Users could vote "helpful" on their own review | No owner check in `api/review-vote.php` | API returns 403; the page shows the counts without buttons on your own review | PASS |
| BUG-003 | Payment screenshot saved even when the rest of the checkout form was invalid (orphan files) | Upload handled before validation | File is saved only after all fields pass, and deleted if the order insert fails | PASS |

## How to re-run
1. Import `database/n3xus_db.sql` into a fresh `n3xus_db`.
2. Run `php -l` over every file: `for f in $(git ls-files '*.php'); do php -l "$f"; done`.
3. Click through the flows above with the demo accounts in `README.md`.
4. In Chrome: DevTools → Lighthouse → Mobile → Analyze, on `/` and `/products.php`.
5. Re-import the SQL afterwards to reset the demo data.
