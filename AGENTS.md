# AGENTS 工作规范

## 分支规范

- `main` 是主分支，只能通过 Pull Request 合并更新。
- 禁止直接向 `main` 分支提交、推送或改写历史。
- 日常开发统一在 `develop` 分支进行。
- 新功能、修复和文档调整应先进入 `develop`，再从 `develop` 向 `main` 提交 Pull Request。

## 提交规范

- 提交信息遵循 Conventional Commits。
- 类型、可选作用域和格式标记使用英文，摘要描述使用中文。
- 推荐格式：`type(scope): 中文摘要`。
- 示例：`feat(theme): 初始化 KMAX WordPress 主题项目`。
- 常用类型：
  - `feat`：新增功能、页面、主题能力或资源。
  - `fix`：修复缺陷或错误行为。
  - `docs`：仅修改文档。
  - `style`：仅调整格式、样式或不影响逻辑的视觉细节。
  - `refactor`：不改变外部行为的代码重构。
  - `chore`：仓库、工具、依赖、CI 或构建配置调整。
- 提交前应确认 `.gitignore` 已排除本地配置、虚拟环境、缓存和构建产物。

## Pull Request 规范

- PR 标题和正文必须使用中文。
- PR 目标分支必须是 `main`，来源分支默认使用 `develop`。
- PR 正文应包含：
  - 变更摘要。
  - 验证方式或未验证原因。
  - 风险点或后续注意事项。
- 合并 PR 前应确认没有直接更新 `main` 的提交。

## GitHub 操作规范

- Codex 默认负责完整开发闭环：本地修改、本地 commit、push `develop`、创建 PR、合并 PR。
- 优先使用 GitHub 连接器执行仓库、PR 和合并操作；需要推送完整 Git 内容时可以使用本地 `git push`。
- 不直接在 GitHub 网页上修改 `main` 分支文件。
- 不直接向 `main` 推送提交，也不改写 `main` 历史。
- 远端更新流程必须是：推送 `develop`，从 `develop` 创建到 `main` 的 PR，确认可合并后合并 PR。
- 合并 PR 后由 GitHub Actions 自动发布，Codex 不手动修改 Release 产物。

## 发布规范

- PR 合并进入 `main` 后，由 GitHub Actions 自动发布。
- 发布工作流位于 `.github/workflows/release.yml`。
- `CHANGELOG.md` 保留在仓库根目录，并应通过 PR 进入 `main`。
- PR 工作流位于 `.github/workflows/changelog.yml`，用于根据提交记录更新 `CHANGELOG.md`。
- 发布工作流会读取仓库中的 `CHANGELOG.md`，打包 `themes/kmax/` 为 `kmax-theme.zip`，并创建 GitHub Release。
- Release 名称只使用版本号。
- 版本号使用 `major.minor.patch`：
  - breaking change 增加 `major`，并重置 `minor`、`patch`。
  - `feat` 增加 `minor`，并重置 `patch`。
  - `fix` 增加 `patch`。
- 工作流避免依赖 JavaScript Action，降低 GitHub Actions Node.js 运行时弃用提示的风险。

## 项目内容规范

- WordPress 主题源码位于 `themes/kmax/`。
- 本地开发配置和脚本保留在仓库根目录。
- 设计稿和项目说明文档保留在 `docs/`。
- 打包产物如 `dist/*.zip` 不进入版本库。
