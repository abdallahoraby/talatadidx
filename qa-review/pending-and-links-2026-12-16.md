# 3DDX: كل الحاجات المستنية + مراجعة اللينكات (16 ديسمبر 2026)

الفحص اتعمل على الموقع المحلي (Docker، `http://localhost:8080`، branch `a-batch1-magnetix` عند `5677119`).
اتلف على **41 صفحة منشورة** (40 page + بوست واحد) على 1440، واتجمع كل `<a>` (حتى المخفي، يعني الميجا منيو ومنيو الموبايل)، وكل `form action` وكل `data-calendly`، واتفحص **105 لينك** فعلاً (status + redirects).
القائمة دي للعرض بس، **مفيش أي تعديل اتعمل**. السكريبت: `node qa-review/link-audit.js` والنتيجة الخام في `qa-review/link-audit.json`.

> ملاحظة: يوم 28 نوفمبر اتفقنا إن الـ routing والكلام يفضلوا زي الفيجما بالظبط، وإن أي "Learn more" ملهوش صفحة في الفيجما يفضل `#`. فاللينكات اللي `#` تحت دي مش غلطة في البناء، هي محتاجة **قرار أو لينك من حضرتك أو من العميل**.

---

## 1) الحاجات المستنية (مين مستني مين)

### مستنية Aia / العميل
| # | الموضوع | الحالة دلوقتي |
|---|---|---|
| 1 | **رفع الشغل على GitHub (push)** | الـ branch المحلي مش متقدم عن آخر نسخة معروفة على origin (`5677119`، 2 ديسمبر)، بس `git fetch` النهاردة رجّع **"Repository not found"**، يعني الجهاز ده فقد صلاحية الوصول للـ repo `abdallahoraby/talatadidx`. محتاجين حد يرجّع الصلاحية عشان نتأكد ونرفع أي حاجة جديدة. |
| 2 | **لينك Calendly لـ iSmile** | حقل `calendly_url` فاضي، والمواعيد الخمسة (9:00am … 4:00pm) لينكها `#`. |
| 3 | **وجهة الـ Newsletter** | زرار "Subscribe" في الفوتر (في كل الصفحات) ملهوش form ولا action. فورم "Get new promotions first" في Promotions الـ action بتاعه `#`. محتاجين اسم الخدمة (Mailchimp / HubSpot / إيميل). |
| 4 | **إجابات FAQ بتاعة iSmile** | 5 إجابات لسه "[Answer pending from client]" زي الفيجما. |
| 5 | **ملفات PDF للـ Case studies في MagnetiX** | 3 زراير "Download" لينكها `#` (الفيجما بتفتح popup مش متصمم). |
| 6 | **"Download PDF" في Workflow Hub** | زرارين `#`، محتاجين الملف. |
| 7 | **لينكات السوشيال ميديا** | LinkedIn / Facebook / X / YouTube / Instagram / TikTok في الفوتر، و LinkedIn / X / YouTube / Instagram في الشريط اللي فوق: **كلهم `#`** في كل الصفحات. |
| 8 | **"Remote access" و "Join fine-tune"** (الشريط اللي فوق) | `#` في كل الصفحات. ملحوظة: في صفحات تانية "fine-tune" بيروح لـ `https://www.3ddx.com/finetune/`، ممكن نستخدمه هنا لو موافقة. |
| 9 | **"My account"** في الهيدر | `#`. هل يروح لـ 3DDX Connect sign-in؟ |
| 10 | **"Shop"** في الميجا منيو | زرار من غير أي action. |
| 11 | **لينك Vatech EzScan** (صفحة Company) | `vatechezscan.com` الدومين مش موجود أصلاً (ENOTFOUND). محتاجين اللينك الصح. |
| 12 | **Chicago Implant Institute** (صفحة Company) | ⚠️ `chicagoimplantinstitute.com` بيعمل redirect لموقع **وصفات أكل** (`sisterspicekitchen.com/compound-butter-recipes/`). الدومين غالباً اتباع. لازم يتشال أو يتغير قبل النشر. |
| 13 | **صفحات أصلاً من غير محتوى في الفيجما (Lorem ipsum)** | Equipment Solutions (8 مرات)، Digital Solutions (6، ومنها عنوان "Lorem Ipsum Dolor Sit Amet Consectetur")، Privacy Policy (10)، Terms (10)، License (13). مستنيين الكلام الحقيقي. |
| 14 | **صفحات مقالات حقيقية** | كروت "Explore more: …" في Webinars & Articles (8) وفي صفحتي المقال (3 + 3) لينكها `#` لأن المقالات دي مش موجودة. |
| 15 | **لينكات فيديوهات الـ Webinars وقناة اليوتيوب** | الـ 6 كروت في Webinar Library ملهاش لينك فيديو، وجملة "subscribe to our YouTube channel" مش لينك (مفيش URL في الفيجما). |
| 16 | **"3 Min" badge على الفيديو** | كان فيه سؤال: حد كان شالها بقصد. محتاجة تأكيد نسيبها ولا لأ. |

### قرارات اتاخدت (للتذكير، مش مستنية حاجة)
- B2B Solutions تفضل **برة المنيو** (قرار 28 نوفمبر). الصفحة شغالة على `/b2b-solutions/` بس مفيش أي لينك ليها في الموقع.
- FAQ مش في المنيو الرئيسي، بس موجودة في الفوتر ("Faq") وده كفاية حسب الفيجما.
- مشكلة زرار المنيو اللي كان بيطلع برة الشاشة على 390px: **اتحلت**، اتقاست النهاردة ومفيش overflow في الهيدر.

### محتاجة قرار تقني / مننا
| # | الموضوع | التفاصيل |
|---|---|---|
| 17 | **3DDX Connect sign-in بيرجّع 404** | `https://3ddiagnostix.com/newconnect-ui/auth/sign-in` بيفتح صفحة الدخول عادي في المتصفح (حوالي 7 ثواني)، بس السيرفر بيرد بـ **HTTP 404**. ده بيأثر على SEO وأي link checker. موجود في حوالي **45 زرار** "Start a … Case" (القايمة تحت). محتاج فريق 3DDX Connect يصلّح الـ status، أو نستخدم لينك تاني. |
| 18 | **صفحات قديمة/تجريبية لسه منشورة** | `/sample-page/` (Sample Page)، `/hello-world/` (بوست فيه فورم كومنتات)، `/home-v2-concept/` (Home V2 Concept، فيه 21 لينك `#`). تتعمل Draft قبل النشر؟ |
| 19 | **أرقام تليفون مختلفة** | الشريط اللي فوق: `617-820-5279`. FAQ و Promotions: `1-866-834-7925` (toll free)، و WhatsApp في FAQ على `1-866-834-7925`، بينما Home V2 فيها WhatsApp على `617-820-5279`. محتاجين نتأكد إيه رقم الـ WhatsApp الصح. |
| 20 | **لينكات على الموقع القديم `www.3ddx.com`** | Company (J. Morita, Planmeca, PreXion, Vatech) و `3ddx.com/finetune/` في Chairside / Final / Temporary. شغالين دلوقتي، بس لو الموقع الجديد هيحل محل `3ddx.com` اللينكات دي هتلف على نفسها أو تقع. |
| 21 | **Straumann و Medit** | بيرجّعوا 403 للسكريبت (حماية من البوتات) بس بيفتحوا عادي في المتصفح. `implantedco.com` عمل timeout، ممكن يكون بطيء بس. |

---

## 2) اللينكات حسب المكان

### الهيدر + الشريط اللي فوق (في كل الصفحات)
| النص | اللينك | الملاحظة |
|---|---|---|
| Logo | `/` | ✅ |
| LinkedIn / X / YouTube / Instagram | `#` | مستني لينكات |
| Remote access | `#` | مستني لينك |
| Join fine-tune | `#` | مستني لينك (ممكن `3ddx.com/finetune/`) |
| info@3ddx.com | `mailto:info@3ddx.com` | ✅ |
| 617-820-5279 | `tel:6178205279` | ✅ (شوف بند 19) |
| My account | `#` | مستني قرار |
| Search | form → `/` | ✅ |

### الميجا منيو (ونفس العناصر في منيو الموبايل)
كل اللينكات بتفتح 200 ✅، ما عدا:

| النص | اللينك | الملاحظة |
|---|---|---|
| Simple Cases | `#` | مفيش صفحة |
| Complex Cases | `#` | مفيش صفحة |
| Photogrammetry Kits | `#` | مفيش صفحة (ممكن تروح لـ `/photogrammetry/` أو `/scanning-solutions/`؟) |
| Digital storage services | `#` | مفيش صفحة |
| Shop | زرار من غير action | مستني لينك المتجر |

حاجات مش واضحة (شغالة بس محتاجة نظرة):
- **Complete Dentures / Partial Dentures / Removables**: التلاتة بيروحوا لنفس الصفحة `/removable-restorations/` من غير anchor.
- **Lease to own / Bundle Packages / Monthly offers**: التلاتة بيروحوا لـ `/promotions/` من غير anchor على السكشن أو الفلتر بتاعه.
- **Webinars & Articles** متكرر 4 مرات في قسم Education بنفس اللينك.
- **Partners / Educational / Industry / Direct Integrations**: بيروحوا لـ `/company/#…` والـ anchors موجودة ✅.

### الفوتر (في كل الصفحات)
| النص | اللينك | الملاحظة |
|---|---|---|
| Home / About Us / Contact Us / Blog / Faq / Privacy Policy / Terms and Conditions / License | صفحات الموقع | ✅ ("Blog" بيروح لـ `/webinars-articles/`) |
| **Services** | `#` | مفيش صفحة (ممكن `/digital-solutions/` أو `/restorative-solutions/`؟) |
| LinkedIn / Facebook / X / YouTube / Instagram / TikTok | `#` | مستني لينكات |
| Subscribe | زرار من غير form | مستني وجهة الـ newsletter |
| info@3ddx.com | mailto | ✅ |

### الصفحات (المشاكل بس، الباقي كله 200)

**الزراير اللي بتروح لـ 3DDX Connect sign-in (HTTP 404، شوف بند 17):**
| الصفحة | الزراير |
|---|---|
| Guided Surgery Solutions | Start a Guided Surgery Case |
| MagnetiX | Start a Full-Arch Case (×2) |
| Photogrammetry | Start a Photogrammetry Case (×2) |
| Temporary Restorations | Plan My Immediate Load Case (×2) |
| Final Restorations | Start a Final Restoration Case (×2) |
| Chairside Assistance | Request Chairside Assistance |
| Restorative Solutions | Start a Restoration Case |
| Crowns & Bridges | Start a Restorative Case (×3)، Upload your Crown & Bridge case |
| Implant-Supported | Start an Implant Restoration Case (×3) |
| Night Guards | Start an Occlusal Appliance Case (×3) |
| Veneers | Start a Veneer Case (×3)، Upload Patient Scans |
| Removable | Start a Removable Restoration Case (×3) |
| CBCT | Request a Radiology Report، Request CBCT Analysis، Upload CBCT Data |
| iSmile | Try iSmile Aligners now، Start an iSmile Case |
| AI Planning | Start AI Planning (×2)، Access 3DDX Portal، Upload Scans for Guided Surgery |
| Digital Design Services | Start a Digital Design Case (×2) |
| Digital Solutions | Start a Case |
| Contact Us | Go to 3DDX Connect |
| All-on-X Guide + Long-form | Start a Case |

**لينكات `#` أو فاضية جوه الصفحات:**
| الصفحة | السكشن | النص | اللينك |
|---|---|---|---|
| Home | One workflow. Many Ways Forward (تابات مخفية) | Explore MagnetiX / Digital Design Solutions / 3DDX AI / All-On-X / iSmile | `#` |
| Home | Trusted By Dental Professionals | All Testimonials | `#` |
| iSmile | Schedule a Demo | 9:00am, 10:30am, 12:00pm, 2:30pm, 4:00pm | `#` |
| iSmile | Schedule a Demo | الكاليندر (`data-calendly`) | فاضي |
| MagnetiX | Real Cases. Real Outcomes. | Download (×3) | `#` |
| Implant-Supported | How to Create a Temporary Restoration Order | Play video | `#` (مفيش فيديو) |
| Digital Design Services | Your Manufacturing Workflow… | Explore Design Services | `#` |
| Promotions | New to 3DDX? | Learn more about surgical guides → | `#` |
| Promotions | Plan faster with AI | Watch the 3-minute tutorial → | `#` |
| Promotions | Full-arch packages | Learn more about full-arch restorations → | `#` |
| Promotions | Complex full-arch cases | Learn more about pterygoid cases → | `#` |
| Promotions | Full-arch zirconia finals | Learn more about digital zirconia → | `#` |
| Promotions | Crowns that look natural | Learn more about crowns → | `#` |
| Promotions | Get new promotions first | Subscribe (form action) | `#` |
| Workflow Hub | Master the 3DDX Digital Workflow | Download PDF (×2) | `#` |
| Webinars & Articles | Articles | Explore more: … (8 كروت، كلها ما عدا All-on-X Guide) | `#` |
| Webinars & Articles | Webinar Library | 6 كروت فيديو | مفيش لينك |
| All-on-X Guide / Long-form | Continue exploring | Explore more: … (3 في كل صفحة) | `#` |

ملاحظة: في Promotions لينكات "Learn more" دي ليها صفحات موجودة فعلاً في الموقع (Guided Surgery، AI Planning، All-on-X، Final Restorations، Crowns & Bridges). لو حضرتك موافقة ممكن تتوصل بيها، بس ده عكس قرار "زي الفيجما بالظبط"، فمستني رأيك.

**لينكات خارجية فيها مشكلة (صفحة Company):**
| النص | اللينك | النتيجة |
|---|---|---|
| Chicago Implant Institute | `https://chicagoimplantinstitute.com` | ⚠️ بيعمل redirect لموقع وصفات أكل |
| Vatech EzScan | `https://vatechezscan.com` | ❌ الدومين مش موجود |
| Implant Education Company | `https://www.implantedco.com` | ⏱ timeout (ممكن بطء) |
| Straumann (×3) | `https://www.straumann.com` | 403 للسكريبت، بيفتح في المتصفح |
| Medit | `https://www.medit.com` | 403 للسكريبت، بيفتح في المتصفح |

**صفحات قديمة لسه منشورة:** `/sample-page/`، `/hello-world/` (فورم الكومنتات بيبعت لـ `wp-comments-post.php`)، `/home-v2-concept/` (21 لينك `#`: Explore …، Read More ×5، Start now ×4، View all FAQs، Read clinician testimonials …).

**لينكات اليوتيوب:** كل الفيديوهات (Education Hub، Workflow Hub، MagnetiX، Photogrammetry، Temporary، Final، AI Planning) بتفتح عادي ✅. الـ share links بتاعة LinkedIn و X في صفحات المقالات حالياً بتشارك `localhost:8080`، ودي هتتظبط لوحدها لما الموقع يتنشر على الدومين الحقيقي.

---

## Update (same day): filled from the old site www.3ddx.com

Tool: `tools/fill-from-old-site-2026-12-16.php` (+ `tools/old-site-legal.json`). DB snapshot before the change: `Desktop/3DDX/db-backups/threeddx_before-old-site-fill_20261216.sql` (outside the repo).

- Privacy Policy and Terms and Conditions: full text from `/privacy-policy/` and `/terms-of-service/` (16 and 17 sections). The hero still says "Last updated: November 2026" (from Figma); the old site shows no date.
- Socials (footer + top bar): Facebook, X, YouTube, Instagram from the old site footer. LinkedIn and TikTok: not on the old site, still `#`.
- Join fine-tune: `https://calendly.com/3ddx-ft` (the old site's Fine-Tune booking link).
- Shop (mega menu): `https://shop.3ddx.com/`.
- My account and all "Start a … Case" buttons (74 stored values): `https://3ddiagnostix.com/newconnect-ui/` (old site's ORDER SERVICES; answers 200, the old `/auth/sign-in` answered 404). Seed scripts updated too.
- Webinars & Articles: 7 video links (2 featured + 5 library cards), matched by YouTube title. "Understanding the MagnetiX™ Design Technology" has no matching video on the old site.
- Link audit rerun: no 404s left.

Not on the old site (still open): License text, Equipment/Digital Solutions copy, LinkedIn/TikTok, Remote access, Digital storage services, iSmile Calendly (the only Calendly is Fine-Tune's), newsletter target (old site uses Mailchimp for WordPress; the list itself isn't visible from outside), MagnetiX and Workflow Hub PDFs, Implant tutorial video, Vatech EzScan (the old site links the same dead vatechezscan.com) and Chicago Implant Institute (same domain). The 8 "Explore more" articles exist as old blog posts on www.3ddx.com; not linked, since those URLs go away when the new site replaces the old one. The old blog also has one spam post (`/tippmixpro-telefonszam-…/`).
