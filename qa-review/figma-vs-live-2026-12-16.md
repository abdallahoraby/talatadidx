# Figma vs live site: every unmatched part (2026-12-16)

List only, nothing was changed in the site. Compared the local Docker site (branch `a-batch1-magnetix`, commit aadcc77) with the Figma file "3DDX - Final Version", page "✅ Final Screens", as it is **today** (fresh renders of all 37 page frames downloaded 2026-12-16, not the 25 Nov copies).

Severity: **High** = a section or page is built from an older or different design, or shows placeholder content. **Med** = a visible difference a visitor would notice (wrong photo, missing element, different layout of one block). **Low** = small styling or wording difference.

Screenshots: `qa-review/screenshots/2026-12-16-figma-compare/` (not committed, local only). `ov-<page>-N.png` = Figma on the left, live on the right, at 1440, the live page shifted so sections line up after the hero.

## How it was checked

| Check | Result |
|---|---|
| `node qa-review/figma-check.js` (computed styles + real fonts at 1440, 558 checks) | 557 pass, 1 fail (Home stats column, see Home) |
| Pixel diff of every page at 1440 against the fresh Figma renders (`pixel-diff.js` logic + band alignment) | every page differs; main cause is the new hero height (below) |
| Side-by-side review of all 37 pages (Figma left, live right) | findings below |
| 768 and 390 crawl: horizontal overflow, elements off-screen, clipped text, fonts under 11px, full-page screenshots | no overflow and no clipped text on any page; visual issues below |

**Not listed as bugs (agreed differences):** no search and no light/dark icon in the header; footer "Promotions" instead of "Services"; feature-highlight columns 50/50; Temporary Restorations intro is a video with the Figma photo as poster; articles are dynamic WordPress posts; Lorem copy kept where Figma has Lorem; real legal text from the old site; video length pills show the real YouTube length; live forms (iSmile demo booking, Promotions offer form) have the extra fields they need to work.

## 1. Figma changed after the site was built

The File Index in Figma is dated 24 Nov 2026. Since then:

- **Every hero is now 707px tall with a left-aligned 52px title** (all 37 frames). Live heroes are 467–739px. This one change moves every section below it by 50–240px, which is most of the pixel drift.
- **Hubs (All-on-X, Restorative, Digital Solutions), Contact and the 3 Legal pages** had centred heroes; Figma now has them left-aligned with a breadcrumb.
- **Equipment Hub frame was deleted** from Final Screens. The live page `/equipment-solutions/` has no Figma design any more.
- **Article page: V2 and V3 deleted**, replaced by two options: "Article Page — Desktop · V4 (Integrated)" (11105:15161) and "V5 (Magazine)" (11106:15191). Which one is final needs Aia's choice.
- **Privacy Policy and Terms**: new "V2 (License layout)" frames (11148:15737, 11148:15457); the old frames were removed. License (10350:15001) also changed to this layout.
- **B2B** is now "B2B Solutions · V3 (Compact)" (10082:13780), a tabbed layout.
- **Contact Us**: the main frame changed, and a new section "contact us" holds 3 more Contact Us variants (11083:14550, 11117:15046, 11123:15592). Which one is final needs Aia's choice.
- **Promotions** frame was redesigned (same node, 15888px tall).
- Crowns & Bridges materials block, FAQ "Get in touch" band and several photos also changed (listed per page).
- **Figma has no phone (390) or tablet (768) frames for any page.** The only narrow frame is a 560px popup. So 768/390 can only be checked for breakage, not for a design match.

## 2. Site-wide (every page)

| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Hero | 707px tall, title at x80 left-aligned, title 208–423px from the top | 467–739px tall (most 580–670); hubs, Contact and Legal centred |
| Med | Closing CTA banner (Batch 2 Crowns/Implant/Removables, all Batch 3, Batch 4, Contact, B2B, Webinars) | small "Ready when you are" pill above the heading; heading on 2 lines, first line white, second line blue | no pill; heading on one line or split elsewhere, whole heading blue on Batch 3/4 pages |
| Low | Top bar at 1440 | solid black | see-through over the hero image (teal tint) |
| Med | Top bar at 768 | (no tablet design) | the items wrap to 2 lines and the first line is cut off at the top (`topbar-768.png`) |
| — | Footer at 1440 | | matches (only the agreed "Promotions" link differs) |

## 3. Per page

### Home (7974:42661)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | About 3DDX, stats | "years in" and "Digital Dentistry" on 2 tight lines; column 381px | an empty line between them; column 417px (also the only figma-check failure) |
| Med | About 3DDX, bottom photo | product collage with kits, guides, scanner | a different collage (printer, scanner, denture) |
| Med | Our solutions, your success | first card "Before" is a grey X-ray | a colour photo of gums |
| Med | Testimonials heading | "Trusted By / Dental Professionals" on 2 lines | an extra empty line between them |
| Med | 3DDX AI banner | dark banner: CT image left, "3DDX AI™" text, orange "Start Your AI Plan" button | a flat image banner with the text baked in |
| Low | Industry Partners | Nobel Biocare logo full size | Nobel Biocare logo very small |
| Low | Resources tiles (Webinars, Videos, Case Studies) and Human Element cards | blue-tinted photos | grey photos |
| Low | What we do | section 967px | 973px; cards a little taller |

### All-on-X hub (8630:9989)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Chairside Assistance card photo | scanner over a denture | gloved hands with a drill |

### MagnetiX (8630:9387)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Full-Arch intro media | photo of the glowing guide | autoplay video, no poster |
| Med | Temporary Restoration Pathways photos | hands holding the GFMR box; denture on a hand | dentures on a table; scanner photo |
| Low | Real Cases section | 1095px | ~1075px |
| Low | Video play icons | round white | rounded-square blue |
| Med | Closing CTA heading | "Ready to Execute / Full-Arch Cases with Confidence?" | "Ready to Execute Full-Arch Cases / with Confidence?" (break and blue part differ) |

### Photogrammetry (8630:9127)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Why Photogrammetry Matters media | photo | autoplay video, no poster |
| Med | Built for Modern Full-Arch, small photo bottom-left | scanner device | kit in a box |

### Temporary Restorations (8630:8424)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Closing CTA | 2 buttons: "Plan My Immediate Load Case" + "Request Chairside Support" | only the first button |

### Final Restorations (8630:8804)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Designed by Prosthodontists media | photo | autoplay video |
| — | Everything else | | matches |

### Chairside Assistance (8630:8667)
| Low | More than just support media | photo of a technician | autoplay video, no poster |
|---|---|---|---|

### Restorative Solutions hub (8074:63343)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Veneers / Removables card photos | veneers on a model; dentures pair | different veneer and denture photos |

### Crowns & Bridges (7518:40430)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | The Right Material for the Right Case | all 3 material cards fully visible, Zirconia active with a blue border, others faded, footnote "Material selection should be based on…" under PMMA; section 1077px (`crowns-materials-detail.png`) | cards in a fixed-height scroll box, PMMA cut off, no footnote, no active border; section 820px |
| Med | Same section photo | crown + printed model | full denture model |
| Low | Designed Around the Case photos | translucent model, bridge, posterior | different model photos |
| Med | Closing CTA | pill + "Ready to Simplify Your / Crown & Bridge Workflow?" | no pill, break after "Crown & Bridge" |

### Implant-Supported (7518:40687)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Temporary Restoration video | poster is a photo of a model | YouTube title card |
| Med | Closing CTA | pill above heading | no pill |

### Night Guards & Splints (7518:40963)
Matches apart from the hero.

### Veneers (7518:41153)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Veneers Designed Around the Smile photo | denture model | smile with a shade guide |
| Low | Workflow step 2 list | label and text on one line | labels in a narrow column, text wraps beside them |

### Removable Restorations (7518:41325)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | More Than a Transitional Prosthesis | first card active (blue border), others faded | all cards the same |
| Low | Workflow step 2 list | as Veneers | as Veneers |
| Med | Closing CTA | pill; "Support Every Stage of Treatment / With 3DDX Removable Restorations" (whole 2nd line blue) | no pill; only "Removable Restorations" blue |

### Guided Surgery Solutions (9123:46105)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Guided Surgery Built Around Your Workflow photo | man at a monitor with a guide | denture model |
| Low | Designed to Match Case Complexity background | guide render | different guide render |
| Med | Validate the Plan photo | man at a monitor | guide close-up |
| Med | Closing CTA | pill; "Ready to Start Your / Guided Surgery Case?" | no pill; one blue line |

### CBCT Scan Analysis (9123:46599)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Comprehensive Evaluation photo | hands holding a printed report | transparent jaw model |
| Med | Closing CTA | pill; "Request Your / CBCT Radiology Report"; ~96px taller | no pill; one blue line |

### iSmile Clear Aligners (10315:14441)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | A Simple Digital Workflow photo | gloved hand holding an aligner case | aligners on a model |
| Low | Choose the Treatment Option background | tablet with a scan | aligner close-up |
| Med | More Than Straightening Teeth photo | before/after teeth | smiling woman |
| Med | FAQ | 4 questions; aligner photo on the left | 6 questions; clinic photo |
| Low | Schedule a Demo | calendar only | calendar + name/email fields (needed for booking) |
| Med | Closing CTA | pill; 2-line heading | no pill; one blue line |

### Mobile Lab Support (9123:47048)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Mobile Lab for Same-Day photo | man carrying the lab case | printed models |
| Med | Mobile Support Where You Need It | USA map with a pin | photo of printed models |
| Med | Closing CTA | pill; 2-line heading | no pill |

### 3DDX AI Planning (9123:47154)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Hero title break | "AI-Powered Planning. / Human-in-the-loop Clinical / Expertise." | "AI-Powered Planning. Human- / in-the-loop Clinical Expertise." |
| Med | Less Time Planning photo | hands holding a tablet | man at a monitor |
| Med | Expert Support video poster | 3DDX planning software screenshot | model photo |
| Low | One Connected Workflow photo | monitor on a desk | man at a monitor |
| Med | Closing CTA | pill; 2-line heading | no pill |

### Digital Design Services (9123:47470)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Low | Crowns, Bridges & Removables accordion photo | tablet with a model | dark crowns photo |
| Med | Closing CTA | pill; 2-line heading | no pill |

### Digital Solutions hub (10347:14277)
| Low | Closing CTA second line | blue | white |
|---|---|---|---|

### Scanning Solutions (9123:50130)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Shining 3D scanner cards (Aoralscan Elite, Elf, 3, 3 Wireless) | clean product renders of each scanner | unrelated photos (crowns on a model, masks, hands) |
| Med | Bring Facial Scanning (MetiSmile) | MetiSmile device and tablet on the right | face photo background, no device |
| Med | Closing CTA | pill; 2-line heading | no pill |
| Low (768) | Aoralscan Elite card | | image narrow, title wraps to 3 lines |

### 3DDX Guided Surgery Kits (9123:50280)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | One System. Shared Features photo | the kit tray | a black instrument |
| Med | Choose Your Guided Surgery Kit background | kit render | dental clinic photo |
| Med | Designed Around the Demands photo | drill through a guide | implant in a gloved hand |
| Med | Closing CTA | pill | no pill |

### 3DDX AOX Kit (9123:50435)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Components & Digital Capture tabs | "AOX Edit Software" open by default, text under the image | first tab open, text in a card over the image |
| Med | Designed to Work With Your Intraoral Scanner photo | scanner on a model | dental mirror |
| Low | Final-Conversion Cases / From Digital Capture photos | tablet; split denture | hands; implant crowns |
| Med | Closing CTA | pill | no pill |

### 3D Printing Solutions (9123:50674)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | SprintRay Post-Processing and Resins | real products: NanoWash, NanoCure, ProCure 2, ProWash S; resins Surgical Guide, Dental Model, Night Guard, Denture Base; 4 per row, arrows top-right | generic photos titled "Product Name"; 3 per row, arrows on the images |
| Med | SprintRay 3D Printers | product renders (Pro Series, NanoPrint, Midas) | different generic photos |
| High | Shining 3D Practical Printing Solutions | 3 full rows: Printers (AccuFab-L4D, AccuFab-CEL, AccuFab-F1), Post-Processing (FabWash, FabCure 2, FabCure N2), Resins carousel (CX100, Dental & Implant Model, DT01, Splint), each with a "Shop Shining 3D …" button | compact layout: text on the left + 2-card carousels, "Product Name" placeholders, only 2 printers |
| Med | Closing CTA | pill | no pill |

### Education Hub (9123:51141)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | CEO Videos | "ALL-ON-X: Case Acceptance & Common Failure Reasons" with Khaled Al Saeed | stock doctor photo, "Recent advances…", and a visible placeholder title **"[Video title]"** |
| Med | Educational / Case Study video thumbnails | real video title cards | stock photos |

### Webinars & Articles (9123:51871)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Featured webinars | poster with the title on the image | photo without the title |
| Med | Previous Webinars | real webinar posters; pagination 1 2 3 | stock photos; one page |
| Low | Articles grid images | Figma photos | the old-site article graphics (dynamic posts, expected) |
| Med | Closing CTA | pill; 2-line heading | no pill |

### Workflow Hub (9123:52110)
| Med | Seamless Service Ordering + Workflow Videos thumbnails | real "How to create…" title cards | stock photos |
|---|---|---|---|

### Article page (Figma options V4 11105:15161 / V5 11106:15191; live = any post)
| Sev | Part | Figma (V4) | Live |
|---|---|---|---|
| High | Layout | full-width body, no sidebar | left sidebar with contents, share links, "Planning an All-on-X case?" card |
| High | Body blocks | tags row, All-on-4 / All-on-6 cards, numbered workflow with image, case-study photo grid with step captions, "Key Considerations" 4 cards, results callout, inline "Submit your next All-on-X case" banner | plain post content (paragraphs, lists, single images) from the imported old-site post |
| Low | Hero | post title over a photo | matches structure |
Note: V4 and V5 are both "options" in Figma; pick one before building. The rich blocks can't come from plain post content without extra editor blocks.

### Company (9123:52720)
| Sev | Part | Figma | Live |
|---|---|---|---|
| Med | Hero | gloved-hand photo; "supporting dental professionals since 2005." in blue | world-map image; whole title white |
| Med | About 3DDX photo | product collage | guide on a model |
| Low | Partner cards | name only | name + website line |

### Contact Us (9931:11067, plus 3 newer variants)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Form card | dark teal left panel "CONTACT US / Send Us a Message" + form on the right | white title column + form |
| Med | Contact details | label "OTHER WAYS TO REACH US", 4 compact horizontal cards (icon, label, value) | 4 taller stacked cards, no label |
| Med | Closing CTA | pill; "Prefer to Start a / Case Right Away?" | no pill; one line |

### FAQ (10452:13728)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Get in touch band | card: text + "Monday to Friday" chip on the left, 4 tiles (Call, Email, WhatsApp, Website live chat) on the right | centred dark band with pill buttons |
| Med | Topic list | 8 topics incl. "Promotions & Offers" | 7 topics |
| Low | Hero photo | clinician and patient | dark clinic |

### B2B Solutions (10082:13780, V3 Compact)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Our B2B Partnership Models | 3 tabs (Design & Production / Design Only / Production Only), one model shown | all 3 models stacked (page ~1,900px longer) |
| Med | Closing CTA | pill; 2-line heading | no pill |

### Promotions (10422:14972)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | Whole page | redesigned | built from the earlier design |
| Med | Black Friday Raffle image | raffle poster | GEMR box |
| Med | Filter tabs | none | "All offers, New to 3DDX, Planning…" tabs |
| High | Pterygoid, Chairside, AOX Kit, Digital Zirconia, Crowns bands | large cards with a photo, price badge, feature chips | compact one-line offer cards |
| Med | Real Case | before/after compare slider | two separate photos |
| High | Equipment & Bundles | lease steps in 4 tiles; "Over 12 months" table; Aoralscan Elite + SprintRay bundle cards side by side | different arrangement, bundles stacked |
| Med | Prepay (iPlan / iReport) | simple price lists | flow diagrams |
| High | Referrals | 2 large cards (Refer a doctor, Match or beat) + 6 small | 8 equal small cards |
| Med | For dental labs | 3 stacked cards on the right with headers 01–03 | 3 columns |
| Med | FAQ | 5 questions | 12 questions |

### Privacy Policy / Terms and Conditions (V2, 11148:15737 / 11148:15457)
| Sev | Part | Figma | Live |
|---|---|---|---|
| High | "At a glance" | 3 cards under the hero | missing |
| Med | "On this page" | box on the right | list on the left |
| Med | Hero | left-aligned, "Home › Legal" breadcrumb, 707px | centred with "Legal" pill, 467px |

### License (10350:15001)
| Med | "On this page" | right | left |
|---|---|---|---|
| Med | Hero | as Privacy | as Privacy |

### Equipment Hub (`/equipment-solutions/`)
No Figma frame any more (deleted). Keep, rebuild, or unpublish: Aia to decide.

## 4. Tablet (768) and phone (390)

No Figma designs exist, so this is a breakage check of all 38 pages at both widths: no horizontal overflow, no element off-screen, no clipped or under-11px text on any page. Seen in the screenshots:

| Sev | Width | Part | Issue |
|---|---|---|---|
| Med | 768 | Top bar (every page) | wraps to 2 lines; first line cut off at the top of the screen |
| Med | 390 | Event banners ("Health & Wellness…", "Dental Summit…") | the image is cropped to its right side, so only the date and speaker show |
| Low | 390 | Home About stats | same empty line as 1440 |
| Low | 768 | Scanning, Aoralscan Elite card | image narrow, title on 3 lines |

## 5. Questions for Aia
1. Rebuild the heroes to Figma's new 707px left-aligned version on every page?
2. Article page: V4 (Integrated) or V5 (Magazine)?
3. Contact Us: which of the 4 Contact frames is final?
4. Equipment Hub: its Figma frame was deleted; keep the live page as is, or remove it?
5. Many photos differ from Figma (the site has other photos in those places). Should every photo be swapped to the Figma photo?
