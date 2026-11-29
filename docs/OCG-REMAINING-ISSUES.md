# OCG Remaining Issues

**Date:** 2026-11-28

## Blockers (External / Approval Required)

1. **Supabase runtime DB auth failure** — `backend/.env` `DATABASE_URL` fails with PostgreSQL `28P01` / Prisma `P1000`; `DIRECT_URL` works. Runtime API cannot serve DB-backed endpoints until corrected. No credentials printed.
2. **Database empty / migrations not applied** — `_prisma_migrations` absent, public schema empty. Baseline migration requires read-only verification and explicit approval before `prisma migrate deploy`.
3. **Vercel preview blocked** — Previous deploy attempt failed: "Your Team exceeded our fair use limits and has been blocked." No preview URL.
4. **Production/staging API 503** — Public site must remain resilient; CMS dynamic content unavailable until backend deployed with healthy DB.

## Content Requiring OCG Confirmation

- Exact legal names/descriptions for OCC, OBM, Walabu, ECO, IJA.
- Board/executive appointment dates and current titles.
- Workforce (5,200+), backlog (77.7B ETB), capital figures reporting dates.
- ISO certification scope/dates (OCC triple ISO, ECO ISO 9001:2015) — do not present as group-wide.
- Contact mailbox/phone/address confirmation (`OCG2021@gmail.com`, `+251 99 434 4127`, Bole Michael Next to Airport Cargo).
- Historical 2015-2019 financial figures and 2019/FY 2026/27 targets against approved audited reports.
- CEO message reporting period and publication approval.
- Any project photos/videos/documents before publishing as official OCG media.

## Technical Gaps

- **Browser visual QA not completed** — desktop/laptop/tablet/mobile matrix and screenshots not captured in this pass.
- **Admin UX incomplete** — dedicated structured editors for board/leadership/homepage/CEO blocks, review workflow, document/video CMS modules.
- **Documents/Videos public pages** — professional empty states added, but no CMS-backed public document/video listing implemented.
- **Image assets limited locally** — many pages rely on legacy remote `ocg.gov.et/ocg.ijadevelopers.com` URLs via `image_url()`; local approved asset library needed.
- **SEO/a11y** — sitemap/robots/structured data/canonical consistency and contrast audit need full pass; OG image not set.
- **Rate limiting** — in-memory limiter unsuitable for multi-instance/serverless; needs shared store (Redis/Upstash) when configured.
- **Backend tests** — DB-dependent tests blocked by invalid runtime DB credentials.
- **PHP built-in server/API blocking** — mitigated by fast-fail + stale cache; production deployment should still use robust API hosting/monitoring.

## Security Notes

- No secrets committed; `.env` files untracked. `backend/.env.backup-before-db-fix-20261125-102817` exists locally untracked — should be securely removed after confirming not needed.
- Storage bucket policies for Supabase need explicit verification for public/private access model.
- Legacy remote image hosts are external dependencies; consider localizing approved assets.

## Recommended Next Steps

1. Fix `DATABASE_URL` in `backend/.env` (same project `qunygbjrdprgefiwttnw`), rerun safe pg/Prisma/transaction diagnostics.
2. With explicit approval, apply baseline migration to empty Supabase DB; verify schema/migration history read-only.
3. Configure Supabase storage env vars and verify bucket policies.
4. Run backend tests against isolated/safe test DB; deploy `ocg-api` with correct env vars.
5. Resolve Vercel fair-use block and deploy preview for `ocg-website-rebuild`; run full browser QA matrix.
6. Obtain OCG confirmation for flagged content; replace legacy remote images with approved local/media-library assets.
7. Implement CMS document/video modules and admin structured editors as needed.
