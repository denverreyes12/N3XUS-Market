# N3XUS Market — System documentation

Group 1 · BSIT 3-2, Web Development

## 1. Overview

N3XUS Market sells digital creative assets (presets, templates, overlays, sound effects, mockups, graphics) to students and freelancers.

- Customers browse, add packs to a cart and check out by entering a payment reference (GCash, Maya, card or bank transfer).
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
`checkout.php` (login required) validates the payment method and its reference format, plus the license checkbox. Then, in **one transaction**, it:
1. re-reads the cart prices from the database and compares them with the total the user saw (`expected_total`). If a price changed, it stops and shows the new total;
2. inserts the `orders` row (status `pending`), then sets the order number `N3-<year>-<id padded to 6>`;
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

Every admin page and admin API calls `require_admin()` first. Guests go to `admin/login.php`; customers get 403. Every change is written to `activity_logs` by `log_activity()`.

| Page | What it does |
|---|---|
| Dashboard | Revenue, orders, customers and pending counts; sales chart (7/30/90 days, `admin/api/stats.php`); pending payments with "Mark paid"; best sellers; latest inquiries |
| Orders | Filter by status, search by order no/customer/reference, date range, CSV export. The detail page has items, payment info, status change with a note, and the customer link. |
| Products | List with filters and sort, feature toggle, archive. The edit page has all fields, an image upload (JPG/PNG/WebP ≤ 2 MB, checked with `getimagesize` + `finfo`) and a ZIP upload (≤ 8 MB, checked by magic bytes). An active product must have a file. |
| Categories | Add/edit/delete. You can't delete a category that still has products. |
| Customers | Search and role/status filters. Detail: orders, total spent, suspend/activate, role, reset code, delete (only without orders). Admins can't demote, suspend or delete themselves. |
| Inquiries | Inbox with status (new/read/resolved), reply, delete |
| Reviews | Hide or show, delete |
| Team | The "Meet the Team" cards on the About page: name, role, contribution, photo upload, order |
| Activity log | Who changed what and when, filterable |
| Settings | Support email, homepage tagline, footer notice (stored in `settings`) |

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

See [database/erd.md](../database/erd.md) for the diagram. There are 14 tables:
- users and auth: `users`, `password_resets`, `login_attempts`;
- catalog: `categories`, `products`;
- shopping and orders: `cart_items`, `wishlists`, `orders`, `order_items`, `reviews`;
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
