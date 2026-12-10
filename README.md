# N3XUS Market

A web store for affordable digital creative assets: Lightroom presets and LUTs, Photoshop/Canva templates, VHS overlays, Premiere transitions, sound effects, mockups and vector graphics. Prices are in pesos and payment is by GCash, Maya, card or bank transfer. Buyers download their files after an admin verifies the payment.

**Final project of Group 1 — BSIT 3-2, Web Development**

| Member | Role |
|---|---|
| Denver Reyes | Project Lead / Front End Developer |
| Joshua Rei Cofreros | Backend Developer 1 |
| Austin Calcita | Database |
| Aira Peralta | QA Tester |
| Allen Adrian Magluyan | Documentation |
| Isaiah Anduyan | Deployment |

**Stack:**
- Plain PHP 8 with PDO, MySQL/MariaDB.
- Tailwind CSS, compiled ahead of time; the compiled file is committed.
- Vanilla JavaScript.

It runs on free PHP hosting (InfinityFree) with **no build step and no Node on the server**.

---

## Features

**Customers**
- Account: register (with a security question), log in and out, profile, change email/password.
- Forgot password: answer the security question, or use a reset code from an admin.
- Shopping:
  - Catalog with live search, category filters, sorting and pagination; product pages with a preview, what's included, requirements, reviews and related packs.
  - Quick view.
  - Cart: a side drawer plus a full page. It's kept in the session for guests and in the database once logged in, and merges at login.
  - Checkout: choose a payment method and enter the payment reference; each method's reference format is validated. Prices always come from the database.
- After buying: My Orders, with status tracking (Pending → Paid → Completed) and **secure downloads** once the order is paid. Downloads are checked against the owner and the order status, and served from a private folder.
- Reviews (verified buyers only, one per product), wishlist, and the support/contact form with your message history.
- About page with Meet the Team; FAQ and License pages; a custom 404 page.

**Admins** (`/admin/`)
- Dashboard:
  - Revenue/orders cards and an SVG sales chart (7/30/90 days).
  - Pending payments to verify, with one-click "Mark paid".
  - Best sellers and new inquiries.
- Products:
  - Create, edit, feature, draft and archive. Ordered products are archived, never deleted.
  - Image and ZIP uploads, checked by file content.
- Catalog management:
  - Categories.
  - Orders: filters, search, date range, status changes with fixed rules, notes, CSV export.
  - Customers: details, orders, suspend, role, a one-time reset code, safe delete.
- Customer contact: inquiries (reply and status), and reviews (hide or show).
- Store pages:
  - The Team editor for the About page, with photo upload.
  - Settings: support email, homepage tagline, footer notice.
- Activity log of every admin change.

**Security**
- PDO prepared statements everywhere; `password_hash` for passwords.
- CSRF tokens on every form and API.
- Output escaping.
- Session hardening: regenerated on login, 30-minute idle timeout, HttpOnly/SameSite cookies.
- Login rate limiting (5 attempts / 15 min).
- Role checks on every admin page and API.
- Upload checks by content, with no PHP execution in `uploads/`.
- Private folders blocked by `.htaccess`.
- IDOR-safe orders and downloads.

---

## Run it locally (XAMPP)

1. Install XAMPP (PHP 8.0 or newer) and start **Apache** and **MySQL**.
2. Put this folder in `C:\xampp\htdocs\Final-Project`.
3. Open <http://localhost/phpmyadmin>:
   - Click **New** and create a database named `n3xus_db` (collation `utf8mb4_unicode_ci`).
   - Select it, then use **Import** to import `database/n3xus_db.sql`.
4. Copy `config/config.sample.php` to `config/config.php`. The XAMPP defaults (user `root`, no password) already match.
5. Open <http://localhost/Final-Project/>.

To reset the demo data at any time, import `database/n3xus_db.sql` again.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@n3xus.test` | `Admin@12345` |
| Customer (has orders, reviews, wishlist) | `customer@n3xus.test` | `Customer@12345` (security answer: `pixel`) |
| Other demo customers | `alex.santos@n3xus.test`, `bea.villanueva@n3xus.test`, … | `Demo@12345` |

The admin panel is at `/admin/` (a separate login page). These are demo values for the class: change the admin password after deploying.

### Payment reference formats (for testing checkout)

| Method | Format | Example |
|---|---|---|
| GCash | 13 digits | `1234567890123` |
| Maya | 12 letters/numbers | `AB12CD34EF56` |
| Card | 4 digits, dash, 6 digits | `1234-567890` |
| Bank transfer | 8–20 letters/numbers | `BDO20261206` |

No real payment is processed. An admin checks the reference and marks the order **Paid**, which unlocks the downloads.

### Changing styles

The compiled CSS (`assets/css/app.css`) is committed, so you only rebuild it after changing Tailwind classes:

```
tools\build-css.bat
```

That script uses the Tailwind standalone CLI in `tools/bin/`, which is not in git. Download `tailwindcss-windows-x64.exe` v3.4.x from the Tailwind GitHub releases and save it as `tools/bin/tailwindcss.exe`. Design tokens and rules are in [DESIGN.md](DESIGN.md).

---

## Project structure

```
index.php, products.php, product.php, cart.php, checkout.php, orders.php, download.php,
account.php, login.php, register.php, forgot-password.php, reset-password.php, logout.php,
about.php, contact.php, faq.php, license.php, 404.php      ← pages (each handles its own form)
api/            JSON endpoints used by app.js (cart, wishlist, live search, reviews, …)
admin/          admin pages + admin/api/ (stats, quick status) + admin/includes/admin.php (layout)
includes/       bootstrap, db, auth, csrf, validation, helpers, cart, catalog, header/footer, icons
config/         app.php (store settings), config.sample.php (copy to config.php — not in git)
assets/         css (compiled + source), js, fonts, img, products (preview images)
storage/        downloads/ (product ZIPs, not web-accessible), logs/
uploads/        admin-uploaded images (scripts can't run here)
database/       n3xus_db.sql (schema + demo data), schema.sql, erd.md
docs/           system documentation, deployment guide, test report
tools/          build scripts (CSS, SQL seed) — never uploaded to the host
```

## Screenshots

Full-page captures with the demo data, on desktop (1440 px wide) and phone (375 px wide) layouts. Files are in `docs/screenshots/`.

![Home page, desktop](docs/screenshots/desktop/01-home.png)

**Store (customer side)**

| Page | Desktop | Mobile |
|---|---|---|
| Home | [view](docs/screenshots/desktop/01-home.png) | [view](docs/screenshots/mobile/01-home.png) |
| Products | [view](docs/screenshots/desktop/02-products.png) | [view](docs/screenshots/mobile/02-products.png) |
| Product details | [view](docs/screenshots/desktop/03-product-details.png) | [view](docs/screenshots/mobile/03-product-details.png) |
| About / Meet the Team | [view](docs/screenshots/desktop/04-about-team.png) | [view](docs/screenshots/mobile/04-about-team.png) |
| FAQ | [view](docs/screenshots/desktop/05-faq.png) | [view](docs/screenshots/mobile/05-faq.png) |
| License | [view](docs/screenshots/desktop/06-license.png) | [view](docs/screenshots/mobile/06-license.png) |
| Contact support | [view](docs/screenshots/desktop/07-contact.png) | [view](docs/screenshots/mobile/07-contact.png) |
| Log in | [view](docs/screenshots/desktop/08-login.png) | [view](docs/screenshots/mobile/08-login.png) |
| Register | [view](docs/screenshots/desktop/09-register.png) | [view](docs/screenshots/mobile/09-register.png) |
| Cart | [view](docs/screenshots/desktop/10-cart.png) | [view](docs/screenshots/mobile/10-cart.png) |
| Checkout | [view](docs/screenshots/desktop/11-checkout.png) | [view](docs/screenshots/mobile/11-checkout.png) |
| My Orders | [view](docs/screenshots/desktop/12-my-orders.png) | [view](docs/screenshots/mobile/12-my-orders.png) |
| Order details | [view](docs/screenshots/desktop/13-order-details.png) | [view](docs/screenshots/mobile/13-order-details.png) |
| My Account | [view](docs/screenshots/desktop/14-account.png) | [view](docs/screenshots/mobile/14-account.png) |

**Admin panel**

| Page | Desktop | Mobile |
|---|---|---|
| Dashboard | [view](docs/screenshots/desktop/20-admin-dashboard.png) | [view](docs/screenshots/mobile/20-admin-dashboard.png) |
| Products | [view](docs/screenshots/desktop/21-admin-products.png) | [view](docs/screenshots/mobile/21-admin-products.png) |
| Edit product | [view](docs/screenshots/desktop/22-admin-product-edit.png) | [view](docs/screenshots/mobile/22-admin-product-edit.png) |
| Orders | [view](docs/screenshots/desktop/23-admin-orders.png) | [view](docs/screenshots/mobile/23-admin-orders.png) |
| Order details | [view](docs/screenshots/desktop/24-admin-order-details.png) | [view](docs/screenshots/mobile/24-admin-order-details.png) |
| Customers | [view](docs/screenshots/desktop/25-admin-customers.png) | [view](docs/screenshots/mobile/25-admin-customers.png) |
| Inquiries | [view](docs/screenshots/desktop/26-admin-inquiries.png) | [view](docs/screenshots/mobile/26-admin-inquiries.png) |
| Reviews | [view](docs/screenshots/desktop/27-admin-reviews.png) | [view](docs/screenshots/mobile/27-admin-reviews.png) |
| Team editor | [view](docs/screenshots/desktop/28-admin-team.png) | [view](docs/screenshots/mobile/28-admin-team.png) |
| Activity log | [view](docs/screenshots/desktop/29-admin-activity.png) | [view](docs/screenshots/mobile/29-admin-activity.png) |
| Settings | [view](docs/screenshots/desktop/30-admin-settings.png) | [view](docs/screenshots/mobile/30-admin-settings.png) |

---

## Documentation

| File | What's in it |
|---|---|
| [docs/DOCUMENTATION.md](docs/DOCUMENTATION.md) | Project summary (purpose, users, features, pages, database, demo accounts) and how the system works |
| [database/erd.md](database/erd.md) | Database diagram (Mermaid) and table guide |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Step-by-step InfinityFree deployment |
| [docs/TEST_REPORT.md](docs/TEST_REPORT.md) | Full test checklist with PASS/FAIL |
| [PRODUCT.md](PRODUCT.md) / [DESIGN.md](DESIGN.md) | Who it's for, and the design system |

---

## Contributing (team workflow)

1. **Repo owner: add every member as a collaborator.** On GitHub go to the repo → **Settings → Collaborators → Add people** and enter each member's GitHub username. Each member must accept the email invite, or they can't push.
2. Clone the repo: `git clone <repo-url>`. Then copy `config/config.sample.php` to `config/config.php` (it is gitignored, so never commit it).
3. Work on a branch: `git checkout -b feature/short-name`. Commit small, clear changes and push the branch.
4. Open a Pull Request on GitHub, and ask another member to review before merging into `main`.
5. Before you push:
   - Run `php -l` on the files you changed.
   - Rebuild the CSS if you changed classes.
   - Never commit passwords, `config/config.php`, `.env` files or big raw media.
6. Write commit messages that say what changed, e.g. "Fix cart total rounding on checkout".

## License

The code is a school project by Group 1 (BSIT 3-2). The product files and preview images are demo content for the class. See `license.php` for the store's asset license text.
