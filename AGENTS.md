# AGENTS 工作规范

## 分支规范

- `main` 是主分支，只能通过 Pull Request 合并更新。
- **禁止以任何方式（commit、push、cherry-pick、rebase）直接修改 `main` 分支。** 所有改动必须先提交到 `develop`，再通过 PR 合并到 `main`。违反此规则会导致发布工作流异常。
- `develop` 是日常开发集成分支，新功能、修复和文档调整应先基于 `develop` 开始。
- 每个任务优先创建独立 Issue 分支，分支名应包含类型、Issue 编号和简短描述。
- 推荐分支命名：`feat/issue-12-desc`、`fix/issue-18-desc`。
- Issue 分支完成后通过 Pull Request 合并到 `develop`。
- 发布时从 `develop` 统一创建 Pull Request 合并到 `main`，一次发布可以包含多个已合入 `develop` 的 Issue 或功能。

## Issue 驱动开发规范

- 开发前应先检查是否已有对应 GitHub Issue。
- 没有对应 Issue 时，除非用户明确要求快速修改，否则应建议先创建 Issue 再开发。
- Issue 用于记录需求、Bug、性能优化、重构、文档、测试和仓库维护等任务。
- 每个 Issue 只做一件事；范围过大时应拆分为多个可独立交付的 Issue。
- Agent 只能实现当前 Issue 范围内的内容，不顺手修改无关代码。
- 开发过程中发现额外问题时，应建议新建 Issue 记录，而不是直接混入当前改动。
- Issue 应尽量写清背景、目标、验收标准、影响范围和验证方式。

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
- Issue 开发 PR 的目标分支必须是 `develop`，来源分支应使用对应 Issue 分支。
- 发布 PR 的目标分支必须是 `main`，来源分支必须是 `develop`。
- Issue 开发 PR 必须关联对应 Issue，并在正文中使用 `Closes #编号` 或 `Fixes #编号`。
- 发布 PR 应汇总本次从 `develop` 发布到 `main` 的变更，并列出包含的 Issue 或 PR。
- PR 正文应包含：
  - 变更摘要。
  - 验证方式或未验证原因。
  - 关联 Issue。
  - 风险点或后续注意事项。
- 合并 PR 前应确认没有直接更新 `main` 的提交。

## GitHub 操作规范

- Codex 默认负责完整开发闭环：检查或建议创建 Issue、本地修改、本地 commit、push 对应 Issue 分支、创建 PR、合并 PR。
- **⚠️ 绝对禁止直接向 `main` 分支推送任何提交** — 包括文档、CI 配置、changelog 等所有改动。任何修改必须先提交到 `develop`，再通过 `develop` → PR → `main` 的方式合并。违反此规则将导致自动发布工作流读取错误的版本号或产生重复 tag。
- 优先使用 GitHub 连接器执行仓库、PR 和合并操作；需要推送完整 Git 内容时可以使用本地 `git push`。
- 不直接在 GitHub 网页上修改 `main` 分支文件。
- 不直接向 `main` 推送提交，也不改写 `main` 历史。
- Issue 开发更新流程必须是：推送对应 Issue 分支，从该分支创建到 `develop` 的 PR，确认可合并后合并 PR。
- 发布更新流程必须是：确认 `develop` 已集成本次发布内容，从 `develop` 创建到 `main` 的 PR，确认可合并后合并 PR。
- 合并 PR 后由 GitHub Actions 自动发布，Codex 不手动修改 Release 产物。

## 发布规范

- PR 合并进入 `main` 后，由 GitHub Actions 自动发布。
- 发布前应确认本次要发布的多个 Issue 或功能已经合并到 `develop`，并通过 `develop` 到 `main` 的发布 PR 统一进入 `main`。
- 发布工作流位于 `.github/workflows/release.yml`。
- `CHANGELOG.md` 保留在仓库根目录，并应通过 PR 进入 `main`。
- PR 工作流位于 `.github/workflows/changelog.yml`，用于根据提交记录更新 `CHANGELOG.md`。
- 发布工作流会读取仓库中的 `CHANGELOG.md`，打包 `src/` 为 `kmax-theme.zip`，并创建 GitHub Release。
- Release 名称只使用版本号。
- 版本号使用 `major.minor.patch`：
  - breaking change 增加 `major`，并重置 `minor`、`patch`。
  - `feat` 增加 `minor`，并重置 `patch`。
  - `fix` 增加 `patch`。
- 工作流避免依赖 JavaScript Action，降低 GitHub Actions Node.js 运行时弃用提示的风险。

## 项目内容规范

- WordPress 主题源码位于 `src/`。
- 本地开发配置和脚本保留在仓库根目录。
- 设计稿和项目说明文档保留在 `docs/`。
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
