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

- 优先使用 GitHub 连接器执行仓库、分支、提交和 PR 操作。
- 不直接在 GitHub 网页上修改 `main` 分支文件。
- 如需创建或更新远端分支，应保持 `main` 为稳定目标分支，`develop` 为开发分支。
- 默认情况下，Codex 只负责本地文件修改和本地 Git commit。
- 远端 `git push`、创建 PR、合并 PR 和发布操作由用户手动执行。
- 只有在用户明确授权本次远端操作时，Codex 才可以执行 push 或通过 GitHub 连接器创建 PR。

## 发布规范

- PR 合并进入 `main` 后，由 GitHub Actions 自动发布。
- 发布工作流位于 `.github/workflows/release.yml`。
- 工作流会根据提交记录生成 `CHANGELOG.md`，打包 `themes/kmax/` 为 `kmax-theme.zip`，并创建 GitHub Release。
- 自动生成的发布产物只作为 Release 附件保存，不直接提交回 `main`。

## 项目内容规范

- WordPress 主题源码位于 `themes/kmax/`。
- 本地开发配置和脚本保留在仓库根目录。
- 设计稿和项目说明文档保留在 `docs/`。
- 打包产物如 `dist/*.zip` 不进入版本库。
