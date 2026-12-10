# Deploying N3XUS Market to InfinityFree

A team member does these steps in their own browser. Nobody else ever needs your hosting password: you type it only into the InfinityFree pages and the server's `config/config.php`, as shown below.

**What you need:** an InfinityFree account (free), the project from GitHub, and about 30 minutes.

---

## 1. Create the hosting account
1. Go to <https://www.infinityfree.com>, sign up and verify your email.
2. In the **Client Area**, click **Create Account** and pick a free subdomain, for example `n3xusmarket.<one of their free domains>`.
3. Wait until the account shows **Active**. This can take a few minutes. Then click **Manage**.
4. On the account page, under **Account Details**, note:
   - **MySQL / FTP username** (looks like `if0_12345678`);
   - **FTP hostname** (`ftpupload.net`);
   - your **account password**. Click **Show** to see it: this one password is used for FTP and MySQL. **Don't paste it into chat or commit it to GitHub.**

## 2. Create the database
1. On the account page, click **Control Panel** (or **MySQL Databases**).
2. Create a database named `n3xus`. InfinityFree adds a prefix, so the full name will look like `if0_12345678_n3xus`.
3. Note the **MySQL hostname** shown in the list (looks like `sql123.infinityfree.com`).
4. Click **Admin** (phpMyAdmin) next to the new database.
5. In phpMyAdmin, select the database on the left → **Import** → choose `database/n3xus_db.sql` → **Go**. You should see 15 tables.
   - The file has no `CREATE DATABASE` line on purpose: free hosts don't allow it.
   - If the import times out, run it once more. The file drops and recreates every table.

## 3. Get clean project files
Upload a fresh copy from GitHub, **not** your working folder. Your working folder also has about 29 MB of large originals (videos and big images) that git ignores.

1. On the GitHub repo page: **Code → Download ZIP**, then unzip it.
2. Delete these folders from the unzipped copy (they aren't needed on the server): `tools/`, `.github/` (if any). `docs/` and `database/` are blocked by `.htaccess` anyway, but you can delete them too.

## 4. Upload the files
**Option A: Online File Manager** (easiest)
1. On the account page, click **File Manager**.
2. Open the `htdocs` folder and delete the default `index2.html` if it's there.
3. Upload everything from the unzipped project into `htdocs`, so that `htdocs/index.php` exists. Uploading a ZIP and using **Extract** is fastest if the file manager offers it.

**Option B: FTP with FileZilla**
1. Connect with:
   - Host: `ftpupload.net`
   - Username: your `if0_…` username
   - Password: your account password (typed into FileZilla only)
   - Port: `21`
2. Drag the project files into `/htdocs/`.

Check that these hidden files were uploaded too, because some tools skip dotfiles:
- `.htaccess` in the root;
- the `.htaccess` files in `uploads/`, `storage/`, `config/`, `includes/`, `admin/includes/`, `database/`, `docs/` and `tools/`.

## 5. Create the server config
1. In File Manager, go to `htdocs/config/`, copy `config.sample.php` and name the copy `config.php`. Or create `config.php` on your computer from the sample and upload it.
2. Edit `htdocs/config/config.php` and fill in your values:

```php
return [
    'app_env'  => 'production',          // hides PHP errors from visitors
    'base_url' => '',                    // leave empty (auto-detect)
    'db' => [
        'host'    => 'sql123.infinityfree.com',   // your MySQL hostname from step 2
        'port'    => 3306,
        'name'    => 'if0_12345678_n3xus',        // your full database name
        'user'    => 'if0_12345678',              // your MySQL username
        'pass'    => 'TYPE-YOUR-ACCOUNT-PASSWORD-HERE',  // ← type it here, on the server only
        'charset' => 'utf8mb4',
    ],
];
```

3. Save. This file is never committed to GitHub (`.gitignore` lists it).

## 6. Make the storage folders writable
In File Manager, make sure these folders exist and are writable (permission `755`):
- `storage/logs/`
- `storage/payment-receipts/` (customer payment screenshots; private, blocked by its `.htaccess`)
- `storage/payment-receipts/` (customer payment screenshots; private, blocked by its `.htaccess`)
- `uploads/products/`
- `uploads/team/`

Product ZIPs live in `storage/downloads/`, which is already uploaded.

## 7. Test the live site
Open your subdomain and check:

| Check | Expected |
|---|---|
| Homepage | Loads with styles and fonts |
| `/products.php`, then a product | Cards and images show |
| Log in as `customer@n3xus.test` / `Customer@12345` | My Orders lists orders; a **Download** button works on a paid order |
| `/admin/` | Admin login. Log in as `admin@n3xus.test` / `Admin@12345` and the dashboard and chart load. |
| `/config/config.php`, `/storage/downloads/`, `/storage/payment-receipts/`, `/database/n3xus_db.sql` | **403 Forbidden** (private) |
| A made-up URL like `/nope` | The N3XUS 404 page |

Then, right away:
- **Change the admin password**: log in as admin → open `/account.php?tab=security`.
- Update **Admin → Settings → Support email** to the team's real address.

## 8. Optional: free HTTPS
In the Client Area, open **SSL Certificates** and request a free certificate for your subdomain. Follow their DNS steps, then install it from the account page. The site detects HTTPS automatically and marks the session cookie as Secure.

## Troubleshooting

| Problem | Fix |
|---|---|
| "Setup needed: copy config/config.sample.php…" | `config/config.php` is missing on the server (step 5) |
| "Database unavailable: We can't reach the database right now" | Check the host, full database name, username and password in `config.php`. The host is **not** `localhost` on InfinityFree. |
| Page has no styles | `assets/css/app.css` wasn't uploaded, or the site is in a subfolder. If auto-detect fails, set `base_url` to `'/'` (or `'/subfolder/'`). |
| 404 page shows unstyled / wrong | The root `.htaccess` is missing. Upload it (it's a hidden file). |
| Downloads say "The file for … is temporarily unavailable" | The ZIP for that product isn't in `storage/downloads/`. Upload it, or re-upload it from Admin → Products → Edit. |
| Uploads fail | Check `uploads/products` and `uploads/team` exist and are writable (755). Images must be ≤ 2 MB and ZIPs ≤ 8 MB. |
| A blank page or "Something went wrong" | Set `'app_env' => 'development'` for a moment to see the error, then set it back to `production`. Errors are also logged in `storage/logs/`. |
| Can't call the API with curl/Postman | Normal on InfinityFree: its bot protection needs a real browser. The site's own JavaScript works fine. |

**Free hosting limits to mention in the presentation:**
- daily hit and CPU limits;
- no outgoing email (the store doesn't send any: password resets use the security question or an admin code);
- the file manager's upload size limit.
