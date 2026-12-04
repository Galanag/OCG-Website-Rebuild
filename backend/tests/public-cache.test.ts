import { describe, expect, it, vi, beforeEach } from "vitest";
import express from "express";
import request from "supertest";
import { publicCache, clearPublicCache } from "../src/middleware/public-cache.js";

function makeApp(ttl = 60) {
  const app = express();
  let value = 0;
  app.get("/data", publicCache(ttl), (_req, res) => {
    value += 1;
    res.json({ ok: true, value });
  });
  app.get("/error", publicCache(ttl), (_req, res) => {
    res.status(500).json({ ok: false });
  });
  app.post("/data", publicCache(ttl), (_req, res) => {
    value += 1;
    res.json({ ok: true, value });
  });
  return { app, getValue: () => value };
}

describe("publicCache middleware", () => {
  beforeEach(() => clearPublicCache());

  it("returns MISS then HIT for identical GET", async () => {
    const { app } = makeApp();
    const a = await request(app).get("/data?q=1");
    expect(a.status).toBe(200);
    expect(a.headers["x-ocg-cache"]).toBe("MISS");
    expect(a.body.value).toBe(1);
    const b = await request(app).get("/data?q=1");
    expect(b.status).toBe(200);
    expect(b.headers["x-ocg-cache"]).toBe("HIT");
    expect(b.body.value).toBe(1);
  });

  it("includes query params in cache key", async () => {
    const { app } = makeApp();
    const a = await request(app).get("/data?q=1");
    const b = await request(app).get("/data?q=2");
    expect(a.body.value).toBe(1);
    expect(b.body.value).toBe(2);
    expect(b.headers["x-ocg-cache"]).toBe("MISS");
  });

  it("bypasses cache for requests with session cookie", async () => {
    const { app } = makeApp();
    await request(app).get("/data");
    const b = await request(app).get("/data").set("Cookie", "ocg_session=abc");
    expect(b.headers["x-ocg-cache"]).toBeUndefined();
    expect(b.body.value).toBe(2);
  });

  it("bypasses cache for requests with CSRF header", async () => {
    const { app } = makeApp();
    await request(app).get("/data");
    const b = await request(app).get("/data").set("X-CSRF-Token", "token");
    expect(b.headers["x-ocg-cache"]).toBeUndefined();
    expect(b.body.value).toBe(2);
  });

  it("bypasses cache for requests with authorization header", async () => {
    const { app } = makeApp();
    await request(app).get("/data");
    const b = await request(app).get("/data").set("Authorization", "Bearer test");
    expect(b.headers["x-ocg-cache"]).toBeUndefined();
    expect(b.body.value).toBe(2);
  });

  it("does not cache responses that set cookies", async () => {
    const app = express();
    let value = 0;
    app.get("/cookie", publicCache(60), (_req, res) => {
      value += 1;
      res.setHeader("Set-Cookie", "x=1; HttpOnly");
      res.json({ value });
    });
    await request(app).get("/cookie");
    const b = await request(app).get("/cookie");
    expect(b.headers["x-ocg-cache"]).toBeUndefined();
    expect(b.body.value).toBe(2);
  });

  it("does not cache errors", async () => {
    const { app } = makeApp();
    const a = await request(app).get("/error");
    expect(a.status).toBe(500);
    expect(a.headers["cache-control"]).toBe("no-store");
    const b = await request(app).get("/error");
    expect(b.headers["x-ocg-cache"]).toBeUndefined();
  });

  it("does not cache POST", async () => {
    const { app } = makeApp();
    const a = await request(app).post("/data");
    expect(a.body.value).toBe(1);
    const b = await request(app).post("/data");
    expect(b.body.value).toBe(2);
  });

  it("invalidates by clearPublicCache", async () => {
    const { app } = makeApp();
    await request(app).get("/data");
    clearPublicCache();
    const b = await request(app).get("/data");
    expect(b.headers["x-ocg-cache"]).toBe("MISS");
    expect(b.body.value).toBe(2);
  });

  it("expires entries after TTL", async () => {
    vi.useFakeTimers();
    try {
      const { app } = makeApp(1);
      await request(app).get("/data");
      vi.advanceTimersByTime(1100);
      const b = await request(app).get("/data");
      expect(b.headers["x-ocg-cache"]).toBe("MISS");
      expect(b.body.value).toBe(2);
    } finally {
      vi.useRealTimers();
    }
  });
});
