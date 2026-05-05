#!/usr/bin/env bash
set -euo pipefail

COMPOSE_FILE="$(cd "$(dirname "$0")/.." && pwd)/docker-compose.yml"

wp() {
  docker compose -f "$COMPOSE_FILE" run --rm cli "$@"
}

wp option update blogname "K-MAX"
wp option update blogdescription "分享技术 · 探索极限 · Code is Art"
wp option update posts_per_page 10
wp rewrite structure "/archives/%postname%.html"

for term in 后端开发 数据库 云计算 安全 Linux 前端开发 开发工具; do
  wp term create category "$term" --porcelain >/dev/null 2>&1 || true
done

for tag in Django MySQL Redis Python Linux Docker Nginx AWS 阿里云 Shell Git API 前端 安全 性能优化; do
  wp term create post_tag "$tag" --porcelain >/dev/null 2>&1 || true
done

menu_id="$(wp menu create "K-MAX 主导航" --porcelain 2>/dev/null || wp menu list --field=term_id --name="K-MAX 主导航" | tail -n 1)"
wp menu location assign "$menu_id" primary || true

add_menu_item() {
  local title="$1"
  local url="$2"
  wp menu item add-custom "$menu_id" "$title" "$url" >/dev/null 2>&1 || true
}

add_menu_item "首页" "http://localhost:8088/"
add_menu_item "关于" "http://localhost:8088/about"
add_menu_item "文章" "http://localhost:8088/archives/category/backend"
add_menu_item "代码库" "http://localhost:8088/archives/category/code"
add_menu_item "教程" "http://localhost:8088/archives/category/tutorial"
add_menu_item "资源导航" "http://localhost:8088/resources"

create_post() {
  local title="$1"
  local category="$2"
  local tags="$3"
  local date="$4"
  local content="$5"
  wp post create \
    --post_type=post \
    --post_status=publish \
    --post_title="$title" \
    --post_date="$date" \
    --post_category="$(wp term list category --name="$category" --field=term_id | head -n 1)" \
    --tags_input="$tags" \
    --post_content="$content" \
    >/dev/null
}

create_post "Django 日常融合开发实践" "后端开发" "Django,Python,API" "2024-06-02 10:12:00" '<p>分享在实际项目中如何把规范、模块和第三方服务整合起来，提升开发效率与代码质量。</p><pre><code>def build_service(request):
    return {"status": "ready", "stack": ["django", "mysql", "redis"]}</code></pre><p>这篇文章演示了服务拆分、配置管理、缓存策略和接口边界。</p>'
create_post "MySQL 5.7 升级到 MySQL 8.0" "数据库" "MySQL,Docker" "2024-05-31 09:30:00" '<p>记录一次从 MySQL 5.7 升级到 MySQL 8.0 过程中的踩坑与解决方案，附详细命令与注意事项。</p><blockquote>升级前先完整备份数据，并在测试环境验证字符集、权限和 SQL mode。</blockquote>'
create_post "从腾讯云迁移到阿里云" "云计算" "阿里云,AWS,Nginx" "2024-05-28 15:20:00" '<p>记录从腾讯云迁移到阿里云的完整流程，包括网络、存储与服务配置等实战经验。</p>'
create_post "Django 生产环境中的安全设置" "安全" "Django,安全,Nginx" "2024-05-25 11:00:00" '<p>分享 Django 在生产环境中必须关注的安全点与最佳实践，守护你的 Web 应用。</p><ul><li>关闭 DEBUG</li><li>配置 ALLOWED_HOSTS</li><li>启用 HTTPS</li></ul>'
create_post "Django 调试 debug" "后端开发" "Django,Python" "2024-05-22 08:10:00" '<p>掌握 Django Debug Toolbar 的各种用法，让你调试更高效。</p>'
create_post "Redis 的策略持久化：RDB 与 AOF" "数据库" "Redis,性能优化" "2024-05-20 13:40:00" '<p>深入理解 Redis 的两种持久化机制：RDB 与 AOF 的原理、区别、适用场景与配置建议。</p>'
create_post "Python 3.10 新特性介绍" "开发工具" "Python" "2024-05-18 16:00:00" '<p>帮你快速了解 Python 3.10 的亮点新特性，提升开发效率。</p>'
create_post "使用 Redis 实现高并发分布式限流的思路" "数据库" "Redis,API,性能优化" "2024-05-15 19:20:00" '<p>一文带你从原理到实现，设计一个高性能、可扩展的分布式限流组件。</p>'
create_post "在 CentOS 上使用 U 盘安装 MINIMAL 版本的 CentOS 7.3 1611" "Linux" "Linux,Shell" "2024-05-12 12:00:00" '<p>手把手教你在 CentOS 上使用 U 盘安装 Minimal 版本系统，明确高效，适合服务器环境。</p>'
create_post "关于表单 form 的深入理解" "前端开发" "前端,API" "2024-05-10 18:45:00" '<p>深入理解表单的原理、API、常见陷阱与优化实践，全面提升表单体验。</p>'

about_id="$(wp post create --post_type=page --post_status=publish --post_title="关于" --post_name=about --post_content='<p>K-MAX 是一个专注后端开发、云计算与系统设计的技术博客。</p>' --porcelain 2>/dev/null || true)"
resources_id="$(wp post create --post_type=page --post_status=publish --post_title="资源导航" --post_name=resources --post_content='<p>这里整理常用开发资源、文档与工具链接。</p>' --porcelain 2>/dev/null || true)"

wp cache flush >/dev/null
