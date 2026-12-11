# N3XUS Market

**Creative assets for designers, editors and creators.** N3XUS Market is an online store for affordable digital packs: Lightroom presets and LUTs, Photoshop and Canva templates, overlays, transitions, sound effects, mockups and graphics. Prices are in pesos. Customers pay by **GCash, Maya or bank transfer**, upload a screenshot of the payment, and download their files as soon as the team confirms it.

Final project of **Group 1 · BSIT 3-2 · Web Development**

![N3XUS Market home page](docs/screenshots/desktop/01-home.jpg)

## The team

| Member | Role | What they own |
|---|---|---|
| Denver Reyes | Project Lead & Front-End Developer | Project plan, storefront, design system, themes and animations |
| Joshua Rei Cofreros | Back-End Developer | Checkout, payment-proof uploads, orders, secure downloads, APIs |
| Austin Calcita | Database Engineer | MySQL schema, relationships, ERD and sample data |
| Aira Peralta | Quality Assurance Lead | Test cases, bug reports and re-tests |
| Allen Adrian Magluyan | Technical Writer | README, user guide, ERD notes, presentation script |
| Isaiah Anduyan | Deployment & Release Engineer | InfinityFree hosting, releases and post-launch checks |

## Built with

- **PHP 8** (no framework) with PDO and **MySQL/MariaDB**
- **Tailwind CSS 3**, compiled ahead of time (the compiled CSS is committed)
- **Vanilla JavaScript**, no libraries
- Runs on free shared hosting (InfinityFree): **no build step and no Node on the server**

---

## Features

### For customers
- **Catalog:** live search, category filters, sorting, pagination, quick view, and product pages with previews, contents, requirements, reviews and related packs.
- **Cart:** side drawer plus a full cart page. Guests keep their cart in the session; it merges into the account at login.
- **Checkout with proof of payment:**
  1. Pick GCash, Maya or bank transfer. The store's account number is shown, with a copy button.
  2. Send the exact total.
  3. Enter the reference number, sender name and number, and the amount sent, and upload the payment screenshot (drag and drop, with a preview).
- **My Orders:** status tracking (Pending → Paid → Completed); you can replace the screenshot while the order is pending. **Secure downloads** unlock once the order is paid, and you can print a receipt.
- **Account:** profile, email and password changes, and a security question for password recovery (no email needed).
- **Reviews** (verified buyers only) with *helpful / not helpful* votes, a **wishlist**, and **support messages** with replies from the team.
- **Light and dark themes** (glassy "Frutiger Aero" style); light is the default, and the choice is remembered.
- About page with a **3D pop-out Meet the Team** section, plus FAQ, License and a custom 404 page.

### For admins (same login page as customers)
- **Dashboard:** revenue and order cards, a sales chart (7/30/90 days), payments waiting for verification, best sellers, new inquiries.
- **Orders:**
  - Search, filters, date range and CSV export. The list shows which orders have proof attached and flags short payments.
  - Each order shows the payment screenshot (click to enlarge), sender details and amount sent; marking it paid records the time.
- **Reports:** sales by category and by month, top customers and top products for any date range, each downloadable as CSV.
- **Catalog:** products (image and ZIP uploads checked by content; ordered products are archived, never deleted) and categories.
- **Customers:** details, order history, suspend, role, one-time reset codes.
- **Inquiries, reviews, Meet the Team editor**, and an **activity log** of every admin change.
- **Settings:** support email, homepage tagline, footer notice, and the **GCash / Maya / bank accounts** customers pay to.

### Security
- PDO prepared statements everywhere; passwords and security answers stored with `password_hash`.
- CSRF tokens on every form and API call; all output escaped.
- Sessions: new ID at login, 30-minute idle timeout, HttpOnly + SameSite cookies.
- Login rate limiting: 5 attempts per 15 minutes.
- Role checks on every admin page and API.
- Order and download checks against the owner (IDOR-safe).
- Uploads: checked by content (`finfo` + `getimagesize`), saved under random names.
  - Payment screenshots are kept in a private folder and shown only to admins.
  - Scripts can't run in `uploads/`, and private folders are blocked by `.htaccess`.

---

## Run it locally (XAMPP)

1. Install XAMPP (PHP 8.0 or newer) and start **Apache** and **MySQL**.
2. Put this folder at `C:\xampp\htdocs\Final-Project`.
3. Open <http://localhost/phpmyadmin> and set up the database:
   - Click **New** and create a database named `n3xus_db` (collation `utf8mb4_unicode_ci`).
   - Select it, open **Import**, and import `database/n3xus_db.sql`.
4. Copy `config/config.sample.php` to `config/config.php`. The XAMPP defaults (user `root`, no password) already match.
5. Open <http://localhost/Final-Project/>.

Importing `database/n3xus_db.sql` again resets everything to the starting data. **Pulled new changes?** Import it again, because the database changes with the code.

### Sample accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@n3xus.test` | `Admin@12345` |
| Customer (has orders, reviews, wishlist) | `customer@n3xus.test` | `Customer@12345` (security answer: `pixel`) |
| Other customers | `alex.santos@n3xus.test`, `bea.villanueva@n3xus.test`, … | `Demo@12345` |

Admins and customers use the same login page (`login.php`); admins land on the dashboard. **Change the admin password after deploying.**

### Before going live: set the payment accounts

The GCash, Maya and bank account numbers in the sample data are placeholders. Put the real ones in **Admin → Settings → Receiving accounts**.

Reference number formats checked at checkout:

| Method | Format | Example |
|---|---|---|
| GCash | 13 digits | `1234567890123` |
| Maya | 12 letters/numbers | `AB12CD34EF56` |
| Bank transfer | 8–20 letters/numbers | `TRX123456789` |

### Changing styles

The compiled CSS (`assets/css/app.css`) is committed. Rebuild it only after you change Tailwind classes or `assets/css/src/app.src.css`:

```
tools\build-css.bat
```

The script uses the Tailwind standalone CLI in `tools/bin/`, which is not in git. Download `tailwindcss-windows-x64.exe` (v3.4.x) from the Tailwind GitHub releases and save it as `tools/bin/tailwindcss.exe`.

How the two themes work:
- Both themes share the same components; only the colour tokens differ (top of `app.src.css`, section 2).
- The design rules are in [DESIGN.md](DESIGN.md).

### Meet the Team photos

Team photos are in `assets/img/team/`. The pop-out effect uses a transparent cut-out next to each photo (`member1-cutout.webp`). If you upload a new photo in **Admin → Team**:
- A **transparent PNG** pops out automatically.
- A normal JPG is shown inside the frame instead.

---

## Project structure

```
index.php  products.php  product.php  cart.php  checkout.php  orders.php  invoice.php
download.php  account.php  login.php  register.php  forgot-password.php  reset-password.php
logout.php  about.php  contact.php  faq.php  license.php  404.php    ← pages (each handles its own form)
api/            JSON endpoints used by app.js (cart, wishlist, live search, review votes, …)
admin/          admin pages (dashboard, orders, reports, products, …), admin/api/, admin/includes/
includes/       bootstrap, db, auth, csrf, validation, helpers, cart, catalog, layout, icons
includes/partials/  hero art (animated SVG), theme switch, product card
config/         app.php (store settings), config.sample.php (copy to config.php; not in git)
assets/         css (compiled + source), js, fonts, img (team, tools), products (preview images)
storage/        downloads/ (product ZIPs), payment-receipts/ (customer screenshots), logs/  ← all private
uploads/        admin-uploaded images (scripts can't run here)
database/       n3xus_db.sql (schema + sample data), schema.sql, erd.md, erd.png
docs/           system documentation, deployment guide, test report, QA evidence, screenshots
tools/          build scripts (CSS, SQL), import test; never uploaded to the host
```

## Screenshots

Full-page captures on desktop (1440 px) and phone (375 px). Files are in `docs/screenshots/`.

**Store**

| Page | Desktop | Mobile |
|---|---|---|
| Home | [view](docs/screenshots/desktop/01-home.jpg) | [view](docs/screenshots/mobile/01-home.jpg) |
| Products | [view](docs/screenshots/desktop/02-products.jpg) | [view](docs/screenshots/mobile/02-products.jpg) |
| Product details | [view](docs/screenshots/desktop/03-product-details.jpg) | [view](docs/screenshots/mobile/03-product-details.jpg) |
| About / Meet the Team | [view](docs/screenshots/desktop/04-about-team.jpg) | [view](docs/screenshots/mobile/04-about-team.jpg) |
| FAQ | [view](docs/screenshots/desktop/05-faq.jpg) | [view](docs/screenshots/mobile/05-faq.jpg) |
| License | [view](docs/screenshots/desktop/06-license.jpg) | [view](docs/screenshots/mobile/06-license.jpg) |
| Contact support | [view](docs/screenshots/desktop/07-contact.jpg) | [view](docs/screenshots/mobile/07-contact.jpg) |
| Log in | [view](docs/screenshots/desktop/08-login.jpg) | [view](docs/screenshots/mobile/08-login.jpg) |
| Register | [view](docs/screenshots/desktop/09-register.jpg) | [view](docs/screenshots/mobile/09-register.jpg) |
| Cart | [view](docs/screenshots/desktop/10-cart.jpg) | [view](docs/screenshots/mobile/10-cart.jpg) |
| Checkout | [view](docs/screenshots/desktop/11-checkout.jpg) | [view](docs/screenshots/mobile/11-checkout.jpg) |
| My Orders | [view](docs/screenshots/desktop/12-my-orders.jpg) | [view](docs/screenshots/mobile/12-my-orders.jpg) |
| Order details | [view](docs/screenshots/desktop/13-order-details.jpg) | [view](docs/screenshots/mobile/13-order-details.jpg) |
| My Account | [view](docs/screenshots/desktop/14-account.jpg) | [view](docs/screenshots/mobile/14-account.jpg) |
| Order receipt | [view](docs/screenshots/desktop/15-receipt.jpg) | [view](docs/screenshots/mobile/15-receipt.jpg) |

**Admin panel**

| Page | Desktop | Mobile |
|---|---|---|
| Dashboard | [view](docs/screenshots/desktop/20-admin-dashboard.jpg) | [view](docs/screenshots/mobile/20-admin-dashboard.jpg) |
| Products | [view](docs/screenshots/desktop/21-admin-products.jpg) | [view](docs/screenshots/mobile/21-admin-products.jpg) |
| Edit product | [view](docs/screenshots/desktop/22-admin-product-edit.jpg) | [view](docs/screenshots/mobile/22-admin-product-edit.jpg) |
| Orders | [view](docs/screenshots/desktop/23-admin-orders.jpg) | [view](docs/screenshots/mobile/23-admin-orders.jpg) |
| Order details | [view](docs/screenshots/desktop/24-admin-order-details.jpg) | [view](docs/screenshots/mobile/24-admin-order-details.jpg) |
| Customers | [view](docs/screenshots/desktop/25-admin-customers.jpg) | [view](docs/screenshots/mobile/25-admin-customers.jpg) |
| Inquiries | [view](docs/screenshots/desktop/26-admin-inquiries.jpg) | [view](docs/screenshots/mobile/26-admin-inquiries.jpg) |
| Reviews | [view](docs/screenshots/desktop/27-admin-reviews.jpg) | [view](docs/screenshots/mobile/27-admin-reviews.jpg) |
| Team editor | [view](docs/screenshots/desktop/28-admin-team.jpg) | [view](docs/screenshots/mobile/28-admin-team.jpg) |
| Activity log | [view](docs/screenshots/desktop/29-admin-activity.jpg) | [view](docs/screenshots/mobile/29-admin-activity.jpg) |
| Settings | [view](docs/screenshots/desktop/30-admin-settings.jpg) | [view](docs/screenshots/mobile/30-admin-settings.jpg) |
| Reports | [view](docs/screenshots/desktop/31-admin-reports.jpg) | [view](docs/screenshots/mobile/31-admin-reports.jpg) |

---

## Documentation

| File | What's in it |
|---|---|
| [docs/DOCUMENTATION.md](docs/DOCUMENTATION.md) | Project summary (purpose, users, features, pages, database, accounts) and how the system works |
| [database/erd.md](database/erd.md) | Database diagram (Mermaid) and table guide; image export in `database/erd.png` |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Step-by-step InfinityFree deployment |
| [docs/TEST_REPORT.md](docs/TEST_REPORT.md) | Test checklist with PASS/FAIL and the bugs fixed |
| [docs/QA/](docs/QA) | QA test cases (Excel) and evidence |
| [PRODUCT.md](PRODUCT.md) / [DESIGN.md](DESIGN.md) | Who the store is for, and the design system |

---

## Team workflow

1. **Repo owner: add every member as a collaborator.** On GitHub, open the repo → **Settings → Collaborators → Add people** and enter each member's username. Each member must accept the invite before they can push.
2. Clone the repo (`git clone <repo-url>`), then copy `config/config.sample.php` to `config/config.php`. It is gitignored, so it never gets committed.
3. Work on a branch: `git checkout -b feature/short-name`. Commit small, clear changes and push the branch.
4. Open a Pull Request and ask another member to review it before merging into `main`.
5. Before you push:
   - Run `php -l` on the files you changed.
   - Rebuild the CSS if you changed classes.
   - Re-import the SQL if you changed `tools/seed_data.php` or the schema.
   - Never commit passwords, `config/config.php`, `.env` files or large raw media.
6. Write commit messages that say what changed, e.g. "Fix cart total rounding on checkout".

## License

Code © 2026 Group 1, BSIT 3-2. Customers' rights to use purchased assets are described on the store's License page (`license.php`).
