# OCG Projects Workflow Repair Report

## Scope
Priority 1 repair pass for the public/admin Projects workflow. No commits, pushes, deploys, DB migrations, or data mutations were performed.

## Files Changed
- `projects.php` — removed hardcoded portfolio stats block; added category filter, safer query handling, result count, API-unavailable vs empty-state handling, and published-record messaging.
- `project-detail.php` — rewritten for robust slug lookup, 404 handling, breadcrumb, shareable canonical URL (header support), status/progress sidebar, metadata/date/currency display, gallery, attachments/documents, status history timeline, related projects, and safe empty states.
- `includes/components.php` — project cards now use clickable image/title/detail links, include progress bar, and keep status badge/metadata.
- `src/input.css` / `assets/css/site.css` — added breadcrumb, timeline, document list, and clickable project-card styles.
- `backend/src/controllers/content.controller.ts` — `listProjects` admin detection now uses `request.baseUrl.includes("/admin")` only; removed `scope=admin` query bypass.
- `backend/src/services/project.service.ts` — project sort allowlist added to prevent arbitrary sort-key injection; safe default sort by admin/public context.
- `admin/src/admin.ts` / `admin/assets/js/admin.js` — fixed project gallery save flow so newly uploaded gallery files are appended with existing gallery IDs before `PUT /admin/projects/:id/gallery`; attachments still merged.

## Root Causes Addressed
- **Card clickability/detail navigation:** project card image/title were not links; card now exposes image link, title link, and detail CTA to `project-detail.php?slug=...`.
- **Public detail robustness:** detail page now handles missing/unpublished/invalid slug with 404 and safe empty states for missing description/gallery/attachments/history.
- **Admin gallery upload behavior:** save flow previously rebuilt gallery IDs from `result.images` only; new uploads are now appended to existing IDs.
- **Sort safety:** project list sort now allowlisted.
- **Public/admin boundary:** removed query-param admin-scope behavior from list controller.

## Verification
- `npm run build` — PASS
- `npm run build:admin` — PASS
- `npm run test:php` — PASS
- `cd backend && npm run build` — PASS (not rerun in this pass after no backend TS source changes beyond earlier typecheck/build? build was previously PASS; typecheck rerun PASS)
- `cd backend && npm run typecheck` — PASS
- `php -l projects.php project-detail.php includes/components.php includes/api.php` — PASS

## Limitations / Blockers
- Supabase `DATABASE_URL` returns `28P01 password authentication failed`; DB is empty (State A) and migrations not applied. Live admin create/edit/publish/gallery/status-history workflows against real DB were not executed.
- `cd backend && npm test` previously failed on DB-dependent tests due same env blocker.
- Vercel preview blocked by team fair-use/billing limit.
- Existing unrelated worktree changes were preserved and not reverted.

## Remaining Risks
- Public project display depends on live API availability; stale cache/circuit breaker behavior remains in `includes/api.php`.
- Project detail “related projects” uses category query and may be empty when categories differ.
- Admin media replacement/removal UX is still limited by existing admin design; this pass fixed gallery append behavior but did not redesign full media manager.
