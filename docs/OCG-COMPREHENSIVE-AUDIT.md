# OCG Comprehensive Audit

**Date:** 2026-11-27  
**Branch:** `feat/supabase-postgres-vercel` (local only; no push/deploy)  
**Scope:** Existing PHP public site, admin SPA entry, TypeScript backend/API, Prisma schema, docs, assets, and content integration.

## 1. Architecture (Preserved)

| Layer | Current implementation | Status |
|---|---|---|
| Public website | Root PHP pages (`*.php`) + shared includes in `includes/` | Preserved |
| Styling | Tailwind input `src/input.css` compiled to `assets/css/site.css` | Preserved |
| Frontend JS | `assets/js/app.js` (compiled output present); nav/dropdown/section nav behavior | Preserved |
| Admin UI | `admin/index.php` loads `admin/assets/css/admin.css` + `admin/assets/js/admin.js`; source in `admin/src/` | Preserved |
| Backend API | Express/TypeScript in `backend/src/`, Vercel handler `backend/api/index.ts` | Preserved |
| Data layer | Prisma 7 + PostgreSQL schema in `backend/prisma/schema.prisma` | Preserved |
| CMS/content | `PageSection`/`SiteSetting` + project/news/announcement/event/media/submission models | Preserved |

**Do not replace** with Laravel/WordPress/React SPA. Improvements are incremental.

## 2. Public Pages Inventory

| Page | Purpose | Main data sources | Observed issues / gaps |
|---|---|---|---|
| `index.php` | Homepage | `ocg_api_content` for projects/news/announcements/events, `ocg_corporate_metadata`, `includes/data.php` fallback services/subsidiaries | Hero/stats mostly static; gallery section absent despite requirement; featured projects depend on API; fallback is present but sparse for dynamic sections. |
| `about.php` | Company profile | `ocg_page_section`/`ocg_corporate_metadata` (`PageSection`), static labels | Good base; needs clearer historical labeling, leadership verification notes, OSF relationship emphasis, breadcrumbs/metadata consistency. |
| `vision-mission.php` | Vision/mission/values | Page sections/corporate | Must include exact source wording where available; avoid long unstructured text. |
| `subsidiaries.php` | Five subsidiaries overview | Page sections + data fallback | Needs consistent cards/detail structure, verified official names, no invented websites/claims. |
| `services.php` | Services listing | `includes/data.php`, page sections | Repetitive/generic risk; should connect to subsidiaries/projects. |
| `services-projects.php` | Combined services/projects | API projects + static services | Useful but navigation duplicates; needs clear hierarchy and no empty project states. |
| `projects.php` | Project register | `GET /api/v1/projects` | Depends on API; empty state when API unavailable. Needs filters/search UI resilience and fallback messaging. |
| `project-detail.php` | Project detail | `GET /api/v1/projects/:slug` | Only real data fields should render; needs robust unavailable-state without broken layout. |
| `financial-performance.php` | Historical performance | Page sections/corporate metadata | Must clearly label 2015-2019 historical, 2019/FY plan targets; no current claims. |
| `news.php` / `news-detail.php` | News | `GET /api/v1/news` | API-dependent; empty states need professionalism; detail should handle missing slug gracefully. |
| `announcements.php` / `announcement-detail.php` | Announcements/tenders/vacancies notices | `GET /api/v1/announcements` | Category/status/date display exists; needs clear empty state and no fake items. |
| `events.php` / `event-detail.php` | Events | `GET /api/v1/events` | Must not invent events; show upcoming/past only from real data. |
| `photo.php` / `gallery.php` | Gallery/photos | mixed/static/API | `photo.php` contains static placeholder sections for videos/documents; needs real-asset-driven gallery and clear unavailable states. |
| `video.php` | Videos | likely static/API-light | Needs professional listing, no invented videos. |
| `documents.php` | Public documents | media/document model? | Must only expose public docs; no private file exposure. |
| `tenders.php` | Tenders | announcements/categories? | Should be structured, no fake tenders; can filter announcements category if supported. |
| `vacancies.php` | Vacancies | announcements/categories? | Structured listing; no fake jobs. |
| `partner.php` | Partnership form | `POST /api/v1/partnerships` + PHP fallback behavior? | Preserve backend integration, CSRF/honeypot/validation; improve UX. |
| `contact.php` | Contact | config + form submission | Updated with verified profile details; map/embed and accessibility can be improved. |
| `survey.php` | Survey | submission endpoint | Improve usability/accessibility without breaking functionality. |
| `why-choose-us.php` | Corporate strengths | static/corporate | Must be verified only; avoid marketing fluff. |
| `privacy.php` | Privacy notice | static | Needs clear, professional policy content aligned with actual forms/data handling. |
| `404.php` | Not found | static | Needs branded helpful navigation. |

## 3. Shared Includes / Integration

| File | Role | Findings |
|---|---|---|
| `includes/config.php` | Site constants/contact defaults | Contact details updated; verify consistency with footer/header and env overrides. |
| `includes/bootstrap.php` | Bootstrapping/session/helpers | Review for escaping/security; preserve. |
| `includes/functions.php` | Escaping, URLs, formatting, flash/csrf, legacy image URL mapping | `image_url()` maps to legacy `ocg.gov.et/ocg.ijadevelopers.com` media hosts; can cause missing images if remote unavailable. Needs local/real asset preference. |
| `includes/api.php` | API bridge, caching, multipart | Had long timeout causing hangs; now fast-fail cURL (0.8s connect/1.5s total) added. Needs stale-cache fallback and clearer failure behavior. |
| `includes/data.php` | Static fallback content | Updated with profile info; still limited and includes legacy image paths. |
| `includes/corporate.php` | PageSection rendering helpers | Useful for CMS-managed corporate content. |
| `includes/components.php` | Cards/grids/status pills | Good reusable base; project card uses `ocg_project_image` fallback logic. |
| `includes/header.php` | Nav/topbar/skip link | Active states work; nav structure needs requested IA refinement; dropdown accessibility can improve. |
| `includes/footer.php` | Footer | Functional; should include consistent contact/quick links/social if verified; no dead links. |

## 4. Backend/API/CMS

| Area | Status | Findings |
|---|---|---|
| Auth/RBAC | Present | Routes use auth/permission middleware; preserve. |
| Content modules | Present | Projects, announcements, news, events, media, page sections/settings, submissions. |
| Prisma schema | Present | Includes `PageSection`, `SiteSetting`, project/news/event/announcement/media/submission models. |
| DB state | Blocked | Supabase `DATABASE_URL` auth fails (28P01); `DIRECT_URL` works; DB empty, no migrations applied. No destructive actions taken. |
| API availability | Degraded | Local/prod API was previously 500/503 in tests; public PHP must render verified fallback. |
| Admin CMS | Partially complete | Company content/PageSection editor exists; dedicated structured editors for board/leadership/homepage may be limited. |

## 5. Assets / Media

- Local repo images are minimal (`assets/img/ocg-logo.svg` only found under `assets/img`).
- Many pages reference legacy remote images via `image_url()` (`ocg.gov.et`, `ocg.ijadevelopers.com`). Remote availability is a risk; broken-image JS fallback exists but visual quality suffers.
- No evidence of local OCG photo library in repo. **Do not invent images.** Use existing real assets where present; otherwise use neutral branded/non-project-specific placeholders only when clearly labeled as generic/not project photography, or prefer CSS/iconography.

## 6. Security / Quality Observations

- PHP escaping helpers (`e`, `ocg_kses_post`) used in many templates; audit all echo points.
- Forms include CSRF fields in many pages; verify POST handlers.
- `includes/api.php` disables SSL verify? No, verify peer true; good. Added fast timeout.
- `storage/` and local env files must remain untracked.
- `node_modules`/build artifacts should not be committed.
- Root has many legacy pages; ensure no dead links/nav mismatch.

## 7. Priority Fixes

1. **API fallback resilience** — ensure no page hangs/blank when API down; use cached/stale/static fallback.
2. **Navigation/IA** — align with requested structure, mobile accessible dropdowns, breadcrumbs, active states.
3. **Homepage completeness** — add missing required sections with verified/static content and graceful dynamic empty states.
4. **Empty/placeholder public pages** — gallery/video/documents/tenders/vacancies/privacy/404/why-choose-us.
5. **Content traceability** — create `OCG-CONTENT-INVENTORY.md`; label historical/awaiting verification.
6. **Accessibility/SEO/perf** — titles/meta/OG/canonical, semantic landmarks, focus, alt text, image sizing.
7. **Tests/builds** — run PHP lint, TS builds, backend build/tests where safe; document DB-blocked tests.

## 8. Preserved/Do-Not-Touch

- No DB reset/push/migration apply.
- No credentials/.env commits.
- No push/deploy.
- Preserve auth/RBAC/CSRF/session/upload protections.
- Preserve existing routes and backend contracts where possible.
