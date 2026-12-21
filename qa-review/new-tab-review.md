# 3DDX review of new tabs

## Local implementation and deployment

All 19 code items have local changes. Seven meet explicit acceptance checks and 12 still need visual comparison with approved designs. Chrome checks used localhost WordPress at 1440, 768 and 390px. All nine changed PHP files passed syntax checks. The LAN site served the earlier markup. No deployment or dashboard edits were made.

**Fixed locally** means the reported behavior passed a local browser check. **Implemented locally** means the change was measured in Chrome and its visual match remains unconfirmed. Dashboard statuses refer to the original LAN review. Page links below point to that deployment. Row numbers refer to the new workbook.

## Night Guards & Splints

[Live](http://192.168.55.102:8080/night-guards-splints/) Â· [Edit page 985](http://192.168.55.102:8080/wp-admin/post.php?post=985&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | CTA "Ready to Protect and Stabilize Your Restorative Work?" Background image is upscaled | Code | Fixed locally | Removed cover upscaling. Chrome measured 1216 × 487 at desktop and 760 × 304 on tablet and mobile. The image fades into a dark background. LAN still uses cover. Deployment and design review pending. |

## removable-restorations

[Live](http://192.168.55.102:8080/removable-restorations/) Â· [Edit page 1019](http://192.168.55.102:8080/wp-admin/post.php?post=1019&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | How the 3DDX Removable Restoration Workflow Works step 2 need adjustment | Code | Implemented locally | Step 2 bold lead-ins now flow inline with descriptions. No horizontal overflow at the three test widths. |

## implant-supported-restorations

[Live](http://192.168.55.102:8080/implant-supported-restorations/) Â· [Edit page 969](http://192.168.55.102:8080/wp-admin/post.php?post=969&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | 1 How to Create a Temporary Restoration Order (video) The play button doesn't match the design | Code | Implemented locally | White circular control measures 96px at desktop and 64px at tablet and mobile widths. |
| 3 | 2 Video Extra "6 MIN" badge not in the design NO badge | Dashboard | Open | 6 MIN visible. Clear duration label and preview. Check template fallback if it persists. |
| 4 | 3 CTA "Ready to Simplify Your Implant Restorative Workflow?" Background image is noticeably upscaled it should match the design | Code | Fixed locally | Removed cover upscaling. Chrome measured 1216 × 487 at desktop and 760 × 304 on tablet and mobile. The image fades into a dark background. LAN still uses cover. Deployment and design review pending. |

## Veneers

[Live](http://192.168.55.102:8080/veneers/) Â· [Edit page 1002](http://192.168.55.102:8080/wp-admin/post.php?post=1002&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | How the 3DDX Veneer Workflow Works step 2 in workflow need adjustment it should match figma | Code | Implemented locally | Step 2 bold lead-ins now flow inline with descriptions. No horizontal overflow at the three test widths. |
| 3 | Designed for Individual Teethâ€¦ (accordion), item 03 Motivational Mockups Wrong image Before/After photo of a patient's smile with BEFORE / AFTER labels | Dashboard | Verify | Open accordion 03 and assign approved labeled smile comparison. |

## Mega menu

[Header](http://192.168.55.102:8080/) Â· [Menus](http://192.168.55.102:8080/wp-admin/nav-menus.php) Â· Check theme header settings for custom panels.

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Solution>guided surgey 3DDX Guided Surgery Kits exist in this menu only there pages exist not 4 | Dashboard | Fixed | Three Guided Surgery links. Kits appears under Equipment. |
| 4 | Company >top menu all mega menu doesn't have featured items Khamis: no refrence for featured products here | Dashboard | Decision | Company lacks a featured panel. Reviewer cites no reference. Confirm whether one belongs here. |
| 5 | company all items in each category should listed in the same line promotions have been revmoed | Code | Fixed locally | All three visible Partners links share the same vertical position at 1440px. Narrow menus can wrap. |
| 6 | learning center Webinars & Articles content is missing | Dashboard | Fixed | Webinars & Articles panel contains descriptive copy and a Watch link label. Scope covers menu content only. |
| 7 | learning center articale menu exist in live link but not exist in design | Dashboard | Open | Articles remains a separate item. Confirm whether to remove navigation entry while retaining page. |

## contact us

[Live](http://192.168.55.102:8080/contact-us/) Â· [Edit page 1285](http://192.168.55.102:8080/wp-admin/post.php?post=1285&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Send Us a Message band White gap between the hero and the dark band The dark band starts right under the hero, behind its rounded bottom corners | Code | Fixed locally | Full-width band overlaps the bottom 32px of the hero at all three widths. |
| 3 | Send Us a Message band background for this section has different color | Code | Implemented locally | Applied a navy gradient from #032b3c to #104d65. Confirm colors against the design. |
| 4 | Send Us a Message band Follow us icons are small | Code | Implemented locally | Social icons now use 24px boxes with 44px link targets. |

## MagnetiXâ„¢ Guided Surgery

[Live](http://192.168.55.102:8080/magnetix-guided-surgery/) Â· [Edit page 202](http://192.168.55.102:8080/wp-admin/post.php?post=202&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Proven in Clinical Practice A case study is missing 3 cards (Case Study 1, 2, 3), each with a Download button | Dashboard | Open | Only Case Study 1 and 2 appear. Add approved third card and verify all three PDF downloads. |
| 3 | From Planning to Final Restoration Before/After image is stretched and blurry, and its box is too tall | Code | Implemented locally | Removed fixed pixel offsets and forced stretching. Frame measures 960 × 540 on desktop and 308 × 173 on mobile. Source sharpness still needs visual review. |
| 4 | Temporary Restoration Pathways GFMR card image is wrong | Dashboard | Verify | Replace GFMR pathway image with approved export. |
| 5 | Temporary Restoration Pathways GFMP card image differs Scanner standing on a dock | Dashboard | Verify | Assign docked scanner to GFMP. |
| 6 | Four Steps, One Connected System secend card is highlighted by default even after hovering on another card if any card hovered remove the highligh from the secend card | Code | Fixed locally | Hovered cards 1 and 3 separately. Each was the sole highlighted card. Card 2 returned on exit. |
| 7 | vedio button Play button style differs | Code | Implemented locally | White circular control measures 96px at desktop and 64px at tablet and mobile widths. |
| 8 | From Planning to Final Restoration before/After keywords are displayed and the boarders of the image doesn;t match the design | Code | Implemented locally | No visible labels in the slider. Radius measures 24px. Slider handle retained. |
| 9 | Real Cases. Real Outcomes. pdf icon is too small | Code | Implemented locally | Both PDF card icons now measure 36px, up from 24px. |

## temporary-restorations

[Live](http://192.168.55.102:8080/temporary-restorations-immediate-transitional/) Â· [Edit page 431](http://192.168.55.102:8080/wp-admin/post.php?post=431&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Temporary Restoration Pathways Heading wraps onto two lines "Temporary Restoration Pathways" on one line | Code | Fixed locally | Removed forced break in rendered heading. One line at 1440px and two at 768px and 390px. |
| 3 | Video sections (Ã—2) Play button style differs Large white circle | Code | Fixed locally | White circular control measures 96px at desktop and 64px at tablet and mobile widths. Both posters checked. |

## final-restorations

[Live](http://192.168.55.102:8080/final-restorations/) Â· [Edit page 477](http://192.168.55.102:8080/wp-admin/post.php?post=477&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | 1 Designed Around Clinical Requirements Product image backgrounds differ Blurred lab backgrounds | Dashboard | Verify | Assign approved blurred lab images to clinical requirement cards. |
| 3 | The Complete Restorative Journey for Full-Arch Implants vedio play button differ from the design | Code | Implemented locally | White circular control measures 96px at desktop and 64px at tablet and mobile widths. |

## Chairside Assistance

[Live](http://192.168.55.102:8080/chairside-assistance/) Â· [Edit page 540](http://192.168.55.102:8080/wp-admin/post.php?post=540&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Benefit from 3DDX Expertiseâ€¦ Wrong background it should match figma | Dashboard | Verify | Verify expertise background media and replace if needed. |
| 3 | hero text and buttons are too close together move it a bit down to match figma | Code | Implemented locally | Desktop action margin increased from 32px to 48px. Tablet and mobile retain 32px. |
| 4 | Photogrammetry Services Product image background differs | Dashboard | Verify | Verify Photogrammetry Services tile background. |
| 5 | Hero To be checked with AIA Hero buttons redirect to differnt pages | Dashboard | Decision | Request opens 3ddiagnostix.com/newconnect-ui/auth/sign-in and Book opens calendly.com/3ddx-ft. Confirm each destination with AIA. |

## photogrammetry

[Live](http://192.168.55.102:8080/photogrammetry/) Â· [Edit page 337](http://192.168.55.102:8080/wp-admin/post.php?post=337&action=edit)

| Row | Workbook comment | Owner | Status | Evidence or next action |
|---|---|---|---|---|
| 2 | Guided Full Mouth Photogrammetry Different image use the one in design | Dashboard | Verify | Check guided full mouth image against approved export. |
| 3 | Built for Modern Full-Arch Treatment wrong image Bottom-left image differs | Dashboard | Verify | Check lower left asset in treatment grid. |
| 4 | Compatible Systems & Workflow Integration Image background differs it should have same background like design | Dashboard | Verify | Match compatible systems background to approved artwork. |
| 5 | Proven in Clinical Practice Play button style differs in vedio | Code | Implemented locally | White circular control measures 96px at desktop and 64px at tablet and mobile widths. |
| 6 | Ready to move from button spelling mistake remove letter e from "Pre-schedule Photogrammeteryâ€¦" it should be "Pre-schedule Photogrammetryâ€¦" | Dashboard | Open | Live CTA reads Photogrammetery. Correct to Photogrammetry and preserve destination. |

15 dashboard items remain pending and two are fixed. Both CTA fixes are local only.

## Remaining code verification

Compare the proposed styling with approved frames, particularly Contact colors, comparison image crops, icon dimensions and video controls. Test video playback, keyboard operation, comparison dragging and PDF downloads after deployment. Repeat the browser checks on the LAN URL before marking code items fixed there. The active MagnetiX comparison lives in workflow/process_workflow_section.php.

## Dashboard sequence

Use each edit link above and locate the named section in the page editor. First correct the CTA and duration, then add the third study when its PDF is available. Next collect approved image exports by section, record existing media IDs, replace page-level selections and preview crops. Resolve navigation and Chairside decisions before editing links. If a field is absent, trace its theme fallback. Verify the public page signed out after publishing.