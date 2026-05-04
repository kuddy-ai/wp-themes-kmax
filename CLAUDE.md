# KMAX WordPress 主题项目

## 项目概览

KMAX 是一款深色技术博客主题，采用霓虹青/紫色配色方案、响应式网格布局、粘性导航栏和自定义菜单，适合技术开发者使用。

## 关键路径

| 内容 | 路径 |
|------|------|
| 主题源码 | `themes/kmax/` |
| 构建产物 | `dist/kmax-theme.zip` |
| 文档 | `docs/` |
| 发布工作流 | `.github/workflows/release.yml` |
| Changelog 工作流 | `.github/workflows/changelog.yml` |

## 分支模型

- **`main`** — 生产发布分支，**只能通过 PR 合并**，禁止任何形式的直接推送
- **`develop`** — 日常开发集成分支，所有功能/修复先基于此分支
- 功能分支命名：`feat/issue-N-desc` / `fix/issue-N-desc`
- Issue 开发流程：Issue 分支 → PR → `develop`
- 发布流程：`develop` → PR → `main`

## 提交规范

- 格式：`type(scope): 中文摘要`
- 类型：`feat` `fix` `perf` `docs` `refactor` `test` `chore`
- 类型和作用域用英文，摘要用中文

## PR 规范

- 标题和正文必须使用中文
- Issue 开发 PR：来源为 Issue 分支，目标为 `develop`
- 发布 PR：来源为 `develop`，目标为 `main`
- PR 合并后自动发布，无需手动处理 Release

## 开发注意事项

- **⚠️ 绝对禁止直接推送或改写 `main` 分支** — 任何改动（包括文档、CI、changelog）必须先提交到 `develop`，再通过 PR 合并到 `main`。违反此规则的推送会导致工作流异常和发布失败。
- 每个 Issue 只做一件事
- 提交前确认 `.gitignore` 已排除构建产物（`dist/`、`node_modules/`）
- 不直接向 `main` 推送或改写历史
- `CHANGELOG.md` 保留在仓库根目录

## 主题结构

```
themes/kmax/
├── functions.php          # 主题注册、菜单、自定义面板、辅助函数
├── header.php             # 顶部栏、主导航、搜索
├── footer.php             # 页脚（品牌、底部导航、友情链接、订阅、版权/备案）
├── style.css              # 样式（深色主题、双风格切换）
├── index.php              # 首页/文章列表
├── single.php             # 文章详情页
├── page.php               # 页面
├── archive.php            # 归档页
├── search.php             # 搜索页
├── 404.php                # 404 页
├── comments.php           # 评论区
├── sidebar.php            # 侧边栏
├── template-parts/
│   └── post-card.php      # 文章卡片组件
└── assets/
    ├── logo.png
    └── js/kmax.js
```
