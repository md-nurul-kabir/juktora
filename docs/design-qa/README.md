# Design QA screenshots

Captured by `npm run e2e:screens` (Playwright, Chromium) against a fresh seeded database.

| Folder | Contents |
|---|---|
| `teal/` | Default preset — Home, Services, Service detail, Work, Project detail, Pricing, Team, About, Contact in **EN and BN** at 375 / 768 / 1280 / 1536 px (`<locale>-<page>-<width>.png`) |
| `indigo/` | Second preset — same pages, EN, 375 and 1280 px |
| `custom-FDE047/` | Extreme light custom colour (buttons switch to dark text) — same pages, EN, 375 and 1280 px |
| `admin/` | Login (375/1280) and Dashboard, Projects, Appearance, Settings, Inquiries at 768 / 1280 / 1536 px |

Rendered emails (EN/BN thank-you, admin notification) are in `docs/emails/`.
