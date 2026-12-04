# OCG Performance Baseline

**Date:** 2026-11-28  
**Environment:** Local Linux, PHP 8.5.4 built-in server (`php -S 127.0.0.1:8000 -t .`), Node v22.23.3, backend `tsx watch` on `127.0.0.1:3100`.  
**DB state:** Supabase runtime `DATABASE_URL` auth fails (28P01/P1000); `DIRECT_URL` works; DB empty. No DB mutation performed.

## Method
- Measured with `curl` (`time_starttransfer` = TTFB, `time_total` = total). 5 warm runs for homepage/API health.
- Browser DevTools/TTI/JS profiling not captured in this CLI pass; this is a server-side baseline.

## Baseline Measurements (before optimization pass)

| Endpoint | Code | TTFB avg | Total avg | Notes |
|---|---:|---:|---:|---|
| `GET /index.php` | 200 | ~7.54s | ~8.36s | 5 runs: 8.72,8.09,9.08,8.27,7.64s total. **Major bottleneck**. |
| `GET /about.php` | 200 | 0.001s | 8.11s | One sample; likely API/page-section calls or shared bottleneck. |
| `GET /services.php` | 200 | 0.004s | 0.004s | Fast. |
| `GET /projects.php` | 200 | 0.005s | 1.01s | API-dependent. |
| `GET /contact.php` | 200 | 0.001s | 0.002s | Fast. |
| `GET /api/v1/health` | 200 | 0.009s | 0.009s | Fast. |

## Observed Bottlenecks

1. **Repeated external/API calls per request** — `index.php` makes 6 `ocg_api_content()` calls (featured projects, latest projects, announcements, news, events, gallery projects) plus stats/page sections in shared flow; each can hit network timeout when backend/DB is unhealthy.
2. **No request-level memoization** — identical API queries can be fetched multiple times within same PHP request.
3. **No negative-cache/circuit breaker** — when API is down, every request pays connect/timeout cost until stale file cache exists; stale cache is file-read per call.
4. **PHP built-in server single-process behavior** can amplify slow requests; not representative of production FPM/Nginx, but local UX is poor.
5. **No frontend search implementation measured** — search endpoint/UI not profiled; backend search endpoints need query/index review.

## Targets vs Baseline

| Target | Baseline | Status |
|---|---:|---|
| Warm homepage <500ms | ~8360ms | FAIL |
| Static page <500ms | about 8110ms, services 4ms, contact 2ms | MIXED |
| API health <200ms | 9ms | PASS |
| Cached search <300ms | Not measured | TBD |
| Uncached search <800ms | Not measured | TBD |
