import { describe, it, expect } from "vitest";
import { execFileSync } from "node:child_process";
import { resolve } from "node:path";

const SCRIPT = resolve(__dirname, "../../scripts/check-package-manager.js");

describe("check-package-manager", () => {
  it("exits 0 when using pnpm user agent", () => {
    expect(() => {
      execFileSync("node", [SCRIPT], {
        env: {
          ...process.env,
          npm_config_user_agent:
            "pnpm/11.1.2 npm/? node/v22.0.0 linux x64",
        },
      });
    }).not.toThrow();
  });

  it("exits 1 when using npm user agent", () => {
    try {
      execFileSync("node", [SCRIPT], {
        env: {
          ...process.env,
          npm_config_user_agent:
            "npm/10.0.0 node/v22.0.0 linux x64",
        },
      });
      expect.fail("should have thrown");
    } catch (err) {
      expect(err.status).toBe(1);
    }
  });

  it("exits 1 when using yarn user agent", () => {
    try {
      execFileSync("node", [SCRIPT], {
        env: {
          ...process.env,
          npm_config_user_agent:
            "yarn/1.22.0 npm/? node/v22.0.0 linux x64",
        },
      });
      expect.fail("should have thrown");
    } catch (err) {
      expect(err.status).toBe(1);
    }
  });

  it("exits 1 when user agent is empty", () => {
    try {
      execFileSync("node", [SCRIPT], {
        env: { ...process.env, npm_config_user_agent: "" },
      });
      expect.fail("should have thrown");
    } catch (err) {
      expect(err.status).toBe(1);
    }
  });
});
