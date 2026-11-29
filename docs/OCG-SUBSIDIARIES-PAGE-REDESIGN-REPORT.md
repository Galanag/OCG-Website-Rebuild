# OCG Subsidiaries Page Redesign Report

## Scope
- Redesigned `subsidiaries.php` as a premium, subsidiary-identity-first directory for OCC, OBM, Walabu, ECO, and IJA Developers.
- Preserved unrelated homepage sections and existing worktree changes.
- No commit, push, deploy, database migration, or database record modification.

## Files inspected
- `subsidiaries.php`, `includes/data.php`, `includes/functions.php`, `includes/header.php`, `includes/footer.php`, `includes/page-hero.php`, `includes/components.php`, `includes/corporate.php`
- `src/input.css`, `assets/css/site.css`, `src/ts/app.ts`, `assets/js/app.js`
- `assets/img/` (recursive listing + Pillow format/mode/dimensions/alpha bbox inspection + visual renders/screenshots)
- `backend/prisma/corporate-content.ts`
- Docs: `docs/OCG-PPT-WEBSITE-CONTENT-MAPPING.md`, `docs/OCG-CONTENT-SOURCE-VERIFICATION.md`, `docs/OCG-CONTENT-APPROVAL-REGISTER.md`, `docs/OCG-CIRCULAR-CHART-VISUAL-AUDIT.md`

## Files modified
- `subsidiaries.php` — full page redesign: premium intro, sticky jump nav, overview cards, 5 detailed subsidiary profile sections, service/area cards, project/capability blocks, leadership/identity layout, closing CTA.
- `includes/data.php` — extended centralized `$subsidiaries` records with mandates, areas, capabilities, project/capability references, CEO title/note fields, and confirmed logo mappings; kept existing keys consumed by homepage chart.
- `src/input.css` — added scoped subsidiaries-page styles (`.subsidiaries-*`, `.subsidiary-*`), responsive rules, reduced-motion handling.
- `assets/css/site.css` — rebuilt.
- `src/ts/app.ts` — added lightweight active-jump-link IntersectionObserver behavior for subsidiary nav.
- `assets/js/app.js` — rebuilt.
- `docs/OCG-SUBSIDIARIES-PAGE-REDESIGN-REPORT.md` — this report.

## Official logo mapping (visually verified)

| Organization | Logo file | Actual format/mode/size | Usage |
|---|---|---:|---|
| Oromia Construction Corporation (OCC) | `assets/img/occ-logo-source.png` | WEBP RGBA 207x255 (extension .png) | Overview, profile identity column, anchors preserved |
| OBM Construction Share Company (OBM) | `assets/img/OBM_logo-removebg-preview-300x212.webp` | WEBP RGBA 300x212 | Overview, profile identity column |
| Walabu Construction Share Company (WALABU) | `assets/img/walabu-logo-source.png` | WEBP RGBA 300x141 (extension .png) | Overview, profile identity column |
| Engineering Corporation of Oromia (ECO) | `assets/img/eco_logo-removebg-preview.webp` | WEBP RGBA 252x323 | Overview, profile identity column |
| IJA Developers (IJA) | `assets/img/Ija Logo.png` | PNG RGBA 824x681 | Overview, profile identity column |
| OCG (site chrome only) | `assets/img/ocg-logo.png` | PNG RGBA 400x140 | Existing header/footer only; not used as subsidiary identity |
| OSF (not used on subsidiary profiles) | `assets/img/osf-logo.png` | PNG RGBA 500x430 | Not used as subsidiary replacement |

Notes: extension/format mismatches were handled by browser-compatible `<img>` rendering; no blind renaming and no existing references broken.

## CEO portrait mapping and verification

| Subsidiary | CEO name (source profile) | Portrait file | Verification status | Treatment |
|---|---|---|---|---|
| OCC | Eng. Ashenafi Daba | None confidently identified | Name from source profile; appointment requires confirmation | Professional neutral placeholder, no implied real portrait |
| OBM | Eng. Addisu Berhanu | `assets/img/OBMCEO.png` exists (PNG RGBA 400x346) | Identity not independently verified | Neutral placeholder used; file not presented as confirmed CEO portrait |
| WALABU | Eng. Taddese Diriba | None confidently identified | Name from source profile; appointment requires confirmation | Professional neutral placeholder |
| ECO | Eng. Selamawit Seid | `assets/img/eco ceo.png` exists (PNG RGBA 400x324) | Identity not independently verified | Neutral placeholder used; file not presented as confirmed CEO portrait |
| IJA | Mr. Tesfaye Alemayehu | `assets/img/Ija CEO.jpg` exists (JPEG RGB 726x538) | Identity not independently verified | Neutral placeholder used; file not presented as confirmed CEO portrait |

Caution: CEO portrait files exist in `assets/img` for OBM/ECO/IJA/OCG, but no reliable in-repo evidence mapped them confidently to the named subsidiary CEOs. The redesign avoids guessing identities.

## Subsidiary content sources
- Centralized existing records: `includes/data.php`, `backend/prisma/corporate-content.ts`.
- Existing OCG site/project references: `projects` entries in `includes/data.php`, legacy local images in `assets/img/legacy/`.
- Existing project docs: `docs/OCG-PPT-WEBSITE-CONTENT-MAPPING.md`, `docs/OCG-CONTENT-SOURCE-VERIFICATION.md`, `docs/OCG-REMAINING-ISSUES.md`.
- Historical/source-profile financial figures were not presented as current subsidiary performance on this page; profile notes call for confirmation where needed.

## Sections implemented per subsidiary
Each subsidiary section (`#occ`, `#obm`, `#walabu`, `#eco`, `#ija`) includes:
- Profile intro with eyebrow, full name, description, category chip, optional official website link.
- Three-column identity box: Leadership (placeholder/verification note), Organization details (name, acronym, specialist mandate/motto fallback, mandate, specialization, capability tags), Official identity (large logo, contain, neutral background).
- “Areas of Work” — 6 relevant service/capability cards with inline SVG icons and short descriptions.
- “Projects and references” where supported by existing local assets/source mentions; otherwise “Operational capability profile”.
- Side column: related visual, at-a-glance facts, source/confirmation note.

### Subsidiary-specific focus
- **OCC**: roads, water supply, sewerage, irrigation, dams, wells, buildings, civil delivery. Project reference: Walmal River Irrigation (existing site reference). Visual: `12/walmal-1024x576.webp`.
- **OBM**: building construction, real estate development, civil works, construction materials, equipment rental, project delivery. No fabricated projects; capability panel shown. Visual: `12/6.1-8.webp`.
- **WALABU**: industrial parks, roads, urban development, buildings, irrigation, project management. Representative image/context card labeled as requiring confirmation (`12/Walabu-Kegna.jpg`).
- **ECO**: feasibility studies, engineering design, construction supervision, contract management, urban planning, ESIA. Capability profile shown; no fabricated projects. Visual: `12/gololicha-2-1024x682.webp`.
- **IJA**: eco-tourism, resort development, convention centers, real estate, tourism destinations, parks/recreation; Wanchi Dendi/Langano referenced from source materials. Destination reference card uses `09/wanchi-destination-1024x575.webp`.

## Responsive QA results

Playwright/Chromium headless (`/usr/bin/google-chrome-stable`) against local PHP server `127.0.0.1:8767`. Screenshots: `/tmp/ocg-subsidiaries-final/` (full page + per-subsidiary section for each viewport). Images were scrolled into view before measuring `complete/naturalWidth`.

| Viewport | Overflow | Broken images | Console errors | Failed/bad requests | Anchors | Logo/portrait/areas | Anchor nav click |
|---|---:|---:|---:|---:|---|---|---|
| 1440x900 | No | 0 | 0 | 0/0 | occ/obm/walabu/eco/ija present | 5/5 logos ok, 5/5 portrait blocks, 6 areas each | `#ija` OK |
| 1366x768 | No | 0 | 0 | 0/0 | present | 5/5/6 | OK |
| 1024x768 | No | 0 | 0 | 0/0 | present | 5/5/6 | OK |
| 768x1024 | No | 0 | 0 | 0/0 | present | 5/5/6 | OK |
| 390x844 | No | 0 | 0 | 0/0 | present | 5/5/6 | OK |
| 375x812 | No | 0 | 0 | 0/0 | present | 5/5/6 | OK |

## Broken image and link checks
- Broken images: 0 after lazy-load scroll pass in final QA.
- Failed requests / 4xx-5xx responses: 0.
- Console errors/page errors: 0.
- Anchor IDs preserved: `#occ #obm #walabu #eco #ija`.
- Jump nav links target correct anchors; homepage circular chart links remain compatible (`subsidiaries.php#occ|obm|walabu|eco|ija`).

## Performance and accessibility checks
- No large new libraries; reused existing CSS/TS build.
- Inline SVG icons only; no icon dependency added.
- `loading="lazy"` and width/height attributes on below-the-fold/known-dimension images.
- `object-fit: contain` for logos; portrait placeholders use semantic `role="img"`/aria-label.
- Semantic sections/articles/nav/dl/dt/dd; jump nav has aria-label; active link gets `aria-current`.
- `prefers-reduced-motion` disables transitions for subsidiary cards/nav.
- Keyboard focusable anchors/buttons preserved; sticky jump nav responsive with horizontal scroll on small screens (no page overflow).
- No unnecessary API calls introduced by this static/PHP page.

## Tests run
- `npm run build` — PASS
- `npm run build:admin` — PASS
- `npm run test:php` — PASS

## Remaining missing or unverified information
- CEO portrait identity verification for OBM/ECO/IJA repository image files; OCC/Walabu portraits unavailable.
- CEO appointment currency/official titles for all subsidiaries.
- Subsidiary mottos/slogans not confidently documented in inspected sources; neutral “Specialist mandate” label used.
- Historical figures (turnover, projects delivered, portfolio, capital, staff, establishment chronology) remain source-profile claims requiring confirmation.
- Walabu Kegna image/project attribution requires confirmation before being described as a specific named project.
- IJA destination/project status details and financial/capital figures require confirmation; not presented as current verified performance.
- Real-device browser QA not performed (headless Chromium only).
