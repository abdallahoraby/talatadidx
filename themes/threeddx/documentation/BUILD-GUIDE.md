# 3DDX Theme — Build Guide

Filled in step by step as each piece is built. Not a spec written in advance — a record of what exists and how to work with it.

## Stack

- WordPress custom theme (no parent theme)
- Tailwind CSS + SCSS, compiled via `@wordpress/scripts` (`npm run start` / `npm run build`)
- ACF Pro — Options Pages, Flexible Content, Clone fields
- RankMath (lite config) — SEO, sitemap, schema, redirects
- Gravity Forms — contact / newsletter forms
- English only, no RTL

## Architecture

**One page template (`page.php`)** renders every page from a single ACF Flexible
Content field (`page_builder`). There is no per-page PHP template — all layout
comes from the modules an editor adds in the field.

**Layout naming convention:** `{group}_{module}`, e.g. `column_two-col`.
`inc/class-flexible-content.php` splits on the first underscore and loads
`template-parts/modules/{group}/{module}.php`. Keeping this convention is what
keeps the ACF layout picker grouped and the file structure predictable —
don't break the underscore convention when naming new layouts.

**The `page_builder` field itself** is registered in
`inc/class-acf-fields.php` (`register_page_builder_field`), attached to Pages.
It doesn't hardcode layouts — it globs `inc/acf-layouts/*.php`, `require`s
each, and merges whatever layout arrays they return. Adding a new module
group means adding one file to `inc/acf-layouts/` (see the README there for
the exact shape), not editing the field-group registration.

**Every Page uses this automatically** — `page.php` is the default template
for the `page` post type. It also carries a `Template Name: Page Builder`
header, so it shows up as an explicit, selectable option in wp-admin's
Template dropdown — but it's the same file either way, selected explicitly
or left on "Default template." This is deliberate: "one template" means
every page really does render through the same flexible-content loop.

**The "Add Section" picker is grouped by category**, one category per module
group (Hero, Column, ...), with that group's modules listed inside — set via
`'category'` on each layout (ACF Pro 6.3+). See `inc/acf-layouts/README.md`.

**Shared components** (buttons, badges, cards, tabs, accordion, timeline,
quote, stats, post cards) are ACF Clone fields, not per-module field
duplicates. When a new module needs a button/card/etc., clone the existing
component field group into it rather than re-declaring the fields.

**Header & Footer** are fully editable via Theme Settings (ACF Options Page),
not the WP Customizer. Field groups are registered in PHP
(`inc/class-acf-fields.php`) for version control, per project convention —
don't add fields only through the ACF admin UI without also committing them
to a local field group.

## Folder structure

```
inc/                        PHP classes (OOP, one concern per class)
  class-theme-setup.php      theme supports, nav menu locations
  class-assets.php            enqueues build/index.css + .js
  class-acf-options.php       registers Theme Settings + sub-pages
  class-acf-fields.php        local ACF field group registrations
  class-flexible-content.php  flexible-content -> template-part dispatcher
  template-tags.php           custom template tags (posted_on, social icons, ...)
  template-functions.php      body_class filter, etc.
template-parts/
  header/site-header.php
  footer/site-footer.php
  modules/{group}/{module}.php   one file per flexible-content layout
src/
  index.js                   build entry (imports scss + js)
  scss/
    main.scss                 @tailwind directives + partial imports
    base/_typography.scss     global type rules (Inter headings, Bebas Neue display)
    components/                one partial per shared component (added as built)
  js/
    main.js                   JS entry, imports component modules
    components/navigation.js   mobile nav toggle
acf-json/                    ACF local JSON sync (auto-populated by ACF)
tailwind.config.js            design tokens: colors, type scale, spacing, grid
```

## Design tokens (tailwind.config.js)

Colors, type scale, and grid breakpoints came from a Figma export screenshot.
**Every hex value needs a final check against Figma** — small-swatch text is
easy to mis-transcribe from an image, and this hasn't been verified pixel-for-
pixel yet.

Known gaps, pending source input:
- H1–H5 (Inter heading) exact font-size/line-height — currently placeholders in `tailwind.config.js`, only the Display (Bebas Neue) scale had explicit numbers in the design export.

Fonts are self-hosted (`src/fonts/`, `src/scss/base/_fonts.scss`): Bebas Neue
Regular (400) as a static woff2, Inter as a single **variable font** woff2
covering the full 100–900 weight range — lighter than loading separate
Light/Medium/Bold static files, and `font-weight: light/medium/bold` in
Tailwind just works across it. Both OFL-licensed, converted from the
`.ttf` sources with `fonttools`.

## SVG upload support

WordPress blocks SVG uploads by default (raw SVGs can carry `<script>`/
event-handler XSS payloads). `inc/class-svg-support.php` enables them with
server-side sanitization rather than just opening the MIME type:
- Only Administrators (`manage_options`) can upload SVGs.
- Every upload is parsed with `DOMDocument`/`DOMXPath` (no Composer
  dependency — Composer isn't available in this environment) and stripped
  of `<script>`, `<foreignObject>`, `<iframe>`, `<embed>`, `<object>`, all
  `on*` event-handler attributes, and `javascript:`/`data:` URIs before the
  file is saved. Files that aren't parseable as valid SVG XML are rejected
  outright.
- `wp_check_filetype_and_ext` is patched because WP's real-mime sniffing
  frequently misidentifies SVGs (they're plain XML text) and silently
  blocks the upload even with the mime allowed.
- Verified against a hand-crafted malicious payload (script tag, onload/
  onclick, `javascript:` href, iframe-in-foreignObject) — confirmed every
  vector is stripped and a clean SVG passes through unmodified.

## Shared components

**Button** (`inc/class-acf-fields.php:register_component_fields`) is the
first shared component field group, registered so it never displays
standalone — its `location` targets a post type key (`__component`) that
doesn't exist, which is the pattern for any future clone-only component
field group (badge, card, etc.). Rendered via `threeddx_button()` in
`inc/template-tags.php`, so every module that clones the Button field gets
identical markup/variants (primary/secondary/outline/text, optional arrow
icon) for free.

**Corner Rounding** (`group_component_section_settings`, field
`corner_rounding`) is the second shared component — a select field (None /
All corners / Top only / Bottom only), cloned with `display: seamless`
(not `group`, since it's a single field, not a set) into every module
built so far. `threeddx_corner_class()` in `inc/template-tags.php` maps
the value to Tailwind classes (`rounded-[32px] md:rounded-[40px]` for
all, `rounded-t-*`/`rounded-b-*` for top/bottom) — apply it to a module's
root `<section>` alongside `overflow-hidden` (required for the rounding to
actually clip the section's background/content). `column_text-media` and
`faq_accordion` already had all-corners rounding hardcoded before this
field existed, so their clone instances override `default_value` to
`'all'` to preserve current appearance; every other module defaults to
`'none'` (the shared field's own default) so adding this didn't visually
change anything until an editor opts in. **New modules going forward
should clone this field too** — see any existing `inc/acf-layouts/*.php`
file for the clone block to copy.

## Module groups built so far

- **hero** (`inc/acf-layouts/hero.php`) — `hero_banner` layout. Full-bleed
  image or self-hosted MP4 video background, dark gradient overlay, two-line
  heading (2nd line accent-colored), description, Button component. Has an
  `is_h1` toggle (default on) so it can render as `<h1>` when it's the first
  section on a page (SEO: one H1 per page) or `<h2>` when reused further down.
  Hero image uses `fetchpriority="high"` + eager loading since it's the
  Largest Contentful Paint element — don't lazy-load it.
- **column** (`inc/acf-layouts/column.php`) — `column_text-media` layout.
  Two-column card (text left, image/video right), inside the same rounded
  dark-card treatment as the footer (`mx-4 md:mx-8 rounded-[32px]`), with a
  blurred radial glow behind the media. `buttons` is a repeater cloning the
  Button component with `display: seamless` (empty `name`), so each row is
  a plain button — supports any number of buttons, not just one like the
  hero. Media is image-or-video, same pattern as the hero background.
- Blog card icons (calendar, person, arrow-diagonal) are the actual
  uploaded brand SVGs, not hand-drawn placeholders — inlined via
  `threeddx_icon( $name )` in `inc/template-tags.php` (same pattern as
  `threeddx_social_icon`), sized by wrapping in a fixed-size `<span>`
  since the SVG itself carries `h-full w-full`.
- **workflow** (`inc/acf-layouts/workflow.php`) — `workflow_hub` layout.
  Full-width badge/heading/description, then a 2-column row: main image
  with a floating white card overlapping its bottom-right corner (video +
  icon/title/description + button), and a steps list on the right with a
  per-step `highlighted` toggle controlling the left border color
  (`border-primary-500` vs `border-neutral-200`) — not assumed from index,
  since that broke in an earlier module.
  Video is click-to-play, no lightbox library: starts as poster + play
  button, clicking swaps in the real player (`src/js/components/
  inline-video.js`). Supports both self-hosted MP4 and YouTube/Vimeo via
  ACF's native `oembed` field type (`wp_oembed_get()` renders the actual
  iframe). This is a judgment call flagged to the user rather than
  confirmed against a spec — redirect if a lightbox/modal was actually
  wanted instead.
- **solutions** (`inc/acf-layouts/solutions.php`) — `solutions_ai` layout.
  Structurally similar to `workflow_hub` (2-column, image + floating card
  on the right) but different enough content it got its own module rather
  than being force-fit into workflow's fields: a **doctor profile block**
  (photo, name, role, decimal star rating, review-count label, checklist
  repeater, trust line, button) sits inline in the left column — not
  floating/overlapping like workflow's video card — and the right image's
  floating card shows **stats** (3-column, divided, bold number +
  optional unit) plus a **segmented progress bar** (30 `<span>` segments,
  no chart library — filled count computed from `progress_percent`).
  Button default label overridden to "Meet our expert" the same way the
  header's account button is (clone field's own default is generic).
  Checklist/stats repeaters use the robust fallback pattern (check actual
  row content, not `empty($array)`).
  `solutions_expandable` layout: a row of cards where hovering any card
  expands it (grayscale→color image, centered icon+title→bottom-aligned
  icon-in-circle+title+description+arrow-link) and collapses the rest;
  first card expanded by default. Implemented with almost no JS
  (`src/js/components/expandable-cards.js` only toggles a `data-active`
  attribute) — every visual change is driven by Tailwind's
  `data-[active=true]:` and named-group `group-data-[active=true]/card:`
  variants directly in the markup (verified these compile correctly with
  an isolated Tailwind build after initial grep-based checks gave false
  negatives — the escaped selectors like `.group-data-\[active\=true\]
  \/card\:grayscale-0` don't match naive bracket-containing grep patterns,
  which cost real debugging time here; check with a plain substring like
  `group-data` first next time). Reuses two existing carousel components
  rather than writing new ones: prev/next arrows (`data-carousel-*`, same
  JS as Cards: Carousel) and dot pagination (`data-post-carousel-*`, same
  JS as Blog: Latest Posts — genuinely generic despite the name). Card-row
  scroll position (dots) and per-card hover-expand state are intentionally
  independent — they represent different things and aren't synced.
- **testimonial** (`inc/acf-layouts/testimonial.php`) — `testimonial_carousel`
  layout. Two-tone quote (`quote_highlight` bold in `text-secondary-950`,
  `quote_rest` muted gray), per-testimonial 1-5 star rating (`star` icon in
  `threeddx_icon()`, colored via `text-warning-400`/`text-neutral-200`
  rather than two separate icon assets), and a two-row gallery: row 1 is
  the first 2 images (flex, image 1 right-aligned / image 2 left-aligned
  within their half), row 2 is whatever images remain (flex, centered). No
  CSS grid, no `object-cover`/aspect-ratio cropping — each `<img>` is
  `h-64 w-auto` (row 1) / `h-40 w-auto` (row 2), rendering at its own
  natural aspect ratio scaled to a shared row height rather than
  force-cropped into a uniform box. (Two earlier attempts used a CSS grid
  with a "2nd image is wide" assumption, then an explicit per-image
  square/wide field — both replaced once it was clear the actual
  requirement was natural, uncropped image proportions in a 2-then-3 flex
  layout, not a grid at all.)
  Reuses the exact same carousel markup/JS as Cards: Carousel
  (`data-carousel-track`/`-controls`/`-prev`/`-next`) rather than writing
  new JS — each testimonial is a full-width slide, so "scroll one card
  width" already means "scroll one slide." Prev/next controls only render
  when there's more than one testimonial.
- **blog** (`inc/acf-layouts/blog.php`) — `blog_latest` layout. Unlike
  every other module, this one is **not** manual ACF content — it runs a
  real `WP_Query` (post type `post`, optional category filter, admin-set
  count) so dates/authors/categories always match the actual blog and
  never drift out of sync with duplicated data. Card includes a category
  badge, a circular "view post" link (diagonal-arrow icon) over the
  featured image, date/author meta, and title — all linked to the real
  permalink. Carousel uses **dot pagination** instead of the prev/next
  arrows from Cards: Carousel — one dot per post, active dot tracked via
  `IntersectionObserver` (`src/js/components/post-carousel.js`), clicking a
  dot scrolls that card into view.
- **faq** (`inc/acf-layouts/faq.php`) — `faq_accordion` layout. Centered
  eyebrow + heading, a single-open-at-a-time accordion (`src/js/components/
  accordion.js` — plain JS, CSS grid-rows transition, no library), a
  `quick_links` row (small text links at the bottom of *this section only*
  — named to avoid confusion with the site's global footer, Theme Settings
  > Footer, which is unrelated), and an optional floating support-avatar
  bubble. `open_by_default` is per-row so editors control which question
  starts expanded (only one should be on). Dot-grid texture is a
  hand-written CSS class (`bg-dot-grid` in `src/scss/components/_faq.scss`),
  not a Tailwind utility — it's not content-scanned/purged since it's plain
  CSS. Both repeaters (`faqs`, `quick_links`) have a template-level PHP
  fallback to hardcoded dummy content, same pattern as
  `template-parts/footer/site-footer.php` — ACF's repeater `default_value`
  isn't reliable, don't depend on it alone for dummy content.
- **cards** (`inc/acf-layouts/cards.php`) — `cards_carousel` layout. Section
  heading/description, a horizontal scroll-snap card row (JS-scrolled via
  prev/next buttons, no slider library — `src/js/components/carousel.js`),
  and a CSS-only looping partner-logo marquee (`animate-marquee` in
  `tailwind.config.js`, respects `prefers-reduced-motion`). Each card row
  has a `card_type` (`background_only` / `image_title_button` /
  `image_title` / `stat`) that only gates which fields are *shown as
  relevant* in admin — every field (title, description, image, button,
  avatars, badge) is still combinable regardless of type, so e.g. an
  `image_title` card with the title left blank renders as image-only.
  `stat` adds a number + label + a purely decorative mini bar-chart
  repeater (height % + primary/secondary color per bar) — it's in the
  same repeater as the other 3 types since all 4 card looks sit in one
  carousel row together in the design, not a separate module.

## ACF Options Pages

`Theme Settings` (top-level) → `Header`, `Footer`, `General` sub-pages.
- **Footer** fields are built (heading, description, Gravity Forms newsletter
  form ID, contact info, social links repeater, link-columns repeater) —
  matches the shared footer design.
- **Header** fields are built: logo, utility bar (social links repeater +
  links repeater with an icon/label/url), account button (Button component
  clone). See "Header & mega menu" below for the full architecture.
- **General** is registered as an empty container, fields not yet added.

## Header & mega menu

The mega menu's **structure** (Solutions → categories → sub-links,
Company → ..., Learning Center → ...) is deliberately **not** ACF — it's a
native WP nav menu (Appearance > Menus, `primary` location), chosen over
nested ACF repeaters because WP already has a well-built hierarchical
drag-and-drop UI for exactly this, and 3 levels of nested repeaters would
be worse to maintain and reorder. ACF is layered on top only for what a
plain menu item can't hold:

- `inc/class-acf-fields.php:register_menu_item_fields()` — a field group
  (`description`, `featured_image`, `featured_link`) located on
  `nav_menu_item == primary`. Meaningful on category-level (2nd level)
  items; harmless if present but unused on a top-level item or a leaf
  sub-link.
- `inc/class-mega-menu.php` (`Threeddx_Mega_Menu::get_tree()`) reads the
  native menu via `wp_get_nav_menu_items()` and builds a nested tree
  (parent → children), attaching the ACF fields per item by ID. A standard
  `Walker_Nav_Menu` subclass doesn't fit here — the sidebar + switchable
  category panel layout needs the whole tree available up front, not a
  per-item recursive callback.
- `template-parts/header/mega-menu.php` renders that tree: top-level items
  with children get a dark (`bg-primary-950`) panel spanning the full
  header width — positioned `absolute inset-x-0` against the `<header
  class="relative">` in `site-header.php`, not the small nav `<li>` that
  triggers it, so `<li>`/`<ul>`/`<nav>` are deliberately left `position:
  static`. Contains a category sidebar (2nd level, orange heading in the
  content panel) and, per category, its sub-links (3rd level) + "Featured
  Product" card. A sidebar category's icon is `chevron-right` if it has
  sub-items, or `arrow-diagonal` if it doesn't (e.g. "Shop" — a direct
  link, not an expandable category, despite living at the same tree
  depth). Items with no children at all render as plain links.
- `src/js/components/mega-menu.js` — since the panel is full-width against
  a *different* ancestor than the trigger, pure CSS `group-hover` doesn't
  work here (first attempt used it, had to switch). Handles hover-intent
  open/close (150ms close delay so moving the mouse from trigger down into
  the panel doesn't close it), the active-tab highlight on the trigger
  while its panel is open, category switching inside an open panel, and
  darkening the whole `<header>` (`bg-transparent` → `bg-primary-950`,
  toggled by ID, `transition-colors` in `site-header.php`) whenever any
  panel is open, so the transparent nav row and the dark panel below read
  as one continuous block instead of two disconnected tones.
  **Only `bg-primary-500` is ever toggled** on trigger/category buttons —
  `text-white` is their permanent base color (present in both active and
  inactive states already), not a hover-only class. An earlier version
  toggled both on open/close, which stripped the text color entirely on
  close and left nav items unreadable against the dark hero — a real bug
  caught from a live screenshot, not something a build/lint check would
  catch, since nothing about it is a syntax or compile error.
  The category content panel is also `flex h-full items-center` now (was
  top-aligned) — the panel's flex row defaults to `align-items: stretch`,
  so a short category's content (e.g. 2 sub-links) was stretching to match
  a much taller sidebar and sitting at the top with a large empty gap
  below; centering it vertically within that stretched height looks
  intentional regardless of how much content a given category has.

**Dummy content, two different mechanisms:**
- `inc/class-menu-defaults.php` creates the actual "Primary" menu with the
  full Solutions/Company/Learning Center structure via
  `wp_update_nav_menu_item()`, if nothing is assigned to the `primary`
  location yet. Never overwrites an existing assignment. This is the
  "dummy content" for the menu *structure* itself, since ACF's
  `default_value` has no equivalent for native menu items — edit/rearrange
  it afterwards like any other menu.
- The Header options-page fields (utility bar, account button) use the
  same `default_value` + template-level fallback pattern as everywhere
  else. **Caught a live bug this way**: `utility_socials`/`utility_links`
  had been saved once with one blank-valued row each (an empty repeater
  row saved from wp-admin, not a truly-empty array), and the naive
  `empty($array)` fallback check — which works fine for footer/FAQ so far —
  didn't catch it, since the array had one (blank) element. Fixed by
  checking for actual content in the rows (loop + check a key field is
  non-empty), the same robust pattern already used in the FAQ module;
  worth applying everywhere a repeater fallback is added from now on.

**The header floats transparently over every page's first section**,
per explicit instruction — this is a global, unconditional site-wide rule,
not conditional on what that first section's background actually is:
- `page.php` now wraps the flexible-content loop in `<main id="primary"
  class="site-main">` (previously modules rendered with no common
  wrapper at all) specifically so "whichever module is first" can be
  targeted generically from CSS, without editing every module template.
- `src/scss/components/_header-overlay.scss` — plain CSS (not a Tailwind
  utility, since it needs to target "first child of `.site-main`"
  generically, not a class present in any given module's markup):
  `.site-main > :first-child { margin-top: -5rem; }`.
- `<header>` (`template-parts/header/site-header.php`) is `bg-transparent`
  with `relative z-30` so it stacks *above* the pulled-up section instead
  of being painted over by it (later DOM elements otherwise paint over
  earlier ones when negative margins create overlap). The utility bar
  above it is untouched (stays solid dark, not part of the overlay).
  Logo text, the top-level nav trigger/link text (`template-parts/header/
  mega-menu.php`), and the search/decorative-toggle icons are all
  `text-white` to stay legible over whatever's behind them.
- **Caveat, not yet resolved**: this assumes every page's first section
  has a dark/photo background the light header text reads against. A page
  whose first section is light-background (e.g. `workflow_hub`) will have
  an unreadable white-on-white header. No conditional logic exists yet to
  handle that case — flag it if a page like that is actually built.

## Still needed before this is a working site

- ACF Pro: installed and active.
- RankMath, Gravity Forms plugins — not yet confirmed installed.
- Mobile nav — the mega menu is desktop-only right now (hover-opened panels); no hamburger/mobile-collapsed version built yet.
- Featured Product images/links and category descriptions are unset on all menu items — the mega menu works structurally but every category's right-hand panel is currently just sub-links with no image/card until those ACF fields are filled in.
- Exact H1–H5 type scale figures
- Flexible-content modules: `hero` (banner) built; everything else, one group at a time as designs arrive
- Staging noindex / robots.txt handling, 301 redirect map (SEO checklist items not yet built)
