import express from "express";
import cookieParser from "cookie-parser";
import cors from "cors";
import helmet from "helmet";
import { rateLimit } from "express-rate-limit";
import { env } from "./config/env.js";
import { ApiError, errorResponse } from "./utils/errors.js";
import { asyncHandler } from "./utils/http.js";
import { publicCache, clearPublicCache } from "./middleware/public-cache.js";
import { authRoutes } from "./routes/auth.routes.js";
import { publicProjectRoutes, adminProjectRoutes } from "./routes/project.routes.js";
import { publicAnnouncementRoutes, adminAnnouncementRoutes } from "./routes/announcement.routes.js";
import { publicNewsRoutes, adminNewsRoutes } from "./routes/news.routes.js";
import { publicEventRoutes, adminEventRoutes } from "./routes/event.routes.js";
import { publicMediaRoutes, adminMediaRoutes } from "./routes/media.routes.js";
import { publicSubmissionRoutes, adminSubmissionRoutes } from "./routes/submission.routes.js";
import { adminRoutes } from "./routes/admin.routes.js";
import { publicSettings, publicStats, listPageSections } from "./controllers/admin.controller.js";

const app = express();
app.disable("x-powered-by");
app.set("trust proxy", 1);

app.use(helmet({
  crossOriginResourcePolicy: { policy: "cross-origin" },
  crossOriginOpenerPolicy: { policy: "same-origin-allow-popups" },
}));
app.use(cors({
  origin(origin, callback) {
    const allowedOrigins = [
      ...env.corsOrigins,
      env.PUBLIC_APP_URL,
      env.API_PUBLIC_URL,
      'https://ocg-staging.ijadevelopers.com',
      'https://www.ocg-staging.ijadevelopers.com',
    ];
    if (!origin || allowedOrigins.includes(origin)) {
      callback(null, true);
      return;
    }
    callback(new ApiError(403, "This origin is not allowed to call the API.", undefined, "ORIGIN_NOT_ALLOWED"));
  },
  credentials: true,
  methods: ["GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"],
  allowedHeaders: ["Content-Type", "X-CSRF-Token"],
}));
app.use(express.json({ limit: "2mb" }));
app.use(express.urlencoded({ extended: false, limit: "1mb" }));
app.use(cookieParser());

const apiLimiter = rateLimit({
  windowMs: 15 * 60 * 1000,
  limit: 600,
  standardHeaders: "draft-8",
  legacyHeaders: false,
  message: { error: { code: "RATE_LIMITED", message: "Too many API requests. Please try again later." } },
});
// In-memory rate limiting is per-instance; acceptable for single-instance/local dev.
// For multi-instance/serverless production, configure a shared store (Redis/Upstash) before launch.
app.use("/api/v1", apiLimiter);

app.get("/api/v1/health", (_request, response) => {
  response.setHeader("Cache-Control", "no-store");
  response.json({
    status: "ok",
    service: "ocg-cms-api",
    version: "1.0.0",
    time: new Date().toISOString(),
  });
});

const publicReadCache = publicCache(60);
app.use("/api/v1/auth", authRoutes);
app.use("/api/v1/projects", publicReadCache, publicProjectRoutes);
app.use("/api/v1/announcements", publicReadCache, publicAnnouncementRoutes);
app.use("/api/v1/news", publicReadCache, publicNewsRoutes);
app.use("/api/v1/events", publicReadCache, publicEventRoutes);
app.use("/api/v1/media", publicReadCache, publicMediaRoutes);
app.get("/api/v1/settings", publicReadCache, asyncHandler(publicSettings));
app.get("/api/v1/stats", publicReadCache, asyncHandler(publicStats));
app.get("/api/v1/page-sections", publicReadCache, asyncHandler(listPageSections));
app.use("/api/v1", publicSubmissionRoutes);

app.use("/api/v1/admin", (req, res, next) => {
  if (["POST","PUT","PATCH","DELETE"].includes(req.method)) {
    res.on("finish", () => { if (res.statusCode >= 200 && res.statusCode < 400) clearPublicCache(); });
  }
  next();
});
app.use("/api/v1/admin", adminRoutes);
app.use("/api/v1/admin/projects", adminProjectRoutes);
app.use("/api/v1/admin/announcements", adminAnnouncementRoutes);
app.use("/api/v1/admin/news", adminNewsRoutes);
app.use("/api/v1/admin/events", adminEventRoutes);
app.use("/api/v1/admin/media", adminMediaRoutes);
app.use("/api/v1/admin/submissions", adminSubmissionRoutes);

app.use((request, response) => {
  response.status(404).json({
    error: { code: "NOT_FOUND", message: `Route ${request.method} ${request.originalUrl} was not found.` },
  });
});

app.use((error: unknown, _request: express.Request, response: express.Response, _next: express.NextFunction) => {
  const result = errorResponse(error);
  if (result.status >= 500) console.error(error);
  if (response.headersSent) return;
  response.status(result.status).json(result.body);
});
export { app };
export default app;
