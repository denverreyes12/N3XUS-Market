# Screenshot checklist (for the report and slides)

Take these on the **live InfinityFree site** if possible, or locally on XAMPP. Use Chrome:
- **Desktop:** a maximised window at about 1280–1440 px wide.
- **Mobile:** DevTools (F12) → device toolbar (Ctrl+Shift+M) → iPhone 12 Pro (390 px), or "Responsive" set to 375 px.
- **Full-page shots:** DevTools → Ctrl+Shift+P → type "screenshot" → **Capture full size screenshot**.

Save them in a `screenshots/` folder named as below, e.g. `01-home-desktop.png`. They're not needed in git.

## Storefront (log out first)
| # | File name | Page / state | Size |
|---|---|---|---|
| 01 | `01-home-desktop` | Home, hero to categories | Desktop |
| 02 | `02-home-mobile` | Home | Mobile |
| 03 | `03-products-filter` | Products with the "Presets" chip and a search term typed (live search) | Desktop |
| 04 | `04-product-detail` | A product page (Midnight Blue Presets) | Desktop |
| 05 | `05-quick-view` | Quick view dialog open on the products page | Desktop |
| 06 | `06-cart-drawer` | Cart drawer open with 2 items | Mobile |
| 07 | `07-about-team` | About → Meet the team (after adding the photos) | Desktop |
| 08 | `08-contact` | Support page with the form | Desktop |
| 09 | `09-register-errors` | Register submitted empty (validation messages) | Desktop |
| 10 | `10-404` | A made-up URL | Desktop |

## Customer (log in as `customer@n3xus.test` / `Customer@12345`)
| # | File name | Page / state |
|---|---|---|
| 11 | `11-checkout` | Checkout with GCash selected and the reference hint showing |
| 12 | `12-order-placed` | Order detail right after checkout ("Pending" + progress bar) |
| 13 | `13-my-orders` | My Orders list with a Paid order and its **Download** button |
| 14 | `14-account` | Account → Profile |
| 15 | `15-wishlist` | Account → Wishlist |
| 16 | `16-review` | Product page with the review form (on a product you own) |
| 17 | `17-mobile-menu` | Mobile menu open (Mobile size) |

## Admin (log in at `/admin/` as `admin@n3xus.test` / `Admin@12345`)
| # | File name | Page / state |
|---|---|---|
| 18 | `18-admin-dashboard` | Dashboard with the sales chart (30 days) |
| 19 | `19-admin-orders` | Orders list filtered to Pending |
| 20 | `20-admin-order-detail` | One order with the status form |
| 21 | `21-admin-products` | Products list |
| 22 | `22-admin-product-edit` | Edit product with the image preview |
| 23 | `23-admin-customers` | Customers list |
| 24 | `24-admin-inquiries` | An inquiry with a reply |
| 25 | `25-admin-team` | Team editor |
| 26 | `26-admin-activity` | Activity log |
| 27 | `27-admin-mobile` | Admin orders at Mobile size (tables become cards) |

## Proof shots (security and testing)
| # | File name | What to show |
|---|---|---|
| 28 | `28-sql-injection` | Login with `' OR 1=1 --` showing it's rejected |
| 29 | `29-xss-escaped` | A review containing `<script>alert(1)</script>` shown as plain text |
| 30 | `30-download-locked` | My Orders: a Pending order with the download locked |
| 31 | `31-admin-403` | Logged in as the customer, open `/admin/`: the 403 page |
| 32 | `32-phpmyadmin` | phpMyAdmin showing the 14 tables |
| 33 | `33-erd` | The ERD exported from `database/erd.md` (mermaid.live → PNG) |
| 34 | `34-lighthouse` | Chrome DevTools → Lighthouse report for the home page |

After the proof shots, re-import `database/n3xus_db.sql` to reset the demo data.
