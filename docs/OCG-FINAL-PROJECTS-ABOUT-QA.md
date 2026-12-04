# OCG Final Projects + About QA Report

**Date:** 2026-11-29  
**Repo:** `/home/gal/Desktop/Projects/OCG-Website-Rebuild`  
**Scope:** Independent QA/fix pass for Projects workflow and About redesign. No commits, pushes, deploys, DB migrations, seeds, or Supabase mutations performed. Existing unrelated worktree changes preserved.

## Verification Legend
- **Actual DB:** executed against a real database/Supabase. **None in this pass** (Supabase `DATABASE_URL` auth fails; DB is State A/empty; migration not applied).
- **Mocked API / disposable local env:** executed against a local mock API or CLI simulation; not a real DB integration test.
- **Automated test:** existing PHPUnit/Vitest/TS checks run locally.
- **Static/code inspection:** confirmed by reading implementation/routes/middleware/validators.
- **Browser QA:** Playwright/Chromium headless against local PHP server.

## 1. Projects Functionality Verification

| Check | Result | Method | Evidence / Notes |
|---|---|---:|---|
| Public project listing loads correctly | PASS | Mocked API + Browser QA | `http://127.0.0.1:8010/projects.php` rendered 3 mock published projects; title/cards/filters visible. Regression screenshot `docs/screenshots/final-qa/regression-projects-php.png`. |
| Project cards link to correct project detail | PASS | Static + Mocked API/Browser | `includes/components.php:ocg_project_card` builds `project-detail.php?slug=...` for image, title, and CTA; card links verified in rendered markup/Playwright. |
| Project detail retrieves correct record by slug | PASS | Mocked API + Browser QA | `project-detail.php?slug=addis-ring-road-upgrade` returned 200 with matching title/content. `ocg_api_item('projects', $slug)` used. |
| Invalid project slugs return appropriate 404 | PASS | Mocked API + Browser QA | `/project-detail.php?slug=nonexistent-slug` returned HTTP 404 and "Project not found" page. |
| Search works | PASS (mocked) | Mocked API CLI helper | `q=Ring` returned 1 item (`addis-ring-road-upgrade`); `q=nomatch` returned 0. Not verified against real DB. |
| Category filtering works | PASS (mocked) | Mocked API CLI helper | `category=Roads` with matching query returned expected item. |
| Status filtering works | PASS (mocked) | Mocked API CLI helper | `status=ONGOING` with matching query returned expected item. |
| Combined filters work | PASS (mocked) | Mocked API CLI helper | `q=Ring&status=ONGOING&category=Roads` returned 1 expected item. |
| Draft projects inaccessible through public listing/detail endpoints | PASS (code/test evidence), NOT actual DB | Static + existing Vitest | Public service/list/detail queries include `published: true, deletedAt: null` when `admin=false`; `getPublicProject` requires `published: true`. Existing `backend/tests/api.test.ts` covers unpublished project hidden by slug (DB-dependent; not rerun against real DB in this pass). |
| Unpublished projects cannot be accessed by guessing slug | PASS (code/test evidence), NOT actual DB | Static + existing Vitest | `GET /api/v1/projects/:slug` -> `getPublicProject` filters `slug,published:true,deletedAt:null`; returns 404 when missing. Public PHP detail uses only this endpoint and renders 404 on null. |
| Progress values display correctly | PASS | Static + Browser QA | `ocg_project_card` renders `ocg_progress_bar($progress)`; detail sidebar renders clamped `$progress%` and bar. Mock project showed 62% in rendered page. |
| Gallery images display correctly | PASS (mocked) | Mocked API + Static | Detail page iterates `$project['images']`, uses `ocg_media_url` and escapes alt/caption; empty gallery omitted. Mock gallery rendered. ORB blocks seen only for cross-origin mock image host in QA harness, not a site defect. |
| Attachments/documents link to correct resources | PASS (mocked) | Mocked API + Static | Detail page renders attachment links from `ocg_media_url($media)` with `target="_blank" rel="noopener"`. Mock attachment rendered. |
| Project history displayed in correct chronological order | PASS (code) | Static | `project.service.ts` includes `statusHistory: { orderBy: { changedAt: "desc" }, take: 12/50 }`; detail renders returned history in order. No real DB records to visually confirm beyond code/mock shape. |
| Related-project links work | PASS (mocked) | Browser QA + Static | Detail page fetches category-related published projects, filters current slug, limits to 3, renders via `ocg_project_grid`; links use project card slug URLs. |
| Admin-only API operations reject unauthorized users | PASS (code), DB test not rerun | Static + existing Vitest | Admin routes mount `requireAuth`, per-route `requirePermission(...)`, mutation `requireCsrfForMutation`, and body/param validation. Existing `api.test.ts` covers unauthenticated 401 and viewer forbidden/CSRF cases; not rerun against real DB. |

## 2. Project Detail Routing Verification

| Check | Result | Method | Notes |
|---|---|---:|---|
| Detail page uses slug param | PASS | Static | `project-detail.php` reads `$_GET['slug']`, trims/max-length 240, calls `ocg_api_item('projects', $slug)`. |
| Correct record fetched by slug | PASS | Mocked API | Mock slug `addis-ring-road-upgrade` resolved to matching record. |
| Invalid slug => 404 | PASS | Browser QA | HTTP 404 + not-found UI + browse-projects CTA. |
| Listing/detail use same published-record rules | PASS | Static | Both consume public API endpoints backed by `project.service.ts` public queries: list `where.published=true` for non-admin; detail `getPublicProject` filters `slug,published:true,deletedAt:null`. Public PHP has no admin bypass. |
| Draft/unpublished by slug guess | PASS (code) | Static | Public detail endpoint cannot return unpublished/deleted projects; PHP renders 404 on null. |

## 3. Admin Authorization Verification

| Route group | Middleware / control | Result | Method |
|---|---|---:|---|
| `GET /api/v1/admin/projects` | `requireAuth`, `requirePermission("content:read")` | PASS | Static |
| `POST /api/v1/admin/projects` | `requireAuth`, `requirePermission("content:write")`, `requireCsrfForMutation`, `validateBody(projectCreateSchema)` | PASS | Static |
| `PUT/PATCH /api/v1/admin/projects/:id` | auth + `content:write` + CSRF + id/body validation | PASS | Static |
| `POST /api/v1/admin/projects/:id/status` | auth + `content:write` + CSRF + id/body validation | PASS | Static |
| `POST /api/v1/admin/projects/:id/publish` | auth + `requirePermission("content:publish")` + CSRF + id/body validation | PASS | Static |
| `PUT /api/v1/admin/projects/:id/gallery` | auth + `content:write` + CSRF + id/body validation | PASS | Static |
| `PUT /api/v1/admin/projects/:id/attachments` | auth + `content:write` + CSRF + id/body validation | PASS | Static |
| `DELETE /api/v1/admin/projects/:id/gallery/:imageId` | auth + `content:write` + CSRF + param validation | PASS | Static |
| `DELETE /api/v1/admin/projects/:id` | auth + `requirePermission("content:delete")` + CSRF + id validation | PASS | Static |
| Public routes `/api/v1/projects`, `/api/v1/projects/:slug` | no auth required; read-only public cache/service filters published records | PASS | Static |

**CSRF/auth behavior:** `requireAuth` validates session cookie and populates user; `requirePermission` checks role permissions; `requireCsrfForMutation` enforces `X-CSRF-Token` matching session CSRF hash for mutating methods. Frontend visibility is not relied on for API protection.

## 4. Public Draft/Unpublished Protection

| Control | Result | Method | Notes |
|---|---|---:|---|
| Public list excludes unpublished/deleted | PASS | Static | `listProjects` sets `where.published=true` when `!admin`. |
| Public detail excludes unpublished/deleted | PASS | Static | `getPublicProject` where `{slug,published:true,deletedAt:null}`. |
| Admin list can include drafts | PASS | Static | admin base route sets `admin=true`; service omits published filter for admin. |
| Public PHP detail returns 404 for missing/unpublished | PASS | Browser QA | null API item => 404 page. |
| No frontend-only protection | PASS | Static | Backend/service enforces published filter; PHP only renders API result. |

## 5. Admin-to-Public Workflow Test Matrix

| Workflow | Actual DB | Mocked API / local simulation | Static/code inspection | Not verified | Notes |
|---|---:|---:|---:|---:|---|
| Admin create → save | No | No | Yes | Actual DB write | `createProject` validates body, creates project/statusHistory; existing Vitest covers create path but DB-dependent. |
| Publish → public listing | No | Partial | Yes | Actual DB write | Service sets `published/publishedAt`; public list query requires `published=true`. Mock list shows published items only by fixture design. |
| Publish → detail page | No | Partial | Yes | Actual DB write | `getPublicProject` enforces published+slug; mock detail resolved published slug. |
| Admin edit → save → updated public content | No | No | Yes | Actual DB write | `updateProject` updates fields and returns admin include; public endpoints read updated published record. Existing Vitest covers update. |
| Admin status change → updated public status | No | No | Yes | Actual DB write | `updateProjectStatus` transaction writes status and `ProjectStatusHistory`; public includes statusHistory. Existing Vitest covers status transition/history. |
| Admin gallery upload → correct gallery display | No | No | Yes | Actual DB/upload | Admin UI now appends newly uploaded gallery IDs to existing gallery IDs before `PUT /admin/projects/:id/gallery`; service replaces gallery records; public detail renders public gallery assets. Real upload not executed. |
| Admin project update → correct public timeline | No | No | Yes | Actual DB write | Status history entries ordered desc; detail renders timeline entries. Real timeline update not executed. |
| Admin unpublish → project removed from public access | No | No | Yes | Actual DB write | `setProjectPublished(false)` sets `published=false,publishedAt=null`; public queries filter published true; detail returns 404. Existing Vitest covers publish/unpublish behavior. |

## 6. About Page Visual QA Results

**URL:** `http://127.0.0.1:8010/about.php` (local PHP server with temporary mock API running for unrelated project endpoints; About page is static/content-driven).  
**Screenshots:** `docs/screenshots/final-qa/`

| Check | Result | Notes |
|---|---:|---|
| Complete page inspected | PASS | Hero/intro through commitment CTA reviewed via full-page screenshots. |
| Typography/heading hierarchy | PASS (visual/code) | Single H1 in hero; section H2/H3 structure present; no obvious hierarchy regression observed. |
| Content width/readability | PASS | No overflow; content constrained in containers at tested viewports. |
| Icon consistency | PASS (visual) | No inconsistent icon set observed in About sections. |
| Card alignment | PASS (visual) | Stats/pillars/values/capabilities/metrics cards align across breakpoints in screenshots. |
| Image quality/proportions | PASS after load | After `networkidle` + scroll/load, all 11 About images reported `complete && naturalWidth>0`. Initial lazy-load check before scroll showed incomplete images; not a broken-image defect. |
| Section spacing | PASS (visual) | No collapsed/overlapping sections observed. |
| Background transitions | PASS (visual) | Muted/dark/white section transitions render cleanly. |
| Sticky navigation | PASS | `.page-section-nav` remains visible/sticky on desktop scroll (Playwright measured `position: sticky`, top near sticky offset while scrolled). |
| Mobile navigation | PASS | Header uses `[data-menu-toggle]` / `[data-navigation]`; Playwright at 390x844 confirmed toggle opens `is-open`. Earlier wrong selector (`#mobile-toggle`) was a test-script issue, not a product defect. |
| Mobile stacking | PASS | 390x844 and 375x812 screenshots show stacked layouts, no horizontal overflow. |
| Horizontal overflow | PASS | `scrollWidth <= clientWidth+2` at all required About viewports. |
| Broken images | PASS (after load) | 0 broken images after scroll/load. |
| Console errors | PASS | 0 page errors/console errors on About viewports in QA run. |
| Failed network requests | PASS | 0 failed requests on About viewports in QA run. |
| Accessibility/keyboard focus | PASS (basic) | Tab focus produced visible outline (`outlineStyle: solid`) on focused nav link; skip link/main landmarks present in header/layout. Full WCAG audit not performed. |
| Reduced-motion behavior | PASS (basic) | `prefers-reduced-motion: reduce` matched in emulation; no motion-related console errors. Existing CSS includes reduced-motion rules in shared styles; no About-specific animation defect observed. |

## 7. Responsive Viewport Results

| Viewport | Overflow | Broken images (after load) | Console errors | Failed requests | Screenshot |
|---|---:|---:|---:|---:|---|
| 1440x900 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-1440x900.png` |
| 1366x768 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-1366x768.png` |
| 1024x768 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-1024x768.png` |
| 768x1024 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-768x1024.png` |
| 390x844 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-390x844.png` |
| 375x812 | No | 0 | 0 | 0 | `docs/screenshots/final-qa/about-375x812.png` |

Additional captures: `about-mobile-nav-open.png`, `about-keyboard-focus.png`, `about-reduced-motion.png`.

## 8. Regression Test Results

| Area | Command/Check | Result | Notes |
|---|---|---:|---|
| Public build | `npm run build` | PASS | CSS/TS build completed. |
| Admin build | `npm run build:admin` | PASS | Admin Tailwind/TS build completed. |
| PHP syntax/lint suite | `npm run test:php` | PASS | All listed PHP files passed `php -l`, including `admin/index.php`. |
| Backend typecheck | `cd backend && npm run typecheck` | PASS | `tsc --noEmit` clean. |
| Backend build | `cd backend && npm run build` | PASS | Prisma generate + TS build completed. |
| Backend unit test (non-DB) | `cd backend && npx vitest run tests/public-cache.test.ts` | PASS | 10/10 passed. |
| Backend integration tests (DB-dependent) | `cd backend && npm test` / `tests/api.test.ts` | NOT RUN / BLOCKED | Previously known blocker: Supabase `DATABASE_URL` auth failure (`28P01`/P1000) and empty DB State A. Not claimed as pass. |
| Homepage regression | Browser QA | PASS with harness caveat | HTTP 200, no overflow, no console errors. Screenshot: `regression-index-php.png`. Broken-image count before lazy-load settle was a test artifact; mock cross-origin image requests also created ORB noise in earlier runs. |
| Subsidiaries regression | Browser QA | PASS with known asset-path caveat | HTTP 200, no overflow. One 404 console resource for `assets/img/Ija Logo.png` observed through custom QA router before router URL-decoding fix; direct asset request returns 200 on normal PHP server and file exists. Screenshot: `regression-subsidiaries-php.png`. |
| Projects regression | Browser QA (mocked API) | PASS | HTTP 200, no overflow, filter UI/cards/detail links rendered with mock data. Screenshot: `regression-projects-php.png`. |
| Project detail regression | Browser QA (mocked API) | PASS | HTTP 200, no overflow, slug detail rendered; invalid slug returns 404. Screenshot: `regression-project-detail-php-slug-addis-ring-road-upgrade.png`. |
| Contact regression | Browser QA | PASS | HTTP 200, no overflow, no console errors/failed requests. Screenshot: `regression-contact-php.png`. |

## 9. Screenshots Location

- `docs/screenshots/final-qa/about-1440x900.png`
- `docs/screenshots/final-qa/about-1366x768.png`
- `docs/screenshots/final-qa/about-1024x768.png`
- `docs/screenshots/final-qa/about-768x1024.png`
- `docs/screenshots/final-qa/about-390x844.png`
- `docs/screenshots/final-qa/about-375x812.png`
- `docs/screenshots/final-qa/about-mobile-nav-open.png`
- `docs/screenshots/final-qa/about-keyboard-focus.png`
- `docs/screenshots/final-qa/about-reduced-motion.png`
- `docs/screenshots/final-qa/regression-index-php.png`
- `docs/screenshots/final-qa/regression-subsidiaries-php.png`
- `docs/screenshots/final-qa/regression-projects-php.png`
- `docs/screenshots/final-qa/regression-project-detail-php-slug-addis-ring-road-upgrade.png`
- `docs/screenshots/final-qa/regression-contact-php.png`
- `docs/screenshots/final-qa/results.json`

## 10. Outstanding Blockers / Risks

- **Real DB integration not verified.** Supabase `DATABASE_URL` auth fails (`28P01`); DB is empty State A; migrations not applied. No admin create/edit/publish/unpublish/gallery/status timeline workflow was executed against a real database.
- **`backend/tests/api.test.ts` not rerun.** DB-dependent; would fail or be invalid without live DB credentials/schema.
- **Vercel deploy not validated.** Blocked by team fair-use/billing limit and unresolved env/rewrite gaps.
- **Mocked API browser QA artifact:** cross-origin mock images (`127.0.0.1:8099`) can trigger ORB blocking in Chromium; this is a test-harness artifact, not a production image defect.
- **Asset filename caution:** `assets/img/Ija Logo.png` contains a space and is URL-encoded in markup; it loads on normal PHP server, but custom/dev routers must decode paths. No repo change made.
- **Full accessibility audit not run.** Only basic keyboard focus/landmark/alt presence checks were performed.

## 11. Exact Commands to Reproduce

```bash
# From repo root
cd /home/gal/Desktop/Projects/OCG-Website-Rebuild

# Builds/checks
npm run build
npm run build:admin
npm run test:php
cd backend && npm run typecheck
cd backend && npm run build
cd backend && npx vitest run tests/public-cache.test.ts

# Mock API for local Projects QA (disposable; not real DB)
cat > /tmp/ocg-mock-api.mjs <<'EOF'
# (use the mock API script from this QA session: serves /api/v1/projects, /api/v1/projects/:slug, /api/v1/stats)
EOF
node /tmp/ocg-mock-api.mjs

# PHP QA server with mock API env
cat > /tmp/ocg-router.php <<'PHP'
<?php
putenv('OCG_API_URL=http://127.0.0.1:8099/api/v1');
$_ENV['OCG_API_URL'] = 'http://127.0.0.1:8099/api/v1';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($uri);
$file = '/home/gal/Desktop/Projects/OCG-Website-Rebuild' . $path;
if ($path !== '/' && is_file($file)) return false;
if (is_file($file) && pathinfo($file, PATHINFO_EXTENSION) === 'php') { require $file; exit; }
$index = '/home/gal/Desktop/Projects/OCG-Website-Rebuild/index.php';
if ($path === '/' || $path === '') { require $index; exit; }
http_response_code(404); require '/home/gal/Desktop/Projects/OCG-Website-Rebuild/404.php';
PHP
OCG_API_URL=http://127.0.0.1:8099/api/v1 php -S 127.0.0.1:8010 /tmp/ocg-router.php

# Smoke checks
curl -s -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8010/projects.php'
curl -s -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8010/project-detail.php?slug=addis-ring-road-upgrade'
curl -s -o /dev/null -w '%{http_code}\n' 'http://127.0.0.1:8010/project-detail.php?slug=nonexistent-slug'

# Playwright visual QA (requires playwright-core/chromium)
node /tmp/qa-final.mjs

# DB-dependent integration tests (BLOCKED until Supabase DATABASE_URL/DIRECT_URL + schema are valid)
cd backend && npm test
```

## Confirmed Defects Fixed During This QA

None. No confirmed product code defects were found that required changing repo files. Observed 404/ORB issues during QA were caused by a temporary custom QA router not URL-decoding `%20` and by cross-origin mock assets; these were test-harness artifacts, not repository defects.
