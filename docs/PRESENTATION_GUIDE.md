# Presentation guide — N3XUS Market (Group 1, BSIT 3-2)

Suggested length: **10–12 minutes demo + Q&A**. Re-import `database/n3xus_db.sql` before you start, so the demo data is fresh.

## Who presents what
| Part | Time | Presenter | Content |
|---|---|---|---|
| 1. Intro | 1 min | Denver Reyes (Project Lead / Front End) | The problem, who it's for, the stack (plain PHP 8 + MySQL + Tailwind + vanilla JS on free hosting) |
| 2. Storefront | 2 min | Denver Reyes | Home → live search and filters → product page → quick view → mobile view |
| 3. Customer flow | 3 min | Joshua Rei Cofreros (Backend) | Register (show validation) → cart → checkout with GCash reference → order Pending → download locked |
| 4. Admin | 2.5 min | Joshua Rei Cofreros / Austin Calcita | Dashboard chart → mark the order Paid → back as the customer, download works → products CRUD → inquiries → activity log |
| 5. Database | 1.5 min | Austin Calcita (Database) | ERD, foreign keys (RESTRICT vs CASCADE), snapshot prices, the checkout transaction |
| 6. Testing | 1 min | Aira Peralta (QA) | TEST_REPORT.md highlights: SQL injection, XSS, CSRF, access control, mobile, worst-case data |
| 7. Docs + deployment | 1 min | Allen Adrian Magluyan (Documentation) and Isaiah Anduyan (Deployment) | README, the docs folder, the live InfinityFree URL, what's private (`config.php`) |

## Demo script (click by click)
1. Open the **live URL**. Point out the dark Y2K look, and that it works on a phone (open DevTools mobile view or show it on a real phone).
2. Type "lut" in the products search: results update live. Click the **Presets** chip, then sort by price.
3. Open **Midnight Blue Presets**: what's included, requirements, reviews. Click **Add to cart**, and the drawer opens.
4. **Register** a new account. First submit it empty to show the messages, then fill it in properly.
5. **Checkout** with GCash and the reference `1234567890123`. Show that a wrong format is rejected.
6. In **My Orders** the new order is **Pending** and the download is locked. Explain that an admin checks the payment first.
7. In a second browser (or a private window), log in at `/admin/`. On the dashboard, click **Mark paid** on the new order.
8. Back in the customer window, refresh: the status is **Paid** and **Download** gives the ZIP.
9. Admin: add a product (image + ZIP upload), edit a price, show the **Activity log** entry, export the orders **CSV**.
10. Security moment: log in as the customer and visit `/admin/` → 403. Change `?no=` in an order URL to someone else's → not shown.

## Likely questions and short answers
| Question | Answer |
|---|---|
| Why no framework (Laravel)? | The course and free hosting: InfinityFree runs plain PHP with no Composer or Node at runtime. We still kept a clear structure: bootstrap, helpers, validation, partials and APIs. |
| How do you stop SQL injection? | Every query uses PDO prepared statements with bound parameters. Sort and filter values come from fixed whitelists. |
| How are passwords stored? | `password_hash()` (bcrypt). Security answers too. We never store or show the plain text. |
| What stops someone downloading without paying? | Files live in `storage/downloads/`, which `.htaccess` blocks. `download.php` checks login, ownership and Paid/Completed status before streaming the file. |
| Could someone change the price in DevTools? | No. The browser only sends product ids. Prices are read from the database at checkout and saved as a snapshot in `order_items`. |
| What is CSRF and how is it handled? | A trick that makes your browser submit a form to our site without you knowing. Every form and API needs a secret per-session token. Logout is POST-only. |
| Why is payment manual? | No real payment gateway for a class project. The flow (reference + admin verification) is how many small PH online shops run GCash payments. |
| What happens when a product is deleted? | If anyone ordered it, it's archived instead, so their order history and downloads keep working. The foreign keys enforce this too. |
| How does the cart work for guests? | It's kept in the session, then merged into the database cart at login (skipping anything you already own). |
| Is it responsive? | Yes. Tested at 375, 768, 1024 and 1280 px with no sideways scrolling. Admin tables turn into cards on phones. |
| How did you test it? | Scripted HTTP tests plus browser checks for every checklist item, including attack attempts and worst-case data. See `docs/TEST_REPORT.md`. |
| What would you add next? | A real payment gateway (PayMongo), email notifications, discount codes (the `orders.discount` column is ready), multiple preview images. |

## Before presenting
- [ ] Team photos added (`assets/img/team/member1.jpg` … `member6.jpg`, or upload them in Admin → Team)
- [ ] Live site works (see the test table in `DEPLOYMENT.md`)
- [ ] Admin password changed on the live site (and the new one shared privately within the team)
- [ ] Screenshots taken (`SCREENSHOTS.md`)
- [ ] Database re-imported for fresh demo data
- [ ] A backup: run it locally on XAMPP in case the venue's internet is slow
