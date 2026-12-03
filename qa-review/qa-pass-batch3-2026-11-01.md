# QA pass: Batch 3 pages (2026-11-01)

Findings report only. I tested `http://localhost:8080` on branch `a-batch1-magnetix` at `0673e81`. I changed no theme code, content or database, and made no commits.

**Pages:** Guided Surgery, CBCT Scan Analysis, iSmile Clear Aligners, Mobile Lab Support, 3DDX AI Planning, Digital Design Services.

**Verdict:** the build is solid. All six pages match Figma within 8px of total height at 1440, and there are no console errors, failed requests, broken images or broken internal links. One item needs checking before launch (the sign-in link). The other real work is on phones and tablets: an accordion jump, some low-contrast text and heavy images.

**Severity:** **High** = can stop real users. **Medium** = visible or functional defect with a workaround. **Low** = polish.

**Evidence:** files named below are in `qa-review/screenshots/2026-11-01/`. Figma vs live slices are in `compare/`, and phone, tablet and 1024 sheets are in `tiles/`.

---

## High

**H1. The main sign-in button target returns HTTP 404 and loads very slowly (needs a real-browser check)**
- Pages: every "Start a case" style button that points at `https://3ddiagnostix.com/newconnect-ui/auth/sign-in`. That's five of the six pages (all except Mobile Lab), plus the Batch 2 pages.
- Steps: open that URL directly, as the button does.
- Expected: 200, and the sign-in form shows promptly.
- Actual: both curl and Chrome got HTTP 404. On the first of two Chrome visits, only the "Chat with us" button was on screen after about 21 seconds. On the second, the sign-in form appeared after about 25 seconds at most. So the page app does recover from the 404, but slowly and not reliably. `https://3ddiagnostix.com/newconnect-ui/` returned 200 in Chrome and redirected to the same form, though curl timed out on it after 40 seconds.
- Why it matters: this is the main conversion path, and I can only see it from this machine. The site's server may be slow rather than broken, so it needs one check in a normal browser. If the 404 is real, link to `/newconnect-ui/` or have the portal team fix the route. Search and link-checking tools will treat the 404 as a broken link either way.
- The URL comes from the `tools/seed-*.php` scripts, so changing it is one seed edit per page.

## Medium

**M1. Digital Design accordion throws the user up the page on phones**
- Steps: at 390, with the first item open, tap "Implant Planning, Guides & Full-arch Restorations".
- Expected: the tapped header stays in view and its panel opens below it.
- Actual: the open panel above collapses (up to about 1,000px tall on a phone), so the tapped header ends up above the screen. It moved from 278px to -483px from the top, and the next tap moved it from 300px to -726px. The user lands in the middle of the panel with no header.
- Fix direction: after opening, scroll the header back into view. The module is `template-parts/modules/cards/services-accordion.php`, which is native `<details name>`, so this needs a small script.
- The iSmile FAQ moves too (396px to 215px) but stays on screen, so it's fine.

**M2. Delivery band headings are hard to read on tablets and phones**
- Pages: Guided Surgery, AI Planning, Digital Design (the dark band with two glass cards).
- At 1440 the band is dark and these headings pass. At 768 and 390 the background lightens to mid-teal, and the blue and orange card headings drop below the 3:1 minimum for large text.
- Measured: "Digital Guide Design" 2.21 at 390 and 2.70 at 768, "Physical Surgical Guide" 2.88 at 768, "For Dental Laboratories" 2.96 at 768, "For Clinicians With In-Office Manufacturing" 2.70 at 390.
- Evidence: `tiles/guided-surgery-768-02.png`, `tiles/digital-design-768-01.png`. Keeping the band as dark as the 1440 version would fix all of them.

**M3. AI Planning: "Approve & Proceed" tile text sits on a bright photo**
- White text over the light part of the image. Heading contrast is 3.65 at 1440, but 2.24 at 768 (minimum 3:1). The description is 4.1–4.3 on average, with its worst areas around 2.7 (minimum 4.5).
- At 768 the tile is also narrow, so the text covers the brightest part of the photo. Evidence: `tiles/ai-planning-768-01.png`, middle column. A stronger dark gradient behind the text would fix it.

**M4. Tablet (768): content is squeezed into three narrow columns**
- Digital Design glass card: "For Clinicians With In-Office Manufacturing" stays at 32px and takes 5 lines. "Manufacturing" is 231px wide in a 206px column, so it runs through the card's padding almost to the border. Evidence: `dd-for-clinicians-768.png`.
- Digital Design "From Individual Products to Complete Digital Cases" and the "Why Work With…" grids on all six pages stay at 3 columns, about 120px of text per card. Long cards run to about 15 lines with empty space beside them. Evidence: `tiles/digital-design-768-02.png`.
- "Book a Fine-Tuning Session" wraps to two lines inside its pill on Guided Surgery.
- Two columns at this width would fix the grids. The card heading should step down to about 24px.

**M5. Tablet (768): side photos are cropped hard**
- Pages: Guided Surgery intro, AI Planning, Digital Design intro. The text and photo stay side by side, so the photo becomes a tall strip about 200px wide. On Guided Surgery only part of the dental model is visible.
- Evidence: `tiles/guided-surgery-768-01.png`, `tiles/ai-planning-768-01.png`. Stacking the photo below the text under about 900px would fix it.

**M6. Images aren't resized for phones**
- None of the Batch 3 images have a `srcset`, so a phone downloads the same full-size files as a desktop. Examples: the 2160px hero shown at 390, or `restoration.jpg` (1,269KB) shown at 358px.
- Page weight at 390: AI Planning 3.75MB, Digital Design 2.08MB, Mobile Lab 1.89MB, Guided Surgery 1.82MB, iSmile 1.49MB, CBCT 1.04MB.
- The largest files are `restoration.jpg` 1,269KB, `intro-1.jpg` 1,094KB, `less-time.jpg` 825KB, `service-area.jpg` 758KB, `validate.jpg` 606KB, `smile.jpg` 583KB, `intro-2.jpg` 581KB and `mobile-lab.jpg` 571KB.
- Fix direction: output WordPress responsive images (`srcset`/`sizes`) and convert to WebP. I'd expect that to cut image weight by more than half.

**M7. Pages scroll sideways below 346px wide (site-wide)**
- `.site-header__actions` runs to 346px, so at 320 every page scrolls sideways by 26px. 360 and up are fine. It's also what someone sees at 400% browser zoom on a 1280 screen (WCAG 1.4.10).
- This is the shared header, so it isn't new to Batch 3. It wasn't tested in earlier passes.

**M8. Brand colours fail contrast (follows Figma, needs a design decision)**
- White on the orange buttons: 2.95 (minimum 4.5 at 16px). This is the main button on every page.
- "STEP 1" labels and blue eyebrow tags on white: 2.98. "Deliver" on Mobile Lab: 2.60 at 48px (minimum 3).
- "Ideal For" and "Supported platforms include" on Guided Surgery: 2.54 at 11px, the smallest text on these pages.
- Blue finale cards: "STEP 6" about 3.0 and the tag pills about 3.0–3.5.
- iSmile hero accent "to a Better Smile": 3.12 at 1440, 2.47 at 768. I didn't get a clean reading of the same accent on the other five heroes.
- These match Figma, so I'm not calling them build bugs. If AA compliance matters, darkening the orange and blue slightly would clear most of them.

**M9. Still open from the 28 Oct pass, confirmed on Batch 3 pages**
- Old M1: clicking "Solutions" with a mouse closes the mega menu (`aria-expanded` was false after the click).
- Old L3: the mobile menu doesn't lock page scroll.

## Low

**L1. Differences from Figma at 1440**
- AI Planning step 4: the body text starts about 36px higher than Figma, leaving empty space at the bottom of the card.
- Mobile Lab final CTA: the heading breaks as "Ready to Bring the 3DDX / Workflow to Your Practice?". Figma has "…Workflow to Your / Practice?". The heading sits about 16px lower. Figma also shows "Schedule a Mobile Lab Visit" with square corners, unlike every other button, so the pill is probably right.
- Digital Design "Why" card: "Clinical & Restorative Understanding" wraps to two lines (one in Figma), pushing its text down about 30px.
- Route step cards hug their text, so some are shorter than Figma: Guided Surgery steps 3 and 4 by about 16–24px, iSmile step 2 by about 20px (3 lines of text against 4), CBCT steps 2 and 3 by about 10px. Positions on the wave still match.
- Digital Design card 2 ("Coordinated Case Design"): copy wraps one line shorter than Figma.
- Shared parts: footer link rows sit about 10px higher than Figma, and the header has a search icon that Figma doesn't show.

**L2. Forced line breaks stay on at phone width**
- AI Planning hero: "Human-" sits alone on a line. Digital Design hero: "to" sits alone. iSmile: "Workflow" alone. CBCT: "Analysis" alone.
- Batch 3 headings elsewhere hide these breaks below 1440, but these ones don't.

**L3. Missing spaces around forced breaks**
- Digital Design's closing heading has `aria-label="…With theRight Design"`, so a screen reader says "theRight".
- CBCT "AnalysisWorkflow" and iSmile "Workflowfor", "AlignerTreatment" and "iSmileWorkflow" read as one word in copied text and in search snippets. A space before each `<br>` fixes them.

**L4. Copy**
- iSmile step 4: "Digital Design :Receive" and "Complete Production : Let" have stray spaces around the colons. Figma has the same text, so it needs fixing in both.

**L5. CBCT step 4 card touches the end of its section at 768 and 390**
- There's no gap below the card, so its shadow is cut off in a straight line. Evidence: `cbct-step4-390.png`. The other pages avoid this because a finale card comes last.

**L6. Digital Design accordion on phones and for screen readers**
- The open item has its chevron beside the description, squeezing the text to about 200px, while closed items have it above the text.
- The five service names aren't headings, so the page outline jumps from "One Design Partner" straight to the next H2.

**L7. Narrow option tiles at 1024–1100**
- Guided Surgery and AI Planning step 5 tiles have 124–143px of text. It's readable, but tight. Evidence: `gs-delivery-tiles-1024.png`.

**L8. SEO polish**
- No `og:image` on any of the six pages, so shared links have no picture.
- Long titles: Guided Surgery 77 characters, CBCT 70, AI Planning 69, Mobile Lab 63 (about 60 is the guide).
- Long descriptions: Digital Design 174, Guided Surgery 171, AI Planning 167 (about 160 is the guide).
- No favicon `<link>` in the page head. `/favicon.ico` itself does load.

**L9. Menu**
- Labels don't match page names: "CT Scans Analysis" (page: CBCT Scan Analysis), "Clear aligners (I-SMILE)" (page: iSmile Clear Aligners), "Mobile Lab" (page: Mobile Lab Support).
- "Simple Cases" and "Complex Cases" under Guided Surgery still go to `#`. They could point at the case-complexity section of the new page.
- The breadcrumb "Solutions" isn't a link. There's no Solutions page for it to go to.

**L10. Smaller technical items**
- Collapsed iSmile FAQ answers stay readable to screen readers while marked closed. They're hidden by height only.
- The 341KB Inter font isn't preloaded.
- Images have no `width`/`height` attributes. It causes no visible shift today (see Passed).
- Local static files have no cache headers. Check this on the production server.

## Known items, not counted as new bugs
- Placeholder buttons to `#`: "Book a Fine-Tuning Session" (Guided Surgery ×2, AI Planning), "Schedule a DEMO", "Request Mobile Lab Support" ×2, "Schedule a Mobile Lab Visit", "Explore Design Services".
- iSmile FAQ answers 5 and 6 still say "Answer to be confirmed." These must be replaced before launch.
- Hero tags on AI Planning and Digital Design are built as glass pills, because Figma has white text on white.
- Second row of the AI Planning and Digital Design "Why" cards stays on the grid, as already agreed.

## Passed
- **Figma, total page height at 1440 (Figma/live):** Guided Surgery 10,315/10,320, CBCT 4,973/4,979, iSmile 8,622/8,625, Mobile Lab 4,830/4,831, AI Planning 9,274/9,282, Digital Design 9,179/9,177. Layout, images, colours and copy matched in every side-by-side slice, apart from L1.
- **Text weight:** white text on dark looks heavier live than in Figma exports. I read the Figma values (Inter Medium 16) and they match the build, so this is only how the two render text.
- **Console and network:** no errors or warnings, no failed requests, no broken images across 24 page loads (6 pages × 4 widths).
- **Links:** all 19 other unique URLs return 200. All six pages are in the desktop and mobile menus and in the sitemap.
- **Responsive:** no sideways scroll from 360 to 1920, and no text cut off. The clip detector's FAQ and accordion hits were closed panels, not bugs.
- **iSmile FAQ:** one item open at a time, every item closes, panel height fits the content, `aria-expanded` is correct, Enter and Space both work.
- **Digital Design accordion:** one item open at a time, Enter works on the keyboard, and there's a visible focus ring.
- **Accessibility basics:** one `h1` per page, no heading skips, no duplicate IDs, `lang` set, skip link, one `main`, and every content image has useful alt text or is decorative. Keyboard tabbing through each page's main content showed a focus ring on every stop.
- **Without JavaScript and with reduced motion:** all text stays visible.
- **Performance (local Docker, not production):** LCP 0.3–1.5s, CLS 0.015 or less, JS 16KB, CSS 36KB, 678–1,118 DOM nodes, no third-party requests.
- **SEO:** unique titles and descriptions, canonical, valid JSON-LD (WebPage, BreadcrumbList, WebSite), robots.txt fine.

## Not covered
- Real iPhone, iPad and Safari. Everything here is Chrome, with phone sizes emulated.
- A real screen reader. Accessibility checks were automated and by keyboard.
- Production performance, caching and compression.
- What the sign-in link does from a normal browser on another network (see H1).
- 1024 layouts got a measurement pass and spot checks, not a full visual review of every sheet.

## Rerun
Scripts are in `qa-review/`: `audit-b3.js`, `summ-b3.js`, `text-b3.js`, `interact-b3.js`, `links-b3.js`, `signin2-b3.js`, `contrast-b3.js`, `hero-contrast-b3.js`, `sbs-b3.js`, `evidence-b3.js`, `misc-b3.js`. Full-page shots are in `qa-review/shots-b3/`.
