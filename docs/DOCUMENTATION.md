# N3XUS Market — System documentation

Group 1 · BSIT 3-2, Web Development

This document has two parts:
- **Part A** answers the professor's documentation checklist, in order.
- **Part B** explains how the system works for anyone reading or maintaining the code.

---

# Part A — Project summary

## A1. Website name
**N3XUS Market**

## A2. Purpose
An online store for affordable digital creative assets: Lightroom presets and LUTs, Photoshop/Canva templates, VHS and film overlays, Premiere transitions, sound effects, mockups and vector graphics.
- Customers buy a pack once and download it from their account after the payment is verified.
- Admins manage the products, orders, customers and support messages from one panel.

## A3. Target users
- Student designers and video editors
- School organization officers making pubmats and event content
- Freelancers and small content creators
- Anyone learning Photoshop, Premiere or Lightroom

## A4. Problem / need
Good creative assets are usually priced for agencies, sold in US dollars and spread across many websites. Students making org pubmats, school films or their first client work often end up with low-quality freebies or pirated files.

N3XUS Market puts affordable, ready-to-use packs in one local store, with:
- prices in pesos (₱69–₱249 in the demo data);
- a clear license;
- payment by GCash, Maya or bank transfer to the store's own accounts;
- downloads that stay available in the customer's account.

## A5. Main features
- Product catalog: 6 categories, live search, filters, sorting and pagination.
- Product pages: preview, what's included, software requirements, ratings and related packs.
- Cart: works for guests and logged-in users, and merges at login.
- Checkout with proof of payment: GCash, Maya or bank transfer to the store's account, then the reference number, sender details, amount sent and a screenshot of the receipt.
- Light and dark themes (switch in the navbar; the choice is remembered).
- One login page for customers and admins.
- Printable receipt for every order; admin sales reports with CSV export.
- Order tracking (Pending → Paid → Completed) and **secure downloads** after payment.
- Customer accounts with a password reset by security question (no email needed).
- Reviews from verified buyers only, a wishlist, and a support/contact form.
- Full **admin panel** at `/admin/`: dashboard with real statistics, sales chart, and management of products, categories, orders, customers, inquiries, reviews, the team page and site settings; CSV export and an activity log.
- Responsive on phones, tablets and desktops.
- Secure by design: hashed passwords, prepared statements, output escaping, CSRF tokens, server-side access control and login rate limiting.

## A6. User (customer) functions
| Function | Where |
|---|---|
| Register an account (with a security question for password recovery) | `register.php` |
| Log in / log out | `login.php`, logout button in the menu |
| Reset a forgotten password | `forgot-password.php` → `reset-password.php` |
| Browse, search, filter and sort products | `products.php` |
| View product details, quick view, related products | `product.php` |
| Add/remove products in the cart | Cart drawer, `cart.php` |
| Check out with GCash, Maya or bank transfer and upload the payment screenshot | `checkout.php` |
| Print or save a receipt (own orders only) | `invoice.php?no=…` |
| Track orders and see the status | `orders.php` |
| Download purchased files (after payment is verified) | `orders.php` → `download.php` |
| Write and edit a review (buyers only) | `product.php` |
| Save products to a wishlist | Heart buttons; Account → Wishlist |
| Edit profile, change email/password, change security question | `account.php` |
| Send a support message and read the admin's reply | `contact.php`; Account → Support messages |

## A7. Administrator functions
| Function | Where |
|---|---|
| Admin sign-in (same login page as customers; admins are sent to the dashboard) | `login.php` |
| Verify payments: compare the uploaded screenshot, reference and amount, then mark paid | `admin/order.php` |
| Sales reports: by category, by month, top customers, top products; CSV export | `admin/reports.php` |
| Dashboard: revenue, orders, customers, pending payments, sales chart, best sellers, latest inquiries | `admin/index.php` |
| Add, edit, feature, archive and delete products; upload images and product files | `admin/products.php`, `admin/product-edit.php` |
| Add, edit and delete categories | `admin/categories.php` |
| View and filter orders, verify payments (mark Paid), change status, add notes, export CSV | `admin/orders.php`, `admin/order.php` |
| View customers, suspend/activate, change role, create a password reset code, delete | `admin/users.php`, `admin/user.php` |
| Read, reply to and resolve support inquiries | `admin/inquiries.php` |
| Hide, show or delete reviews | `admin/reviews.php` |
| Edit the "Meet the Team" section (names, roles, photos) | `admin/team.php` |
| Edit store settings (support email, homepage tagline, footer notice) | `admin/settings.php` |
| View the activity log of all admin changes | `admin/activity.php` |
| Secure logout | Logout button in the admin sidebar |

Customers who open any admin page are blocked on the server (403), and guests are sent to the admin login.

## A8. List of pages

**Public pages**
| Page | File |
|---|---|
| Home | `index.php` |
| Products (catalog) | `products.php` |
| Product details | `product.php?slug=…` |
| Cart | `cart.php` |
| About / Meet the Team | `about.php` |
| Support / Contact | `contact.php` |
| FAQ | `faq.php` |
| License | `license.php` |
| Log in | `login.php` |
| Register | `register.php` |
| Forgot password | `forgot-password.php` |
| Reset password | `reset-password.php` |
| Page not found | `404.php` |

**Customer pages (login required)**
| Page | File |
|---|---|
| Checkout | `checkout.php` |
| Printable receipt | `invoice.php` |
| My Orders / order details | `orders.php`, `orders.php?no=…` |
| Download (no page; it sends the file) | `download.php?item=…` |
| My Account: profile, wishlist, support messages, password & security | `account.php?tab=…` |

**Admin pages (admin login required)**
| Page | File |
|---|---|
| Admin login (redirects to the shared `login.php`) | `admin/login.php` |
| Reports | `admin/reports.php` |
| Dashboard | `admin/index.php` |
| Products / add-edit product | `admin/products.php`, `admin/product-edit.php` |
| Categories | `admin/categories.php` |
| Orders / order details | `admin/orders.php`, `admin/order.php` |
| Customers / customer details | `admin/users.php`, `admin/user.php` |
| Inquiries | `admin/inquiries.php` |
| Reviews | `admin/reviews.php` |
| Team | `admin/team.php` |
| Activity log | `admin/activity.php` |
| Settings | `admin/settings.php` |

## A9. Database
**Database name:** `n3xus_db` (on InfinityFree the host adds a prefix, e.g. `if0_12345678_n3xus`)
**Export file:** `database/n3xus_db.sql` (schema and demo data; imports into an empty database with phpMyAdmin)

| Table | Purpose |
|---|---|
| `users` | Customer and admin accounts (hashed passwords, role, status, security question) |
| `categories` | Product categories (Graphics, Presets, Templates, Video, Audio, Mockups) |
| `products` | The digital packs for sale: details, price, image, downloadable file |
| `cart_items` | Saved cart items of logged-in customers |
| `wishlists` | Products each customer saved for later |
| `orders` | One row per checkout: order number, customer, total, payment method/reference, status |
| `order_items` | The products in each order, with the price paid |
| `reviews` | Star ratings and comments from buyers |
| `inquiries` | Support messages from the contact form, with admin replies |
| `password_resets` | One-time password reset tokens (stored as hashes, expiring) |
| `login_attempts` | Failed logins, used to block password guessing |
| `activity_logs` | Record of every admin change (who, what, when) |
| `team_members` | Group members shown on the About page |
| `settings` | Editable store text (support email, tagline, footer notice) |

## A10. ERD
The full diagram with all columns and relationships is in [database/erd.md](../database/erd.md). It renders on GitHub, and you can export it as an image from <https://mermaid.live>.

Main relationships:
- One **category** has many **products**.
- One **user** has many **orders**; one **order** has many **order_items**; each **order_item** refers to one **product**.
- One **user** has many **cart_items**, **wishlists**, **reviews**, **inquiries** and **password_resets**.
- One **product** has many **reviews**, **cart_items** and **wishlists**.
- One **admin user** has many **activity_logs**.

## A11. Deployed URL
**Live site:** `https://________________` *(fill in after deploying to InfinityFree, see [DEPLOYMENT.md](DEPLOYMENT.md))*
**Admin panel:** `https://________________/admin/`

## A12. Demo accounts
| Role | Email (username) | Password |
|---|---|---|
| Admin | `admin@n3xus.test` | `Admin@12345` |
| Customer (has orders, reviews and a wishlist) | `customer@n3xus.test` | `Customer@12345` (security answer: `pixel`) |
| Other demo customers | `alex.santos@n3xus.test`, `bea.villanueva@n3xus.test`, `carlo.mendoza@n3xus.test`, `dani.aquino@n3xus.test`, `eli.navarro@n3xus.test`, `faye.bautista@n3xus.test` | `Demo@12345` |

All demo data is made up (`.test` emails); there is no real personal data in the database.

---

## A13. Screenshots
Desktop and mobile screenshots of every main page (store and admin) are in [`docs/screenshots/`](screenshots/) and listed in the **Screenshots** section of the README.

---

# Part B — Technical details

## 1. Overview

N3XUS Market sells digital creative assets (presets, templates, overlays, sound effects, mockups, graphics) to students and freelancers.

- Customers browse, add packs to a cart, send the payment by GCash, Maya or bank transfer, then check out with the payment reference and a screenshot of the transaction.
- An admin verifies the payment. The order then becomes **Paid**, and the files can be downloaded from **My Orders**.

| Layer | Technology | Notes |
|---|---|---|
| Server | PHP 8.0+ | Plain PHP, no framework. Each page handles its own form (self-posting with Post/Redirect/Get). |
| Database | MySQL 5.7+ / MariaDB 10.4+ | InnoDB, utf8mb4, foreign keys. Accessed only through PDO prepared statements. |
| Styling | Tailwind CSS 3.4 | Compiled ahead of time into `assets/css/app.css`, which is committed. No Node on the server. |
| Scripts | Vanilla JavaScript | `assets/js/app.js` (store) and `assets/js/admin.js` (admin). No libraries, no CDNs. |
| Hosting | InfinityFree (Apache/LiteSpeed) | `.htaccess` blocks private folders. See `DEPLOYMENT.md`. |

## 2. How a request works

Every page starts with `require 'includes/bootstrap.php'`, which:

1. Loads `config/app.php` (store constants) and `config/config.php` (secret DB settings). It stops with a setup message if the config is missing.
2. Sets error handling: errors show on screen in development and are logged to `storage/logs/` in production.
3. Starts a hardened session: cookie `n3xus_session`, HttpOnly, SameSite=Lax, Secure on HTTPS, 30-minute idle timeout.
4. Loads the helpers: `db.php` (PDO + `q()`), `auth.php`, `csrf.php`, `validation.php`, `flash.php`, `cart.php`, `catalog.php`, `helpers.php` and `icons.php`.

A typical page then:
- checks access (`require_login()` or `require_admin()`);
- on POST, verifies CSRF (`csrf_verify()`), validates input with `validate()`, saves, sets a flash message and redirects (PRG);
- on GET, loads data and renders `head.php` + `header.php` + content + `footer.php`.

All output goes through `e()` (`htmlspecialchars`).

### Validation

`validate($data, $rules, $labels)` takes rule strings like `'required|email|max:150'`. Available rules:
- `required`, `email`, `name`, `min`, `max`, `between`, `integer`, `numeric`, `in`, `same`, `regex`, `slug`, `password` (8–72 characters with an uppercase letter, a lowercase letter and a number).

It returns an array of field → message. Forms show each message under its field, with `aria-invalid` and `aria-describedby` so screen readers announce it.

## 3. Main flows

### 3.1 Register, log in, log out
- **Register** (`register.php`):
  - Collects first/last name, email, password + confirm (8–72 characters with an uppercase letter, a lowercase letter and a number, shown as a live checklist), a security question + answer, and terms.
  - The email is checked live (`api/check-email.php`) and checked again on submit.
  - The password and answer are stored with `password_hash()`.
- **Login** (`login.php`):
  - Every failed attempt is recorded in `login_attempts`. Five failures for the same email or IP within 15 minutes lock the login.
  - On success the session id is regenerated and the guest cart is merged into the saved cart.
  - Suspended accounts can't log in.
- **Logout** (`logout.php`): POST with CSRF only. A GET request does nothing, so a link on another site can't log you out.

### 3.2 Forgot / reset password
1. `forgot-password.php`: the user enters their email and is shown their security question.
   - An unknown email gets a decoy question, so attackers can't tell which emails have accounts.
   - Answers are rate-limited like logins.
2. A correct answer creates a one-time token (only its SHA-256 hash is stored in `password_resets`), valid for 30 minutes, and sends the user to `reset-password.php`.
3. The new password is saved and the token marked used, both in one transaction.
- **Admin reset:** Admin → Customers → a customer → "Create reset code" makes a 24-hour link. It is shown once, for the admin to send to the customer.

### 3.3 Browse and cart
- `products.php`: search, category chips, sort (newest / popular / price / name) and pagination.
  - With JavaScript, typing searches live through `api/products.php`, which returns the same server-rendered card HTML (escaped). Without JavaScript the form still works.
- `product.php?slug=…`: preview image, price, contents, requirements, reviews, related packs.
  - The buy button changes to "Owned" or "Pending payment" when that applies.
- Cart (`includes/cart.php`):
  - Guests: product ids in the session. Logged-in users: rows in `cart_items`.
  - **Prices are never taken from the browser.** Every cart read joins `products` for the current price.
  - Owned products and inactive products can't be added.

### 3.4 Checkout and orders
`checkout.php` (login required) shows the store's receiving account for the chosen method (GCash, Maya or bank; the numbers are set in Admin → Settings). The customer sends the exact total, then enters:
- the reference number (format checked per method),
- the sender's name and mobile/account number,
- the amount sent (must be at least the total),
- a screenshot of the payment (JPG/PNG/WebP, max 5 MB, checked with `finfo` + `getimagesize`).

The screenshot is saved under `storage/payment-receipts/` with a random name, only after every other field is valid. That folder is blocked from the web (`.htaccess`); admins see the image through `admin/receipt.php`. Then, in **one transaction**, it:
1. re-reads the cart prices from the database and compares them with the total the user saw (`expected_total`). If a price changed, it stops and shows the new total;
2. inserts the `orders` row (status `pending`, with the payer details and `receipt_path`), then sets the order number `N3-<year>-<id padded to 6>`;
3. inserts one `order_items` row per product, with a snapshot of the name and price;
4. clears the cart.

Order status rules (enforced in `admin_set_order_status()`):

```
pending  → paid | completed | cancelled
paid     → completed | refunded | cancelled
completed→ refunded
cancelled→ pending
refunded   (final)
```

### 3.5 Secure downloads
`download.php?item=<order_items.id>` streams the ZIP only if all of these hold:
- the visitor is logged in;
- the item belongs to their own order;
- that order is `paid` or `completed`;
- the file's real path is inside `storage/downloads/`.

The folder itself returns 403 to browsers. Each download increments `products.downloads_count`.

### 3.6 Reviews, wishlist, support
- **Reviews** (`api/review.php`): one per customer per product, only for buyers with a paid or completed order. Admins can hide them.
- **Wishlist** (`api/wishlist.php`): a heart button toggles the product; saved items are listed in Account → Wishlist.
- **Support** (`contact.php`):
  - Protection: CSRF, a hidden honeypot field, and a limit of 5 messages per hour.
  - Logged-in users can attach one of their order numbers.
  - Messages and admin replies appear in Account → Support messages.

## 4. Admin panel

Every admin page and admin API calls `require_admin()` first. Guests are sent to the shared `login.php` and come back to the page they asked for; customers get 403. A customer can't use `login.php?redirect=admin/...` to reach the panel. Every change is written to `activity_logs` by `log_activity()`.

| Page | What it does |
|---|---|
| Dashboard | Revenue, orders, customers and pending counts; sales chart (7/30/90 days, `admin/api/stats.php`); pending payments with "Mark paid"; best sellers; latest inquiries |
| Orders | Filter by status, search by order no/customer/reference, date range, CSV export. The detail page has items, payment info (sender, amount sent, a warning if it is short), the uploaded screenshot (click to enlarge), status change with a note, a printable receipt and the customer link. Marking an order paid records `verified_at`. |
| Reports | Date range (quick picks: 30 days, 90 days, this year). Revenue, paid orders, items sold, average order; sales by category, monthly sales, top customers, top products. Each table downloads as CSV (formula cells are neutralised). |
| Products | List with filters and sort, feature toggle, archive. The edit page has all fields, an image upload (JPG/PNG/WebP ≤ 2 MB, checked with `getimagesize` + `finfo`) and a ZIP upload (≤ 8 MB, checked by magic bytes). An active product must have a file. |
| Categories | Add/edit/delete. You can't delete a category that still has products. |
| Customers | Search and role/status filters. Detail: orders, total spent, suspend/activate, role, reset code, delete (only without orders). Admins can't demote, suspend or delete themselves. |
| Inquiries | Inbox with status (new/read/resolved), reply, delete |
| Reviews | Hide or show, delete |
| Team | The "Meet the Team" cards on the About page: name, role, contribution, photo upload, order. A transparent PNG photo (or a `-cutout.webp` file next to the photo) gets the 3D pop-out effect. |
| Activity log | Who changed what and when, filterable |
| Settings | Support email, homepage tagline, footer notice, and the GCash / Maya / bank accounts customers pay to (stored in `settings`) |

## 5. JSON APIs

All APIs answer `{"success": bool, "message": string, "data": …}` with a matching HTTP status: 200, 401 (not logged in), 403 (forbidden or bad CSRF), 404, 409 (bad state change) or 422 (validation). POST requests need the CSRF token, as a form field or an `X-CSRF-Token` header. Without JavaScript, the same forms fall back to a normal redirect with a flash message.

| Endpoint | Method | Purpose |
|---|---|---|
| `api/products.php?q=&category=&sort=&page=` | GET | Live search: items + server-rendered card HTML + pagination |
| `api/product.php?slug=` | GET | One product for the quick view |
| `api/cart.php` | GET / POST `action=add\|remove\|clear` | Cart contents with database prices |
| `api/wishlist.php` | GET / POST `product_id` | Saved ids / toggle |
| `api/review.php` | POST `product_id, rating, comment` | Create or update your review |
| `api/order-status.php?order_no=` | GET | Status of one of your own orders |
| `api/check-email.php?email=` | GET | Is this email free? (throttled) |
| `admin/api/stats.php?days=` | GET | Chart data (admins) |
| `admin/api/order-status.php` | POST `order_id, status, note` | Quick status change (admins) |

## 6. Security summary

| Threat | Protection |
|---|---|
| SQL injection | PDO prepared statements everywhere. Sort and filter values come from whitelists. |
| XSS | `e()` on every output. User text is never inserted as HTML. The live-search HTML is rendered and escaped by PHP. |
| CSRF | A per-session token on every POST form and API |
| Session hijacking | HttpOnly + SameSite cookies, id regenerated on login/logout, idle timeout |
| Brute force | `login_attempts`: 5 per 15 min per email/IP. Applies to logins, admin logins and reset answers. |
| Account enumeration | Same login error for a wrong email or password. Decoy question for unknown emails. |
| Broken access control | `require_login()`/`require_admin()`. Orders and downloads are always filtered by the logged-in user's id. |
| Price tampering | Prices are always read from the database. Snapshot prices at checkout, plus the stale-total check. |
| Malicious uploads | Checked by content, random file names, size limits. `uploads/.htaccess` blocks scripts. ZIPs live outside the web root (`storage/`, denied). |
| Leaked secrets | `config/config.php` is gitignored. Only `config.sample.php` (placeholders) is committed. Private folders return 403. |
| Spreadsheet formula injection | The CSV export prefixes cells that start with `= + - @` |

## 7. Database

See [database/erd.md](../database/erd.md) for the diagram (an image export is in `database/erd.png`). There are 15 tables:
- users and auth: `users`, `password_resets`, `login_attempts`;
- catalog: `categories`, `products`;
- shopping and orders: `cart_items`, `wishlists`, `orders`, `order_items`, `reviews`, `review_votes`;
- support and site content: `inquiries`, `team_members`, `settings`;
- admin audit: `activity_logs`.

`database/n3xus_db.sql` contains the schema plus the demo data: 8 users, 6 categories, 30 products, 36 orders, reviews, inquiries and the 6 team members. It is generated by `tools/build_sql.php` from `tools/seed_data.php`.

## 8. Configuration

| Setting | Where | Default |
|---|---|---|
| Database host/name/user/password, environment, base URL | `config/config.php` (copy of `config.sample.php`) | XAMPP defaults |
| Store name, team, course, currency, order prefix | `config/app.php` | N3XUS Market, Group 1, BSIT 3-2, ₱, N3 |
| Session timeout, login limits, reset token lifetimes | `config/app.php` | 30 min, 5 / 15 min, 30 min / 24 h |
| Upload limits, page sizes | `config/app.php` | 2 MB images, 8 MB ZIPs, 12 per page |
| Support email, homepage tagline, footer notice | Admin → Settings | stored in the `settings` table |

## 9. Testing

See [TEST_REPORT.md](TEST_REPORT.md): every item of the course checklist (validation, security, access control, mobile layouts, worst-case data) with how it was tested and the result.

## 10. Change log (final review week)

| Change | Files | Why |
|---|---|---|
| FAQ rewritten in the team's own words | `faq.php` | Course requirement: original content |
| License page rewritten in the team's own words | `license.php` | Same |
| Renamed the currency constant `CURRENCY_SYMBOL` → `STORE_CURRENCY_SYMBOL` | `config/app.php`, `includes/helpers.php`, `admin/settings.php`, `admin/product-edit.php` | On Linux hosts (like InfinityFree), PHP already defines `CURRENCY_SYMBOL` as the number `262145`, so every price showed as `262145199.00`. It only worked on XAMPP/Windows. |
| Desktop and mobile screenshots added | `docs/screenshots/`, `README.md` | Documentation requirement |
| Payment proof upload at checkout; admin receipt viewer | `checkout.php`, `admin/receipt.php`, `admin/order.php`, `storage/payment-receipts/` | Admins can verify a payment against a real screenshot |
| Helpful / not helpful votes on reviews (you can't vote on your own) | `api/review-vote.php`, `product.php`, `review_votes` table | Feature request |
| Real checkout flow: store accounts in Settings, sender name/number, amount sent, required screenshot, `verified_at`; card option removed | `checkout.php`, `includes/helpers.php`, `admin/settings.php`, `database/schema.sql` | Matches how GCash/Maya/bank payments are actually checked |
| One login page for customers and admins | `login.php`, `admin/login.php`, `includes/auth.php`, `logout.php` | Simpler; no separate admin login screen |
| Light theme (glass / Frutiger Aero style) with a theme switch | `assets/css/src/app.src.css`, `tailwind.config.js`, `includes/head.php`, `includes/partials/theme-toggle.php`, `assets/js/app.js` | Feature request |
| Animated SVG hero instead of a video; homepage stats, trust strip, entrance and hover animations | `includes/partials/hero-art.php`, `index.php`, `assets/js/app.js` | No hero video available; better first impression |
| BUG-001 fixed: the mouse cursor disappeared over buttons (cart page) | `assets/css/src/app.src.css`, `assets/js/app.js` | The custom cursor hid the real one, and it vanished behind dialogs. The real cursor now always shows (pointer on clickable items); the ring is only decoration. |
| Footer notice setting is now shown in the footer | `includes/footer.php` | It was saved but never displayed |
| Admin sales reports and printable receipts | `admin/reports.php`, `invoice.php` | Reporting requirement |
| New product photos for all 20 new products | `assets/products/*.jpg`, `tools/build_sql.php` | Real previews instead of placeholders |
| Light theme is now the default; dark theme redone as a "night sky" version of the same glass design; brand blue changed to azure | `assets/css/src/app.src.css`, `tailwind.config.js`, `includes/head.php`, `assets/js/app.js`, `assets/js/admin.js` | Both themes now look like one brand |
| Meet the Team: 3D pop-out cards (cut-out photos break out of glossy frames and tilt toward the pointer); clearer role titles | `about.php`, `assets/img/team/*-cutout.webp`, `includes/helpers.php` (`team_cutout_url`), `tools/seed_data.php` | Presentation |
| Customers can replace the payment screenshot while an order is pending; admin order list shows "Proof attached" and short payments | `orders.php`, `admin/orders.php`, `includes/helpers.php` (`store_payment_receipt`, `delete_payment_receipt`) | Wrong screenshots no longer need a support message |
| Quick-view image had an empty `src`, so every page requested itself a second time | `includes/footer.php` | Bug fix (wasted request on every page) |
| ERD image and import test script moved into the project folders | `database/erd.png`, `tools/test_import.sh` | Were in a separate `nexus files/` folder with outdated copies of the SQL |
