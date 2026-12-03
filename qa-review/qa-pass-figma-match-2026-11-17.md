# Figma match QA pass, 2026-11-17

Scope: Home ("Home (Final)" 7974:42661), Batch 1 (6 pages), Batch 2 (6 pages), Batch 3 (6 pages), Batch 4 done pages (Equipment Hub, Scanning, Guided Surgery Kits, AOX Kit, 3D Printing). 24 pages. Figma file "3DDX - Final Version", page "✅ Final Screens".

Findings only. Nothing in the theme was changed. Branch a-batch1-magnetix, local Docker site.

Not flagged (agreed decisions): feature-highlight columns 50/50; Temporary Restorations intro is a video with the Figma photo as poster; Batch 4 Lorem ipsum and Shop buttons to #; header search icon; repeated components unified to the Batch 1/2 version (benefit cards, event banner, pathways panel); Chrome vs Figma font rendering (±1-2px line boxes).

## How it was checked

| Check | Tool | Result |
|---|---|---|
| Spec values (font, size, weight, colour, padding, borders, box sizes) at 1440 | `node qa-review/figma-check.js` (figma-spec.json, 396 checks) | **396 / 396 pass**, every font renders as declared |
| Section-by-section pixel diff at 1440 | `qa-review/pixel/pixel-diff.js` against fresh full-height Figma renders | see table below |
| Text run by text run (content, family, size, weight, line height, letter spacing, colour, x, vertical jumps) | `live-text.js` + read-only `use_figma` comparison on every frame | issues listed per page |
| (coverage note) | | The run-by-run text check ran on 20 pages. Night Guards, Veneers, Removables and Guided Surgery were covered by the spec check and pixel diff only (they were text-clean on 2026-11-04 and their sections are within ~10px, except L-1). |
| Layout at 390 and 768 | new crawl: horizontal overflow, clipped text, text under 12px, tap targets, squeezed columns | issues listed per page |

Two things changed since the last pass and matter for this report:

1. **Three Figma frames were edited after the pages were built**: MagnetiX (12699 → 12289px), Photogrammetry (9234 → 8966px) and Crowns & Bridges (9962 → 9739px). The stored renders in `qa-review/pixel/figma/` are the old versions for these three, so `pixel-diff.js` reported them as matching. Against today's Figma they do not (H-2 to H-4).
2. The stored Figma renders for Home and the six Batch 3 pages were capped at 4096px, so those pages were never pixel-diffed past the first screen. I re-rendered them full height for this pass (renders not saved over the repo copies).

## Page summary (1440)

| Page | Figma h | Live h | Drift | Status |
|---|---|---|---|---|
| Home | 11391 | 10593 | **-798** | Section missing + content differences (H-1, M-1, M-2) |
| All-on-X | 4224 | 4223 | -1 | Clean |
| MagnetiX | 12289 | 12754 | **+465** | Figma redesign of "Four Steps" not built (H-2) |
| Photogrammetry | 8966 | 9187 | **+221** | Figma redesign of GFMP steps not built (H-3) |
| Temporary Restorations | 7843 | 7846 | +3 | Clean |
| Final Restorations | 7889 | 7901 | +12 | Low items only |
| Chairside | 5291 | 5301 | +10 | Low items only |
| Restorative hub | 4386 | 4385 | -1 | Clean |
| Crowns & Bridges | 9739 | 9956 | **+217** | Figma redesign of Materials not built (H-4) |
| Implant-Supported | 11372 | 11391 | +19 | Low items only |
| Night Guards | 7452 | 7463 | +11 | Low items only |
| Veneers | 8928 | 8960 | +32 | Benefits section +25 (L-1) |
| Removables | 8457 | 8468 | +11 | Low items only |
| Guided Surgery | 10315 | 10325 | +10 | Clean at 1440 |
| CBCT | 4973 | 4981 | +8 | Clean |
| iSmile | 8622 | 8626 | +4 | FAQ eyebrow font (L-3) |
| Mobile Lab | 4808 | 4832 | +24 | Small spacing (M-4) |
| AI Planning | 9540 | 9226 | **-314** | "Expert Support" built from a different design (H-5) |
| Digital Design | 9121 | 9121 | 0 | Clean |
| Equipment Hub | 3290 | 3289 | -1 | Clean |
| Scanning Solutions | 4963 | 4965 | +2 | Clean at 1440; 768 issue (M-6) |
| Guided Surgery Kits | 5251 | 5250 | -1 | Clean |
| AOX Kit | 8608 | 8608 | 0 | Clean |
| 3D Printing | 7078 | 7076 | -2 | Clean at 1440; 768 issue (M-5) |

"Clean" = every section within about 3px of Figma, and the text checker found no font, size, weight, colour or content difference.

## High

**H-1. Home: "Our solutions, your success." section is missing.**
Figma has a section at y 3986 between "What we do" and "Ways to Work with Us": heading "Our solutions, / your success." (second line blue), intro "Discover how our solutions brought surgical and restorative success to our users.", and two before/after compare sliders captioned "Full-Arch Restoration" and "Guided Implant Surgery". The live page goes straight from "What we do" to "Ways to Work with Us". This accounts for about 800px of the -798px drift.
Evidence: `screenshots/2026-11-17/home-solutions-missing.jpg` (Figma left, live right).

**H-2. MagnetiX: "Four Steps One Connected System" no longer matches Figma (+413px).**
Figma (updated) is a 718px section: photo on the left, and on the right a fixed-height card list showing steps 01-03 with step 02 highlighted (the list is clipped/scrolls, step 04 is below the fold). Live is 1131px tall with all four step cards stacked next to a sticky photo. Other MagnetiX sections are within 3-20px (Real Cases +11, Watch/Planning/Learn More block +20, Key Benefits +9).
Evidence: `screenshots/2026-11-17/magnetix-four-steps.jpg`.

**H-3. Photogrammetry: "Guided Full Mouth Photogrammetry" steps no longer match Figma (+253px).**
Same Figma change as H-2: fixed-height (708px section) photo + clipped step list showing 01-03; live stacks all four steps (961px). Also "Why Photogrammetry Matters" is 14px shorter than Figma (633 vs 647), "Choose the Level of Support" 15px shorter (1122 vs 1137), Key Benefits 9px shorter (795 vs 804).
Evidence: `screenshots/2026-11-17/photogrammetry-gfmp-steps.jpg`.

**H-4. Crowns & Bridges: "The Right Material for the Right Case" no longer matches Figma (+228px).**
Figma (updated) is 818px: photo left, material cards (Zirconia, E.max, PMMA) in a fixed-height column with PMMA cut off at the bottom. Live is 1046px with all three cards plus the closing note fully shown. Rest of the page is within ±12px.
Evidence: `screenshots/2026-11-17/crowns-materials.jpg`.

**H-5. AI Planning: "Expert Support When You Need It." is a different design (-286px).**
Figma: four small white option cards in one row (1 Approve & Proceed, 2 Modify The Plan, 3 Request Plan Optimization, 4 Book a Live Fine-Tune Session; titles 20px Inter Bold #032B3C, body 16px #3B3B3B), then a large video/photo panel with a play button, then a centred "Book a Fine-Tuning Session" button.
Live: a 2×2 photo bento (Approve & Proceed as a 32px white-on-photo card, Modify The Plan 24px, Request Plan Optimization 24px, dark "Book a Live Fine-Tune Session" card with the button inside), no video panel. Section is 1262 vs Figma 1548.
Evidence: `screenshots/2026-11-17/ai-planning-expert-support.jpg`.

H-2, H-3 and H-4 look like one new Figma pattern (scrollable step list next to a photo). Worth confirming with the designer whether it is meant to scroll inside the box, or whether the clipping is just how the frame was drawn.

## Medium

**M-1. Home, About 3DDX: extra copy and button not in Figma.**
Live adds a block under the three paragraphs: "Visuals chain: Key Products Journey" + "3D Conversions → Surgical Guides → 3DDX Kit™ → Restorations → ... → 3DDX AI™" and an orange "Learn More" button. Figma ends after "...accurate and reliable digital dental solutions." with no button. The text column also starts about 50px higher and the 20+ / 500k+ stats sit about 50px lower than Figma.
Evidence: `screenshots/2026-11-17/home-about-copy.jpg`.

**M-2. Home, event banner is scaled up compared with Figma.**
Figma (Home): "Health & Wellness" 42px / line height 58.8, "Innovation Summit 2026" 26px / 36.4 (spacing 3.64), "22-23 of October" 32px / 44.8, text at x 145; speaker block at x 1038 ("Special Guest Speaker" 16/22.4, "Sarah Chen" 37/40).
Live: 49.5 / 69.3, 33 / 46.2 (spacing 4.62), 39.19 / 54.9, text at x 148; speaker block at x 1070 (16.5/23.1 and 38.16/41.3). Section is 204px vs 198px elsewhere. Under the unify rule this banner should match the Batch 1/2 one (48 / 32 / 38, 198px); right now it matches neither.
Evidence: `screenshots/2026-11-17/home-event-banner.jpg`.

**M-3. Home, smaller text differences.**
- "Frequently asked" eyebrow: Figma font is Gotham Bold 14px, live is Inter Bold 14px (Gotham is not loaded on the site; same on iSmile, see L-3).
- "View all FAQs" button: line height 19px live vs 22.4px Figma.
- "Webinars", "Videos", "Case Studies" panel titles sit 4-8px left of Figma (x 779/991/1204 vs 771/987/1199).
- "Choose Your Delivery Path" columns: "Digital Design" title x 363 vs 354, "Complete production" x 873 vs 880.
- Hero "Get Started" button x 1094 vs 1090.
- Hero background: Figma shows the dark video still; live renders light blue until the video plays (only visible with video off, check the poster image).

**M-4. Mobile Lab: page 24px taller than Figma.**
Section 2 ("Mobile Lab for Same-Day Full-Arch Restorations") runs about 24px taller, and in the closing CTA the buttons sit 14px lower than Figma ("Request Mobile Lab Support" y +14, x 584 → 589 centre). Text styles all match.
Evidence: `screenshots/2026-11-17/mobile-lab-overview.jpg`.

**M-5. 3D Printing at 768: support grid and Shining 3D rows are squeezed.**
- "More Than Printing Equipment": four photo cards stay in four columns, so the text column is 88px wide. "Equipment Setup" breaks inside the word ("Equipmen / t"), "Training & Onboarding", "Digital Design Services" and "After-Sales Technical Support" overflow their boxes, and the descriptions run one or two words per line.
- Shining 3D product rows: product cards are cut off ("Accu / L4D", "Prod / Name").
Evidence: `screenshots/2026-11-17/3d-printing-768.jpg`.

**M-6. Scanning at 768: MetiSmile "Key Capabilities" overflows.**
Three columns stay side by side; "Patient Communication" and its text run past the right edge of the dark band and are clipped. "3D Facial Capture" description is 125px wide.
Evidence: `screenshots/2026-11-17/scanning-768.jpg`.

**M-7. Home at 768: several squeezed blocks.**
- "Keep the Conversation Going": "Webinars", "Videos", "Case Studies" titles are wider than their panels (clipped), and the intro paragraph next to the heading is 88px wide.
- "Ways to Work with Us": the four step descriptions are 132px wide (6-14 words per column, very tall).
- Testimonials: side cards' names/places are clipped by the section edge (the carousel peeks; check it is intended).
- "Human Element of 3DDX" heading wraps one word per line.
Evidence: `screenshots/2026-11-17/home-768.jpg`.

**M-8. Other 768 overflows (headings wider than their box).**
- Guided Surgery Kits, "Designed Around the Demands...": "Organized Instrumentation" and "Same Kit, Multiple Compatibility Options".
- AOX Kit, Component Explorer: "Horizontal Implant Scanbodies" tab title; description column 96px wide.
- Digital Design, "Keep Production In-House": "For Clinicians With In-Office Manufacturing".
- MagnetiX, "Real Cases": case study card descriptions are 116px wide; "Every MagnetiX Case" quote is 135px wide.

## Low

**L-1. Veneers: Key Benefits section is 737px vs 712px in Figma (+25).** This is the unified Batch 1/2 benefits grid (Figma draws this section at 712-772px across pages), so it may be accepted under the unify rule. Same component: Crowns Figma 772 vs live 760 (-12), Night Guards 734 vs 737, Removables 728 vs 737, Implant 722 vs 737.

**L-2. Crowns & Bridges: step 3 "Design Validation" sits 26px higher than Figma inside the workflow, and the "Two Ways" buttons 23px lower** (section totals match within 3px).

**L-3. iSmile: "Frequently asked" eyebrow uses Inter, Figma uses Gotham Bold 14px** (same as Home). Gotham is not available as a web font in the theme.

**L-4. Chairside: Key Benefits eyebrow 15px lower than Figma relative to the event banner above it.**

**L-5. Final Restorations "Support When You Need It": the "why passive fit matters for implant bridge" link run is Inter Light white**, while Figma sets the whole paragraph in one style (Inter Medium #E6E6E6). Check whether the link styling is intended.

**L-6. 3D Printing, SprintRay section: "3D Printers", "Post-Processing", "Resins" titles sit 11-12px higher than Figma relative to the text above** (text box vs line box; section heights match).

**L-7. CTA buttons 4-5px right of Figma centre** on Guided Surgery Kits ("Shop 3DDX Kits" 562 → 566), 3D Printing (645 → 650), Scanning (595 → 599), CBCT (618 → 622), AI Planning (562 → 567), Crowns (568 → 573), MagnetiX (583 → 589). The button groups are 1-2px wider live (arrow icon spacing).

**L-8. Small text at 390/768.**
- Guided Surgery, "Choose the Level of Support": "Ideal For" / "Supported platforms include" labels are 11px at 390 and 768.
- Final Restorations, "Support When You Need It" diagram: labels 10-10.5px at 768, "3DDX" 10-11px.

**L-9. Tap targets at 390 (accessibility, not Figma).** Footer links are 20px tall, breadcrumb links 24px, scanning "Shop Aoralscan..." links 24px, 3D Printing support links 24px. Recommended minimum is 24-44px.

## Checked and not a problem

- Text checker hits on breadcrumbs ("Home" matched to the footer), title segments split by `<span>`, closed FAQ answers, hidden Component Explorer tabs, and offscreen carousel slides are matcher noise, not differences.
- Accordion panels reported as "clipped" at 390 (Implant, Veneers, Removables) are closed accordions.
- Home testimonials: side cards are scaled with CSS transform, so their computed font sizes read larger than Figma, but they render the same size.
- No horizontal page scroll on any page at 390 or 768.

## Rerun

```
node qa-review/figma-check.js
node qa-review/pixel/pixel-diff.js <key>
NO_CHROME=1 node qa-review/pixel/live-text.js <key>
```

Before rerunning pixel-diff, refresh `qa-review/pixel/figma/` for home-final, the six Batch 3 pages (currently capped at 4096px) and magnetix, photogrammetry, crowns-bridges (out of date). Use Figma get_screenshot with maxDimension at least the frame height.

Evidence images: `qa-review/screenshots/2026-11-17/` (Figma left, live right unless the name ends in -768).

## Fix status (same day, commits 79ace3a..4fe83f1 on a-batch1-magnetix, not pushed)

| Item | Status |
|---|---|
| H-1 Home "Our solutions" band | Fixed: new Compare: Before & After Cards module (sliders, Figma before images in greyscale). Home now 11397 vs 11392 (+5). |
| H-2 / H-3 / H-4 MagnetiX, Photogrammetry, Crowns step lists | Fixed: Workflow Steps "Scroll Cards Inside the Section" option. Sections 720/710/820 vs Figma 718/708/818. |
| H-5 AI Planning Expert Support | Fixed: new Columns: Numbered Cards + Video module from Figma 9517:10533 (the old bento is hidden in Figma). Section 1584 = Figma. Hero workflow chips removed (not in Figma). |
| M-1 Home About | Fixed: extra copy and button removed; copy 715 at x 60, centred on the stats; section 1990 = Figma. |
| M-2 Home event banner | Fixed: shared 1280 layout at 1:1 (48/32/38, 198px). |
| M-3 Home small items | Fixed: resources panels 683/208 with 4px gaps, delivery options 504 with 64 gap. Not changed: "View all FAQs" (button box already 55px as Figma), hero button x (font rendering, 1-3px), Gotham eyebrow (font not available on the site, stays Inter). |
| M-4 Mobile Lab | Fixed: hero "Service Area: Available Nationwide" (Figma copy); page within 2px. |
| M-5..M-8 768 layouts | Fixed: support grid 2 columns, Shining 3D rows / Component Explorer / MetiSmile capabilities stack below 1024, case studies 2 columns, delivery card titles 26px, Home headings stack, steps 2x2, panel strips full width. |
| L-1 benefits grid heights | Kept: unified Batch 1/2 benefits grid (Aia's unify rule). |
| L-2 Crowns step offsets | Kept: route rows unified at 400px (Crowns row 1 is 424 in Figma), decided 2026-11-04. |
| L-3 Gotham | Kept as Inter (no Gotham web font). |
| L-4 Chairside | Fixed with the workflow card title line box: sections within 5px. |
| L-5 Final Restorations link run | Not a mismatch: Figma also sets that phrase in Inter Light white. |
| L-6 / L-7 | Checker artifacts (text box vs glyph box, centred fixed-width Figma text). |
| L-8 small text | Final Restorations service labels now never below 11/12px. Guided Surgery "Ideal For" stays 11px (Figma size). |
| L-9 tap targets | Fixed on phones: footer and breadcrumb links get a 40-44px invisible hit area. |

Residual known drift: MagnetiX +52px (pathways +8, real cases +11, video/learn-more block +20, benefits +9) and Photogrammetry -30px (why -14, support -15, benefits -9), the long-standing few-px items from earlier passes.
Spec check: 413/414 then 23/23 on Home after a tolerance fix (figma-spec.json now has 16 more checks for the fixed sections).
