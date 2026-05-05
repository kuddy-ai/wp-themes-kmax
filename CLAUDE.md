# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with this repository.

## 项目概览

KMAX 是一款深色技术博客 WordPress 主题，采用霓虹青/紫色配色方案，支持两种视觉风格（极客绿 / 霓虹紫），通过 WordPress 自定义器切换。

## 关键路径

| 内容 | 路径 |
|------|------|
| 主题源码 | `src/` |
| 构建产物 | `dist/kmax-theme.zip` |
| 文档 | `docs/` |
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

- 格式：`type(scope): 中文摘要`
- 类型：`feat` `fix` `perf` `docs` `refactor` `test` `chore`
- 类型和作用域用英文，摘要用中文
- 禁止添加 `Co-Authored-By` 行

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

## 开发注意事项

- **⚠️ 绝对禁止直接推送或改写 `main` 分支** — 任何改动必须通过 PR 合并
- 提交前确认 `.gitignore` 已排除构建产物（`dist/`、`node_modules/`）
- `CHANGELOG.md` 保留在仓库根目录
- `playwright` 作为 devDependency 存在，用于前端测试