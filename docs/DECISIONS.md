# Decisions log

One line per decision: what was decided and why. Newest work is the Juktora conversion (Nov 2026).

## Product & content
- **Address seeded as "Monoara Housing, Pallabi, Dhaka, Bangladesh"** (bn: মনোয়ারা হাউজিং, পল্লবী, ঢাকা, বাংলাদেশ) — provided by the owner after the brief (the brief said "no address"); it is translatable and editable in Settings → Contact.
- **Business hours left empty** — no hours were provided; the UI hides the row until the admin sets them.
- **All pricing plans show "Custom quote"** with a "quoted after a short discovery call" note — no prices or discounts were provided, so none are invented.
- **No stats are seeded** — the About stats strip only appears once the admin adds real numbers.
- **Bengali copy is AI-drafted** — every Bengali seed string needs native-speaker review before launch (listed in docs/CONTENT.md).
- **Latin digits in both languages** (e.g. "৳50,000", "1–3 মাস") — consistent with prices/phone numbers and easier to scan; enforced by Pest and Vitest tests.

## Architecture
- **Kept the existing conventions** (FormRequest → thin controller → Action → spatie/laravel-data DTO → model → API resource; `ApiResponse` envelope; `MediaService`; `UniqueSlug`; `HtmlSanitizer`) and rebuilt the domain modules around them.
- **Partial updates via `Optional` DTO properties** — `AdminRequest` makes every field `sometimes` on PUT, drops nested rules for fields not sent, and the DTO only contains sent fields. Inline toggles (`{is_active: false}`) therefore use the same endpoint.
- **One generic `SaveRecord` + `ReorderRecords`** instead of near-identical per-module create/update bodies; per-module `Create…/Update…/Delete…` actions still exist as the public seam.
- **One `PermissionPolicy` base** — each module policy only names its permission; `Gate::before` grants admins everything.
- **Post categories removed** — the brief lists `post-categories.manage` among obsolete permissions; Insights is optional and off by default, so posts stay uncategorised.
- **Stats kept** (optional About strip), managed under `pages.manage`.
- **FAQ flag renamed `is_published` → `is_active`** so every module uses the same toggle/scope.
- **Translatable list fields**: an empty Bengali list is stored as `''` so spatie/translatable treats it as missing and falls back to English (spatie treats `[]` as a real value).
- **Settings translations are stored as JSON in `settings.value`**; `SiteSettings` is the single reader/writer and clears the cache on every write.
- **Production admin account**: `UserSeeder` only creates the demo accounts in local/testing; elsewhere it creates the first admin from `ADMIN_EMAIL`/`ADMIN_PASSWORD` (≥ 12 chars) if set.
- **Removed `spatie/laravel-medialibrary`** (unused) so uploads have one code path (`MediaService`).
- **Media URLs use `Storage::disk('public')->url()`** as the brief requires (the old signed `/media/*` route was removed); `site:doctor` checks the symlink with a probe file so it also works with Windows junctions.

## Media
- **Images are re-encoded with GD** (Intervention Image v3): auto-orient, strip metadata, longest edge ≤ 2000 px, 800 px thumbnails for project images; originals are not kept.
- **Extra pixel guard of 40 MP** in addition to 8000 px per side, and the processor raises `memory_limit` to 512M while decoding.
- **SVG/ICO are stored as-is after sanitising** (SVG via enshrined/svg-sanitize with remote references removed, plus a defence-in-depth check); they are never rasterised.
- **Emails don't embed SVG logos** (most mail clients block them) — the text wordmark is used instead.

## Theme
- **Default teal gets dark button text.** The brief's rule (white only when contrast ≥ 4.5:1) yields `#0B1220` on `#0D9488` (≈ 5:1) — AA-compliant; admins who prefer white text can pick a darker custom colour.
- **`--brand-hover` variable** — hover goes darker (700) for white text and lighter (500) for dark text, so the hover state never drops below AA.
- **`brand_text` fallback is shade 950** when none of 600–900 reaches 4.5:1 on the page background (only happens for near-white colours such as `#FFFFFF`).

## Frontend
- **Optional locale param** `/:locale(bn)?` with one set of named routes; `LocalizedLink`/`useLocalePath` everywhere; a Vitest "lint" test fails on raw `RouterLink`/internal `href` in public components.
- **Stored Bengali preference only redirects `/` → `/bn`** (once per page load), never other URLs, and there is no browser-language sniffing — as the brief specifies.
- **Bengali fonts are loaded only when Bengali is active** (server-side for `/bn/*`, injected client-side on switch).
- **Header is a white floating bar** that gains one soft shadow on scroll (no blur/glass).
- **Button component is `AppButton.vue`** (a component named `Button` collides with the native element name).
- **Local development uses SQLite** because no MySQL server was running in the build environment; JSON-path queries are written to work on both (MySQL `utf8mb4_unicode_ci` remains the production target).

## Process
- The repository had no git history; it was initialised with a baseline commit of the existing project, then one commit per phase.

## Visual refinements (after launch review)
- **Buttons are 40 px (md) / 48 px (lg) / 32 px (sm), radius 10 px, 14 px text** — slimmer than the brief's 44/52 px at the owner's request; still well above the WCAG 2.2 minimum target size (24 px).
- **Active nav links use `brand-100`** (one step stronger than `brand-50`) for a clearer but still subtle state.
- **Header logo is 40 px tall** so the TECHNOLOGIES line of the uploaded logo stays legible.
- **Body text size unchanged** — most text is already 15 px; going smaller mainly hurt Bengali readability.
- **Button text stays pure white** — off-white is visually indistinguishable on the dark teal and slightly lowers contrast.

## Admin panel
- **Admin routes use `import.meta.glob`** — Vite dynamic-import variables only match one folder level.
- **Simple modules share one schema-driven `CrudPage`** (services, categories, pricing, FAQs, clients, stats, team) with a modal form, instead of seven hand-written list/form pairs; projects, pages, inquiries, posts, settings and appearance have dedicated screens.
- **Reorder loads up to 100 rows and is disabled while a search/filter is active** — the endpoint renumbers the ids it receives, so reordering a partial list would corrupt the order.
- **New projects are saved first, then the edit page opens for images**; the gallery uploads one file per request sequentially with per-file progress and retry.
- **Insights appears in the sidebar** when the feature is on, and always for admins (permission `posts.create`).
- **Appearance "Reset to default" only selects teal; it is applied on Save.** The Settings page never sends `theme_*` keys, so it cannot overwrite Appearance.
- **Branding, page hero and editor images upload immediately**; other image fields are sent with their form.
- **Wordmark label stays Latin ("TECHNOLOGIES") in Bengali** — letter-spaced uppercase styling breaks Bengali script.

## Bugs found by end-to-end testing (fixed)
- Appearance picker used `v-model` on a `const reactive()` object, so preset clicks were silently dropped (unit tests of the picker alone passed).
- Mobile drawer dialog had zero size (content in a `fixed` child) → added a full-screen `sheet` mode to `Modal`.
- Bengali hero points were split with a non-UTF-8 regex (`\R` without `/u`), corrupting the JSON response.
- WhatsApp button rendered squashed (`h-13` without `w-13`) → `13` is now a spacing step.

## Not run
- **Lighthouse** — running it requires downloading the `lighthouse` package via `npx`, which the build environment's permission policy blocked. Run `npx lighthouse http://localhost:8000/ --form-factor=mobile` (and `/bn`) locally.
- **Backend line coverage** — neither PCOV nor Xdebug is installed, so it is not measurable here.
