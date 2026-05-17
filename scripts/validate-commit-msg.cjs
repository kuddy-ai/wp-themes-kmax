#!/usr/bin/env node

const { execFileSync } = require("node:child_process");
const { readFileSync } = require("node:fs");

const COMMIT_RE =
  /^(feat|fix|docs|style|refactor|perf|test|build|ci|chore|revert)(\([^)]+\))?!?: .+\(#[1-9][0-9]*\)$/u;

const AUTO_RELEASE_RE = /^chore(\([^)]+\))?: release \d+\.\d+\.\d+/u;

function usage() {
  console.error(
    [
      "Usage:",
      "  node scripts/validate-commit-msg.cjs <commit-msg-file>",
      "  node scripts/validate-commit-msg.cjs --range <git-range>",
      "",
      "Required format:",
      "  <type>(<scope>): <中文描述> (#<issue-number>)",
      "",
      "Example:",
      "  feat(协议): 实现 TCP 长连接与登录握手 (#12)",
    ].join("\n"),
  );
}

function stripComments(message) {
  return message
    .split(/\r?\n/u)
    .filter((line) => !line.startsWith("#"))
    .join("\n")
    .trim();
}

function getSubject(message) {
  return stripComments(message).split(/\r?\n/u)[0]?.trim() ?? "";
}

function validateSubject(subject, label) {
  if (!subject) {
    return [`${label}: commit message is empty.`];
  }

  if (subject.startsWith("Merge ") || AUTO_RELEASE_RE.test(subject)) {
    return [];
  }

  if (COMMIT_RE.test(subject)) {
    return [];
  }

  return [
    `${label}: invalid commit subject`,
    `  ${subject}`,
    "",
    "Commit subjects must be Conventional Commits and end with exactly one issue reference:",
    "  <type>(<scope>): <中文描述> (#<issue-number>)",
    "",
    "Examples:",
    "  feat(协议): 实现 TCP 长连接与登录握手 (#12)",
    "  fix(前端): 修复登录加载状态 (#34)",
    "",
    "Each commit must reference exactly one issue. Do not use multiple issue numbers like (#12, #34).",
  ];
}

function validateFile(path) {
  const subject = getSubject(readFileSync(path, "utf8"));
  return validateSubject(subject, path);
}

function validateRange(range) {
  const output = execFileSync(
    "git",
    ["log", "--no-merges", "--format=%H%x1f%s", range],
    { encoding: "utf8" },
  ).trim();

  if (!output) {
    return [];
  }

  const errors = [];
  for (const line of output.split(/\r?\n/u)) {
    const [hash, subject] = line.split("\x1f");
    errors.push(...validateSubject(subject, hash.slice(0, 12)));
  }
  return errors;
}

function main() {
  const [, , arg, value] = process.argv;

  if (!arg) {
    usage();
    process.exit(2);
  }

  const errors =
    arg === "--range" ? validateRange(value) : validateFile(arg);

  if (errors.length > 0) {
    console.error(errors.join("\n"));
    process.exit(1);
  }
}

main();
