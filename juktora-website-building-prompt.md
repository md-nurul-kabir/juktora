# AGENT PROMPT — Convert the existing Laravel + Vue project into the "Juktora Technologies" bilingual (English / বাংলা) company & portfolio website

> Paste everything below into your coding agent at the root of the existing repo.
> Attach the 4 reference screenshots (hero + Services dropdown, pricing cards, contact/brief form) to the same message.

---

## 0. Operating rules (read first)

1. You are a senior full-stack engineer (Laravel + Vue 3) **and** a careful UI designer. Work inside the **existing repo** and deliver end to end: database → backend API → admin panel → public site (English + Bengali) → emails → tests → docs. A field that exists in the DB but not in API/admin/public UI (or the reverse) is a bug.
2. **Design quality is the most important acceptance criterion** (§4, §13.5): eye-catching but clean, standard and restrained — *not* overloaded with effects. The Design QA checklist is a hard gate.
3. **Everything must be tested and confirmed working — especially image uploads** (§9.3, §13.4). “It should work” is not acceptable; show executed test output.
4. Work in the phases of §14. After every phase run `php artisan test` and `npm run build`; fix before moving on. Commit once per phase.
5. **Run commands yourself.** Never claim something works unless you executed it. If you cannot run PHP/Node/browsers, say so at the top of your final report and list what is unverified.
6. Do not stop to ask questions. Where this prompt is silent, choose the simplest option consistent with existing conventions and log it in `docs/DECISIONS.md` (decision + one-line reason).
7. **Screenshots = structural inspiration only.** They belong to another company (“juktik.digital”). Do NOT copy their text, brand name, discounts (“launch savings”, “25% off”), colours (blue/yellow/black), offset-colour-shadow cards, italic-serif accent phrases or monospace micro-labels. Our identity: **off-white surfaces + teal primary (user-changeable)**, Poppins headings, Inter body.
8. **No fabricated content.** No invented clients, testimonials, awards, statistics, prices, discounts, team members, addresses or certifications. Seed clearly editable placeholder copy; demo records only in a local-only demo seeder, titled “Sample …”. Use the exact brand text and contact data in §2.
9. When writing files from a shell, avoid heredocs containing quote characters (earlier automated runs silently corrupted Vue files that way). Prefer file-edit tools; after bulk edits grep for corrupted code (e.g. `emit(change`, unbalanced quotes).
10. Keep the existing architecture conventions (§1.2). Don’t add a second way of doing the same thing.

---

## 1. Current state of the repo (inspect first — do not assume)

The repo is a Laravel 13 / PHP 8.4 + Vue 3 SPA that began as a garment-factory site (“LSA Apparels”) and was (or is being) converted to a **buying-house** site. **Inspect before changing anything** and reuse what exists instead of rebuilding: `config/site.php` settings registry, `MediaService`, `UniqueSlug`, `ApiResponse::paginated`, `site_pages` CMS table, HTML sanitiser, `ImageUploader` / `RepeaterField` / `MultiSelect` / TipTap editor, `useResource`, `lib/alert.js`, permission seeder, Pest/Vitest setups. **Anything missing must be created as described here.**

### 1.1 Stack
Laravel 13, PHP 8.4, MySQL `utf8mb4_unicode_ci` (Bengali must work end to end), Sanctum **SPA cookie auth**, `spatie/laravel-permission`, `spatie/laravel-data`, Pest. Vue 3 SPA (Vite, Vue Router, Pinia, Tailwind 3, `lucide-vue-next`, `sweetalert2`, TipTap, `@vueuse/head`) served through a Blade catch-all; public site + `/admin` in one SPA (`PublicLayout`, `AdminLayout`, `BlankLayout`, lazy routes, `router.beforeEach` with `meta.requiresAuth` / `meta.permission`).

### 1.2 Conventions to keep
- Backend flow: **Route → FormRequest → thin Controller → Action (business logic) → DTO (spatie/laravel-data) → Model → API Resource**. Policies per module; `Gate::before` gives role `admin` everything.
- Every JSON response uses the envelope `{ "message": string, "data": … }` via `App\Support\ApiResponse`; paginated lists **must** use `ApiResponse::paginated()` → `data: { data: [...], meta: { current_page, last_page, per_page, total } }`.
- Uploads on the `public` disk via `MediaService` (store / replace / delete; delete old files on replace and on record delete). Resources return full URLs. Multipart updates use `POST` + `_method=PUT`. Booleans in `FormData` are `1/0`.
- Frontend: generic `useResource`, SweetAlert2 (`confirmDelete`, `toastSuccess`, `toastError`, `firstApiError`) for **every** create/update/delete, Lucide icons, shared component classes.

### 1.3 Pitfalls that already happened — must not regress
- Wrapping a `ResourceCollection` in the custom envelope drops pagination meta → always `ApiResponse::paginated()`.
- Never hide resource fields with `$request->routeIs(...)`; resources return a **stable key set** (`null`/`[]`; avoid `when()/whenLoaded()` for fields the frontend reads — eager-load explicitly).
- `UserResource` always returns `id, name, email, roles[], permissions[]` for the authenticated user.
- Public settings are cached; **every** settings write path (bulk save, image upload, delete) must clear the cache.
- Image-key allowlists come from the settings registry (single source of truth), never hard-coded in several files.
- Slugs from non-Latin titles can be empty → `UniqueSlug` falls back to `item-<random>`.

### 1.4 Frontend issues to fix in this work
- `prose` classes are used but `@tailwindcss/typography` may be missing → install/register.
- `.input` depends on form styling; Tailwind preflight sets `border-width: 0` → install/register `@tailwindcss/forms` **or** give `.input` an explicit `border`. Verify visually: border, ≥ 14 px left padding, ≥ 44 px height.
- Audit for invalid Tailwind utilities (e.g. `w-4.5`), dead components (`ConfirmButton.vue`), decorative admin search/bell (wire or remove).
- `ContactMessageController` authorises against the `Setting` policy → inquiries get their own policy/permission.
- Post/page/service/project HTML is rendered with `v-html` → sanitise server-side on save.

---

## 2. Target product

### 2.1 Brand (use verbatim)
- **Site name:** `Juktora Technologies` — short brand `Juktora` (wordmark may be shown as **JUKTORA**). Domain: **juktora.com** (production `APP_URL=https://juktora.com`; canonical URLs, sitemap and emails use `APP_URL`; local dev uses `http://localhost:8000`).
- **Tagline (EN):** `Built on Logic. Driven by Progress`
- **Description (EN, verbatim):** “Juktora Technologies is a software development and technology solutions company helping businesses digitize, automate, and grow through intelligent, AI-powered solutions. We specialize in web and mobile applications, custom business software, ERP systems, SaaS platforms and complex business challenges.”
  Usage: first sentence → hero lead; full text → `seo_default_description`, About intro and (trimmed) footer text.
- *Juktora* derives from *jukti* (logic/reasoning); About may explain this in one short paragraph.

### 2.2 Real contact details (seed exactly)
Email `rana.nurul.kabir66@gmail.com` · Phone `+880 1408512395` · WhatsApp `01933190565` (links normalised to `https://wa.me/8801933190565`) · admin notification email `rana.nurul.kabir66@gmail.com`. No address was provided → leave `address` empty and render nothing for it.

### 2.3 Services (seed as `services`, editable, bilingual)
Web Application Development · Mobile App Development (iOS & Android) · Custom Business Software · ERP Systems · SaaS Platform Development · AI-Powered Solutions & Automation · Inventory & Stock Management · E-commerce Websites · Food & Restaurant Websites / Ordering · Garments & Buying-House Websites and Systems · School & Education Management Systems · Real-Estate Websites & Listing Portals · Business Websites & Portfolios · Business Process Automation & Dashboards.
`is_featured` (landing page): the first six (Web, Mobile, Custom Business Software, ERP, SaaS, AI-Powered Solutions & Automation). Bangladesh-focused first, internationally presentable.

### 2.4 Languages
**English is the main language (default, un-prefixed URLs). Bengali (বাংলা) is a full secondary locale** for the *major* content: navigation/UI, landing page, services, pricing, about, FAQ, contact/brief form, emails, team bios. Projects, posts and categories may be Bengali-optional per item (fallback to English). Details in §6.

### 2.5 Site map
**Public:** Home (long landing page) · Services (+ detail) · Our Work (+ detail) · Pricing · Team · About · Contact (“Tell us what you want to build”) · FAQ · Insights (blog, optional, off by default) · `sitemap.xml`, `robots.txt`.
**Primary nav (exact):** **Services ▾ · Our Work · Pricing · Team · About** + CTA “Start a project” → `/contact`, language switcher, (Insights only when enabled). Contact/FAQ live in footer/CTAs.
**Admin:** everything needed to edit all of the above (§10.3), UI in English, content forms bilingual.

### 2.6 Must-have features (acceptance summary)
1. Main site + admin panel.
2. Admin adds **projects** (“Our work”): title, description, link, **one or many images**, plus category/tech stack/services/client/year/featured.
3. Admin adds **team members**: name, position (CEO, Software Engineer, Frontend, Backend, QA …), description, photo, links (website/LinkedIn/GitHub/…).
4. Admin updates the **logo** and settings, and has **Appearance**: multiple presets **or** custom colour → sets the primary colour across the whole site (public + admin).
5. **Long landing page** + Services, Our Work, Pricing, Team, About pages, elegant/modern/clean with clean fonts and consistent text sizes.
6. Contact/“tell us what you want to build” submissions are stored, **notify the admin by email** and send the visitor an **automatic thank-you email** (“we’ll get back to you as soon as possible”) in the visitor’s language.
7. **Bengali version** with a language switcher (EN default).
8. **Tests for every function and confirmed-working image uploads** (§13).
9. **Eye-catching, clean, standard UI — not overloaded with effects.**

---

## 3. Reference screenshot analysis (adopt vs. avoid)

| Screenshot | Adopt (structure) | Avoid |
|---|---|---|
| **Hero + nav** | Clean/floating nav with logo, links, **Services dropdown (2-column: title + one-line description + small arrow; footer row “View all services · Free consultation”)**, primary CTA at right. Hero: very large bold headline, short paragraph, one filled + one outline button, a right-hand visual/summary, then a **row of 4 trust points with icons** separated by thin dividers. | Their copy, discount badge, dark offer card with offset yellow shadow, italic-serif accent line, monospace eyebrows. |
| **Pricing** | Heading + sub-copy; **3 equal cards**: outlined badge pill, title, audience line, divider, price/“Custom quote” chip + duration, check-list, primary button + outline WhatsApp button; **one highlighted card** (tinted + “Most popular”). | Launch-offer banner, “25% off”, blue/green/black palette, tiny monospace text. |
| **Contact/brief** | Split layout: big headline “Tell us what you want to build.” + sentence + **“Prefer a direct conversation?” card** (WhatsApp, phone, email, hours); right a **large form card with numbered steps**: ① choose service as tiles ② contact info ③ project details. | Offset green shadow, monospace labels, their wording. |

Our twist: off-white page, white cards with hairline borders, 14–16 px radius, teal (changeable) primary, one soft elevation, Poppins headings, Inter body, small uppercase **Inter** eyebrows, and the key word of the hero headline highlighted in the primary colour (instead of italic serif).

---

## 4. Design system (hard requirements)

### 4.1 Tokens
| Token | Value |
|---|---|
| `bg` | `#FAFAF7` (off-white) |
| `surface` / `surface-alt` | `#FFFFFF` / `#F3F2EC` |
| `border` | `#E7E5DE` |
| `ink-900 / 700 / 500 / 400` | `#14181F / #2F3744 / #5B6472 / #8A93A0` |
| `brand-50…950` | CSS variables generated from the chosen primary (§5); default teal `#0D9488` = brand-600 |
| `on-brand` | text colour on solid brand backgrounds (white or dark, automatic) |
| `brand-text` | brand shade guaranteed ≥ 4.5:1 on `bg` (links/eyebrows) |
| `ink-footer` | `#0F172A` (footer only) |
Only neutrals + the single primary. No second accent colour. Status colours (green/amber/red) only in admin badges/alerts.

### 4.2 Typography (per locale)
- **English:** Poppins (600/700) headings, Inter (400/500/600) body. Scale (fluid `clamp`): H1 `clamp(2.5rem,5vw,3.75rem)/1.08` tracking −0.02em · H2 `clamp(1.75rem,3vw,2.5rem)/1.15` · H3 `1.25rem/1.35` · lead `1.125–1.25rem/1.6` muted · body `1rem/1.65` · small `0.875rem` · eyebrow `0.75rem` uppercase tracking 0.08em weight 600 in `brand-text`. Max paragraph width 65ch.
- **Bengali (`html[lang="bn"]`):** Poppins/Inter have no Bengali glyphs → use **Hind Siliguri** (600/700) for headings and **Noto Sans Bengali** (400/500/600) for body, loaded only when Bengali is active (or via `unicode-range`). Adjust: body line-height `1.8`, headings `1.3`, **no negative letter-spacing**, no tracking on eyebrows, slightly smaller H1 (`clamp(2.25rem,4.4vw,3.25rem)`). Latin digits everywhere (decision to log). Never mix fallback fonts visibly inside one word.
- Max 2 families per locale, max 5 weights total.

### 4.3 Layout & spacing
Container max 1200 px, 24 px padding (16 mobile). 8-pt scale (4/8/12/16/24/32/48/64/96). Section padding 96 px desktop / 64 px mobile; alternate `bg` / `surface-alt` bands sparingly. Section header pattern: eyebrow + H2 + lead (left-aligned by default, centred for 1–2 sections). **Layouts must tolerate Bengali text being longer/taller** (flexible card heights, no fixed-width buttons, no text clipping).

### 4.4 Components
- **Buttons:** 44 (md) / 52 (lg) px high, radius 12, weight 600; primary solid `brand-600` (hover `brand-700`, text `on-brand`); secondary white + border; ghost; optional trailing arrow icon. Identical set in public and admin.
- **Cards:** white, 1 px `border`, radius 16, padding 24–28; clickable cards: hover border → `brand-200`, `translateY(-2px)`, one shadow `0 8px 24px rgba(20,24,31,.06)`.
- **Chips/badges:** pill, 12 px text, `brand-50` bg + `brand-text`; outline variant for pricing badges.
- **Inputs:** 44 px, radius 12, 1 px border, ≥ 14 px horizontal padding, 2 px `brand-500` focus ring; labels above, helper/error below.
- **Icons:** Lucide only, 20 px, stroke 1.75. **Images:** `loading="lazy"`, explicit aspect-ratio (no layout shift), `object-cover`, radius 12–16, neutral placeholder when missing; cards use `thumb_url`, detail pages `url`.

### 4.4.1 Effects budget (strict)
Allowed: one-time **fade-up on scroll** (≤ 250 ms, disabled for `prefers-reduced-motion`), card hover lift, 150 ms colour transitions, one soft radial tint behind the hero. **Forbidden:** parallax, glassmorphism/blur panels, neon glows, gradient text, animated counters, marquees, auto-playing carousels, cursor effects, heavy shadows, more than one gradient per page, emoji as icons.

### 4.5 Responsive & accessibility
Mobile-first; tested at 375 / 768 / 1024 / 1280 / 1536 px; no horizontal scroll. Nav → drawer with accordion for Services. WCAG AA contrast, visible focus, semantic buttons/links, labelled fields, keyboard-operable accordion/dropdown/lightbox (Esc closes, focus trapped & restored), meaningful `alt`, `lang` attributes on the page and on the language-switcher links.

### 4.6 Per-page layout specs

**Home (long landing page), in this order**
1. **Hero** — 2 columns. Left: eyebrow chip (`hero_eyebrow`), H1 = tagline with `hero_highlight` word(s) coloured (default title “Built on Logic. Driven by Progress.”, highlight “Progress”), lead (first sentence of the description), buttons (“Start a project” → `/contact`, “View our work” → `/work`), **trust row of 4 items** (icon + short text from `hero_points`; defaults: “Web & mobile apps”, “ERP & business software”, “AI-powered automation”, “Bangladesh-focused, globally minded” — no numbers). Right: `HeroVisual` — if ≥ 1 featured project with images, two overlapping **browser-frame cards** with project covers; else a clean generic SVG wireframe (browser + cards) tinted with the brand colour. No stock photos.
2. **Clients strip** (only if ≥ 1 active client): “Trusted by” + greyscale logos; hidden otherwise.
3. **What we build** — featured services, 3-column cards (icon tile, title, 2-line description, “Learn more →”), link “View all services”.
4. **Featured work** — up to 6 projects, 3-column cards (cover 16:10, category chip, title, one-line summary, tech chips), “See all work”. Hidden if none.
5. **Solutions for Bangladeshi businesses** — 6 tiles (garments & buying houses, schools, real estate, food & restaurants, e-commerce, inventory/distribution) from CMS `home.sections.industries`, each linking to the related service.
6. **How we work** — 4 numbered steps (Discover → Design → Build → Launch & support) from CMS `home.sections.process_steps`; horizontal on desktop, vertical on mobile.
7. **Pricing teaser** — up to 3 active plans (highlighted one tinted) + “See all pricing”.
8. **Team teaser** — up to 4 members + “Meet the team”.
9. **Tell us what you want to build** — same split layout as the Contact page (§10.2) with the compact form (name, email, phone/WhatsApp, service, message) → same endpoint.
10. **FAQ** — 5–6 FAQs, accordion, “More questions? Contact us”.
11. **CTA band** — rounded `brand-50` card, H2, one sentence, primary button.
12. **Footer** (§10.1).
Sections hide when they have no data (except hero, how-we-work, solutions = CMS text).

**Services** — hero, grid of all active services (icon, title, description, ≤ 4 feature bullets, “Get a quote →” → `/contact?service=<slug>`), CTA. **Service detail** `/services/:slug`: breadcrumb, title, rich description, features, related projects, sticky CTA card.
**Our Work** — hero, category chips (+ All), search, 3-column grid, pagination (9/page), empty state. **Project detail** `/work/:slug`: breadcrumb; header (title, category chip, client, year, “Visit live site ↗” when `link_url`); **gallery** (large main + thumbnail strip, click → accessible lightbox with arrows/Esc); summary; rich description; tech chips; services used; previous/next; CTA.
**Pricing** — hero (“Pricing that fits your scope”), note that pricing is quoted per scope, plan cards (3-up desktop; badge, name, audience, price label chip, duration, checklist, primary “Get a quote” → `/contact?plan=<slug>` + WhatsApp outline button); highlighted plan tinted; when ≥ 2 distinct `group_key`s show a segmented control; FAQ block; CTA.
**Team** — hero, grid of cards (photo or initials avatar, name, position, 3-line bio, link icons), empty state.
**About** — hero, story (rich text; includes the §2.1 description and the *jukti* explanation), 3 value cards (mission/vision/values), 4 “How we think” principles, optional stats strip (only if stats exist), team teaser, CTA.
**Contact** — §10.2.

---

## 5. Theming / Appearance engine
**Goal:** the admin picks a preset or a custom colour; the whole site (public + admin) re-colours.

**Settings (group `appearance`):** `theme_mode` (`preset`|`custom`, default `preset`), `theme_preset` (default `teal`), `theme_custom_color` (`#RRGGBB`, nullable). Presets in `config/site.php` (`theme.presets`), exposed to admin: `teal #0D9488` (default), `emerald #059669`, `blue #2563EB`, `indigo #4F46E5`, `violet #7C3AED`, `rose #E11D48`, `orange #EA580C`, `slate #475569`.

**Palette algorithm (deterministic; identical in PHP and JS):** base hex = shade **600**; mix in sRGB: 50 = white×0.95 · 100 = white×0.90 · 200 = white×0.78 · 300 = white×0.60 · 400 = white×0.30 · 500 = white×0.12 · **600 = base** · 700 = black×0.18 · 800 = black×0.36 · 900 = black×0.52 · 950 = black×0.70 (`white×t` = `base + (white−base)·t`). `on_brand` = `#FFFFFF` if WCAG contrast(base, white) ≥ 4.5 else `#0B1220`; `brand_text` = first of 600/700/800/900 with contrast ≥ 4.5 on `#FAFAF7`. Implement `App\Support\ThemePalette::fromHex()` and `resources/js/lib/theme.js`; prove they match with the shared fixture `tests/fixtures/theme-palettes.json` (≥ 10 colours incl. very light and very dark), used by a Pest **and** a Vitest test.

**Delivery (no flash of wrong colour):** Tailwind `brand-*`, `on-brand`, `brand-text` map to CSS variables in channel form (`rgb(var(--brand-600) / <alpha-value>)`); replace every hard-coded brand/green hex in the codebase. `app.blade.php` inlines `<style>:root{--brand-…}</style>` computed server-side from current settings, plus `<meta name="theme-color">` and favicon link. `GET /api/v1/layout` returns `theme {mode, preset, primary, scale, on_brand, brand_text}`; the `site` store applies it on load/change.
**Admin → Appearance:** preset swatch grid + “Custom colour” (colour input + hex field), **live preview** (button, link, chip, card, input focus), contrast warning (“very light colour — button text will switch to dark”), “Reset to default”. Saving clears the settings cache and updates `:root` instantly in the admin SPA. Custom colour validated as `#RRGGBB`.

---

## 6. Internationalisation (English default + Bengali)

### 6.1 URLs & locale resolution
- `en` (default) un-prefixed: `/`, `/services`, `/work/:slug`; `bn` prefixed: `/bn`, `/bn/services`, `/bn/work/:slug`. Admin (`/admin`) and `/login` are un-prefixed and English-only UI.
- Vue Router: one set of named public routes under an optional `:locale(bn)?` param; a navigation guard sets the active i18n locale from it. Provide `useLocalePath()` (and a `<LocalizedLink>`) so **every internal public link keeps the current locale**; no raw hard-coded `to="/…"` in public components (add a test/grep that enforces it).
- Language switcher (header pill “EN | বাং”, also in mobile drawer and footer): swaps the prefix, keeps path + query + hash, sets `<html lang>`, stores the choice in `localStorage`. Visiting `/` with a stored `bn` preference redirects (client-side) to `/bn`; no automatic browser-language redirect.
- API locale: `X-Locale: en|bn` header (set by the axios interceptor from the current route) or `?lang=`; middleware `SetLocale` precedence: `lang` query → `X-Locale` → URL prefix (Blade/SPA controller) → default `en`; invalid values fall back to `en`. Responses carry `Content-Language` and `Vary: X-Locale`.

### 6.2 Static UI strings
`vue-i18n`; `resources/js/locales/en.json` (source of truth) and `bn.json` (lazy-loaded), namespaced keys (nav, buttons, forms, validation, empty states, footer, sections, errors, dates), English fallback. Backend: `lang/en` + `lang/bn` for public-facing API messages (inquiry success, validation messages used by public forms), budget/timeline option labels, email strings (use `laravel-lang/lang` for Bengali validation messages or write the needed subset).
Provide Bengali anchors (consistent terminology): Services = সেবাসমূহ · Our Work = আমাদের কাজ · Pricing = মূল্য · Team = আমাদের টিম · About = আমাদের সম্পর্কে · Start a project = প্রজেক্ট শুরু করুন · Contact = যোগাযোগ · Send brief = ব্রিফ পাঠান.

### 6.3 Dynamic content (database)
Use **`spatie/laravel-translatable`** (JSON columns `{"en": "...", "bn": "..."}`; `fallback_locale = en`; empty string ≙ missing).
| Model | Translatable columns |
|---|---|
| Service | `title`, `short_description`, `description`, `features` |
| Project | `title`, `summary`, `description` *(Bengali optional)* |
| ProjectCategory | `name` |
| TeamMember | `name`, `position`, `bio` |
| PricingPlan | `name`, `group`, `audience`, `price_label`, `price_note`, `duration_label`, `features`, `badge`, `cta_label` |
| Faq | `question`, `answer` |
| SitePage | `title`, `subtitle`, `body`, `meta_title`, `meta_description`, `sections` (whole JSON per locale: `{en:{…}, bn:{…}}`; public fallback **per section** to English when the Bengali array is empty) |
| Stat | `label` |
| Post (Insights) | `title`, `excerpt`, `body`, `meta_title`, `meta_description` *(Bengali optional)* |
| Settings (registry flag `translatable: true`) | `site_tagline`, `hero_*`, `header_cta_label`, `footer_about_text`, `footer_copyright`, `business_hours`, `autoreply_subject`, `autoreply_body`, `seo_default_*`, `address` |
Language-neutral (never translated): slugs (generated once from the English text; Bengali-only items use the fallback), `group_key` on plans (stable key for grouping/tabs), icons, URLs, emails, numbers, images, colours, `site_name`.
Migration wraps existing single-language values into `{"en": old}` for tables that already exist (posts, faqs, site_pages, stats, settings, …); migration test with legacy data.

### 6.4 API contract
- **Public** resources return **localized strings** for the requested locale with English fallback (`title: "…"`).
- **Admin** resources (`Admin…Resource`) return **both** locales for translatable fields: `title: { en: "…", bn: "…"|null }`, plus `bn_missing: ["title","description"]` helper.
- Input DTOs/FormRequests accept `title: { en (required for primary fields), bn (nullable) }`; max lengths apply per locale; HTML fields sanitised per locale.
- Search (`GET /projects?search=`, services, posts) matches both locales (`where('title->en','like',…)->orWhere('title->bn','like',…)`); ordering by English value.
- Emails use the inquiry’s `locale` (stored on `inquiries.locale`); the admin notification is always English and shows the visitor’s locale.

### 6.5 SEO for two languages
`<html lang>` set server-side and on the client; `og:locale` (`en_US` / `bn_BD`); canonical per locale URL; `hreflang` alternates (`en`, `bn`, `x-default`→English) in the SPA controller head and in `sitemap.xml` (`xhtml:link` alternates for every URL); server-rendered title/description/OG tags are localized (§9.8).

### 6.6 Admin UX for translations
Content forms get an **EN | বাংলা tab switcher** (components `LocalizedInput`, `LocalizedTextarea`, `LocalizedRichText`, `LocalizedRepeater`). English is required where the prompt says so; Bengali optional. Show a “Bengali missing” chip on list rows and a **“Missing Bengali”** filter; “Copy from English” button per field; dashboard widget “Content missing Bengali (n)”. Settings page shows EN/BN inputs for translatable settings.

### 6.7 Bengali content rules
Seed natural, simple, professional Bengali (not literal word-for-word) for every seeded **major** translatable field (services, pricing plans, FAQ, pages/home/about sections, hero, CTA, footer, nav/UI, emails). Drafts to use for the brand lines (edit if you can improve them):
- Tagline (bn): “যুক্তিতে গড়া, অগ্রগতিতে চালিত।”
- Description (bn): “যুক্তরা টেকনোলজিস একটি সফটওয়্যার ডেভেলপমেন্ট ও প্রযুক্তি সমাধানদাতা প্রতিষ্ঠান, যা বুদ্ধিদীপ্ত ও এআই-চালিত সমাধানের মাধ্যমে ব্যবসাকে ডিজিটাল, স্বয়ংক্রিয় ও আরও সমৃদ্ধ হতে সাহায্য করে। আমরা ওয়েব ও মোবাইল অ্যাপ্লিকেশন, কাস্টম বিজনেস সফটওয়্যার, ইআরপি সিস্টেম, স্যাস প্ল্যাটফর্ম এবং জটিল ব্যবসায়িক সমস্যার সমাধানে বিশেষজ্ঞ।”
- Auto-reply (bn) subject: “যুক্তরা টেকনোলজিস-এর সাথে যোগাযোগ করার জন্য ধন্যবাদ”; body: “প্রিয় {name}, আমাদের সাথে যোগাযোগ করার জন্য ধন্যবাদ। আপনার বার্তাটি (রেফারেন্স {reference}) আমরা পেয়েছি এবং যত দ্রুত সম্ভব আপনার সাথে যোগাযোগ করব।”
Record in `docs/CONTENT.md` that all Bengali seed text is **AI-drafted and needs native-speaker review** before launch.

---

## 7. Information architecture

**Public routes** (each also under `/bn`): `/` · `/services` · `/services/:slug` · `/work` · `/work/:slug` · `/pricing` · `/team` · `/about` · `/contact` (`?service=&plan=`) · `/faq` · `/insights`, `/insights/:slug` (only when enabled) · NotFound. Un-prefixed: `/login`, `/sitemap.xml`, `/robots.txt`.
**Admin routes** (`/admin`, `requiresAuth`): dashboard · services · projects (+ create/edit) · project-categories · team · pricing · pages/:slug (home, about, services, work, pricing, team, contact) · faqs · clients · inquiries (+ detail) · posts (if Insights enabled) · appearance · settings · users.

---

## 8. Database (new migrations only — never edit already-run migrations)
Migrations must upgrade an existing populated DB; local dev may use `migrate:fresh --seed`. Dropping obsolete tables is destructive → dedicated migration, note data loss in the report, document “back up before migrating”.

### 8.1 New tables (translatable columns are JSON, see §6.3)
- **`services`**: `id`, `title`, `slug` unique, `short_description`, `description` null, `icon` null (allow-listed Lucide), `features` json null (≤ 8 items ≤ 100 chars per locale), `is_featured`, `is_active` default 1, `sort_order`, timestamps.
- **`project_categories`**: `id`, `name`, `slug` unique, `sort_order`, `is_active`, timestamps.
- **`projects`**: `id`, `title`, `slug` unique, `project_category_id` FK null (`nullOnDelete`), `client_name` null, `summary` null, `description` null, `link_url` null (http/https only), `tech_stack` json null (≤ 12 strings, language-neutral), `year` smallint null, `cover_image_id` null (FK → project_images, `nullOnDelete`), `is_featured`, `is_active`, `sort_order`, timestamps.
- **`project_images`**: `id`, `project_id` FK cascade, `path`, `thumb_path` null, `alt` (translatable, null), `caption` (translatable, null), `width`, `height`, `sort_order`, timestamps.
- **`project_service`** pivot (`project_id`, `service_id`, composite PK, cascade).
- **`team_members`**: `id`, `name`, `position`, `bio` null, `photo` null, `links` json null (≤ 5 `{type: website|linkedin|github|x|facebook|email, url}`), `sort_order`, `is_active`, timestamps.
- **`pricing_plans`**: `id`, `name`, `slug` unique, `group_key` null, `group` null, `audience` null, `price_label` (default “Custom quote”), `price_note` null, `duration_label` null, `features` json, `badge` null, `is_highlighted`, `cta_label` null, `sort_order`, `is_active`, timestamps.
- **`inquiries`** (replaces `contact_messages`, copy existing rows): `id`, `reference` unique (`JT-` + zero-padded id), `type` (`contact|project_brief`), `locale` (`en|bn`), `name`, `email`, `phone` null, `company` null, `service_slug` null, `plan_slug` null, `budget` null (key), `timeline` null (key), `message`, `source_page` null, `status` (`new|contacted|closed`), `admin_notes` null, `auto_reply_status` (`sent|failed|skipped`), `admin_notified_at` null, `ip_address`, `user_agent`, timestamps.
- **`stats`** (reuse if present; optional): `label`, `value`, `icon`, `sort_order`, `is_active`. **`site_pages`** (reuse): `slug` (`home`,`about`,`services`,`work`,`pricing`,`team`,`contact`), `title`, `subtitle`, `hero_image`, `body`, `sections`, `meta_title`, `meta_description`.

### 8.2 Keep / change / drop
- **Keep:** `users`, roles/permissions, `settings`, `faqs`, `clients` (simplify: `name`, `logo`, `website`, `sort_order`, `is_active`), `posts` (+ category pivot if present; Insights).
- **Drop (garment/buying-house leftovers):** `products`, `product_categories`, `carousel_slides`, `banners`, `home_sections`, `machines`, `post_client` pivot, `contact_messages` (after copy), obsolete settings rows/files (`hero_image`, `facility_image`, `why_choose_image`, `about_profile_image`, `md_*`, footer featured-category keys …).

### 8.3 Seeders (idempotent)
`DatabaseSeeder` always runs: `RolePermissionSeeder`, `UserSeeder`, `ServiceSeeder` (the 14 services of §2.3, **EN + BN**), `ProjectCategorySeeder` (Web Apps, Mobile Apps, SaaS & AI, ERP & Inventory, E-commerce, Education, Real Estate, Business Websites — EN+BN), `PricingPlanSeeder` (*Business Website*, *E-commerce Store* (highlighted “Most popular”), *Custom Software & ERP*, *Mobile App*, *SaaS / AI Solution*, *Support & Maintenance* — all “Custom quote”, no discounts, EN+BN), `SitePageSeeder` (home incl. process steps + industries, about incl. values/principles, others intro — EN+BN), `FaqSeeder` (6 generic FAQs — EN+BN), `SettingSeeder` (registry defaults + §2.1/§2.2 data, EN+BN).
In `local`/`testing` it also runs `DemoContentSeeder`: 3 sample projects (“Sample project …”, no images), 4 sample team members (“Sample Member”), no clients. Demo users (`admin@…`, `editor@…`, password `password`) with a README warning.

---

## 9. Backend

### 9.1 Settings registry (`config/site.php`) — source of truth
Entry: `key, group, type (text|textarea|url|email|image|boolean|number|select|color), label, help, default (per locale where translatable), public, translatable`. Public API, admin schema, validation, image-key allowlist and seeding derive from it. Keys:
- **general:** `site_name` (“Juktora Technologies”), `brand_short` (“Juktora”), `site_tagline` ✱, `header_cta_label` ✱ (“Start a project”), `header_cta_link` (“/contact”)
- **branding (image):** `site_logo` (**no default** → text wordmark), `site_logo_dark` (for the dark footer; falls back to `site_logo`), `favicon`, `og_image`. SVG allowed **only** for logo/favicon, sanitised (e.g. `enshrined/svg-sanitize`), rendered only via `<img>`.
- **appearance:** `theme_mode`, `theme_preset`, `theme_custom_color`
- **hero:** `hero_eyebrow` ✱, `hero_title` ✱, `hero_highlight` ✱, `hero_lead` ✱, `hero_points` ✱ (one per line, ≤ 4)
- **contact:** `email`, `phone`, `whatsapp`, `address` ✱, `business_hours` ✱, `notification_email`
- **social:** `linkedin_url`, `github_url`, `facebook_url`, `x_url`, `youtube_url`
- **email:** `mail_from_name`, `autoreply_enabled` (default on), `autoreply_subject` ✱, `autoreply_body` ✱ (`{name}`, `{reference}`), `admin_notify_enabled` (default on)
- **footer:** `footer_about_text` ✱, `footer_copyright` ✱
- **seo:** `seo_default_title` ✱, `seo_default_description` ✱
- **features:** `show_insights` (default off), `show_whatsapp_button` (default on)
(✱ = translatable)
Derived and returned by `/layout` (not stored): `whatsapp_url`, `phone_href`. `ContactLinks::whatsapp($raw, $text = null)`: strip non-digits; if it starts with `880` keep; if it starts with `0` replace the leading `0` with `880`; if 10 digits starting with `1` prefix `880`; else `null`. (`01933190565 → 8801933190565`, `+880 1408-512395 → 8801408512395`).
Behaviour: `GET /api/v1/settings` → public keys only, localized, defaults applied, image URLs resolved; admin `GET /admin/settings` → `{schema, values({en,bn} for translatable), custom}`; `PUT /admin/settings` bulk-validates per type; image upload accepts only registry image keys; every write clears the cache; replacing an image deletes the old file.

### 9.2 Modules (full layer each: Model + factory, DTO, Actions, FormRequests, public Resource + `Admin…Resource`, Policy, Controllers)
**Service, ProjectCategory, Project (+ProjectImage), TeamMember, PricingPlan, Inquiry**, plus adapt **Client, Faq, Post, SitePage, Stat, User**.
- Actions: `Create…`, `Update…`, `Delete…`, `Reorder…` (services, categories, team, plans, clients, faqs, project images), `SubmitInquiry`, `SendInquiryEmails`, `BuildLayoutPayload`, `BuildHomePayload`.
- Rules: slugs via `UniqueSlug` (stable on rename, optional explicit override); `link_url` http/https only; list fields (`features`, `tech_stack`) trimmed, de-duplicated, length-limited; deleting a project category nulls its projects’ category; inactive records never appear publicly; ordering = `sort_order` then newest.
- Public resource shapes (full key set always): Service `{id,title,slug,short_description,description,icon,features[],is_featured}`; Project `{id,title,slug,category{id,name,slug}|null,client_name,summary,description,link_url,tech_stack[],year,cover{url,thumb_url}|null,images[{id,url,thumb_url,alt,caption,width,height}],services[{id,title,slug}],is_featured}`; TeamMember `{id,name,position,bio,photo|null,links[]}`; PricingPlan `{id,name,slug,group_key,group,audience,price_label,price_note,duration_label,features[],badge,is_highlighted,cta_label}`.

### 9.3 Media & image-upload pipeline (must be rock solid)
`MediaService` + `ImageProcessor` (Intervention Image v3 / GD):
- Validate: real image check via `finfo` **and** `getimagesize` (never trust client MIME/extension); allowed `jpg, jpeg, png, webp` (+ sanitised `svg` for logo/favicon, `ico` for favicon); max **5 MB** per file (logo/favicon/og 2 MB; SVG 200 KB); max 12 images per project; max pixel dimensions guard (e.g. 8000×8000) against decompression bombs.
- Process: auto-orient from EXIF, **strip EXIF/GPS**, downscale so the longest edge ≤ 2000 px, generate an 800 px-wide thumbnail, keep format (jpg/png/webp), randomised file names (ULID) under `projects/{id}/`, `team/`, `clients/`, `branding/`, `pages/`, `posts/`, `editor/`. Record `width/height`.
- Replace = store new → update DB → delete old (+ thumb); delete record = delete files; transactional ordering so a failed DB write does not leave a half-updated state; `php artisan media:prune` removes orphaned files (dry-run flag).
- Resources build URLs with `Storage::disk('public')->url()`; `APP_URL` + `php artisan storage:link` are required and documented; a startup check (`php artisan site:doctor`) verifies the symlink, writable `storage`, GD/Imagick presence, `upload_max_filesize`/`post_max_size`/`max_file_uploads`, `APP_URL` scheme/host, and prints fixes.
- **Multi-image upload = one request per file** (sequential queue from the browser) so `post_max_size`/`max_file_uploads` limits never block a batch; endpoint `POST /admin/projects/{id}/images` accepts a single `image` (+ optional `alt`, `caption`). `PostTooLargeException` and other upload failures are converted to a friendly JSON 422/413 `{message, errors}` instead of an HTML error page.
- Docs: nginx `client_max_body_size`, PHP ini values, shared-hosting notes.
- Every upload flow below is covered by tests (§13.4): site logo, dark logo, favicon, OG image, project images, team photo, client logo, page hero image, post cover, editor inline image.

### 9.4 HTML sanitisation
Sanitise all rich-text HTML on save with an allow-list purifier (`p, br, h2–h4, strong, em, u, ul, ol, li, blockquote, a[href|target|rel], img[src|alt], figure, figcaption, code, pre`); strip `<script>`, `on*=`, `javascript:` URLs. Editor images use `POST /admin/uploads/image` (`uploads.create`).

### 9.5 Public API (`/api/v1`, no auth; locale per §6.1)
| Endpoint | Notes |
|---|---|
| `GET /layout` | `{ locale, locales, settings(public, localized), theme, nav_services[active], footer{services[≤6]}, social[], features, whatsapp_url, phone_href }` |
| `GET /home` | `{ page, hero, featured_services[], featured_projects[≤6], industries[], process_steps[], pricing_teaser[≤3], team_teaser[≤4], faqs[≤6], clients[] }` — empty arrays when empty (never 500) |
| `GET /services`, `/services/{slug}` | active only; detail has `related_projects[≤3]` |
| `GET /project-categories` | active, with `projects_count` |
| `GET /projects` | filters `category`, `service`, `search`; paginated 9 via `ApiResponse::paginated` |
| `GET /projects/{slug}` | gallery, services, `previous`/`next`; 404 if inactive |
| `GET /pricing-plans`, `/team`, `/faqs`, `/clients` | active, ordered |
| `GET /pages/{slug}` | CMS allow-list; sections fall back per-section to English |
| `GET /posts`, `/posts/{slug}` | only when `show_insights` is on, else 404 |
| `POST /inquiries` | §9.6 (throttle 5/min/IP + 30/day/IP) |
| `GET /sitemap.xml`, `/robots.txt` | non-API routes, both locales |

### 9.6 Inquiries & automatic emails
**`POST /api/v1/inquiries`** (Contact page + landing “Tell us what you want to build” form)
- Fields: `name` (req ≤ 100), `email` (req, `email:rfc`), `phone` (opt, digits/space/+/-/() 7–20), `company` (opt), `service` (opt: slug of an active service or `other`), `plan` (opt: slug of an active plan), `budget` (opt key: `not_sure|under_50k|50k_150k|150k_500k|above_500k`), `timeline` (opt key: `asap|within_1_month|1_3_months|flexible`), `message` (req 10–5000), `source_page` (opt), honeypot `website` (must be empty). Option **labels** are localized from lang files; stored values are keys.
- `type = project_brief` when any of service/plan/budget/timeline is present, else `contact`. `locale` stored from the request locale.
- Honeypot filled → respond **201 as if successful but store and send nothing**.
- Response `201`: localized `message` (“Thank you — we’ve received your message and will get back to you as soon as possible.” / Bengali equivalent) + `data: { reference }`. After save: set `reference` (`JT-000123`), store IP/UA, call `SendInquiryEmails`.

**Emails** (Mailables, HTML + plain-text, 600 px responsive, styled with the current primary colour computed at send time; logo `<img>` only when an absolute URL exists, else the text wordmark):
1. **Auto-reply to the visitor** (when `autoreply_enabled`), **in the visitor’s locale**: default subject “Thank you for contacting Juktora Technologies”; default body “Hi {name}, thank you for contacting us. We’ve received your message (reference {reference}) and we’ll get back to you as soon as possible.” (Bengali defaults in §6.7), both editable in Settings → Email per locale; followed by a summary (service, plan, budget, timeline, message excerpt) and our email/phone/WhatsApp. `Reply-To` = notification email.
2. **Admin notification** (when `admin_notify_enabled`) to `notification_email`, English: all fields + visitor locale, buttons “Reply by email”, “Open WhatsApp” (prefilled greeting if a phone exists), “Open in admin”. `Reply-To` = visitor.
- Sending **never breaks the submission**: try/catch + log, set `auto_reply_status` (`sent|failed|skipped`) and `admin_notified_at`, still 201. Mailables are `ShouldQueue`; default `QUEUE_CONNECTION=sync` (no worker needed), `database` optional and documented.
- Admin Settings → Email: **“Send test email”** (`POST /admin/settings/test-email`, throttled) → auto-reply template to the logged-in admin, in the selected locale.
- `.env.example`: all `MAIL_*` keys commented (SMTP host/port/encryption/user/password, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`), no secrets. Docs: Gmail SMTP needs an App Password; a domain mailbox (e.g. `hello@juktora.com`) with SPF/DKIM is better for deliverability.

### 9.7 Admin API (`/api/v1/admin`, `auth:sanctum`, policy-guarded)
`apiResource` (+ `reorder` where relevant) for `services`, `project-categories`, `projects` (+ image endpoints: add single image, delete, reorder, set cover, update alt/caption), `team`, `pricing-plans`, `clients`, `faqs`; `pages/{slug}` GET/PUT; `inquiries` (filters `status`, `type`, `locale`, `search`, date range; show; `PUT` status/notes; delete; `GET inquiries/export` CSV); `settings` (+ `settings/image`, `settings/test-email`); `uploads/image`; `meta` (icons, theme presets, option keys/labels, locales); `users`; `posts` (+ publish/unpublish) when Insights is used. Lists support `search`, `per_page`, sensible filters (`missing_bn=1`). Multipart updates via `POST` + `_method=PUT`.

### 9.8 SEO for a SPA (WhatsApp/Facebook previews matter in Bangladesh)
The Blade catch-all is served by `SpaController`, which parses the optional `bn` prefix and resolves **server-side** `<title>`, description, canonical, `hreflang`, `og:*`, `twitter:*` for `/`, static pages, `/services/{slug}`, `/work/{slug}` (cover as `og:image`), `/insights/{slug}` in the right language; falls back to SEO defaults. Organization JSON-LD on `/`. The client also updates head via `@vueuse/head` on navigation. Admin pages are `noindex`.

### 9.9 Permissions
| Permission | admin | editor |
|---|---|---|
| `projects.manage`, `services.manage`, `team.manage`, `pricing.manage`, `project-categories.manage`, `pages.manage`, `faqs.manage`, `clients.manage`, `inquiries.manage`, `uploads.create` | ✅ | ✅ |
| `posts.create/update/publish` | ✅ | ✅ |
| `posts.delete` | ✅ | ❌ |
| `settings.manage` (Appearance, logo, Email), `users.manage` | ✅ | ❌ |
Remove obsolete permissions (`products.manage`, `machines.manage`, `carousel.manage`, `banners.manage`, `product-categories.manage`, `post-categories.manage`, `homepage.manage`, `messages.manage`) via migration. Each module has a Policy registered in `AppServiceProvider`; the sidebar hides inaccessible items; the backend is the source of truth.

### 9.10 Security checklist
CSRF/Sanctum correct for the SPA; admin login throttled; `APP_DEBUG=false` in production docs; all uploads validated server-side; sanitised HTML/SVG; no user-controlled file names/paths; rate limits on inquiries/test-email/search; no user enumeration on login; CORS minimal; `.env` secrets never committed.

---

## 10. Frontend

### 10.1 Structure & shared pieces
```
resources/js/
  stores/       auth.js, site.js          // site.js: layout payload for the current locale; applies theme to :root
  i18n/         index.js, useLocalePath.js
  locales/      en.json, bn.json
  lib/          api.js (adds X-Locale), alert.js, icons.js, theme.js, seo.js, format.js
  composables/  useResource.js, useReveal.js, useSeo.js
  components/
    layout/     SiteHeader, ServicesDropdown, LanguageSwitcher, MobileMenu, SiteFooter, WhatsAppFab, BackToTop
    ui/         Button, SectionHeader, Card, Chip, Badge, Accordion, Modal, Lightbox, Pagination, EmptyState, Skeleton, ImagePlaceholder, Avatar, LocalizedLink
    home/       Hero, HeroVisual, TrustRow, ServiceGrid, FeaturedWork, IndustriesGrid, ProcessSteps, PricingTeaser, TeamTeaser, BriefSection, FaqSection, CtaBand
    forms/      InquiryForm (compact + full), ServiceTiles
    admin/      RichTextEditor (image upload), ImageUploader, MultiImageUploader, RepeaterField, TagInput, MultiSelect, ThemePicker, SortableList, SettingsField, LocalizedInput, LocalizedTextarea, LocalizedRichText, LocalizedRepeater
  layouts/      PublicLayout, AdminLayout, BlankLayout
  pages/public/ Home, Services, ServiceDetail, Work, ProjectDetail, Pricing, Team, About, Contact, Faq, Insights, InsightDetail, Login, NotFound
  pages/admin/  Dashboard, services/, projects/, project-categories/, team/, pricing/, pages/Edit, faqs/, clients/, inquiries/, appearance/, settings/, users/, posts/
```
**Header:** logo image if `site_logo`, else text wordmark (`Juktora` in Poppins 600 / Hind Siliguri in bn, with a tiny `TECHNOLOGIES` label); nav per §2.5; **Services dropdown** = 2-column list from `nav_services` (icon, title, one-line description) + footer row “View all services →” / “Free consultation”; hover (150 ms intent) **and** keyboard/touch; sticky with hairline border after scroll; `LanguageSwitcher`; mobile drawer with accordion.
**Footer:** `ink-footer`; 4 columns — brand (logo for dark bg or white wordmark, `footer_about_text`, social icons), Services (top 6), Company (About, Our work, Pricing, Team, FAQ, Contact, Insights if on), Contact (email, phone, WhatsApp, hours, address if set); bottom bar `© {year} {footer_copyright or site_name}`.
**WhatsApp FAB:** one small brand-coloured button bottom-right (`whatsapp_url`), toggled by `show_whatsapp_button`, never overlapping BackToTop.

### 10.2 Contact page (“Tell us what you want to build”)
Two columns (stack on mobile). **Left:** eyebrow, H1 “Tell us what you want to build.” (bn equivalent), one sentence (“Share a short brief and we’ll reply with next steps” — no fixed SLA unless the admin edits it), **“Prefer a direct conversation?” card**: WhatsApp button, phone (`tel:`), email (`mailto:`), business hours (if set). **Right:** large form card with three numbered steps: ① **What do you need?** (`ServiceTiles` from active services + “Something else”; preselected from `?service=`; plan from `?plan=` as a chip) ② **Your details** (name, email, phone/WhatsApp, company) ③ **Project details** (budget select, timeline select, message; submit “Send brief”). Client validation mirrors server rules; inline errors from 422 (localized); hidden honeypot; spinner/disabled while sending; on success replace the form with a confirmation (check icon, “Thank you!”, reference ID, “We’ve emailed you a confirmation”) + SweetAlert2 toast; on failure keep the data and show retry. The landing `BriefSection` reuses `InquiryForm` (compact) and endpoint.

### 10.3 Admin panel UX
- Sidebar (permission-gated): Dashboard, Services, Projects, Project Categories, Team, Pricing, Pages, FAQs, Clients, **Inquiries** (new-count badge), Posts (if enabled), **Appearance**, Settings, Users.
- Every list: search + filters (+ “Missing Bengali”), icon actions, “Showing X to Y of Z results”, SweetAlert2 confirm on delete and toasts on every mutation, empty states, skeletons. Sortable lists: up/down (or drag) → `reorder`; inline `is_active` toggle.
- **Projects form:** localized title/summary/description (TipTap with inline image upload), slug (optional), category, client, year, link, tech stack (`TagInput`), services (`MultiSelect`), featured/active, and **`MultiImageUploader`**: pick several files; client pre-validation (type/size); **sequential upload, one request per file, per-file progress + retry**; preview; reorder; set cover; edit alt/caption (EN/BN); delete with confirm.
- **Team form:** localized name/position/bio, photo (`ImageUploader`), links repeater, active.
- **Pricing form:** localized fields, `group_key`, features repeater (localized), badge, highlighted, active. **Services form:** localized title/short/rich description/features, icon select, featured/active.
- **Pages editor:** localized title/subtitle/body + hero image + `LocalizedRepeater` sections per slug schema (home: `process_steps[]`, `industries[]`; about: `values[]`, `principles[]`; others intro only).
- **Inquiries:** table (reference, name, service, locale, status, received), filters, detail view with all fields, **status select**, internal notes, quick actions (Reply by email, Open WhatsApp), delete, **CSV export**, auto-reply status indicator.
- **Appearance:** §5. **Settings:** schema-driven tabs (General, Branding, Hero, Contact, Social, Email, Footer, SEO, Features, Advanced custom key/value) with EN/BN inputs for translatable settings; image fields via `ImageUploader`; “Send test email”.
- **Dashboard:** real counts (projects, services, team, plans, new inquiries), content missing Bengali, latest 5 inquiries, quick links.
- Delete dead/duplicated code and anything garment/buying-house related.

---

## 11. Removal checklist (garment / buying-house leftovers)
Delete models, migrations usage, controllers, resources, policies, DTOs, actions, requests, routes, seeders, factories, tests, Postman entries, frontend pages/routes/nav/footer/sidebar items, stats and copy for: products, product categories, carousel slides, banners, home sections, machines, post↔client pivot, “About widget”, “Latest Read”, showcase. Then `grep -rniE "garment|apparel|LSA|buying house|factory|knitwear|denim|machine|carousel|banner|showcase" app database routes resources tests docs postman` → only intentional matches remain (service names such as “Garments & Buying-House Websites”); `php artisan route:list` shows no obsolete routes. Update `SETUP_GUIDE.md`, README, Postman collection.

---

## 12. Content & copy rules
Honest, concise placeholder copy; list all seeded text in `docs/CONTENT.md` (flag Bengali as needing native review). Never claim years of experience, project counts, response-time guarantees, certifications, awards or client names. Do not reuse the reference site’s phrases.

---

## 13. Tests (write them, run them, make them pass — “tests for all functions”)
Targets: backend line coverage ≥ 85% on `app/` (if PCOV/Xdebug is available; otherwise report “not measurable”), frontend coverage ≥ 70% for `components/` + `lib/` + `stores/`.

### 13.1 Backend — Pest (`RefreshDatabase`, `Mail::fake()`, `Storage::fake('public')` unless noted)
**Contract/infrastructure:** every paginated endpoint returns `data.data[]` + `data.meta.*`; every success has a non-empty `message`; every 422 has `errors` keyed by field; exact key sets for public and admin resources.
**Settings registry:** image-key allowlist == registry image keys; unknown key → 422; public settings contain only `public` keys, localized, defaults, resolved image URLs; cache cleared after every write; `site_logo` default `null`; translatable settings stored/returned as `{en,bn}` in admin and localized in public.
**Theme:** `ThemePalette` matches the shared fixture; `on_brand`/`brand_text` correct for very light/dark colours; custom colour validation (`#12ab9f` ok; `red`, `#fff`, `#12ab9` rejected); `/layout.theme.primary` follows `theme_mode`; Blade output contains the inlined `--brand-600`.
**i18n:** locale resolution precedence (`lang` > `X-Locale` > URL prefix > default; invalid → `en`); `Content-Language`/`Vary` headers; public resources localized with fallback to English when Bengali is empty/missing; admin resources return both locales + `bn_missing`; FormRequests require `en` on primary fields, accept optional `bn`, enforce per-locale max lengths; slugs identical across locales and generated once; Bengali-only title → non-empty unique slug; search matches EN and BN text; `missing_bn` filter; per-section page fallback; migration test wrapping legacy single-language values into `{"en": …}`; seeded **major** content has non-empty Bengali for every translatable field (parity test over services, plans, FAQs, pages, hero/footer/email settings); backend `lang/en` ↔ `lang/bn` key parity; budget/timeline labels localized.
**Per module** (Services, ProjectCategories, Projects, ProjectImages, Team, PricingPlans, Clients, Faqs, Pages, Inquiries, Settings, Users, Posts): admin CRUD + validation; editor allowed/forbidden per §9.9; guest 401; reorder persists; inactive hidden publicly; files stored on create, **old file removed on replace**, **files removed on delete**.
**Projects:** single-image-per-request upload (limit 12, >12 rejected), thumbnail created, first image becomes cover, set-cover, reorder, delete image (cover reassigned/nulled), project delete cascades rows + files, `link_url` http/https only (`javascript:` rejected), list fields trimmed/de-duplicated, category/service/search filters, pagination, `previous/next`.
**Public:** `/layout`, `/home` (exact keys; empty DB → empty arrays; limits respected; locale applied), service detail related projects, pricing groups via `group_key`, team, pages allow-list, `/posts` 404 when `show_insights` off.
**Contact helpers:** `ContactLinks::whatsapp` table-driven (`01933190565`, `+880 1933-190565`, `8801933190565`, `1933190565`, garbage → `null`); `phone_href`.
**Inquiries & email:** valid brief → 201, `type=project_brief`, `reference` format `JT-000001`, IP/UA/locale stored; plain contact → `contact`; per-field validation errors (localized); honeypot → 201 but nothing stored/sent; throttle (6th request/minute → 429, daily cap); **auto-reply** sent to the visitor with configured subject/body placeholders replaced, `Reply-To` set; **Bengali submission → Bengali subject/body**; **admin notification** to `notification_email` with all fields (English); toggles respected; mailer exception → still 201 with `auto_reply_status=failed`; test-email endpoint (admin only, throttled, locale param); status/notes update; CSV export content/headers/permission; unknown service slug → 422.
**Sitemap/SEO:** `/sitemap.xml` lists static pages + active services/projects in both locales with `xhtml:link` alternates; `/robots.txt`; `GET /work/{slug}` HTML contains the localized `<title>`, `og:image`, `og:locale`, canonical and `hreflang`; `GET /bn/work/{slug}` returns Bengali meta (fallback English); unknown slug → generic meta; Organization JSON-LD on `/`.
**Removal & migrations:** old routes (`/api/v1/products`, `/machines`, `/carousel…`, `/contact`) → 404; obsolete permissions gone; legacy `contact_messages` rows copied into `inquiries`; seeders idempotent (twice, no duplicates); permission-matrix test (role × endpoint → status).

### 13.2 Frontend — Vitest + `@vue/test-utils` (`npm run test`)
`lib/theme.js` vs the shared fixture; `site` store applies CSS variables; **i18n: `en.json` ↔ `bn.json` key parity (no missing/empty/extra keys, same `{placeholders}`)**; `useLocalePath` keeps locale; `LanguageSwitcher` preserves path/query/hash and sets `<html lang>`/storage; api interceptor sends `X-Locale`; a lint-style test fails on hard-coded internal public links without locale; `Button`, `Chip`, `Accordion` (keyboard), `Modal/Lightbox` (Esc, focus trap, arrows); `SiteHeader` + `ServicesDropdown` (hover + keyboard, mobile accordion); `InquiryForm` (validation, honeypot, success/failure, query preselection, Bengali labels/errors); **`MultiImageUploader` (client validation of type/size, sequential requests, per-file progress/retry, reorder, set cover, delete)**; `ImageUploader`; `Localized*` components (tab switch, “copy from English”, missing indicator); `ThemePicker` (preset, hex validation, contrast warning); `RepeaterField`; `TagInput`; auth store `can()`; router guard; `useResource` pagination parsing; `icons.js` vs `tests/fixtures/icons.json` (same fixture as the Pest test on `config('site.icons')`).

### 13.3 End-to-end (Playwright — required unless browsers cannot be installed; then say so)
Run against a built app with `MAIL_MAILER=log` (or Mailpit) and real file uploads from `tests/fixtures/images/`. Flows: (1) visit every public route in **EN and BN** at 375 and 1280 px — no console errors, no failed requests, no horizontal overflow; (2) submit the Contact form and the landing brief in EN and BN → confirmation UI + correct-language email captured; (3) log in as admin → create a service (EN+BN), a project with **3 images** (reorder, set cover, delete one), a team member with photo + links, a pricing plan; (4) upload logo (SVG then PNG), favicon; switch theme to “indigo” and to custom `#FDE047`; (5) assert on the public site: every uploaded image URL returns **HTTP 200 with an `image/*` content-type** and renders (`naturalWidth > 0`), theme variables changed, Bengali pages show Bengali content with English fallback where Bengali is missing; (6) editor login cannot reach Settings/Users.

### 13.4 Image-upload test matrix (every flow; both Pest and E2E where noted)
Flows: site logo, dark logo, favicon, OG image, project images (multi), team photo, client logo, page hero image, post cover, editor inline image. For each: **valid** jpg/png/webp stored and URL returned; **large** (4000×3000) downscaled to ≤ 2000 px + 800 px thumbnail (where applicable); **EXIF-rotated** image saved upright, EXIF/GPS stripped; **oversize** → 422 with a friendly message; **wrong type** (text file renamed `.jpg`) → 422; **corrupt/zero-byte** → 422; **SVG** accepted only for logo/favicon and a malicious SVG (`<script>`, `onload`, external refs) is sanitised or rejected; **replace** deletes the old file (+ thumb); **delete record** removes files; **editor role** may upload project/team/client/page/post images but **not** logo/favicon/OG (403); `PostTooLarge` → JSON error, not HTML; **multi-upload of 12 images sent sequentially succeeds even when total size > `post_max_size`**; 13th image rejected; URL shape correct for the current `APP_URL` (E2E: HTTP 200 + `image/*`); `php artisan site:doctor` reports correctly for a missing symlink (test with a temp disk). Fixtures are generated by a script (`tests/fixtures/images/make.php`) so they are reproducible.

### 13.5 Design QA gate (hard requirement — capture and review screenshots yourself)
Screenshots of Home, Services, a Service detail, Work, a Project detail, Pricing, Team, About, Contact, Login and 4 admin screens at **375 / 768 / 1280 / 1536 px**, in **English and Bengali**, in teal **and** one other preset **and** an extreme custom colour (`#FDE047`); save under `docs/design-qa/`. Fix until all pass:
- [ ] Only the §4.1 tokens; no stray hex colours; the primary colour is used consistently (buttons, links, chips, focus, icons).
- [ ] Two font families per locale; the type scale is applied consistently; no body text < 14 px (eyebrows/chips 12 px).
- [ ] Consistent section padding, header pattern, grid alignment; nothing touches the viewport edge on mobile.
- [ ] Buttons share height/radius/weight; inputs 44 px with border + padding; cards share radius/border/shadow.
- [ ] Hero is striking but clean (strong headline, clear CTAs, balanced visual); the first viewport shows value + CTA on desktop and mobile.
- [ ] Effects budget respected (§4.4.1) — no forbidden effects.
- [ ] Images never shift layout; missing images show tidy placeholders; long titles and **longer Bengali text** don’t break cards, buttons or the nav (check at 375 px).
- [ ] Bengali typography: correct fonts, line-height, no negative tracking, no tofu glyphs.
- [ ] Contrast AA for text/links/buttons, incl. the yellow custom colour (dark button text).
- [ ] The admin panel uses the same tokens and feels consistent (tables, forms, modals, toasts, language tabs).
- [ ] Lighthouse (if available) on Home EN and BN: mobile Performance ≥ 85, Accessibility ≥ 95, SEO ≥ 95.

### 13.6 Build, static checks, manual QA
`npm run build` clean; `php artisan route:list` sane; formatter (Pint) clean; no `console.error` clicking through every page; §11 grep passes.
Manual script: `composer install && npm install && cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed && php artisan storage:link && php artisan site:doctor && npm run build && php artisan serve`, then verify: (1) fresh site shows the text wordmark, teal theme, tagline/description exactly as in §2.1, seeded services/pricing/FAQ in EN and BN, contact data of §2.2; (2) upload logo (SVG + PNG) and favicon → header/footer/tab update; (3) Appearance: indigo → whole site and admin re-colour; custom `#F97316` works; `#FDE047` → dark button text; reset → teal; (4) add a project with 3 images (reorder/set cover/delete) → appears on Home (if featured), Work, detail gallery/lightbox, service “related work”, sitemap; (5) add a team member (LinkedIn + website) → Team + Home teaser; (6) edit a pricing plan → Pricing + Home teaser; (7) submit both forms in **EN and BN** → success state, admin notification and visitor thank-you emails (paste the rendered emails into the report), inquiry listed with reference; change status; export CSV; (8) disable auto-reply → no visitor email; “Send test email” works; (9) editor can manage content/inquiries but not Settings/Appearance/Users; (10) mobile 375 px usable in both languages; (11) share a project URL → correct OG/hreflang tags in both languages.

---

## 14. Phased execution plan
0. **Baseline:** inspect repo, run existing tests/build, fix failures, create `docs/DECISIONS.md`.
1. **Database, translatable models, seeders (EN + BN)**, settings registry, `MediaService`/`ImageProcessor`/`UniqueSlug`/sanitiser (reuse or create), removal of obsolete backend modules. Tests for migrations/seeders/i18n/media.
2. **Backend modules, public/admin API, locale middleware, inquiries + emails, SEO controller, `site:doctor`** with Pest tests per module (including the upload matrix).
3. **Theming + design foundation:** Tailwind tokens/plugins, CSS-variable palette, `ThemePalette` + `theme.js` + fixtures, Bengali/English font stacks, vue-i18n + locale routing + switcher, shared UI components, layouts (header/footer/FAB), `site` store. Vitest for shared pieces.
4. **Public pages** (§4.6, §10.1–10.2) in EN and BN, incl. forms.
5. **Admin screens** (§10.3) incl. localized forms, `MultiImageUploader`, Appearance, Settings, Inquiries.
6. **Hardening:** full test pass, Playwright (EN + BN + uploads), **Design QA gate**, accessibility pass, dead-code removal, docs (`SETUP_GUIDE.md`, `docs/CONTENT.md`, Postman collection regenerated).

---

## 15. Definition of done / final report
Done only when **all** are true: `php artisan test` green · `npm run test` green · `npm run build` green · Playwright green (or explicitly reported as not runnable) · **every image-upload flow in §13.4 passes in Pest and E2E** · manual QA script passes in EN and BN · Design QA gate passes with screenshots in `docs/design-qa/` · §11 grep clean · both emails verified (rendered output included in the report).
Final report: (1) what you could and could not execute, (2) test counts/results and coverage numbers, (3) migrations list and data-loss notes, (4) decisions/deviations (`docs/DECISIONS.md`), (5) exact setup/run commands incl. mail/queue/PHP-ini/nginx configuration, (6) screenshots index, (7) a table of every upload flow with its test names and result, (8) known limitations and follow-ups (e.g. “Bengali copy needs native review”).
