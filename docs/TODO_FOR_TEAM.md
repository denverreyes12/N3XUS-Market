# To-do list for the team (things only you can do)

Everything below is optional for the site to work. It already runs with placeholders.

## 1. Team photos
Put square photos (at least 400×400 px, JPG, under 300 KB each) in `assets/img/team/` with these exact names:

| File | Member | Role |
|---|---|---|
| `member1.jpg` | Denver Reyes | Project Lead / Front End Developer |
| `member2.jpg` | Joshua Rei Cofreros | Backend Developer 1 |
| `member3.jpg` | Austin Calcita | Database |
| `member4.jpg` | Aira Peralta | QA Tester |
| `member5.jpg` | Allen Adrian Magluyan | Documentation |
| `member6.jpg` | Isaiah Anduyan | Deployment |

Until a photo exists, the About page shows a styled initials avatar.
You can also upload photos, and edit names, roles and contribution lines, from **Admin → Team**. No code changes needed.

## 2. Hero video (optional)
The old hero video (`assets/videos/dnvr-title.mp4`) contains the personal "dnvr" logo, so it was removed from the homepage. If you want a video back, make a short (5–8 s), silent, **under 2 MB** loop without any personal logo, then ask a developer to add it back (see `docs/DECISIONS.md`, D4).

## 3. Real product photos
The 20 newer products use generated placeholder images. To replace one, go to **Admin → Products → Edit** and upload a JPG/PNG/WebP (4:3 ratio, about 1200×900, max 2 MB). It replaces the placeholder automatically.

## 4. Section / course
Set to **BSIT 3-2, Web Development** in `config/app.php` (`APP_COURSE`). Change it there if needed.

## 5. GitHub collaborators
The repo owner adds each member: GitHub repo → **Settings → Collaborators → Add people**. Each member accepts the email invite. See README → Contributing.

## 6. Hosting (InfinityFree)
Follow `docs/DEPLOYMENT.md`. You type the hosting password yourself, only in the InfinityFree pages, FileZilla and the server's `config/config.php`. After deploying:
- change the admin password (`/account.php?tab=security`);
- set the real support email (Admin → Settings).

## 7. Screenshots and Lighthouse
- Take the shots listed in `docs/SCREENSHOTS.md`.
- Run Chrome DevTools → **Lighthouse** on the home and products pages and add the scores to `docs/TEST_REPORT.md`. Lighthouse wasn't installed during development, so equivalent browser measurements were used.

## 8. Real product files (optional)
The downloadable ZIPs in `storage/downloads/` are small demo files. To sell real packs, upload each real ZIP (max 8 MB) in Admin → Products → Edit.

## 9. Presentation
Demo script and likely questions: `docs/PRESENTATION_GUIDE.md`.
