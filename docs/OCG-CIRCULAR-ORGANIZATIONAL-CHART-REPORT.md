# OCG Circular Organizational Ecosystem Chart Report

## Scope
- Replaced the homepage `#subsidiaries` “Group structure / Five specialist subsidiaries. One shared ambition.” section in `index.php`.
- Preserved all unrelated homepage sections and existing content structure.
- No commit, push, deploy, or database mutation performed.

## Implementation

### Data and structure
- Centralized subsidiary source remains `$subsidiaries` in `includes/data.php`.
- Each node is rendered from `$subsidiaries` with key, full name, short name/acronym, specialization, description excerpt, logo path, and explore link.
- Explore links target `subsidiaries.php#occ`, `#obm`, `#walabu`, `#eco`, `#ija`.
- Verified anchors exist in `subsidiaries.php`: `id="occ"`, `id="obm"`, `id="walabu"`, `id="eco"`, `id="ija"`.

### Visual/UX
- Added OSF institutional-context card above the chart with subtle animated connector. Copy explicitly states OSF is presented as institutional/group context shown in supplied profile materials, not a verified legal ownership/parent/shareholder relationship.
- Central OCG hub uses `assets/img/ocg-logo.png`, “Building a Shining Future”, “Group hub” badge, pulse, and glow treatment.
- Added 3 concentric decorative SVG rings (`aria-hidden`): outer ecosystem ring, mid collaboration ring, inner subsidiary connection ring, plus radial glow.
- Added 5 subsidiary nodes for OCC, OBM, WALABU, ECO, and IJA Developers.
- Authentic logos used where present: OCC (`assets/img/occ-logo.png`), WALABU (`assets/img/walabu-logo.png`). OBM/ECO/IJA use branded typographic fallback marks with accessible sr-only placeholder text.
- SVG curved connector paths are generated in vanilla JS from the central hub to each node; each connector has a base path and animated flow path.
- Hover/focus on a node highlights the node and its connector path while de-emphasizing other nodes/connectors (`.has-active`, `.is-active` classes).
- Keyboard support: node cards are anchors (`a`), focusable by tab, activate the same highlight state on focus and remove on blur.
- Reduced motion: `@media (prefers-reduced-motion: reduce)` disables ecosystem animations/transitions.
- Responsive behavior: desktop/tablet uses circular composition; <=900px switches to a stacked/mobile-safe composition with hub/rings at top and subsidiary cards in responsive grid; <=640px uses single-column cards. No horizontal overflow observed in tested viewports.
- Added legend, supporting capability labels, and supporting ecosystem statement.

### Files changed
- `index.php` - replaced subsidiaries section markup with `ocg-ecosystem-*` semantic structure.
- `src/input.css` - added scoped ecosystem CSS and responsive/reduced-motion rules.
- `assets/css/site.css` - rebuilt Tailwind/minified output.
- `src/ts/app.ts` - added lightweight ecosystem connector/highlight initialization.
- `assets/js/app.js` - rebuilt JS output.

## Verification

### Automated checks
- `npm run build` - PASS.
- `npm run build:admin` - PASS.
- `npm run test:php` - PASS (`php -l` across public/includes/admin PHP files).

### Playwright/Chromium visual QA
Temporary local PHP server on `127.0.0.1:8765`; headless Chromium screenshots captured under `/tmp/ocg-qa-ecosystem/`.

| Viewport | Overflow | Broken images | Console errors | Failed requests | Ecosystem checks |
|---|---:|---:|---:|---:|---|
| 1440x900 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |
| 1366x768 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |
| 1024x768 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |
| 768x1024 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |
| 390x844 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |
| 375x812 | No | 0 | 0 | 0 | OSF, hub, 3 rings, 5 nodes, 5 connectors, 5 links |

Additional checks:
- Keyboard focus on OCC node sets active state and highlights OCC connector paths.
- Hover screenshots captured for desktop viewports.
- Subsidiary links resolve to `subsidiaries.php#occ|obm|walabu|eco|ija`.

## Risks / follow-up
- OBM, ECO, and IJA official logo assets are still missing; branded typographic fallbacks are used.
- Headless QA only; no real-device/mobile browser QA.
- Legacy/external image reliability remains a general project concern; ecosystem section uses local logo assets where available.
- Backend integration tests remain blocked by Supabase `DATABASE_URL` auth failure (`P1000/28P01`) previously observed; no backend code changed for this task.
