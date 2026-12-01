import "dotenv/config";
import readline from "node:readline/promises";
import { stdin as input, stdout as output } from "node:process";
import { prisma, disconnectPrisma } from "../src/prisma/client.js";
import { ensureRoles, hashPassword } from "../src/services/auth.service.js";

async function main(): Promise<void> {
  console.log("╔══════════════════════════════════════════════════════════════╗");
  console.log("║         OCG Admin Account Secure Bootstrap                   ║");
  console.log("╚══════════════════════════════════════════════════════════════╝");
  console.log();
  console.log("Password input is hidden. Minimum 12 characters required.");
  console.log();

  const rl = readline.createInterface({ input, output });

  try {
    const email = "admin@ocg.et";

    const password = await rl.question(
      "Enter new admin password (min 12 chars): ",
      { mask: "*" }
    );

    if (!password || password.length < 12) {
      throw new Error("Password must be at least 12 characters long.");
    }

    const confirm = await rl.question("Confirm password: ", { mask: "*" });

    if (password !== confirm) {
      throw new Error("Passwords do not match.");
    }

    await ensureRoles();

    const existing = await prisma.user.findFirst({
      where: { email },
      include: {
        roles: {
          include: {
            role: true,
          },
        },
      },
    });

    if (existing) {
      console.log(`\n⚠️ Administrator ${email} already exists.`);
      console.log("   ID:", existing.id);
      console.log("   Status:", existing.status);
      console.log(
        "   Roles:",
        existing.roles?.map((r) => r.role?.name).join(", ") || "none"
      );

      const answer = await rl.question(
        "\nDo you want to update the password and ensure SUPER_ADMIN role? (y/N): "
      );

      if (answer.trim().toLowerCase() !== "y") {
        console.log("Aborted. No changes made.");
        return;
      }

      const passwordHash = await hashPassword(password);

      const superAdmin = await prisma.role.findUniqueOrThrow({
        where: { name: "SUPER_ADMIN" },
      });

      await prisma.user.update({
        where: { id: existing.id },
        data: {
          passwordHash,
          mustChangePassword: true,
          status: "ACTIVE",
          roles: {
            deleteMany: {},
            create: [{ roleId: superAdmin.id }],
          },
        },
      });

      console.log(
        `\n✅ Updated ${email}: password changed, SUPER_ADMIN role ensured, mustChangePassword set to true.`
      );

      return;
    }

    const superAdmin = await prisma.role.findUniqueOrThrow({
      where: { name: "SUPER_ADMIN" },
    });

    const passwordHash = await hashPassword(password);

    await prisma.user.create({
      data: {
        name: "OCG Administrator",
        email,
        passwordHash,
        mustChangePassword: true,
        status: "ACTIVE",
        roles: {
          create: [{ roleId: superAdmin.id }],
        },
      },
    });

    console.log("\n✅ Created admin account:");
    console.log("   Email: admin@ocg.et");
    console.log("   Role: SUPER_ADMIN");
    console.log("   Status: ACTIVE");
    console.log("   Must change password on first login: true");
    console.log(
      "\n🔐 The password was securely hashed with Argon2id."
    );
  } finally {
    rl.close();
  }
}

main()
  .catch((error) => {
    console.error("\n❌ Error:", error.message);
    process.exitCode = 1;
  })
  .finally(async () => {
    await disconnectPrisma();
  });