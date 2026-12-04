# OCG Circular Chart Visual Audit

## Scope
- Audited and improved the existing homepage circular organizational ecosystem chart in `#subsidiaries` (`index.php`, `src/input.css`, `src/ts/app.ts`, `assets/css/site.css`, `assets/js/app.js`, `includes/data.php`).
- Preserved unrelated homepage sections and existing worktree changes.
- No commit, push, deploy, or database mutation.

## Official logo inspection (`assets/img/`)

All `assets/img` files were listed recursively and inspected with Pillow for actual format, mode, dimensions, alpha bounding box, and aspect ratio. Visual renders were generated on white/dark/paper backgrounds and captured as screenshots for review (`/tmp/ocg-logo-renders`, `/tmp/ocg-logo-shots`).

| Organization | Official logo file | Actual format/mode/size | Alpha bbox | Notes |
|---|---|---|---|---|
| Oromia Sovereign Fund (OSF) | `assets/img/osf-logo.png` | PNG RGBA 500x430 | 0,0,500,430 | Correct OSF mark; used in chart context card. `osf-logo-source.jpg` is JPEG RGB 975x838 source/reference. |
| Oro-Construction Group (OCG) | `assets/img/ocg-logo.png` | PNG RGBA 400x140 | 130,46,270,101 | Correct OCG logo; wide format fits hub with `object-fit:contain`. `ocg-seal-source.png` is seal/alternate asset, not hub wordmark. `ocg-logo.svg` is actually WebP data (extension mismatch) and not used. |
| Oromia Construction Corporation (OCC) | `assets/img/occ-logo-source.png` | WebP RGBA 207x255 (extension .png) | 0,0,207,255 | Visually inspected render; used as OCC logo. `occ-logo.png` was previously referenced but missing in filesystem; mapped to existing source asset. |
| OBM Construction S.C. | `assets/img/OBM_logo-removebg-preview-300x212.webp` | WebP RGBA 300x212 | 18,4,278,209 | Correct OBM logo candidate present in assets; transparent background; mapped and rendered. |
| Walabu Construction S.C. | `assets/img/walabu-logo-source.png` | WebP RGBA 300x141 (extension .png) | 1,1,300,138 | Visually inspected render; wide logo handled by contain/padding. `walabu-logo.png` missing in filesystem; mapped to existing source asset. |
| Engineering Corporation of Oromia (ECO) | `assets/img/eco_logo-removebg-preview.webp` | WebP RGBA 252x323 | 38,33,209,273 | Correct ECO logo candidate present in assets; mapped and rendered. |
| IJA Developers | `assets/img/Ija Logo.png` | PNG RGBA 824x681 | 0,0,824,681 | Correct IJA logo candidate present in assets; mapped and rendered. |

### Logo identification confidence / ambiguities
- **No guessed mappings.** All five subsidiary logos and OSF/OCG logos were visually inspected via rendered screenshots.
- **Ambiguity noted:** several files have extension/format mismatch (`ocg-logo.svg` is WebP; `occ-logo-source.png` and `walabu-logo-source.png` are WebP). I preserved files and did not rename/mass-change references outside the chart data mapping needed for correctness.
- **Missing expected filenames:** `assets/img/occ-logo.png` and `assets/img/walabu-logo.png` are not present, but their `*-source` equivalents are present and were used. Previous docs referenced missing names; data mapping now points to existing files.
- **Unused/alternate assets:** `ocg-seal-source.png`, `osf-logo-source.jpg`, CEO photos (`OBMCEO.png`, `eco ceo.png`, `Ija CEO.jpg`, `OCG CEO.webp`) were not used as subsidiary logos.

## Visual issues found

1. **Missing official subsidiary logo mapping in centralized data** - `includes/data.php` had OBM/ECO/IJA `logo` empty and OCC/Walabu pointed to missing `occ-logo.png`/`walabu-logo.png`, causing fallback initials/placeholders.
2. **Bottom node crowding risk in circular layout** - desktop nodes were large and positioned with wide radius (`nodeRadius 408`, `hubRadius 170`, node width `clamp(160px,18vw,220px)`), making lower cards close to canvas boundary and increasing collision/crossing risk.
3. **Connector endpoints too far into node/card area** - SVG endpoints used fixed large radii and a single curve direction, creating avoidable visual crossings near lower cards.
4. **Card text density/consistency** - description and specialization blocks had no minimum rhythm; long names could create uneven card heights.
5. **Logo container handling** - logo box was 72px; larger/wide logos benefit from slightly larger contain box and explicit object-position.
6. **Stale note** - homepage note said OBM/ECO/IJA used placeholders until verified logos supplied; this became inaccurate after mapping available official assets.
7. **Mobile lazy-load QA false negative risk** - initial mobile audit screenshot before scroll showed late/lazy images not yet loaded; final QA scrolls through section and confirms all loaded.

## Corrections made

- **`includes/data.php`**: mapped official logos in existing centralized `$subsidiaries` data:
  - OCC -> `assets/img/occ-logo-source.png`
  - OBM -> `assets/img/OBM_logo-removebg-preview-300x212.webp`
  - WALABU -> `assets/img/walabu-logo-source.png`
  - ECO -> `assets/img/eco_logo-removebg-preview.webp`
  - IJA -> `assets/img/Ija Logo.png`
- **`index.php`**: updated stale ecosystem note to reflect centralized logo mappings; preserved chart structure, links, accessibility attributes, and unrelated sections.
- **`src/input.css`**: refined chart layout for balance/readability.
  - Canvas widened to `min(100%,1040px)`, `overflow:visible`.
  - Hub reduced to `min(29%,275px)` with tighter padding.
  - Nodes reduced to `clamp(170px,17vw,212px)`, radius reduced to `min(39vw,392px)`.
  - Added 1200px/1024px responsive tuning to keep circular layout balanced and avoid bottom crowding.
  - Logo container increased to 76px with `object-fit:contain` and centered position; card text uses balanced min-heights, text-wrap balance, and 3-line description clamp.
  - Connector strokes slightly softened; cards get subtle blur/background for separation over decorative rings.
  - Mobile/tablet stacked layout preserved (`<=900px` grid, `<=640px` single column).
- **`src/ts/app.ts`**: adjusted connector geometry (`hubRadius 164`, `nodeRadius 392`, alternating curve ±18) so paths remain clear and endpoints align better with hub/node ring.
- **Rebuilt assets**: `assets/css/site.css`, `assets/js/app.js` via build.

## Browser-based visual QA

Temporary local PHP server: `127.0.0.1:8766` (started/stopped during audit). Playwright Chromium headless (`/usr/bin/google-chrome-stable`) with screenshots in `/tmp/ocg-chart-final/`.

Checks per viewport: full-page screenshot, section screenshot, canvas screenshot, bottom/canvas visual inspection, rendered positions/overlap check, all 5 links, keyboard focus, no horizontal overflow, no broken images, no console errors, no failed/bad requests. Hover screenshot captured on desktop widths.

| Viewport | Overflow | Broken imgs | Console errors | Failed/Bad req | Overlaps | Nodes outside section | OSF/Hub/Rings/Connectors/Links | Focus check |
|---|---:|---:|---:|---:|---:|---:|---|---|
| 1440x900 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |
| 1366x768 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |
| 1024x768 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |
| 768x1024 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |
| 390x844 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |
| 375x812 | No | 0 | 0 | 0/0 | 0 | 0 | Yes/Yes/3/5/5 | OCC active + connector active |

Additional checks:
- **Reduced motion:** desktop/mobile emulation with `prefers-reduced-motion: reduce` showed hub pulse animation `none/0s`; screenshots saved.
- **Keyboard focus:** focusing OCC node applies active class and activates connector.
- **Links verified:** `subsidiaries.php#occ,#obm,#walabu,#eco,#ija`.
- **No placeholders:** OBM/ECO/IJA now render real logo images from mapped assets.

## Commands run
- `npm run build` — PASS
- `npm run build:admin` — PASS
- `npm run test:php` — PASS

## Remaining limitations
- **Extension/format mismatch in repo assets:** `occ-logo-source.png` and `walabu-logo-source.png` are WebP data; `ocg-logo.svg` is WebP data. I did not rename to avoid unintended reference breakage outside audited scope.
- **Logo provenance/brand approval:** files were visually identified by logo content and names present in `assets/img`; final brand/sign-off should confirm these are the latest official approved marks.
- **Headless QA only:** no real-device/touch browser testing.
- **Old docs contain stale logo filenames** (`occ-logo.png`, `walabu-logo.png`) from earlier work; not modified except this audit report.

## Confirmation
- Unrelated homepage sections preserved.
- No commit, push, deploy, or database mutation performed.
- Existing staged/unstaged/untracked work preserved; no reset/overwrite of unrelated changes.
