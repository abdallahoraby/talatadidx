# Photogrammetry page: Figma match (node 2846:24805)

Branch `a-photogrammetry-figma-match` (from `a-magnetix-figma-match`), commit `0bc8769`. Local only, not pushed.

Checked at 1440, 768 and 375. At 1440 the section heights now come out close to Figma: why 633 / 647, applications 618 / 616, GFMP 982 / 976, banner 198 / 198, compatible systems 870 / 868, options 1122 / 1137, video + watch-in-action 1435 / 1435, benefits 795 / 804, CTA 548 / 551.

## Fixes per section

1. **Hero** (`workflow/solution-hero.php`, shared): new opt-in ACF toggle "Larger First Paragraph" (`lead_large`) that shows the first line at 20px. It is off by default, so MagnetiX is unchanged. The "Learn more about photogrammetry kits" button now scrolls to Compatible Systems.
2. **Why Photogrammetry Matters** (`cards/feature-highlights.php`):
   - Layout: 588px column and a 633x528 video, pushed to the two ends and bottom-aligned. 40px gap from heading to cards, 16px between cards.
   - Heading: cyan-950 H2 at 48/1.2.
   - Cards: 20px padding, 16px radius, 1px cyan 30% border, 46px icon tile. Titles are bold 20 #1A1A1A with light 16 #666 text 4px below.
   - Removed an inline `<style>` that redefined `.mr-4` (as 4rem) and `.font-light` (forced to #666) for the whole page. That also fixes the GFMP step text colour (#4D4D4D).
   - Title-only cards, as on Chairside, keep a medium title.
3. **Clinical Applications** (`cards/clinical-applications.php`):
   - Panel: 64px padding, 32px radius, #BCE7FE border.
   - Heading block: standard pill, H2 and a medium 20 #4D4D4D lead.
   - List: "Applications" is bold 24, with Figma check rows (20px chip, 12px gap, 8px between rows).
   - Images: a 513px column with cropped frames at 513x254, 191x218 and 305x218. Each has a 16px radius and 1px border, and the bottom two have a shadow.
4. **GFMP Workflow** (`workflow/steps.php`, shared): heading lines can now carry their own colour markup. Plain lines keep MagnetiX's "first word cyan", so "Guided Full Mouth" is dark and "Photogrammetry" is cyan.
5. **Dental Summit banner**: shared module, already matched on MagnetiX. No change; it measures 1280x198.
6. **Compatible Systems** (`cards/systems-accordion.php`, `_systems-accordion.scss`, `systems-accordion.js`):
   - Header: standard pill and H2 (cyan + cyan-950), with Figma spacing of 40 / 24 / 44.
   - Cards: 24px radius and padding, a 3px 2px 7.5px shadow, a 46px chip, a 24x12 arrow, and a bold white title when open or a medium #1A1A1A title when closed.
   - Checklist: indented 62px, with #F2F2F2 chips.
   - Row: a 593px list beside an image that fills the rest of the row (458px tall, cropped). The JS no longer resizes the image frame.
   - Clinical Flexibility panel: #BCE7FE border, 40/54 padding, #333 text.
   - The section has `id="compatible-systems"`.
7. **Clinical & Production Options** (`cards/support-tiers.php`):
   - Panel: black base, 80px padding, 40px radius, no drop shadow.
   - Intro: 759px wide, centred, with a dark pill and a #E6E6E6 lead.
   - Grid: 1120px wide, two columns 32px apart.
   - Cards: the MagnetiX glass style (`.pw-card`), with 24/32 padding (tall card 32) and titles bold 24.
   - Card content: 16/24/40 spacing between groups, #35C3FC or #F2701D labels, and Figma check chips (cyan 14% / orange 18%).
8. **Proven in Clinical Practice** (`cards/video-showcase.php`):
   - Header: no pill; H2 in cyan-950 + cyan; a 1088px intro in medium 20 #4D4D4D with a blank line between paragraphs and the doctor's name in bold #333.
   - Video: 1280x602 with the 70x68 #DDF3FE play button restored.
9. **Watch Photogrammetry in Action** (same module):
   - Now 80px below the video (it had been 40).
   - Panel: 443px tall, 40px padding, 32px radius.
   - Thumbnail: 337x363 with a 4.2px white frame, the blue tint and a 51x50 play chip.
   - Text: a 390px column with the standard pill, H2 and lead.
   - On tablet the row now shrinks to fit (it overflowed at 768).
10. **Key Benefits**: shared module, already matched on MagnetiX. No change. Card 1 keeps the hover-only gradient; see below.
11. **Final CTA** (`cards/cta-container.php`, shared): new opt-in ACF toggle "Wide Title" (`wide`) that lets the title and description run up to 1054px, with 16px before the description, as in Figma. The title is now 2 lines instead of 3. It is off by default, so MagnetiX is unchanged.

## DB / content changes (page ID 337, "Photogrammetry"). Repeat these in wp-admin on other environments

1. Hero (Solution Hero): turn on **Larger First Paragraph**.
2. Hero: set the secondary button "Learn more about photogrammetry kits" URL to `#compatible-systems`.
3. GFMP Workflow (Steps): set **Heading Line 1** to `Guided Full Mouth <span class="text-primary-500">Photogrammetry</span>` and leave **Heading Line 2** empty.
4. Video Showcase: in the **Action description**, change "Shining 3D's" to "Shining 3D’s" (curly apostrophe, as in Figma).
5. Final CTA (CTA Container): turn on **Wide Title**.
6. Final CTA: set the primary button "Start a Photogrammetry Case" URL to `https://3ddiagnostix.com/newconnect-ui/auth/sign-in`.
7. Final CTA: set **Corner Rounding** to `None`. The module then falls back to its 32px radius, the same setting MagnetiX's closing CTA uses.

No images or icons were changed. The new fields (`lead_large`, `wide`) are registered in code and appear in wp-admin automatically.

## Not matched or left as is

- **Step / system numbers**: Figma uses Space Grotesk Bold. The theme has no Space Grotesk font, so they stay in Inter Bold (as on MagnetiX).
- **Key Benefits card 1**: Figma shows it with the active gradient. The shared module shows the gradient on hover only, which was a deliberate MagnetiX decision (comment in the template), so I kept it.
- **Hero height**: it measures 638 vs 663 in Figma, and the hero radius is 40px from 768px up (Figma 32). I kept the shared MagnetiX values; the difference may just come from how the top bar and overlaid header are counted.
- **GFMP step cards**: they keep MagnetiX's 13.3px shadow blur (the spec says 6.65).
- **Hero "Start a Photogrammetry Case" button**: its URL is still `#`. The spec only gives a link for the CTA button.
- **Proven in Clinical Practice video**: the spec gives no radius, so I used 32px to match the other media.
- **Why section**: 633 vs 647. The text wraps 1 line shorter than Figma in one card.
- **Chairside Assistance**: it shares the "Why" module. I checked it and it still looks right.
- **`workflow/cards.php`**: it had an uncommitted `sub-h` line-height change that I didn't make. I left it out of the commit.

## Follow-up: hero backdrop (commit `752e4c8`)

New opt-in hero toggle **Full-Bleed Backdrop** (`full_bleed`), turned on for Photogrammetry only (DB: `page_builder_0_full_bleed = 1`; in wp-admin: Hero > "Full-Bleed Backdrop" on). With it on:
- The top contact bar floats over the hero image as a glass strip (black 10%, 7.5px blur, 1px white 10% bottom line). It turns solid black again once the page scrolls. The hero now starts at the very top of the page, as in Figma.
- The image is full width, top-aligned, at 106.62% of the hero height. The load zoom now settles at 100% instead of staying at 108%.
- A #0A91B0 867x910 glow (365px blur) sits at 337/409, behind the text. It scales with the page at narrower widths.
- The breadcrumb starts 171px down (hero 665 vs 663 in Figma), and the bottom corners are 32px.

MagnetiX and the other solution pages are unchanged.

## Shareable HTML

`photogrammetry-review/photogrammetry.html` (about 3.2 MB, self-contained; not committed). The build script is `photogrammetry-review/build-share.js`.

## Clinical Flexibility panel: Figma wave background (commit b412771)

The panel under "Compatible Systems & Workflow Integration" had the wrong background: a stretched 1226x810 "Case Studies Section" image. Figma (node 4306:18388, panel 4997:8929) uses a dotted-wave image (1798x571). It spans the full width from the top edge and is blended plus-lighter over the #F0F9FF panel (1px #BCE7FE border, 32px radius).

- Code: a new opt-in toggle on the Systems Accordion layout, **Bottom Panel: Figma Wave Background** (`bottom_bg_wave`, off by default), draws the background image that way.
- DB-only (page 337). Repeat these in wp-admin on other environments:
  1. Upload `photogrammetry-review/figma/guides-wave-0c656.png` (saved locally as media 857, "Photogrammetry Clinical Flexibility wave").
  2. Photogrammetry page > Systems Accordion > **Bottom Panel: Background**: select that image. It was media 826.
  3. Turn on **Bottom Panel: Figma Wave Background**.
- Backup of page 337's meta from before this change: `photogrammetry-review/pre-wave-337-postmeta.sql`.
- Checked at 1440: the panel is 1280x214, the same as the Figma render (`photogrammetry-review/figma-clinical-flexibility.png` vs `clinical-flexibility-1440.png`).
