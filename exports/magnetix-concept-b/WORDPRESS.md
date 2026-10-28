# MagnetiX™ concept B → WordPress

The page is built so it can become a page template the same way the current
"MagnetiX Redesign" template was (`template-magnetix-v2.php`):

- **One template** (e.g. `template-magnetix-b.php`) loops the existing
  `page_builder` rows and renders each through
  `template-parts/magnetix-b/{layout}.php`. No new ACF fields are needed and
  content is not re-entered; switching the page's template restores the old look.
- **Assets**: `css/style.css` → `assets/magnetix-b/style.css`,
  `js/main.js` → `assets/magnetix-b/main.js`, enqueued only on that template.
  The JS is dependency-free; each block only runs if its selector exists.
- **Header/footer**: the theme's own header and footer replace `.nav` / `.foot`.
- In the HTML, each `<section>` has `data-acf-layout` (its layout) and text
  has `data-field` (the sub field it comes from).

| # | Section | ACF layout | Fields used |
|---|---------|-----------|-------------|
| 1 | Hero with orb and floating product cards | `workflow_solution-hero` | breadcrumbs, heading_line_1/2, paragraphs[0], button, secondary_button, background video* |
| 2 | Scroll-lit statement | `workflow_solution-hero` | paragraphs[1..] |
| 3 | Numbers with toggles | derived | counts of steps / items / cards_workflow + step copy* |
| 4 | Deep-blue scroll story (01/04) | `workflow_steps` | badge, steps (title, description) |
| 5 | Pathway cards with accordions | `workflow_cards` | badge_workflow, heading_workflow, cards_workflow (product_name, workflow_title, theme, image, description, sections, button) |
| 6 | Validation checklist (toggles switch on) | `workflow_clinical-validation` | title, description, list_intro, items, image, quote, button |
| 7 | Light tunnel | `cards_cta-container` (no buttons) | title, subheading, description |
| 8 | Digital / physical switcher | `cards_delivery-options` | badge, heading, cards (title, description, points), bottom_image |
| 9 | Case-study deck | `cards_case-studies` | badge, heading, description, case_studies, highlights |
| 10 | Process line + before/after | `workflow_process_workflow_section` | intro_badge, title, steps, image_before, image_after |
| 11 | Glow video gallery + lightbox | `cards_video-hub` | heading, videos (thumbnail, duration_label, title, link) |
| 12 | Benefit rows (accordion) | `cards_solutions-grid-section-with-icon` | badge, title, cards (title, description) |
| 13 | Big type + final CTA | `cards_cta-container` (with buttons) | badge_text, title, description, buttons |

\* Needs one optional field if editors should control it: a hero video for the
orb / blue story, and the marquee phrase in section 13. Until then the
template can fall back to the MagnetiX video already in the Media Library.

Animations respect `prefers-reduced-motion` (everything shows in its final state).
