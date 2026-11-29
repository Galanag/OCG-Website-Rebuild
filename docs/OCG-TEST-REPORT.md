# OCG Test Report

**Date:** 2026-11-28  
**Environment:** Linux, PHP 8.5.4, Node v22.23.3, npm 10.9.9  
**Branch:** `feat/supabase-postgres-vercel` (local)

## Automated/CLI Checks Run

| Command | Result | Notes |
|---|---|---|
| `npm run build` | PASS | Public CSS/JS built; Browserslist warning only. |
| `npm run build:admin` | PASS | Admin CSS/JS built. |
| `npm run test:php` | PASS | `php -l` passed for all root, includes, and admin PHP files. |
| `cd backend && npm run build` | PASS | Prisma generate + `tsc` passed. |
| `cd backend && npm run typecheck` | PASS | Prior run in session after submission typing fix. |
| `git diff --check` | PASS | Prior run; no whitespace/conflict markers. |

## Not Run / Blocked

| Check | Status | Reason |
|---|---|---|
| `backend npm test` | Not rerun in this pass | Previously failed due DB auth/connectivity (`P1000/28P01`) with configured Supabase runtime URL; DB-dependent integration tests cannot pass until credentials fixed. |
| Prisma migrate/status against Supabase | Not run | No migration/seed/db mutation allowed without explicit approval; `DATABASE_URL` currently fails auth. |
| Browser visual inspection matrix (desktop/laptop/tablet/mobile) | Not completed | Prior Playwright attempt stalled when local PHP server hung on API calls; after hardening, full matrix not rerun in this session. **No visual pass claimed.** |
| Accessibility keyboard/contrast audit | Partial static only | Code-level checks only; no full browser assistive audit. |
| Link crawl / HTML validator | Not run | No dedicated tool executed in this pass. |

## Targeted Lint/Build Evidence

- PHP lint covered updated pages: `404`, `about`, `announcements`, `announcement-detail`, `article`, `contact`, `documents`, `events`, `event-detail`, `financial-performance`, `gallery`, `index`, `news`, `news-detail`, `partner`, `photo`, `privacy`, `project-detail`, `projects`, `services`, `services-projects`, `subsidiaries`, `survey`, `tenders`, `vacancies`, `video`, `vision-mission`, `why-choose-us`, and all `includes/*.php`.
- Header/page hero/API/fallback edits linted after changes.

## Risk Areas for Manual Verification

- Mobile nav dropdown behavior after IA changes.
- Project/news/events/announcements empty states when API unavailable vs empty CMS.
- Legacy remote images referenced by `image_url()` may be unavailable depending on external hosts.
- Contact/partner/survey forms require live backend/mail configuration for end-to-end submission confirmation.
- Admin dashboard behavior against live authenticated API.
