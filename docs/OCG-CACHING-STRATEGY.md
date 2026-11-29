# OCG Caching Strategy

**Date:** 2026-11-28  
**Scope:** Local performance hardening pass. No production cache infrastructure deployed. No DB mutation.

## Principles
- Never cache private/authenticated/admin responses in public caches.
- Never cache POST/PUT/PATCH/DELETE responses.
- Prefer stale-safe behavior when backend/DB unavailable.
- Keep static corporate content independent of Supabase/API where possible.
- Include query parameters in cache keys.

## 1. PHP Public-Site Cache (implemented)

**Location:** `storage/cache/*.json` (filesystem), managed by `includes/api.php`.

| Cache | Key | Fresh TTL | Stale behavior | Invalidation |
|---|---:|---:|---|---|
| API content GET (`ocg_api_content`) | `ocg_{md5(resource|json(params))}` | 30s default, 60s for page-sections | Serves stale file when API fails or circuit breaker open; stale max 20x TTL (min 300s) | TTL expiry; delete file; admin mutation invalidation not wired across processes |
| Public stats | `ocg_stats.json` | 60s | Serves stale on API failure | TTL expiry |
| Request-level memo | in-process array | request lifetime | N/A | end of request |
| Page sections | in-process per page key | request lifetime | N/A | end of request |
| API outage circuit breaker | `ocg_api_down_until` flag file | 15s | Read requests skip network during outage window | expires/deleted on success |

**Security:** Only GET read endpoints; no cookies/auth headers forwarded by helper; cache files contain public API payloads only. `storage/cache/` should not be web-served in production (already outside public doc patterns; verify web server config).

## 2. Backend In-Memory Public Cache (implemented)

**Location:** `backend/src/middleware/public-cache.ts`, applied in `backend/src/app.ts`.

| Endpoint group | TTL | Key | Invalidation |
|---|---:|---|---|
| `/api/v1/projects`, `/announcements`, `/news`, `/events`, `/media`, `/settings`, `/stats`, `/page-sections` GET | 60s | `req.originalUrl` | Cleared on any successful admin mutation (`POST/PUT/PATCH/DELETE` under `/api/v1/admin` returning 2xx/3xx) |
| `/api/v1/health` | no-store | - | - |
| Auth/admin/submission write endpoints | not cached | - | - |

**Guards:** bypasses cache when `ocg_session` cookie or `X-CSRF-Token` present; sets `Cache-Control: public, max-age=...`; sets `X-OCG-Cache: HIT/MISS`; errors set `no-store`. Max 500 entries with sweep.

**Limitations:** In-memory, per-process; not shared across instances/serverless invocations. For production multi-instance, replace with shared store (Redis/Upstash) or CDN cache with purge hooks. Current invalidation clears entire public cache on any admin mutation (simple/safe; can be narrowed by resource prefix).

## 3. Static Corporate Content

Static pages (`about`, `vision-mission`, `leadership`, `subsidiaries`, `services`, `strategy`, `financial-performance`, `why-choose-us`, `contact`) render from local PHP data/includes and page-section fallbacks. They must not block on DB; API-dependent sections use stale-cache/fallback.

## 4. Search Cache

No dedicated search endpoint exists in current public frontend; listing endpoints accept `q` and are covered by URL-keyed public cache (60s). When a dedicated search endpoint/UI is added, cache normalized `q + filters + page + limit` with short TTL (15-30s), invalidate on content mutations.

## 5. Production Recommendations
- PHP OPcache enabled (`opcache.enable=1`, `opcache.validate_timestamps=0` in prod, adequate `memory_consumption`).
- Serve static assets with long `Cache-Control: immutable` where fingerprinted; otherwise short revalidation.
- Put CDN in front of public GET API endpoints if multi-region/public traffic grows; ensure admin/auth bypass.
- Do not enable shared public caching for authenticated responses.
