# K-MAX WordPress 主题

K-MAX 是一款深色 WordPress 技术博客主题，提供两种可切换的视觉风格：

- 极客绿（Geek Green）
- 霓虹紫（Neon Purple）

视觉风格由 WordPress 自定义器控制：

`外观 -> 自定义 -> 主题风格 -> 设计风格`

## 项目结构

- `src/` — WordPress 主题源码
- `docs/` — 开发笔记与站点内容审计记录
- `docs/design/` — 视觉参考与设计素材
- `dist/` — 生成的发布 zip 产物，不提交到 Git
- `docker-compose.yml` — 本地 WordPress 开发环境
- `seed-kmax-dev.sh` — 本地演示数据填充脚本

## 本地开发

启动 WordPress：

```bash
docker compose up -d
```

访问地址：

- 站点：`http://127.0.0.1:8088/`
- 后台：`http://127.0.0.1:8088/wp-admin/`

默认本地账户信息详见 `docs/kmax-theme-dev.md`。

## 构建打包

生成可上传的主题 zip 包：

```bash
mkdir -p dist/kmax
rsync -av src/ dist/kmax/
cd dist
zip -r kmax-theme.zip kmax
```

压缩包根目录为 `kmax/`，可直接在 WordPress 后台上传安装。

## 分支模型

- `main` — 受保护的生产分支
- `develop` — 日常开发集成分支
- 所有改动必须推送到 `develop`，仅能通过 PR 合并到 `main`
