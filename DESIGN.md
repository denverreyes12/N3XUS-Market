---
name: N3XUS Market
description: Glassy "Frutiger Aero" storefront (light by default, with a matching night theme) for affordable digital creative assets
colors:
  # Light theme (default). Dark theme values are in assets/css/src/app.src.css (:root).
  void: "#e8f6ff"
  deep: "#d6ecfc"
  panel: "#ffffff"
  panel-2: "#f0f9ff"
  panel-3: "#e2f2fe"
  blue: "#0a7ae6"
  blue-hi: "#1a8cff"
  accent-text: "#0062cc"
  aqua: "#2aa6ff"
  leaf: "#5fd068"
  cyan: "#22e3ff"
  magenta: "#ff2f6d"
  violet: "#a855f7"
  ink: "#0a284a"
  ink-dim: "#305074"
  ink-faint: "#506c8c"
  success: "#0f8254"
  warning: "#a05e00"
  danger: "#c42424"
  info: "#0062cc"
  # Dark theme ("night sky")
  dark-void: "#030e22"
  dark-panel: "#0a1e3c"
  dark-blue: "#1a8cff"
  dark-accent-text: "#66c4ff"
  dark-ink: "#ecf6ff"
  star: "#ffc857"
  cat-graphics: "#00d4ff"
  cat-presets: "#8b9bff"
  cat-templates: "#ff5ea8"
  cat-video: "#ff4d6d"
  cat-audio: "#2ee6b0"
  cat-mockups: "#ffb347"
typography:
  display:
    fontFamily: "Planet Kosmos, Poppins, sans-serif"
    fontSize: "4.5rem"
    fontWeight: 400
    lineHeight: 1.05
    letterSpacing: "0.02em"
  headline:
    fontFamily: "Planet Kosmos, Poppins, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 400
    lineHeight: 1.15
    letterSpacing: "0.02em"
  title:
    fontFamily: "Poppins, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 600
    lineHeight: 1.3
  body:
    fontFamily: "Poppins, system-ui, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Intranet, ui-monospace, monospace"
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.2
    letterSpacing: "0.14em"
  price:
    fontFamily: "Intranet, ui-monospace, monospace"
    fontSize: "1.125rem"
    letterSpacing: "0.06em"
rounded:
  sm: "8px"
  md: "12px"
  lg: "16px"
  pill: "9999px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "20px"
  lg: "28px"
  section: "64px"
components:
  button-primary:
    backgroundColor: "{colors.blue}"
    textColor: "#ffffff"
    rounded: "{rounded.md}"
    padding: "10px 20px"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.blue-hi}"
  button-secondary:
    backgroundColor: "rgba(255,255,255,0.05)"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    height: "44px"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.ink-dim}"
    rounded: "{rounded.md}"
  input:
    backgroundColor: "rgba(5,7,12,0.6)"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "12px 16px"
    height: "48px"
  panel:
    backgroundColor: "{colors.panel}"
    rounded: "{rounded.lg}"
    padding: "28px"
  chip:
    backgroundColor: "rgba(255,255,255,0.03)"
    textColor: "{colors.ink-dim}"
    rounded: "{rounded.pill}"
    height: "40px"
  chip-active:
    backgroundColor: "rgba(61,107,217,0.2)"
    textColor: "#ffffff"
---

# N3XUS Market design system

Source of truth: `tailwind.config.js` (tokens) and `assets/css/src/app.src.css` (component classes). After any class change, rebuild with `tools\build-css.bat`; the compiled `assets/css/app.css` is committed so the host needs no build.

## Overview
Early-2000s optimism, "Frutiger Aero" style:
- sky gradients, frosted glass panels, glossy aqua buttons and floating bubbles;
- one azure blue (#1a8cff) as the brand accent, with aqua and leaf green as atmosphere;
- chrome display lettering (Planet Kosmos), a pixel-tech label face (Intranet), and Figma-style selection boxes as the signature motif.

**Two themes, one design.** Light (default) is a daylight sky. Dark is the same sky at night: deep navy to teal, with the same glass, gloss and bubbles. Components never fork per theme. Only the colour tokens change (`:root` = dark, `html[data-theme="light"]` = light), and the glass layer (section 4c of `app.src.css`) reads them.

The home and About pages carry the world at full volume:
- the animated SVG hero;
- 3D pop-out team cards;
- count-up stats.

Shopping, account and admin screens keep the palette but turn the volume down, so prices, status and actions read first.

## Colors
- **Void / deep / panel 1–3**: the tonal ladder for page, sections, cards, table headers and dropdowns. Elevation goes up by getting lighter, never by adding white borders on top of shadows.
- **Azure blue (#0a7ae6 light / #1a8cff dark)**: the only interactive accent, used for links, focus rings and selection. Primary buttons, the active chip/pill and step dots use the glossy **aqua** gradient (`--aqua`): light top, darker bottom, white inner highlight.
- **Cyan, violet**: atmosphere only (hero light, ring strokes). Never on text or controls.
- **Magenta (#ff003c)**: counters (cart badge, admin unread counts) and the active wishlist heart. Not for errors.
- **Status**: success, warning, danger, info. Each badge or alert uses a 10% tint, a 40% border and the full colour for text.
- **Category accents**: one hue per category for dots and icons; they label things, they never fill large areas.
- **Ink**: `ink` for headings and values, `ink-dim` for body, `ink-faint` for meta (all pass 4.5:1 on `panel`).

## Typography
- **Display (Planet Kosmos)**: H1/H2 headings on store pages only, tracking 0.02em. The hero title is the one place with a blue text glow.
- **Body (Poppins 300–600)**: all reading text, 15px base on desktop. Inputs are 16px on phones so iOS doesn't zoom, and 15px from `sm` up.
- **Tech label (Intranet, uppercase, 12px, 0.14em)**: nav pills, product tags, prices. This is the brand's pixel voice. It is never used for paragraphs, and nothing goes below 12px.
- Tables use tabular numerals; headings use `text-wrap: balance`, paragraphs `pretty`.

## Layout
- Container `max-w-site` (80rem) with 16/24/32px side padding.
- Sections are 64–96px apart; panels pad 20px on mobile and 28px from `sm` up.
- The product grid is `repeat(auto-fill, minmax(min(100%, 250px), 1fr))`.
- **Every responsive grid declares `grid-cols-1` as its base.** An implicit single column sizes to its longest unbreakable line, and a truncated description once made the home page 515px wide on a 375px phone.
- Fixed nav height is 72px; anchors use `scroll-padding-top`/`scroll-mt-28`.
- Breakpoints are Tailwind defaults. Tested at 375, 768, 1024 and 1280.
- **Admin**: a 260px sidebar (off-canvas below `lg`). Tables collapse into labelled stacked cards below 768px (`.table-cards`).

## Elevation & Depth
- `shadow-card` (0 12px 32px -12px black) for panels and dialogs.
- `shadow-lift` (blue, offset) for a hovered product card.
- `shadow-glow-blue` (offset 8px, soft) for the primary button only.
- These blue shadows are intentional to the world and always carry a downward offset. Zero-offset halos are not used anywhere except the hero headline text.
- Dialog backdrops are void at 72% with a 6px blur.
- Atmosphere layers (`.atmosphere-*`) sit at z −10 behind everything and never take pointer events.

## Shapes
- Radii: 8px (small buttons, pagination), 12px (buttons, inputs, alerts), 16px (panels, cards, dialogs), pill (chips, badges, nav pills).
- The **selection box** (`.transform-box` with four `.bb` handles) is the brand motif. It is used once per page at most: on the home page it frames the word "something" in the headline.

## Components
- **Buttons** `.btn` + `-primary | -secondary | -ghost | -danger`, sizes `-sm` (36px) / default (44px) / `-lg` (52px), plus `-icon` and `-block`. They press to scale 0.97. `data-loading="true"` dims them and blocks clicks.
- **Forms** `.field > .label + .input/.select/.textarea + .help/.field-error`:
  - Errors set `aria-invalid` and `aria-describedby` through `field_aria()`.
  - Optional fields carry `.optional`.
  - Password fields use `.input-group` with a show/hide toggle.
- **Feedback** `.alert-*` (inline, persistent), `.toast-*` (auto-dismiss, bottom-centre, `aria-live`), `.badge-*` (order/payment status), `.empty-state` (dashed panel with an icon, a heading, one sentence and an action), `.skeleton` (loading).
- **Navigation** `.site-nav` (it turns solid when scrolled), `.nav-pill`, `.nav-action`, `.dropdown`, `.mobile-menu` (native `<dialog>`), `.pagination`, `.chip` (category filters, `aria-current`).
- **Product card** `.product-card`:
  - The image is 4:3, with a category tag top-right.
  - The whole card is clickable through the title link's `::after`.
  - Actions sit above that overlay (z 2).
  - The hover lift is gated behind `(hover: hover)`.
- **Dialogs**: native `<dialog>` for the quick view (`.modal`), the cart (`.drawer`) and confirmations. Esc closes them and focus stays inside.
- **Admin**: `.admin-link` (`aria-current`), `.stat-card`, an SVG sales chart drawn by `admin.js`, and `.table-cards`.

## Motion
- Easing is `out-expo` (`cubic-bezier(0.16,1,0.3,1)`).
- Durations: 200ms for controls, 300–350ms for dialogs and drawers, 700ms for scroll reveals (`.reveal`, from 16px below and already visible without JS).
- The hero's dashed ring rotates slowly (120s). It is the only ambient loop.
- `prefers-reduced-motion` disables reveals, loops, particles and transitions.
- The custom cursor only appears on fine pointers.

## Do's and Don'ts
- **Do**:
  - Keep prices, the order status badge and the next action visible above the fold on product, cart, checkout and order pages.
  - Use `e()` for every value printed into HTML.
  - Rebuild the CSS after adding classes.
  - Give every grid a base column count.
- **Don't**:
  - Put cyan, violet or magenta on body text.
  - Add a second selection box to a page.
  - Use the Intranet face for sentences.
  - Stack a border and a wide shadow on the same small element.
  - Add eyebrow labels above headings.
  - Use hover-only affordances on touch.
  - Use any text under 12px.
