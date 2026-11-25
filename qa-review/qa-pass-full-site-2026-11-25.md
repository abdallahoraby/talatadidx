# Full-site QA pass — 2026-11-25

All 38 pages in `figma-spec.json` (Figma file "3DDX - Final Version", page "✅ Final Screens"), local Docker site at `http://localhost:8080`.

## What was checked and how

| Check | Tool | Result |
|---|---|---|
| PHP warnings/notices in the HTML and in the container log, uncaught JS errors, console errors, failed requests | `node qa-review/site-crawl.js` (1440, 768, 390) + `docker logs` | **None.** One aborted request: the SprintRay autoplay video on 3D Printing (Chrome cancels the preload when the page changes; plays fine). |
| Broken images (`<img>` and inline CSS backgrounds) | `site-crawl.js` | **None** on any page or width. |
| Horizontal overflow | `site-crawl.js` | **None** at 1440, 768 or 390. |
| Every link and button | `site-crawl.js` (writes `site-crawl.json`) + Figma prototype links (read with use_figma) | All internal URLs answer 200. "#" links fixed where Figma has a target, see below. |
| Text content vs Figma | every visible Figma text layer (4,100 layers) hashed in Figma (`pixel/figma-text-hash.tpl.js`) and looked up in the live page text (`pixel/text-dump.js` + `pixel/text-hash-compare.js`) | 19 layers not found; 5 were real copy differences (fixed), the rest are expected (see below). |
| Computed styles vs Figma spec | `node qa-review/figma-check.js` | **596 / 596 pass.** |
| Pixel / section position at 1440 | `pixel/pixel-diff.js <key>` for all pages, `pixel/heading-drift.js` to find which section adds height | Table below. |

## Fixed in this pass

Content and links are changed by `tools/fix-site-qa-2026-11-25.php` (idempotent; re-run it after reseeding any of these pages, because the seed scripts only carry the text fixes, not the links).

**Text (now matches Figma)**
- Mobile Lab, "Mobile Support Where You Need It": "available for practices **nationwide**." (was "within approximately a 5-hour driving distance from our Boston, MA laboratory"). Seed updated.
- Home (Final), "Our solutions, your success" description ends with a full stop like Figma. Seed updated.
- Crowns & Bridges, Anterior Bridges card: "PMMA, E.max, and Zirconia" without the trailing full stop (Figma). Seed updated.
- FAQ hero breadcrumb uses "›" (Figma "Home › FAQ"). Seed updated.

**Links that went to "#" or to a missing anchor** (targets from the Figma prototype; "Start a … Case" buttons use the 3DDX Connect sign-in like every other case button on the site)
- Home: hero "Get Started" → Contact Us and "Learn More" → Company (they pointed at `#what-we-do` / `#ways-to-work`, which don't exist); "Explore Restorations" → Restorative Solutions; "Start your AI plan" → AI Planning; "Connect with us" → Contact Us; "View all FAQs" → FAQ; Resources "Learn More" → Education Hub.
- MagnetiX: "Start a Full-Arch Case" → Connect; "Book a Fine-Tuning Session", "Schedule An Induction Session" → Contact Us; "Explore Photogrammetry Workflows" → Photogrammetry.
- Photogrammetry: "Start a Photogrammetry Case" → Connect; "Pre-schedule Photogrammetery Design Services" → Contact Us.
- Crowns, Implant-Supported, Night Guards, Veneers, Removables: "Request Digital Design Service(s)", "Schedule a restorative design review session" → Contact Us; "Explore Digital Design Services" → Digital Design Services.
- Chairside: "Book Elite IPG Support", "Request Chairside Assistance" → Contact Us. Guided Surgery and AI Planning: "Book a Fine-Tuning Session" → Contact Us.
- Mobile Lab: "Request Mobile Lab Support", "Schedule a Mobile Lab Visit" → Contact Us.
- B2B: "Start Your B2B Partnership", "Submit a Case" → Contact Us.
- Scanning, Guided Surgery Kits, AOX Kit, 3D Printing: every "Shop …", "Request Product Information", "Contact Technical Support", "Contact Us" button → Contact Us (Figma sends them all there; there is no shop yet).
- Articles: "Start a Case" → Connect; "Check It Out" → the other article page; Webinars & Articles "Check It Out" and the "All-on-X: A Complete Guide" card → the article pages; Workflow Hub "Get started now", "Check More" → long-form article.
- Contact Us: "Go to 3DDX Connect" → Connect.
- iSmile: "Schedule a DEMO" scrolls to the Schedule a Demo band (new `id="schedule-demo"` on the Demo Booking section).

**Layout**
- Legal pages (Privacy, Terms, License): body lines are 22px like Figma (Figma rounds 16px × 140% to 22px boxes). Drift +11/+11/+12 → −3/−6/−2.
- Veneers and Implant-Supported "Why Work With 3DDX?" cards: Figma's card text is 360px wide, live was 353px, so one description wrapped to a fourth line. Turned on the existing "Hug text" option. Veneers +31 → +8, Implant +18 → −5.

## Pixel drift at 1440 (live height − Figma height)

Within ±6px: All-on-X −3, Restorative −3, Temporary +1, Chairside −1, CBCT +6, Mobile Lab 0, AI Planning +7, Digital Design −2, Equipment Hub −3, Scanning 0, Guided Surgery Kits −3, AOX Kit −2, 3D Printing 0, Education Hub −3, Webinars −3, Workflow Hub −2, Article V2 −4, Article V3 0, Company −2, Contact 0, FAQ −4, B2B −3, Promotions +6, Privacy −3, Terms −6, License −2, Home +4, Implant −5, iSmile −7.

Still above ±8 (each is several 2–8px differences, not one broken section):
- **MagnetiX +52**: Temporary Restoration Pathways +11 (left card description sits 13px higher than Figma, which aligns both cards' descriptions), Real Cases +4, Expertly designed guides +6, From Planning to Final Restoration +16, Why Leading Clinicians +8.
- **Photogrammetry −32**: support panel title block (pill 42 vs 40, heading-to-subtitle gap 15 vs 20, panel top padding) −10; the panel's cards −10; Watch / Why Clinicians −10.
- **Final Restorations +11**, **Crowns −12**, **Night Guards +10**, **Removables +9**, **Guided Surgery +9**: a few px per section.
- Every page's hero title reads ~5px high in the checker; this is the known title text-box offset, not a layout change.

## Still needs Aia (not bugs, no target in Figma)

- Header/footer: "My account", mega menu Simple Cases / Complex Cases / Photogrammetry Kits / Digital storage services, top-bar Remote access / Join fine-tune, footer "Services", all social icons (top bar and footer): need URLs.
- Footer newsletter "Subscribe" has no destination (known).
- iSmile demo time slots go to "#" until the Calendly link is set (known). iSmile FAQ answers pending (known).
- Promotions "Learn more about …" (5) and "Watch the 3-minute tutorial" (known "Learn more" item).
- MagnetiX case study "Download" (×3): Figma opens a popup (frame 8630:9826) that isn't built; need the PDF files or a decision.
- Home "All Testimonials", Workflow Hub "Download PDF" (×2), Digital Design "Explore Design Services": no target in Figma.
- Implant-Supported "How to Create a Temporary Restoration Order" video: no video URL.
- Article "Explore more" cards (Webinars & Articles ×8, each article ×3): those articles don't exist yet.
- Company: the Vatech EzScan link `vatechezscan.com` does not resolve (domain doesn't exist), please send the right URL. implantedco.com timed out from here (may just be slow); Straumann/Medit block automated checks (403) but open in a browser.
- All-on-X closing line: Figma says "restorative excellency"; live says "excellence". Left as is (looks like a typo in Figma); say if you want Figma's word.
- "Start a … Case" buttons: Figma's prototype sends them to Contact Us; the site sends them to the 3DDX Connect sign-in (it answers 404 to scripts but the app loads in a browser). Kept Connect; say if you want Contact Us instead.

## Expected text differences (not fixed)
- Video duration pills (MagnetiX 3 Min ×3, Temporary 3 Min, Final 9 Mins) show the real YouTube length (your earlier decision).
- "Digital Zirconia™": Figma types "TM", live uses the ™ glyph.
- iSmile calendar month/day/time labels are generated from today's date.
- Home "500k+" is an animated counter; Home Figma "digitaldesign"/"produce,quality-check" are missing spaces in Figma.
- AI Planning and B2B hero titles break lines with separate spans (same words).

## Not done here
- The static export under `exports/` was not regenerated after these fixes.
- The pixel strips/diffs are in `qa-review/pixel/out/` (gitignored); the crawl data is `qa-review/site-crawl.json`.
