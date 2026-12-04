# OCG Final Visual QA Report

**Date:** 2026-11-28  
**Scope:** Browser-based visual QA for redesigned About page and homepage subsidiary hierarchy. No redesign from scratch; only verified fixes applied.  
**Environment:** Local PHP server `http://127.0.0.1:8000` with `OCG_SITE_URL=http://127.0.0.1:8000`, backend not required for static rendering. Playwright 1.65.1 + Chromium headless shell (`/home/gal/.cache/ms-playwright/chromium-1243/chrome-linux64/chrome`). Screenshots saved to `/tmp/ocg-qa/`.

## Pages Tested
- `http://127.0.0.1:8000/`
- `http://127.0.0.1:8000/about.php`
- `http://127.0.0.1:8000/subsidiaries.php`

## Viewports Actually Tested
| Category | Viewport | Result |
|---|---:|---|
| Desktop | 1440×900 | Pass (no page overflow, no broken images, no console/request failures) |
| Desktop | 1366×768 | Pass |
| Tablet | 1024×768 | Pass |
| Tablet | 768×1024 | Pass |
| Mobile | 390×844 | Pass |
| Mobile | 375×812 | Pass |

## Automated Visual Checks
For each page/viewport: full-page screenshot, page horizontal overflow check (`scrollWidth > clientWidth+2`), element overflow check excluding scroll containers, image `naturalWidth>0` check after eager-load/scroll pass, console error capture, failed request capture.

**Final automated result:** 18/18 viewport-page checks clean; 0 console errors; 0 failed requests.

## Issues Discovered
1. **Broken logo rendering in browser:** `assets/img/ocg-logo.svg` was actually a WebP file with `.svg` extension; browsers could fail/behave inconsistently. Header/footer/admin/index references pointed to it.
2. **External legacy images unreliable:** Playwright reported TLS cert hostname mismatch / 402/404 behavior for `ocg.gov.et`/remote legacy assets; local rendering risked broken images.
3. **Subsidiaries comparison table mobile overflow:** table wider than viewport on 390/375; container needed explicit responsive scroll handling (page itself had no horizontal overflow, but table UX was constrained).
4. **QA false positives during first run:** lazy-loaded offscreen images reported as broken before scroll; table children inside `overflow:auto` flagged by naive overflow check. QA script was refined to distinguish real defects.

## Corrections Made
- Converted/replaced OCG logo with valid PNG: `assets/img/ocg-logo.png` (400×140 transparent PNG). Updated references in `includes/header.php`, `includes/footer.php`, `index.php`, `admin/index.php`.
- Made `image_url()` prefer local legacy assets under `assets/img/legacy/` when present, with remote fallback. Downloaded legacy images locally for reliability (`12-photo...webp`, `12-waliso-.webp`, `12-walmal-1024x576.webp`, `12-Walabu-Kegna.jpg`, `12-6.1-8.webp`, `12-gololicha-2-1024x682.webp`, `09-wanchi-destination-1024x575.webp`, `12-ocg-board-1024x558.webp`).
- Added responsive table scrolling styles in `assets/css/site.css` and wrapped subsidiaries comparison table in `.table-scroll`.
- Preserved existing caching/performance behavior; no new JS dependencies; no API/DB changes.

## Logo Verification
| Asset | HTTP | Notes |
|---|---:|---|
| `/assets/img/ocg-logo.png` | 200 | Replaced invalid SVG/WebP mismatch; used in header/footer/home/admin |
| `/assets/img/osf-logo.png` | 200 | Loads; hierarchy OSF card renders |
| `/assets/img/occ-logo.png` | 200 | Loads; subsidiary card renders |
| `/assets/img/walabu-logo.png` | 200 | Loads; subsidiary card renders |
| OBM fallback | n/a | Typographic fallback tile renders (no fake logo) |
| ECO fallback | n/a | Typographic fallback tile renders |
| IJA fallback | n/a | Typographic fallback tile renders |

## Functional Verification
- Logo assets return HTTP 200 on local server.
- About page contains CTAs/links to subsidiaries, projects, contact (9 matching links detected).
- Homepage/subsidiaries/about loaded successfully in Playwright.
- No console errors or failed network requests in final automated run.
- **Not fully automated:** manual click-through of every nav/footer/subsidiary external link and mobile menu interaction was not exhaustively scripted; spot checks passed.

## Performance / Safety
- Below-fold images keep `loading="lazy"` in markup.
- Local legacy assets reduce external TLS/cert dependency.
- No unnecessary JS/API calls added.
- Existing PHP memo/circuit-breaker and backend public cache unchanged.

## Test Results
- `npm run build`: PASS
- `npm run build:admin`: PASS
- `npm run test:php`: PASS
- `cd backend && npm run build`: PASS
- `cd backend && npm run typecheck`: PASS

## Remaining Limitations
- Browser automation used headless Chromium; no real-device iOS/Android Safari testing.
- Mobile nav open/close interaction and every anchor click not exhaustively automated.
- OBM/ECO/IJA official logos still missing (intentional typographic fallbacks).
- External legacy image hosts have certificate/availability issues; local copies mitigate for known assets, but any new remote legacy image may need localizing.
- `docs/source/OCG-Profile-Nw.pdf` and extracted PDF images are local reference artifacts; do not commit/push secrets or large unnecessary binaries without review.
