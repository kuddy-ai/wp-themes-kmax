# K-MAX 主题开发说明

## 本地开发环境

- 工作目录：`/home/kuddy/docs/wordpress`
- 启动命令：`docker compose up -d`
- 本地访问：http://127.0.0.1:8088/
- WordPress 后台：http://127.0.0.1:8088/wp-admin/
- 本地管理员账号：`admin`
- 本地管理员密码：`admin123`

如果用浏览器访问，建议使用 `127.0.0.1:8088`，当前环境里 `localhost` 可能被代理影响。

## 主题文件

- 主题目录：`themes/kmax`
- 主题包：`dist/kmax-theme.zip`

主题包内根目录是 `kmax/`，可直接上传到 WordPress 后台安装。

## 设计参考

- 极客绿：`docs/design/design-green.png`
- 基佬紫：`docs/design/design-purple.png`
- Logo 源文件：`docs/design/logo-source.png`

## 已覆盖模板

- 首页/文章列表：`index.php`
- 分类归档：`archive.php`
- 搜索页：`search.php`
- 文章详情：`single.php`
- 页面详情：`page.php`
- 404：`404.php`
- 头部：`header.php`
- 侧栏：`sidebar.php`
- 底部：`footer.php`
- 文章卡片：`template-parts/post-card.php`

## 验证记录

- 本地 WordPress 已安装并启用 K-MAX 主题。
- 首页返回 `200 OK`。
- 示例文章详情页返回 `200 OK`。
- 关于页返回 `200 OK`。
- 所有主题 PHP 文件通过 `php -l` 语法检查。

## 上线建议

1. 上传 `kmax-theme.zip` 到线上 WordPress 后台。
2. 启用 K-MAX 主题。
3. 把主导航绑定到主题的 `Primary Navigation` 位置。
4. 确保线上文章有分类和摘要，首页卡片会自动读取这些内容。
5. 如果文章没有特色图，主题会自动使用技术关键词生成深色缩略图占位。
