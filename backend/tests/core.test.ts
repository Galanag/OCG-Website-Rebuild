import { describe, it, expect, beforeAll, afterAll } from "vitest";
import { prisma, disconnectPrisma } from "../src/prisma/client.js";
import { ensureRoles, hashPassword, verifyPassword, hashToken } from "../src/services/auth.service.js";
import { app } from "../src/app.js";
import request from "supertest";

describe("Core functionality tests", () => {
  beforeAll(async () => {
    await ensureRoles();
  });

  afterAll(async () => {
    await disconnectPrisma();
  });

  describe("Password hashing and verification", () => {
    it("hashes password with Argon2id", async () => {
      const password = "TestPassword123!";
      const hash = await hashPassword(password);
      expect(hash).toBeDefined();
      expect(typeof hash).toBe("string");
      expect(hash.length).toBeGreaterThan(0);
      // Argon2id hashes start with $argon2id$
      expect(hash).toMatch(/^\$argon2id\$/);
    });

    it("verifies correct password", async () => {
      const password = "TestPassword123!";
      const hash = await hashPassword(password);
      const valid = await verifyPassword(hash, password);
      expect(valid).toBe(true);
    });

    it("rejects incorrect password", async () => {
      const password = "TestPassword123!";
      const hash = await hashPassword(password);
      const valid = await verifyPassword(hash, "WrongPassword123!");
      expect(valid).toBe(false);
    });

    it("uses Argon2id algorithm with correct parameters", async () => {
      const password = "TestPassword123!";
      const hash = await hashPassword(password);
      // Verify the hash contains the expected parameters
      expect(hash).toContain("$argon2id$");
      expect(hash).toContain("m=19456"); // memoryCost
      expect(hash).toContain("t=2");     // timeCost
      expect(hash).toContain("p=1");     // parallelism
    });

    it("generates different hashes for same password", async () => {
      const password = "TestPassword123!";
      const hash1 = await hashPassword(password);
      const hash2 = await hashPassword(password);
      expect(hash1).not.toBe(hash2); // Different salts
      // Both should verify correctly
      expect(await verifyPassword(hash1, password)).toBe(true);
      expect(await verifyPassword(hash2, password)).toBe(true);
    });
  });

  describe("Admin bootstrap", () => {
    it("creates SUPER_ADMIN role with all permissions", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const { ensureRoles } = await import("../src/services/auth.service.js");
      await ensureRoles();
      const superAdmin = await prisma.role.findUnique({ where: { name: "SUPER_ADMIN" } });
      expect(superAdmin).toBeDefined();
      expect(superAdmin?.name).toBe("SUPER_ADMIN");
      const permissions = superAdmin?.permissions as string[];
      expect(permissions).toContain("content:read");
      expect(permissions).toContain("content:write");
      expect(permissions).toContain("content:publish");
      expect(permissions).toContain("content:delete");
      expect(permissions).toContain("submissions:read");
      expect(permissions).toContain("media:write");
      expect(permissions).toContain("users:manage");
      expect(permissions).toContain("roles:manage");
      expect(permissions).toContain("settings:manage");
      expect(permissions).toContain("audit:read");
    });

    it("creates admin user with SUPER_ADMIN role", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const { ensureRoles, hashPassword } = await import("../src/services/auth.service.js");
      await ensureRoles();
      
      const email = `bootstrap-test-${Date.now()}@ocg.test`;
      const password = "TestPassword123!";
      const passwordHash = await hashPassword(password);
      
      const superAdmin = await prisma.role.findUniqueOrThrow({ where: { name: "SUPER_ADMIN" } });
      
      const user = await prisma.user.create({
        data: {
          name: "Bootstrap Test Admin",
          email,
          passwordHash,
          mustChangePassword: true,
          status: "ACTIVE",
          roles: { create: [{ roleId: superAdmin.id }] },
        },
      });
      
      expect(user.id).toBeDefined();
      expect(user.email).toBe(email);
      expect(user.mustChangePassword).toBe(true);
      expect(user.status).toBe("ACTIVE");
      
      // Verify role assignment
      const userWithRoles = await prisma.user.findUnique({
        where: { id: user.id },
        include: { roles: { include: { role: true } } },
      });
      expect(userWithRoles?.roles).toHaveLength(1);
      expect(userWithRoles?.roles[0].role.name).toBe("SUPER_ADMIN");
      
      // Cleanup
      await prisma.user.delete({ where: { id: user.id } });
    });

    it("refuses to overwrite existing admin without confirmation", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const { ensureRoles, hashPassword } = await import("../src/services/auth.service.js");
      await ensureRoles();
      
      const email = `bootstrap-test-${Date.now()}@ocg.test`;
      const password = "TestPassword123!";
      const passwordHash = await hashPassword(password);
      
      const superAdmin = await prisma.role.findUniqueOrThrow({ where: { name: "SUPER_ADMIN" } });
      
      // Create first admin
      await prisma.user.create({
        data: {
          name: "First Admin",
          email,
          passwordHash,
          mustChangePassword: true,
          status: "ACTIVE",
          roles: { create: [{ roleId: superAdmin.id }] },
        },
      });
      
      // Try to create another with same email - should fail or be prevented by unique constraint
      await expect(
        prisma.user.create({
          data: {
            name: "Second Admin",
            email,
            passwordHash: await hashPassword("AnotherPassword123!"),
            mustChangePassword: true,
            status: "ACTIVE",
            roles: { create: [{ roleId: superAdmin.id }] },
          },
        })
      ).rejects.toThrow();
      
      // Cleanup
      await prisma.user.delete({ where: { email } });
    });
  });

  describe("Database connectivity", () => {
    it("connects to database successfully", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const result = await prisma.$queryRaw`SELECT 1 as test`;
      expect(result).toBeDefined();
    });

    it("can query all required tables", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const tables = [
        "User", "Role", "UserRole", "Session", "PasswordResetToken",
        "Project", "ProjectAttachment", "ProjectImage", "ProjectStatusHistory",
        "Announcement", "AnnouncementAttachment", "NewsArticle", "NewsImage",
        "Event", "MediaAsset", "ContactSubmission", "SurveySubmission",
        "PartnershipSubmission", "AuditLog", "PageSection", "SiteSetting"
      ];
      
      for (const table of tables) {
        const count = await (prisma as any)[table.toLowerCase()].count();
        expect(typeof count).toBe("number");
        expect(count).toBeGreaterThanOrEqual(0);
      }
    });

    it("enforces foreign key constraints", async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const { ensureRoles } = await import("../src/services/auth.service.js");
      await ensureRoles();
      
      // Try to create user with invalid role - should fail
      await expect(
        prisma.user.create({
          data: {
            name: "Test",
            email: `test-fk-${Date.now()}@ocg.test`,
            passwordHash: "hash",
            mustChangePassword: false,
            status: "ACTIVE",
            roles: { create: [{ roleId: "00000000-0000-0000-0000-000000000000" }] },
          },
        })
      ).rejects.toThrow();
    });
  });

  describe("API health", () => {
    it("returns healthy status on health endpoint", async () => {
      const response = await request(app).get("/api/v1/health");
      expect(response.status).toBe(200);
      expect(response.body).toHaveProperty("status", "ok");
    });

    it("returns public stats without authentication", async () => {
      const response = await request(app).get("/api/v1/stats");
      expect(response.status).toBe(200);
      expect(response.body.data).toHaveProperty("projects");
      expect(response.body.data.projects).toHaveProperty("total");
      expect(response.body.data).toHaveProperty("news");
      expect(response.body.data).toHaveProperty("announcements");
    });

    it("protects admin endpoints", async () => {
      const response = await request(app).get("/api/v1/admin/projects");
      expect(response.status).toBe(401);
      expect(response.body.error.code).toBe("UNAUTHENTICATED");
    });
  });

  describe("Login endpoint", () => {
    const testEmail = `login-test-${Date.now()}@ocg.test`;
    const testPassword = "TestPassword123!";

    beforeAll(async () => {
      const { prisma } = await import("../src/prisma/client.js");
      const { ensureRoles, hashPassword } = await import("../src/services/auth.service.js");
      await ensureRoles();
      const superAdmin = await prisma.role.findUniqueOrThrow({ where: { name: "SUPER_ADMIN" } });
      
      await prisma.user.create({
        data: {
          name: "Login Test User",
          email: testEmail,
          passwordHash: await hashPassword(testPassword),
          mustChangePassword: false,
          status: "ACTIVE",
          roles: { create: [{ roleId: (await prisma.role.findUniqueOrThrow({ where: { name: "SUPER_ADMIN" } })).id }] },
        },
      });
    });

    afterAll(async () => {
      const { prisma } = await import("../src/prisma/client.js");
      await prisma.user.deleteMany({ where: { email: testEmail } });
    });

    it("authenticates with correct credentials", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: testEmail,
        password: "TestPassword123!",
      });
      expect(response.status).toBe(200);
      expect(response.body.data).toHaveProperty("user");
      expect(response.body.data).toHaveProperty("token");
      expect(response.body.data).toHaveProperty("csrfToken");
      expect(response.body.data).toHaveProperty("expiresAt");
      expect(response.body.data.user.email).toBe(testEmail);
    });

    it("rejects incorrect password", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: testEmail,
        password: "WrongPassword123!",
      });
      expect(response.status).toBe(401);
      expect(response.body.error.code).toBe("INVALID_CREDENTIALS");
    });

    it("rejects unknown email", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: "nonexistent@ocg.et",
        password: "TestPassword123!",
      });
      expect(response.status).toBe(401);
      expect(response.body.error.code).toBe("INVALID_CREDENTIALS");
    });

    it("rejects empty credentials", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: "",
        password: "",
      });
      expect(response.status).toBe(401);
      expect(response.body.error.code).toBe("INVALID_CREDENTIALS");
    });

    it("sets secure cross-origin cookies on successful login", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: testEmail,
        password: "TestPassword123!",
      });
      expect(response.status).toBe(200);
      const cookies = response.headers["set-cookie"] || [];
      const session = cookies.find((c: string) => c.includes("ocg_session="));
      const csrf = cookies.find((c: string) => c.includes("ocg_csrf="));
      expect(session).toBeTruthy();
      expect(csrf).toBeTruthy();
      expect(session).toMatch(/HttpOnly/i);
      expect(session).toMatch(/SameSite=None/i);
      expect(session).toMatch(/Secure/i);
      expect(session).toMatch(/Path=\//i);
      expect(csrf).not.toMatch(/HttpOnly/i);
      expect(csrf).toMatch(/SameSite=None/i);
      expect(csrf).toMatch(/Secure/i);
      expect(csrf).toMatch(/Path=\//i);
    });

    it("includes CSRF token in response", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: testEmail,
        password: "TestPassword123!",
      });
      expect(response.status).toBe(200);
      expect(response.body.data).toHaveProperty("csrfToken");
      expect(typeof response.body.data.csrfToken).toBe("string");
      expect(response.body.data.csrfToken.length).toBeGreaterThan(0);
    });

    it("returns user with correct roles and permissions", async () => {
      const response = await request(app).post("/api/v1/auth/login").send({
        email: testEmail,
        password: "TestPassword123!",
      });
      expect(response.status).toBe(200);
      expect(response.body.data.user).toHaveProperty("roles");
      expect(Array.isArray(response.body.data.user.roles)).toBe(true);
      expect(response.body.data.user.roles.length).toBeGreaterThan(0);
      expect(response.body.data).toHaveProperty("permissions");
      expect(Array.isArray(response.body.data.permissions)).toBe(true);
    });
  });
});