# Changelog

## 0.4.0

- Merge branch 'main' into develop - resolve codeql.yml conflict
- fix(ci): 修复 release notes 生成时 dist 目录不存在导致失败
- feat(theme): 主题激活时自动创建全部视图页面并配置主菜单
- Modify CodeQL workflow to use JavaScript only
- Potential fix for pull request finding
- chore(repo): 引入 GitHub 原生安全扫描与依赖更新，修复主题安全细节
- docs(repo): 完善开源项目规范，添加 MIT 许可证并清理冗余文件


## 0.3.0

- feat(theme): 主题激活时自动创建全部视图页面并配置主菜单
- Modify CodeQL workflow to use JavaScript only
- Potential fix for pull request finding
- chore(repo): 引入 GitHub 原生安全扫描与依赖更新，修复主题安全细节
- docs(repo): 完善开源项目规范，添加 MIT 许可证并清理冗余文件

## 0.2.2

- fix(theme): 修复 functions.php 残留合并冲突标记导致语法错误

## 0.2.1

- fix(release): 版本号与 release tag 对齐，移除 CHANGELOG.md asset

## 0.2.0

- Merge branch 'main' into develop
- feat(theme): 文章详情页重构与归档模板新增
- fix(theme): 社交链接 repeater 交互与样式优化
- refactor(theme): 搜索框按钮替换为 SVG 搜索图标
- feat(theme): 页脚新增终端互动小部件，替换 RSS 订阅
- fix(theme): 社交链接图标选择器改为带预览的下拉面板
- feat(theme): 社交链接改为动态 repeater 配置，图标来源 Iconify simple-icons
- feat(theme): 新增可配置社交链接，替换硬编码链接
- refactor(theme): 合并友情链接到自定义面板底部信息
- chore: 更新AGENTS提交规范和主题截图
- fix(theme): 修复菜单选择器类型错误导致页面崩溃
- refactor(theme): 统一底部导航和友情链接为菜单选择器模式

## 0.1.4

- fix(theme): 更新主题配色和样式，添加社交链接
- docs(repo): 移除自定义 Issue 标签规范
- docs(repo): 新增 Issue 模板并完善开发流程
- Merge pull request #6 from kuddy-ai/fix/issue-5-docker-theme-path-clean
- fix(dev-env): 修复 Docker 主题挂载路径

## 0.1.3

- fix(release): 仅发布当前版本 changelog

## 0.1.2

- fix(ci): 修复 workflow 完整克隆参数

## 0.1.1

- fix(ci): 调整发布流程和版本规范

## 0.1.0

- feat(theme): 初始化 KMAX WordPress 主题项目
- docs(agents): 规范 Codex 仅执行本地提交
