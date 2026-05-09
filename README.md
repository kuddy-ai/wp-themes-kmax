[![PHP CI](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/php-ci.yml/badge.svg)](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/php-ci.yml)
[![CodeQL](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/codeql.yml/badge.svg)](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/codeql.yml)
[![Release](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/release.yml/badge.svg)](https://github.com/kuddy-ai/wp-themes-kmax/actions/workflows/release.yml)
[![codecov](https://codecov.io/gh/kuddy-ai/wp-themes-kmax/badge.svg?branch=main)](https://codecov.io/gh/kuddy-ai/wp-themes-kmax)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759B.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4.svg)](https://www.php.net/)
[![Latest Release](https://img.shields.io/github/release/kuddy-ai/wp-themes-kmax?include_prereleases&label=release&color=blue)](https://github.com/kuddy-ai/wp-themes-kmax/releases)

# K-MAX WordPress 主题

K-MAX 是一款深色 WordPress 技术博客主题，提供两种可切换的视觉风格：

- 极客绿（Geek Green）
- 霅虹紫（Neon Purple）

## 设计预览

<details>
<summary><strong>🎨 极客绿风格</strong>（点击展开/收起）</summary>

![K-MAX 极客绿风格首页](assets/design/design-green.png)

</details>

<details>
<summary><strong>💜 霅虹紫风格</strong>（点击展开/收起）</summary>

![K-MAX 霅虹紫风格首页](assets/design/design-purple.png)

</details>

<details>
<summary><strong>📄 文章详情页</strong>（点击展开/收起）</summary>

![K-MAX 文章详情页](assets/design/article.png)

</details>

**👉 [在线 Demo 预览](https://kuddy-ai.github.io/wp-themes-kmax/)**

视觉风格由 WordPress 自定义器控制：

`外观 -> 自定义 -> 主题风格 -> 设计风格`

## 项目结构

- `src/` — WordPress 主题源码
- `assets/design/` — 设计稿和视觉参考
- `docs/` — GitHub Pages 静态 Demo 展示
- `dev/` — 本地开发环境、开发脚本与开发笔记
- `dev/docker-compose.yml` — 本地 WordPress 开发环境
- `dev/scripts/` — 本地开发辅助脚本
- `dev/notes/` — 开发记录、内容审计与临时笔记
- `dist/` — 生成的主题打包文件，已被 Git 忽略

## 本地开发

启动 WordPress：

```bash
docker compose -f dev/docker-compose.yml up -d
```

访问地址：

- 站点：`http://127.0.0.1:8088/`
- 后台：`http://127.0.0.1:8088/wp-admin/`

默认本地账户信息详见 `dev/notes/kmax-theme-dev.md`。

## 构建打包

生成可上传的主题 zip 包：

```bash
mkdir -p dist/kmax
rsync -av src/ dist/kmax/
cd dist
zip -r kmax-theme.zip kmax
```

压缩包根目录为 `kmax/`，可直接在 WordPress 后台上传安装。

## 测试

运行 PHPUnit 单元测试：

```bash
composer install --dev
vendor/bin/phpunit
```

运行 PHP CodeSniffer 检查 WordPress 编码规范：

```bash
vendor/bin/phpcs --standard=phpcs.xml
```

## 分支模型

- `main` — 受保护的生产分支
- `develop` — 日常开发集成分支
- 所有改动必须推送到 `develop`，仅能通过 PR 合并到 `main`
