# Changelog

## [0.3.4](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.3.3...0.3.4) (2026-05-05)


### Bug Fixes

* **ci:** 发布 release tag 命名修复 ([838681a](https://github.com/kuddy-ai/wp-themes-kmax/commit/838681aaaf9f3bf781ca35c8d1beeab7d52e740f))
* **ci:** 发布 release-please 流程修复 ([0b1cb22](https://github.com/kuddy-ai/wp-themes-kmax/commit/0b1cb2216507e6787a6e71dc82267f977179ebb4))


### Miscellaneous Chores

* **ci:** release-please 直接创建 release，跳过 PR 流程 ([628c896](https://github.com/kuddy-ai/wp-themes-kmax/commit/628c8966c05bdb3369120a736aa0407ad321d76d))
* **ci:** 优化 release workflow 条件和 Node.js 环境 ([#31](https://github.com/kuddy-ai/wp-themes-kmax/issues/31)) ([3b17f1c](https://github.com/kuddy-ai/wp-themes-kmax/commit/3b17f1c2dc70da003a1a44d14e4c85466a515588))
* **ci:** 合并 release workflow 为单 job，改用 softprops/action-gh-release ([5547ddb](https://github.com/kuddy-ai/wp-themes-kmax/commit/5547ddb565afee78cb5b00e4b9b3162315c1e9cb))
* **repo:** 添加 uv.lock 到版本控制 ([bc68551](https://github.com/kuddy-ai/wp-themes-kmax/commit/bc6855163be70dde9dddeae98169e0fcd5f36016))

## [0.3.3](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.3.2...0.3.3) (2026-05-05)

### Bug Fixes

* **ci:** 移除 release-please manifest 中的 $schema 字段 ([0ebd6de](https://github.com/kuddy-ai/wp-themes-kmax/commit/0ebd6ded4b4df80cb693676615a7b2c264746d33))
* **dev:** 修复 seed 脚本 docker compose 路径 ([4702a0e](https://github.com/kuddy-ai/wp-themes-kmax/commit/4702a0eb4a80b4ff8e2cd73ece52d0e0e753d210))

## [0.3.2](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.3.1...0.3.2) (2026-05-04)

### Bug Fixes

* **ci:** 修复 git-changelog 不支持 --parse-trailers 参数 ([440a04b](https://github.com/kuddy-ai/wp-themes-kmax/commit/440a04bf8b6994985dde3243969ec402b6ff9821))

## [0.3.1](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.3.0...0.3.1) (2026-05-04)

### Bug Fixes

* **ci:** 修复 tag 已存在时创建 tag 步骤失败 ([99825c2](https://github.com/kuddy-ai/wp-themes-kmax/commit/99825c263d91fa49aa1ca5220d0c7c4775617a1c))

## [0.3.0](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.2.2...0.3.0) (2026-05-04)

### Features

* **theme:** 主题激活时自动创建全部视图页面并配置主菜单 ([da48932](https://github.com/kuddy-ai/wp-themes-kmax/commit/da4893278a2f30a9de02e107f81a30c30869638a))

### Bug Fixes

* **ci:** 修复 release notes 生成时 dist 目录不存在导致失败 ([b502327](https://github.com/kuddy-ai/wp-themes-kmax/commit/b5023273dfd223f4377c69b54c40c2f74cc08114))
* **release:** 版本号完全基于 git tag + conventional commits 自动 bump ([907dfbd](https://github.com/kuddy-ai/wp-themes-kmax/commit/907dfbdcf7f0d2e9a5442af9bd192a944d71f468))
* **release:** 版本号与 release tag 对齐，移除 CHANGELOG.md asset ([09af9e5](https://github.com/kuddy-ai/wp-themes-kmax/commit/09af9e5069d971c539a88e80efc82cbbe304a991))
* **theme:** 修复 functions.php 残留合并冲突标记导致语法错误 ([76680c2](https://github.com/kuddy-ai/wp-themes-kmax/commit/76680c23b90f7774f827cb7931187a6cfcc04ff5))

### Documentation

* **repo:** 强化禁止直接推送 main 分支的规范要求 ([fcc5fe2](https://github.com/kuddy-ai/wp-themes-kmax/commit/fcc5fe20930f358e84c2487c80549ee5bb775b1b))
* **repo:** 完善开源项目规范，添加 MIT 许可证并清理冗余文件 ([6f438ac](https://github.com/kuddy-ai/wp-themes-kmax/commit/6f438acb28f7e983ae20ca87671bc1ce032394e5))

## [0.2.2](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.2.1...0.2.2) (2026-05-03)

### Bug Fixes

* **theme:** 修复 functions.php 残留合并冲突标记导致语法错误 ([37d87d9](https://github.com/kuddy-ai/wp-themes-kmax/commit/37d87d9139cd6d19fc8f06f69e7358121ad09e51))

## [0.2.1](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.2.0...0.2.1) (2026-05-03)

### Bug Fixes

* **release:** 版本号与 release tag 对齐，移除 CHANGELOG.md asset ([f912299](https://github.com/kuddy-ai/wp-themes-kmax/commit/f9122994b1d6ee277e677febc6f40dcefcdf1622))

## [0.2.0](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.1.4...0.2.0) (2026-05-03)

### Features

* **theme:** 文章详情页重构与归档模板新增 ([f184f0d](https://github.com/kuddy-ai/wp-themes-kmax/commit/f184f0d157802740772c1203a6a2dc108a0c4dbe))
* **theme:** 页脚新增终端互动小部件，替换 RSS 订阅 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 社交链接改为动态 repeater 配置，图标来源 Iconify simple-icons ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 新增可配置社交链接，替换硬编码链接 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

### Bug Fixes

* **theme:** 社交链接 repeater 交互与样式优化 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 修复菜单选择器类型错误导致页面崩溃 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

### Code Refactoring

* **theme:** 搜索框按钮替换为 SVG 搜索图标 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 合并友情链接到自定义面板底部信息 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 统一底部导航和友情链接为菜单选择器模式 ([f4edba7](https://github.com/kuddy-ai/wp-themes-kmax/commit/f4edba77b20b2190ade003eb9977c05413d35d4a))

## [0.1.4](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.1.3...0.1.4) (2026-05-02)

### Bug Fixes

* **dev-env:** 修复 Docker 主题挂载路径 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **theme:** 更新主题配色和样式，添加社交链接 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

### Documentation

* **repo:** 新增 Issue 模板并完善开发流程 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
* **repo:** 移除自定义 Issue 标签规范 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

## [0.1.3](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.1.2...0.1.3) (2026-05-02)

### Bug Fixes

* **release:** 仅发布当前版本 changelog ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

## [0.1.2](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.1.1...0.1.2) (2026-05-02)

### Bug Fixes

* **ci:** 修复 workflow 完整克隆参数 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

## [0.1.1](https://github.com/kuddy-ai/wp-themes-kmax/compare/0.1.0...0.1.1) (2026-05-02)

### Bug Fixes

* **ci:** 调整发布流程和版本规范 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

## [0.1.0](https://github.com/kuddy-ai/wp-themes-kmax/releases/tag/0.1.0) (2026-05-01)

### Features

* **theme:** 初始化 KMAX WordPress 主题项目 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))

### Documentation

* **agents:** 规范 Codex 仅执行本地提交 ([CHANGELOG history](https://github.com/kuddy-ai/wp-themes-kmax/blob/0.3.2/CHANGELOG.md))
