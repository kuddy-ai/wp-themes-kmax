# AGENTS 工作规范

## 分支规范

- `main` 是生产发布分支，只能通过 Pull Request 合并更新。
- **禁止以任何方式（commit、push、cherry-pick、rebase）直接修改 `main` 分支。** 违反此规则会导致发布工作流异常。

### 发布策略

**快速发布（无版本计划）：**
- 功能分支完成后直接创建 PR 到 `main`
- 合并后自动发布

**批量发布（有版本计划）：**
- 创建版本分支 `release/YY.MM`（如 `release/26.06`）
- 各功能分支 → PR → `release/YY.MM`
- 版本分支 → PR → `main`（一次性发布）
- 发布后删除版本分支

### 分支命名

- 功能分支：`feat/issue-N-desc`、`fix/issue-N-desc`
- 版本分支：`release/YY.MM`

## Issue 驱动开发规范

- 开发前应先检查是否已有对应 GitHub Issue。
- 没有对应 Issue 时，除非用户明确要求快速修改，否则应建议先创建 Issue 再开发。
- Issue 用于记录需求、Bug、性能优化、重构、文档、测试和仓库维护等任务。
- 每个 Issue 只做一件事；范围过大时应拆分为多个可独立交付的 Issue。
- Agent 只能实现当前 Issue 范围内的内容，不顺手修改无关代码。
- 开发过程中发现额外问题时，应建议新建 Issue 记录，而不是直接混入当前改动。
- Issue 应尽量写清背景、目标、验收标准、影响范围和验证方式。
- **Issue 必须关联 Milestone**：无特殊说明时，关联到最近的里程碑（如 1.0.0）。

## 提交规范

- 提交信息遵循 Conventional Commits。
- 类型、可选作用域和格式标记使用英文，摘要描述使用中文。
- 推荐格式：`type(scope): 中文摘要`。
- 示例：`feat(theme): 初始化 KMAX WordPress 主题项目`。
- 常用类型：
  - `feat`：新增功能、页面、主题能力或资源。
  - `fix`：修复缺陷或错误行为。
  - `perf`：性能优化。
  - `docs`：仅修改文档。
  - `refactor`：不改变外部行为的代码重构。
  - `test`：新增或调整测试。
  - `chore`：仓库、工具、依赖、CI 或构建配置调整。
- 提交前应确认 `.gitignore` 已排除本地配置、虚拟环境、缓存和构建产物。
- 禁止在提交信息中添加 `Co-Authored-By` 行（包括 AI 助手署名）。

## Pull Request 规范

- PR 标题和正文必须使用中文。
- PR 标题遵循 Conventional Commits，类型使用 `feat`、`fix`、`perf`、`refactor`、`docs`、`test`、`chore`。
- 快速发布 PR：目标分支 `main`，来源分支功能分支。
- 批量发布 PR（功能）：目标分支 `release/YY.MM`，来源分支功能分支。
- 批量发布 PR（发布）：目标分支 `main`，来源分支 `release/YY.MM`。
- PR 必须关联对应 Issue，并在正文中使用 `Closes #编号` 或 `Fixes #编号`。
- PR 正文应包含：
  - 变更摘要。
  - 验证方式或未验证原因。
  - 关联 Issue。
  - 风险点或后续注意事项。
- 合并 PR 前应确认没有直接更新 `main` 的提交。

## GitHub 操作规范

- Agent 默认负责完整开发闭环：检查或建议创建 Issue、本地修改、本地 commit、push 功能分支、创建 PR、合并 PR。
- **⚠️ 绝对禁止直接向 `main` 分支推送任何提交** — 包括文档、CI 配置、changelog 等所有改动。
- 不直接在 GitHub 网页上修改 `main` 分支文件。
- 不直接向 `main` 推送提交，也不改写 `main` 历史。
- 合并 PR 后由 GitHub Actions 自动发布，Agent 不手动修改 Release 产物。

## Worktree 开发规范

使用 Git Worktree 进行隔离开发，确保每个功能分支在独立环境中开发：

**标准流程：**

1. **进入 Worktree**
   ```
   EnterWorktree → 创建隔离的开发环境
   自动创建新分支：worktree-feat+issue-N-desc
   工作目录切换到：.claude/worktrees/xxx/
   ```

2. **在 Worktree 中开发**
   - 所有修改都在隔离环境中进行
   - 提交时使用 `--no-verify` 跳过 pre-commit hook
   - 推送分支到远程

3. **创建 PR**
   ```
   gh pr create → 创建 Pull Request
   ```

4. **退出 Worktree**
   ```
   ExitWorktree → 退出回到主目录
   可选 action: "keep" 或 "remove" worktree 目录
   ```

5. **合并 PR**
   ```
   gh pr merge --squash --delete-branch → 合并并删除远程分支
   ```

6. **同步 Main**
   ```
   git checkout main && git pull → 获取最新代码
   ```

**关键规则：**
- 每次开发新功能必须创建新的 Worktree，不直接在 main 目录开发
- 合并 PR 后，远程分支自动删除，本地 worktree 需手动清理
- Repository Rules 要求：所有改动必须通过 PR，禁止直接推送 main
- 开发完成后必须回到 main 目录并同步最新代码

## Worktree 测试覆盖度开发流程

用于并行开发多个测试覆盖分支，每个分支独立处理未覆盖的代码行。

### 流程概述

```
main → worktree checkout → 分析覆盖率 → 创建独立分支 → 开发测试 → PR → 合并回 main
```

### 具体步骤

1. **创建 worktree**
   ```bash
   # 从 main 分支创建新的 worktree
   git worktree add .claude/worktrees/coverage-<issue-id> main
   ```

2. **分析覆盖率**
   ```bash
   # 运行覆盖率测试，生成报告
   docker compose -f dev/docker-compose.yml run --rm -T tools bash -c "cd /app && vendor/bin/phpunit --coverage-html coverage/"
   
   # 查看未覆盖的行
   # 打开 coverage/index.html 或查看覆盖率输出
   ```

3. **创建独立分支**
   ```bash
   # 在 worktree 目录中创建新分支
   cd .claude/worktrees/coverage-<issue-id>
   git checkout -b test/issue-<N>-<desc>
   ```

4. **开发测试代码**
   - 针对未覆盖的代码行编写测试
   - 分支命名：`test/issue-N-desc`（N 为 Issue 编号）
   - 每个 worktree/分支只处理一个覆盖区域

5. **提交并创建 PR**
   ```bash
   git add .
   git commit -m "test(scope): 为 <模块名> 添加测试覆盖"
   git push origin test/issue-<N>-<desc>
   gh pr create --title "test(issue-N): <描述>" --body "..."
   ```

6. **合并后清理**
   ```bash
   # PR 合并后，清理 worktree
   git worktree remove .claude/worktrees/coverage-<issue-id>
   # 删除本地分支
   git branch -d test/issue-<N>-<desc>
   ```

### 开发规范

- **分支命名**：`test/issue-N-desc`（测试覆盖分支）
- **Worktree 目录**：`.claude/worktrees/`（已在 `.gitignore` 中排除）
- **单分支单任务**：每个 worktree/分支只处理一个覆盖区域，避免冲突
- **基准分支**：所有测试覆盖分支基于 `main` 创建
- **合并目标**：直接合并到 `main`（快速发布）

## 发布规范

- PR 合并进入 `main` 后，由 GitHub Actions 自动发布。
- 发布工作流位于 `.github/workflows/release.yml`。
- `CHANGELOG.md` 保留在仓库根目录，并应通过 PR 进入 `main`。
- 发布工作流会读取仓库中的 `CHANGELOG.md`，打包 `src/` 为 `kmax-theme.zip`，并创建 GitHub Release。
- Release 名称只使用版本号。
- 版本号使用 `major.minor.patch`：
  - breaking change 增加 `major`，并重置 `minor`、`patch`。
  - `feat` 增加 `minor`，并重置 `patch`。
  - `fix` 增加 `patch`。

## 项目内容规范

- WordPress 主题源码位于 `src/`。
- 本地开发配置和脚本保留在仓库根目录。
- 设计稿保留在 `assets/design/`。
- 打包产物如 `dist/*.zip` 不进入版本库。
- Node.js 依赖使用 **pnpm** 管理，禁止使用 npm 或 yarn。
- PHP 代码必须符合 `phpcs.xml` 中定义的 WordPress 编码规范。
- JavaScript 代码必须符合 `eslint.config.mjs` 中定义的 ESLint 规范。

## PHP 文件注释规范

- 每个 PHP 文件必须包含完整的文件头注释块，格式如下：
  ```php
  /**
   * 文件描述（简短说明文件用途）
   *
   * 详细描述（可选，补充说明文件功能或依赖）。
   *
   * @package KMAX
   * @since x.x.x  （文件实际引入的版本号，通过 git 历史确定）
   * @author Kuddy
   * @link https://github.com/kuddy-on
   */
  ```
- `@since` 版本必须与文件首次引入仓库的实际版本一致，不可随意填写。
- 新增 PHP 文件时，`@since` 填写当前开发版本号。
- 文件描述应简洁准确，避免冗余或空白。