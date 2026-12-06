# PRODUCT.md — N3XUS Market

> Written from the project brief, not from a team interview. Lines marked *(assumption)* are our best reading of the brief; the team can correct them.

## What it is
N3XUS Market is a web store for digital creative assets: Lightroom presets and LUTs, Photoshop/Canva templates, VHS and film overlays, Premiere transitions, sound effects, mockups and vector graphics. Customers browse, add packs to a cart, pay by GCash, Maya, card or bank transfer (entering a payment reference), and download their files once an admin verifies the payment.

It is the final project of **Group 1, BSIT 3-2, Web Development**. It runs on free PHP shared hosting (InfinityFree): plain PHP 8 + MySQL, no Node at runtime.

## Who uses it
| User | Scene | What success looks like |
|---|---|---|
| Student designer / editor | On a phone between classes, or on a laptop at night while editing an org pubmat or school film | Finds a fitting pack in under a minute, understands the price in pesos and the license, and pays with GCash |
| Freelancer / small creator | On a laptop, comparing packs for a client job | Sees exactly what's inside a pack (file count, size, format, preview) before buying |
| Store admin (the team) | On a laptop, checking new orders | Verifies a payment reference, marks it paid, answers inquiries, and adds products without touching code |

## Surfaces and modes
- **Storefront home, About**: Persuade. Brand-forward, the Y2K/cyber world at full strength.
- **Catalog, product page, cart, checkout, account, orders**: Operate. The world stays, but clarity comes first: price, contents, status and next action are always obvious.
- **FAQ, License, Support**: Read.
- **Admin panel**: Operate. Dense, quiet, consistent tables and forms; brand only in accents.

## Brand personality
Night-mode creative studio: confident, a little loud, early-2000s tech nostalgia (chrome type, Figma selection boxes, scanlines), but never at the cost of trust at checkout. *(assumption)*

## Product truths (never contradict these in UI copy)
- Prices are in Philippine pesos (₱); demo packs cost ₱69–₱249.
- Payment is manual: an admin checks the reference. Orders start as **Pending** and downloads unlock at **Paid/Completed**.
- No real payment gateway is connected; the payment form is for the class demo.
- Products are sample packs made for the class; the files are placeholder zips until the team adds real ones.

## Hard constraints
- Must run on plain PHP 8 shared hosting; the compiled `assets/css/app.css` is committed, so there is no build step on the host.
- Never remove a feature the professor's checklist requires (accounts, cart, checkout, orders, downloads, reviews, wishlist, inquiries, full admin CRUD, reports).
- Accessibility floor: WCAG 2.1 AA contrast, keyboard access, visible focus, 44px touch targets, respects reduced motion.
