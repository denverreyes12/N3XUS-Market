# Decisions log

Choices made while building N3XUS Market without stopping to ask, with the reason for each.
Newest phases are at the bottom.

## Phase 1 — Foundation

| # | Decision | Why |
|---|---|---|
| D1 | Brand renamed to **N3XUS Market**. The database is `n3xus_db`, the export is `database/n3xus_db.sql`, and demo emails end in `@n3xus.test`. The original brief said `v3rdict_db.sql`. | The team confirmed the rename, so nothing in the submission should still say V3RDICT. |
| D2 | The brand name lives in `config/app.php` (`APP_NAME`, `APP_SHORT_NAME`), which is committed. Secrets live in `config/config.php`, which is gitignored. | Renaming the store is a one-line change, and passwords never reach GitHub. |
| D3 | Product codes are `N3-001` … `N3-030` (column `sku`). Order numbers are `N3-<year>-<6 digits>`. | Matches the new brand. The brief's `v3-0xx` ids carried the old brand. |
| D4 | **The hero video was removed** from the homepage and replaced by a CSS gradient/ring background. | A brightened frame check shows the video contains the personal "dnvr" logo. Section 5 says to fall back to a CSS hero until it's replaced. The original file is kept on disk, untracked. |
| D5 | Code targets **PHP 8.0** (no 8.1+ syntax). | XAMPP on the dev machine ships PHP 8.0.30. InfinityFree runs 8.x, so this works on both. |
| D6 | `BASE_URL` is auto-detected from the script path, with an optional override in `config.php`. | The same files work at `localhost/Final-Project/` and at a domain root, with no edits. |
| D7 | Native `<dialog>` is used for the cart drawer, quick view, mobile menu and confirm prompts. | The browser handles focus trapping, Esc to close, and returning focus. That's less JS and more accessible than hand-made modals. |
| D8 | jQuery was removed and the JS rewritten in vanilla (`assets/js/app.js`, one file). | No CDN dependency for core features and a smaller download. Every feature also works without JS (forms post normally). |
| D9 | Fonts are self-hosted (Planet Kosmos, Intranet, Poppins 300–600 woff2). | No calls to Google at runtime, and it works offline and on hosts that block external requests. |
| D10 | Tailwind is compiled with the **standalone CLI v3.4.17** into `assets/css/app.css`. The compiled file is committed, and the binary is gitignored. | No Node or build step on the host. |
| D11 | Dates in the seed SQL are written as `NOW() - INTERVAL …`. | The admin dashboard always has "recent" sales to show, whenever the file is imported. |
| D12 | The 10 original products keep their photos. The 20 new ones use generated SVG placeholders. **Y2K Poster Pack, Midnight Blue Presets and Premiere Transitions** are also marked featured. | The homepage shows 8 featured packs, mixing photo and placeholder cards. |
| D13 | The demo `.zip` downloads (300 bytes each) **are committed**. | They're tiny and let the secure-download flow work right after deploying. Real product files should stay out of git (see `.gitignore`). |
| D14 | The oversized originals (`ping.jpg` 10 MB, `noise.png` 7 MB, the hero video, `profile.png`) stay on disk but are gitignored. The site uses new small versions (`noise-tile.png` 7 KB). | You asked not to delete originals without asking, and they must not bloat the repo or the host. |

## Phase 2 — Accounts & authentication

| # | Decision | Why |
|---|---|---|
| D15 | **Password reset works without email**: a security question chosen at sign-up, or a one-time reset code an admin generates (Admin → Users). | Free hosting like InfinityFree blocks or limits outgoing mail. Both paths still use hashed, expiring, single-use tokens. |
| D16 | Unknown emails on *Forgot password* get a decoy question (always the same one for the same email). | The page never reveals which emails have accounts. |
| D17 | Wrong security answers are rate limited like logins (5 per 15 min), stored in `login_attempts` with a `reset:` prefix. | No extra table, and it stops guessing the answer. |
| D18 | The self-service reset token is kept in the session, not in the URL. Admin-made codes can be typed or opened as a `?token=` link. | Tokens in URLs leak into browser history and referrers. |
| D19 | Changing email, password or security question requires the current password. Changing the password cancels any open reset codes. | Protects an account left logged in on a shared computer. |
| D20 | Logout is POST-only with a CSRF token. A GET to `logout.php` just goes home. | Other sites can't log people out with a hidden link or image. |
| D21 | Nav text labels ("Cart", your name) hide between 1024–1279 px, where the centered nav pills need the room. | They overlapped at 1024 px when logged in. |

## Phase 3 — Store, cart, checkout, orders

| # | Decision | Why |
|---|---|---|
| D22 | Seeded products list a **realistic file size** for the full pack. The demo `.zip` itself is a ~300-byte placeholder. Uploading a real file in Admin → Products records its true size. | "300 B" on a ₱199 pack looked like a bug during the demo. |
| D23 | The live search gets **server-rendered card HTML** from `api/products.php` (plus the JSON items). | One template (`partials/product-card.php`) for pages and JS, so owned/wishlist states and escaping are always identical. |
| D24 | Category chips are normal links (full page load). Typing and sorting update live. | The page title and category description change with the category, and it works without JS. |
| D25 | Checkout sends the total the customer saw (`expected_total`). If a price changed in the meantime, the order is not placed and the new total is shown. | Customers are never charged a price they didn't see. Prices still always come from the database. |
| D26 | Each payment method has its own reference format (GCash 13 digits, Maya 12 chars, card `1234-123456`, bank 8–20 chars). | Realistic validation for a simulated payment, and admins can match references quickly. |
| D27 | The order is created in one transaction: a temporary `order_no` is inserted, then replaced by `N3-<year>-<id>`. | The order number needs the auto-increment id. The UNIQUE key stays valid the whole time. |
| D28 | Reviews: one per customer per product, only for paid/completed buyers. Editing your review keeps a moderator's "hidden" status. | Matches the brief's "buyers only" rule. A hidden review can't be un-hidden by editing it. |
| D29 | The CSRF failure for JavaScript calls returns **HTTP 403** (not 419). | Apache turns the non-standard 419 code into a 500 error. |
| D30 | Contact form spam protection: CSRF + hidden honeypot field + max 5 messages per session per hour. | No CAPTCHA service needed (free hosting, privacy). |
| D31 | The product page shows one large preview (opens full size) instead of a multi-image gallery. | Each product has one image in the schema. Admins replace it from Admin → Products. |

## Phase 4 — Admin panel

| # | Decision | Why |
|---|---|---|
| D32 | The admin panel uses the same CSS, `head.php` and `app.js` as the store, plus a small `admin.js`, with its own sidebar layout (`admin/includes/admin.php`). | One design system and one build. Admin pages hide the decorative effects (`no-effects`). |
| D33 | Every admin page and admin API calls `require_admin()` first. Guests go to the admin login, customers get a 403 page (APIs: 401/403 JSON). `admin/includes/admin.php` also refuses to run for non-admins. | Defence in depth: forgetting one check can't expose a page. |
| D34 | A correct customer password on the admin login is refused **and counted as a failed attempt**. | Stops using the admin login to probe customer passwords. |
| D35 | Order status follows fixed transitions (pending → paid/completed/cancelled, paid → completed/refunded/cancelled, completed → refunded, cancelled → pending, refunded is final). | Prevents mistakes like un-refunding an order and silently unlocking downloads. |
| D36 | Products that were ever ordered are **archived instead of deleted**. Categories with products can't be deleted. Customers with orders can't be deleted (suspend instead). | Keeps order history and downloads intact. The FKs (`ON DELETE RESTRICT`) enforce it too. |
| D37 | Admins can't change their own role or status, or delete themselves. | The store can never be left without an admin by accident. |
| D38 | Uploads are checked by content (`finfo` + `getimagesize`, ZIP magic bytes), size-limited, and saved under random names. Images go in `uploads/` (scripts can't run there, see `.htaccess`). Zips go in `storage/downloads/` (not web-accessible). | Blocks disguised scripts and path tricks. A failed save never leaves half an upload behind. |
| D39 | Admin reset codes are shown once, right after they're created (stored only as a SHA-256 hash), as a copyable link valid for 24 h. | No email needed, and the code can't be read back later from the database. |
| D40 | Sales chart: inline SVG drawn by `admin.js` from `admin/api/stats.php`, with a server-rendered table as the text alternative. | No chart library or CDN. Works on free hosting and for screen readers. |
| D41 | Orders can be exported as CSV (with a BOM for Excel, and formula-injection protection). | A useful report for the presentation, and spreadsheet-safe. |
| D42 | The seeded admin is named "Admin Account" (was "Store Admin"). | The dashboard greeting read "Good to see you, Store." |

## Phase 5 — About / Meet the Team, branding cleanup

| # | Decision | Why |
|---|---|---|
| D43 | The old personal "About the Creator" page was replaced by **About N3XUS + Meet the Team**: the problem, mission, target users, the Design/Edit/Build pillars, team cards from the database, and the tools grid. | Section 5 of the brief: the site is a group project, so there's no single-person branding. |
| D44 | Team cards show the photo from `team_members.photo` if the file exists, otherwise a large initials tile. | The site looks finished before the photos arrive. Drop `member1.jpg` … `member6.jpg` in `assets/img/team/` and they appear. |
| D45 | `assets/img/profile.png` (personal photo) was **deleted** from the project folder. It was never committed. | Section 5 asked for it to be removed. |
| D46 | Tool icons are served as 192 px WebP copies in `assets/img/tools/` (1.8–7 KB each). The original PNGs in `assets/icons/` are kept. | The originals are up to 3840 px / 375 KB each. You asked to keep originals and compress copies. |

## Phase 6 — Design polish, assets

| # | Decision | Why |
|---|---|---|
| D47 | `PRODUCT.md` and `DESIGN.md` (project root) describe who the store is for and the design system (tokens, components, rules). The Y2K glow, rings, scanlines and grid are kept as the brand's chosen look. | The brief asked to keep the dark Y2K/cyber identity. The docs let any teammate add pages that match. |
| D48 | The home hero no longer has a small "N3XUS Market" label above the headline. The Figma-style selection box now frames the word "something" in the headline itself. | A label above a heading just repeats the logo in the nav. The brand motif now does real work. |
| D49 | Every responsive grid starts with `grid-cols-1`. | **Bug fix:** a one-column grid sized itself to a long truncated category description, so the home page was 515 px wide on a 375 px phone (sideways scrolling). |
| D50 | Inputs use 16 px text on phones (15 px from 640 px up). Hover effects only apply on devices that can hover (`hoverOnlyWhenSupported`, plus the product-card lift wrapped in `@media (hover: hover)`). | iPhones zoom the page when an input is under 16 px. On touch screens a tap left cards stuck in their hover state. |
| D51 | About page: the pillar icons sit next to their headings (no icon tiles), and initials placeholders use a flat panel colour instead of coloured glows. The `/products.php` grid got a hidden "Results" heading. | Cleaner hierarchy. Fixes the skipped heading level (h1 → h3) for screen readers. |
| D52 | The product photo `midnight-blue-presets.jpg` (2000 px, 334 KB) gets a 1200 px copy (142 KB) that the seed now uses. The original is kept. Background noise texture opacity went from 0.06 to 0.10 so it is actually visible. | Faster loading on free hosting, and the originals are kept as you asked. |
| D53 | The unused legacy `css/style.css` was removed. Every page uses the compiled `assets/css/app.css`. | Dead code from the original single-page site. Nothing referenced it. |

## Phase 7 — Testing fixes

| # | Decision | Why |
|---|---|---|
| D54 | Body text uses `overflow-wrap: break-word`. The product page's "What's included" lines can break anywhere. | **Bug fix (break-ui):** long URLs in an admin note and long file names pushed pages sideways on phones. |
| D55 | Every fixed-plus-flexible grid uses `minmax(0, 1fr)` instead of `1fr` (store, account and admin layouts, including the admin shell). | **Bug fix:** a plain `1fr` column grows to fit its widest content (a long review URL, a wide table), making pages up to 2,691 px wide. |
| D56 | `.table-wrap` is `position: relative`. The admin Customers email is capped at 16 rem, with the full email in a tooltip. | **Bug fix:** the screen-reader-only "Open" label is absolutely positioned, so it escaped the table's scroll box and made the page scroll sideways at 768 px and up. |
| D57 | Product card titles clamp to 2 lines. | Long names (up to 120 characters) made cards uneven. The full name is on the product page and is still read by screen readers. |
| D58 | The brand fonts are served as WOFF copies (Planet Kosmos 48 → 15 KB, Intranet 69 → 9 KB), and the originals stay as fallbacks. | Faster first load on free hosting. You asked to keep originals and compress copies. |
| D59 | Lighthouse wasn't installed for the test (that would mean downloading a package). We measured the same signals in the browser instead: load timing, layout shift, page weight, headings, alt text, labels, contrast. | No downloads without your OK. The team can run Lighthouse in Chrome DevTools before presenting (see `docs/TEST_REPORT.md`). |
