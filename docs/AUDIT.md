# Phase 0 Audit — starting codebase

**Project:** V3RDICT MARKET → to be renamed **N3XUS Market** (group project, Group 1)
**Audit date:** 2026-12-06
**Environment used:** XAMPP PHP 8.0.30 (CLI + built-in server), MariaDB 10.4.32, built-in browser for console checks.

Each item says **how it was verified**. "Confirmed" means it was reproduced, not just spotted in the code.

Severity: **CRITICAL** (breaks the site or a grading requirement) · **HIGH** (security hole or missing core feature) · **MEDIUM** (bug or quality problem) · **LOW** (polish).

---

## 1. What exists today

| File | Size | What it does |
|---|---|---|
| `index.php` | 55 KB | Hero video + 10 hardcoded product cards + its own copy of every modal and all JS |
| `products.php` | 54 KB | Same 10 hardcoded products (duplicated), client-side category filter |
| `about.php` | 39 KB | Personal "THE CREATOR" profile page |
| `contact.php` | 41 KB | Contact form → `process_contact.php`, static FAQ accordion |
| `register.php` | 26 KB | Login + register tabs, JS-only password rules |
| `process_auth.php` | 2.4 KB | Register / login / fake "forgot" |
| `process_contact.php` | 0.6 KB | Inserts inquiry |
| `logout.php` | 88 B | `session_destroy()` |
| `includes/header.php` | 10 KB | Outputs a full `<!DOCTYPE><html><head><body>` + nav |
| `includes/footer.php` | 30 KB | Footer + all modals + all JS + `</body></html>` |
| `includes/db.php` | 0.4 KB | Hardcoded PDO connection |
| `css/style.css` | 34 KB | Custom styles (1,178 lines) |

**Database (local `v3rdict_db`):** only 2 tables, neither with foreign keys:
- `users (id, first_name, last_name, email UNIQUE, password, created_at)`: no role and no status
- `inquiries (id, name, email, subject, message, created_at)`: no `order_no` column and no link to users

No products, orders, cart, categories, or admin tables exist. **No `.sql` file is in the project.**

---

## 2. Known bugs from the brief (section 4): verification

### 4.1 Broken page structure: CRITICAL, all confirmed

| # | Problem | Verified by |
|---|---|---|
| 4.1-a | `index/products/about/contact.php` each print their own `<!DOCTYPE>…<head>` and then `include header.php`, which prints a **second** one | `curl` of each page: **2× `<!DOCTYPE`, 2× `<html`, 2× `</body>`** |
| 4.1-b | `footer.php` contains every modal and all the JS, then each page **repeats** them | Rendered HTML has **2× `id="cart-drawer"`, 2× `id="modal-backdrop"`, 2× jQuery, 2× Tailwind CDN** |
| 4.1-c | Dead duplicate login modal (`#auth-modal`): inputs with no `name`, form with no `action`, and a JS "Auth Mock" that writes `localStorage.v3rdict_user = 'active'` and pretends you logged in | Code read (`index.php:429-439, 636-643`); repeated on 4 pages |
| 4.1-d | "CREATE NEW ACCOUNT" is a `dummy-link` that only shows a toast | Code read |
| **NEW** | **`footer.php`'s script is never closed** (the `DOMContentLoaded` callback is missing its `});`), so the whole footer script fails to parse | `node --check` → `SyntaxError: Unexpected end of input`; browser console on `index.php`: **`Uncaught SyntaxError: Unexpected end of input`**. The site only works because each page's duplicate script runs instead. |
| **NEW** | Mobile menu button (`#mobile-menu-btn`) does nothing on **home and products**: `#mobile-menu-overlay` only exists in `about.php` and `contact.php` | `grep` for the ID |
| **NEW** | Hidden modals stay in the accessibility tree: screen readers read "SYSTEM LOGIN", "ORDER CONFIRMED" and others on page load | Browser accessibility snapshot of `index.php` |

### 4.2 Auth bugs: HIGH, all confirmed

| # | Problem | Verified by |
|---|---|---|
| 4.2-a | Redirects to **`auth.php`, which does not exist** | `GET /auth.php` → **404** |
| 4.2-b | Any `PDOException` on register is reported as "EMAIL ALREADY REGISTERED" | Code read (`process_auth.php:28-32`) |
| 4.2-c | **No server-side validation**: a 1-character password is accepted | `POST action=register … password=a` → **302, account created** |
| 4.2-d | Confirm-password `<input>` has no `name`, so the server never sees it | Code read (`register.php:176`) |
| 4.2-e | **Open redirect**: login sends you to `HTTP_REFERER` | `POST login` with `Referer: https://evil.example/` → **`Location: https://evil.example/`** |
| 4.2-f | No `session_regenerate_id()`, no idle timeout, logout doesn't delete the cookie | Code read |
| 4.2-g | "Forgot password" is fake (and redirects to the 404 `auth.php`) | Code read |
| 4.2-h | No CSRF tokens on any form; no login rate limiting | Code read |
| 4.2-i | Register button is disabled until JS validates, and the server doesn't validate at all | Code read |
| **NEW** | Missing POST fields print **PHP warnings with full server paths** | `POST /process_auth.php` with no body → `Warning: Undefined array key "action" in C:\Users\…\process_auth.php` |
| **NEW** | `GET /process_auth.php` returns a blank 200 page (no redirect, no error) | `curl` → `200 len=0` |
| **NEW** | Users have no `role`, so an admin can't be told apart from a customer | DB schema |

### 4.3 Data / feature bugs: CRITICAL/HIGH, all confirmed

| # | Problem | Verified by |
|---|---|---|
| 4.3-a | 10 products hardcoded in HTML, duplicated in `index.php` and `products.php`; price is read from `data-price` in the browser | Code read |
| 4.3-b | Cart is `localStorage` only; checkout makes up a `Math.random()` order number and saves nothing | Code read (`index.php:768-771`) |
| 4.3-c | "MY PROFILE", "My Account", "License Details", "FAQ" are `dummy-link`s (toast only) | Code read |
| 4.3-d | Contact form's `order_number` field is never saved (the column doesn't exist either) | Code read + DB schema |
| 4.3-e | `process_contact.php`: no validation, no length limits; an empty POST **leaks a fatal PDO error with the file path** | `POST` with no body → `Fatal error: Uncaught PDOException: SQLSTATE[23000] … Column 'name' cannot be null in C:\Users\…` |
| **NEW** | **DOM-XSS risk in the cart drawer**: `${item.name}` from `localStorage` is inserted with `.append()` as raw HTML | Code read (`index.php:673`) |
| **NEW** | Product name mismatch: card titles say "VHS Overlay Pack"/"Event Posters" but `data-name` says "VHS Overlays"/"Event Poster Templates" | Code read |
| **NEW** | Product images are hidden behind a 90%-opaque gradient overlay on every card | Code read (`index.php:154`) |
| **NEW** | Same product can be added to the cart repeatedly (digital goods should be quantity 1) | Code read |

### 4.4 Config / security / performance

| # | Problem | Sev. | Verified by |
|---|---|---|---|
| 4.4-a | `db.php` hardcodes `root`/blank password and `die()`s with the raw PDO message | HIGH | Code read |
| 4.4-b | No `ATTR_EMULATE_PREPARES=false`, no default `FETCH_ASSOC`, no `charset=utf8mb4` in the DSN | MEDIUM | Code read |
| 4.4-c | `maximum-scale=1.0, user-scalable=no` blocks pinch-zoom (WCAG fail) | MEDIUM | In `header.php` (the second `<head>`) |
| 4.4-d | Tailwind from `cdn.tailwindcss.com` (runtime JIT compiler, not for production) | MEDIUM | Loaded **twice** per page (see 4.1-b) |
| 4.4-e | Oversized assets, see table below | HIGH | Measured |
| 4.4-f | Custom cursor + particle canvas always run; no `prefers-reduced-motion`. Particle connect loop is O(n²) every frame. `cursor: none !important` on every element | MEDIUM | `css/style.css:165-171`, footer JS |
| 4.4-g | `ob_start()` in `header.php` and `register.php` hides "headers already sent" problems | MEDIUM | Code read |
| 4.4-h | No `.sql` export | CRITICAL (submission) | Not in project |
| **NEW** | `noise.png` is referenced with an **absolute path** `url("/assets/img/noise.png")`, which breaks when the site runs in a subfolder (`localhost/Final-Project/`) | MEDIUM | `css/style.css:255` |
| **NEW** | Broken image references: `assets/images/ping_me.jpg` (register background) and `assets/img/home.png` (about fallback) | LOW | `curl` → **404** for both |
| **NEW** | Flash message printed into JS with `addslashes()`, which is not a safe JS-string escape | MEDIUM | `footer.php`, `register.php` |
| **NEW** | Display errors are on (warnings and fatals print to the page) | HIGH | See 4.2/4.3 reproductions |
| **NEW** | No `.htaccess`: directory listing, `includes/` and `config/` are web-reachable | MEDIUM | Not in project |
| **NEW** | Poppins font loaded from `fonts.gstatic.com` with hardcoded version URLs (breaks if Google rotates them) | LOW | `css/style.css:25-49` |

**Asset sizes measured:**

| File | Dimensions | Size | Plan |
|---|---|---|---|
| `assets/img/ping.jpg` | 4096×4096 | **10.0 MB** | Resize to ~1200px WebP (~100 KB) |
| `assets/img/noise.png` | 3987×2902 | **6.9 MB** | Replace with a 200×200 tiling texture (<20 KB) |
| `assets/img/profile.png` | 2501×935 | 1.8 MB | Personal photo → delete in Phase 5 |
| `assets/videos/dnvr-title.mp4` | 1920×1080, 5.1 s | **10.4 MB** | Rename to `hero-loop.mp4`, add a poster image, fall back to CSS on mobile; no ffmpeg on this PC, so re-encode is optional |
| `assets/icons/illustrator.png`, `premiere.png` | 3840 px | ~370 KB each | Resize to 128 px |
| `assets/icons/canva.png` | 512 px | 285 KB | Resize |
| `assets/products/midnight-blue-presets.jpg` | 2000×2000 | 334 KB | Resize to 1200 px |

### Readability / accessibility (for Phase 6)
- `font-tech` labels at **8px (1 use), 9px (13 uses), 10px (43 uses)**, below the 12px minimum.
- Labels have no `for=` attribute; inputs on the contact page have placeholders only (no labels).
- Icon-only buttons (cart close, modal close, mobile menu, password toggle) have no `aria-label`.
- Modals don't trap focus and don't restore focus on close.
- FAQ buttons have `focus:outline-none` and no replacement focus ring.

---

## 3. Personal branding to remove (section 5)

`grep -rni "denver|reyes|dnvr|08-2026-DR|profile.png|creator"` hits:

| Location | Content |
|---|---|
| `about.php:6-7` | Title "About the Creator", meta "Learn about Denver Reyes…" |
| `about.php:88, 92` | "THE CREATOR", `SYS.ID // 08-2026-DR` |
| `about.php:114` | `assets/img/profile.png`, alt "Denver Reyes Profile" |
| `about.php:129` | "ABOUT ME" paragraph with name, school (PUP San Pedro), year level |
| `about.php` | "SOFTWARES I USED", "a central hub for my digital creative resources" |
| `includes/footer.php:8, 22, 28` | "Built by Denver Reyes…", "About the Creator", "© 2026 DENVER REYES" |
| `register.php:82, 91` | `DNVR_SYS // ACCESS`, "DENVER REYES" |
| `index.php:80` | Video file name `dnvr-title.mp4` |

**Hero video check (corrected in Phase 1):** my first check sampled six dim frames and saw only a dark scanline texture. A second check with the brightness raised shows the video **contains the stylised "dnvr" star logo**, which is personal branding. The video was removed from the homepage and replaced by a CSS gradient hero. The original file stays on disk (not in git) until the team supplies a replacement (see `docs/TODO_FOR_TEAM.md`).

"Creator Icon Pack" is a product name, not branding, so it stays.

---

## 4. Requirement gap analysis (professor's checklist)

| Requirement | Status today |
|---|---|
| Dynamic data from DB | ❌ products hardcoded |
| Full CRUD | ❌ only INSERT for users/inquiries |
| Normalized tables with FKs | ❌ 2 unrelated tables |
| Register / login / logout | ⚠️ works, but no validation, open redirect, no CSRF |
| Server-side protected pages | ❌ none exist |
| No IDOR | n/a (no user-owned data yet) |
| Admin panel | ❌ none |
| Orders / checkout | ❌ fake |
| Prepared statements | ✅ the 3 existing queries use them |
| Output escaping | ⚠️ header escapes the name; cart drawer does not |
| No dead links | ❌ 4 `dummy-link`s, 1 dead modal per page |
| Responsive | ⚠️ mobile menu broken on 2 of 4 pages |
| Deployable (no hardcoded creds) | ❌ |
| `.sql` export, docs, demo accounts | ❌ |

---

## 5. Decisions taken in Phase 0

1. **Git:** repo initialised on `main`. `.gitignore` excludes `config/config.php`, logs, the Tailwind binary, `.claude/`, and OS files.
2. **Kept out of git history on purpose:** the personal photo `profile.png` and the three oversized originals (`ping.jpg`, `noise.png`, `dnvr-title.mp4`). They stay on disk untouched and are listed in `.gitignore` as *temporary*. Compressed or renamed replacements get committed in Phase 6. That way the 28 MB of originals and the personal photo never reach GitHub, even in history.
3. **Brand:** "N3XUS Market" will live in one constant `APP_NAME` (Phase 1).
4. **Section/course** is still a placeholder, so it goes into `docs/TODO_FOR_TEAM.md` in Phase 1.
5. **Local DB:** the existing `v3rdict_db` (1 user, 1 inquiry) will not be modified. The new schema is imported into a fresh database, so the old data stays as it is. The new name (`v3rdict_db` as in the brief, or `n3xus_db` to match the rename) is waiting on the team's answer.
6. **Tooling:** PHP 8.0.30 is what XAMPP ships, so the code targets PHP 8.0 syntax (no 8.1+ features such as enums or `readonly`). That keeps it compatible with InfinityFree, which runs 8.x.
