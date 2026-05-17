# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with this repository.

## 项目概览

KMAX 是一款深色技术博客 WordPress 主题，采用霓虹青/紫色配色方案，支持两种视觉风格（极客绿 / 霓虹紫），通过 WordPress 自定义器切换。

## 关键路径

| 内容 | 路径 |
|------|------|
| 主题源码 | `src/` |
| 构建产物 | `dist/kmax-theme.zip` |
| 设计稿 | `assets/design/` |
| 本地开发环境 | `dev/docker-compose.yml` |
| 发布工作流 | `.github/workflows/release.yml` |
| release-please 配置 | `.github/release-please.json` |
| 版本清单 | `.github/.release-please-manifest.json` |

## 分支模型

- **`main`** — 生产发布分支，合并后自动发布
- 功能分支命名：`feat/issue-N-desc` / `fix/issue-N-desc`

### 发布策略

**快速发布（无版本计划）：**
```
feat 分支 → PR → main（直接发布）
```

**批量发布（有版本计划）：**
```
1. 创建版本分支 release/YY.MM（如 release/26.06）
2. 各 feat 分支 → PR → release/YY.MM
3. 版本分支 → PR → main（一次性发布）
4. 发布后删除版本分支
```

## 提交规范

- 格式：`type(scope): 中文摘要 (#issue编号)`
- 类型：`feat` `fix` `perf` `docs` `refactor` `test` `chore`
- scope：功能点或模块名称（如 `demo`、`customizer`、`footer`），**禁止使用 issue 编号**
- 类型和作用域用英文，摘要用中文
- **一次 commit 只能关联一个 issue**，禁止 `(#12, #34)` 这样的多 issue 格式
- **没有 issue 就不能 commit** — 每个不同方向的改动必须先创建对应 issue，再单独 commit
- 示例：`fix(demo): 修复 URL 转换问题 (#42)`、`feat(customizer): 添加社交链接控件 (#56)`

**⚠️ PR 标题规范：**
- PR 标题使用纯描述，**不使用 conventional commits 格式**（不带 `feat/fix` 等前缀）
- 例如：`修复代码片段格式问题` 而非 `fix(sidebar): 修复代码片段格式`
- **原因：** GitHub merge commit 会将 PR 标题放入 commit body，release-please 会重复解析导致 CHANGELOG 重复记录

**⚠️ PR 与 Commit 的关系（重要）：**
- **同一分支多个 commit → 一个 PR**：当在一个分支上开发多个功能时，每个 issue 单独 commit，但只创建**一个 PR** 合入 main。这样 release-please 只触发一次版本号更新
- **多个分支 → 多个 PR**：仅在一开始就规划好要分开合并的情况下使用（如不同人并行开发、功能需要独立发布等）
- **禁止：同一分支的多个 commit 拆成多个 PR** — 这会导致每个 PR 合并都触发一次 release-please，版本号会疯狂刷新
- **经验教训：** 2026-05-18 一次开发了 4 个功能，错误地创建了 4 个分支 + 4 个 PR，导致 release-please 连续触发，版本号快速递增

## Issue 规范

- 每个 Issue 只做一件事
- 必须打上对应标签（`bug` / `enhancement` / `documentation` 等）
- 无特殊说明时，Issue 需关联到最近的里程碑
- Issue 标题格式：简洁描述问题或目标

## 常用命令

### 本地开发

```bash
# 启动 WordPress 开发环境
docker compose -f dev/docker-compose.yml up -d

# 访问地址
# 站点：http://127.0.0.1:8088/
# 后台：http://127.0.0.1:8088/wp-admin/
# 默认账户信息：dev/notes/kmax-theme-dev.md
```

### Node.js 依赖

```bash
# 安装依赖（使用 pnpm，禁止 npm/yarn）
pnpm install

# JS 代码格式检查
pnpm run lint

# JS 代码格式自动修复
pnpm run lint:fix
```

### PHP 代码检查

```bash
# PHP 代码格式检查（通过 Docker）
docker compose -f dev/docker-compose.yml run --rm -T tools bash -c "cd /app && vendor/bin/phpcs --standard=phpcs.xml src/"

# PHP 代码格式自动修复
composer phpcs:fix
```

### PHP 语法检查

```bash
# 通过 Docker 容器执行（宿主机可能没有 PHP）
docker exec dev-wordpress-1 php -l <文件路径>
# 或
docker compose -f dev/docker-compose.yml run --rm cli shell -c "php -l <路径>"
```

### 构建打包

```bash
mkdir -p dist/kmax
rsync -av src/ dist/kmax/
cd dist
zip -r kmax-theme.zip kmax
```

## 主题架构

`functions.php` 是唯一的入口文件，通过 `require` 加载 `inc/` 下的模块：

```
src/
├── functions.php              # 模块加载入口
├── inc/
│   ├── theme-setup.php        # 主题初始化、excerpt、随机跳转、自动页面
│   ├── assets.php             # CSS/JS 资源注册和入队
│   ├── customizer.php         # Customizer 设置与社交链接控件
│   ├── social-links.php       # 社交链接渲染与过滤
│   ├── helpers.php            # 辅助函数（分类、缩略图、品牌信息等）
│   ├── avatars.php            # 默认头像逻辑
│   └── template-functions.php # 模板辅助函数
├── header.php                 # 顶部栏、主导航、搜索
├── footer.php                 # 页脚（品牌、底部导航、友情链接、订阅、版权/备案）
├── sidebar.php                # 侧边栏
├── style.css                  # 主题样式（深色主题、双风格切换），含主题元数据
├── index.php                  # 首页/文章列表
├── single.php                 # 文章详情页
├── page.php                   # 页面
├── archive.php                # 归档页
├── search.php                 # 搜索页
├── 404.php                    # 404 页
├── comments.php               # 评论区
├── template-parts/
│   └── post-card.php          # 文章卡片组件
├── template-articles.php      # 文章模板
├── template-categories.php    # 分类模板
├── template-tags.php          # 标签模板
└── assets/
    ├── logo.png
    └── js/kmax.js
```

## 发布机制

- release-please 基于 conventional commits 自动生成版本号和 CHANGELOG
- 当前版本：0.3.4（`.github/.release-please-manifest.json`）
- 版本规则：breaking → major++, feat → minor++ (重置 patch), fix → patch++
- PR 合并到 `main` 后自动触发 release workflow：生成 CHANGELOG → 打包 zip → 创建 GitHub Release

## Worktree 开发规范

使用 Git Worktree 进行隔离开发，确保每个功能分支在独立环境中开发：

**开发流程：**

1. **创建 Worktree**
   ```
   EnterWorktree → 自动创建隔离环境和新分支
   分支命名：worktree-feat+issue-N-desc
   工作目录：.claude/worktrees/xxx/
   ```

2. **在 Worktree 中开发**
   - 工作目录自动切换到隔离环境
   - 所有代码修改、提交都在 Worktree 中进行
   - 使用 `--no-verify` 跳过 pre-commit hook（PHPCS 在主环境运行）

3. **提交并推送**
   ```
   git add -A
   git commit -m "feat(issue-N): 描述" --no-verify
   git push -u origin worktree-feat+issue-N-desc
   ```

4. **创建 PR**
   ```
   gh pr create --title "简洁描述问题" --body "..."
   # 注意：PR 标题不使用 conventional commits 格式
   ```

5. **退出 Worktree**
   ```
   ExitWorktree → 回到主目录（action: "keep" 或 "remove"）
   ```

6. **合并 PR**
   ```
   gh pr merge --rebase --delete-branch
   ```

7. **同步 Main**
   ```
   git checkout main && git pull → 获取最新代码
   ```

**注意事项：**
- 合并 PR 后远程分支自动删除
- 本地 worktree 目录需手动清理（ExitWorktree 时使用 `action: "remove"`）
- 禁止直接推送 main 分支（Repository Rules 要求必须通过 PR）
- 每次开发新功能都创建新的 worktree，保持环境隔离

## 开发注意事项

- **⚠️ 绝对禁止直接推送或改写 `main` 分支** — 任何改动必须通过 PR 合并
- **⚠️ 绝对禁止使用 `--no-verify`** — 遇到 hook 报错必须修复问题本身，不得跳过。遇到任何 error 都应停下来询问用户，不得自行绕过
- **⚠️ 没有 issue 就不能 commit** — 每个不同方向的改动必须先创建对应 issue，一次 commit 只能关联一个 issue
- 提交前确认 `.gitignore` 已排除构建产物（`dist/`、`node_modules/`）
- `CHANGELOG.md` 保留在仓库根目录
- `playwright` 作为 devDependency 存在，用于前端测试