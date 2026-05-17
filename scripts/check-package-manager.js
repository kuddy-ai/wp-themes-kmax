#!/usr/bin/env node

/**
 * Install guard: 阻止使用 npm/yarn，强制使用 pnpm.
 */

const { execSync } = require("node:child_process");

const allowedManager = "pnpm";
const userAgent = process.env.npm_config_user_agent || "";

if (!userAgent.includes(`${allowedManager}/`)) {
  console.error(
    [
      "╔══════════════════════════════════════════════════════════╗",
      "║  请使用 pnpm 安装依赖，禁止使用 npm 或 yarn             ║",
      "╠══════════════════════════════════════════════════════════╣",
      "║                                                          ║",
      "║  正确用法:                                               ║",
      "║    corepack enable                                       ║",
      "║    corepack prepare pnpm@11.1.2 --activate               ║",
      "║    pnpm install                                          ║",
      "║                                                          ║",
      "╚══════════════════════════════════════════════════════════╝",
    ].join("\n")
  );
  process.exit(1);
}
