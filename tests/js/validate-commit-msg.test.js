import { describe, it, expect } from "vitest";
import { execFileSync } from "node:child_process";
import { resolve } from "node:path";
import { writeFileSync, unlinkSync, mkdtempSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";

const SCRIPT = resolve(
  __dirname,
  "../../scripts/validate-commit-msg.cjs"
);

function runWithMessage(message) {
  const dir = mkdtempSync(join(tmpdir(), "commit-msg-"));
  const file = join(dir, "COMMIT_EDITMSG");
  writeFileSync(file, message);
  try {
    execFileSync("node", [SCRIPT, file]);
    return 0;
  } catch (err) {
    return err.status;
  } finally {
    unlinkSync(file);
  }
}

describe("validate-commit-msg", () => {
  it("accepts valid commit with scope", () => {
    const code = runWithMessage(
      "feat(demo): 添加新功能 (#123)"
    );
    expect(code).toBe(0);
  });

  it("accepts valid commit without scope", () => {
    const code = runWithMessage(
      "fix: 修复登录问题 (#456)"
    );
    expect(code).toBe(0);
  });

  it("accepts commit with multiple issue refs", () => {
    const code = runWithMessage(
      "fix(frontend): 修复多个问题 (#1, #2)"
    );
    expect(code).toBe(0);
  });

  it("rejects commit without issue reference", () => {
    const code = runWithMessage(
      "feat(demo): 添加新功能"
    );
    expect(code).toBe(1);
  });

  it("rejects commit with invalid type", () => {
    const code = runWithMessage(
      "invalid(demo): some change (#1)"
    );
    expect(code).toBe(1);
  });

  it("accepts merge commit", () => {
    const code = runWithMessage(
      "Merge pull request #100 from kuddy-ai/feat/branch"
    );
    expect(code).toBe(0);
  });

  it("accepts release-please commit", () => {
    const code = runWithMessage(
      "chore(main): release 0.3.66"
    );
    expect(code).toBe(0);
  });

  it("strips comment lines before validation", () => {
    const code = runWithMessage(
      "# This is a comment\nfeat(demo): 添加功能 (#99)"
    );
    expect(code).toBe(0);
  });

  it("rejects empty message after stripping comments", () => {
    const code = runWithMessage(
      "# Only comments\n"
    );
    expect(code).toBe(1);
  });

  it("shows usage when no args provided", () => {
    try {
      execFileSync("node", [SCRIPT]);
      expect.fail("should have thrown");
    } catch (err) {
      expect(err.status).toBe(2);
    }
  });
});
