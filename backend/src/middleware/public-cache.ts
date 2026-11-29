import type { Request, Response, NextFunction } from "express";

/**
 * Simple in-memory TTL cache for public GET JSON responses.
 * Only used on unauthenticated public read endpoints. Never cache auth/admin.
 */
type Entry = { expiresAt: number; body: unknown; status: number };
const store = new Map<string, Entry>();
const MAX_ENTRIES = 500;

function sweep(): void {
  if (store.size <= MAX_ENTRIES) return;
  const now = Date.now();
  for (const [k, v] of store) {
    if (v.expiresAt <= now) store.delete(k);
  }
  if (store.size <= MAX_ENTRIES) return;
  // drop oldest insertion order
  const toDrop = store.size - MAX_ENTRIES;
  let i = 0;
  for (const k of store.keys()) {
    store.delete(k);
    if (++i >= toDrop) break;
  }
}

export function publicCache(ttlSeconds: number) {
  return (req: Request, res: Response, next: NextFunction) => {
    if (req.method !== "GET") return next();
    // Never cache requests carrying auth/session/CSRF indicators.
    const cookie = req.headers.cookie || "";
    if (cookie.includes("ocg_session=") || cookie.includes("ocg_csrf=")) return next();
    if (req.headers["x-csrf-token"] || req.headers.authorization) return next();

    const key = req.originalUrl;
    const now = Date.now();
    const hit = store.get(key);
    if (hit && hit.expiresAt > now) {
      res.setHeader("X-OCG-Cache", "HIT");
      res.setHeader("Cache-Control", `public, max-age=${Math.max(0, Math.floor((hit.expiresAt - now) / 1000))}`);
      res.setHeader("Vary", "Accept-Encoding");
      return res.status(hit.status).json(hit.body);
    }

    const originalJson = res.json.bind(res);
    res.json = ((body: unknown) => {
      const setCookie = res.getHeader("Set-Cookie");
      if (res.statusCode >= 200 && res.statusCode < 300 && !setCookie) {
        store.set(key, { expiresAt: now + ttlSeconds * 1000, body, status: res.statusCode });
        sweep();
        res.setHeader("X-OCG-Cache", "MISS");
        res.setHeader("Cache-Control", `public, max-age=${ttlSeconds}`);
        res.setHeader("Vary", "Accept-Encoding");
      } else {
        res.setHeader("Cache-Control", "no-store");
      }
      return originalJson(body);
    }) as typeof res.json;
    next();
  };
}

export function clearPublicCache(prefix?: string): void {
  if (!prefix) { store.clear(); return; }
  for (const k of store.keys()) {
    if (k.startsWith(prefix) || k.includes(prefix)) store.delete(k);
  }
}
