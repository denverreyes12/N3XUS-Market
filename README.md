<div align="center">

<img src="assets/img/favicon.svg" alt="N3XUS Market logo" width="88" height="88">

# N3XUS Market

**An E-commerce Marketplace for Digital Creative Assets**

Affordable presets, templates, overlays, sound effects, mockups and graphics
for student designers, video editors and content creators.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Hosting](https://img.shields.io/badge/Hosting-InfinityFree-1F6FEB?style=flat-square)

COMP 016 – Web Development · BSIT 3-2 · Group 1<br>
Polytechnic University of the Philippines, San Pedro Campus

[Overview](#overview) · [Features](#features) · [Screenshots](#screenshots) · [Installation](#installation) · [Documentation](#documentation) · [Team](#project-team)

<br>

<img src="docs/screenshots/preview/home.jpg" alt="N3XUS Market homepage" width="900">

</div>

---

## Table of Contents

1. [Overview](#overview)
2. [Features](#features)
3. [Technology Stack](#technology-stack)
4. [Screenshots](#screenshots)
5. [Installation](#installation)
6. [Demonstration Accounts](#demonstration-accounts)
7. [Configuration Before Deployment](#configuration-before-deployment)
8. [Project Structure](#project-structure)
9. [Security](#security)
10. [Documentation](#documentation)
11. [Project Team](#project-team)
12. [Development Workflow](#development-workflow)
13. [License](#license)

---

## Overview

**N3XUS Market** is a full-stack web application that sells digital creative packs, such as Lightroom presets and LUTs, Photoshop and Canva templates, overlays, transitions, sound effects, mockups and graphics, at prices suited to students and freelancers in the Philippines.

Customers browse the catalog, add packs to a cart and pay through **GCash, Maya or bank transfer** to the store's own accounts. At checkout they upload a screenshot of the payment together with its reference number. Once an administrator verifies the payment, the files become available for download from the customer's account. Administrators manage the whole store from a separate admin panel, and every administrative change is recorded in an activity log.

| | |
|---|---|
| **Project type** | Final project, COMP 016 – Web Development |
| **Theme** | Business (E-commerce) |
| **Architecture** | Server-rendered PHP with a MySQL database; no framework |
| **Target hosting** | Free shared PHP hosting (InfinityFree); no build step or Node.js on the server |
| **Database** | `n3xus_db`, 15 tables in third normal form |

---

## Features

### Customer features

| Feature | Description |
|---|---|
| **Product catalog** | Live search, category filters, sorting, pagination and a quick-view panel |
| **Product pages** | Preview image, contents, software requirements, ratings, reviews and related packs |
| **Shopping cart** | Side drawer and full cart page; a guest's cart is merged into the account at login |
| **Checkout with proof of payment** | Payment by GCash, Maya or bank transfer, with the reference number, sender details, amount and a payment screenshot |
| **Order tracking** | Status from *Pending* to *Paid* to *Completed*; the screenshot can be replaced while the order is pending |
| **Secure downloads** | Pack files are released only to the owner of a paid order |
| **Order receipt** | A printable receipt for every order |
| **Account management** | Profile, email and password changes; password recovery through a security question |
| **Community** | Reviews from verified buyers, helpful/not-helpful votes, a wishlist and support messages |
| **Interface** | Responsive layout for phones, tablets and desktops, with a light theme (default) and a dark theme |

### Administrator features

| Feature | Description |
|---|---|
| **Dashboard** | Revenue and order summaries, a sales chart (7, 30 or 90 days), payments awaiting verification and best sellers |
| **Order management** | Filters, date ranges and CSV export; each order shows the payment screenshot, sender and amount for verification |
| **Sales reports** | Revenue by month and category, top products and top customers for any date range, each exportable as CSV |
| **Catalog management** | Products and categories, with image and ZIP uploads validated by content; ordered products are archived, never deleted |
| **Customer management** | Customer details, order history, account suspension, roles and one-time password reset codes |
| **Content management** | Support inquiries and replies, review moderation and the *Meet the Team* page |
| **Store settings** | Support email, homepage tagline, footer notice and the GCash, Maya and bank accounts shown at checkout |
| **Activity log** | A record of every administrative change, with filters |

Customers and administrators sign in on the same login page; administrators are taken directly to the dashboard.

---

## Technology Stack

| Layer | Technology |
|---|---|
| Server-side language | PHP 8 (no framework), PDO |
| Database | MySQL 5.7+ / MariaDB 10.4+ (InnoDB, `utf8mb4`) |
| Markup and styling | HTML5, Tailwind CSS 3.4 (compiled ahead of time and committed) |
| Client-side scripting | Vanilla JavaScript, no external libraries |
| Development environment | XAMPP (Apache and MySQL) |
| Production hosting | InfinityFree |

---

## Screenshots

<table>
  <tr>
    <td width="50%" align="center"><img src="docs/screenshots/preview/product.jpg" alt="Product details page"><br><sub><b>Product details</b></sub></td>
    <td width="50%" align="center"><img src="docs/screenshots/preview/checkout.jpg" alt="Checkout page"><br><sub><b>Checkout with payment screenshot upload</b></sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/screenshots/preview/order.jpg" alt="Order details page"><br><sub><b>Order details and payment status</b></sub></td>
    <td align="center"><img src="docs/screenshots/preview/team.jpg" alt="Meet the Team section"><br><sub><b>About: Meet the Team</b></sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/screenshots/preview/admin-dashboard.jpg" alt="Admin dashboard"><br><sub><b>Admin: dashboard</b></sub></td>
    <td align="center"><img src="docs/screenshots/preview/admin-order.jpg" alt="Admin order details"><br><sub><b>Admin: payment verification</b></sub></td>
  </tr>
</table>

<table>
  <tr>
    <td width="25%" align="center"><img src="docs/screenshots/preview/m-home.jpg" alt="Homepage on a phone"><br><sub><b>Home</b></sub></td>
    <td width="25%" align="center"><img src="docs/screenshots/preview/m-products.jpg" alt="Products on a phone"><br><sub><b>Products</b></sub></td>
    <td width="25%" align="center"><img src="docs/screenshots/preview/m-checkout.jpg" alt="Checkout on a phone"><br><sub><b>Checkout</b></sub></td>
    <td width="25%" align="center"><img src="docs/screenshots/preview/m-order.jpg" alt="Order details on a phone"><br><sub><b>Order details</b></sub></td>
  </tr>
</table>

<details>
<summary><b>All full-page screenshots (desktop 1440 px and mobile 375 px)</b></summary>
<br>

**Store**

| Page | Desktop | Mobile |
|---|:---:|:---:|
| Home | [View](docs/screenshots/desktop/01-home.jpg) | [View](docs/screenshots/mobile/01-home.jpg) |
| Products | [View](docs/screenshots/desktop/02-products.jpg) | [View](docs/screenshots/mobile/02-products.jpg) |
| Product details | [View](docs/screenshots/desktop/03-product-details.jpg) | [View](docs/screenshots/mobile/03-product-details.jpg) |
| About / Meet the Team | [View](docs/screenshots/desktop/04-about-team.jpg) | [View](docs/screenshots/mobile/04-about-team.jpg) |
| FAQ | [View](docs/screenshots/desktop/05-faq.jpg) | [View](docs/screenshots/mobile/05-faq.jpg) |
| License | [View](docs/screenshots/desktop/06-license.jpg) | [View](docs/screenshots/mobile/06-license.jpg) |
| Contact support | [View](docs/screenshots/desktop/07-contact.jpg) | [View](docs/screenshots/mobile/07-contact.jpg) |
| Log in | [View](docs/screenshots/desktop/08-login.jpg) | [View](docs/screenshots/mobile/08-login.jpg) |
| Register | [View](docs/screenshots/desktop/09-register.jpg) | [View](docs/screenshots/mobile/09-register.jpg) |
| Cart | [View](docs/screenshots/desktop/10-cart.jpg) | [View](docs/screenshots/mobile/10-cart.jpg) |
| Checkout | [View](docs/screenshots/desktop/11-checkout.jpg) | [View](docs/screenshots/mobile/11-checkout.jpg) |
| My Orders | [View](docs/screenshots/desktop/12-my-orders.jpg) | [View](docs/screenshots/mobile/12-my-orders.jpg) |
| Order details | [View](docs/screenshots/desktop/13-order-details.jpg) | [View](docs/screenshots/mobile/13-order-details.jpg) |
| My Account | [View](docs/screenshots/desktop/14-account.jpg) | [View](docs/screenshots/mobile/14-account.jpg) |
| Order receipt | [View](docs/screenshots/desktop/15-receipt.jpg) | [View](docs/screenshots/mobile/15-receipt.jpg) |

**Admin panel**

| Page | Desktop | Mobile |
|---|:---:|:---:|
| Dashboard | [View](docs/screenshots/desktop/20-admin-dashboard.jpg) | [View](docs/screenshots/mobile/20-admin-dashboard.jpg) |
| Products | [View](docs/screenshots/desktop/21-admin-products.jpg) | [View](docs/screenshots/mobile/21-admin-products.jpg) |
| Edit product | [View](docs/screenshots/desktop/22-admin-product-edit.jpg) | [View](docs/screenshots/mobile/22-admin-product-edit.jpg) |
| Orders | [View](docs/screenshots/desktop/23-admin-orders.jpg) | [View](docs/screenshots/mobile/23-admin-orders.jpg) |
| Order details | [View](docs/screenshots/desktop/24-admin-order-details.jpg) | [View](docs/screenshots/mobile/24-admin-order-details.jpg) |
| Customers | [View](docs/screenshots/desktop/25-admin-customers.jpg) | [View](docs/screenshots/mobile/25-admin-customers.jpg) |
| Inquiries | [View](docs/screenshots/desktop/26-admin-inquiries.jpg) | [View](docs/screenshots/mobile/26-admin-inquiries.jpg) |
| Reviews | [View](docs/screenshots/desktop/27-admin-reviews.jpg) | [View](docs/screenshots/mobile/27-admin-reviews.jpg) |
| Team editor | [View](docs/screenshots/desktop/28-admin-team.jpg) | [View](docs/screenshots/mobile/28-admin-team.jpg) |
| Activity log | [View](docs/screenshots/desktop/29-admin-activity.jpg) | [View](docs/screenshots/mobile/29-admin-activity.jpg) |
| Settings | [View](docs/screenshots/desktop/30-admin-settings.jpg) | [View](docs/screenshots/mobile/30-admin-settings.jpg) |
| Reports | [View](docs/screenshots/desktop/31-admin-reports.jpg) | [View](docs/screenshots/mobile/31-admin-reports.jpg) |

</details>

---

## Installation

### Requirements

- XAMPP with **PHP 8.0 or newer** and MySQL/MariaDB
- A modern web browser

### Steps

1. Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Place the project folder at `C:\xampp\htdocs\Final-Project`.
3. Open [phpMyAdmin](http://localhost/phpmyadmin) and set up the database:
   - Create a database named **`n3xus_db`** with the collation `utf8mb4_unicode_ci`.
   - Select the database, open the **Import** tab and import `database/n3xus_db.sql`.
4. Copy `config/config.sample.php` to `config/config.php`. The XAMPP defaults (user `root`, no password) already match.
5. Open [http://localhost/Final-Project/](http://localhost/Final-Project/) in the browser.

> [!NOTE]
> Importing `database/n3xus_db.sql` again restores the original demonstration data. Re-import it after pulling changes, since the database is updated together with the code.

---

## Demonstration Accounts

All demonstration accounts use made-up `.test` email addresses; the database contains no real personal data.

| Role | Email | Password |
|---|---|---|
| Administrator | `admin@n3xus.test` | `Admin@12345` |
| Customer (with orders, reviews and a wishlist) | `customer@n3xus.test` | `Customer@12345` (security answer: `pixel`) |
| Other customers | `alex.santos@n3xus.test`, `bea.villanueva@n3xus.test` and others | `Demo@12345` |

To test checkout, enter a reference number in the format below and upload any JPG, PNG or WebP image as the payment screenshot.

| Payment method | Reference format | Example |
|---|---|---|
| GCash | 13 digits | `1234567890123` |
| Maya | 12 letters or numbers | `AB12CD34EF56` |
| Bank transfer | 8 to 20 letters or numbers | `TRX123456789` |

---

## Configuration Before Deployment

> [!IMPORTANT]
> Complete these steps before the store is made public.

1. **Change the administrator password** after the first login.
2. **Set the receiving accounts.** The GCash, Maya and bank account numbers in the sample data are placeholders. Enter the store's real accounts in **Admin → Settings → Receiving accounts**.
3. **Create `config/config.php` on the host** with the hosting database credentials. This file is never committed to GitHub.

The full deployment procedure is described in [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

### Rebuilding the stylesheet

The compiled stylesheet (`assets/css/app.css`) is committed, so no build is needed to run the site. Rebuild it only after changing Tailwind classes or `assets/css/src/app.src.css`:

```bat
tools\build-css.bat
```

The script uses the Tailwind CSS standalone CLI, which is not stored in the repository. Download `tailwindcss-windows-x64.exe` (v3.4.x) from the Tailwind CSS GitHub releases and save it as `tools/bin/tailwindcss.exe`. The design rules are documented in [DESIGN.md](DESIGN.md).

### Team photos

Team photos are stored in `assets/img/team/`. When a member's photo has a transparent PNG next to it (for example `member1.png` beside `member1.jpg`), the *Meet the Team* card shows the 3D pop-out effect. Photos without a transparent version are shown inside the card frame.

---

## Project Structure

```text
Final-Project/
├── index.php, products.php, product.php, cart.php, checkout.php,
│   orders.php, invoice.php, download.php, account.php, login.php,
│   register.php, forgot-password.php, reset-password.php, logout.php,
│   about.php, contact.php, faq.php, license.php, 404.php
├── admin/            Admin panel pages, admin API and admin layout
├── api/              JSON endpoints (cart, wishlist, live search, review votes)
├── includes/         Bootstrap, database, authentication, CSRF, validation, helpers
├── config/           Store settings and the database configuration template
├── assets/           Stylesheets, JavaScript, fonts and images
├── storage/          Private files: product ZIPs, payment screenshots and logs
├── uploads/          Images uploaded by administrators (scripts cannot run here)
├── database/         SQL export, schema, ERD and table guide
├── docs/             System documentation, deployment guide, test report and screenshots
└── tools/            Build scripts (not uploaded to the host)
```

---

## Security

| Threat | Protection |
|---|---|
| SQL injection | PDO prepared statements for every query |
| Cross-site scripting (XSS) | All output is escaped |
| Cross-site request forgery (CSRF) | A per-session token on every form and API request |
| Session hijacking | New session ID at login, 30-minute idle timeout, HttpOnly and SameSite cookies |
| Brute-force login | 5 attempts per 15 minutes per email or IP address |
| Broken access control | Role checks on every admin page and API; orders and downloads are checked against their owner |
| Malicious uploads | Files are checked by content, given random names and stored outside public access |
| Password storage | Passwords and security answers are hashed with `password_hash()` |
| Leaked secrets | `config/config.php` is excluded from Git; private folders return *403 Forbidden* |

---

## Documentation

| Document | Contents |
|---|---|
| [docs/DOCUMENTATION.md](docs/DOCUMENTATION.md) | System overview: purpose, users, features, pages, database and accounts |
| [database/erd.md](database/erd.md) | Entity relationship diagram and table guide ([image](database/erd.png)) |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Step-by-step deployment to InfinityFree |
| [docs/TEST_REPORT.md](docs/TEST_REPORT.md) | Test checklist, results and resolved defects |
| [docs/QA/](docs/QA) | QA test cases (Excel) and evidence |
| [PRODUCT.md](PRODUCT.md) · [DESIGN.md](DESIGN.md) | Product context and design system |

---

## Project Team

**Group 1 – BSIT 3-2**

| Member | Role | Responsibilities |
|---|---|---|
| Denver Reyes | Project Lead & Front-End Developer | Project planning, storefront, design system, themes and animations |
| Joshua Rei Cofreros | Back-End Developer | Checkout, payment verification, orders, secure downloads and APIs |
| Austin Calcita | Database Engineer | Database schema, relationships, ERD and sample data |
| Aira Peralta | Quality Assurance Lead | Test cases, defect reports and re-testing |
| Allen Adrian Magluyan | Technical Writer | README, user guide, ERD notes and presentation script |
| Isaiah Anduyan | Deployment & Release Engineer | InfinityFree hosting, releases and post-launch checks |

**Instructor:** Prof. Noel Antonio

---

## Development Workflow

1. **Collaborators.** The repository owner adds each member under **Settings → Collaborators**; members accept the invitation before pushing.
2. **Setup.** Clone the repository and copy `config/config.sample.php` to `config/config.php` (this file is ignored by Git).
3. **Branches.** Work on a feature branch, for example `git checkout -b feature/short-name`, and commit small, focused changes.
4. **Review.** Open a pull request and have another member review it before merging into `main`.
5. **Before pushing:**
   - run `php -l` on every changed PHP file;
   - rebuild the stylesheet if Tailwind classes changed;
   - re-export the SQL if the schema or seed data changed;
   - never commit passwords, `config/config.php`, `.env` files or large raw media.
6. **Commit messages** state what changed, for example *"Fix cart total rounding on checkout"*.

---

## License

Source code © 2026 Group 1, BSIT 3-2, Polytechnic University of the Philippines, San Pedro Campus. Developed for academic purposes as the final project for COMP 016 – Web Development.

The product files included in this repository are demonstration placeholders. Customer usage rights for purchased assets are described on the store's License page (`license.php`).
